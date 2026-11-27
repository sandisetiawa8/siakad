<?php
/** @var string $content */
$user = \App\Core\Auth::user() ?? ['nama' => 'Administrator', 'username' => 'admin', 'role' => 'admin'];
$pageTitle = isset($title) && $title !== '' ? $title : 'Dashboard';
$roleLabel = ($user['role'] ?? 'admin') === 'admin' ? 'Administrator' : ucfirst((string) $user['role']);
$pageSection = explode('/', current_page())[0];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1220">
    <title><?= e($pageTitle) ?> — <?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="app-body page-<?= e($pageSection) ?>">

<div class="app-shell">
    <?php require BASE_PATH . '/app/views/partials/sidebar.php'; ?>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-main">
        <?php require BASE_PATH . '/app/views/partials/navbar.php'; ?>

        <main class="app-content">
            <div class="page-head">
                <div>
                    <?php if (!empty($pageKicker)): ?>
                        <span class="page-kicker"><?= e($pageKicker) ?></span>
                    <?php endif; ?>
                    <h1><?= e($pageTitle) ?></h1>
                    <?php if (!empty($pageSubtitle)): ?>
                        <p><?= e($pageSubtitle) ?></p>
                    <?php endif; ?>
                </div>
                <?php if (!empty($pageActions)): ?>
                    <div class="page-actions"><?= $pageActions ?></div>
                <?php endif; ?>
            </div>

            <?php require BASE_PATH . '/app/views/partials/flash.php'; ?>

            <?= $content ?>
        </main>

        <footer class="app-footer">
            <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> — <?= e(APP_SCHOOL) ?></span>
            <span class="text-muted">PHP <?= e(PHP_VERSION) ?></span>
        </footer>
    </div>
</div>

<?php require BASE_PATH . '/app/views/partials/confirm-modal.php'; ?>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('vendor/chart.js/chart.umd.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php if (!empty($inlineScript)): ?>
    <?= $inlineScript ?>
<?php endif; ?>
</body>
</html>
