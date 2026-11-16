<?php
/**
 * LINUXORA — Command docs: 13 Shell & Terminal (part 2).
 * source, eval, set, unset, env, printenv, type, which, command
 */

return [

    'source' => [
        'name' => 'source',
        'cat' => 'shell',
        'sub' => 'sourcing',
        'level' => 'beginner',
        'tagline' => 'Run a script in the current shell',
        'overview' => [
            '<p><code>source</code> (also spelled <code>.</code>) executes a script inside your CURRENT shell instead of a child process. That difference is everything: functions, aliases, variables and cd changes in the sourced file affect your session and stay after it finishes.</p>',
            '<p>It is how shell configuration works — <code>source ~/.bashrc</code> reloads your config without opening a new terminal, and virtual environments activate via <code>source venv/bin/activate</code> precisely because they must change YOUR shell\'s environment.</p>',
        ],
        'usage' => [
            '<p>Reload shell configuration after editing it</p>',
            '<p>Activate environments (Python venv, nvm, ROS…)</p>',
            '<p>Load shared function libraries into scripts</p>',
        ],
        'syntax' => 'source FILE [ARGS...]  (or:  . FILE)',
        'params' => [
            ['f' => 'FILE', 'd' => 'The script to execute in the current shell.', 'e' => 'source ~/.bashrc'],
            ['f' => '. FILE', 'd' => 'The POSIX synonym — a single dot and a space.', 'e' => '. ./env.sh'],
        ],
        'examples' => [
            ['t' => 'Reload without a new terminal', 'c' => 'source ~/.bashrc && alias | grep gs', 'o' => [
                '$ vim ~/.bashrc',
                '$ source ~/.bashrc',
                '$ alias | grep gs',
                "alias gs='git status'",
            ], 'x' => 'You added an alias to .bashrc; sourcing applied it to THIS shell instantly — no “open a new terminal” ritual. The classic edit-test loop for shell configuration.'],
            ['t' => 'Why venvs need source', 'c' => 'source ~/projects/api/.venv/bin/activate', 'o' => [
                '$ source ~/projects/api/.venv/bin/activate',
                '(.venv) $ which python',
                '/home/user/projects/api/.venv/bin/python',
                '(.venv) $ deactivate',
            ], 'x' => 'The activate script exported a new PATH and PS1 into your shell — impossible with plain execution, which would isolate the changes in a child that immediately exits. This is why activation is always “source”.'],
        ],
        'mistakes' => [
            ['m' => 'Running a config script instead of sourcing it', 'd' => 'bash config.sh applies changes to a child shell, which exits — your terminal is unchanged.', 'f' => 'Configuration that must affect YOU: source it. Compare with export, which cannot cross from a child either.'],
            ['m' => 'Sourcing untrusted scripts', 'd' => 'A sourced script runs with your shell\'s full power — it can redefine commands, exfiltrate variables, and persist changes.', 'f' => 'Source only files you have read; treat every source call as executing code (because it is).'],
        ],
        'warnings' => ['A sourced script can change your working directory, PATH and functions. After sourcing third-party files, verify your environment (echo $PATH, pwd) if anything feels off.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX (dot) / bash (source) — identical effect everywhere.'],
        'related' => ['export', 'bash', 'alias', 'env'],
        'tags' => ['source', 'dot', 'config', 'environment', 'venv'],
        'refs' => [
            ['t' => 'GNU Bash manual — source builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'eval' => [
        'name' => 'eval',
        'cat' => 'shell',
        'sub' => 'evaluation',
        'level' => 'intermediate',
        'tagline' => 'Construct and execute a command line from strings',
        'overview' => [
            '<p><code>eval</code> takes its arguments, joins them into one string, and runs the result as if you had typed it. It is shell metaprogramming: building commands at runtime — a variable that CONTAINS a command, a pipeline assembled from parts, arguments produced by another command.</p>',
            '<p>Powerful and dangerous in equal measure: eval does no quoting analysis for you, so eval-ing untrusted input is arbitrary code execution. Legitimate uses exist (dynamic pipelines, ssh multi-hop quoting), but most modern needs are better served by arrays, xargs, or functions.</p>',
        ],
        'usage' => [
            '<p>Run a command stored in a variable</p>',
            '<p>Assemble pipelines dynamically</p>',
            '<p>Understand (and usually avoid) eval in inherited scripts</p>',
        ],
        'syntax' => 'eval [ARG...]',
        'params' => [
            ['f' => '(no flags)', 'd' => 'Join arguments with spaces, parse and execute as a command line.', 'e' => 'eval "$cmd"'],
        ],
        'examples' => [
            ['t' => 'A command in a variable', 'c' => 'cmd="tar czf backup.tar.gz ~/docs"; echo "About to run: $cmd"; eval "$cmd"', 'o' => [
                '$ cmd="tar czf backup.tar.gz ~/docs"',
                '$ echo "About to run: $cmd"',
                'About to run: tar czf backup.tar.gz ~/docs',
                '$ eval "$cmd"',
            ], 'x' => 'echo showed the string; eval parsed and executed it — the ~ and quotes inside are processed at eval time, exactly as if typed. The echo-first habit is the safe way to use eval: always inspect before you execute.'],
        ],
        'mistakes' => [
            ['m' => 'eval with unquoted variables', 'd' => 'eval rm -rf $dir breaks catastrophically when dir is empty — the constructed line becomes bare “rm -rf”.', 'f' => 'Validate inputs first, quote rigorously (<code>eval "rm -rf \'$dir\'"</code>), and prefer arrays or direct calls with "$dir".'],
            ['m' => 'eval as the default tool', 'd' => 'Most “I need eval” problems have a cleaner solution: arrays for argument lists, functions for deferred logic, xargs for iteration.', 'f' => 'Reserve eval for genuinely dynamic command lines — and document why in the script.'],
        ],
        'warnings' => ['eval-ing untrusted input (user text, file contents, API responses) is command injection. If a script you maintain evals external data, that is a vulnerability to fix, not a feature.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere.'],
        'related' => ['bash', 'source', 'xargs', 'set'],
        'tags' => ['eval', 'dynamic', 'execute', 'metaprogramming', 'dangerous'],
        'refs' => [
            ['t' => 'GNU Bash manual — eval builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
            ['t' => 'Greg’s Wiki on eval security', 'u' => 'https://mywiki.wooledge.org/BashFAQ/048'],
        ],
        'added' => '2026-10-08',
    ],

    'set' => [
        'name' => 'set',
        'cat' => 'shell',
        'sub' => 'shell-vars',
        'level' => 'intermediate',
        'tagline' => 'Change shell options and view variables',
        'overview' => [
            '<p><code>set</code> has two faces. With no arguments it prints all shell variables. With options, it changes shell behavior — most famously the script-hardening triplet <code>set -euo pipefail</code>, which makes bash abort on errors, reject unset variables, and fail pipelines on any member\'s failure.</p>',
            '<p>It also manages shell modes: <code>set -x</code> traces execution, <code>set -f</code> disables globbing, <code>set -o vi</code> switches editing modes. Each -o option has a +o counterpart that turns it off — the sign convention is inverted from intuition: dash ON, plus OFF.</p>',
        ],
        'usage' => [
            '<p>Harden scripts (set -euo pipefail)</p>',
            '<p>Debug with execution traces (set -x)</p>',
            '<p>Inspect all shell variables</p>',
        ],
        'syntax' => 'set [OPTIONS] | set -o OPTION | set +o OPTION',
        'params' => [
            ['f' => '-e', 'd' => 'Exit immediately when any command fails.', 'e' => 'set -e'],
            ['f' => '-u', 'd' => 'Treat unset variables as errors — catches typos instantly.', 'e' => 'set -u'],
            ['f' => '-o pipefail', 'd' => 'A pipeline fails if ANY member fails (not just the last).', 'e' => 'set -o pipefail'],
            ['f' => '-x', 'd' => 'Print each command before running it (trace). +x turns it off.', 'e' => 'set -x'],
            ['f' => '-f', 'd' => 'Disable globbing — patterns reach commands literally.', 'e' => 'set -f'],
            ['f' => '(no args)', 'd' => 'Print all variables and functions.', 'e' => 'set | grep ^PATH'],
        ],
        'examples' => [
            ['t' => 'The hardening triplet, demonstrated', 'c' => 'bash -c \'set -euo pipefail; cd /nonexistent && echo never-printed; echo "unreachable"\'', 'o' => [
                '$ bash -c \'set -euo pipefail; cd /nonexistent && echo never; echo after\'',
                'bash: line 1: cd: /nonexistent: No such file or directory',
            ], 'x' => 'Without set -e, the script would cd-fail and then happily run everything after. With it, the first failure ended the program — the second echo never ran. One line turns silent corruption into a loud, early exit.'],
            ['t' => 'Tracing a problem area', 'c' => 'set -x; ./build.sh; set +x', 'o' => [
                '$ set -x',
                '$ ./build.sh',
                '+ ./build.sh',
                '+ make -j8',
                '+ echo Build complete',
                '$ set +x',
            ], 'x' => 'Wrapped in set -x / set +x, only the suspect section prints its commands — targeted debugging without editing the script. In scripts, enable per-function or per-block.'],
        ],
        'mistakes' => [
            ['m' => 'set -e expectations too strong', 'd' => 'Commands in if conditions, && || chains, and while loops are exempt — set -e does not fire there by design.', 'f' => 'Know the exemptions; add explicit checks for critical operations rather than relying on -e everywhere.'],
            ['m' => '+ meaning “enable”', 'd' => 'The convention is backwards from intuition: -x enables tracing, +x disables it.', 'f' => 'Mnemonic: the dash flags you SET at script start; plus is what you undo afterwards.'],
        ],
        'warnings' => ['set -u makes empty-variable expansions fatal — scripts that legitimately test optional variables must use ${VAR:-default} forms.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere; pipefail is bash/ksh/zsh (not POSIX sh).'],
        'related' => ['unset', 'export', 'bash', 'shopt'],
        'tags' => ['options', 'hardening', 'debugging', 'shell'],
        'refs' => [
            ['t' => 'GNU Bash manual — The Set Builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/The-Set-Builtin.html'],
        ],
        'popular' => true,
        'added' => '2026-09-10',
    ],

    'unset' => [
        'name' => 'unset',
        'cat' => 'shell',
        'sub' => 'shell-vars',
        'level' => 'beginner',
        'tagline' => 'Delete variables and functions',
        'overview' => [
            '<p><code>unset</code> removes a shell variable or function entirely — not empty, but gone. It is the cleanup half of assignment: clearing secrets from the environment after use, removing test variables, or deleting functions you defined earlier.</p>',
        ],
        'usage' => [
            '<p>Remove sensitive variables after use</p>',
            '<p>Clean up variables between script phases</p>',
            '<p>Undefine shell functions</p>',
        ],
        'syntax' => 'unset [-v] NAME... | unset -f FUNCTION...',
        'params' => [
            ['f' => 'NAME', 'd' => 'Unset the variable (default behavior).', 'e' => 'unset API_TOKEN'],
            ['f' => '-f NAME', 'd' => 'Unset a FUNCTION of that name.', 'e' => 'unset -f helper'],
            ['f' => '-v NAME', 'd' => 'Explicitly target variables.', 'e' => 'unset -v tmp'],
        ],
        'examples' => [
            ['t' => 'The secret hygiene pattern', 'c' => 'export API_TOKEN="sk-live-..."; ./upload.sh; unset API_TOKEN; echo "token=[$API_TOKEN]"', 'o' => [
                '$ export API_TOKEN="sk-live-..."',
                '$ ./upload.sh',
                'upload complete',
                '$ unset API_TOKEN',
                '$ echo "token=[$API_TOKEN]"',
                'token=[]',
            ], 'x' => 'The token existed only for the upload script\'s lifetime, then vanished from the environment — no lingering copy in /proc/environ of long-lived shells. Reading it from a file into the command scope beats exporting, but unset is the minimum cleanup.'],
        ],
        'mistakes' => [
            ['m' => 'unset on readonly variables', 'd' => 'The shell refuses: “readonly variable”.', 'f' => 'Some system variables are locked by design; script in a subshell if you truly need a clean name.'],
            ['m' => 'Expecting unset to affect parent shells', 'd' => 'A script unsetting a variable changes only itself — the caller keeps it.', 'f' => 'Same inheritance rule as export: children cannot modify parents.'],
        ],
        'warnings' => ['None beyond the inheritance rule — unset is safe and instant.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere.'],
        'related' => ['export', 'set', 'env'],
        'tags' => ['unset', 'variables', 'cleanup', 'functions'],
        'refs' => [
            ['t' => 'GNU Bash manual — unset builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
        ],
        'added' => '2026-10-08',
    ],

    'env' => [
        'name' => 'env',
        'cat' => 'shell',
        'sub' => 'environment',
        'level' => 'beginner',
        'tagline' => 'Run a command in a modified environment',
        'overview' => [
            '<p><code>env</code> shows the current environment — or runs a command with a CHANGED one. Its prefix form is everywhere: <code>env EDITOR=nano crontab -e</code> (one-off override), <code>env -i bash</code> (clean environment), and the <code>#!/usr/bin/env bash</code> shebang idiom (find bash wherever it lives on PATH).</p>',
        ],
        'usage' => [
            '<p>Inspect all environment variables</p>',
            '<p>Run one command with an overridden variable</p>',
            '<p>Test programs in a clean environment (-i)</p>',
        ],
        'syntax' => 'env [OPTIONS] [NAME=VALUE...] [COMMAND]',
        'params' => [
            ['f' => '(no args)', 'd' => 'Print the full environment, one NAME=VALUE per line.', 'e' => 'env | grep -i proxy'],
            ['f' => 'NAME=VALUE CMD', 'd' => 'Run CMD with that variable added/overridden for this run only.', 'e' => 'env LANG=C sort data.txt'],
            ['f' => '-i', 'd' => 'Empty environment: run with NOTHING inherited (plus what you pass).', 'e' => 'env -i HOME=/tmp bash'],
            ['f' => '-u NAME', 'd' => 'Remove one variable for the run.', 'e' => 'env -u SSH_TTY ssh host'],
        ],
        'examples' => [
            ['t' => 'The one-off override', 'c' => 'env LC_ALL=C sort months.txt | head -3', 'o' => [
                '$ printf "april\\nAugust\\nBeta\\nalpha\\n" > months.txt',
                '$ sort months.txt | head -2',
                'alpha',
                'August',
                '$ env LC_ALL=C sort months.txt | head -2',
                'August',
                'Beta',
            ], 'x' => 'Your locale sorts case-insensitively; forcing LC_ALL=C for THIS ONE sort switched to byte order (capitals first). No config change, no export — a surgical, single-command override.'],
            ['t' => 'The clean-room', 'c' => 'env -i /bin/bash --noprofile --norc -c \'echo PATH=$PATH; ls /usr/bin | wc -l\'', 'o' => [
                '$ env -i /bin/bash --noprofile --norc -c \'echo PATH=$PATH; ls /usr/bin | wc -l\'',
                'PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
                '1421',
            ], 'x' => 'Zero inherited variables — no HOME, no EDITOR, no proxies, no aliases. The definitive way to answer “does my program depend on my environment?” when reproducing bugs.'],
        ],
        'mistakes' => [
            ['m' => 'env VAR=x in a script, expecting it to persist', 'd' => 'The assignment applies only to the single command env runs.', 'f' => 'Persistent change: export VAR=x. One command only: env VAR=x cmd.'],
            ['m' => 'env -i breaking programs', 'd' => 'Most programs expect HOME and PATH — a totally empty environment surprises them.', 'f' => 'Pass essentials explicitly: env -i HOME="$HOME" PATH="$PATH" cmd.'],
        ],
        'warnings' => ['The environment contains secrets readable by child processes; env | less is also a secrets review — check before sharing terminal output or screenshots.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['printenv', 'export', 'set', 'sudo'],
        'tags' => ['environment', 'variables', 'override', 'clean'],
        'refs' => [
            ['t' => 'GNU coreutils manual — env invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/env-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'printenv' => [
        'name' => 'printenv',
        'cat' => 'shell',
        'sub' => 'environment',
        'level' => 'beginner',
        'tagline' => 'Print environment variable values',
        'overview' => [
            '<p><code>printenv</code> prints environment variables — all of them bare, or specific ones by name. It is the clean, script-friendly reader: <code>printenv HOME</code> prints exactly the value (no assignment syntax), and exits non-zero when the variable is missing, making it testable.</p>',
        ],
        'usage' => [
            '<p>Read one variable\'s value cleanly</p>',
            '<p>Test whether a variable exists</p>',
            '<p>List the environment (same as env)</p>',
        ],
        'syntax' => 'printenv [VARIABLE...]',
        'params' => [
            ['f' => 'VARIABLE', 'd' => 'Print only this variable\'s value.', 'e' => 'printenv HOME'],
            ['f' => '(no args)', 'd' => 'Print the entire environment.', 'e' => 'printenv | wc -l'],
        ],
        'examples' => [
            ['t' => 'The scriptable existence check', 'c' => 'if printenv API_KEY > /dev/null; then echo "configured"; else echo "missing API_KEY"; fi', 'o' => [
                '$ if printenv API_KEY > /dev/null; then echo "configured"; else echo "missing API_KEY"; fi',
                'missing API_KEY',
                '$ printenv HOME SHELL',
                '/home/ana',
                '/bin/bash',
            ], 'x' => 'printenv\'s exit code IS the existence test (0 = set). And unlike echo "$API_KEY" (which prints an empty line either way), multiple names print one value per line — parseable without extra processing.'],
        ],
        'mistakes' => [
            ['m' => 'printenv for shell variables', 'd' => 'It reads only EXPORTED (environment) variables — a plain FOO=1 is invisible to it.', 'f' => 'Shell variables: echo "$FOO". Environment: printenv FOO. The distinction printenv itself teaches.'],
        ],
        'warnings' => ['None — printenv is read-only and side-effect free.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['env', 'export', 'echo'],
        'tags' => ['environment', 'variables', 'read', 'test'],
        'refs' => [
            ['t' => 'GNU coreutils manual — printenv', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/printenv-invocation.html'],
        ],
        'added' => '2026-10-12',
    ],

    'type' => [
        'name' => 'type',
        'cat' => 'shell',
        'sub' => 'command-info',
        'level' => 'beginner',
        'tagline' => 'Identify how a command will be interpreted',
        'overview' => [
            '<p><code>type</code> answers “what IS this name, really?” — an alias, a shell function, a builtin, a file on PATH (and where), or a keyword? When the same word means several things, it shows the full resolution chain and reveals exactly what will run when you press Enter.</p>',
            '<p>It is the diagnostic for shadowing surprises: an alias silently overriding a program, a function masking a command, a binary earlier in PATH than the one you think you run.</p>',
        ],
        'usage' => [
            '<p>Find a command\'s real location on PATH</p>',
            '<p>Discover an alias or function hijacking a name</p>',
            '<p>Check whether something is a shell builtin</p>',
        ],
        'syntax' => 'type [OPTIONS] NAME...',
        'params' => [
            ['f' => '(no options)', 'd' => 'Show how each name resolves, with detail.', 'e' => 'type ls git'],
            ['f' => '-t', 'd' => 'Print only the type: alias, function, builtin, file, keyword.', 'e' => 'type -t ls'],
            ['f' => '-P NAME', 'd' => 'Force a PATH lookup: print the file that would run, ignoring builtins/aliases.', 'e' => 'type -P time'],
            ['f' => '-a', 'd' => 'Show ALL occurrences — every PATH match, not just the first.', 'e' => 'type -a python'],
        ],
        'examples' => [
            ['t' => 'The full resolution story', 'c' => 'type ll ls time', 'o' => [
                '$ type ll ls time',
                'll is aliased to `ls -alF\'',
                'ls is aliased to `ls --color=auto\'',
                'time is a shell keyword',
            ], 'x' => 'Three different answers: an alias from .bashrc, another alias (this is why ls output is colored), and a shell keyword — not /usr/bin/time. Now the “time -v doesn\'t work” mystery explains itself: the keyword ignores flags.'],
            ['t' => 'Which python will run?', 'c' => 'type -a python3', 'o' => [
                '$ type -a python3',
                'python3 is /usr/bin/python3',
                'python3 is /home/ana/.local/bin/python3',
            ], 'x' => 'Two matches on PATH — /usr/bin first, the user-local one second. The -a listing exposes every candidate; PATH order decides the winner. The beginning of every “wrong Python version” investigation.'],
        ],
        'mistakes' => [
            ['m' => 'Using which by reflex', 'd' => 'which only finds PATH binaries — it reports nothing about aliases, functions and builtins, and can even mislead about those.', 'f' => 'type is the shell\'s own answer and covers every case. which remains fine for scripting PATH lookups of real binaries.'],
        ],
        'warnings' => ['Resolution differs per shell (a zsh function is invisible to bash). Run type INSIDE the shell whose behavior you are investigating.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere (bash, zsh).'],
        'related' => ['which', 'command', 'alias', 'whereis'],
        'tags' => ['identify', 'alias', 'builtin', 'resolution', 'path'],
        'refs' => [
            ['t' => 'GNU Bash manual — type builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bash-Builtins.html'],
        ],
        'popular' => true,
        'added' => '2026-09-10',
    ],

    'which' => [
        'name' => 'which',
        'cat' => 'shell',
        'sub' => 'command-info',
        'level' => 'beginner',
        'tagline' => 'Locate a command’s executable on PATH',
        'overview' => [
            '<p><code>which</code> prints the full path of the executable that runs when you type a name — the answer to “which version am I actually executing?”. It searches the PATH directories in order and reports the first match.</p>',
            '<p>Important boundary: which knows only FILES. Aliases and shell functions are invisible to it — for the complete picture, use <a href="' . lx_cmd_url('type') . '">type</a>.</p>',
        ],
        'usage' => [
            '<p>Find which binary a command name resolves to</p>',
            '<p>Detect PATH-ordering problems (wrong version runs)</p>',
            '<p>Verify a tool is installed at all</p>',
        ],
        'syntax' => 'which NAME...',
        'params' => [
            ['f' => '-a', 'd' => 'List ALL matches on PATH, not just the first.', 'e' => 'which -a docker'],
        ],
        'examples' => [
            ['t' => 'Wrong version running?', 'c' => 'which node && which -a node', 'o' => [
                '$ which node',
                '/usr/local/bin/node',
                '$ which -a node',
                '/usr/local/bin/node',
                '/usr/bin/node',
            ], 'x' => 'Two installations exist; /usr/local/bin comes first in PATH, so THAT one runs — regardless of what your package manager last installed. The -a listing shows the loser; version check with /usr/bin/node -v confirms the difference.'],
        ],
        'mistakes' => [
            ['m' => 'which for aliases and functions', 'd' => 'which returns nothing (or the wrong file) for ll, gs, mkcd — they live in the shell, not on disk.', 'f' => 'Use type: it sees the whole resolution order.'],
            ['m' => 'Trusting which in scripts for builtins', 'd' => 'which cd fails — cd is a builtin, always available, never on PATH.', 'f' => 'command -v is the POSIX-correct test: works for builtins AND files.'],
        ],
        'warnings' => ['which output depends entirely on YOUR PATH — the same name can resolve differently for root, other users, and cron jobs. Always check in the same context that experiences the problem.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Preinstalled everywhere (debianutils/which package); POSIX prefers command -v.'],
        'related' => ['type', 'command', 'whereis', 'env'],
        'tags' => ['path', 'locate', 'executable', 'version'],
        'refs' => [
            ['t' => 'GNU which — man page', 'u' => 'https://man7.org/linux/man-pages/man1/which.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'command' => [
        'name' => 'command',
        'cat' => 'shell',
        'sub' => 'command-info',
        'level' => 'intermediate',
        'tagline' => 'Bypass aliases and functions, or test command availability',
        'overview' => [
            '<p><code>command</code> runs a name as a raw command, skipping shell functions and aliases — the escape hatch when a shortcut interferes. And <code>command -v NAME</code> is the POSIX-correct availability test: it prints the location of anything runnable (builtin, file, function) or returns failure.</p>',
        ],
        'usage' => [
            '<p>Run the real binary behind an alias</p>',
            '<p>Test whether a command exists (portable -v)</p>',
            '<p>Bypass a function override inside scripts</p>',
        ],
        'syntax' => 'command [-v|-V] NAME [ARGS...]',
        'params' => [
            ['f' => '-v NAME', 'd' => 'Print the path/handler NAME resolves to; exit 1 if absent — the portable “is it installed?” test.', 'e' => 'command -v docker'],
            ['f' => 'NAME ARGS', 'd' => 'Execute NAME directly, ignoring functions and aliases.', 'e' => 'command rm -rf build'],
        ],
        'examples' => [
            ['t' => 'The alias escape hatch', 'c' => 'alias ls="ls -i"; ls | head -2; command ls | head -2', 'o' => [
                '$ alias ls="ls -i"',
                '$ ls | head -2',
                '912446 app.log',
                '912447 notes.md',
                '$ command ls | head -2',
                'app.log',
                'notes.md',
            ], 'x' => 'A mischievous alias added inode numbers; command ls ran the actual binary, unaffected. This is the standard fix inside scripts (where aliases should not exist but functions might shadow).'],
            ['t' => 'The portable existence test', 'c' => 'for tool in docker podman nerdctl; do command -v $tool > /dev/null && echo "$tool: found"; done', 'o' => [
                '$ for tool in docker podman nerdctl; do command -v $tool > /dev/null && echo "$tool: found"; done',
                'docker: found',
                'nerdctl: found',
            ], 'x' => 'command -v sees everything runnable — files, builtins, functions — and its exit code does the asking. The POSIX-portable pattern for capability detection in install scripts (works in dash, busybox, zsh…).'],
        ],
        'mistakes' => [
            ['m' => 'command to bypass PATH', 'd' => 'command still uses PATH lookup — it only skips functions/aliases.', 'f' => 'To run a specific file regardless of PATH, call it with a path: /usr/bin/time, ./script.sh.'],
        ],
        'warnings' => ['None — command is a safe, read-only router for name resolution.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere.'],
        'related' => ['type', 'which', 'alias', 'builtin'],
        'tags' => ['bypass', 'alias', 'builtin', 'availability', 'posix'],
        'refs' => [
            ['t' => 'GNU Bash manual — command builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
        ],
        'added' => '2026-10-08',
    ],
];
