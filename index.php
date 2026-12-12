<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/app/database.php';
require_once __DIR__ . '/app/helpers.php';

$errors = [];
$success = null;
$submitted = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = [
        'nama_lengkap' => trim((string)($_POST['nama_lengkap'] ?? '')),
        'nisn' => trim((string)($_POST['nisn'] ?? '')),
        'tempat_lahir' => trim((string)($_POST['tempat_lahir'] ?? '')),
        'tanggal_lahir' => trim((string)($_POST['tanggal_lahir'] ?? '')),
        'jenis_kelamin' => trim((string)($_POST['jenis_kelamin'] ?? '')),
        'alamat' => trim((string)($_POST['alamat'] ?? '')),
        'asal_sekolah' => trim((string)($_POST['asal_sekolah'] ?? '')),
        'no_hp' => trim((string)($_POST['no_hp'] ?? '')),
        'jurusan' => trim((string)($_POST['jurusan'] ?? '')),
    ];
    $errors = validate_registration($submitted);
    if (!$errors) {
        try {
            $pdo = db_connection();
            $check = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
            $check->execute(['nisn' => $submitted['nisn']]);
            if ($check->fetch()) {
                $errors['nisn'] = 'NISN ini sudah terdaftar. Periksa kembali atau hubungi panitia.';
            } else {
                $legacy = $pdo->query("SHOW COLUMNS FROM pendaftaran LIKE 'jurusan_id'")->fetch();
                if ($legacy) {
                    $majorNames = ['RPL' => 'Rekayasa Perangkat Lunak', 'TKJ' => 'Teknik Komputer dan Jaringan', 'TSM' => 'Teknik Sepeda Motor', 'DKV' => 'Desain Komunikasi Visual', 'TBKR' => 'Teknik Body Kendaraan Ringan', 'TAB' => 'Teknik Alat Berat', 'TKR' => 'Teknik Kendaraan Ringan', 'TPM' => 'Teknik Pemesinan', 'TPL' => 'Teknik Pengelasan'];
                    $majorQuery = $pdo->prepare('SELECT id FROM jurusan WHERE kode = :kode LIMIT 1');
                    $majorQuery->execute(['kode' => $submitted['jurusan']]);
                    $majorId = $majorQuery->fetchColumn();
                    if (!$majorId) {
                        $addMajor = $pdo->prepare('INSERT INTO jurusan (kode, nama) VALUES (:kode, :nama)');
                        $addMajor->execute(['kode' => $submitted['jurusan'], 'nama' => $majorNames[$submitted['jurusan']]]);
                        $majorId = (int)$pdo->lastInsertId();
                    }
                    $stmt = $pdo->prepare('INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan_id) VALUES (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan_id)');
                    $stmt->execute(['nama_lengkap' => $submitted['nama_lengkap'], 'nisn' => $submitted['nisn'], 'tempat_lahir' => $submitted['tempat_lahir'], 'tanggal_lahir' => $submitted['tanggal_lahir'], 'jenis_kelamin' => $submitted['jenis_kelamin'], 'alamat' => $submitted['alamat'], 'asal_sekolah' => $submitted['asal_sekolah'], 'no_hp' => $submitted['no_hp'], 'jurusan_id' => $majorId]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)');
                    $stmt->execute($submitted);
                }
                $success = ['nama_lengkap' => $submitted['nama_lengkap'], 'nisn' => $submitted['nisn'], 'jurusan' => $submitted['jurusan'], 'id' => (int)$pdo->lastInsertId()];
                $submitted = [];
            }
        } catch (PDOException $e) {
            error_log('PPDB database error: ' . $e->getMessage());
            if (($e->errorInfo[1] ?? null) === 1062) $errors['nisn'] = 'NISN ini sudah terdaftar.';
            else $errors['_global'] = 'Data belum dapat disimpan. Periksa struktur tabel pendaftaran dan tabel jurusan di database db_ppdb.';
        }
    }
}
$old = static fn(string $key): string => e($submitted[$key] ?? '');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101b35"><meta name="description" content="Penerimaan Peserta Didik Baru SMK PGRI 2 Ponorogo.">
  <title>PPDB 2026 | SMK PGRI 2 Ponorogo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav fixed-top"><div class="container">
  <a class="navbar-brand d-flex align-items-center gap-2" href="#beranda"><img class="school-logo" src="assets/images/logo-smk-pgri2.jpg" alt="Logo SMK PGRI 2 Ponorogo"><span class="brand-name">SMK PGRI 2<small>PONOROGO</small></span></a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mainNav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-4"><a class="nav-link" href="#program">Program keahlian</a><a class="nav-link" href="#alur">Alur daftar</a><a class="nav-link" href="admin/login.php">Login admin</a><a class="nav-link" href="petugas/login.php">Login petugas</a><a class="btn btn-nav" href="#pendaftaran">Mulai pendaftaran <span>↗</span></a></div></div>
