<?php
/**
 * LINUXORA — Command docs: 05 User & Group Management (part 1).
 * useradd, adduser, userdel, usermod, passwd, groupadd, groupdel, groupmod, groups
 */

return [

    'useradd' => [
        'name' => 'useradd',
        'cat' => 'users',
        'sub' => 'creating-users',
        'level' => 'intermediate',
        'tagline' => 'Create a new user account (low-level)',
        'overview' => [
            '<p><code>useradd</code> is the low-level account creation tool: it writes an entry to <code>/etc/passwd</code>, creates the group and home directory, and copies skeleton files — but only exactly what you ask for. On Debian-family systems, the friendly interactive wrapper <a href="' . lx_cmd_url('adduser') . '">adduser</a> is preferred; useradd is the portable, scriptable core that works identically everywhere.</p>',
            '<p>The most common omission is <code>-m</code> (create home directory) — without it, on several distributions the account exists with no home. The most common addition is <code>-s /bin/bash</code>, since the default shell on Debian-family systems may be something minimal.</p>',
        ],
        'usage' => [
            '<p>Create service accounts for applications</p>',
            '<p>Add a user with a home directory and bash shell</p>',
            '<p>Create system (non-login) accounts with UID below 1000</p>',
            '<p>Script account creation across distributions</p>',
        ],
        'syntax' => 'useradd [OPTIONS] LOGIN',
        'params' => [
            ['f' => '-m, --create-home', 'd' => 'Create the home directory and copy /etc/skel into it.', 'e' => 'useradd -m ana'],
            ['f' => '-s SHELL', 'd' => 'Login shell (default may be sh — set /bin/bash for interactive users).', 'e' => 'useradd -m -s /bin/bash ana'],
            ['f' => '-G groups', 'd' => 'Supplementary groups, comma-separated (in addition to the default group).', 'e' => 'useradd -m -G sudo,docker ana'],
            ['f' => '-r, --system', 'd' => 'Create a system account: low UID, no home, no password aging.', 'e' => 'useradd -r -s /usr/sbin/nologin svc'],
            ['f' => '-d PATH', 'd' => 'Home directory path (default /home/LOGIN).', 'e' => 'useradd -m -d /srv/ana ana'],
            ['f' => '-e DATE', 'd' => 'Account expiry date (YYYY-MM-DD).', 'e' => 'useradd -e 2026-12-31 temp'],
            ['f' => '-u UID', 'd' => 'Specific user ID.', 'e' => 'useradd -m -u 1500 ana'],
        ],
        'examples' => [
            ['t' => 'A complete interactive user', 'c' => 'sudo useradd -m -s /bin/bash -G sudo,developers ana && id ana', 'o' => [
                '$ sudo useradd -m -s /bin/bash -G sudo,developers ana',
                '$ id ana',
                'uid=1002(ana) gid=1002(ana) groups=1002(ana),27(sudo),1010(developers)',
            ], 'x' => 'Home created from skel, bash as shell, and two supplementary groups assigned in one shot. Next step: <code>sudo passwd ana</code> to set the initial password.'],
            ['t' => 'A locked-down service account', 'c' => 'sudo useradd -r -s /usr/sbin/nologin -d /opt/app appdaemon', 'o' => [
                '$ sudo useradd -r -s /usr/sbin/nologin -d /opt/app appdaemon',
                '$ grep appdaemon /etc/passwd',
                'appdaemon:x:986:986::/opt/app:/usr/sbin/nologin',
            ], 'x' => 'System range UID, a home that is just the app directory, and nologin as shell — the account can own files and run services but can never open an interactive session. The standard shape for daemons.'],
        ],
        'mistakes' => [
            ['m' => 'useradd without -m', 'd' => 'On some distributions the home directory is not created — the user logs into “/” with no profile.', 'f' => 'Always pass <code>-m</code> for humans; check the DISTRO default (<code>useradd -D</code>) before scripting.'],
            ['m' => 'Forgetting to set a password', 'd' => 'The account exists but is locked (no usable password) until passwd sets one.', 'f' => '<code>sudo passwd LOGIN</code> immediately after useradd.'],
        ],
        'warnings' => ['useradd writes directly to the account databases — a typo\'d UID can collide with an existing account. Let the tool choose UIDs unless you have a specific reason.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of the shadow-utils package — preinstalled everywhere. Defaults differ between distros (Debian vs RHEL).'],
        'related' => ['adduser', 'usermod', 'userdel', 'passwd', 'groupadd'],
        'tags' => ['users', 'accounts', 'create', 'admin'],
        'refs' => [
            ['t' => 'man 8 useradd', 'u' => 'https://man7.org/linux/man-pages/man8/useradd.8.html'],
        ],
        'popular' => true,
        'added' => '2026-09-08',
    ],

    'adduser' => [
        'name' => 'adduser',
        'cat' => 'users',
        'sub' => 'creating-users',
        'level' => 'beginner',
        'tagline' => 'Friendly, interactive user creation (Debian family)',
        'overview' => [
            '<p>On Debian, Ubuntu and their derivatives, <code>adduser</code> is a friendly Perl wrapper around <a href="' . lx_cmd_url('useradd') . '">useradd</a>: it asks interactively for the password, copies sensible defaults, creates the matching group, and sets up the home directory — everything a human account needs, in one guided command.</p>',
            '<p>On RHEL/Fedora systems <code>adduser</code> is simply a symlink to useradd — the guided experience does not exist there. Scripts that must run everywhere should call useradd directly.</p>',
        ],
        'usage' => [
            '<p>Create a normal user account interactively on Debian/Ubuntu</p>',
            '<p>Add a user to a group at creation time</p>',
            '<p>Create system accounts the friendly way</p>',
        ],
        'syntax' => 'adduser [OPTIONS] LOGIN',
        'params' => [
            ['f' => '--ingroup GROUP', 'd' => 'Primary group for the new user (default: a group named after the user).', 'e' => 'adduser --ingroup devs ana'],
            ['f' => '--gecos TEXT', 'd' => 'Full name / comment field, non-interactively.', 'e' => 'adduser --gecos "Ana Silva" ana'],
            ['f' => '--system', 'd' => 'Create a system user with low UID and nologin defaults.', 'e' => 'adduser --system --group svc'],
            ['f' => '--no-create-home', 'd' => 'Skip home creation (the wrapper creates it by default — unlike useradd).', 'e' => 'adduser --no-create-home temp'],
            ['f' => '--disabled-password', 'd' => 'Create without a password — SSH-key-only accounts.', 'e' => 'adduser --disabled-password deploy'],
        ],
        'examples' => [
            ['t' => 'The interactive flow', 'c' => 'sudo adduser ana', 'o' => [
                '$ sudo adduser ana',
                'Adding user `ana\' ...',
                'Adding new group `ana\' (1002) ...',
                'Creating home directory `/home/ana\' ...',
                'Copying files from `/etc/skel\' ...',
                'New password:',
                'Retype new password:',
                'passwd: password updated successfully',
                'Is the information correct? [Y/n]',
            ], 'x' => 'One command produced a fully working account: group, home with dotfiles, password set, GECOS filled. Compare useradd, where each of those is a separate flag.'],
            ['t' => 'An SSH-keys-only deploy user', 'c' => 'sudo adduser --disabled-password --gecos "Deploy" deploy', 'o' => [
                '$ sudo adduser --disabled-password --gecos "Deploy" deploy',
                'Adding user `deploy\' ...',
                'Creating home directory `/home/deploy\' ...',
                '# password login impossible — only SSH keys will work',
            ], 'x' => 'No password is set, so password login can never succeed — the account is usable exactly via authorized_keys. The standard shape for CI and deployment users.'],
        ],
        'mistakes' => [
            ['m' => 'Using adduser in portable scripts', 'd' => 'On RHEL/Fedora adduser IS useradd — your interactive assumptions silently break.', 'f' => 'In scripts use useradd with explicit flags; keep adduser for interactive Debian/Ubuntu work.'],
        ],
        'warnings' => ['adduser is Debian-family specific behavior; do not document procedures with it unless you know the target systems.'],
        'compat' => ['scope' => 'family', 'distros' => ['ubuntu', 'debian'], 'note' => 'Interactive wrapper on Debian/Ubuntu. On Fedora/RHEL/arch it is either absent or a plain symlink to useradd.'],
        'related' => ['useradd', 'usermod', 'userdel', 'passwd', 'addgroup'],
        'tags' => ['users', 'accounts', 'create', 'debian'],
        'refs' => [
            ['t' => 'man 8 adduser (Debian)', 'u' => 'https://manpages.debian.org/adduser'],
        ],
        'added' => '2026-09-08',
    ],

    'userdel' => [
        'name' => 'userdel',
        'cat' => 'users',
        'sub' => 'deleting-users',
        'level' => 'intermediate',
        'tagline' => 'Delete a user account',
        'overview' => [
            '<p><code>userdel</code> removes an account from <code>/etc/passwd</code> and friends. By default the user\'s home directory survives; <code>-r</code> removes it (plus the mail spool) as well. The question worth pausing on is always the files: deleting an account leaves its files ownerless (owned by a bare UID), which a future account may inherit if it reuses that UID.</p>',
            '<p>Standard offboarding: verify what the user owns, archive it, then delete with <code>-r</code> — or deliberately without -r when the data must stay.</p>',
        ],
        'usage' => [
            '<p>Remove accounts when people or services leave</p>',
            '<p>Archive-then-delete offboarding workflow</p>',
            '<p>Clean up test or temporary accounts</p>',
        ],
        'syntax' => 'userdel [OPTIONS] LOGIN',
        'params' => [
            ['f' => '-r, --remove', 'd' => 'Remove the home directory and mail spool too.', 'e' => 'userdel -r tempuser'],
            ['f' => '-f, --force', 'd' => 'Force removal even if the user is still logged in.', 'e' => 'userdel -rf stuck'],
            ['f' => '-Z', 'd' => 'Remove the SELinux mapping (RHEL/Fedora).', 'e' => 'userdel -Z ana'],
        ],
        'examples' => [
            ['t' => 'The offboarding sequence', 'c' => 'sudo find / -user ana 2>/dev/null | head -4; sudo tar czf /srv/archive/ana-2026.tar.gz /home/ana; sudo userdel -r ana', 'o' => [
                '$ sudo find / -user ana 2>/dev/null | head -4',
                '/home/ana',
                '/home/ana/.ssh',
                '/srv/reports/quarterly.md',
                '$ sudo tar czf /srv/archive/ana-2026.tar.gz /home/ana',
                '$ sudo userdel -r ana',
            ], 'x' => 'Three deliberate steps: find everything she owns (note the file outside the home!), archive it, then remove account + home. The quarterly.md in /srv would otherwise become an ownerless orphan.'],
        ],
        'mistakes' => [
            ['m' => 'userdel -r as the first step', 'd' => 'The home directory is deleted immediately — no undo, and files elsewhere on the system are left orphaned.', 'f' => 'Audit with find first; archive what matters; then delete.'],
            ['m' => 'Deleting while the user is logged in', 'd' => 'userdel refuses (or warns) — their running session still holds the UID.', 'f' => 'Terminate the sessions first (pkill -u LOGIN) or use -f knowingly.'],
        ],
        'warnings' => ['-r deletes the home directory permanently. Without -r, the files stay but become owned by a raw UID — a security consideration when UIDs get recycled to future accounts.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['useradd', 'usermod', 'groupdel', 'find'],
        'tags' => ['users', 'accounts', 'delete', 'offboarding'],
        'refs' => [
            ['t' => 'man 8 userdel', 'u' => 'https://man7.org/linux/man-pages/man8/userdel.8.html'],
        ],
        'added' => '2026-09-08',
    ],

    'usermod' => [
        'name' => 'usermod',
        'cat' => 'users',
        'sub' => 'modifying-users',
        'level' => 'intermediate',
        'tagline' => 'Modify an existing user account',
        'overview' => [
            '<p><code>usermod</code> changes an account\'s attributes: add it to groups, change its shell or home, lock or unlock it, set an expiry. The two options that cover most real work: <code>-aG</code> (append to supplementary groups) and <code>-L</code>/<code>-U</code> (lock/unlock).</p>',
            '<p>The single most famous footgun in Linux administration belongs to this command: <code>usermod -G</code> <em>without</em> <code>-a</code> replaces the entire group list, silently removing the user from every other group — including sudo.</p>',
        ],
        'usage' => [
            '<p>Grant a user sudo, docker or other group privileges</p>',
            '<p>Change login shells or home directories</p>',
            '<p>Temporarily lock an account (vacation, investigation)</p>',
            '<p>Rename a user or their login</p>',
        ],
        'syntax' => 'usermod [OPTIONS] LOGIN',
        'params' => [
            ['f' => '-aG GROUPS', 'd' => 'APPEND to supplementary groups. The -a is what keeps existing memberships.', 'e' => 'usermod -aG docker ana'],
            ['f' => '-G GROUPS', 'd' => 'REPLACE the supplementary group list entirely (dangerous without -a).', 'e' => '(avoid)'],
            ['f' => '-s SHELL', 'd' => 'Change the login shell.', 'e' => 'usermod -s /bin/zsh ana'],
            ['f' => '-L / -U', 'd' => 'Lock (prefix the password hash with !) / unlock the account.', 'e' => 'usermod -L suspect'],
            ['f' => '-d PATH -m', 'd' => 'New home directory; -m moves the current content over.', 'e' => 'usermod -d /home/new -m ana'],
            ['f' => '-l NEWNAME', 'd' => 'Rename the login (home directory is not renamed automatically).', 'e' => 'usermod -l anna ana'],
            ['f' => '-e DATE', 'd' => 'Set or clear the expiry date (-e "" for never).', 'e' => 'usermod -e "" ana'],
        ],
        'examples' => [
            ['t' => 'Add to a group — the right way', 'c' => 'sudo usermod -aG docker ana && id ana', 'o' => [
                '$ sudo usermod -aG docker ana',
                '$ id ana',
                'uid=1002(ana) gid=1002(ana) groups=1002(ana),27(sudo),998(docker)',
            ], 'x' => 'With -a, docker is appended — sudo membership survived. Log out and back in (or newgrp docker) for the new group to take effect in your session.'],
            ['t' => 'Lock and unlock an account', 'c' => 'sudo usermod -L departing && sudo passwd -S departing && sudo usermod -U departing', 'o' => [
                '$ sudo usermod -L departing',
                '$ sudo passwd -S departing',
                'departing L 11/15/2026 0 99999 7 -1',
                '$ sudo usermod -U departing',
            ], 'x' => 'The L in passwd -S output means locked: password authentication is impossible (SSH keys would still work — disable those separately if needed). -U reverses it.'],
        ],
        'mistakes' => [
            ['m' => 'usermod -G sudo,docker ana (missing -a)', 'd' => 'The supplementary list is REPLACED — every group not named is removed, and on some setups the user loses sudo permanently.', 'f' => 'Always write <code>-aG</code>. If the damage is done: re-add the lost groups from another admin account or root shell.'],
            ['m' => 'Expecting group changes mid-session', 'd' => 'Group membership is fixed at login; your current shell keeps the old list.', 'f' => 'Log out and back in, or use <code>newgrp GROUP</code> for a subshell with the new membership.'],
        ],
        'warnings' => ['Never usermod the account you are currently logged in as for shell/group changes you might need to recover from — a mistake can lock you out of your own admin session. Use a second terminal to verify before closing the first.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['useradd', 'userdel', 'passwd', 'groups', 'gpasswd'],
        'tags' => ['users', 'groups', 'modify', 'admin'],
        'refs' => [
            ['t' => 'man 8 usermod', 'u' => 'https://man7.org/linux/man-pages/man8/usermod.8.html'],
        ],
        'popular' => true,
        'added' => '2026-09-08',
    ],

    'passwd' => [
        'name' => 'passwd',
        'cat' => 'users',
        'sub' => 'passwords',
        'level' => 'beginner',
        'tagline' => 'Change a user password',
        'overview' => [
            '<p><code>passwd</code> sets or changes passwords. Run bare, it changes <em>your own</em> password (verifying the old one first); as root with a username argument, it sets anyone\'s password without knowing the old one — the standard way to bootstrap a new account or rescue a locked-out user.</p>',
            '<p>It also manages password <em>state</em>: lock and unlock accounts (<code>-l</code>/<code>-u</code>), expire a password to force a change at next login (<code>-e</code>), and report status (<code>-S</code>). Passwords are stored as salted hashes in <code>/etc/shadow</code>, readable only by root.</p>',
        ],
        'usage' => [
            '<p>Change your own password</p>',
            '<p>Set an initial password for a new account (as root)</p>',
            '<p>Force a password change at next login</p>',
            '<p>Lock or unlock accounts</p>',
        ],
        'syntax' => 'passwd [OPTIONS] [LOGIN]',
        'params' => [
            ['f' => '(no options)', 'd' => 'Change your own password (old password required).', 'e' => 'passwd'],
            ['f' => 'LOGIN (as root)', 'd' => 'Set that user\'s password without the old one.', 'e' => 'sudo passwd ana'],
            ['f' => '-S, --status', 'd' => 'Report password state: OK, locked (L), no password (NP), and aging info.', 'e' => 'passwd -S ana'],
            ['f' => '-l / -u', 'd' => 'Lock / unlock the password (same effect as usermod -L/-U).', 'e' => 'sudo passwd -l ana'],
            ['f' => '-e, --expire', 'd' => 'Expire the password immediately — forces a change on next login.', 'e' => 'sudo passwd -e ana'],
            ['f' => '-d', 'd' => 'Delete the password (passwordless login — almost always a mistake).', 'e' => '(avoid)'],
        ],
        'examples' => [
            ['t' => 'Set a new user’s password', 'c' => 'sudo passwd ana', 'o' => [
                '$ sudo passwd ana',
                'New password:',
                'Retype new password:',
                'passwd: password updated successfully',
            ], 'x' => 'Root does not need the old password. The quality checks (length/complexity) come from PAM and apply even to root on most systems.'],
            ['t' => 'Force a change at first login', 'c' => 'sudo passwd -e newhire', 'o' => [
                '$ sudo passwd -e newhire',
                'passwd: password expiry information changed.',
            ], 'x' => 'You hand over a temporary password; the system demands a fresh one the moment the user logs in — the temp password never lingers.'],
        ],
        'mistakes' => [
            ['m' => 'passwd user as a normal user', 'd' => 'Only root may set other people\'s passwords; normal users get “You may not view or modify password information”.', 'f' => 'Use sudo, or the user runs passwd themselves.'],
            ['m' => 'Echoing passwords into scripts', 'd' => 'passwd refuses stdin by design — piping “newpass\\nnewpass” fails.', 'f' => 'Use <code>chpasswd</code> for scripted bulk password sets, with proper file permissions.'],
        ],
        'warnings' => ['A deleted password (-d) allows login without any password — effectively opening the account. The only defensible use is throwaway VMs, if that.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['useradd', 'usermod', 'chage', 'su', 'sudo'],
        'tags' => ['password', 'security', 'accounts'],
        'refs' => [
            ['t' => 'man 1 passwd', 'u' => 'https://man7.org/linux/man-pages/man1/passwd.1.html'],
            ['t' => 'man 5 shadow (the password store)', 'u' => 'https://man7.org/linux/man-pages/man5/shadow.5.html'],
        ],
        'popular' => true,
        'added' => '2026-09-08',
    ],

    'groupadd' => [
        'name' => 'groupadd',
        'cat' => 'users',
        'sub' => 'managing-groups',
        'level' => 'beginner',
        'tagline' => 'Create a new group',
        'overview' => [
            '<p><code>groupadd</code> creates a group — the shared-identity construct that permissions and ACLs key on. Groups are how a Linux system expresses teams: create <code>analysts</code>, add members with <a href="' . lx_cmd_url('usermod') . '">usermod -aG</a>, then chgrp/chmod the shared directories (or add the SGID bit so new files inherit the group).</p>',
            '<p>Group entries live in <code>/etc/group</code> (name, GID, member list); the machine-readable source for tools is that one line.</p>',
        ],
        'usage' => [
            '<p>Create team groups for shared directories</p>',
            '<p>Create system groups for services</p>',
        ],
        'syntax' => 'groupadd [OPTIONS] GROUP',
        'params' => [
            ['f' => '-g GID', 'd' => 'Specific group ID.', 'e' => 'groupadd -g 1050 analysts'],
            ['f' => '-r, --system', 'd' => 'System group (GID below 1000).', 'e' => 'groupadd -r svc'],
        ],
        'examples' => [
            ['t' => 'A team group from zero to shared folder', 'c' => 'sudo groupadd analysts && sudo usermod -aG analysts ana && getent group analysts', 'o' => [
                '$ sudo groupadd analysts',
                '$ sudo usermod -aG analysts ana',
                '$ getent group analysts',
                'analysts:x:1010:ana',
            ], 'x' => 'The group exists (GID 1010) with ana as its first member. Next: chgrp analysts on the shared directory and chmod g+rws for SGID inheritance.'],
        ],
        'mistakes' => [
            ['m' => 'Adding users by editing /etc/group by hand', 'd' => 'It works, until two admins edit simultaneously or a typo breaks every login.', 'f' => 'Use usermod -aG / gpasswd -a — they lock the file correctly.'],
        ],
        'warnings' => ['GIDs are chosen automatically by default — resist hardcoding them unless you must match another system (e.g. NFS).'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['groupmod', 'groupdel', 'usermod', 'chgrp', 'getent'],
        'tags' => ['groups', 'create', 'teams'],
        'refs' => [
            ['t' => 'man 8 groupadd', 'u' => 'https://man7.org/linux/man-pages/man8/groupadd.8.html'],
        ],
        'added' => '2026-09-12',
    ],

    'groupmod' => [
        'name' => 'groupmod',
        'cat' => 'users',
        'sub' => 'managing-groups',
        'level' => 'beginner',
        'tagline' => 'Modify a group',
        'overview' => [
            '<p><code>groupmod</code> renames a group or changes its GID. Renaming is safe and common (“team-a” becomes “data-eng”); changing a GID is heavier, because every file stamped with the old numeric GID keeps pointing at a number that no longer resolves.</p>',
        ],
        'usage' => [
            '<p>Rename teams as organizations change</p>',
            '<p>Match GIDs across systems (NFS, shared storage)</p>',
        ],
        'syntax' => 'groupmod [OPTIONS] GROUP',
        'params' => [
            ['f' => '-n NEWNAME', 'd' => 'Rename the group.', 'e' => 'groupmod -n data-eng analysts'],
            ['f' => '-g GID', 'd' => 'Change the group ID — existing files keep the old numeric GID.', 'e' => 'groupmod -g 1600 analysts'],
        ],
        'examples' => [
            ['t' => 'Rename a team', 'c' => 'sudo groupmod -n data-eng analysts && getent group data-eng', 'o' => [
                '$ sudo groupmod -n data-eng analysts',
                '$ getent group data-eng',
                'data-eng:x:1010:ana',
            ], 'x' => 'Same GID (1010), new name — permissions continue to work untouched, because the kernel tracks groups by number. Users see the new name at next login.'],
        ],
        'mistakes' => [
            ['m' => 'Changing GID without fixing files', 'd' => 'After -g, all group-owned files still carry the old GID and display as bare numbers in ls -l.', 'f' => 'Follow with <code>find / -group OLDGID -exec chgrp NEWGROUP {} +</code>.'],
        ],
        'warnings' => ['A GID change is a filesystem-wide event — schedule it, and check shared/network storage too.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['groupadd', 'groupdel', 'usermod', 'find'],
        'tags' => ['groups', 'rename', 'modify'],
        'refs' => [
            ['t' => 'man 8 groupmod', 'u' => 'https://man7.org/linux/man-pages/man8/groupmod.8.html'],
        ],
        'added' => '2026-09-12',
    ],

    'groupdel' => [
        'name' => 'groupdel',
        'cat' => 'users',
        'sub' => 'managing-groups',
        'level' => 'beginner',
        'tagline' => 'Delete a group',
        'overview' => [
            '<p><code>groupdel</code> removes a group entry. It refuses if the group is any user\'s <em>primary</em> group (that would orphan the account), but happily removes supplementary groups — and leaves files stamped with the now-dead GID behind.</p>',
        ],
        'usage' => [
            '<p>Clean up groups when teams are dissolved</p>',
            '<p>Remove service groups together with their accounts</p>',
        ],
        'syntax' => 'groupdel GROUP',
        'params' => [
            ['f' => '-f, --force', 'd' => 'Delete even if it is someone\'s primary group (user modification side effects — avoid).', 'e' => '(avoid)'],
        ],
        'examples' => [
            ['t' => 'Dissolve a team, keep the files', 'c' => 'sudo find /srv -group analysts | head -3; sudo groupdel analysts', 'o' => [
                '$ sudo find /srv -group analysts | head -3',
                '/srv/reports',
                '/srv/reports/quarterly.md',
                '$ sudo groupdel analysts',
            ], 'x' => 'The audit shows what the group owns; after deletion those files display a numeric GID (e.g. 1010) in ls -l. Decide: re-group them (chgrp -R data-eng /srv/reports) or archive.'],
        ],
        'mistakes' => [
            ['m' => 'groupdel on a primary group', 'd' => '“cannot remove the primary group of user ana” — the account would be broken.', 'f' => 'Delete or change the user first (userdel / usermod -g).'],
        ],
        'warnings' => ['Deleting a group leaves its files orphaned by GID — if that number is later reused by a new group, the new group inherits access to those files. Clean up ownership when you delete.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'Part of shadow-utils — preinstalled everywhere.'],
        'related' => ['groupadd', 'groupmod', 'userdel', 'find'],
        'tags' => ['groups', 'delete', 'cleanup'],
        'refs' => [
            ['t' => 'man 8 groupdel', 'u' => 'https://man7.org/linux/man-pages/man8/groupdel.8.html'],
        ],
        'added' => '2026-09-12',
    ],

    'groups' => [
        'name' => 'groups',
        'cat' => 'users',
        'sub' => 'user-identity',
        'level' => 'beginner',
        'tagline' => 'Show group memberships',
        'overview' => [
            '<p><code>groups</code> prints the groups a user belongs to: their primary group first, then every supplementary group. With no argument it reports for the current user — the one-line answer to “why can/can\'t I access that file?”.</p>',
            '<p>It is the compact sibling of <code>id</code>, which additionally shows UID/GID numbers and is preferred in scripts (numbers are unambiguous even when names are missing).</p>',
        ],
        'usage' => [
            '<p>Check your own group memberships</p>',
            '<p>Verify a user was added to a group (sudo, docker…)</p>',
            '<p>Diagnose permission-denied situations</p>',
        ],
        'syntax' => 'groups [USER]',
        'params' => [
            ['f' => 'USER', 'd' => 'Whose memberships to print (default: you).', 'e' => 'groups ana'],
        ],
        'examples' => [
            ['t' => 'Why can’t I use docker?', 'c' => 'groups && groups ana', 'o' => [
                '$ groups',
                'user sudo developers',
                '$ groups ana',
                'ana : ana sudo developers docker',
            ], 'x' => 'You (user) are NOT in docker — ana is. Either log in as ana, or add yourself: sudo usermod -aG docker user (then re-login). One command, one clear diagnosis.'],
        ],
        'mistakes' => [
            ['m' => 'Checking groups before re-login', 'd' => 'You added yourself to a group, but groups still shows the old list — membership is fixed at login time.', 'f' => 'Log out/in, start a fresh SSH session, or <code>newgrp docker</code> for a quick subshell.'],
        ],
        'warnings' => ['groups reads the account databases, not your live session token — for what the CURRENT process actually holds, use <code>id -nG</code>.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['id', 'usermod', 'getent', 'gpasswd'],
        'tags' => ['groups', 'identity', 'permissions'],
        'refs' => [
            ['t' => 'GNU coreutils manual — groups', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/groups-invocation.html'],
        ],
        'added' => '2026-09-12',
    ],
];
