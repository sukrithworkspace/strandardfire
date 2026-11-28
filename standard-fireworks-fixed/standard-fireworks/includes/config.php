<?php
/**
 * Standard Fireworks - core configuration
 * ---------------------------------------
 * Edit database credentials here (or create includes/config.local.php).
 */

declare(strict_types=1);

define('APP_NAME', 'Standard Fireworks');
define('APP_TAGLINE', 'Light Up Your Happiness');
define('APP_PATH', dirname(__DIR__));
define('APP_VERSION', '1.0.0');

date_default_timezone_set('Asia/Kolkata');

/* ------------------------------------------------------------------
 | Optional local overrides (never commit real credentials).
 | Create includes/config.local.php and define the constants you need.
 * ------------------------------------------------------------------ */
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

/* ----------------------------- Database --------------------------- */
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', 'standard_fireworks');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

/* ----------------------------- Debug ------------------------------ */
if (!defined('APP_DEBUG')) define('APP_DEBUG', false);

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED);
    ini_set('display_errors', '0');
}

/* --------------------------- Base URL ----------------------------- *
 | Auto-detects whether the site runs at http://localhost/ or inside
 | a sub-folder such as http://localhost/standard-fireworks/.
 * ------------------------------------------------------------------ */
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : '';
$appRoot = str_replace('\\', '/', (string) realpath(APP_PATH));
$docRoot = $docRoot ? str_replace('\\', '/', rtrim($docRoot, '/\\')) : '';

$basePath = '';
if ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) {
    $basePath = substr($appRoot, strlen($docRoot));
}
define('BASE_URL', rtrim($basePath, '/'));

/* ---------------------------- Session ----------------------------- */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('sf_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL !== '' ? BASE_URL . '/' : '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* --------------------------- Includes ----------------------------- */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
