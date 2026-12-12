<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validate_registration(array $data): array
{
    $errors = [];
    $required = ['nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'asal_sekolah', 'no_hp', 'jurusan'];
    foreach ($required as $field) {
        if (($data[$field] ?? '') === '') $errors[$field] = 'Semua kolom wajib diisi.';
    }
    if (!preg_match('/^\d{10}$/', $data['nisn'] ?? '')) $errors['nisn'] = 'NISN harus terdiri dari tepat 10 digit angka.';
    if (!preg_match('/^\d{10,15}$/', $data['no_hp'] ?? '')) $errors['no_hp'] = 'Nomor HP harus terdiri dari 10–15 digit angka.';
    if (!in_array($data['jenis_kelamin'] ?? '', ['Laki-laki', 'Perempuan'], true)) $errors['jenis_kelamin'] = 'Pilih jenis kelamin yang tersedia.';
    if (!in_array($data['jurusan'] ?? '', ['RPL', 'TKJ', 'TSM', 'DKV', 'TBKR', 'TAB', 'TKR', 'TPM', 'TPL'], true)) $errors['jurusan'] = 'Pilih jurusan yang tersedia.';
    $date = DateTime::createFromFormat('Y-m-d', $data['tanggal_lahir'] ?? '');
    if (!$date || $date->format('Y-m-d') !== ($data['tanggal_lahir'] ?? '') || $date > new DateTime('today')) $errors['tanggal_lahir'] = 'Tanggal lahir tidak valid.';
    if (mb_strlen($data['nama_lengkap'] ?? '') > 100 || mb_strlen($data['tempat_lahir'] ?? '') > 50 || mb_strlen($data['asal_sekolah'] ?? '') > 100) $errors['_global'] = 'Panjang data melebihi batas yang ditentukan.';
    return $errors;
}
