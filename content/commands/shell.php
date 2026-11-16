<?php
/**
 * LINUXORA — Command docs: 13 Shell & Terminal (part 1).
 * bash, sh, zsh, echo, printf, export, alias, unalias, history
 */

return [

    'bash' => [
        'name' => 'bash',
        'cat' => 'shell',
        'sub' => 'bash-basics',
        'level' => 'beginner',
        'tagline' => 'The Bourne-Again SHell — the default Linux shell',
        'overview' => [
            '<p><code>bash</code> is the shell most Linux systems hand you at login: the program that reads your commands, expands globs and variables, and runs programs. Starting <code>bash</code> explicitly opens a nested shell (useful for testing dotfiles or isolating environment changes); running scripts with <code>bash script.sh</code> guarantees bash semantics regardless of the shebang.</p>',
            '<p>Its configuration cascade is worth memorizing: <code>/etc/profile</code> and <code>~/.bash_profile</code> run at LOGIN, <code>~/.bashrc</code> runs at every INTERACTIVE shell (the one your terminals open). The classic “my alias disappeared” mystery is almost always a login-vs-interactive mismatch.</p>',
        ],
        'usage' => [
            '<p>Run a script with guaranteed bash features</p>',
            '<p>Open a clean shell for testing configuration</p>',
            '<p>Understand which config file loads when</p>',
        ],
        'syntax' => 'bash [OPTIONS] [SCRIPT [ARGS...]]',
        'params' => [
            ['f' => 'SCRIPT', 'd' => 'Run the script under bash (ignores its shebang).', 'e' => 'bash deploy.sh'],
            ['f' => '-c "CMD"', 'd' => 'Run one command string, then exit.', 'e' => 'bash -c "echo $HOME"'],
            ['f' => '-i', 'd' => 'Interactive shell (what a terminal gives you).', 'e' => 'bash -i'],
            ['f' => '-l, --login', 'd' => 'Login shell: runs profile files, resets environment.', 'e' => 'bash -l'],
            ['f' => '--noprofile / --norc', 'd' => 'Skip config files — the clean-room for debugging.', 'e' => 'bash --noprofile --norc'],
            ['f' => '-x', 'd' => 'Print each line before executing — script debugging.', 'e' => 'bash -x script.sh'],
        ],
        'examples' => [
            ['t' => 'Debug a failing script', 'c' => 'bash -x deploy.sh 2>&1 | tail -6', 'o' => [
                '$ bash -x deploy.sh 2>&1 | tail -6',
                '+ TARGET=prod.example.com',
                '+ rsync -a dist/ prod.example.com:/srv/app/',
                'rsync: could not resolve hostname prod.example.com',
                '+ exit 1',
            ], 'x' => 'With -x, bash shows every line after expansion: TARGET resolved correctly, rsync failed on DNS. The exact failing step and its actual values — no more guessing which line broke.'],
            ['t' => 'Test dotfiles in a sandbox', 'c' => 'bash', 'o' => [
                '$ bash',
                '$ echo $BASH_SUBSHELL',
                '1',
                '$ exit',
                '$',
            ], 'x' => 'A nested bash inside your shell: try your new .bashrc edits (source ~/.bashrc here), experiment safely, then exit back to the untouched original environment.'],
        ],
        'mistakes' => [
            ['m' => 'Editing ~/.bash_profile and wondering why terminals lack the change', 'd' => 'Terminals open interactive non-login shells, which read ~/.bashrc — not the profile.', 'f' => 'Put everyday setup (aliases, PATH) in ~/.bashrc; keep login-only setup (SSH key agents) in the profile. Ubuntu wires .bashrc from .profile already.'],
            ['m' => 'sh script.sh expecting bash features', 'd' => 'On many distros sh is dash — bash arrays, [[ ]], and process substitution fail mysteriously.', 'f' => 'Run bash script.sh or set the shebang #!/usr/bin/env bash.'],
        ],
        'warnings' => ['A nested bash inherits everything (exports, functions). For a truly clean test: <code>env -i bash --noprofile --norc</code>.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Default shell on virtually every distribution (sh often maps to dash on Debian-family).'],
        'related' => ['sh', 'zsh', 'source', 'export', 'history'],
        'tags' => ['shell', 'bash', 'scripting', 'config'],
        'refs' => [
            ['t' => 'GNU Bash manual (the complete reference)', 'u' => 'https://www.gnu.org/software/bash/manual/'],
            ['t' => 'man 1 bash', 'u' => 'https://man7.org/linux/man-pages/man1/bash.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'sh' => [
        'name' => 'sh',
        'cat' => 'shell',
        'sub' => 'bash-basics',
        'level' => 'beginner',
        'tagline' => 'The POSIX shell — the portable scripting baseline',
        'overview' => [
            '<p><code>sh</code> is not one program but a standard: the POSIX shell. On your system it is usually a symlink — to <strong>dash</strong> on Debian/Ubuntu (fast, strict), to bash on RHEL-family, to busybox ash in containers. Scripts written for sh run on all of them, which is why system scripts and portable installers use it.</p>',
            '<p>Writing for sh is a discipline: only POSIX constructs, no bash arrays or [[ ]]. The reward is scripts that run everywhere — from embedded routers to CI containers. The price is convenience.</p>',
        ],
        'usage' => [
            '<p>Write maximally portable scripts</p>',
            '<p>Understand system scripts and installers</p>',
            '<p>Run lightweight dash-optimized scripts fast</p>',
        ],
        'syntax' => 'sh [OPTIONS] [SCRIPT [ARGS...]]',
        'params' => [
            ['f' => 'SCRIPT', 'd' => 'Run a script under the system sh.', 'e' => 'sh install.sh'],
            ['f' => '-c "CMD"', 'd' => 'Run one command string.', 'e' => 'sh -c "date"'],
            ['f' => '(shebang)', 'd' => '#!/bin/sh at the top of a script selects sh regardless of the caller.', 'e' => '#!/bin/sh'],
        ],
        'examples' => [
            ['t' => 'Which sh am I really running?', 'c' => 'ls -l /bin/sh', 'o' => [
                '$ ls -l /bin/sh',
                'lrwxrwxrwx 1 root root 4 Jul 23 08:12 /bin/sh -> dash',
                '$ sh -c "echo $0"',
                'sh',
            ], 'x' => 'On this Ubuntu system, sh is dash — a deliberately minimal, fast shell. A bash-only feature in a #!/bin/sh script is a bug that works on some machines and breaks on exactly this one.'],
        ],
        'mistakes' => [
            ['m' => 'Bash-isms in #!/bin/sh scripts', 'd' => 'Arrays, [[ ]], ==, {1..5}, process substitution — all fail under dash with confusing errors.', 'f' => 'Either write pure POSIX (test with dash script.sh) or declare bash honestly: #!/usr/bin/env bash.'],
            ['m' => 'Testing only with bash', 'd' => 'A sh script “works on my machine” because your sh IS bash.', 'f' => 'Install dash and test: <code>dash script.sh</code> — the definitive portability check.'],
        ],
        'warnings' => ['Never assume sh means bash. Read /bin/sh\'s symlink before shipping any portable script.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Every Unix has sh; the implementation differs (dash, bash, busybox). POSIX is the common contract.'],
        'related' => ['bash', 'zsh', 'type', 'chmod'],
        'tags' => ['shell', 'posix', 'portable', 'dash'],
        'refs' => [
            ['t' => 'man 1 dash', 'u' => 'https://manpages.debian.org/dash'],
            ['t' => 'POSIX Shell Command Language spec', 'u' => 'https://pubs.opengroup.org/onlinepubs/9699919799/utilities/V3_chap02.html'],
        ],
        'added' => '2026-09-25',
    ],

    'zsh' => [
        'name' => 'zsh',
        'cat' => 'shell',
        'sub' => 'bash-basics',
        'level' => 'intermediate',
        'tagline' => 'A powerful interactive shell with smarter completion',
        'overview' => [
            '<p><code>zsh</code> is the power user\'s interactive shell: smarter tab completion (menu navigation, fuzzy matching), superior globbing (<code>**/*.log</code> recursive without find), spelling correction, and shared history across all open terminals. Oh My Zsh built an ecosystem of plugins and themes on top of it.</p>',
            '<p>Scripting-wise it is bash-superset enough that most bash scripts run unchanged — but for scripts, bash or sh remain the portable choices; zsh\'s edge is the interactive experience.</p>',
        ],
        'usage' => [
            '<p>Use as your daily interactive shell</p>',
            '<p>Enjoy advanced completion and globbing</p>',
            '<p>Customize via Oh My Zsh or a curated .zshrc</p>',
        ],
        'syntax' => 'zsh [OPTIONS] [SCRIPT]',
        'params' => [
            ['f' => '-i', 'd' => 'Interactive shell.', 'e' => 'zsh -i'],
            ['f' => '-c "CMD"', 'd' => 'Run one command.', 'e' => 'zsh -c "echo hi"'],
            ['f' => 'GLOBSTAR **', 'd' => 'zsh-native: **/*.txt matches recursively — no find needed.', 'e' => 'ls **/*.md'],
        ],
        'examples' => [
            ['t' => 'The glob that wins people over', 'c' => 'ls **/*.conf | head -4', 'o' => [
                '$ ls **/*.conf | head -4',
                'app/config/app.conf',
                'app/config/db.conf',
                'nginx/nginx.conf',
                'system/limits.conf',
            ], 'x' => 'One pattern walked the whole tree — in bash this needs globstar enabled (shopt -s globstar) or find. This is the most-cited “first taste” of zsh.'],
        ],
        'mistakes' => [
            ['m' => 'Writing scripts for zsh by default', 'd' => 'zsh is less universally installed than bash/sh — CI containers may lack it entirely.', 'f' => 'Interactive shell: zsh. Scripts: bash or POSIX sh, unless a zsh feature is the point.'],
        ],
        'warnings' => ['Oh My Zsh is convenient but heavy — large plugin sets measurably slow shell startup. Audit with zsh -i -c "exit" timing if your prompt feels sluggish.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Default on macOS; install on Linux via apt install zsh / dnf install zsh / pacman -S zsh.'],
        'related' => ['bash', 'sh', 'chsh'],
        'tags' => ['shell', 'zsh', 'completion', 'interactive'],
        'refs' => [
            ['t' => 'Zsh — official documentation', 'u' => 'https://zsh.sourceforge.io/Doc/'],
            ['t' => 'Oh My Zsh', 'u' => 'https://ohmyz.sh/'],
        ],
        'added' => '2026-09-25',
    ],

    'echo' => [
        'name' => 'echo',
        'cat' => 'shell',
        'sub' => 'printing',
        'level' => 'beginner',
        'tagline' => 'Print text to standard output',
        'overview' => [
            '<p><code>echo</code> prints its arguments, separated by spaces, followed by a newline — the simplest possible output command and the standard tool for status messages in scripts and for feeding pipelines. As a shell builtin it is always available and does no formatting beyond <code>-n</code> (no newline) and <code>-e</code> (interpret escapes like \\n, \\t).</p>',
            '<p>Its limitation is the reason <a href="' . lx_cmd_url('printf') . '">printf</a> exists: echo cannot control formatting (widths, padding, numbers) and mangles data that looks like options. For anything precise, graduate to printf.</p>',
        ],
        'usage' => [
            '<p>Print status messages in scripts</p>',
            '<p>Display variable values while debugging</p>',
            '<p>Emit lines into pipelines (echo x | grep …)</p>',
            '<p>Write small content into files via redirection</p>',
        ],
        'syntax' => 'echo [OPTIONS] [STRING...]',
        'params' => [
            ['f' => '-n', 'd' => 'No trailing newline (prompt-style output).', 'e' => 'echo -n "name: "'],
            ['f' => '-e', 'd' => 'Enable escape sequences: \\n newline, \\t tab, \\e escape.', 'e' => 'echo -e "a\\tb"'],
            ['f' => '-E', 'd' => 'Disable escapes (default) — protects literal backslashes.', 'e' => 'echo -E "C:\\path"'],
        ],
        'examples' => [
            ['t' => 'Variables and debugging', 'c' => 'echo "User: $USER, home: $HOME, files: $(ls | wc -l)"', 'o' => [
                '$ echo "User: $USER, home: $HOME, files: $(ls | wc -l)"',
                'User: ana, home: /home/ana, files: 42',
            ], 'x' => 'Double quotes let variables and command substitution expand; the echo line is the standard printf-debugging of shell scripts. Single quotes would print the literal text.'],
            ['t' => 'The pipeline seed', 'c' => 'echo "b,a,c,b,a" | tr "," "\\n" | sort | uniq -c', 'o' => [
                '$ echo "b,a,c,b,a" | tr "," "\\n" | sort | uniq -c',
                '      2 a',
                '      2 b',
                '      1 c',
            ], 'x' => 'echo emitted the raw string, tr split it into lines, sort|uniq counted. Test data from thin air — the standard way to try text tools without creating files.'],
        ],
        'mistakes' => [
            ['m' => 'echo $var unquoted', 'd' => 'Spacing is lost, globs expand, empty looks identical to unset.', 'f' => 'Quote it: <code>echo "$var"</code>. For emptiness checks use [ -z "$var" ].'],
            ['m' => 'echo of data starting with -', 'd' => 'echo "-n" prints nothing — the string is taken as an option.', 'f' => 'Use printf, or insert "--" on shells that support it (bash does for echo -- "-n"... portability varies — printf is the real answer).'],
        ],
        'warnings' => ['echo -e is non-portable (POSIX echo does not support it; some print it literally). In scripts meant to travel, use printf \'%b\\n\' "..." instead.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Shell builtin everywhere; behavior of -e varies between implementations — printf is portable.'],
        'related' => ['printf', 'cat', 'tee', 'export'],
        'tags' => ['output', 'print', 'text', 'debugging'],
        'refs' => [
            ['t' => 'GNU Bash manual — echo builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bash-Builtins.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'printf' => [
        'name' => 'printf',
        'cat' => 'shell',
        'sub' => 'printing',
        'level' => 'intermediate',
        'tagline' => 'Formatted output — echo with full control',
        'overview' => [
            '<p><code>printf</code> prints formatted text, C-style: a format string with placeholders (%s strings, %d integers, %f floats, %q quoted) plus the values to fill them. Unlike <a href="' . lx_cmd_url('echo') . '">echo</a> it adds no newline unless you say <code>\\n</code>, never mistakes data for options, and supports width, precision and padding.</p>',
            '<p>It is the correct tool for: aligned table output, controlled number formatting, printing strings that may begin with a dash, and any script whose output feeds another program.</p>',
        ],
        'usage' => [
            '<p>Align columns in script output</p>',
            '<p>Format numbers (decimals, padding, hex)</p>',
            '<p>Print arbitrary data safely (no option injection)</p>',
            '<p>Generate fixed-format lines (CSV, config entries)</p>',
        ],
        'syntax' => "printf 'FORMAT' [ARGUMENTS...]",
        'params' => [
            ['f' => '%s / %d / %f', 'd' => 'String / integer / float placeholders.', 'e' => "printf '%s=%d\\n' attempts 3"],
            ['f' => '%10s / %-10s', 'd' => 'Width 10, right- / left-aligned — the alignment tools.', 'e' => "printf '%-10s|%10s\\n' a b"],
            ['f' => '%05d / %.2f', 'd' => 'Zero-padded integers / two-decimal floats.', 'e' => "printf '%05d %.2f\\n' 42 3.14159"],
            ['f' => '%q', 'd' => 'Quote the value for safe re-use as shell input (bash).', 'e' => "printf '%q\\n' 'a b'"],
        ],
        'examples' => [
            ['t' => 'A clean aligned table', 'c' => "printf '%-12s %8s %s\\n' Host Port Status; printf '%-12s %8d %s\\n' web01 443 up db01 5432 up cache01 6379 down", 'o' => [
                '$ printf \'%-12s %8s %s\\n\' Host Port Status',
                'Host              Port Status',
                '$ printf \'%-12s %8d %s\\n\' web01 443 up db01 5432 up cache01 6379 down',
                'web01               443 up',
                'db01               5432 up',
                'cache01            6379 down',
            ], 'x' => '%-12s left-aligns host names in a 12-character column; %8d right-aligns ports. The same format string prints the header (as strings) and every row — alignment survives any data length.'],
            ['t' => 'Numbers under control', 'c' => "printf 'Errors: %d (%.2f%%)\\n' 137 13.7", 'o' => [
                '$ printf \'Errors: %d (%.2f%%)\\n\' 137 13.7',
                'Errors: 137 (13.70%)',
            ], 'x' => 'Integer count, two-decimal percentage, and a literal %% for the percent sign. echo cannot express any of this; printf makes report-grade output a one-liner.'],
        ],
        'mistakes' => [
            ['m' => 'Forgetting the newline', 'd' => 'printf does not append one — successive prints run together on one line.', 'f' => 'End formats with \\n explicitly. That behavior is a feature: full control.'],
            ['m' => 'Format re-use surprises', 'd' => 'With more arguments than placeholders, printf repeats the format — sometimes desired, sometimes a bug.', 'f' => 'Count arguments when the output looks duplicated.'],
        ],
        'warnings' => ['%d on a non-numeric argument prints 0 with a warning on some shells — validate input before formatting it as numbers.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Shell builtin (and /usr/bin/printf) — available and POSIX-portable everywhere.'],
        'related' => ['echo', 'awk', 'seq'],
        'tags' => ['format', 'output', 'printing', 'tables'],
        'refs' => [
            ['t' => 'GNU Bash manual — printf builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bash-Builtins.html'],
        ],
        'added' => '2026-09-22',
    ],

    'export' => [
        'name' => 'export',
        'cat' => 'shell',
        'sub' => 'shell-vars',
        'level' => 'beginner',
        'tagline' => 'Make a shell variable visible to child processes',
        'overview' => [
            '<p><code>export</code> promotes a shell variable into an <strong>environment variable</strong>: part of the environment every child process inherits. Without export, a variable exists only inside the shell itself — scripts and programs you launch never see it.</p>',
            '<p>This single distinction — shell variable vs environment variable — explains the classic “it works in my terminal but not in cron/systemd” family of bugs: cron runs your script without your exported environment, so PATH, API keys and proxy settings differ.</p>',
        ],
        'usage' => [
            '<p>Set environment variables for programs you launch</p>',
            '<p>Configure tools via their environment (EDITOR, LANG, API keys)</p>',
            '<p>Understand what children inherit and what they do not</p>',
        ],
        'syntax' => 'export NAME=VALUE...',
        'params' => [
            ['f' => 'NAME=VALUE', 'd' => 'Assign and export in one step.', 'e' => 'export EDITOR=vim'],
            ['f' => '-n NAME', 'd' => 'Un-export: back to a plain shell variable.', 'e' => 'export -n TOKEN'],
            ['f' => '-p', 'd' => 'List all exported variables.', 'e' => 'export -p | head'],
        ],
        'examples' => [
            ['t' => 'The visibility experiment', 'c' => 'FOO=shellonly; BAR=inherited; export BAR; bash -c \'echo "FOO=[$FOO] BAR=[$BAR]"\'', 'o' => [
                '$ FOO=shellonly',
                '$ BAR=inherited; export BAR',
                '$ bash -c \'echo "FOO=[$FOO] BAR=[$BAR]"\'',
                'FOO=[] BAR=[inherited]',
            ], 'x' => 'The child shell saw BAR but not FOO: only exported variables cross the fork/exec boundary. This is the whole concept in three commands.'],
            ['t' => 'The everyday use', 'c' => 'export EDITOR=nano PATH="$HOME/bin:$PATH"', 'o' => [
                '$ export EDITOR=nano',
                '$ export PATH="$HOME/bin:$PATH"',
                '$ crontab -e',
                '# opens in nano, finds your personal bin/ directory',
            ], 'x' => 'EDITOR changes which editor every tool opens; extending PATH makes your ~/bin scripts callable by name. Both take effect for everything you launch from this shell on.'],
        ],
        'mistakes' => [
            ['m' => 'export in a script expecting the caller to see it', 'd' => 'A script runs in a child process — its exports die with it.', 'f' => 'Source the script (source config.sh) to run it in YOUR shell, or have it print commands for eval.'],
            ['m' => 'Quoting mishaps on assignment', 'd' => 'export MSG=hello world assigns only “hello” and then tries to export a variable named “world”.', 'f' => 'Always quote values: export MSG="hello world".'],
        ],
        'warnings' => ['Exported secrets (API keys, tokens) are visible in /proc/PID/environ to their owner — and to any child process. Prefer files with tight permissions or dedicated secret managers for sensitive material.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere.'],
        'related' => ['env', 'printenv', 'set', 'unset', 'source'],
        'tags' => ['environment', 'variables', 'export', 'inheritance'],
        'refs' => [
            ['t' => 'GNU Bash manual — Bourne Shell Builtins (export)', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'alias' => [
        'name' => 'alias',
        'cat' => 'shell',
        'sub' => 'aliases',
        'level' => 'beginner',
        'tagline' => 'Create command shortcuts',
        'overview' => [
            '<p><code>alias</code> defines a shortcut: <code>alias gs="git status"</code> makes <code>gs</code> run that exact string. Aliases expand before the command runs — a personal shorthand layer over the shell, traditionally defined in <code>~/.bashrc</code> so every terminal gets them.</p>',
            '<p>Two classic families: safety aliases (<code>alias cp="cp -i"</code> — prompt before overwrite) and ergonomics (<code>alias ..="cd .."</code>). Remember the trade-off: aliases are text substitution, not functions — for arguments and logic, write a function or script instead.</p>',
        ],
        'usage' => [
            '<p>Shorten commands you type dozens of times a day</p>',
            '<p>Add safety flags by default (interactive delete/copy)</p>',
            '<p>Adopt someone else\'s workflow shortcuts from a shared rc file</p>',
        ],
        'syntax' => "alias [NAME='COMMAND']",
        'params' => [
            ['f' => "NAME='COMMAND'", 'd' => 'Define an alias — quote the command to keep it one argument.', 'e' => "alias ll='ls -alF'"],
            ['f' => '(no args)', 'd' => 'List all defined aliases.', 'e' => 'alias'],
            ['f' => '-p', 'd' => 'List in reusable form (for scripts).', 'e' => 'alias -p | grep git'],
        ],
        'examples' => [
            ['t' => 'A practical starter set', 'c' => "alias ll='ls -alF' gs='git status' ..='cd ..' ports='ss -tulpn'", 'o' => [
                "$ alias ll='ls -alF' gs='git status' ..='cd ..' ports='ss -tulpn'",
                '$ ports | head -2',
                'Netid State  Recv-Q Send-Q Local Address:Port  Peer Address:Port Process',
                'tcp   LISTEN 0      511    0.0.0.0:22         0.0.0.0:*      users:(("sshd",pid=620))',
            ], 'x' => 'Four one-time investments: a rich listing, a two-letter git status, directory-up, and a port map — each saving keystrokes every single day. Add them to ~/.bashrc to make them permanent.'],
        ],
        'mistakes' => [
            ['m' => 'Aliases vanish in new terminals', 'd' => 'alias only affects the current shell session.', 'f' => 'Define them in ~/.bashrc (interactive) — that file is sourced by every new terminal.'],
            ['m' => 'Trying to add arguments to an alias', 'd' => 'alias mkcd="mkdir $1 && cd $1" does NOT work — $1 does not expand in aliases.', 'f' => 'Use a function: <code>mkcd() { mkdir -p "$1" && cd "$1"; }</code> — functions take arguments; aliases only prepend text.'],
            ['m' => 'alias hidden by a script of the same name', 'd' => 'Aliases work only in interactive shells — scripts never expand them.', 'f' => 'If a command needs to work everywhere, make it a real script in ~/bin, not an alias.'],
        ],
        'warnings' => ['Safety aliases give a false sense of security in scripts: a cron job calling rm does NOT have your rm -i alias. Never rely on aliases as your only guardrail.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical in bash/zsh (zsh aliases can also take arguments via =cmd).'],
        'related' => ['unalias', 'bash', 'history', 'type'],
        'tags' => ['alias', 'shortcuts', 'shell', 'productivity'],
        'refs' => [
            ['t' => 'GNU Bash manual — Aliases', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Aliases.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'unalias' => [
        'name' => 'unalias',
        'cat' => 'shell',
        'sub' => 'aliases',
        'level' => 'beginner',
        'tagline' => 'Remove an alias',
        'overview' => [
            '<p><code>unalias</code> removes a shortcut — the cleanup partner of <a href="' . lx_cmd_url('alias') . '">alias</a>. Its most important use is escaping a “helpful” alias that breaks something: when <code>rm</code> is aliased to <code>rm -i</code> and a script needs no prompts, or a shared rc file made <code>ls</code> something unexpected.</p>',
        ],
        'usage' => [
            '<p>Remove an alias that is in the way</p>',
            '<p>Clear all aliases for a clean test session</p>',
        ],
        'syntax' => 'unalias [-a] NAME...',
        'params' => [
            ['f' => 'NAME', 'd' => 'Remove that alias.', 'e' => 'unalias rm'],
            ['f' => '-a', 'd' => 'Remove ALL aliases in this session.', 'e' => 'unalias -a'],
        ],
        'examples' => [
            ['t' => 'Escaping an interactive guard', 'c' => 'alias rm 2>/dev/null; unalias rm && rm -rf build', 'o' => [
                '$ alias rm',
                'alias rm=\'rm -i\'',
                '$ unalias rm',
                '$ rm -rf build',
            ], 'x' => 'The system\'s rm -i safety alias was protecting interactive you — but blocking a deliberate bulk delete. unalias removed it for THIS shell (your .bashrc re-adds it next session), restoring raw rm semantics. Alternative without unalias: <code>command rm -rf build</code>.'],
        ],
        'mistakes' => [
            ['m' => 'unalias in a script', 'd' => 'Scripts do not load aliases in the first place — the unalias is pointless there.', 'f' => 'Aliases are interactive-only; scripts are unaffected from the start.'],
        ],
        'warnings' => ['unalias affects the current shell only — the defining .bashrc restores the alias in the next session. Edit the rc file for a permanent removal.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere.'],
        'related' => ['alias', 'type', 'command'],
        'tags' => ['alias', 'remove', 'shell'],
        'refs' => [
            ['t' => 'GNU Bash manual — Aliases', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Aliases.html'],
        ],
        'added' => '2026-10-12',
    ],

    'history' => [
        'name' => 'history',
        'cat' => 'shell',
        'sub' => 'history',
        'level' => 'beginner',
        'tagline' => 'Show and manage command history',
        'overview' => [
            '<p><code>history</code> lists the commands you have run, numbered. But the real power is the expansion layer around it: <code>!</code> repeats by number or prefix, <code>Ctrl+R</code> searches interactively, and <code>!!</code> is the famous “run it again — with sudo”.</p>',
            '<p>History persists across sessions in <code>~/.bash_history</code>, sized by HISTSIZE/HISTFILESIZE. Every terminal shares the file on write — the number ordering can differ between open shells.</p>',
        ],
        'usage' => [
            '<p>Recall long commands without retyping</p>',
            '<p>Search history interactively (Ctrl+R)</p>',
            '<p>Audit what was run on a system</p>',
            '<p>Re-run with modifications (!! and !prefix)</p>',
        ],
        'syntax' => 'history [OPTIONS]',
        'params' => [
            ['f' => '(no args)', 'd' => 'List history with numbers.', 'e' => 'history | tail'],
            ['f' => '-c', 'd' => 'Clear the in-memory history of this shell.', 'e' => 'history -c'],
            ['f' => 'N', 'd' => 'Show only the last N entries.', 'e' => 'history 10'],
            ['f' => '!N / !prefix / !!', 'd' => 'Expansion: run entry N, the last command starting with prefix, or the previous command.', 'e' => '!42 / !ssh / !!'],
            ['f' => 'Ctrl+R', 'd' => 'Interactive reverse search — type a fragment, hit Enter.', 'e' => '(press Ctrl+R)'],
        ],
        'examples' => [
            ['t' => 'The two expansions everyone should know', 'c' => 'apt install htop; sudo !!', 'o' => [
                '$ apt install htop',
                'E: Could not open lock file /var/lib/dpkg/lock-frontend - open (13: Permission denied)',
                '$ sudo !!',
                'sudo apt install htop',
                'Reading package lists... Done',
            ], 'x' => '!! expanded into the entire previous command line with sudo in front. It is the canonical fix for the forgotten-sudo moment — no retyping, no up-arrow editing.'],
            ['t' => 'Find that long command again', 'c' => 'history | grep rsync | tail -3', 'o' => [
                '$ history | grep rsync | tail -3',
                '  512  rsync -avz --delete --exclude=".git" /srv/www/ backup@nas:/srv/backups/www/',
                '  518  rsync -avn --exclude="node_modules" ~/dev/app deploy@prod:/opt/app/',
                '  523  history | grep rsync',
            ], 'x' => 'Grep the history for the fragment you remember, then re-run by number (<code>!518</code>) or recall with Ctrl+R and edit. Complex one-liners need to be typed exactly once.'],
        ],
        'mistakes' => [
            ['m' => 'history -c expecting full amnesia', 'd' => 'It clears the session memory only — ~/.bash_history still holds everything, and it may be re-written on exit.', 'f' => 'For a private command, prefix a space (if HISTCONTROL=ignorespace) or unset HISTFILE for the session.'],
            ['m' => 'Commands with secrets in history', 'd' => 'curl -H "Authorization: Bearer sk-..." stores the token in ~/.bash_history in plaintext.', 'f' => 'Read secrets from files or environment instead of typing them inline; audit old history and remove entries.'],
        ],
        'warnings' => ['History files are plaintext records of everything typed — including occasionally pasted secrets. Treat ~/.bash_history as sensitive when auditing or sharing a machine.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Bash builtin (zsh equivalent with different options — zsh numbers per-session).'],
        'related' => ['bash', 'alias', 'source'],
        'tags' => ['history', 'recall', 'shell', 'productivity'],
        'refs' => [
            ['t' => 'GNU Bash manual — Bash History Facilities', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bash-History-Facilities.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],
];
