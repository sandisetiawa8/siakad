<?php
$pageKicker = 'Akademik · Perbarui Nilai';
$pageSubtitle = 'Perbarui nilai: ' . $nilai['nama_siswa'] . ' — ' . $nilai['nama_mapel'];
$pageActions = '<a href="' . e(route('siswa/show', ['id' => $nilai['siswa_id']])) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-person me-1"></i> Profil Siswa</a>'
    . '<a href="' . e(route('nilai')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('nilai/update', ['id' => $nilai['id']]);
$submitLabel = 'Perbarui Nilai';

require __DIR__ . '/_form.php';
