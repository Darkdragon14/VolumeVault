---
title: Installation
icon: fas fa-download
order: 1
---

## Recommended Self-Hosted Setup

1. Generate an app key:

```bash
docker run --rm ghcr.io/darkdragon14/volumevault:latest php artisan key:generate --show
```

2. Create a `docker-compose.yml` file and paste the generated value in `APP_KEY`:

```yaml
services:
  volumevault:
    image: ghcr.io/darkdragon14/volumevault:latest
    ports:
      - "8080:8080"
    volumes:
      - volumevault_data:/app/storage
      - /var/run/docker.sock:/var/run/docker.sock
    environment:
      APP_KEY: base64:paste-generated-key-here
    restart: unless-stopped

volumes:
  volumevault_data:
```

3. Start VolumeVault:

```bash
docker compose up -d
```

4. Open `http://localhost:8080`.
5. Create the first administrator account from the onboarding screen, or import an existing installation save.

The recommended setup runs one container. At startup it prepares storage, runs database migrations, then starts nginx, PHP-FPM, the queue worker, and the scheduler under process supervision.

Production defaults are built into VolumeVault. Add environment variables only when you need to override them, for example `APP_URL`, `APP_TIMEZONE`, or SMTP settings.

## Deployment Modes and Images

The web application supports `VOLUMEVAULT_MODE=hybrid` (default) and `VOLUMEVAULT_MODE=orchestrator`.

- **Hybrid:** central UI, API, scheduling and local Docker execution, with optional agents.
- **Orchestrator only:** central UI, API, agent transport, alerts and network-backed finalization, without Docker daemon access. Local discovery, scheduling/execution and stale-run recovery are disabled. Hourly host-path audits still inspect all remote hosts using stored inventory without Docker; local policy is reported as `local_disabled`. Local resources and history remain in the database; their jobs are not silently failed or deleted. Local destination metadata finalizations are held until local execution is available again. Notifications use the bundled Shoutrrr binary instead of starting Docker containers.
- **Agent:** the separate `ghcr.io/darkdragon14/volumevault-agent` image runs PHP CLI only, without nginx, PHP-FPM, frontend assets, the central scheduler or queue workers. It retains the shared PHP dependencies and execution code. Its default command is `php artisan volumevault:agent`, and its persistent storage remains `/app/storage`.

For orchestrator-only deployment, use the standalone file, not an overlay on the socket-mounted base file:

```bash
VOLUMEVAULT_AGENT_URL=https://192.168.1.10:8443 \
  docker compose -f docker-compose.orchestrator.yml up -d
```

Set `APP_KEY` as for any central installation. `VOLUMEVAULT_VERSION` can pin the application's image tag. Before changing an existing hybrid installation to orchestrator-only, enter maintenance for its local host and wait for active work and cleanup to finish. Keep the same central storage volume. To re-enable local work, return to hybrid with the original Docker endpoint and end maintenance explicitly.

Both container images are built from the same source revision and published with corresponding version tags. Local builds use `docker build --target deploy -t volumevault:local .` and `docker build --target agent -t volumevault-agent:local .`. The default Dockerfile target remains the web application. Building the agent does not include the frontend build artifacts in its runtime image.

## Agent Enrollment and Inventory

Compatible agents provide inventory discovery and execute backups and restores, including members of remote or mixed-host backup groups. Backup forms select a source host; restore forms select a target host. Shared network destinations support A-to-B restore into a new volume. Host-local destinations remain owned and listed by their source host; cross-host restores use the central archive relay and require `archive-relay-v1` on each remote side. Local-central sources and targets work in hybrid mode. Agents advertising `docker-labels-v1` support host-scoped Docker-label reconciliation on complete inventories; configure each host under Settings > Docker label backups, including in orchestrator-only mode. Upgrade older agents to enable reconciliation; their inventories preserve existing label-managed jobs and surface synchronization errors. Agents advertising `destination-v1` also support asynchronous destination testing, paginated browsing and storage measurements. Older agents retain historical same-host restore support. Volumes, Stacks, Dashboard, jobs and histories default to all hosts with host filters and explicit historical identities. Stack backups target one selected host; metadata uses persisted volume labels and unknown container counts remain unknown. The seven secondary-workflow audit gaps are implemented as detailed in Development & Roadmap; this does not assert that every main-screen control has completed independent review.

For unsaved SFTP key discovery, update agents to advertise `sftp-host-key-v1` alongside `destination-v1`. Remote archive metadata retries require `archive-metadata-v1` alongside `destination-v1`. These capabilities are distinct: supporting destination lists does not imply support for key discovery or metadata retries. Installation saves remain central operations, so their network destinations must be centrally reachable even if ordinary backup or measurement work uses an agent.

