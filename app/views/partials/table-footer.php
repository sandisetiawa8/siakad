<?php if (!empty($meta)): ?>
    <div class="table-footer">
        <div class="table-info">
            Menampilkan <strong><?= (int) $meta['from'] ?></strong>–<strong><?= (int) $meta['to'] ?></strong>
            dari <strong><?= (int) $meta['total'] ?></strong> data
        </div>
        <?= \App\Core\Paginator::render($meta, $pageRoute ?? current_page(), $paginationUrl ?? []) ?>
    </div>
<?php endif; ?>
