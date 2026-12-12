<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/petugas_auth.php';
if (isset($_SESSION['petugas_user']) && ($_SESSION['petugas_user']['role'] ?? '') === 'operator') { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!petugas_csrf_valid($_POST['csrf'] ?? null)) $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    else {
        $identity = trim((string)($_POST['identity'] ?? '')); $password = (string)($_POST['password'] ?? '');
        try {
            $pdo = db_connection();
            $stmt = $pdo->prepare('SELECT id, nama, username, email, password, role, aktif FROM users WHERE username = :username OR email = :email LIMIT 1');
            $stmt->execute(['username' => $identity, 'email' => $identity]); $account = $stmt->fetch();
            if ($account && (int)$account['aktif'] === 1 && $account['role'] === 'operator' && password_verify($password, $account['password'])) {
                session_regenerate_id(true);
                $_SESSION['petugas_user'] = ['id' => (int)$account['id'], 'name' => $account['nama'], 'username' => $account['username'], 'role' => $account['role']];
                $_SESSION['petugas_csrf'] = bin2hex(random_bytes(32)); header('Location: index.php'); exit;
            }
            $error = 'Username/email atau kata sandi tidak cocok, atau akun belum memiliki peran petugas aktif.';
        } catch (PDOException $e) { error_log('PPDB petugas login error: ' . $e->getMessage()); $error = 'Akun petugas belum dapat dibaca dari database.'; }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Petugas | PPDB SMK PGRI 2 Ponorogo</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head><body class="admin-login-page"><main class="login-wrap"><a class="login-brand" href="../index.php"><img class="brand-square-image" src="../assets/images/logo-smk-pgri2.jpg" alt="Logo SMK PGRI 2 Ponorogo"><span>SMK PGRI 2<small>PONOROGO · PPDB</small></span></a><section class="login-card"><div class="login-kicker">RUANG PETUGAS PPDB</div><h1>Halo, petugas.</h1><p>Masuk untuk memeriksa dan memproses data pendaftaran siswa.</p><?php if ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(petugas_csrf_token()) ?>"><label class="form-label" for="identity">Username atau email</label><input class="form-control mb-3" id="identity" name="identity" autocomplete="username" required value="<?= e((string)($_POST['identity'] ?? '')) ?>"><label class="form-label" for="password">Kata sandi</label><input class="form-control mb-4" id="password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-admin-primary w-100" type="submit">Masuk ke ruang petugas <span>↗</span></button></form><div class="login-foot"><span>Akun petugas dibuat oleh administrator.</span><a href="../admin/login.php">Login admin ↗</a></div></section><div class="login-caption">PENERIMAAN PESERTA DIDIK BARU · 2026/2027</div></main></body></html>