### Archive relay capacity

Relay defaults in `config/volumevault.php` are:

| Environment variable | Default | Meaning |
| --- | --- | --- |
| `VOLUMEVAULT_ARCHIVE_RELAY_MAX_BYTES` | `10737418240` | 10 GiB maximum archive |
| `VOLUMEVAULT_ARCHIVE_RELAY_MAX_DISK_BYTES` | `53687091200` | 50 GiB central relay disk budget |
| `VOLUMEVAULT_ARCHIVE_RELAY_TTL_SECONDS` | `86400` | 24-hour transfer lifetime |

Central storage is `storage/app/private/archive-relays`. Admission reserves **3 × maximum archive size per relay** for encryption and local staging, not merely the expected archive size. Source staging requires **2 × maximum archive size** free. With defaults, reserve 30 GiB centrally per admitted relay and 20 GiB for source staging. Keep the scheduler and workers running for transfer reconciliation and cleanup. Expiry blocks new uploads/assignments; it does not discard an assigned agent’s pending cleanup or acknowledgement.

Groups containing remote members use a durable central coordinator and the existing `backup-v1` agent capability; no new agent protocol is needed. Remote-only groups work in orchestrator mode; mixed groups require local execution for their local members. Keep the central scheduler, execution queue and metadata worker running. Membership, failure policy and member sources are snapshotted when the remote/mixed run is queued. Members execute sequentially, each completing its configured stop/backup/restart cycle before the next starts. This does not stop all applications together or provide a consistent cross-host snapshot. Purely local groups retain their synchronous member execution within the queued group job.

The local card shows the Docker engine's server version and total container count (running and stopped), refreshed by the existing volume synchronization. **Last volume sync** is the completion time of the last successful volume discovery; it is not a heartbeat. Only agents show **Last contact**, and their **Last inventory sync** covers the received volume/container snapshot. Failed discovery retains the last successful timestamp; failed metadata probes do not replace known counts with zero. VolumeVault's software version is displayed separately from Docker's version. `main`, `dev` and `development` denote development builds rather than numbered releases. Orchestrator-only cards omit Docker-specific metrics.

Enable the orchestrator's built-in TLS endpoint with an HTTPS origin that every agent can reach. A private LAN IP or DNS name works; a public domain and manually issued certificate are not required. For the repository's Compose setup:

```bash
VOLUMEVAULT_AGENT_URL=https://192.168.1.10:8443 \
  docker compose -f docker-compose.yml -f docker-compose.agents.yml up -d
```

For a custom deployment, set `VOLUMEVAULT_AGENTS_ENABLED=true`, set `VOLUMEVAULT_AGENT_URL` to that HTTPS origin, and publish container port `8443`. Public host port remapping is supported: for example, publish `9443:8443` and use `https://192.168.1.10:9443` as the origin. Use the built-in TLS endpoint directly or through TCP passthrough: a reverse proxy terminating TLS with a different certificate authority will not match the trust configuration generated for the agent.

With agents enabled, the two container listeners are isolated:

- **Port `8080`:** serves the normal web interface and public API. `/agent/v1` and all its descendants return `404`; agent traffic must use the TLS listener.
- **Port `8443` (TLS):** serves only `/agent/v1/*` agent transport routes. All other paths return `404`, including the web interface, public API, `/up`, `/healthcheck`, and static assets. Keep web and HTTP health checks on the `8080` listener, directly or through your web reverse proxy.

As defense in depth, restrict access to the published agent TLS port to the IP addresses or networks of your Docker hosts using firewall rules, a private network, or a VPN. These network restrictions complement TLS and agent authentication; they do not replace them.

1. Open **Docker hosts** as an administrator and add a named host.
2. Copy the generated `docker run` command and run it on that Docker machine within 15 minutes.
3. The PHP CLI agent enrolls and sends heartbeats on a 30-second cadence. It collects a complete volume/container inventory at startup, then waits five minutes between collection attempts. Intermediate cycles use only a lightweight Docker availability probe, capped at ten seconds. Heartbeats continue during long Docker inspections; collection has a five-minute total budget and incomplete results are never published. The agent starts no web server, needs no incoming port, and does not need the orchestrator's database or `APP_KEY`.

The command contains the orchestrator's public CA certificate and a one-use enrollment token. Obtain it through a trusted administrator session. The agent validates the TLS certificate and hostname before transmitting credentials. Its unique credential is generated locally and stored under `/app/storage/app/agent` in the named volume included in the command. The central database stores credential hashes only. Retain the named volume when recreating the agent container.

