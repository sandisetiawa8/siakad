<?php
$pageKicker = 'Akademik · Penilaian Baru';
$pageSubtitle = 'Tambahkan nilai siswa untuk mata pelajaran tertentu.';
$pageActions = '<a href="' . e(route('nilai')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('nilai/store');
$submitLabel = 'Simpan Nilai';
$nilai = [];

require __DIR__ . '/_form.php';
