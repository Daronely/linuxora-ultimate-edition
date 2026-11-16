<?php
/**
 * LINUXORA — Helper & rendering library
 * ------------------------------------------------------------------
 * Escaping, URL generation, shared components (terminals, cards,
 * tables, badges, breadcrumbs), server-side search and the document
 * renderers for command and article pages.
 */

/* ======================================================================
 * Boot & URLs
 * ==================================================================== */

function lx_session_boot(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
}

/** Base URL of the install (works at domain root or in a sub-folder). */
function lx_base(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $sn = $_SERVER['SCRIPT_NAME'] ?? '/';
    $dir = rtrim(str_replace('\\', '/', dirname($sn)), '/');
    $base = $dir === '.' ? '' : $dir;
    return $base;
}

/**
 * Build a site URL. Pretty form:  lx_url('command/cp')  →  /command/cp
 * Falls back to query strings when LX_PRETTY_URLS is false.
 */
function lx_url(string $path): string
{
    $anchor = '';
    $hash = strpos($path, '#');
    if ($hash !== false) {
        $anchor = substr($path, $hash);
        $path   = substr($path, 0, $hash);
    }
    if ($path === '' || $path === 'home') {
        return lx_base() . '/' . $anchor;
    }
    /* Encode each path segment so names like g++ survive routing. */
    $path = implode('/', array_map('rawurlencode', explode('/', $path)));
    if (LX_PRETTY_URLS) {
        return lx_base() . '/' . ltrim($path, '/') . $anchor;
    }
    if (preg_match('#^command/([^/]+)$#', $path, $m)) {
        return lx_base() . '/command.php?c=' . rawurlencode(rawurldecode($m[1])) . $anchor;
    }
    if (preg_match('#^category/([^/]+)$#', $path, $m)) {
        return lx_base() . '/category.php?cat=' . rawurlencode(rawurldecode($m[1])) . $anchor;
    }
    if (preg_match('#^guide/([^/]+)$#', $path, $m)) {
        return lx_base() . '/article.php?a=' . rawurlencode(rawurldecode($m[1])) . $anchor;
    }
    $known = ['getting-started', 'roadmap', 'popular', 'recent', 'bookmarks', 'about', 'search'];
    if (in_array($path, $known, true)) {
        return lx_base() . '/' . $path . '.php' . $anchor;
    }
    return lx_base() . '/' . ltrim($path, '/') . $anchor;
}

function lx_cmd_url(string $name): string
{
    return lx_url('command/' . $name);
}

function lx_cat_url(string $catIdOrSlug): string
{
    $cat = lx_category($catIdOrSlug) ?? lx_category_by_slug($catIdOrSlug);
    return lx_url('category/' . ($cat['slug'] ?? $catIdOrSlug));
}

function lx_guide_url(string $slug): string
{
    return lx_url('guide/' . $slug);
}

function lx_asset(string $rel): string
{
    return lx_base() . '/' . ltrim($rel, '/') . '?v=' . LX_ASSET_VER;
}

/* ======================================================================
 * Escaping & small formatters
 * ==================================================================== */

function lx_e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function lx_diff_label(string $level): string
{
    return ['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'][$level] ?? ucfirst($level);
}

function lx_diff_badge(string $level): string
{
    return '<span class="diff diff-' . lx_e($level) . '" title="Difficulty: ' . lx_diff_label($level) . '">'
        . '<span class="diff-dot"></span>' . lx_diff_label($level) . '</span>';
}

function lx_date_fmt(string $iso): string
{
    $ts = strtotime($iso);
    return $ts ? date('M j, Y', $ts) : $iso;
}

function lx_truncate(string $s, int $len = 160): string
{
    /* Works with or without the mbstring extension. */
    if (preg_match('/^.{0,' . $len . '}/us', $s, $m)) {
        $cut = $m[0];
    } else {
        $cut = $s;
    }
    if (strlen($cut) >= strlen($s)) {
        return $s;
    }
    return rtrim($cut) . '…';
}

/* ======================================================================
 * Shared components
 * ==================================================================== */

/**
 * Terminal window. Lines beginning with "$ " are prompt (command) lines.
 */
