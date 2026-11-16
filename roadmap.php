<?php
/**
 * LINUXORA — Learning Roadmap: a staged path through the encyclopedia.
 */
require __DIR__ . '/includes/bootstrap.php';

$PAGE = [
    'title'   => 'Linux Learning Roadmap — from beginner to expert | LINUXORA',
    'desc'    => 'A structured, staged path through the LINUXORA encyclopedia: navigation, files, permissions, processes, networking, systemd and advanced kernel topics — with milestones.',
    'canonical' => 'roadmap',
    'active'  => 'roadmap',
    'context' => 'linuxora — roadmap',
    'body_class' => 'page-roadmap',
];

/* Stage definition: steps reference command names / article slugs. */
$stages = [
    [
        'num' => '01', 'name' => 'Absolute Beginner', 'time' => '~1 week',
        'desc' => 'Learn to see the system, move around it, and manipulate files with confidence. These commands are the alphabet of Linux.',
        'steps' => [
            ['Know where you are', 'Location awareness first: print your directory and list what it contains.', ['pwd', 'ls', 'cd']],
            ['Build your workspace', 'Create directories and files, then copy, move and rename them safely.', ['mkdir', 'touch', 'cp', 'mv', 'rm']],
            ['Read what you wrote', 'Display file content — quickly, or page through longer files.', ['cat', 'less', 'head', 'tail']],
            ['Get help anywhere', 'The manual is installed on every system. Learn to read it.', ['man', 'which']],
        ],
        'milestone' => '<strong>Milestone:</strong> you can create a project folder, fill it with files, back it up and delete the original — all without opening a file manager.',
    ],
    [
        'num' => '02', 'name' => 'Everyday Proficiency', 'time' => '~2–3 weeks',
        'desc' => 'Text processing and permissions. This is where the command line starts being faster than any GUI.',
        'steps' => [
            ['Find anything', 'Locate files by name anywhere on disk.', ['find', 'locate']],
            ['Search inside files', 'grep is the single most-used power tool in Linux.', ['grep']],
            ['Transform text streams', 'Cut columns, sort, deduplicate and chain tools with pipes.', ['cut', 'sort', 'uniq', 'wc']],
            ['Understand permissions', 'Read rwx notation, change modes and owners, fix “Permission denied”.', ['chmod', 'chown', 'umask']],
            ['Watch your processes', 'See what runs, and stop what should not.', ['ps', 'top', 'kill']],
            ['Bundle and compress', 'Create and extract archives.', ['tar', 'gzip']],
        ],
        'milestone' => '<strong>Milestone:</strong> you can find every file over 100 MB on the system, inspect a log with grep, and tar up a project for transfer.',
    ],
    [
        'num' => '03', 'name' => 'System Administration', 'time' => '~1–2 months',
        'desc' => 'Multi-user thinking: accounts, services, networking and storage. The skill set of a junior sysadmin.',
        'steps' => [
            ['Manage users & sudo', 'Create accounts, groups, and delegate privileges properly.', ['useradd', 'usermod', 'sudo', 'groups']],
            ['Install & update software', 'Your distro’s package manager, fluently.', ['apt', 'dnf', 'pacman']],
            ['Control services', 'Enable, restart and inspect daemons with systemd.', ['systemctl', 'journalctl']],
            ['Read the network', 'Addresses, DNS, listening ports, connectivity.', ['ip', 'ss', 'ping', 'dig']],
            ['Work remotely', 'Keys instead of passwords; copy files between machines.', ['ssh', 'ssh-keygen', 'scp', 'rsync']],
            ['Partition & mount storage', 'From blank disk to mounted filesystem.', ['lsblk', 'fdisk', 'mkfs', 'mount']],
            ['Automate with cron', 'Scheduled jobs and one-shot tasks.', ['crontab', 'at']],
        ],
        'milestone' => '<strong>Milestone:</strong> you can take a fresh VPS, create your user with sudo, harden SSH with keys, install a service, enable it, and verify its port is listening.',
    ],
    [
        'num' => '04', 'name' => 'Advanced & Internals', 'time' => 'ongoing',
        'desc' => 'How Linux actually works. Not required for daily use — but it separates users from engineers.',
        'steps' => [
            ['Script the shell', 'Variables, quoting, exit codes and control flow.', ['bash', 'export', 'source']],
            ['Debug with system calls', 'Watch what any program actually asks the kernel to do.', ['strace', 'ltrace']],
            ['Read kernel state', 'The virtual filesystems behind /proc and /sys.', []],
            ['Isolate like containers do', 'Namespaces, cgroups and capabilities — the Docker building blocks.', ['unshare', 'nsenter', 'getcap']],
            ['Tune the kernel', 'sysctl parameters, resource limits and kernel modules.', ['sysctl', 'ulimit', 'modprobe']],
        ],
        'milestone' => '<strong>Milestone:</strong> you can explain — with commands as proof — what happens between pressing the power button and your login prompt, and what a container actually is.',
    ],
];

