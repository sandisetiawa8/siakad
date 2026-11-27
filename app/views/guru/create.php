<?php
$pageKicker = 'Registri · Pendaftaran';
$pageSubtitle = 'Tambahkan data guru baru ke dalam sistem.';
$pageActions = '<a href="' . e(route('guru')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$formAction = route('guru/store');
$submitLabel = 'Simpan Guru';
$guru = [];

require __DIR__ . '/_form.php';
