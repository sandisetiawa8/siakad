<?php
$pageKicker = 'Kurikulum · Pendaftaran';
$pageSubtitle = 'Tambahkan mata pelajaran baru.';
$pageActions = '<a href="' . e(route('mapel')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('mapel/store');
$submitLabel = 'Simpan Mapel';
$mapel = [];

require __DIR__ . '/_form.php';
