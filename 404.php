<?php
/**
 * LINUXORA — Standalone 404 page (also used via ErrorDocument).
 * Can be reached directly or included from routers.
 */
if (!function_exists('lx_url')) {
    require __DIR__ . '/includes/bootstrap.php';
    http_response_code(404);
}

$PAGE = [
    'title'   => '404 — Page not found | LINUXORA',
    'desc'    => 'Page not found.',
    'active'  => '',
    'context' => 'linuxora — 404',
    'body_class' => 'page-404',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page">
    <div class="page-content">
        <div class="nf-wrap">
            <h1 class="nf-title">404 — <span class="grad">command not found</span></h1>
            <p class="nf-sub">The page you requested does not exist in this encyclopedia. It may have been
            moved, renamed, or you followed a broken link.</p>
            <?= lx_terminal('user@linuxora: ~', [
                '$ open /this/page',
                'bash: /this/page: No such file or directory',
                '$ echo $?',
                '127',
                '$ # exit code 1..127 ≈ the page is missing',
            ]) ?>
            <div class="nf-links">
                <a class="btn btn-primary" href="<?= lx_url('home') ?>"><?= lx_icon('home', 'icon icon-sm') ?> Back to home</a>
                <a class="btn btn-ghost" href="<?= lx_url('search') ?>"><?= lx_icon('search', 'icon icon-sm') ?> Search commands</a>
                <a class="btn btn-ghost" href="<?= lx_url('popular') ?>"><?= lx_icon('flame', 'icon icon-sm') ?> Popular commands</a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
