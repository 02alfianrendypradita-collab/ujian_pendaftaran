<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/admin_auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !admin_csrf_valid($_POST['csrf'] ?? null)) { http_response_code(403); exit('Permintaan tidak valid.'); }
unset($_SESSION['admin_user'], $_SESSION['admin_csrf']); session_regenerate_id(true); header('Location: login.php'); exit;
