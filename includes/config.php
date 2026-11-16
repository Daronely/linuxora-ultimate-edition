<?php
/**
 * LINUXORA Ultimate Edition — Global configuration
 * ------------------------------------------------------------------
 * The only file you should ever need to edit when deploying.
 */

/** Site identity */
define('LX_SITE_NAME',  'LINUXORA');
define('LX_EDITION',    'Ultimate Edition');
define('LX_TAGLINE',    'The Ultimate Linux Command Encyclopedia');
define('LX_VERSION',    '1.0.2');
define('LX_YEAR',       2026);

/** Developer contact (footer, About page and README) */
define('LX_AUTHOR',     'daronely');
define('LX_TELEGRAM',   'daronelydev');   // https://t.me/daronelydev
define('LX_PHONE',      '09999960295');   // international: +98 999 996 0295

/**
 * Clean URLs (Apache mod_rewrite).
 *  true  → https://example.com/command/cp        (default, uses .htaccess)
 *  false → https://example.com/command.php?c=cp  (fallback if your host
 *          has no mod_rewrite — every link keeps working)
 */
define('LX_PRETTY_URLS', true);

/** Cache-busting suffix for static assets */
define('LX_ASSET_VER', '1.0.2');

/** Author / license info shown in the footer */
define('LX_LICENSE_CODE', 'MIT (code) · CC BY 4.0 (content)');
