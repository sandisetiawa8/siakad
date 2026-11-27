<?php
/**
 * Bootstrap aplikasi.
 * Dimuat sekali oleh front controller (index.php).
 */
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_START', microtime(true));

/* --------------------------------------------------------------------------
 * Autoloader (Composer jika tersedia, fallback PSR-4 sederhana)
 * ----------------------------------------------------------------------- */
$composerAutoload = BASE_PATH . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require $composerAutoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        $length = strlen($prefix);
        if (strncmp($class, $prefix, $length) !== 0) {
            return;
        }
        $relative = substr($class, $length);
        $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    });
}

require BASE_PATH . '/app/helpers/functions.php';

/* --------------------------------------------------------------------------
 * Konfigurasi
 * ----------------------------------------------------------------------- */
$appConfig = require BASE_PATH . '/app/config/app.php';
$dbConfig  = require BASE_PATH . '/app/config/database.php';

$GLOBALS['app_config'] = $appConfig;
$GLOBALS['db_config']  = $dbConfig;

define('APP_NAME', $appConfig['name']);
define('APP_SHORT_NAME', $appConfig['short_name']);
define('APP_SCHOOL', $appConfig['school_name']);
define('APP_DEBUG', (bool) $appConfig['debug']);
define('APP_TIMEZONE', $appConfig['timezone']);
define('APP_ITEMS_PER_PAGE', (int) $appConfig['items_per_page']);

date_default_timezone_set(APP_TIMEZONE);
mb_internal_encoding('UTF-8');

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/storage/logs/app.log');
}

/* --------------------------------------------------------------------------
 * Session hardening
 * ----------------------------------------------------------------------- */
if (session_status() !== PHP_SESSION_ACTIVE) {
    $cookiePath = '/';
    if (PHP_SAPI !== 'cli' && isset($_SERVER['SCRIPT_NAME'])) {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $cookiePath = ($dir === '/' || $dir === '.') ? '/' : rtrim($dir, '/') . '/';
    }

    session_name($appConfig['session_name']);
    session_set_cookie_params([
        'lifetime' => (int) $appConfig['session_lifetime'],
        'path'     => $cookiePath,
        'domain'   => '',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

/* --------------------------------------------------------------------------
 * Flash message (dibaca sekali per request)
 * ----------------------------------------------------------------------- */
\App\Core\Flash::boot();

/* --------------------------------------------------------------------------
 * Error & exception handling
 * ----------------------------------------------------------------------- */
set_exception_handler(static function (Throwable $e): void {
    error_log(sprintf(
        "[%s] %s in %s:%d\n%s",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    ));

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'ERROR: ' . $e->getMessage() . PHP_EOL);
        exit(1);
    }

    http_response_code(500);
    if (APP_DEBUG) {
        echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
        echo '<title>500 — Kesalahan Aplikasi</title>';
        echo '<style>body{font-family:system-ui,sans-serif;background:#f8f9fa;padding:40px;color:#212529}'
            . '.box{max-width:900px;margin:auto;background:#fff;border:1px solid #dee2e6;border-radius:10px;padding:28px}'
            . 'pre{background:#212529;color:#f8f9fa;padding:16px;border-radius:8px;overflow:auto;font-size:13px}</style></head><body>';
        echo '<div class="box"><h1>500 — Kesalahan Aplikasi</h1>';
        echo '<p><strong>' . e($e->getMessage()) . '</strong></p>';
        echo '<p>File: ' . e($e->getFile()) . ':' . $e->getLine() . '</p>';
        echo '<pre>' . e($e->getTraceAsString()) . '</pre></div></body></html>';
    } else {
        require BASE_PATH . '/app/views/errors/500.php';
    }
    exit;
});
