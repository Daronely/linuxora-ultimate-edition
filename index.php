<?php
/**
 * LINUXORA — Home page.
 */
require __DIR__ . '/includes/bootstrap.php';

$stats   = lx_stats();
$popular = array_slice(array_keys(lx_popular_commands()), 0, 8);
$popularCards = array_slice(array_keys(lx_popular_commands()), 0, 12);
$recent  = lx_recent_commands(6);

$PAGE = [
    'title'   => 'LINUXORA ' . LX_EDITION . ' — ' . LX_TAGLINE,
    'desc'    => 'Discover, understand and master ' . (int) $stats['commands'] . ' Linux commands across ' . (int) $stats['categories'] . ' categories. Detailed explanations, practical examples with terminal output, and instant search — for beginners, power users and sysadmins.',
    'canonical' => 'home',
    'active'  => 'home',
    'context' => 'linuxora — ~',
    'body_class' => 'page-home',
];
include __DIR__ . '/includes/header.php';
?>

<div class="page has-toc">
    <div class="page-content">

        <section class="hero">
            <span class="hero-eyebrow"><span class="pulse"></span><?= (int) $stats['commands'] ?> COMMANDS · <?= (int) $stats['examples'] ?> EXAMPLES · 100% FREE</span>
            <h1>Master the Linux command line, <span class="grad">one command at a time</span></h1>
            <p class="hero-sub">
                <strong>LINUXORA Ultimate Edition</strong> is a complete encyclopedia of Linux commands:
                organized categories, detailed documentation, realistic terminal output, common mistakes
                and distribution compatibility — from your first <code>ls</code> to namespaces and cgroups.
            </p>

            <form class="hero-search" action="<?= lx_url('search') ?>" method="get" role="search">
                <?= lx_icon('search', 'icon icon-sm') ?>
                <input type="search" name="q" placeholder="Search 200+ commands, categories, guides…" aria-label="Search LINUXORA">
                <kbd class="kbd">Enter</kbd>
            </form>

            <div class="hero-chips">
                <?php foreach ($popular as $p): ?>
                <a class="hero-chip" href="<?= lx_cmd_url($p) ?>"><?= lx_e($p) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="hero-terminal" id="hero-terminal">
                <?= lx_terminal('user@linuxora: ~', [
                    '$ uname -o',
                    'GNU/Linux',
                    '$ ls -la ~/projects',
                    'total 20',
                    'drwxr-xr-x  4 user user 4096 Nov 15 09:12 .',
                    'drwxr-x--- 32 user user 4096 Nov 15 08:40 ..',
                    'drwxr-xr-x  6 user user 4096 Nov 12 18:03 linuxora',
                    '-rw-r--r--  1 user user  512 Nov 15 09:02 notes.md',
                    '$ grep -rn "systemd" linuxora/docs | head -3',
                    'linuxora/docs/services.md:12: systemd is PID 1 on most distros',
                    'linuxora/docs/logs.md:44: journalctl reads the systemd journal',
                    'linuxora/docs/boot.md:8: GRUB hands control to the kernel + initramfs',
                ]) ?>
            </div>

            <div class="stat-row">
                <div class="stat reveal"><div class="stat-num"><?= (int) $stats['commands'] ?></div><div class="stat-label">Documented commands</div></div>
                <div class="stat reveal"><div class="stat-num"><?= (int) $stats['categories'] ?></div><div class="stat-label">Categories &amp; subcategories</div></div>
                <div class="stat reveal"><div class="stat-num"><?= (int) $stats['examples'] ?>+</div><div class="stat-label">Examples with output</div></div>
                <div class="stat reveal"><div class="stat-num"><?= (int) $stats['articles'] ?></div><div class="stat-label">Concept guides</div></div>
            </div>
        </section>

        <section class="section">
            <div class="cta-grid">
                <a class="cta-card reveal" href="<?= lx_url('getting-started') ?>">
                    <span class="cta-icon"><?= lx_icon('book-open', 'icon', 20) ?></span>
                    <span><h3>Getting Started</h3><p>New to Linux? Start here — the terminal, the filesystem tree and your first ten commands.</p></span>
                </a>
                <a class="cta-card reveal" href="<?= lx_url('roadmap') ?>">
                    <span class="cta-icon"><?= lx_icon('map', 'icon', 20) ?></span>
                    <span><h3>Learning Roadmap</h3><p>A structured path from absolute beginner to advanced, with milestones and the right order to learn.</p></span>
                </a>
                <a class="cta-card reveal" href="<?= lx_url('popular') ?>">
                    <span class="cta-icon"><?= lx_icon('flame', 'icon', 20) ?></span>
                    <span><h3>Popular Commands</h3><p>The commands every Linux user reaches for daily — documented in depth with examples.</p></span>
                </a>
            </div>
        </section>

        <section class="section" id="categories">
            <div class="section-head">
                <h2>Browse by category</h2>
                <a class="see-all" href="<?= lx_url('about') ?>">Why these categories <?= lx_icon('arrow-right', 'icon icon-xs') ?></a>
            </div>
            <div class="cat-grid">
                <?php foreach (lx_categories() as $cat): ?>
                <div class="reveal"><?= lx_category_card($cat) ?></div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2>Most used commands</h2>
                <a class="see-all" href="<?= lx_url('popular') ?>">View all <?= lx_icon('arrow-right', 'icon icon-xs') ?></a>
            </div>
            <?= lx_command_grid($popularCards) ?>
        </section>

        <section class="section">
            <div class="section-head">
                <h2>Recently added</h2>
                <a class="see-all" href="<?= lx_url('recent') ?>">View all <?= lx_icon('arrow-right', 'icon icon-xs') ?></a>
            </div>
            <?= lx_command_grid(array_keys($recent)) ?>
        </section>

        <section class="section">
            <div class="section-head"><h2>Built for how you actually learn</h2></div>
            <div class="feature-strip">
                <div class="feature reveal">
                    <?= lx_icon('search', 'icon') ?>
                    <div><h3>Instant search</h3><p>Press <strong>Ctrl&nbsp;+&nbsp;K</strong> anywhere to search names, descriptions and tags — results as you type.</p></div>
                </div>
                <div class="feature reveal">
                    <?= lx_icon('terminal', 'icon') ?>
                    <div><h3>Real terminal output</h3><p>Every example shows the command and the output you should expect, with an explanation of both.</p></div>
                </div>
                <div class="feature reveal">
                    <?= lx_icon('alert', 'icon') ?>
                    <div><h3>Mistakes &amp; warnings</h3><p>The errors beginners actually make, the fix for each, and the dangerous flags to respect.</p></div>
                </div>
                <div class="feature reveal">
                    <?= lx_icon('bookmark', 'icon') ?>
                    <div><h3>Personal library</h3><p>Bookmark commands to build your own reference list — stored in your browser, no account needed.</p></div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="callout callout-note">
                <?= lx_icon('bulb', 'icon') ?>
                <div class="callout-body">
                    <strong>Tip:</strong> every page here is also fully usable from the terminal mindset —
                    press <kbd class="kbd">/</kbd> to search, <kbd class="kbd">Esc</kbd> to close dialogs,
                    and use the table of contents on the right to jump between sections.
                </div>
            </div>
        </section>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