function lx_terminal(string $title, array $lines, ?string $copy = null): string
{
    $body = '';
    foreach ($lines as $line) {
        if ($line === '') {
            $body .= '<span class="t-line t-empty"></span>';
            continue;
        }
        if ($line[0] === '$' && (strlen($line) === 1 || $line[1] === ' ')) {
            $cmdpart = ltrim(substr($line, 1));
            $body .= '<span class="t-line"><span class="t-prompt">$</span> <span class="t-cmd">'
                . lx_e($cmdpart) . '</span></span>';
        } elseif ($line[0] === '#') {
            $body .= '<span class="t-line t-comment">' . lx_e($line) . '</span>';
        } else {
            $body .= '<span class="t-line t-out">' . lx_e($line) . '</span>';
        }
    }
    $copyBtn = $copy !== null
        ? '<button type="button" class="copy-btn" data-copy="' . lx_e($copy) . '" aria-label="Copy command" title="Copy command">' . lx_icon('copy', 'icon icon-sm') . lx_icon('check', 'icon icon-sm icon-check') . '</button>'
        : '';
    return '<div class="terminal">'
        . '<div class="terminal-head"><span class="t-dot t-red"></span><span class="t-dot t-amber"></span><span class="t-dot t-green"></span>'
        . '<span class="terminal-title">' . lx_e($title) . '</span>' . $copyBtn . '</div>'
        . '<pre class="terminal-body"><code>' . $body . '</code></pre></div>';
}

/** Single-line syntax block. */
function lx_cmdline(string $syntax, string $title = 'Syntax'): string
{
    return lx_terminal($title, ['$ ' . $syntax], $syntax);
}

/** Difficulty + count pill used in cards and lists. */
function lx_tag_list(array $tags): string
{
    $out = '';
    foreach ($tags as $t) {
        $out .= '<a class="tag" href="' . lx_url('search') . '?q=' . rawurlencode($t) . '">#' . lx_e($t) . '</a>';
    }
    return $out;
}

/** Breadcrumbs: [ [label, url|null], ... ] */
function lx_breadcrumbs(array $items): string
{
    $out = '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>';
    $last = count($items) - 1;
    foreach ($items as $i => $item) {
        [$label, $url] = [$item[0], $item[1] ?? null];
        if ($i === $last || $url === null) {
            $out .= '<li aria-current="page">' . lx_e($label) . '</li>';
        } else {
            $out .= '<li><a href="' . lx_e($url) . '">' . lx_e($label) . '</a></li>';
        }
    }
    return $out . '</ol></nav>';
}

/** Command card (grid item). $cmd is a full command entry. */
function lx_command_card(array $cmd): string
{
    $cat  = lx_category($cmd['cat']);
    $name = $cmd['name'];
    $data = strtolower($name . ' ' . ($cmd['tagline'] ?? '') . ' ' . implode(' ', $cmd['tags'] ?? []));
    $pop  = !empty($cmd['popular']) ? '<span class="pop-flag" title="Popular command">' . lx_icon('flame', 'icon icon-xs') . '</span>' : '';
    return '<article class="cmd-card" data-name="' . lx_e($data) . '">'
        . '<a class="cmd-card-link" href="' . lx_cmd_url($name) . '">'
        . '<div class="cmd-card-top"><span class="cmd-name">' . lx_e($name) . '</span>' . $pop . '</div>'
        . '<p class="cmd-tagline">' . lx_e($cmd['tagline']) . '</p>'
        . '<div class="cmd-card-bottom">'
        . '<span class="chip chip-cat">' . lx_icon($cat['icon'] ?? 'terminal', 'icon icon-xs') . lx_e($cat['name'] ?? '') . '</span>'
        . lx_diff_badge($cmd['level'])
        . '</div></a>'
        . '<button type="button" class="bm-btn" data-bookmark="' . lx_e($name) . '" aria-pressed="false" aria-label="Bookmark ' . lx_e($name) . '" title="Bookmark">'
        . lx_icon('bookmark', 'icon icon-sm') . '</button></article>';
}

