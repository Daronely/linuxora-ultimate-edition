<?php
/**
 * LINUXORA — Command docs: 02 File Reading & Text Processing (part 2).
 * sort, uniq, wc, tr, tee, paste, join, xargs, strings, nl
 */

return [

    'sort' => [
        'name' => 'sort',
        'cat' => 'text',
        'sub' => 'sorting',
        'level' => 'beginner',
        'tagline' => 'Sort lines of text',
        'overview' => [
            '<p><code>sort</code> orders lines: alphabetically by default, numerically with <code>-n</code>, by human-readable sizes with <code>-h</code>, in reverse with <code>-r</code>, and by a chosen column with <code>-k</code>. Two options matter most in pipelines: <code>-u</code> (unique) and the combination with <a href="' . lx_cmd_url('uniq') . '">uniq</a>, which requires sorted input.</p>',
            '<p>The classic gotcha is locale: “Apple” vs “apple” order differs between locales, and case-insensitive sorting needs <code>-f</code>. For scripts, <code>LC_ALL=C sort</code> gives fast, byte-order sorting.</p>',
        ],
        'usage' => [
            '<p>Alphabetize word lists, names or file listings</p>',
            '<p>Sort numerically or by size (du output, CSV columns)</p>',
            '<p>Rank data (largest first) for top-N reports</p>',
            '<p>Prepare input for uniq counting</p>',
        ],
        'syntax' => 'sort [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-n, --numeric-sort', 'd' => 'Compare as numbers — without it, 9 sorts after 10 because “9” > “1” as text.', 'e' => 'du -sh * | sort -n'],
            ['f' => '-h, --human-numeric', 'd' => 'Understand K/M/G suffixes (du -h output).', 'e' => 'du -sh * | sort -h'],
            ['f' => '-r, --reverse', 'd' => 'Reverse the order — largest first for rankings.', 'e' => 'sort -rn sizes.txt'],
            ['f' => '-k N[,M]', 'd' => 'Sort by field N (to M); with -t for the separator. -k3,3 = only field 3.', 'e' => 'sort -t, -k3,3n data.csv'],
            ['f' => '-t SEP', 'd' => 'Field separator (single character).', 'e' => 'sort -t: -k3n /etc/passwd'],
            ['f' => '-u, --unique', 'd' => 'Discard duplicate lines after sorting.', 'e' => 'sort -u names.txt'],
            ['f' => '-f, --ignore-case', 'd' => 'Fold case when comparing.', 'e' => 'sort -f words.txt'],
            ['f' => '-R, --random-sort', 'd' => 'Shuffle lines randomly.', 'e' => 'sort -R playlist.m3u'],
            ['f' => '-V, --version-sort', 'd' => 'Natural order for version numbers: v2.10 after v2.9.', 'e' => 'ls -v */VERSION'],
        ],
        'examples' => [
            ['t' => 'Find the biggest directories', 'c' => 'du -sh ~/* | sort -rh | head -5', 'o' => [
                '$ du -sh ~/* | sort -rh | head -5',
                '21G  /home/user/VMs',
                '12G  /home/user/Downloads',
                '6.4G /home/user/.cache',
                '3.1G /home/user/projects',
                '412M /home/user/Documents',
            ], 'x' => '-h understands the K/M/G suffixes, -r reverses to largest first, head takes five. The standard “where is my disk going” pipeline.'],
            ['t' => 'Sort a CSV by its third column, numerically', 'c' => 'sort -t, -k3,3nr sales.csv | head -4', 'o' => [
                '$ sort -t, -k3,3nr sales.csv | head -4',
                '2026-11-04,EMEA,widget,2140',
                '2026-11-01,EMEA,widget,1200',
                '2026-11-03,APAC,gadget,1560',
                '2026-11-02,EMEA,widget,990',
            ], 'x' => 'Fields split on commas; -k3,3 sorts by field 3 only (not “from field 3 to end”), with n = numeric and r = descending. The output shows the top sales rows ranked by amount.'],
            ['t' => 'Unique a list in one step', 'c' => 'sort -u /usr/share/dict/words | head -3', 'o' => [
                '$ printf "bash\\nbash\\nzsh\\nash\\nbash\\n" | sort -u',
                'ash',
                'bash',
                'zsh',
            ], 'x' => 'Sorting and deduplicating in one command — equivalent to sort | uniq, and one process cheaper.'],
        ],
        'mistakes' => [
            ['m' => 'Sorting numbers as text', 'd' => 'Plain sort orders 1, 10, 2 — lexicographically correct, numerically wrong.', 'f' => 'Add <code>-n</code> for numeric data and <code>-h</code> for sizes with units.'],
            ['m' => 'Wrong column spec', 'd' => '-k3 (without the second number) means “from field 3 to end of line”, which ties break oddly.', 'f' => 'Write the full range <code>-k3,3</code> to sort by exactly field 3.'],
        ],
        'warnings' => ['Locale affects collation order — set <code>LC_ALL=C</code> for deterministic, byte-order sorting in scripts that compare output across systems.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['uniq', 'head', 'du', 'awk', 'shuf'],
        'tags' => ['sort', 'order', 'rank', 'numeric'],
        'refs' => [
            ['t' => 'GNU coreutils manual — sort invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/sort-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'uniq' => [
        'name' => 'uniq',
        'cat' => 'text',
        'sub' => 'sorting',
        'level' => 'beginner',
        'tagline' => 'Report or filter repeated adjacent lines',
        'overview' => [
            '<p><code>uniq</code> works on <strong>adjacent</strong> duplicate lines: it collapses runs of identical lines into one, counts them with <code>-c</code>, or shows only the repeats with <code>-d</code>. Because it only looks at neighbors, its input must be sorted first — the <code>sort | uniq -c | sort -rn</code> pipeline is one of the most-used idioms in all of Linux.</p>',
            '<p>Options <code>-i</code> (ignore case) and <code>-f N</code> (skip N leading fields when comparing) adapt the comparison to messy data.</p>',
        ],
        'usage' => [
            '<p>Count how often each line occurs (with sort)</p>',
            '<p>Deduplicate a sorted list</p>',
            '<p>Show only lines that appear more than once</p>',
            '<p>Compare lines ignoring the first N fields</p>',
        ],
        'syntax' => 'uniq [OPTIONS] [INPUT [OUTPUT]]',
        'params' => [
            ['f' => '-c, --count', 'd' => 'Prefix each line with its occurrence count.', 'e' => 'sort log | uniq -c'],
            ['f' => '-d, --repeated', 'd' => 'Print only lines that occur more than once.', 'e' => 'sort names | uniq -d'],
            ['f' => '-u, --unique', 'd' => 'Print only lines that occur exactly once.', 'e' => 'sort names | uniq -u'],
            ['f' => '-i, --ignore-case', 'd' => 'Case-insensitive comparison.', 'e' => 'sort -f f | uniq -i'],
            ['f' => '-f N, --skip-fields=N', 'd' => 'Ignore the first N fields when comparing lines.', 'e' => 'uniq -f2 data'],
            ['f' => '-w N', 'd' => 'Compare only the first N characters.', 'e' => 'uniq -w8 list'],
        ],
        'examples' => [
            ['t' => 'The counting pipeline', 'c' => "awk '{print $1}' access.log | sort | uniq -c | sort -rn | head -4", 'o' => [
                '$ awk \'{print $1}\' access.log | sort | uniq -c | sort -rn | head -4',
                '   4821 203.0.113.47',
                '    903 198.51.100.23',
                '    512 192.0.2.88',
                '    317 10.0.0.9',
            ], 'x' => 'Four stages: extract IPs, sort (making duplicates adjacent), count runs, rank by count. Swap field 1 for any column and the same skeleton answers a hundred different questions.'],
            ['t' => 'Which names repeat?', 'c' => 'sort emails.txt | uniq -d', 'o' => [
                '$ sort emails.txt | uniq -d',
                'ana@example.com',
                'bob@example.com',
            ], 'x' => 'Only lines with duplicates survive -d. Forgetting the sort is the classic error — then duplicates that are not neighbors slip through silently.'],
        ],
        'mistakes' => [
            ['m' => 'uniq on unsorted input', 'd' => '“a b a” collapses nothing — the two a\'s are not adjacent.', 'f' => 'Always sort first: <code>sort x | uniq</code>, or use <code>sort -u</code> which does both.'],
            ['m' => 'uniq -c | sort (without -n)', 'd' => 'The counts are numbers — sorting them as text puts 9 above 4821.', 'f' => 'Finish with <code>sort -rn</code>.'],
        ],
        'warnings' => ['uniq compares <em>whole lines</em> by default — a trailing space makes otherwise identical lines different. Use -w or field-skipping options for tolerant comparison.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['sort', 'awk', 'grep', 'comm'],
        'tags' => ['unique', 'duplicates', 'count', 'dedupe'],
        'refs' => [
            ['t' => 'GNU coreutils manual — uniq invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/uniq-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'wc' => [
        'name' => 'wc',
        'cat' => 'text',
        'sub' => 'counting',
        'level' => 'beginner',
        'tagline' => 'Count lines, words, characters and bytes',
        'overview' => [
            '<p><code>wc</code> (word count) counts things in its input: lines with <code>-l</code>, words with <code>-w</code>, bytes with <code>-c</code> and characters with <code>-m</code> (different once UTF-8 enters the picture). With no options it prints all three counts plus the file name.</p>',
            '<p>Its niche is the last stage of pipelines — “how many matched?” is answered by appending <code>| wc -l</code>. Note the counting is of newline characters for -l, so input without a trailing newline undercounts by one.</p>',
        ],
        'usage' => [
            '<p>Count lines in a file (code size, log length)</p>',
            '<p>Count matches at the end of a pipeline</p>',
            '<p>Count words or characters in text</p>',
            '<p>Count files via find or ls | wc -l</p>',
        ],
        'syntax' => 'wc [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-l, --lines', 'd' => 'Count newline characters.', 'e' => 'grep -c ERROR app.log'],
            ['f' => '-w, --words', 'd' => 'Count whitespace-separated words.', 'e' => 'wc -w essay.md'],
            ['f' => '-c, --bytes', 'd' => 'Count bytes (fixed size on disk).', 'e' => 'wc -c image.png'],
            ['f' => '-m, --chars', 'd' => 'Count characters — differs from bytes for multi-byte UTF-8 text.', 'e' => 'wc -m names.txt'],
        ],
        'examples' => [
            ['t' => 'Count matches in a pipeline', 'c' => 'grep -c "Failed password" /var/log/auth.log; ps aux | wc -l', 'o' => [
                '$ grep -c "Failed password" /var/log/auth.log',
                '1603',
                '$ ps aux | wc -l',
                '188',
            ], 'x' => 'Two everyday forms: grep -c counts matching lines directly; ps | wc -l counts whatever a pipeline emits (here: 187 processes plus the header line).'],
            ['t' => 'File statistics at a glance', 'c' => 'wc report.md', 'o' => [
                '$ wc report.md',
                ' 214  1583 11206 report.md',
            ], 'x' => '214 lines, 1,583 words, 11,206 bytes — the standard “how big is this document” answer.'],
        ],
        'mistakes' => [
            ['m' => 'Trusting -l without a trailing newline', 'd' => 'The last line of a file with no final newline is not counted.', 'f' => 'For exact counts use <code>grep -c .</code> or <code>awk \'END{print NR}\'</code>, which counts the final unterminated line too.'],
        ],
        'warnings' => ['-c counts bytes, not characters: multi-byte UTF-8 text inflates the number. Use -m when the distinction matters.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['grep', 'sort', 'find', 'ls'],
        'tags' => ['count', 'lines', 'words', 'statistics'],
        'refs' => [
            ['t' => 'GNU coreutils manual — wc invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/wc-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'tr' => [
        'name' => 'tr',
        'cat' => 'text',
        'sub' => 'text-streams',
        'level' => 'beginner',
        'tagline' => 'Translate or delete characters',
        'overview' => [
            '<p><code>tr</code> performs character-level surgery: <code>tr a-z A-Z</code> uppercases, <code>tr -d \'\\r\'</code> deletes, <code>tr -s \' \'</code> squeezes repeats. It reads stdin only — no file arguments — and writes stdout, making it purely a pipeline citizen.</p>',
            '<p>Character classes (<code>[:digit:]</code>, <code>[:space:]</code>, <code>[:punct:]</code>) save typing, and the <code>-c</code> complement option (\"everything except these\") powers simple filters like “delete all non-digits”.</p>',
        ],
        'usage' => [
            '<p>Change case (upper/lower)</p>',
            '<p>Strip Windows carriage returns from files</p>',
            '<p>Squeeze repeated characters (whitespace runs, dashes)</p>',
            '<p>Delete or keep only a character class</p>',
        ],
        'syntax' => "tr [OPTIONS] SET1 [SET2]",
        'params' => [
            ['f' => '-d', 'd' => 'Delete characters in SET1 instead of translating.', 'e' => "tr -d '\\r' < win.txt"],
            ['f' => '-s, --squeeze-repeats', 'd' => 'Compress runs of repeated characters (from SET1) to a single character.', 'e' => "tr -s ' ' < messy.txt"],
            ['f' => '-c, --complement', 'd' => 'Use the complement of SET1 — “everything except these”.', 'e' => "tr -cd '[:digit:]' < ids"],
            ['f' => '[:class:]', 'd' => 'Named classes: [:alpha:] [:digit:] [:space:] [:punct:] [:alnum:].', 'e' => "tr '[:lower:]' '[:upper:]'"],
        ],
        'examples' => [
            ['t' => 'Fix Windows line endings', 'c' => "tr -d '\\r' < windows.txt > unix.txt", 'o' => [
                '$ file windows.txt unix.txt',
                'windows.txt: ASCII text, with CRLF line terminators',
                'unix.txt:   ASCII text',
            ], 'x' => 'CRLF = LF plus a carriage return; deleting every \\r converts the file. Note the redirection — tr has no file arguments by design.'],
            ['t' => 'Uppercase and squeeze', 'c' => "echo 'make   this   loud' | tr '[:lower:]' '[:upper:]' | tr -s ' '", 'o' => [
                '$ echo \'make   this   loud\' | tr \'[:lower:]\' \'[:upper:]\' | tr -s \' \'',
                'MAKE THIS LOUD',
            ], 'x' => 'Two tr stages: case translation using character classes, then collapsing the triple spaces to single ones. Chaining trs is idiomatic.'],
            ['t' => 'Keep only the digits', 'c' => "echo 'Order #4821 placed' | tr -cd '[:digit:]'", 'o' => [
                '$ echo \'Order #4821 placed\' | tr -cd \'[:digit:]\'',
                '4821',
            ], 'x' => 'With -c, the set becomes “everything except digits”, and -d deletes it — a one-stage extraction of the numeric part of any text.'],
        ],
        'mistakes' => [
            ['m' => 'tr file.txt', 'd' => '“extra operand” — tr reads stdin only.', 'f' => 'Use redirection: <code>tr … &lt; file.txt</code>.'],
            ['m' => 'Expecting tr to do words or regex', 'd' => 'tr maps single characters only — no patterns, no strings longer than one character.', 'f' => 'For words use sed or awk; tr is strictly per-character.'],
        ],
        'warnings' => ['SET1 and SET2 are matched character-by-character in parallel — mismatched lengths truncate to the shorter set (except with -d). A classic silent surprise.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['sed', 'cut', 'awk', 'iconv'],
        'tags' => ['translate', 'characters', 'case', 'delete', 'squeeze'],
        'refs' => [
            ['t' => 'GNU coreutils manual — tr invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/tr-invocation.html'],
        ],
        'added' => '2026-09-06',
    ],

    'tee' => [
        'name' => 'tee',
        'cat' => 'text',
        'sub' => 'text-streams',
        'level' => 'beginner',
        'tagline' => 'Split output: display it and save it to a file',
        'overview' => [
            '<p><code>tee</code> is a T-junction for pipelines: it copies its stdin to the screen <em>and</em> to one or more files, letting the data continue downstream. The result: you watch a long command\'s output live while capturing a complete transcript for later.</p>',
            '<p>With <code>-a</code> it appends instead of overwriting; with <code>-p</code> it survives broken pipes. The privilege trick everyone needs once: <code>sudo tee file</code> writes to root-owned files from a pipeline, because the redirection happens in your shell, not sudo.</p>',
        ],
        'usage' => [
            '<p>Watch output live while logging it to a file</p>',
            '<p>Write to root-owned files via sudo (echo … | sudo tee …)</p>',
            '<p>Fan output out to multiple files</p>',
            '<p>Insert a logging tap mid-pipeline</p>',
        ],
        'syntax' => 'tee [OPTIONS] FILE...',
        'params' => [
            ['f' => '-a, --append', 'd' => 'Append to the files instead of truncating them.', 'e' => 'cmd | tee -a run.log'],
            ['f' => '-p', 'd' => 'Diagnose (rather than die on) write errors downstream — the SIGPIPE guard.', 'e' => 'yes | tee -p | head -1'],
        ],
        'examples' => [
            ['t' => 'Watch and record a build', 'c' => 'make 2>&1 | tee build.log | tail -2', 'o' => [
                '$ make 2>&1 | tee build.log | tail -2',
                'gcc -o app main.o parser.o',
                'Build complete.',
                '$ grep -c warning build.log',
                '3',
            ], 'x' => 'Everything (stdout and stderr merged) flowed through tee into build.log while tail showed the last lines live. Afterwards the log answers questions the scrollback has already lost.'],
            ['t' => 'The sudo tee idiom', 'c' => 'echo "net.ipv4.ip_forward=1" | sudo tee -a /etc/sysctl.conf', 'o' => [
                '$ echo "net.ipv4.ip_forward=1" | sudo tee -a /etc/sysctl.conf',
                'net.ipv4.ip_forward=1',
            ], 'x' => '<code>echo … | sudo tee -a file</code> works where <code>sudo echo … &gt; file</code> fails: the redirect is executed by YOUR shell before sudo ever runs, so plain redirection cannot gain root. tee runs as root and opens the file itself.'],
        ],
        'mistakes' => [
            ['m' => 'sudo cmd > root-file', 'd' => 'Permission denied — the redirection is performed by your unprivileged shell.', 'f' => 'Use <code>cmd | sudo tee root-file</code> (add -a to append).'],
            ['m' => 'tee without -a in scripts', 'd' => 'Every run truncates the log — earlier evidence vanishes.', 'f' => 'Use <code>tee -a logfile</code> for anything that accumulates history.'],
        ],
        'warnings' => ['tee writes to every named file even if a later one fails — check exit codes in scripts that tee to several destinations.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['cat', 'script', 'xargs', 'sudo'],
        'tags' => ['pipe', 'log', 'duplicate', 'output', 'sudo'],
        'refs' => [
            ['t' => 'GNU coreutils manual — tee invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/tee-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-06',
    ],

    'paste' => [
        'name' => 'paste',
        'cat' => 'text',
        'sub' => 'text-streams',
        'level' => 'intermediate',
        'tagline' => 'Merge lines of files side by side',
        'overview' => [
            '<p><code>paste</code> joins files horizontally: line 1 of each file becomes one tab-separated line, line 2 likewise, and so on. Where <code>cat</code> stacks files vertically, paste glues them column-wise — the instant spreadsheet-merge for plain text.</p>',
            '<p>Its secret weapon is <code>-d</code> with a list including a newline: <code>paste -d \'\\n\' - -</code> pairs consecutive lines of stdin, and <code>- - -</code> groups triples. That turns column-to-row reshaping into a one-liner.</p>',
        ],
        'usage' => [
            '<p>Combine columns from separate files into one table</p>',
            '<p>Pair lines (question/answer lists, before/after)</p>',
            '<p>Reshape single-column data into rows</p>',
        ],
        'syntax' => 'paste [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-d LIST', 'd' => 'Delimiters to use, one per join point, cycled; supports \\t and \\n.', 'e' => "paste -d, - - file"],
            ['f' => '-s, --serial', 'd' => 'Paste one file at a time (all its lines into one row) instead of line-by-line.', 'e' => 'paste -s -d" " words.txt'],
        ],
        'examples' => [
            ['t' => 'Build a table from columns', 'c' => 'paste -d, names.txt scores.txt', 'o' => [
                '$ paste -d, names.txt scores.txt',
                'ana,94',
                'bob,87',
                'lin,99',
            ], 'x' => 'Two single-column files became one CSV, row by row. The default delimiter is a tab; -d, produces comma-joined output ready for any spreadsheet.'],
            ['t' => 'Pair consecutive lines', 'c' => "printf 'q1\\nanswer1\\nq2\\nanswer2\\n' | paste -d'\\t' - -", 'o' => [
                '$ printf \'q1\\nanswer1\\nq2\\nanswer2\\n\' | paste -d\'\\t\' - -',
                'q1  answer1',
                'q2  answer2',
            ], 'x' => 'Each “-” consumes one line of stdin, so “- -” takes them two at a time and joins each pair — turning a flat list into question/answer rows without any scripting.'],
        ],
        'mistakes' => [
            ['m' => 'Different line counts', 'd' => 'When files run out of lines, paste pads with empty fields — silently shorter columns.', 'f' => 'Check line counts first (<code>wc -l</code>) when alignment matters.'],
        ],
        'warnings' => ['The default delimiter is TAB — a paste result “looks wrong” in some contexts simply because the tabs are invisible. cat -A reveals them.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['join', 'cut', 'column', 'awk'],
        'tags' => ['merge', 'columns', 'join', 'reshape'],
        'refs' => [
            ['t' => 'GNU coreutils manual — paste invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/paste-invocation.html'],
        ],
        'added' => '2026-10-08',
    ],

    'join' => [
        'name' => 'join',
        'cat' => 'text',
        'sub' => 'text-streams',
        'level' => 'intermediate',
        'tagline' => 'Relational join of two sorted files on a key field',
        'overview' => [
            '<p><code>join</code> is paste\'s smarter sibling: it merges two files line-by-line only where a <strong>key field matches</strong> — the relational-database JOIN for plain text. Both inputs must be sorted on the join key (that is the recurring gotcha), and by default the key is field 1 of each file.</p>',
            '<p>With <code>-a</code> and <code>-v</code> you can emulate LEFT/RIGHT outer joins and anti-joins; with <code>-o</code> you choose the output columns. For data that fits in files, join often replaces loading a database.</p>',
        ],
        'usage' => [
            '<p>Combine two CSVs sharing a key column</p>',
            '<p>Attach metadata (names, prices) to ID lists</p>',
            '<p>Find rows present in one file but missing in another (anti-join)</p>',
        ],
        'syntax' => 'join [OPTIONS] FILE1 FILE2',
        'params' => [
            ['f' => '-1 N / -2 N', 'd' => 'Join key is field N of file 1 / file 2.', 'e' => 'join -1 2 -2 1 a b'],
            ['f' => '-t SEP', 'd' => 'Field separator for both input and output.', 'e' => 'join -t, users.csv orders.csv'],
            ['f' => '-a FILENUM', 'd' => 'Also print unpairable lines from that file — the outer join.', 'e' => 'join -a 1 -t, a b'],
            ['f' => '-v FILENUM', 'd' => 'Print ONLY unpairable lines from that file — the anti-join.', 'e' => 'join -v 1 -t, a b'],
            ['f' => '-o FORMAT', 'd' => 'Select output fields, e.g. "1.1,2.2" = field 1 of file 1, field 2 of file 2.', 'e' => 'join -o 1.1,2.3 a b'],
            ['f' => '-i', 'd' => 'Ignore case when comparing keys.', 'e' => 'join -i a b'],
        ],
        'examples' => [
            ['t' => 'Attach emails to user IDs', 'c' => 'join -t, <(sort -t, -k1,1 orders.csv) <(sort -t, -k1,1 emails.csv)', 'o' => [
                '$ join -t, <(sort -t, -k1,1 orders.csv) <(sort -t, -k1,1 emails.csv)',
                '1001,widget,ana@example.com',
                '1002,gadget,bob@example.com',
            ], 'x' => 'Both files sorted on field 1 (a hard requirement — hence the process-substitution sorts), then joined on that key: order rows enriched with each customer\'s email.'],
            ['t' => 'Which IDs have no match? (anti-join)', 'c' => 'join -v 1 -t, <(sort -t, -k1,1 new.csv) <(sort -t, -k1,1 known.csv)', 'o' => [
                '$ join -v 1 -t, <(sort -t, -k1,1 new.csv) <(sort -t, -k1,1 known.csv)',
                '1017,gadget',
            ], 'x' => '-v 1 emits only file-1 rows whose key never appeared in file 2 — the exact set of “new IDs to investigate”, without a database in sight.'],
        ],
        'mistakes' => [
            ['m' => 'Joining unsorted files', 'd' => 'join silently produces partial or empty output when keys are out of order — no error is printed.', 'f' => 'Sort both inputs on the key field first, or use <code>--nocheck-order</code> knowingly.'],
            ['m' => 'Quoted CSV keys with commas', 'd' => 'join has no quoting awareness; embedded commas corrupt the field split.', 'f' => 'Use clean TSV/CSV without quoted delimiters, or pre-process with a CSV-aware tool.'],
        ],
        'warnings' => ['The sorting requirement is by collation — for predictable joins across systems pipe inputs through <code>LC_ALL=C sort</code>.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['paste', 'sort', 'cut', 'awk'],
        'tags' => ['join', 'merge', 'key', 'relational', 'csv'],
        'refs' => [
            ['t' => 'GNU coreutils manual — join invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/join-invocation.html'],
        ],
        'added' => '2026-10-08',
    ],

    'xargs' => [
        'name' => 'xargs',
        'cat' => 'text',
        'sub' => 'text-streams',
        'level' => 'intermediate',
        'tagline' => 'Build and run commands from standard input',
        'overview' => [
            '<p><code>xargs</code> converts a stream of lines into <em>arguments</em> for a command: <code>find … | xargs grep foo</code> runs grep with the found file names as arguments. It is the bridge between the stdin-world (pipes) and the argv-world (commands taking file names).</p>',
            '<p>Its crucial safety flag is <code>-0</code> / <code>--null</code>: paired with <code>find -print0</code>, it splits on NUL bytes, surviving spaces, quotes and newlines in file names. <code>-I {}</code> places each input line at a chosen position in the command, and <code>-P N</code> runs N commands in parallel.</p>',
        ],
        'usage' => [
            '<p>Run a command on every file found by find</p>',
            '<p>Process a list of IDs/hosts/URLs line by line</p>',
            '<p>Parallelize independent commands (-P)</p>',
            '<p>Batch arguments to respect command-length limits</p>',
        ],
        'syntax' => 'xargs [OPTIONS] [COMMAND [INITIAL-ARGS...]]',
        'params' => [
            ['f' => '-n N, --max-args=N', 'd' => 'Pass at most N arguments per invocation.', 'e' => 'xargs -n1 rm'],
            ['f' => '-0, --null', 'd' => 'Split input on NUL, not whitespace — the safe pairing with find -print0.', 'e' => 'find . -print0 | xargs -0 grep x'],
            ['f' => '-I REPLACE', 'd' => 'Run the command once per input line, substituting {} where you place it.', 'e' => 'xargs -I{} cp {} backup/'],
            ['f' => '-P N, --max-procs=N', 'd' => 'Run up to N commands in parallel — huge wins for independent jobs.', 'e' => 'xargs -P8 -n1 curl -sO'],
            ['f' => '-r, --no-run-if-empty', 'd' => 'Do not run the command when input is empty (GNU only, default on BSD).', 'e' => '… | xargs -r rm'],
            ['f' => '-t, --verbose', 'd' => 'Print each command before running it.', 'e' => 'xargs -t -n1 sh -c'],
        ],
        'examples' => [
            ['t' => 'The find + xargs pattern (safe form)', 'c' => 'find . -name "*.log" -print0 | xargs -0 grep -l ERROR', 'o' => [
                '$ find . -name "*.log" -print0 | xargs -0 grep -l ERROR',
                './logs/app.log',
                './old/server.log.1',
            ], 'x' => 'find emitted names separated by NUL bytes; xargs -0 consumed them losslessly — file names with spaces or quotes survive. xargs then packed as many names as fit into each grep invocation, which is why this scales to millions of files.'],
            ['t' => 'One command per line', 'c' => 'cat urls.txt | xargs -P4 -n1 curl -sO', 'o' => [
                '$ cat urls.txt | wc -l',
                '12',
                '$ cat urls.txt | xargs -P4 -n1 curl -sO',
            ], 'x' => '-n1 hands one URL to each curl; -P4 runs four at once — a 12-file sequential download becomes roughly 3 batches. The same pattern parallelizes compression, image conversion and checksums.'],
            ['t' => 'Insert each argument mid-command', 'c' => "ls *.tar.gz | xargs -I{} echo 'backing up {} -> /mnt/{}'", 'o' => [
                '$ ls *.tar.gz | xargs -I{} echo \'backing up {} -> /mnt/{}\'',
                'backing up data.tar.gz -> /mnt/data.tar.gz',
                'backing up site.tar.gz -> /mnt/site.tar.gz',
            ], 'x' => '-I{} runs the command once per line with {} replaced everywhere it appears — necessary when the argument is not the last word.'],
        ],
        'mistakes' => [
            ['m' => 'Naive find | xargs on odd file names', 'd' => 'A file named “my file.txt” splits into two arguments; one with quotes can even inject options.', 'f' => 'Always the pair: <code>find -print0 | xargs -0</code>.'],
            ['m' => 'xargs rm with empty input', 'd' => 'Historically xargs ran the command once even with no input — <code>rm</code> with no arguments, or worse, with a stray glob.', 'f' => 'Add <code>-r</code> (GNU) so empty input means “run nothing”.'],
            ['m' => 'Forgetting -n1 with -I', 'd' => '-I implies one line per run on GNU; being explicit about -n1 avoids surprises on other implementations.', 'f' => 'Write both when portability matters.'],
        ],
        'warnings' => ['xargs packs many arguments into one command for efficiency — with rm and a huge list that is exactly what you want, but preview first (add -t or echo the command) when the action is destructive.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU findutils — available everywhere. -r is GNU-specific; BSD xargs behaves that way by default.'],
        'related' => ['find', 'grep', 'tee', 'parallel'],
        'tags' => ['pipeline', 'arguments', 'parallel', 'batch', 'find'],
        'refs' => [
            ['t' => 'GNU findutils manual — xargs invocation', 'u' => 'https://www.gnu.org/software/findutils/manual/html_node/find_html/Invoking-xargs.html'],
        ],
        'popular' => true,
        'added' => '2026-09-06',
    ],

    'strings' => [
        'name' => 'strings',
        'cat' => 'text',
        'sub' => 'extracting-text',
        'level' => 'beginner',
        'tagline' => 'Extract printable text from binary files',
        'overview' => [
            '<p><code>strings</code> pulls runs of printable characters out of any file — binaries, images, disk images, core dumps. A binary is not all machine code: it contains version strings, error messages, embedded paths, sometimes URLs and configuration hints. strings is how you read the parts the author never meant to be read.</p>',
            '<p>It is a first-stop triage tool: “which library does this binary want?”, “what does this proprietary blob phone home to?”, “is this file really what it claims?” — answered without executing anything.</p>',
        ],
        'usage' => [
            '<p>Find embedded paths and library names in binaries</p>',
            '<p>Read error messages hidden inside programs</p>',
            '<p>Triage unknown binaries safely (no execution)</p>',
            '<p>Recover text snippets from damaged files</p>',
        ],
        'syntax' => 'strings [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-n N', 'd' => 'Minimum length of a printable run to report (default 4 — often raised to cut noise).', 'e' => 'strings -n 8 blob.bin'],
            ['f' => '-t {x,d,o}', 'd' => 'Prefix each string with its file offset (hex/decimal/octal) — where in the binary it lives.', 'e' => 'strings -t x program'],
            ['f' => '-e {s,l,b}', 'd' => 'Select encoding: s=7-bit, l=16-bit little-endian, b=big-endian (UTF-16 text in Windows files).', 'e' => 'strings -e l file.exe'],
        ],
        'examples' => [
            ['t' => 'What does this binary secretly say?', 'c' => 'strings -n 8 /usr/bin/htop | grep -iE "version|http" | head -5', 'o' => [
                '$ strings -n 8 /usr/bin/htop | grep -iE "version|http" | head -5',
                'https://htop.dev',
                'htop " + version + "',
                'OpenTerminalError',
                'HTTP_PROXY',
            ], 'x' => 'The project URL, version handling, an error class name and an environment variable it checks — a surprisingly complete picture of the program\'s surface, extracted without running it.'],
            ['t' => 'Which library is missing?', 'c' => 'strings app.bin | grep -E "\\.so" | head -4', 'o' => [
                '$ strings app.bin | grep -E \'\.so\' | head -4',
                'libssl.so.3',
                'libc.so.6',
                'libz.so.1',
            ], 'x' => 'The dynamic libraries the binary links against — the list ldd also reads, visible even when the program refuses to start because one of them is absent.'],
        ],
        'mistakes' => [
            ['m' => 'Trusting strings output as structure', 'd' => 'Strings are fragments without context — coincidence produces meaningful-looking junk.', 'f' => 'Treat results as leads to verify, not facts. Use offsets (-t x) to locate the interesting region for deeper tools.'],
        ],
        'warnings' => ['strings never executes the file — that safety is its point. But be careful what you do with what you find: embedded URLs and commands are data, not instructions.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of binutils — available everywhere.'],
        'related' => ['file', 'grep', 'objdump', 'lsof'],
        'tags' => ['binary', 'extract', 'text', 'triage', 'reverse'],
        'refs' => [
            ['t' => 'man 1 strings', 'u' => 'https://man7.org/linux/man-pages/man1/strings.1.html'],
        ],
        'added' => '2026-10-12',
    ],

    'nl' => [
        'name' => 'nl',
        'cat' => 'text',
        'sub' => 'reading-files',
        'level' => 'beginner',
        'tagline' => 'Number lines of files',
        'overview' => [
            '<p><code>nl</code> prints a file with line numbers added — <code>cat -n</code> with more control: you can number only non-empty lines, choose the numbering style per logical page, and format the number width and separator.</p>',
            '<p>The everyday use is preparing references: line-numbered output is what you paste into a bug report when saying “line 47 breaks”. For pure counting (no output), <code>wc -l</code> is the right tool; nl is for <em>displaying</em> numbered content.</p>',
        ],
        'usage' => [
            '<p>Produce line-numbered output for review or documentation</p>',
            '<p>Reference specific lines in bug reports</p>',
            '<p>Number only meaningful (non-blank) lines</p>',
        ],
        'syntax' => 'nl [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-b t', 'd' => 'Number only non-empty lines (the useful variant).', 'e' => 'nl -b a file'],
            ['f' => '-b a', 'd' => 'Number all lines (default, same as cat -n).', 'e' => 'nl -ba script.sh'],
            ['f' => '-w N', 'd' => 'Width of the number column.', 'e' => 'nl -w3 file'],
            ['f' => '-s SEP', 'd' => 'Separator between number and text.', 'e' => 'nl -s" | " file'],
        ],
        'examples' => [
            ['t' => 'Numbered listing for a bug report', 'c' => 'nl -ba crash-context.txt | sed -n \'5,8p\'', 'o' => [
                '$ nl -ba crash-context.txt | sed -n \'5,8p\'',
                '     5  def load_config(path):',
                '     6      with open(path) as f:',
                '     7          return json.load(f)',
                '     8      # line 8: missing error handling',
            ], 'x' => 'Every line numbered, then sed extracts lines 5–8 of that. Paste-ready evidence: the reader sees exactly which line 8 means.'],
        ],
        'mistakes' => [
            ['m' => 'Blank lines shifting the count', 'd' => 'Default nl numbers every line including blanks — but many editors show non-blank numbering differently.', 'f' => 'Pick the mode consciously: -b a for physical lines, -b t for content lines, and say which you used in reports.'],
        ],
        'warnings' => ['nl formats for humans; scripts that need line numbers should generate them with awk (NR) for full control over format and logic.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['cat', 'wc', 'sed', 'grep'],
        'tags' => ['numbering', 'lines', 'display', 'text'],
        'refs' => [
            ['t' => 'GNU coreutils manual — nl invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/nl-invocation.html'],
        ],
        'added' => '2026-10-12',
    ],
];
