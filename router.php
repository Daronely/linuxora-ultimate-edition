<?php
/**
 * LINUXORA — Router for PHP's built-in development server.
 *
 * Usage:   php -S localhost:8000 router.php
 * Mirrors the .htaccess clean-URL rules so the site can be previewed
 * locally without Apache.
 */

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = __DIR__;

/* Serve real files (CSS, JS, images) as-is. */
if ($uri !== '/' && file_exists($root . $uri) && !is_dir($root . $uri)) {
    return false;
}

/* Block internals, same as .htaccess. */
if (preg_match('#^/(includes|content)/#', $uri)) {
    http_response_code(403);
    exit('Forbidden');
}

$routes = [
    '#^/command/([^/]+)/?$#'      => ['command.php', 'c'],
    '#^/category/([^/]+)/?$#'     => ['category.php', 'cat'],
    '#^/guide/([^/]+)/?$#'        => ['article.php', 'a'],
    '#^/getting-started/?$#'      => ['getting-started.php', null],
    '#^/roadmap/?$#'              => ['roadmap.php', null],
    '#^/popular/?$#'              => ['popular.php', null],
    '#^/recent/?$#'               => ['recent.php', null],
    '#^/bookmarks/?$#'            => ['bookmarks.php', null],
    '#^/about/?$#'                => ['about.php', null],
    '#^/search/?$#'               => ['search.php', null],
    '#^/sitemap\.xml$#'           => ['sitemap.php', null],
];

foreach ($routes as $pattern => [$script, $param]) {
    if (preg_match($pattern, $uri, $m)) {
        if ($param !== null && isset($m[1])) {
            $_GET[$param] = $m[1];
        }
        $_SERVER['SCRIPT_NAME'] = '/' . $script;
        require $root . '/' . $script;
        return true;
    }
}

/* Root → home page. */
if ($uri === '/' || $uri === '/index.php') {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    require $root . '/index.php';
    return true;
}

/* Everything else → 404. */
http_response_code(404);
$_SERVER['SCRIPT_NAME'] = '/404.php';
require $root . '/404.php';
return true;
