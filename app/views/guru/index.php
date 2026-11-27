<?php
$pageKicker = 'Registri · Kepegawaian';
$pageSubtitle = 'Kelola data guru, wali kelas, dan pengampu mata pelajaran.';
$pageActions = '<a href="' . e(route('guru/create')) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-plus-lg me-1"></i> Tambah Guru</a>';

$stats = $stats ?? ['total' => 0, 'aktif' => 0, 'nonaktif' => 0, 'mapel' => 0, 'wali' => 0];
$tahunAjaran = config('academic_year');
$semester = config('semester');
?>
<div class="registry">

    <section class="reg-hero mb-4" aria-labelledby="regGuruGreeting">
        <div class="reg-hero-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Registri Kepegawaian &middot; TA <?= e($tahunAjaran) ?> &middot; <?= e($semester) ?>
            </span>
            <h2 id="regGuruGreeting">Registri tenaga <em>pendidik</em>.</h2>
            <p>
                Terdapat <strong><?= e(number_format($stats['aktif'], 0, ',', '.')) ?></strong> guru aktif
                dari total <?= e(number_format($stats['total'], 0, ',', '.')) ?> guru terdaftar, mengampu
                <?= e(number_format($stats['mapel'], 0, ',', '.')) ?> mata pelajaran dan memegang
                <?= e(number_format($stats['wali'], 0, ',', '.')) ?> kelas sebagai wali.
            </p>
            <div class="reg-hero-actions">
                <a class="reg-btn reg-btn-gold" href="<?= e(route('guru/create')) ?>">
                    <i class="bi bi-person-plus" aria-hidden="true"></i> Tambah guru baru
                </a>
                <a class="reg-btn reg-btn-ghost" href="<?= e(route('laporan')) ?>">
                    <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Unduh laporan
                </a>
            </div>
        </div>
        <div class="reg-hero-stats">
            <div class="reg-stat">
                <span>Total guru</span>
                <strong><?= e(number_format($stats['total'], 0, ',', '.')) ?></strong>
                <small>Terdaftar di sistem</small>
            </div>
            <div class="reg-stat">
                <span>Aktif</span>
                <strong><?= e(number_format($stats['aktif'], 0, ',', '.')) ?></strong>
                <small>Mengajar aktif</small>
            </div>
            <div class="reg-stat">
                <span>Mapel</span>
                <strong><?= e(number_format($stats['mapel'], 0, ',', '.')) ?></strong>
                <small>Mata pelajaran diampu</small>
            </div>
            <div class="reg-stat">
                <span>Wali kelas</span>
                <strong><?= e(number_format($stats['wali'], 0, ',', '.')) ?></strong>
                <small>Kelas yang dipegang</small>
            </div>
        </div>
    </section>

    <div class="reg-toolbar">
        <form method="get" action="<?= e(route('guru')) ?>" class="reg-filter-grid reg-filter-grid-guru">
            <input type="hidden" name="page" value="guru">
            <div class="reg-field reg-field-search">
                <label for="q">Pencarian Guru</label>
                <div class="reg-input-icon">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" class="form-control" id="q" name="q"
                           value="<?= e($filters['q']) ?>" placeholder="Nama, NIP, atau email">
                </div>
            </div>
            <div class="reg-field">
                <label for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="aktif"<?= selected($filters['status'], 'aktif') ?>>Aktif</option>
                    <option value="nonaktif"<?= selected($filters['status'], 'nonaktif') ?>>Nonaktif</option>
                </select>
            </div>
            <div class="reg-filter-actions">
                <button type="submit" class="reg-btn reg-btn-gold flex-fill">
                    <i class="bi bi-search" aria-hidden="true"></i> Cari
                </button>
                <a href="<?= e(route('guru')) ?>" class="reg-btn reg-btn-outline" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Reset</span>
                </a>
            </div>
        </form>
    </div>

    <section class="reg-sheet" aria-labelledby="regGuruListTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">01 &mdash; Registri</span>
                <h3 id="regGuruListTitle">Daftar Guru</h3>
            </div>
            <span class="reg-count"><?= (int) $meta['total'] ?> data ditemukan</span>
        </header>

        <div class="table-responsive reg-table-wrap">
            <table class="reg-table">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Guru</th>
                        <th>NIP</th>
                        <th>Kontak</th>
                        <th>Penugasan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($guru)): ?>
                        <tr>
                            <td colspan="7">
                                <div class="reg-empty">
                                    <i class="bi bi-person-badge" aria-hidden="true"></i>
                                    <strong>Tidak ada data guru</strong>
                                    <span>Ubah parameter pencarian atau tambahkan guru baru.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($guru as $index => $row): ?>
                            <tr>
                                <td class="reg-row-no"><?= (int) $meta['from'] + $index ?></td>
                                <td>
                                    <div class="reg-person">
                                        <span class="reg-monogram" aria-hidden="true"><?= e(inisial($row['nama'])) ?></span>
                                        <div class="reg-person-main">
                                            <div class="reg-person-name"><?= e($row['nama']) ?></div>
                                            <div class="reg-person-meta"><?= e(jk_label($row['jenis_kelamin'])) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="reg-id"><?= e($row['nip']) ?></div>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= e($row['no_hp'] ?: '-') ?></div>
                                    <div class="small text-muted"><?= e(potong($row['email'] ?: '-', 26)) ?></div>
                                </td>
                                <td>
                                    <div class="reg-duty">
                                        <span><i class="bi bi-journal-bookmark" aria-hidden="true"></i> <?= (int) $row['jumlah_mapel'] ?> mapel</span>
                                        <span><i class="bi bi-building" aria-hidden="true"></i> <?= (int) $row['jumlah_kelas'] ?> wali</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="reg-badge reg-badge-<?= e($row['status'] === 'aktif' ? 'aktif' : 'nonaktif') ?>">
                                        <?= e(ucfirst($row['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="reg-actions">
                                        <a href="<?= e(route('guru/show', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Detail guru">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>
                                        <a href="<?= e(route('guru/edit', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Edit guru">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                        <form method="post" action="<?= e(route('guru/delete', ['id' => $row['id']])) ?>"
                                              class="d-inline form-delete" data-name="<?= e($row['nama']) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="reg-icon-btn is-danger" title="Hapus guru">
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

        <?php $pageRoute = 'guru'; ?>
        <?php require BASE_PATH . '/app/views/partials/table-footer.php'; ?>
    </section>

</div>
