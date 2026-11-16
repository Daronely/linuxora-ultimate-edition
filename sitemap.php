<?php
/**
 * LINUXORA — Dynamic sitemap. Served as /sitemap.xml via .htaccess.
 */
require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base   = $scheme . '://' . $host . lx_base();

$urls = [$base . '/'];

foreach (['getting-started', 'roadmap', 'popular', 'recent', 'bookmarks', 'about'] as $p) {
    $urls[] = $base . lx_url($p);
}
foreach (lx_categories() as $cat) {
    $urls[] = $base . lx_url('category/' . $cat['slug']);
}
foreach (array_keys(lx_articles()) as $slug) {
    $urls[] = $base . lx_url('guide/' . $slug);
}
foreach (array_keys(lx_all_commands()) as $name) {
    $urls[] = $base . lx_url('command/' . rawurlencode($name));
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url><loc>" . htmlspecialchars($u, ENT_XML1) . "</loc></url>\n";
}
echo '</urlset>' . "\n";