/** Grid of command cards from ids (loads only needed files). */
function lx_command_grid(array $names, string $class = 'card-grid'): string
{
    $out = '<div class="' . lx_e($class) . '">';
    foreach ($names as $n) {
        $c = lx_command($n);
        if ($c) {
            $out .= lx_command_card($c);
        }
    }
    return $out . '</div>';
}

/** Category card. */
function lx_category_card(array $cat): string
{
    $count = count(lx_category_command_ids($cat['id']));
    return '<a class="cat-card" href="' . lx_cat_url($cat['id']) . '">'
        . '<span class="cat-card-icon cat-' . lx_e($cat['id']) . '">' . lx_icon($cat['icon'], 'icon', 20) . '</span>'
        . '<span class="cat-card-body">'
        . '<span class="cat-card-num">' . lx_e($cat['num']) . '</span>'
        . '<span class="cat-card-name">' . lx_e($cat['name']) . '</span>'
        . '<span class="cat-card-tag">' . lx_e($cat['tagline']) . '</span>'
        . '<span class="cat-card-count">' . $count . ' commands</span>'
        . '</span></a>';
}

/** Tip / note / danger callout. */
function lx_callout(string $type, string $html): string
{
    $icons = ['tip' => 'bulb', 'note' => 'info', 'warn' => 'alert', 'danger' => 'alert'];
    $icon  = $icons[$type] ?? 'info';
    return '<div class="callout callout-' . lx_e($type) . '">' . lx_icon($icon, 'icon') . '<div class="callout-body">' . $html . '</div></div>';
}

/* ======================================================================
 * Document renderers
 * ==================================================================== */

function lx_param_table(array $params): string
{
    $hasExample = false;
    foreach ($params as $p) {
        if (!empty($p['e'])) { $hasExample = true; break; }
    }
    $out = '<div class="table-wrap"><table class="param-table"><thead><tr>'
        . '<th class="col-flag">Flag</th><th>Description</th>'
        . ($hasExample ? '<th class="col-ex">Example</th>' : '')
        . '</tr></thead><tbody>';
    foreach ($params as $p) {
        $out .= '<tr><td class="col-flag"><code>' . lx_e($p['f']) . '</code></td>'
            . '<td>' . $p['d'] . '</td>'
            . ($hasExample ? '<td class="col-ex">' . (!empty($p['e']) ? '<code>' . lx_e($p['e']) . '</code>' : '') . '</td>' : '')
            . '</tr>';
    }
    return $out . '</tbody></table></div>';
}

function lx_example_block(array $ex, int $i): string
{
    $out = '<div class="example" id="example-' . $i . '">';
    $out .= '<h3 class="example-title"><span class="example-num">' . sprintf('%02d', $i) . '</span>' . lx_e($ex['t']) . '</h3>';
    $out .= lx_terminal('Terminal — example ' . $i, $ex['o'], $ex['c']);
    $out .= '<p class="example-desc">' . $ex['x'] . '</p>';
    return $out . '</div>';
}

function lx_mistakes_block(array $mistakes): string
{
    $out = '<div class="mistake-grid">';
    foreach ($mistakes as $m) {
        $out .= '<div class="mistake-card">'
            . '<div class="mistake-head">' . lx_icon('close', 'icon icon-sm') . '<h3>' . lx_e($m['m']) . '</h3></div>'
            . '<p>' . $m['d'] . '</p>'
            . '<div class="mistake-fix">' . lx_icon('check', 'icon icon-sm') . '<span>' . $m['f'] . '</span></div>'
            . '</div>';
    }
    return $out . '</div>';
}

function lx_warnings_block(array $warnings): string
{
    $out = '<div class="warning-list">';
    foreach ($warnings as $w) {
        $out .= '<div class="warning-item">' . lx_icon('alert', 'icon icon-sm') . '<p>' . $w . '</p></div>';
    }
    return $out . '</div>';
}

