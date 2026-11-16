<?php
/**
 * LINUXORA — Data layer
 * ------------------------------------------------------------------
 * Content lives in plain PHP arrays under /content:
 *   content/categories.php        → category + subcategory tree (light)
 *   content/articles.php          → concept guides / deep dives
 *   content/commands/<cat>.php    → full command documentation
 *
 * Command files are loaded lazily, one category at a time, so a normal
 * page view never parses the entire encyclopedia.
 */

/* ----------------------------------------------------------------------
 * Categories (always loaded — it is tiny)
 * -------------------------------------------------------------------- */
function lx_categories(): array
{
    static $cats = null;
    if ($cats === null) {
        $cats = require __DIR__ . '/../content/categories.php';
    }
    return $cats;
}

function lx_category(string $id): ?array
{
    return lx_categories()[$id] ?? null;
}

function lx_category_by_slug(string $slug): ?array
{
    foreach (lx_categories() as $cat) {
        if ($cat['slug'] === $slug) {
            return $cat;
        }
    }
    return null;
}

/** Flat ordered list of command ids that belong to a category (incl. cross-listed). */
function lx_category_command_ids(string $catId): array
{
    $cat = lx_category($catId);
    if (!$cat) {
        return [];
    }
    $ids = [];
    foreach ($cat['groups'] as $group) {
        foreach ($group['commands'] as $cid) {
            $ids[$cid] = true;
        }
    }
    return array_keys($ids);
}

/** Which category file owns a command (first category whose file defines it wins). */
function lx_command_home(string $name): ?string
{
    $cats = lx_categories();
    // A command is documented in the first category that lists it.
    foreach ($cats as $cat) {
        if (in_array($name, lx_category_command_ids($cat['id']), true)) {
            return $cat['id'];
        }
    }
    return null;
}

/* ----------------------------------------------------------------------
 * Commands (lazy, one category file at a time)
 * -------------------------------------------------------------------- */
function lx_commands_file(string $catId): array
{
    static $cache = [];
    if (isset($cache[$catId])) {
        return $cache[$catId];
    }
    $data = [];
    $file = __DIR__ . '/../content/commands/' . $catId . '.php';
    if (is_file($file)) {
        $data = require $file;
    }
    /* Large categories may be split: <cat>-2.php, <cat>-3.php, … */
    for ($i = 2; ; $i++) {
        $extra = __DIR__ . '/../content/commands/' . $catId . '-' . $i . '.php';
        if (!is_file($extra)) {
            break;
        }
        $data += require $extra;
    }
    $cache[$catId] = $data;
    return $data;
}

/** Fetch a single command by name, or null. */
function lx_command(string $name): ?array
{
    /* Fast path: the first category that lists the command. */
    $home = lx_command_home($name);
    if ($home !== null) {
        $file = lx_commands_file($home);
        if (isset($file[$name])) {
            return $file[$name];
        }
    }

    /* Fallback for cross-listed commands whose entry file differs from
       their first listing (e.g. tar listed under both File Management
       and Archives). Scans remaining category files; results are cached
       by lx_commands_file(). */
    foreach (array_keys(lx_categories()) as $catId) {
        $file = lx_commands_file($catId);
        if (isset($file[$name])) {
            return $file[$name];
        }
    }
    return null;
}

/** Fetch several commands at once (loads each owner file once). */
function lx_commands(array $names): array
{
    $out = [];
    foreach ($names as $n) {
        $c = lx_command($n);
        if ($c) {
            $out[$n] = $c;
        }
    }
    return $out;
}

/** Every documented command (loads all files — used by search, home, popular, recent). */
function lx_all_commands(): array
{
    $all = [];
    foreach (array_keys(lx_categories()) as $catId) {
        $all += lx_commands_file($catId);
    }
    return $all;
}

/* ----------------------------------------------------------------------
 * Articles / guides
 * -------------------------------------------------------------------- */
function lx_articles(): array
{
    static $articles = null;
    if ($articles === null) {
        $articles = require __DIR__ . '/../content/articles.php';
        $extra = __DIR__ . '/../content/articles-2.php';
        if (is_file($extra)) {
            $articles = array_merge($articles, require $extra);
        }
    }
    return $articles;
}

function lx_article(string $slug): ?array
{
    return lx_articles()[$slug] ?? null;
}

/* ----------------------------------------------------------------------
 * Curated views
 * -------------------------------------------------------------------- */
function lx_popular_commands(int $limit = 0): array
{
    $out = array_filter(lx_all_commands(), static fn($c) => !empty($c['popular']));
    // Keep the catalog order (category order, then group order)
    $ordered = [];
    foreach (lx_categories() as $cat) {
        foreach (lx_category_command_ids($cat['id']) as $id) {
            if (isset($out[$id])) {
                $ordered[$id] = $out[$id];
            }
        }
    }
    return $limit > 0 ? array_slice($ordered, 0, $limit, true) : $ordered;
}

function lx_recent_commands(int $limit = 24): array
{
    $all = lx_all_commands();
    uasort($all, static fn($a, $b) => strcmp($b['added'] ?? '', $a['added'] ?? ''));
    return array_slice($all, 0, $limit, true);
}

function lx_stats(): array
{
    static $stats = null;
    if ($stats !== null) {
        return $stats;
    }
    $all = lx_all_commands();
    $examples = 0;
    foreach ($all as $c) {
        $examples += count($c['examples'] ?? []);
    }
    $stats = [
        'commands'  => count($all),
        'categories'=> count(lx_categories()),
        'articles'  => count(lx_articles()),
        'examples'  => $examples,
    ];
    return $stats;
}