The orchestrator generates its own CA and server certificate in its persistent storage. Server certificates renew automatically before expiry; the CA remains stable across restarts. Keep `/app/storage` persistent and protected. The CA expires after ten years; replacing that trust identity requires new agent trust configuration. Changing the configured origin also requires explicit agent reconfiguration rather than silently trusting another endpoint.

Use **Revoke** to stop accepting an agent's credentials immediately. **Renew enrollment** invalidates its old credentials and generates a new installation command. Stop and remove the old agent container, then run the new command with its existing named volume. A lost enrollment response can be retried by the same persisted agent identity without creating a second registration.

An unreachable agent becomes offline without its inventory being marked missing. Docker failures preserve its last inventory and report Docker as unavailable. Missing volumes are detected only from a newer, successfully collected complete inventory.

If the agent cannot persist its identity or inventory sequence, it exits with a failure code instead of retrying with unusable state. The generated Docker restart policy restarts it so it can reload the same persisted identity after the storage problem is resolved. Enrollment limits are separate from normal traffic limits, and each authenticated agent has its own traffic quota even when several hosts share a NAT address.

Across separate networks, provide connectivity with your existing VPN, Tailscale, or other routing. VolumeVault does not provide NAT traversal or a hosted relay. No Docker daemon needs to be exposed over the network.

To test a locally built image, set `VOLUMEVAULT_AGENT_IMAGE` to the agent image tag on the orchestrator; that image must also be available on the agent machine. By default, installation commands use the agent image tagged with the orchestrator's application version (`latest` for development builds). An empty override retains that default. Execution-capable agents advertise `backup-v1` and `restore-v1` alongside `inventory-v1` and `maintenance-v1`. Older discovery-only agents must be updated before selecting them for execution.

### Running Backups and Restores on Agents

1. Register an execution-capable agent and wait for its source inventory.
2. Create a backup job, select its Docker host, then select a volume or allowed host path on that host. Choose standalone scheduling or attach it to an existing or new group. Network destinations are shared; filesystem/Docker-volume destinations must be owned by the same host as the job.
3. Trigger the job (or its group) or let the central scheduler queue it. Offline hosts retain queued work during the recovery grace period; work fails if the host remains unavailable beyond that deadline. The agent launches Offen against its own configured Docker daemon and reports the sanitized result after container cleanup.
4. Restore a successful run using the target host selector. Another host can restore from a shared network destination into a new volume; the original host's volume does not need to exist there. Existing target names are rechecked by the target agent before any modification.

Only one operation is assigned at a time to each agent. Maintenance prevents new assignments; an accepted operation continues, including cleanup and any safety backup. Completed results are retried until acknowledged, without rerunning the operation. The same persisted identity volume is required after an agent restart.

The agent creates an encrypted operation journal and a private SQLite runtime for each accepted operation under `/app/storage/app/agent`. Its encryption key is local to that agent; it never receives the central `APP_KEY` or database access. The existing backup/restore actions run against that isolated runtime, preserving archive validation and container restart logic. After central acknowledgement, private runtime data is removed and a compact anti-replay receipt is retained. Logs and metadata are returned at completion; active operations send progress heartbeats.

Set `VOLUMEVAULT_HOST_PATH_ALLOWLIST` and, for private network destinations, `VOLUMEVAULT_SSRF_ALLOWED_IPS` on the agent itself. These are authoritative local policies and cannot be overridden by a command from the orchestrator. Local filesystem destinations also require the corresponding mount in the agent container, as in a local VolumeVault installation. Network destination operations default to the central host and its egress policy; explicitly selecting a `destination-v1` agent executes testing, browsing and measurements with that agent's connectivity and policy. Existing provider-specific limitations, including Dropbox archive identity restrictions, continue to apply.

Save the automated measurement executor separately on the destination form to use that agent for scheduled storage thresholds. Choosing an agent for a manual test alone does not change automated checks. Host-path forms show the selected agent's last inventory policy, freshness and timestamp; a known-empty policy forbids all paths, while an unknown report does not grant runtime access. Run `php artisan volumevault:host-path-allowlist:audit --host=2` or `--all` to inspect reports; the scheduler uses `--all` hourly, including in orchestrator-only mode.

