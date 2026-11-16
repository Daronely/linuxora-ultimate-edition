<?php
/**
 * LINUXORA — Command docs: 07 Package Management (part 1).
 * apt, apt-get, dpkg, dnf, yum, rpm
 * See the package-manager-landscape guide for the full cross-distro map.
 */

return [

    'apt' => [
        'name' => 'apt',
        'cat' => 'packages',
        'sub' => 'debian-ubuntu',
        'level' => 'beginner',
        'tagline' => 'Package manager for Debian and Ubuntu',
        'overview' => [
            '<p><code>apt</code> is the friendly, modern front-end of the Debian packaging world (Debian, Ubuntu, Mint, Pop!_OS…). It resolves dependencies, downloads from repositories listed in <code>/etc/apt/sources.list*</code>, verifies signatures, and provides search, listing and upgrade workflows in one command.</p>',
            '<p>Since 2014 it is the recommended interface for humans: progress bars, combined commands, sensible defaults. For scripts, the older, output-stable <a href="' . lx_cmd_url('apt-get') . '">apt-get</a> remains the correct choice. The full cross-distro picture is in the <a href="' . lx_guide_url('package-manager-landscape') . '">package manager landscape</a> guide.</p>',
        ],
        'usage' => [
            '<p>Install, update and remove software on Debian/Ubuntu</p>',
            '<p>Search repositories for packages by name or description</p>',
            '<p>Upgrade the whole system</p>',
            '<p>Clean up unused packages and cache</p>',
        ],
        'syntax' => 'apt [OPTIONS] COMMAND',
        'params' => [
            ['f' => 'update', 'd' => 'Refresh the package index from all repositories. Run before install/upgrade.', 'e' => 'sudo apt update'],
            ['f' => 'install PKG', 'd' => 'Install packages (accepts versions like pkg=1.2.3 and .deb file paths).', 'e' => 'sudo apt install htop'],
            ['f' => 'remove PKG', 'd' => 'Remove binaries but keep configuration files.', 'e' => 'sudo apt remove nginx'],
            ['f' => 'purge PKG', 'd' => 'Remove binaries AND system-wide configuration files.', 'e' => 'sudo apt purge nginx'],
            ['f' => 'upgrade', 'd' => 'Upgrade installed packages to newer versions (never removes anything).', 'e' => 'sudo apt upgrade'],
            ['f' => 'full-upgrade', 'd' => 'Like upgrade but may remove packages when dependencies demand it (dist-upgrade).', 'e' => 'sudo apt full-upgrade'],
            ['f' => 'search TERM', 'd' => 'Search names and descriptions of available packages.', 'e' => 'apt search screenshot'],
            ['f' => 'show PKG', 'd' => 'Display details: version, size, dependencies, description.', 'e' => 'apt show nginx'],
            ['f' => 'autoremove', 'd' => 'Delete automatically-installed packages that nothing needs anymore.', 'e' => 'sudo apt autoremove'],
            ['f' => 'list --installed', 'd' => 'List installed (or --upgradable) packages.', 'e' => 'apt list --upgradable'],
        ],
        'examples' => [
            ['t' => 'The install ritual', 'c' => 'sudo apt update && sudo apt install sqlite3', 'o' => [
                '$ sudo apt update && sudo apt install sqlite3',
                'Hit:1 http://archive.ubuntu.com/ubuntu noble InRelease',
                'Reading package lists... Done',
                'Reading package lists... Done',
                'The following NEW packages will be installed:',
                '  sqlite3 libsqlite3-0',
                'Need to get 987 kB of archives.',
                'Setting up sqlite3 (3.45.1-1ubuntu2) ...',
            ], 'x' => 'Two steps, always in this order: refresh the index, then install. apt resolved a dependency (libsqlite3-0), downloaded, verified and configured both packages.'],
            ['t' => 'Search before you install', 'c' => 'apt search "pdf merge" | head -6', 'o' => [
                '$ apt search "pdf merge" | head -6',
                'Sorting... Done',
                'Full Text Search... Done',
                'pdfunite/noble 1:26.4.0-1 amd64',
                '  pdf toolkit (merge, extract pages, rotate, etc.)',
                'qpdf/noble 11.9.1-1ubuntu1 amd64',
                '  tool for transforming PDF files',
            ], 'x' => 'The search covers names AND descriptions — you rarely need to know the binary name in advance. apt show qpdf gives details before committing.'],
        ],
        'mistakes' => [
            ['m' => 'apt install without update first', 'd' => 'The index may be days old — you install stale versions or fail to find brand-new packages.', 'f' => 'Make <code>apt update</code> the unconditional first half of the ritual.'],
            ['m' => 'apt vs apt-get in scripts', 'd' => 'apt\'s output and behavior can change between releases; it even warns “Script is unstable CLI”.', 'f' => 'Humans: apt. Scripts/CI: apt-get (or apt with -qq and pinned versions).'],
        ],
        'warnings' => ['full-upgrade may REMOVE packages to satisfy dependencies — read the summary before pressing Y. Also never interrupt apt mid-install; a half-configured database needs dpkg --configure -a to recover.'],
        'compat' => ['scope' => 'family', 'distros' => ['ubuntu', 'debian'], 'note' => 'Debian family only. Fedora/RHEL use dnf; Arch uses pacman; openSUSE uses zypper.'],
        'related' => ['apt-get', 'dpkg', 'snap', 'flatpak'],
        'tags' => ['packages', 'install', 'debian', 'ubuntu', 'apt'],
        'refs' => [
            ['t' => 'APT — Debian wiki', 'u' => 'https://wiki.debian.org/Apt'],
            ['t' => 'man 8 apt', 'u' => 'https://manpages.debian.org/apt.8.en.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'apt-get' => [
        'name' => 'apt-get',
        'cat' => 'packages',
        'sub' => 'debian-ubuntu',
        'level' => 'intermediate',
        'tagline' => 'The script-stable Debian package workhorse',
        'overview' => [
            '<p><code>apt-get</code> is the classic APT command line — the engine beneath <a href="' . lx_cmd_url('apt') . '">apt</a>. Same operations, minus the polish, plus one crucial property: a <strong>stable, script-friendly interface</strong> that does not change between releases. Dockerfiles, CI pipelines and configuration management tools all speak apt-get.</p>',
            '<p>Its sibling <code>apt-cache</code> handled queries (search, show) before apt merged everything; the pair remains the canonical scripting interface.</p>',
        ],
        'usage' => [
            '<p>Install/update software from scripts, Dockerfiles and CI</p>',
            '<p>Non-interactive installs (-y and DEBIAN_FRONTEND=noninteractive)</p>',
        ],
        'syntax' => 'apt-get [OPTIONS] COMMAND',
        'params' => [
            ['f' => '-y, --assume-yes', 'd' => 'Answer yes to prompts — required for unattended runs.', 'e' => 'sudo apt-get install -y curl'],
            ['f' => '-qq', 'd' => 'Quiet output: errors only.', 'e' => 'apt-get -qq update'],
            ['f' => 'install / remove / purge', 'd' => 'Same semantics as apt.', 'e' => 'sudo apt-get remove nginx'],
            ['f' => '-o Dpkg::Options::=--force-confnew', 'd' => 'In unattended upgrades: overwrite changed config files instead of prompting.', 'e' => 'sudo apt-get -y -o Dpkg::Options::="--force-confnew" upgrade'],
        ],
        'examples' => [
            ['t' => 'The Dockerfile pattern', 'c' => 'apt-get update && apt-get install -y --no-install-recommends nginx', 'o' => [
                'RUN apt-get update \\',
                '    && apt-get install -y --no-install-recommends nginx \\',
                '    && rm -rf /var/lib/apt/lists/*',
            ], 'x' => 'The canonical container install: update, install non-interactively without recommended extras (smaller image), then drop the index cache. Every layer caches correctly because update+install run as one command.'],
        ],
        'mistakes' => [
            ['m' => 'apt-get update alone does not upgrade', 'd' => 'update refreshes METADATA; upgrade installs new versions. The naming is the trap.', 'f' => 'update = index; upgrade = packages. Same distinction as dnf/pacman.'],
        ],
        'warnings' => ['Without -y, apt-get blocks forever waiting for input in scripts/CI — the silent hung-pipeline classic. Pair with DEBIAN_FRONTEND=noninteractive when package postinst scripts prompt.'],
        'compat' => ['scope' => 'family', 'distros' => ['ubuntu', 'debian'], 'note' => 'Debian family. Same ecosystem as apt.'],
        'related' => ['apt', 'dpkg', 'snap'],
        'tags' => ['packages', 'apt', 'scripts', 'debian'],
        'refs' => [
            ['t' => 'man 8 apt-get', 'u' => 'https://manpages.debian.org/apt-get.8.en.html'],
        ],
        'added' => '2026-09-10',
    ],

    'dpkg' => [
        'name' => 'dpkg',
        'cat' => 'packages',
        'sub' => 'debian-ubuntu',
        'level' => 'intermediate',
        'tagline' => 'The low-level .deb package tool',
        'overview' => [
            '<p><code>dpkg</code> is the foundation under <a href="' . lx_cmd_url('apt') . '">apt</a>: it installs, removes and inspects individual <code>.deb</code> files directly — without repositories, without dependency resolution. Give it a file, it installs that file; missing dependencies are your problem (or apt\'s).</p>',
            '<p>Its other face is the database of everything installed: <code>dpkg -l</code> lists all packages with versions, <code>-S</code> answers “which package owns this file?”, and <code>-L</code> lists every file a package installed. apt decides WHAT to install; dpkg knows what is installed and where.</p>',
        ],
        'usage' => [
            '<p>Install a downloaded .deb file directly</p>',
            '<p>List installed packages and versions</p>',
            '<p>Find which package owns a given file</p>',
            '<p>List all files installed by a package</p>',
        ],
        'syntax' => 'dpkg [OPTIONS] ACTION',
        'params' => [
            ['f' => '-i FILE.deb', 'd' => 'Install (or upgrade) a local .deb file.', 'e' => 'sudo dpkg -i app_2.4_amd64.deb'],
            ['f' => '-r PKG / --purge PKG', 'd' => 'Remove package (keep configs) / remove with configs.', 'e' => 'sudo dpkg --purge app'],
            ['f' => '-l [pattern]', 'd' => 'List installed packages (with ii/rc status codes).', 'e' => 'dpkg -l nginx*'],
            ['f' => '-L PKG', 'd' => 'List files installed by a package.', 'e' => 'dpkg -L htop'],
            ['f' => '-S PATH', 'd' => 'Search: which installed package owns this file?', 'e' => 'dpkg -S /usr/bin/curl'],
            ['f' => '--configure -a', 'd' => 'Finish configuring half-installed packages — the recovery command after a broken apt run.', 'e' => 'sudo dpkg --configure -a'],
        ],
        'examples' => [
            ['t' => 'Install a downloaded .deb', 'c' => 'sudo dpkg -i code_1.95.0_amd64.deb', 'o' => [
                '$ sudo dpkg -i code_1.95.0_amd64.deb',
                'Selecting previously unselected package code.',
                'Unpacking code (1.95.0-1731620241) ...',
                'dpkg: dependency problems prevent configuration of code:',
                ' code depends on libglib2.0-0 (>= 2.37.5); however:',
                '  Package libglib2.0-0 is not installed.',
            ], 'x' => 'Exactly the failure dpkg is famous for: it unpacked the file but cannot resolve libglib2.0-0. The fix is the next call: <code>sudo apt -f install</code> lets APT repair the missing dependencies.'],
            ['t' => 'Who owns this file?', 'c' => 'dpkg -S /usr/bin/nc', 'o' => [
                '$ dpkg -S /usr/bin/nc',
                'netcat-openbsd: /usr/bin/nc',
            ], 'x' => 'The binary belongs to netcat-openbsd — now you can apt show it, remove it, or verify it. The forensic complement to dpkg -L.'],
        ],
        'mistakes' => [
            ['m' => 'dpkg -i for repo packages', 'd' => 'dpkg has no repositories — it cannot find or download packages by name, and cannot resolve dependencies.', 'f' => 'By name from repos: apt install. Local .deb file: dpkg -i (or apt install ./file.deb, which resolves deps too).'],
            ['m' => 'Ignoring a failed dpkg -i', 'd' => 'A package left unconfigured breaks every subsequent apt run.', 'f' => 'Repair with <code>sudo apt -f install</code> and <code>sudo dpkg --configure -a</code>.'],
        ],
        'warnings' => ['dpkg -l output includes removed-but-not-purged packages (status rc) — they hold no files, only leftover config. Filter with dpkg -l | grep "^ii" for truly-installed packages.'],
        'compat' => ['scope' => 'family', 'distros' => ['ubuntu', 'debian'], 'note' => 'Debian family. The .deb counterpart of rpm on the Red Hat side.'],
        'related' => ['apt', 'apt-get', 'rpm'],
        'tags' => ['packages', 'deb', 'dpkg', 'install', 'files'],
        'refs' => [
            ['t' => 'man 1 dpkg', 'u' => 'https://manpages.debian.org/dpkg.1.en.html'],
        ],
        'popular' => true,
        'added' => '2026-09-10',
    ],

    'dnf' => [
        'name' => 'dnf',
        'cat' => 'packages',
        'sub' => 'fedora',
        'level' => 'beginner',
        'tagline' => 'Package manager for Fedora and modern RHEL',
        'overview' => [
            '<p><code>dnf</code> (Dandified YUM) is the package manager of Fedora and RHEL 8+/CentOS Stream/Rocky/Alma. It resolves dependencies with the libsolv engine, manages <code>.rpm</code> packages from repositories, keeps a rollback history, and is dramatically faster than its predecessor <a href="' . lx_cmd_url('yum') . '">yum</a> (which it replaced as a symlink).</p>',
            '<p>Its standout feature is <strong>history</strong>: every transaction is recorded and reversible (<code>dnf history undo N</code>) — a system-wide undo for package operations that other managers lack.</p>',
        ],
        'usage' => [
            '<p>Install, update and remove packages on Fedora/RHEL</p>',
            '<p>Search repositories and inspect package info</p>',
            '<p>Undo or replay package transactions (history)</p>',
            '<p>Install third-party repositories (copr, rpmfusion)</p>',
        ],
        'syntax' => 'dnf [OPTIONS] COMMAND',
        'params' => [
            ['f' => 'install PKG', 'd' => 'Install packages (also accepts .rpm file paths and URLs).', 'e' => 'sudo dnf install htop'],
            ['f' => 'remove PKG', 'd' => 'Remove packages and their now-unneeded dependencies.', 'e' => 'sudo dnf remove htop'],
            ['f' => 'upgrade', 'd' => 'Refresh metadata and upgrade all packages (check = download only).', 'e' => 'sudo dnf upgrade'],
            ['f' => 'search TERM', 'd' => 'Search package names and summaries.', 'e' => 'dnf search markdown'],
            ['f' => 'info PKG', 'd' => 'Show package details, version, size, repo.', 'e' => 'dnf info nginx'],
            ['f' => 'history', 'd' => 'List transactions; undo/rollback/redo them by ID.', 'e' => 'sudo dnf history undo 42'],
            ['f' => 'provides FILE', 'd' => 'Which package provides a file or capability (even not installed).', 'e' => 'dnf provides "*/bin/docker"'],
            ['f' => 'autoremove', 'd' => 'Remove orphaned dependencies.', 'e' => 'sudo dnf autoremove'],
        ],
        'examples' => [
            ['t' => 'Install and verify', 'c' => 'sudo dnf install -y neovim && dnf info neovim | head -5', 'o' => [
                '$ sudo dnf install -y neovim',
                'Dependencies resolved.',
                'Installing: neovim  0.10.2-1.fc40  x86_64',
                'Complete!',
                '$ dnf info neovim | head -5',
                'Installed Packages',
                'Name         : neovim',
                'Version      : 0.10.2',
                'From repo    : fedora',
            ], 'x' => 'The “Complete!” line is dnf\'s signature. Dependencies were resolved before anything changed; -y skipped the confirmation for scripting.'],
            ['t' => 'The undo you wish apt had', 'c' => 'sudo dnf history | head -5', 'o' => [
                '$ sudo dnf history | head -5',
                'ID     | Command line            | Date       | Action(s) | Altered',
                '    47 | install neovim          | 2026-11-15 | Install   |    3',
                '    46 | upgrade                 | 2026-11-14 | Upgrade   |   42',
                '    45 | remove foo              | 2026-11-13 | Erase     |    1',
            ], 'x' => 'Every transaction, dated and numbered. <code>sudo dnf history undo 47</code> reverses the neovim install exactly. Package-management time travel, included by default.'],
        ],
        'mistakes' => [
            ['m' => 'dnf update vs upgrade', 'd' => 'On dnf they are synonyms (unlike apt-get where update means refresh-metadata).', 'f' => 'Use upgrade — it does both the metadata refresh and the package upgrade.'],
            ['m' => 'yum on Fedora', 'd' => 'It still works — yum is a compatibility alias for dnf.', 'f' => 'Fine interactively; write dnf in new scripts and docs.'],
        ],
        'warnings' => ['history undo reverts the transaction, but cannot un-run package scripts that did external work (created users, databases). Read the transaction details with dnf history info N first.'],
        'compat' => ['scope' => 'family', 'distros' => ['fedora', 'rhel'], 'note' => 'Fedora and RHEL 8+/clones. Debian/Ubuntu use apt; openSUSE zypper; Arch pacman.'],
        'related' => ['yum', 'rpm', 'apt'],
        'tags' => ['packages', 'fedora', 'rhel', 'rpm', 'dnf'],
        'refs' => [
            ['t' => 'DNF documentation', 'u' => 'https://dnf.readthedocs.io/en/latest/'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'yum' => [
        'name' => 'yum',
        'cat' => 'packages',
        'sub' => 'rhel',
        'level' => 'beginner',
        'tagline' => 'The classic RHEL/CentOS package manager (now an alias for dnf)',
        'overview' => [
            '<p><code>yum</code> (Yellowdog Updater, Modified) managed RPM-based systems for two decades. On RHEL 8+ and modern Fedora it has been replaced by <a href="' . lx_cmd_url('dnf') . '">dnf</a> — <code>yum</code> remains as a compatibility symlink so ten thousand tutorials and scripts keep working.</p>',
            '<p>Learn it for reading legacy systems (CentOS 7 and older still run real yum); write <code>dnf</code> in everything new. The command vocabulary is nearly identical.</p>',
        ],
        'usage' => [
            '<p>Administer CentOS 7 / RHEL 7 and older systems</p>',
            '<p>Maintain legacy scripts that call yum</p>',
        ],
        'syntax' => 'yum [OPTIONS] COMMAND',
        'params' => [
            ['f' => 'install / remove / update', 'd' => 'The same core operations as dnf (update here includes metadata refresh).', 'e' => 'sudo yum install htop'],
            ['f' => 'provides FILE', 'd' => 'Reverse lookup: which package provides a file.', 'e' => 'yum provides "*/bin/htop"'],
            ['f' => 'clean all', 'd' => 'Clear cached metadata — first aid for checksum/mirror errors.', 'e' => 'sudo yum clean all'],
        ],
        'examples' => [
            ['t' => 'On a legacy CentOS 7 box', 'c' => 'sudo yum install -y epel-release && sudo yum install -y htop', 'o' => [
                '$ sudo yum install -y epel-release',
                'Resolving Dependencies',
                'Installed:',
                '  epel-release.noarch 0:7-14',
                '$ sudo yum install -y htop',
                'Installed:',
                '  htop.x86_64 0:2.2.0-3.el7',
                '',
                'Complete!',
            ], 'x' => 'The classic two-step on CentOS 7: the EPEL repository first (where htop lives), then the tool. The same pattern lives on Fedora as dnf install + copr repositories.'],
        ],
        'mistakes' => [
            ['m' => 'yum on RHEL 8+ expecting yum behavior', 'd' => 'It IS dnf — subtle behavioral differences (history, plugins) may surprise deeply legacy scripts.', 'f' => 'Test legacy automation on modern systems; migrate scripts to dnf.'],
        ],
        'warnings' => ['CentOS 7 reached end of life in June 2024 — repositories are archived. Legacy yum boxes are now unpatched security liabilities; plan their retirement.'],
        'compat' => ['scope' => 'family', 'distros' => ['rhel'], 'note' => 'Genuine yum: CentOS/RHEL 7 and older. On RHEL 8+/Fedora it is an alias for dnf.'],
        'related' => ['dnf', 'rpm'],
        'tags' => ['packages', 'yum', 'rhel', 'centos', 'legacy'],
        'refs' => [
            ['t' => 'yum — legacy RHEL docs', 'u' => 'https://docs.redhat.com/en/documentation/red_hat_enterprise_linux/7/html/system_administrators_guide/ch-yum'],
        ],
        'added' => '2026-09-25',
    ],

    'rpm' => [
        'name' => 'rpm',
        'cat' => 'packages',
        'sub' => 'rhel',
        'level' => 'intermediate',
        'tagline' => 'The low-level RPM package tool',
        'overview' => [
            '<p><code>rpm</code> (Red Hat Package Manager) is to <a href="' . lx_cmd_url('dnf') . '">dnf</a> what <a href="' . lx_cmd_url('dpkg') . '">dpkg</a> is to apt: the low-level engine that installs individual <code>.rpm</code> files, maintains the installed-package database, and answers queries — without repositories or dependency resolution.</p>',
            '<p>Its query modes are the reason even dnf users reach for it: <code>-qf</code> (which package owns this file), <code>-ql</code> (what files did it install), <code>-q --changelog</code> (why did this package change). The database lives in /var/lib/rpm.</p>',
        ],
        'usage' => [
            '<p>Install or verify a downloaded .rpm file</p>',
            '<p>Query the installed database (ownership, files, changelogs)</p>',
            '<p>Verify package integrity after installation (-V)</p>',
        ],
        'syntax' => 'rpm [OPTIONS]',
        'params' => [
            ['f' => '-i / -U / -e PKG', 'd' => 'Install / Upgrade (or install) / Erase a package.', 'e' => 'sudo rpm -U app-2.4.rpm'],
            ['f' => '-q PKG', 'd' => 'Query an installed package (version).', 'e' => 'rpm -q nginx'],
            ['f' => '-qf FILE', 'd' => 'Which package owns this file?', 'e' => 'rpm -qf /usr/bin/curl'],
            ['f' => '-ql PKG', 'd' => 'List files installed by the package.', 'e' => 'rpm -ql htop'],
            ['f' => '-qi PKG', 'd' => 'Show package information (version, vendor, summary).', 'e' => 'rpm -qi kernel'],
            ['f' => '-Va', 'd' => 'Verify ALL packages — report files changed since installation (security auditing).', 'e' => 'rpm -Va | head'],
        ],
        'examples' => [
            ['t' => 'Ownership and content queries', 'c' => 'rpm -qf /usr/bin/ssh && rpm -ql openssh-clients | head -5', 'o' => [
                '$ rpm -qf /usr/bin/ssh',
                'openssh-clients-9.6p1-1.fc40.x86_64',
                '$ rpm -ql openssh-clients | head -5',
                '/usr/bin/scp',
                '/usr/bin/sftp',
                '/usr/bin/ssh',
                '/usr/bin/ssh-add',
                '/usr/bin/ssh-keygen',
            ], 'x' => 'The binary belongs to openssh-clients 9.6p1; the file list shows the whole family (scp, sftp, ssh-add…). No network, no repository — pure database lookup.'],
            ['t' => 'Integrity audit', 'c' => 'rpm -V openssh-server', 'o' => [
                '$ rpm -V openssh-server',
                'S.5....T.  c /etc/ssh/sshd_config',
            ], 'x' => 'Verification flags: S = size changed, 5 = MD5 differs, T = mtime differs, c = it is a config file. An admin edited sshd_config — expected. An UNEXPECTED change to a binary here is a compromise indicator.'],
        ],
        'mistakes' => [
            ['m' => 'rpm -i from repo names', 'd' => 'rpm cannot fetch from repositories or resolve dependencies; it fails on missing requirements.', 'f' => 'Repo installs: dnf install (it calls rpm underneath). Local .rpm files: dnf install ./file.rpm works too and resolves deps.'],
            ['m' => 'rpm -i on an installed package', 'd' => 'It errors instead of upgrading.', 'f' => 'Use -U (upgrade or install) or -F (freshen = only if installed).'],
        ],
        'warnings' => ['rpm -Va on a whole system produces legitimate noise (config edits). Focus on binaries and libraries; changes there are what audits care about.'],
        'compat' => ['scope' => 'family', 'distros' => ['fedora', 'rhel'], 'note' => 'All RPM-based distributions (Fedora, RHEL, openSUSE — though zypper drives it there).'],
        'related' => ['dnf', 'yum', 'dpkg'],
        'tags' => ['packages', 'rpm', 'query', 'verify', 'database'],
        'refs' => [
            ['t' => 'man 8 rpm', 'u' => 'https://man7.org/linux/man-pages/man8/rpm.8.html'],
        ],
        'popular' => true,
        'added' => '2026-09-25',
    ],
];
