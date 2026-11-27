<?php
$errorMessage = isset($message) && $message !== ''
    ? $message
    : 'Halaman yang Anda cari tidak ditemukan atau sudah dipindahkan.';
?>
<div class="empty-state py-4">
    <div class="display-4 fw-bold text-primary mb-2">404</div>
    <h2 class="h4 fw-bold mb-2">Halaman Tidak Ditemukan</h2>
    <p class="mb-4"><?= e($errorMessage) ?></p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
        <a href="<?= e(route('dashboard')) ?>" class="btn btn-primary">
            <i class="bi bi-grid-1x2-fill me-1"></i> Kembali ke Dashboard
        </a>
        <a href="javascript:history.back()" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i> Halaman Sebelumnya
        </a>
    </div>
</div>