A lost connection never moves an assignment to another agent or authorizes replay. The central scheduler reconciles remote work every five minutes in both hybrid and orchestrator modes. `VOLUMEVAULT_AGENT_RECOVERY_MINUTES` defaults to **15**: assigned operations without recent progress, and eligible queued work on an unavailable/incompatible agent, fail after this grace period. Persistent Docker unavailability also fails remote work, even if agent heartbeats remain fresh; its deadline starts when Docker becomes unavailable and resets when it becomes ready again. Existing unavailable reports begin their grace period at the first reconciliation after upgrading. Future group members and work deliberately held in maintenance are not expired merely because they are waiting. Revocation or renewed enrollment invalidates old operations immediately. Failed relays release their central disk reservation once central/local readers and helpers have finished; the original source archive is retained.

Failure is not proof that a remote Docker helper has stopped. Cancelled assignments retain a **cleanup fence**, blocking new assignments on that host. An authenticated cleanup receipt from the same agent instance clears the fence but cannot turn the failed run into a success. Keep the existing identity and operation journal during ordinary restarts; the agent recovers its own helper/container cleanup before sending that receipt. Missing/corrupt journal or runtime data requires intervention; do not delete it to force a retry.

If an operation was already completed centrally but its acknowledgement was lost, a replacement instance on the same host may acknowledge the retained receipt using its original delivery token. Progress and completion requests are acknowledgement-only for this terminal operation: they never replay it, change its recorded outcome or create duplicate notifications. Completed operations already have confirmed cleanup and do not need the manual fence-clearing command.

If the old identity is no longer usable (for example after renewed enrollment), stop the old agent and every old operation worker/helper on the remote Docker host, recover any application containers left stopped, and inspect retained restore volumes. Bring the replacement agent online and request **Maintenance** in the Docker hosts page. Only after verifying this cleanup manually, run on the orchestrator:

```bash
php artisan volumevault:resolve-agent-cleanup HOST_ID --force
```

This administrator command does **not** stop remote containers; `--force` explicitly confirms manual cleanup. It requires host maintenance and no current running assignments in the central ledger. A retained finished receipt can still contribute to the agent’s activity count, so this count alone does not prevent explicit manual confirmation. After manual confirmation, a replacement instance may acknowledge that retained cancelled receipt without changing the failed outcome. If the retained journal still needs execution or cleanup, let agent-local recovery settle first; do not erase the journal. Then end maintenance through the Docker hosts page. Never clear a fence while an old helper or worker could still be writing.

The **Agent offline** alert is enabled by default and triggers after **15 minutes** without contact, even when no backup is running. Configure its threshold and notification channels in Alerts > Settings; `VOLUMEVAULT_AGENT_OFFLINE_MINUTES` sets the initial threshold for new rules. The existing five-minute alert scheduler resolves the alert on reconnection and applies the existing reminder/cooldown settings. Local, never-enrolled, revoked and maintenance hosts are excluded. An explicitly disabled rule remains disabled; external messages require an active configured notification channel.

## Compatibility, Maintenance and Manual Updates

The Docker hosts page distinguishes software version, protocol version and capabilities. Protocol **1** with `inventory-v1` is currently compatible; equality of software versions is not required. Agent software is compared with the installed orchestrator release to show current, update available, or ahead. Development/non-release versions are shown as unknown. This is not a claim that an arbitrary newer protocol is supported. Authenticated requests using an unsupported protocol are rejected and their diagnostic version is recorded for administrators.

1. Update the orchestrator using its existing deployment and retain its storage, `APP_KEY` and TLS identity. Follow release-specific migration and compatibility notes.
2. Enter maintenance for the agent. This persists a new maintenance nonce and blocks new work admission. Already assigned group members and safety-backup children may complete; the next group member waits if its host is in maintenance. Stale-work recovery and cleanup remain available.
3. Wait for a fresh agent heartbeat acknowledging that nonce and reporting no active operations. The central ledger must also contain no running operations or pending container cleanup for the host. Waiting, unassigned group members do not prevent that host from becoming maintenance-ready. Queued work remains queued and does not prevent readiness.
4. Open the manual guide and download the target image using its `docker pull` command. **Pulling alone does not update the container.** Change the image in your existing Docker or Compose deployment and recreate that container, preserving all mounts, networks, environment settings and the existing named volume mounted at `/app/storage`. The guide deliberately does not reconstruct or delete a potentially customized deployment.
5. Wait for reconnection and compatible protocol/capabilities, then end maintenance. No new enrollment token is required; the stored identity is reused. Keep the orchestrator URL and public CA configuration unchanged.

Queued groups are not considered abandoned merely because their creation time is old: publication recovery handles them until execution starts. On an actual maintenance-to-active transition, the host's waiting top-level backup, restore and group runs receive fresh publication leases on their next dispatch. This prevents stale delivery deadlines accumulated during maintenance from failing them immediately after resume, even if reconciliation runs first. Execution timestamps, internal group/safety-backup children and unrelated hosts are preserved; an already-active host is not reset by repeated resume requests.