function lx_compat_block(array $compat): string
{
    $distros = [
        'ubuntu'   => 'Ubuntu',   'debian' => 'Debian', 'fedora' => 'Fedora',
        'rhel'     => 'RHEL',     'arch'   => 'Arch',   'opensuse' => 'openSUSE',
    ];
    $scope   = $compat['scope'] ?? 'all';
    $allowed = $compat['distros'] ?? array_keys($distros);
    $out = '<div class="compat-block"><div class="compat-badges">';
    foreach ($distros as $key => $label) {
        $ok = ($scope === 'all' || $scope === 'install') || in_array($key, $allowed, true);
        $hint = $ok ? 'Available' : 'Not available by default';
        if ($ok && $scope === 'install') { $hint = 'Available — may need to be installed'; }
        $out .= '<span class="compat-badge' . ($ok ? ' is-ok' : ' is-no') . '" title="' . $hint . '">'
            . '<span class="compat-dot"></span>' . $label . '</span>';
    }
    $out .= '</div>';
    if (!empty($compat['note'])) {
        $out .= '<p class="compat-note">' . $compat['note'] . '</p>';
    }
    return $out . '</div>';
}

function lx_refs_block(array $refs): string
{
    $out = '<ul class="ref-list">';
    foreach ($refs as $r) {
        $out .= '<li><a href="' . lx_e($r['u']) . '" target="_blank" rel="noopener noreferrer">'
            . lx_icon('book', 'icon icon-sm') . '<span>' . lx_e($r['t']) . '</span>'
            . lx_icon('external', 'icon icon-xs icon-ext') . '</a></li>';
    }
    return $out . '</ul>';
}

function lx_related_block(array $related): string
{
    if (!$related) {
        return '';
    }
    $out = '<div class="related-grid">';
    foreach ($related as $r) {
        $c = lx_command($r);
        if ($c) {
            $cat = lx_category($c['cat']);
            $out .= '<a class="related-card" href="' . lx_cmd_url($c['name']) . '">'
                . '<span class="cmd-name">' . lx_e($c['name']) . '</span>'
                . '<span class="related-tagline">' . lx_e($c['tagline']) . '</span>'
                . '<span class="related-cat">' . lx_e($cat['name'] ?? '') . '</span>'
                . '</a>';
            continue;
        }
        /* Related item may be a concept guide rather than a command. */
        $a = lx_article($r);
        if ($a) {
            $out .= '<a class="related-card" href="' . lx_guide_url($r) . '">'
                . '<span class="cmd-name">' . lx_e($a['title']) . '</span>'
                . '<span class="related-tagline">' . lx_e($a['tagline']) . '</span>'
                . '<span class="related-cat">Concept guide</span>'
                . '</a>';
            continue;
        }
        /* Referenced tool without its own page yet — show it, muted. */
        $out .= '<span class="related-card related-muted">'
            . '<span class="cmd-name">' . lx_e($r) . '</span>'
            . '<span class="related-cat">not yet documented</span>'
            . '</span>';
    }
    return $out . '</div>';
}

/** Previous / next navigation inside a category. */
function lx_prevnext(?array $prev, ?array $next, string $backUrl, string $backLabel): string
{
    $out = '<nav class="prevnext" aria-label="Page navigation">';
    $out .= $prev
        ? '<a class="pn-link pn-prev" href="' . lx_cmd_url($prev['name']) . '"><span class="pn-dir">' . lx_icon('arrow-left', 'icon icon-sm') . ' Previous</span><span class="pn-name">' . lx_e($prev['name']) . '</span></a>'
        : '<span class="pn-link pn-disabled"><span class="pn-dir">' . lx_icon('arrow-left', 'icon icon-sm') . ' Previous</span><span class="pn-name">—</span></span>';
    $out .= '<a class="pn-back" href="' . lx_e($backUrl) . '"><span class="pn-dir">' . lx_icon('layers', 'icon icon-sm') . '</span><span class="pn-name">' . lx_e($backLabel) . '</span></a>';
    $out .= $next
        ? '<a class="pn-link pn-next" href="' . lx_cmd_url($next['name']) . '"><span class="pn-dir">Next ' . lx_icon('arrow-right', 'icon icon-sm') . '</span><span class="pn-name">' . lx_e($next['name']) . '</span></a>'
        : '<span class="pn-link pn-disabled"><span class="pn-dir">Next ' . lx_icon('arrow-right', 'icon icon-sm') . '</span><span class="pn-name">—</span></span>';
    return $out . '</nav>';
}

