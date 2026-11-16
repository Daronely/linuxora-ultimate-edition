<?php
/**
 * LINUXORA — Command docs: 01 File & Directory Management (part 2).
 * stat, file, tree, du, df, basename, dirname, realpath, readlink, cmp, diff
 */

return [

    'stat' => [
        'name' => 'stat',
        'cat' => 'files',
        'sub' => 'file-metadata',
        'level' => 'beginner',
        'tagline' => 'Display file metadata: size, timestamps, permissions, inode',
        'overview' => [
            '<p><code>stat</code> shows everything the kernel knows <em>about</em> a file, as opposed to what is in it: exact size in bytes, all three timestamps (access, modify, change), permissions in both octal and symbolic form, owner, group, inode number, link count and device.</p>',
            '<p>It is the precise, scriptable alternative to squinting at <code>ls -l</code>. The <code>-c</code> (format) option extracts single fields — the building block for monitoring scripts and the definitive answer to “did this file change?”.</p>',
        ],
        'usage' => [
            '<p>Check exact file size in bytes</p>',
            '<p>Read atime, mtime and ctime precisely</p>',
            '<p>Extract permissions as an octal number for scripts</p>',
            '<p>Verify whether a file changed between two points in time</p>',
        ],
        'syntax' => 'stat [OPTIONS] FILE...',
        'params' => [
            ['f' => '-c, --format=FORMAT', 'd' => 'Print selected fields: %s size, %n name, %a octal mode, %U owner, %y mtime, %i inode.', 'e' => 'stat -c "%s bytes" file'],
            ['f' => '-f, --file-system', 'd' => 'Show filesystem status (type, block size, free blocks) instead of file status.', 'e' => 'stat -f /'],
            ['f' => '-L, --dereference', 'd' => 'Follow symlinks — stat the target, not the link.', 'e' => 'stat -L /vmlinuz'],
            ['f' => '--printf=FORMAT', 'd' => 'Like -c but interprets backslash escapes and adds no trailing newline.', 'e' => 'stat --printf "%a" file'],
        ],
        'examples' => [
            ['t' => 'The full picture', 'c' => 'stat notes.md', 'o' => [
                '$ stat notes.md',
                '  File: notes.md',
                '  Size: 220          Blocks: 8          IO Block: 4096   regular file',
                'Device: 10301h/66305d  Inode: 912446     Links: 1',
                'Access: (0644/-rw-r--r--)  Uid: ( 1000/   user)   Gid: ( 1000/   user)',
                'Access: 2026-11-15 09:02:11.000000000 +0100',
                'Modify: 2026-11-15 09:02:11.000000000 +0100',
                'Change: 2026-11-15 09:02:11.000000000 +0100',
                ' Birth: 2026-11-15 09:02:11.000000000 +0100',
            ], 'x' => 'Modify = when the content last changed; Change = when the inode changed (permissions, rename, content); Access = last read; Birth = creation time where the filesystem records it.'],
            ['t' => 'One field, one line — the scriptable form', 'c' => 'stat -c "size=%s perms=%a mtime=%y" app.log', 'o' => [
                '$ stat -c "size=%s perms=%a mtime=%y" app.log',
                'size=16384 perms=644 mtime=2026-11-15 10:44:03.912345678 +0100',
            ], 'x' => '%s is bytes (16384 here — ls would show 16K), %a the octal mode without a leading zero, %y the full-precision mtime. Ideal for feeding into monitoring or comparing snapshots.'],
        ],
        'mistakes' => [
            ['m' => 'Confusing mtime with ctime', 'd' => 'ctime cannot be set by touch — it updates on permission or ownership changes too, and resets on any inode-level change.', 'f' => 'Use %y (mtime) for “content changed” checks; treat ctime as tamper-evidence, not a user field.'],
        ],
        'warnings' => ['The same file reached through different names (hard links) shows the same inode — a reminder that “file” really means “inode” in Linux.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere. Format specifiers differ slightly on BSD/macOS.'],
        'related' => ['ls', 'file', 'touch', 'du'],
        'tags' => ['metadata', 'files', 'timestamps', 'inode'],
        'refs' => [
            ['t' => 'GNU coreutils manual — stat invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/stat-invocation.html'],
        ],
        'added' => '2026-09-12',
    ],

    'file' => [
        'name' => 'file',
        'cat' => 'files',
        'sub' => 'file-metadata',
        'level' => 'beginner',
        'tagline' => 'Identify a file’s real type from its content',
        'overview' => [
            '<p>Linux does not rely on file extensions — a file named <code>image.jpg</code> may be anything. <code>file</code> inspects the first bytes of the content (magic numbers, headers, structure) and reports what the file actually is: ELF binary, PNG image, gzip archive, shell script, ASCII text…</p>',
            '<p>It is the first tool to reach for when a download “does not open” or a script behaves oddly — the fastest way to catch a renamed executable, a truncated archive or an HTML error page saved as a .tar.gz.</p>',
        ],
        'usage' => [
            '<p>Verify what a downloaded file really is before extracting or running it</p>',
            '<p>Check whether a file is text or binary before cat-ing it</p>',
            '<p>Identify architectures of binaries (x86-64, ARM…)</p>',
            '<p>Inspect many files at once in a directory sweep</p>',
        ],
        'syntax' => 'file [OPTIONS] FILE...',
        'params' => [
            ['f' => '-b, --brief', 'd' => 'Omit the file name in the output — one clean description per line.', 'e' => 'file -b *'],
            ['f' => '-i, --mime', 'd' => 'Print the MIME type (text/plain; charset=utf-8) instead of a human description.', 'e' => 'file -i data.bin'],
            ['f' => '-z, --uncompress', 'd' => 'Look inside compressed files and describe the contained data.', 'e' => 'file -z backup.tar.gz'],
            ['f' => '-L, --dereference', 'd' => 'Follow symlinks: identify the target.', 'e' => 'file -L /usr/bin/java'],
        ],
        'examples' => [
            ['t' => 'What did I actually download?', 'c' => 'file dataset.tar.gz installer.bin', 'o' => [
                '$ file dataset.tar.gz installer.bin',
                'dataset.tar.gz: gzip compressed data, from Unix, original size 47185920',
                'installer.bin:   ELF 64-bit LSB pie executable, x86-64, dynamically linked, BuildID[sha1]=9f3b..., for GNU/Linux 3.2.0',
            ], 'x' => 'The archive really is gzip data; the “.bin” is a Linux x86-64 executable — not a script, and not runnable on ARM without an emulator. Exactly the check that prevents “bad ELF interpreter” surprises.'],
            ['t' => 'A saved error page posing as JSON', 'c' => 'file -b api-response.json', 'o' => [
                '$ file -b api-response.json',
                'HTML document, ASCII text, with no line terminators',
            ], 'x' => 'A curl without proper error handling saved the API\'s HTML 502 page. file exposes the mismatch instantly — before your JSON parser produces a cryptic failure.'],
        ],
        'mistakes' => [
            ['m' => 'Trusting file names', 'd' => 'Extensions are conventions, not guarantees — renaming a file changes nothing about its content.', 'f' => 'When provenance is unclear, run <code>file</code> first: one second of checking beats an hour of debugging.'],
        ],
        'warnings' => ['file is a best-effort classifier: unusual or hand-crafted formats can fool it. Treat its verdict as strong evidence, not proof.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Preinstalled on all mainstream distributions (the “file” package).'],
        'related' => ['stat', 'ls', 'tar', 'strings'],
        'tags' => ['identify', 'type', 'magic', 'files'],
        'refs' => [
            ['t' => 'man 1 file', 'u' => 'https://man7.org/linux/man-pages/man1/file.1.html'],
            ['t' => 'file command — official docs & magic database', 'u' => 'https://www.darwinsys.com/file/'],
        ],
        'added' => '2026-09-12',
    ],

    'tree' => [
        'name' => 'tree',
        'cat' => 'files',
        'sub' => 'listing-files',
        'level' => 'beginner',
        'tagline' => 'Display directories as a visual tree',
        'overview' => [
            '<p><code>tree</code> renders a directory hierarchy as an indented, branching diagram — the structure <code>ls -R</code> shows as repeated blocks, tree draws at a glance. It lists file counts per level and supports the same filtering ideas as find: include/exclude patterns, depth limits, directories-only.</p>',
            '<p>It is the tool for documenting a project layout, eyeballing where files landed, or producing a quick map of an unfamiliar codebase. Output is plain text, so it pastes cleanly into documentation.</p>',
        ],
        'usage' => [
            '<p>Visualize a project\'s structure for documentation</p>',
            '<p>Explore an unfamiliar codebase quickly</p>',
            '<p>Show only directories, or limit depth</p>',
            '<p>Find where a certain file type lives in a tree</p>',
        ],
        'syntax' => 'tree [OPTIONS] [PATH]',
        'params' => [
            ['f' => '-d', 'd' => 'List directories only — skip files.', 'e' => 'tree -d src'],
            ['f' => '-L N', 'd' => 'Limit the display to N levels deep.', 'e' => 'tree -L 2'],
            ['f' => '-a', 'd' => 'Include hidden files.', 'e' => 'tree -a ~'],
            ['f' => '-h', 'd' => 'Print human-readable sizes next to entries.', 'e' => 'tree -h /var/log'],
            ['f' => '-P PATTERN', 'd' => 'List only entries matching the glob pattern.', 'e' => 'tree -P "*.py" app'],
            ['f' => '-I PATTERN', 'd' => 'Do not list entries matching the pattern — the daily-use way to hide node_modules.', 'e' => 'tree -I "node_modules|.git"'],
            ['f' => '-p', 'd' => 'Show permissions alongside each entry.', 'e' => 'tree -p /etc/ssh'],
        ],
        'examples' => [
            ['t' => 'A project at a glance', 'c' => 'tree -L 2 -I "node_modules|.git"', 'o' => [
                '$ tree -L 2 -I "node_modules|.git"',
                '.',
                '├── assets',
                '│   ├── css',
                '│   └── js',
                '├── index.html',
                '├── package.json',
                '└── src',
                '    └── app.js',
                '',
                '4 directories, 3 files',
            ], 'x' => 'Depth capped at 2, noise directories excluded, and a summary line at the end. This is the exact command most projects use in their README.'],
            ['t' => 'Where are the tests?', 'c' => 'tree -P "*test*" -d src', 'o' => [
                '$ tree -P "*test*" -d src',
                'src',
                '└── modules',
                '    └── auth',
                '        └── tests',
                '',
                '3 directories',
            ], 'x' => 'Directories-only plus a match pattern — tree prints the full path context of matches, not just the file names, so you see where each test suite lives.'],
        ],
        'mistakes' => [
            ['m' => 'tree on / without limits', 'd' => 'An unlimited tree of the root filesystem produces a near-infinite scroll (and takes a while).', 'f' => 'Always bound it: <code>tree -L 2 /etc</code>.'],
            ['m' => 'tree not installed', 'd' => 'Minimal and server installs often omit it.', 'f' => '<code>sudo apt install tree</code> / <code>sudo dnf install tree</code> / <code>sudo pacman -S tree</code>.'],
        ],
        'warnings' => ['By default tree does not show hidden files — a “missing” configuration directory is usually just dotted. Add -a.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Widely available; install with apt install tree / dnf install tree / pacman -S tree if absent.'],
        'related' => ['ls', 'find', 'du'],
        'tags' => ['tree', 'listing', 'directories', 'visual'],
        'refs' => [
            ['t' => 'man 1 tree', 'u' => 'https://mama.indstate.edu/users/ice/tree/'],
        ],
        'added' => '2026-09-15',
    ],

    'du' => [
        'name' => 'du',
        'cat' => 'files',
        'sub' => 'disk-usage',
        'level' => 'beginner',
        'tagline' => 'Measure how much space files and directories use',
        'overview' => [
            '<p><code>du</code> (disk usage) reports how much disk space a file or directory tree actually consumes — allocated blocks, which differ from apparent byte size for sparse files. It is the “where did my disk go?” tool: run it with <code>-h</code> for readable units and <code>--max-depth=1</code> to compare top-level directories.</p>',
            '<p>Its natural companion is <code>sort -h</code>: pipe du output through it to rank the biggest consumers. For whole-filesystem capacity, see <a href="' . lx_cmd_url('df') . '">df</a> — du measures within directories, df measures filesystems.</p>',
        ],
        'usage' => [
            '<p>Find which directories eat your disk space</p>',
            '<p>Check a file or directory\'s real on-disk size</p>',
            '<p>Compare subdirectories to locate bloat</p>',
            '<p>Size candidates before archiving or uploading</p>',
        ],
        'syntax' => 'du [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-h, --human-readable', 'd' => 'Print sizes as 4K, 23M, 2.1G.', 'e' => 'du -h ~/Videos'],
            ['f' => '-s, --summarize', 'd' => 'Print only the grand total for each argument — not every subdirectory.', 'e' => 'du -sh ~/*'],
            ['f' => '--max-depth=N', 'd' => 'Show directories down to N levels below the argument.', 'e' => 'du -h --max-depth=1 /var'],
            ['f' => '-a, --all', 'd' => 'Include files, not just directories.', 'e' => 'du -ah . | sort -h'],
            ['f' => '--apparent-size', 'd' => 'Report the byte size the file claims, not allocated blocks — explains why sparse files “look” smaller.', 'e' => 'du -h --apparent-size img.qcow2'],
            ['f' => '-t, --threshold=SIZE', 'd' => 'Exclude entries smaller than SIZE — instant noise filter.', 'e' => 'du -h -t 100M /var'],
        ],
        'examples' => [
            ['t' => 'The classic disk hunt', 'c' => 'du -h --max-depth=1 ~ | sort -hr | head -6', 'o' => [
                '$ du -h --max-depth=1 ~ | sort -hr | head -6',
                '48G  /home/user',
                '21G  /home/user/VMs',
                '12G  /home/user/Downloads',
                '6.4G /home/user/.cache',
                '3.1G /home/user/projects',
                '412M /home/user/Documents',
            ], 'x' => 'One line per top-level directory, biggest first. VMs and Downloads are the culprits; the .cache entry (6.4G) is often pure reclaimable junk.'],
            ['t' => 'Single total for a directory', 'c' => 'du -sh /var/log', 'o' => [
                '$ du -sh /var/log',
                '2.3G  /var/log',
            ], 'x' => '-s collapses the whole tree into one number — the right form when you only need “how big is this?” before a copy or backup.'],
        ],
        'mistakes' => [
            ['m' => 'du vs df confusion', 'd' => 'du sums allocated blocks inside a tree you can read; df reports the filesystem\'s free space — they answer different questions.', 'f' => 'Use du for “which directory”, df for “is the disk full”. A large gap between them usually means deleted-but-open files or reserved blocks.'],
            ['m' => 'Forgetting permissions', 'd' => 'As a normal user du silently undercounts directories it cannot enter.', 'f' => 'Use <code>sudo du -sh /var</code> for system-wide accuracy.'],
        ],
        'warnings' => ['du reads every block pointer in the tree — on huge network filesystems it can be slow and generate load. Prefer --max-depth and targeted paths over scanning everything.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['df', 'ls', 'find', 'ncdu'],
        'tags' => ['disk', 'size', 'usage', 'directories'],
        'refs' => [
            ['t' => 'GNU coreutils manual — du invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/du-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-15',
    ],

    'df' => [
        'name' => 'df',
        'cat' => 'files',
        'sub' => 'disk-usage',
        'level' => 'beginner',
        'tagline' => 'Report filesystem disk space usage',
        'overview' => [
            '<p><code>df</code> (disk free) shows capacity, used and available space for every mounted filesystem. It answers the system-level question “is a disk filling up?” — complementing <a href="' . lx_cmd_url('du') . '">du</a>, which answers “which directory is responsible?”.</p>',
            '<p>The details worth knowing: “used” includes reserved blocks, and space held by deleted-but-open files is still counted as used — which is why df can report a full disk even after you deleted the giant log, until the writing process is restarted.</p>',
        ],
        'usage' => [
            '<p>Check whether a filesystem is approaching full</p>',
            '<p>See all mounted filesystems and their mount points</p>',
            '<p>Verify that a new disk or USB stick mounted correctly</p>',
            '<p>Feed disk-space metrics into monitoring</p>',
        ],
        'syntax' => 'df [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-h, --human-readable', 'd' => 'Sizes in G/M/K — the only way most people run it.', 'e' => 'df -h'],
            ['f' => '-T, --print-type', 'd' => 'Add the filesystem type column (ext4, xfs, tmpfs…).', 'e' => 'df -hT'],
            ['f' => '-i, --inodes', 'd' => 'Report inode usage instead of blocks — catches the “disk not full but cannot create file” case.', 'e' => 'df -i'],
            ['f' => '-x TYPE, --exclude-type', 'd' => 'Hide filesystems of a type (usually tmpfs, devtmpfs, squashfs).', 'e' => 'df -h -x tmpfs'],
            ['f' => 'FILE', 'd' => 'Show only the filesystem containing FILE — e.g. df -h . for “my current disk”.', 'e' => 'df -h .'],
        ],
        'examples' => [
            ['t' => 'The daily health check', 'c' => 'df -h -x tmpfs -x devtmpfs', 'o' => [
                '$ df -h -x tmpfs -x devtmpfs',
                'Filesystem      Size  Used Avail Use% Mounted on',
                '/dev/nvme0n1p2  468G  212G  233G  48% /',
                '/dev/nvme0n1p1  511M  6.1M  505M   2% /boot/efi',
                '/dev/sda1       916G  512G  358G  59% /data',
            ], 'x' => 'Root has 233G free (48% used — healthy); the data volume is at 59%. Excluding pseudo-filesystems keeps the report to real storage.'],
            ['t' => 'Which filesystem am I on?', 'c' => 'df -h .', 'o' => [
                '$ cd /data/backups && df -h .',
                'Filesystem      Size  Used Avail Use% Mounted on',
                '/dev/sda1       916G  512G  358G  59% /data',
            ], 'x' => 'Passing a path limits the report to the filesystem holding it — no more guessing which of five mounts your file lands on.'],
        ],
        'mistakes' => [
            ['m' => 'Panic after deleting a huge file', 'd' => 'df still shows the space used because a process holds the deleted file open.', 'f' => 'Find the holder with <code>lsof +L1</code> and restart that service; space returns immediately after.'],
            ['m' => 'Confusing “Avail” with “Size − Used”', 'd' => 'ext4 reserves ~5% for root, so Avail is smaller than the raw difference.', 'e' => 'df -h /', 'f' => 'Trust the Avail column, not arithmetic — the reserve is what lets root log in when a disk hits 100%.'],
        ],
        'warnings' => ['A filesystem over ~90% used risks fragmentation and, at 100%, an unresponsive system. Monitor and alert well before the limit.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['du', 'lsblk', 'mount', 'lsof'],
        'tags' => ['disk', 'free', 'filesystem', 'capacity'],
        'refs' => [
            ['t' => 'GNU coreutils manual — df invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/df-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-15',
    ],

    'basename' => [
        'name' => 'basename',
        'cat' => 'files',
        'sub' => 'file-paths',
        'level' => 'beginner',
        'tagline' => 'Strip directories and suffixes from a path',
        'overview' => [
            '<p><code>basename</code> prints the final component of a path — everything after the last slash. With a second argument (or <code>-s</code>), it also strips a suffix, which is how scripts turn <code>photo.jpg</code> into <code>photo</code> or <code>archive.tar.gz</code> into <code>archive.tar</code>.</p>',
            '<p>It never touches the filesystem: pure string surgery on whatever path you hand it. Its mirror image is <a href="' . lx_cmd_url('dirname') . '">dirname</a>, which keeps everything except the last component.</p>',
        ],
        'usage' => [
            '<p>Extract file names from full paths in scripts</p>',
            '<p>Strip extensions for renaming loops</p>',
            '<p>Clean up URLs or version strings by removing suffixes</p>',
        ],
        'syntax' => 'basename [OPTIONS] NAME [SUFFIX]',
        'params' => [
            ['f' => 'SUFFIX', 'd' => 'Remove this suffix from the result if present.', 'e' => 'basename report.pdf .pdf'],
            ['f' => '-s, --suffix=SUF', 'd' => 'Same as the positional SUFFIX, but applies to every -a argument.', 'e' => 'basename -s .gz *.gz'],
            ['f' => '-a, --multiple', 'd' => 'Treat every argument as a NAME (multiple paths in one call).', 'e' => 'basename -a /a/x /b/y'],
        ],
        'examples' => [
            ['t' => 'Name and stem from a path', 'c' => 'basename /var/log/nginx/error.log && basename /var/log/nginx/error.log .log', 'o' => [
                '$ basename /var/log/nginx/error.log',
                'error.log',
                '$ basename /var/log/nginx/error.log .log',
                'error',
            ], 'x' => 'First the final component, then with the .log suffix stripped — the two values every “rename while processing” script needs.'],
            ['t' => 'A renaming loop over files', 'c' => 'for f in *.jpeg; do mv -v "$f" "$(basename "$f" .jpeg).jpg"; done', 'o' => [
                '$ for f in *.jpeg; do mv -v "$f" "$(basename "$f" .jpeg).jpg"; done',
                "renamed 'photo1.jpeg' -> 'photo1.jpg'",
                "renamed 'photo2.jpeg' -> 'photo2.jpg'",
            ], 'x' => 'basename produces the stem, the loop appends the new extension. The same idiom converts formats, numbers files or builds output names in any batch job.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting -s to strip twice', 'd' => 'basename -s .gz archive.tar.gz yields archive.tar — only the stated suffix is removed.', 'f' => 'Chain calls or strip the full suffix: <code>basename archive.tar.gz .tar.gz</code>.'],
        ],
        'warnings' => ['basename does no filesystem checks — it will happily “simplify” paths that do not exist, because it operates purely on text.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['dirname', 'realpath', 'readlink', 'mv'],
        'tags' => ['path', 'string', 'files', 'scripts'],
        'refs' => [
            ['t' => 'GNU coreutils manual — basename invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/basename-invocation.html'],
        ],
        'added' => '2026-09-18',
    ],

    'dirname' => [
        'name' => 'dirname',
        'cat' => 'files',
        'sub' => 'file-paths',
        'level' => 'beginner',
        'tagline' => 'Print the directory part of a path',
        'overview' => [
            '<p><code>dirname</code> is the complement of <a href="' . lx_cmd_url('basename') . '">basename</a>: it strips the last component and prints what remains — the directory portion. <code>dirname /a/b/c.txt</code> is <code>/a/b</code>; for a bare name it prints <code>.</code>.</p>',
            '<p>Scripts use it constantly to derive “where does this file live” and “where should sibling files go”, especially in combination with <code>$0</code> (the script\'s own path) to locate resources relative to the script.</p>',
        ],
        'usage' => [
            '<p>Get the containing directory of a path</p>',
            '<p>Build sibling paths (output next to input)</p>',
            '<p>Locate resources relative to the running script</p>',
        ],
        'syntax' => 'dirname [OPTIONS] NAME...',
        'params' => [
            ['f' => '-z, --zero', 'd' => 'Separate outputs with NUL instead of newlines — safe for odd file names.', 'e' => 'dirname -z a b'],
        ],
        'examples' => [
            ['t' => 'Directory of a path', 'c' => 'dirname /var/log/nginx/error.log && dirname notes.md', 'o' => [
                '$ dirname /var/log/nginx/error.log',
                '/var/log/nginx',
                '$ dirname notes.md',
                '.',
            ], 'x' => 'A bare file name lives in the current directory, so dirname prints “.” — the path arithmetic stays consistent.'],
            ['t' => 'Find the script’s own folder', 'c' => 'echo "script lives in: $(dirname "$0")"', 'o' => [
                '$ ./deploy.sh',
                'script lives in: .',
                '$ /opt/tools/deploy.sh',
                'script lives in: /opt/tools',
            ], 'x' => 'The standard idiom for scripts that must find a config or library next to themselves — independent of the caller\'s current directory.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting a trailing slash', 'd' => 'dirname a/b/ prints “a”, not “a/b” — a trailing slash marks b as a directory, so it is the removed component.', 'f' => 'Trim trailing slashes first (realpath does this for you) or use dirname a/b.'],
        ],
        'warnings' => ['Like basename, dirname is pure string manipulation — it does not check that anything exists on disk.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['basename', 'realpath', 'readlink'],
        'tags' => ['path', 'string', 'files', 'scripts'],
        'refs' => [
            ['t' => 'GNU coreutils manual — dirname invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/dirname-invocation.html'],
        ],
        'added' => '2026-09-18',
    ],

    'realpath' => [
        'name' => 'realpath',
        'cat' => 'files',
        'sub' => 'file-paths',
        'level' => 'beginner',
        'tagline' => 'Resolve a path to its absolute, symlink-free form',
        'overview' => [
            '<p><code>realpath</code> canonicalizes a path: it resolves every symlink, removes <code>.</code> and <code>..</code>, and prints the absolute path the kernel would actually use. Given <code>~/bin/node</code> as a symlink chain, realpath prints the true final location in one step.</p>',
            '<p>It is the tool for making scripts location-independent — converting user input, relative paths and symlinked references into one predictable, comparable form.</p>',
        ],
        'usage' => [
            '<p>Canonicalize a symlink chain to the real file</p>',
            '<p>Convert relative paths to absolute in scripts</p>',
            '<p>Compare two paths that may be the same file via different names</p>',
        ],
        'syntax' => 'realpath [OPTIONS] FILE...',
        'params' => [
            ['f' => '-e, --canonicalize-existing', 'd' => 'Require all components to exist; error if they do not.', 'e' => 'realpath -e config.yml'],
            ['f' => '-m, --canonicalize-missing', 'd' => 'Resolve even non-existent paths (default) — useful for future locations.', 'e' => 'realpath -m ../out/file.txt'],
            ['f' => '-s, --no-symlinks', 'd' => 'Do not resolve symlinks — only absolutize and clean up dots.', 'e' => 'realpath -s ~/link'],
            ['f' => '--relative-to=DIR', 'd' => 'Print the result relative to DIR instead of as an absolute path.', 'e' => 'realpath --relative-to=/var www'],
        ],
        'examples' => [
            ['t' => 'Follow a symlink chain to reality', 'c' => 'realpath ~/bin/node', 'o' => [
                '$ realpath ~/bin/node',
                '/opt/node-v22.11.0/bin/node',
            ], 'x' => 'Two hops of indirection collapsed into the physical path. Scripts that compare against a version string now have something deterministic to test.'],
            ['t' => 'Make a script location-independent', 'c' => 'cd /var/tmp && realpath -m ../log/app.log', 'o' => [
                '$ cd /var/tmp',
                '$ realpath -m ../log/app.log',
                '/var/log/app.log',
            ], 'x' => 'Relative dots resolved without touching the filesystem (-m allows missing components). The resulting absolute path works no matter where the script runs from.'],
        ],
        'mistakes' => [
            ['m' => 'Assuming realpath needs the file to exist', 'd' => 'By default it happily resolves paths that do not exist.', 'f' => 'Use <code>realpath -e</code> when existence is a requirement you want enforced.'],
        ],
        'warnings' => ['Resolving symlinks changes meaning across mount points and bind mounts — if two paths print differently, they may still be the same file; compare inode numbers (stat -c %i) for certainty.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['readlink', 'dirname', 'basename', 'ln'],
        'tags' => ['path', 'symlink', 'canonical', 'absolute'],
        'refs' => [
            ['t' => 'GNU coreutils manual — realpath invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/realpath-invocation.html'],
        ],
        'added' => '2026-09-18',
    ],

    'readlink' => [
        'name' => 'readlink',
        'cat' => 'files',
        'sub' => 'file-paths',
        'level' => 'beginner',
        'tagline' => 'Show where a symbolic link points',
        'overview' => [
            '<p><code>readlink</code> prints the target stored inside a symbolic link. In its default mode it shows exactly the text the link contains; with <code>-f</code> it recursively resolves the chain — and every intermediate symlink — down to a final absolute path, provided the end point exists.</p>',
            '<p>The everyday question it answers: “what is this link <em>really</em> attached to?” — the diagnostic step before re-pointing a <code>current</code> symlink or debugging why a linked binary runs an unexpected version.</p>',
        ],
        'usage' => [
            '<p>Read the target of one symlink</p>',
            '<p>Resolve a chain of symlinks with -f</p>',
            '<p>Show what a script was invoked as (/proc/self/exe pattern)</p>',
        ],
        'syntax' => 'readlink [OPTIONS] FILE...',
        'params' => [
            ['f' => '-f, --canonicalize', 'd' => 'Resolve the entire chain; all components but the last must exist.', 'e' => 'readlink -f /usr/bin/python3'],
            ['f' => '-e, --canonicalize-existing', 'd' => 'Like -f but require the final target to exist too.', 'e' => 'readlink -e current'],
            ['f' => '-n, --no-newline', 'd' => 'Omit the trailing newline — for embedding in command substitution.', 'e' => 'readlink -n link'],
        ],
        'examples' => [
            ['t' => 'What does python3 actually run?', 'c' => 'readlink -f /usr/bin/python3', 'o' => [
                '$ readlink -f /usr/bin/python3',
                '/usr/bin/python3.12',
            ], 'x' => '/usr/bin/python3 is usually one or two symlinks deep. -f followed the whole chain to the real 3.12 binary — no ambiguity about which interpreter answers.'],
            ['t' => 'Inspect one link, literally', 'c' => 'readlink current', 'o' => [
                '$ readlink current',
                'releases/2.4',
            ], 'x' => 'Without -f, readlink prints the stored text exactly — including the fact that it is a <em>relative</em> target, resolved from the link\'s directory. That detail matters when moving links around.'],
        ],
        'mistakes' => [
            ['m' => 'readlink on a regular file', 'd' => 'With no symlink involved, plain readlink prints nothing and exits non-zero.', 'f' => 'Check with <code>ls -l</code> first, or use <code>readlink -f</code> which passes through non-links unchanged.'],
        ],
        'warnings' => ['A relative target is resolved relative to the link\'s location, not your current directory — copying a symlink elsewhere can silently break it.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['ln', 'realpath', 'ls', 'stat'],
        'tags' => ['symlink', 'link', 'resolve', 'path'],
        'refs' => [
            ['t' => 'GNU coreutils manual — readlink invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/readlink-invocation.html'],
        ],
        'added' => '2026-09-18',
    ],

    'cmp' => [
        'name' => 'cmp',
        'cat' => 'files',
        'sub' => 'comparing-files',
        'level' => 'beginner',
        'tagline' => 'Compare two files byte by byte',
        'overview' => [
            '<p><code>cmp</code> is the minimalist file comparison: it reads two files in parallel and reports the <em>first</em> byte that differs (or nothing at all if they are identical). There is no output format to learn, no hunk syntax — just a position and, optionally, the differing bytes.</p>',
            '<p>This makes it ideal for scripts: “are these files identical?” is a yes/no question, and cmp answers it with an exit code (0 = identical) before any human reads a thing. For seeing <em>what</em> changed, line by line, use <a href="' . lx_cmd_url('diff') . '">diff</a>.</p>',
        ],
        'usage' => [
            '<p>Check whether two files are byte-identical</p>',
            '<p>Locate the first difference between two files</p>',
            '<p>Verify a copy or transfer succeeded bit-for-bit</p>',
        ],
        'syntax' => 'cmp [OPTIONS] FILE1 FILE2',
        'params' => [
            ['f' => '-l', 'd' => 'List every differing byte: offset and both values (octal).', 'e' => 'cmp -l a b'],
            ['f' => '-s, --silent', 'd' => 'Print nothing; report the result only via exit status — the scripting mode.', 'e' => 'cmp -s a b'],
            ['f' => '-b, --print-bytes', 'd' => 'Show differing bytes as characters alongside the offset.', 'e' => 'cmp -b a b'],
            ['f' => '-i N, --ignore-initial', 'd' => 'Skip the first N bytes of each file before comparing (fixed-length headers, timestamps).', 'e' => 'cmp -i 16 a b'],
        ],
        'examples' => [
            ['t' => 'The scripting pattern', 'c' => 'if cmp -s backup.tar.gz backup-copy.tar.gz; then echo "identical"; else echo "differs"; fi', 'o' => [
                '$ if cmp -s backup.tar.gz backup-copy.tar.gz; then echo "identical"; else echo "differs"; fi',
                'identical',
            ], 'x' => '-s suppresses output entirely; the if reads the exit status. This is the cheapest integrity check after rsync, dd or a USB copy.'],
            ['t' => 'Where do they diverge?', 'c' => 'cmp config.yml config-default.yml', 'o' => [
                '$ cmp config.yml config-default.yml',
                'config.yml config-default.yml differ: byte 214, line 9',
            ], 'x' => 'The files match up to byte 214 — line 9 is where to look. Unlike diff, cmp thinks in bytes, which suits binary formats as well as text.'],
        ],
        'mistakes' => [
            ['m' => 'Using cmp to see changes', 'd' => 'cmp stops at the first difference; it cannot show you the full set of changes.', 'f' => 'Use <code>diff -u old new</code> for a readable, complete change view; keep cmp for yes/no checks.'],
        ],
        'warnings' => ['cmp reads the files fully when identical (it must prove every byte) — on giant files that is unavoidable; -s on network storage can be slow.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU diffutils — available everywhere.'],
        'related' => ['diff', 'md5sum', 'rsync'],
        'tags' => ['compare', 'binary', 'files', 'verify'],
        'refs' => [
            ['t' => 'GNU diffutils manual — cmp invocation', 'u' => 'https://www.gnu.org/software/diffutils/manual/html_node/cmp-Invocation.html'],
        ],
        'added' => '2026-09-20',
    ],

    'diff' => [
        'name' => 'diff',
        'cat' => 'files',
        'sub' => 'comparing-files',
        'level' => 'intermediate',
        'tagline' => 'Compare files line by line',
        'overview' => [
            '<p><code>diff</code> compares two files (or directories) line by line and reports the minimal set of changes that turns one into the other. The <strong>unified format</strong> (<code>-u</code>) — removed lines prefixed <code>-</code>, added lines prefixed <code>+</code>, context around each change — is the format of patches, code reviews and git output.</p>',
            '<p>Comparing directories with <code>-r</code> walks both trees and reports differing and missing files — a quick way to audit “what changed between these two config trees?” or “what did the upgrade touch?”.</p>',
        ],
        'usage' => [
            '<p>See exactly what changed between two versions of a file</p>',
            '<p>Compare whole configuration directories</p>',
            '<p>Produce and inspect unified diffs for patches</p>',
            '<p>Quick check: are two files different at all? (-q)</p>',
        ],
        'syntax' => 'diff [OPTIONS] FILE1 FILE2',
        'params' => [
            ['f' => '-u', 'd' => 'Unified format: 3 lines of context around each change — the patch standard.', 'e' => 'diff -u old.conf new.conf'],
            ['f' => '-r, --recursive', 'd' => 'Compare directories recursively.', 'e' => 'diff -r /etc-2026-10 /etc'],
            ['f' => '-q, --brief', 'd' => 'Report only whether files differ, not how.', 'e' => 'diff -q a b'],
            ['f' => '-i, --ignore-case', 'd' => 'Case-insensitive comparison.', 'e' => 'diff -i a b'],
            ['f' => '-w, --ignore-all-space', 'd' => 'Ignore all whitespace differences — rescues re-indented files.', 'e' => 'diff -w a b'],
            ['f' => '-y, --side-by-side', 'd' => 'Two columns with differences marked | — good for eyeballing.', 'e' => 'diff -y a b'],
            ['f' => '--color', 'd' => 'Color the output: additions green, deletions red.', 'e' => 'diff --color=auto'],
        ],
        'examples' => [
            ['t' => 'A unified diff', 'c' => 'diff -u nginx.conf.old nginx.conf', 'o' => [
                '$ diff -u nginx.conf.old nginx.conf',
                '--- nginx.conf.old    2026-11-14 10:00:00',
                '+++ nginx.conf        2026-11-15 12:30:00',
                '@@ -12,7 +12,8 @@',
                ' server {',
                '     listen 80;',
                '-    server_name example.com;',
                '+    server_name example.com www.example.com;',
                '+    return 301 https://$host$request_uri;',
                '     root /var/www/html;',
                ' }',
            ], 'x' => 'One deletion, two additions inside three lines of context. The @@ header gives file position. This exact format is what patch(1) applies and what every code review tool renders.'],
            ['t' => 'Audit a config directory', 'c' => 'sudo diff -r /etc/nginx /root/nginx-backup | head -6', 'o' => [
                '$ sudo diff -r /etc/nginx /root/nginx-backup | head -6',
                'diff -r /etc/nginx/sites-enabled/app /root/nginx-backup/sites-enabled/app',
                '14c14',
                '<     proxy_pass http://127.0.0.1:8080;',
                '---',
                '>     proxy_pass http://127.0.0.1:3000;',
            ], 'x' => 'Recursive diff found one changed line in one file: the proxy target moved from 8080 to 3000. Everything else in the tree matches silently.'],
        ],
        'mistakes' => [
            ['m' => 'Reading the default format', 'd' => 'The classic “12c14” output is terse and easy to misread.', 'f' => 'Train your eyes on <code>diff -u</code> — the same format git and every patch uses.'],
            ['m' => 'Diffing against a moved file set', 'd' => 'In -r mode, files present in only one tree show as “Only in…” — not as changes.', 'f' => 'Treat “Only in” lines as additions/deletions; they matter as much as the content diffs.'],
        ],
        'warnings' => ['Exit status: 0 = identical, 1 = differences found, 2 = trouble (missing file). Scripts that check success must treat 1 as “answer produced”, not failure.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU diffutils — available everywhere.'],
        'related' => ['cmp', 'patch', 'md5sum', 'git'],
        'tags' => ['compare', 'diff', 'files', 'patch'],
        'refs' => [
            ['t' => 'GNU diffutils manual — diff invocation', 'u' => 'https://www.gnu.org/software/diffutils/manual/html_node/diff-Invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-20',
    ],
];
