<?php
$pageKicker = 'Buku Induk · Perubahan Data';
$pageSubtitle = 'Perbarui data siswa: ' . $siswa['nama'];
$pageActions = '<a href="' . e(route('siswa/show', ['id' => $siswa['id']])) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-eye me-1"></i> Detail</a>'
    . '<a href="' . e(route('siswa')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('siswa/update', ['id' => $siswa['id']]);
$submitLabel = 'Perbarui Siswa';

require __DIR__ . '/_form.php';
