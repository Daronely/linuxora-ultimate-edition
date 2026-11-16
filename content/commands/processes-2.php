<?php
/**
 * LINUXORA — Command docs: 06 Process Management (part 2).
 * renice, jobs, bg, fg, nohup, time, watch, pidof
 */

return [

    'renice' => [
        'name' => 'renice',
        'cat' => 'processes',
        'sub' => 'priorities',
        'level' => 'intermediate',
        'tagline' => 'Change the priority of a running process',
        'overview' => [
            '<p><code>renice</code> adjusts the niceness of an <em>already running</em> process — the after-the-fact version of <a href="' . lx_cmd_url('nice') . '">nice</a>. When a job you started at normal priority turns out to hog the machine, renice moves it to 19 without restarting it; when a critical daemon is being starved, root can boost it negative.</p>',
        ],
        'usage' => [
            '<p>Demote a CPU-hungry process you forgot to start with nice</p>',
            '<p>Boost a critical process under contention (root)</p>',
            '<p>Reprioritize all processes of one user (-u)</p>',
        ],
        'syntax' => 'renice [-n PRIORITY] [-p PID | -u USER | -g PGRP]',
        'params' => [
            ['f' => '-n PRIORITY', 'd' => 'The new niceness value (-20 … 19).', 'e' => 'renice -n 19 -p 4822'],
            ['f' => '-p PID', 'd' => 'Target one or more PIDs (default form).', 'e' => 'renice -n 5 -p 812'],
            ['f' => '-u USER', 'd' => 'Target every process of a user.', 'e' => 'sudo renice -n 10 -u batchuser'],
        ],
        'examples' => [
            ['t' => 'Demote a runaway job', 'c' => 'renice -n 19 -p 4123 && ps -o pid,ni,comm -p 4123', 'o' => [
                '$ renice -n 19 -p 4123',
                '4123 (process ID) old priority 0, new priority 19',
                '$ ps -o pid,ni,comm -p 4123',
                '  PID  NI COMMAND',
                ' 4123  19 python',
            ], 'x' => 'No restart, no lost work: the running python job dropped to lowest priority. Your interactive session gets the CPU first from now on.'],
        ],
        'mistakes' => [
            ['m' => 'renice vs nice confusion', 'd' => 'nice starts a NEW process with a priority; renice changes an EXISTING one.', 'f' => 'Forgot at launch? renice fixes it live.'],
            ['m' => 'Renicing into negative as a user', 'd' => 'Lowering the number (raising priority) below your current niceness needs root.', 'f' => 'Use sudo, and only for processes that genuinely need the boost.'],
        ],
        'warnings' => ['Reprioritizing system daemons can starve the very services you rely on — renicing PID 1 to 19 because “it looked busy” is a self-inflicted outage.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'util-linux — preinstalled everywhere.'],
        'related' => ['nice', 'top', 'ps', 'systemd-run'],
        'tags' => ['priority', 'nice', 'running', 'processes'],
        'refs' => [
            ['t' => 'man 1 renice', 'u' => 'https://man7.org/linux/man-pages/man1/renice.1.html'],
        ],
        'added' => '2026-09-18',
    ],

    'jobs' => [
        'name' => 'jobs',
        'cat' => 'processes',
        'sub' => 'background',
        'level' => 'beginner',
        'tagline' => 'List the shell’s background and suspended jobs',
        'overview' => [
            '<p><code>jobs</code> lists the jobs of the current shell: processes you suspended with Ctrl+Z or started with <code>&amp;</code>. Each gets a job number that <a href="' . lx_cmd_url('fg') . '">fg</a> and <a href="' . lx_cmd_url('bg') . '">bg</a> operate on.</p>',
            '<p>Job control is one terminal juggling several tasks: Ctrl+Z pauses the foreground program, bg resumes it in the background, fg brings any job back. When you close the shell, background jobs that never got nohup/disown die with it.</p>',
        ],
        'usage' => [
            '<p>See what is suspended or running in the background</p>',
            '<p>Get the job number to bring back with fg %N</p>',
        ],
        'syntax' => 'jobs [OPTIONS]',
        'params' => [
            ['f' => '-l', 'd' => 'Include PIDs in the listing.', 'e' => 'jobs -l'],
            ['f' => '-p', 'd' => 'Print PIDs only.', 'e' => 'jobs -p'],
        ],
        'examples' => [
            ['t' => 'A busy little terminal', 'c' => 'jobs -l', 'o' => [
                '$ jobs -l',
                '[1]-  4822 Running                 nice -n 19 tar czf backup.tar.gz data &',
                '[2]+  5120 Stopped                 vim notes.md',
            ], 'x' => 'Two jobs: the tar still running in the background, and the vim you suspended with Ctrl+Z to answer a question. The + marks the “current” job that a bare fg resumes; the − is the previous one.'],
        ],
        'mistakes' => [
            ['m' => 'jobs showing nothing after re-login', 'd' => 'Job tables are per-shell session — background jobs belong to the shell that started them and do not survive its exit (they die, unless nohup/disown).', 'f' => 'For work that outlives the terminal use <a href="' . lx_cmd_url('nohup') . '">nohup</a>, disown, or a systemd unit.'],
        ],
        'warnings' => ['Closing a terminal with running jobs kills them — bash warns (“There are stopped jobs”) exactly once. Heed it.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'A bash/zsh builtin — identical everywhere.'],
        'related' => ['bg', 'fg', 'nohup', 'kill'],
        'tags' => ['jobs', 'background', 'shell', 'control'],
        'refs' => [
            ['t' => 'GNU Bash manual — Job Control', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Job-Control.html'],
        ],
        'added' => '2026-09-18',
    ],

    'bg' => [
        'name' => 'bg',
        'cat' => 'processes',
        'sub' => 'background',
        'level' => 'beginner',
        'tagline' => 'Resume a suspended job in the background',
        'overview' => [
            '<p><code>bg</code> resumes a Ctrl+Z-suspended job — but in the background, returning your prompt while the work continues. It is the second half of the classic sequence: Ctrl+Z to pause, <code>bg</code> to keep it running out of the way.</p>',
            '<p>With a job number (<code>bg %2</code>) it targets a specific suspended job; bare <code>bg</code> takes the current one (the + in <a href="' . lx_cmd_url('jobs') . '">jobs</a>).</p>',
        ],
        'usage' => [
            '<p>Push a long-running foreground command out of the way</p>',
            '<p>Resume a suspended job without giving up the terminal</p>',
        ],
        'syntax' => 'bg [%JOB]',
        'params' => [
            ['f' => '%JOB', 'd' => 'Job number (or %name, %+, %-) from the jobs listing.', 'e' => 'bg %1'],
        ],
        'examples' => [
            ['t' => 'Ctrl+Z then bg: the rescue sequence', 'c' => 'sleep 300', 'o' => [
                '$ sleep 300',
                '^Z',
                '[1]+  Stopped                 sleep 300',
                '$ bg',
                '[1]+ sleep 300 &',
                '$ jobs',
                '[1]+  Running                 sleep 300 &',
            ], 'x' => 'You needed the terminal mid-command: Ctrl+Z froze sleep, bg resumed it detached from the terminal input. It keeps running while you work; fg %1 brings it back when you want it.'],
        ],
        'mistakes' => [
            ['m' => 'bg on a job waiting for input', 'd' => 'A stopped vim or python REPL sent to background just stops again — background jobs cannot read your keyboard.', 'f' => 'Interactive programs belong in the foreground; use fg to fetch them back.'],
        ],
        'warnings' => ['A background job still belongs to this shell — logging out kills it (nohup/disown change that), and output keeps printing into your terminal unless redirected.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'A bash/zsh builtin — identical everywhere.'],
        'related' => ['fg', 'jobs', 'nohup', 'kill'],
        'tags' => ['background', 'resume', 'jobs', 'shell'],
        'refs' => [
            ['t' => 'GNU Bash manual — Job Control Builtins', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Job-Control-Builtins.html'],
        ],
        'added' => '2026-09-18',
    ],

    'fg' => [
        'name' => 'fg',
        'cat' => 'processes',
        'sub' => 'foreground',
        'level' => 'beginner',
        'tagline' => 'Bring a background job to the foreground',
        'overview' => [
            '<p><code>fg</code> is the return path of job control: it brings a background or suspended job back into the foreground, reconnecting it to your terminal. Bare <code>fg</code> fetches the current job; <code>fg %2</code> a specific one (numbers from <a href="' . lx_cmd_url('jobs') . '">jobs</a>).</p>',
            '<p>Typical flow: suspend vim with Ctrl+Z, run a quick command, then <code>fg</code> to continue editing exactly where you left off.</p>',
        ],
        'usage' => [
            '<p>Resume a Ctrl+Z-suspended editor</p>',
            '<p>Pull a background job back for interaction</p>',
        ],
        'syntax' => 'fg [%JOB]',
        'params' => [
            ['f' => '%JOB', 'd' => 'Job number, %name, %+ (current) or %- (previous).', 'e' => 'fg %2'],
        ],
        'examples' => [
            ['t' => 'The editor round-trip', 'c' => 'fg %1', 'o' => [
                '$ jobs',
                '[1]+  Stopped                 vim notes.md',
                '[2]-  Running                 tar czf backup.tar.gz data &',
                '$ fg %1',
                '(back inside vim, cursor exactly where it was)',
            ], 'x' => 'fg %1 reattached vim to the terminal — same process, same unsaved buffer, same cursor position. The tar (job 2) keeps running in the background meanwhile.'],
        ],
        'mistakes' => [
            ['m' => 'fg on a job in another terminal', 'd' => 'Each shell owns its jobs — fg cannot fetch what another session suspended.', 'f' => 'Switch to the right terminal, or use tmux/screen for shared sessions.'],
        ],
        'warnings' => ['None worth the name — fg is one of the safest commands in the toolbox. Worst case: the job you fetch floods your terminal with buffered output.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'A bash/zsh builtin — identical everywhere.'],
        'related' => ['bg', 'jobs', 'nohup', 'kill'],
        'tags' => ['foreground', 'resume', 'jobs', 'shell'],
        'refs' => [
            ['t' => 'GNU Bash manual — Job Control Builtins', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Job-Control-Builtins.html'],
        ],
        'added' => '2026-09-18',
    ],

    'nohup' => [
        'name' => 'nohup',
        'cat' => 'processes',
        'sub' => 'background',
        'level' => 'intermediate',
        'tagline' => 'Run a command immune to hangups (survives logout)',
        'overview' => [
            '<p><code>nohup</code> (no hangup) launches a command that ignores SIGHUP — the signal the terminal sends its children when you log out or close the window. Combined with <code>&amp;</code>, you get the classic “leave it running after I disconnect” pattern: <code>nohup ./long-job.sh &amp;</code>.</p>',
            '<p>Output that would go to the vanished terminal is appended to <code>nohup.out</code> instead. For anything more serious than a one-off, a systemd service or tmux session is the more robust answer — but nohup remains the quickest tool for exactly one job that must outlive your session.</p>',
        ],
        'usage' => [
            '<p>Keep a long job running after you disconnect (SSH)</p>',
            '<p>Launch one-off daemons detached from the terminal</p>',
        ],
        'syntax' => 'nohup COMMAND [ARGS...] [&]',
        'params' => [
            ['f' => '(no flags)', 'd' => 'nohup takes no options of its own — it wraps the command and redirects output to nohup.out if needed.', 'e' => 'nohup ./import.sh &'],
        ],
        'examples' => [
            ['t' => 'The classic SSH-safe launch', 'c' => 'nohup ./migrate.sh > migrate.log 2>&1 &', 'o' => [
                '$ nohup ./migrate.sh > migrate.log 2>&1 &',
                '[1] 6442',
                '$ exit',
                '# ...hours later, from a new session:',
                '$ tail -3 migrate.log',
                'rows processed: 4812033',
                'migration complete',
            ], 'x' => 'Three pieces make it survive: nohup (ignores the logout SIGHUP), &amp; (background), and the redirect (so the dead terminal is never needed for output). You logged out; the migration did not notice.'],
        ],
        'mistakes' => [
            ['m' => 'nohup without &', 'd' => 'The job still occupies your terminal — nohup only shields it from hangups, it does not background it.', 'f' => 'Add <code>&amp;</code> (then optionally disown), or keep it foregrounded intentionally.'],
            ['m' => 'Forgetting to redirect output', 'd' => 'On logout, output lands in nohup.out — in whatever directory you launched from.', 'f' => 'Redirect explicitly to a log file you control.'],
        ],
        'warnings' => ['nohup protects against SIGHUP only. A system reboot, OOM kill or the job\'s own crash still ends it — for jobs that must restart, use a systemd service with Restart=on-failure.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['jobs', 'bg', 'systemctl', 'tmux', 'disown'],
        'tags' => ['hangup', 'detach', 'survive', 'logout'],
        'refs' => [
            ['t' => 'GNU coreutils manual — nohup invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/nohup-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-18',
    ],

    'time' => [
        'name' => 'time',
        'cat' => 'processes',
        'sub' => 'monitoring',
        'level' => 'beginner',
        'tagline' => 'Measure how long a command takes and what it consumes',
        'overview' => [
            '<p><code>time COMMAND</code> runs the command and reports three numbers: <strong>real</strong> (wall-clock time), <strong>user</strong> (CPU seconds spent in your program), and <strong>sys</strong> (CPU seconds in the kernel on your behalf). The relationship between them is instantly diagnostic.</p>',
            '<p>real ≈ user+sys means CPU-bound; real ≫ user+sys means you waited on something else — disk, network, locks. A third flavor exists: bash\'s builtin <code>time</code> (what you normally get) and /usr/bin/time, which adds memory and I/O statistics.</p>',
        ],
        'usage' => [
            '<p>Time a script or command for optimization</p>',
            '<p>Distinguish CPU-bound from I/O-bound work</p>',
            '<p>Compare two approaches with hard numbers</p>',
        ],
        'syntax' => 'time COMMAND [ARGS...]',
        'params' => [
            ['f' => '(shell builtin)', 'd' => 'Bare time reports real, user, sys — usually the bash builtin.', 'e' => 'time ./build.sh'],
            ['f' => '/usr/bin/time -v', 'd' => 'GNU time: full statistics — peak memory, page faults, file I/O, context switches.', 'e' => '/usr/bin/time -v ./app'],
        ],
        'examples' => [
            ['t' => 'What do the three numbers mean?', 'c' => 'time curl -s https://example.com > /dev/null', 'o' => [
                '$ time curl -s https://example.com > /dev/null',
                '',
                'real	0m0.214s',
                'user	0m0.045s',
                'sys	0m0.018s',
            ], 'x' => 'Wall clock 214 ms, but CPU used only 63 ms — you spent ~150 ms waiting on the network. That contrast is the whole diagnostic: fix the waiting, not the CPU.'],
            ['t' => 'Memory profile of a build', 'c' => '/usr/bin/time -v gcc -O2 -c bigfile.c 2>&1 | grep -E "Maximum resident|Elapsed"', 'o' => [
                '$ /usr/bin/time -v gcc -O2 -c bigfile.c 2>&1 | grep -E "Maximum resident|Elapsed"',
                '	Maximum resident set size (kbytes): 294912',
                '	Elapsed (wall clock) time: 0:01.82',
            ], 'x' => 'GNU time reports the compiler peaked at 288 MB resident and finished in 1.82 s — the numbers you need when a build dies on a memory-limited CI runner.'],
        ],
        'mistakes' => [
            ['m' => 'time -v does not work', 'd' => 'You are using the bash builtin, which accepts no -v.', 'f' => 'Call the binary explicitly: <code>/usr/bin/time -v cmd</code> (install the “time” package if missing).'],
            ['m' => 'Timing cached runs', 'd' => 'The second run of a disk-heavy command is often dramatically faster — page cache.', 'f' => 'Compare like with like; drop caches (echo 3 > /proc/sys/vm/drop_caches) between cold-run measurements, knowingly.'],
        ],
        'warnings' => ['Benchmarking on a busy machine measures the machine, not your code — check the load average first, and run several repetitions.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Bash builtin everywhere; the richer /usr/bin/time may need the "time" package on minimal systems.'],
        'related' => ['top', 'ps', 'strace', 'perf'],
        'tags' => ['benchmark', 'timing', 'cpu', 'performance'],
        'refs' => [
            ['t' => 'GNU time — man page', 'u' => 'https://man7.org/linux/man-pages/man1/time.1.html'],
            ['t' => 'Bash manual (TIMEFORMAT)', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bash-Variables.html'],
        ],
        'added' => '2026-09-22',
    ],

    'watch' => [
        'name' => 'watch',
        'cat' => 'processes',
        'sub' => 'monitoring',
        'level' => 'beginner',
        'tagline' => 'Run a command repeatedly and show its output live',
        'overview' => [
            '<p><code>watch</code> re-runs a command every N seconds (2 by default), clearing the screen and showing fresh output — a do-it-yourself dashboard from any command. Watch a port open, a file grow, a queue drain, disk fill up: the command stays the same, watch handles the refresh loop.</p>',
            '<p><code>-d</code> highlights what CHANGED between updates — the difference between “seeing numbers” and “seeing progress”.</p>',
        ],
        'usage' => [
            '<p>Monitor a file, directory or command output for changes</p>',
            '<p>Watch a service come up (port listening, process count)</p>',
            '<p>Track disk or memory usage in real time</p>',
        ],
        'syntax' => 'watch [OPTIONS] COMMAND',
        'params' => [
            ['f' => '-n SECONDS', 'd' => 'Interval between runs (default 2).', 'e' => 'watch -n 5 df -h /'],
            ['f' => '-d, --differences', 'd' => 'Highlight differences since the last update.', 'e' => 'watch -d ls -l file'],
            ['f' => '-g, --chgexit', 'd' => 'Exit when the output changes — watch as a “wait until” tool.', 'e' => 'watch -g "ss -ltn | grep 443"'],
            ['f' => '-t, --no-title', 'd' => 'Hide the header line with interval and time.', 'e' => 'watch -t date'],
        ],
        'examples' => [
            ['t' => 'Wait for a service to come up', 'c' => 'watch -n2 "ss -ltn | grep :8080 || echo waiting..."', 'o' => [
                'Every 2.0s: ss -ltn | grep :8080 || echo waiting...      Sat Nov 15 14:10:22 2026',
                '',
                'waiting...',
                '# ... seconds later the LISTEN line appears:',
                'LISTEN 0      511         0.0.0.0:8080        0.0.0.0:*',
            ], 'x' => 'The whole command is quoted so watch re-runs it as one unit. The moment your app binds 8080, the LISTEN line replaces “waiting...” — a deploy status screen in one line.'],
            ['t' => 'Watch a file grow during a copy', 'c' => 'watch -d -n1 "ls -lh backup.tar.gz"', 'o' => [
                'Every 1.0s: ls -lh backup.tar.gz      Sat Nov 15 14:12:41 2026',
                '',
                '-rw-r--r-- 1 user user 1.4G Nov 15 14:12 backup.tar.gz',
            ], 'x' => 'With -d, the size that changed since the last tick is highlighted — instant visual progress. Swap in df -h for disk, free -h for memory: same pattern, different question.'],
        ],
        'mistakes' => [
            ['m' => 'Forgetting the quotes', 'd' => 'watch ss -ltn | grep 8080 runs watch ss -ltn and pipes ITS screen to grep once — broken pipeline.', 'f' => 'Quote the whole command: <code>watch "ss -ltn | grep 8080"</code>.'],
            ['m' => 'Intervals that hammer systems', 'd' => 'watch -n 0.1 against a database or API is a self-inflicted load test.', 'f' => 'Use sensible intervals (1–5 s), and Ctrl+C the watcher when you stop looking.'],
        ],
        'warnings' => ['watch clears the terminal each tick — output you need to keep should be logged by the command itself (tee), not watched.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['tail', 'time', 'ss', 'df'],
        'tags' => ['monitor', 'repeat', 'live', 'dashboard'],
        'refs' => [
            ['t' => 'man 1 watch', 'u' => 'https://man7.org/linux/man-pages/man1/watch.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-22',
    ],

    'pidof' => [
        'name' => 'pidof',
        'cat' => 'processes',
        'sub' => 'finding-processes',
        'level' => 'beginner',
        'tagline' => 'Find the PID of a program by exact name',
        'overview' => [
            '<p><code>pidof</code> prints the PIDs of every process with the exact program name you give it — the no-frills sibling of <a href="' . lx_cmd_url('pgrep') . '">pgrep</a>. No patterns, no flags to misread: <code>pidof nginx</code> lists every nginx PID or prints nothing.</p>',
            '<p>Its exit status makes it script-friendly: 0 when at least one PID was found, 1 otherwise — the classic “is it running?” check in init scripts.</p>',
        ],
        'usage' => [
            '<p>Get PIDs for kill scripts</p>',
            '<p>Quick “is this daemon alive?” check</p>',
        ],
        'syntax' => 'pidof [OPTIONS] PROGRAM...',
        'params' => [
            ['f' => '-s', 'd' => 'Print a single PID (the first found).', 'e' => 'pidof -s nginx'],
            ['f' => '-x', 'd' => 'Also match scripts running under an interpreter by their script name.', 'e' => 'pidof -x deploy.sh'],
        ],
        'examples' => [
            ['t' => 'Exact-name lookup', 'c' => 'pidof sshd nginx; pidof nonexistentapp || echo "not running"', 'o' => [
                '$ pidof sshd nginx',
                '620 811 812 813 814',
                '$ pidof nonexistentapp || echo "not running"',
                'not running',
            ], 'x' => 'Two programs queried at once — sshd plus the nginx family. The second call found nothing and returned 1, letting the || branch fire. pidof matches exact names only: pidof ssh finds nothing while sshd runs.'],
        ],
        'mistakes' => [
            ['m' => 'pidof ssh finding nothing', 'd' => 'Exact matching: the daemon is sshd, and your session process is “sshd: user@pts/1”.', 'f' => 'Use the real program name, or pgrep -f for command-line matching.'],
        ],
        'warnings' => ['Names can be ambiguous after renames: nginx workers show as “nginx” in pidof but “nginx: worker process” in ps output — know which name table your tool reads.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['pgrep', 'pkill', 'kill', 'ps'],
        'tags' => ['pid', 'find', 'processes', 'exact'],
        'refs' => [
            ['t' => 'man 1 pidof', 'u' => 'https://man7.org/linux/man-pages/man1/pidof.1.html'],
        ],
        'added' => '2026-09-22',
    ],
];