/**
 * Render the full documentation page body for a command.
 */
function lx_render_command_doc(array $cmd): void
{
    $name  = $cmd['name'];
    $cat   = lx_category($cmd['cat']);
    $group = null;
    foreach ($cat['groups'] ?? [] as $g) {
        if ($g['slug'] === ($cmd['sub'] ?? '')) { $group = $g; break; }
    }

    /* --- prev / next within the category --- */
    $ids   = array_values(lx_category_command_ids($cmd['cat']));
    $ids   = array_values(array_filter($ids, static fn($id) => lx_command($id) !== null));
    $idx   = array_search($name, $ids, true);
    $prev  = $idx > 0 ? lx_command($ids[$idx - 1]) : null;
    $next  = $idx !== false && $idx < count($ids) - 1 ? lx_command($ids[$idx + 1]) : null;
    ?>
    <div class="doc-header">
        <?= lx_breadcrumbs([
            ['Home', lx_url('home')],
            ['Command Categories', lx_url('home#categories')],
            [$cat['name'], lx_cat_url($cat['id'])],
            [$name, null],
        ]) ?>
        <div class="doc-title-row">
            <h1 class="doc-title"><span class="doc-cmd"><?= lx_e($name) ?></span></h1>
            <div class="doc-actions">
                <button type="button" class="btn btn-ghost bm-btn bm-lg" data-bookmark="<?= lx_e($name) ?>" aria-pressed="false">
                    <?= lx_icon('bookmark', 'icon icon-sm') ?><span class="bm-label">Bookmark</span>
                </button>
                <button type="button" class="btn btn-ghost" data-share="<?= lx_e(lx_cmd_url($name)) ?>">
                    <?= lx_icon('link', 'icon icon-sm') ?><span>Share</span>
                </button>
            </div>
        </div>
        <p class="doc-tagline"><?= lx_e($cmd['tagline']) ?></p>
        <div class="doc-meta">
            <?= lx_diff_badge($cmd['level']) ?>
            <span class="meta-item"><?= lx_icon($cat['icon'], 'icon icon-xs') ?><a href="<?= lx_cat_url($cat['id']) ?>"><?= lx_e($cat['name']) ?></a></span>
            <?php if ($group): ?><span class="meta-item"><?= lx_e($group['name']) ?></span><?php endif; ?>
            <span class="meta-item"><?= lx_icon('clock', 'icon icon-xs') ?>Added <?= lx_date_fmt($cmd['added']) ?></span>
            <?php if (!empty($cmd['popular'])): ?><span class="meta-item meta-pop"><?= lx_icon('flame', 'icon icon-xs') ?>Popular</span><?php endif; ?>
        </div>
        <?php if (!empty($cmd['tags'])): ?>
        <div class="doc-tags"><?= lx_tag_list($cmd['tags']) ?></div>
        <?php endif; ?>
    </div>

    <section id="overview" class="doc-section">
        <h2>Overview</h2>
        <?php foreach ($cmd['overview'] as $p) { echo $p; } ?>
    </section>

    <section id="use-cases" class="doc-section">
        <h2>Purpose &amp; Use Cases</h2>
        <div class="usecase-grid">
            <?php foreach ($cmd['usage'] as $u): ?>
            <div class="usecase"><?= lx_icon('check', 'icon icon-sm') ?><span><?= $u ?></span></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="syntax" class="doc-section">
        <h2>Syntax</h2>
        <?= lx_cmdline($cmd['syntax']) ?>
        <p class="syntax-note">Items in <code>[SQUARE BRACKETS]</code> are optional. Arguments in <code>CAPITALS</code> are placeholders you replace with your own values.</p>
    </section>

    <section id="parameters" class="doc-section">
        <h2>Parameters &amp; Flags</h2>
        <?= lx_param_table($cmd['params']) ?>
    </section>

    <section id="examples" class="doc-section">
        <h2>Practical Examples</h2>
        <?php foreach ($cmd['examples'] as $i => $ex) { echo lx_example_block($ex, $i + 1); } ?>
    </section>

    <section id="mistakes" class="doc-section">
        <h2>Common Mistakes</h2>
        <?= lx_mistakes_block($cmd['mistakes']) ?>
    </section>

    <section id="warnings" class="doc-section">
        <h2>Warnings &amp; Cautions</h2>
        <?= lx_warnings_block($cmd['warnings']) ?>
    </section>

    <section id="compatibility" class="doc-section">
        <h2>Distribution Compatibility</h2>
        <?= lx_compat_block($cmd['compat']) ?>
    </section>

    <?php if (!empty($cmd['related'])): ?>
    <section id="related" class="doc-section">
        <h2>Related Commands</h2>
        <?= lx_related_block($cmd['related']) ?>
    </section>
    <?php endif; ?>

    <section id="references" class="doc-section">
        <h2>Official Documentation</h2>
        <?= lx_refs_block($cmd['refs']) ?>
    </section>

    <?= lx_prevnext($prev, $next, lx_cat_url($cat['id']), 'Back to ' . $cat['name']) ?>
    <?php
}

