<?php
$numericLetters = $report['number_cols'];
$totalRows = count($report['rows']);
$fontSize = count($report['headings']) > 8 ? '7.6px' : '8.6px';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= e($report['title']) ?></title>
    <style>
        @page { margin: 26px 28px 30px 28px; }
        * { box-sizing: border-box; }
        body { font-family: "DejaVu Sans", Arial, Helvetica, sans-serif; color: #111827; font-size: <?= $fontSize ?>; margin: 0; }
        .header { border-bottom: 3px double #1e3a8a; padding-bottom: 8px; margin-bottom: 12px; }
        .school { text-align: center; }
        .school h1 { font-size: 15px; margin: 0; letter-spacing: .04em; text-transform: uppercase; color: #1e3a8a; }
        .school p { margin: 2px 0 0; font-size: 8px; color: #475569; }
        .doc-title { text-align: center; margin: 14px 0 2px; }
        .doc-title h2 { font-size: 12px; margin: 0; text-transform: uppercase; letter-spacing: .03em; }
        .doc-title p { margin: 3px 0 0; font-size: 8px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { background: #1d4ed8; color: #ffffff; font-size: 7.4px; text-align: left; padding: 5px 4px; border: 1px solid #1e40af; }
        td { border: 1px solid #cbd5e1; padding: 4px; vertical-align: top; font-size: <?= $fontSize ?>; }
        tbody tr:nth-child(even) td { background: #f1f5f9; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .meta { display: flex; justify-content: space-between; font-size: 7.5px; color: #64748b; margin-top: 6px; }
        .signature { margin-top: 22px; page-break-inside: avoid; }
        .signature table { width: auto; margin: 0 0 0 auto; border: 0; }
        .signature td { border: 0; padding: 2px 0; text-align: center; font-size: 8.5px; background: transparent !important; }
        .signature .space { height: 46px; }
        .signature .name { font-weight: bold; text-decoration: underline; }
        .toolbar { position: fixed; top: 10px; right: 10px; z-index: 99; }
        .toolbar button { background: #1d4ed8; color: #fff; border: 0; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 12px; margin-left: 4px; }
        .toolbar button.secondary { background: #e2e8f0; color: #1e293b; }
        @media print { .toolbar { display: none; } body { margin: 0; } }
    </style>
</head>
<body>

<?php if (!empty($autoPrint)): ?>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <button type="button" class="secondary" onclick="window.close()">Tutup</button>
    </div>
<?php endif; ?>

<div class="header">
    <div class="school">
        <h1><?= e(config('school_name')) ?></h1>
        <p><?= e(config('school_address')) ?></p>
        <p>Telp. <?= e(config('school_phone')) ?> · Email: <?= e(config('school_email')) ?></p>
    </div>
</div>

<div class="doc-title">
    <h2><?= e($report['title']) ?></h2>
    <p><?= e($report['subtitle']) ?></p>
</div>

<table>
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
        <?php if ($totalRows === 0): ?>
            <tr>
                <td colspan="<?= count($report['headings']) ?>" class="text-center">
                    Tidak ada data yang sesuai dengan filter.
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($report['rows'] as $row): ?>
                <tr>
                    <?php foreach (array_values($row) as $index => $value): ?>
                        <?php $letter = chr(65 + $index); ?>
                        <td class="<?= in_array($letter, $numericLetters, true) ? 'text-end' : '' ?>">
                            <?= e($value === null || $value === '' ? '-' : $value) ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="meta">
    <span>Jumlah data: <?= $totalRows ?></span>
    <span>Dicetak: <?= e($printedAt) ?></span>
</div>

<div class="signature">
    <table>
        <tr><td>Nusantara, <?= e($printedAt) ?></td></tr>
        <tr><td>Kepala Sekolah</td></tr>
        <tr><td class="space"></td></tr>
        <tr><td class="name"><?= e(config('headmaster')) ?></td></tr>
        <tr><td>NIP. 197501012000031001</td></tr>
    </table>
</div>

<?php if (!empty($autoPrint)): ?>
    <script>
        window.addEventListener("load", function () {
            window.setTimeout(function () { window.print(); }, 400);
        });
    </script>
<?php endif; ?>
</body>
</html>
