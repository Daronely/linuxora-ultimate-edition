<?php
/**
 * LINUXORA — Command documentation page.  /command/cp  (or ?c=cp)
 */
require __DIR__ . '/includes/bootstrap.php';

$name = trim($_GET['c'] ?? '');
$cmd  = $name !== '' ? lx_command($name) : null;

if (!$cmd) {
    http_response_code(404);
    $PAGE = ['title' => 'Command not found — LINUXORA', 'active' => '', 'context' => '404'];
    include __DIR__ . '/includes/header.php';
    $notFound = lx_e($name);
    ?>
    <div class="page">
        <div class="page-content">
            <div class="nf-wrap">
                <h1 class="nf-title">Command <span class="grad">not found</span></h1>
                <p class="nf-sub">LINUXORA has no documentation for <code><?= $notFound !== '' ? $notFound : 'this page' ?></code>.
                It may be misspelled, or not yet part of the encyclopedia.</p>
                <?= lx_terminal('user@linuxora: ~', [
                    '$ man ' . ($notFound !== '' ? $notFound : 'unknown'),
                    'No manual entry for ' . ($notFound !== '' ? $notFound : 'unknown'),
                    '$ # Try the search — Ctrl+K or the button in the top bar',
                ]) ?>
                <div class="nf-links">
                    <a class="btn btn-primary" href="<?= lx_url('search') ?>"><?= lx_icon('search', 'icon icon-sm') ?> Search the encyclopedia</a>
                    <a class="btn btn-ghost" href="<?= lx_url('popular') ?>"><?= lx_icon('flame', 'icon icon-sm') ?> Popular commands</a>
                    <a class="btn btn-ghost" href="<?= lx_url('home#categories') ?>"><?= lx_icon('layers', 'icon icon-sm') ?> Browse categories</a>
                </div>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$cat = lx_category($cmd['cat']);
$PAGE = [
    'title'      => $cmd['name'] . ' command in Linux — ' . $cmd['tagline'] . ' | LINUXORA',
    'desc'       => lx_truncate(strip_tags(implode(' ', $cmd['overview'])), 165),
    'canonical'  => 'command/' . $cmd['name'],
    'active'     => 'command',
    'active_cat' => $cmd['cat'],
    'context'    => 'linuxora — ' . $cmd['name'],
    'body_class' => 'page-command',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page has-toc">
    <div class="page-content">
        <?php lx_render_command_doc($cmd); ?>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
