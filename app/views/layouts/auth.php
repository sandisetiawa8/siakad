<?php
/** @var string $content */
$pageTitle = isset($title) && $title !== '' ? $title : 'Login';
$appConfig = $GLOBALS['app_config'] ?? [];
$academicYear = trim((string) ($appConfig['academic_year'] ?? ''));
$semester = trim((string) ($appConfig['semester'] ?? ''));
$period = trim($academicYear . ($semester !== '' ? ' · ' . $semester : ''));
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a1522">
    <title><?= e($pageTitle) ?> — <?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="auth-body">

<main class="auth-shell">
    <section class="auth-showcase" aria-label="Tentang <?= e(APP_SHORT_NAME) ?>">
        <div class="auth-showcase-inner">
            <a class="auth-brand" href="<?= e(route('login')) ?>">
                <span class="auth-logo" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                <span>
                    <span class="auth-brand-title"><?= e(APP_SHORT_NAME) ?></span>
                    <span class="auth-brand-sub">Administrasi Sekolah</span>
                </span>
            </a>

            <div class="auth-showcase-copy">
                <span class="auth-eyebrow">
                    <span class="auth-eyebrow-dot" aria-hidden="true"></span>
                    Sistem informasi akademik
                </span>
                <h1 class="auth-showcase-title">Satu panel untuk <em>data akademik</em> sekolah.</h1>
                <p>Kelola data siswa, guru, kelas, mata pelajaran, nilai, dan laporan dalam satu tempat yang rapi.</p>
            </div>

            <ul class="auth-features">
                <li>
                    <span class="auth-feature-icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                    <span class="auth-feature-text">
                        <strong>Data terpadu</strong>
                        <span>Siswa, guru, kelas, dan mata pelajaran.</span>
                    </span>
                </li>
                <li>
                    <span class="auth-feature-icon" aria-hidden="true"><i class="bi bi-clipboard2-data"></i></span>
                    <span class="auth-feature-text">
                        <strong>Nilai terukur</strong>
                        <span>Input nilai dan rekap capaian per kelas.</span>
                    </span>
                </li>
                <li>
                    <span class="auth-feature-icon" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
                    <span class="auth-feature-text">
                        <strong>Laporan siap cetak</strong>
                        <span>Susun laporan akademik dalam beberapa langkah.</span>
                    </span>
                </li>
            </ul>

            <div class="auth-showcase-foot">
                <div>
                    <span class="auth-foot-label">Tahun ajaran</span>
                    <strong><?= e($period !== '' ? $period : '—') ?></strong>
                </div>
                <div>
                    <span class="auth-foot-label">Institusi</span>
                    <strong><?= e(APP_SCHOOL) ?></strong>
                </div>
            </div>
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-panel-inner">
            <div class="auth-card">
                <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>
                <?= $content ?>
            </div>

            <p class="auth-footer">
                &copy; <?= date('Y') ?> <?= e(APP_SCHOOL) ?>
                <span class="auth-footer-sub">Sistem Informasi Administrasi Sekolah</span>
            </p>
        </div>
    </section>
</main>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
