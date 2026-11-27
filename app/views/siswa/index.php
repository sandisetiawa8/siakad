<?php
$pageKicker = 'Buku Induk · Kesiswaan';
$pageSubtitle = 'Kelola data induk siswa, pencarian, dan status kesiswaan.';
$pageActions = '<a href="' . e(route('siswa/create')) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-plus-lg me-1"></i> Tambah Siswa</a>';

$stats = $stats ?? ['total' => 0, 'aktif' => 0, 'lulus' => 0, 'nonaktif' => 0, 'tanpa_kelas' => 0];
$tahunAjaran = config('academic_year');
$semester = config('semester');
?>
<div class="registry">

    <section class="reg-hero mb-4" aria-labelledby="regSiswaGreeting">
        <div class="reg-hero-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Buku Induk Kesiswaan &middot; TA <?= e($tahunAjaran) ?> &middot; <?= e($semester) ?>
            </span>
            <h2 id="regSiswaGreeting">Registri induk <em>siswa</em>.</h2>
            <p>
                Terdapat <strong><?= e(number_format($stats['aktif'], 0, ',', '.')) ?></strong> siswa aktif
                dari total <?= e(number_format($stats['total'], 0, ',', '.')) ?> siswa terdaftar.
                Gunakan filter di bawah untuk menelusuri data per kelas atau status kesiswaan.
            </p>
            <div class="reg-hero-actions">
                <a class="reg-btn reg-btn-gold" href="<?= e(route('siswa/create')) ?>">
                    <i class="bi bi-person-plus" aria-hidden="true"></i> Tambah siswa baru
                </a>
                <a class="reg-btn reg-btn-ghost" href="<?= e(route('laporan')) ?>">
                    <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Unduh laporan
                </a>
            </div>
        </div>
        <div class="reg-hero-stats">
            <div class="reg-stat">
                <span>Total siswa</span>
                <strong><?= e(number_format($stats['total'], 0, ',', '.')) ?></strong>
                <small>Terdaftar di sistem</small>
            </div>
            <div class="reg-stat">
                <span>Aktif</span>
                <strong><?= e(number_format($stats['aktif'], 0, ',', '.')) ?></strong>
                <small>Mengikuti KBM</small>
            </div>
            <div class="reg-stat">
                <span>Lulus</span>
                <strong><?= e(number_format($stats['lulus'], 0, ',', '.')) ?></strong>
                <small>Alumni / Selesai</small>
            </div>
            <div class="reg-stat">
                <span>Nonaktif</span>
                <strong><?= e(number_format(($stats['nonaktif'] ?? 0) + ($stats['pindah'] ?? 0), 0, ',', '.')) ?></strong>
                <small>Pindah / Keluar</small>
            </div>
        </div>
    </section>

    <div class="reg-toolbar">
        <form method="get" action="<?= e(route('siswa')) ?>" class="reg-filter-grid reg-filter-grid-siswa">
            <input type="hidden" name="page" value="siswa">
            <div class="reg-field reg-field-search">
                <label for="q">Pencarian Siswa</label>
                <div class="reg-input-icon">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" class="form-control" id="q" name="q"
                           value="<?= e($filters['q']) ?>" placeholder="Nama lengkap, NIS, atau NISN">
                </div>
            </div>
            <div class="reg-field">
                <label for="kelas_id">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua kelas</option>
                    <?php foreach ($kelasOptions as $kelas): ?>
                        <option value="<?= (int) $kelas['id'] ?>"<?= selected($filters['kelas_id'], $kelas['id']) ?>>
                            <?= e($kelas['nama_kelas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="reg-field">
                <label for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    <option value="aktif"<?= selected($filters['status'], 'aktif') ?>>Aktif</option>
                    <option value="lulus"<?= selected($filters['status'], 'lulus') ?>>Lulus</option>
                    <option value="pindah"<?= selected($filters['status'], 'pindah') ?>>Pindah</option>
                    <option value="nonaktif"<?= selected($filters['status'], 'nonaktif') ?>>Nonaktif</option>
                </select>
            </div>
            <div class="reg-filter-actions">
                <button type="submit" class="reg-btn reg-btn-gold flex-fill">
                    <i class="bi bi-search" aria-hidden="true"></i> Cari
                </button>
                <a href="<?= e(route('siswa')) ?>" class="reg-btn reg-btn-outline" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Reset</span>
                </a>
            </div>
        </form>
    </div>

    <section class="reg-sheet" aria-labelledby="regSiswaListTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">01 &mdash; Buku Induk</span>
                <h3 id="regSiswaListTitle">Daftar Siswa</h3>
            </div>
            <span class="reg-count"><?= (int) $meta['total'] ?> data ditemukan</span>
        </header>

        <div class="table-responsive reg-table-wrap">
            <table class="reg-table">
                <thead>
                    <tr>
                        <th style="width: 44px;">#</th>
                        <th>Siswa</th>
                        <th>NIS / NISN</th>
                        <th>Kelas</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($siswa)): ?>
                        <tr>
                            <td colspan="7">
                                <div class="reg-empty">
                                    <i class="bi bi-people" aria-hidden="true"></i>
                                    <strong>Tidak ada data siswa</strong>
                                    <span>Ubah parameter pencarian atau tambahkan siswa baru.</span>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($siswa as $index => $row): ?>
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
                                    <div class="reg-id">
                                        <?= e($row['nis']) ?>
                                        <small><?= e($row['nisn'] ?: 'Tanpa NISN') ?></small>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['nama_kelas']): ?>
                                        <span class="reg-badge reg-badge-kelas"><?= e($row['nama_kelas']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">&mdash; Belum ada &mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= e($row['no_hp'] ?: '-') ?></div>
                                    <div class="small text-muted"><?= e(potong($row['email'] ?: '-', 24)) ?></div>
                                </td>
                                <td>
                                    <span class="reg-badge reg-badge-<?= e($row['status']) ?>">
                                        <?= e(ucfirst($row['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="reg-actions">
                                        <a href="<?= e(route('siswa/show', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Detail siswa">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>
                                        <a href="<?= e(route('siswa/edit', ['id' => $row['id']])) ?>"
                                           class="reg-icon-btn" title="Edit siswa">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                        <form method="post" action="<?= e(route('siswa/delete', ['id' => $row['id']])) ?>"
                                              class="d-inline form-delete" data-name="<?= e($row['nama']) ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="reg-icon-btn is-danger" title="Hapus siswa">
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

        <?php $pageRoute = 'siswa'; ?>
        <?php require BASE_PATH . '/app/views/partials/table-footer.php'; ?>
    </section>

</div>
