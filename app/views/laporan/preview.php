<?php
$pageKicker = 'Pelaporan · Pratinjau';
$pageSubtitle = $report['subtitle'];
$pageActions = '<a href="' . e(route('laporan')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>'
    . '<button type="button" class="btn btn-light btn-sm" onclick="window.print()">'
    . '<i class="bi bi-printer me-1"></i> Cetak</button>';

$previewRows = array_slice($report['rows'], 0, 100);
$numericLetters = $report['number_cols'];
?>
<div class="registry">
    <section class="reg-sheet" aria-labelledby="regPreviewTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">01 &mdash; Pratinjau</span>
                <h3 id="regPreviewTitle">Pratinjau <?= e($report['title']) ?></h3>
            </div>
            <span class="reg-count"><?= count($report['rows']) ?> baris data</span>
        </header>

        <div class="reg-panel-body">
            <div class="mb-3">
                <h2 class="h5 fw-bold mb-1" style="font-family:var(--reg-display);"><?= e($report['title']) ?></h2>
                <div class="text-muted small"><?= e($report['subtitle']) ?></div>
            </div>

            <?php if (empty($previewRows)): ?>
                <div class="reg-empty">
                    <i class="bi bi-inbox" aria-hidden="true"></i>
                    <strong>Tidak ada data</strong>
                    <span>Coba ubah filter laporan.</span>
                </div>
            <?php else: ?>
                <div class="table-responsive reg-table-wrap">
                    <table class="reg-table">
                        <thead>
                            <tr>
                                <?php foreach ($report['headings'] as $index => $heading): ?>
                                    <?php $letter = chr(65 + $index); ?>
                                    <th class="<?= in_array($letter, $numericLetters, true) ? 'text-end' : '' ?>">
                                        <?= e($heading) ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($previewRows as $row): ?>
                                <tr>
                                    <?php foreach (array_values($row) as $index => $value): ?>
                                        <?php $letter = chr(65 + $index); ?>
                                        <td class="<?= in_array($letter, $numericLetters, true) ? 'text-end' : '' ?>">
                                            <?= e($value === null ? '-' : $value) ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (count($report['rows']) > 100): ?>
                    <div class="reg-aside-note mt-3">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <p>Pratinjau dibatasi 100 baris pertama. Unduh laporan untuk melihat seluruh
                            <?= count($report['rows']) ?> baris data.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="reg-form-actions">
            <form method="post" action="<?= e(route('laporan/export')) ?>" class="d-flex flex-wrap gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="jenis" value="<?= e($report['type']) ?>">
                <?php foreach ($filters as $key => $value): ?>
                    <?php if ($value !== '' && $value !== 0 && $value !== null): ?>
                        <input type="hidden" name="<?= e($key) ?>" value="<?= e((string) $value) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="submit" class="reg-btn reg-btn-danger btn-sm" name="format" value="pdf">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Unduh PDF
                </button>
                <button type="submit" class="reg-btn reg-btn-gold btn-sm" name="format" value="excel">
                    <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Unduh Excel
                </button>
            </form>
        </div>
    </section>
</div>
