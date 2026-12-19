<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

class ContainerImageSecurityTest extends TestCase
{
    #[DataProvider('images')]
    public function test_final_image_has_patched_system_packages_and_the_production_lock(string $variable): void
    {
        $image = $this->image($variable);
        if ($variable === 'VOLUMEVAULT_APP_TEST_IMAGE') {
            $version = $this->docker($image, ['php-fpm', '-v']);
            $this->assertSame(1, preg_match('/^PHP (\d+\.\d+\.\d+) \(fpm-fcgi\)/', $version, $matches), $version);
            $this->assertTrue(version_compare($matches[1], '8.5.14', '>='), $version);
            $this->assertNotSame('8.6.0', $matches[1]);
        }

        $this->docker($image, ['sh', '-ec', <<<'SH'
apk info --exists \
    'busybox>=1.37.0-r32' 'busybox-binsh>=1.37.0-r32' 'ssl_client>=1.37.0-r32' \
    'openssl>=3.5.10-r0' 'libcrypto3>=3.5.10-r0' 'libssl3>=3.5.10-r0' \
    'libxml2>=2.13.9-r5'
test ! -e /app/.env
test ! -e /app/bootstrap/cache/config.php
test ! -e /app/bootstrap/cache/routes-v7.php
SH]);

        $output = $this->docker($image, ['php', '-r', <<<'PHP'
if (PHP_VERSION_ID < 80514 || PHP_VERSION_ID === 80600) { exit(1); }
$installed = json_decode(file_get_contents('/app/vendor/composer/installed.json'), true);
echo json_encode(['dev' => $installed['dev'], 'packages' => array_column($installed['packages'], 'version', 'name')]);
PHP]);
        $actual = json_decode($output, true, flags: JSON_THROW_ON_ERROR);
        $lock = json_decode(file_get_contents(__DIR__.'/../../composer.lock'), true, flags: JSON_THROW_ON_ERROR);
        $expected = array_column($lock['packages'], 'version', 'name');
        ksort($actual['packages']);
        ksort($expected);

        $this->assertFalse($actual['dev']);
        $this->assertSame($expected, $actual['packages']);
    }

    #[DataProvider('localNotificationServices')]
    public function test_patched_native_notifications_deliver_only_to_a_disposable_local_endpoint(string $service): void
    {
        $image = $this->image('VOLUMEVAULT_APP_TEST_IMAGE');
        $this->assertStringContainsString('v0.24.0', $this->docker($image, ['/usr/local/bin/shoutrrr', '--version']));

        $script = <<<'PHP'
$server = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($server, false);
$service = $argv[1];
$url = $service === 'ntfy' ? "ntfy://{$address}/disposable?scheme=http" : "generic+http://{$address}/disposable";
$process = proc_open(
    ['/usr/local/bin/shoutrrr', 'send', '--title', 'Security test', '--message', 'Disposable notification'],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
    $pipes,
    null,
    array_merge(getenv(), ['SHOUTRRR_URL' => $url]),
);
fclose($pipes[0]);
$connection = stream_socket_accept($server, 10);
if ($connection === false) { proc_terminate($process); exit(1); }
stream_set_timeout($connection, 5);
$headers = '';
while (($line = fgets($connection)) !== false && $line !== "\r\n") { $headers .= $line; }
preg_match('/Content-Length:\s*(\d+)/i', $headers, $matches);
$body = '';
$remaining = (int) ($matches[1] ?? 0);
while ($remaining > 0 && ! feof($connection)) {
    $chunk = fread($connection, $remaining);
    if ($chunk === false || $chunk === '') { break; }
    $body .= $chunk;
    $remaining -= strlen($chunk);
}
$response = '{"id":"disposable","time":1,"event":"message","topic":"disposable","message":"Disposable notification"}';
fwrite($connection, "HTTP/1.1 200 OK\r\nContent-Type: application/json\r\nContent-Length: ".strlen($response)."\r\nConnection: close\r\n\r\n".$response);
fclose($connection);
fclose($server);
$output = stream_get_contents($pipes[1]).stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$exit = proc_close($process);
if ($exit !== 0 || ! str_contains($body, 'Disposable notification')) { fwrite(STDERR, $output."\n".$body); exit(2); }
echo 'local-delivery-ok';
PHP;

        $this->assertSame('local-delivery-ok', $this->docker($image, ['php', '-r', $script, $service]));
    }

    /** @return array<string, array{string}> */
    public static function images(): array
    {
        return [
            'application' => ['VOLUMEVAULT_APP_TEST_IMAGE'],
            'agent' => ['VOLUMEVAULT_AGENT_CLI_TEST_IMAGE'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function localNotificationServices(): array
    {
        return ['generic webhook' => ['generic'], 'generated ntfy URL' => ['ntfy']];
    }

    private function image(string $variable): string
    {
        $image = getenv($variable);
        if (! is_string($image) || $image === '') {
            $this->markTestSkipped('Set '.$variable.' to the built target and provide a Docker daemon.');
        }

        return $image;
    }

    /** @param array<int, string> $command */
    private function docker(string $image, array $command): string
    {
        $process = new Process(['docker', 'run', '--rm', '--network', 'none', '--entrypoint', $command[0], $image, ...array_slice($command, 1)], timeout: 30);
        $process->run();
        $this->assertTrue($process->isSuccessful(), $process->getOutput().$process->getErrorOutput());

        return $process->getOutput();
    }
}
