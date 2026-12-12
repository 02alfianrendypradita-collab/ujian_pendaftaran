<?php
declare(strict_types=1);

function require_petugas(): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $user = $_SESSION['petugas_user'] ?? null;
    if (!is_array($user) || ($user['role'] ?? '') !== 'operator') { header('Location: login.php'); exit; }
    return $user;
}

function petugas_csrf_token(): string
{
    if (empty($_SESSION['petugas_csrf'])) $_SESSION['petugas_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['petugas_csrf'];
}

function petugas_csrf_valid(?string $token): bool
{
    return is_string($token) && isset($_SESSION['petugas_csrf']) && hash_equals($_SESSION['petugas_csrf'], $token);
}