/**
 * Render the full documentation page body for a concept article.
 */
function lx_render_article_doc(array $art): void
{
    $cat = lx_category($art['cat']);
    ?>
    <div class="doc-header">
        <?= lx_breadcrumbs([
            ['Home', lx_url('home')],
            ['Command Categories', lx_url('home#categories')],
            [$cat['name'], lx_cat_url($cat['id'])],
            [$art['title'], null],
        ]) ?>
        <h1 class="doc-title"><?= lx_e($art['title']) ?></h1>
        <p class="doc-tagline"><?= lx_e($art['tagline']) ?></p>
        <div class="doc-meta">
            <?= lx_diff_badge($art['level']) ?>
            <span class="meta-item"><?= lx_icon($cat['icon'], 'icon icon-xs') ?><a href="<?= lx_cat_url($cat['id']) ?>"><?= lx_e($cat['name']) ?></a></span>
            <span class="meta-item"><?= lx_icon('book-open', 'icon icon-xs') ?>Concept guide</span>
        </div>
        <?php if (!empty($art['tags'])): ?>
        <div class="doc-tags"><?= lx_tag_list($art['tags']) ?></div>
        <?php endif; ?>
    </div>

    <?php foreach ($art['sections'] as $sec): ?>
    <section id="<?= lx_e($sec['id']) ?>" class="doc-section">
        <h2><?= lx_e($sec['h']) ?></h2>
        <?php foreach ($sec['body'] as $p) { echo $p; } ?>
        <?php if (!empty($sec['ex'])): ?>
            <?php foreach ($sec['ex'] as $i => $ex) { echo lx_example_block($ex, $i + 1); } ?>
        <?php endif; ?>
    </section>
    <?php endforeach; ?>

    <?php if (!empty($art['related'])): ?>
    <section id="related" class="doc-section">
        <h2>Related Commands</h2>
        <?= lx_related_block($art['related']) ?>
    </section>
    <?php endif; ?>

    <section id="references" class="doc-section">
        <h2>Further Reading</h2>
        <?= lx_refs_block($art['refs']) ?>
    </section>
    <?php
}

/* ======================================================================
 * Server-side search
 * ==================================================================== */

function lx_tokenize_query(string $q): array
{
    $q = strtolower(trim($q));
    if ($q === '') {
        return [];
    }
    return preg_split('/\s+/', $q) ?: [];
}

/**
 * Score a haystack set of fields against query tokens.
 * Every token must match at least one field (AND semantics).
 */
function lx_score_fields(array $fields, array $tokens): int
{
    $total = 0;
    foreach ($tokens as $tok) {
        $best = 0;
        foreach ($fields as $weight => $value) {
            $v = strtolower((string) $value);
            if ($v === $tok)                 { $best = max($best, (int) $weight); }
            elseif (strpos($v, $tok) === 0)  { $best = max($best, (int) ($weight * 0.7)); }
            elseif (strpos($v, $tok) !== false) { $best = max($best, (int) ($weight * 0.4)); }
        }
        if ($best === 0) {
            return 0; // token not found → excluded
        }
        $total += $best;
    }
    return $total;
}