</div></nav>
<main>
<section class="hero" id="beranda"><div class="hero-grid"></div><div class="container position-relative"><div class="row align-items-center gy-5">
  <div class="col-lg-7 hero-copy"><div class="eyebrow"><span class="live-dot"></span> PENERIMAAN PESERTA DIDIK BARU 2026/2027</div>
    <h1>Masa depanmu<br>dimulai <span>di sini.</span></h1><p class="hero-lead">Belajar keterampilan nyata, tumbuh percaya diri, dan bersiap menghadapi dunia kerja bersama SMK PGRI 2 Ponorogo.</p>
    <div class="d-flex flex-wrap gap-3 hero-actions"><a class="btn btn-primary btn-lg" href="#pendaftaran">Daftar sekarang <span class="arrow">↗</span></a><a class="btn btn-outline-light btn-lg" href="#program">Jelajahi jurusan</a></div>
    <div class="hero-meta"><div class="avatar-stack"><i>✦</i><i>✦</i><i>✦</i></div><span>Temukan potensimu. Mulai langkah pertamamu.</span></div>
  </div>
  <div class="col-lg-5"><div class="campaign-poster"><img src="assets/images/poster-ppdb-2026.jpg" alt="Poster Sistem Penerimaan Murid Baru SMK PGRI 2 Ponorogo 2026–2027"><span class="poster-label">PENERIMAAN MURID BARU · 2026–2027</span></div></div>
</div><div class="hero-bottom"><span>BERANI BERKARYA</span><span class="hero-line"></span><span>SIAP MASA DEPAN</span><span class="hero-scroll">GULIR UNTUK MENJELAJAH ↓</span></div></div></section>
<section class="intro section-pad"><div class="container"><div class="row align-items-end gy-3"><div class="col-lg-7"><div class="section-kicker">SEKOLAH · KETERAMPILAN · MASA DEPAN</div><h2>Lebih dari sekadar<br><span>belajar di kelas.</span></h2></div><div class="col-lg-5"><p class="section-description">Pilih jalur yang paling sesuai dengan rasa ingin tahumu. Kembangkan kemampuan lewat pengalaman praktik yang relevan dan lingkungan belajar yang suportif.</p></div></div></div></section>
<section class="school-story section-pad"><div class="container"><div class="row align-items-center g-4 g-lg-5"><div class="col-lg-7"><div class="campus-photo"><img src="assets/images/gerbang-smk-pgri2.jpeg" alt="Gerbang SMK PGRI 2 Ponorogo"><span class="photo-caption">SMK PGRI 2 PONOROGO</span></div></div><div class="col-lg-5"><div class="section-kicker">KENALI LINGKUNGAN KAMI</div><h2>Tempat belajar,<br><span>bertumbuh, dan berkarya.</span></h2><p class="section-description">SMK PGRI 2 Ponorogo membekali siswa dengan keterampilan dan pengalaman praktik untuk melangkah ke masa depan.</p><a class="story-link" href="#program">Lihat program keahlian <span>↘</span></a></div></div></div></section><section class="program-section section-pad" id="program"><div class="container"><div class="section-heading"><div><div class="section-kicker">TEMUKAN JALURMU</div><h2>Dua pilihan. Banyak kemungkinan.</h2></div><span class="heading-note">01 — 02</span></div><div class="row g-4">
  <div class="col-md-6"><article class="program-card rpl-card"><div class="program-top"><span class="program-number">01 / PROGRAM KEAHLIAN</span><span class="program-symbol">{ }</span></div><div class="program-content"><span class="program-tag">KREATIF · LOGIS · INOVATIF</span><h3>Rekayasa Perangkat Lunak</h3><p>Rancang aplikasi dan website, kenali pemrograman, lalu ubah ide menjadi solusi digital yang bermanfaat.</p><a href="#pendaftaran" class="program-link" data-major="RPL">Pilih jurusan ini <span>↗</span></a></div><div class="code-decoration">01&nbsp; function createFuture() {<br>02&nbsp;&nbsp; return your_ideas;<br>03&nbsp; }</div></article></div>
  <div class="col-md-6"><article class="program-card tkj-card"><div class="program-top"><span class="program-number">02 / PROGRAM KEAHLIAN</span><span class="program-symbol">⌁</span></div><div class="program-content"><span class="program-tag">TEKNIS · TERHUBUNG · ANDAL</span><h3>Teknik Komputer &amp; Jaringan</h3><p>Pelajari perangkat komputer, jaringan, dan cara membangun konektivitas yang menghubungkan banyak hal.</p><a href="#pendaftaran" class="program-link" data-major="TKJ">Pilih jurusan ini <span>↗</span></a></div><div class="network-decoration"><i></i><i></i><i></i><i></i><i></i><span></span></div></article></div>
