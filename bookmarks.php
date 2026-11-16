<?php
/**
 * LINUXORA — Bookmarks page.
 * Cards for every command are rendered server-side; the browser's
 * localStorage decides which ones are shown (see assets/js/bookmarks.js).
 */
require __DIR__ . '/includes/bootstrap.php';

$PAGE = [
    'title'   => 'Your Bookmarks — saved Linux commands | LINUXORA',
    'desc'    => 'Your personal Linux command reference list, stored privately in your browser.',
    'canonical' => 'bookmarks',
    'active'  => 'bookmarks',
    'context' => 'linuxora — bookmarks',
    'body_class' => 'page-bookmarks',
];
include __DIR__ . '/includes/header.php';

/* Every command rendered once; JS reveals the bookmarked ones. */
$names = [];
foreach (lx_categories() as $cat) {
    foreach (lx_category_command_ids($cat['id']) as $id) {
        if (lx_command($id)) { $names[$id] = true; }
    }
}
?>
<div class="page">
    <div class="page-content" id="bm-app">
        <div class="page-hero">
            <span class="page-hero-icon"><?= lx_icon('bookmark', 'icon', 26) ?></span>
            <div>
                <div class="page-hero-kicker">Library</div>
                <h1>Your Bookmarks</h1>
                <p class="page-hero-desc">Your personal command shelf. Bookmarks are stored
                    <strong>only in this browser</strong> (localStorage) — no account, no server, no tracking.
                    Use the star button on any command card or documentation page to add to this list.</p>
                <div class="page-hero-meta">
                    <span class="chip"><?= lx_icon('lock', 'icon icon-xs') ?> Private &amp; local</span>
                </div>
            </div>
        </div>

        <div class="bm-toolbar">
            <button type="button" class="btn btn-ghost" id="bm-clear"><?= lx_icon('trash', 'icon icon-sm') ?> Clear all bookmarks</button>
            <span class="filter-count">0 bookmarked</span>
        </div>

        <div class="card-grid" id="bm-grid">
            <?php foreach (array_keys($names) as $n) { echo lx_command_card(lx_command($n)); } ?>
        </div>

        <div class="empty-state" id="bm-empty" hidden>
            <?= lx_icon('bookmark', 'icon', 26) ?>
            <h3>No bookmarks yet</h3>
            <p>Star any command — on its page or on a card — and it will appear here for quick access.
               Try bookmarking <a href="<?= lx_cmd_url('grep') ?>">grep</a> or <a href="<?= lx_cmd_url('systemctl') ?>">systemctl</a>.</p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
