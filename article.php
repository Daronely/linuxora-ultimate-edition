<?php
/**
 * LINUXORA — Concept guide / article page.  /guide/signals  (or ?a=slug)
 */
require __DIR__ . '/includes/bootstrap.php';

$slug = trim($_GET['a'] ?? '');
$art  = $slug !== '' ? lx_article($slug) : null;

if (!$art) {
    http_response_code(404);
    $PAGE = ['title' => 'Guide not found — LINUXORA', 'active' => '', 'context' => '404'];
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="page">
        <div class="page-content">
            <div class="nf-wrap">
                <h1 class="nf-title">Guide <span class="grad">not found</span></h1>
                <p class="nf-sub">That concept guide does not exist (yet). Try searching for the topic instead.</p>
                <div class="nf-links">
                    <a class="btn btn-primary" href="<?= lx_url('search') ?>"><?= lx_icon('search', 'icon icon-sm') ?> Search the encyclopedia</a>
                    <a class="btn btn-ghost" href="<?= lx_url('home#categories') ?>"><?= lx_icon('layers', 'icon icon-sm') ?> Browse categories</a>
                </div>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$cat = lx_category($art['cat']);
$PAGE = [
    'title'      => $art['title'] . ' | LINUXORA',
    'desc'       => lx_truncate($art['tagline'] . ' ' . strip_tags($art['sections'][0]['body'][0] ?? ''), 165),
    'canonical'  => 'guide/' . $slug,
    'active'     => 'category',
    'active_cat' => $art['cat'],
    'context'    => 'linuxora — ' . $art['title'],
    'body_class' => 'page-article',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page has-toc">
    <div class="page-content">
        <?php lx_render_article_doc($art); ?>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
