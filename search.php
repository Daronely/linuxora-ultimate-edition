<?php
/**
 * LINUXORA — Search results page (server-side, works without JavaScript).
 */
require __DIR__ . '/includes/bootstrap.php';

$q    = trim($_GET['q'] ?? '');
$res  = $q !== '' ? lx_search($q) : null;
$PAGE = [
    'title'   => ($q !== '' ? 'Search: ' . $q . ' — ' : 'Search — ') . 'LINUXORA',
    'desc'    => 'Search ' . lx_stats()['commands'] . ' documented Linux commands, 20 categories and concept guides.',
    'active'  => 'search',
    'context' => 'linuxora — search',
    'body_class' => 'page-search',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page">
    <div class="page-content">
        <h1>Search the encyclopedia</h1>
        <form class="search-form" action="<?= lx_url('search') ?>" method="get" role="search">
            <input type="search" class="search-form-input" name="q" value="<?= lx_e($q) ?>"
                   placeholder="Try “copy files”, “permissions”, “firewall”, “journalctl”…" autofocus aria-label="Search query">
            <button type="submit" class="btn btn-primary"><?= lx_icon('search', 'icon icon-sm') ?> Search</button>
        </form>

        <?php if ($res === null): ?>
            <div class="callout callout-note" style="margin-top:26px">
                <?= lx_icon('bulb', 'icon') ?>
                <div class="callout-body">
                    Search matches command <strong>names</strong>, taglines, <strong>tags</strong>, descriptions and category names.
                    On JavaScript-enabled browsers you can also press <kbd class="kbd">Ctrl</kbd>+<kbd class="kbd">K</kbd>
                    anywhere for instant as-you-type search.
                </div>
            </div>
            <div class="search-tips">
                <div class="search-tip"><?= lx_icon('terminal', 'icon icon-sm') ?> <strong>By task:</strong> try <code>copy files</code>, <code>kill process</code>, <code>disk space</code>, <code>open port</code>.</div>
                <div class="search-tip"><?= lx_icon('lock', 'icon icon-sm') ?> <strong>By topic:</strong> try <code>permissions</code>, <code>firewall</code>, <code>compression</code>, <code>systemd</code>.</div>
                <div class="search-tip"><?= lx_icon('zap', 'icon icon-sm') ?> <strong>Advanced:</strong> try <code>ssh</code>, <code>tar</code>, <code>ip</code> — or combine: <code>grep lines</code>.</div>
                <div class="search-tip"><?= lx_icon('book-open', 'icon icon-sm') ?> <strong>Concepts too:</strong> <code>signals</code>, <code>namespaces</code>, <code>cron syntax</code> open full guides.</div>
            </div>
        <?php else: ?>
            <p class="search-meta"><?= (int) $res['total'] ?> result<?= $res['total'] === 1 ? '' : 's' ?> for “<?= lx_e($q) ?>”</p>

            <?php if ($res['total'] === 0): ?>
                <div class="empty-state">
                    <?= lx_icon('search', 'icon', 26) ?>
                    <h3>No matches</h3>
                    <p>Nothing matched every word of “<?= lx_e($q) ?>”. Try fewer or more general words —
                       e.g. <code>copy</code> instead of <code>copy directory recursively</code>.</p>
                </div>
            <?php endif; ?>

            <?php if ($res['commands']): ?>
            <section class="search-group">
                <h2>Commands</h2>
                <?php foreach ($res['commands'] as $hit):
                    $c = $hit['cmd'];
                    $cat = lx_category($c['cat']); ?>
                    <a class="search-hit" href="<?= lx_cmd_url($c['name']) ?>">
                        <span class="pal-icon"><?= lx_icon('terminal', 'icon icon-sm') ?></span>
                        <span class="search-hit-main">
                            <span class="search-hit-name"><?= lx_highlight($c['name'], $q) ?></span>
                            <span class="search-hit-tag"><?= lx_highlight($c['tagline'], $q) ?></span>
                            <span class="search-snippet"><?= lx_highlight(lx_truncate(strip_tags(implode(' ', array_slice($c['overview'], 0, 1))), 140), $q) ?></span>
                        </span>
                        <?= lx_diff_badge($c['level']) ?>
                    </a>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>

            <?php if ($res['categories']): ?>
            <section class="search-group">
                <h2>Categories</h2>
                <?php foreach ($res['categories'] as $hit):
                    $c = $hit['cat']; ?>
                    <a class="search-hit" href="<?= lx_cat_url($c['id']) ?>">
                        <span class="pal-icon"><?= lx_icon($c['icon'], 'icon icon-sm') ?></span>
                        <span class="search-hit-main">
                            <span class="search-hit-name"><?= lx_highlight($c['name'], $q) ?></span>
                            <span class="search-hit-tag"><?= lx_highlight($c['tagline'], $q) ?></span>
                        </span>
                        <span class="chip"><?= count(lx_category_command_ids($c['id'])) ?> cmds</span>
                    </a>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>

            <?php if ($res['articles']): ?>
            <section class="search-group">
                <h2>Concept guides</h2>
                <?php foreach ($res['articles'] as $hit):
                    $a = $hit['art']; ?>
                    <a class="search-hit" href="<?= lx_guide_url($hit['slug']) ?>">
                        <span class="pal-icon"><?= lx_icon('book-open', 'icon icon-sm') ?></span>
                        <span class="search-hit-main">
                            <span class="search-hit-name"><?= lx_highlight($a['title'], $q) ?></span>
                            <span class="search-hit-tag"><?= lx_highlight($a['tagline'], $q) ?></span>
                        </span>
                        <?= lx_diff_badge($a['level']) ?>
                    </a>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