The local hybrid host also supports maintenance; update it through its existing central deployment, not through the agent guide. The pure orchestrator card is not a local execution target.

An offline, incompatible, or older agent without maintenance acknowledgment cannot be declared ready automatically. For such agents, verify their state on the host and use the existing deployment to recover or update them manually; do not renew enrollment simply to change an image. Manual updates are the initial workflow. Remote self-update, container replacement and rollback supervision are a priority follow-up, not implemented by this page.

## Docker TCP Endpoint

VolumeVault normally connects through `unix:///var/run/docker.sock`. To use a TCP endpoint such as a socket proxy in front of the same Docker engine, remove the socket mount and set the container's `DOCKER_HOST`.

The repository includes a standalone TCP Compose file that does both safely. It uses `VOLUMEVAULT_DOCKER_HOST` for interpolation so the host Docker CLI is not redirected through the proxy:

```bash
VOLUMEVAULT_DOCKER_HOST=tcp://docker-proxy.example.internal:2375 docker compose -f docker-compose.tcp.yml up -d
```

Because this is a standalone file rather than a Compose merge override, it does not require a recent Compose version. The base `docker-compose.yml` fixes the container endpoint to the local Unix socket so an ambient `DOCKER_HOST` cannot accidentally select a proxy while the unrestricted socket remains mounted. For a custom Compose file, use the equivalent TCP configuration with no Docker socket mount:

```yaml
services:
  volumevault:
    image: ghcr.io/darkdragon14/volumevault:latest
    volumes:
      - volumevault_data:/app/storage
    environment:
      APP_KEY: base64:paste-generated-key-here
      DOCKER_HOST: tcp://docker-proxy.example.internal:2375
```

This is an instance-wide setting: volume discovery, backups, restores, container stop/start operations, and Docker-volume destinations all use that endpoint. The same endpoint is passed to the temporary Offen backup container. Its hostname or IP must therefore be reachable both from VolumeVault and from containers launched by Docker.

When the endpoint uses a Compose service name such as `socket-proxy`, set `VOLUMEVAULT_DOCKER_NETWORK` to the engine-visible user-defined network containing that service. VolumeVault passes the network to `docker run`, allowing the temporary Offen container to resolve and reach the proxy. Compose normally prefixes network names with the project name; assigning an explicit `name` avoids that ambiguity:

```yaml
services:
  socket-proxy:
    networks:
      - proxy-net

  volumevault:
    environment:
      DOCKER_HOST: tcp://socket-proxy:2375
      VOLUMEVAULT_DOCKER_NETWORK: volumevault-proxy
    networks:
      - proxy-net

networks:
  proxy-net:
    name: volumevault-proxy
```

Leave `VOLUMEVAULT_DOCKER_NETWORK` empty when the endpoint is already reachable without a specific Docker network. VolumeVault does not guess a network because its container may be attached to more than one.

This setting does **not** add support for managing a Docker engine on another host. Bind mounts are resolved by the daemon, while VolumeVault also needs direct access to some local files. In particular, local destinations may be unavailable when the endpoint controls another machine. Uploaded SSH private keys do not rely on a bind mount: VolumeVault copies them into the temporary backup container through the Docker API. Use a TCP socket proxy for the same Docker engine VolumeVault normally accesses, not a remote-host deployment.

Host-path backup sources refer to paths on the Docker host because bind mounts are resolved by the daemon. `VOLUMEVAULT_HOST_PATH_ALLOWLIST` must contain the permitted paths. VolumeVault canonicalizes paths that are visible in its own filesystem and validates the bind by launching a temporary container. Paths that are not visible to VolumeVault can only be checked lexically, which is another reason direct remote-daemon deployments are unsupported. Use an agent with its own host-path allowlist for a remote host.

### TCP access security

Docker API access is effectively root access to the Docker host. Anyone who can reach a write-capable endpoint can create containers and mount host filesystems.

- Never publish an unencrypted Docker TCP endpoint on the internet or an untrusted LAN.
- Restrict access with a private network, VPN, firewall, or a dedicated Docker socket proxy.
- A proxy API allowlist reduces unrelated exposure, but VolumeVault legitimately creates containers with bind mounts, so its access remains highly privileged.
- This version accepts a `tcp://` endpoint through `DOCKER_HOST` but does not manage Docker TLS client certificates or direct remote-daemon connections. Agent discovery uses the separate TLS transport described above. Protect Docker TCP connections at the network or proxy layer.

