# PPDB SMK PGRI 2 Ponorogo

Aplikasi pendaftaran calon peserta didik berbasis PHP Native, Bootstrap, JavaScript, dan MySQL.

## Menjalankan di XAMPP

1. Letakkan folder proyek di dalam `htdocs`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin, pilih tab **Import**, lalu impor `database/db_ppdb.sql` (file ini juga membuat database dan tabel).
4. Pastikan konfigurasi MySQL lokal sesuai `app/database.php` (bawaan XAMPP: host `127.0.0.1`, user `root`, password kosong).
5. Buka `http://localhost/yanyan/` atau URL sesuai nama folder proyek.

## Fitur

- Halaman informasi PPDB dengan pilihan jurusan RPL, TKJ, TSM, DKV, TBKR, TAB, TKR, TPM, dan TPL.
- Formulir responsif, validasi JavaScript dan validasi ulang PHP.
- Ringkasan konfirmasi Bootstrap Modal sebelum pengiriman.
- Penyimpanan MySQL menggunakan PDO prepared statement dan penolakan NISN duplikat.
- Bukti pendaftaran setelah penyimpanan berhasil.
- Diagram use case, activity, dan flowchart dalam format Mermaid di folder `docs`.
- Dashboard admin untuk ringkasan pendaftaran, pencarian/status pendaftar, sebaran jurusan, dan pemantauan akun petugas (`/admin/login.php`).

## Akses dashboard admin

1. Buka `http://localhost/yanyan/admin/setup.php` untuk membuat akun admin pertama jika belum ada akun dengan peran admin.
2. Masuk melalui `http://localhost/yanyan/admin/login.php`. Dashboard menggunakan akun admin pada tabel `users`; kata sandi disimpan dalam bentuk hash.
3. Akun petugas dengan peran `operator` ditampilkan untuk pemantauan. Dashboard hanya dapat dibuka oleh akun admin.

## Dashboard petugas

- Petugas masuk melalui `http://localhost/yanyan/petugas/login.php` menggunakan akun operator.
- Admin dapat membuat akun operator melalui `http://localhost/yanyan/admin/operator.php` setelah login.
- Petugas dapat meninjau data pendaftar, mencari dan memfilter antrian, mengubah status, serta menyimpan catatan pemeriksaan.

Diagram `.mmd` dapat dibuka dengan ekstensi Mermaid atau ditempel ke editor Mermaid untuk dirender.

