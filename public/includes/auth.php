<?php
function current_user(): ?array {
    if (empty($_SESSION['uid'])) return null;
    static $u = null;
    if ($u === null) {
        $st = db()->prepare('SELECT id, username, name, email, role, is_active FROM users WHERE id=?');
        $st->execute([$_SESSION['uid']]);
        $u = $st->fetch() ?: null;
        if ($u && !$u['is_active']) { auth_logout(); return null; }
    }
    return $u;
}

function auth_login(string $username, string $password): array {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (login_is_locked($ip, $username)) {
        return [false, 'Too many attempts. Try again in 15 minutes.'];
    }
    $st = db()->prepare('SELECT * FROM users WHERE username=? OR email=? LIMIT 1');
    $st->execute([$username, $username]);
    $u = $st->fetch();
    if (!$u || !$u['is_active'] || !password_verify($password, $u['password_hash'])) {
        login_attempt_record($ip, $username, false);
        return [false, 'Invalid credentials.'];
    }
    login_attempt_record($ip, $username, true);
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$u['id'];
    $_SESSION['role'] = $u['role'];
    db()->prepare('UPDATE users SET last_login_at=NOW() WHERE id=?')->execute([$u['id']]);
    log_activity((int)$u['id'], 'login', 'ok');
    return [true, ''];
}

function auth_logout(): void {
    if (!empty($_SESSION['uid'])) log_activity((int)$_SESSION['uid'], 'logout', '');
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function auth_require(): array {
    $u = current_user();
    if (!$u) {
        $ret = urlencode($_SERVER['REQUEST_URI'] ?? '/admin/dashboard.php');
        redirect('/admin/login.php?redirect=' . $ret);
    }
    return $u;
}

function auth_require_role(array $roles): array {
    $u = auth_require();
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('Forbidden.');
    }
    return $u;
}

function is_role(string $r): bool {
    $u = current_user(); return $u && $u['role'] === $r;
}
