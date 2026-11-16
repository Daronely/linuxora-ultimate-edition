<?php
/**
 * LINUXORA — Command docs: 12 Logs & Troubleshooting.
 * dmesg, logger, lastlog
 * (journalctl, tail, grep and last are cross-listed from other categories)
 */

return array (
  'dmesg' => 
  array (
    'name' => 'dmesg',
    'cat' => 'logs',
    'sub' => 'kernel-logs',
    'level' => 'intermediate',
    'tagline' => 'Read the kernel ring buffer — hardware and driver messages',
    'overview' => 
    array (
      0 => '<p><code>dmesg</code> prints the kernel ring buffer: the kernel\'s own message log — hardware detection, driver events, memory errors, USB plug/unplug, storage failures, OOM kills. It is the log that exists before any logging service starts, and the one to read when hardware misbehaves.</p>',
      1 => '<p>Its entries are also in the journal (<code>journalctl -k</code>), but dmesg is the quick, always-there interface with timestamps relative to boot. Watch it live with <code>-w</code> while you plug in a device — the kernel narrates detection in real time.</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Diagnose hardware and driver problems</p>',
      1 => '<p>Watch device detection live (USB, disks)</p>',
      2 => '<p>Find OOM-killer and storage error messages</p>',
      3 => '<p>See what the kernel saw during boot</p>',
    ),
    'syntax' => 'dmesg [OPTIONS]',
    'params' => 
    array (
      0 => 
      array (
        'f' => '-w, --follow',
        'd' => 'Stream new kernel messages live.',
        'e' => 'sudo dmesg -w',
      ),
      1 => 
      array (
        'f' => '-T, --ctime',
        'd' => 'Human timestamps instead of seconds-since-boot.',
        'e' => 'sudo dmesg -T',
      ),
      2 => 
      array (
        'f' => '-l LEVEL',
        'd' => 'Filter by level: err, warn, info, debug.',
        'e' => 'sudo dmesg -l err,warn',
      ),
      3 => 
      array (
        'f' => 'level=N',
        'd' => 'Older-style filtering by priority mask.',
        'e' => 'sudo dmesg level=3',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'The USB plug-in story',
        'c' => 'sudo dmesg -w',
        'o' => 
        array (
          0 => '$ sudo dmesg -w',
          1 => '[   82.412033] usb 1-3: new high-speed USB device number 7 using xhci_hcd',
          2 => '[   82.560114] usb-storage 1-3:1.0: USB Mass Storage device detected',
          3 => '[   82.560401] scsi host6: usb-storage 1-3:1.0',
          4 => '[   83.581002] sd 6:0:0:0: [sdb] 30277632 512-byte logical blocks: (15.5 GB/14.4 GiB)',
          5 => '[   83.582410] sd 6:0:0:0: [sdb] Attached SCSI removable disk',
        ),
        'x' => 'The kernel narrates: USB device detected → mass storage driver bound → block device sdb with its size. When a stick “does not appear”, this is where you learn WHY (power, protocol error, no driver).',
      ),
      1 => 
      array (
        't' => 'The OOM kill verdict',
        'c' => 'sudo dmesg -T | grep -i "killed process" | tail -3',
        'o' => 
        array (
          0 => '$ sudo dmesg -T | grep -i "killed process" | tail -3',
          1 => '[Sat Nov 15 09:12:44 2026] Out of memory: Killed process 19042 (java) total-vm:8123456kB ...',
          2 => '[Sat Nov 15 10:44:03 2026] Out of memory: Killed process 24112 (python3) total-vm:4123456kB ...',
        ),
        'x' => 'The definitive answer to “my process disappeared”: the kernel\'s OOM killer took it, with timestamps and sizes. Java at 8 GB, twice in one morning — the application has a leak or the machine needs more memory.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'dmesg: read kernel buffer failed',
        'd' => 'Modern kernels restrict dmesg for unprivileged users (kernel.dmesg_restrict=1).',
        'f' => 'Use sudo, or rely on journalctl -k which respects journal permissions.',
      ),
      1 => 
      array (
        'm' => 'Missing the ring-buffer wrap',
        'd' => 'The buffer is finite; on chatty systems old messages (early boot) scroll away.',
        'f' => 'For old messages use <code>journalctl -k -b</code> (persistent journal) instead.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'Kernel messages are terse and errno-like; a single line may be the visible tip of a driver bug. Match timestamps with journalctl entries for full context.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'util-linux — preinstalled everywhere.',
    ),
    'related' => 
    array (
      0 => 'journalctl',
      1 => 'lsusb',
      2 => 'lsblk',
      3 => 'smartctl',
    ),
    'tags' => 
    array (
      0 => 'kernel',
      1 => 'hardware',
      2 => 'logs',
      3 => 'drivers',
      4 => 'oom',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'man 8 dmesg',
        'u' => 'https://man7.org/linux/man-pages/man8/dmesg.8.html',
      ),
    ),
    'popular' => true,
    'added' => '2026-09-03',
  ),
  'logger' => 
  array (
    'name' => 'logger',
    'cat' => 'logs',
    'sub' => 'app-logs',
    'level' => 'beginner',
    'tagline' => 'Write a message into the system log',
    'overview' => 
    array (
      0 => '<p><code>logger</code> sends a line to the system log (the journal on modern systems) from any script or shell — with a tag and a priority. It is how one-line scripts, cron jobs and backup scripts leave a trace in the same place all your other logs live.</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Log events from shell scripts and cron jobs</p>',
      1 => '<p>Test log pipelines and monitoring alerts</p>',
      2 => '<p>Tag script output for later filtering</p>',
    ),
    'syntax' => 'logger [OPTIONS] MESSAGE',
    'params' => 
    array (
      0 => 
      array (
        'f' => '-t TAG',
        'd' => 'Prefix every message with a tag — the filter handle.',
        'e' => 'logger -t backup "started"',
      ),
      1 => 
      array (
        'f' => '-p FACILITY.LEVEL',
        'd' => 'Priority: user.info, local0.warning, daemon.err…',
        'e' => 'logger -p user.err -t app "disk full"',
      ),
      2 => 
      array (
        'f' => '-f FILE',
        'd' => 'Log the contents of a file instead of a message.',
        'e' => 'logger -t job -f result.txt',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'A script that leaves a trail',
        'c' => 'logger -t backup "nightly backup started" && logger -t backup "nightly backup finished: 4.2GB"',
        'o' => 
        array (
          0 => '$ logger -t backup "nightly backup started"',
          1 => '$ logger -t backup "nightly backup finished: 4.2GB"',
          2 => '$ journalctl -t backup --since today',
          3 => 'Nov 15 02:00:01 ws backup[19841]: nightly backup started',
          4 => 'Nov 15 02:04:22 ws backup[19851]: nightly backup finished: 4.2GB',
        ),
        'x' => 'Two logger calls from a cron script, retrieved later by their tag. The cron job itself has no stdout anywhere — but its milestones are in the journal, timestamped, with the PID.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'Echoing to files instead',
        'd' => 'Handmade log files lack timestamps, rotation and central visibility.',
        'f' => 'logger integrates with journald/rsyslog — you get rotation, filtering and remote forwarding for free.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'Do not log secrets (passwords, tokens) — the journal persists and may be forwarded to central log hosts.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'util-linux — preinstalled everywhere.',
    ),
    'related' => 
    array (
      0 => 'journalctl',
      1 => 'crontab',
      2 => 'tail',
    ),
    'tags' => 
    array (
      0 => 'logging',
      1 => 'scripts',
      2 => 'syslog',
      3 => 'journal',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'man 1 logger',
        'u' => 'https://man7.org/linux/man-pages/man1/logger.1.html',
      ),
    ),
    'added' => '2026-10-04',
  ),
  'lastlog' => 
  array (
    'name' => 'lastlog',
    'cat' => 'logs',
    'sub' => 'auth-logs',
    'level' => 'beginner',
    'tagline' => 'Show the last login of every user',
    'overview' => 
    array (
      0 => '<p><code>lastlog</code> reads /var/log/lastlog and reports, for every account in the system, when it last logged in and from where. It is a one-command audit: which accounts have NEVER been used (candidates for removal), which recently authenticated, and from which hosts.</p>',
      1 => '<p>Complements: <a href="last">last</a> (session history detail) and <code>lastb</code> (failed attempts). lastlog is the per-user summary view.</p>',
    ),
    'usage' => 
    array (
      0 => '<p>Audit last-login time for all accounts</p>',
      1 => '<p>Find dormant accounts worth disabling</p>',
      2 => '<p>Check a specific user\'s last login</p>',
    ),
    'syntax' => 'lastlog [OPTIONS]',
    'params' => 
    array (
      0 => 
      array (
        'f' => '-u USER',
        'd' => 'Report only that user.',
        'e' => 'lastlog -u ana',
      ),
      1 => 
      array (
        'f' => '-t DAYS',
        'd' => 'Only users who logged in during the last N days.',
        'e' => 'lastlog -t 30',
      ),
      2 => 
      array (
        'f' => '-b DAYS',
        'd' => 'Only users whose last login is OLDER than N days — the dormant-account finder.',
        'e' => 'sudo lastlog -b 180',
      ),
    ),
    'examples' => 
    array (
      0 => 
      array (
        't' => 'The account audit',
        'c' => 'lastlog | head -8',
        'o' => 
        array (
          0 => '$ lastlog | head -8',
          1 => 'Username         Port     From             Latest',
          2 => 'root             pts/0    10.0.0.9         Sat Nov 15 09:12:03 +0100',
          3 => 'daemon                                   **Never logged in**',
          4 => 'bin                                      **Never logged in**',
          5 => 'sshd                                    **Never logged in**',
          6 => 'www-data                                **Never logged in**',
          7 => 'deploy           pts/1    203.0.113.7      Sat Nov 15 10:02:44 +0100',
          8 => 'temp-contractor  pts/2    198.51.100.23    Thu Jul 16 14:20:11 +0200',
        ),
        'x' => 'Service accounts show “Never logged in” — correct and safe (they are not login accounts). But temp-contractor, dormant since July, is a finding: disable or expire it. The root login from 10.0.0.9 should match your own activity.',
      ),
    ),
    'mistakes' => 
    array (
      0 => 
      array (
        'm' => 'Panicking about “Never logged in”',
        'd' => 'System accounts (daemon, bin, sshd) are not supposed to log in — that is their healthy state.',
        'f' => 'Compare against the account type; investigate HUMANS with old or never logins, and service accounts that DO log in.',
      ),
    ),
    'warnings' => 
    array (
      0 => 'lastlog shows only the MOST RECENT login per user — use last for full history. If an intruder cleared logs, “Never logged in” can be forged; corroborate with journalctl and file timestamps.',
    ),
    'compat' => 
    array (
      'scope' => 'all',
      'distros' => 
      array (
      ),
      'note' => 'util-linux (shadow-utils) — preinstalled everywhere.',
    ),
    'related' => 
    array (
      0 => 'last',
      1 => 'who',
      2 => 'lastb',
      3 => 'journalctl',
    ),
    'tags' => 
    array (
      0 => 'login',
      1 => 'audit',
      2 => 'accounts',
      3 => 'security',
    ),
    'refs' => 
    array (
      0 => 
      array (
        't' => 'man 8 lastlog',
        'u' => 'https://man7.org/linux/man-pages/man8/lastlog.8.html',
      ),
    ),
    'added' => '2026-10-04',
  ),
);
