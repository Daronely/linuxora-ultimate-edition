<?php
/**
 * LINUXORA — Category & subcategory tree.
 * ------------------------------------------------------------------
 * Lightweight structure loaded on every page (sidebar, search, cards).
 * Full command documentation lives in content/commands/<id>.php and is
 * loaded lazily. A command's "home" category is the FIRST category that
 * lists it — later listings are cross-references and are expected.
 */

return [

    /* 01 ------------------------------------------------------------------ */
    'files' => [
        'id' => 'files',
        'num' => '01',
        'name' => 'File & Directory Management',
        'slug' => 'file-directory-management',
        'icon' => 'folder',
        'tagline' => 'Create, copy, move, find and organize everything on disk',
        'description' => '<p>Files and directories are the backbone of a Linux system: configuration, logs, documents, devices and even kernel state are exposed through the filesystem. This category covers the essential toolkit for navigating that tree, creating and destroying entries, copying and moving data, inspecting metadata and tracking down where your disk space went.</p><p>Master these commands first — nearly everything else in Linux builds on top of them. A command line session without <code>ls</code>, <code>cd</code> and <code>cp</code> is nearly impossible.</p>',
        'groups' => [
            ['name' => 'Listing files',        'slug' => 'listing-files',        'blurb' => 'See what a directory contains, with sizes, permissions, timestamps and sorting.', 'commands' => ['ls', 'tree']],
            ['name' => 'Navigating directories','slug' => 'navigating-directories','blurb' => 'Move around the filesystem tree and always know where you are.', 'commands' => ['cd', 'pwd']],
            ['name' => 'Creating files',       'slug' => 'creating-files',       'blurb' => 'Create empty files or update timestamps without opening an editor.', 'commands' => ['touch']],
            ['name' => 'Creating directories', 'slug' => 'creating-directories','blurb' => 'Make folders, including whole nested paths in one step.', 'commands' => ['mkdir']],
            ['name' => 'Copying files',        'slug' => 'copying-files',        'blurb' => 'Duplicate files and entire directory trees, locally or as backups.', 'commands' => ['cp']],
            ['name' => 'Moving files',         'slug' => 'moving-files',         'blurb' => 'Relocate files and directories across the filesystem.', 'commands' => ['mv']],
            ['name' => 'Renaming files',       'slug' => 'renaming-files',       'blurb' => 'Rename in place — on Linux, renaming is just moving within one directory.', 'commands' => ['mv']],
            ['name' => 'Deleting files',       'slug' => 'deleting-files',       'blurb' => 'Remove files and directories. There is no recycle bin — read the warnings.', 'commands' => ['rm', 'rmdir']],
            ['name' => 'Finding files',        'slug' => 'finding-files',        'blurb' => 'Search the filesystem by name, size, type, age or almost any other property.', 'commands' => ['find', 'locate']],
            ['name' => 'File paths',           'slug' => 'file-paths',           'blurb' => 'Extract, normalize and resolve parts of a path.', 'commands' => ['basename', 'dirname', 'realpath', 'readlink']],
            ['name' => 'Hidden files',         'slug' => 'hidden-files',         'blurb' => 'Dotfiles stay invisible by default — reveal them with the right flags.', 'commands' => ['ls', 'find']],
            ['name' => 'File metadata',        'slug' => 'file-metadata',        'blurb' => 'Inspect type, size, timestamps, inode and ownership details.', 'commands' => ['stat', 'file']],
            ['name' => 'Disk usage',           'slug' => 'disk-usage',           'blurb' => 'Measure how much space files and filesystems consume.', 'commands' => ['du', 'df']],
            ['name' => 'Comparing files',      'slug' => 'comparing-files',      'blurb' => 'Find out whether two files differ, and where.', 'commands' => ['cmp', 'diff']],
            ['name' => 'Symbolic & hard links','slug' => 'links',                'blurb' => 'Create aliases to files: symlinks that point by name, hard links that share an inode.', 'commands' => ['ln']],
            ['name' => 'Archives & compression','slug' => 'archives-intro',      'blurb' => 'Bundle and compress — the full toolkit lives in its own category.', 'commands' => ['tar', 'gzip', 'zip']],
        ],
    ],

    /* 02 ------------------------------------------------------------------ */
    'text' => [
        'id' => 'text',
        'num' => '02',
        'name' => 'File Reading & Text Processing',
        'slug' => 'text-processing',
        'icon' => 'file-text',
        'tagline' => 'Read, search, transform and analyze text streams',
        'description' => '<p>On Linux, almost everything is text: configuration files, logs, command output, process lists. The commands in this category are the filters and transformers of the Unix philosophy — small tools that do one thing well and connect through pipes.</p><p>Learning <code>grep</code>, <code>sed</code> and <code>awk</code> is the single biggest productivity jump for anyone working on the command line. Combined with pipes, they replace whole applications for searching, reporting and bulk editing.</p>',
        'groups' => [
            ['name' => 'Reading files',       'slug' => 'reading-files',       'blurb' => 'Print, page or tail file content — from quick peeks to full-screen readers.', 'commands' => ['cat', 'less', 'more', 'head', 'tail', 'nl']],
            ['name' => 'Searching inside files','slug' => 'searching-inside-files','blurb' => 'Find lines that match a pattern, with plain text or regular expressions.', 'commands' => ['grep', 'egrep']],
            ['name' => 'Extracting text',     'slug' => 'extracting-text',     'blurb' => 'Pull out columns, fields and printable strings from any input.', 'commands' => ['cut', 'awk', 'strings']],
            ['name' => 'Editing text',        'slug' => 'editing-text',        'blurb' => 'Stream-edit files with scripted transformations — the sed editor.', 'commands' => ['sed']],
            ['name' => 'Replacing text',      'slug' => 'replacing-text',      'blurb' => 'Substitute patterns across single lines or whole file trees.', 'commands' => ['sed', 'tr']],
            ['name' => 'Sorting',             'slug' => 'sorting',             'blurb' => 'Order lines alphabetically, numerically, by column or in reverse.', 'commands' => ['sort', 'uniq']],
            ['name' => 'Counting',            'slug' => 'counting',            'blurb' => 'Count lines, words, characters and unique occurrences.', 'commands' => ['wc']],
            ['name' => 'Comparing text',      'slug' => 'comparing-text',      'blurb' => 'Byte-level and line-level differences between files.', 'commands' => ['cmp', 'diff', 'join']],
            ['name' => 'Text streams',        'slug' => 'text-streams',        'blurb' => 'Split, merge, duplicate and recombine streams of text.', 'commands' => ['tee', 'paste', 'xargs', 'tr']],
            ['name' => 'Regular expressions', 'slug' => 'regular-expressions', 'blurb' => 'The pattern language shared by grep, sed, awk and many other tools.', 'commands' => ['grep', 'sed', 'awk']],
        ],
    ],

    /* 03 ------------------------------------------------------------------ */
    'permissions' => [
        'id' => 'permissions',
        'num' => '03',
        'name' => 'File Permissions & Ownership',
        'slug' => 'permissions-ownership',
        'icon' => 'lock',
        'tagline' => 'Control who can read, write and execute',
        'description' => '<p>Linux is a multi-user system, and permissions are how it keeps users, services and attackers apart from each other. Every file carries an owner, a group and a set of read/write/execute bits — plus special bits such as SUID, SGID and the sticky bit, and the extended ACL layer for fine-grained access.</p><p>This category explains the model from the ground up and documents the commands that change it. If a script "mysteriously" fails with <em>Permission denied</em>, the answer is almost always here.</p>',
        'groups' => [
            ['name' => 'Understanding permissions', 'slug' => 'understanding-permissions', 'blurb' => 'The rwx model, octal notation and how the kernel decides who may do what.', 'commands' => [], 'articles' => ['linux-permissions']],
            ['name' => 'chmod — change mode',       'slug' => 'chmod', 'blurb' => 'Modify the permission bits of files and directories.', 'commands' => ['chmod']],
            ['name' => 'chown — change owner',      'slug' => 'chown', 'blurb' => 'Transfer ownership of files to another user and/or group.', 'commands' => ['chown']],
            ['name' => 'chgrp — change group',      'slug' => 'chgrp', 'blurb' => 'Change only the group associated with a file.', 'commands' => ['chgrp']],
            ['name' => 'umask',                     'slug' => 'umask', 'blurb' => 'The default-permission mask applied to every new file you create.', 'commands' => ['umask']],
            ['name' => 'SUID, SGID & sticky bit',   'slug' => 'special-bits', 'blurb' => 'The special permission bits: run-as-owner, run-as-group and delete-protection.', 'commands' => [], 'articles' => ['suid-sgid-sticky-bit']],
            ['name' => 'ACL permissions',           'slug' => 'acl', 'blurb' => 'Access Control Lists: per-user and per-group permissions beyond the classic model.', 'commands' => ['getfacl', 'setfacl'], 'articles' => ['acl-guide']],
            ['name' => 'Permission troubleshooting','slug' => 'permission-troubleshooting', 'blurb' => 'A practical method for diagnosing "Permission denied" errors.', 'commands' => ['ls', 'stat', 'chmod', 'chown']],
        ],
    ],

    /* 04 ------------------------------------------------------------------ */
    'transfer' => [
        'id' => 'transfer',
        'num' => '04',
        'name' => 'File Transfer & Synchronization',
        'slug' => 'file-transfer-sync',
        'icon' => 'send',
        'tagline' => 'Move data between machines, safely and efficiently',
        'description' => '<p>Copying data is rarely just <code>cp</code>: sooner or later you need to push files to a server, mirror a directory tree over an unstable link, or download from the web. This category covers local copies, encrypted remote transfer, delta-based synchronization and the classic FTP family.</p><p>The modern workhorses are <code>scp</code>, <code>rsync</code> over SSH and <code>curl</code>/<code>wget</code> for HTTP. The older <code>ftp</code> and <code>lftp</code> tools remain useful for legacy hosts that still speak plain FTP.</p>',
        'groups' => [
            ['name' => 'Local file transfer', 'slug' => 'local-transfer', 'blurb' => 'Copying within one machine — the basics.', 'commands' => ['cp', 'mv']],
            ['name' => 'Secure copy',         'slug' => 'secure-copy',   'blurb' => 'Encrypted one-shot copies over the SSH protocol.', 'commands' => ['scp']],
            ['name' => 'Synchronization',     'slug' => 'synchronization','blurb' => 'Efficient, resumable, delta-transfer mirroring with rsync.', 'commands' => ['rsync']],
            ['name' => 'FTP & SFTP',          'slug' => 'ftp-sftp',      'blurb' => 'Interactive file sessions with remote hosts.', 'commands' => ['sftp', 'ftp', 'lftp']],
            ['name' => 'Network file transfer','slug' => 'network-transfer','blurb' => 'Download and upload over HTTP(S), FTP and dozens of other protocols.', 'commands' => ['curl', 'wget']],
        ],
    ],

    /* 05 ------------------------------------------------------------------ */
    'users' => [
        'id' => 'users',
        'num' => '05',
        'name' => 'User & Group Management',
        'slug' => 'user-group-management',
        'icon' => 'users',
        'tagline' => 'Accounts, groups, passwords and sessions',
        'description' => '<p>Every process on Linux runs as some user, and every file belongs to one. Managing accounts and groups is therefore the foundation of both collaboration and security: who exists, who may become root, who belongs to which team, and who logged in when.</p><p>This category covers the account lifecycle (<code>useradd</code> to <code>userdel</code>), password policy with <code>chage</code>, privilege elevation with <code>su</code> and <code>sudo</code>, and session auditing with <code>who</code> and <code>last</code>.</p>',
        'groups' => [
            ['name' => 'Creating users',   'slug' => 'creating-users',   'blurb' => 'Add accounts with the low-level tool or the friendly Debian wrapper.', 'commands' => ['useradd', 'adduser']],
            ['name' => 'Modifying users',  'slug' => 'modifying-users',  'blurb' => 'Change home directories, shells, groups and account flags.', 'commands' => ['usermod']],
            ['name' => 'Deleting users',   'slug' => 'deleting-users',   'blurb' => 'Remove accounts — and decide what happens to their files.', 'commands' => ['userdel']],
            ['name' => 'Managing groups',  'slug' => 'managing-groups',  'blurb' => 'Create, modify and remove groups used for shared access.', 'commands' => ['groupadd', 'groupmod', 'groupdel']],
            ['name' => 'User identity',    'slug' => 'user-identity',    'blurb' => 'Who am I, which groups do I belong to, and what are my IDs?', 'commands' => ['whoami', 'id', 'groups']],
            ['name' => 'Password management','slug' => 'passwords',      'blurb' => 'Set passwords and enforce expiry policy.', 'commands' => ['passwd', 'chage']],
            ['name' => 'Switching users',  'slug' => 'switching-users',  'blurb' => 'Become another user — or run single commands as root via sudo.', 'commands' => ['su', 'sudo']],
            ['name' => 'Login sessions',   'slug' => 'sessions',         'blurb' => 'See who is logged in and audit the login history.', 'commands' => ['who', 'last', 'login', 'logout']],
        ],
    ],

    /* 06 ------------------------------------------------------------------ */
    'processes' => [
        'id' => 'processes',
        'num' => '06',
        'name' => 'Process Management',
        'slug' => 'process-management',
        'icon' => 'activity',
        'tagline' => 'List, inspect, prioritize and terminate running programs',
        'description' => '<p>A process is a running program: your shell, your editor, the web server, the kernel worker threads. Linux gives you complete visibility and control — you can see exactly what is running, how much CPU and memory it uses, send it signals, suspend it, resume it in the background, or change its priority.</p><p>This category documents the inspection tools (<code>ps</code>, <code>top</code>, <code>htop</code>), the signal-sending family (<code>kill</code>, <code>pkill</code>, <code>killall</code>) and the job-control trio <code>jobs</code>/<code>bg</code>/<code>fg</code> that lets one terminal juggle many tasks.</p>',
        'groups' => [
            ['name' => 'Listing processes', 'slug' => 'listing-processes', 'blurb' => 'Snapshots and live views of everything running on the system.', 'commands' => ['ps', 'top', 'htop']],
            ['name' => 'Finding processes', 'slug' => 'finding-processes', 'blurb' => 'Look up process IDs by name, user or command line.', 'commands' => ['pgrep', 'pidof']],
            ['name' => 'Killing processes', 'slug' => 'killing-processes', 'blurb' => 'Send signals — politely ask a process to exit, or force it.', 'commands' => ['kill', 'pkill', 'killall']],
            ['name' => 'Background processes','slug' => 'background',     'blurb' => 'Suspend jobs and let them keep running behind your prompt.', 'commands' => ['jobs', 'bg', 'nohup']],
            ['name' => 'Foreground processes','slug' => 'foreground',     'blurb' => 'Bring background jobs back into the foreground.', 'commands' => ['fg']],
            ['name' => 'Process priorities','slug' => 'priorities',       'blurb' => 'Influence CPU scheduling with niceness values.', 'commands' => ['nice', 'renice']],
            ['name' => 'Signals',           'slug' => 'signals',          'blurb' => 'The signal concept itself — what SIGTERM, SIGKILL and friends really do.', 'commands' => [], 'articles' => ['signals']],
            ['name' => 'Monitoring',        'slug' => 'monitoring',       'blurb' => 'Repeat commands and measure the time and resources they consume.', 'commands' => ['watch', 'time']],
        ],
    ],

    /* 07 ------------------------------------------------------------------ */
    'packages' => [
        'id' => 'packages',
        'num' => '07',
        'name' => 'Package Management',
        'slug' => 'package-management',
        'icon' => 'package',
        'tagline' => 'Install, update and remove software on every distribution',
        'description' => '<p>Each distribution family ships its own package manager, and knowing which one belongs to which distro is essential when you follow tutorials or move between servers. Debian and Ubuntu use <code>apt</code> on top of <code>.deb</code> packages; Fedora, RHEL and CentOS use <code>dnf</code>/<code>yum</code> with <code>.rpm</code>; Arch uses <code>pacman</code>; openSUSE uses <code>zypper</code>.</p><p>On top of the native managers, <code>flatpak</code> and <code>snap</code> provide distribution-independent, sandboxed applications. This category documents all of them — and explains the landscape.</p>',
        'groups' => [
            ['name' => 'Debian & Ubuntu',   'slug' => 'debian-ubuntu',  'blurb' => 'The APT family and the underlying dpkg.', 'commands' => ['apt', 'apt-get', 'dpkg']],
            ['name' => 'Fedora',            'slug' => 'fedora',         'blurb' => 'DNF — the modern RPM-based manager.', 'commands' => ['dnf']],
            ['name' => 'RHEL & CentOS',     'slug' => 'rhel',           'blurb' => 'The classic yum and the low-level rpm tool.', 'commands' => ['yum', 'rpm']],
            ['name' => 'Arch Linux',        'slug' => 'arch',           'blurb' => 'pacman and the AUR helper yay.', 'commands' => ['pacman', 'yay']],
            ['name' => 'openSUSE',          'slug' => 'opensuse',       'blurb' => 'Zypper and the libzypp stack.', 'commands' => ['zypper']],
            ['name' => 'Universal packages','slug' => 'universal',      'blurb' => 'Distribution-independent, sandboxed application bundles.', 'commands' => ['flatpak', 'snap']],
            ['name' => 'The big picture',   'slug' => 'landscape',      'blurb' => 'Which distro uses which manager — and how the pieces fit together.', 'commands' => [], 'articles' => ['package-manager-landscape']],
        ],
    ],

    /* 08 ------------------------------------------------------------------ */
    'networking' => [
        'id' => 'networking',
        'num' => '08',
        'name' => 'Networking',
        'slug' => 'networking',
        'icon' => 'globe',
        'tagline' => 'Interfaces, addresses, DNS, ports and diagnostics',
        'description' => '<p>Whether you administer a fleet of servers or just wonder why "the internet is down", these are the commands you need. The modern stack centers on <code>ip</code> (from iproute2) and <code>ss</code>, which replaced the legacy <code>ifconfig</code> and <code>netstat</code>; DNS debugging belongs to <code>dig</code>; connectivity testing to <code>ping</code> and <code>mtr</code>.</p><p>Port scanning with <code>nc</code>/<code>nmap</code> and packet capture with <code>tcpdump</code> round out the toolkit for deeper troubleshooting — and for authorized security testing.</p>',
        'groups' => [
            ['name' => 'Network interfaces', 'slug' => 'interfaces',   'blurb' => 'Inspect and configure links — the modern ip command and its legacy counterpart.', 'commands' => ['ip', 'ifconfig', 'ethtool']],
            ['name' => 'IP addresses',       'slug' => 'ip-addresses', 'blurb' => 'Assign, list and remove IPv4/IPv6 addresses.', 'commands' => ['ip']],
            ['name' => 'DNS & name lookup',  'slug' => 'dns',          'blurb' => 'Resolve names, inspect records and debug resolvers.', 'commands' => ['dig', 'nslookup', 'host', 'resolvectl']],
            ['name' => 'Routing',            'slug' => 'routing',      'blurb' => 'Show and manipulate the routing table and trace packet paths.', 'commands' => ['ip', 'traceroute', 'tracepath']],
            ['name' => 'Connectivity testing','slug' => 'connectivity','blurb' => 'The classics: ping a host and combine it with path analysis.', 'commands' => ['ping', 'mtr']],
            ['name' => 'Ports & sockets',    'slug' => 'ports',        'blurb' => 'See which ports are open and who is connected.', 'commands' => ['ss', 'netstat', 'nc', 'nmap']],
            ['name' => 'Downloading',        'slug' => 'downloading',  'blurb' => 'Fetch files from the network — also see the transfer category.', 'commands' => ['curl', 'wget']],
            ['name' => 'Troubleshooting',    'slug' => 'troubleshooting','blurb' => 'Capture packets and watch the wire to find the truth.', 'commands' => ['tcpdump', 'hostname']],
        ],
    ],

    /* 09 ------------------------------------------------------------------ */
    'sysinfo' => [
        'id' => 'sysinfo',
        'num' => '09',
        'name' => 'System Information',
        'slug' => 'system-information',
        'icon' => 'cpu',
        'tagline' => 'Identify the kernel, hardware, CPU, memory and uptime',
        'description' => '<p>Every support conversation, bug report and performance investigation starts with the same questions: what kernel is this, which distribution, how much memory, what CPU? Linux answers all of them on the command line — quickly and without any GUI.</p><p>These commands are read-only and safe to run anywhere. They are also the first tools you will use when writing install docs or diagnosing whether an issue is hardware-specific.</p>',
        'groups' => [
            ['name' => 'Kernel & distribution', 'slug' => 'kernel-info', 'blurb' => 'Kernel version, architecture and the distribution identity.', 'commands' => ['uname', 'hostnamectl']],
            ['name' => 'CPU information',       'slug' => 'cpu-info',    'blurb' => 'Cores, threads, frequencies, flags and virtualization support.', 'commands' => ['lscpu']],
            ['name' => 'Memory information',    'slug' => 'memory-info', 'blurb' => 'RAM and swap usage at a glance.', 'commands' => ['free']],
            ['name' => 'Hardware inventory',    'slug' => 'hardware',    'blurb' => 'Enumerate PCI and USB devices and read the DMI/SMBIOS tables.', 'commands' => ['lspci', 'lsusb', 'dmidecode', 'lsblk']],
            ['name' => 'Uptime & load',         'slug' => 'uptime',      'blurb' => 'How long has the system been up, and how busy is it?', 'commands' => ['uptime']],
            ['name' => 'Architecture & limits', 'slug' => 'arch-limits','blurb' => 'Query architecture and system configuration limits.', 'commands' => ['arch', 'getconf']],
        ],
    ],

    /* 10 ------------------------------------------------------------------ */
    'storage' => [
        'id' => 'storage',
        'num' => '10',
        'name' => 'Disk & Storage Management',
        'slug' => 'disk-storage',
        'icon' => 'hard-drive',
        'tagline' => 'Partition, format, mount and monitor disks and filesystems',
        'description' => '<p>Before a disk can hold files it needs a partition table, a filesystem and a mount point — and afterwards it needs monitoring: space, health and integrity. This category documents that full lifecycle with the classic tools: <code>lsblk</code> and <code>blkid</code> for discovery, <code>fdisk</code> and <code>parted</code> for partitioning, <code>mkfs</code> and <code>fsck</code> for filesystems, <code>mount</code> for attaching them, and <code>smartctl</code> for health checks.</p><p>These are powerful, low-level tools: several of them destroy data instantly and without confirmation. Every page in this category carries prominent warnings — read them before running anything as root.</p>',
        'groups' => [
            ['name' => 'Storage inspection', 'slug' => 'inspection',   'blurb' => 'Discover devices, partitions, filesystems, UUIDs and labels.', 'commands' => ['lsblk', 'blkid', 'df']],
            ['name' => 'Partitioning',       'slug' => 'partitioning', 'blurb' => 'Create and modify partition tables — destructive operations.', 'commands' => ['fdisk', 'parted', 'wipefs']],
            ['name' => 'Filesystems',        'slug' => 'filesystems',  'blurb' => 'Create filesystems (formatting) and check/repair them.', 'commands' => ['mkfs', 'fsck']],
            ['name' => 'Mounting',           'slug' => 'mounting',     'blurb' => 'Attach filesystems to the tree — and detach them safely.', 'commands' => ['mount', 'umount']],
            ['name' => 'Swap',               'slug' => 'swap',         'blurb' => 'Enable and disable swap devices on the fly.', 'commands' => ['swapon', 'swapoff']],
            ['name' => 'Disk health',        'slug' => 'health',       'blurb' => 'Read SMART data to predict failing drives.', 'commands' => ['smartctl']],
        ],
    ],

    /* 11 ------------------------------------------------------------------ */
    'systemd' => [
        'id' => 'systemd',
        'num' => '11',
        'name' => 'Services & Systemd',
        'slug' => 'services-systemd',
        'icon' => 'power',
        'tagline' => 'Start, stop, enable and debug system services',
        'description' => '<p>Systemd is PID 1 on virtually every modern distribution: it starts services in parallel, tracks them, restarts them on failure and logs their output to the journal. Its main interface is <code>systemctl</code>; its log reader is <code>journalctl</code>.</p><p>This category covers daily service management (start/stop/enable/mask), boot-time analysis with <code>systemd-analyze</code>, and the compatibility layer <code>service</code> for older scripts. Logging itself is covered in depth in the Logs category.</p>',
        'groups' => [
            ['name' => 'Managing services',  'slug' => 'managing-services', 'blurb' => 'The systemctl essentials: status, start, stop, restart, enable, mask.', 'commands' => ['systemctl']],
            ['name' => 'Service logs',       'slug' => 'service-logs',      'blurb' => 'Read and filter the systemd journal.', 'commands' => ['journalctl']],
            ['name' => 'Boot management',    'slug' => 'boot',              'blurb' => 'Analyze and speed up the boot sequence; manage system targets.', 'commands' => ['systemd-analyze']],
            ['name' => 'System identity',    'slug' => 'identity',          'blurb' => 'Hostname, time, locale and other system-wide settings.', 'commands' => ['hostnamectl', 'timedatectl']],
            ['name' => 'Legacy init scripts','slug' => 'legacy',            'blurb' => 'The classic service wrapper — still useful on minimal systems.', 'commands' => ['service']],
        ],
    ],

    /* 12 ------------------------------------------------------------------ */
    'logs' => [
        'id' => 'logs',
        'num' => '12',
        'name' => 'Logs & Troubleshooting',
        'slug' => 'logs-troubleshooting',
        'icon' => 'list',
        'tagline' => 'Find out what the system did — and what went wrong',
        'description' => '<p>When something breaks, the logs know why. Modern systems funnel almost everything into the systemd journal (<code>journalctl</code>), while the kernel ring buffer (<code>dmesg</code>), authentication records (<code>last</code>, <code>lastlog</code>) and classic text files under <code>/var/log</code> hold the rest.</p><p>This category documents where each kind of evidence lives and how to query it. Pair it with <code>grep</code>, <code>tail -f</code> and a healthy dose of patience, and almost any Linux problem becomes findable.</p>',
        'groups' => [
            ['name' => 'System logs',    'slug' => 'system-logs',    'blurb' => 'The journal: everything systemd-managed services print.', 'commands' => ['journalctl']],
            ['name' => 'Kernel logs',    'slug' => 'kernel-logs',    'blurb' => 'Hardware detection, driver messages and panics.', 'commands' => ['dmesg']],
            ['name' => 'Authentication', 'slug' => 'auth-logs',      'blurb' => 'Who logged in, when, and from where.', 'commands' => ['last', 'lastlog']],
            ['name' => 'Application logs','slug' => 'app-logs',      'blurb' => 'Writing your own log lines and tailing files live.', 'commands' => ['logger', 'tail']],
            ['name' => 'Debugging',      'slug' => 'debugging',      'blurb' => 'Filtering logs for the lines that matter.', 'commands' => ['grep', 'dmesg']],
        ],
    ],

    /* 13 ------------------------------------------------------------------ */
    'shell' => [
        'id' => 'shell',
        'num' => '13',
        'name' => 'Shell & Terminal',
        'slug' => 'shell-terminal',
        'icon' => 'terminal',
        'tagline' => 'Bash fundamentals: variables, aliases, quoting and pipes',
        'description' => '<p>The shell is the language you speak to Linux. Beyond launching commands, it is a full programming environment: variables and environment, functions and aliases, history and completion, pipes and redirection, wildcards and quoting.</p><p>This category documents the shells themselves (<code>bash</code>, <code>zsh</code>, plain <code>sh</code>), the built-ins you use constantly (<code>echo</code>, <code>export</code>, <code>history</code>, <code>source</code>) and the concept guides that explain the syntax rules every scriptwriter must know.</p>',
        'groups' => [
            ['name' => 'Bash basics',        'slug' => 'bash-basics',    'blurb' => 'The shells: bash, the POSIX sh, and the popular zsh.', 'commands' => ['bash', 'sh', 'zsh']],
            ['name' => 'Shell variables',    'slug' => 'shell-vars',     'blurb' => 'Assign, export and remove variables.', 'commands' => ['export', 'set', 'unset']],
            ['name' => 'Environment variables','slug' => 'environment',  'blurb' => 'Inspect the environment every child process inherits.', 'commands' => ['env', 'printenv']],
            ['name' => 'Aliases',            'slug' => 'aliases',        'blurb' => 'Shortcuts for commands you type a hundred times a day.', 'commands' => ['alias', 'unalias']],
            ['name' => 'Command history',    'slug' => 'history',        'blurb' => 'Recall, search and re-execute previous commands.', 'commands' => ['history']],
            ['name' => 'Sourcing scripts',   'slug' => 'sourcing',       'blurb' => 'Run a script in the current shell — how your profile works.', 'commands' => ['source']],
            ['name' => 'Printing text',      'slug' => 'printing',       'blurb' => 'echo and printf: output text and simple formatting.', 'commands' => ['echo', 'printf']],
            ['name' => 'Command information','slug' => 'command-info',   'blurb' => 'Find out what a command really is and where it lives.', 'commands' => ['type', 'which', 'command']],
            ['name' => 'Evaluation',         'slug' => 'evaluation',     'blurb' => 'Construct and run command lines dynamically.', 'commands' => ['eval']],
            ['name' => 'Pipes & redirection','slug' => 'pipes',          'blurb' => 'Connect commands, capture output and redirect errors.', 'commands' => [], 'articles' => ['pipes-redirection']],
            ['name' => 'Wildcards',          'slug' => 'wildcards',      'blurb' => 'Globbing: *, ?, [] and brace expansion.', 'commands' => [], 'articles' => ['wildcards-globbing']],
            ['name' => 'Quoting',            'slug' => 'quoting',        'blurb' => 'Single vs double quotes vs backslashes — and when it matters.', 'commands' => [], 'articles' => ['shell-quoting']],
            ['name' => 'Exit codes',         'slug' => 'exit-codes',     'blurb' => 'How commands report success or failure to scripts.', 'commands' => [], 'articles' => ['exit-codes']],
        ],
    ],

    /* 14 ------------------------------------------------------------------ */
    'archives' => [
        'id' => 'archives',
        'num' => '14',
        'name' => 'Archive & Compression',
        'slug' => 'archive-compression',
        'icon' => 'archive',
        'tagline' => 'Bundle, compress, extract — tar, zip, gzip, xz and more',
        'description' => '<p>Archiving (bundling many files into one) and compression (making it smaller) are separate steps on Unix: <code>tar</code> bundles, then <code>gzip</code>, <code>bzip2</code> or <code>xz</code> compresses — usually in a single combined command like <code>tar -czf</code>. The ZIP world merges both steps, which is why <code>zip</code>/<code>unzip</code> and <code>7z</code> work differently.</p><p>This category documents every common format: .tar, .tar.gz, .tar.bz2, .tar.xz, .zip and .7z — with the exact flags to create, list, extract and verify each one.</p>',
        'groups' => [
            ['name' => 'TAR',    'slug' => 'tar',    'blurb' => 'The Unix archiver — combined with gzip/bzip2/xz in one command.', 'commands' => ['tar']],
            ['name' => 'ZIP',    'slug' => 'zip',    'blurb' => 'The cross-platform archive format.', 'commands' => ['zip', 'unzip']],
            ['name' => 'GZIP',   'slug' => 'gzip',   'blurb' => 'Fast, everywhere: the .gz default.', 'commands' => ['gzip', 'gunzip']],
            ['name' => 'BZIP2',  'slug' => 'bzip2',  'blurb' => 'Slower than gzip, tighter at compression.', 'commands' => ['bzip2', 'bunzip2']],
            ['name' => 'XZ',     'slug' => 'xz',     'blurb' => 'Modern LZMA2: the best ratio for source tarballs.', 'commands' => ['xz', 'unxz']],
            ['name' => '7-Zip',  'slug' => '7z',     'blurb' => 'The 7z format and p7zip — handles almost everything.', 'commands' => ['7z']],
        ],
    ],

    /* 15 ------------------------------------------------------------------ */
    'security' => [
        'id' => 'security',
        'num' => '15',
        'name' => 'Security & Firewall',
        'slug' => 'security-firewall',
        'icon' => 'shield',
        'tagline' => 'Firewalls, encryption, keys and access control',
        'description' => '<p>Securing a Linux host means controlling the network (firewalls), protecting data at rest and in transit (encryption), managing identity (SSH keys, ACLs) and verifying integrity (signatures, certificates). This category documents the tools for each layer.</p><p><code>ufw</code> and <code>firewalld</code> are the friendly front-ends; <code>iptables</code>/<code>nft</code> are the engines beneath them. <code>gpg</code> handles files and email; <code>openssl</code> handles TLS certificates and keys; the ACL tools provide fine-grained file access.</p>',
        'groups' => [
            ['name' => 'Firewall management', 'slug' => 'firewall',  'blurb' => 'ufw (Debian/Ubuntu), firewalld (RHEL/Fedora) and the raw engines.', 'commands' => ['ufw', 'firewall-cmd', 'iptables', 'nft']],
            ['name' => 'Encryption & signing','slug' => 'encryption','blurb' => 'GnuPG: encrypt, decrypt, sign and verify files.', 'commands' => ['gpg']],
            ['name' => 'Certificates & TLS',  'slug' => 'certificates','blurb' => 'OpenSSL for keys, CSRs, certificates and testing.', 'commands' => ['openssl']],
            ['name' => 'SSH security',        'slug' => 'ssh-security','blurb' => 'Key-based authentication — the single best SSH hardening step.', 'commands' => ['ssh', 'ssh-keygen', 'ssh-copy-id']],
            ['name' => 'Access control lists','slug' => 'acl-security','blurb' => 'Per-user permissions beyond the classic rwx model.', 'commands' => ['getfacl', 'setfacl']],
        ],
    ],

    /* 16 ------------------------------------------------------------------ */
    'ssh' => [
        'id' => 'ssh',
        'num' => '16',
        'name' => 'SSH & Remote Administration',
        'slug' => 'ssh-remote',
        'icon' => 'key',
        'tagline' => 'Secure shells, keys, agents and tunnels',
        'description' => '<p>SSH is the lifeline of remote Linux administration: an encrypted terminal to another machine, plus a secure transport for file copies, tunnels and remote commands. Done right, it is also your strongest authentication layer — key-based login with an agent is both safer and more convenient than passwords.</p><p>This category covers the client family (<code>ssh</code>, <code>ssh-keygen</code>, <code>ssh-copy-id</code>, <code>ssh-agent</code>, <code>ssh-add</code>) and the two guides every admin eventually needs: the client config file and port forwarding.</p>',
        'groups' => [
            ['name' => 'Connecting',      'slug' => 'connecting',  'blurb' => 'Open remote shells and run single commands.', 'commands' => ['ssh']],
            ['name' => 'SSH keys',        'slug' => 'keys',        'blurb' => 'Generate key pairs and install them on servers.', 'commands' => ['ssh-keygen', 'ssh-copy-id']],
            ['name' => 'The SSH agent',   'slug' => 'agent',       'blurb' => 'Keep unlocked keys in memory for the session.', 'commands' => ['ssh-agent', 'ssh-add']],
            ['name' => 'File transfer',   'slug' => 'file-transfer','blurb' => 'Copy files through the SSH protocol.', 'commands' => ['scp', 'sftp']],
            ['name' => 'Client config',   'slug' => 'client-config','blurb' => ' ~/.ssh/config: aliases, identities and per-host options.', 'commands' => [], 'articles' => ['ssh-config']],
            ['name' => 'Tunnels & forwarding','slug' => 'tunneling','blurb' => 'Local and remote port forwarding, SOCKS proxies and jump hosts.', 'commands' => [], 'articles' => ['ssh-tunneling']],
        ],
    ],

    /* 17 ------------------------------------------------------------------ */
    'scheduling' => [
        'id' => 'scheduling',
        'num' => '17',
        'name' => 'Scheduling & Automation',
        'slug' => 'scheduling-automation',
        'icon' => 'calendar',
        'tagline' => 'cron jobs, one-shot at jobs and systemd timers',
        'description' => '<p>Automation is what turns a Linux machine from a tool into an infrastructure: backups at 3 a.m., certificate renewals, log rotation, health checks. The classic answer is <strong>cron</strong>, driven by the five-field crontab syntax; one-shot tasks use <strong>at</strong>; modern systems add <strong>systemd timers</strong> with better logging and dependencies.</p><p>This category documents the tools and includes a full deep-dive on the crontab format, including the special @-strings and common scheduling pitfalls like time zones and missed runs.</p>',
        'groups' => [
            ['name' => 'Cron',           'slug' => 'cron',    'blurb' => 'Recurring jobs with crontab — the five-field format and @-shortcuts.', 'commands' => ['crontab']],
            ['name' => 'One-shot jobs',  'slug' => 'at',      'blurb' => 'Run a command once, at a specific time or when load permits.', 'commands' => ['at', 'batch']],
            ['name' => 'Systemd timers', 'slug' => 'timers',  'blurb' => 'Calendar and monotonic timers integrated with the journal.', 'commands' => ['systemctl']],
            ['name' => 'Cron syntax deep-dive','slug' => 'cron-syntax','blurb' => 'Everything about scheduling expressions, in one place.', 'commands' => [], 'articles' => ['cron-syntax']],
        ],
    ],

    /* 18 ------------------------------------------------------------------ */
    'devtools' => [
        'id' => 'devtools',
        'num' => '18',
        'name' => 'Environment & Development Tools',
        'slug' => 'development-tools',
        'icon' => 'git-branch',
        'tagline' => 'git, compilers, build systems and debuggers',
        'description' => '<p>Linux is the native habitat of software development: the toolchain that builds the kernel builds your projects too. <strong>git</strong> is the version control standard everywhere; <strong>gcc</strong>/<strong>g++</strong> compile C and C++; <strong>make</strong> and <strong>cmake</strong> orchestrate builds; <strong>gdb</strong>, <strong>strace</strong> and <strong>ltrace</strong> look inside running programs.</p><p>This category documents each tool with the everyday invocations you actually use, plus enough background to understand what happens under the hood.</p>',
        'groups' => [
            ['name' => 'Version control', 'slug' => 'git',       'blurb' => 'git: clone, commit, branch, merge, push.', 'commands' => ['git']],
            ['name' => 'Compilers',       'slug' => 'compilers', 'blurb' => 'GCC for C and C++ — warnings, optimization and linking.', 'commands' => ['gcc', 'g++']],
            ['name' => 'Build systems',   'slug' => 'build',     'blurb' => 'make and cmake, plus pkg-config for finding libraries.', 'commands' => ['make', 'cmake', 'pkg-config']],
            ['name' => 'Debugging',       'slug' => 'debugging', 'blurb' => 'gdb for crashes, strace/ltrace for system and library calls.', 'commands' => ['gdb', 'strace', 'ltrace']],
        ],
    ],

    /* 19 ------------------------------------------------------------------ */
    'admin' => [
        'id' => 'admin',
        'num' => '19',
        'name' => 'Linux Administration',
        'slug' => 'linux-administration',
        'icon' => 'settings',
        'tagline' => 'Kernel modules, parameters, limits and the boot process',
        'description' => '<p>System administration goes beyond user tasks into the machinery itself: loading and unloading kernel modules, tuning kernel parameters through <code>sysctl</code>, setting resource limits with <code>ulimit</code>, isolating processes with <code>chroot</code>, and keeping the bootloader healthy with <code>grub-install</code> and <code>update-grub</code>.</p><p>These tools change how the system behaves at a deep level. The guides here explain both the commands and the concepts — including what actually happens between pressing the power button and seeing your login prompt.</p>',
        'groups' => [
            ['name' => 'Kernel modules',    'slug' => 'kernel-modules',  'blurb' => 'Load, list and remove the loadable modules that extend the kernel.', 'commands' => ['modprobe', 'lsmod', 'rmmod']],
            ['name' => 'Kernel parameters', 'slug' => 'sysctl',         'blurb' => 'Read and tune /proc/sys values — networking buffers, swapping behavior and more.', 'commands' => ['sysctl']],
            ['name' => 'Resource limits',   'slug' => 'limits',         'blurb' => 'ulimit: cap files, processes and memory per shell.', 'commands' => ['ulimit']],
            ['name' => 'Change root',       'slug' => 'chroot',         'blurb' => 'Run processes with a different / — rescues and builds.', 'commands' => ['chroot']],
            ['name' => 'Bootloader',        'slug' => 'bootloader',     'blurb' => 'Install GRUB and regenerate its configuration.', 'commands' => ['grub-install', 'update-grub']],
            ['name' => 'The boot process',  'slug' => 'boot-process',   'blurb' => 'From firmware to login: the full sequence explained.', 'commands' => [], 'articles' => ['linux-boot-process']],
        ],
    ],

    /* 20 ------------------------------------------------------------------ */
    'advanced' => [
        'id' => 'advanced',
        'num' => '20',
        'name' => 'Advanced Linux',
        'slug' => 'advanced-linux',
        'icon' => 'zap',
        'tagline' => 'Namespaces, cgroups, capabilities, /proc, /sys and system calls',
        'description' => '<p>Beneath the everyday commands sits the machinery that makes Linux Linux: the virtual filesystems <code>/proc</code> and <code>/sys</code> that expose kernel state, file descriptors that unify files, pipes and sockets, signals, namespaces and cgroups that build containers, capabilities that split root into pieces, and the system calls every program ultimately makes.</p><p>This category is for the curious and the ambitious: the material here turns a Linux user into a Linux expert. Each concept guide includes hands-on commands you can safely try on your own machine.</p>',
        'groups' => [
            ['name' => 'Pipes & FIFOs',       'slug' => 'pipes-fifos',   'blurb' => 'Anonymous pipes and named pipes (mkfifo).', 'commands' => ['mkfifo'], 'articles' => ['pipes-fifos']],
            ['name' => 'Signals',             'slug' => 'signals',       'blurb' => 'The kernel-to-process messaging system.', 'commands' => [], 'articles' => ['signals']],
            ['name' => 'File descriptors',    'slug' => 'file-descriptors','blurb' => 'The integer handles behind every open file, pipe and socket.', 'commands' => [], 'articles' => ['file-descriptors']],
            ['name' => 'The /proc filesystem','slug' => 'proc',          'blurb' => 'Process and kernel state as virtual files.', 'commands' => [], 'articles' => ['proc-filesystem']],
            ['name' => 'The /sys filesystem', 'slug' => 'sys',           'blurb' => 'Devices, drivers and their tunables.', 'commands' => [], 'articles' => ['sys-filesystem']],
            ['name' => 'Namespaces',          'slug' => 'namespaces',    'blurb' => 'PID, network, mount and user isolation — the core of containers.', 'commands' => ['unshare', 'nsenter'], 'articles' => ['namespaces']],
            ['name' => 'Control groups',      'slug' => 'cgroups',       'blurb' => 'Group processes and limit their CPU, memory and I/O.', 'commands' => [], 'articles' => ['cgroups']],
            ['name' => 'Capabilities',        'slug' => 'capabilities',  'blurb' => 'Fine-grained privileges: let a program bind port 443 without root.', 'commands' => ['getcap', 'setcap'], 'articles' => ['capabilities']],
            ['name' => 'System calls',        'slug' => 'system-calls',  'blurb' => 'The API between user space and the kernel.', 'commands' => ['strace'], 'articles' => ['system-calls']],
        ],
    ],
];
