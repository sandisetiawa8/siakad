<?php
$pageKicker = 'Buku Induk · Pendaftaran';
$pageSubtitle = 'Tambahkan data siswa baru ke dalam sistem.';
$pageActions = '<a href="' . e(route('siswa')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('siswa/store');
$submitLabel = 'Simpan Siswa';
$siswa = [];

require __DIR__ . '/_form.php';