function lx_search(string $q, int $limit = 60): array
{
    $tokens = lx_tokenize_query($q);
    $result = ['commands' => [], 'categories' => [], 'articles' => [], 'total' => 0, 'query' => $q];
    if (!$tokens) {
        return $result;
    }

    foreach (lx_all_commands() as $cmd) {
        $score = lx_score_fields([
            120 => $cmd['name'],
            30  => $cmd['tagline'],
            25  => implode(' ', $cmd['tags'] ?? []),
            12  => strip_tags(implode(' ', $cmd['overview'] ?? [])),
            8   => lx_category($cmd['cat'])['name'] ?? '',
        ], $tokens);
        if ($score > 0) {
            $result['commands'][] = ['cmd' => $cmd, 'score' => $score];
        }
    }
    usort($result['commands'], static fn($a, $b) => $b['score'] <=> $a['score'] ?: strcmp($a['cmd']['name'], $b['cmd']['name']));

    foreach (lx_categories() as $cat) {
        $score = lx_score_fields([
            100 => $cat['name'],
            30  => $cat['tagline'],
            15  => implode(' ', array_column($cat['groups'], 'name')),
        ], $tokens);
        if ($score > 0) {
            $result['categories'][] = ['cat' => $cat, 'score' => $score];
        }
    }
    usort($result['categories'], static fn($a, $b) => $b['score'] <=> $a['score']);

    foreach (lx_articles() as $slug => $art) {
        $score = lx_score_fields([
            100 => $art['title'],
            30  => $art['tagline'],
            20  => implode(' ', $art['tags'] ?? []),
            12  => strip_tags(implode(' ', array_merge(...array_column($art['sections'], 'body')))),
        ], $tokens);
        if ($score > 0) {
            $result['articles'][] = ['art' => $art, 'slug' => $slug, 'score' => $score];
        }
    }
    usort($result['articles'], static fn($a, $b) => $b['score'] <=> $a['score']);

    $result['commands']  = array_slice($result['commands'], 0, $limit);
    $result['categories']= array_slice($result['categories'], 0, 10);
    $result['articles']  = array_slice($result['articles'], 0, 10);
    $result['total']     = count($result['commands']) + count($result['categories']) + count($result['articles']);
    return $result;
}

/** Highlight query matches inside escaped text. */
function lx_highlight(string $text, string $q): string
{
    $esc = lx_e($text);
    $toks = lx_tokenize_query($q);
    if (!$toks) {
        return $esc;
    }
    foreach (array_unique($toks) as $tok) {
        $safe = preg_quote(lx_e($tok), '/');
        $esc  = preg_replace('/(' . $safe . ')/i', '<mark>$1</mark>', $esc, 1);
    }
    return $esc;
}

/* ======================================================================
 * Lightweight JSON index for the client-side search palette
 * ==================================================================== */

function lx_search_index(): array
{
    $commands = [];
    foreach (lx_all_commands() as $cmd) {
        $commands[] = [
            'n' => $cmd['name'],
            't' => $cmd['tagline'],
            'c' => $cmd['cat'],
            'cn'=> lx_category($cmd['cat'])['name'] ?? '',
            'l' => $cmd['level'],
            'g' => implode(' ', $cmd['tags'] ?? []),
            'p' => !empty($cmd['popular']) ? 1 : 0,
        ];
    }
    $categories = [];
    foreach (lx_categories() as $cat) {
        $categories[] = [
            's' => $cat['slug'],
            'id'=> $cat['id'],
            'n' => $cat['name'],
            't' => $cat['tagline'],
            'k' => count(lx_category_command_ids($cat['id'])),
        ];
    }
    $articles = [];
    foreach (lx_articles() as $slug => $art) {
        $articles[] = [
            's' => $slug,
            'n' => $art['title'],
            't' => $art['tagline'],
            'c' => $art['cat'],
            'l' => $art['level'],
        ];
    }
    return ['v' => LX_ASSET_VER, 'commands' => $commands, 'categories' => $categories, 'articles' => $articles];
}
