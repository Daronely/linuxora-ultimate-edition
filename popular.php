<?php
/**
 * LINUXORA — Popular commands listing.
 */
require __DIR__ . '/includes/bootstrap.php';

$popular = lx_popular_commands();
$PAGE = [
    'title'   => 'Popular Linux Commands — the daily essentials | LINUXORA',
    'desc'    => 'The Linux commands everyone uses: ls, cd, cp, grep, chmod, ssh, systemctl and more — documented in depth with examples and output.',
    'canonical' => 'popular',
    'active'  => 'popular',
    'context' => 'linuxora — popular',
    'body_class' => 'page-popular',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page">
    <div class="page-content">
        <div class="page-hero">
            <span class="page-hero-icon"><?= lx_icon('flame', 'icon', 26) ?></span>
            <div>
                <div class="page-hero-kicker">Library</div>
                <h1>Popular Commands</h1>
                <p class="page-hero-desc">The commands that appear in almost every Linux session —
                    navigation, file handling, searching, permissions, processes and remote access.
                    Master these first; they cover the majority of day-to-day work.</p>
                <div class="page-hero-meta">
                    <span class="chip"><?= count($popular) ?> commands</span>
                    <span class="chip">Curated by daily usage</span>
                </div>
            </div>
        </div>
        <?= lx_command_grid(array_keys($popular)) ?>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
