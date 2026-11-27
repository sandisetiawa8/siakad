<?php
$flashMessages = \App\Core\Flash::messages();
$flashIcons = [
    'success' => 'check-circle-fill',
    'danger'  => 'exclamation-octagon-fill',
    'warning' => 'exclamation-triangle-fill',
    'info'    => 'info-circle-fill',
];
?>
<?php foreach ($flashMessages as $message): ?>
    <?php
    $type = in_array($message['type'], ['success', 'danger', 'warning', 'info'], true) ? $message['type'] : 'info';
    $icon = $flashIcons[$type] ?? 'info-circle-fill';
    ?>
    <div class="alert alert-<?= e($type) ?> alert-dismissible fade show alert-auto-dismiss" role="alert">
        <i class="bi bi-<?= e($icon) ?> me-2"></i><?= e($message['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endforeach; ?>
