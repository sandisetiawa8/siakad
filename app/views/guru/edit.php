<?php
$pageKicker = 'Registri · Perubahan Data';
$pageSubtitle = 'Perbarui data guru: ' . $guru['nama'];
$pageActions = '<a href="' . e(route('guru/show', ['id' => $guru['id']])) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-eye me-1"></i> Detail</a>'
    . '<a href="' . e(route('guru')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('guru/update', ['id' => $guru['id']]);
$submitLabel = 'Perbarui Guru';

require __DIR__ . '/_form.php';
