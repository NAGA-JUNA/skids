<?php
// Central bootstrap: config, PDO, session, timezone, helpers.

if (!defined('SFK_BOOTSTRAPPED')) {
    define('SFK_BOOTSTRAPPED', true);

    $configPath = __DIR__ . '/config.php';
    if (!file_exists($configPath)) {
        http_response_code(500);
        exit('Missing includes/config.php. Copy includes/config.sample.php and fill in your DB credentials.');
    }
    $CONFIG = require $configPath;
    $GLOBALS['CONFIG'] = $CONFIG;

    date_default_timezone_set($CONFIG['app']['timezone'] ?? 'Asia/Kolkata');

    // Errors: hide in prod, show in dev
    if (($CONFIG['app']['env'] ?? 'production') === 'development') {
        error_reporting(E_ALL);
        ini_set('display_errors', '1');
    } else {
        error_reporting(E_ALL);
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
    }

    // Secure session
    if (session_status() === PHP_SESSION_NONE) {
        session_name($CONFIG['app']['session_name'] ?? 'sfk_sid');
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    // PDO
    try {
        $dsn = 'mysql:host=' . $CONFIG['db']['host']
             . ';dbname=' . $CONFIG['db']['name']
             . ';charset=' . ($CONFIG['db']['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $CONFIG['db']['user'], $CONFIG['db']['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $GLOBALS['pdo'] = $pdo;
    } catch (Throwable $e) {
        http_response_code(500);
        error_log('DB connect failed: ' . $e->getMessage());
        exit('Database connection failed. Check includes/config.php.');
    }

    require_once __DIR__ . '/helpers.php';
    require_once __DIR__ . '/csrf.php';
    require_once __DIR__ . '/rate_limit.php';
    require_once __DIR__ . '/auth.php';
}

function db(): PDO { return $GLOBALS['pdo']; }
function cfg(string $path = null) {
    $c = $GLOBALS['CONFIG'];
    if ($path === null) return $c;
    foreach (explode('.', $path) as $k) {
        if (!is_array($c) || !array_key_exists($k, $c)) return null;
        $c = $c[$k];
    }
    return $c;
}
