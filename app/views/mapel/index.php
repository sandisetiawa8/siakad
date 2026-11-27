<?php
$pageKicker = 'Kurikulum · Mata Pelajaran';
$pageSubtitle = 'Kelola mata pelajaran, KKM, dan guru pengampu.';
$pageActions = '<a href="' . e(route('mapel/create')) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-plus-lg me-1"></i> Tambah Mapel</a>';

$tahunAjaran = config('academic_year');
$semester = config('semester');
$totalNilai = 0;
$withGuru = 0;
foreach ($mapel as $row) {
    $totalNilai += (int) ($row['jumlah_nilai'] ?? 0);
    if (!empty($row['guru_pengampu'])) {
        $withGuru++;
    }
}
?>
<div class="registry">

    <section class="reg-hero mb-4" aria-labelledby="regMapelGreeting">
        <div class="reg-hero-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Kurikulum &middot; TA <?= e($tahunAjaran) ?> &middot; <?= e($semester) ?>
            </span>
            <h2 id="regMapelGreeting">Katalog <em>mata pelajaran</em>.</h2>
            <p>
                Terdapat <strong><?= e(number_format((int) $meta['total'], 0, ',', '.')) ?></strong> mata pelajaran
                terdaftar dengan <?= e(number_format($totalNilai, 0, ',', '.')) ?> entri nilai.
                Tetapkan guru pengampu pada setiap mapel agar penilaian dapat dilakukan.
            </p>
            <div class="reg-hero-actions">
                <a class="reg-btn reg-btn-gold" href="<?= e(route('mapel/create')) ?>">
                    <i class="bi bi-journal-plus" aria-hidden="true"></i> Tambah mapel baru
                </a>
                <a class="reg-btn reg-btn-ghost" href="<?= e(route('laporan')) ?>">
                    <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Unduh laporan
                </a>
            </div>
        </div>
        <div class="reg-hero-stats">
            <div class="reg-stat">
                <span>Total mapel</span>
                <strong><?= e(number_format((int) $meta['total'], 0, ',', '.')) ?></strong>
                <small>Mata pelajaran</small>
            </div>
            <div class="reg-stat">
                <span>Entri nilai</span>
                <strong><?= e(number_format($totalNilai, 0, ',', '.')) ?></strong>
                <small>Pada halaman ini</small>
            </div>
            <div class="reg-stat">
                <span>Pengampu</span>
                <strong><?= e(number_format($withGuru, 0, ',', '.')) ?></strong>
                <small>Sudah ditetapkan</small>
            </div>
            <div class="reg-stat">
                <span>Kelompok</span>
                <strong><?= e(number_format(count($kelompokList), 0, ',', '.')) ?></strong>
                <small>Kelompok mapel</small>
            </div>
        </div>
    </section>

    <div class="reg-toolbar">
        <form method="get" action="<?= e(route('mapel')) ?>" class="reg-filter-grid" style="grid-template-columns: minmax(0,2.2fr) minmax(150px,1fr) auto;">
            <input type="hidden" name="page" value="mapel">
            <div class="reg-field reg-field-search">
                <label for="q">Pencarian Mapel</label>
                <div class="reg-input-icon">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" class="form-control" id="q" name="q"
                           value="<?= e($filters['q']) ?>" placeholder="Kode, nama mapel, atau guru">
                </div>
            </div>
            <div class="reg-field">
                <label for="kelompok">Kelompok</label>
                <select class="form-select" id="kelompok" name="kelompok">
                    <option value="">Semua kelompok</option>
                    <?php foreach ($kelompokList as $kelompok): ?>
                        <option value="<?= e($kelompok) ?>"<?= selected($filters['kelompok'], $kelompok) ?>>
                            <?= e($kelompok) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-filter-actions">
                <button type="submit" class="reg-btn reg-btn-gold flex-fill">
                    <i class="bi bi-search" aria-hidden="true"></i> Cari
                </button>
                <a href="<?= e(route('mapel')) ?>" class="reg-btn reg-btn-outline" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Reset</span>
                </a>
            </div>
        </form>
    </div>

    <section class="reg-sheet" aria-labelledby="regMapelListTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">01 &mdash; Katalog</span>
                <h3 id="regMapelListTitle">Daftar Mata Pelajaran</h3>
            </div>
            <span class="reg-count"><?= (int) $meta['total'] ?> data ditemukan</span>
        </header>

        <div class="table-responsive reg-table-wrap">
            <table class="reg-table">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelompok</th>
                        <th class="text-center">KKM</th>
                        <th>Guru Pengampu</th>
                        <th class="text-center">Entri Nilai</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mapel)): ?>
                        <tr>
                            <td colspan="8">
                                <div class="reg-empty">
                                    <i class="bi bi-journal-x" aria-hidden="true"></i>
                                    <strong>Tidak ada data mata pelajaran</strong>
                                    <span>Ubah parameter pencarian atau tambahkan mapel baru.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mapel as $index => $row): ?>
                            <tr>
                                <td class="reg-row-no"><?= (int) $meta['from'] + $index ?></td>
                                <td>
                                    <span class="reg-badge reg-badge-kelas"><?= e($row['kode']) ?></span>
                                </td>
                                <td>
                                    <div class="reg-person-name"><?= e($row['nama_mapel']) ?></div>
                                </td>
                                <td><?= e($row['kelompok']) ?></td>
                                <td class="text-center fw-semibold"><?= (int) $row['kkm'] ?></td>
                                <td>
                                    <?php if ($row['guru_pengampu']): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="reg-monogram" style="width:28px;height:28px;font-size:0.62rem;" aria-hidden="true">
                                                <?= e(inisial($row['guru_pengampu'])) ?>
                                            </span>
                                            <span class="fw-semibold"><?= e($row['guru_pengampu']) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">&mdash; Belum ditentukan &mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="reg-badge reg-badge-kelas"><?= (int) $row['jumlah_nilai'] ?></span>
                                </td>
                                <td class="text-end">
                                    <div class="reg-actions">
                                        <a href="<?= e(route('mapel/edit', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Edit mapel">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                        <form method="post" action="<?= e(route('mapel/delete', ['id' => $row['id']])) ?>"
                                              class="d-inline form-delete" data-name="<?= e($row['nama_mapel']) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="reg-icon-btn is-danger" title="Hapus mapel">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php $pageRoute = 'mapel'; ?>
        <?php require BASE_PATH . '/app/views/partials/table-footer.php'; ?>
    </section>

</div>
