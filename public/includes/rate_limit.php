<?php
// Simple DB-backed login throttle. 5 failed attempts / 15 min per (ip+username).
function login_attempts_recent(string $ip, string $username): int {
    $st = db()->prepare('SELECT COUNT(*) c FROM login_attempts WHERE ip=? AND username=? AND success=0 AND created_at > (NOW() - INTERVAL 15 MINUTE)');
    $st->execute([$ip, $username]);
    return (int)$st->fetchColumn();
}
function login_attempt_record(string $ip, string $username, bool $success): void {
    db()->prepare('INSERT INTO login_attempts (ip, username, success, created_at) VALUES (?,?,?,NOW())')
        ->execute([$ip, $username, $success ? 1 : 0]);
}
function login_is_locked(string $ip, string $username): bool {
    return login_attempts_recent($ip, $username) >= 5;
}
