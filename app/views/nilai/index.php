<?php
$pageKicker = 'Akademik · Penilaian';
$pageSubtitle = 'Kelola nilai tugas, UTS, UAS, dan praktik siswa.';
$pageActions = '<a href="' . e(route('nilai/create')) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-plus-lg me-1"></i> Tambah Nilai</a>';

$tahunAjaran = config('academic_year');
$semester = config('semester');
$pageTotal = (int) $meta['total'];
$pageSum = 0.0;
$pageCount = 0;
foreach ($nilai as $row) {
    $pageSum += (float) $row['nilai'];
    $pageCount++;
}
$pageAvg = $pageCount > 0 ? round($pageSum / $pageCount, 2) : 0.0;
?>
<div class="registry">

    <section class="reg-hero mb-4" aria-labelledby="regNilaiGreeting">
        <div class="reg-hero-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Akademik Penilaian &middot; TA <?= e($tahunAjaran) ?> &middot; <?= e($semester) ?>
            </span>
            <h2 id="regNilaiGreeting">Buku nilai <em>akademik</em>.</h2>
            <p>
                Terdapat <strong><?= e(number_format($pageTotal, 0, ',', '.')) ?></strong> entri nilai tercatat.
                Filter berdasarkan kelas, mapel, jenis, semester, dan tahun ajaran untuk menelusuri data.
            </p>
            <div class="reg-hero-actions">
                <a class="reg-btn reg-btn-gold" href="<?= e(route('nilai/create')) ?>">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Input nilai baru
                </a>
                <a class="reg-btn reg-btn-ghost" href="<?= e(route('laporan')) ?>">
                    <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Unduh laporan
                </a>
            </div>
        </div>
        <div class="reg-hero-stats">
            <div class="reg-stat">
                <span>Total entri</span>
                <strong><?= e(number_format($pageTotal, 0, ',', '.')) ?></strong>
                <small>Seluruh data</small>
            </div>
            <div class="reg-stat">
                <span>Rata-rata halaman</span>
                <strong><?= e(angka($pageAvg)) ?></strong>
                <small><?= e(number_format($pageCount, 0, ',', '.')) ?> baris</small>
            </div>
            <div class="reg-stat">
                <span>Predikat A</span>
                <strong>
                    <?php
                    $countA = 0;
                    foreach ($nilai as $row) {
                        if ((float) $row['nilai'] >= 90) {
                            $countA++;
                        }
                    }
                    echo e(number_format($countA, 0, ',', '.'));
                    ?>
                </strong>
                <small>Pada halaman ini</small>
            </div>
            <div class="reg-stat">
                <span>Jenis penilaian</span>
                <strong>4</strong>
                <small>Tugas, UTS, UAS, Praktik</small>
            </div>
        </div>
    </section>

    <div class="reg-toolbar">
        <form method="get" action="<?= e(route('nilai')) ?>" class="reg-filter-grid" style="grid-template-columns: minmax(0,1.5fr) repeat(2,minmax(120px,1fr)) minmax(100px,.8fr) minmax(90px,.7fr) minmax(110px,.9fr) auto;">
            <input type="hidden" name="page" value="nilai">
            <div class="reg-field reg-field-search">
                <label for="q">Pencarian</label>
                <div class="reg-input-icon">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" class="form-control" id="q" name="q"
                           value="<?= e($filters['q']) ?>" placeholder="Nama atau NIS siswa">
                </div>
            </div>
            <div class="reg-field">
                <label for="kelas_id">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua</option>
                    <?php foreach ($kelasOptions as $kelas): ?>
                        <option value="<?= (int) $kelas['id'] ?>"<?= selected($filters['kelas_id'], $kelas['id']) ?>>
                            <?= e($kelas['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-field">
                <label for="mapel_id">Mapel</label>
                <select class="form-select" id="mapel_id" name="mapel_id">
                    <option value="">Semua</option>
                    <?php foreach ($mapelOptions as $mapel): ?>
                        <option value="<?= (int) $mapel['id'] ?>"<?= selected($filters['mapel_id'], $mapel['id']) ?>>
                            <?= e($mapel['nama_mapel']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-field">
                <label for="jenis_nilai">Jenis</label>
                <select class="form-select" id="jenis_nilai" name="jenis_nilai">
                    <option value="">Semua</option>
                    <?php foreach (['Tugas', 'UTS', 'UAS', 'Praktik'] as $jenis): ?>
                        <option value="<?= e($jenis) ?>"<?= selected($filters['jenis_nilai'], $jenis) ?>><?= e($jenis) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-field">
                <label for="semester">Semester</label>
                <select class="form-select" id="semester" name="semester">
                    <option value="">Semua</option>
                    <option value="Ganjil"<?= selected($filters['semester'], 'Ganjil') ?>>Ganjil</option>
                    <option value="Genap"<?= selected($filters['semester'], 'Genap') ?>>Genap</option>
                </select>
            </div>
            <div class="reg-field">
                <label for="tahun_ajaran">Tahun Ajaran</label>
                <select class="form-select" id="tahun_ajaran" name="tahun_ajaran">
                    <option value="">Semua</option>
                    <?php foreach ($tahunList as $tahun): ?>
                        <option value="<?= e($tahun) ?>"<?= selected($filters['tahun_ajaran'], $tahun) ?>><?= e($tahun) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-filter-actions" style="grid-column:1 / -1;">
                <button type="submit" class="reg-btn reg-btn-gold">
                    <i class="bi bi-search" aria-hidden="true"></i> Terapkan Filter
                </button>
                <a href="<?= e(route('nilai')) ?>" class="reg-btn reg-btn-outline">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <section class="reg-sheet" aria-labelledby="regNilaiListTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">01 &mdash; Buku Nilai</span>
                <h3 id="regNilaiListTitle">Daftar Nilai</h3>
            </div>
            <span class="reg-count"><?= (int) $meta['total'] ?> data ditemukan</span>
        </header>

        <div class="table-responsive reg-table-wrap">
            <table class="reg-table">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis</th>
                        <th>Semester</th>
                        <th class="text-center">Nilai</th>
                        <th class="text-center">Predikat</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($nilai)): ?>
                        <tr>
                            <td colspan="9">
                                <div class="reg-empty">
                                    <i class="bi bi-clipboard-x" aria-hidden="true"></i>
                                    <strong>Tidak ada data nilai</strong>
                                    <span>Ubah filter atau tambahkan nilai baru.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($nilai as $index => $row):
                            $score = (float) $row['nilai'];
                            $sClass = predikat_class($score);
                        ?>
                            <tr>
                                <td class="reg-row-no"><?= (int) $meta['from'] + $index ?></td>
                                <td>
                                    <div class="reg-person-name"><?= e($row['nama_siswa']) ?></div>
                                    <div class="reg-person-meta">NIS <?= e($row['nis']) ?></div>
                                </td>
                                <td><?= e($row['nama_kelas'] ?: '-') ?></td>
                                <td>
                                    <div class="reg-person-name"><?= e($row['nama_mapel']) ?></div>
                                    <div class="reg-person-meta"><?= e($row['kode_mapel']) ?></div>
                                </td>
                                <td><span class="reg-badge reg-badge-kelas"><?= e($row['jenis_nilai']) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= e($row['semester']) ?></div>
                                    <div class="small text-muted"><?= e($row['tahun_ajaran']) ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="reg-score-chip is-<?= e($sClass) ?>"><?= e(angka($score)) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="reg-pred-badge is-<?= e($sClass) ?>"><?= e(predikat($score)) ?></span>
                                </td>
                                <td class="text-end">
                                    <div class="reg-actions">
                                        <a href="<?= e(route('nilai/edit', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Edit nilai">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                        <form method="post" action="<?= e(route('nilai/delete', ['id' => $row['id']])) ?>"
                                              class="d-inline form-delete"
                                              data-name="nilai <?= e($row['nama_mapel']) ?> (<?= e($row['jenis_nilai']) ?>) milik <?= e($row['nama_siswa']) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="reg-icon-btn is-danger" title="Hapus nilai">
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

        <?php $pageRoute = 'nilai'; ?>
        <?php require BASE_PATH . '/app/views/partials/table-footer.php'; ?>
    </section>

</div>
