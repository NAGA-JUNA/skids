<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect(string $url): void {
    global $CONFIG;
    if (str_starts_with($url, '/')) {
        $base = rtrim($CONFIG['app']['base_url'], '/');
        $basePath = parse_url($base, PHP_URL_PATH) ?: '';
        
        // If the URL already starts with the subfolder path (like after a login redirect loop), don't duplicate it.
        if ($basePath !== '' && str_starts_with($url, $basePath)) {
            // It's already an absolute path from the server root
        } else {
            $url = $base . $url;
        }
    }
    header('Location: ' . $url);
    exit;
}

function flash_set(string $type, string $msg): void {
    $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
}
function flash_all(): array {
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

function post(string $k, $default = null) { return $_POST[$k] ?? $default; }
function get(string $k, $default = null)  { return $_GET[$k]  ?? $default; }

function money($n): string { return '₹' . number_format((float)$n, 2); }

function log_activity(?int $userId, string $action, string $detail = ''): void {
    try {
        db()->prepare('INSERT INTO activity_logs (user_id, action, detail, ip_address, created_at) VALUES (?,?,?,?,NOW())')
            ->execute([$userId, $action, $detail, $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Throwable $e) { error_log('activity log fail: '.$e->getMessage()); }
}

function setting(string $key, $default = null) {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db()->query('SELECT k, v FROM settings')->fetchAll() as $r) $cache[$r['k']] = $r['v'];
        } catch (Throwable $e) {}
    }
    return $cache[$key] ?? $default;
}

function paginate(int $total, int $perPage, int $page): array {
    $page = max(1, $page);
    $pages = max(1, (int)ceil($total / $perPage));
    if ($page > $pages) $page = $pages;
    return ['page'=>$page,'pages'=>$pages,'offset'=>($page-1)*$perPage,'per'=>$perPage,'total'=>$total];
}