The conventional unencrypted Docker port is `2375`. Do not expose it publicly. Modern Docker versions also restrict starting an unauthenticated remotely reachable daemon, so a secured proxy or private tunnel is preferable to binding the daemon directly.

### Docker socket proxy access

VolumeVault directly needs Docker API access to inspect and list containers and volumes, create and remove volumes, create/start/stop temporary containers, attach to or wait for those containers, and inspect or pull their images. A socket proxy must therefore allow at least the equivalent of `INFO`, `CONTAINERS`, `VOLUMES`, `IMAGES`, and write requests for those operations. Restrict the proxy to VolumeVault's network peers even when these routes are filtered.

Offen also connects to the endpoint from inside the backup container. It always reads Docker info and the container list. Additional exec, service, node, task, stop, and start operations depend on Offen labels and Swarm usage. VolumeVault performs its own stop/start orchestration, but proxy permissions should still be reviewed whenever the Offen image or its labels change.

## Reverse Proxy And HTTPS Termination

When VolumeVault runs behind a reverse proxy such as Pangolin, Caddy, Traefik, or nginx, TLS is usually terminated by the proxy and the container receives plain HTTP traffic on port `8080`. In that setup, configure Laravel to trust your proxy so generated URLs, redirects, and Vite assets use the original HTTPS scheme.

This HTTPS termination setup applies only to the web interface and public API on port `8080`. Agent transport must reach the separate TLS listener on container port `8443` directly or through TCP passthrough; the web listener rejects `/agent/v1` and its descendants.

Use the reverse proxy container IP or Docker network CIDR for `TRUSTED_PROXIES`:

Replace `proxy_network` with the Docker network name shared by VolumeVault and your reverse proxy container.

```yaml
services:
  volumevault:
    image: ghcr.io/darkdragon14/volumevault:latest
    networks:
      - proxy_network
    volumes:
      - volumevault_data:/app/storage
      - /var/run/docker.sock:/var/run/docker.sock
    environment:
      APP_KEY: base64:paste-generated-key-here
      APP_URL: https://volumevault.example.com
      TRUSTED_PROXIES: 172.18.0.0/16
    restart: unless-stopped
```

You can inspect the Docker network subnet with:

```bash
docker network inspect proxy_network
```

`TRUSTED_PROXIES="*"` is also supported for simple homelab setups where proxy IPs change, but using the proxy IP or network CIDR is stricter. Only use `*` when the VolumeVault container is not directly reachable by clients and your reverse proxy overwrites forwarded headers from clients. If `TRUSTED_PROXIES` is empty, VolumeVault does not trust forwarded proxy headers.

### Forwarded headers

Trusting the proxy is only half of the setup: the proxy must also send the forwarded headers VolumeVault reads. The important one is the scheme:

```text
X-Forwarded-Proto: https
```

Without it, Laravel still generates `http://` URLs. The visible symptom is that the login page loads over HTTPS, authentication succeeds, but the app stays on `/login` (or you see a mixed-content / network error in the browser console) — manually removing `login` from the URL then loads the dashboard. Setting `X-Forwarded-Proto: https` on the proxy resolves this.

Optionally also forward:

```text
X-Forwarded-Port: 443
X-Forwarded-For: <client-ip>
```

VolumeVault intentionally ignores forwarded host and prefix headers (`X-Forwarded-Host`, `X-Forwarded-Prefix`). The request host comes from the `Host` header instead, so your reverse proxy must forward the original public `Host` to the container. Most proxies (HAProxy, Traefik, Caddy) preserve it by default; nginx needs `proxy_set_header Host $host`. Keep `APP_URL` set to the public URL you use — password reset links are always built from `APP_URL` — and configure your reverse proxy to overwrite forwarded headers instead of passing through client-supplied values.

This applies to any HTTPS-terminating proxy (HAProxy/OPNsense, Pangolin, Caddy, Traefik, nginx). The recommended path keeps HTTPS at the proxy and plain HTTP to the container on port `8080`:

```text
Client -> HTTPS -> reverse proxy -> HTTP -> VolumeVault (port 8080)
```

Once HTTPS is in place, set `SESSION_SECURE_COOKIE=true` so the session cookie is only sent over HTTPS. With `TRUSTED_PROXIES` set and `X-Forwarded-Proto: https` forwarded, VolumeVault sees the request as secure, so this works behind the proxy. Keep it off for plain-HTTP or LAN-only access, otherwise the `Secure` cookie is never sent and login fails.

## Large Installation Compose

