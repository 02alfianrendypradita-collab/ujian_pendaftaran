<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/admin_auth.php';
$error = ''; $locked = false;
try { $pdo = db_connection(); $locked = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0; }
catch (PDOException $e) { error_log('PPDB admin setup error: ' . $e->getMessage()); $error = 'Tabel users belum tersedia. Impor database/db_ppdb.sql terlebih dahulu.'; }
if (!$locked && !$error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid($_POST['csrf'] ?? null)) $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman.';
    else {
        $name = trim((string)($_POST['nama'] ?? '')); $username = trim((string)($_POST['username'] ?? '')); $email = trim((string)($_POST['email'] ?? '')); $password = (string)($_POST['password'] ?? '');
        if ($name === '' || !preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $username) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) $error = 'Isi semua data. Username perlu 4–50 karakter dan kata sandi minimal 10 karakter.';
        else try {
            $stmt = $pdo->prepare("INSERT INTO users (nama, username, email, password, role, aktif) SELECT :nama, :username, :email, :password, 'admin', 1 WHERE NOT EXISTS (SELECT id FROM users WHERE role = 'admin')");
            $stmt->execute(['nama' => $name, 'username' => $username, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
            if ($stmt->rowCount() === 1) { header('Location: login.php?created=1'); exit; } $locked = true;
        } catch (PDOException $e) { error_log('PPDB admin setup insert error: ' . $e->getMessage()); $error = 'Username atau email mungkin sudah digunakan. Periksa lalu coba lagi.'; }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup Admin | PPDB SMK PGRI 2 Ponorogo</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head><body class="admin-login-page"><main class="login-wrap"><a class="login-brand" href="../index.php"><img class="brand-square-image" src="../assets/images/logo-smk-pgri2.jpg" alt="Logo SMK PGRI 2 Ponorogo"><span>SMK PGRI 2<small>PONOROGO · PPDB</small></span></a><section class="login-card"><div class="login-kicker">PENYIAPAN AKUN PERTAMA</div><h1>Buat admin.</h1><?php if ($locked): ?><p>Akun admin sudah tersedia. Login dengan akun admin yang sudah terdaftar.</p><a href="login.php" class="btn btn-admin-primary w-100">Ke halaman login <span>↗</span></a><?php elseif ($error): ?><div class="alert alert-danger py-2 small"><?= e($error) ?></div><?php endif; ?><?php if (!$locked && (!$error || $_SERVER['REQUEST_METHOD'] === 'POST')): ?><p>Buat akun administrator pertama. Halaman ini terkunci otomatis setelah akun admin dibuat.</p><form method="post"><input type="hidden" name="csrf" value="<?= e(admin_csrf_token()) ?>"><label class="form-label" for="nama">Nama petugas</label><input class="form-control mb-3" id="nama" name="nama" required maxlength="100"><label class="form-label" for="username">Username</label><input class="form-control mb-3" id="username" name="username" required minlength="4" maxlength="50"><label class="form-label" for="email">Email</label><input class="form-control mb-3" id="email" name="email" type="email" required><label class="form-label" for="password">Kata sandi (minimal 10 karakter)</label><input class="form-control mb-4" id="password" name="password" type="password" minlength="10" required><button class="btn btn-admin-primary w-100" type="submit">Buat akun admin <span>↗</span></button></form><?php endif; ?><div class="login-foot"><a href="login.php">Kembali ke login</a><a href="../index.php">Kembali ke website</a></div></section><div class="login-caption">PENERIMAAN PESERTA DIDIK BARU · 2026/2027</div></main></body></html>
