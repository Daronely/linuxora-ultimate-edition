<?php
/**
 * LINUXORA — Command docs: 09 System Information.
 * uname, hostnamectl, lscpu, lspci, lsusb, free, uptime, dmidecode, arch, getconf
 */

return [

    'uname' => [
        'name' => 'uname',
        'cat' => 'sysinfo',
        'sub' => 'kernel-info',
        'level' => 'beginner',
        'tagline' => 'Print kernel and system information',
        'overview' => [
            '<p><code>uname</code> answers “what kernel am I running?” — the first question of every bug report and compatibility check. With no options it prints just the kernel name (“Linux”); the useful forms are <code>-r</code> (release, the version number) and <code>-a</code> (everything).</p>',
            '<p>Its output maps directly to the fields of <code>uname()</code> — the system call every program could use. The kernel release string (<code>-r</code>) matters most: it selects the matching /lib/modules directory and hardware drivers.</p>',
        ],
        'usage' => [
            '<p>Identify the kernel version for bug reports</p>',
            '<p>Check architecture when downloading software</p>',
            '<p>Script system-identification logic</p>',
        ],
        'syntax' => 'uname [OPTIONS]',
        'params' => [
            ['f' => '-r, --kernel-release', 'd' => 'Kernel version — the most-used flag.', 'e' => 'uname -r'],
            ['f' => '-a, --all', 'd' => 'Everything: kernel, hostname, version, arch, OS.', 'e' => 'uname -a'],
            ['f' => '-m, --machine', 'd' => 'Hardware architecture (x86_64, aarch64…).', 'e' => 'uname -m'],
            ['f' => '-s, --kernel-name', 'd' => 'Kernel name — the default output: Linux.', 'e' => 'uname -s'],
            ['f' => '-o, --operating-system', 'd' => 'The operating system: GNU/Linux.', 'e' => 'uname -o'],
        ],
        'examples' => [
            ['t' => 'The standard identification line', 'c' => 'uname -a', 'o' => [
                '$ uname -a',
                'Linux workstation 6.8.0-49-generic #49-Ubuntu SMP PREEMPT_DYNAMIC Thu Oct 30 18:30:10 UTC 2026 x86_64 GNU/Linux',
            ], 'x' => 'One dense line: kernel name, hostname, release 6.8.0-49-generic (an Ubuntu-built 6.8), build date, x86_64 architecture, GNU/Linux. This is the line support forums ask for.'],
            ['t' => 'The two scripting forms', 'c' => 'uname -r && uname -m', 'o' => [
                '$ uname -r',
                '6.8.0-49-generic',
                '$ uname -m',
                'x86_64',
            ], 'x' => 'Release selects kernel modules and headers; architecture picks the right binary download. Together they answer “will this driver/software run here?”'],
        ],
        'mistakes' => [
            ['m' => 'Confusing uname with the distro version', 'd' => 'uname reports the KERNEL; the distribution version lives in /etc/os-release (see hostnamectl).', 'f' => 'Kernel question: uname -r. Distro question: hostnamectl or cat /etc/os-release.'],
        ],
        'warnings' => ['None — uname is read-only, instant and safe everywhere.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['hostnamectl', 'arch', 'lscpu', 'lsmod'],
        'tags' => ['kernel', 'version', 'architecture', 'system'],
        'refs' => [
            ['t' => 'GNU coreutils manual — uname', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/uname-invocation.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'hostnamectl' => [
        'name' => 'hostnamectl',
        'cat' => 'sysinfo',
        'sub' => 'kernel-info',
        'level' => 'beginner',
        'tagline' => 'Show or set hostname and OS identity',
        'overview' => [
            '<p><code>hostnamectl</code> is systemd\'s identity manager: it shows the hostname, chassis type, virtualization, kernel AND distribution version in one clean block — and sets the hostname persistently with one command (<code>set-hostname</code>), handling the kernel name, /etc/hostname and transient names correctly.</p>',
            '<p>It replaced editing /etc/hostname by hand plus a hostname call — and its read-only output is the fastest “what machine is this, what OS exactly?” answer.</p>',
        ],
        'usage' => [
            '<p>Identify OS version, kernel and host in one command</p>',
            '<p>Set the hostname persistently</p>',
            '<p>Detect whether you are on a VM or bare metal</p>',
        ],
        'syntax' => 'hostnamectl [COMMAND]',
        'params' => [
            ['f' => '(no command)', 'd' => 'Show the full identity block.', 'e' => 'hostnamectl'],
            ['f' => 'set-hostname NAME', 'd' => 'Set the hostname persistently.', 'e' => 'sudo hostnamectl set-hostname web01'],
            ['f' => 'status', 'd' => 'Same as no command (explicit form).', 'e' => 'hostnamectl status'],
        ],
        'examples' => [
            ['t' => 'The identity card', 'c' => 'hostnamectl', 'o' => [
                '$ hostnamectl',
                ' Static hostname: workstation',
                '       Icon name: computer-desktop',
                '         Chassis: desktop',
                'Operating System: Ubuntu 24.04.1 LTS',
                '          Kernel: Linux 6.8.0-49-generic',
                '    Architecture: x86-64',
                ' Hardware Vendor: Dell Inc.',
                '  Hardware Model: OptiPlex 7090',
            ], 'x' => 'Kernel (uname\'s domain), distribution (os-release\'s domain), chassis and hardware — one block answers the standard support-ticket questions. The Operating System line is the distro version uname cannot give you.'],
        ],
        'mistakes' => [
            ['m' => 'Editing /etc/hostname and expecting instant change', 'd' => 'The static name applies at boot; the running name needs a hostname call or hostnamectl.', 'f' => '<code>sudo hostnamectl set-hostname newname</code> does both, correctly.'],
        ],
        'warnings' => ['Changing the hostname on a server can affect services that baked the old name into certificates, queues or cluster configs — coordinate it.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'systemd — available on all mainstream distributions.'],
        'related' => ['uname', 'hostname', 'timedatectl', 'systemctl'],
        'tags' => ['hostname', 'identity', 'os-release', 'systemd'],
        'refs' => [
            ['t' => 'man 1 hostnamectl', 'u' => 'https://www.freedesktop.org/software/systemd/man/hostnamectl.html'],
        ],
        'added' => '2026-09-04',
    ],

    'lscpu' => [
        'name' => 'lscpu',
        'cat' => 'sysinfo',
        'sub' => 'cpu-info',
        'level' => 'beginner',
        'tagline' => 'Display CPU architecture information',
        'overview' => [
            '<p><code>lscpu</code> formats <code>/proc/cpuinfo</code> into a readable summary: model name, core counts (real vs threads), clock speeds, caches, virtualization flags and the NUMA topology. It answers licensing questions (“how many cores do we pay for?”), sizing questions (“how many parallel jobs?”) and debugging questions (“does this CPU support that instruction set?”).</p>',
        ],
        'usage' => [
            '<p>Check core/thread counts for licensing and parallelism</p>',
            '<p>Verify virtualization support (VMX/SVM flags)</p>',
            '<p>Identify CPU model and generation</p>',
            '<p>Determine cache sizes and NUMA layout</p>',
        ],
        'syntax' => 'lscpu [OPTIONS]',
        'params' => [
            ['f' => '-e, --extended', 'd' => 'One line per CPU with core/socket mapping — perfect for counting real cores.', 'e' => 'lscpu -e'],
            ['f' => '-p LIST', 'd' => 'Machine-readable output for scripts.', 'e' => 'lscpu -p=CPU,CORE'],
            ['f' => '--online / --offline', 'd' => 'Show only online/offline CPUs.', 'e' => 'lscpu --online'],
        ],
        'examples' => [
            ['t' => 'The processor summary', 'c' => 'lscpu | head -14', 'o' => [
                '$ lscpu | head -14',
                'Architecture:            x86_64',
                '  CPU op-mode(s):        32-bit, 64-bit',
                '  Address sizes:         39 bits physical, 48 bits virtual',
                '  CPU(s):                16',
                '  On-line CPU(s) list:   0-15',
                'Thread(s) per core:     2',
                'Core(s) per socket:     8',
                '  Socket(s):             1',
                '  Model name:            11th Gen Intel(R) Core(TM) i7-11700 @ 2.50GHz',
                '  CPU max MHz:           4900.0000',
                '  Virtualization:        VT-x',
                '  L3 cache:              16 MiB',
            ], 'x' => 'The arithmetic that matters: 16 CPUs ÷ 2 threads per core = 8 physical cores on one socket — with hyperthreading. “Virtualization: VT-x” means this machine CAN host VMs; the L3 cache size often explains performance quirks.'],
        ],
        'mistakes' => [
            ['m' => 'Counting CPU(s) as physical cores', 'd' => 'The top CPU(s) line counts LOGICAL processors (cores × threads).', 'f' => 'Compute Socket(s) × Core(s) per socket for physical cores — the number most licenses and make -j discussions actually want.'],
        ],
        'warnings' => ['In containers, lscpu may show the host\'s CPU layout rather than the container\'s cgroup-limited allocation — cross-check with nproc for what YOUR processes may use.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'util-linux — preinstalled everywhere.'],
        'related' => ['free', 'uname', 'nproc', 'top'],
        'tags' => ['cpu', 'hardware', 'cores', 'architecture'],
        'refs' => [
            ['t' => 'man 1 lscpu', 'u' => 'https://man7.org/linux/man-pages/man1/lscpu.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-04',
    ],

    'lspci' => [
        'name' => 'lspci',
        'cat' => 'sysinfo',
        'sub' => 'hardware',
        'level' => 'beginner',
        'tagline' => 'List PCI devices',
        'overview' => [
            '<p><code>lspci</code> enumerates everything on the PCI/PCIe bus: network cards, GPUs, NVMe controllers, USB controllers, SATA, sound. It is the “what hardware does this machine actually contain?” tool, and the first step of driver troubleshooting — every PCI device carries a vendor:device ID pair that identifies exactly which chip you own.</p>',
        ],
        'usage' => [
            '<p>Inventory installed hardware</p>',
            '<p>Identify exact chip models for driver support</p>',
            '<p>Verify a newly installed card is detected</p>',
        ],
        'syntax' => 'lspci [OPTIONS]',
        'params' => [
            ['f' => '-k', 'd' => 'Show the kernel DRIVER in use for each device — the key diagnostic.', 'e' => 'lspci -k'],
            ['f' => '-v / -vv', 'd' => 'Verbose: IRQs, memory regions, capabilities. -vv needs root for full detail.', 'e' => 'sudo lspci -vv'],
            ['f' => '-nn', 'd' => 'Show numeric vendor:device IDs alongside names.', 'e' => 'lspci -nn'],
            ['f' => '-s SLOT', 'd' => 'Filter to one device by its slot address.', 'e' => 'lspci -s 02:00.0 -k'],
        ],
        'examples' => [
            ['t' => 'Hardware + drivers at a glance', 'c' => 'lspci -k | grep -A3 -i "network\\|vga"', 'o' => [
                '$ lspci -k | grep -A3 -iE "network|vga|non-volatile"',
                '01:00.0 Non-Volatile memory controller: Samsung NVMe SSD Controller SM981',
                '	Kernel driver in use: nvme',
                '02:00.0 Network controller: Intel Wi-Fi 6 AX200',
                '	Kernel driver in use: iwlwifi',
                '03:00.0 VGA compatible controller: AMD Raphael',
                '	Kernel driver in use: amdgpu',
            ], 'x' => 'Three devices, three drivers, no unknowns. A missing “Kernel driver in use” line under a device is exactly what an unsupported card looks like — the beginning of every driver-install story.'],
        ],
        'mistakes' => [
            ['m' => 'Missing devices that are not PCI', 'd' => 'USB peripherals, built-in laptop Wi-Fi chips on SDIO and legacy devices do not appear here.', 'f' => 'Check lsusb for USB; dmidecode for motherboard-level components.'],
        ],
        'warnings' => ['-vv dumps can be huge — pipe through grep or save to a file when submitting to forums.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'pciutils — preinstalled on most distributions; else apt install pciutils / dnf install pciutils / pacman -S pciutils.'],
        'related' => ['lsusb', 'lsblk', 'dmidecode', 'lscpu'],
        'tags' => ['hardware', 'pci', 'drivers', 'devices'],
        'refs' => [
            ['t' => 'man 8 lspci', 'u' => 'https://man7.org/linux/man-pages/man8/lspci.8.html'],
        ],
        'added' => '2026-09-18',
    ],

    'lsusb' => [
        'name' => 'lsusb',
        'cat' => 'sysinfo',
        'sub' => 'hardware',
        'level' => 'beginner',
        'tagline' => 'List USB devices',
        'overview' => [
            '<p><code>lsusb</code> enumerates the USB bus: every connected device with its bus/device number, speed and vendor:product ID. It is how you confirm “does the system even see this dongle?” — the first checkpoint for USB drives, adapters, serial converters and peripherals that misbehave.</p>',
        ],
        'usage' => [
            '<p>Verify a USB device is detected</p>',
            '<p>Identify vendor:product IDs for driver research</p>',
            '<p>Inspect the USB tree (hubs and ports)</p>',
        ],
        'syntax' => 'lsusb [OPTIONS]',
        'params' => [
            ['f' => '-t', 'd' => 'Tree view: hubs, ports, speeds — the physical topology.', 'e' => 'lsusb -t'],
            ['f' => '-v', 'd' => 'Verbose descriptor dump of a device.', 'e' => 'lsusb -v -d 8087:0026'],
            ['f' => '-d VENDOR:PRODUCT', 'd' => 'Filter to one device by ID.', 'e' => 'lsusb -d 05ac:12ab'],
        ],
        'examples' => [
            ['t' => 'The device list', 'c' => 'lsusb', 'o' => [
                '$ lsusb',
                'Bus 001 Device 001: ID 1d6b:0002 Linux Foundation 2.0 root hub',
                'Bus 001 Device 004: ID 1058:2621 Western Digital Portable Storage',
                'Bus 001 Device 005: ID 046d:c52b Logitech, Inc. Unifying Receiver',
                'Bus 002 Device 003: ID 8087:0026 Intel Corp. AX200 Bluetooth',
            ], 'x' => 'Four entries: the root hub, an external disk, a wireless mouse receiver, Bluetooth. The ID pairs (vendor:product) are what you paste into search engines to find the exact driver.'],
        ],
        'mistakes' => [
            ['m' => 'lsusb silent on a “dead” device', 'd' => 'If the device appears and disappears, or never appears, the problem is physical (cable, port, power) rather than drivers.', 'f' => 'Run lsusb -t and watch the tree while replugging; try another port/cable — kernel messages (dmesg) narrate detection attempts live.'],
        ],
        'warnings' => ['Bus and device numbers change on replug — never hardcode them in scripts; match by vendor:product ID instead.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'usbutils — preinstalled on most distributions; else apt install usbutils / dnf install usbutils / pacman -S usbutils.'],
        'related' => ['lspci', 'lsblk', 'dmesg'],
        'tags' => ['hardware', 'usb', 'devices'],
        'refs' => [
            ['t' => 'man 8 lsusb', 'u' => 'https://man7.org/linux/man-pages/man8/lsusb.8.html'],
        ],
        'added' => '2026-09-18',
    ],

    'free' => [
        'name' => 'free',
        'cat' => 'sysinfo',
        'sub' => 'memory-info',
        'level' => 'beginner',
        'tagline' => 'Display memory and swap usage',
        'overview' => [
            '<p><code>free</code> shows RAM and swap totals, used and available. Its most important number is <strong>available</strong> — the honest estimate of how much memory new processes can allocate — which differs from “free” because Linux uses spare RAM for disk caches (page cache, buffers) that it releases instantly on demand.</p>',
            '<p>The classic misreading: seeing low “free” and concluding the system is out of memory. The correct question is whether <strong>available</strong> is low and whether swap is actively filling — that combination signals real memory pressure.</p>',
        ],
        'usage' => [
            '<p>Check available memory before launching a big job</p>',
            '<p>Spot memory pressure (available low + swap growing)</p>',
            '<p>Verify how much memory a machine has</p>',
            '<p>Monitor with -s for a live view</p>',
        ],
        'syntax' => 'free [OPTIONS]',
        'params' => [
            ['f' => '-h, --human', 'd' => 'Readable units (Gi/Mi) — the default way to run it.', 'e' => 'free -h'],
            ['f' => '-m / -g', 'd' => 'Fixed units (MiB / GiB) for scripts.', 'e' => 'free -m'],
            ['f' => '-s N, --seconds', 'd' => 'Refresh every N seconds — poor man\'s memory monitor.', 'e' => 'free -h -s 5'],
            ['f' => '-t', 'd' => 'Add a total line (RAM + swap).', 'e' => 'free -ht'],
            ['f' => '-w', 'd' => 'Wide: split buffers and cache into separate columns.', 'e' => 'free -hw'],
        ],
        'examples' => [
            ['t' => 'Reading the table correctly', 'c' => 'free -h', 'o' => [
                '$ free -h',
                '               total   used   free   shared  buff/cache   available',
                'Mem:            15Gi  6.1Gi  1.2Gi   412Mi       8.4Gi       8.9Gi',
                'Swap:          8.0Gi  512Mi  7.5Gi',
            ], 'x' => '“Free” is only 1.2 GiB — but that is HEALTHY: 8.4 GiB holds caches the kernel will hand over instantly. The number that matters: 8.9 GiB <em>available</em>. Swap holds 512 MiB of long-idle pages, which is also fine.'],
        ],
        'mistakes' => [
            ['m' => 'Panic over low “free” memory', 'd' => 'Linux deliberately fills RAM with cache — empty RAM is wasted RAM.', 'f' => 'Judge by the <strong>available</strong> column. Only available &lt; ~10% + swap filling rapidly = real pressure.'],
            ['m' => 'Judging swap usage as bad', 'd' => 'A little swap of idle pages is good housekeeping; heavy ACTIVE swapping (si/so in vmstat) is the problem.', 'f' => 'Pair free with <code>vmstat 1</code> — its si/so columns show live swap traffic.'],
        ],
        'warnings' => ['In containers, free typically shows the HOST\'s memory — check the cgroup limits instead (cat /sys/fs/cgroup/memory.max) for what your container may actually use.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['top', 'ps', 'uptime', 'vmstat'],
        'tags' => ['memory', 'ram', 'swap', 'monitoring'],
        'refs' => [
            ['t' => 'man 1 free (procps)', 'u' => 'https://man7.org/linux/man-pages/man1/free.1.html'],
            ['t' => 'The /proc/meminfo source', 'u' => 'https://man7.org/linux/man-pages/man5/proc.5.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'uptime' => [
        'name' => 'uptime',
        'cat' => 'sysinfo',
        'sub' => 'uptime',
        'level' => 'beginner',
        'tagline' => 'Show how long the system has been running and its load',
        'overview' => [
            '<p><code>uptime</code> prints three facts in one line: current time, uptime since boot, and the load averages for the last 1, 5 and 15 minutes. Load average is the number of processes that were runnable or uninterruptibly waiting — the standard single-number proxy for “how busy is this machine”.</p>',
            '<p>The three numbers together show the TREND: 2.10, 1.50, 0.90 means trouble is rising; the reverse order means a spike is passing. A reboot clears counters and context — a fresh 4-minute uptime after an “incident” tells its own story.</p>',
        ],
        'usage' => [
            '<p>Check system busyness at a glance</p>',
            '<p>See whether load is rising, steady or falling</p>',
            '<p>Detect unexpected reboots (suspiciously short uptime)</p>',
        ],
        'syntax' => 'uptime [OPTIONS]',
        'params' => [
            ['f' => '-p, --pretty', 'd' => 'Human-friendly “up 2 hours, 21 minutes”.', 'e' => 'uptime -p'],
            ['f' => '-s, --since', 'd' => 'The exact boot timestamp.', 'e' => 'uptime -s'],
        ],
        'examples' => [
            ['t' => 'The classic line', 'c' => 'uptime', 'o' => [
                '$ uptime',
                ' 15:30:01 up 2:21,  2 users,  load average: 0.42, 0.35, 0.31',
            ], 'x' => '15:30 now, up 2h21m, two logged-in users, load drifting gently down (0.42 → 0.31) — a healthy, quiet machine. Interpret load against core count: 0.42 on 16 cores is idle; 0.42 on one core is half loaded.'],
        ],
        'mistakes' => [
            ['m' => 'Reading load without core count', 'd' => 'Load 4.0 means completely different things on 2-core and 32-core machines.', 'f' => 'Always divide by cores (<code>nproc</code>): sustained load-per-core above ~1.0 signals saturation.'],
        ],
        'warnings' => ['Load includes D-state (uninterruptible I/O) tasks on Linux — a load of 20 with idle CPUs usually means a storage problem, not CPU starvation.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'procps-ng — preinstalled everywhere.'],
        'related' => ['free', 'top', 'w', 'lscpu'],
        'tags' => ['uptime', 'load', 'monitoring', 'system'],
        'refs' => [
            ['t' => 'man 1 uptime', 'u' => 'https://man7.org/linux/man-pages/man1/uptime.1.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'dmidecode' => [
        'name' => 'dmidecode',
        'cat' => 'sysinfo',
        'sub' => 'hardware',
        'level' => 'intermediate',
        'tagline' => 'Read hardware information from DMI/SMBIOS tables',
        'overview' => [
            '<p><code>dmidecode</code> decodes the SMBIOS/DMI tables the firmware publishes — the machine\'s self-description: vendor, model, serial number, BIOS version, RAM modules (with slots and speeds), CPU socket details. It is how you inventory a machine without opening the case, and how scripts query serial numbers fleet-wide.</p>',
            '<p>It needs root and a verbose flag to be useful: <code>-t</code> selects a type (memory, bios, system, baseboard), and the output for memory explains why 32 GB shows as half-speed (one module where the board wants two).</p>',
        ],
        'usage' => [
            '<p>Get serial numbers and model identifiers for inventory</p>',
            '<p>Check installed RAM modules: slots, sizes, speeds</p>',
            '<p>Read BIOS/UEFI version for firmware audits</p>',
        ],
        'syntax' => 'sudo dmidecode [OPTIONS]',
        'params' => [
            ['f' => '-t TYPE', 'd' => 'Filter by type: bios, system, baseboard, memory, processor, slot.', 'e' => 'sudo dmidecode -t memory'],
            ['f' => '-s KEYWORD', 'd' => 'Single value only (serial-number, product-name…) — script-friendly.', 'e' => 'sudo dmidecode -s system-serial-number'],
            ['f' => '-q', 'd' => 'Quiet: omit addresses and empty handle lines.', 'e' => 'sudo dmidecode -q -t bios'],
        ],
        'examples' => [
            ['t' => 'RAM module inventory', 'c' => 'sudo dmidecode -t memory | grep -E "Size|Type:|Speed|Locator" | grep -v "No Module"', 'o' => [
                '$ sudo dmidecode -t memory | grep -E "Size|Type:|Speed|Locator" | grep -v "No Module"',
                '	Size: 16 GB',
                '	Type: DDR4',
                '	Speed: 3200 MT/s',
                '	Locator: ChannelA-DIMM0',
                '	Size: 16 GB',
                '	Type: DDR4',
                '	Speed: 3200 MT/s',
                '	Locator: ChannelB-DIMM0',
            ], 'x' => 'Two 16 GB DDR4 modules in separate channels at full speed — the correct configuration. One populated channel, or mismatched speeds, would show here and explain half the expected memory bandwidth.'],
            ['t' => 'The one-line inventory query', 'c' => 'sudo dmidecode -s system-serial-number && sudo dmidecode -s system-product-name', 'o' => [
                '$ sudo dmidecode -s system-serial-number',
                'J7H4K92',
                '$ sudo dmidecode -s system-product-name',
                'OptiPlex 7090',
            ], 'x' => 'Serial and model as clean single values — the exact format asset-management scripts and RMA forms want. No parsing, no ambiguity.'],
        ],
        'mistakes' => [
            ['m' => 'Trusting DMI blindly', 'd' => 'Firmware tables contain errors and omissions (especially on whitebox/virtual hardware) — virtual machines report their hypervisor\'s idea of hardware.', 'f' => 'Cross-check critical facts (lscpu, free) — DMI is best-effort firmware self-reporting.'],
        ],
        'warnings' => ['Serial numbers and asset tags are identifying information — think before pasting dmidecode output into public forums.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'dmidecode package — preinstalled on most distributions; needs root.'],
        'related' => ['lscpu', 'lspci', 'lsusb', 'lsblk'],
        'tags' => ['hardware', 'dmi', 'smbios', 'inventory', 'serial'],
        'refs' => [
            ['t' => 'man 8 dmidecode', 'u' => 'https://man7.org/linux/man-pages/man8/dmidecode.8.html'],
        ],
        'added' => '2026-09-18',
    ],

    'arch' => [
        'name' => 'arch',
        'cat' => 'sysinfo',
        'sub' => 'arch-limits',
        'level' => 'beginner',
        'tagline' => 'Print the machine architecture',
        'overview' => [
            '<p><code>arch</code> prints one word: the machine hardware name — <code>x86_64</code>, <code>aarch64</code>, <code>riscv64</code>… It is exactly <code>uname -m</code> as its own command, existing for script convenience: quick architecture switches without parsing options.</p>',
        ],
        'usage' => [
            '<p>Pick the correct binary/package in download scripts</p>',
            '<p>Branch installers and dotfiles by architecture</p>',
        ],
        'syntax' => 'arch',
        'params' => [
            ['f' => '(none)', 'd' => 'No options — prints the architecture and exits.', 'e' => 'arch'],
        ],
        'examples' => [
            ['t' => 'The download-selector pattern', 'c' => 'case "$(arch)" in x86_64) F=linux-amd64 ;; aarch64) F=linux-arm64 ;; esac; echo "fetching $F"', 'o' => [
                '$ case "$(arch)" in x86_64) F=linux-amd64 ;; aarch64) F=linux-arm64 ;; esac; echo "fetching $F"',
                'fetching linux-amd64',
            ], 'x' => 'The standard installer pattern: one case on the architecture picks the right artifact. The same logic with uname -m; arch just reads shorter.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting “arm” from arch', 'd' => 'ARM 64-bit reports as aarch64 (or arm64); 32-bit variants report armv7l and friends.', 'f' => 'Match the full string your target systems print, not a shortcut.'],
        ],
        'warnings' => ['On multi-arch systems (x86_64 with 32-bit userland available), arch reports the KERNEL architecture — binaries may run through emulation layers anyway.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU coreutils — available everywhere.'],
        'related' => ['uname', 'lscpu', 'getconf'],
        'tags' => ['architecture', 'hardware', 'scripts'],
        'refs' => [
            ['t' => 'GNU coreutils manual — arch', 'u' => 'https://www.gnu.org/software/coreutils/manual/html_node/arch-invocation.html'],
        ],
        'added' => '2026-10-10',
    ],

    'getconf' => [
        'name' => 'getconf',
        'cat' => 'sysinfo',
        'sub' => 'arch-limits',
        'level' => 'intermediate',
        'tagline' => 'Query system configuration variables and limits',
        'overview' => [
            '<p><code>getconf</code> prints POSIX system configuration values: page size, maximum file name length, clock ticks, open-file limits, longest arguments. It is the portable API for values scripts should never hardcode — <code>getconf PAGESIZE</code> instead of assuming 4096.</p>',
            '<p>Its most famous query is <code>getconf LONG_BIT</code> (32 or 64) — the userland word size, which is the question people usually MEAN when they ask about architecture (a 32-bit userland can run on a 64-bit kernel).</p>',
        ],
        'usage' => [
            '<p>Get the page size for memory-math in scripts</p>',
            '<p>Determine userland bitness (LONG_BIT)</p>',
            '<p>Query PATH/ARG_MAX limits before giant command lines</p>',
        ],
        'syntax' => 'getconf VARIABLE [PATH]',
        'params' => [
            ['f' => 'PAGESIZE', 'd' => 'Memory page size in bytes (4096 on most, 16K on Apple Silicon, 64K on some ARM).', 'e' => 'getconf PAGESIZE'],
            ['f' => 'LONG_BIT', 'd' => 'Userland word size: 32 or 64.', 'e' => 'getconf LONG_BIT'],
            ['f' => 'ARG_MAX', 'd' => 'Maximum bytes of arguments+environment per command.', 'e' => 'getconf ARG_MAX'],
            ['f' => 'NAME_MAX PATH', 'd' => 'Longest file name in a given directory (filesystem-dependent).', 'e' => 'getconf NAME_MAX /tmp'],
            ['f' => '-a', 'd' => 'List all variables with values.', 'e' => 'getconf -a | head'],
        ],
        'examples' => [
            ['t' => 'Values scripts should ask for', 'c' => 'getconf PAGESIZE && getconf LONG_BIT && getconf ARG_MAX', 'o' => [
                '$ getconf PAGESIZE',
                '4096',
                '$ getconf LONG_BIT',
                '64',
                '$ getconf ARG_MAX',
                '2097152',
            ], 'x' => '4 KiB pages, 64-bit userland, and a 2 MB argument budget. That last number is why “xargs: argument list too long” happens at all — and why xargs batches automatically.'],
        ],
        'mistakes' => [
            ['m' => 'Assuming values instead of asking', 'd' => 'PAGE_SIZE is 64K on some ARM systems; NAME_MAX differs per filesystem — hardcoded constants break portably.', 'f' => 'Query getconf (or sysconf in C) wherever the value is architectural.'],
        ],
        'warnings' => ['Some variables are path-dependent (NAME_MAX, LINK_MAX): pass the directory as a second argument or you get the generic limit.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'GNU libc — available everywhere.'],
        'related' => ['arch', 'uname', 'ulimit', 'lscpu'],
        'tags' => ['limits', 'posix', 'configuration', 'pagesize'],
        'refs' => [
            ['t' => 'man 1 getconf', 'u' => 'https://man7.org/linux/man-pages/man1/getconf.1.html'],
            ['t' => 'sysconf(3) — the C-side reference', 'u' => 'https://man7.org/linux/man-pages/man3/sysconf.3.html'],
        ],
        'added' => '2026-10-10',
    ],
];
