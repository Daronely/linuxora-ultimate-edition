<?php
/**
 * LINUXORA — Getting Started guide.
 */
require __DIR__ . '/includes/bootstrap.php';

$PAGE = [
    'title'   => 'Getting Started with Linux — the terminal, the filesystem, your first commands | LINUXORA',
    'desc'    => 'A complete beginner introduction to Linux: what it is, choosing a distribution, using the terminal, understanding the filesystem tree, and your first ten commands.',
    'canonical' => 'getting-started',
    'active'  => 'getting-started',
    'context' => 'linuxora — getting started',
    'body_class' => 'page-guide',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page has-toc">
    <div class="page-content">

        <div class="doc-header">
            <?= lx_breadcrumbs([['Home', lx_url('home')], ['Getting Started', null]]) ?>
            <h1 class="doc-title">Getting Started with Linux</h1>
            <p class="doc-tagline">From “what even is a terminal?” to running your first real commands — a friendly, practical on-ramp.</p>
            <div class="doc-meta">
                <span class="diff diff-beginner"><span class="diff-dot"></span>Beginner</span>
                <span class="meta-item"><?= lx_icon('clock', 'icon icon-xs') ?>~20 min read</span>
                <span class="meta-item"><?= lx_icon('book-open', 'icon icon-xs') ?>Guide</span>
            </div>
        </div>

        <section id="what-is-linux" class="doc-section">
            <h2>What is Linux?</h2>
            <p>Strictly speaking, <strong>Linux is a kernel</strong> — the core of the operating system that
            manages the CPU, memory, devices and every running program. Everything else you see (the shell,
            the file utilities, the desktop) is assembled around that kernel by a <strong>distribution</strong>.</p>
            <p>A distribution (“distro”) bundles the kernel with a package manager, system tools and an
            installer. Ubuntu, Debian, Fedora, Arch and openSUSE all run the same kernel and the same core
            commands — <code>ls</code> behaves identically everywhere — but they differ in packaging,
            release cadence and defaults.</p>
            <?= lx_terminal('user@linuxora: ~', [
                '$ uname -s -r',
                'Linux 6.8.0-49-generic',
                '$ cat /etc/os-release | head -2',
                'NAME="Ubuntu"',
                'VERSION="24.04.1 LTS (Noble Numbat)"',
            ]) ?>
            <p>The kernel name, then the distribution identity — two different questions, two different answers.</p>
        </section>

        <section id="choose-distro" class="doc-section">
            <h2>Choosing a distribution</h2>
            <p>For learning, pick something mainstream with a large community, because tutorials and
            answers online will match your system:</p>
            <ul>
                <li><strong>Ubuntu</strong> or <strong>Linux Mint</strong> — the most common starting point;
                    huge amount of documentation, excellent hardware support.</li>
                <li><strong>Fedora</strong> — modern, well-integrated, the upstream of many technologies.</li>
                <li><strong>Debian</strong> — extremely stable; the base of Ubuntu itself.</li>
                <li><strong>Arch Linux</strong> — build-it-yourself philosophy; best after you know the
                    basics, unmatched as a learning experience.</li>
            </ul>
            <?= lx_callout('tip', '<strong>You do not need to choose forever.</strong> Every command in this encyclopedia works on all of them. The main difference you will notice at first is the package manager: <code>apt</code> on Debian/Ubuntu, <code>dnf</code> on Fedora, <code>pacman</code> on Arch.') ?>
        </section>

        <section id="terminal" class="doc-section">
            <h2>The terminal, the shell, the prompt</h2>
            <p>Three words beginners mix up, cleared up once and for all:</p>
            <ul>
                <li>The <strong>terminal</strong> (or terminal emulator) is the window — it draws text.</li>
                <li>The <strong>shell</strong> is the program inside it that reads your commands and runs them. On Linux that is usually <strong>bash</strong>.</li>
                <li>The <strong>prompt</strong> is the line the shell prints when it is ready — typically
                    <code>user@host:~$</code>.</li>
            </ul>
            <p>When you type a command and press Enter, the shell looks up the program by name (using the
            <code>PATH</code>), starts it as a new process, waits for it to finish, and prints its exit
            status. That simple loop is the entire interaction model.</p>
            <?= lx_terminal('user@linuxora: ~', [
                '$ echo "Hello, Linux!"',
                'Hello, Linux!',
                '$ pwd        # print working directory',
                '/home/user',
                '$ whoami     # which user am I?',
                'user',
            ]) ?>
        </section>

        <section id="filesystem" class="doc-section">
            <h2>The filesystem tree</h2>
            <p>Linux has no C:\ drive. Everything — files, disks, USB sticks, even the kernel’s internal
            state — hangs off a single root directory written <code>/</code>. These are the folders you
            will meet first:</p>
            <div class="table-wrap"><table class="param-table dist-table"><thead><tr><th>Path</th><th>What lives there</th></tr></thead><tbody>
                <tr><td>/home</td><td>Personal directories of users — your files live in <code>/home/yourname</code>, abbreviated <code>~</code>.</td></tr>
                <tr><td>/etc</td><td>System-wide configuration files, nearly all of them plain text.</td></tr>
                <tr><td>/var/log</td><td>Log files — where you look when things break.</td></tr>
                <tr><td>/usr/bin</td><td>The programs you run (<code>ls</code>, <code>grep</code>, <code>git</code>…).</td></tr>
                <tr><td>/tmp</td><td>Temporary files; may be wiped on reboot.</td></tr>
                <tr><td>/proc</td><td>Virtual files exposing kernel and process state — see the <a href="<?= lx_guide_url('proc-filesystem') ?>">/proc guide</a>.</td></tr>
            </tbody></table></div>
            <?= lx_callout('note', 'Absolute paths start with <code>/</code> (e.g. <code>/etc/hosts</code>). Relative paths start from wherever you are: <code>../notes</code> means “up one level, then into notes”.') ?>
        </section>

        <section id="first-commands" class="doc-section">
            <h2>Your first ten commands</h2>
            <p>These ten cover the core loop of command-line work: look around, move, inspect, get help.
            Each links to its full documentation page.</p>
            <div class="related-grid">
                <?php foreach (['pwd','ls','cd','mkdir','touch','cp','mv','rm','cat','man'] as $n): $c = lx_command($n); if (!$c) continue; ?>
                <a class="related-card" href="<?= lx_cmd_url($n) ?>">
                    <span class="cmd-name"><?= lx_e($c['name']) ?></span>
                    <span class="related-tagline"><?= lx_e($c['tagline']) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
            <?= lx_terminal('user@linuxora: ~', [
                '$ mkdir projects && cd projects',
                '$ touch readme.md notes.txt',
                '$ ls -l',
                'total 0',
                '-rw-r--r-- 1 user user 0 Nov 15 10:24 notes.txt',
                '-rw-r--r-- 1 user user 0 Nov 15 10:24 readme.md',
                '$ cp readme.md readme-backup.md',
                '$ rm notes.txt',
                '$ ls',
                'readme-backup.md  readme.md',
            ]) ?>
        </section>

        <section id="users-sudo" class="doc-section">
            <h2>Users and sudo</h2>
            <p>Linux is multi-user by design. You have your own account; system services run under their
            own; and the superuser <strong>root</strong> can do anything. You rarely log in as root —
            instead you run individual commands with elevated rights via <code>sudo</code>
            (“superuser do”).</p>
            <?= lx_terminal('user@linuxora: ~', [
                '$ apt update',
                'E: Could not open lock file /var/lib/apt/lists/lock - open (13: Permission denied)',
                '$ sudo apt update',
                '[sudo] password for user:',
                'Hit:1 http://archive.ubuntu.com/ubuntu noble InRelease',
                'Reading package lists... Done',
            ]) ?>
            <p>The first attempt fails because the package database belongs to root; the second works
            after you prove your identity. This pattern — try, read the error, prefix with
            <code>sudo</code> when it is genuinely needed — is normal Linux life. See
            <a href="<?= lx_cmd_url('sudo') ?>">sudo</a> and <a href="<?= lx_cmd_url('su') ?>">su</a> for details.</p>
        </section>

        <section id="installing-software" class="doc-section">
            <h2>Installing software</h2>
            <p>Software comes from your distribution’s repositories, signed and dependency-managed.
            The commands differ per family, the idea is identical:</p>
            <?= lx_terminal('Debian / Ubuntu', [
                '$ sudo apt install htop',
                'Reading package lists... Done',
                'The following NEW packages will be installed:',
                '  htop',
                'Setting up htop (3.3.0-4build1) ...',
            ]) ?>
            <?= lx_terminal('Fedora / RHEL', [
                '$ sudo dnf install htop',
                'Dependencies resolved.',
                'Installing: htop  3.3.0-2.fc40  x86_64',
                'Complete!',
            ]) ?>
            <?= lx_terminal('Arch Linux', [
                '$ sudo pacman -S htop',
                'resolving dependencies...',
                'Packages (1) htop-3.3.0',
            ]) ?>
            <p>The full matrix — which distro uses which manager — lives in the
            <a href="<?= lx_guide_url('package-manager-landscape') ?>">Package Manager Landscape</a> guide.</p>
        </section>

        <section id="next-steps" class="doc-section">
            <h2>Where to go next</h2>
            <ul class="guide-list">
                <li>Follow the <a href="<?= lx_url('roadmap') ?>">Learning Roadmap</a> — it sequences the encyclopedia into four stages with milestones.</li>
                <li>Understand <a href="<?= lx_cmd_url('chmod') ?>">permissions</a> — the moment “Permission denied” stops being mysterious, you have leveled up.</li>
                <li>Learn <a href="<?= lx_cmd_url('grep') ?>">grep</a> and <a href="<?= lx_guide_url('pipes-redirection') ?>">pipes</a> — together they turn Linux into a power tool.</li>
                <li>Bookmark your favorite commands (the star on every page) to build a personal cheat sheet.</li>
            </ul>
            <?= lx_callout('tip', '<strong>Golden rule of practice:</strong> try every command in a terminal as you read. Reading about <code>ls -la</code> teaches you nothing; running it twice does. Nothing here can break your system unless a page explicitly warns you — and those pages say so loudly.') ?>
        </section>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
