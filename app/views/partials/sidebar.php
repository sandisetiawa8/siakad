<?php
$user = \App\Core\Auth::user() ?? ['nama' => 'Administrator', 'username' => 'admin', 'role' => 'admin'];
$roleLabel = ($user['role'] ?? 'admin') === 'admin' ? 'Administrator' : ucfirst((string) $user['role']);
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i></span>
        <div class="brand-text">
            <span class="brand-title"><?= e(APP_SHORT_NAME) ?></span>
            <span class="brand-sub">Administrasi Sekolah</span>
        </div>
        <button type="button" class="btn-close btn-close-white d-lg-none ms-auto" id="sidebarClose" aria-label="Tutup menu"></button>
    </div>

    <nav class="sidebar-nav" aria-label="Navigasi utama">
        <span class="nav-label">Utama</span>
        <a class="nav-link <?= is_page('dashboard') ? 'active' : '' ?>" href="<?= e(route('dashboard')) ?>"
           <?= is_page('dashboard') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i><span>Dashboard</span>
        </a>

        <span class="nav-label">Data Master</span>
        <a class="nav-link <?= is_page('siswa') ? 'active' : '' ?>" href="<?= e(route('siswa')) ?>"
           <?= is_page('siswa') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-people-fill" aria-hidden="true"></i><span>Data Siswa</span>
        </a>
        <a class="nav-link <?= is_page('guru') ? 'active' : '' ?>" href="<?= e(route('guru')) ?>"
           <?= is_page('guru') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-person-badge-fill" aria-hidden="true"></i><span>Data Guru</span>
        </a>
        <a class="nav-link <?= is_page('kelas') ? 'active' : '' ?>" href="<?= e(route('kelas')) ?>"
           <?= is_page('kelas') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-building" aria-hidden="true"></i><span>Data Kelas</span>
        </a>
        <a class="nav-link <?= is_page('mapel') ? 'active' : '' ?>" href="<?= e(route('mapel')) ?>"
           <?= is_page('mapel') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-journal-bookmark-fill" aria-hidden="true"></i><span>Mata Pelajaran</span>
        </a>

        <span class="nav-label">Akademik</span>
        <a class="nav-link <?= is_page('nilai') ? 'active' : '' ?>" href="<?= e(route('nilai')) ?>"
           <?= is_page('nilai') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-clipboard-data-fill" aria-hidden="true"></i><span>Data Nilai</span>
        </a>
        <a class="nav-link <?= is_page('laporan') ? 'active' : '' ?>" href="<?= e(route('laporan')) ?>"
           <?= is_page('laporan') ? 'aria-current="page"' : '' ?>>
            <i class="bi bi-file-earmark-bar-graph-fill" aria-hidden="true"></i><span>Laporan PDF &amp; Excel</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-year">
            <i class="bi bi-calendar2-week" aria-hidden="true"></i>
            <div>
                <span>Tahun Ajaran</span>
                <strong><?= e(config('academic_year')) ?> &middot; <?= e(config('semester')) ?></strong>
            </div>
        </div>
        <div class="user-mini">
            <span class="avatar" aria-hidden="true"><?= e(inisial((string) $user['nama'])) ?></span>
            <div class="user-mini-text">
                <span class="user-name"><?= e($user['nama']) ?></span>
                <span class="user-role"><?= e($roleLabel) ?></span>
            </div>
        </div>
        <form method="post" action="<?= e(route('logout')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-left" aria-hidden="true"></i> Keluar
            </button>
        </form>
    </div>
</aside>
