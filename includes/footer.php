<?php
/**
 * LINUXORA — Footer + script loading. Closes the markup opened by header.php.
 */
$lxStats = lx_stats();
?>
        </main>

        <footer class="site-footer">
            <div class="footer-grid">
                <div class="footer-col footer-brand">
                    <a class="footer-logo" href="<?= lx_url('home') ?>">
                        <?= lx_logo(30) ?>
                        <span class="sb-logo-name">LINUXORA</span>
                        <span class="footer-edition">Ultimate Edition</span>
                    </a>
                    <p><?= lx_e(LX_TAGLINE) ?>. A complete, offline-friendly reference for beginners, power users and system administrators — from your first <code>ls</code> to namespaces and cgroups.</p>
                    <p class="footer-meta">No accounts · no tracking · works on any PHP host</p>
                    <div class="footer-contact">
                        <a class="contact-chip" href="https://t.me/<?= LX_TELEGRAM ?>" target="_blank" rel="noopener">
                            <?= lx_icon('telegram', 'icon icon-sm') ?>
                            <span>@<?= LX_TELEGRAM ?></span>
                        </a>
                        <a class="contact-chip" href="tel:+98<?= substr(LX_PHONE, 1) ?>">
                            <?= lx_icon('phone', 'icon icon-sm') ?>
                            <span><?= lx_e(LX_PHONE) ?></span>
                        </a>
                    </div>
                </div>
                <nav class="footer-col" aria-label="Explore">
                    <h3>Explore</h3>
                    <ul>
                        <li><a href="<?= lx_url('getting-started') ?>">Getting Started</a></li>
                        <li><a href="<?= lx_url('roadmap') ?>">Learning Roadmap</a></li>
                        <li><a href="<?= lx_url('popular') ?>">Popular Commands</a></li>
                        <li><a href="<?= lx_url('recent') ?>">Recently Added</a></li>
                        <li><a href="<?= lx_url('bookmarks') ?>">Bookmarks</a></li>
                        <li><a href="<?= lx_url('search') ?>">Search</a></li>
                    </ul>
                </nav>
                <nav class="footer-col" aria-label="Top categories">
                    <h3>Top Categories</h3>
                    <ul>
                        <?php
                        $lxFi = 0;
                        foreach (lx_categories() as $lxFooterCat):
                            if ($lxFi++ >= 8) break; ?>
                            <li><a href="<?= lx_cat_url($lxFooterCat['id']) ?>"><?= lx_e($lxFooterCat['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <div class="footer-col">
                    <h3>Library</h3>
                    <p class="footer-stat"><strong><?= (int) $lxStats['commands'] ?></strong> documented commands</p>
                    <p class="footer-stat"><strong><?= (int) $lxStats['categories'] ?></strong> categories · <strong><?= (int) $lxStats['articles'] ?></strong> concept guides</p>
                    <p class="footer-stat"><strong><?= (int) $lxStats['examples'] ?></strong> practical examples with output</p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© <?= LX_YEAR ?> <?= LX_SITE_NAME ?> <?= lx_e(LX_EDITION) ?> · <?= lx_e(LX_LICENSE_CODE) ?></span>
                <span>Developed by <a class="footer-author" href="https://t.me/<?= LX_TELEGRAM ?>" target="_blank" rel="noopener">@<?= LX_AUTHOR ?></a> · Built with HTML · CSS · JavaScript · PHP</span>
            </div>
        </footer>
    </div><!-- /.app-main -->
</div><!-- /.app -->

<button type="button" class="scrolltop" id="scrolltop" aria-label="Scroll back to top" title="Back to top">
    <?= lx_icon('chevron-left', 'icon') ?>
</button>

<!-- Search palette overlay -->
<div class="palette" id="palette" hidden role="dialog" aria-modal="true" aria-label="Search LINUXORA">
    <div class="palette-panel">
        <div class="palette-head">
            <?= lx_icon('search', 'icon icon-sm') ?>
            <input type="text" id="palette-input" class="palette-input" placeholder="Search commands, categories, guides…" autocomplete="off" spellcheck="false" aria-label="Search query">
            <button type="button" class="icon-btn" id="palette-close" aria-label="Close search"><?= lx_icon('close', 'icon icon-sm') ?></button>
        </div>
        <div class="palette-body" id="palette-results" role="listbox" aria-label="Search results"></div>
        <div class="palette-foot">
            <span><kbd class="kbd">↑</kbd><kbd class="kbd">↓</kbd> navigate</span>
            <span><kbd class="kbd">↵</kbd> open</span>
            <span><kbd class="kbd">Esc</kbd> close</span>
            <span class="palette-foot-right">Powered by <?= LX_SITE_NAME ?></span>
        </div>
    </div>
</div>

<script>
/* Site URL context for the client-side search palette. */
window.LX = { base: <?= json_encode(lx_base()) ?>, pretty: <?= LX_PRETTY_URLS ? 'true' : 'false' ?> };
</script>
<script src="<?= lx_asset('assets/js/highlight.js') ?>" defer></script>
<script src="<?= lx_asset('assets/js/app.js') ?>" defer></script>
<script src="<?= lx_asset('assets/js/toc.js') ?>" defer></script>
<script src="<?= lx_asset('assets/js/bookmarks.js') ?>" defer></script>
<script src="<?= lx_asset('assets/js/search.js') ?>" defer></script>
</body>
</html>
