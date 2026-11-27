<?php
$user = \App\Core\Auth::user() ?? ['nama' => 'Administrator', 'username' => 'admin', 'role' => 'admin'];
$roleLabel = ($user['role'] ?? 'admin') === 'admin' ? 'Administrator' : ucfirst((string) $user['role']);
?>
<header class="topbar">
    <button type="button" class="btn btn-icon btn-light d-lg-none" id="sidebarToggle"
            aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    <span class="topbar-mobile-brand d-md-none" aria-hidden="true">
        <span class="topbar-mobile-brand-dot"></span><?= e(APP_SHORT_NAME) ?>
    </span>

    <span class="topbar-divider d-none d-md-block" aria-hidden="true"></span>

    <div class="topbar-context d-none d-md-block">
        <span class="topbar-eyebrow">Panel Administrasi</span>
        <span class="topbar-school"><?= e(APP_SCHOOL) ?></span>
        <span class="topbar-year">TA <?= e(config('academic_year')) ?> &mdash; <?= e(config('semester')) ?></span>
    </div>

    <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">
        <div class="topbar-date d-none d-sm-flex" title="<?= e(tanggal(date('Y-m-d'), true)) ?>">
            <i class="bi bi-calendar3" aria-hidden="true"></i>
            <span class="topbar-date-label d-none d-lg-inline">Hari ini</span>
            <span><?= e(tanggal(date('Y-m-d'), true)) ?></span>
        </div>

        <div class="dropdown topbar-user">
            <button class="btn user-menu" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" aria-label="Menu pengguna <?= e($user['nama']) ?>">
                <span class="avatar avatar-sm" aria-hidden="true"><?= e(inisial((string) $user['nama'])) ?></span>
                <span class="user-menu-text d-none d-md-flex">
                    <span class="user-menu-name"><?= e($user['nama']) ?></span>
                    <span class="user-menu-role"><?= e($roleLabel) ?></span>
                </span>
                <i class="bi bi-chevron-down user-menu-caret" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li class="topbar-menu-head">
                    <span class="avatar avatar-sm" aria-hidden="true"><?= e(inisial((string) $user['nama'])) ?></span>
                    <div>
                        <div class="fw-semibold"><?= e($user['nama']) ?></div>
                        <div class="small text-muted">@<?= e($user['username']) ?> &middot; <?= e($roleLabel) ?></div>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="post" action="<?= e(route('logout')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-left me-2" aria-hidden="true"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