For larger installations, you can split the migration, web app, queue worker, and scheduler into separate services while keeping the same image and storage volume:

```yaml
x-volumevault-environment: &volumevault-environment
  APP_KEY: ${APP_KEY:?Set APP_KEY before starting VolumeVault}

x-volumevault-service: &volumevault-service
  image: ghcr.io/darkdragon14/volumevault:latest
  volumes:
    - volumevault_data:/app/storage
    - /var/run/docker.sock:/var/run/docker.sock
  environment:
    <<: *volumevault-environment

x-volumevault-runtime-service: &volumevault-runtime-service
  <<: *volumevault-service
  depends_on:
    migrate:
      condition: service_completed_successfully
  restart: unless-stopped

services:
  migrate:
    <<: *volumevault-service
    entrypoint: ["sh", "-lc"]
    command: ["mkdir -p /app/storage/database /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs /app/bootstrap/cache && touch /app/storage/database/database.sqlite && chown -R www-data:www-data /app/storage /app/bootstrap/cache && /command/s6-setuidgid www-data php artisan migrate --force"]
    restart: "no"

  app:
    <<: *volumevault-runtime-service
    ports:
      - "8080:8080"
    environment:
      <<: *volumevault-environment
      VOLUMEVAULT_MIGRATIONS_ENABLED: "false"
      VOLUMEVAULT_QUEUE_ENABLED: "false"
      VOLUMEVAULT_SCHEDULER_ENABLED: "false"
    command: ["/init"]

  queue:
    <<: *volumevault-runtime-service
    command: ["/command/s6-setuidgid", "www-data", "php", "artisan", "queue:work", "--tries=1", "--timeout=0"]
    healthcheck:
      disable: true

  # Dedicated worker for the "metadata" queue. Completed backups defer their
  # archive-metadata listing (and, for standalone backups, their finish
  # notification) to this queue so a slow destination listing never blocks the
  # main worker. It MUST be running, or those metadata and notifications never
  # send. The packaged all-in-one image runs this automatically.
  queue-metadata:
    <<: *volumevault-runtime-service
    command: ["/command/s6-setuidgid", "www-data", "php", "artisan", "queue:work", "--queue=metadata", "--tries=1", "--timeout=0"]
    healthcheck:
      disable: true

  scheduler:
    <<: *volumevault-runtime-service
    command: ["/command/s6-setuidgid", "www-data", "php", "artisan", "schedule:work"]
    healthcheck:
      disable: true

volumes:
  volumevault_data:
```

This layout is useful when you want separate container lifecycle, logs, and resource limits for runtime concerns. The `app` service keeps the image entrypoint so nginx and PHP-FPM are prepared correctly, but disables migrations because the separate `migrate` service already handles them. The runner services disable the image's HTTP healthcheck because they do not run nginx.

The standard all-in-one setup has one main worker. A long operation can leave other runs queued until that worker is free. With the default `database` queue driver, VolumeVault leaves local runs queued while their jobs are still present in the queue and only applies lost-job recovery to missing jobs.

The application migration widens the attempt counter in the standard `jobs` table and in the configured MySQL or MariaDB queue table if it already exists. When provisioning a new custom MySQL or MariaDB queue table later, use `INT UNSIGNED` for `attempts`. If the application and queue share a SQLite file through different connection names, both connections must use the same table prefix.

The container listens on port `8080`. You can expose any host port by changing the value on the left, for example `9090:8080`, and should set `APP_URL` to the public URL you use.

## Update Summaries

After an application update, VolumeVault can show each signed-in user a short in-app summary of the changes they have not seen yet. The summary uses the version embedded in the container image and the local changelog shipped with the application, so it does not require GitHub access from your server.

Users can dismiss the update summary after reading it, and can reopen the full changelog from the user menu or the version link in the footer. Images built from `main` show unreleased entries when they are available.

When `APP_VERSION` is a tagged release, VolumeVault can also check GitHub for a newer release and show a discreet footer notice plus a card on the changelog page. This check is cached and can be disabled with `VOLUMEVAULT_UPDATE_CHECK_ENABLED=false` for offline or restricted installations.

## Environment Variables

