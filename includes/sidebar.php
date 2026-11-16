<?php
/**
 * LINUXORA — Sidebar navigation.
 * Collapsible on desktop (icon rail), slide-in drawer on mobile.
 */
$lxActiveCat = $PAGE['active_cat'] ?? '';
$lxNavActive = $PAGE['active'] ?? '';

/** Mark a nav item active and return the class string. */
$navCls = static function (string $key) use ($lxNavActive): string {
    return $lxNavActive === $key ? ' class="is-active"' : '';
};
?>
<aside class="sidebar" id="sidebar" aria-label="Site navigation">
    <div class="sb-head">
        <a class="sb-logo" href="<?= lx_url('home') ?>" aria-label="LINUXORA — Home">
            <?= lx_logo(34) ?>
            <span class="sb-logo-text">
                <span class="sb-logo-name">LINUXORA</span>
                <span class="sb-logo-sub">Ultimate Edition</span>
            </span>
        </a>
        <button type="button" class="icon-btn sb-collapse" id="sb-collapse" aria-label="Collapse sidebar" title="Collapse sidebar">
            <?= lx_icon('chevron-left') ?>
        </button>
    </div>

    <div class="sb-search-wrap">
        <button type="button" class="sb-search" id="sb-search" aria-label="Search commands">
            <?= lx_icon('search', 'icon icon-sm') ?>
            <span class="sb-search-label">Search commands…</span>
            <span class="sb-search-kbd"><kbd class="kbd">Ctrl</kbd><kbd class="kbd">K</kbd></span>
        </button>
    </div>

    <div class="sb-scroll-zone">
        <nav class="sb-nav" id="sb-nav">
            <ul class="sb-group">
                <li><a href="<?= lx_url('home') ?>"<?= $navCls('home') ?>><?= lx_icon('home') ?><span>Home</span></a></li>
                <li><a href="<?= lx_url('getting-started') ?>"<?= $navCls('getting-started') ?>><?= lx_icon('book-open') ?><span>Getting Started</span></a></li>
                <li><a href="<?= lx_url('roadmap') ?>"<?= $navCls('roadmap') ?>><?= lx_icon('map') ?><span>Learning Roadmap</span></a></li>
            </ul>

            <div class="sb-label">Command Categories</div>
            <ul class="sb-group sb-cats" id="sb-cats">
                <?php foreach (lx_categories() as $lxNavCat):
                    $lxOpen = ($lxActiveCat === $lxNavCat['id']) ? ' open' : '';
                    $lxActive = ($lxActiveCat === $lxNavCat['id']) ? ' is-active' : '';
                ?>
                <li class="sb-cat<?= $lxOpen ?>">
                    <button type="button" class="sb-cat-toggle<?= $lxActive ?>" aria-expanded="<?= $lxActiveCat === $lxNavCat['id'] ? 'true' : 'false' ?>" title="<?= lx_e($lxNavCat['name']) ?>">
                        <?= lx_icon($lxNavCat['icon']) ?>
                        <span class="sb-cat-name"><?= lx_e($lxNavCat['name']) ?></span>
                        <?= lx_icon('chevron-down', 'icon icon-xs sb-cat-chev') ?>
                    </button>
                    <ul class="sb-sub">
                        <?php foreach ($lxNavCat['groups'] as $lxNavGroup): ?>
                        <li><a href="<?= lx_cat_url($lxNavCat['id']) ?>#<?= lx_e($lxNavGroup['slug']) ?>"><?= lx_e($lxNavGroup['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php endforeach; ?>
            </ul>

            <div class="sb-label">Library</div>
            <ul class="sb-group">
                <li><a href="<?= lx_url('popular') ?>"<?= $navCls('popular') ?>><?= lx_icon('flame') ?><span>Popular Commands</span></a></li>
                <li><a href="<?= lx_url('recent') ?>"<?= $navCls('recent') ?>><?= lx_icon('clock') ?><span>Recently Added</span></a></li>
                <li>
                    <a href="<?= lx_url('bookmarks') ?>"<?= $navCls('bookmarks') ?>><?= lx_icon('bookmark') ?><span>Bookmarks</span></a>
                    <span class="sb-badge" id="sb-bm-count" hidden>0</span>
                </li>
            </ul>

        <div class="sb-label">Project</div>
        <ul class="sb-group">
            <li><a href="<?= lx_url('about') ?>"<?= $navCls('about') ?>><?= lx_icon('info') ?><span>About LINUXORA</span></a></li>
        </ul>
        </nav>
        <div class="sb-fade sb-fade-top" aria-hidden="true"></div>
        <div class="sb-fade sb-fade-bot" aria-hidden="true"></div>
    </div>

    <div class="sb-foot">
        <span class="sb-version">ULTIMATE</span>
        <span class="sb-foot-text">Handcrafted docs · no frameworks</span>
        <a class="sb-foot-link" href="https://t.me/<?= LX_TELEGRAM ?>" target="_blank" rel="noopener" aria-label="Contact on Telegram" title="Telegram: @<?= LX_TELEGRAM ?>">
            <?= lx_icon('telegram', 'icon icon-sm') ?>
        </a>
    </div>
</aside>
