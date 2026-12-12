<?php
declare(strict_types=1);

function require_admin(): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $user = $_SESSION['admin_user'] ?? null;
    if (!is_array($user) || ($user['role'] ?? '') !== 'admin') { header('Location: login.php'); exit; }
    return $user;
}
function admin_csrf_token(): string
{
    if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['admin_csrf'];
}
function admin_csrf_valid(?string $token): bool
{
    return is_string($token) && isset($_SESSION['admin_csrf']) && hash_equals($_SESSION['admin_csrf'], $token);
}
