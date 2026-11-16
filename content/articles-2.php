<?php
/**
 * LINUXORA — Concept guides, part 2.
 * SSH, scheduling, boot process and the Advanced Linux series.
 */

return [

    /* ================================================================== */
    'ssh-config' => [
        'slug' => 'ssh-config',
        'title' => 'The SSH Client Config File',
        'cat' => 'ssh',
        'tagline' => '~/.ssh/config — turn “ssh -i key -p 2222 admin@10.0.0.4” into “ssh prod”',
        'level' => 'intermediate',
        'tags' => ['ssh', 'config', 'remotes', 'keys'],
        'sections' => [
            [
                'h' => 'Why the config file exists',
                'id' => 'why',
                'body' => [
                    '<p>Real servers rarely match the default: custom ports, specific keys, jump hosts, different users. Typing the full <a href="' . lx_cmd_url('ssh') . '">ssh</a> command every time is error-prone; the client config file solves it once, for every future connection. SSH reads <code>~/.ssh/config</code> before connecting and applies matching options automatically.</p>',
                    '<p>The file is plain text with a simple grammar: a <code>Host</code> line starts a block, and every indented line below it is an option applied to that host. The first matching block wins for each option, so put specific blocks above general ones.</p>',
                ],
                'ex' => [
                    ['t' => 'From a mouthful to two words', 'c' => 'cat ~/.ssh/config', 'o' => [
                        '$ cat ~/.ssh/config',
                        'Host prod',
                        '    HostName 10.0.0.4',
                        '    User admin',
                        '    Port 2222',
                        '    IdentityFile ~/.ssh/id_ed25519_prod',
                        '',
                        'Host *.internal',
                        '    User devops',
                        '    ProxyJump prod',
                    ], 'x' => 'Now <code>ssh prod</code> is the entire command. The second block matches any host ending in .internal, logs in as devops and routes through prod as a jump host — wildcard blocks keep fleet-wide defaults in one place.'],
                ],
            ],
            [
                'h' => 'The options worth knowing',
                'id' => 'options',
                'body' => [
                    '<p><code>HostName</code> is the real address; the block name is your nickname. <code>User</code> and <code>Port</code> replace the <code>-l</code> and <code>-p</code> flags; <code>IdentityFile</code> selects the key. <code>ProxyJump</code> chains through a bastion host. <code>ServerAliveInterval</code> keeps NAT mappings from killing idle sessions, and <code>Compression</code> helps on slow links.</p>',
                    '<p>Two options quietly improve life: <code>ControlMaster</code>/<code>ControlPath</code> multiplex connections so the second ssh to the same host reuses the first one\'s channel (instant, no re-auth), and <code>AddKeysToAgent yes</code> auto-loads keys into the <a href="' . lx_cmd_url('ssh-agent') . '">agent</a> on first use.</p>',
                ],
                'ex' => [
                    ['t' => 'Connection multiplexing', 'c' => 'ssh -o ControlMaster=auto -o ControlPath=~/.ssh/cm-%r@%h:%p -o ControlPersist=10m prod', 'o' => [
                        '$ ssh prod   # first connection: normal auth',
                        'Welcome to Ubuntu 24.04 LTS',
                        '$ ssh prod date   # second connection: instant',
                        'Sat Nov 15 14:02:11 UTC 2026',
                    ], 'x' => 'The second connection reused the multiplexed channel — no handshake, no key prompt, sub-second. Put those three options in the config file and every session benefits.'],
                ],
            ],
            [
                'h' => 'File permissions matter',
                'id' => 'permissions',
                'body' => [
                    '<p>The SSH client refuses to use a config or key file that is too open — an attacker-writable config is a code-execution backdoor (a hostile <code>LocalCommand</code> or replaced key would run on your next login). Keep <code>~/.ssh</code> at 700 and every file inside at 600; the error message “Bad owner or permissions” is the client protecting you from exactly that.</p>',
                ],
                'ex' => [
                    ['t' => 'The correct permission set', 'c' => 'chmod 700 ~/.ssh && chmod 600 ~/.ssh/config ~/.ssh/id_ed25519 && ls -la ~/.ssh | head -5', 'o' => [
                        '$ chmod 700 ~/.ssh && chmod 600 ~/.ssh/config ~/.ssh/id_ed25519',
                        '$ ls -la ~/.ssh | head -5',
                        'total 24',
                        'drwx------  2 user user 4096 Nov 15 13:58 .',
                        '-rw-------  1 user user  1214 Nov 15 13:58 config',
                        '-rw-------  1 user user  411 Nov 15 12:30 id_ed25519',
                    ], 'x' => 'Owner-only access on everything. SSH will silently ignore looser permissions — if a key “does not work”, this is the first thing to check.'],
                ],
            ],
            [
                'h' => 'Debugging: make ssh tell you what it reads',
                'id' => 'debugging',
                'body' => [
                    '<p>When a connection misbehaves, <code>ssh -v</code> prints which config options were applied, which keys were offered, and where the negotiation stalls. <code>-G</code> goes one step further: it prints the <em>effective</em> configuration for a host and exits — the definitive answer to “which of my five blocks is actually being used?”.</p>',
                ],
                'ex' => [
                    ['t' => 'Preview the effective options', 'c' => 'ssh -G prod | grep -E "^(hostname|user|port|identityfile|proxyjump)"', 'o' => [
                        '$ ssh -G prod | grep -E "^(hostname|user|port|identityfile|proxyjump)"',
                        'hostname 10.0.0.4',
                        'user admin',
                        'port 2222',
                        'identityfile /home/user/.ssh/id_ed25519_prod',
                        'proxyjump prod',
                    ], 'x' => 'No connection is made — ssh just resolves and prints. If an option shows an unexpected value, some earlier block in the file is overriding it; check block order.'],
                ],
            ],
        ],
        'related' => ['ssh', 'ssh-keygen', 'ssh-copy-id', 'ssh-agent', 'scp'],
        'refs' => [
            ['t' => 'man 5 ssh_config', 'u' => 'https://man.openbsd.org/ssh_config.5'],
            ['t' => 'OpenSSH — client config docs', 'u' => 'https://www.openssh.com/manual.html'],
        ],
    ],

    /* ================================================================== */
    'ssh-tunneling' => [
        'slug' => 'ssh-tunneling',
        'title' => 'SSH Port Forwarding & Tunneling',
        'cat' => 'ssh',
        'tagline' => 'Local and remote forwarding, SOCKS proxies and jump hosts — encrypted paths through any network',
        'level' => 'advanced',
        'tags' => ['ssh', 'tunneling', 'port forwarding', 'networking'],
        'sections' => [
            [
                'h' => 'The idea: ride an existing SSH connection',
                'id' => 'idea',
                'body' => [
                    '<p>Once you can SSH to a machine, you have an encrypted, authenticated channel to it. Port forwarding piggybacks arbitrary TCP connections on that channel — letting you reach services that are firewalled, bound to localhost, or on networks behind the SSH host. Nothing needs to be installed on the server; it is all negotiated by the client.</p>',
                    '<p>Three flavors cover all use cases: <strong>local</strong> forwarding (reach a remote service from your machine), <strong>remote</strong> forwarding (expose a local service to the remote side), and <strong>dynamic</strong> forwarding (a SOCKS proxy that tunnels whatever you point at it).</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'Local forwarding: -L',
                'id' => 'local',
                'body' => [
                    '<p><code>-L LOCAL_PORT:TARGET_HOST:TARGET_PORT ssh-host</code> opens <code>LOCAL_PORT</code> on your machine; anything connecting to it is tunneled through <code>ssh-host</code> and from there to <code>TARGET_HOST:TARGET_PORT</code>. The classic use: a database that only listens on the server\'s localhost. You connect to it as if it ran on your laptop.</p>',
                    '<p>Note that <code>TARGET_HOST</code> is resolved <em>from the SSH server\'s perspective</em> — <code>localhost</code> in the spec means the server itself, not your machine.</p>',
                ],
                'ex' => [
                    ['t' => 'Tunnel to a database that only listens locally', 'c' => 'ssh -N -L 5432:localhost:5432 prod', 'o' => [
                        '$ ssh -N -L 5432:localhost:5432 prod',
                        '# (no prompt — the connection just sits there tunneling)',
                        '# in another terminal:',
                        '$ psql -h 127.0.0.1 -p 5432 -U app appdb',
                        'appdb=> \\conninfo',
                        'You are connected to database "appdb" as user "app" via socket in TCP port 5432.',
                    ], 'x' => 'psql talks to 127.0.0.1:5432 on the laptop; the bytes travel encrypted inside the SSH session and emerge on prod\'s localhost:5432. <code>-N</code> means “no shell, just forward”, the right flag for pure tunnels.'],
                ],
            ],
            [
                'h' => 'Remote forwarding: -R',
                'id' => 'remote',
                'body' => [
                    '<p><code>-R REMOTE_PORT:TARGET_HOST:TARGET_PORT ssh-host</code> is the mirror image: it opens a port <em>on the server</em>, and connections arriving there are tunneled back to your machine. The everyday use is showing a local web app to the outside world through a server you control — or reaching a machine behind NAT, since the connection is initiated from inside.</p>',
                ],
                'ex' => [
                    ['t' => 'Show your local dev server to the world', 'c' => 'ssh -N -R 8080:localhost:3000 prod', 'o' => [
                        '$ ssh -N -R 8080:localhost:3000 prod',
                        '# now http://prod.example.com:8080 serves your laptop\'s port 3000',
                    ], 'x' => 'Visitors hit prod:8080; the traffic flows through the SSH channel to your laptop\'s dev server. For public-facing sharing, <code>GatewayPorts</code> must be enabled in the server\'s sshd_config, or the port stays reachable only from prod itself.'],
                ],
            ],
            [
                'h' => 'Dynamic forwarding: a SOCKS proxy',
                'id' => 'dynamic',
                'body' => [
                    '<p><code>-D 1080</code> turns the SSH connection into a SOCKS5 proxy on your machine. Any application that supports SOCKS (browsers, curl via <code>--socks5</code>) can send traffic through the remote host — useful on untrusted networks, or to reach internal sites while traveling. Combined with a browser\'s proxy settings, it is a five-second “work VPN”.</p>',
                ],
                'ex' => [
                    ['t' => 'SOCKS proxy through your server', 'c' => 'ssh -N -D 1080 prod &', 'o' => [
                        '$ ssh -N -D 1080 prod &',
                        '$ curl --socks5-hostname 127.0.0.1:1080 http://internal.example.com/health',
                        '{"status":"ok"}',
                    ], 'x' => 'curl\'s request exited from prod\'s IP. <code>--socks5-hostname</code> (not plain --socks5) also resolves DNS through the tunnel, so even name lookups stay private.'],
                ],
            ],
            [
                'h' => 'Jump hosts: the modern -J',
                'id' => 'jump',
                'body' => [
                    '<p>When the target is only reachable through a bastion, old guides chain <code>-L</code> tunnels; the modern answer is <code>-J</code>: <code>ssh -J jump target</code> connects to target <em>via</em> jump in one command, with proper key handling on both legs. It accepts the same <code>user@host:port</code> syntax as a plain ssh, and multiple hops separate with commas. In <code>~/.ssh/config</code> the same thing is a <code>ProxyJump</code> line.</p>',
                ],
                'ex' => [
                    ['t' => 'One command, two hops', 'c' => 'ssh -J bastion.example.com internal-db', 'o' => [
                        '$ ssh -J bastion.example.com internal-db',
                        'Welcome to internal-db (10.0.4.12)',
                        'dev@internal-db:~$ ',
                    ], 'x' => 'SSH authenticated to the bastion, then opened a forwarded TCP channel through it to internal-db:22 and authenticated there too. No exposed ports, no stored passwords — the standard pattern for reaching private networks safely.'],
                ],
            ],
        ],
        'related' => ['ssh', 'ssh-config', 'scp', 'ss'],
        'refs' => [
            ['t' => 'man 1 ssh (the -L / -R / -D / -J options)', 'u' => 'https://man.openbsd.org/ssh.1'],
            ['t' => 'OpenSSH — VPN & tunneling docs', 'u' => 'https://www.openssh.com/manual.html'],
        ],
    ],

    /* ================================================================== */
    'cron-syntax' => [
        'slug' => 'cron-syntax',
        'title' => 'Cron Syntax Deep Dive',
        'cat' => 'scheduling',
        'tagline' => 'The five fields, ranges, steps, @-shortcuts — and the time zone pitfalls that eat jobs',
        'level' => 'intermediate',
        'tags' => ['cron', 'scheduling', 'crontab', 'automation'],
        'sections' => [
            [
                'h' => 'The five fields',
                'id' => 'fields',
                'body' => [
                    '<p>A crontab line is: <code>MINUTE HOUR DAY-OF-MONTH MONTH DAY-OF-WEEK command</code>. Each field has a fixed range — minute 0–59, hour 0–23, day-of-month 1–31, month 1–12 (or names), weekday 0–7 (both 0 and 7 are Sunday). A job runs when <em>all five fields match the current time</em>; the asterisk is “match any value”.</p>',
                    '<p>Two fields overlap by design: day-of-month and day-of-week. When both are restricted (not <code>*</code>), cron runs the job when <em>either</em> matches — a quirk worth knowing because it surprises everyone exactly once.</p>',
                ],
                'ex' => [
                    ['t' => 'Annotated examples', 'c' => 'crontab -l', 'o' => [
                        '$ crontab -l',
                        '# m  h  dom mon dow  command',
                        ' 30  2   *   *   *   /usr/local/bin/backup.sh',
                        '  0 */6   *   *   *   /usr/bin/certbot renew --quiet',
                        ' 15  9   *   *  mon   /usr/local/bin/weekly-report.sh',
                        '  0  0   1   *   *   /usr/local/bin/monthly-invoice.sh',
                    ], 'x' => 'Backup daily at 02:30; renew certificates every 6 hours; report every Monday at 09:15; invoice at midnight on the first of each month. Reading tip: left to right, minute is the finest grain.'],
                ],
            ],
            [
                'h' => 'Ranges, lists and steps',
                'id' => 'syntax',
                'body' => [
                    '<p>Each field accepts single values, ranges (<code>1-5</code>), lists (<code>1,15,30</code>) and steps (<code>*/10</code> means every 10th value of the range). They combine freely: <code>9-17/2</code> is “every two hours between 09:00 and 17:00”, and <code>mon,wed,fri</code> names specific weekdays.</p>',
                ],
                'ex' => [
                    ['t' => 'Business-hours polling', 'c' => 'echo "*/15 9-17 * * mon-fri /usr/local/bin/check.sh" | crontab -', 'o' => [
                        '$ echo "*/15 9-17 * * mon-fri /usr/local/bin/check.sh" | crontab -',
                        '$ crontab -l | tail -1',
                        '*/15 9-17 * * mon-fri /usr/local/bin/check.sh',
                    ], 'x' => 'Every 15 minutes, but only between 09:00 and 17:59, and only Monday to Friday — four concepts (step, range, wildcard, day list) in one line.'],
                ],
            ],
            [
                'h' => 'The @-shortcuts',
                'id' => 'shortcuts',
                'body' => [
                    '<p>Common schedules have human names: <code>@reboot</code> (once at startup), <code>@daily</code>/<code>@midnight</code> (00:00), <code>@hourly</code>, <code>@weekly</code> (Sunday 00:00), <code>@monthly</code> (first of month), <code>@yearly</code>/<code>@annually</code>. They replace the five fields entirely. <code>@reboot</code> is especially handy — but remember it fires every boot, so a machine that restarts often runs the job often.</p>',
                ],
                'ex' => [
                    ['t' => 'A crontab of shortcuts', 'c' => 'crontab -l | grep @', 'o' => [
                        '$ crontab -l | grep @',
                        '@reboot               /usr/local/bin/warm-cache.sh',
                        '@daily                /usr/local/bin/log-rotate.sh',
                    ], 'x' => 'Warm the cache after every reboot, rotate logs at every midnight. Shortcut lines are not allowed to have the five numeric fields — they replace them.'],
                ],
            ],
            [
                'h' => 'Pitfalls: PATH, time zones and silence',
                'id' => 'pitfalls',
                'body' => [
                    '<p>Cron jobs run with a minimal environment — a sparse <code>PATH</code>, no profile scripts, no TTY. A command that works in your shell and fails in cron is almost always missing a PATH entry or an environment variable; the fix is to set PATH explicitly at the top of the crontab or use absolute paths.</p>',
                    '<p>On modern systems, per-user crontabs run in the <em>system</em> time zone unless a <code>CRON_TZ</code> line says otherwise (Vixie cron feature; support varies by implementation). And DST transitions can skip or double-run a job. Last: cron emails output to the local mailbox by default; when nothing arrives, errors vanish — redirect output to a log file and check it.</p>',
                ],
                'ex' => [
                    ['t' => 'A defensive crontab', 'c' => 'crontab -l | head -6', 'o' => [
                        '$ crontab -l | head -6',
                        'SHELL=/bin/bash',
                        'PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
                        'MAILTO=ops@example.com',
                        '',
                        '30 2 * * * /usr/local/bin/backup.sh >> /var/log/backup.log 2>&1',
                    ], 'x' => 'Explicit shell and PATH, output routed to a log file (stdout <em>and</em> stderr), and a MAILTO for anything unexpected. Three lines of hygiene that turn cron from a black box into an observable system.'],
                ],
            ],
        ],
        'related' => ['crontab', 'at', 'systemctl', 'batch'],
        'refs' => [
            ['t' => 'man 5 crontab (the format)', 'u' => 'https://man7.org/linux/man-pages/man5/crontab.5.html'],
            ['t' => 'cron — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Cron'],
        ],
    ],

    /* ================================================================== */
    'linux-boot-process' => [
        'slug' => 'linux-boot-process',
        'title' => 'The Linux Boot Process',
        'cat' => 'admin',
        'tagline' => 'From power button to login prompt: firmware, bootloader, kernel and systemd',
        'level' => 'intermediate',
        'tags' => ['boot', 'systemd', 'grub', 'kernel'],
        'sections' => [
            [
                'h' => 'The four acts',
                'id' => 'overview',
                'body' => [
                    '<p>Boot is a relay race with four runners. The <strong>firmware</strong> (UEFI on any modern machine) initializes hardware and hands control to a boot entry. The <strong>bootloader</strong> (GRUB) loads the kernel and its initial ramdisk into memory. The <strong>kernel</strong> decompresses, initializes the core system, and runs one program as PID 1. That program — <strong>systemd</strong> — starts everything else, in dependency order, in parallel.</p>',
                ],
                'ex' => [
                    ['t' => 'See each act in the journal', 'c' => 'journalctl -b -p info | head -8', 'o' => [
                        '$ journalctl -b -p info | head -8',
                        'Nov 15 09:00:01 host kernel: Linux version 6.8.0-49-generic',
                        'Nov 15 09:00:01 host kernel: Command line: BOOT_IMAGE=/vmlinuz root=UUID=... ro quiet splash',
                        'Nov 15 09:00:02 host systemd[1]: Detected architecture x86-64.',
                        'Nov 15 09:00:02 host systemd[1]: Queued start job for default target graphical.target.',
                    ], 'x' => 'The first lines are the kernel announcing itself with its command line (written by GRUB); then systemd takes over as PID 1. Everything above those lines happened before the kernel existed — firmware territory.'],
                ],
            ],
            [
                'h' => 'Firmware and the bootloader',
                'id' => 'firmware',
                'body' => [
                    '<p>UEFI firmware reads its boot entries from NVRAM and loads the chosen <code>EFI/ubuntu/grubx64.efi</code> (or equivalent). GRUB then shows its menu, loads <code>vmlinuz</code> and the matching <code>initramfs</code>, and jumps into the kernel with a command line — that <code>root=UUID=…</code> you saw above is GRUB telling the kernel which filesystem holds the real system. Bootloader problems (wrong root, stale config after disk changes) are fixed by re-running <a href="' . lx_cmd_url('update-grub') . '">update-grub</a> or <a href="' . lx_cmd_url('grub-install') . '">grub-install</a> from a working system or live USB.</p>',
                ],
                'ex' => [
                    ['t' => 'What the bootloader decided', 'c' => 'cat /proc/cmdline', 'o' => [
                        '$ cat /proc/cmdline',
                        'BOOT_IMAGE=/boot/vmlinuz-6.8.0-49-generic root=UUID=3f5a... ro quiet splash',
                    ], 'x' => 'This single line is the kernel\'s instruction sheet: which image GRUB loaded, which filesystem is the root, and with which flags. When boot fails before the journal exists, this line is usually where the answer lives.'],
                ],
            ],
            [
                'h' => 'initramfs and the kernel',
                'id' => 'kernel',
                'body' => [
                    '<p>The kernel cannot mount the real root filesystem if that requires drivers or tools living on the filesystem itself — a chicken-and-egg problem. The <strong>initramfs</strong> solves it: a small compressed archive in RAM containing just enough modules and utilities to find, and sometimes decrypt, the real root. Once root is mounted, the kernel pivots into it and execs <code>/sbin/init</code> — systemd on every mainstream distribution.</p>',
                    '<p>Kernel initialization is also when hardware comes alive: drivers probe devices, and the ring buffer that <a href="' . lx_cmd_url('dmesg') . '">dmesg</a> reads fills with the story. If a machine boots to a black screen, <code>dmesg</code> from a rescue shell is the first place to look.</p>',
                ],
                'ex' => [
                    ['t' => 'The hardware bring-up story', 'c' => 'dmesg | grep -E "sata|nvme" | head -4', 'o' => [
                        '$ dmesg | grep -E "sata|nvme" | head -4',
                        '[    1.203118] nvme nvme0: pci function 0000:02:00.0',
                        '[    1.284551] nvme0n1: p1 p2 p3',
                        '[    1.412006] EXT4-fs (nvme0n1p3): mounted filesystem with ordered data mode',
                    ], 'x' => 'Timestamps are seconds since kernel start: NVMe driver bound at 1.2s, its three partitions discovered, the ext4 root mounted at 1.4s — the moment the initramfs handed over to the real system.'],
                ],
            ],
            [
                'h' => 'systemd: from PID 1 to login prompt',
                'id' => 'systemd',
                'body' => [
                    '<p>systemd computes a dependency graph from unit files under <code>/etc/systemd/system</code> and <code>/usr/lib/systemd/system</code>, then starts units in parallel wherever dependencies allow. The default <em>target</em> (like <code>graphical.target</code> or <code>multi-user.target</code>) defines the finish line. <a href="' . lx_cmd_url('systemd-analyze') . '">systemd-analyze</a> tells you where the seconds went, and <code>systemd-analyze critical-chain</code> shows the longest dependency chain — the true critical path of your boot.</p>',
                ],
                'ex' => [
                    ['t' => 'Where the boot time went', 'c' => 'systemd-analyze && systemd-analyze blame | head -3', 'o' => [
                        '$ systemd-analyze',
                        'Startup finished in 3.410s (firmware) + 2.021s (loader) + 4.889s (kernel) + 12.331s (initrd) + 31.207s (userspace) = 53.858s',
                        '$ systemd-analyze blame | head -3',
                        '      11.240s NetworkManager-wait-online.service',
                        '       4.105s dev-nvme0n1p2.device',
                        '       3.871s systemd-journal-flush.service',
                    ], 'x' => 'Firmware, loader, kernel, initrd, userspace — the five phases with their costs. The usual suspect tops the blame list: NetworkManager-wait-online blocking boot to wait for a network that arrives late (or never).'],
                ],
            ],
        ],
        'related' => ['systemctl', 'journalctl', 'dmesg', 'systemd-analyze', 'update-grub', 'grub-install'],
        'refs' => [
            ['t' => 'systemd — boot process docs', 'u' => 'https://www.freedesktop.org/wiki/Software/systemd/'],
            ['t' => 'man 7 bootup (the boot sequence)', 'u' => 'https://man7.org/linux/man-pages/man7/bootup.7.html'],
        ],
    ],

    /* ================================================================== */
    'pipes-fifos' => [
        'slug' => 'pipes-fifos',
        'title' => 'Named Pipes (FIFOs)',
        'cat' => 'advanced',
        'tagline' => 'Anonymous pipes vs mkfifo — connecting processes that never met',
        'level' => 'intermediate',
        'tags' => ['pipes', 'fifo', 'ipc', 'advanced'],
        'sections' => [
            [
                'h' => 'Two kinds of pipe',
                'id' => 'two-kinds',
                'body' => [
                    '<p>The shell\'s <code>|</code> creates an <strong>anonymous pipe</strong>: a one-way kernel buffer connecting two processes that share a common ancestor (the shell spawned both). It has no name, no entry in the filesystem, and dies with its last user.</p>',
                    '<p>A <strong>named pipe</strong> or FIFO — created by <a href="' . lx_cmd_url('mkfifo') . '">mkfifo</a> — is the same mechanism with a directory entry. Any process, started at any time, can open it by path: one side reads, the other writes, and the kernel shuttles the bytes. It is the simplest IPC Linux offers.</p>',
                ],
                'ex' => [
                    ['t' => 'A pipe with a name in the filesystem', 'c' => 'mkfifo /tmp/teapot && ls -l /tmp/teapot', 'o' => [
                        '$ mkfifo /tmp/teapot',
                        '$ ls -l /tmp/teapot',
                        'prw-r--r-- 1 user user 0 Nov 15 15:20 /tmp/teapot',
                    ], 'x' => 'The leading <code>p</code> is the file type: pipe. Size 0 forever — the FIFO is a meeting point, not storage. Nothing you write to it touches the disk.'],
                ],
            ],
            [
                'h' => 'How opening a FIFO behaves',
                'id' => 'blocking',
                'body' => [
                    '<p>A FIFO\'s defining behavior: <code>open()</code> for writing blocks until a reader opens it, and vice versa. That rendezvous is the point — writer and reader synchronize through the open itself, with no polling and no busy-waiting. In the shell this shows up as commands that “hang”: a <code>cat &gt; fifo</code> waits for someone to read, and a <code>cat fifo</code> waits for someone to write.</p>',
                ],
                'ex' => [
                    ['t' => 'Two terminals, one FIFO', 'c' => 'echo "hello through the pipe" > /tmp/teapot', 'o' => [
                        '# terminal 1 — blocks until a reader appears:',
                        '$ echo "hello through the pipe" > /tmp/teapot',
                        '# terminal 2 — receives it the moment it opens:',
                        '$ cat /tmp/teapot',
                        'hello through the pipe',
                    ], 'x' => 'The writer\'s redirect held the line open until the reader arrived; one message flowed; both sides exited. Persistent readers can serve many writers — each message is delivered atomically if it fits the pipe buffer (64 KiB on modern Linux).'],
                ],
            ],
            [
                'h' => 'What FIFOs are good for',
                'id' => 'uses',
                'body' => [
                    '<p>Classic uses: letting unrelated programs talk without sockets (a log pump feeding a parser); one-shot handshakes between scripts; “mailbox” files where a daemon reads commands from a FIFO; and test harnesses. The limitations to remember: a FIFO carries a byte stream, not records or ports — for bidirectional or networked IPC you want Unix sockets; and if the reader is slow and the buffer fills, writers block.</p>',
                ],
                'ex' => [
                    ['t' => 'A one-line log pump', 'c' => 'tail -f app.log > /tmp/feed & grep --line-buffered ERROR < /tmp/feed > errors.log', 'o' => [
                        '$ mkfifo /tmp/feed',
                        '$ tail -f app.log > /tmp/feed &',
                        '$ grep --line-buffered ERROR < /tmp/feed > errors.log &',
                        '# new ERROR lines now flow app.log -> feed -> errors.log live',
                    ], 'x' => '<code>--line-buffered</code> matters: grep\'s default block buffering would hold lines for seconds. The FIFO decoupled the producer from the consumer — you can attach a different consumer at any time without restarting tail.'],
                ],
            ],
        ],
        'related' => ['mkfifo', 'tee', 'cat'],
        'refs' => [
            ['t' => 'man 3 mkfifo (semantics)', 'u' => 'https://man7.org/linux/man-pages/man3/mkfifo.3.html'],
            ['t' => 'man 7 pipe (pipe buffers)', 'u' => 'https://man7.org/linux/man-pages/man7/pipe.7.html'],
        ],
    ],

    /* ================================================================== */
    'file-descriptors' => [
        'slug' => 'file-descriptors',
        'title' => 'File Descriptors Explained',
        'cat' => 'advanced',
        'tagline' => 'The small integers behind every file, pipe, socket and terminal',
        'level' => 'intermediate',
        'tags' => ['file descriptors', 'kernel', 'advanced', 'pipes'],
        'sections' => [
            [
                'h' => 'A number that stands for an open thing',
                'id' => 'concept',
                'body' => [
                    '<p>A file descriptor is a process\'s handle to an open “file” — but “file” in the kernel\'s broad sense: a real file, a directory, a pipe, a socket, a terminal, a device. The <code>open()</code> system call returns a small integer (0, 1, 2, …) and every later operation — read, write, close — refers to that number.</p>',
                    '<p>Descriptors are per-process and inherited across <code>fork()</code> and <code>exec()</code>. That inheritance is why shell redirection works at all: the shell rearranges fds 0–2 <em>before</em> exec\'ing the command, and the command simply finds its input and output already connected.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'The standard trio: 0, 1, 2',
                'id' => 'standard',
                'body' => [
                    '<p>By convention every Unix process starts with three descriptors pre-opened: 0 = stdin, 1 = stdout, 2 = stderr. The numbers are not magic — they are just the first three slots — but the convention is so universal that redirection syntax is built around it: <code>2&gt;</code> redirects fd 2, <code>2&gt;&amp;1</code> points fd 2 wherever fd 1 points, and in Bash <code>&amp;&gt;file</code> sends both to one place.</p>',
                ],
                'ex' => [
                    ['t' => 'Look at your own descriptors', 'c' => 'ls -l /proc/$$/fd', 'o' => [
                        '$ ls -l /proc/$$/fd',
                        'total 0',
                        'lrwx------ 1 user user 64 Nov 15 16:02 0 -> /dev/pts/0',
                        'lrwx------ 1 user user 64 Nov 15 16:02 1 -> /dev/pts/0',
                        'lrwx------ 1 user user 64 Nov 15 16:02 2 -> /dev/pts/0',
                        'lrwx------ 1 user user 64 Nov 15 16:02 255 -> /proc/20341/fd',
                    ], 'x' => 'The shell\'s fds 0, 1 and 2 all point at the terminal device (/dev/pts/0) — which is exactly why typing appears on screen and program output comes back to you. fd 255 is bash\'s internal bookkeeping.'],
                ],
            ],
            [
                'h' => '“Too many open files”',
                'id' => 'limits',
                'body' => [
                    '<p>Descriptors are a finite resource: each open fd costs kernel memory, so limits apply — a soft limit you may raise and a hard limit only root can lift. Long-running services that leak fds (opening logs or sockets without closing) eventually hit <code>Too many open files</code> and start failing mysteriously. Diagnosis: check the count in <code>/proc/&lt;pid&gt;/fd</code>, compare with <code>ulimit -n</code>, and find the leak.</p>',
                ],
                'ex' => [
                    ['t' => 'Count a process’s open descriptors', 'c' => 'ls /proc/1/fd | wc -l && ulimit -n', 'o' => [
                        '$ ls /proc/1/fd | wc -l',
                        '74',
                        '$ ulimit -n',
                        '1024',
                    ], 'x' => 'PID 1 (systemd) has 74 descriptors open against a soft limit of 1024 — healthy. A web server creeping toward its limit is the classic leak signature; <code>lsof -p PID</code> shows which files each fd belongs to.'],
                ],
            ],
            [
                'h' => 'Descriptors are the unifying idea',
                'id' => 'unification',
                'body' => [
                    '<p>Once you see fds as “generic open things”, several Linux behaviors snap into focus. Why can you <code>cat</code> a device like <code>/dev/urandom</code>? Because reading works on any fd. Why does <code>exec 3&gt; file</code> in a script give you a private output channel? Because fd 3 is just another slot. Why do sockets, pipes and files all “just work” with redirection? Because they are all descriptors — the kernel\'s one interface to open resources.</p>',
                ],
                'ex' => [
                    ['t' => 'Open a private descriptor in the shell', 'c' => 'exec 3>/tmp/private.log && echo "via fd 3" >&3 && exec 3>&- && cat /tmp/private.log', 'o' => [
                        '$ exec 3>/tmp/private.log',
                        '$ echo "via fd 3" >&3',
                        '$ exec 3>&-',
                        '$ cat /tmp/private.log',
                        'via fd 3',
                    ], 'x' => 'fd 3 stayed open across commands (that is what exec does), so several commands can write to one file without re-opening it; <code>3&gt;&amp;-</code> closes it again. This is the mechanism behind bash\'s fancier logging tricks.'],
                ],
            ],
        ],
        'related' => ['tee', 'mkfifo', 'ulimit', 'lsof'],
        'refs' => [
            ['t' => 'File descriptor — man 2 open / overview', 'u' => 'https://man7.org/linux/man-pages/man2/open.2.html'],
            ['t' => 'man 5 proc (/proc/pid/fd)', 'u' => 'https://man7.org/linux/man-pages/man5/proc.5.html'],
        ],
    ],

    /* ================================================================== */
    'proc-filesystem' => [
        'slug' => 'proc-filesystem',
        'title' => 'The /proc Filesystem',
        'cat' => 'advanced',
        'tagline' => 'Kernel and process state exposed as virtual files — ps, top and free all read it',
        'level' => 'intermediate',
        'tags' => ['proc', 'kernel', 'processes', 'advanced'],
        'sections' => [
            [
                'h' => 'A filesystem that is really a kernel API',
                'id' => 'concept',
                'body' => [
                    '<p><code>/proc</code> contains no files on any disk. It is a virtual filesystem the kernel generates on demand: reading a “file” triggers a function that formats live kernel data as text; writing to some files changes kernel state. It is the original kernel-to-userspace interface, and dozens of everyday tools — <a href="' . lx_cmd_url('ps') . '">ps</a>, <a href="' . lx_cmd_url('top') . '">top</a>, <a href="' . lx_cmd_url('free') . '">free</a>, <a href="' . lx_cmd_url('uptime') . '">uptime</a> — are thin wrappers around reads from it.</p>',
                ],
                'ex' => [
                    ['t' => 'File sizes are lies (by design)', 'c' => 'ls -l /proc/uptime /proc/meminfo', 'o' => [
                        '$ ls -l /proc/uptime /proc/meminfo',
                        '-r--r--r-- 1 root root 0 Nov 15 16:20 /proc/uptime',
                        '-r--r--r-- 1 root root 0 Nov 15 16:20 /proc/meminfo',
                    ], 'x' => 'Size zero, timestamped at boot — because there is no data <em>in</em> them. The content is synthesized at the instant you read. <code>cat</code> one and you are querying the kernel.'],
                ],
            ],
            [
                'h' => 'Per-process directories',
                'id' => 'per-process',
                'body' => [
                    '<p>Each running process gets a directory <code>/proc/&lt;pid&gt;</code> holding its identity and state: <code>cmdline</code> (the command line, NUL-separated), <code>environ</code> (its environment), <code>status</code> (human-readable state, UIDs, memory), <code>cwd</code> and <code>exe</code> (symlinks to its working directory and binary), <code>fd/</code> (its open file descriptors), and <code>maps</code> (its memory layout). This is where ps gets everything it reports — and you can inspect any of it directly.</p>',
                ],
                'ex' => [
                    ['t' => 'Inspect a process without any tools', 'c' => 'tr "\\0" " " < /proc/self/cmdline; echo; grep -E "^(Name|Pid|VmRSS)" /proc/self/status', 'o' => [
                        '$ tr "\\0" " " < /proc/self/cmdline; echo',
                        'tr \\0   /proc/self/cmdline ',
                        '$ grep -E "^(Name|Pid|VmRSS)" /proc/self/status',
                        'Name:  grep',
                        'Pid:  21044',
                        'VmRSS:    2312 kB',
                    ], 'x' => '<code>/proc/self</code> always refers to whichever process reads it — here the tr/grep commands themselves. cmdline reconstructs the invocation; status shows the resident memory. No ps required.'],
                ],
            ],
            [
                'h' => 'System-wide information',
                'id' => 'system-wide',
                'body' => [
                    '<p>The non-numeric files describe the whole system. <code>/proc/cpuinfo</code> (per-core CPU details — what <a href="' . lx_cmd_url('lscpu') . '">lscpu</a> formats), <code>/proc/meminfo</code> (memory breakdown — free\'s source), <code>/proc/loadavg</code> (the load averages uptime prints), <code>/proc/version</code> (kernel build string), <code>/proc/mounts</code> (what is mounted where), <code>/proc/net/*</code> (sockets and interfaces — the source for ss and netstat).</p>',
                ],
                'ex' => [
                    ['t' => 'The one-liner behind “free”', 'c' => 'grep -E "^(MemTotal|MemAvailable):" /proc/meminfo', 'o' => [
                        '$ grep -E "^(MemTotal|MemAvailable):" /proc/meminfo',
                        'MemTotal:       16252928 kB',
                        'MemAvailable:    9123844 kB',
                    ], 'x' => 'MemAvailable is the honest “how much can I still use?” number — it accounts for reclaimable caches, which is why it can be far larger than MemFree on a healthy system.'],
                ],
            ],
            [
                'h' => 'Writing to /proc: sysctl in disguise',
                'id' => 'writing',
                'body' => [
                    '<p>Some proc files are writable settings — the same knobs the <a href="' . lx_cmd_url('sysctl') . '">sysctl</a> command manages. <code>/proc/sys/</code> is the writable tree: echo a value to set it now, or use sysctl (and <code>/etc/sysctl.d/</code>) to make it persistent. Two famous examples: <code>/proc/sys/net/ipv4/ip_forward</code> (turn the box into a router) and <code>/proc/sys/vm/drop_caches</code> (evict page cache — a benchmarking tool, not a performance knob).</p>',
                ],
                'ex' => [
                    ['t' => 'A writable kernel switch', 'c' => 'cat /proc/sys/net/ipv4/ip_forward', 'o' => [
                        '$ cat /proc/sys/net/ipv4/ip_forward',
                        '0',
                        '# enable with: sudo sysctl -w net.ipv4.ip_forward=1',
                    ], 'x' => 'Zero means “do not route packets between interfaces”. The dotted sysctl name maps one-to-one to the path under /proc/sys — the two interfaces are the same knob.'],
                ],
            ],
        ],
        'related' => ['sysctl', 'ps', 'free', 'top', 'lsof'],
        'refs' => [
            ['t' => 'man 5 proc — the definitive reference', 'u' => 'https://man7.org/linux/man-pages/man5/proc.5.html'],
            ['t' => 'The /proc filesystem — kernel docs', 'u' => 'https://docs.kernel.org/filesystems/proc.html'],
        ],
    ],

    /* ================================================================== */
    'sys-filesystem' => [
        'slug' => 'sys-filesystem',
        'title' => 'The /sys Filesystem',
        'cat' => 'advanced',
        'tagline' => 'Devices, drivers and their tunables — the modern successor to /proc for hardware',
        'level' => 'intermediate',
        'tags' => ['sysfs', 'kernel', 'hardware', 'advanced'],
        'sections' => [
            [
                'h' => 'sysfs: the hardware tree',
                'id' => 'concept',
                'body' => [
                    '<p><code>/sys</code> (sysfs) exposes the kernel\'s device model: every bus, device, driver and class in a hierarchy of directories and small attribute files. It was introduced to bring order to the hardware chaos that <code>/proc</code> had accumulated — <code>/proc</code> kept process and system info, <code>/sys</code> took over devices and drivers.</p>',
                    '<p>Where <code>/proc</code> files tend to be formatted reports, sysfs attributes are usually one value per file — a number, a string, a yes/no — designed to be trivially readable and writable by scripts.</p>',
                ],
                'ex' => [
                    ['t' => 'One attribute, one value', 'c' => 'cat /sys/class/net/eth0/address && cat /sys/class/thermal/thermal_zone0/temp', 'o' => [
                        '$ cat /sys/class/net/eth0/address',
                        '52:54:00:9a:bc:de',
                        '$ cat /sys/class/thermal/thermal_zone0/temp',
                        '42800',
                    ], 'x' => 'The MAC address as a plain string, the CPU temperature in millidegrees Celsius (42.8 °C). Reading hardware state is just <code>cat</code> — no special tools, no parsing.'],
                ],
            ],
            [
                'h' => 'The three useful hierarchies',
                'id' => 'layout',
                'body' => [
                    '<p><code>/sys/devices</code> is the real tree — every device by its physical/bus position, the source of truth. <code>/sys/class</code> groups devices by <em>function</em> (net/, block/, backlight/, thermal/…) with symlinks into devices — the hierarchy you will browse. <code>/sys/module</code> lists loaded kernel modules and their parameters. When a tool says “device X”, its sysfs directory is where the details live.</p>',
                ],
                'ex' => [
                    ['t' => 'Browse devices by class', 'c' => 'ls /sys/class/net && ls /sys/block', 'o' => [
                        '$ ls /sys/class/net',
                        'eth0  lo  wlan0',
                        '$ ls /sys/block',
                        'nvme0n1  sda',
                    ], 'x' => 'Network interfaces and block devices, one symlink each into /sys/devices. The entries here correspond exactly to what ip and lsblk report — because those tools read these directories.'],
                ],
            ],
            [
                'h' => 'Changing driver behavior at runtime',
                'id' => 'tuning',
                'body' => [
                    '<p>Many attributes are writable: brightness of a backlight, charge thresholds of some laptop batteries, LED states, queue depths of block devices. Writing a value applies immediately, no driver reload. Persistence is your job — udev rules or systemd-tmpfiles re-apply settings at boot, since sysfs resets when the driver reloads.</p>',
                ],
                'ex' => [
                    ['t' => 'Set screen brightness directly', 'c' => 'cat /sys/class/backlight/intel_backlight/max_brightness && echo 400 > /sys/class/backlight/intel_backlight/brightness', 'o' => [
                        '$ cat /sys/class/backlight/intel_backlight/max_brightness',
                        '7500',
                        '$ echo 400 | sudo tee /sys/class/backlight/intel_backlight/brightness',
                        '400',
                    ], 'x' => 'Read max first — scales vary wildly between vendors. The tee pattern is needed because a plain redirect would run as your user; the write must be root\'s.'],
                ],
            ],
            [
                'h' => 'How tools build on it',
                'id' => 'tools',
                'body' => [
                    '<p>udev (device hotplug events) walks sysfs when a USB stick is plugged in to decide its name and permissions; <code>lsblk</code> and <code>lsusb</code>/<code>lspci</code> format sysfs data; kernel module tools read <code>/sys/module</code>. Once you know sysfs, “where does this tool get that number?” stops being a mystery — the answer is almost always a file under /sys.</p>',
                ],
                'ex' => [
                    ['t' => 'Trace a module parameter', 'c' => 'ls /sys/module/nvme/parameters/ 2>/dev/null | head -3', 'o' => [
                        '$ ls /sys/module/nvme/parameters/ 2>/dev/null | head -3',
                        'io_timeout',
                        'poll_queues',
                        'write_queues',
                    ], 'x' => 'These files show the <em>live</em> parameter values of the nvme driver — the same values you could set at module load time with modprobe options. Reading them requires zero privileged APIs.'],
                ],
            ],
        ],
        'related' => ['sysctl', 'modprobe', 'lsmod', 'lsblk', 'lspci'],
        'refs' => [
            ['t' => 'sysfs — kernel documentation', 'u' => 'https://docs.kernel.org/filesystems/sysfs.html'],
            ['t' => 'The /proc filesystem (comparison section)', 'u' => 'https://man7.org/linux/man-pages/man5/proc.5.html'],
        ],
    ],

    /* ================================================================== */
    'namespaces' => [
        'slug' => 'namespaces',
        'title' => 'Linux Namespaces',
        'cat' => 'advanced',
        'tagline' => 'PID, network, mount, user and more — the isolation layer that makes containers possible',
        'level' => 'advanced',
        'tags' => ['namespaces', 'containers', 'kernel', 'isolation', 'advanced'],
        'sections' => [
            [
                'h' => 'One kernel, many views',
                'id' => 'concept',
                'body' => [
                    '<p>A namespace wraps one kind of global system resource and gives the processes inside it the illusion of owning it. The kernel keeps one instance of “the truth” but maintains multiple views: inside a PID namespace you can be PID 1 while the host sees PID 24117; inside a network namespace you have your own interfaces and routing table; inside a mount namespace your mounts are invisible to everyone else.</p>',
                    '<p>Containers are nothing more exotic than a process placed into several namespaces at once, plus a cgroup budget. No virtual machine, no second kernel — just restricted views of the one kernel you already run.</p>',
                ],
                'ex' => [
                    ['t' => 'See your namespaces', 'c' => 'lsns -t pid -o NS,TYPE,NTASKS,COMMAND | head -4', 'o' => [
                        '$ lsns -t pid -o NS,TYPE,NTASKS,COMMAND | head -4',
                        '       NS TYPE  NTASKS COMMAND',
                        ' 4026531836 pid      213 /sbin/init',
                        ' 4026532221 pid        1 nginx',
                        ' 4026532299 pid       24 postgres',
                    ], 'x' => 'The init process owns the root namespace with 213 tasks. The nginx and postgres entries each live in their own PID namespace — where each is its own PID 1, unaware of the others.'],
                ],
            ],
            [
                'h' => 'The eight namespaces',
                'id' => 'types',
                'body' => [
                    '<p><strong>pid</strong> — own process numbering. <strong>net</strong> — own interfaces, addresses, routes, firewall, sockets. <strong>mnt</strong> — own mount table. <strong>uts</strong> — own hostname. <strong>ipc</strong> — own SysV/POSIX queues. <strong>user</strong> — own UID map: UID 0 inside maps to an unprivileged host UID. <strong>cgroup</strong> — own view of the cgroup tree. <strong>time</strong> (since kernel 5.6) — own CLOCK_MONOTONIC/BOOTTIME offsets.</p>',
                    '<p>The <strong>user namespace</strong> is the keystone for unprivileged containers: it lets a normal user “be root” inside a box of namespaces without any host privilege, because the mapping ensures their powers apply only to resources they already own.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'Creating namespaces by hand',
                'id' => 'unshare',
                'body' => [
                    '<p><a href="' . lx_cmd_url('unshare') . '">unshare</a> runs a program in new namespaces — the manual, container-from-first-principles tool. A UTS namespace makes the hostname change private; a mount namespace with <code>propagation private</code> stops your mounts leaking to the host; adding <code>-U -r</code> maps your user to root inside.</p>',
                ],
                'ex' => [
                    ['t' => 'Your own hostname, in one command', 'c' => 'sudo unshare -u sh -c \'hostname sandbox && hostname\'', 'o' => [
                        '$ sudo unshare -u sh -c \'hostname sandbox && hostname\'',
                        'sandbox',
                        '$ hostname',
                        'workstation',
                    ], 'x' => 'Inside the new UTS namespace the hostname became “sandbox” — a full, kernel-enforced illusion. The outer shell still sees the real name. Extend the same trick to mounts, PIDs and networks step by step, and you have built a container with your own hands.'],
                ],
            ],
            [
                'h' => 'Entering existing namespaces',
                'id' => 'nsenter',
                'body' => [
                    '<p><a href="' . lx_cmd_url('nsenter') . '">nsenter</a> does the reverse: it runs a program <em>inside</em> the namespaces of an existing process. It is how you get a shell “into” a container from the host when the container has no shell of its own, and how debugging tools attach to sandboxed processes.</p>',
                ],
                'ex' => [
                    ['t' => 'Shell inside a container, from the host', 'c' => 'PID=$(pgrep -f \'nginx: master\' | head -1); sudo nsenter -t $PID -m -u -p -n sh', 'o' => [
                        '$ PID=$(pgrep -f \'nginx: master\' | head -1)',
                        '$ sudo nsenter -t $PID -m -u -p -n sh',
                        '# ps -p 1 -o comm',
                        'COMMAND',
                        'nginx',
                    ], 'x' => 'We entered nginx\'s mount, UTS, PID and network namespaces at once — so from this shell, PID 1 is nginx and the filesystem is the container\'s. The flags mirror what unshare creates.'],
                ],
            ],
        ],
        'related' => ['unshare', 'nsenter', 'getcap', 'modprobe'],
        'refs' => [
            ['t' => 'man 7 namespaces — the definitive reference', 'u' => 'https://man7.org/linux/man-pages/man7/namespaces.7.html'],
            ['t' => 'man 1 unshare', 'u' => 'https://man7.org/linux/man-pages/man1/unshare.1.html'],
            ['t' => 'Namespaces — kernel docs', 'u' => 'https://man7.org/linux/man-pages/man7/namespaces.7.html'],
        ],
    ],

    /* ================================================================== */
    'cgroups' => [
        'slug' => 'cgroups',
        'title' => 'Control Groups (cgroups)',
        'cat' => 'advanced',
        'tagline' => 'Group processes and cap their CPU, memory and I/O — the resource half of containers',
        'level' => 'advanced',
        'tags' => ['cgroups', 'containers', 'kernel', 'resources', 'advanced'],
        'sections' => [
            [
                'h' => 'What a cgroup is',
                'id' => 'concept',
                'body' => [
                    '<p>Namespaces isolate <em>what processes can see</em>; cgroups limit <em>what they can use</em>. A control group is a kernel object that collects a set of processes and applies resource controllers to them: cpu, memory, io, pids, cpuset and more. A process in a memory-capped cgroup that asks for more RAM gets the OOM treatment <em>within the group</em> — the host stays healthy.</p>',
                    '<p>There are two versions: cgroup v1 (one hierarchy per controller, still default on some enterprise systems) and cgroup v2 (one unified hierarchy, default on all modern distributions). The day-to-day interface is the same either way: directories under <code>/sys/fs/cgroup</code>, configuration by writing to files.</p>',
                ],
                'ex' => [
                    ['t' => 'Which version is running?', 'c' => 'stat -fc %T /sys/fs/cgroup/', 'o' => [
                        '$ stat -fc %T /sys/fs/cgroup/',
                        'cgroup2fs',
                    ], 'x' => '<code>cgroup2fs</code> means the unified v2 hierarchy — what you get on Ubuntu 24.04, Fedora, Debian 12 and current Arch. <code>tmpfs</code> with subdirectories named after controllers indicates legacy v1.'],
                ],
            ],
            [
                'h' => 'The controllers you will meet',
                'id' => 'controllers',
                'body' => [
                    '<p><strong>memory</strong> caps RAM and swap (<code>memory.max</code>, <code>memory.swap.max</code>) and counts usage precisely. <strong>cpu</strong> shares out CPU time (<code>cpu.max</code> = period+quota, e.g. 100000 50000 = half a core). <strong>io</strong> limits IOPS/bytes per second per device. <strong>pids</strong> stops fork bombs cold by capping task count.</p>',
                    '<p>Under systemd — which manages the v2 tree on every modern distro — the groups you see are <em>slices, scopes and services</em>, and the recommended way to set limits is a unit file property, not raw file writes.</p>',
                ],
                'ex' => [
                    ['t' => 'Cap a service to 512 MiB under systemd', 'c' => 'sudo systemctl set-property app.service MemoryMax=512M', 'o' => [
                        '$ sudo systemctl set-property app.service MemoryMax=512M',
                        '$ systemctl show app.service -p MemoryMax -p MemoryCurrent',
                        'MemoryMax=536870912',
                        'MemoryCurrent=189341696',
                    ], 'x' => 'The service now lives in a cgroup with a 512 MiB ceiling; exceeding it triggers the group-local OOM killer. The current usage line shows the accounting cgroups give you for free.'],
                ],
            ],
            [
                'h' => 'Observing resource use',
                'id' => 'observing',
                'body' => [
                    '<p>Every cgroup exposes live counters, so “which service eats my memory?” becomes a file read rather than a guess. <code>memory.current</code> is the headline number; <code>memory.stat</code> breaks it into anon, file cache, kernel; <code>cpu.stat</code> accumulates used cycles. systemd\'s <code>systemd-cgtop</code> is a top for cgroups.</p>',
                ],
                'ex' => [
                    ['t' => 'Find the memory hog by service', 'c' => 'systemd-cgtop -m --order=memory | head -6', 'o' => [
                        '$ systemd-cgtop -m --order=memory | head -6',
                        'Control Group           Tasks   %CPU   Memory  Input/s  Output/s',
                        '/                              213    3.2     6.1G        -        -',
                        '/user.slice                    61    1.1     2.4G        -        -',
                        '/system.slice/postgresql       24    0.9     1.7G        -        -',
                        '/system.slice/nginx             3    0.1    84.2M        -        -',
                    ], 'x' => 'Ranked by memory: the users\' session slice, then postgresql. From here you can drill in — <code>cat /sys/fs/cgroup/system.slice/postgresql.service/memory.current</code> — or immediately cap a group that misbehaves.'],
                ],
            ],
            [
                'h' => 'cgroups + namespaces = containers',
                'id' => 'containers',
                'body' => [
                    '<p>Strip Docker to its bones and this is what remains: <code>unshare</code> the process into namespaces (own PID space, own network, own mounts), place it in a cgroup (own CPU/memory/io budget), pivot_root into an image directory, and exec the entrypoint. Every feature beyond that — images, registries, networks — is tooling on top of these two kernel primitives. Understanding them is what makes container behavior predictable instead of magical.</p>',
                ],
                'ex' => [
                    ['t' => 'A container\'s cgroup membership', 'c' => 'cat /proc/$(pgrep -f \'nginx: worker\' | head -1)/cgroup', 'o' => [
                        '$ cat /proc/$(pgrep -f \'nginx: worker\' | head -1)/cgroup',
                        '0::/system.slice/docker-9f3b1c2d....scope',
                    ], 'x' => 'The v2 format: version prefix, then the path in the unified hierarchy. This worker lives in a docker scope under systemd\'s system.slice — the host-enforced budget its container was started with.'],
                ],
            ],
        ],
        'related' => ['systemctl', 'unshare', 'nsenter', 'ulimit'],
        'refs' => [
            ['t' => 'man 7 cgroups — the definitive reference', 'u' => 'https://man7.org/linux/man-pages/man7/cgroups.7.html'],
            ['t' => 'cgroup v2 — kernel documentation', 'u' => 'https://docs.kernel.org/admin-guide/cgroup-v2.html'],
        ],
    ],

    /* ================================================================== */
    'capabilities' => [
        'slug' => 'capabilities',
        'title' => 'Linux Capabilities',
        'cat' => 'advanced',
        'tagline' => 'Splitting root into 40 precise privileges — run ping without root, port 443 without everything',
        'level' => 'advanced',
        'tags' => ['capabilities', 'security', 'root', 'advanced'],
        'sections' => [
            [
                'h' => 'The problem with root being all-or-nothing',
                'id' => 'concept',
                'body' => [
                    '<p>Traditionally, privileged operations checked one thing: “is UID 0?”. But the kernel actually performs dozens of distinct privileged checks — bind a low port, load a module, set the clock, open a raw socket, override file permissions. Capabilities break the single root switch into these individual units, so a program can hold exactly the powers it needs and none it does not.</p>',
                    '<p>A process has several capability sets (permitted, effective, inheritable, bounding); a file can carry capabilities in its extended attributes, which the kernel grants when the file is executed — the modern, fine-grained replacement for the blunt SUID bit.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'The capabilities you will meet',
                'id' => 'common',
                'body' => [
                    '<p><code>CAP_NET_BIND_SERVICE</code> — bind ports below 1024 (the one web servers want). <code>CAP_NET_RAW</code> — raw sockets, needed by ping and tcpdump. <code>CAP_SYS_TIME</code> — set the clock. <code>CAP_DAC_OVERRIDE</code> — bypass file permission checks (most of what “being root” feels like). <code>CAP_SYS_ADMIN</code> — the catch-all “admin” capability, the one you should be most reluctant to grant. The full list is in <code>man 7 capabilities</code>.</p>',
                ],
                'ex' => [
                    ['t' => 'Why ping works unprivileged', 'c' => 'getcap /usr/bin/ping', 'o' => [
                        '$ getcap /usr/bin/ping',
                        '/usr/bin/ping cap_net_raw=ep',
                    ], 'x' => 'The binary carries <code>cap_net_raw</code> in its effective and permitted sets. It opens raw sockets without anyone being root — precisely one capability, no more. This is the model to copy.'],
                ],
            ],
            [
                'h' => 'Granting capabilities',
                'id' => 'granting',
                'body' => [
                    '<p><a href="' . lx_cmd_url('setcap') . '">setcap</a> attaches capabilities to a binary; <a href="' . lx_cmd_url('getcap') . '">getcap</a> audits them. The classic win: let a non-root service bind port 443 directly, removing both the SUID bit and the “run as root” workaround in one move.</p>',
                ],
                'ex' => [
                    ['t' => 'Port 443 without root', 'c' => 'sudo setcap cap_net_bind_service=+ep /usr/local/bin/myweb && getcap /usr/local/bin/myweb', 'o' => [
                        '$ sudo setcap cap_net_bind_service=+ep /usr/local/bin/myweb',
                        '$ getcap /usr/local/bin/myweb',
                        '/usr/local/bin/myweb cap_net_bind_service=ep',
                    ], 'x' => '=+ep adds the capability to the effective and permitted sets. Now an unprivileged user can start myweb on 443. A plain copy of the file loses the attribute — capabilities live in xattrs, so <code>cp</code> and <code>scp</code> drop them unless told otherwise.'],
                ],
            ],
            [
                'h' => 'Auditing and hardening',
                'id' => 'auditing',
                'body' => [
                    '<p>Capabilities scatter privileges across binaries, so periodic audits matter: <code>getcap -r /</code> lists every privileged file on the system. Watch for <code>cap_sys_admin</code>, <code>cap_dac_override</code> and <code>cap_setuid</code> on unexpected binaries — any of them is a potential privilege-escalation path, exactly like a stray SUID root file.</p>',
                ],
                'ex' => [
                    ['t' => 'Full-system capability audit', 'c' => 'sudo getcap -r / 2>/dev/null', 'o' => [
                        '$ sudo getcap -r / 2>/dev/null',
                        '/usr/bin/ping cap_net_raw=ep',
                        '/usr/bin/traceroute6-realtime cap_net_raw=ep',
                        '/usr/sbin/arping cap_net_raw=ep',
                        '/usr/local/bin/myweb cap_net_bind_service=ep',
                    ], 'x' => 'A clean result: each binary holds the one capability its job needs. The day an unknown path shows <code>cap_sys_admin</code> here is the day to ask who put it there and why.'],
                ],
            ],
        ],
        'related' => ['getcap', 'setcap', 'chmod', 'sudo'],
        'refs' => [
            ['t' => 'man 7 capabilities — the definitive reference', 'u' => 'https://man7.org/linux/man-pages/man7/capabilities.7.html'],
            ['t' => 'man 8 setcap', 'u' => 'https://man7.org/linux/man-pages/man8/setcap.8.html'],
        ],
    ],

    /* ================================================================== */
    'system-calls' => [
        'slug' => 'system-calls',
        'title' => 'System Calls: The Kernel API',
        'cat' => 'advanced',
        'tagline' => 'open, read, write, fork, execve — the 400 functions every program ultimately calls',
        'level' => 'advanced',
        'tags' => ['system calls', 'kernel', 'strace', 'advanced'],
        'sections' => [
            [
                'h' => 'The only door into the kernel',
                'id' => 'concept',
                'body' => [
                    '<p>User programs cannot touch hardware, other processes\' memory, or the filesystem directly — the CPU enforces a split between unprivileged user mode and privileged kernel mode. A <strong>system call</strong> is the controlled doorway: user code places a request number and arguments in registers, executes a special instruction, and the kernel performs the operation on its behalf. That is the entire boundary of trust in a Linux system.</p>',
                    '<p>Everything you do on the command line is user-space decoration over these calls. <code>ls</code> is a loop of <code>openat</code>, <code>getdents64</code> and <code>write</code>. Starting a program is <code>fork</code>/<code>clone</code> plus <code>execve</code>. “Permission denied” is the kernel\'s <code>EACCES</code> return from <code>open</code>.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'The essential dozen',
                'id' => 'essential',
                'body' => [
                    '<p><code>open</code>/<code>close</code>/<code>read</code>/<code>write</code> — files and, because descriptors are generic, pipes, sockets and devices too. <code>lseek</code> — position. <code>stat</code>/<code>fstat</code> — metadata. <code>mmap</code> — map files into memory. <code>clone</code>/<code>fork</code> — new processes; <code>execve</code> — replace program; <code>exit_group</code> — end with a status (the exit code). <code>wait4</code> — reap children. <code>socket</code>/<code>connect</code>/<code>bind</code>/<code>accept</code> — networking. <code>ioctl</code> — everything with a device-shaped hole.</p>',
                ],
                'ex' => [
                    ['t' => 'The heart of “ls”, exposed', 'c' => 'strace -e openat,getdents64 ls /etc/hostname 2>&1 | head -8', 'o' => [
                        '$ strace -e openat,getdents64 ls /etc/hostname 2>&1 | head -8',
                        'openat(AT_FDCWD, "/etc/ld.so.cache", O_RDONLY|O_CLOEXEC) = 3',
                        'openat(AT_FDCWD, "/lib/x86_64-linux-gnu/libselinux.so.1", O_RDONLY|O_CLOEXEC) = 3',
                        'getdents64(3, 0x55e6a6c1c6f0 /* 7 entries */, 32768) = 208',
                        'getdents64(3, 0x55e6a6c1c6f0 /* 0 entries */, 32768) = 0',
                        'openat(AT_FDCWD, "/etc/hostname", O_RDONLY|O_CLOEXEC) = 3',
                        '/etc/hostname',
                    ], 'x' => 'Before listing anything, ls opens its shared libraries; then reads directory entries in a getdents64 loop; then opens the file it was asked about. Four syscalls and you already understand the program better than its man page told you.'],
                ],
            ],
            [
                'h' => 'Errors are numbers',
                'id' => 'errors',
                'body' => [
                    '<p>On failure a syscall returns a small negative errno: <code>ENOENT</code> (no such file), <code>EACCES</code> (permission denied), <code>EEXIST</code> (already exists), <code>ENOSPC</code> (disk full), <code>EINTR</code> (interrupted by a signal — retry). C libraries translate these into the messages you see, but the <em>cause</em> is always one small integer. Strace shows both: the call, and the errno it returned.</p>',
                ],
                'ex' => [
                    ['t' => 'Permission denied, precisely', 'c' => 'strace cat /etc/shadow 2>&1 | tail -2', 'o' => [
                        '$ strace cat /etc/shadow 2>&1 | tail -2',
                        'openat(AT_FDCWD, "/etc/shadow", O_RDONLY) = -1 EACCES (Permission denied)',
                        'cat: /etc/shadow: Permission denied',
                    ], 'x' => 'The raw answer: <code>openat</code> returned <code>-1 EACCES</code>. cat merely relayed it. When an application shows a vague error, strace finds the syscall that failed and the exact errno — often the fastest debugging path available.'],
                ],
            ],
            [
                'h' => 'Why command-line people should care',
                'id' => 'why-care',
                'body' => [
                    '<p><a href="' . lx_cmd_url('strace') . '">strace</a> turns any black box transparent: “why is this program slow?” becomes “it is stat-ing 40,000 files” or “it retries the same connect”. Performance analysis (a program that makes 100,000 tiny reads is slow because of syscall overhead, not the disk) and security analysis (what files does this binary touch?) both reduce to reading call streams. It is the closest thing Linux has to X-ray vision.</p>',
                ],
                'ex' => [
                    ['t' => 'Find what a program is stuck on', 'c' => 'strace -p 4312 -e trace=network,read 2>&1 | head -4', 'o' => [
                        '$ strace -p 4312 -e trace=network,read 2>&1 | head -4',
                        'strace: Process 4312 attached',
                        'accept4(4, {sa_family=AF_INET, sin_port=htons(51423), sin_addr=inet_addr("10.0.0.9")}, [16], SOCK_CLOEXEC) = 5',
                        'read(5, "GET /health HTTP/1.1\\r\\nHost: i", 8192) = 44',
                    ], 'x' => 'Attach to a running process, filter to network and read calls: the program accepted a connection and read an HTTP request. No logs, no debug build — the kernel reported what happened because the kernel is where it happened.'],
                ],
            ],
        ],
        'related' => ['strace', 'ltrace', 'gdb', 'ps'],
        'refs' => [
            ['t' => 'man 2 syscalls (list and intro)', 'u' => 'https://man7.org/linux/man-pages/man2/syscalls.2.html'],
            ['t' => 'man 1 strace', 'u' => 'https://man7.org/linux/man-pages/man1/strace.1.html'],
        ],
    ],
];
