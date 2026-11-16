<?php
/**
 * LINUXORA — Command docs: 19 Linux Administration + 20 Advanced Linux.
 * modprobe, lsmod, rmmod, sysctl, ulimit, chroot, grub-install, update-grub (19)
 * mkfifo, unshare, nsenter, getcap, setcap (20)
 */

return [

    'modprobe' => [
        'name' => 'modprobe',
        'cat' => 'admin',
        'sub' => 'kernel-modules',
        'level' => 'advanced',
        'tagline' => 'Load and unload kernel modules',
        'overview' => [
            '<p><code>modprobe</code> adds and removes kernel modules — the loadable drivers and features (filesystems, network protocols, device drivers) that extend the running kernel without rebooting. It resolves module dependencies automatically: loading the Bluetooth stack pulls in its prerequisite modules; <a href="' . lx_cmd_url('insmod') . '">insmod</a>-style raw loading does not.</p>',
            '<p>Most modules load automatically when hardware appears. modprobe is for the exceptions: loading a feature on demand (nf_conntrack), unloading and reloading a driver to reset it, or blacklisting a problematic module.</p>',
        ],
        'usage' => [
            '<p>Load a module with its dependencies</p>',
            '<p>Remove/reload a misbehaving driver</p>',
            '<p>Load modules with parameters</p>',
        ],
        'syntax' => 'sudo modprobe [OPTIONS] MODULE [PARAMS...]',
        'params' => [
            ['f' => 'MODULE', 'd' => 'Load the module (dependencies resolved).', 'e' => 'sudo modprobe nfs'],
            ['f' => '-r, --remove', 'd' => 'Remove a module and its now-unused dependencies.', 'e' => 'sudo modprobe -r e1000e'],
            ['f' => 'param=value', 'd' => 'Pass module parameters at load time.', 'e' => 'sudo modprobe thinkpad_acpi fan_control=1'],
            ['f' => '-c', 'd' => 'Show the effective configuration (aliases, options, blacklists).', 'e' => 'modprobe -c | head'],
            ['f' => '--show-depends', 'd' => 'List what would be loaded, without loading.', 'e' => 'modprobe --show-depends xfs'],
        ],
        'examples' => [
            ['t' => 'Load a feature on demand', 'c' => 'sudo modprobe br_netfilter && lsmod | grep br_netfilter', 'o' => [
                '$ sudo modprobe br_netfilter',
                '$ lsmod | grep br_netfilter',
                'br_netfilter           28672  0',
            ], 'x' => 'The bridge-netfilter module is required for Kubernetes networking — an hour of “why doesn\'t my cluster see traffic” ends with this one command. Effectively instantly, without a reboot.'],
            ['t' => 'Reset a wedged driver', 'c' => 'sudo modprobe -r e1000e && sudo modprobe e1000e', 'o' => [
                '$ sudo modprobe -r e1000e',
                '$ sudo modprobe e1000e',
                '$ journalctl -k --since "1 minute ago" | tail -3',
                'Nov 15 17:12:40 ws kernel: e1000e 0000:00:1f.6 eth0: NIC Link is Up 1000 Mbps',
            ], 'x' => 'The driver reloaded and re-probed the hardware — the NIC reset without a reboot. Check dmesg/journalctl -k afterwards to confirm the device came back healthy.'],
        ],
        'mistakes' => [
            ['m' => 'Module in use refuses removal', 'd' => '“Module … is in use” — a process or dependent module holds it.', 'f' => 'Find dependents with lsmod (the “used by” column), close the consumers, then remove. Order matters.'],
            ['m' => 'Disappearing after reboot', 'd' => 'modprobe loads for THIS boot only.', 'f' => 'Persist: list the module in /etc/modules-load.d/*.conf; parameters go in /etc/modprobe.d/*.conf as “options module param=value”.'],
        ],
        'warnings' => ['Removing drivers for storage/networking that the system is using can hang or disconnect the machine — know what holds the module before -r.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'kmod — preinstalled everywhere.'],
        'related' => ['lsmod', 'rmmod', 'sysctl', 'dmesg'],
        'tags' => ['kernel', 'modules', 'drivers', 'hardware'],
        'refs' => [
            ['t' => 'man 8 modprobe', 'u' => 'https://man7.org/linux/man-pages/man8/modprobe.8.html'],
            ['t' => 'Kernel modules — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Kernel_module'],
        ],
        'added' => '2026-09-25',
    ],

    'lsmod' => [
        'name' => 'lsmod',
        'cat' => 'admin',
        'sub' => 'kernel-modules',
        'level' => 'beginner',
        'tagline' => 'List loaded kernel modules',
        'overview' => [
            '<p><code>lsmod</code> shows every module currently loaded in the kernel: name, size, use count, and which modules depend on it. It is a formatted view of /proc/modules — the quick inventory for “is that driver loaded?” and the dependency map needed before unloading anything.</p>',
        ],
        'usage' => [
            '<p>Check whether a driver or feature module is loaded</p>',
            '<p>Find what depends on a module before removing it</p>',
            '<p>Inventory hardware support after plugging devices</p>',
        ],
        'syntax' => 'lsmod',
        'params' => [
            ['f' => '(no options)', 'd' => 'Print the full module table; filter with grep.', 'e' => 'lsmod | grep -i snd'],
        ],
        'examples' => [
            ['t' => 'The audio stack', 'c' => 'lsmod | grep -E "^snd" | head -5', 'o' => [
                '$ lsmod | grep -E "^snd" | head -5',
                'snd_hda_codec_generic    98304  1',
                'snd_hda_intel           61440  4',
                'snd_hda_codec          180224  2 snd_hda_intel,snd_hda_codec_generic',
                'snd_hda_core           110592  2 snd_hda_intel,snd_hda_codec',
                'snd_pcm                155648  3 snd_hda_intel,snd_hda_codec,snd_hda_core',
            ], 'x' => 'A dependency chain in table form: snd_hda_codec is used by two modules (listed by name), snd_pcm by three. The “used by” column is exactly what modprobe -r consults before removing — and what you should read first.'],
        ],
        'mistakes' => [
            ['m' => 'Reading size as memory cost', 'd' => 'The size column is the module\'s code+data size, not dynamic allocation — informative, not a budget.', 'f' => 'For actual memory questions use free/slabtop.'],
        ],
        'warnings' => ['Module lists differ wildly between systems (built-in vs modular kernels) — a module missing from lsmod may be compiled INTO the kernel rather than absent. Check /proc/config.gz or the kernel config when in doubt.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'kmod — preinstalled everywhere.'],
        'related' => ['modprobe', 'rmmod', 'lspci', 'dmesg'],
        'tags' => ['kernel', 'modules', 'inventory'],
        'refs' => [
            ['t' => 'man 8 lsmod', 'u' => 'https://man7.org/linux/man-pages/man8/lsmod.8.html'],
        ],
        'added' => '2026-10-02',
    ],

    'rmmod' => [
        'name' => 'rmmod',
        'cat' => 'admin',
        'sub' => 'kernel-modules',
        'level' => 'advanced',
        'tagline' => 'Unload a kernel module (low-level)',
        'overview' => [
            '<p><code>rmmod</code> removes a loaded kernel module — the low-level tool. It does NOT resolve dependencies (unlike <a href="' . lx_cmd_url('modprobe') . '">modprobe -r</a>) and refuses modules that are in use. In practice, prefer modprobe -r for everything; rmmod matters when you need exactly-one-module-removed semantics or are studying the module system itself.</p>',
        ],
        'usage' => [
            '<p>Unload a specific module, nothing else</p>',
            '<p>Understand the dependency rules modprobe automates</p>',
        ],
        'syntax' => 'sudo rmmod [OPTIONS] MODULE...',
        'params' => [
            ['f' => '-f, --force', 'd' => 'Force removal even if in use — dangerous, kernel-taint territory.', 'e' => '(avoid)'],
            ['f' => '-v', 'd' => 'Verbose: report what is being done.', 'e' => 'sudo rmmod -v olddrv'],
        ],
        'examples' => [
            ['t' => 'The dependency refusal, working as designed', 'c' => 'sudo rmmod snd_hda_core', 'o' => [
                '$ sudo rmmod snd_hda_core',
                'rmmod: ERROR: Module snd_hda_core is in use by: snd_hda_intel',
            ], 'x' => 'A dependent module holds it — the kernel refuses to pull the floor out. The correct path: remove the dependents first (or let modprobe -r compute the order). This error IS the safety system.'],
        ],
        'mistakes' => [
            ['m' => 'rmmod where modprobe -r fits', 'd' => 'rmmod leaves dependency chains intact and fails more often; modprobe -r removes cleanly.', 'f' => 'Default to <code>sudo modprobe -r MODULE</code>; keep rmmod for surgical cases.'],
        ],
        'warnings' => ['-f (forced removal) can crash the kernel outright — it exists for kernel developers, not operations. Never on production systems.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'kmod — preinstalled everywhere.'],
        'related' => ['modprobe', 'lsmod'],
        'tags' => ['kernel', 'modules', 'unload'],
        'refs' => [
            ['t' => 'man 8 rmmod', 'u' => 'https://man7.org/linux/man-pages/man8/rmmod.8.html'],
        ],
        'added' => '2026-10-02',
    ],

    'sysctl' => [
        'name' => 'sysctl',
        'cat' => 'admin',
        'sub' => 'sysctl',
        'level' => 'advanced',
        'tagline' => 'Read and tune kernel parameters at runtime',
        'overview' => [
            '<p><code>sysctl</code> reads and writes the kernel\'s tunables — the thousands of runtime knobs under /proc/sys: networking buffers, forwarding, swap aggressiveness, file-handle limits, security behaviors. Reading is safe and instant; writing applies immediately without rebooting.</p>',
            '<p>Runtime changes vanish at boot. Persistence lives in <code>/etc/sysctl.d/*.conf</code> (loaded by systemd-sysctl); the standard workflow is tune live with sysctl -w, then save the winner to a config file.</p>',
        ],
        'usage' => [
            '<p>Read current kernel parameter values</p>',
            '<p>Enable IP forwarding, tune TCP buffers, adjust swap behavior</p>',
            '<p>Apply persistent tuning via /etc/sysctl.d/</p>',
        ],
        'syntax' => 'sysctl [OPTIONS] [PARAM[=VALUE]]',
        'params' => [
            ['f' => 'PARAM', 'd' => 'Read one parameter (dots for slashes: net.ipv4.ip_forward).', 'e' => 'sysctl net.ipv4.ip_forward'],
            ['f' => '-w PARAM=VALUE', 'd' => 'Write a value now (runtime only).', 'e' => 'sudo sysctl -w net.ipv4.ip_forward=1'],
            ['f' => '-a', 'd' => 'List everything (thousands of lines — grep it).', 'e' => 'sysctl -a | grep tcp_mem'],
            ['f' => '-p [FILE]', 'd' => 'Apply all settings from a file (default /etc/sysctl.conf).', 'e' => 'sudo sysctl -p /etc/sysctl.d/99-tuning.conf'],
            ['f' => '-N', 'd' => 'Print names only — for discovery.', 'e' => 'sysctl -a -N | grep ipv4 | head'],
        ],
        'examples' => [
            ['t' => 'Turn a machine into a router', 'c' => 'sudo sysctl -w net.ipv4.ip_forward=1 && sysctl net.ipv4.ip_forward', 'o' => [
                '$ sudo sysctl -w net.ipv4.ip_forward=1',
                'net.ipv4.ip_forward = 1',
                '$ echo "net.ipv4.ip_forward=1" | sudo tee /etc/sysctl.d/99-router.conf',
                'net.ipv4.ip_forward=1',
            ], 'x' => 'The single switch that makes the kernel forward packets between interfaces — instantly active, then persisted via sysctl.d so it survives reboots. The foundation of every router, VPN gateway and Docker host.'],
            ['t' => 'Tune swap aggressiveness', 'c' => 'sysctl vm.swappiness && sudo sysctl -w vm.swappiness=10', 'o' => [
                '$ sysctl vm.swappiness',
                'vm.swappiness = 60',
                '$ sudo sysctl -w vm.swappiness=10',
                'vm.swappiness = 10',
            ], 'x' => 'Default 60 tells the kernel to swap fairly eagerly; lowering to 10 keeps applications in RAM longer — the classic database-server tuning. Test live, measure, then persist only what helped.'],
        ],
        'mistakes' => [
            ['m' => 'Tuning disappears after reboot', 'd' => 'sysctl -w is runtime-only.', 'f' => 'Persist the setting in /etc/sysctl.d/99-*.conf and apply with <code>sudo sysctl -p</code> or reboot.'],
            ['m' => 'Copying tuning guides blindly', 'd' => 'Values tuned for one workload (web cache, 2012-era RAM sizes) wreck another (database, modern machines).', 'f' => 'Change one parameter at a time, measure with your workload, keep what demonstrably helps. Document why.'],
        ],
        'warnings' => ['Some parameters (security locks, BPF settings) are write-once and cannot be reverted without reboot. Read the parameter\'s docs before writing unfamiliar knobs.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere; systemd-sysctl loads /etc/sysctl.d at boot.'],
        'related' => ['ulimit', 'modprobe', 'free', 'ip'],
        'tags' => ['kernel', 'tuning', 'parameters', 'networking', 'runtime'],
        'refs' => [
            ['t' => 'man 8 sysctl', 'u' => 'https://man7.org/linux/man-pages/man8/sysctl.8.html'],
            ['t' => 'sysctl — Arch Wiki', 'u' => 'https://wiki.archlinux.org/title/Sysctl'],
        ],
        'popular' => true,
        'added' => '2026-09-25',
    ],

    'ulimit' => [
        'name' => 'ulimit',
        'cat' => 'admin',
        'sub' => 'limits',
        'level' => 'intermediate',
        'tagline' => 'Set resource limits for a shell and its children',
        'overview' => [
            '<p><code>ulimit</code> (a shell builtin) caps what processes launched from the current shell may consume: open files, processes, memory, core dumps, file sizes. Two flavors per limit: the <strong>soft</strong> limit (currently enforced, raisable by you up to the hard limit) and the <strong>hard</strong> limit (ceiling, only root raises).</p>',
            '<p>The everyday reason it matters: “too many open files” on servers. The fix — raise nofile for the service, via systemd (LimitNOFILE=, the modern way) or the classic /etc/security/limits.conf.</p>',
        ],
        'usage' => [
            '<p>Check current limits (ulimit -a)</p>',
            '<p>Raise the open-files limit for heavy services</p>',
            '<p>Contain experimental scripts (max memory, processes)</p>',
        ],
        'syntax' => 'ulimit [OPTIONS] [LIMIT]',
        'params' => [
            ['f' => '-a', 'd' => 'Show all current (soft) limits.', 'e' => 'ulimit -a'],
            ['f' => '-n [N]', 'd' => 'Open file descriptors — read or set the famous one.', 'e' => 'ulimit -n 65535'],
            ['f' => '-u [N]', 'd' => 'Maximum processes for this user.', 'e' => 'ulimit -u 4096'],
            ['f' => '-v [N]', 'd' => 'Virtual memory cap in KiB.', 'e' => 'ulimit -v 2097152'],
            ['f' => '-S / -H', 'd' => 'Operate on the soft / hard limit.', 'e' => 'ulimit -Hn'],
            ['f' => '-c [N]', 'd' => 'Core dump size (0 disables, unlimited enables crash dumps).', 'e' => 'ulimit -c unlimited'],
        ],
        'examples' => [
            ['t' => 'The classic file-descriptor wall', 'c' => 'ulimit -n; ulimit -Hn; ulimit -n 8192 2>/dev/null || echo "hard limit reached — need systemd or limits.conf"', 'o' => [
                '$ ulimit -n',
                '1024',
                '$ ulimit -Hn',
                '1048576',
                '$ ulimit -n 8192',
                '$ ulimit -n',
                '8192',
            ], 'x' => 'The soft limit (1024) is what the service actually hit; the hard ceiling is a million. Raised to 8192 for this shell — but a systemd service needs LimitNOFILE=8192 in its unit (or a drop-in) instead, because services do not run through your shell.'],
            ['t' => 'A safety cage for experiments', 'c' => '( ulimit -v 4194304 -u 512; ./experimental-script.sh )', 'o' => [
                '$ ( ulimit -v 4194304 -u 512; ./experimental-script.sh )',
                './experimental-script.sh: fork: retry: Resource temporarily unavailable',
            ], 'x' => 'The subshell limited memory to 4 GiB and processes to 512 — the script hit the fork cap and failed SAFELY instead of taking the machine down with it. A five-second containment for untrusted or buggy code.'],
        ],
        'mistakes' => [
            ['m' => 'ulimit in one shell, service in another', 'd' => 'ulimit affects only the current shell and children — a service started by systemd never saw your change.', 'f' => 'For services: <code>sudo systemctl edit myapp</code> → LimitNOFILE=65535, restart. For login shells: /etc/security/limits.conf.'],
            ['m' => 'Raising limits above the hard cap', 'd' => '“cannot modify limit: Operation not permitted” — the hard limit blocks you.', 'f' => 'Root can raise hard limits (or pam_limits/systemd settings); non-root cannot, by design.'],
        ],
        'warnings' => ['ulimit -v on the shell of a dynamic program can break it (the loader mmaps libraries); prefer cgroup memory limits (systemd MemoryMax) for real containment.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'POSIX shell builtin — identical everywhere; systemd units are the modern persistence layer.'],
        'related' => ['sysctl', 'systemctl', 'getconf', 'ps'],
        'tags' => ['limits', 'resources', 'files', 'shell'],
        'refs' => [
            ['t' => 'GNU Bash manual (ulimit builtin)', 'u' => 'https://www.gnu.org/software/bash/manual/html_node/Bourne-Shell-Builtins.html'],
            ['t' => 'limits.conf — the login-time layer', 'u' => 'https://man7.org/linux/man-pages/man5/limits.conf.5.html'],
        ],
        'added' => '2026-10-08',
    ],

    'chroot' => [
        'name' => 'chroot',
        'cat' => 'admin',
        'sub' => 'chroot',
        'level' => 'advanced',
        'tagline' => 'Run a process with a different root directory',
        'overview' => [
            '<p><code>chroot</code> changes what a process sees as <code>/</code> — confining it to a directory subtree that becomes its entire filesystem. Classic uses: building minimal rescue environments, repairing a broken system from a live USB (chroot into the installed OS), and sandboxing build tools.</p>',
            '<p>What chroot is NOT: a security boundary. It does not virtualize the network, processes, or devices; root inside can often escape. For real isolation, see namespaces (<a href="' . lx_guide_url('namespaces') . '">guide</a>) or containers, which use chroot\'s modern relative (pivot_root) plus actual isolation layers.</p>',
        ],
        'usage' => [
            '<p>Repair an installed system from a live USB</p>',
            '<p>Build and test packages in a minimal directory tree</p>',
            '<p>Run legacy binaries with their own library set</p>',
        ],
        'syntax' => 'sudo chroot [OPTIONS] NEWROOT [COMMAND]',
        'params' => [
            ['f' => 'NEWROOT CMD', 'd' => 'Run CMD (default: a shell) with NEWROOT as its /.', 'e' => 'sudo chroot /mnt/sysroot /bin/bash'],
            ['f' => '-u USER', 'd' => 'Run as a user inside the chroot after entering.', 'e' => 'sudo chroot /mnt/root -u builder'],
        ],
        'examples' => [
            ['t' => 'The repair-a-broken-system flow', 'c' => 'sudo mount /dev/nvme0n1p2 /mnt && sudo mount --rbind /dev /mnt/dev && sudo mount --rbind /proc /mnt/proc && sudo mount --rbind /sys /mnt/sys && sudo chroot /mnt /bin/bash', 'o' => [
                '$ sudo mount /dev/nvme0n1p2 /mnt',
                '$ sudo mount --rbind /dev /mnt/dev',
                '$ sudo mount --rbind /proc /mnt/proc',
                '$ sudo mount --rbind /sys /mnt/sys',
                '$ sudo chroot /mnt /bin/bash',
                'root@broken-system:/# grub-install /dev/nvme0n1 && update-grub',
            ], 'x' => 'From a live USB: the broken system\'s root mounted at /mnt, the three virtual filesystems bind-mounted in (without /dev and /proc almost nothing works inside), then chroot — and you are “inside” the installed OS, running its own grub-install to fix its bootloader.'],
        ],
        'mistakes' => [
            ['m' => 'Forgetting to bind /dev /proc /sys', 'd' => 'Inside the chroot: no devices, no process info — commands fail confusingly.', 'f' => 'Bind the three virtual filesystems before entering (see the example).'],
            ['m' => 'chroot as a security feature', 'd' => 'A root process inside can mount, mknod and generally escape; chroot predates the threat model.', 'f' => 'For untrusted code use containers/namespaces; keep chroot for repair and build contexts you control.'],
        ],
        'warnings' => ['Files edited “inside” are the real files of the target tree — a careless rm inside a chroot is a real rm on that system.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'coreutils — preinstalled everywhere.'],
        'related' => ['mount', 'unshare', 'systemd-nspawn'],
        'tags' => ['chroot', 'isolation', 'rescue', 'filesystem'],
        'refs' => [
            ['t' => 'man 1 chroot (coreutils)', 'u' => 'https://man7.org/linux/man-pages/man1/chroot.1.html'],
            ['t' => 'man 2 chroot (the syscall semantics)', 'u' => 'https://man7.org/linux/man-pages/man2/chroot.2.html'],
        ],
        'added' => '2026-09-28',
    ],

    'grub-install' => [
        'name' => 'grub-install',
        'cat' => 'admin',
        'sub' => 'bootloader',
        'level' => 'advanced',
        'tagline' => 'Install the GRUB bootloader to a disk',
        'overview' => [
            '<p><code>grub-install</code> writes the GRUB bootloader code to a disk\'s boot sector / EFI partition. You run it after partitioning changes, disk replacements, or when the boot code is damaged (“GRUB rescue” prompt). It places stage-1 code and generates the core image; the menu itself comes from the config (see <a href="' . lx_cmd_url('update-grub') . '">update-grub</a>).</p>',
            '<p>Two worlds: BIOS systems install to the DISK (<code>grub-install /dev/sda</code>); UEFI systems install into the EFI partition (<code>grub-install --efi-directory=/boot/efi</code>), where the firmware finds it via NVRAM entries.</p>',
        ],
        'usage' => [
            '<p>Reinstall GRUB after disk or partition changes</p>',
            '<p>Repair a broken bootloader from a live USB + chroot</p>',
            '<p>Install GRUB to a new EFI system</p>',
        ],
        'syntax' => 'sudo grub-install [OPTIONS] DEVICE | --efi-directory=DIR',
        'params' => [
            ['f' => '/dev/sdX (BIOS)', 'd' => 'Install boot code to the disk\'s MBR.', 'e' => 'sudo grub-install /dev/sda'],
            ['f' => '--efi-directory=DIR (UEFI)', 'd' => 'Install into the EFI system partition mounted at DIR.', 'e' => 'sudo grub-install --efi-directory=/boot/efi --bootloader-id=ubuntu'],
            ['f' => '--boot-directory=DIR', 'd' => 'Where GRUB\'s files live (default /boot).', 'e' => 'sudo grub-install --boot-directory=/mnt/boot /dev/sda'],
            ['f' => '--removable', 'd' => 'Install to the fallback EFI path — boots from USB on any UEFI machine.', 'e' => 'grub-install --removable ...'],
        ],
        'examples' => [
            ['t' => 'UEFI reinstall (the common case)', 'c' => 'sudo grub-install --efi-directory=/boot/efi --bootloader-id=ubuntu && sudo update-grub', 'o' => [
                '$ sudo grub-install --efi-directory=/boot/efi --bootloader-id=ubuntu',
                'Installing for x86_64-efi platform.',
                'Installation finished. No error occurred.',
                '$ sudo update-grub',
                'Generating grub configuration ...',
                'Found linux image: /boot/vmlinuz-6.8.0-49-generic',
            ], 'x' => 'grub-install placed the EFI binary and registered the boot entry; update-grub wrote the menu (kernels found). The two commands together are the complete bootloader repair — order matters: install first, config second.'],
        ],
        'mistakes' => [
            ['m' => 'grub-install to a partition (BIOS)', 'd' => 'Installing to /dev/sda1 instead of /dev/sda writes to a partition boot record most setups never chainload.', 'f' => 'BIOS installs target the WHOLE DISK (no number); UEFI installs target the EFI partition via --efi-directory.'],
            ['m' => 'Wrong EFI mode (BIOS vs UEFI mismatch)', 'd' => 'A BIOS-mode grub-install on a UEFI-booting system yields an unbootable disk — the firmware never looks at the MBR.', 'f' => 'Check with <code>[ -d /sys/firmware/efi ] &amp;&amp; echo UEFI || echo BIOS</code> before choosing the mode.'],
        ],
        'warnings' => ['Installing a bootloader writes to the most sensitive sectors of a disk. Verify device names (lsblk) with the same care as mkfs; a wrong target can make the machine unbootable.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'grub2 — preinstalled everywhere; Fedora/RHEL name the config step grub2-mkconfig instead of update-grub.'],
        'related' => ['update-grub', 'chroot', 'lsblk', 'mount'],
        'tags' => ['bootloader', 'grub', 'boot', 'uefi', 'bios'],
        'refs' => [
            ['t' => 'GNU GRUB manual', 'u' => 'https://www.gnu.org/software/grub/manual/'],
            ['t' => 'man 8 grub-install', 'u' => 'https://man7.org/linux/man-pages/man8/grub-install.8.html'],
        ],
        'added' => '2026-10-12',
    ],

    'update-grub' => [
        'name' => 'update-grub',
        'cat' => 'admin',
        'sub' => 'bootloader',
        'level' => 'beginner',
        'tagline' => 'Regenerate the GRUB boot menu (Debian family)',
        'overview' => [
            '<p><code>update-grub</code> regenerates grub.cfg — the boot menu — by scanning for kernels, other operating systems and custom entries. Run it after installing a new kernel (usually automated), after editing /etc/default/grub (timeout, default entry, kernel parameters), or after adding another OS you want on the menu.</p>',
            '<p>It is the Debian/Ubuntu convenience wrapper; the underlying command is <code>grub-mkconfig -o /boot/grub/grub.cfg</code>, and Fedora/RHEL use <code>grub2-mkconfig</code>. Persistent settings belong in /etc/default/grub — never hand-edit grub.cfg.</p>',
        ],
        'usage' => [
            '<p>Apply /etc/default/grub changes</p>',
            '<p>Refresh the menu after kernel updates or OS additions</p>',
        ],
        'syntax' => 'sudo update-grub',
        'params' => [
            ['f' => '(no options)', 'd' => 'Scan and regenerate grub.cfg.', 'e' => 'sudo update-grub'],
        ],
        'examples' => [
            ['t' => 'Change the boot timeout properly', 'c' => 'sudo sed -i \'s/^GRUB_TIMEOUT=.*/GRUB_TIMEOUT=2/\' /etc/default/grub && sudo update-grub | tail -3', 'o' => [
                '$ sudo sed -i \'s/^GRUB_TIMEOUT=.*/GRUB_TIMEOUT=2/\' /etc/default/grub',
                '$ sudo update-grub | tail -3',
                'Found linux image: /boot/vmlinuz-6.8.0-49-generic',
                'Found initrd image: /boot/initrd.img-6.8.0-49-generic',
                'done',
            ], 'x' => 'The two-step law of GRUB configuration: edit /etc/default/grub (the source), then update-grub (the compiler). Hand-editing grub.cfg works until the next kernel update silently overwrites it.'],
        ],
        'mistakes' => [
            ['m' => 'Editing grub.cfg directly', 'd' => 'It is a generated file — the next update-grub discards your change.', 'f' => '/etc/default/grub for settings; /etc/grub.d/40_custom for menu entries. Then update-grub.'],
            ['m' => 'update-grub on Fedora/RHEL', 'd' => 'The command does not exist there.', 'f' => 'Use <code>sudo grub2-mkconfig -o /boot/grub2/grub.cfg</code> (path varies by distro).'],
        ],
        'warnings' => ['A broken grub.cfg can make the system unbootable. Keep the old one (cp grub.cfg grub.cfg.bak) when experimenting, and know your rescue path (live USB + chroot + grub-install + update-grub).'],
        'compat' => ['scope' => 'family', 'distros' => ['ubuntu', 'debian'], 'note' => 'Debian/Ubuntu wrapper. Fedora/RHEL: grub2-mkconfig. Arch: grub-mkconfig directly.'],
        'related' => ['grub-install', 'chroot', 'uname'],
        'tags' => ['grub', 'boot', 'menu', 'configuration'],
        'refs' => [
            ['t' => 'GRUB configuration — GNU manual', 'u' => 'https://www.gnu.org/software/grub/manual/grub/html_node/Configuration.html'],
        ],
        'added' => '2026-10-12',
    ],

    'mkfifo' => [
        'name' => 'mkfifo',
        'cat' => 'advanced',
        'sub' => 'pipes-fifos',
        'level' => 'intermediate',
        'tagline' => 'Create a named pipe (FIFO)',
        'overview' => [
            '<p><code>mkfifo</code> creates a named pipe — a filesystem entry that behaves like a pipe: whatever one process writes, another reads, with the kernel shuttling the bytes and storing nothing. Unlike anonymous pipes (shell <code>|</code>), FIFOs connect processes that never knew about each other, at any later time.</p>',
            '<p>The full concept — the blocking rendezvous, atomic message sizes, real-world patterns — is covered in the <a href="' . lx_guide_url('pipes-fifos') . '">named pipes guide</a>. This page documents the command itself.</p>',
        ],
        'usage' => [
            '<p>Create a meeting point for unrelated programs</p>',
            '<p>Build log pumps and command mailboxes</p>',
        ],
        'syntax' => 'mkfifo [OPTIONS] NAME',
        'params' => [
            ['f' => 'NAME', 'd' => 'The FIFO path to create.', 'e' => 'mkfifo /tmp/feed'],
            ['f' => '-m MODE', 'd' => 'Permissions at creation (like chmod).', 'e' => 'mkfifo -m 600 /tmp/feed'],
        ],
        'examples' => [
            ['t' => 'Two terminals, one pipe', 'c' => 'mkfifo /tmp/teapot && echo "hello through the pipe" > /tmp/teapot', 'o' => [
                '$ mkfifo /tmp/teapot',
                '$ ls -l /tmp/teapot',
                'prw-r--r-- 1 user user 0 Nov 15 18:02 /tmp/teapot',
                '# terminal 1 (blocks until a reader arrives):',
                '$ echo "hello through the pipe" > /tmp/teapot',
                '# terminal 2:',
                '$ cat /tmp/teapot',
                'hello through the pipe',
            ], 'x' => 'The writer blocked until the reader opened the other end — the rendezvous that makes FIFOs synchronize producers and consumers with no polling. The leading p in prw-r--r-- marks the type.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting data to persist', 'd' => 'A FIFO stores nothing — data written with no reader (yet) sits only in the bounded kernel buffer.', 'f' => 'For storage use a file; for streams and handoffs use the FIFO.'],
        ],
        'warnings' => ['A FIFO in a world-writable directory is a mischief surface (anyone can read your stream). Create with -m 600 in private directories when content matters.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['tee', 'cat', 'tail'],
        'tags' => ['fifo', 'pipe', 'ipc', 'advanced'],
        'refs' => [
            ['t' => 'GNU coreutils manual — mkfifo', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/mkfifo-invocation.html'],
        ],
        'added' => '2026-10-15',
    ],

    'unshare' => [
        'name' => 'unshare',
        'cat' => 'advanced',
        'sub' => 'namespaces',
        'level' => 'advanced',
        'tagline' => 'Run a program in new kernel namespaces',
        'overview' => [
            '<p><code>unshare</code> runs a command inside freshly created namespaces — the kernel\'s isolation primitives that give a process its own private view of PIDs, the network stack, the mount table, the hostname, user IDs and more. It is container technology with the safety off and the learning curve on: what Docker automates, unshare does by hand.</p>',
            '<p>The deep background — all eight namespace types, user namespaces and their security role — is in the <a href="' . lx_guide_url('namespaces') . '">namespaces guide</a>. This page covers the command\'s syntax and safe experiments.</p>',
        ],
        'usage' => [
            '<p>Experiment with namespaces (your own hostname, mount table)</p>',
            '<p>Build minimal sandboxes without a container runtime</p>',
            '<p>Understand what containers actually do, from first principles</p>',
        ],
        'syntax' => 'sudo unshare [OPTIONS] [COMMAND]',
        'params' => [
            ['f' => '-u, --uts', 'd' => 'New hostname namespace.', 'e' => 'sudo unshare -u sh -c "hostname sandbox"'],
            ['f' => '-m, --mount', 'd' => 'Private mount table — mounts vanish when the namespace dies.', 'e' => 'sudo unshare -m mount -t tmpfs t /mnt'],
            ['f' => '-n, --net', 'd' => 'Empty network stack: only a loopback you must bring up.', 'e' => 'sudo unshare -n ip a'],
            ['f' => '-p, --pid --fork', 'd' => 'Own PID space (with --fork so the child becomes PID 1).', 'e' => 'sudo unshare -p --fork ps aux'],
            ['f' => '-U -r, --user --map-root-user', 'd' => 'User namespace: you are root INSIDE, unprivileged outside.', 'e' => 'unshare -U -r id'],
            ['f' => '--mount-proc', 'd' => 'Mount a fresh /proc for -p namespaces.', 'e' => 'sudo unshare -p --fork --mount-proc ps aux'],
        ],
        'examples' => [
            ['t' => 'Your own private hostname', 'c' => 'sudo unshare -u sh -c \'hostname sandbox && hostname\' && hostname', 'o' => [
                '$ sudo unshare -u sh -c \'hostname sandbox && hostname\'',
                'sandbox',
                '$ hostname',
                'workstation',
            ], 'x' => 'Inside the new UTS namespace the rename succeeded and stayed private — the outside host was never touched. The smallest possible demonstration of namespace isolation.'],
            ['t' => 'Root without being root', 'c' => 'unshare -U -r id', 'o' => [
                '$ id -u',
                '1000',
                '$ unshare -U -r id',
                'uid=0(root) gid=0(root) groups=0(root)',
                '$ # outside this shell, nothing changed — the mapping is namespaced',
            ], 'x' => 'The user namespace mapped your UID to 0 INSIDE only: root powers that apply to namespace resources, not the host. This is the mechanism enabling unprivileged containers — and it needed no sudo.'],
        ],
        'mistakes' => [
            ['m' => 'unshare -p without --fork', 'd' => 'The program keeps the host PID numbering (the new space only applies to children).', 'f' => 'Use <code>-p --fork</code> (and usually --mount-proc) for a real PID namespace.'],
            ['m' => 'Empty network and expecting connectivity', 'd' => '-n gives you a blank slate: no interfaces besides a DOWN loopback.', 'f' => 'Bring up lo (ip link set lo up) inside, or configure veth pairs to connect to the host — the manual container-networking exercise.'],
        ],
        'warnings' => ['Namespaces isolate views, not resources: without cgroups (see the <a href="' . lx_guide_url('cgroups') . '">cgroups guide</a>) a namespaced process can still consume all CPU/RAM. Combine both for real containment.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'util-linux — preinstalled everywhere. User namespaces may be restricted on hardened systems (kernel.apparmor_restrict_unprivileged_userns).'],
        'related' => ['nsenter', 'ip', 'mount'],
        'tags' => ['namespaces', 'isolation', 'containers', 'advanced'],
        'refs' => [
            ['t' => 'man 1 unshare', 'u' => 'https://man7.org/linux/man-pages/man1/unshare.1.html'],
        ],
        'added' => '2026-10-15',
    ],

    'nsenter' => [
        'name' => 'nsenter',
        'cat' => 'advanced',
        'sub' => 'namespaces',
        'level' => 'advanced',
        'tagline' => 'Enter the namespaces of another process',
        'overview' => [
            '<p><code>nsenter</code> (namespace enter) runs a program inside the namespaces of an existing process — the reverse of <a href="' . lx_cmd_url('unshare') . '">unshare</a>. It is how you get a shell “into” a container from the host, debug a sandboxed service with host tools, or inspect what a daemon\'s isolated world looks like.</p>',
            '<p>Its container reputation comes from the pattern <code>nsenter -t $(docker inspect …PID) -a</code> — but it works on ANY process with any subset of namespaces: -m mounts, -p PIDs, -n network, -u hostname, and so on.</p>',
        ],
        'usage' => [
            '<p>Shell into a container that lacks shell/tools of its own</p>',
            '<p>Debug a service from inside its namespaces</p>',
            '<p>Inspect the isolated world of any process</p>',
        ],
        'syntax' => 'sudo nsenter [OPTIONS] [-t PID] [COMMAND]',
        'params' => [
            ['f' => '-t PID', 'd' => 'Target process whose namespaces to join.', 'e' => 'sudo nsenter -t 24112 -m -p -n sh'],
            ['f' => '-m / -p / -n / -u / -U / -i', 'd' => 'Join specific namespaces: mount, PID, network, UTS, user, IPC.', 'e' => 'nsenter -t PID -n ip a'],
            ['f' => '-a, --all', 'd' => 'Join every namespace of the target.', 'e' => 'sudo nsenter -t $PID -a sh'],
            ['f' => '-F, --no-fork', 'd' => 'Enter directly without forking (PID semantics control).', 'e' => 'sudo nsenter -F -t PID -p'],
        ],
        'examples' => [
            ['t' => 'Shell into a minimal container', 'c' => 'PID=$(pgrep -f "nginx: master" | head -1); sudo nsenter -t $PID -m -u -p -n sh', 'o' => [
                '$ PID=$(pgrep -f \'nginx: master\' | head -1)',
                '$ sudo nsenter -t $PID -m -u -p -n sh',
                '# ps -p 1 -o comm',
                'COMMAND',
                'nginx',
                '# ls /etc/nginx/conf.d/',
                'default.conf  tls.conf',
            ], 'x' => 'From the host we entered nginx\'s mount, PID, network and UTS namespaces: PID 1 is nginx, /etc/nginx is the container\'s view. The debug shell uses HOST binaries — perfect for containers that ship without tools.'],
        ],
        'mistakes' => [
            ['m' => 'Entering with host expectations', 'd' => 'Joined only SOME namespaces, so paths or PIDs look inconsistent.', 'f' => 'Decide deliberately which namespaces you need; -a when you want the full container experience.'],
            ['m' => 'nsenter on a random PID', 'd' => 'It works — you just landed in another process\'s world unexpectedly.', 'f' => 'Always -t a PID you have positively identified (pgrep -af first).'],
        ],
        'warnings' => ['nsenter bypasses container boundaries by design — it is a host-admin power tool. An intruder with root can nsenter into anything; protect the host, not just the containers.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'util-linux — preinstalled everywhere.'],
        'related' => ['unshare', 'pgrep', 'ip'],
        'tags' => ['namespaces', 'containers', 'debugging', 'advanced'],
        'refs' => [
            ['t' => 'man 1 nsenter', 'u' => 'https://man7.org/linux/man-pages/man1/nsenter.1.html'],
        ],
        'added' => '2026-10-15',
    ],

    'getcap' => [
        'name' => 'getcap',
        'cat' => 'advanced',
        'sub' => 'capabilities',
        'level' => 'intermediate',
        'tagline' => 'List file capabilities',
        'overview' => [
            '<p><code>getcap</code> prints the Linux capabilities attached to files — the fine-grained privileges (bind low ports, open raw sockets, bypass permission checks) stored in extended attributes. It is the audit half of the capabilities system; <a href="' . lx_cmd_url('setcap') . '">setcap</a> is the write half.</p>',
            '<p>Any file carrying capabilities is effectively privileged — which makes a periodic <code>getcap -r /</code> a privilege-escalation audit, exactly like hunting SUID binaries. The model behind the bits is in the <a href="' . lx_guide_url('capabilities') . '">capabilities guide</a>.</p>',
        ],
        'usage' => [
            '<p>Check which capabilities a binary carries</p>',
            '<p>Audit the whole system for privileged files</p>',
        ],
        'syntax' => 'getcap [-r] [PATH...]',
        'params' => [
            ['f' => '-r', 'd' => 'Recurse through directories.', 'e' => 'sudo getcap -r / 2>/dev/null'],
            ['f' => 'PATH', 'd' => 'Check specific files.', 'e' => 'getcap /usr/bin/ping'],
        ],
        'examples' => [
            ['t' => 'The system-wide audit', 'c' => 'sudo getcap -r / 2>/dev/null', 'o' => [
                '$ sudo getcap -r / 2>/dev/null',
                '/usr/bin/ping cap_net_raw=ep',
                '/usr/sbin/arping cap_net_raw=ep',
                '/usr/local/bin/myweb cap_net_bind_service=ep',
            ], 'x' => 'A clean result: each binary holds the one capability its job needs (ping opens raw sockets; myweb binds 443 without root). An unknown path here — especially with cap_sys_admin or cap_dac_override — is a security investigation.'],
        ],
        'mistakes' => [
            ['m' => 'Capabilities lost after copy', 'd' => 'cp/scp/tar (without --xattrs) drop capability attributes — the copied binary silently loses its privileges.', 'f' => 'Re-apply with setcap after copying, or preserve xattrs (rsync -X, tar --xattrs).'],
        ],
        'warnings' => ['A capability on a writable binary = privilege escalation: anyone who can replace the file controls a privileged process. Pair capability grants with non-writable ownership.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'libcap — preinstalled everywhere.'],
        'related' => ['setcap', 'chmod', 'getfacl'],
        'tags' => ['capabilities', 'audit', 'security', 'privileges'],
        'refs' => [
            ['t' => 'man 8 getcap', 'u' => 'https://man7.org/linux/man-pages/man8/getcap.8.html'],
            ['t' => 'man 7 capabilities (the model)', 'u' => 'https://man7.org/linux/man-pages/man7/capabilities.7.html'],
        ],
        'added' => '2026-10-15',
    ],

    'setcap' => [
        'name' => 'setcap',
        'cat' => 'advanced',
        'sub' => 'capabilities',
        'level' => 'intermediate',
        'tagline' => 'Grant files specific capabilities',
        'overview' => [
            '<p><code>setcap</code> attaches capabilities to a binary — the modern, precise alternative to SUID root. Instead of “run as root entirely”, you grant exactly one power: <code>cap_net_bind_service</code> lets a web server bind port 443 as a normal user, nothing more.</p>',
            '<p>Read current grants with <a href="' . lx_cmd_url('getcap') . '">getcap</a>; the full capability model (sets, inheritance, the =ep suffix) is in the <a href="' . lx_guide_url('capabilities') . '">capabilities guide</a>.</p>',
        ],
        'usage' => [
            '<p>Let a service bind privileged ports without root</p>',
            '<p>Grant exactly one privilege to a helper binary</p>',
            '<p>Replace risky SUID setups with minimal grants</p>',
        ],
        'syntax' => 'sudo setcap CAP[,CAP...] FILE',
        'params' => [
            ['f' => 'cap=+ep', 'd' => 'Add capability to the effective and permitted sets (the standard form).', 'e' => 'sudo setcap cap_net_bind_service=+ep app'],
            ['f' => '-r', 'd' => 'Remove all capabilities from a file.', 'e' => 'sudo setcap -r app'],
        ],
        'examples' => [
            ['t' => 'Port 443 without root', 'c' => 'sudo setcap cap_net_bind_service=+ep /usr/local/bin/myweb && getcap /usr/local/bin/myweb', 'o' => [
                '$ sudo setcap cap_net_bind_service=+ep /usr/local/bin/myweb',
                '$ getcap /usr/local/bin/myweb',
                '/usr/local/bin/myweb cap_net_bind_service=ep',
                '$ systemctl start myweb  # runs as user "web", binds 443 fine',
            ], 'x' => 'The service now binds a privileged port while running as an unprivileged user — the textbook replacement for “run the web server as root” or “put the SUID bit on it”. One power granted, nothing else.'],
        ],
        'mistakes' => [
            ['m' => 'Capabilities vanishing on reinstall', 'd' => 'Package upgrades rewrite the binary — setcap grants from your setup script are gone.', 'f' => 'Re-apply in post-install hooks (systemd AmbientCapabilities= is the declarative alternative).'],
            ['m' => 'Overbroad grants', 'd' => 'cap_sys_admin or cap_dac_override on a general binary ≈ giving it root — you rebuilt SUID with extra steps.', 'f' => 'Grant the single narrowest capability that solves the problem; audit with getcap -r.'],
        ],
        'warnings' => ['Capabilities live in xattrs on the file itself — they travel with the inode, not the deployment. Any copy/move outside xattr-preserving tools silently drops them: verify with getcap after deploying.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'libcap — preinstalled everywhere; needs filesystem xattr support (all mainstream filesystems have it).'],
        'related' => ['getcap', 'chmod', 'systemctl'],
        'tags' => ['capabilities', 'grant', 'privileges', 'security'],
        'refs' => [
            ['t' => 'man 8 setcap', 'u' => 'https://man7.org/linux/man-pages/man8/setcap.8.html'],
            ['t' => 'man 7 capabilities (the model)', 'u' => 'https://man7.org/linux/man-pages/man7/capabilities.7.html'],
        ],
        'added' => '2026-10-15',
    ],
];
