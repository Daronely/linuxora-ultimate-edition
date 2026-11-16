<?php
/**
 * LINUXORA — Category page.  /category/file-directory-management  (or ?cat=slug)
 */
require __DIR__ . '/includes/bootstrap.php';

$slug = trim($_GET['cat'] ?? '');
$cat  = lx_category_by_slug($slug);

if (!$cat) {
    http_response_code(404);
    $PAGE = ['title' => 'Category not found — LINUXORA', 'active' => '', 'context' => '404'];
    include __DIR__ . '/includes/header.php';
    ?>
    <div class="page">
        <div class="page-content">
            <div class="nf-wrap">
                <h1 class="nf-title">Category <span class="grad">not found</span></h1>
                <p class="nf-sub">That category does not exist. Browse the full catalog instead.</p>
                <div class="nf-links">
                    <a class="btn btn-primary" href="<?= lx_url('home#categories') ?>"><?= lx_icon('layers', 'icon icon-sm') ?> All categories</a>
                    <a class="btn btn-ghost" href="<?= lx_url('search') ?>"><?= lx_icon('search', 'icon icon-sm') ?> Search commands</a>
                </div>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$cmdCount = 0;
foreach ($cat['groups'] as $g) {
    foreach ($g['commands'] as $cid) {
        if (lx_command($cid)) { $cmdCount++; }
    }
}

$PAGE = [
    'title'      => $cat['num'] . '. ' . $cat['name'] . ' — Linux Commands | LINUXORA',
    'desc'       => lx_truncate(strip_tags($cat['description']), 165),
    'canonical'  => 'category/' . $cat['slug'],
    'active'     => 'category',
    'active_cat' => $cat['id'],
    'context'    => 'linuxora — ' . $cat['name'],
    'body_class' => 'page-category',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page has-toc">
    <div class="page-content">

        <div class="page-hero">
            <span class="page-hero-icon"><?= lx_icon($cat['icon'], 'icon', 26) ?></span>
            <div>
                <div class="page-hero-kicker">Category <?= lx_e($cat['num']) ?></div>
                <h1><?= lx_e($cat['name']) ?></h1>
                <p class="page-hero-desc"><?= $cat['description'] ?></p>
                <div class="page-hero-meta">
                    <span class="chip"><?= (int) $cmdCount ?> commands</span>
                    <span class="chip"><?= count($cat['groups']) ?> topics</span>
                    <?php $artCount = 0; foreach ($cat['groups'] as $g) { $artCount += count($g['articles'] ?? []); } ?>
                    <?php if ($artCount): ?><span class="chip"><?= (int) $artCount ?> concept guide<?= $artCount > 1 ? 's' : '' ?></span><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <?= lx_icon('filter', 'icon icon-sm') ?>
            <input type="search" class="filter-input" data-filter="cat-groups" placeholder="Filter commands in this category…" aria-label="Filter commands">
            <span class="filter-count" data-default="1"><?= (int) $cmdCount ?> commands</span>
        </div>

        <div id="cat-groups">
            <?php foreach ($cat['groups'] as $g):
                $cards = [];
                foreach ($g['commands'] as $cid) {
                    if (lx_command($cid)) { $cards[] = $cid; }
                }
                if (!$cards && empty($g['articles'])) { continue; }
            ?>
            <section class="cat-group doc-section" id="<?= lx_e($g['slug']) ?>">
                <div class="cat-group-head">
                    <h2><?= lx_e($g['name']) ?></h2>
                    <?php if ($cards): ?><span class="cat-group-count"><?= count($cards) ?></span><?php endif; ?>
                </div>
                <?php if (!empty($g['blurb'])): ?><p class="cat-group-blurb"><?= lx_e($g['blurb']) ?></p><?php endif; ?>
                <?php if ($cards): ?>
                    <?= lx_command_grid($cards) ?>
                <?php endif; ?>
                <?php if (!empty($g['articles'])): ?>
                    <div class="related-grid" style="margin-top:12px">
                        <?php foreach ($g['articles'] as $slug2):
                            $art = lx_article($slug2);
                            if (!$art) { continue; } ?>
                        <a class="related-card" href="<?= lx_guide_url($slug2) ?>">
                            <span class="cmd-name"><?= lx_e($art['title']) ?></span>
                            <span class="related-tagline"><?= lx_e($art['tagline']) ?></span>
                            <span class="related-cat"><?= lx_icon('book-open', 'icon icon-xs') ?> Concept guide</span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
            <?php endforeach; ?>
        </div>
    </div>
    <aside class="toc" aria-label="Table of contents"><div class="toc-title">On this page</div></aside>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
