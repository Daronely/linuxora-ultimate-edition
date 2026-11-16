<?php
/**
 * LINUXORA — Command docs: 14 Archive & Compression.
 * tar, zip, unzip, gzip, gunzip, bzip2, bunzip2, xz, unxz, 7z
 */

return [

    'tar' => [
        'name' => 'tar',
        'cat' => 'archives',
        'sub' => 'tar',
        'level' => 'beginner',
        'tagline' => 'Archive files and directories — the Linux standard',
        'overview' => [
            '<p><code>tar</code> (tape archive) bundles many files into one <strong>.tar</strong> archive, and — combined with gzip, bzip2 or xz — compresses it on the fly (.tar.gz, .tar.bz2, .tar.xz). It is the format of source releases, backups and the “download this project” files you meet everywhere in Linux.</p>',
            '<p>The flag letters are the vocabulary to memorize: <code>c</code> create, <code>x</code> extract, <code>t</code> list, <code>f</code> file (always last, right before the name), <code>v</code> verbose, <code>z</code>/`j`/`J` pick the compression. The modern form uses long options, but the classic compact form (-czf, -xzf) remains universal.</p>',
        ],
        'usage' => [
            '<p>Create compressed archives of directories</p>',
            '<p>Extract .tar, .tar.gz, .tar.xz archives</p>',
            '<p>Inspect an archive\'s contents before extracting</p>',
            '<p>Update or append to existing archives</p>',
        ],
        'syntax' => 'tar [OPTIONS] -f ARCHIVE [FILES...]',
        'params' => [
            ['f' => '-c, --create', 'd' => 'Create a new archive.', 'e' => 'tar -czf out.tar.gz dir/'],
            ['f' => '-x, --extract', 'd' => 'Extract from an archive.', 'e' => 'tar -xzf out.tar.gz'],
            ['f' => '-t, --list', 'd' => 'List contents without extracting — the safety preview.', 'e' => 'tar -tzf out.tar.gz'],
            ['f' => '-f FILE', 'd' => 'The archive file name — conventionally the last flag.', 'e' => 'tar -cf a.tar f1 f2'],
            ['f' => '-z / -j / -J', 'd' => 'gzip (.gz) / bzip2 (.bz2) / xz (.xz) compression. With -x, modern tar auto-detects.', 'e' => 'tar -czf a.tar.gz d/'],
            ['f' => '-v, --verbose', 'd' => 'Print file names as processed.', 'e' => 'tar -czvf a.tar.gz d/'],
            ['f' => '-C DIR', 'd' => 'Change to DIR first — the “extract somewhere else” option.', 'e' => 'tar -xzf a.tar.gz -C /opt'],
            ['f' => '--exclude=PATTERN', 'd' => 'Skip matching files during create/extract.', 'e' => 'tar -czf a.tgz --exclude=".git" d/'],
            ['f' => '-p, --preserve-permissions', 'd' => 'Keep permissions on extract (default for root).', 'e' => 'tar -xzpf a.tar.gz'],
            ['f' => '--wildcards', 'd' => 'Extract only matching members: tar -xzf a.tgz --wildcards "*.md".', 'e' => 'tar -xzf a.tgz --wildcards "*.conf"'],
        ],
        'examples' => [
            ['t' => 'Create the standard project archive', 'c' => 'tar -czf project-2026-11-15.tar.gz --exclude=".git" --exclude="node_modules" project/', 'o' => [
                '$ tar -czf project-2026-11-15.tar.gz --exclude=".git" --exclude="node_modules" project/',
                '$ ls -lh project-2026-11-15.tar.gz',
                '-rw-r--r-- 1 user user 8.4M Nov 15 16:02 project-2026-11-15.tar.gz',
            ], 'x' => 'c=create, z=gzip, f=file; the excludes kept 240 MB of repository history and dependencies out of an 8.4 MB source archive. This exact invocation is the daily “hand me the project” command.'],
            ['t' => 'The tarball ritual: list, then extract', 'c' => 'tar -tzf mystery.tar.gz | head -5; mkdir extracted && tar -xzf mystery.tar.gz -C extracted && ls extracted', 'o' => [
                '$ tar -tzf mystery.tar.gz | head -5',
                'project-2.4/',
                'project-2.4/README.md',
                'project-2.4/src/',
                '$ mkdir extracted && tar -xzf mystery.tar.gz -C extracted && ls extracted',
                'project-2.4',
            ], 'x' => 'The listing shows the archive already contains a top-level directory (project-2.4/) — extracting straight into ~ would have scattered… no, it would have created one folder, but an archive WITHOUT a wrapper would have dumped 200 files into your home. Listing first is how you know; -C extracts into a chosen directory.'],
            ['t' => 'Extract only what you need', 'c' => 'tar -xzf project-2.4.tar.gz --wildcards "*/config/*.yml" && find . -name "*.yml" | head -3', 'o' => [
                '$ tar -xzf project-2.4.tar.gz --wildcards "*/config/*.yml"',
                '$ find . -name "*.yml" | head -3',
                './project-2.4/config/app.yml',
                './project-2.4/config/database.yml',
            ], 'x' => 'One config subtree out of a 300 MB archive, in seconds. The pattern matches archive MEMBER names — always verify with -t first to get the paths right.'],
        ],
        'mistakes' => [
            ['m' => 'The tarbomb', 'd' => 'Extracting an archive whose files are NOT wrapped in a directory dumps them all over the current directory.', 'f' => 'Always <code>tar -tzf</code> first; extract into a fresh directory (-C) when the top level is not a single folder.'],
            ['m' => 'Absolute paths in archives', 'd' => 'tar strips leading / on extract (with a warning) — absolute-path archives extract relative anyway, but create confusion.', 'f' => 'Create from a parent directory with relative paths (cd /home/user &amp;&amp; tar -czf backup.tgz project/), never absolute.'],
            ['m' => 'Forgetting the f', 'd' => 'tar -cz project/ writes to TAPE DEVICE semantics — errors or weird behavior on systems without one.', 'f' => 'The archive name needs -f right before it: -czf name.tgz.'],
        ],
        'warnings' => ['Overwriting during extraction: existing files with the same names are replaced silently. Extract into clean directories (or use -k to keep existing).'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU tar — preinstalled everywhere; flag letters identical on BSD/macOS (minor option differences).'],
        'related' => ['gzip', 'zip', 'xz', 'rsync', 'find'],
        'tags' => ['archive', 'tar', 'compression', 'backup'],
        'refs' => [
            ['t' => 'GNU tar manual', 'u' => 'https://www.gnu.org/software/tar/manual/'],
            ['t' => 'man 1 tar', 'u' => 'https://man7.org/linux/man-pages/man1/tar.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'zip' => [
        'name' => 'zip',
        'cat' => 'archives',
        'sub' => 'zip',
        'level' => 'beginner',
        'tagline' => 'Create ZIP archives',
        'overview' => [
            '<p><code>zip</code> creates .zip archives — the cross-platform exchange format. Unlike <a href="' . lx_cmd_url('tar') . '">tar</a>, zip compresses each file independently inside a central-indexed container, which is why Windows, macOS and every file manager open it natively.</p>',
            '<p>The key flag is <code>-r</code> (recurse into directories); without it zip archives single files only. The companion reader is <a href="' . lx_cmd_url('unzip') . '">unzip</a>.</p>',
        ],
        'usage' => [
            '<p>Bundle files for Windows/macOS recipients</p>',
            '<p>Create archives of directory trees</p>',
            '<p>Update or add files to existing archives</p>',
            '<p>Encrypt archives with passwords (-e)</p>',
        ],
        'syntax' => 'zip [OPTIONS] ARCHIVE.zip FILES...',
        'params' => [
            ['f' => '-r', 'd' => 'Recurse into directories — required for folders.', 'e' => 'zip -r site.zip public/'],
            ['f' => '-e', 'd' => 'Encrypt with a password (ZipCrypto — see warnings).', 'e' => 'zip -er secret.zip docs/'],
            ['f' => '-9 … -1', 'd' => 'Compression level: 9 slowest/best (default -6), 1 fastest.', 'e' => 'zip -r -9 lib.zip src/'],
            ['f' => '-x PATTERN', 'd' => 'Exclude matching files.', 'e' => 'zip -r a.zip d/ -x "*.log"'],
            ['f' => '-u', 'd' => 'Update: add new/changed files to an existing archive.', 'e' => 'zip -u a.zip new.txt'],
            ['f' => '-s SIZE', 'd' => 'Split into multi-part archives (-s 100m → .z01, .z02…).', 'e' => 'zip -r -s 100m big.zip data/'],
        ],
        'examples' => [
            ['t' => 'The handoff archive', 'c' => 'zip -r report-2026.zip assets/ report.pdf -x "*.DS_Store"', 'o' => [
                '$ zip -r report-2026.zip assets/ report.pdf -x "*.DS_Store"',
                '  adding: assets/ (stored 0%)',
                '  adding: assets/chart.png (deflated 62%)',
                '  adding: report.pdf (deflated 12%)',
            ], 'x' => 'A folder and a file bundled, macOS droppings excluded, with per-file compression ratios reported. The recipient double-clicks on any OS — the whole point of zip.'],
            ['t' => 'Growing an archive over time', 'c' => 'zip -u report-2026.zip assets/new-table.xlsx', 'o' => [
                '$ zip -u report-2026.zip assets/new-table.xlsx',
                '  adding: assets/new-table.xlsx (deflated 71%)',
            ], 'x' => '-u added only the new file to the existing archive — no re-creating from scratch. The natural workflow for accumulating deliverables.'],
        ],
        'mistakes' => [
            ['m' => 'zip folder/ without -r', 'd' => 'zip warns “name not matched” or archives just the directory entry — empty.', 'f' => 'Directories always need -r.'],
            ['m' => 'Trusting zip encryption for real secrets', 'd' => 'Classic ZipCrypto is trivially crackable; the stronger AES (-Z aes) needs compatible unzippers.', 'f' => 'For confidential data, use gpg instead — real encryption, not compatibility-grade obfuscation.'],
        ],
        'warnings' => ['Zip has no Unix permission/ownership preservation by default (-X strips even what it stores) — for Linux-to-Linux transfers, tar preserves what zip drops.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Install with apt install zip / dnf install zip / pacman -S zip (usually alongside unzip).'],
        'related' => ['unzip', 'tar', 'gpg'],
        'tags' => ['zip', 'archive', 'compression', 'windows'],
        'refs' => [
            ['t' => 'man 1 zip (Info-ZIP)', 'u' => 'https://linux.die.net/man/1/zip'],
        ],
        'popular' => true,
        'added' => '2026-09-05',
    ],

    'unzip' => [
        'name' => 'unzip',
        'cat' => 'archives',
        'sub' => 'zip',
        'level' => 'beginner',
        'tagline' => 'Extract and list ZIP archives',
        'overview' => [
            '<p><code>unzip</code> opens .zip files: extracts them, lists their contents (<code>-l</code>), or tests their integrity (<code>-t</code>). It handles password-protected archives and can extract selected members rather than everything.</p>',
        ],
        'usage' => [
            '<p>Extract received .zip archives</p>',
            '<p>List contents before extracting (the preview habit)</p>',
            '<p>Extract specific files from large archives</p>',
            '<p>Test damaged archives (-t)</p>',
        ],
        'syntax' => 'unzip [OPTIONS] ARCHIVE.zip [FILES...] [-d DIR]',
        'params' => [
            ['f' => '-l', 'd' => 'List contents: names, sizes, ratios — no extraction.', 'e' => 'unzip -l a.zip'],
            ['f' => '-d DIR', 'd' => 'Extract into this directory.', 'e' => 'unzip a.zip -d out/'],
            ['f' => '-o', 'd' => 'Overwrite existing files without asking.', 'e' => 'unzip -o a.zip'],
            ['f' => '-t', 'd' => 'Test CRC integrity of every member.', 'e' => 'unzip -t a.zip'],
            ['f' => 'FILES', 'd' => 'Extract only matching members (quoted patterns).', 'e' => 'unzip a.zip "docs/*.pdf"'],
            ['f' => '-P PASS', 'd' => 'Password on the command line (visible in history — prefer the prompt).', 'e' => '(prefer interactive prompt)'],
        ],
        'examples' => [
            ['t' => 'The preview-then-extract flow', 'c' => 'unzip -l archive.zip | head -6; unzip archive.zip -d extracted/', 'o' => [
                '$ unzip -l archive.zip | head -6',
                'Archive:  archive.zip',
                '  Length      Date    Name',
                '---------  ---------- -----',
                '        0  2026-11-15 assets/',
                '    48213  2026-11-15 assets/chart.png',
                '$ unzip archive.zip -d extracted/',
                '   creating: extracted/assets/',
                '  inflating: extracted/assets/chart.png',
            ], 'x' => 'Listing confirmed the structure (a wrapped assets/ folder — no tarbomb), then -d extracted into a clean target. The two-step habit that costs five seconds and saves cleanups.'],
        ],
        'mistakes' => [
            ['m' => 'Extracting into a crowded directory', 'd' => 'Members overwrite same-named files only with -o — but the clutter makes it hard to tell new from old.', 'f' => 'Always -d into a fresh directory.'],
            ['m' => 'Password on the command line', 'd' => '-P pass lands in shell history and process lists.', 'f' => 'Run without -P: unzip prompts interactively.'],
        ],
        'warnings' => ['Zip archives from untrusted sources can contain path-traversal members; modern unzip sanitizes (strips ../) — but keep the preview habit anyway.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Install with apt install unzip / dnf install unzip / pacman -S unzip.'],
        'related' => ['zip', 'tar', '7z'],
        'tags' => ['zip', 'extract', 'unarchive'],
        'refs' => [
            ['t' => 'man 1 unzip (Info-ZIP)', 'u' => 'https://linux.die.net/man/1/unzip'],
        ],
        'popular' => true,
        'added' => '2026-09-05',
    ],

    'gzip' => [
        'name' => 'gzip',
        'cat' => 'archives',
        'sub' => 'gzip',
        'level' => 'beginner',
        'tagline' => 'Compress single files (the .gz standard)',
        'overview' => [
            '<p><code>gzip</code> compresses a single file in place: <code>report.csv</code> becomes <code>report.csv.gz</code> (the original disappears; use <code>-k</code> to keep it). It is the default compression of the web (Content-Encoding: gzip) and of <a href="' . lx_cmd_url('tar') . '">tar</a> -z.</p>',
            '<p>For many files, gzip has no concept of archives — compress a tar bundle instead (tar -czf). Decompression is <a href="' . lx_cmd_url('gunzip') . '">gunzip</a>, or gzip -d.</p>',
        ],
        'usage' => [
            '<p>Shrink large single files (logs, dumps, CSVs)</p>',
            '<p>Compress a tar archive into .tar.gz</p>',
            '<p>Test integrity and measure compression</p>',
        ],
        'syntax' => 'gzip [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-k, --keep', 'd' => 'Keep the original file alongside the .gz.', 'e' => 'gzip -k big.log'],
            ['f' => '-d, --decompress', 'd' => 'Decompress (same as gunzip).', 'e' => 'gzip -d a.gz'],
            ['f' => '-9 … -1', 'd' => 'Level: 9 best/slowest (default 6), 1 fastest.', 'e' => 'gzip -9 dump.sql'],
            ['f' => '-t', 'd' => 'Test integrity without extracting.', 'e' => 'gzip -t a.gz'],
            ['f' => '-l', 'd' => 'List compression stats of a .gz file.', 'e' => 'gzip -l a.gz'],
            ['f' => '-c', 'd' => 'Write to stdout — keeps the source; the pipeline form.', 'e' => 'gzip -c f > f.gz'],
        ],
        'examples' => [
            ['t' => 'In-place log compression', 'c' => 'gzip -9 app.log && ls -lh app.log*', 'o' => [
                '$ ls -lh app.log',
                '-rw-r--r-- 1 user user 214M Nov 15 16:10 app.log',
                '$ gzip -9 app.log',
                '$ ls -lh app.log*',
                '-rw-r--r-- 1 user user 12M Nov 15 16:10 app.log.gz',
            ], 'x' => '214 MB → 12 MB: repetitive text compresses superbly. The original is GONE (that is gzip\'s contract) — -k keeps both, or -c redirects if you need streaming.'],
            ['t' => 'The streaming pattern', 'c' => 'gzip -c huge.csv > archive/huge.csv.gz && ls -lh archive/', 'o' => [
                '$ gzip -c huge.csv > archive/huge.csv.gz',
                '$ ls -lh archive/',
                '-rw-r--r-- 1 user user 3.1G Nov 15 16:12 huge.csv.gz',
            ], 'x' => '-c wrote the compressed stream to stdout while huge.csv stayed untouched — the composable form used inside pipelines and scripts.'],
        ],
        'mistakes' => [
            ['m' => 'gzip on a directory', 'd' => 'gzip compresses only regular files; directories are skipped (with a warning if recursive).', 'f' => 'Bundle first: tar -czf dir.tar.gz dir/, then gzip handles it as one file.'],
            ['m' => 'Expecting the original to survive', 'd' => 'By default gzip REPLACES the file with the .gz.', 'f' => '-k to keep, -c to stream, or plan for the replacement.'],
        ],
        'warnings' => ['A truncated .gz is unrecoverable past the damage point — for long-term archives test with gzip -t after creating, and keep checksums (sha256sum).'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU gzip — preinstalled everywhere.'],
        'related' => ['gunzip', 'tar', 'bzip2', 'xz', 'zcat'],
        'tags' => ['compression', 'gzip', 'gz', 'files'],
        'refs' => [
            ['t' => 'GNU gzip — manual', 'u' => 'https://www.gnu.org/software/gzip/manual/'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'gunzip' => [
        'name' => 'gunzip',
        'cat' => 'archives',
        'sub' => 'gzip',
        'level' => 'beginner',
        'tagline' => 'Decompress .gz files',
        'overview' => [
            '<p><code>gunzip</code> decompresses .gz files in place: <code>data.gz</code> becomes <code>data</code>. It is <code>gzip -d</code> under a clearer name, and it transparently handles files created by gzip, compress and zcat-family tools.</p>',
        ],
        'usage' => [
            '<p>Restore .gz files to their original form</p>',
            '<p>Decompress while keeping the archive (-k)</p>',
        ],
        'syntax' => 'gunzip [OPTIONS] [FILE.gz...]',
        'params' => [
            ['f' => '-k, --keep', 'd' => 'Keep the .gz file after decompressing.', 'e' => 'gunzip -k a.gz'],
            ['f' => '-c', 'd' => 'Write decompressed data to stdout — stream into pipelines.', 'e' => 'gunzip -c a.log.gz | head'],
            ['f' => '-t', 'd' => 'Test integrity only.', 'e' => 'gunzip -t a.gz'],
        ],
        'examples' => [
            ['t' => 'Peek inside without extracting', 'c' => 'gunzip -c app.log.gz | grep ERROR | tail -3', 'o' => [
                '$ gunzip -c app.log.gz | grep ERROR | tail -3',
                '2026-11-15 09:12:44 ERROR connection timeout db-slave',
                '2026-11-15 10:44:03 ERROR pool exhausted',
            ], 'x' => 'The compressed log was never extracted to disk — gunzip streamed it into grep. For pure viewing there is also zcat (identical). The lazy-efficient way to search archives.'],
        ],
        'mistakes' => [
            ['m' => 'gunzip on .tar.gz expecting the tree', 'd' => 'gunzip produces the .tar — you still need tar -xf for the files.', 'f' => 'Skip the middle step: <code>tar -xzf archive.tar.gz</code> does both at once.'],
        ],
        'warnings' => ['Like gzip, gunzip deletes its input (the .gz) by default — use -k to keep.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU gzip — preinstalled everywhere.'],
        'related' => ['gzip', 'tar', 'zcat'],
        'tags' => ['decompression', 'gzip', 'gz'],
        'refs' => [
            ['t' => 'GNU gzip — manual', 'u' => 'https://www.gnu.org/software/gzip/manual/'],
        ],
        'added' => '2026-09-12',
    ],

    'bzip2' => [
        'name' => 'bzip2',
        'cat' => 'archives',
        'sub' => 'bzip2',
        'level' => 'beginner',
        'tagline' => 'Compress files tighter than gzip, slower',
        'overview' => [
            '<p><code>bzip2</code> compresses single files like <a href="' . lx_cmd_url('gzip') . '">gzip</a> but with the Burrows-Wheeler block algorithm: typically 10–20% smaller than gzip at the cost of several times the CPU. Files get the <code>.bz2</code> suffix; tar supports it via <code>-j</code> (.tar.bz2).</p>',
            '<p>The choice is time vs. size: archival storage favors bzip2 (compress once, store long); on-the-fly web compression stays gzip (speed rules). The modern middle ground is <a href="' . lx_cmd_url('xz') . '">xz</a>, which usually beats both.</p>',
        ],
        'usage' => [
            '<p>Archive files where size matters more than speed</p>',
            '<p>Create .tar.bz2 bundles with tar -j</p>',
        ],
        'syntax' => 'bzip2 [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-k, --keep', 'd' => 'Keep the original file.', 'e' => 'bzip2 -k data.sql'],
            ['f' => '-d', 'd' => 'Decompress (same as bunzip2).', 'e' => 'bzip2 -d a.bz2'],
            ['f' => '-9 / -1', 'd' => 'Block size / effort level (default 9).', 'e' => 'bzip2 -9 dump.sql'],
            ['f' => '-t', 'd' => 'Test integrity.', 'e' => 'bzip2 -t a.bz2'],
            ['f' => '-c', 'd' => 'Stream to stdout.', 'e' => 'bzip2 -c f > f.bz2'],
        ],
        'examples' => [
            ['t' => 'The size comparison', 'c' => 'gzip -k -9 dataset.csv && bzip2 -k -9 dataset.csv && ls -lh dataset.csv*', 'o' => [
                '$ ls -lh dataset.csv',
                '-rw-r--r-- 1 user user 512M Nov 15 16:20 dataset.csv',
                '$ gzip -k -9 dataset.csv && bzip2 -k -9 dataset.csv',
                '$ ls -lh dataset.csv*',
                '-rw-r--r-- 1 user user  34M Nov 15 16:21 dataset.csv.bz2',
                '-rw-r--r-- 1 user user 512M Nov 15 16:20 dataset.csv',
                '-rw-r--r-- 1 user user 41M Nov 15 16:20 dataset.csv.gz',
            ], 'x' => 'Same file, same best-effort level: bzip2 saved 7 MB more (~17%) but took noticeably longer. That trade is the entire decision between the two.'],
        ],
        'mistakes' => [
            ['m' => 'bzip2 for web/realtime compression', 'd' => 'The CPU cost makes responses slower for marginal size gains.', 'f' => 'Web and streams: gzip/zstd. Cold storage and distribution archives: bzip2 or xz.'],
        ],
        'warnings' => ['bzip2 is single-threaded by default — use pbzip2 or lbzip2 for parallel compression of large files on multi-core machines.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Preinstalled on virtually all distributions (bzip2 package).'],
        'related' => ['bunzip2', 'gzip', 'xz', 'tar'],
        'tags' => ['compression', 'bzip2', 'bz2'],
        'refs' => [
            ['t' => 'man 1 bzip2', 'u' => 'https://man7.org/linux/man-pages/man1/bzip2.1.html'],
            ['t' => 'bzip2 — official site', 'u' => 'https://sourceware.org/bzip2/'],
        ],
        'added' => '2026-09-22',
    ],

    'bunzip2' => [
        'name' => 'bunzip2',
        'cat' => 'archives',
        'sub' => 'bzip2',
        'level' => 'beginner',
        'tagline' => 'Decompress .bz2 files',
        'overview' => [
            '<p><code>bunzip2</code> restores .bz2 files to their originals — <code>bzip2 -d</code> with a better name. Same in-place contract as the family: the .bz2 disappears (keep it with <code>-k</code>), and <code>-c</code> streams to stdout for pipelines.</p>',
        ],
        'usage' => [
            '<p>Extract .bz2 files</p>',
            '<p>Stream .bz2 content into pipelines without extraction</p>',
        ],
        'syntax' => 'bunzip2 [OPTIONS] [FILE.bz2...]',
        'params' => [
            ['f' => '-k', 'd' => 'Keep the compressed file.', 'e' => 'bunzip2 -k a.bz2'],
            ['f' => '-c', 'd' => 'Write to stdout.', 'e' => 'bunzip2 -c a.bz2 | head'],
            ['f' => '-t', 'd' => 'Test integrity.', 'e' => 'bunzip2 -t a.bz2'],
        ],
        'examples' => [
            ['t' => 'Streaming a compressed log', 'c' => 'bunzip2 -c auth.log.bz2 | grep "Failed password" | wc -l', 'o' => [
                '$ bunzip2 -c auth.log.bz2 | grep "Failed password" | wc -l',
                '1603',
            ], 'x' => 'The count came straight out of the compressed file — no extraction, no doubled disk usage. bzcat is the identical alias.'],
        ],
        'mistakes' => [
            ['m' => 'bunzip2 on .tar.bz2', 'd' => 'It yields the .tar — one more step remains.', 'f' => '<code>tar -xjf bundle.tar.bz2</code> does decompress + untar together.'],
        ],
        'warnings' => ['Family rule: input file is removed on success unless -k.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Preinstalled with bzip2.'],
        'related' => ['bzip2', 'tar', 'bzcat'],
        'tags' => ['decompression', 'bzip2', 'bz2'],
        'refs' => [
            ['t' => 'man 1 bzip2 (covers bunzip2)', 'u' => 'https://man7.org/linux/man-pages/man1/bzip2.1.html'],
        ],
        'added' => '2026-10-02',
    ],

    'xz' => [
        'name' => 'xz',
        'cat' => 'archives',
        'sub' => 'xz',
        'level' => 'intermediate',
        'tagline' => 'High-ratio LZMA2 compression — the source-tarball standard',
        'overview' => [
            '<p><code>xz</code> compresses with LZMA2: usually the best ratio of the classic trio — commonly 30% smaller than gzip — at the price of compression speed and memory. It became the format of Linux kernel tarballs, distro packages (.deb/.rpm payloads) and source releases (.tar.xz).</p>',
            '<p>Decompression is FAST (much faster than compression), which is why xz is asymmetrically ideal: compress once on the distributor\'s machine, decompress everywhere at high speed.</p>',
        ],
        'usage' => [
            '<p>Ship the smallest possible source archives</p>',
            '<p>Create .tar.xz bundles with tar -J</p>',
            '<p>Trade CPU for storage on archival data</p>',
        ],
        'syntax' => 'xz [OPTIONS] [FILE...]',
        'params' => [
            ['f' => '-k, --keep', 'd' => 'Keep the original.', 'e' => 'xz -k data.sql'],
            ['f' => '-d, --decompress', 'd' => 'Decompress (same as unxz).', 'e' => 'xz -d a.xz'],
            ['f' => '-9 … -0', 'd' => 'Preset levels 0–9 (default 6). -9 needs ~700 MB RAM while compressing.', 'e' => 'xz -9 archive.tar'],
            ['f' => '-T N', 'd' => 'Use N threads — parallel compression, huge speedups on big files.', 'e' => 'xz -T0 -9 big.tar'],
            ['f' => '-l', 'd' => 'List info about a .xz file.', 'e' => 'xz -l a.xz'],
            ['f' => '-t', 'd' => 'Test integrity.', 'e' => 'xz -t a.xz'],
        ],
        'examples' => [
            ['t' => 'The distribution archive', 'c' => 'tar -cf - project/ | xz -T0 -9 > project-2.4.tar.xz && ls -lh project-2.4.tar.xz', 'o' => [
                '$ tar -cf - project/ | xz -T0 -9 > project-2.4.tar.xz',
                '$ ls -lh project-2.4.tar.xz',
                '-rw-r--r-- 1 user user 5.7M Nov 15 16:30 project-2.4.tar.xz',
            ], 'x' => 'tar streamed into xz (all cores at level 9) — the pipeline equivalent of tar -cJf. Where gzip gave 8.4 MB, xz gives 5.7 MB for the same tree; decompression stays fast for every downloader.'],
            ['t' => 'Parallel is dramatic', 'c' => 'time xz -9 -T1 big.tar; time xz -9 -T0 big.tar', 'o' => [
                '$ time xz -9 -T1 big.tar',
                'real	1m48.231s',
                '$ time xz -9 -T0 big.tar',
                'real	0m14.620s',
            ], 'x' => 'One thread versus all cores on the same 2 GB tar: 7× faster. Single-threaded xz is the old reputation; -T0 is the modern reality on multi-core machines.'],
        ],
        'mistakes' => [
            ['m' => 'xz -9 on memory-starved boxes', 'd' => 'Level 9 wants hundreds of MB of RAM during compression — containers with tight limits get OOM-killed.', 'f' => 'Use the default -6, or -T0 with lower levels on constrained machines.'],
        ],
        'warnings' => ['In March 2024 the xz upstream was briefly backdoored (CVE-2024-3094) — a reminder that even core tools come from somewhere. Keep systems patched; verify checksums of critical archives.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'xz-utils — preinstalled on all mainstream distributions.'],
        'related' => ['unxz', 'tar', 'gzip', 'bzip2'],
        'tags' => ['compression', 'xz', 'lzma', 'tarball'],
        'refs' => [
            ['t' => 'man 1 xz', 'u' => 'https://man7.org/linux/man-pages/man1/xz.1.html'],
            ['t' => 'XZ Utils — official site', 'u' => 'https://tukaani.org/xz/'],
        ],
        'popular' => true,
        'added' => '2026-09-22',
    ],

    'unxz' => [
        'name' => 'unxz',
        'cat' => 'archives',
        'sub' => 'xz',
        'level' => 'beginner',
        'tagline' => 'Decompress .xz files',
        'overview' => [
            '<p><code>unxz</code> restores .xz files — <code>xz -d</code> under its friendly name. Decompression is the fast side of xz: reading an .xz is quicker than bzip2 by a wide margin, which is exactly why distributors compress with it.</p>',
        ],
        'usage' => [
            '<p>Extract .xz and .tar.xz (via tar -J)</p>',
            '<p>Stream .xz content into pipelines</p>',
        ],
        'syntax' => 'unxz [OPTIONS] [FILE.xz...]',
        'params' => [
            ['f' => '-k', 'd' => 'Keep the .xz file.', 'e' => 'unxz -k a.xz'],
            ['f' => '-c', 'd' => 'Stream to stdout.', 'e' => 'unxz -c a.xz | head'],
            ['f' => '-t', 'd' => 'Test integrity.', 'e' => 'unxz -t a.xz'],
        ],
        'examples' => [
            ['t' => 'Reading a kernel tarball without extracting', 'c' => 'unxz -c linux-6.8.tar.xz | tar -t | head -4', 'o' => [
                '$ unxz -c linux-6.8.tar.xz | tar -t | head -4',
                'linux-6.8/',
                'linux-6.8/COPYING',
                'linux-6.8/README',
                'linux-6.8/Makefile',
            ], 'x' => 'The 140 MB compressed tarball was streamed through both layers and only the first four member names reached the screen — no 1.3 GB of disk touched. The standard way to peek inside huge archives.'],
        ],
        'mistakes' => [
            ['m' => 'unxz on .tar.xz', 'd' => 'Produces the .tar — the tar step remains.', 'f' => '<code>tar -xJf bundle.tar.xz</code> handles both layers at once.'],
        ],
        'warnings' => ['Family rule applies: the .xz is removed on success unless -k.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'xz-utils — preinstalled everywhere.'],
        'related' => ['xz', 'tar', 'zcat'],
        'tags' => ['decompression', 'xz'],
        'refs' => [
            ['t' => 'man 1 xz (covers unxz)', 'u' => 'https://man7.org/linux/man-pages/man1/xz.1.html'],
        ],
        'added' => '2026-10-02',
    ],

    '7z' => [
        'name' => '7z',
        'cat' => 'archives',
        'sub' => '7z',
        'level' => 'intermediate',
        'tagline' => '7-Zip — high compression and every format in one tool',
        'overview' => [
            '<p><code>7z</code> (p7zip/7-Zip) is the universal archiver: it creates its own excellent 7z format and reads (often writes) zip, tar, gzip, bzip2, xz, cab, iso, dmg and dozens more. One tool for every archive you receive — and its 7z format frequently beats zip and gzip in ratio while supporting AES-256 encryption.</p>',
            '<p>Its command grammar differs from Unix tradition: <code>7z a</code> add/create, <code>7z x</code> extract with paths, <code>7z l</code> list, <code>7z t</code> test.</p>',
        ],
        'usage' => [
            '<p>Open archive formats no other tool handles (iso, cab, dmg)</p>',
            '<p>Create compact, optionally encrypted 7z archives</p>',
            '<p>Extract archives with full directory structure preserved</p>',
        ],
        'syntax' => '7z COMMAND [OPTIONS] ARCHIVE [FILES...]',
        'params' => [
            ['f' => 'a (add)', 'd' => 'Create/append to an archive.', 'e' => '7z a bundle.7z dir/'],
            ['f' => 'x (extract)', 'd' => 'Extract with full directory structure.', 'e' => '7z x bundle.7z'],
            ['f' => 'e (extract flat)', 'd' => 'Extract everything into the current directory — no paths.', 'e' => '7z e bundle.7z'],
            ['f' => 'l (list)', 'd' => 'List contents.', 'e' => '7z l bundle.7z'],
            ['f' => 't (test)', 'd' => 'Test integrity.', 'e' => '7z t bundle.7z'],
            ['f' => '-p', 'd' => 'Encrypt with a password (AES-256; add -mhe=on to encrypt file names too).', 'e' => '7z a -p -mhe=on s.7z d/'],
            ['f' => '-mx=9', 'd' => 'Compression level 0–9.', 'e' => '7z a -mx=9 a.7z d/'],
        ],
        'examples' => [
            ['t' => 'The universal reader', 'c' => '7z l installer.cab | head -8', 'o' => [
                '$ 7z l installer.cab',
                'Listing archive: installer.cab',
                '',
                'Date      Time    Attr         Size   Compressed  Name',
                '2026-10-02 10:11:05 .....       20480        10240  drivers/net.cat',
                '2026-10-02 10:11:05 .....      412876      198412  drivers/net.inf',
            ], 'x' => 'A Windows cabinet file — no cabextract needed, 7z just reads it. The same tool opens ISOs, macOS dmg images and RAR (via the non-free codec package).'],
            ['t' => 'A properly encrypted archive', 'c' => '7z a -p -mhe=on -mx=9 client-data.7z reports/', 'o' => [
                '$ 7z a -p -mhe=on -mx=9 client-data.7z reports/',
                '',
                'Enter password (will not be echoed):',
                'Verify password (will not be echoed):',
                'Scanning the drive:',
                '2 folders, 14 files, 4128760 bytes (4 MiB)',
            ], 'x' => 'AES-256 with -mhe=on hiding even the FILE LIST without the password — unlike zip\'s crackable legacy encryption. Sending confidential data to a partner? This is the tool\'s headline feature.'],
        ],
        'mistakes' => [
            ['m' => '7z e flattening directories', 'd' => 'The flat extract dumps every file into one directory — name collisions and chaos.', 'f' => 'Use <code>7z x</code> (with paths) as the default; e only when you truly want everything flat.'],
            ['m' => '7z for Linux permissions', 'd' => 'The 7z format does not store Unix permissions or ownership — executables arrive non-executable.', 'f' => 'Linux-to-Linux transfers: tar. Cross-platform/archival/human handoff: 7z.'],
        ],
        'warnings' => ['Encrypted 7z is only as strong as the password — modern hardware brute-forces weak ones in minutes. Long passphrases, and never reuse them.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Install with apt install p7zip-full / dnf install p7zip / pacman -S 7zip (or 7-zip on newer systems).'],
        'related' => ['tar', 'zip', 'unzip', 'xz'],
        'tags' => ['7z', 'archive', 'compression', 'encryption', 'universal'],
        'refs' => [
            ['t' => '7-Zip — official site', 'u' => 'https://www.7-zip.org/'],
            ['t' => 'man 1 7z (p7zip)', 'u' => 'https://linux.die.net/man/1/7z'],
        ],
        'popular' => true,
        'added' => '2026-09-28',
    ],
];
