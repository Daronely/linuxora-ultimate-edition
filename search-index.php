<?php
/**
 * LINUXORA — JSON search index for the client-side palette.
 * Consumed once per browser session by assets/js/search.js.
 */
require __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');

echo json_encode(lx_search_index(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
