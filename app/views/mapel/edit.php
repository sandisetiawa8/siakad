<?php
$pageKicker = 'Kurikulum · Perubahan Data';
$pageSubtitle = 'Perbarui mata pelajaran: ' . $mapel['nama_mapel'];
$pageActions = '<a href="' . e(route('mapel')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('mapel/update', ['id' => $mapel['id']]);
$submitLabel = 'Perbarui Mapel';

require __DIR__ . '/_form.php';
