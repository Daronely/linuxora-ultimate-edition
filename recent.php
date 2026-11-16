<?php
/**
 * LINUXORA — Recently added commands.
 */
require __DIR__ . '/includes/bootstrap.php';

$recent = lx_recent_commands(30);
$PAGE = [
    'title'   => 'Recently Added — new Linux command docs | LINUXORA',
    'desc'    => 'The newest command reference pages added to the LINUXORA encyclopedia.',
    'canonical' => 'recent',
    'active'  => 'recent',
    'context' => 'linuxora — recent',
    'body_class' => 'page-recent',
];
include __DIR__ . '/includes/header.php';
?>
<div class="page">
    <div class="page-content">
        <div class="page-hero">
            <span class="page-hero-icon"><?= lx_icon('clock', 'icon', 26) ?></span>
            <div>
                <div class="page-hero-kicker">Library</div>
                <h1>Recently Added</h1>
                <p class="page-hero-desc">Fresh from the keyboard: the latest command documentation
                    added to the encyclopedia — including advanced topics and lesser-known utilities.</p>
                <div class="page-hero-meta">
                    <span class="chip"><?= count($recent) ?> newest pages</span>
                </div>
            </div>
        </div>
        <?= lx_command_grid(array_keys($recent)) ?>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
