<?php
/**
 * LINUXORA — Command docs: 11 Services & Systemd.
 * systemctl, service, journalctl, systemd-analyze, timedatectl
 * (journalctl is cross-listed in Logs & Troubleshooting)
 */

return array (
  'systemctl' => 
  array (
    'name' => 'systemctl',
    'cat' => 'systemd',
    'sub' => 'managing-services',
    'level' => 'intermediate',
    'tagline' => 'Control the systemd init system and services',
    'overview' => 
    array (
      0 => '<p><code>systemctl</code> is the control panel of systemd — PID 1 on every modern distribution. It starts, stops, restarts and enables services; inspects their status and logs; manages targets (system states) and timers. If you administer Linux servers, this is the command you type most.</p>',
      1 => '<p>The daily trio: <code>status</code> (what is happening), <code>restart</code> (apply changes), <code>enable --now</code> (make a service persistent and running). The unit vocabulary: .service (daemons), .timer (scheduled units), .target (states like multi-user), .socket (activation on connection).</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Check, start, stop and restart services</p>',
      1 => '<p>Enable services at boot (and disable them)</p>',
      2 => '<p>Diagnose failed services</p>',
      3 => '<p>Manage timers, targets and the system state</p>',
    ),
    'syntax' => 'systemctl [OPTIONS] COMMAND [UNIT...]',
    'params' => 
    array (
      0 => 
      array (
        'f' => 'status UNIT',
        'd' => 'State, PID, recent log lines — the first diagnostic.',
        'e' => 'systemctl status nginx',
      ),
      1 => 
      array (
        'f' => 'start / stop / restart',
        'd' => 'One-shot lifecycle operations. restart = stop+start (use reload for config-only refresh when supported).',
        'e' => 'sudo systemctl restart nginx',
      ),
      2 => 
      array (
        'f' => 'reload',
        'd' => 'Re-read configuration without dropping connections (if the unit supports ExecReload).',
        'e' => 'sudo systemctl reload nginx',
      ),
      3 => 
      array (
        'f' => 'enable [--now]',
        'd' => 'Start at boot; --now also starts immediately.',
        'e' => 'sudo systemctl enable --now nginx',
      ),
      4 => 
      array (
        'f' => 'disable',
        'd' => 'Stop starting at boot.',
        'e' => 'sudo systemctl disable nginx',
      ),
      5 => 
      array (
        'f' => 'is-active / is-enabled',
        'd' => 'Exit-code checks for scripts.',
        'e' => 'systemctl is-active ssh',
      ),
      6 => 
      array (
        'f' => 'list-units --failed',
        'd' => 'All failed units — the after-boot audit.',
        'e' => 'systemctl --failed',
      ),
      7 => 
      array (
        'f' => 'list-timers',
        'd' => 'Scheduled systemd timers: next and last run.',
        'e' => 'systemctl list-timers',
      ),
      8 => 
      array (
        'f' => 'mask / unmask',
        'd' => 'Forbid a unit from starting at all (stronger than disable).',
        'e' => 'sudo systemctl mask apache2',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'The diagnostic loop',
        'c' => 'systemctl status nginx --no-pager -l | head -12',
        'o' => 
        array (
          0 => '$ systemctl status nginx --no-pager -l | head -12',
          1 => '● nginx.service - A high performance web server',
          2 => '     Loaded: loaded (/usr/lib/systemd/system/nginx.service; enabled; preset: enabled)',
          3 => '     Active: active (running) since Sat 2026-11-15 08:41:02 UTC; 6h ago',
          4 => '   Main PID: 811 (nginx)',
          5 => '      Tasks: 3 (limit: 18772)',
          6 => '     Memory: 12.4M',
          7 => '        CPU: 1.204s',
          8 => '     CGroup: /system.slice/nginx.service',
          9 => '             ├─811 "nginx: master process /usr/sbin/nginx"',
          10 => '             └─812 "nginx: worker process"',
          11 => '',
          12 => 'Nov 15 08:41:02 ws systemd[1]: Started nginx.service.',
        ),
        'x' => 'Five answers in one screen: enabled at boot, running for 6 hours, master + worker processes with PIDs, memory footprint, and the last log lines. This output IS the standard “is it healthy?” report.',
      ),
      1 => 
      array (
        't' => 'Enable and start in one step',
        'c' => 'sudo systemctl enable --now postgresql',
        'o' => 
        array (
          0 => '$ sudo systemctl enable --now postgresql',
          1 => 'Synchronizing state of postgresql.service ...',
          2 => 'Created symlink /etc/systemd/system/... → /usr/lib/systemd/system/postgresql.service.',
          3 => '$ systemctl is-active postgresql',
          4 => 'active',
        ),
        'x' => 'The --now flag is the modern shortcut: create the boot symlink AND start the service in one command — replacing the old “enable; start” two-step.',
      ),
      2 => 
      array (
        't' => 'Why did boot produce failures?',
        'c' => 'systemctl --failed',
        'o' => 
        array (
          0 => '$ systemctl --failed',
          1 => '  UNIT              LOAD   ACTIVE SUB    DESCRIPTION',
          2 => '● mnt-backup.mount loaded failed failed /mnt/backup',
          3 => '',
          4 => 'LOAD   = Reflects whether the unit definition was properly loaded.',
          5 => '1 loaded units listed.',
        ),
        'x' => 'One failed unit: a mount. From here: systemctl status mnt-backup.mount for the reason (usually a missing device or fstab typo), fix, then systemctl restart mnt-backup.mount.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'restart when reload suffices',
        'd' => 'Restarting drops every active connection (web server: users notice).',
        'f' => 'Try <code>systemctl reload UNIT</code> first — config-only refresh. If the unit does not support it, systemctl says so.',
      ),
      1 => 
      array (
        'm' => 'Editing unit files in /usr/lib',
        'd' => 'Package updates overwrite /usr/lib/systemd/system/*; your changes vanish.',
        'f' => '<code>sudo systemctl edit UNIT</code> — it creates the proper override in /etc/systemd/system/…d/ that survives upgrades.',
      ),
      2 => 
      array (
        'm' => 'stop vs disable confusion',
        'd' => 'stop affects NOW; disable affects BOOT. A stopped-but-enabled service returns after reboot.',
        'f' => 'To remove a service completely: <code>disable --now</code>.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'mask is a one-way trap for the unfamiliar: a masked unit cannot be started manually either. Remember <code>systemctl unmask</code> exists before you mask something essential.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'systemd — standard on all mainstream distributions.',
    ),
    'related' => 
    array (
      0 => 'journalctl',
      1 => 'service',
      2 => 'systemd-analyze',
      3 => 'timedatectl',
      4 => 'crontab',
    ),
    'tags' => 
    array (
      0 => 'systemd',
      1 => 'services',
      2 => 'boot',
      3 => 'init',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'systemctl — official man page',
        'u' => 'https://www.freedesktop.org/software/systemd/man/systemctl.html',
      ),
      1 => 
      array (
        't' => 'systemd.service — unit file reference',
        'u' => 'https://www.freedesktop.org/software/systemd/man/systemd.service.html',
      ),
    ),
    'popular' => true,
    'added' => '2026-09-01',
  ),
  'service' => 
  array (
    'name' => 'service',
    'cat' => 'systemd',
    'sub' => 'legacy',
    'level' => 'beginner',
    'tagline' => 'Legacy wrapper for init scripts (now redirecting to systemctl)',
    'overview' => 
    array (
      0 => '<p><code>service</code> is the pre-systemd way to control services: <code>service nginx restart</code> instead of systemctl. On every modern distribution it is a thin wrapper that translates to systemctl — but it remains universally available, works in minimal containers, and appears in a decade of documentation.</p>',
      1 => '<p>Use it when shell history and muscle memory demand it, or on systems where systemd is not running (containers, chroots). Otherwise, systemctl gives richer output and the full feature set.</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Start/stop/restart services with familiar syntax</p>',
      1 => '<p>Work in containers where systemctl cannot talk to PID 1</p>',
    ),
    'syntax' => 'service UNIT ACTION',
    'params' => 
    array (
      0 => 
      array (
        'f' => 'ACTION',
        'd' => 'start, stop, restart, reload, status — same verbs as systemctl.',
        'e' => 'sudo service ssh restart',
      ),
      1 => 
      array (
        'f' => '--status-all',
        'd' => 'List all services and their state.',
        'e' => 'service --status-all | head',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'Same operation, two eras',
        'c' => 'sudo service nginx status | head -4',
        'o' => 
        array (
          0 => '$ sudo service nginx status | head -4',
          1 => '● nginx.service - A high performance web server',
          2 => '     Loaded: loaded (/usr/lib/systemd/system/nginx.service; enabled)',
          3 => '     Active: active (running) since Sat 2026-11-15 08:41:02 UTC; 6h ago',
          4 => '# on a systemd host, this output IS systemctl status nginx',
        ),
        'x' => 'The wrapper forwarded to systemctl — identical output, identical effect. The service command costs nothing but adds nothing on systemd hosts.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'service on a systemd-less container',
        'd' => 'In containers without systemd, service runs the real init scripts — which may need the service installed, not just the wrapper.',
        'f' => 'In docker, prefer calling the daemon directly (nginx -t && nginx -s reload) or running systemd properly in the container.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'Some minimal images ship a stub service that silently does nothing — verify effects (ps, ss) after calling it on unfamiliar systems.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'Present everywhere; wraps systemctl on systemd systems, init scripts elsewhere.',
    ),
    'related' => 
    array (
      0 => 'systemctl',
      1 => 'journalctl',
    ),
    'tags' => 
    array (
      0 => 'services',
      1 => 'legacy',
      2 => 'init',
      3 => 'wrapper',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'man 8 service',
        'u' => 'https://man7.org/linux/man-pages/man8/service.8.html',
      ),
    ),
    'added' => '2026-10-10',
  ),
  'journalctl' => 
  array (
    'name' => 'journalctl',
    'cat' => 'systemd',
    'sub' => 'service-logs',
    'level' => 'intermediate',
    'tagline' => 'Read the systemd journal — all system logs in one place',
    'overview' => 
    array (
      0 => '<p><code>journalctl</code> queries the systemd journal: the unified, structured, indexed log store that collects output from every systemd service plus kernel messages. It replaces grepping /var/log/syslog with purpose-built filters: by unit, by boot, by time, by priority, by executable.</p>',
      1 => '<p>The high-value patterns: <code>-u UNIT</code> (one service), <code>-b</code> (this boot), <code>-b -1</code> (previous boot — the “why did it reboot” query), <code>-p err</code> (errors and worse), <code>-f</code> (follow live), <code>--since</code> (time windows).</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Read logs of a specific service</p>',
      1 => '<p>Investigate what happened before a crash or reboot</p>',
      2 => '<p>Follow logs live while testing</p>',
      3 => '<p>Filter the whole journal by time, priority, executable</p>',
    ),
    'syntax' => 'journalctl [OPTIONS]',
    'params' => 
    array (
      0 => 
      array (
        'f' => '-u UNIT',
        'd' => 'Only this unit\'s logs (repeatable, supports wildards: nginx*).',
        'e' => 'journalctl -u nginx',
      ),
      1 => 
      array (
        'f' => '-f, --follow',
        'd' => 'Stream new entries as they arrive — tail -f for the whole system.',
        'e' => 'journalctl -u app -f',
      ),
      2 => 
      array (
        'f' => '-b [N]',
        'd' => 'Current boot (-b), previous (-b -1), Nth boot back.',
        'e' => 'journalctl -b -1 -e',
      ),
      3 => 
      array (
        'f' => '-p PRIORITY',
        'd' => 'Filter by level: emerg, alert, crit, err, warning, info, debug.',
        'e' => 'journalctl -p err -b',
      ),
      4 => 
      array (
        'f' => '--since / --until',
        'd' => 'Time windows: "2026-11-15 09:00", "1 hour ago", "today".',
        'e' => 'journalctl --since "09:00" --until "09:15"',
      ),
      5 => 
      array (
        'f' => '-e',
        'd' => 'Jump to the end of the log — start reading the latest.',
        'e' => 'journalctl -u app -e',
      ),
      6 => 
      array (
        'f' => '-n N',
        'd' => 'Show only the last N lines.',
        'e' => 'journalctl -n 50 -u ssh',
      ),
      7 => 
      array (
        'f' => '-k, --dmesg',
        'd' => 'Kernel messages only (same as dmesg).',
        'e' => 'journalctl -k -b',
      ),
      8 => 
      array (
        'f' => '--disk-usage',
        'd' => 'How much space the journal consumes.',
        'e' => 'journalctl --disk-usage',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'Why is my service failing?',
        'c' => 'journalctl -u myapp.service -n 15 --no-pager',
        'o' => 
        array (
          0 => '$ journalctl -u myapp.service -n 15 --no-pager',
          1 => 'Nov 15 10:44:02 ws systemd[1]: Starting My App...',
          2 => 'Nov 15 10:44:02 ws myapp[19042]: Loading configuration from /etc/myapp/config.yml',
          3 => 'Nov 15 10:44:02 ws myapp[19042]: Error: cannot bind to 0.0.0.0:8080: address already in use',
          4 => 'Nov 15 10:44:02 ws systemd[1]: myapp.service: Main process exited, code=exited, status=1/FAILURE',
          5 => 'Nov 15 10:44:02 ws systemd[1]: myapp.service: Failed with result \'exit-code\'.',
        ),
        'x' => 'The application said the real reason before systemd reported the failure: port 8080 was taken. journalctl -u gives the complete story with no log-file hunting — and <code>ss -tlp | grep 8080</code> would find the squatter.',
      ),
      1 => 
      array (
        't' => 'The post-reboot forensics',
        'c' => 'journalctl -b -1 -e -n 8 --no-pager',
        'o' => 
        array (
          0 => '$ journalctl -b -1 -e -n 8 --no-pager',
          1 => 'Nov 15 03:12:40 ws kernel: CPU3: Core temperature above threshold, cpu clock throttled',
          2 => 'Nov 15 03:12:41 ws kernel: thermal thermal_zone0: critical temperature reached (105 C), shutting down',
          3 => 'Nov 15 03:12:41 ws systemd[1]: Shutting down...',
          4 => '-- Reboot --',
          5 => 'Nov 15 08:40:59 ws kernel: Linux version 6.8.0-49-generic',
        ),
        'x' => 'The previous boot\'s final lines tell the story: thermal shutdown at 3 a.m. — dust in the fans, not a software problem. Without -b -1 the current-boot query would show nothing.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'Grepping /var/log/syslog by habit',
        'd' => 'On systemd systems, logs may not persist to text files at all (volatile journals default on some setups).',
        'f' => 'Make journalctl your default. If the journal forgets reboots: <code>sudo mkdir -p /var/log/journal</code> to make it persistent.',
      ),
      1 => 
      array (
        'm' => 'Losing old boots',
        'd' => 'The journal rotates by size; old boots evaporate silently.',
        'f' => 'Check <code>journalctl --list-boots</code>; increase limits in /etc/systemd/journald.conf if retention matters.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'Journal files can contain sensitive payload (input, tokens in service output). They are root-readable by default — keep it that way unless you have a reason.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'systemd — standard on all mainstream distributions.',
    ),
    'related' => 
    array (
      0 => 'systemctl',
      1 => 'dmesg',
      2 => 'logger',
      3 => 'tail',
    ),
    'tags' => 
    array (
      0 => 'logs',
      1 => 'journal',
      2 => 'systemd',
      3 => 'debugging',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'journalctl — official man page',
        'u' => 'https://www.freedesktop.org/software/systemd/man/journalctl.html',
      ),
    ),
    'popular' => true,
    'added' => '2026-09-01',
  ),
  'systemd-analyze' => 
  array (
    'name' => 'systemd-analyze',
    'cat' => 'systemd',
    'sub' => 'boot',
    'level' => 'intermediate',
    'tagline' => 'Analyze and debug boot performance',
    'overview' => 
    array (
      0 => '<p><code>systemd-analyze</code> measures boot: total time and the split between firmware, bootloader, kernel, initrd and userspace. <code>blame</code> ranks services by their start time, and <code>critical-chain</code> shows the actual dependency bottleneck — the path that defined your boot duration.</p>',
      1 => '<p>The classic discovery: NetworkManager-wait-online sitting at the top of blame, blocking boot for a service that does not need the network yet. Critical-chain is how you find such stories properly.</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Measure total and per-phase boot time</p>',
      1 => '<p>Identify the slowest services (blame)</p>',
      2 => '<p>Find the true critical path (critical-chain)</p>',
    ),
    'syntax' => 'systemd-analyze [OPTIONS] [COMMAND]',
    'params' => 
    array (
      0 => 
      array (
        'f' => '(no command)',
        'd' => 'Boot time breakdown by phase.',
        'e' => 'systemd-analyze',
      ),
      1 => 
      array (
        'f' => 'blame',
        'd' => 'Services ranked by initialization time (descending).',
        'e' => 'systemd-analyze blame | head',
      ),
      2 => 
      array (
        'f' => 'critical-chain [UNIT]',
        'd' => 'The dependency chain that gated boot (or a unit).',
        'e' => 'systemd-analyze critical-chain',
      ),
      3 => 
      array (
        'f' => 'plot > boot.svg',
        'd' => 'Render a timeline graph of the whole boot.',
        'e' => 'systemd-analyze plot > boot.svg',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'Where did a minute go?',
        'c' => 'systemd-analyze && systemd-analyze blame | head -4 && systemd-analyze critical-chain | head -6',
        'o' => 
        array (
          0 => '$ systemd-analyze',
          1 => 'Startup finished in 3.4s (firmware) + 2.0s (loader) + 4.9s (kernel) + 12.3s (initrd) + 31.2s (userspace) = 53.8s',
          2 => '$ systemd-analyze blame | head -4',
          3 => '      11.240s NetworkManager-wait-online.service',
          4 => '       4.105s dev-nvme0n1p2.device',
          5 => '       3.871s systemd-journal-flush.service',
          6 => '$ systemd-analyze critical-chain | head -6',
          7 => 'The time when unit became active or finished is printed after the "@" character.',
          8 => 'graphical.target @31.208s',
          9 => '└─multi-user.target @31.206s',
          10 => '  └─NetworkManager-wait-online.service @18.9s +11.2s',
        ),
        'x' => 'blame shows the suspect, critical-chain proves it: the wait-online service sits on the critical path and held boot for 11 seconds. Fix: mask it (if truly unneeded) or make only the services that NEED network wait for it.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'Blindly acting on blame',
        'd' => 'blame shows how long a service took, not whether it DELAYED anything — many services initialize in parallel and cost the boot nothing.',
        'f' => 'Always cross-check with critical-chain: only units on that chain actually gate your boot.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'Disabling wait-online services can break units that legitimately require connectivity at boot (network mounts, clusters) — understand what depends on the network before masking.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'systemd — standard on all mainstream distributions.',
    ),
    'related' => 
    array (
      0 => 'systemctl',
      1 => 'journalctl',
      2 => 'uptime',
    ),
    'tags' => 
    array (
      0 => 'boot',
      1 => 'performance',
      2 => 'systemd',
      3 => 'analysis',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'systemd-analyze — official man page',
        'u' => 'https://www.freedesktop.org/software/systemd/man/systemd-analyze.html',
      ),
    ),
    'added' => '2026-09-28',
  ),
  'timedatectl' => 
  array (
    'name' => 'timedatectl',
    'cat' => 'systemd',
    'sub' => 'identity',
    'level' => 'beginner',
    'tagline' => 'View and change time, date and time zone',
    'overview' => 
    array (
      0 => '<p><code>timedatectl</code> is systemd\'s clock panel: current time, timezone, NTP synchronization state — and the way to change them without remembering the era of /etc/localtime symlinks and ntpd configuration files.</p>',
      1 => '<p>Two settings matter most on servers: enable NTP (<code>set-ntp true</code>) so the clock stays true, and set the timezone (<code>set-timezone</code>) so logs timestamp correctly — the source of endless confusion when they disagree with your local time.</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Check clock accuracy and NTP sync state</p>',
      1 => '<p>Set the system timezone</p>',
      2 => '<p>Enable/disable automatic time synchronization</p>',
    ),
    'syntax' => 'timedatectl [COMMAND]',
    'params' => 
    array (
      0 => 
      array (
        'f' => '(no command)',
        'd' => 'Show time, timezone, sync state.',
        'e' => 'timedatectl',
      ),
      1 => 
      array (
        'f' => 'set-timezone TZ',
        'd' => 'Change timezone (e.g. Europe/Berlin).',
        'e' => 'sudo timedatectl set-timezone Europe/Berlin',
      ),
      2 => 
      array (
        'f' => 'set-ntp true/false',
        'd' => 'Enable/disable automatic synchronization.',
        'e' => 'sudo timedatectl set-ntp true',
      ),
      3 => 
      array (
        'f' => 'list-timezones',
        'd' => 'Valid timezone names (grep for yours).',
        'e' => 'timedatectl list-timezones | grep -i berlin',
      ),
      4 => 
      array (
        'f' => 'set-time "YYYY-MM-DD HH:MM:SS"',
        'd' => 'Set the clock manually (NTP must be off).',
        'e' => 'sudo timedatectl set-time "2026-11-15 14:30:00"',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'The clock status',
        'c' => 'timedatectl',
        'o' => 
        array (
          0 => '$ timedatectl',
          1 => '               Local time: Sat 2026-11-15 15:44:01 CET',
          2 => '           Universal time: Sat 2026-11-15 14:44:01 UTC',
          3 => '                 RTC time: Sat 2026-11-15 14:44:01',
          4 => '                Time zone: Europe/Berlin (CET, +0100)',
          5 => 'System clock synchronized: yes',
          6 => '              NTP service: active',
          7 => '          RTC in local TZ: no',
        ),
        'x' => 'Local vs universal time, the hardware clock (RTC), and — the two health indicators — “synchronized: yes” and “NTP service: active”. “RTC in local TZ: no” is the correct setting (dual-boot users suffer otherwise).',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'Wrong timezone, right time',
        'd' => 'The clock shows the correct INSTANT but the wrong LOCAL representation — logs and cron jobs disagree with your expectations.',
        'f' => 'Check the Time zone line; fix with set-timezone. Servers are commonly run in UTC deliberately — decide once, document it.',
      ),
      1 => 
      array (
        'm' => 'set-time with NTP active',
        'd' => 'The command fails: NTP and manual time fight.',
        'f' => 'set-ntp false first, set the time, then re-enable NTP.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'Time jumps (manual changes, wrong NTP servers) can confuse services — certificates, cron schedules, database timestamps. Prefer NTP corrections over manual sets on running systems.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'systemd — standard on all mainstream distributions.',
    ),
    'related' => 
    array (
      0 => 'systemctl',
      1 => 'hostnamectl',
      2 => 'date',
    ),
    'tags' => 
    array (
      0 => 'time',
      1 => 'timezone',
      2 => 'ntp',
      3 => 'clock',
      4 => 'systemd',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'timedatectl — official man page',
        'u' => 'https://www.freedesktop.org/software/systemd/man/timedatectl.html',
      ),
    ),
    'added' => '2026-10-01',
  ),
);
