<?php
/**
 * LINUXORA — Command docs: 05 User & Group Management (part 2).
 * id, who, whoami, su, sudo, last, login, logout, chage
 */

return [

    'id' => [
        'name' => 'id',
        'cat' => 'users',
        'sub' => 'user-identity',
        'level' => 'beginner',
        'tagline' => 'Show user and group identities (UID, GID, groups)',
        'overview' => [
            '<p><code>id</code> prints the complete identity of a user: UID, primary GID, and all supplementary groups — by name <em>and</em> by number. With no argument it reports the current process\'s real and effective identity, which is what the kernel actually checks.</p>',
            '<p>It is the definitive diagnostic for permission puzzles: exactly one triplet of the file\'s permissions applies to you, and <code>id</code> tells you which one. In scripts, prefer id over groups because raw numbers survive missing name mappings.</p>',
        ],
        'usage' => [
            '<p>See your full identity: UID, GID, all groups</p>',
            '<p>Check what sudo/root context you are in</p>',
            '<p>Resolve a UID number to a name and vice versa</p>',
        ],
        'syntax' => 'id [OPTIONS] [USER]',
        'params' => [
            ['f' => '-u', 'd' => 'Print only the effective UID (0 = root).', 'e' => 'id -u'],
            ['f' => '-g / -G', 'd' => 'Print only the (effective/primary) GID / all GIDs.', 'e' => 'id -G'],
            ['f' => '-n', 'd' => 'With -u/-g/-G: print names instead of numbers.', 'e' => 'id -un'],
            ['f' => '-r', 'd' => 'Real instead of effective identity — distinguishes “is root” from “acts as root”.', 'e' => 'id -ru'],
        ],
        'examples' => [
            ['t' => 'Full identity check', 'c' => 'id && sudo id', 'o' => [
                '$ id',
                'uid=1000(user) gid=1000(user) groups=1000(user),27(sudo),998(docker)',
                '$ sudo id',
                'uid=0(root) gid=0(root) groups=0(root)',
            ], 'x' => 'The same terminal, two identities: as yourself, UID 1000 with sudo and docker groups; under sudo, fully root (uid 0). This is the kernel\'s view — the one that decides file access.'],
            ['t' => 'The scripted forms', 'c' => 'id -u && id -un && id -nG', 'o' => [
                '$ id -u',
                '1000',
                '$ id -un',
                'user',
                '$ id -nG',
                'user sudo docker',
            ], 'x' => 'Three single-value outputs: numeric UID (compare against 0 for root checks), name, and space-separated group names — the format if-statements and logs want.'],
        ],
        'mistakes' => [
            ['m' => 'Confusing real and effective UID', 'd' => 'Under sudo or SUID binaries, the effective UID is root while the real one is still yours.', 'f' => 'Compare <code>id -ru</code> (real) with <code>id -u</code> (effective) when it matters.'],
        ],
        'warnings' => ['Group lists shown for a NAME come from the account database, not your live session — run bare <code>id</code> to see what your current process actually holds.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['whoami', 'groups', 'sudo', 'su'],
        'tags' => ['identity', 'uid', 'groups', 'diagnostics'],
        'refs' => [
            ['t' => 'GNU coreutils manual — id invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/id-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-12',
    ],

    'who' => [
        'name' => 'who',
        'cat' => 'users',
        'sub' => 'sessions',
        'level' => 'beginner',
        'tagline' => 'Show who is logged in',
        'overview' => [
            '<p><code>who</code> lists the users currently logged in: user name, terminal line, login time and origin (IP or display) for each session. Its companion <code>-b</code> prints the last boot time, and <code>who am i</code> identifies your own session.</p>',
            '<p>For a more human “who is doing what”, see <a href="' . lx_cmd_url('top') . '">top</a>/<a href="' . lx_cmd_url('ps') . '">ps</a>; for login <em>history</em> (including past sessions), see <a href="' . lx_cmd_url('last') . '">last</a>.</p>',
        ],
        'usage' => [
            '<p>See active sessions on a shared machine</p>',
            '<p>Find where a user logged in from (which IP)</p>',
            '<p>Check when the system booted (who -b)</p>',
        ],
        'syntax' => 'who [OPTIONS] [FILE]',
        'params' => [
            ['f' => '-b, --boot', 'd' => 'Time of the last boot.', 'e' => 'who -b'],
            ['f' => '-a', 'd' => 'All: boot, runlevel, processes, logins.', 'e' => 'who -a'],
            ['f' => '-u, --users', 'd' => 'Include idle time and the session process PID.', 'e' => 'who -u'],
            ['f' => 'am i', 'd' => 'The entry for your own session.', 'e' => 'who am i'],
        ],
        'examples' => [
            ['t' => 'Who is on the box right now?', 'c' => 'who', 'o' => [
                '$ who',
                'user     tty2         2026-11-15 08:41 (:0)',
                'ana      pts/0        2026-11-15 09:12 (10.0.0.9)',
                'deploy   pts/1        2026-11-15 10:02 (203.0.113.7)',
            ], 'x' => 'You (a local graphical session), ana from the LAN, and deploy from an external IP. On a server that should be quiet, an unexpected line here is the first sign of interest.'],
        ],
        'mistakes' => [
            ['m' => 'Confusing who with whoami', 'd' => 'who lists all sessions; whoami prints only your own user name.', 'f' => 'who = “who is logged in”, whoami = “which user am I”.'],
        ],
        'warnings' => ['who reads the utmp database — on containers and some minimal systems it may be empty even when users are connected via other means (check ss for network sessions).'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['last', 'whoami', 'w', 'ss'],
        'tags' => ['sessions', 'login', 'users', 'audit'],
        'refs' => [
            ['t' => 'GNU coreutils manual — who invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/who-invocation.html'],
        ],
        'added' => '2026-09-15',
    ],

    'whoami' => [
        'name' => 'whoami',
        'cat' => 'users',
        'sub' => 'user-identity',
        'level' => 'beginner',
        'tagline' => 'Print the current effective user name',
        'overview' => [
            '<p><code>whoami</code> prints one thing: the user name the kernel currently identifies you as. Under sudo it prints root — because that is what you effectively are. It is the quick sanity check before privileged operations (“wait, who am I right now?”).</p>',
            '<p>It is exactly equivalent to <code>id -un</code> and exists mostly because typing it is faster than thinking about it. For the full identity (groups, UIDs), use <a href="' . lx_cmd_url('id') . '">id</a>.</p>',
        ],
        'usage' => [
            '<p>Confirm whether you are root before a system command</p>',
            '<p>Verify what a sudo/su context became</p>',
        ],
        'syntax' => 'whoami',
        'params' => [
            ['f' => '(none)', 'd' => 'The command has no options worth knowing — it prints a name and exits.', 'e' => 'whoami'],
        ],
        'examples' => [
            ['t' => 'Before and after sudo', 'c' => 'whoami && sudo whoami', 'o' => [
                '$ whoami',
                'user',
                '$ sudo whoami',
                'root',
            ], 'x' => 'The two-answer check every tutorial implicitly runs. If you expected root and got your own name, the sudo prefix is missing — better to learn it here than from a Permission denied.'],
        ],
        'mistakes' => [
            ['m' => 'whoami in scripts to test for root', 'd' => 'It works, but id -u is the robust form (no name assumptions).', 'f' => '<code>[ "$(id -u)" -eq 0 ]</code> is the canonical root check.'],
        ],
        'warnings' => ['whoami shows the EFFECTIVE user — in a SUID program that may differ from who you logged in as. That is not a bug; it is the entire point of SUID.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['id', 'who', 'sudo', 'su'],
        'tags' => ['identity', 'user', 'root'],
        'refs' => [
            ['t' => 'GNU coreutils manual — whoami', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/whoami-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-15',
    ],

    'su' => [
        'name' => 'su',
        'cat' => 'users',
        'sub' => 'switching-users',
        'level' => 'beginner',
        'tagline' => 'Switch to another user account',
        'overview' => [
            '<p><code>su</code> (substitute user) opens a shell as another account — root by default, any user with <code>su username</code>. Unlike <a href="' . lx_cmd_url('sudo') . '">sudo</a>, it authenticates with the <em>target</em> user\'s password and stays switched until you exit. The important variant is <code>su -</code>: the dash loads the target\'s full login environment, which plain su does not.</p>',
            '<p>Use it when you genuinely need an interactive root shell for a series of commands. For one privileged command, sudo is the safer, more auditable choice.</p>',
        ],
        'usage' => [
            '<p>Open a root shell for several administrative commands</p>',
            '<p>Test your application as its service account</p>',
            '<p>Become another user to reproduce their environment</p>',
        ],
        'syntax' => 'su [OPTIONS] [USER]',
        'params' => [
            ['f' => '-, -l, --login', 'd' => 'Full login environment: PATH, home directory, profile scripts. Almost always what you want.', 'e' => 'su - root'],
            ['f' => '-c COMMAND', 'd' => 'Run a single command as the target user, then exit.', 'e' => 'su - appuser -c "whoami"'],
            ['f' => '-s SHELL', 'd' => 'Use a specific shell instead of the user\'s login shell.', 'e' => 'su - app -s /bin/bash'],
        ],
        'examples' => [
            ['t' => 'A proper root shell', 'c' => 'su -', 'o' => [
                '$ su -',
                'Password:',
                '# whoami',
                'root',
                '# echo $PATH',
                '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
            ], 'x' => 'The dash made it a real login: sbin directories are in PATH, HOME is /root, root\'s profile ran. Without it you would keep YOUR environment — often causing admin tools to be “missing”.'],
            ['t' => 'Test as the service account', 'c' => 'sudo su - www-data -s /bin/bash', 'o' => [
                '$ sudo su - www-data -s /bin/bash',
                '$ whoami',
                'www-data',
                '$ cd /var/www && ls',
                'html',
            ], 'x' => 'From root (via sudo) into the web server\'s account — the standard way to reproduce “works as root, fails as www-data” permission problems interactively. -s overrides nologin shells for exactly this use.'],
        ],
        'mistakes' => [
            ['m' => 'su without the dash', 'd' => 'You inherit your own PATH and environment — root commands in /usr/sbin may be missing, and odd environment variables leak in.', 'f' => 'Train the muscle: <code>su -</code> (or su - user), never bare su.'],
            ['m' => 'su root on Ubuntu', 'd' => 'The root password is unset by default — the switch fails.', 'f' => 'Use <code>sudo -i</code> for a root login shell on such systems, or set a root password first (not recommended).'],
        ],
        'warnings' => ['su asks for the TARGET user\'s password — on a root shell that is the root password, which is why distributions disable root passwords and steer to sudo. Every su - session is also unlogged per-command; sudo leaves a per-command audit trail.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of util-linux — preinstalled everywhere. On Ubuntu/Fedora, root login via su is disabled by default policy.'],
        'related' => ['sudo', 'id', 'whoami', 'usermod'],
        'tags' => ['switch', 'root', 'shell', 'identity'],
        'refs' => [
            ['t' => 'man 1 su (util-linux)', 'u' => 'https://man7.org/linux/man-pages/man1/su.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-15',
    ],

    'sudo' => [
        'name' => 'sudo',
        'cat' => 'users',
        'sub' => 'switching-users',
        'level' => 'beginner',
        'tagline' => 'Run a command as another user (usually root)',
        'overview' => [
            '<p><code>sudo</code> (superuser do) executes a single command with elevated privileges, authenticating with <em>your own</em> password. It is the standard Linux privilege model: no shared root password, per-user authorization rules in <code>/etc/sudoers</code>, and a per-command audit trail in the journal (“user ran X as root at HH:MM”).</p>',
            '<p>Editing sudoers is done safely with <code>visudo</code>; granting a user sudo = adding them to the <code>sudo</code> (or <code>wheel</code>) group. Finer rules (“run these two commands, nothing else”) live in /etc/sudoers.d/ files.</p>',
        ],
        'usage' => [
            '<p>Run administrative commands with your own password</p>',
            '<p>Execute a command as another user (-u)</p>',
            '<p>Open a root shell for extended work (-i)</p>',
            '<p>Grant limited privileges to services or teammates</p>',
        ],
        'syntax' => 'sudo [OPTIONS] COMMAND',
        'params' => [
            ['f' => '-u USER', 'd' => 'Run as a specific user instead of root.', 'e' => 'sudo -u www-data cat file'],
            ['f' => '-i', 'd' => 'Login shell as root — environment, PATH and home as if root logged in.', 'e' => 'sudo -i'],
            ['f' => '-s', 'd' => 'Shell as root, but keeping most of your environment.', 'e' => 'sudo -s'],
            ['f' => '-l, --list', 'd' => 'List what YOU are allowed to run via sudo.', 'e' => 'sudo -l'],
            ['f' => '-e FILE', 'd' => 'Edit a file safely as root with YOUR editor.', 'e' => 'sudo -e /etc/hosts'],
            ['f' => '-k', 'd' => 'Forget the cached credentials (next sudo asks again).', 'e' => 'sudo -k'],
        ],
        'examples' => [
            ['t' => 'The everyday elevation', 'c' => 'sudo systemctl restart nginx', 'o' => [
                '$ sudo systemctl restart nginx',
                '[sudo] password for user:',
            ], 'x' => 'One command, elevated; everything before and after runs as you. Credentials cache ~15 minutes per terminal — sudo -k clears it before you walk away.'],
            ['t' => 'What am I allowed to do?', 'c' => 'sudo -l', 'o' => [
                '$ sudo -l',
                'Matching Defaults entries for user on workstation:',
                '    env_reset, secure_path="/usr/local/sbin:...',
                '',
                'User user may run the following commands on workstation:',
                '    (ALL : ALL) ALL',
            ], 'x' => '(ALL : ALL) ALL = full sudo. A limited deployment account would show only its specific commands — this listing is the first step of any least-privilege audit.'],
            ['t' => 'Run as a service user', 'c' => 'sudo -u postgres psql -c "SELECT version();"', 'o' => [
                '$ sudo -u postgres psql -c "SELECT version();"',
                'PostgreSQL 16.4 (Ubuntu 16.4-1ubuntu1)',
            ], 'x' => '-u skips root entirely: run as postgres, www-data, any account — no password of theirs needed, full audit trail kept.'],
        ],
        'mistakes' => [
            ['m' => 'sudo echo x > /root/file', 'd' => 'Permission denied: the REDIRECT runs as you, not sudo — only echo was elevated.', 'f' => 'Use <code>echo x | sudo tee /root/file</code> or sudo sh -c "echo x > /root/file".'],
            ['m' => 'sudo cd /root', 'd' => '“command not found” — cd is a shell builtin and sudo runs programs.', 'f' => 'Use <code>sudo -s</code> or sudo -i for a shell, or sudo ls /root to peek.'],
            ['m' => 'Editing sudoers directly', 'd' => 'A syntax error in /etc/sudoers can lock EVERYONE out of sudo.', 'f' => 'Always <code>visudo</code> (it validates before saving) and keep custom rules in /etc/sudoers.d/.'],
        ],
        'warnings' => ['Full sudo is effectively root: <code>sudo rm -rf /</code> needs no extra permission. Grant it deliberately, prefer per-command rules for service accounts, and never pipe curl | sudo sh on machines you care about.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Preinstalled everywhere (minimal containers may need the sudo package). The admin group is "sudo" on Debian/Ubuntu, "wheel" on RHEL/Fedora/Arch.'],
        'related' => ['su', 'usermod', 'passwd', 'visudo', 'tee'],
        'tags' => ['root', 'privileges', 'security', 'admin'],
        'refs' => [
            ['t' => 'sudo — official manual', 'u' => 'https://www.sudo.ws/docs/man/sudo.man/'],
            ['t' => 'sudoers — policy reference', 'u' => 'https://www.sudo.ws/docs/man/sudoers.man/'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'last' => [
        'name' => 'last',
        'cat' => 'users',
        'sub' => 'sessions',
        'level' => 'beginner',
        'tagline' => 'Show login history',
        'overview' => [
            '<p><code>last</code> reads the wtmp log and prints every recorded login session: user, terminal, origin IP, start time, duration (or “still logged in”). It answers the auditor\'s first questions: who has been getting into this machine, from where, and for how long?</p>',
            '<p>At the end it lists reboots (kernel version included). <code>lastb</code> (as root) shows FAILED logins — the companion for spotting brute-force attempts.</p>',
        ],
        'usage' => [
            '<p>Audit who logged in and when</p>',
            '<p>Find still-open forgotten sessions</p>',
            '<p>Review failed login attempts (lastb)</p>',
            '<p>Correlate sessions with system reboots</p>',
        ],
        'syntax' => 'last [OPTIONS] [USER...] [TTY...]',
        'params' => [
            ['f' => '-n N', 'd' => 'Show only the last N lines.', 'e' => 'last -n 10'],
            ['f' => '-F', 'd' => 'Full dates and times.', 'e' => 'last -F'],
            ['f' => '-x, --extra', 'd' => 'Include shutdown and runlevel changes.', 'e' => 'last -x reboot'],
            ['f' => '-i', 'd' => 'Show IPs as numbers (no DNS lookups — faster).', 'e' => 'last -i'],
        ],
        'examples' => [
            ['t' => 'Recent session history', 'c' => 'last -n 6 -i', 'o' => [
                '$ last -n 6 -i',
                'user     tty2         :0               Sat Nov 15 08:41   still logged in',
                'deploy   pts/1        203.0.113.7      Sat Nov 15 10:02 - 11:14  (01:12)',
                'ana      pts/0        10.0.0.9         Sat Nov 15 09:12 - 10:40  (01:28)',
                'reboot   system boot  6.8.0-49-generic Sat Nov 15 08:40   still running',
                '',
                'wtmp begins Sat Nov  8 09:12:13 2026',
            ], 'x' => 'Read it as a ledger: your active local session, deploy\'s closed session from an external IP, ana\'s from the LAN, and the boot that started it all. The final line marks how far the log reaches.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting complete history', 'd' => 'wtmp rotates (last begins …) and only records login sessions — sudo and cron activity live in the journal instead.', 'f' => 'For a fuller picture combine with <code>journalctl</code>, and lastb for failures.'],
        ],
        'warnings' => ['wtmp requires root to write but is often world-readable — an attacker with root can erase it. A missing or truncated history is itself a signal.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of util-linux — preinstalled everywhere.'],
        'related' => ['lastlog', 'who', 'journalctl', 'lastb'],
        'tags' => ['login', 'history', 'audit', 'security'],
        'refs' => [
            ['t' => 'man 1 last', 'u' => 'https://man7.org/linux/man-pages/man1/last.1.html'],
        ],
        'added' => '2026-09-15',
    ],

    'login' => [
        'name' => 'login',
        'cat' => 'users',
        'sub' => 'sessions',
        'level' => 'intermediate',
        'tagline' => 'Begin a session on the system (rarely typed by hand)',
        'overview' => [
            '<p><code>login</code> is the program getty invokes when you sign in on a text console or serial terminal: it prompts for user and password, validates them via PAM, and starts your login shell. You almost never type it yourself — it is infrastructure.</p>',
            '<p>The one legit interactive use is switching accounts on a spare console by invoking it as root. On modern systems, ssh and display managers have largely displaced it.</p>',
        ],
        'usage' => [
            '<p>Understand what happens after you type your password on a console</p>',
            '<p>Re-open a login session on a serial/repair console</p>',
        ],
        'syntax' => 'login [OPTIONS] [USER]',
        'params' => [
            ['f' => '-p', 'd' => 'Preserve the existing environment.', 'e' => 'login -p user'],
            ['f' => '-f USER', 'd' => 'Skip authentication (root only) — used after su-style flows.', 'e' => 'login -f user'],
            ['f' => '-h HOST', 'd' => 'Record the remote host for the session (used by network login services).', 'e' => 'login -h host user'],
        ],
        'examples' => [
            ['t' => 'The program behind your console password', 'c' => 'sudo login ana', 'o' => [
                '$ sudo login ana',
                'Password:',
                'Welcome to Ubuntu 24.04 LTS',
                '',
                'ana@workstation:~$',
            ], 'x' => 'A full fresh login session as ana: environment, home directory, and a utmp entry — unlike su, which reuses your terminal context. Mostly you will meet this as getty\'s helper, not by typing it.'],
        ],
        'mistakes' => [
            ['m' => 'login from an unprivileged shell', 'd' => 'It works (asks for the user\'s password) but nesting sessions confuses environment and audit records.', 'f' => 'Use su - or ssh localhost for ordinary switching; reserve login for consoles and repair contexts.'],
        ],
        'warnings' => ['login -f skips authentication and is root-only for a reason — never expose it in scripts or wrappers.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of util-linux — present everywhere as the console login mechanism.'],
        'related' => ['su', 'sudo', 'last', 'who'],
        'tags' => ['login', 'session', 'console', 'pam'],
        'refs' => [
            ['t' => 'man 1 login', 'u' => 'https://man7.org/linux/man-pages/man1/login.1.html'],
        ],
        'added' => '2026-10-20',
    ],

    'logout' => [
        'name' => 'logout',
        'cat' => 'users',
        'sub' => 'sessions',
        'level' => 'beginner',
        'tagline' => 'End a login shell session',
        'overview' => [
            '<p><code>logout</code> ends the current <em>login shell</em> — the shell that getty, ssh or your terminal emulator started for you. It is the well-mannered sibling of <code>exit</code>: identical in effect for a login shell, refused with “not login shell” inside nested subshells or scripts.</p>',
            '<p>You will mostly type it (or exit, or Ctrl+D) at the end of an SSH session. The interesting knowledge is what logout triggers: your shell\'s exit files (~/.bash_logout) and the closure of the session record.</p>',
        ],
        'usage' => [
            '<p>End an SSH or console session cleanly</p>',
            '<p>Trigger ~/.bash_logout cleanup hooks</p>',
        ],
        'syntax' => 'logout',
        'params' => [
            ['f' => '(none)', 'd' => 'No options — it exits the login shell.', 'e' => 'logout'],
        ],
        'examples' => [
            ['t' => 'Ending an SSH session', 'c' => 'logout', 'o' => [
                'ana@server:~$ logout',
                'Connection to server closed.',
                '$',
            ], 'x' => 'The shell ran ~/.bash_logout (clearing the screen or unmounting things you hooked there), closed the session entry, and ssh returned you to your local prompt.'],
        ],
        'mistakes' => [
            ['m' => 'logout inside a subshell or script', 'd' => '“logout: not login shell: use exit”.', 'f' => 'Use <code>exit</code> (or Ctrl+D) everywhere except the outermost login shell.'],
        ],
        'warnings' => ['Closing a terminal window without logging out can leave the remote session\'s processes alive until the connection times out — type logout or exit on remote machines, especially before closing the laptop.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'A shell builtin — identical in bash and every POSIX shell.'],
        'related' => ['login', 'exit', 'ssh', 'who'],
        'tags' => ['logout', 'session', 'shell'],
        'refs' => [
            ['t' => 'GNU Bash manual — Bourne Shell Builtins', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
        ],
        'added' => '2026-10-20',
    ],

    'chage' => [
        'name' => 'chage',
        'cat' => 'users',
        'sub' => 'passwords',
        'level' => 'intermediate',
        'tagline' => 'Manage password aging and account expiry',
        'overview' => [
            '<p><code>chage</code> (change age) manages the <em>aging policy</em> of passwords and accounts: force a change every 90 days, warn a week ahead, lock after inactivity, or expire an account on a fixed date. Where <a href="' . lx_cmd_url('passwd') . '">passwd</a> sets the secret, chage sets the rules around it.</p>',
            '<p>The interactive <code>chage LOGIN</code> walks through every field one question at a time; <code>-l</code> lists the current policy read-only.</p>',
        ],
        'usage' => [
            '<p>Enforce password rotation policy for a user</p>',
            '<p>Set account expiry for temporary staff or contractors</p>',
            '<p>Require a password change at next login</p>',
            '<p>Audit aging settings (-l)</p>',
        ],
        'syntax' => 'chage [OPTIONS] LOGIN',
        'params' => [
            ['f' => '-l, --list', 'd' => 'List the current aging policy for the account.', 'e' => 'chage -l ana'],
            ['f' => '-M DAYS', 'd' => 'Maximum password age — must be changed within DAYS.', 'e' => 'chage -M 90 ana'],
            ['f' => '-m DAYS', 'd' => 'Minimum age between changes (prevents cycling back to old passwords).', 'e' => 'chage -m 7 ana'],
            ['f' => '-W DAYS', 'd' => 'Start warning the user DAYS before expiry.', 'e' => 'chage -W 7 ana'],
            ['f' => '-I DAYS', 'd' => 'Lock after DAYS of inactivity after password expiry.', 'e' => 'chage -I 30 ana'],
            ['f' => '-E DATE', 'd' => 'Account expiry date (YYYY-MM-DD); -1 removes it.', 'e' => 'chage -E 2026-12-31 temp'],
            ['f' => '-d 0', 'd' => 'Mark the password as changed “1970-01-01” — forces a change at next login.', 'e' => 'chage -d 0 ana'],
        ],
        'examples' => [
            ['t' => 'A complete rotation policy', 'c' => 'sudo chage -M 90 -m 7 -W 7 -I 30 ana && sudo chage -l ana | head -6', 'o' => [
                '$ sudo chage -M 90 -m 7 -W 7 -I 30 ana',
                '$ sudo chage -l ana | head -6',
                'Last password change\t\t\t: Nov 15, 2026',
                'Password expires\t\t\t: Feb 13, 2027',
                'Password inactive\t\t\t: Mar 15, 2027',
                'Account expires\t\t\t\t: never',
                'Minimum number of days between password change\t\t: 7',
                'Maximum number of days between password change\t\t: 90',
            ], 'x' => 'Rotate every 90 days, warn 7 days ahead, allow a 30-day grace after expiry, minimum 7 days between changes. The -l listing shows every resulting date.'],
            ['t' => 'A contractor account that expires itself', 'c' => 'sudo chage -E 2026-12-31 contractor && sudo chage -l contractor | grep "Account expires"', 'o' => [
                '$ sudo chage -E 2026-12-31 contractor',
                '$ sudo chage -l contractor | grep "Account expires"',
                'Account expires\t\t\t\t: Dec 31, 2026',
            ], 'x' => 'On January 1 the account simply refuses to log in — no calendar reminder or offboarding ticket needed. The audit-friendly way to time-box temporary access.'],
        ],
        'mistakes' => [
            ['m' => 'Confusing account expiry with password expiry', 'd' => '-E expires the whole ACCOUNT; -M expires the PASSWORD (which can then be renewed).', 'f' => 'Choose deliberately: temporary people get -E; rotation policy gets -M.'],
            ['m' => 'Setting -m greater than -M', 'd' => 'The user can never change their password on time — a policy contradiction.', 'f' => 'Keep min well below max; verify with chage -l after every change.'],
        ],
        'warnings' => ['Forcing rotation too aggressively pushes users to weak, predictable passwords — modern guidance (NIST 800-63) favors length and breach-checking over frequent rotation. Set policy consciously, not by reflex.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['passwd', 'usermod', 'useradd', 'lastlog'],
        'tags' => ['password', 'aging', 'expiry', 'policy', 'security'],
        'refs' => [
            ['t' => 'man 1 chage', 'u' => 'https://man7.org/linux/man-pages/man1/chage.1.html'],
        ],
        'added' => '2026-10-20',
    ],
];
