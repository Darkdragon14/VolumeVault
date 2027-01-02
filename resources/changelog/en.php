<?php

return [
    'dependency_security_december_26_2026' => [
        'title' => 'PHP and JavaScript dependency security fixes',
        'description' => 'Updated phpseclib, League CommonMark, Egulias EmailValidator, Carbon, Nette Utils, Axios, and the test dependencies parse5, glob, minimatch, and ws. Recreate the application, agents, and any separately deployed queue workers and schedulers with updated images, keeping your data and configuration.',
    ],
    'php_security_december_2026' => [
        'title' => 'PHP and Composer security updates',
        'description' => 'Recreate the server and CLI agent with their respective images containing PHP 8.5.14 or later (excluding 8.6.0) and patched dependencies. Keep data and configuration.',
    ],
    'container_security_december_2026' => [
        'title' => 'Container system packages and notification security fixes',
        'description' => 'Application and agent images now require patched BusyBox, OpenSSL and libxml2 packages. The application bundles Shoutrrr 0.24.0 with corrected Go dependencies and stricter notification URL validation. Rebuild and recreate the application, workers, scheduler and agents, preserving data and configuration; test notification channels after updating. The separate Docker-mode Shoutrrr image is unchanged. Running installations are not updated automatically.',
    ],
    'dependency_security_december_2026' => [
        'title' => 'Laravel and minimatch security fixes',
        'description' => 'Updated Laravel to 13.45.0 and minimatch to 11.0.10 to fix numeric-validation resource exhaustion and a matcher-cache protection bypass. Recreate application and agent containers with rebuilt images, preserving data and configuration. Dependency audits do not cover container images or automatically update running installations.',
    ],
    'database_queue_backlog' => [
        'title' => 'Runs waiting in the database queue no longer fail prematurely',
        'description' => 'Local backups, backup groups, and restores stay queued while their job is still in the database queue, even if the worker is busy. Recovery still retries jobs that are actually missing.',
    ],
    'symfony_security_november_25_2026' => [
        'title' => 'November 25 Symfony security fixes',
        'description' => 'Updated Symfony HttpKernel to 8.1.13 and Mailer and Routing to 8.1.12 to fix five advisories affecting generated URLs and SMTP/TLS security. Composer and npm audits report no known vulnerabilities; they do not cover container images. Recreate application and agent containers using patched images while preserving data and configuration.',
    ],
    'dependency_refresh_november_2026' => [
        'title' => 'PHP and JavaScript dependency refresh',
        'description' => 'Updated compatible PHP and JavaScript dependencies, including Laravel 13.43.0 and Axios 1.21.1. Full Composer and npm audits report no known vulnerabilities at the time of this update; they do not cover container images or guarantee future security. Recreate application and agent containers with updated images, preserving storage and configuration. Running installations are not updated automatically.',
    ],
    'php_runtime_security_november_2026' => [
        'title' => 'PHP runtime security update',
        'description' => 'Application and agent images now require PHP 8.5.13 or newer to address phpAfterShell and other PHP vulnerabilities. Recreate all VolumeVault containers with patched images, preserving their storage and configuration.',
    ],
    'php_dependency_security_november_2026' => [
        'title' => 'Laravel and phpseclib security fixes',
        'description' => 'Updated Laravel to 13.42.0 and phpseclib to 3.0.58 to fix concurrent task output injection and denial of service when parsing encrypted keys. Full Composer and npm audits report no known vulnerabilities at the time of this update. They do not cover container images. Recreate application and agent containers with patched images, preserving volumes and configuration; running installations are not updated automatically.',
    ],
    'symfony_security_november_2026' => [
        'title' => 'Symfony security patches',
        'description' => 'Updated five Symfony components to 8.1.11 to address filesystem path, HTTP request and proxy handling, URL routing and YAML parser security advisories. Recreate application and agent containers with updated images, preserving storage and configuration. Dependency audits do not cover container images or automatically update running installations.',
    ],
    'exact_backup_filenames' => [
        'title' => 'Optional exact backup filenames',
        'description' => 'Backup jobs can opt into an exact filename template without the regular job/run prefix. The default remains uniquely prefixed; safety backups always keep their unique prefix. Token values are sanitized and filenames are length-limited, preserving valid literal template text. Exact names can overwrite other archives, including across jobs. Exact-mode retention depends on run history and verified destination/object identity; unknown or ambiguous objects are preserved. Update remote agents before use.',
    ],
    'sftp_host_key_approval' => [
        'title' => 'Explicit approval for discovered SFTP host keys',
        'description' => 'Unpinned SSH/SFTP endpoints automatically show a separate candidate key and TOFU fingerprint. Approve and save explicitly to trust the chosen key; existing pins are never silently replaced and failed discovery is not retried in the background. Compare fingerprints through an independent trusted channel. Advanced manual entry remains available. The new saved-destination approval API checks the endpoint and previous fingerprint, saves exactly the submitted key without another network probe, and audits fingerprints without credentials.',
    ],
    'sftp_backup_host_verification' => [
        'title' => 'Pinned server identity required for SFTP backups',
        'description' => 'SFTP destination tests and backup uploads now require a valid host-key pin. VolumeVault passes the public key to Offen 2.50.1 or newer. Before applications are stopped, missing or invalid pins are rejected, full public keys are normalized offline, and SHA256 fingerprint pins are resolved by an unauthenticated probe against the saved fingerprint, without automatic trust. Offen rejects any server identity mismatch during upload. OpenSSH and bare base64 keys are supported. For existing destinations without a pin, fetch the server key, compare its fingerprint through an independent trusted channel, save and test. Discovery alone is trust on first use. Listing and restore downloads retain optional pinning.',
    ],
    'dependency_security_october_31_2026' => [
        'title' => 'JavaScript dependency security fixes',
        'description' => 'Updated follow-redirects and the Vue test tooling dependencies glob and minimatch to fix credential forwarding and denial-of-service advisories. Full Composer and npm audits report no known vulnerabilities in the locked dependencies at the time of this update. Container images and running installations are not covered by these audits.',
    ],
    'agent_http_transport_compatibility' => [
        'title' => 'Restored agent connections after HTTP client updates',
        'description' => 'Fixed HTTP transport options that could prevent agents from connecting after a dependency update. Certificate and hostname verification and the TLS 1.2 minimum remain enforced. Update the agent image while keeping its existing storage volume and configuration; enrollment again is not required.',
    ],
    'dependency_maintenance_october_2026' => [
        'title' => 'Updated application dependencies',
        'description' => 'Updated PHP and JavaScript dependencies within compatible version constraints, including symfony/mime 8.1.10 to fix CVE-2026-45070, an email header injection vulnerability involving MIME parameter names. Composer and npm audits report no known vulnerabilities in the locked dependencies at the time of this update. This does not audit container images or update running installations. Recreate the application and agent containers with updated images, preserving storage volumes and configuration.',
    ],
    'php_security_container_rebuilds' => [
        'title' => 'PHP security baseline for container images',
        'description' => 'Application and agent builds now require PHP 8.5.12 or newer. Container publication pulls fresh base images and supports manual rebuilds after upstream security updates. Recreate the application and agent containers with corrected VolumeVault images to apply the update; running containers are not updated automatically.',
    ],
    'dependency_maintenance_refresh' => [
        'title' => 'Dependency maintenance updates',
        'description' => 'PHP and JavaScript dependencies have been refreshed within the existing version constraints. Composer and npm audits report no known vulnerabilities in the locked versions at the time of this update.',
    ],
    'global_environment_navigation' => [
        'title' => 'Compact navigation with a global environment selector',
        'description' => 'The responsive single-line header includes a themed environment dropdown beside the logo, a Backups menu for jobs and groups, and an alert bell with a counter beside the compact account avatar. Choosing a host or all environments saves the server-side session preference through a native, CSRF-protected HTTP POST, followed by a 303 redirect and full Dashboard reload. Normal navigation still uses Inertia; Back/Forward and BFCache restoration refresh from the server, not stale SPA state. Unsaved editable forms require confirmation before switching: cancel keeps the draft without a POST; proceed discards it and opens the Dashboard, without transferring the draft. A docker_host_id URL parameter filters only that request and never saves the preference; only the header POST saves it. Execution source/target choices never change implicitly; the API remains stateless. Native Laravel session blocking prevents older session data from overwriting the selection. Use server-side sessions and an atomic-lock cache (database by default, or file/redis); cookie-only sessions are unsupported. The lock lease is 300 seconds, released when the request finishes, with the normal 10-second lock wait.',
    ],
    'native_tailwind_styles' => [
        'title' => 'Native Tailwind 4 styling',
        'description' => 'The interface now uses native Tailwind 4 utilities and explicit light/dark colors instead of Tailwind 3 compatibility overrides, with updated form spacing and accessible focus states.',
    ],
    'consistent_page_background' => [
        'title' => 'Consistent page backgrounds',
        'description' => 'The shared background now stays consistent across pages and while scrolling, regardless of content height, in both light and dark themes.',
    ],
    'dependency_security_updates' => [
        'title' => 'Dependency security updates',
        'description' => 'Updated PHP and JavaScript dependencies to address known security advisories. The interface now requires Safari 16.4+, Chrome 111+ or Firefox 128+ following the Tailwind CSS 4 upgrade.',
    ],
    'container_image_publication_recovery' => [
        'title' => 'Restored container image publication',
        'description' => 'Fixed service registration for the updated S6 base image so container images can build and start the queue workers, scheduler and agent TLS service correctly.',
    ],
    'agent_outage_recovery' => [
        'title' => 'Recover work interrupted by unavailable agents',
        'description' => 'Stalled remote operations now fail after a configurable deadline or agent revocation/re-enrollment, freeing unused relay capacity without replaying work. Remote cleanup remains protected. A configurable offline-agent alert is enabled by default.',
    ],
    'count_based_backup_retention' => [
        'title' => 'Working count-based backup retention',
        'description' => 'VolumeVault now deletes the oldest archives exceeding a job’s retention count after a successful backup. New archives are identified per job so shared destinations remain safe; older unscoped archives are preserved. Destination credentials must allow listing and deletion. Update remote agents to use this feature.',
    ],
    'agent_transport_isolation' => [
        'title' => 'Isolated agent TLS transport',
        'description' => 'With agents enabled, port 8080 serves the web interface and public API but rejects /agent/v1 and its descendants. The TLS listener on port 8443 serves only /agent/v1/*; all other paths, including health checks and static assets, return 404. Host port remapping remains supported. Use direct TLS or TCP passthrough and restrict agent port access to Docker host IPs or networks as defense in depth.',
    ],
    'public_api_health' => [
        'title' => 'Public API health check',
        'description' => 'Monitor HTTP application availability through the public /api/v1/health endpoint, documented in OpenAPI. It does not check Docker, workers or backup destinations; /up remains available.',
    ],
    'api_token_display_after_creation' => [
        'title' => 'New API tokens are displayed after creation',
        'description' => 'The newly created API token now appears immediately so you can copy it before leaving the page.',
    ],
    'remote_agent_execution' => [
        'title' => 'Multi-host backups with agents',
        'description' => 'Manage backups and restores across multiple Docker hosts from one interface, including groups, stacks, labels and destinations. Choose hybrid mode to keep local execution or orchestrator mode without local Docker access.',
    ],
    'cross_host_archive_relay' => [
        'title' => 'Restore a local archive on another host',
        'description' => 'Restore locally stored backups into a new volume on another host through an encrypted transfer via the orchestrator. The original archive is preserved.',
    ],
    'restore_volume_ownership' => [
        'title' => 'Volume protection during restores',
        'description' => 'The restore verifies that it owns the new volume before writing to it. If the restore fails, the target volume is retained for inspection and manual removal if needed.',
    ],
    'dropbox_safety_backup_validation' => [
        'title' => 'Reject unsupported Dropbox safety backups before restore',
        'description' => 'In-place restores now reject a requested safety backup before queuing when the job’s current destination is Dropbox. The restore form explains the limitation and preserves your choice until you explicitly change it.',
    ],
    'dropbox_restore_identity_and_archive_ordering' => [
        'title' => 'Safer Dropbox restores and corrected archive ordering',
        'description' => 'Offen uploads do not expose a verifiable exact Dropbox file ID to VolumeVault, and asynchronous metadata processing never resolves identity by filename because the file may have been replaced. Even newly successful Dropbox backups without a proven file ID remain unverifiable for restoration from run history. Archives on Docker volume destinations are now correctly listed newest first.',
    ],
    'secure_local_archive_reads' => [
        'title' => 'Safer local archive reads',
        'description' => 'Local restore downloads now pin the archive root, refuse symlink traversal, and publish complete files atomically without deleting existing targets on failure.',
    ],
    'durable_queued_run_dispatch' => [
        'title' => 'Reliable queued run dispatch',
        'description' => 'Queued backups, restores, and backup groups now carry a persisted dispatch lease and are automatically redispatched when an initial queue handoff is lost, without duplicating an execution already claimed by a worker. An asynchronous queue connection is required; the sync driver is rejected because it cannot durably release lock-contending jobs.',
    ],
    'durable_terminal_notifications' => [
        'title' => 'Durable completion notifications',
        'description' => 'Backup, restore, and backup-group completion notifications are now retried independently per channel after a run finishes, so temporary notification or worker failures no longer silently lose a terminal result.',
    ],
    'backup_run_snapshots' => [
        'title' => 'Reliable backup run history',
        'description' => 'Backup runs now retain their original source, destination and archive filename, so queued execution, archive metadata, volume history and restores from historical runs stay correct when a backup job is edited later.',
    ],
    'backup_job_sorting' => [
        'title' => 'Sortable backup jobs',
        'description' => 'Backup jobs can now be sorted by name, next scheduled run, or last run in either direction. Sorting works across the full paginated list, remains in the URL, and is also available through the API.',
    ],
    'backup_run_live_updates' => [
        'title' => 'Live backup run updates',
        'description' => 'Backup run detail pages now refresh automatically while they remain open, keeping status, timing, errors, logs and archive details up to date without a manual page reload.',
    ],
    'ssh_private_key_backup_fix' => [
        'title' => 'SFTP backups with private keys',
        'description' => 'SFTP backups can now authenticate with an uploaded SSH private key and no password. VolumeVault securely copies the key into the temporary Offen backup container and removes it after the run.',
    ],
    'ssh_destination_update_fix' => [
        'title' => 'Reliable SFTP destination updates',
        'description' => 'Existing SFTP destinations can now be updated when their SSH host is a hostname or IP address. Validation errors for SFTP settings and credentials are also shown beside the affected fields.',
    ],
    'docker_tcp_backup_network' => [
        'title' => 'Docker TCP proxy network for backups',
        'description' => 'Backups can now reach a Docker TCP socket proxy addressed by its Docker network service name. Set VOLUMEVAULT_DOCKER_NETWORK to the engine-visible user-defined network, and VolumeVault attaches temporary Offen backup containers to it.',
    ],
    'docker_label_backups' => [
        'title' => 'Docker label managed backups',
        'description' => 'Running containers can now declare one or more scheduled volume backups through Docker labels. Administrators configure trusted global defaults in VolumeVault, while labels may override non-secret settings. Generated jobs remain visible and operational but read-only, and are safely disabled when their declaration disappears or conflicts with manual configuration.',
    ],
    'docker_tcp_endpoint' => [
        'title' => 'Docker TCP endpoint support',
        'description' => 'VolumeVault can now use a Docker TCP endpoint, such as a socket proxy for the same Docker engine, through DOCKER_HOST=tcp://host:port. Docker commands and temporary Offen backup containers use the configured endpoint. Remote Docker hosts are not supported, and TCP access remains root-equivalent and must be kept on a trusted private network.',
    ],
    'orphaned_backup_recovery' => [
        'title' => 'Reliable interrupted backup recovery',
        'description' => 'VolumeVault now detects backup containers orphaned by an application restart, stops them safely, marks their runs and parent groups as failed, releases their locks, and restarts application containers left stopped by the interrupted backup. Backup jobs and groups no longer remain blocked indefinitely after this failure.',
    ],
    'backup_group_detail_page' => [
        'title' => 'Backup group detail page',
        'description' => 'Backup groups now have a read-only detail page, available to every user, that shows the group\'s schedule, members, aggregated run history and last successful backup size. Opening a group from the list, from the dashboard\'s groups-in-error widget, or from a group run\'s back-to-group link now leads to this page instead of the admin-only edit form. Administrators still have the run, pause, resume, edit and delete actions there, and the group run history moved to this page from the edit form, which is now a pure form.',
    ],
    'mobile_header_actions' => [
        'title' => 'Cleaner mobile header actions',
        'description' => 'Dashboard customization and creation actions on list pages now use compact icon buttons beside the page title on mobile, while keeping the full text buttons on larger screens.',
    ],
    'group_backup_size_reporting' => [
        'title' => 'Group backup size reporting',
        'description' => 'Backup group runs now report the total size of their member archives. A new optional dashboard widget, "Last successful group backup size", can be enabled from the dashboard\'s Customize panel, and the aggregated size also appears on recent group runs and in each group\'s run history. Through the API, group runs expose total_backup_size_bytes and the dashboard adds a last_successful_group_backup_size stat. Sizes may appear with a short delay after a run finishes, because each member archive\'s size is recorded asynchronously.',
    ],
    'inclusive_backup_filter' => [
        'title' => 'Include-only backup filtering',
        'description' => 'Backup jobs can now keep only the folders or files you list instead of only excluding some. Choose "Include only" on the job form and enter a comma-separated list of paths relative to the backup source root (for example "Backups, config/app.conf"); everything else is skipped, keeping archives small. The advanced regex exclude mode is still available, and include-only jobs can also be created through the API.',
    ],
    'grouped_backup_jobs' => [
        'title' => 'Grouped backup jobs',
        'description' => 'Back up several volumes as a single scheduled operation: a backup group owns the schedule and notifications, and jobs are attached to it from the backup job form. The group sends one start notification and one success/fail notification for all its volumes — ideal for a single dead man\'s switch monitor — and you can choose whether a failing volume stops the run or the group continues and still reports the failure. Backup groups are also available through the API.',
    ],
    'user_date_format_preference' => [
        'title' => 'Per-user date format preference',
        'description' => 'Each user can now choose the regional format used to display dates from their profile. For example, English users can keep the interface in English while switching date displays from US month/day order to Australian or UK day/month order. The application timezone still controls which local time is shown.',
    ],
    'trusted_2fa_device_password_revocation' => [
        'title' => 'Trusted 2FA devices revoked on password changes',
        'description' => 'Changing or resetting a user password now revokes that user\'s trusted 2FA devices. Existing trusted-device records are cleared during the update, so browsers must pass the 2FA challenge again before they can be trusted.',
    ],
    'installation_save_two_factor_reencryption' => [
        'title' => '2FA secrets re-encrypted during installation import',
        'description' => 'Installation save imports now re-encrypt user TOTP secrets and recovery codes with the new instance APP_KEY, matching destinations and notifications and preventing 2FA lockouts after migration.',
    ],
    'docker_volume_destinations' => [
        'title' => 'Docker volume destinations',
        'description' => 'A new "Docker volume" destination backs up to a named Docker volume — any driver, including NFS or other network shares. Declare the volume in your Compose file and VolumeVault mounts it by name into the temporary backup container, so backups, restores, listing and storage usage all work without sharing a host path with VolumeVault. If the volume no longer exists, the destination fails with a clear error instead of silently writing to an empty, freshly created volume.',
    ],
    'webhook_notifications' => [
        'title' => 'Webhook notifications',
        'description' => 'A new "Webhook" notification channel calls your own URLs on backup and restore events. Set a different URL for each action — start, success and failure — and VolumeVault calls the matching one when a backup or restore starts, succeeds, or fails. Fill any subset; set the channel level to "Every backup and restore run" to also send the start and success URLs. It makes integrating with uptime and dead man\'s switch monitors straightforward. Notification channels can now also be updated through the API.',
    ],
    'backup_start_notifications' => [
        'title' => 'Backup start notifications',
        'description' => 'Backups now send a notification when a run starts, not only when it finishes, matching the start notifications restores already send. Start messages go to channels set to receive every run; error-only channels are unaffected. Monitoring services can use it to measure how long a backup takes.',
    ],
    'unencrypted_smtp_notifications' => [
        'title' => 'Support for unencrypted SMTP servers',
        'description' => 'SMTP notification channels can now deliver to servers that do not use encryption. A new "SMTP server is unencrypted" option on the notification form turns off TLS and STARTTLS so VolumeVault can reach a trusted local SMTP relay that would otherwise reject the connection with an "unencrypted connection" error. Encrypted delivery stays the default and is unchanged.',
    ],
    'optional_two_factor_auth' => [
        'title' => 'Optional two-factor authentication',
        'description' => 'You can now protect your account with optional two-factor authentication based on a time-based one-time password (TOTP). Enable it from your profile by scanning a QR code with an authenticator app such as Google Authenticator or Authy, then confirming with a generated code. Once enabled, signing in asks for a six-digit code right after your password. A set of single-use recovery codes is provided in case you lose access to your authenticator app, and administrators can reset two-factor authentication for any user from the Users page. On the code screen you can also mark a browser as trusted to skip the code — never the password — for the next 30 days.',
    ],
    'backup_initiator_tracking' => [
        'title' => 'Track who triggered each backup',
        'description' => 'Backups now record which user started them. Manual runs (from the UI or the API) and whole-stack backups are attributed to the signed-in user, the safety backup taken before an in-place restore inherits the user who launched the restore, and scheduled runs stay unattributed. The initiator appears in the job\'s run history and on the backup run details, is included in backup notifications, and is available as a new {{ user }} token for custom notification templates.',
    ],
    'restore_history_on_job' => [
        'title' => 'Restore history on backup jobs',
        'description' => 'Each backup job page now splits its history into two tabs: "Run history" lists the job\'s backups, and a new "Restore history" tab lists every restore performed for that job — with status, mode, source and target volumes, start time, duration, and a link to the full restore details. Both tabs are now paginated, so long histories are no longer capped at 50 rows.',
    ],
    'restore_in_place_modes' => [
        'title' => 'In-place restore modes',
        'description' => 'The restore wizard can now restore a backup straight back into its source Docker volume. "Restore in place" wipes and replaces the volume after you retype its name to confirm; "Safe in-place restore" also stops the containers using the volume during the restore and restarts them afterwards. The backup picker now defaults to the selected job\'s archives, adds name and date filters, flags the latest archive, and a "Restore this backup" button opens the wizard straight from a backup run. Both in-place modes can optionally back up the volume\'s current contents before overwriting it, and the restore is aborted if that safety backup fails.',
    ],
    'restore_notifications' => [
        'title' => 'Restore notifications',
        'description' => 'VolumeVault now notifies you when a restore starts, succeeds, or fails, reusing the notification channels already configured on the backup job. Start and success messages are sent to channels set to receive every run, while failures reach every channel. A notification problem never interrupts the restore itself.',
    ],
    'stack_bulk_backup' => [
        'title' => 'Back up a whole stack at once',
        'description' => 'The Stacks page can now back up an entire stack in one click. Fully configured stacks get a "Run all jobs" button that queues a run for every job; stacks with uncovered volumes get a "Back up stack" dialog that creates a daily (or custom) backup job for each volume without one, then queues a run for the whole stack. The same operation is available through the API (POST /stacks/backup).',
    ],
    'busybox_restore_tar_compat' => [
        'title' => 'Compatible restore extraction',
        'description' => 'Restores to a new Docker volume no longer pass GNU-only tar options and now stream the archive into the restore container, so extraction works with BusyBox tar and containerized deployments whose storage lives in a Docker volume.',
    ],
    'stable_stack_volume_search' => [
        'title' => 'Stable stack and volume search',
        'description' => 'Typing in the stack or volume search now keeps the filter active instead of resetting after the URL is synchronized.',
    ],
    'backup_archive_name_templates' => [
        'title' => 'Custom backup archive names',
        'description' => 'Backup jobs can now define an archive name template using tokens such as {name}, {source}, {id}, {year}, {month}, {day}, and {time}. Existing jobs keep the previous volumevault-source-run-id naming until a template is configured, and the form warns when a template may overwrite earlier archives.',
    ],
    'russian_translation_revisions' => [
        'title' => 'Refined Russian interface text',
        'description' => 'Russian interface translations received additional wording fixes for better consistency and readability. Thanks to @artyomboyko for the translation contribution.',
    ],
    'complete_i18n_coverage' => [
        'title' => 'More complete interface translations',
        'description' => 'Many interface texts that were still shown in English — including the API tokens and installation-save pages — are now fully translated. All nine languages were synchronized and the missing translations filled in, so non-English users no longer see untranslated labels, buttons, and messages.',
    ],
    'reliable_run_logs' => [
        'title' => 'More reliable run logs',
        'description' => 'Backup and restore run logs are now appended atomically, so concurrent writers (for example a failed-job handler firing while a run finishes) can no longer overwrite each other\'s output. Log truncation is also UTF-8 aware, so trimmed logs stay valid and no longer break the run details view.',
    ],
    'stale_run_liveness_reconcile' => [
        'title' => 'Faster recovery of interrupted backups',
        'description' => 'Runs left stuck after a worker crash, timeout or restart are now recovered much faster. The reconciler checks whether the backup container is still alive instead of waiting a fixed delay, so dead runs are failed within minutes while genuinely long backups are left untouched. Recovery also runs automatically on container startup, restarting any application containers left stopped by an interrupted backup.',
    ],
    'local_destination_listing_cap' => [
        'title' => 'Bounded local destination listings',
        'description' => 'Listing backups on a local filesystem destination is now capped at 1000 entries, matching the other storage providers, so a destination with a very large archive directory no longer loads its whole tree into a single response.',
    ],
    'per_job_schedule_timezone' => [
        'title' => 'Per-job schedule timezone',
        'description' => 'Each backup job can now define its own timezone, so a schedule like "daily at 02:00" runs at 02:00 local time instead of in the global application timezone. Leave it on "Application default" to keep the previous behaviour.',
    ],
    'http_security_headers' => [
        'title' => 'HTTP security headers',
        'description' => 'Responses now include defense-in-depth security headers (X-Frame-Options, X-Content-Type-Options and Referrer-Policy), plus HSTS when served over HTTPS. Plain-HTTP and LAN deployments are unaffected — no request is ever forced from HTTP to HTTPS.',
    ],
    'local_destination_path_error_feedback' => [
        'title' => 'Clearer local destination path errors',
        'description' => 'Creating a local filesystem destination now surfaces path validation errors directly in the form — such as a path blocked by the host path allowlist — instead of silently returning to the create page.',
    ],
    'russian_translation_consistency' => [
        'title' => 'Refined Russian translations',
        'description' => 'Russian interface text was updated for better consistency, and the Russian translator glossary was moved out of the shipped locale files into dedicated project documentation. This keeps the bundled language resources cleaner while preserving the glossary for contributors. Thanks to @artyomboyko for the translation contribution.',
    ],
    'customizable_dashboard' => [
        'title' => 'Customizable dashboard',
        'description' => 'You can now choose which dashboard widgets to show and in which order. Click "Customize" on the dashboard to hide or show any statistic card or section, drag them to reorder, then click "Done" to save. Each user keeps their own layout, and "Reset to defaults" restores the original arrangement.',
    ],
    'self_container_backup_guard' => [
        'title' => 'VolumeVault no longer stops its own container during a backup',
        'description' => 'When a backup job has "stop containers before backup" enabled and targets a volume that the VolumeVault container itself also mounts, VolumeVault no longer stops its own container - which would have killed the running backup. The container is auto-detected from its hostname and cgroup; set VOLUMEVAULT_CONTAINER_ID or VOLUMEVAULT_CONTAINER_NAME if autodetection is unreliable (custom hostname or host networking).',
    ],
    'host_path_stop_containers' => [
        'title' => 'Stop selected containers for host path backups',
        'description' => 'Host path backup jobs can now stop containers before the backup and restart them afterwards, just like Docker volume jobs already could. Because a host path cannot be mapped to containers automatically, you pick them by name in the job form. The selection is stored by name so it survives container recreation; containers that no longer exist or are already stopped are skipped, and VolumeVault never stops its own container.',
    ],
    'ssrf_destination_guard' => [
        'title' => 'Private-IP backup destinations are now guarded (SSRF)',
        'description' => 'VolumeVault now refuses by default to connect to a backup destination whose host resolves to a private, loopback or link-local address (including the cloud metadata endpoint 169.254.169.254). This only affects destinations on a private IP, such as a LAN NAS or self-hosted S3/MinIO - cloud destinations on a public URL are unaffected. Scheduled backups still run, but the destination test, restore (listing and download) and the storage-quota alert are blocked until you list the destination\'s range in VOLUMEVAULT_SSRF_ALLOWED_IPS (comma-separated CIDRs, e.g. 192.168.1.0/24). Notification channels are not guarded.',
    ],
    'host_path_allowlist_fail_closed' => [
        'title' => 'Host path allowlist is now fail-closed',
        'description' => 'VOLUMEVAULT_HOST_PATH_ALLOWLIST now denies by default: when it is empty, host-path backup sources and local destinations are refused instead of any path being allowed. The same allowlist now also protects local destinations, and paths are re-checked at run time to block symlink swaps. Existing installations that relied on the previous open default must list their paths - run "php artisan volumevault:host-path-allowlist:audit" for the exact value to set.',
    ],
    'auth_rate_limiting' => [
        'title' => 'Rate-limited sign-in and password reset',
        'description' => 'Sign-in and password-reset requests are now rate-limited to 5 attempts per minute, slowing down brute-force attempts against the admin password. Going over the limit returns a temporary "too many requests" response that clears after a minute.',
    ],
    'restore_input_hardening' => [
        'title' => 'Stricter restore and backup input validation',
        'description' => 'The backup selected for a restore must now match the destination listing, blocking path-traversal keys such as "../../etc/passwd". Docker volume names are limited to safe characters, and restore extraction is confined so a forged archive cannot write outside the target volume.',
    ],
    'sftp_host_key_pinning' => [
        'title' => 'SSH host key pinning for SFTP destinations',
        'description' => 'SSH/SFTP destinations can now pin the server host key to block man-in-the-middle attacks. Use the "Fetch key from server" button - or the new POST /api/v1/destinations/host-key endpoint - to trust the key a server presents, or paste a host key or SHA256 fingerprint. The key is verified before any credentials are sent, for VolumeVault\'s own SFTP operations (test, listing, restore). Leaving it empty keeps the previous behaviour.',
    ],
    'api_token_expiration' => [
        'title' => 'API tokens now expire by default',
        'description' => 'API tokens now expire 60 days after creation by default, limiting the impact of a leaked token. Existing tokens older than this stop working after the upgrade and must be recreated. Set SANCTUM_TOKEN_EXPIRATION (in minutes) to change the window, or to null to keep non-expiring tokens. A per-token expiry can only shorten this window, never extend it.',
    ],
    'alert_check_isolation' => [
        'title' => 'More resilient alert checks',
        'description' => 'A single alert rule that errors out no longer stops the other rules from being checked. Each rule is now evaluated independently and failures are logged, so one misbehaving check can no longer silently disable your remaining alerts.',
    ],
    'restore_volume_cleanup' => [
        'title' => 'Cleaner retries after a failed restore',
        'description' => 'When a restore fails after creating its target volume, VolumeVault now removes the partially-created volume so the next retry starts clean instead of being blocked by an "already exists" error.',
    ],
    'schedule_drift_prevention' => [
        'title' => 'More reliable backup scheduling',
        'description' => 'Scheduled backups no longer skip an occurrence when a worker falls behind. The next run is now anchored to the planned slot instead of the previous run\'s finish time, so a slow or delayed run can no longer cause the schedule to drift.',
    ],
    'destination_usage_efficiency' => [
        'title' => 'More efficient destination storage usage',
        'description' => 'Storage usage for backup destinations is now measured by streaming through the objects instead of loading the whole listing into memory, and SFTP connections are always closed afterwards. Destinations holding many backups are measured more reliably, without exhausting memory or leaking connections.',
    ],
    'run_log_integrity' => [
        'title' => 'More reliable run logs',
        'description' => 'Backup and restore run logs are now appended atomically, so concurrent updates - such as an error message and a container-restart notice - no longer overwrite each other. Logs are also capped in size, keeping the most recent output instead of growing without limit.',
    ],
    'stale_run_reconciliation' => [
        'title' => 'Automatic recovery of interrupted runs',
        'description' => 'Backup and restore runs interrupted by a worker crash, timeout, or restart are now automatically marked as failed instead of staying stuck, so scheduled backups keep running. Application containers stopped for a backup are also restarted automatically if a crash left them down.',
    ],
    'advanced_alerting' => [
        'title' => 'Advanced alerting',
        'description' => 'VolumeVault can monitor backup jobs for stale backups, repeated failures, long-running error states, and unusual archive sizes.',
    ],
    'destination_storage_limit_alerts' => [
        'title' => 'Destination storage limit alerts',
        'description' => 'Backup destinations can now define absolute warning and critical storage thresholds with dedicated alert notification channels.',
    ],
    'mobile_navigation_redesign' => [
        'title' => 'Improved mobile navigation',
        'description' => 'The mobile header now uses a compact menu button and a structured navigation panel instead of stacking every link in the header.',
    ],
    'keyboard_shortcuts' => [
        'title' => 'Keyboard shortcuts',
        'description' => 'On desktop, use Ctrl+K for quick navigation, g-prefixed shortcuts for views, and / to focus list search.',
    ],
    'in_app_update_summaries' => [
        'title' => 'In-app update summaries',
        'description' => 'VolumeVault can now show users what changed after an application update.',
    ],
    'available_update_checks' => [
        'title' => 'Available update checks',
        'description' => 'VolumeVault can now indicate when a newer GitHub release is available.',
    ],
    'backup_job_detail_deletion' => [
        'title' => 'Backup job detail deletion',
        'description' => 'Backup jobs can now be deleted directly from their detail page.',
    ],
    'per_job_notification_channels' => [
        'title' => 'Per-job notification channels',
        'description' => 'Backup jobs can now choose which active notification channels receive their results.',
    ],
    'notification_defaults_migration' => [
        'title' => 'Notification defaults migration',
        'description' => 'This release adds notification settings to backup jobs and default-channel tracking to notification channels.',
    ],
    'host_path_backup_sources' => [
        'title' => 'Host path backup sources',
        'description' => 'Admins can back up selected directories from the Docker host alongside Docker volumes.',
    ],
    'host_path_safety_controls' => [
        'title' => 'Host path safety controls',
        'description' => 'Host paths are mounted read-only and can be restricted with VOLUMEVAULT_HOST_PATH_ALLOWLIST.',
    ],
    'stack_backup_coverage' => [
        'title' => 'Stack backup coverage',
        'description' => 'Docker volumes are grouped by Compose or Swarm stack with backup coverage states.',
    ],
    'backup_archive_metadata' => [
        'title' => 'Backup archive metadata',
        'description' => 'Successful runs can now show archive keys and sizes when destination metadata is available.',
    ],
    'trusted_proxy_support' => [
        'title' => 'Trusted proxy support',
        'description' => 'VolumeVault can trust configured reverse proxies so generated URLs use the public HTTPS scheme.',
    ],
    'cleaner_docker_volume_sync' => [
        'title' => 'Cleaner Docker volume sync',
        'description' => 'Sync now removes stale missing volume records that are no longer referenced by backup jobs.',
    ],
    'list_search_and_filters' => [
        'title' => 'List search and filters',
        'description' => 'Volumes and backup jobs gained search, filters, and a searchable volume selector.',
    ],
    'php_85_container_runtime' => [
        'title' => 'PHP 8.5 container runtime',
        'description' => 'The container moved to the ServerSideUp PHP 8.5 runtime with supervised queue and scheduler services.',
    ],
    'first_stable_release' => [
        'title' => 'First stable release',
        'description' => 'VolumeVault launched with scheduled backups, safe restores, encrypted destinations, notifications, users, API tokens, and installation saves.',
    ],
    'pagination_with_user_preference' => [
        'title' => 'Paginated lists with per-page preference',
        'description' => 'All list views now support pagination with configurable items per page (10, 20, 50, 100, or All). You can set your default in Profile settings.',
    ],
    'dark_pagination_menu' => [
        'title' => 'Dark pagination menu',
        'description' => 'The items-per-page dropdown now keeps a dark theme palette when its menu is open, improving contrast in paginated list views.',
    ],
    'filter_toolbar_action_buttons' => [
        'title' => 'Refreshed primary buttons',
        'description' => 'Primary action buttons now share the same outlined sky style in both light and dark mode across the application.',
    ],
    'shareable_filter_urls' => [
        'title' => 'Shareable filter URLs',
        'description' => 'List filters on Volumes, Stacks, Backup Jobs, and Alerts are now reflected in the URL so you can copy and share filtered views directly.',
    ],
    'safer_default_environment_settings' => [
        'title' => 'Safer default environment settings',
        'description' => '.env.example now defaults new deployments to APP_ENV=production and APP_DEBUG=false. It also adds guidance for SESSION_SECURE_COOKIE so HTTPS deployments can enable secure cookies without accidentally breaking HTTP-only setups.',
    ],
    'trusted_proxy_host_hardening' => [
        'title' => 'Trusted proxy host hardening',
        'description' => 'Trusted proxy handling now ignores forwarded host and prefix headers and password reset links are generated from APP_URL to prevent poisoned links.',
    ],
];