</div></div></section>
<section class="program-section section-pad additional-programs"><div class="container"><div class="section-heading"><div><div class="section-kicker">LANJUTKAN EKSPLORASIMU</div><h2>Bidang keahlian lainnya.</h2></div><span class="heading-note">03 — 09</span></div><div class="row g-4">
<div class="col-md-6 col-lg-4"><article class="program-card extra-card"><div class="program-top"><span class="program-number">03 / PROGRAM KEAHLIAN</span><span class="program-symbol">⚙</span></div><div class="program-content"><span class="program-tag">OTOMOTIF · TERAMPIL · PRESISI</span><h3>Teknik Sepeda Motor</h3><p>Pelajari perawatan dan perbaikan sepeda motor lewat praktik langsung.</p><a href="#pendaftaran" class="program-link" data-major="TSM">Pilih jurusan ini <span>↗</span></a></div></article></div>
<div class="col-md-6 col-lg-4"><article class="program-card extra-card extra-lilac"><div class="program-top"><span class="program-number">04 / PROGRAM KEAHLIAN</span><span class="program-symbol">✳</span></div><div class="program-content"><span class="program-tag">VISUAL · KREATIF · KOMUNIKATIF</span><h3>Desain Komunikasi Visual</h3><p>Ubah ide menjadi karya visual yang menyampaikan pesan di media cetak dan digital.</p><a href="#pendaftaran" class="program-link" data-major="DKV">Pilih jurusan ini <span>↗</span></a></div></article></div>
<div class="col-md-6 col-lg-4"><article class="program-card extra-card extra-orange"><div class="program-top"><span class="program-number">05 / PROGRAM KEAHLIAN</span><span class="program-symbol">◈</span></div><div class="program-content"><span class="program-tag">BENTUK · DETAIL · KUALITAS</span><h3>Teknik Body Kendaraan Ringan</h3><p>Pelajari perbaikan bodi dan panel serta penyelesaian permukaan kendaraan.</p><a href="#pendaftaran" class="program-link" data-major="TBKR">Pilih jurusan ini <span>↗</span></a></div></article></div>
<div class="col-md-6 col-lg-4"><article class="program-card extra-card extra-slate"><div class="program-top"><span class="program-number">06 / PROGRAM KEAHLIAN</span><span class="program-symbol">⬡</span></div><div class="program-content"><span class="program-tag">MESIN · LAPANGAN · KETANGGUHAN</span><h3>Teknik Alat Berat</h3><p>Kenali pengoperasian, pemeriksaan, dan perawatan alat berat.</p><a href="#pendaftaran" class="program-link" data-major="TAB">Pilih jurusan ini <span>↗</span></a></div></article></div>
<div class="col-md-6 col-lg-4"><article class="program-card extra-card extra-blue"><div class="program-top"><span class="program-number">07 / PROGRAM KEAHLIAN</span><span class="program-symbol">⌁</span></div><div class="program-content"><span class="program-tag">KENDARAAN · DIAGNOSIS · SERVIS</span><h3>Teknik Kendaraan Ringan</h3><p>Pelajari sistem kendaraan, pemeriksaan, dan perawatan otomotif.</p><a href="#pendaftaran" class="program-link" data-major="TKR">Pilih jurusan ini <span>↗</span></a></div></article></div>
<div class="col-md-6 col-lg-4"><article class="program-card extra-card extra-steel"><div class="program-top"><span class="program-number">08 / PROGRAM KEAHLIAN</span><span class="program-symbol">⌘</span></div><div class="program-content"><span class="program-tag">MESIN · KETELITIAN · PRODUKSI</span><h3>Teknik Pemesinan</h3><p>Asah keterampilan mengoperasikan mesin perkakas dan membuat komponen presisi.</p><a href="#pendaftaran" class="program-link" data-major="TPM">Pilih jurusan ini <span>↗</span></a></div></article></div>
<div class="col-md-6 col-lg-4"><article class="program-card extra-card extra-copper"><div class="program-top"><span class="program-number">09 / PROGRAM KEAHLIAN</span><span class="program-symbol">⌁</span></div><div class="program-content"><span class="program-tag">LOGAM · TEKNIK · KESELAMATAN</span><h3>Teknik Pengelasan</h3><p>Pelajari teknik penyambungan logam dan prosedur kerja yang aman.</p><a href="#pendaftaran" class="program-link" data-major="TPL">Pilih jurusan ini <span>↗</span></a></div></article></div>
</div></div></section>
<section class="steps-section section-pad" id="alur"><div class="container"><div class="row gy-5"><div class="col-lg-4"><div class="section-kicker">SINGKAT &amp; MUDAH</div><h2>Mulai dengan<br><span>tiga langkah.</span></h2><p class="section-description">Isi data dengan benar. Tim kami akan menerima pendaftaranmu.</p></div><div class="col-lg-8"><div class="steps-list"><div class="step-item"><span class="step-no">01</span><div><h3>Isi formulir</h3><p>Lengkapi data diri dan pilih jurusan yang kamu minati.</p></div><span class="step-icon">↗</span></div><div class="step-item"><span class="step-no">02</span><div><h3>Periksa &amp; konfirmasi</h3><p>Pastikan semua informasi sudah benar sebelum dikirim.</p></div><span class="step-icon">✓</span></div><div class="step-item"><span class="step-no">03</span><div><h3>Pendaftaran tercatat</h3><p>Simpan bukti pendaftaran yang muncul setelah data terkirim.</p></div><span class="step-icon">✳</span></div></div></div></div></div></section>
<section class="form-section section-pad" id="pendaftaran"><div class="container"><div class="form-shell"><div class="form-aside"><div class="section-kicker">LANGKAH PERTAMAMU</div><h2>Yuk, kenalan<br><span>dengan kami.</span></h2><p>Isi data berikut untuk memulai proses pendaftaran PPDB SMK PGRI 2 Ponorogo.</p><div class="aside-note"><span>✳</span><div><b>Pastikan datamu benar</b><small>Gunakan NISN dan nomor HP yang aktif.</small></div></div><img class="aside-logo-watermark" src="assets/images/logo-smk-pgri2.jpg" alt="" aria-hidden="true"></div>
<div class="form-main">
<?php if ($success): ?><div class="success-card"><div class="success-icon">✓</div><span class="form-step-label">PENDAFTARAN TERCATAT</span><h2>Terima kasih,<br><?= e($success['nama_lengkap']) ?>!</h2><p>Data pendaftaranmu berhasil tersimpan. Simpan informasi ini sebagai bukti pendaftaran.</p><div class="receipt"><div><small>NISN</small><b><?= e($success['nisn']) ?></b></div><div><small>PILIHAN JURUSAN</small><b><?= e($success['jurusan']) ?></b></div><div><small>NOMOR PENDAFTARAN</small><b>PPDB-<?= str_pad((string)$success['id'], 5, '0', STR_PAD_LEFT) ?></b></div></div><a class="btn btn-primary" href="#beranda">Kembali ke halaman utama <span class="arrow">↗</span></a></div>
<?php else: ?>
  <div class="form-progress"><span class="form-step-label">FORMULIR PENDAFTARAN</span><span class="progress-count">01 <i>/</i> 01</span></div>
  <div class="progress-track"><span></span></div>
  <?php if (isset($errors['_global'])): ?><div class="alert alert-danger"><?= e($errors['_global']) ?></div><?php endif; ?>
  <?php if ($errors && !isset($errors['_global'])): ?><div class="alert alert-danger" role="alert">Ada data yang perlu diperiksa. <?= e((string)reset($errors)) ?></div><?php endif; ?>
  <form id="registrationForm" method="post" novalidate>
    <div class="form-block"><div class="form-block-title"><span>01</span><div><h3>Identitas diri</h3><p>Kenali calon siswa lebih dekat.</p></div></div>
      <div class="row g-3"><div class="col-12"><label class="form-label" for="nama_lengkap">Nama lengkap <b>*</b></label><input class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= $old('nama_lengkap') ?>" placeholder="Sesuai akta kelahiran" required maxlength="100" autocomplete="name"><div class="field-hint" id="nameHint">Gunakan nama lengkap sesuai dokumen resmi.</div></div>
      <div class="col-md-6"><label class="form-label" for="nisn">NISN <b>*</b></label><input class="form-control" id="nisn" name="nisn" value="<?= $old('nisn') ?>" placeholder="10 digit NISN" inputmode="numeric" maxlength="10" required><div class="field-hint" id="nisnHint">Masukkan tepat 10 angka.</div></div>
      <div class="col-md-6"><label class="form-label" for="asal_sekolah">Asal sekolah <b>*</b></label><input class="form-control" id="asal_sekolah" name="asal_sekolah" value="<?= $old('asal_sekolah') ?>" placeholder="Nama sekolah asal" required maxlength="100"></div>
      <div class="col-md-6"><label class="form-label" for="tempat_lahir">Tempat lahir <b>*</b></label><input class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?= $old('tempat_lahir') ?>" placeholder="Contoh: Ponorogo" required maxlength="50"></div>
      <div class="col-md-6"><label class="form-label" for="tanggal_lahir">Tanggal lahir <b>*</b></label><input class="form-control" id="tanggal_lahir" name="tanggal_lahir" type="date" value="<?= $old('tanggal_lahir') ?>" required max="<?= date('Y-m-d') ?>"></div>
      <div class="col-12"><span class="form-label d-block">Jenis kelamin <b>*</b></span><div class="gender-options"><label class="choice-card"><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($submitted['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'checked' : '' ?> required><span class="choice-check">✓</span><span>Laki-laki</span><span class="gender-symbol">♂</span></label><label class="choice-card"><input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($submitted['jenis_kelamin'] ?? '') === 'Perempuan' ? 'checked' : '' ?>><span class="choice-check">✓</span><span>Perempuan</span><span class="gender-symbol">♀</span></label></div></div>
      <div class="col-12"><label class="form-label" for="alamat">Alamat lengkap <b>*</b></label><textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Nama jalan, desa/kelurahan, kecamatan" required><?= $old('alamat') ?></textarea></div></div></div>
    <div class="form-block"><div class="form-block-title"><span>02</span><div><h3>Kontak &amp; pilihan</h3><p>Bagaimana kami dapat menghubungimu?</p></div></div><div class="row g-3"><div class="col-md-6"><label class="form-label" for="no_hp">Nomor HP / WhatsApp <b>*</b></label><input class="form-control" id="no_hp" name="no_hp" value="<?= $old('no_hp') ?>" placeholder="08xxxxxxxxxx" inputmode="numeric" maxlength="15" required><div class="field-hint" id="phoneHint">Masukkan angka saja, 10–15 digit.</div></div><div class="col-md-6"><label class="form-label" for="jurusan">Pilihan jurusan <b>*</b></label><select class="form-select" id="jurusan" name="jurusan" required><option value="" disabled <?= empty($submitted['jurusan']) ? 'selected' : '' ?>>Pilih jurusan</option><option value="RPL" <?= ($submitted['jurusan'] ?? '') === 'RPL' ? 'selected' : '' ?>>RPL — Rekayasa Perangkat Lunak</option><option value="TKJ" <?= ($submitted['jurusan'] ?? '') === 'TKJ' ? 'selected' : '' ?>>TKJ — Teknik Komputer &amp; Jaringan</option><option value="TSM" <?= ($submitted['jurusan'] ?? '') === 'TSM' ? 'selected' : '' ?>>TSM - Teknik Sepeda Motor</option><option value="DKV" <?= ($submitted['jurusan'] ?? '') === 'DKV' ? 'selected' : '' ?>>DKV - Desain Komunikasi Visual</option><option value="TBKR" <?= ($submitted['jurusan'] ?? '') === 'TBKR' ? 'selected' : '' ?>>TBKR - Teknik Body Kendaraan Ringan</option><option value="TAB" <?= ($submitted['jurusan'] ?? '') === 'TAB' ? 'selected' : '' ?>>TAB - Teknik Alat Berat</option><option value="TKR" <?= ($submitted['jurusan'] ?? '') === 'TKR' ? 'selected' : '' ?>>TKR - Teknik Kendaraan Ringan</option><option value="TPM" <?= ($submitted['jurusan'] ?? '') === 'TPM' ? 'selected' : '' ?>>TPM - Teknik Pemesinan</option><option value="TPL" <?= ($submitted['jurusan'] ?? '') === 'TPL' ? 'selected' : '' ?>>TPL - Teknik Pengelasan</option></select><div class="field-hint" id="majorHint">Pilih jurusan yang paling kamu minati.</div></div></div></div>
    <div class="form-footer"><span><b>*</b> Wajib diisi</span><button class="btn btn-primary btn-submit" type="submit">Periksa pendaftaran <span class="arrow">↗</span></button></div>
  </form>
<?php endif; ?>
</div></div></div></section>

</main>
<footer class="site-footer"><div class="container"><div class="footer-top"><a class="navbar-brand d-flex align-items-center gap-2" href="#beranda"><img class="school-logo" src="assets/images/logo-smk-pgri2.jpg" alt="Logo SMK PGRI 2 Ponorogo"><span class="brand-name">SMK PGRI 2<small>PONOROGO</small></span></a><span>Tempat ide tumbuh menjadi karya.</span><a href="#beranda" class="back-top">Kembali ke atas ↑</a></div><div class="footer-bottom"><span>© 2026 SMK PGRI 2 Ponorogo</span><span>PENERIMAAN PESERTA DIDIK BARU</span></div></div></footer>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content confirm-modal"><div class="modal-header"><div><span class="form-step-label">SATU LANGKAH LAGI</span><h2 class="modal-title" id="confirmTitle">Periksa datamu.</h2></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body"><p class="confirm-intro">Pastikan informasi berikut sudah benar sebelum dikirim.</p><dl class="summary-list" id="summaryList"></dl><div class="confirm-note">Data akan disimpan sebagai pendaftaran resmi PPDB.</div></div><div class="modal-footer"><button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">Kembali periksa</button><button class="btn btn-primary" type="button" id="confirmSubmit">Ya, kirim pendaftaran <span class="arrow">↗</span></button></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="assets/js/app.js"></script>
</body></html>


