<?php
/**
 * LINUXORA — About page.
 */
require __DIR__ . '/includes/bootstrap.php';

$stats = lx_stats();
$PAGE = [
    'title'   => 'About LINUXORA Ultimate Edition — the complete Linux command encyclopedia',
    'desc'    => 'What LINUXORA Ultimate Edition is, how its documentation is structured, the technology behind it, and how to deploy it on your own hosting.',
    'canonical' => 'about',
    'active'  => 'about',
    'context' => 'linuxora — about',
    'body_class' => 'page-about',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page has-toc">
    <div class="page-content">

        <div class="doc-header">
            <?= lx_breadcrumbs([['Home', lx_url('home')], ['About', null]]) ?>
            <h1 class="doc-title">About LINUXORA <span class="edition-tag">Ultimate Edition</span></h1>
            <p class="doc-tagline">A complete, honest, beautifully organized reference for the Linux command line — free for everyone, forever.</p>
            <div class="doc-meta">
                <span class="meta-item"><?= lx_icon('info', 'icon icon-xs') ?>Ultimate Edition · v<?= LX_VERSION ?></span>
                <span class="meta-item"><?= (int) $stats['commands'] ?> commands · <?= (int) $stats['articles'] ?> guides</span>
            </div>
        </div>

        <section id="mission" class="doc-section">
            <h2>The mission</h2>
            <p>Linux documentation is scattered: man pages are complete but terse, forum answers are
            context-specific, and most tutorials cover the same twenty commands. LINUXORA exists to be the
            reference we wanted when learning — <em>every</em> command that matters, documented with the
            same care, organized by what you are trying to do, and honest about mistakes, dangers and
            distribution differences.</p>
            <p>Each of the <?= (int) $stats['commands'] ?> command pages follows the same 16-part structure:
            overview, use cases, syntax, every important flag, multiple examples <em>with expected terminal
            output</em>, common mistakes and their fixes, warnings, distribution compatibility, related
            commands and official references. Concept guides cover the ideas that commands alone cannot
            teach — permissions, signals, namespaces, cgroups and more.</p>
        </section>

        <section id="principles" class="doc-section">
            <h2>Editorial principles</h2>
            <div class="about-values">
                <div class="about-value"><h3><?= lx_icon('crosshair', 'icon icon-sm') ?> Depth over breadth of fluff</h3><p>Fewer words per idea, more ideas per page. Every example is one you would actually run, and every output shown is realistic.</p></div>
                <div class="about-value"><h3><?= lx_icon('alert', 'icon icon-sm') ?> Dangers stated loudly</h3><p>Commands that can destroy data say so, before you run them, not in a footnote. rm, mkfs and friends carry prominent warnings.</p></div>
                <div class="about-value"><h3><?= lx_icon('globe', 'icon icon-sm') ?> Distribution-aware</h3><p>Linux is a family of systems. Each page states where a command is available and what differs between Debian, Fedora, Arch and friends.</p></div>
                <div class="about-value"><h3><?= lx_icon('lock', 'icon icon-sm') ?> Private by design</h3><p>No accounts, no cookies, no analytics, no tracking. Bookmarks and theme live in your browser’s local storage, nothing else.</p></div>
            </div>
        </section>

        <section id="technology" class="doc-section">
            <h2>How it is built</h2>
            <p>LINUXORA is deliberately boring technology — the kind that will still work in a decade:</p>
            <ul class="guide-list">
                <li><strong>HTML5, CSS3 and vanilla JavaScript</strong> (ES6+) on the front end. No frameworks, no build step, no Node, no npm.</li>
                <li><strong>PHP 8</strong> on the server, used only where it earns its keep: templating, routing clean URLs, and serving the content from plain PHP arrays — no database at all.</li>
                <li><strong>Dark-first design system</strong> driven entirely by CSS variables, with a full light theme. Glassmorphism, terminal-inspired components and subtle motion, all respecting <code>prefers-reduced-motion</code>.</li>
                <li><strong>Search that works everywhere:</strong> a server-rendered results page that needs no JavaScript, plus an instant Ctrl+K palette for browsers that have it.</li>
            </ul>
            <p>The entire site is static-friendly: upload the folder to any PHP-capable host (shared cPanel hosting is fine) and it runs. No VPS, Docker, build tools or terminal deployment required.</p>
        </section>

        <section id="content-and-license" class="doc-section">
            <h2>Content &amp; license</h2>
            <p>Command documentation links to the authoritative sources — man7.org Linux man-pages, GNU
            manuals and upstream project documentation — and every page carries those references directly.
            The site code is released under the <strong>MIT license</strong>; the written documentation is
            licensed under <strong>Creative Commons BY 4.0</strong>, so you may reuse it with attribution.</p>
            <?= lx_callout('note', 'Linux® is the registered trademark of Linus Torvalds. LINUXORA is an independent educational project and is not affiliated with, endorsed by, or sponsored by the Linux Foundation or any distribution vendor.') ?>
        </section>

        <section id="contact" class="doc-section">
            <h2>Contact &amp; support</h2>
            <p>LINUXORA Ultimate Edition is designed, written and maintained by <strong><?= lx_e(LX_AUTHOR) ?></strong>.
            Found a mistake in a command page, want a command added, or need help deploying the encyclopedia
            on your own hosting? You are one message away — answers are usually same-day.</p>
            <div class="contact-cards">
                <a class="contact-card" href="https://t.me/<?= LX_TELEGRAM ?>" target="_blank" rel="noopener">
                    <span class="contact-card-icon"><?= lx_icon('telegram') ?></span>
                    <span class="contact-card-body">
                        <span class="contact-card-label">Telegram — fastest</span>
                        <span class="contact-card-value">@<?= LX_TELEGRAM ?></span>
                    </span>
                </a>
                <a class="contact-card" href="tel:+98<?= substr(LX_PHONE, 1) ?>">
                    <span class="contact-card-icon"><?= lx_icon('phone') ?></span>
                    <span class="contact-card-body">
                        <span class="contact-card-label">Phone</span>
                        <span class="contact-card-value"><?= lx_e(LX_PHONE) ?></span>
                    </span>
                </a>
            </div>
        </section>

        <section id="deploy" class="doc-section">
            <h2>Run your own copy</h2>
            <p>LINUXORA is a folder of files. To deploy it: upload the archive’s contents to your web
            root (e.g. <code>public_html/</code>) on any host with PHP 8 or newer. That is the entire
            installation. See the included <code>README.md</code> for optional configuration — clean-URL
            fallback, cache headers and the local test server.</p>
            <?= lx_terminal('local preview — no hosting needed', [
                '$ cd linuxora',
                '$ php -S localhost:8000 router.php',
                'PHP 8.4.27 Development Server started',
                '# then open http://localhost:8000',
            ]) ?>
        </section>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