/** Render a command pill (or plain text when the step links an article). */
function roadmap_link(string $name): string
{
    $c = lx_command($name);
    if ($c) {
        return '<a class="step-cmd" href="' . lx_cmd_url($name) . '">' . lx_e($name) . '</a>';
    }
    $a = lx_article($name);
    if ($a) {
        return '<a class="step-cmd" href="' . lx_guide_url($name) . '">' . lx_e($a['title']) . '</a>';
    }
    return '<span class="step-cmd">' . lx_e($name) . '</span>';
}

include __DIR__ . '/includes/header.php';
?>
<div class="page has-toc">
    <div class="page-content">

        <div class="doc-header">
            <?= lx_breadcrumbs([['Home', lx_url('home')], ['Learning Roadmap', null]]) ?>
            <h1 class="doc-title">Learning Roadmap</h1>
            <p class="doc-tagline">The encyclopedia, sequenced. Four stages from your first prompt to kernel internals — every item links to its full documentation.</p>
            <div class="doc-meta">
                <span class="meta-item"><?= lx_icon('map', 'icon icon-xs') ?>4 stages</span>
                <span class="meta-item"><?= lx_icon('layers', 'icon icon-xs') ?>All 20 categories</span>
            </div>
        </div>

        <p class="guide-lead">There is no single right order to learn Linux, but there is a natural one:
        each stage below assumes only the stages before it. Work through the steps, then prove the
        milestone to yourself before moving on. The commands in each pill link directly to their
        documentation pages.</p>

        <?php foreach ($stages as $st): ?>
        <section id="stage-<?= lx_e($st['num']) ?>" class="stage">
            <div class="stage-head">
                <span class="stage-num"><?= lx_e($st['num']) ?></span>
                <h2><?= lx_e($st['name']) ?></h2>
                <span class="stage-time"><?= lx_e($st['time']) ?></span>
            </div>
            <p><?= lx_e($st['desc']) ?></p>
            <div class="stage-steps">
                <?php foreach ($st['steps'] as $i => $step): ?>
                <div class="stage-step">
                    <span class="step-n"><?= sprintf('%02d', $i + 1) ?></span>
                    <div class="step-body">
                        <h3><?= lx_e($step[0]) ?></h3>
                        <p><?= lx_e($step[1]) ?></p>
                        <div class="step-commands">
                            <?php foreach ($step[2] as $name) { echo roadmap_link($name); } ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="stage-milestone"><?= lx_icon('check', 'icon icon-sm') ?><p><?= $st['milestone'] ?></p></div>
        </section>
        <?php endforeach; ?>

        <?= lx_callout('tip', '<strong>Stuck or curious?</strong> Press <kbd class="kbd">Ctrl</kbd>+<kbd class="kbd">K</kbd> and search for any concept — the encyclopedia covers every command on this roadmap in depth, with examples and expected output.') ?>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
