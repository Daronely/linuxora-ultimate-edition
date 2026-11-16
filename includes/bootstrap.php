<?php
/**
 * LINUXORA — Bootstrap
 * Loads configuration, icon library, data layer and rendering helpers.
 * Every public page starts with:  require __DIR__ . '/includes/bootstrap.php';
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

lx_session_boot();
