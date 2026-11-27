<?php
$pageKicker = 'Rombongan Belajar';
$pageSubtitle = 'Kelola rombongan belajar, wali kelas, dan tahun ajaran.';
$pageActions = '<a href="' . e(route('kelas/create')) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-plus-lg me-1"></i> Tambah Kelas</a>';

$stats = $stats ?? ['total' => 0, 'siswa' => 0, 'aktif' => 0, 'tanpa_wali' => 0, 'tahun' => 0];
$tahunAjaran = config('academic_year');
$semester = config('semester');
?>
<div class="registry">

    <section class="reg-hero mb-4" aria-labelledby="regKelasGreeting">
        <div class="reg-hero-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Rombongan Belajar &middot; TA <?= e($tahunAjaran) ?> &middot; <?= e($semester) ?>
            </span>
            <h2 id="regKelasGreeting">Registri <em>rombongan belajar</em>.</h2>
            <p>
                Terdapat <strong><?= e(number_format($stats['total'], 0, ',', '.')) ?></strong> kelas pada
                <?= e(number_format($stats['tahun'], 0, ',', '.')) ?> tahun ajaran, menampung
                <?= e(number_format($stats['siswa'], 0, ',', '.')) ?> siswa
                (<?= e(number_format($stats['aktif'], 0, ',', '.')) ?> aktif).
            </p>
            <div class="reg-hero-actions">
                <a class="reg-btn reg-btn-gold" href="<?= e(route('kelas/create')) ?>">
                    <i class="bi bi-building-add" aria-hidden="true"></i> Tambah kelas baru
                </a>
                <a class="reg-btn reg-btn-ghost" href="<?= e(route('laporan')) ?>">
                    <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Unduh laporan
                </a>
            </div>
        </div>
        <div class="reg-hero-stats">
            <div class="reg-stat">
                <span>Total kelas</span>
                <strong><?= e(number_format($stats['total'], 0, ',', '.')) ?></strong>
                <small>Rombongan belajar</small>
            </div>
            <div class="reg-stat">
                <span>Siswa</span>
                <strong><?= e(number_format($stats['siswa'], 0, ',', '.')) ?></strong>
                <small><?= e(number_format($stats['aktif'], 0, ',', '.')) ?> aktif</small>
            </div>
            <div class="reg-stat">
                <span>Tahun ajaran</span>
                <strong><?= e(number_format($stats['tahun'], 0, ',', '.')) ?></strong>
                <small>Periode tercatat</small>
            </div>
            <div class="reg-stat">
                <span>Tanpa wali</span>
                <strong><?= e(number_format($stats['tanpa_wali'], 0, ',', '.')) ?></strong>
                <small>Belum ditugaskan</small>
            </div>
        </div>
    </section>

    <div class="reg-toolbar">
        <form method="get" action="<?= e(route('kelas')) ?>" class="reg-filter-grid" style="grid-template-columns: minmax(0,2.4fr) minmax(150px,1fr) auto;">
            <input type="hidden" name="page" value="kelas">
            <div class="reg-field reg-field-search">
                <label for="q">Pencarian Kelas</label>
                <div class="reg-input-icon">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" class="form-control" id="q" name="q"
                           value="<?= e($filters['q']) ?>" placeholder="Nama kelas, jurusan, atau wali kelas">
                </div>
            </div>
            <div class="reg-field">
                <label for="tahun_ajaran">Tahun Ajaran</label>
                <select class="form-select" id="tahun_ajaran" name="tahun_ajaran">
                    <option value="">Semua tahun</option>
                    <?php foreach ($tahunList as $tahun): ?>
                        <option value="<?= e($tahun) ?>"<?= selected($filters['tahun_ajaran'], $tahun) ?>>
                            <?= e($tahun) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-filter-actions">
                <button type="submit" class="reg-btn reg-btn-gold flex-fill">
                    <i class="bi bi-search" aria-hidden="true"></i> Cari
                </button>
                <a href="<?= e(route('kelas')) ?>" class="reg-btn reg-btn-outline" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Reset</span>
                </a>
            </div>
        </form>
    </div>

    <section class="reg-sheet" aria-labelledby="regKelasListTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">01 &mdash; Rombel</span>
                <h3 id="regKelasListTitle">Daftar Kelas</h3>
            </div>
            <span class="reg-count"><?= (int) $meta['total'] ?> data ditemukan</span>
        </header>

        <div class="table-responsive reg-table-wrap">
            <table class="reg-table">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th class="text-center">Jumlah Siswa</th>
                        <th>Tahun Ajaran</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kelas)): ?>
                        <tr>
                            <td colspan="6">
                                <div class="reg-empty">
                                    <i class="bi bi-building" aria-hidden="true"></i>
                                    <strong>Tidak ada data kelas</strong>
                                    <span>Ubah parameter pencarian atau tambahkan kelas baru.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kelas as $index => $row): ?>
                            <tr>
                                <td class="reg-row-no"><?= (int) $meta['from'] + $index ?></td>
                                <td>
                                    <div class="reg-person">
                                        <span class="reg-monogram" style="border-radius:9px;background:#eaf0f5;color:#2f5570;" aria-hidden="true">
                                            <i class="bi bi-building"></i>
                                        </span>
                                        <div class="reg-person-main">
                                            <div class="reg-person-name"><?= e($row['nama_kelas']) ?></div>
                                            <div class="reg-person-meta">
                                                Tingkat <?= e($row['tingkat']) ?><?= $row['jurusan'] ? ' &middot; ' . e($row['jurusan']) : '' ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['wali_kelas']): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="reg-monogram" style="width:28px;height:28px;font-size:0.62rem;" aria-hidden="true">
                                                <?= e(inisial($row['wali_kelas'])) ?>
                                            </span>
                                            <span class="fw-semibold"><?= e($row['wali_kelas']) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">&mdash; Belum ditentukan &mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="reg-badge reg-badge-kelas"><?= (int) $row['jumlah_siswa'] ?> siswa</span>
                                </td>
                                <td>
                                    <span class="reg-id"><?= e($row['tahun_ajaran']) ?></span>
                                </td>
                                <td class="text-end">
                                    <div class="reg-actions">
                                        <a href="<?= e(route('kelas/show', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Detail kelas">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>
                                        <a href="<?= e(route('kelas/edit', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Edit kelas">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                        <form method="post" action="<?= e(route('kelas/delete', ['id' => $row['id']])) ?>"
                                              class="d-inline form-delete" data-name="<?= e($row['nama_kelas']) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="reg-icon-btn is-danger" title="Hapus kelas">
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

        <?php $pageRoute = 'kelas'; ?>
        <?php require BASE_PATH . '/app/views/partials/table-footer.php'; ?>
    </section>

</div>
