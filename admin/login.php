<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/admin_auth.php';
if (isset($_SESSION['admin_user']) && ($_SESSION['admin_user']['role'] ?? '') === 'admin') { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid($_POST['csrf'] ?? null)) $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    else {
        $identity = trim((string)($_POST['identity'] ?? '')); $password = (string)($_POST['password'] ?? '');
        try {
            $pdo = db_connection();
            $stmt = $pdo->prepare('SELECT id, nama, username, email, password, role, aktif FROM users WHERE username = :username OR email = :email LIMIT 1');
            $stmt->execute(['username' => $identity, 'email' => $identity]); $account = $stmt->fetch();
            if ($account && (int)$account['aktif'] === 1 && $account['role'] === 'admin' && password_verify($password, $account['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_user'] = ['id' => (int)$account['id'], 'name' => $account['nama'], 'username' => $account['username'], 'role' => $account['role']];
                $_SESSION['admin_csrf'] = bin2hex(random_bytes(32)); header('Location: index.php'); exit;
            }
            $error = 'Username/email atau kata sandi tidak cocok, atau akun tidak memiliki akses admin.';
        } catch (PDOException $e) { error_log('PPDB admin login error: ' . $e->getMessage()); $error = 'Tabel akun belum tersedia. Jalankan setup database dari file database/db_ppdb.sql.'; }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Admin | PPDB SMK PGRI 2 Ponorogo</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head><body class="admin-login-page"><main class="login-wrap"><a class="login-brand" href="../index.php"><img class="brand-square-image" src="../assets/images/logo-smk-pgri2.jpg" alt="Logo SMK PGRI 2 Ponorogo"><span>SMK PGRI 2<small>PONOROGO · PPDB</small></span></a><section class="login-card"><div class="login-kicker">RUANG ADMINISTRATOR</div><h1>Selamat datang.</h1><p>Masuk untuk memantau pendaftaran dan petugas PPDB.</p><?php if ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>"><label class="form-label" for="identity">Username atau email</label><input class="form-control mb-3" id="identity" name="identity" autocomplete="username" required value="<?= e((string)($_POST['identity'] ?? '')) ?>"><label class="form-label" for="password">Kata sandi</label><input class="form-control mb-4" id="password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-admin-primary w-100" type="submit">Masuk ke dashboard <span>↗</span></button></form><div class="login-foot"><a href="setup.php">Belum ada admin? Buat akun pertama</a><a href="../index.php">Kembali ke website</a></div></section><div class="login-caption">PENERIMAAN PESERTA DIDIK BARU · 2026/2027</div></main></body></html>
