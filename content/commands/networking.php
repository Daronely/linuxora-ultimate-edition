<?php
/**
 * LINUXORA — Command docs: 08 Networking (part 1).
 * ip, ifconfig, ping, traceroute, tracepath, mtr, ss, netstat, hostname
 */

return [

    'ip' => [
        'name' => 'ip',
        'cat' => 'networking',
        'sub' => 'interfaces',
        'level' => 'intermediate',
        'tagline' => 'Show and configure network interfaces, addresses and routes',
        'overview' => [
            '<p><code>ip</code> (from iproute2) is the modern network configuration tool — it replaced <code>ifconfig</code>, <code>route</code> and <code>netstat</code>-era utilities with one structured command. Its grammar is <code>ip OBJECT COMMAND</code>: objects like <code>addr</code> (addresses), <code>link</code> (interfaces), <code>route</code> (routing table), <code>neigh</code> (ARP cache).</p>',
            '<p>Daily reads: <code>ip a</code> (addresses), <code>ip r</code> (routes), <code>ip -s link</code> (per-interface statistics). Changes made with ip are runtime-only — they vanish at reboot; persistent configuration belongs to Netplan, NetworkManager or systemd-networkd.</p>',
        ],
        'usage' => [
            '<p>Find your own IP addresses and interface state</p>',
            '<p>Inspect the routing table and default gateway</p>',
            '<p>Add or remove addresses and routes at runtime</p>',
            '<p>Bring interfaces up or down manually</p>',
        ],
        'syntax' => 'ip [OPTIONS] OBJECT COMMAND',
        'params' => [
            ['f' => 'a, addr', 'd' => 'Addresses: list (show) or add/del on interfaces.', 'e' => 'ip a'],
            ['f' => 'r, route', 'd' => 'Routing table: show, add, del, default gateway.', 'e' => 'ip r'],
            ['f' => 'l, link', 'd' => 'Interfaces: state, MAC, MTU; set dev X up/down.', 'e' => 'ip -s link'],
            ['f' => 'neigh', 'd' => 'ARP/neighbor cache.', 'e' => 'ip neigh'],
            ['f' => '-4 / -6', 'd' => 'Restrict to IPv4 / IPv6.', 'e' => 'ip -4 a'],
            ['f' => '-c', 'd' => 'Color output — easier visual parsing.', 'e' => 'ip -c a'],
            ['f' => '-br', 'd' => 'Brief format: one line per interface.', 'e' => 'ip -br a'],
        ],
        'examples' => [
            ['t' => 'The one-line overview', 'c' => 'ip -br a', 'o' => [
                '$ ip -br a',
                'lo        UNKNOWN        127.0.0.1/8 ::1/128',
                'enp3s0    UP             192.168.1.42/24 fe80::9a2f:1cff:fe12:44b1/64',
                'wlan0     UP             192.168.1.77/24 fe80::3e1d:2bff:fe99:10c2/64',
            ], 'x' => 'Three interfaces, their state and addresses — the fastest “what am I connected with?” answer. /24 is the subnet mask in CIDR form (255.255.255.0).'],
            ['t' => 'How packets leave the machine', 'c' => 'ip r', 'o' => [
                '$ ip r',
                'default via 192.168.1.1 dev enp3s0 proto dhcp metric 100',
                '192.168.1.0/24 dev enp3s0 proto kernel scope link src 192.168.1.42',
                '172.17.0.0/16 dev docker0 proto kernel scope link src 172.17.0.1',
            ], 'x' => 'Read bottom-up: the LAN is directly on enp3s0, docker containers have their own bridge, and everything else takes the default route via 192.168.1.1 (your router). The first line is the answer to “am I online?”.'],
            ['t' => 'Runtime changes', 'c' => 'sudo ip a add 10.0.0.5/24 dev enp3s0 && sudo ip r add 10.0.1.0/24 via 10.0.0.1', 'o' => [
                '$ sudo ip a add 10.0.0.5/24 dev enp3s0',
                '$ sudo ip r add 10.0.1.0/24 via 10.0.0.1',
                '$ ip -br a show dev enp3s0',
                'enp3s0    UP             192.168.1.42/24 10.0.0.5/24',
            ], 'x' => 'A second address on the interface plus a static route to another subnet — effective immediately, gone after reboot. That volatility is by design: persistence lives in your distro\'s network configuration layer.'],
        ],
        'mistakes' => [
            ['m' => 'ifconfig out of habit', 'd' => 'On modern systems ifconfig is often absent or crippled (no secondary addresses shown without aliases).', 'f' => 'ip a shows everything ifconfig did, plus more. Translate: ifconfig ≈ ip a; route ≈ ip r; netstat -i ≈ ip -s link.'],
            ['m' => 'Cutting yourself off', 'd' => 'Removing the address you are SSH\'d through (ip a del … or ip link set down) drops your session instantly.', 'f' => 'On remote machines, stage changes as a scheduled rollback or use a console/IPMI before touching the primary interface.'],
        ],
        'warnings' => ['ip changes apply instantly and do not survive reboots — conversely, a mistake also disappears after a reboot, which is sometimes the recovery plan.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'iproute2 — preinstalled on every modern distribution.'],
        'related' => ['ifconfig', 'ss', 'ping', 'ethtool', 'resolvectl'],
        'tags' => ['network', 'interfaces', 'routing', 'ip', 'addresses'],
        'refs' => [
            ['t' => 'man 8 ip', 'u' => 'https://man7.org/linux/man-pages/man8/ip.8.html'],
            ['t' => 'iproute2 — project docs', 'u' => 'https://wiki.linuxfoundation.org/networking/iproute2'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'ifconfig' => [
        'name' => 'ifconfig',
        'cat' => 'networking',
        'sub' => 'interfaces',
        'level' => 'beginner',
        'tagline' => 'Legacy interface configuration tool',
        'overview' => [
            '<p><code>ifconfig</code> (net-tools) was THE network command for decades — you will meet it in thousands of tutorials. On modern systems it is deprecated and often missing: <a href="' . lx_cmd_url('ip') . '">ip</a> from iproute2 replaced it around 2010. Debian, Fedora and Arch stopped installing net-tools by default years ago.</p>',
            '<p>Learn to read it (for legacy systems and old documentation), and learn the ip translation for everything you type yourself.</p>',
        ],
        'usage' => [
            '<p>Read interface state on legacy systems</p>',
            '<p>Follow old tutorials knowingly</p>',
        ],
        'syntax' => 'ifconfig [INTERFACE]',
        'params' => [
            ['f' => '(no args)', 'd' => 'All interfaces with addresses, MAC, counters.', 'e' => 'ifconfig'],
            ['f' => 'INTERFACE', 'd' => 'One interface (eth0, wlan0…).', 'e' => 'ifconfig eth0'],
            ['f' => '-a', 'd' => 'Include down interfaces.', 'e' => 'ifconfig -a'],
        ],
        'examples' => [
            ['t' => 'Reading the classic output', 'c' => 'ifconfig eth0', 'o' => [
                '$ ifconfig eth0',
                'eth0: flags=4163<UP,BROADCAST,RUNNING,MULTICAST>  mtu 1500',
                '        inet 192.168.1.42  netmask 255.255.255.0  broadcast 192.168.1.255',
                '        ether 52:54:00:9a:bc:de  txqueuelen 1000  (Ethernet)',
                '        RX packets 182341  bytes 241567891 (241.5 MB)',
                '        TX packets 92311  bytes 12876543 (12.8 MB)',
            ], 'x' => 'The four lines every tutorial explained: flags (state), IPv4 with dotted netmask, MAC (ether), and traffic counters. The modern equivalents: ip -br a for the summary, ip -s link for counters.'],
        ],
        'mistakes' => [
            ['m' => 'ifconfig not found', 'd' => 'net-tools is not installed by default on current distributions.', 'f' => 'Use <code>ip a</code>, or install net-tools for compatibility (apt/dnf/pacman install net-tools).'],
            ['m' => 'Missing secondary addresses', 'd' => 'Classic ifconfig hides addresses beyond the first per family (shows them as eth0:1 aliases).', 'f' => 'That is precisely one of the reasons ip replaced it — ip a shows every address plainly.'],
        ],
        'warnings' => ['ifconfig cannot see many modern kernel features (policy routing, multiple addresses cleanly, VRFs). Its output on old systems is fine; its absence of information on new ones is the trap.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'From the net-tools package — installable everywhere but deprecated; ip (iproute2) is the modern standard.'],
        'related' => ['ip', 'ss', 'netstat', 'ethtool'],
        'tags' => ['network', 'legacy', 'interfaces', 'deprecated'],
        'refs' => [
            ['t' => 'man 8 ifconfig (net-tools)', 'u' => 'https://man7.org/linux/man-pages/man8/ifconfig.8.html'],
        ],
        'added' => '2026-10-01',
    ],

    'ping' => [
        'name' => 'ping',
        'cat' => 'networking',
        'sub' => 'connectivity',
        'level' => 'beginner',
        'tagline' => 'Test reachability with ICMP echo requests',
        'overview' => [
            '<p><code>ping</code> is the first connectivity test in networking: it sends ICMP echo requests and measures the round-trip time of each reply. A successful ping proves three things at once — DNS resolves, a route exists, and the target (or something answering for it) is up.</p>',
            '<p>It runs until you Ctrl+C by default; use <code>-c N</code> for a fixed count (essential in scripts, where its exit status then means reachable/not). Latency and packet loss in the summary tell you as much as the pings themselves.</p>',
        ],
        'usage' => [
            '<p>Check basic connectivity to a host</p>',
            '<p>Measure latency and packet loss</p>',
            '<p>Scripted reachability tests (-c with exit codes)</p>',
            '<p>Verify DNS resolution as a side effect</p>',
        ],
        'syntax' => 'ping [OPTIONS] HOST',
        'params' => [
            ['f' => '-c N', 'd' => 'Stop after N packets, print statistics, exit 0 on success.', 'e' => 'ping -c3 example.com'],
            ['f' => '-i SECONDS', 'd' => 'Interval between packets (default 1s; below 0.2 needs root).', 'e' => 'ping -i 0.5 host'],
            ['f' => '-W SECONDS', 'd' => 'Per-reply timeout — bounds how long a failed ping blocks.', 'e' => 'ping -c1 -W2 host'],
            ['f' => '-s SIZE', 'd' => 'Payload size in bytes (default 56).', 'e' => 'ping -s 1400 host'],
            ['f' => '-4 / -6', 'd' => 'Force IPv4 / IPv6.', 'e' => 'ping -6 host'],
        ],
        'examples' => [
            ['t' => 'The three-packet check', 'c' => 'ping -c3 1.1.1.1', 'o' => [
                '$ ping -c3 1.1.1.1',
                'PING 1.1.1.1 (1.1.1.1) 56(84) bytes of data.',
                '64 bytes from 1.1.1.1: icmp_seq=1 ttl=57 time=8.42 ms',
                '64 bytes from 1.1.1.1: icmp_seq=2 ttl=57 time=8.51 ms',
                '64 bytes from 1.1.1.1: icmp_seq=3 ttl=57 time=8.37 ms',
                '',
                '--- 1.1.1.1 ping statistics ---',
                '3 packets transmitted, 3 received, 0% packet loss, time 2003ms',
                'rtt min/avg/max/mdev = 8.37/8.433/8.51/0.062 ms',
            ], 'x' => '0% loss, ~8.4 ms stable — a healthy path. Averaged over three pings it also proves consistency (mdev is tiny). The first thing to try when “the internet is down”.'],
            ['t' => 'The scripted health check', 'c' => 'ping -c1 -W1 dns.example.com > /dev/null 2>&1 && echo "up" || echo "down"', 'o' => [
                '$ ping -c1 -W1 dns.example.com > /dev/null 2>&1 && echo "up" || echo "down"',
                'up',
            ], 'x' => 'One packet, one second of patience, exit code only: the canonical connectivity test in scripts and monitoring probes. Silence (redirected) plus && / || does the talking.'],
        ],
        'mistakes' => [
            ['m' => '“Host is down” when it is not', 'd' => 'Many hosts and firewalls block ICMP echo (AWS default, hardened servers) — ping fails while the service works fine.', 'f' => 'Test the actual service: <code>nc -zv host 443</code> or curl. Ping proves reachability; silence does not prove absence.'],
            ['m' => 'Unbounded ping in scripts', 'd' => 'A bare ping never exits on failure — scripts hang forever.', 'f' => 'Always <code>-c N -W S</code> in automation.'],
        ],
        'warnings' => ['Flooding a host with tiny intervals (-i 0.01) is abuse and, against systems you do not own, an attack — keep intervals civil unless you are load-testing your own infrastructure.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'iputils-ping — preinstalled everywhere.'],
        'related' => ['traceroute', 'mtr', 'nc', 'dig'],
        'tags' => ['connectivity', 'icmp', 'latency', 'diagnostics'],
        'refs' => [
            ['t' => 'man 8 ping (iputils)', 'u' => 'https://man7.org/linux/man-pages/man8/ping.8.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'traceroute' => [
        'name' => 'traceroute',
        'cat' => 'networking',
        'sub' => 'routing',
        'level' => 'intermediate',
        'tagline' => 'Trace the path packets take to a host',
        'overview' => [
            '<p><code>traceroute</code> reveals the hop-by-hop path your packets take to a destination: each router along the way answers with its address and the round-trip time. It works by sending packets with increasing TTLs (each router that decrements TTL to zero returns an ICMP “time exceeded”).</p>',
            '<p>Use it to answer “where does the delay come from?” and “where does the path break?” — the middle section of any network troubleshooting story between ping (works/fails) and the application (misbehaves).</p>',
        ],
        'usage' => [
            '<p>Locate where latency or breakage occurs on a path</p>',
            '<p>Verify routing changes (traffic taking a new path)</p>',
            '<p>Understand asymmetric or unexpected routes</p>',
        ],
        'syntax' => 'traceroute [OPTIONS] HOST',
        'params' => [
            ['f' => '-n', 'd' => 'Numeric IPs only — skip reverse DNS per hop (much faster, less noise).', 'e' => 'traceroute -n example.com'],
            ['f' => '-I', 'd' => 'Use ICMP echo instead of UDP (closer to what ping sends; passes more firewalls).', 'e' => 'sudo traceroute -I host'],
            ['f' => '-T', 'd' => 'TCP SYN probes to a port (port 80/443) — traces what web traffic actually experiences.', 'e' => 'sudo traceroute -T -p 443 host'],
            ['f' => '-m HOPS', 'd' => 'Maximum hops (default 30).', 'e' => 'traceroute -m 15 host'],
            ['f' => '-w SECONDS', 'd' => 'Per-hop timeout (default 5s — 3 probes × 5s is slow).', 'e' => 'traceroute -w 1 host'],
        ],
        'examples' => [
            ['t' => 'The path to a website', 'c' => 'traceroute -n -w 1 example.com', 'o' => [
                '$ traceroute -n -w 1 example.com',
                'traceroute to example.com (93.184.216.34), 30 hops max, 60 byte packets',
                ' 1  192.168.1.1   1.2 ms  1.1 ms  1.3 ms',
                ' 2  10.64.0.1     9.8 ms  9.4 ms  9.6 ms',
                ' 3  72.14.6.21   10.2 ms 10.1 ms  9.9 ms',
                ' 4  *  *  *',
                ' 5  93.184.216.34 11.4 ms 11.2 ms 11.5 ms',
            ], 'x' => 'Home router (1 ms), ISP gateway (~10 ms), upstream, one silent hop (asterisks — a router that does not answer), destination. The jump from 1 ms to 10 ms between hops 1 and 2 is the physical distance to your ISP.'],
        ],
        'mistakes' => [
            ['m' => 'Reading asterisks as breakage', 'd' => 'A hop of * * * means only “this router does not reply to probes” — traffic still passes through it, as later hops prove.', 'f' => 'Judge the path by the hops that DO answer; a silent middle with a live destination is normal.'],
            ['m' => 'Summing hop latencies', 'd' => 'Each hop\'s time is measured from YOU, not added along the way — hop 5 at 11 ms does not mean the path is 1+10+10+11 ms.', 'f' => 'Read the FINAL hop\'s time as the real end-to-end latency.'],
        ],
        'warnings' => ['Traceroute results vary between runs and probe types (UDP vs ICMP vs TCP paths can differ); confirm with -T -p <port> when the question is “why is MY app slow”.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Preinstalled on most systems; else apt/dnf/pacman install traceroute. Modern alternative: tracepath (unprivileged).'],
        'related' => ['tracepath', 'mtr', 'ping', 'ip'],
        'tags' => ['routing', 'path', 'hops', 'diagnostics'],
        'refs' => [
            ['t' => 'man 8 traceroute', 'u' => 'https://man7.org/linux/man-pages/man8/traceroute.8.html'],
        ],
        'added' => '2026-09-12',
    ],

    'tracepath' => [
        'name' => 'tracepath',
        'cat' => 'networking',
        'sub' => 'routing',
        'level' => 'beginner',
        'tagline' => 'Trace path and MTU without root',
        'overview' => [
            '<p><code>tracepath</code> is traceroute\'s no-frictions sibling from iputils: it needs no root, traces the path with UDP probes, and — its distinguishing trick — reports the <strong>path MTU</strong> (the largest packet size that survives the whole path without fragmentation).</p>',
            '<p>That MTU report makes it the go-to tool for VPN and tunnel problems, where mismatched MTUs cause the maddening “ping works, HTTPS hangs” symptom.</p>',
        ],
        'usage' => [
            '<p>Quick unprivileged path trace</p>',
            '<p>Diagnose MTU black holes on VPNs and tunnels</p>',
        ],
        'syntax' => 'tracepath [-n] HOST[/PORT]',
        'params' => [
            ['f' => '-n', 'd' => 'Numeric output, no DNS lookups.', 'e' => 'tracepath -n example.com'],
            ['f' => '-m HOPS', 'd' => 'Maximum hops (default 30).', 'e' => 'tracepath -m 20 host'],
            ['f' => '-l BYTES', 'd' => 'Start with this packet length (probe MTU behavior).', 'e' => 'tracepath -l 1472 host'],
        ],
        'examples' => [
            ['t' => 'Path and MTU in one shot', 'c' => 'tracepath -n 10.8.0.1', 'o' => [
                '$ tracepath -n 10.8.0.1',
                ' 1?: [LOCALHOST]                      pmtu 1500',
                ' 1:  192.168.1.1                         1.102ms',
                ' 2:  10.8.0.1                            9.887ms reached',
                '     Resume: pmtu 1500 hops 2 back 2',
            ], 'x' => 'Two hops to the VPN gateway and — the valuable line — the path MTU is 1500. Over a tunnel that clamps to 1400, this is exactly where you would see it, explaining why large packets stall.'],
        ],
        'mistakes' => [
            ['m' => 'Expecting traceroute detail', 'd' => 'tracepath does one probe per hop (no 3-way timing) and has fewer knobs.', 'f' => 'It is the quick look; use traceroute/mtr for thorough path analysis.'],
        ],
        'warnings' => ['Like all UDP-based tracing, middleboxes can mangle results — treat a single trace as a sample, not a survey.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'iputils — preinstalled everywhere.'],
        'related' => ['traceroute', 'mtr', 'ping', 'ip'],
        'tags' => ['routing', 'mtu', 'path', 'unprivileged'],
        'refs' => [
            ['t' => 'man 8 tracepath', 'u' => 'https://man7.org/linux/man-pages/man8/tracepath.8.html'],
        ],
        'added' => '2026-10-04',
    ],

    'mtr' => [
        'name' => 'mtr',
        'cat' => 'networking',
        'sub' => 'connectivity',
        'level' => 'intermediate',
        'tagline' => 'traceroute + ping combined, live and statistical',
        'overview' => [
            '<p><code>mtr</code> (My Traceroute) combines <a href="' . lx_cmd_url('traceroute') . '">traceroute</a> and <a href="' . lx_cmd_url('ping') . '">ping</a> into one live tool: it continuously probes every hop and shows a per-hop table of loss percentage, best/average/worst latency and standard deviation.</p>',
            '<p>That statistics-over-time view is what makes mtr the definitive tool for intermittent problems — a one-shot traceroute shows a snapshot; mtr shows which hop has been consistently losing 3% of packets for the last five minutes.</p>',
        ],
        'usage' => [
            '<p>Diagnose intermittent latency and packet loss</p>',
            '<p>Identify WHICH hop on a path degrades performance</p>',
            '<p>Generate shareable network reports (--report)</p>',
        ],
        'syntax' => 'mtr [OPTIONS] HOST',
        'params' => [
            ['f' => '-n', 'd' => 'Numeric hops, no DNS — faster and steadier.', 'e' => 'mtr -n example.com'],
            ['f' => '-c N', 'd' => 'Stop after N cycles (for non-interactive runs).', 'e' => 'mtr -c 100 host'],
            ['f' => '-r, --report', 'd' => 'Batch mode: run, summarize, exit — paste-ready output.', 'e' => 'mtr -r -c 50 host'],
            ['f' => '-T / -u', 'd' => 'TCP SYN / UDP probes instead of ICMP.', 'e' => 'mtr -T -P 443 host'],
            ['f' => '-w, --report-wide', 'd' => 'Report mode without truncating hostnames.', 'e' => 'mtr -rw host'],
        ],
        'examples' => [
            ['t' => 'A report you can paste into a ticket', 'c' => 'mtr -rw -c 50 cdn.example.com', 'o' => [
                '$ mtr -rw -c 50 cdn.example.com',
                'HOST: workstation              Loss%   Snt   Last   Avg  Best  Wrst StDev',
                '  1. 192.168.1.1                0.0%    50    1.1   1.2   0.9   2.0   0.2',
                '  2. 10.64.0.1                  0.0%    50    9.7   9.9   9.2  14.1   0.8',
                '  3. 72.14.6.21                96.0%    50   10.2  10.3   9.9  11.2   0.4',
                '  4. cdn.example.com            0.0%    50   11.4  11.3  11.0  12.8   0.3',
            ], 'x' => 'Hop 3 loses 96% of probe packets — but hop 4 shows 0% loss. That single-router ICMP rate limit is NOT affecting your traffic; the destination path is clean. This distinction (loss at a middle hop vs loss that CONTINUES to the destination) is the skill mtr teaches.'],
        ],
        'mistakes' => [
            ['m' => 'Reading intermediate hop loss as path damage', 'd' => 'Routers deprioritize ICMP replies; hop 5 may “lose” 80% while forwarding 100% of transit traffic perfectly.', 'f' => 'Only loss that persists to the destination, or latency that grows monotonically along the path, indicates real trouble.'],
            ['m' => 'Judging from 5 seconds of data', 'd' => 'Transient blips dominate short runs.', 'f' => 'Let mtr run for minutes (-c 100+) before drawing conclusions.'],
        ],
        'warnings' => ['Continuous mtr against hosts you do not own is a constant probe stream — use -c to bound it when investigating third-party endpoints.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'Install with apt install mtr-tiny / dnf install mtr / pacman -S mtr (needs root for ICMP probes).'],
        'related' => ['traceroute', 'ping', 'tracepath'],
        'tags' => ['diagnostics', 'latency', 'packet loss', 'statistics'],
        'refs' => [
            ['t' => 'mtr — official docs', 'u' => 'https://www.bitwizard.nl/mtr/'],
        ],
        'added' => '2026-09-12',
    ],

    'ss' => [
        'name' => 'ss',
        'cat' => 'networking',
        'sub' => 'ports',
        'level' => 'intermediate',
        'tagline' => 'Inspect sockets: listening ports and connections',
        'overview' => [
            '<p><code>ss</code> (socket statistics, from iproute2) shows every TCP/UDP/Unix socket on the system: which ports are listening, which process owns them, and every established connection with its state. It replaced <code>netstat</code> and is dramatically faster on busy servers.</p>',
            '<p>Two invocations cover daily needs: <code>ss -tulpn</code> (listening TCP/UDP with process names and ports — the “what is running where” view) and <code>ss -tn state established</code> (who is connected right now).</p>',
        ],
        'usage' => [
            '<p>Check whether a service is listening on its port</p>',
            '<p>Find which process owns a port</p>',
            '<p>Inspect active connections and their states</p>',
            '<p>Verify binding addresses (localhost vs 0.0.0.0)</p>',
        ],
        'syntax' => 'ss [OPTIONS] [FILTER]',
        'params' => [
            ['f' => '-t / -u / -x', 'd' => 'TCP / UDP / Unix domain sockets.', 'e' => 'ss -t'],
            ['f' => '-l, --listening', 'd' => 'Only listening sockets (default shows established).', 'e' => 'ss -tl'],
            ['f' => '-p, --processes', 'd' => 'Show the owning process (PID/name) — needs privileges for other users\' sockets.', 'e' => 'sudo ss -tlp'],
            ['f' => '-n, --numeric', 'd' => 'Do not resolve ports to service names or addresses to hostnames.', 'e' => 'ss -tn'],
            ['f' => '-a, --all', 'd' => 'Listening + established together.', 'e' => 'ss -tan'],
            ['f' => 'state FILTER', 'd' => 'Filter by TCP state: established, time-wait, close-wait, listening…', 'e' => 'ss -tn state time-wait'],
            ['f' => '( dport = :443 )', 'd' => 'Filter by destination/source port or address.', 'e' => 'ss -tn dport = :443'],
        ],
        'examples' => [
            ['t' => 'The service map', 'c' => 'sudo ss -tulpn | head -8', 'o' => [
                '$ sudo ss -tulpn | head -8',
                'Netid State  Recv-Q Send-Q Local Address:Port  Peer Address:Port Process',
                'udp   UNCONN 0      0      127.0.0.53%lo:53         0.0.0.0:*      users:(("systemd-resolve",pid=812))',
                'tcp   LISTEN 0      511    127.0.0.1:3306       0.0.0.0:*      users:(("mysqld",pid=1041))',
                'tcp   LISTEN 0      511    0.0.0.0:80           0.0.0.0:*      users:(("nginx",pid=811))',
                'tcp   LISTEN 0      511    0.0.0.0:22           0.0.0.0:*      users:(("sshd",pid=620))',
                'tcp   LISTEN 0      511    127.0.0.1:8080       0.0.0.0:*      users:(("node",pid=3901))',
            ], 'x' => 'A security-and-operations map in one line each: MySQL listens ONLY on localhost (127.0.0.1) — good; nginx and sshd on all interfaces (0.0.0.0); the node app also localhost-only. Anything unexpected here is the first audit finding.'],
            ['t' => 'Who is connected?', 'c' => 'ss -tn state established', 'o' => [
                '$ ss -tn state established',
                'Recv-Q Send-Q Local Address:Port   Peer Address:Port',
                '0      52     192.168.1.42:22      203.0.113.7:51423',
                '0      0      192.168.1.42:49382   93.184.216.34:443',
            ], 'x' => 'Two live connections: an SSH session from an external IP, and your own TLS connection to a web server. The “who is talking to whom” view — the network equivalent of ps.'],
        ],
        'mistakes' => [
            ['m' => 'ss without sudo hides process names', 'd' => 'Sockets of other users show empty Process columns.', 'f' => '<code>sudo ss -tulpn</code> when you need the owning PID.'],
            ['m' => 'Missing UDP listeners', 'd' => 'Plain ss shows TCP established; UDP is connectionless and easy to overlook.', 'f' => 'Include -u and -l/-a: <code>ss -ulnp</code> for UDP listeners.'],
        ],
        'warnings' => ['A port listening on 127.0.0.1 is unreachable from outside — that is a feature (database security) and a frequent surprise (“my app works locally but not from the server”) when misapplied.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'iproute2 — preinstalled on every modern distribution.'],
        'related' => ['netstat', 'nc', 'nmap', 'ip'],
        'tags' => ['sockets', 'ports', 'connections', 'network', 'audit'],
        'refs' => [
            ['t' => 'man 8 ss', 'u' => 'https://man7.org/linux/man-pages/man8/ss.8.html'],
        ],
        'popular' => true,
        'added' => '2026-09-01',
    ],

    'netstat' => [
        'name' => 'netstat',
        'cat' => 'networking',
        'sub' => 'ports',
        'level' => 'beginner',
        'tagline' => 'Legacy network statistics tool',
        'overview' => [
            '<p><code>netstat</code> (net-tools) was the socket/routing/interface reporter for decades — every tutorial written before ~2015 uses it. It still works and still gets installed, but <a href="' . lx_cmd_url('ss') . '">ss</a> replaced it: netstat reads /proc slowly and struggles on servers with tens of thousands of connections; ss talks to the kernel directly.</p>',
            '<p>Learn the translation table below, keep netstat for legacy systems, and default to ss.</p>',
        ],
        'usage' => [
            '<p>Read legacy documentation and scripts</p>',
            '<p>Work on older systems where ss is not present</p>',
        ],
        'syntax' => 'netstat [OPTIONS]',
        'params' => [
            ['f' => '-tulpn', 'd' => 'The famous combo: TCP/UDP listening sockets with process names, numeric.', 'e' => 'sudo netstat -tulpn'],
            ['f' => '-r', 'd' => 'Routing table (route -n equivalent).', 'e' => 'netstat -r'],
            ['f' => '-i', 'd' => 'Interface statistics.', 'e' => 'netstat -i'],
            ['f' => '-s', 'd' => 'Protocol summary statistics — totals by state and error type.', 'e' => 'netstat -s'],
        ],
        'examples' => [
            ['t' => 'The classic, translated', 'c' => 'sudo netstat -tulpn | head -5', 'o' => [
                '$ sudo netstat -tulpn | head -5',
                'Proto Recv-Q Send-Q Local Address   Foreign Address  State    PID/Program',
                'tcp        0      0 127.0.0.1:3306  0.0.0.0:*        LISTEN   1041/mysqld',
                'tcp        0      0 0.0.0.0:80      0.0.0.0:*        LISTEN   811/nginx',
                '',
                '# the same, the modern way:',
                '# sudo ss -tulpn',
            ], 'x' => 'Same information as ss, same flags even — muscle memory carries over directly. netstat -tulpn IS ss -tulpn, just slower under load.'],
        ],
        'mistakes' => [
            ['m' => 'netstat: command not found', 'd' => 'net-tools is no longer installed by default.', 'f' => 'Use ss (already installed), or apt/dnf/pacman install net-tools for compatibility.'],
        ],
        'warnings' => ['On connection-heavy servers netstat can take seconds and miss sockets that churn — ss is not just a replacement, it is more accurate under load.'],
        'compat' => ['scope' => 'install', 'distros' => [], 'note' => 'net-tools package; legacy but installable everywhere. ss (iproute2) is the modern standard.'],
        'related' => ['ss', 'ip', 'ifconfig'],
        'tags' => ['sockets', 'ports', 'legacy', 'network'],
        'refs' => [
            ['t' => 'man 8 netstat', 'u' => 'https://man7.org/linux/man-pages/man8/netstat.8.html'],
        ],
        'added' => '2026-10-01',
    ],

    'hostname' => [
        'name' => 'hostname',
        'cat' => 'networking',
        'sub' => 'troubleshooting',
        'level' => 'beginner',
        'tagline' => 'Show or set the system hostname',
        'overview' => [
            '<p><code>hostname</code> prints the machine\'s name — the label the kernel knows, prompts display, and logs are tagged with. As root it can set it at runtime; the modern, persistent way is <code>hostnamectl set-hostname</code> (which handles systemd and /etc/hostname correctly in one step).</p>',
            '<p>Related flags: <code>-f</code> (FQDN, resolved via DNS), <code>-i</code> (own addresses per DNS). The <code>-I</code> variant lists all local addresses without DNS — a surprisingly handy “what are my IPs?” shortcut.</p>',
        ],
        'usage' => [
            '<p>Identify which machine you are on (prompts often hide it)</p>',
            '<p>Set the hostname temporarily</p>',
            '<p>List the machine\'s local addresses (-I)</p>',
        ],
        'syntax' => 'hostname [OPTIONS] [NAME]',
        'params' => [
            ['f' => '(no args)', 'd' => 'Print the hostname.', 'e' => 'hostname'],
            ['f' => '-I, --all-ip-addresses', 'd' => 'All local addresses, no DNS involved.', 'e' => 'hostname -I'],
            ['f' => '-f, --fqdn', 'd' => 'Fully qualified domain name (DNS-dependent).', 'e' => 'hostname -f'],
            ['f' => 'NAME (root)', 'd' => 'Set the hostname until reboot.', 'e' => 'sudo hostname web01'],
        ],
        'examples' => [
            ['t' => 'Which box is this?', 'c' => 'hostname && hostname -I', 'o' => [
                '$ hostname',
                'workstation',
                '$ hostname -I',
                '192.168.1.42 172.17.0.1 10.8.0.2',
            ], 'x' => 'The machine\'s name and ALL its addresses — LAN, the docker bridge, and a VPN tunnel. -I is the quickest answer to “what IP should I give someone?” without parsing ip a.'],
        ],
        'mistakes' => [
            ['m' => 'hostname NAME and expecting persistence', 'd' => 'The change dies at reboot.', 'f' => 'Use <code>sudo hostnamectl set-hostname web01</code> — it updates the kernel AND /etc/hostname.'],
            ['m' => 'Confusing hostname with DNS', 'd' => 'hostname shows the LOCAL name; whether others can resolve it is DNS\' business.', 'f' => 'For DNS checks use dig/nslookup against the actual name.'],
        ],
        'warnings' => ['Some services (Kubernetes, mail servers, databases) are sensitive to hostname changes — set it before installing, not after, when possible.'],
        'compat' => ['scope' => 'all', 'distros' => [], 'note' => 'net-tools — preinstalled everywhere.'],
        'related' => ['hostnamectl', 'uname', 'ip', 'dig'],
        'tags' => ['hostname', 'identity', 'network'],
        'refs' => [
            ['t' => 'man 1 hostname', 'u' => 'https://man7.org/linux/man-pages/man1/hostname.1.html'],
        ],
        'added' => '2026-10-01',
    ],
];
