<?php
/**
 * LINUXORA — Command docs: 17 Scheduling & Automation.
 * crontab, at, batch
 * Guide: cron-syntax (the crontab format deep dive)
 */

return [

    'crontab' => [
        'name' => 'crontab',
        'cat' => 'scheduling',
        'sub' => 'cron',
        'level' => 'intermediate',
        'tagline' => 'Schedule recurring jobs with cron',
        'overview' => [
            '<p><code>crontab</code> manages your personal cron table: the list of scheduled jobs the cron daemon executes on your behalf. Each line pairs a five-field schedule with a command — “at minute 30 of hour 2, every day, run backup.sh”.</p>',
            '<p>Every user has their own crontab (edited with <code>crontab -e</code>, listed with <code>crontab -l</code>), running with that user\'s permissions. The full schedule syntax, @-shortcuts and pitfalls are covered in the <a href="' . lx_guide_url('cron-syntax') . '">cron syntax guide</a>; this page documents the tool itself.</p>',
        ],
        'usage' => [
            '<p>Schedule recurring maintenance: backups, renewals, cleanups</p>',
            '<p>Run periodic health checks and reports</p>',
            '<p>Inspect or remove existing schedules</p>',
        ],
        'syntax' => 'crontab [OPTIONS]',
        'params' => [
            ['f' => '-e', 'd' => 'Edit your crontab (opens $EDITOR; syntax-checked on save).', 'e' => 'crontab -e'],
            ['f' => '-l', 'd' => 'List your crontab.', 'e' => 'crontab -l'],
            ['f' => '-r', 'd' => 'REMOVE your crontab entirely — the dangerous flag next to the harmless -l.', 'e' => 'crontab -r (careful)'],
            ['f' => '-u USER', 'd' => 'Operate on another user\'s crontab (root only).', 'e' => 'sudo crontab -u www-data -l'],
            ['f' => 'FILE', 'd' => 'Install a crontab from a file — the scriptable form.', 'e' => 'crontab jobs.txt'],
        ],
        'examples' => [
            ['t' => 'A complete, hygienic crontab', 'c' => 'crontab -l', 'o' => [
                '$ crontab -l',
                'SHELL=/bin/bash',
                'PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
                'MAILTO=ops@example.com',
                '',
                '# m  h  dom mon dow  command',
                ' 30  2   *   *   *   /usr/local/bin/backup.sh >> /var/log/backup.log 2>&1',
                '  0 */6   *   *   *   /usr/bin/certbot renew --quiet',
                ' 15  9   *   *  mon   /usr/local/bin/weekly-report.sh',
            ], 'x' => 'Three jobs (nightly backup, certificate renewal every 6 hours, Monday report) on top of a hygienic header: explicit PATH (cron\'s is minimal), a shell, and email for stray output. See the cron-syntax guide for every field.'],
            ['t' => 'Install a crontab from a file', 'c' => 'cat jobs.txt | crontab - && crontab -l | tail -2', 'o' => [
                '$ cat jobs.txt | crontab -',
                '$ crontab -l | tail -2',
                ' 30  2   *   *   *   /usr/local/bin/backup.sh',
                '  0 */6   *   *   *   /usr/bin/certbot renew --quiet',
            ], 'x' => 'Piping a file into crontab - replaces the whole table atomically — the deployment pattern: jobs under version control, installed by scripts, never hand-edited on ten servers.'],
        ],
        'mistakes' => [
            ['m' => 'crontab -r instead of -l', 'd' => 'One keystroke apart: -r deletes the entire crontab with no confirmation.', 'f' => 'List first, always; keep crontabs in files (crontab -l > backup) or version control. Alias-proof your muscle memory.'],
            ['m' => 'Jobs silently failing', 'd' => 'cron emails output to the local mailbox by default — on servers nobody reads it.', 'f' => 'Redirect to log files (>> log 2>&1), set MAILTO, or log failures deliberately (test exit codes in the script).'],
            ['m' => 'Relative paths in cron jobs', 'd' => 'cron runs from the home directory with a minimal environment — “./script.sh” and bare command names fail.', 'f' => 'Absolute paths everywhere, plus an explicit PATH at the top of the crontab.'],
        ],
        'warnings' => ['A corrupted or root-owned crontab file can be a persistence mechanism for intruders — audit with <code>for u in $(cut -d: -f1 /etc/passwd); do sudo crontab -l -u $u; done</code> and know your baseline.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'cronie/vixie cron — preinstalled on most distributions; Arch/container systems may prefer systemd timers (same schedule format).'],
        'related' => ['at', 'systemctl', 'logger'],
        'tags' => ['cron', 'scheduling', 'automation', 'recurring'],
        'refs' => [
            ['t' => 'man 1 crontab & man 5 crontab (format)', 'u' => 'https://man7.org/linux/man-pages/man5/crontab.5.html'],
            ['t' => 'cron — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Cron'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'at' => [
        'name' => 'at',
        'cat' => 'scheduling',
        'sub' => 'at',
        'level' => 'beginner',
        'tagline' => 'Run a command once, at a specified time',
        'overview' => [
            '<p><code>at</code> schedules ONE-TIME execution: “run this tonight at 3:00”, “reboot the box in 90 minutes”, “remind-me-tomorrow”. Where cron repeats forever, at fires once and is gone — the natural tool for one-off maintenance, delayed actions and personal reminders.</p>',
            '<p>You type <code>at TIME</code>, get an <code>at&gt;</code> prompt, enter commands line by line, end with Ctrl+D. The batch is stored and executed at the time with your environment captured at submission.</p>',
        ],
        'usage' => [
            '<p>Schedule one-shot maintenance windows</p>',
            '<p>Delayed actions (restart a service after hours)</p>',
            '<p>Personal reminders and self-messaging</p>',
        ],
        'syntax' => 'at [OPTIONS] TIME',
        'params' => [
            ['f' => 'TIME', 'd' => 'Flexible: 03:00, 3am, "tomorrow 09:00", "now + 2 hours", "friday 18:00", "2026-12-01 04:00".', 'e' => 'at 03:00'],
            ['f' => '-f FILE TIME', 'd' => 'Run a script file instead of interactive input.', 'e' => 'at -f job.sh 03:00'],
            ['f' => '-l (atq)', 'd' => 'List queued jobs.', 'e' => 'at -l'],
            ['f' => '-r N (atrm)', 'd' => 'Remove job N from the queue.', 'e' => 'at -r 4'],
            ['f' => '-c N', 'd' => 'Show the full queued job (environment + commands).', 'e' => 'at -c 4'],
        ],
        'examples' => [
            ['t' => 'Maintenance after hours', 'c' => 'at 02:30', 'o' => [
                '$ at 02:30',
                'warning: commands will be executed using /bin/sh',
                'at> systemctl restart app.service',
                'at> echo "app restarted" | mail -s "maintenance done" ana@corp.com',
                'at> <EOT>',
                'job 7 at Sat Nov 16 02:30:00 2026',
            ], 'x' => 'Two commands queued for 02:30 — restart plus a completion email. Ctrl+D (shown as <EOT>) commits the job; the confirmation gives the job number for later inspection or cancellation.'],
            ['t' => 'The countdown forms', 'c' => 'at now + 90 minutes -f /tmp/enable-maintenance.sh && at -l', 'o' => [
                '$ at now + 90 minutes -f /tmp/enable-maintenance.sh',
                'warning: commands will be executed using /bin/sh',
                'job 8 at Sat Nov 15 18:20:00 2026',
                '$ at -l',
                '7	Sat Nov 16 02:30:00 2026 a ana',
                '8	Sat Nov 15 18:20:00 2026 a ana',
            ], 'x' => 'Relative times (“now + 90 minutes”, “teatime”, “midnight”) make at the natural language of scheduled actions. The listing shows both queued jobs; atrm 8 would cancel the second.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting at to be installed/enabled', 'd' => 'atd is often not running on minimal systems: “Cannot open lockfile”.', 'f' => 'Enable it: <code>sudo systemctl enable --now atd</code> (and apt install at if missing).'],
            ['m' => 'Interactive commands in at jobs', 'd' => 'No TTY is attached — prompts hang or fail.', 'f' => 'at jobs are batch scripts: non-interactive commands only, redirect output to files or mail.'],
        ],
        'warnings' => ['The at queue is a persistence location — at -l (and /var/spool/cron/atjobs) belongs in security audits alongside crontabs.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Install at / enable atd: apt install at & systemctl enable --now atd (dnf install at, pacman -S at).'],
        'related' => ['crontab', 'batch', 'systemd-run'],
        'tags' => ['scheduling', 'one-shot', 'delayed', 'at'],
        'refs' => [
            ['t' => 'man 1 at', 'u' => 'https://man7.org/linux/man-pages/man1/at.1.html'],
        ],
        'added' => '2026-09-18',
    ],

    'batch' => [
        'name' => 'batch',
        'cat' => 'scheduling',
        'sub' => 'at',
        'level' => 'intermediate',
        'tagline' => 'Run a command when the system load permits',
        'overview' => [
            '<p><code>batch</code> schedules a job like <a href="' . lx_cmd_url('at') . '">at</a>, but without a fixed time: it waits until the system load average drops below a threshold (1.5 by default, tunable via atd -l). The polite scheduler — “do this, but only when the machine is not busy”.</p>',
        ],
        'usage' => [
            '<p>Defer heavy work to idle moments</p>',
            '<p>Queue compilation/compression on shared machines</p>',
        ],
        'syntax' => 'batch',
        'params' => [
            ['f' => '(no args)', 'd' => 'Read commands interactively (like at, no time argument).', 'e' => 'batch'],
        ],
        'examples' => [
            ['t' => 'Compression when the coast is clear', 'c' => 'batch', 'o' => [
                '$ batch',
                'warning: commands will be executed using /bin/sh',
                'at> nice -n 19 tar czf /backup/nightly.tar.gz /srv/data',
                'at> <EOT>',
                'job 12 at Sat Nov 15 17:02:00 2026',
            ], 'x' => 'The tar will start only when load falls below the threshold — if a backup job keeps the box busy all evening, batch waits. Combine with nice for belt-and-suspenders politeness under sudden load spikes mid-run.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting a guaranteed run time', 'd' => 'Under sustained load the job simply does not run — by design.', 'f' => 'For a guaranteed window use at TIME or cron; batch is for “whenever convenient”.'],
        ],
        'warnings' => ['Same audit note as at: batch jobs live in the same queue (atq lists them) — include it in reviews.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Part of the at package (atd).'],
        'related' => ['at', 'crontab', 'nice'],
        'tags' => ['scheduling', 'load', 'idle', 'batch'],
        'refs' => [
            ['t' => 'man 1 batch (at family)', 'u' => 'https://man7.org/linux/man-pages/man1/at.1.html'],
        ],
        'added' => '2026-10-06',
    ],
];
