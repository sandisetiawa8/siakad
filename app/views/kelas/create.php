<?php
$pageKicker = 'Rombongan Belajar · Pendaftaran';
$pageSubtitle = 'Tambahkan rombongan belajar baru.';
$pageActions = '<a href="' . e(route('kelas')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('kelas/store');
$submitLabel = 'Simpan Kelas';
$kelas = [];

require __DIR__ . '/_form.php';
