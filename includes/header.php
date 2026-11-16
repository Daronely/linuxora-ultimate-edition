<?php
/**
 * LINUXORA — Document header + topbar + sidebar opening.
 * Pages define $PAGE before including this file:
 *   $PAGE = [
 *     'title'      => 'Page title — LINUXORA',
 *     'desc'       => 'Meta description',
 *     'canonical'  => 'command/cp',        (optional, site-relative path)
 *     'active'     => 'home'|'getting-started'|'roadmap'|'popular'|'recent'|'bookmarks'|'about'|'categories'|'command'|'category',
 *     'active_cat' => 'files',              (optional — expands that category in the sidebar)
 *     'body_class' => 'page-home',          (optional)
 *   ];
 */
if (!isset($PAGE)) { $PAGE = []; }
$lxTitle  = $PAGE['title'] ?? (LX_SITE_NAME . ' ' . LX_EDITION . ' — ' . LX_TAGLINE);
$lxDesc   = $PAGE['desc'] ?? (LX_TAGLINE . ' — organized categories, detailed explanations, practical examples and a powerful search for every Linux user.');
$lxActive = $PAGE['active'] ?? '';
$lxActiveCat = $PAGE['active_cat'] ?? '';
$lxBodyClass = $PAGE['body_class'] ?? '';
$lxScheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$lxHost   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$lxCanonical = '';
if (!empty($PAGE['canonical'])) {
    $lxCanonical = $lxScheme . '://' . $lxHost . lx_url($PAGE['canonical']);
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= lx_e($lxTitle) ?></title>
<meta name="description" content="<?= lx_e($lxDesc) ?>">
<?php if ($lxCanonical): ?><link rel="canonical" href="<?= lx_e($lxCanonical) ?>"><?php endif; ?>
<meta name="theme-color" content="#07090e">
<meta name="color-scheme" content="dark light">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= LX_SITE_NAME . ' ' . LX_EDITION ?>">
<meta property="og:title" content="<?= lx_e($lxTitle) ?>">
<meta property="og:description" content="<?= lx_e($lxDesc) ?>">
<?php if ($lxCanonical): ?><meta property="og:url" content="<?= lx_e($lxCanonical) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary">
<link rel="icon" type="image/svg+xml" href="<?= lx_asset('assets/img/favicon.svg') ?>">
<link rel="stylesheet" href="<?= lx_asset('assets/css/main.css') ?>">
<script>
/* Theme + sidebar state must be applied before first paint to avoid a flash. */
(function () {
    try {
        var t = localStorage.getItem('lx-theme');
        if (t !== 'light' && t !== 'dark') { t = 'dark'; }
        document.documentElement.setAttribute('data-theme', t);
        var sb = localStorage.getItem('lx-sidebar');
        if (sb === 'collapsed') { document.documentElement.setAttribute('data-sb', 'collapsed'); }
    } catch (e) { /* private mode — defaults are fine */ }
})();
</script>
</head>
<body class="<?= lx_e($lxBodyClass) ?>">
<a class="skip-link" href="#main">Skip to content</a>
<div class="app" id="app">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="scrim" id="scrim" hidden></div>
    <div class="app-main">
        <header class="topbar">
            <button type="button" class="icon-btn" id="menu-btn" aria-label="Open navigation menu" aria-expanded="false" aria-controls="sidebar">
                <?= lx_icon('menu') ?>
            </button>
            <div class="topbar-context"><?= lx_e($PAGE['context'] ?? LX_SITE_NAME) ?></div>
            <div class="topbar-actions">
                <button type="button" class="search-trigger" id="search-trigger" aria-label="Search commands">
                    <?= lx_icon('search', 'icon icon-sm') ?>
                    <span class="search-trigger-label">Search commands…</span>
                    <kbd class="kbd">Ctrl</kbd><kbd class="kbd">K</kbd>
                </button>
                <a class="icon-btn icon-btn-bm" href="<?= lx_url('bookmarks') ?>" aria-label="Bookmarks" title="Bookmarks">
                    <?= lx_icon('bookmark') ?>
                    <span class="bm-count" id="bm-count" hidden>0</span>
                </a>
                <button type="button" class="icon-btn" id="theme-toggle" aria-label="Toggle color theme" title="Toggle light / dark theme">
                    <?= lx_icon('sun', 'icon icon-sun') ?>
                    <?= lx_icon('moon', 'icon icon-moon') ?>
                </button>
            </div>
        </header>
        <main class="main" id="main">
