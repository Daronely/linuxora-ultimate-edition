<?php
/**
 * LINUXORA — Concept guides, part 1.
 * Permissions, signals, package management and shell syntax.
 * (Advanced Linux and SSH/scheduling/boot guides live in articles-2.php.)
 */

return [

    /* ================================================================== */
    'linux-permissions' => [
        'slug' => 'linux-permissions',
        'title' => 'How Linux File Permissions Work',
        'cat' => 'permissions',
        'tagline' => 'The rwx model, octal notation and how the kernel decides who may do what',
        'level' => 'beginner',
        'tags' => ['permissions', 'chmod', 'files', 'security'],
        'sections' => [
            [
                'h' => 'The three permissions, three audiences',
                'id' => 'model',
                'body' => [
                    '<p>Every file and directory on Linux carries a small permission record with three audiences: the <strong>owner</strong> (a single user), the <strong>group</strong> (a set of users), and <strong>others</strong> (everyone else). For each audience there are three switches: <strong>r</strong> (read), <strong>w</strong> (write) and <strong>x</strong> (execute).</p>',
                    '<p>The meaning of the switches differs slightly between files and directories. On a file, <code>r</code> lets you read its content, <code>w</code> lets you modify it, and <code>x</code> lets you run it as a program. On a directory, <code>r</code> lets you list the names inside, <code>w</code> lets you create and delete entries, and <code>x</code> lets you <em>enter</em> the directory and access its entries by name. A directory without <code>x</code> cannot be crossed, even if you know a file exists inside it.</p>',
                ],
                'ex' => [
                    ['t' => 'Reading the permission string', 'c' => 'ls -l /etc/hosts', 'o' => [
                        '$ ls -l /etc/hosts',
                        '-rw-r--r-- 1 root root 216 Jul 23 09:14 /etc/hosts',
                    ], 'x' => 'The first character is the file type (<code>-</code> regular file, <code>d</code> directory, <code>l</code> symlink). Then three triplets: owner <code>rw-</code>, group <code>r--</code>, others <code>r--</code>. Root owns this file, so only root may edit it, but everyone may read it.'],
                ],
            ],
            [
                'h' => 'Octal notation: permissions as numbers',
                'id' => 'octal',
                'body' => [
                    '<p>Each triplet compresses to one octal digit: read = 4, write = 2, execute = 1, and you add them up. <code>rwx</code> is 7, <code>rw-</code> is 6, <code>r-x</code> is 5, <code>r--</code> is 4. A full permission set is therefore three digits, owner first.</p>',
                    '<p>This is the notation <a href="' . lx_cmd_url('chmod') . '">chmod</a> accepts: <code>chmod 755 script.sh</code> sets <code>rwxr-xr-x</code> — the owner may run and edit, everyone else may run and read. The classic values worth memorizing: <strong>755</strong> for programs and directories you share, <strong>644</strong> for readable data files, <strong>600</strong> for private files such as <code>~/.ssh/id_ed25519</code>, and <strong>700</strong> for private directories.</p>',
                ],
                'ex' => [
                    ['t' => 'Permission math in practice', 'c' => 'chmod 640 report.md && ls -l report.md', 'o' => [
                        '$ chmod 640 report.md',
                        '$ ls -l report.md',
                        '-rw-r----- 1 user team 4096 Nov 15 11:02 report.md',
                    ], 'x' => '6 = rw- for the owner, 4 = r-- for the group, 0 = --- for others. Members of <code>team</code> can read the report; the rest of the system cannot even see it.'],
                ],
            ],
            [
                'h' => 'How the kernel decides',
                'id' => 'evaluation',
                'body' => [
                    '<p>When a process tries to open a file, the kernel checks, in order: are you the <strong>owner</strong>? Then only the owner triplet applies. Are you in the <strong>group</strong>? Then only the group triplet applies. Otherwise the <strong>others</strong> triplet applies. Exactly one triplet is used — there is no combining permissions across audiences.</p>',
                    '<p>One important exception: <strong>root</strong> bypasses the whole check. UID 0 can read, write and execute almost anything regardless of the bits. This is why leaving a root shell open is dangerous and why tools like <code>sudo</code> ask for confirmation.</p>',
                    '<p>Note also that write permission on a <em>directory</em> — not on the file itself — is what allows deleting or renaming a file. Being able to edit a file and being able to remove it are two different powers.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'Diagnosing “Permission denied”',
                'id' => 'troubleshooting',
                'body' => [
                    '<p>A methodical fix takes four steps: look at the bits, look at the ownership, identify which triplet <em>you</em> fall into, and check the parent directory for the <code>x</code> bit. Most mysteries dissolve once you see which triplet applies.</p>',
                ],
                'ex' => [
                    ['t' => 'The four-step diagnosis', 'c' => 'id && ls -ld /srv/data && ls -l /srv/data/report.md', 'o' => [
                        '$ id',
                        'uid=1001(ana) gid=1001(ana) groups=1001(ana),27(sudo),1010(analysts)',
                        '$ ls -ld /srv/data',
                        'drwxr-x--- 2 root analysts 4096 Nov 10 14:20 /srv/data',
                        '$ ls -l /srv/data/report.md',
                        'ls: cannot access \'/srv/data/report.md\': Permission denied',
                    ], 'x' => 'ana is in the <code>analysts</code> group, so the group triplet <code>r-x</code> applies to the directory — she can enter and list it. Yet the file itself is denied, which means the file\'s own bits (or its inode) exclude her. The check is per-file: <code>ls -l /srv/data</code> as the next step reveals the file triplet that failed.'],
                ],
            ],
        ],
        'related' => ['chmod', 'chown', 'chgrp', 'umask', 'getfacl'],
        'refs' => [
            ['t' => 'GNU coreutils manual — chmod (modes explained)', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/chmod-invocation.html'],
            ['t' => 'man 1 chmod', 'u' => 'https://man7.org/linux/man-pages/man1/chmod.1.html'],
            ['t' => 'File permissions — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/File_permissions_and_attributes'],
        ],
    ],

    /* ================================================================== */
    'suid-sgid-sticky-bit' => [
        'slug' => 'suid-sgid-sticky-bit',
        'title' => 'SUID, SGID and the Sticky Bit',
        'cat' => 'permissions',
        'tagline' => 'The three special permission bits — what they do, where they appear, and when they are a risk',
        'level' => 'intermediate',
        'tags' => ['permissions', 'security', 'suid', 'sticky bit'],
        'sections' => [
            [
                'h' => 'A fourth permission column',
                'id' => 'intro',
                'body' => [
                    '<p>Beyond <code>rwx</code>, each file carries three extra one-bit switches. In <code>ls -l</code> output they appear in place of the normal <code>x</code> characters: <code>s</code> where an execute bit is set, <code>S</code> where it is set but execute is missing, and <code>t</code> in the final triplet for the sticky bit. In octal they form a leading fourth digit, so <code>chmod 4755 tool</code> means “SUID plus 755”.</p>',
                ],
                'ex' => [
                    ['t' => 'Spotting the bits in the wild', 'c' => 'ls -l /usr/bin/passwd /tmp', 'o' => [
                        '$ ls -l /usr/bin/passwd /tmp',
                        '-rwsr-xr-x 1 root root 59976 Feb  6  2024 /usr/bin/passwd',
                        'drwxrwxrwt 42 root root 20480 Nov 15 12:01 /tmp',
                    ], 'x' => 'The <code>s</code> in <code>-rwsr-xr-x</code> is SUID on passwd; the <code>t</code> at the end of <code>drwxrwxrwt</code> is the sticky bit on /tmp. Both are defaults on every mainstream distribution.'],
                ],
            ],
            [
                'h' => 'SUID — run as the file owner',
                'id' => 'suid',
                'body' => [
                    '<p>When an executable carries <strong>SUID</strong> (set user ID, octal 4), running it makes the process effective-UID of the <em>file\'s owner</em> instead of yours. That is how <code>/usr/bin/passwd</code> works: a normal user must edit <code>/etc/shadow</code>, which only root can write, so the passwd binary runs as root for exactly that purpose.</p>',
                    '<p>SUID is powerful and occasionally abused. A SUID script is a classic privilege-escalation hole (interpreters ignore or mishandle it), which is why the kernel refuses SUID on shell scripts, and why auditors hunt for stray SUID binaries with <code>find / -perm -4000</code>.</p>',
                ],
                'ex' => [
                    ['t' => 'Audit your system for SUID binaries', 'c' => 'find /usr -perm -4000 -type f 2>/dev/null', 'o' => [
                        '$ find /usr -perm -4000 -type f 2>/dev/null',
                        '/usr/bin/passwd',
                        '/usr/bin/sudo',
                        '/usr/bin/mount',
                        '/usr/bin/chsh',
                    ], 'x' => 'A short list of well-known binaries is normal. Anything unexpected — especially in <code>/tmp</code>, <code>/home</code> or <code>/var</code> — deserves investigation: it means someone (or some package) can run code as another user.'],
                ],
            ],
            [
                'h' => 'SGID — run as, or inherit, the group',
                'id' => 'sgid',
                'body' => [
                    '<p><strong>SGID</strong> (set group ID, octal 2) behaves differently on files and directories — the directory case is the one you will actually use. On an executable it works like SUID but sets the effective <em>group</em>. On a <strong>directory</strong> it does something more useful: every file created inside automatically inherits the directory\'s group instead of the creator\'s primary group.</p>',
                    '<p>That single bit is what makes team folders work. Set up <code>/srv/share</code> as group <code>analysts</code> with SGID, and every file any analyst drops there becomes group-readable by the whole team — no per-file chgrp needed.</p>',
                ],
                'ex' => [
                    ['t' => 'Build a self-maintaining team folder', 'c' => 'sudo mkdir -p /srv/share && sudo chgrp analysts /srv/share && sudo chmod 2770 /srv/share', 'o' => [
                        '$ sudo mkdir -p /srv/share',
                        '$ sudo chgrp analysts /srv/share',
                        '$ sudo chmod 2770 /srv/share',
                        '$ ls -ld /srv/share',
                        'drwxrws--- 2 root analysts 4096 Nov 15 12:10 /srv/share',
                    ], 'x' => 'The leading 2 is SGID, shown as the <code>s</code> in <code>rws</code>. Touch a file inside and check its group — it will be <code>analysts</code> no matter who created it.'],
                ],
            ],
            [
                'h' => 'The sticky bit — delete protection',
                'id' => 'sticky',
                'body' => [
                    '<p>On a directory writable by many people, the normal rule would let anyone delete anyone\'s files. <strong>The sticky bit</strong> (octal 1) changes that one rule: a file inside may only be deleted or renamed by its owner, the directory\'s owner, or root. That is precisely the contract <code>/tmp</code> needs — world-writable, yet your files stay yours.</p>',
                    '<p>The common recipe for a shared upload directory is <code>1777</code>: full access for everyone, sticky bit so nobody can remove another user\'s files. Without the 1, a world-writable directory is usually a bug, not a feature.</p>',
                ],
                'ex' => [
                    ['t' => 'The classic 1777 directory', 'c' => 'stat -c "%a %n" /tmp', 'o' => [
                        '$ stat -c "%a %n" /tmp',
                        '1777 /tmp',
                    ], 'x' => 'Octal <code>1777</code>: sticky bit plus rwx for everyone. The kernel enforces ownership on unlink, which is why you cannot delete another user\'s temporary files even though /tmp is writable by all.'],
                ],
            ],
            [
                'h' => 'Setting and clearing the bits',
                'id' => 'setting',
                'body' => [
                    '<p>Use the symbolic forms with <a href="' . lx_cmd_url('chmod') . '">chmod</a> — they are easier to read than a fourth octal digit. <code>u+s</code> adds SUID, <code>g+s</code> adds SGID, <code>+t</code> adds the sticky bit; prefix with <code>-</code> to remove. One rule of thumb: SUID/SGID are stripped from files automatically when they are copied with <code>cp</code> or received over most transfer tools, and should never be re-added casually.</p>',
                ],
                'ex' => [
                    ['t' => 'Symbolic equivalents', 'c' => 'chmod u+s relay && chmod g+s /srv/share && chmod +t /var/uploads', 'o' => [
                        '$ chmod u+s relay',
                        '$ chmod g+s /srv/share',
                        '$ chmod +t /var/uploads',
                        '$ ls -l relay && ls -ld /srv/share /var/uploads',
                        '-rwsr-xr-x 1 user user 16384 Nov 15 12:14 relay',
                        'drwxrws--- 2 root analysts 4096 Nov 15 12:10 /srv/share',
                        'drwxrwxrwt 2 root root 4096 Nov 15 12:15 /var/uploads',
                    ], 'x' => 'Same results as the octal forms 4755, 2770 and 1777 respectively — pick whichever you can read back correctly six months from now.'],
                ],
            ],
        ],
        'related' => ['chmod', 'chown', 'find', 'ls'],
        'refs' => [
            ['t' => 'man 1 chmod (MODES section)', 'u' => 'https://man7.org/linux/man-pages/man1/chmod.1.html'],
            ['t' => 'SUID, SGID and sticky bits — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/File_permissions_and_attributes'],
        ],
    ],

    /* ================================================================== */
    'acl-guide' => [
        'slug' => 'acl-guide',
        'title' => 'POSIX Access Control Lists (ACLs)',
        'cat' => 'permissions',
        'tagline' => 'Per-user and per-group permissions beyond the classic owner/group/other model',
        'level' => 'intermediate',
        'tags' => ['permissions', 'acl', 'security', 'getfacl', 'setfacl'],
        'sections' => [
            [
                'h' => 'Why ACLs exist',
                'id' => 'why',
                'body' => [
                    '<p>The classic model has exactly three buckets: owner, group, others. The moment you need “my team can read, Alice can write, the CI bot can read, and nobody else” — three buckets are not enough. ACLs extend each file with an ordered list of entries, each granting or denying one user or group a specific permission set.</p>',
                    '<p>ACLs are stored as extended attributes (named <code>system.posix_acl_access</code>) and supported by all mainstream filesystems — ext4, XFS, Btrfs and tmpfs all ship with them enabled. When a file has extra ACL entries, <code>ls -l</code> shows a <code>+</code> after the permission string as a hint.</p>',
                ],
                'ex' => [
                    ['t' => 'The telltale plus sign', 'c' => 'ls -l /srv/report.md', 'o' => [
                        '$ ls -l /srv/report.md',
                        '-rw-rw-r--+ 1 user analysts 8192 Nov 15 13:01 /srv/report.md',
                    ], 'x' => 'The trailing <code>+</code> says: this file has an ACL with entries beyond the base triplets. Use <code>getfacl</code> to see them.'],
                ],
            ],
            [
                'h' => 'Reading an ACL with getfacl',
                'id' => 'reading',
                'body' => [
                    '<p><a href="' . lx_cmd_url('getfacl') . '">getfacl</a> prints the full list: the three base triplets (shown as <code>user::</code>, <code>group::</code>, <code>other::</code> — note the empty second field) followed by any named entries. <code>mask::</code> is a dynamic ceiling applied to all named entries and the group — it recalculates automatically whenever you modify the ACL.</p>',
                ],
                'ex' => [
                    ['t' => 'Full ACL view', 'c' => 'getfacl /srv/report.md', 'o' => [
                        '$ getfacl /srv/report.md',
                        'getfacl: Removing leading \'/\' from absolute path names',
                        '# file: srv/report.md',
                        '# owner: user',
                        '# group: analysts',
                        'user::rw-',
                        'user:alice:rw-',
                        'group::r--',
                        'group:ci-bots:r--',
                        'mask::rw-',
                        'other::r--',
                    ], 'x' => 'Named user <code>alice</code> gets rw, named group <code>ci-bots</code> gets r, the owning group <code>analysts</code> keeps r, and the mask caps named entries at rw. The base owner triplet is unaffected by the mask.'],
                ],
            ],
            [
                'h' => 'Granting access with setfacl',
                'id' => 'setting',
                'body' => [
                    '<p><a href="' . lx_cmd_url('setfacl') . '">setfacl</a> edits the list. The entry grammar is <code>type:name:perms</code> — <code>u:alice:rw</code>, <code>g:ci-bots:r</code>, and the special <code>m::</code> for the mask. Add with <code>-m</code>, remove with <code>-x</code>, and apply recursively with <code>-R</code>. A <strong>default ACL</strong> on a directory (set with <code>-d</code>) is inherited by every future file created inside — the ACL counterpart of the SGID trick for groups.</p>',
                ],
                'ex' => [
                    ['t' => 'Give one user write access to one file', 'c' => 'setfacl -m u:alice:rw /srv/report.md', 'o' => [
                        '$ setfacl -m u:alice:rw /srv/report.md',
                        '$ getfacl /srv/report.md | grep alice',
                        'user:alice:rw-',
                    ], 'x' => 'Alice can now edit the file. No group changes, no ownership transfer, no touching anyone else\'s access — the surgical version of “just this person, just this file”.'],
                    ['t' => 'Default ACL: inherit permissions on new files', 'c' => 'setfacl -d -m g:analysts:rw /srv/projects', 'o' => [
                        '$ setfacl -d -m g:analysts:rw /srv/projects',
                        '$ touch /srv/projects/newfile',
                        '$ getfacl /srv/projects/newfile | grep analysts',
                        'group:analysts:rw-',
                    ], 'x' => 'Files created in <code>/srv/projects</code> now carry an automatic <code>analysts:rw</code> entry — new uploads are team-writable from the first second, without any cron job fixing permissions afterwards.'],
                ],
            ],
            [
                'h' => 'Masks, pitfalls and defaults',
                'id' => 'pitfalls',
                'body' => [
                    '<p>The <code>mask</code> is the most misunderstood part. It is a ceiling on all named-user, named-group and owning-group entries — effective permissions are the logical AND of the entry and the mask. If you set the mask to <code>r</code>, a <code>user:alice:rw</code> entry still shows <code>rw</code> but is annotated <code>#effective:r--</code>. Tools like <code>chmod</code> that “narrow the group bits” silently narrow the mask, which is why permissions sometimes appear to shrink after a routine chmod.</p>',
                    '<p>Two practical notes: ACLs do not survive some transfer paths (tar needs <code>--acls</code>, rsync needs <code>-A</code>), and Samba/NFS export ACLs under a different dialect (NFSv4 ACLs) that is richer but not identical to POSIX ACLs.</p>',
                ],
                'ex' => [
                    ['t' => 'Removing entries again', 'c' => 'setfacl -x u:alice /srv/report.md && setfacl -b /srv/report.md', 'o' => [
                        '$ setfacl -x u:alice /srv/report.md',
                        '$ setfacl -b /srv/report.md',
                        '$ ls -l /srv/report.md',
                        '-rw-r--r-- 1 user analysts 8192 Nov 15 13:01 /srv/report.md',
                    ], 'x' => '<code>-x</code> removes a single entry; <code>-b</code> wipes the whole ACL back to the plain owner/group/other triplets, and the <code>+</code> disappears from ls output.'],
                ],
            ],
        ],
        'related' => ['getfacl', 'setfacl', 'chmod', 'chown', 'ls'],
        'refs' => [
            ['t' => 'man 1 setfacl', 'u' => 'https://man7.org/linux/man-pages/man1/setfacl.1.html'],
            ['t' => 'man 5 acl (the ACL model)', 'u' => 'https://man7.org/linux/man-pages/man5/acl.5.html'],
            ['t' => 'Access Control Lists — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Access_Control_Lists'],
        ],
    ],

    /* ================================================================== */
    'signals' => [
        'slug' => 'signals',
        'title' => 'Linux Signals Explained',
        'cat' => 'processes',
        'tagline' => 'SIGTERM, SIGKILL, SIGINT and friends — the kernel’s way of talking to processes',
        'level' => 'intermediate',
        'tags' => ['signals', 'processes', 'kill', 'kernel'],
        'sections' => [
            [
                'h' => 'What a signal is',
                'id' => 'what',
                'body' => [
                    '<p>A signal is a tiny asynchronous message the kernel delivers to a process: “something happened — react”. It has no payload, only a number and a default meaning. Signals arrive at any point in the program\'s execution; the process either runs its own <em>handler</em> for that number or falls back to the default action, which for many signals is “terminate immediately”.</p>',
                    '<p>Sources of signals vary: the kernel raises SIGSEGV on an invalid memory access, the terminal driver raises SIGINT when you press <code>Ctrl+C</code>, a timer raises SIGALRM, and — most relevant on the command line — other processes send them deliberately via <a href="' . lx_cmd_url('kill') . '">kill</a> and friends.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'The signals you will actually use',
                'id' => 'common',
                'body' => [
                    '<p>Of the ~60 signals on a Linux system, daily work involves a handful. Learn their numbers — 15, 9, 1, 2 — because they appear in tools that accept either the name or the number.</p>',
                    '<p><strong>SIGTERM (15)</strong> is the polite “please exit”. Programs can catch it, save state, close files and shut down cleanly — this is what a bare <code>kill PID</code> sends. <strong>SIGKILL (9)</strong> is the nuclear option: it cannot be caught, blocked or ignored, and the kernel simply destroys the process. <strong>SIGINT (2)</strong> is the programmatic equivalent of Ctrl+C. <strong>SIGHUP (1)</strong> historically meant a hung-up terminal; daemons repurpose it as “re-read your configuration”. <strong>SIGSTOP/SIGCONT</strong> pause and resume without killing.</p>',
                ],
                'ex' => [
                    ['t' => 'The full signal list', 'c' => 'kill -l', 'o' => [
                        '$ kill -l',
                        ' 1) SIGHUP      2) SIGINT      3) SIGQUIT     4) SIGILL      5) SIGTRAP',
                        ' 6) SIGABRT     7) SIGBUS      8) SIGFPE      9) SIGKILL    10) SIGUSR1',
                        '11) SIGSEGV    12) SIGUSR2    13) SIGPIPE    14) SIGALRM    15) SIGTERM',
                        '16) SIGSTKFLT  17) SIGCHLD    18) SIGCONT    19) SIGSTOP    20) SIGTSTP',
                        '...',
                    ], 'x' => 'Numbers 1–31 are the classic Unix signals; 34–64 (SIGRTMIN–SIGRTMAX) are real-time signals used by applications. Note SIGKILL at 9 and SIGTERM at 15 — the two most-typed numbers in system administration.'],
                ],
            ],
            [
                'h' => 'Terminate politely, then escalate',
                'id' => 'escalation',
                'body' => [
                    '<p>The correct ritual for stopping a process is a two-step escalation. First send SIGTERM and give the program a moment — well-written software catches it, flushes buffers and exits cleanly. Only if it refuses should you send SIGKILL, and you should expect data loss when you do: SIGKILL offers no chance to save anything.</p>',
                    '<p>A process that ignores SIGKILL is not being stubborn — it is usually stuck in an uninterruptible kernel call (state <code>D</code> in ps output), typically waiting on a dead disk or NFS server. The fix is never a bigger signal; it is fixing the underlying I/O problem.</p>',
                ],
                'ex' => [
                    ['t' => 'Polite first, force second', 'c' => 'kill 4321; sleep 3; kill -9 4321 2>/dev/null', 'o' => [
                        '$ kill 4321',
                        '$ sleep 3',
                        '$ ps -p 4321 -o pid,stat,comm',
                        '    PID STAT COMMAND',
                        '   4321 Z+   video-render',
                        '$ kill -9 4321',
                    ], 'x' => 'After SIGTERM, check whether the process actually left. If it still exists after a grace period, SIGKILL ends the discussion — note that here it was already a zombie (Z), which means the parent had not reaped it yet.'],
                ],
            ],
            [
                'h' => 'Keyboard shortcuts are signals too',
                'id' => 'keyboard',
                'body' => [
                    '<p>The terminal translates key presses into signals for the foreground process group: <code>Ctrl+C</code> sends SIGINT, <code>Ctrl+\\</code> sends SIGQUIT (with a core dump), <code>Ctrl+Z</code> sends SIGTSTP, suspending the process into the background — the entry point of shell job control (<a href="' . lx_cmd_url('jobs') . '">jobs</a>, <a href="' . lx_cmd_url('bg') . '">bg</a>, <a href="' . lx_cmd_url('fg') . '">fg</a>).</p>',
                    '<p>One subtlety worth knowing: <code>Ctrl+C</code> targets the foreground job, not the shell. Programs may catch SIGINT and ignore it deliberately — that is why some tools keep running no matter how frantically you press it.</p>',
                ],
                'ex' => [
                    ['t' => 'Ctrl+Z and job control in action', 'c' => 'sleep 300', 'o' => [
                        '$ sleep 300',
                        '^Z',
                        '[1]+  Stopped                 sleep 300',
                        '$ jobs',
                        '[1]+  Stopped                 sleep 300',
                        '$ bg %1',
                        '[1]+ sleep 300 &',
                    ], 'x' => 'Ctrl+Z (SIGTSTP) suspends sleep; the shell reports it as job [1]. <code>bg</code> resumes it in the background so your terminal is free again.'],
                ],
            ],
        ],
        'related' => ['kill', 'pkill', 'killall', 'ps', 'jobs', 'trap'],
        'refs' => [
            ['t' => 'man 7 signal — the canonical reference', 'u' => 'https://man7.org/linux/man-pages/man7/signal.7.html'],
            ['t' => 'man 1 kill', 'u' => 'https://man7.org/linux/man-pages/man1/kill.1.html'],
        ],
    ],

    /* ================================================================== */
    'package-manager-landscape' => [
        'slug' => 'package-manager-landscape',
        'title' => 'Which Linux Distro Uses Which Package Manager',
        'cat' => 'packages',
        'tagline' => 'apt, dnf, pacman, zypper — the map, the translations and the philosophy behind each',
        'level' => 'beginner',
        'tags' => ['packages', 'apt', 'dnf', 'pacman', 'zypper', 'distributions'],
        'sections' => [
            [
                'h' => 'The map',
                'id' => 'map',
                'body' => [
                    '<p>Package managers come in families determined by the package <em>format</em> a distribution chose. Debian lineage uses <code>.deb</code>, Red Hat lineage uses <code>.rpm</code>, and the independent distros built their own formats with different trade-offs.</p>',
                ],
                'ex' => [
                    ['t' => 'The cheat sheet', 'c' => 'cat /etc/os-release | grep -E "^(ID|ID_LIKE)="', 'o' => [
                        '$ cat /etc/os-release | grep -E "^(ID|ID_LIKE)="',
                        'ID=ubuntu',
                        'ID_LIKE=debian',
                    ], 'x' => '<code>/etc/os-release</code> tells you exactly where you are. This machine is Ubuntu, Debian-like — so <code>apt</code> is the right tool. ID_LIKE is the portable way to detect a family in scripts.'],
                ],
            ],
            [
                'h' => 'Translation table',
                'id' => 'table',
                'body' => [
                    '<p>Every manager performs the same eight operations; only the verbs differ. This table is the one to bookmark — with it, any tutorial for any distro becomes usable on yours.</p>',
                ],
                'ex' => [
                    ['t' => 'Same operation, five dialects', 'c' => 'echo "install htop — pick your column"', 'o' => [
                        'Debian/Ubuntu:  apt install htop        (older: apt-get install htop)',
                        'Fedora:         dnf install htop        (RHEL/CentOS legacy: yum install htop)',
                        'openSUSE:       zypper install htop',
                        'Arch:           pacman -S htop          (AUR helper: yay -S htop)',
                        'Low level:      dpkg -i htop.deb  /  rpm -i htop.rpm',
                    ], 'x' => 'The high-level tools resolve dependencies and download from repositories; the low-level tools (dpkg, rpm) only install local files and assume you solved dependencies yourself. When something breaks, knowing which layer you are talking to is half the diagnosis.'],
                ],
            ],
            [
                'h' => 'apt vs apt-get, yum vs dnf',
                'id' => 'history',
                'body' => [
                    '<p>Two pairs confuse newcomers because both members still work. <code>apt-get</code> and <code>apt-cache</code> are the classic, script-stable, output-stable tools; <code>apt</code> (since 2014) is the friendlier front-end with progress bars, color and combined commands — the right choice for humans, while automation should keep using <code>apt-get</code> for its guaranteed interface.</p>',
                    '<p>The same story repeated at Red Hat: <code>yum</code> was rewritten as <code>dnf</code> (Fedora 22, RHEL 8) with modern dependency solving (libsolv) and better performance. <code>yum</code> still exists as a compatibility symlink on RHEL-family systems, so old tutorials keep working.</p>',
                ],
                'ex' => [
                    ['t' => 'A full update cycle on each family', 'c' => 'sudo apt update && sudo apt upgrade', 'o' => [
                        '$ sudo apt update && sudo apt upgrade',
                        'Hit:1 http://archive.ubuntu.com/ubuntu noble InRelease',
                        'Reading package lists... Done',
                        'Calculating upgrade... Done',
                        'The following packages will be upgraded:',
                        '  openssl libssl3t64',
                        '2 upgraded, 0 newly installed, 0 to remove.',
                    ], 'x' => 'On Fedora the same ritual is <code>sudo dnf upgrade</code>, on openSUSE <code>sudo zypper refresh &amp;&amp; sudo zypper update</code>, on Arch <code>sudo pacman -Syu</code>. The two-step “refresh indexes, then upgrade” is universal; only spelling differs.'],
                ],
            ],
            [
                'h' => 'Universal packages: flatpak and snap',
                'id' => 'universal',
                'body' => [
                    '<p>Native packages are built per-distribution, which is why a Fedora RPM will not install on Ubuntu. <a href="' . lx_cmd_url('flatpak') . '">Flatpak</a> and <a href="' . lx_cmd_url('snap') . '">snap</a> solve this by shipping applications with their dependencies in sandboxed, self-contained bundles that run anywhere.</p>',
                    '<p>The trade-offs: bigger downloads, slower first start, and sandbox restrictions (filesystem access, themes, some peripherals) that occasionally need per-app grants. A pragmatic split works well: system basics from the native manager, desktop applications from Flatpak where the distro repository version is stale.</p>',
                ],
                'ex' => [
                    ['t' => 'Installing the same app both ways', 'c' => 'flatpak install flathub org.gimp.GIMP', 'o' => [
                        '$ flatpak install flathub org.gimp.GIMP',
                        'Looking for matches…',
                        'Required runtime for org.gimp.GIMP/x86_64/stable',
                        '  org.gnome.Platform//46',
                        'Installing…  [####################] 100%',
                    ], 'x' => 'The dotted identifier (org.gimp.GIMP) is stable across every distribution, and the runtime is shared between apps. The snap equivalent is <code>snap install gimp</code> — same idea, different store.'],
                ],
            ],
        ],
        'related' => ['apt', 'apt-get', 'dpkg', 'dnf', 'yum', 'rpm', 'pacman', 'yay', 'zypper', 'flatpak', 'snap'],
        'refs' => [
            ['t' => 'APT — Debian wiki', 'u' => 'https://wiki.debian.org/Apt'],
            ['t' => 'DNF documentation', 'u' => 'https://dnf.readthedocs.io/en/latest/'],
            ['t' => 'pacman — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Pacman'],
            ['t' => 'Zypper — openSUSE wiki', 'u' => 'https://en.opensuse.org/Portal:Zypper'],
        ],
    ],

    /* ================================================================== */
    'pipes-redirection' => [
        'slug' => 'pipes-redirection',
        'title' => 'Pipes, Redirection & Command Chaining',
        'cat' => 'shell',
        'tagline' => 'Connect small tools into pipelines, capture output, and chain commands with &&, || and ;',
        'level' => 'beginner',
        'tags' => ['shell', 'pipes', 'redirection', 'bash', 'stdin'],
        'sections' => [
            [
                'h' => 'The three standard streams',
                'id' => 'streams',
                'body' => [
                    '<p>Every process starts life with three open doors: <strong>standard input</strong> (fd 0), where it reads; <strong>standard output</strong> (fd 1), where normal output goes; and <strong>standard error</strong> (fd 2), where diagnostics go. By default all three connect to your terminal — pipes and redirection are simply the shell reconnecting these doors to files or other processes before the program starts.</p>',
                    '<p>Keeping “data” (stdout) and “diagnostics” (stderr) separate is what makes pipelines reliable: error messages never corrupt the data flowing down the pipe, and you can route them independently.</p>',
                ],
                'ex' => [],
            ],
            [
                'h' => 'Redirecting to files',
                'id' => 'redirection',
                'body' => [
                    '<p>The <code>&gt;</code> operator writes stdout to a file (truncating it), <code>&gt;&gt;</code> appends, and <code>&lt;</code> feeds a file into stdin. To redirect stderr you prefix the number: <code>2&gt;</code> for errors, and the somewhat cryptic <code>2&gt;&amp;1</code> means “make fd 2 go wherever fd 1 currently goes” — the standard way to capture a command\'s complete output including errors.</p>',
                ],
                'ex' => [
                    ['t' => 'stdout, stderr, and both', 'c' => 'ls /etc/hosts /nope > out.log 2> err.log; cat err.log', 'o' => [
                        '$ ls /etc/hosts /nope > out.log 2> err.log',
                        '$ cat out.log',
                        '/etc/hosts',
                        '$ cat err.log',
                        "ls: cannot access '/nope': No such file or directory",
                    ], 'x' => 'The successful listing landed in out.log, the complaint in err.log. Add <code>2&gt;&amp;1</code> to merge both into one file — order matters: <code>&gt;all.log 2&gt;&amp;1</code> works, <code>2&gt;&amp;1 &gt;all.log</code> does not.'],
                ],
            ],
            [
                'h' => 'Pipes: programs as building blocks',
                'id' => 'pipes',
                'body' => [
                    '<p>The pipe <code>|</code> connects one process\'s stdout directly to the next process\'s stdin — no temporary files, everything streams in parallel. This is the core of the Unix philosophy: small tools, each doing one thing well, composed on the spot. A pipeline like <code>grep | sort | head</code> is three processes the kernel runs concurrently, shuffling data between them in bounded buffers.</p>',
                ],
                'ex' => [
                    ['t' => 'A three-stage pipeline', 'c' => "ps aux | grep -v grep | wc -l", 'o' => [
                        '$ ps aux | grep -v grep | wc -l',
                        '187',
                    ], 'x' => 'ps lists all processes; grep filters out its own line; wc counts the survivors. Each tool knows nothing about the others — the pipe is the contract.'],
                    ['t' => 'The classic: top talkers in a log', 'c' => 'grep "Failed password" /var/log/auth.log | awk \'{print $11}\' | sort | uniq -c | sort -rn | head -5', 'o' => [
                        '$ grep "Failed password" /var/log/auth.log | awk \'{print $11}\' | sort | uniq -c | sort -rn | head -5',
                        '   1287 203.0.113.47',
                        '    312 198.51.100.23',
                        '     44 192.0.2.88',
                    ], 'x' => 'Extract failed logins, pull the IP field, sort, count unique, sort by count, take the top five — the standard incident-response one-liner, built from five innocent text tools.'],
                ],
            ],
            [
                'h' => 'Chaining commands: ;, && and ||',
                'id' => 'chaining',
                'body' => [
                    '<p>Semicolons run commands unconditionally in sequence. <code>&amp;&amp;</code> runs the next command only if the previous one succeeded (exit code 0); <code>||</code> runs it only on failure. Together they give you if/then/else in one line — and a habit worth building: use <code>&amp;&amp;</code> instead of <code>;</code> in <code>cd &amp;&amp; make</code>-style sequences so a failed cd never triggers a build in the wrong directory.</p>',
                ],
                'ex' => [
                    ['t' => 'Conditional chaining', 'c' => 'cd /srv/app && npm test || echo "TESTS FAILED" >&2', 'o' => [
                        '$ cd /srv/app && npm test || echo "TESTS FAILED" >&2',
                        'npm error Test failed. See above for more details.',
                        'TESTS FAILED',
                    ], 'x' => 'If cd fails, npm never runs (good — wrong directory). If tests fail, the || branch reports it to stderr. <code>&amp;&amp;</code> and <code>||</code> associate left to right, exactly like an if/elif chain.'],
                ],
            ],
            [
                'h' => 'Useful companions',
                'id' => 'companions',
                'body' => [
                    '<p><a href="' . lx_cmd_url('tee') . '">tee</a> duplicates a stream so you can watch a pipeline live <em>and</em> save it; <code>xargs</code> turns stdin lines into command arguments; process substitution <code>&lt;(cmd)</code> feeds a command\'s output where a <em>file name</em> is expected — compare two command outputs with <code>diff &lt;(sort a) &lt;(sort b)</code> without any temp files.</p>',
                ],
                'ex' => [
                    ['t' => 'tee: see it and save it', 'c' => 'make 2>&1 | tee build.log | tail -3', 'o' => [
                        '$ make 2>&1 | tee build.log | tail -3',
                        'gcc -O2 -c parser.c',
                        'gcc -o app main.o parser.o',
                        'Build complete.',
                    ], 'x' => 'Everything make prints (stdout merged with stderr) lands in build.log while you still see the tail live. Pipe through tee, keep your transcript.'],
                ],
            ],
        ],
        'related' => ['bash', 'xargs', 'tee', 'grep', 'sort', 'wc'],
        'refs' => [
            ['t' => 'Bash manual — Redirections', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Redirections.html'],
            ['t' => 'Bash manual — Pipelines', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Pipelines.html'],
            ['t' => 'Greg’s Wiki on process substitution', 'u' => 'https://mywiki.wooledge.org/ProcessSubstitution'],
        ],
    ],

    /* ================================================================== */
    'wildcards-globbing' => [
        'slug' => 'wildcards-globbing',
        'title' => 'Wildcards & Globbing in the Shell',
        'cat' => 'shell',
        'tagline' => '*, ?, [] and braces — how the shell expands patterns before your command runs',
        'level' => 'beginner',
        'tags' => ['shell', 'globbing', 'wildcards', 'bash'],
        'sections' => [
            [
                'h' => 'The shell expands, the command never sees the pattern',
                'id' => 'who',
                'body' => [
                    '<p>The single most important fact about wildcards: they are handled by the <em>shell</em>, not by ls, rm or grep. When you type <code>rm *.tmp</code>, bash replaces <code>*.tmp</code> with the list of matching file names <em>before</em> rm starts. The command receives plain arguments — it has no idea a pattern was ever involved.</p>',
                    '<p>This explains classic surprises: a pattern that matches nothing is passed through literally (hence <code>rm *.tmp</code> asking about a file literally named <code>*.tmp</code> on an empty directory), and quoted patterns are never expanded at all.</p>',
                ],
                'ex' => [
                    ['t' => 'Watch the expansion happen', 'c' => 'echo *.md', 'o' => [
                        '$ echo *.md',
                        'README.md notes.md todo.md',
                    ], 'x' => 'echo never saw “*.md”. Bash handed it three file names. The same substitution happens for every command — echo is just a safe way to preview what a pattern will match.'],
                ],
            ],
            [
                'h' => 'The three basic wildcards',
                'id' => 'basics',
                'body' => [
                    '<p><code>*</code> matches any string, including empty. <code>?</code> matches exactly one character. <code>[abc]</code> matches one character from the set — with ranges like <code>[a-z]</code> and negation like <code>[!0-9]</code>. Dotfiles are special: wildcards do not match names starting with a dot unless the pattern itself starts with one, which is why <code>ls *</code> hides <code>.bashrc</code> until you ask for <code>ls .*</code>.</p>',
                ],
                'ex' => [
                    ['t' => 'Each wildcard in action', 'c' => 'ls photo?.jpg; ls report_[0-9].txt; ls *.log', 'o' => [
                        '$ ls photo?.jpg',
                        'photo1.jpg  photo2.jpg  photoA.jpg',
                        '$ ls report_[0-9].txt',
                        'report_3.txt  report_7.txt',
                        '$ ls *.log',
                        'app.log  auth.log',
                    ], 'x' => '<code>?</code> accepted exactly one character; the bracket accepted one digit; <code>*</code> matched any prefix. Combine them: <code>photo[12].jpg</code>, <code>*_2026.log</code>, <code>??.txt</code>.'],
                ],
            ],
            [
                'h' => 'Brace expansion: generating, not matching',
                'id' => 'braces',
                'body' => [
                    '<p>Braces <code>{a,b,c}</code> are not matching — they generate every combination, whether or not such files exist. <code>mkdir -p app/{src,test,docs}</code> creates three directories from one command; <code>cp file.txt{,.bak}</code> copies to file.txt.bak (an empty element means “the original too”). Brace expansion runs before the other expansions, which makes it a scripting Swiss army knife.</p>',
                ],
                'ex' => [
                    ['t' => 'One line, three directories', 'c' => 'mkdir -p project/{src,test,docs} && ls project', 'o' => [
                        '$ mkdir -p project/{src,test,docs} && ls project',
                        'docs  src  test',
                    ], 'x' => 'The braces became three arguments to mkdir. Ranges work too: <code>log{1..3}.txt</code> produces log1, log2, log3 — useful for test fixtures and dated file names.'],
                ],
            ],
            [
                'h' => 'Safety with destructive commands',
                'id' => 'safety',
                'body' => [
                    '<p>Because expansion happens first, a misplaced space in <code>rm *</code>-style commands is catastrophic: <code>rm * .tmp</code> (note the space) deletes <em>everything</em>, then tries to delete “.tmp”. Two habits prevent disasters: preview with <code>echo</code> or <code>ls</code> first, and quote or escape anything that must not expand.</p>',
                ],
                'ex' => [
                    ['t' => 'Preview before you destroy', 'c' => 'echo rm -rf build/*', 'o' => [
                        '$ echo rm -rf build/*',
                        'rm -rf build/css build/js build/index.html',
                    ], 'x' => 'echo shows the exact arguments rm would receive. If anything unexpected appears — a stray space, a wrong path — you just saved yourself an outage. This habit costs two seconds.'],
                ],
            ],
        ],
        'related' => ['bash', 'ls', 'find', 'rm', 'cp'],
        'refs' => [
            ['t' => 'Bash manual — Pattern Matching', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Pattern-Matching.html'],
            ['t' => 'Bash manual — Brace Expansion', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Brace-Expansion.html'],
            ['t' => 'Greg’s Wiki on globbing', 'u' => 'https://mywiki.wooledge.org/glob'],
        ],
    ],

    /* ================================================================== */
    'shell-quoting' => [
        'slug' => 'shell-quoting',
        'title' => 'Quoting in the Shell',
        'cat' => 'shell',
        'tagline' => 'Single quotes, double quotes and backslashes — and why the difference bites scripts',
        'level' => 'beginner',
        'tags' => ['shell', 'quoting', 'bash', 'variables'],
        'sections' => [
            [
                'h' => 'Three levels of protection',
                'id' => 'levels',
                'body' => [
                    '<p>Quoting controls how the shell treats special characters. <strong>Single quotes</strong> protect everything literally — no variables, no wildcards, nothing expands. <strong>Double quotes</strong> protect spacing and globbing but still expand <code>$variables</code> and backticks. <strong>Backslash</strong> escapes a single character. The rule that prevents most bugs: <em>double-quote every variable expansion unless you specifically want word-splitting</em>.</p>',
                ],
                'ex' => [
                    ['t' => 'The same string, three ways', 'c' => 'name="my file.txt"; echo $name; echo "$name"; echo \'$name\'', 'o' => [
                        '$ name="my file.txt"',
                        '$ echo $name',
                        'my file.txt',
                        '$ echo "$name"',
                        'my file.txt',
                        '$ echo \'$name\'',
                        '$name',
                    ], 'x' => 'With a single word all three behave the same — the difference appears when the value contains spaces, globs or newlines. Single quotes even suppressed the variable. The danger case is next.'],
                ],
            ],
            [
                'h' => 'The word-splitting trap',
                'id' => 'word-splitting',
                'body' => [
                    '<p>Unquoted <code>$name</code> is split on whitespace and each word is glob-expanded separately. For <code>my file.txt</code> that means <code>rm $name</code> tries to delete two files: <code>my</code> and <code>file.txt</code>. This single mechanism is responsible for a large share of broken shell scripts and accidental deletions.</p>',
                ],
                'ex' => [
                    ['t' => 'Why unquoted variables destroy files', 'c' => 'f="important doc.txt"; ls $f; ls "$f"', 'o' => [
                        "$ f=\"important doc.txt\"",
                        '$ ls $f',
                        "ls: cannot access 'important': No such file or directory",
                        "ls: cannot access 'doc.txt': No such file or directory",
                        '$ ls "$f"',
                        'important doc.txt',
                    ], 'x' => 'The unquoted expansion split into two arguments and failed. Quoted, the space survives as part of one file name. Imagine <code>rm</code> instead of <code>ls</code> to feel the stakes.'],
                ],
            ],
            [
                'h' => 'Mixing quotes inside strings',
                'id' => 'mixing',
                'body' => [
                    '<p>Single quotes cannot contain a single quote — not even escaped, because inside them the backslash is literal too. The escape hatch is to concatenate: <code>\'It\'</code>\'s "done"\'</code> stitches literal text, an escaped quote, and more literal text. In practice, if a string contains both apostrophes and dollar signs that must expand, switching to double quotes and escaping the specials (<code>"It\'s \$5"</code> style) is usually cleaner.</p>',
                ],
                'ex' => [
                    ['t' => 'Embedding an apostrophe', 'c' => 'echo \'It\'"\'"\'s ready\'', 'o' => [
                        '$ echo \'It\'"\'"\'s ready\'',
                        "It's ready",
                    ], 'x' => 'Three quoted segments joined into one argument: <em>It</em> (single-quoted) + <em>\'</em> (a double-quoted single quote) + <em>s ready</em> (single-quoted). Ugly, reliable, and the standard idiom in generated scripts.'],
                ],
            ],
            [
                'h' => 'Where quoting matters most',
                'id' => 'in-the-wild',
                'body' => [
                    '<p>SQL and grep patterns are the two everyday victims. A grep pattern with spaces or punctuation should almost always be quoted, otherwise the shell mangles it or grep mistakes shell-expanded arguments for file names. And when a pattern contains <code>$</code> (end-of-line anchor, shell variables) or backslashes, single quotes keep the regex intact end-to-end.</p>',
                ],
                'ex' => [
                    ['t' => 'Quoting keeps the regex intact', 'c' => 'grep \'^\\$total\' report.txt | head -2', 'o' => [
                        '$ grep \'^\\$total\' report.txt | head -2',
                        '$total_revenue: 152000',
                        '$total_costs: 89000',
                    ], 'x' => 'The pattern <code>^\\$total</code> reached grep untouched: caret anchors the line, the quoted dollar is a literal. Unquoted, the shell would have expanded $total as an (empty) variable and grep would search for <code>^</code> alone.'],
                ],
            ],
        ],
        'related' => ['bash', 'echo', 'grep', 'export'],
        'refs' => [
            ['t' => 'Bash manual — Quoting', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Quoting.html'],
            ['t' => 'Greg’s Wiki on quoting', 'u' => 'https://mywiki.wooledge.org/Quotes'],
        ],
    ],

    /* ================================================================== */
    'exit-codes' => [
        'slug' => 'exit-codes',
        'title' => 'Exit Codes & Error Handling',
        'cat' => 'shell',
        'tagline' => 'How commands report success or failure — and how scripts should react',
        'level' => 'beginner',
        'tags' => ['shell', 'exit codes', 'bash', 'scripting'],
        'sections' => [
            [
                'h' => 'Zero means success. Everything else is failure.',
                'id' => 'basics',
                'body' => [
                    '<p>When a process ends it hands one number to the kernel: the exit status. By convention <strong>0 means success</strong> and any value 1–255 means failure — an arrangement that surprises programmers from other languages. The shell stores the last command\'s status in the special variable <code>$?</code>.</p>',
                    '<p>Beyond success/failure, some tools encode reasons: grep returns 1 for “no match” (not an error — the search worked, found nothing) and 2 for genuine trouble like an unreadable file. Scripts should likewise exit with distinct codes so callers can branch on them.</p>',
                ],
                'ex' => [
                    ['t' => 'Reading $? after each command', 'c' => 'true; echo $?; false; echo $?; grep -q root /etc/passwd; echo $?', 'o' => [
                        '$ true; echo $?',
                        '0',
                        '$ false; echo $?',
                        '1',
                        '$ grep -q root /etc/passwd; echo $?',
                        '0',
                    ], 'x' => 'true and false exist purely to produce statuses. grep -q (“quiet”) is the standard way to test “does this file contain that?” in an if condition — exit code only, no output.'],
                ],
            ],
            [
                'h' => 'Branching on status',
                'id' => 'branching',
                'body' => [
                    '<p>Every command is implicitly a boolean: “did it succeed?”. That is why <code>if grep -q …</code> works without any comparison operator, and why <code>&amp;&amp;</code>/<code>||</code> chains are conditionals in disguise. In scripts, the explicit forms are <code>if/then/elif/else/fi</code> and the compact <code>cmd &amp;&amp; echo ok || echo bad</code>.</p>',
                ],
                'ex' => [
                    ['t' => 'if on a command, not a comparison', 'c' => 'if ping -c1 -W1 example.com > /dev/null; then echo online; else echo offline; fi', 'o' => [
                        '$ if ping -c1 -W1 example.com > /dev/null; then echo online; else echo offline; fi',
                        'online',
                    ], 'x' => 'ping\'s stdout is discarded (we only care about its status); the if reads the exit code directly. This pattern — command, redirect, branch — is the skeleton of most robust shell scripts.'],
                ],
            ],
            [
                'h' => 'Failing fast in scripts',
                'id' => 'failing-fast',
                'body' => [
                    '<p>By default a bash script charges onward after errors — a failed mkdir is followed by a cd into a directory that does not exist, and the wreckage compounds. Three lines at the top of every serious script change that: <code>set -e</code> aborts on any failure, <code>set -u</code> treats unset variables as errors, and <code>set -o pipefail</code> makes a pipeline fail if <em>any</em> member fails (by default only the last command\'s status counts).</p>',
                ],
                'ex' => [
                    ['t' => 'The script survival kit', 'c' => 'set -euo pipefail', 'o' => [
                        '#!/usr/bin/env bash',
                        'set -euo pipefail',
                        '',
                        'workdir="$(mktemp -d)"',
                        'cd "$workdir"',
                        'curl -fsS https://example.com/data.json -o data.json',
                        '# script stops here if anything above failed',
                    ], 'x' => 'With -e, the first failing command ends the script; with -u, a typo\'d variable name is caught instantly instead of expanding to empty; with pipefail, <code>curl | tar</code> no longer hides a failed download behind a successful tar.'],
                ],
            ],
            [
                'h' => 'Returning your own codes',
                'id' => 'returning',
                'body' => [
                    '<p>Scripts communicate their outcome with <code>exit N</code>. Pick a small scheme and document it — 0 success, 1 general error, 2 usage error is the common baseline. Avoid 128+, which the shell reserves: when a process dies from a signal N, bash reports the status as <code>128 + signal number</code>, so a script killed by SIGKILL shows 137 and one terminated by SIGINT shows 130.</p>',
                ],
                'ex' => [
                    ['t' => 'Signal deaths look like 128+n', 'c' => 'sh -c \'kill -9 $$\'; echo $?', 'o' => [
                        '$ sh -c \'kill -9 $$\'; echo $?',
                        'Killed',
                        '137',
                    ], 'x' => 'The subshell killed itself with SIGKILL (9), and the parent observes status 137 = 128 + 9. Seeing 137 in a pipeline log almost always means “OOM killer or someone ran kill -9”.'],
                ],
            ],
        ],
        'related' => ['bash', 'echo', 'grep', 'test'],
        'refs' => [
            ['t' => 'Bash manual — Exit Status', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Exit-Status.html'],
            ['t' => 'Bash manual — The Set Builtin', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/The-Set-Builtin.html'],
        ],
    ],
];
