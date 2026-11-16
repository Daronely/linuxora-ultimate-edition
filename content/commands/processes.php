<?php
/**
 * LINUXORA — Command docs: 06 Process Management (part 1).
 * ps, top, htop, pgrep, pkill, kill, killall, nice
 */

return [

    'ps' => [
        'name' => 'ps',
        'cat' => 'processes',
        'sub' => 'listing-processes',
        'level' => 'beginner',
        'tagline' => 'Report a snapshot of running processes',
        'overview' => [
            '<p><code>ps</code> captures the process list at one instant. The two invocations that cover 95% of real use: <code>ps aux</code> — every process on the system, BSD-style flags, full detail columns; and <code>ps -ef</code> — the same via System V style, showing PPID so you can trace parentage.</p>',
            '<p>Its superpower is post-filtering: pipe into grep (or use <code>-C name</code>, <code>-u user</code>) to answer “is it running, as whom, with what PID, eating how much memory?”. For a <em>live</em> view, see <a href="' . lx_cmd_url('top') . '">top</a>.</p>',
        ],
        'usage' => [
            '<p>List all processes with CPU/memory usage</p>',
            '<p>Find a specific process and its PID</p>',
            '<p>See which user owns what</p>',
            '<p>Trace parent-child relationships (ps -ef)</p>',
            '<p>Feed PIDs into kill or monitoring scripts</p>',
        ],
        'syntax' => 'ps [OPTIONS]',
        'params' => [
            ['f' => 'aux', 'd' => 'The classic: ALL users\' processes, user-oriented format with %CPU, %MEM, state, start time and command.', 'e' => 'ps aux'],
            ['f' => '-ef', 'd' => 'System V style: every process with UID, PID, PPID and start time.', 'e' => 'ps -ef'],
            ['f' => '-C NAME', 'd' => 'Select by exact command name (no grep needed).', 'e' => 'ps -C nginx'],
            ['f' => '-u USER', 'd' => 'Select by user.', 'e' => 'ps -u www-data'],
            ['f' => '-p PID', 'd' => 'Select by PID list.', 'e' => 'ps -p 1'],
            ['f' => '--sort=COL', 'd' => 'Order output: -%cpu, -%mem, pid, etc.', 'e' => 'ps aux --sort=-%mem'],
            ['f' => '-o FORMAT', 'd' => 'Choose columns exactly: pid,ppid,user,%cpu,%mem,rss,stat,etime,args.', 'e' => 'ps -eo pid,user,args'],
            ['f' => '--forest', 'd' => 'ASCII tree showing parent-child relationships.', 'e' => 'ps -ef --forest'],
        ],
        'examples' => [
            ['t' => 'The standard snapshot', 'c' => 'ps aux | head -5', 'o' => [
                '$ ps aux | head -5',
                'USER  PID  %CPU %MEM    VSZ   RSS TTY   STAT START  TIME COMMAND',
                'root     1   0.0  0.5 167404 11808 ?     Ss   08:40   0:02 /sbin/init',
                'root   213   0.0  0.3  23444  7040 ?     Ss   08:40   0:00 /lib/systemd/systemd-journald',
                'root   281   0.0  0.1  74788  3488 ?     Ss   08:40   0:00 /usr/sbin/cron -f -P',
                'www-dat 812   0.3  1.2 186512 24912 ?     S    08:41   0:41 nginx: worker process',
            ], 'x' => 'Every process, every user. RSS is resident memory in KiB; STAT codes describe state (S = sleeping, R = running, Z = zombie, D = uninterruptible I/O).'],
            ['t' => 'Top memory consumers', 'c' => 'ps aux --sort=-%mem | head -4', 'o' => [
                '$ ps aux --sort=-%mem | head -4',
                'USER  PID  %CPU %MEM    VSZ   RSS TTY   STAT START  TIME COMMAND',
                'user  4123  1.2 18.4 4821904 3854020 ?  SLl  09:02  12:40 /usr/bin/firefox',
                'user  3901  0.8  6.2 1183904 1300112 ?  Sl   09:01   6:15 node server.js',
                'user  4099  0.5  3.1 943104 655204 ?   Sl   09:04   3:02 code --type=renderer',
            ], 'x' => 'Sorted by resident memory, descending: Firefox holds 3.8 GB. The natural companion to du/df when the question is “what is eating RAM?”.'],
            ['t' => 'Trace a process tree', 'c' => 'ps -ef --forest | grep -A4 "sshd" | head -8', 'o' => [
                '$ ps -ef --forest | grep -A4 sshd',
                'root   620     1  0 08:41 ?  00:00:00 sshd: /usr/sbin/sshd',
                'root   1984  620  0 10:02 ?  00:00:00  \\_ sshd: ana [priv]',
                'ana    2015 1984  0 10:02 ?  00:00:00      \\_ sshd: ana@pts/0',
                'ana    2030 2015  0 10:02 ?  00:00:00          \\_ -bash',
                'ana    4101 2030  0 10:44 ?  00:00:00              \\_ ps -ef --forest',
            ], 'x' => 'The tree shows the chain: sshd spawned a per-session sshd, which started ana\'s bash, which is running this very ps. PPID column carries the same information numerically.'],
        ],
        'mistakes' => [
            ['m' => 'ps aux | grep nginx missing daemons', 'd' => 'Master processes often rename themselves (e.g. “nginx: master process”) — grep matches them fine, but ps -C nginx only matches the exact name nginx.', 'f' => 'Use grep for flexibility, -C for precision; know which you need.'],
            ['m' => 'Reading VSZ as memory usage', 'd' => 'VSZ is virtual (mostly never touched); RSS is what actually sits in RAM.', 'f' => 'Judge by %MEM/RSS. For per-process detail: <code>ps -o pid,rss,cmd -p PID</code>.'],
        ],
        'warnings' => ['ps output is a snapshot — a short-lived process may vanish between two consecutive runs; for those, pgrep -af or a watch loop is more reliable.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['top', 'pgrep', 'kill', 'jobs', 'free'],
        'tags' => ['processes', 'snapshot', 'memory', 'cpu'],
        'refs' => [
            ['t' => 'man 1 ps (procps)', 'u' => 'https://man7.org/linux/man-pages/man1/ps.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'top' => [
        'name' => 'top',
        'cat' => 'processes',
        'sub' => 'listing-processes',
        'level' => 'beginner',
        'tagline' => 'Live view of processes and system load',
        'overview' => [
            '<p><code>top</code> is the classic live monitor: a summary header (uptime, load, CPU states, memory, swap) above a self-refreshing process table, defaulting to CPU-sorted. It is the first command every administrator runs when a machine “feels slow”.</p>',
            '<p>Its interactive keys matter more than its flags: <code>M</code> sort by memory, <code>P</code> by CPU, <code>k</code> kill a PID, <code>1</code> show per-core CPUs, <code>c</code> full command lines, <code>u</code> filter by user, <code>q</code> quit. For a mouse-friendly version, see <a href="' . lx_cmd_url('htop') . '">htop</a>.</p>',
        ],
        'usage' => [
            '<p>Watch CPU and memory load in real time</p>',
            '<p>Identify the process dragging the system down</p>',
            '<p>Kill a misbehaving process from within the monitor (k)</p>',
            '<p>Check load average and per-core utilization</p>',
        ],
        'syntax' => 'top [OPTIONS]',
        'params' => [
            ['f' => '-u USER', 'd' => 'Show only that user\'s processes.', 'e' => 'top -u www-data'],
            ['f' => '-p PID', 'd' => 'Monitor specific PIDs only.', 'e' => 'top -p 812'],
            ['f' => '-d SECONDS', 'd' => 'Refresh interval (default 3s).', 'e' => 'top -d 1'],
            ['f' => '-b, --batch', 'd' => 'Non-interactive dump — one or -n N iterations for logs and scripts.', 'e' => 'top -b -n1 | head -20'],
            ['f' => 'Interactive: M/P/k/1', 'd' => 'Sort by memory / CPU; kill PID; toggle per-core view.', 'e' => '(press inside top)'],
        ],
        'examples' => [
            ['t' => 'The opening screen', 'c' => 'top', 'o' => [
                '$ top',
                'top - 11:02:15 up  2:21,  2 users,  load average: 0.42, 0.35, 0.31',
                'Tasks: 213 total,   1 running, 212 sleeping,   0 stopped,   0 zombie',
                '%Cpu(s):  3.2 us,  1.1 sy,  0.0 ni, 95.4 id,  0.1 wa,  0.0 hi,  0.2 si',
                'MiB Mem :  15871.7 total,   8901.2 free,   4212.6 used,   2757.9 buff/cache',
                'MiB Swap:   8192.0 total,   8192.0 free,      0.0 used.',
                '',
                '  PID USER      %CPU  %MEM    TIME+ COMMAND',
                ' 4123 user      38.1  18.4  12:40.52 firefox',
                '  812 www-data   2.1   1.2   0:41.03 nginx',
            ], 'x' => 'Read the header top-down: 2h21m uptime, load 0.42, 95% idle CPU, 8.9 GB free RAM. Below, firefox dominates CPU (38%) and memory (18%). Press M or P to re-sort, k to kill, q to quit.'],
            ['t' => 'Scriptable snapshot', 'c' => 'top -b -n1 | head -12 | tail -6', 'o' => [
                '$ top -b -n1 | head -12 | tail -6',
                '  PID USER      %CPU  %MEM    TIME+  COMMAND',
                ' 4123 user      38.1  18.4  12:40.52 firefox',
                ' 3901 user       2.4   6.2   6:15.88 node',
                ' 4099 user       1.1   3.1   3:02.45 code',
                '  812 www-data   0.9   1.2   0:41.03 nginx',
                '  920 postgres   0.4   0.8   0:12.10 postgres',
            ], 'x' => 'Batch mode (-b, one iteration with -n1) turns the interactive tool into plain text — perfect for cron health reports or capturing evidence before a restart.'],
        ],
        'mistakes' => [
            ['m' => 'Panicking at high load average', 'd' => 'Load counts runnable AND uninterruptible tasks; 2.0 on a 16-core machine is idle-ish, on a single-core VPS it is a queue.', 'f' => 'Compare load against core count (<code>nproc</code>). Rule of thumb: sustained load &gt; cores = saturation.'],
            ['m' => 'Trusting the first snapshot', 'd' => 'One refresh shows spikes and races; the interesting pattern emerges over several updates.', 'f' => 'Watch 3–5 refreshes, or sort with M/P, before concluding.'],
        ],
        'warnings' => ['%CPU can exceed 100 in multi-threaded views of some tools (one core per 100%): a busy browser at 380% is using roughly four cores. top shows per-core-adjusted values — check whether yours is “Irix mode” (default) with the I key.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['htop', 'ps', 'kill', 'free', 'uptime'],
        'tags' => ['monitoring', 'cpu', 'memory', 'live'],
        'refs' => [
            ['t' => 'man 1 top (procps)', 'u' => 'https://man7.org/linux/man-pages/man1/top.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'htop' => [
        'name' => 'htop',
        'cat' => 'processes',
        'sub' => 'listing-processes',
        'level' => 'beginner',
        'tagline' => 'Interactive process viewer — top with a better interface',
        'overview' => [
            '<p><code>htop</code> is <a href="' . lx_cmd_url('top') . '">top</a> redesigned for humans: per-core CPU bars, color-coded memory and swap meters, a scrollable process tree, and full keyboard plus mouse support. Kill with F9, filter with F4, sort with F6, search with F3 — all without memorizing single letters.</p>',
            '<p>Functionally it adds: process-tree view (F5), per-user filtering, renicing inline, and the ability to select multiple processes at once. Many admins install it as their first act on a new server.</p>',
        ],
        'usage' => [
            '<p>Interactive, visual system monitoring</p>',
            '<p>Browse and kill processes comfortably</p>',
            '<p>View the process tree and dependencies</p>',
        ],
        'syntax' => 'htop [OPTIONS]',
        'params' => [
            ['f' => '-u USER', 'd' => 'Start filtered to one user.', 'e' => 'htop -u www-data'],
            ['f' => '-p PID', 'd' => 'Monitor specific PIDs.', 'e' => 'htop -p 812,813'],
            ['f' => '-t', 'd' => 'Start in tree view.', 'e' => 'htop -t'],
            ['f' => 'F-keys', 'd' => 'F1 help, F3 search, F4 filter, F5 tree, F6 sort, F7/F8 nice, F9 kill, F10 quit.', 'e' => '(press inside htop)'],
        ],
        'examples' => [
            ['t' => 'The visual overview', 'c' => 'htop', 'o' => [
                '$ htop',
                '  1  [|||||||||||||||||||||||||||||||   85.2%]   Tasks: 213, 612 thr; 1 running',
                '  2  [||||||||||                          25.6%]   Load average: 0.84 0.65 0.58',
                '  3  [||||||                               18.3%]   Uptime: 2:21',
                '  Mem[|||||||||||||||||||7.42G/15.5G]     ',
                '  Swp[                          0K/8.00G]',
                '',
                '  PID USER   CPU%  MEM%  TIME+  Command',
                ' 4123 user   85.2  18.4 12:40.5 firefox',
                '  812 www    2.1   1.2   0:41.0 nginx',
            ], 'x' => 'Four cores as bars (one near 100%), memory at 7.4 of 15.5 GB, swap untouched. Select firefox with arrows, F9 to send a signal, choose 15 SIGTERM from the menu.'],
        ],
        'mistakes' => [
            ['m' => 'htop not installed', 'd' => 'It is rarely in minimal server installs.', 'f' => '<code>sudo apt install htop</code> / <code>sudo dnf install htop</code> / <code>sudo pacman -S htop</code>.'],
        ],
        'warnings' => ['F9 defaults to highlighting SIGTERM — move down to 9 (SIGKILL) only deliberately. Remember htop\'s own session must have permission: kill root processes by running htop under sudo.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Install with apt install htop / dnf install htop / pacman -S htop.'],
        'related' => ['top', 'ps', 'kill', 'nice', 'free'],
        'tags' => ['monitoring', 'interactive', 'processes', 'visual'],
        'refs' => [
            ['t' => 'htop — official site & manual', 'u' => 'https://htop.dev/'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'pgrep' => [
        'name' => 'pgrep',
        'cat' => 'processes',
        'sub' => 'finding-processes',
        'level' => 'beginner',
        'tagline' => 'Find processes by name and print their PIDs',
        'overview' => [
            '<p><code>pgrep</code> searches running processes by name (or other attributes) and prints matching PIDs — the scripting-safe replacement for <code>ps aux | grep | awk</code>. Its sibling <a href="' . lx_cmd_url('pkill') . '">pkill</a> sends them signals instead.</p>',
            '<p>Key behaviors: patterns match against the process <em>name</em> by default (a regex), <code>-f</code> matches the full command line, <code>-u</code> restricts to a user, and <code>-a</code> prints names alongside PIDs for human eyes.</p>',
        ],
        'usage' => [
            '<p>Get the PID of a daemon without ps+grep pipelines</p>',
            '<p>Test “is this service running?” in scripts (exit code)</p>',
            '<p>List all PIDs matching a pattern (multiple workers)</p>',
        ],
        'syntax' => 'pgrep [OPTIONS] PATTERN',
        'params' => [
            ['f' => '-l, --list-name', 'd' => 'Print PID + process name.', 'e' => 'pgrep -l nginx'],
            ['f' => '-a, --list-full', 'd' => 'Print PID + full command line.', 'e' => 'pgrep -af python'],
            ['f' => '-f, --full', 'd' => 'Match the whole command line, not just the process name.', 'e' => 'pgrep -f "server.py"'],
            ['f' => '-u USER', 'd' => 'Limit to processes of that user.', 'e' => 'pgrep -u www-data'],
            ['f' => '-x, --exact', 'd' => 'Match the name exactly (pattern is not a regex substring).', 'e' => 'pgrep -x sshd'],
            ['f' => '-n / -o', 'd' => 'Newest / oldest matching process only.', 'e' => 'pgrep -n bash'],
        ],
        'examples' => [
            ['t' => 'All nginx workers at once', 'c' => 'pgrep -a nginx', 'o' => [
                '$ pgrep -a nginx',
                '811 nginx: master process /usr/sbin/nginx',
                '812 nginx: worker process',
                '813 nginx: worker process',
                '814 nginx: worker process',
                '815 nginx: cache manager process',
            ], 'x' => 'Five PIDs with their titles: one master, three workers, one cache manager. Note the pattern “nginx” matched the name; -a shows what each actually is.'],
            ['t' => 'The script-ready running check', 'c' => 'if pgrep -x sshd > /dev/null; then echo "sshd up"; else echo "sshd DOWN"; fi', 'o' => [
                '$ if pgrep -x sshd > /dev/null; then echo "sshd up"; else echo "sshd DOWN"; fi',
                'sshd up',
            ], 'x' => 'pgrep exits 0 when something matched — no PID parsing, no grep noise. -x demands the exact name sshd, so sshd-config or similar cannot false-positive.'],
        ],
        'mistakes' => [
            ['m' => 'pgrep python finding nothing', 'd' => 'Python processes are usually named python3, and scripts match only the interpreter name.', 'f' => 'Use <code>pgrep -af yourscript.py</code> — -f matches full command lines.'],
            ['m' => 'The self-match illusion', 'd' => 'Unlike ps | grep, pgrep correctly excludes itself — but a pattern matching its own ARGUMENTS (with -f) can catch pgrep itself.', 'f' => 'With -f, anchor or make the pattern specific: pgrep -f "python server\\.py".'],
        ],
        'warnings' => ['Patterns are regular expressions — “app.py” matches “app.py” but “.” also matches any character. Escape dots or use -x for exact names.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['pkill', 'kill', 'ps', 'pidof'],
        'tags' => ['find', 'pid', 'processes', 'scripts'],
        'refs' => [
            ['t' => 'man 1 pgrep', 'u' => 'https://man7.org/linux/man-pages/man1/pgrep.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'pkill' => [
        'name' => 'pkill',
        'cat' => 'processes',
        'sub' => 'killing-processes',
        'level' => 'intermediate',
        'tagline' => 'Send signals to processes by name',
        'overview' => [
            '<p><code>pkill</code> signals every process whose name matches a pattern — the ergonomic sibling of <code>kill $(pgrep …)</code>. Same matching rules as <a href="' . lx_cmd_url('pgrep') . '">pgrep</a>: regex on the name, <code>-f</code> for full command lines, <code>-u</code> to stay within one user\'s processes.</p>',
            '<p>It defaults to SIGTERM (polite). The classic use is “restart all workers” or “kill every instance of this crashed script” — and the classic danger is a pattern that matches more than you meant.</p>',
        ],
        'usage' => [
            '<p>Stop all instances of a misbehaving program</p>',
            '<p>Restart daemons that fork many workers</p>',
            '<p>Kill only YOUR processes matching a pattern</p>',
        ],
        'syntax' => 'pkill [OPTIONS] PATTERN',
        'params' => [
            ['f' => '-f, --full', 'd' => 'Match the full command line (find scripts by their .py name).', 'e' => 'pkill -f worker.py'],
            ['f' => '-u USER', 'd' => 'Only signal that user\'s processes — a safety belt when run as root.', 'e' => 'sudo pkill -u deploy python'],
            ['f' => '-SIGNAL', 'd' => 'Signal to send (default 15/SIGTERM); -9 as the last resort.', 'e' => 'pkill -9 -f hung.py'],
            ['f' => '-x, --exact', 'd' => 'Exact name match only.', 'e' => 'pkill -x firefox'],
            ['f' => '-n / -o', 'd' => 'Only the newest / oldest match.', 'e' => 'pkill -n -x bash'],
        ],
        'examples' => [
            ['t' => 'Stop every worker of a script', 'c' => 'pkill -f "python worker.py" && sleep 2 && pgrep -af worker.py || echo "all stopped"', 'o' => [
                '$ pkill -f "python worker.py"',
                '$ sleep 2',
                '$ pgrep -af worker.py || echo "all stopped"',
                'all stopped',
            ], 'x' => 'pkill signaled each match with SIGTERM (workers can clean up); two seconds later pgrep confirms none remain. The verify-after-kill pairing is the habit worth keeping.'],
            ['t' => 'The too-wide pattern', 'c' => 'pkill python', 'o' => [
                '$ pkill python',
                '# intended: kill one stuck script',
                '# actual: also killed 3 running services and the notebook server',
            ], 'x' => 'A cautionary construction: “python” matched every python process on the box. Patterns are regexes against names — prefer -f with the script path, or -x for exact names.'],
        ],
        'mistakes' => [
            ['m' => 'pkill ssh (as root)', 'd' => 'You just terminated every SSH session — including your own — plus the daemon.', 'f' => 'Target precisely: <code>pkill -f "sshd: ana"</code> for one session, or use systemctl to stop the service cleanly.'],
            ['m' => 'Killing, then not verifying', 'd' => 'SIGTERM may be caught and ignored by the program.', 'f' => 'Re-check with pgrep; escalate to -9 only after a grace period.'],
        ],
        'warnings' => ['pkill patterns can match dozens of processes in one keystroke. As root, always preview with <code>pgrep -af PATTERN</code> first — same pattern, zero casualties.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['pgrep', 'kill', 'killall', 'ps', 'systemctl'],
        'tags' => ['kill', 'signal', 'processes', 'terminate'],
        'refs' => [
            ['t' => 'man 1 pkill', 'u' => 'https://man7.org/linux/man-pages/man1/pkill.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'kill' => [
        'name' => 'kill',
        'cat' => 'processes',
        'sub' => 'killing-processes',
        'level' => 'beginner',
        'tagline' => 'Send a signal to a process by PID',
        'overview' => [
            '<p><code>kill</code> delivers a signal to a process — despite the name, “terminate” is only the default choice. <code>kill PID</code> sends SIGTERM (15), the polite request that lets programs clean up; <code>kill -9 PID</code> sends SIGKILL, which cannot be caught and ends the process instantly, mid-write if necessary.</p>',
            '<p>The correct ritual is escalation: SIGTERM, wait, verify, then SIGKILL only if the process is truly stuck. The full signal list is printed by <code>kill -l</code>, and the concept behind them is covered in the <a href="' . lx_guide_url('signals') . '">signals guide</a>.</p>',
        ],
        'usage' => [
            '<p>Stop a process politely by PID</p>',
            '<p>Force-kill a hung process (-9)</p>',
            '<p>Ask a daemon to reload its config (SIGHUP, signal 1)</p>',
            '<p>Pause/resume processes (SIGSTOP/SIGCONT)</p>',
        ],
        'syntax' => 'kill [-SIGNAL] PID...',
        'params' => [
            ['f' => '(default: TERM)', 'd' => 'SIGTERM — request termination; well-behaved programs save state and exit.', 'e' => 'kill 4123'],
            ['f' => '-9 / -KILL', 'd' => 'SIGKILL — immediate, uncatchable destruction. No cleanup.', 'e' => 'kill -9 4123'],
            ['f' => '-1 / -HUP', 'd' => 'SIGHUP — conventionally “reload configuration”.', 'e' => 'kill -HUP 811'],
            ['f' => '-l', 'd' => 'List all signal names and numbers.', 'e' => 'kill -l'],
            ['f' => '-STOP / -CONT', 'd' => 'Pause / resume a process without killing it.', 'e' => 'kill -STOP 4123'],
        ],
        'examples' => [
            ['t' => 'The polite-then-verify workflow', 'c' => 'kill 4123; sleep 2; ps -p 4123 > /dev/null && echo "still there" || echo "exited cleanly"', 'o' => [
                '$ kill 4123',
                '$ sleep 2',
                '$ ps -p 4123 > /dev/null && echo "still there" || echo "exited cleanly"',
                'exited cleanly',
            ], 'x' => 'SIGTERM gave the program two seconds to flush and quit; ps confirms it is gone. Only if the check says “still there” do you reach for -9.'],
            ['t' => 'Reload without downtime', 'c' => 'sudo kill -HUP $(pgrep -x nginx | head -1)', 'o' => [
                '$ sudo kill -HUP $(pgrep -x nginx | head -1)',
            ], 'x' => 'SIGHUP to the nginx MASTER makes it re-read its configuration and gracefully reload workers — no dropped connections. The “reload without restart” convention across daemons.'],
            ['t' => 'A process that refuses to die', 'c' => 'kill -9 5522; ps -p 5522 -o pid,stat,comm', 'o' => [
                '$ kill -9 5522',
                '$ ps -p 5522 -o pid,stat,comm',
                '    PID STAT COMMAND',
                '   5522 D    tape-backup',
            ], 'x' => 'Even SIGKILL left it alive — state D (uninterruptible sleep) means it is stuck inside a kernel I/O call, waiting on dead hardware. No signal can help; fix the underlying I/O.'],
        ],
        'mistakes' => [
            ['m' => 'kill -9 as the first move', 'd' => 'The process loses any chance to flush buffers — corrupted files and lost work are the price of impatience.', 'f' => 'SIGTERM first, verify, escalate. 99% of kills end at step one.'],
            ['m' => 'Killing a zombie', 'd' => 'A zombie (state Z) is already dead — it just has not been reaped by its parent. kill does nothing.', 'f' => 'Signal the PARENT (its PPID) to reap it; zombies vanish when the parent exits or cleans up.'],
        ],
        'warnings' => ['You may only signal your own processes (root signals anyone). Also note kill is also a shell builtin — the same syntax works even where /bin/kill is absent.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Shell builtin + /bin/kill (util-linux) — available everywhere.'],
        'related' => ['pkill', 'killall', 'pgrep', 'ps', 'jobs'],
        'tags' => ['kill', 'signal', 'terminate', 'processes'],
        'refs' => [
            ['t' => 'man 1 kill', 'u' => 'https://man7.org/linux/man-pages/man1/kill.1.html'],
            ['t' => 'man 7 signal — the reference for all signals', 'u' => 'https://man7.org/linux/man-pages/man7/signal.7.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'killall' => [
        'name' => 'killall',
        'cat' => 'processes',
        'sub' => 'killing-processes',
        'level' => 'intermediate',
        'tagline' => 'Signal processes by exact name',
        'overview' => [
            '<p><code>killall</code> signals every process with a given <em>exact</em> command name: <code>killall firefox</code> hits every firefox process, nothing else. It sits between <a href="' . lx_cmd_url('kill') . '">kill</a> (one PID) and <a href="' . lx_cmd_url('pkill') . '">pkill</a> (regex patterns).</p>',
            '<p>The important safety property: unlike pkill, killall does NOT treat the name as a pattern — “killall fire” errors “no process found” rather than matching firefox. The important annoyance: it requires the exact name (often the binary name, not the fancy process title).</p>',
        ],
        'usage' => [
            '<p>Stop all instances of a program by exact name</p>',
            '<p>Reload daemons by name (killall -HUP)</p>',
            '<p>Interactive confirmation for risky kills (-i)</p>',
        ],
        'syntax' => 'killall [OPTIONS] [-SIGNAL] NAME...',
        'params' => [
            ['f' => '-i, --interactive', 'd' => 'Ask before killing each process — the recommended training wheels.', 'e' => 'killall -i firefox'],
            ['f' => '-I, --ignore-case', 'd' => 'Case-insensitive name match.', 'e' => 'killall -I Firefox'],
            ['f' => '-u USER', 'd' => 'Only that user\'s processes.', 'e' => 'killall -u ana chrome'],
            ['f' => '-r, --regexp', 'd' => 'Interpret the name as a regex (pkill-style matching).', 'e' => 'killall -r "worker.*"'],
            ['f' => '-w, --wait', 'd' => 'Wait until the processes have died before returning.', 'e' => 'killall -w nginx'],
        ],
        'examples' => [
            ['t' => 'Reload a daemon by name', 'c' => 'sudo killall -HUP rsyslogd', 'o' => [
                '$ sudo killall -HUP rsyslogd',
            ], 'x' => 'Every rsyslogd process got SIGHUP — the classic “re-read your config” for the logging daemon after editing its rules.'],
            ['t' => 'Safe interactive kill', 'c' => 'killall -i chrome', 'o' => [
                '$ killall -i chrome',
                'Signal chrome(4123) ? (y/n) y',
                'Signal chrome(4180) ? (y/n) n',
                'Signal chrome(4255) ? (y/n) y',
            ], 'x' => 'With -i you approve each victim individually — the window you meant to keep stays open, the crashed ones go.'],
        ],
        'mistakes' => [
            ['m' => 'killall with a process title', 'd' => 'Programs like nginx rename their title to “nginx: worker process” — killall nginx then finds nothing (pkill matches those titles).', 'f' => 'Use pgrep -a NAME first to see what the name table looks like, then choose the tool.'],
            ['m' => 'Assuming it is a regex', 'd' => 'killall fire kills nothing (exact match required) — which is safer, but surprising after pkill.', 'f' => 'Want patterns? Use pkill or killall -r knowingly.'],
        ],
        'warnings' => ['The name “killall” is dangerously literal on some non-Linux systems (e.g. Solaris) where it killed all processes. On Linux it is safe by exact-match, but always list first: pgrep -a NAME.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'psmisc — preinstalled on most distributions (minimal images may need the psmisc package).'],
        'related' => ['pkill', 'kill', 'pgrep', 'ps'],
        'tags' => ['kill', 'name', 'processes', 'signal'],
        'refs' => [
            ['t' => 'man 1 killall', 'u' => 'https://man7.org/linux/man-pages/man1/killall.1.html'],
        ],
        'added' => '2026-09-10',
    ],

    'nice' => [
        'name' => 'nice',
        'cat' => 'processes',
        'sub' => 'priorities',
        'level' => 'intermediate',
        'tagline' => 'Run a program with a modified scheduling priority',
        'overview' => [
            '<p><code>nice</code> launches a command with an adjusted <em>niceness</em> — the kernel scheduling hint that says how willing this process is to yield CPU. Niceness ranges from <strong>-20 (highest priority)</strong> to <strong>19 (lowest)</strong>; the default is 0, and “nicer” processes get more CPU when contention happens.</p>',
            '<p>The point is not speed — an idle machine runs a nice-19 job just as fast — but politeness under load: keep the backup or compression batch from stealing cycles from your interactive work. To adjust an already-running process, see <a href="' . lx_cmd_url('renice') . '">renice</a>.</p>',
        ],
        'usage' => [
            '<p>Run big batch jobs at low priority so the system stays responsive</p>',
            '<p>Give a critical process a priority boost (root only)</p>',
            '<p>Launch CPU-bound background work politely</p>',
        ],
        'syntax' => 'nice [-n ADJUSTMENT] COMMAND [ARGS...]',
        'params' => [
            ['f' => '-n ADJUSTMENT', 'd' => 'Niceness adjustment: positive = lower priority (any user), negative = higher (root only). Default 10.', 'e' => 'nice -n 19 ./batch.sh'],
        ],
        'examples' => [
            ['t' => 'A polite compression job', 'c' => 'nice -n 19 tar czf big-backup.tar.gz ~/data &', 'o' => [
                '$ nice -n 19 tar czf big-backup.tar.gz ~/data &',
                '[1] 4822',
                '$ ps -o pid,ni,comm -p 4822',
                '  PID  NI COMMAND',
                ' 4822  19 tar',
            ], 'x' => 'The tar runs at niceness 19 (NI column): the scheduler gives it CPU only when nothing else wants it. Your editor and browser stay smooth while the backup proceeds at full speed on an otherwise idle machine.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting nice to slow the job on an idle system', 'd' => 'Nice is a contention hint, not a CPU limit — no competition, no effect.', 'f' => 'To actually cap CPU, use cgroups (systemd-run --property=CPUQuota) or cpulimit.'],
            ['m' => 'nice -20 as a normal user', 'd' => '“cannot set niceness: Permission denied” — raising priority past 0 requires root.', 'f' => 'sudo nice -n -10 … when you truly need a boost.'],
        ],
        'warnings' => ['Niceness affects CPU scheduling only — an I/O-hungry process at nice 19 can still saturate your disk. For I/O control, cgroups (io controller) are the right tool.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['renice', 'top', 'ps', 'systemd-run'],
        'tags' => ['priority', 'nice', 'scheduling', 'cpu'],
        'refs' => [
            ['t' => 'GNU coreutils manual — nice invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/nice-invocation.html'],
        ],
        'added' => '2026-09-18',
    ],
];
