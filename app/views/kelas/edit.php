<?php
$pageKicker = 'Rombongan Belajar · Perubahan Data';
$pageSubtitle = 'Perbarui data kelas: ' . $kelas['nama_kelas'];
$pageActions = '<a href="' . e(route('kelas/show', ['id' => $kelas['id']])) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-eye me-1"></i> Detail</a>'
    . '<a href="' . e(route('kelas')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('kelas/update', ['id' => $kelas['id']]);
$submitLabel = 'Perbarui Kelas';

require __DIR__ . '/_form.php';