- `APP_KEY`: required for encrypted destination credentials, notification URLs, and installation saves.
- `APP_ENV`: defaults to `production`.
- `APP_DEBUG`: defaults to `false`.
- `APP_TIMEZONE`: timezone used to interpret backup schedules and display date/times, defaults to `UTC`. Use an IANA timezone such as `Europe/Paris`. Each user can choose their regional date format from their profile; this changes the displayed order such as month/day vs day/month without changing the timezone.
- `APP_URL`: public URL, defaults to `http://localhost:8080`.
- `TRUSTED_PROXIES`: reverse proxy IP, CIDR, comma-separated list, or `*` when running behind HTTPS termination. Leave empty when exposing VolumeVault directly. If you use `*`, ensure the backend is only reachable through a proxy that overwrites forwarded headers.
- `DOCKER_HOST`: Docker endpoint used by the entire instance. Defaults to `unix:///var/run/docker.sock`; set a private `tcp://host:port` endpoint to use a socket proxy for the same Docker engine. Remote Docker hosts are not supported.
- `VOLUMEVAULT_DOCKER_NETWORK`: optional engine-visible user-defined network attached to temporary Offen backup containers. Set it when a TCP socket proxy hostname is only reachable on that network. Compose-generated network names are commonly prefixed with the project name unless the network has an explicit `name`.
- `VOLUMEVAULT_HOST_PATH_ALLOWLIST`: comma-separated list of Docker host path prefixes allowed for host-path backup sources **and local backup destinations**, for example `/srv,/mnt/data`. Fail-closed: when empty, host-path sources and local destinations are refused. Set the prefixes you intend to back up to/from.
- `DB_CONNECTION`: defaults to `sqlite`.
- `DB_DATABASE`: defaults to `/app/storage/database/database.sqlite` inside the Docker image.
- `DB_QUEUE_RETRY_AFTER`, `BEANSTALKD_QUEUE_RETRY_AFTER`, and `REDIS_QUEUE_RETRY_AFTER`: default to `360` seconds and must remain greater than the 300-second Docker volume synchronization timeout. Any other queue driver that reserves jobs must use a reservation or retry delay greater than 300 seconds.
- Amazon SQS does not use a Laravel `retry_after` setting. Configure the queue's visibility timeout in AWS to greater than 300 seconds.
- `QUEUE_CONNECTION`: defaults to `database`. Backup and restore runs require an asynchronous queue; the `sync` driver is not supported because lock-contending jobs must be released back onto a durable queue.
- `CACHE_STORE`: defaults to `database`.
- `SESSION_DRIVER`: defaults to `database`.
- `SESSION_SECURE_COOKIE`: defaults to off. Set to `true` when serving over HTTPS so the session cookie carries the `Secure` flag and is only sent over HTTPS. Leave it off for plain-HTTP or LAN-only access — a `Secure` cookie is never sent over plain HTTP, so enabling it without TLS prevents login.
- `VOLUMEVAULT_MIGRATIONS_ENABLED`: set to `false` only when running migrations in a separate container.
- `VOLUMEVAULT_QUEUE_ENABLED`: set to `false` only when splitting queue workers into separate containers.
- `VOLUMEVAULT_SCHEDULER_ENABLED`: set to `false` only when splitting the scheduler into a separate container.
- `VOLUMEVAULT_UPDATE_CHECK_ENABLED`: set to `false` to disable the cached GitHub latest-release check shown in the footer and changelog page.
- `MAIL_MAILER`: use `smtp` or another real mail transport to enable email password reset links. The default `log` mode hides email reset in the UI.

You can override values directly in Compose:

```yaml
environment:
  APP_KEY: base64:paste-generated-key-here
  APP_URL: https://volumevault.example.com
  APP_TIMEZONE: Europe/Paris
  VOLUMEVAULT_HOST_PATH_ALLOWLIST: /srv,/mnt/data
```

Or load an environment file:

```yaml
env_file: .env
environment:
  APP_KEY: ${APP_KEY:?Set APP_KEY before starting VolumeVault}
```

Do not reuse a local development `.env` in production without review. Values such as `APP_ENV=local` or `APP_DEBUG=true` override the safe production defaults.

## Secrets And APP_KEY

Destination credentials and notification URLs are encrypted using Laravel's encrypted casts. Plaintext secrets are never sent back to the frontend or API, and edit forms intentionally leave secret fields blank.

If you lose `APP_KEY`, encrypted credentials and secure installation saves can no longer be decrypted. Back up `APP_KEY` securely before trusting scheduled backups.

## Onboarding And Users

The first account created through `/onboarding` is always an admin. After that, admins can create more admins or regular users from the Users screen.

Roles:

- `admin`: full access, including users, destinations, notification channels, restore flows, API tokens, installation saves, and Docker actions.
- `user`: read-only access to dashboard, volumes, jobs, runs, and logs.

VolumeVault prevents deleting your own account and prevents deleting or demoting the last admin.

During onboarding, you can either create the first administrator or import a `.vvsave` from a previous VolumeVault installation.
