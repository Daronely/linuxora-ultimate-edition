<?php
/**
 * LINUXORA — Command docs: 03 File Permissions & Ownership.
 * chmod, chown, chgrp, umask, getfacl, setfacl
 * Concept guides for this category: linux-permissions, suid-sgid-sticky-bit, acl-guide.
 */

return [

    'chmod' => [
        'name' => 'chmod',
        'cat' => 'permissions',
        'sub' => 'chmod',
        'level' => 'beginner',
        'tagline' => 'Change file and directory permissions',
        'overview' => [
            '<p><code>chmod</code> (change mode) modifies the permission bits that control who may read, write and execute a file. Two syntaxes exist: <strong>octal</strong> (<code>chmod 755 script.sh</code>) sets absolute permissions, while <strong>symbolic</strong> (<code>chmod u+x script.sh</code>) changes only the named bits and leaves the rest alone.</p>',
            '<p>Symbolic targets: <code>u</code> owner, <code>g</code> group, <code>o</code> others, <code>a</code> all; operators <code>+</code> add, <code>-</code> remove, <code>=</code> set exactly; and the special bits <code>s</code> (SUID/SGID) and <code>t</code> (sticky) are modified the same way. The underlying model is explained in the <a href="' . lx_guide_url('linux-permissions') . '">permissions guide</a>.</p>',
        ],
        'usage' => [
            '<p>Make a script executable</p>',
            '<p>Lock down private files (keys, credentials) to owner-only</p>',
            '<p>Set group access for team directories</p>',
            '<p>Grant or remove execute permission selectively</p>',
            '<p>Apply SUID/SGID/sticky bits (see the special-bits guide)</p>',
        ],
        'syntax' => 'chmod [OPTIONS] MODE[,MODE]... FILE...',
        'params' => [
            ['f' => 'Octal (755, 640, 600)', 'd' => 'Absolute mode: three (or four, with special bits) digits — owner, group, others. r=4, w=2, x=1.', 'e' => 'chmod 600 key.pem'],
            ['f' => 'u+x / g-w / o=r', 'd' => 'Symbolic: for user add execute; from group remove write; set others to read-only.', 'e' => 'chmod u+x run.sh'],
            ['f' => '-R, --recursive', 'd' => 'Apply to directories and everything inside them.', 'e' => 'chmod -R g+rX docs/'],
            ['f' => 'X (capital)', 'd' => 'Execute only for directories and files that are already executable somewhere — the safe recursive companion.', 'e' => 'chmod -R a+rX site/'],
            ['f' => '--reference=FILE', 'd' => 'Copy the mode from another file instead of specifying one.', 'e' => 'chmod --reference=a b'],
            ['f' => '-v / -c', 'd' => 'Verbose / changed-only reporting.', 'e' => 'chmod -cR u+w ~/bin'],
        ],
        'examples' => [
            ['t' => 'Make a script runnable', 'c' => 'chmod u+x deploy.sh && ls -l deploy.sh', 'o' => [
                '$ chmod u+x deploy.sh',
                '$ ls -l deploy.sh',
                '-rwxr--r-- 1 user user 512 Nov 15 13:02 deploy.sh',
            ], 'x' => 'Only the owner\'s triplet changed: r-- became rwx (the x was added, nothing else touched). Compare with chmod 755, which would rewrite all three triplets.'],
            ['t' => 'The SSH key rule', 'c' => 'chmod 600 ~/.ssh/id_ed25519 && chmod 700 ~/.ssh', 'o' => [
                '$ chmod 600 ~/.ssh/id_ed25519',
                '$ chmod 700 ~/.ssh',
                '$ ls -l ~/.ssh/id_ed25519',
                '-rw------- 1 user user 419 Nov 15 12:30 id_ed25519',
            ], 'x' => 'Private keys must be owner-only, and the .ssh directory must not be group/world-accessible — sshd silently REFUSES keys with looser modes. “Bad permissions” is the #1 SSH failure.'],
            ['t' => 'The recursive safety pattern', 'c' => 'chmod -R a+rX public/', 'o' => [
                '$ chmod -R a+rX public/',
            ], 'x' => 'Everyone can read, and X — not x — grants execute only to directories (so people can enter them) and to files already executable. A plain -R a+rx would mark every text file executable.'],
        ],
        'mistakes' => [
            ['m' => 'chmod 777 “to make it work”', 'd' => 'World-writable files let any user (or exploited process) modify them — on system paths this is a security hole, not a fix.', 'f' => 'Find the actual failing permission (often the directory, or ownership — see chown). 755 for shared executables, 644 for data, 600 for secrets.'],
            ['m' => 'chmod -R with x on everything', 'd' => 'Recursively adding x marks documents and images executable.', 'f' => 'Use capital X: <code>chmod -R a+rX dir</code>.'],
            ['m' => 'Changing the wrong file\'s mode', 'd' => 'The parent directory\'s x bit, not the file\'s bits, is often what blocks access.', 'f' => 'Check <code>ls -ld dir</code>; the path must be traversable at every level.'],
        ],
        'warnings' => ['chmod -R as root on system directories (/usr, /etc) with a wrong mode can render the system unbootable or insecure — measure twice. Also remember only the owner (or root) may chmod a file, no matter what its current bits say.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['chown', 'chgrp', 'umask', 'getfacl', 'ls'],
        'tags' => ['permissions', 'mode', 'execute', 'security'],
        'refs' => [
            ['t' => 'GNU coreutils manual — chmod invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/chmod-invocation.html'],
            ['t' => 'man 1 chmod', 'u' => 'https://man7.org/linux/man-pages/man1/chmod.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'chown' => [
        'name' => 'chown',
        'cat' => 'permissions',
        'sub' => 'chown',
        'level' => 'beginner',
        'tagline' => 'Change file owner and group',
        'overview' => [
            '<p><code>chown</code> (change owner) transfers ownership of files to another user, another group, or both: <code>chown user:group file</code>. Ownership determines whose permission triplet applies — so after moving files as root or handing a project to a colleague, chown is the step that makes permissions meaningful again.</p>',
            '<p>Only root may give a file away (a normal user cannot even donate to a friend — this prevents laundering file permissions). Changing the group alone is allowed for a file\'s owner if they belong to the target group — that case is also <a href="' . lx_cmd_url('chgrp') . '">chgrp</a>.</p>',
        ],
        'usage' => [
            '<p>Hand a directory tree to the service account that runs it</p>',
            '<p>Fix ownership after extracting an archive as root</p>',
            '<p>Change owner and group in one command</p>',
            '<p>Transfer files when a user leaves a team</p>',
        ],
        'syntax' => 'chown [OPTIONS] [OWNER][:[GROUP]] FILE...',
        'params' => [
            ['f' => 'user:group', 'd' => 'Set both owner and group.', 'e' => 'sudo chown www-data:www-data -R /var/www'],
            ['f' => 'user', 'd' => 'Set owner only, group unchanged.', 'e' => 'sudo chown alice file'],
            ['f' => ':group', 'd' => 'Set group only (chgrp equivalent).', 'e' => 'sudo chown :devs file'],
            ['f' => 'user:', 'd' => 'Set owner and make the group the user\'s login group.', 'e' => 'chown alice: file'],
            ['f' => '-R, --recursive', 'd' => 'Apply to the entire tree.', 'e' => 'sudo chown -R user: /home/user'],
            ['f' => '-h, --no-dereference', 'd' => 'Change the symlink itself, not its target (default when recursing).', 'e' => 'chown -h user link'],
            ['f' => '--reference=FILE', 'd' => 'Copy ownership from another file.', 'e' => 'chown --reference=a b'],
        ],
        'examples' => [
            ['t' => 'Give the web server its files', 'c' => 'sudo chown -R www-data:www-data /var/www/html && ls -ld /var/www/html', 'o' => [
                '$ sudo chown -R www-data:www-data /var/www/html',
                '$ ls -ld /var/www/html',
                'drwxr-xr-x 2 www-data www-data 4096 Nov 15 13:10 /var/www/html',
            ], 'x' => 'The web server user now owns the tree — uploads work, and your own account can no longer accidentally break it (by default). The classic post-deploy step.'],
            ['t' => 'Repair a root-extracted archive', 'c' => 'sudo chown -R user: ~/projects/app && ls -l ~/projects/app | head -3', 'o' => [
                '$ sudo chown -R user: ~/projects/app',
                '$ ls -l ~/projects/app | head -3',
                '-rw-r--r-- 1 user user 1204 Nov 15 13:12 README.md',
                'drwxr-xr-x 3 user user 4096 Nov 15 13:12 src',
            ], 'x' => 'The form “user:” sets the owner and makes the group the user\'s primary group — the quick way to normalize a whole tree you accidentally created as root.'],
        ],
        'mistakes' => [
            ['m' => 'chown as a normal user', 'd' => '“Operation not permitted” — regular users cannot change ownership, even of their own files.', 'f' => 'Use sudo. If you only need the group changed and you are a member of the target group, chgrp works without root.'],
            ['m' => 'chown -R following symlinks', 'd' => 'A symlink in the tree can drag the change outside the target directory.', 'f' => 'GNU chown -R does not follow symlinks by default — but verify before mixing in -H/-L options.'],
        ],
        'warnings' => ['Recursive chown on the wrong path (a typo\'d / instead of /srv) reassigns the entire filesystem — always re-read the path before Enter. Only root can chown; that power needs the matching care.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['chgrp', 'chmod', 'ls', 'usermod'],
        'tags' => ['ownership', 'user', 'group', 'permissions'],
        'refs' => [
            ['t' => 'GNU coreutils manual — chown invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/chown-invocation.html'],
            ['t' => 'man 1 chown', 'u' => 'https://man7.org/linux/man-pages/man1/chown.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-03',
    ],

    'chgrp' => [
        'name' => 'chgrp',
        'cat' => 'permissions',
        'sub' => 'chgrp',
        'level' => 'beginner',
        'tagline' => 'Change the group of a file',
        'overview' => [
            '<p><code>chgrp</code> changes only the group associated with a file — the second triplet in its permissions. Unlike <a href="' . lx_cmd_url('chown') . '">chown</a>, chgrp needs no root: a file\'s owner may re-group their own files, provided they are a member of the target group.</p>',
            '<p>Group permissions are how Linux models teams: put analysts in the <code>analysts</code> group, chgrp the shared folder to it, and chmod g+rw — the whole team collaborates while everyone else stays out.</p>',
        ],
        'usage' => [
            '<p>Assign shared files to a team group</p>',
            '<p>Change group ownership without root where allowed</p>',
            '<p>Prepare directories for SGID inheritance</p>',
        ],
        'syntax' => 'chgrp [OPTIONS] GROUP FILE...',
        'params' => [
            ['f' => '-R, --recursive', 'd' => 'Apply to the tree.', 'e' => 'chgrp -R devs ~/shared'],
            ['f' => '-h', 'd' => 'Affect symlinks themselves, not targets.', 'e' => 'chgrp -h devs link'],
            ['f' => '--reference=FILE', 'd' => 'Copy the group from another file.', 'e' => 'chgrp --reference=a b'],
        ],
        'examples' => [
            ['t' => 'A team folder, step by step', 'c' => 'sudo chgrp -R analysts /srv/reports && sudo chmod -R g+rwX /srv/reports | true; ls -ld /srv/reports', 'o' => [
                '$ sudo chgrp -R analysts /srv/reports',
                '$ sudo chmod -R g+rwX /srv/reports',
                '$ ls -ld /srv/reports',
                'drwxrwxr-x 2 user analysts 4096 Nov 15 13:20 /srv/reports',
            ], 'x' => 'chgrp assigned the group; chmod then gave group members read/write (X adds directory-execute only). Note the owner stayed unchanged — chgrp touches exactly one field.'],
        ],
        'mistakes' => [
            ['m' => 'chgrp to a group you are not in', 'd' => 'As non-root: “Operation not permitted” — otherwise you could grant yourself access to anything by borrowing groups.', 'f' => 'Check <code>id</code> first; use sudo for groups you legitimately administer.'],
        ],
        'warnings' => ['Group changes only matter together with group permissions — after chgrp, verify the g-triplet actually grants the intended access (ls -l).'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['chown', 'chmod', 'groups', 'groupadd'],
        'tags' => ['group', 'ownership', 'team', 'permissions'],
        'refs' => [
            ['t' => 'GNU coreutils manual — chgrp invocation', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/chgrp-invocation.html'],
        ],
        'added' => '2026-09-10',
    ],

    'umask' => [
        'name' => 'umask',
        'cat' => 'permissions',
        'sub' => 'umask',
        'level' => 'intermediate',
        'tagline' => 'Set default permissions for new files',
        'overview' => [
            '<p><code>umask</code> is a shell setting (a builtin, not a program) that masks bits OFF every new file and directory you create. The kernel proposes 666 for files and 777 for directories; the umask removes bits from those proposals. A umask of 022 therefore yields files of 644 (rw-r--r--) and directories of 755.</p>',
            '<p>It answers the recurring question “why are my new files always exactly this mode?” — and its flip side: tightening your defaults. A umask of 077 makes everything you create private by default, which is what security-conscious multi-user environments configure.</p>',
        ],
        'usage' => [
            '<p>Understand why new files get the permissions they do</p>',
            '<p>Make all new files private by default (umask 077)</p>',
            '<p>Tighten defaults in shared team environments</p>',
            '<p>Set a per-service umask in systemd units</p>',
        ],
        'syntax' => 'umask [-S] `MASK`',
        'params' => [
            ['f' => '(no args)', 'd' => 'Print the current mask in octal.', 'e' => 'umask'],
            ['f' => '-S, --symbolic', 'd' => 'Print what the mask GRANTS (the complement) — often easier to read.', 'e' => 'umask -S'],
            ['f' => 'MASK', 'd' => 'Set a new mask, e.g. 077 or 027.', 'e' => 'umask 077'],
        ],
        'examples' => [
            ['t' => 'Read your current defaults', 'c' => 'umask && umask -S && touch demo && ls -l demo && mkdir d && ls -ld d', 'o' => [
                '$ umask',
                '0002',
                '$ umask -S',
                'u=rwx,g=rx,o=rx',
                '$ touch demo && ls -l demo',
                '-rw-rw-r-- 1 user user 0 Nov 15 13:30 demo',
                '$ mkdir d && ls -ld d',
                'drwxrwxr-x 2 user user 4096 Nov 15 13:30 d',
            ], 'x' => 'umask 0002: files get 666&minus;002 = 664 (group-writable — the “user private groups” default on many distros); directories get 777&minus;002 = 775. -S shows the granted bits directly.'],
            ['t' => 'Private-by-default session', 'c' => 'umask 077 && touch secret.txt && ls -l secret.txt', 'o' => [
                '$ umask 077',
                '$ touch secret.txt',
                '$ ls -l secret.txt',
                '-rw------- 1 user user 0 Nov 15 13:31 secret.txt',
            ], 'x' => 'Now every new file is 600 and every directory 700 — nobody but you (and root) can even look. Put umask 077 in ~/.bashrc to make it permanent for your account.'],
        ],
        'mistakes' => [
            ['m' => 'Thinking umask grants permissions', 'd' => 'The mask only REMOVES bits — umask 777 creates files with mode 000, not 777.', 'f' => 'Compute the result as proposal minus mask: files 666−mask, directories 777−mask.'],
            ['m' => 'Expecting umask to affect existing files', 'd' => 'It applies only at creation time.', 'f' => 'Change existing modes with chmod; umask only shapes the future.'],
        ],
        'warnings' => ['umask is per-process and inherited: a service started by systemd gets the umask from its unit file (UMask= line) — different daemons can have different defaults on the same machine.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'A POSIX shell builtin — identical everywhere.'],
        'related' => ['chmod', 'mkdir', 'touch', 'bash'],
        'tags' => ['umask', 'defaults', 'permissions', 'creation'],
        'refs' => [
            ['t' => 'GNU Bash manual — umask builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
            ['t' => 'umask — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Umask'],
        ],
        'added' => '2026-09-10',
    ],

    'getfacl' => [
        'name' => 'getfacl',
        'cat' => 'permissions',
        'sub' => 'acl',
        'level' => 'intermediate',
        'tagline' => 'Display file access control lists',
        'overview' => [
            '<p><code>getfacl</code> prints the full ACL of files or directories: the classic owner/group/other triplets plus any named users and groups with their individual permissions, and the effective-rights mask. When <code>ls -l</code> shows a trailing <code>+</code>, getfacl is the tool that explains the rest of the story.</p>',
            '<p>Its output is deliberately re-usable: it doubles as <em>input</em> to <a href="' . lx_cmd_url('setfacl') . '">setfacl</a> --restore, so getfacl can back up a permission state and re-apply it later — a poor man\'s permissions snapshot.</p>',
        ],
        'usage' => [
            '<p>Inspect the complete access rules on a file</p>',
            '<p>Audit who really can read a sensitive directory</p>',
            '<p>Back up ACLs before changing them</p>',
        ],
        'syntax' => 'getfacl [OPTIONS] FILE...',
        'params' => [
            ['f' => '-R, --recursive', 'd' => 'Read ACLs of entire trees.', 'e' => 'getfacl -R /srv'],
            ['f' => '--omit-header', 'd' => 'Skip the # file:/# owner: comment lines — clean diffs.', 'e' => 'getfacl --omit-header f'],
            ['f' => '--absolute-names', 'd' => 'Keep leading slashes in paths (stripped by default to keep output restorable).', 'e' => 'getfacl --absolute-names /etc'],
        ],
        'examples' => [
            ['t' => 'The complete permission story', 'c' => 'getfacl /srv/report.md', 'o' => [
                '$ getfacl /srv/report.md',
                '# file: srv/report.md',
                '# owner: user',
                '# group: analysts',
                'user::rw-',
                'user:alice:rw-',
                'group::r--',
                'mask::rw-',
                'other::r--',
            ], 'x' => 'The classic triplets (user::, group::, other::) plus one named entry: user alice with rw. The mask caps named entries at rw. ls -l alone could never show alice\'s grant.'],
            ['t' => 'Snapshot a tree’s ACLs', 'c' => 'getfacl -R /srv > srv-acls.txt', 'o' => [
                '$ getfacl -R /srv > srv-acls.txt',
                '$ wc -l srv-acls.txt',
                '214 srv-acls.txt',
            ], 'x' => 'A complete, restorable record of every ACL in the tree. Restore later with <code>setfacl --restore=srv-acls.txt</code> — the standard backup step before permission experiments.'],
        ],
        'mistakes' => [
            ['m' => 'Reading ls -l for ACL-protected files', 'd' => 'ls collapses the ACL into the group bits, which the mask distorts — what you see is not what applies.', 'f' => 'When ls shows a +, switch to getfacl for the truth.'],
        ],
        'warnings' => ['getfacl output includes comment headers with paths and owners — use --omit-header when diffing, or snapshots of identical trees will look different.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'From the acl package: preinstalled on most distros; otherwise sudo apt install acl / dnf install acl / pacman -S acl.'],
        'related' => ['setfacl', 'chmod', 'ls', 'chown'],
        'tags' => ['acl', 'inspect', 'permissions', 'audit'],
        'refs' => [
            ['t' => 'man 1 getfacl', 'u' => 'https://man7.org/linux/man-pages/man1/getfacl.1.html'],
            ['t' => 'Access Control Lists — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Access_Control_Lists'],
        ],
        'added' => '2026-09-22',
    ],

    'setfacl' => [
        'name' => 'setfacl',
        'cat' => 'permissions',
        'sub' => 'acl',
        'level' => 'intermediate',
        'tagline' => 'Modify file access control lists',
        'overview' => [
            '<p><code>setfacl</code> edits ACLs: grant a specific user or group access to one file, set default ACLs that a directory passes to every new file, or strip the ACL back to the classic model. Entries use the grammar <code>type:name:perms</code> — <code>u:alice:rw</code>, <code>g:ci:r</code>, <code>m::r</code> for the mask.</p>',
            '<p>It is the surgical alternative to loosening group permissions or copying files around: “this one collaborator needs write access to this one document” becomes one command with zero collateral.</p>',
        ],
        'usage' => [
            '<p>Grant one user or group access to specific files</p>',
            '<p>Set default ACLs so new files inherit team access</p>',
            '<p>Remove individual entries or wipe ACLs entirely</p>',
            '<p>Restore a saved ACL snapshot (from getfacl)</p>',
        ],
        'syntax' => 'setfacl [OPTIONS] ACL_ENTRY FILE...',
        'params' => [
            ['f' => '-m, --modify', 'd' => 'Add or update entries: u:USER:PERMS, g:GROUP:PERMS, o:PERMS, m:PERMS (mask).', 'e' => 'setfacl -m u:alice:rw file'],
            ['f' => '-x, --remove', 'd' => 'Remove specific entries by name.', 'e' => 'setfacl -x u:alice file'],
            ['f' => '-b, --remove-all', 'd' => 'Wipe all extended entries — back to plain owner/group/other.', 'e' => 'setfacl -b file'],
            ['f' => '-R, --recursive', 'd' => 'Apply to trees.', 'e' => 'setfacl -R -m g:devs:rwX /srv'],
            ['f' => '-d, --default', 'd' => 'Set the DEFAULT ACL of a directory — inherited by everything created inside.', 'e' => 'setfacl -d -m g:devs:rw /srv'],
            ['f' => '--restore=FILE', 'd' => 'Apply an ACL snapshot produced by getfacl.', 'e' => 'setfacl --restore=acls.txt'],
        ],
        'examples' => [
            ['t' => 'One user, one file, write access', 'c' => 'setfacl -m u:alice:rw /srv/report.md && getfacl /srv/report.md | grep alice', 'o' => [
                '$ setfacl -m u:alice:rw /srv/report.md',
                '$ getfacl /srv/report.md | grep alice',
                'user:alice:rw-',
            ], 'x' => 'Alice can now edit the report. No group changes, no ownership transfer, no chmod for everyone else — the exact access grant requested, nothing more.'],
            ['t' => 'Self-maintaining shared directory', 'c' => 'mkdir -p /srv/team && setfacl -d -m g:analysts:rwX /srv/team && touch /srv/team/new.txt && getfacl /srv/team/new.txt | grep analysts', 'o' => [
                '$ mkdir -p /srv/team',
                '$ setfacl -d -m g:analysts:rwX /srv/team',
                '$ touch /srv/team/new.txt',
                '$ getfacl /srv/team/new.txt | grep analysts',
                'group:analysts:rwx  #effective:rw-',
            ], 'x' => 'The default ACL marks the directory as an inheritor factory: every new file arrives with the analysts grant already in place. Compare the SGID trick — this is its per-group, permission-aware evolution.'],
        ],
        'mistakes' => [
            ['m' => 'The mask silently limiting grants', 'd' => 'A later chmod that narrows group bits also narrows the mask, cutting effective ACL permissions without touching the entries.', 'f' => 'Check “#effective” annotations in getfacl; widen with <code>setfacl -m m::rw file</code>.'],
            ['m' => 'ACLs lost in transit', 'd' => 'Plain tar/rsync/cp drop extended attributes — files arrive without their ACLs.', 'f' => 'Use <code>tar --acls</code> / <code>rsync -A</code> when ACLs must travel.'],
        ],
        'warnings' => ['An ACL entry for a user bypasses the normal “one triplet applies” rule — audit with getfacl after every change; forgotten named entries are invisible in ls -l yet fully active.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'From the acl package: preinstalled on most distros; otherwise sudo apt install acl / dnf install acl / pacman -S acl.'],
        'related' => ['getfacl', 'chmod', 'chown', 'ls'],
        'tags' => ['acl', 'grant', 'permissions', 'inheritance'],
        'refs' => [
            ['t' => 'man 1 setfacl', 'u' => 'https://man7.org/linux/man-pages/man1/setfacl.1.html'],
            ['t' => 'Access Control Lists — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Access_Control_Lists'],
        ],
        'added' => '2026-09-22',
    ],
];
