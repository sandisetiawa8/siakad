<?php
$pageKicker = 'Buku Induk · Profil Siswa';
$pageSubtitle = 'Profil lengkap dan rekap nilai siswa.';
$pageActions = '<a href="' . e(route('nilai/create', ['siswa_id' => $siswa['id']])) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-plus-lg me-1"></i> Input Nilai</a>'
    . '<a href="' . e(route('siswa/edit', ['id' => $siswa['id']])) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-pencil-square me-1"></i> Edit</a>'
    . '<a href="' . e(route('siswa')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$rata = (float) $rataRata;
$pct = max(0, min(100, $rata));
$pred = predikat($rata);
$predClass = predikat_class($rata);
?>
<div class="registry">

    <section class="reg-profile-hero mb-4" aria-labelledby="regProfileName">
        <span class="reg-profile-monogram" aria-hidden="true"><?= e(inisial($siswa['nama'])) ?></span>
        <div class="reg-profile-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Profil Buku Induk &middot; NIS <?= e($siswa['nis']) ?>
            </span>
            <h2 id="regProfileName" class="reg-profile-name"><?= e($siswa['nama']) ?></h2>
            <p class="reg-profile-meta">
                NISN: <?= e($siswa['nisn'] ?: '&mdash;') ?> &middot; <?= e(jk_label($siswa['jenis_kelamin'])) ?> &middot; Angkatan <?= e($siswa['tahun_masuk'] ?: '-') ?>
            </p>
            <div class="reg-profile-badges">
                <span class="reg-chip reg-chip-gold">
                    <i class="bi bi-building" aria-hidden="true"></i> <?= e($siswa['nama_kelas'] ?: 'Belum ada kelas') ?>
                </span>
                <span class="reg-chip">
                    Status: <?= e(ucfirst($siswa['status'])) ?>
                </span>
                <?php if ($siswa['wali_kelas']): ?>
                    <span class="reg-chip">Wali: <?= e($siswa['wali_kelas']) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="reg-score-panel">
            <div class="reg-score-ring" style="--pct: <?= e((string) $pct) ?>"
                 role="img" aria-label="Rata-rata nilai <?= e(angka($rataRata)) ?>">
                <div>
                    <strong><?= e(angka($rataRata)) ?></strong>
                    <span>Rata-rata</span>
                </div>
            </div>
            <span class="reg-predikat is-<?= e($predClass) ?>">
                Predikat <?= e($pred) ?>
            </span>
        </div>
    </section>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <section class="reg-panel h-100" aria-labelledby="regIdentitasTitle">
                <header class="reg-panel-head">
                    <div>
                        <span class="reg-kicker">01 &mdash; Biografi</span>
                        <h3 id="regIdentitasTitle">Identitas &amp; Kontak</h3>
                    </div>
                    <i class="bi bi-person-vcard reg-panel-icon" aria-hidden="true"></i>
                </header>
                <div class="reg-panel-body">
                    <ul class="reg-info">
                        <li>
                            <span class="label">TTL</span>
                            <span class="value"><?= e(($siswa['tempat_lahir'] ?: '-') . ', ' . tanggal($siswa['tanggal_lahir'])) ?></span>
                        </li>
                        <li>
                            <span class="label">No. HP</span>
                            <span class="value"><?= e($siswa['no_hp'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Email</span>
                            <span class="value"><?= e($siswa['email'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Alamat</span>
                            <span class="value"><?= e($siswa['alamat'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Kelas</span>
                            <span class="value"><?= e($siswa['nama_kelas'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Wali Kelas</span>
                            <span class="value"><?= e($siswa['wali_kelas'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Tahun Ajaran</span>
                            <span class="value"><?= e($siswa['tahun_ajaran'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Terdaftar</span>
                            <span class="value"><?= e(tanggal($siswa['created_at'])) ?></span>
                        </li>
                    </ul>
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="reg-panel h-100" aria-labelledby="regMapelTitle">
                <header class="reg-panel-head">
                    <div>
                        <span class="reg-kicker">02 &mdash; Capaian</span>
                        <h3 id="regMapelTitle">Rekap Nilai per Mapel</h3>
                    </div>
                    <span class="reg-count"><?= count($perMapel) ?> mata pelajaran</span>
                </header>
                <div class="reg-panel-body">
                    <?php if (empty($perMapel)): ?>
                        <div class="reg-empty py-4">
                            <i class="bi bi-clipboard-data" aria-hidden="true"></i>
                            <strong>Belum ada nilai akademik</strong>
                            <span>Gunakan tombol Input Nilai untuk mencatat capaian siswa ini.</span>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($perMapel as $item):
                                $val = (float) $item['rata_rata'];
                                $barWidth = max(0, min(100, $val));
                                $pClass = predikat_class($val);
                            ?>
                                <div class="reg-bar">
                                    <div class="reg-bar-top">
                                        <span class="reg-bar-name">
                                            <?= e($item['mapel']) ?>
                                            <small class="text-muted">(KKM <?= (int) $item['kkm'] ?>)</small>
                                        </span>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="reg-bar-value"><?= e(angka($val)) ?></span>
                                            <span class="reg-pred-badge is-<?= e($pClass) ?>"><?= e(predikat($val)) ?></span>
                                        </div>
                                    </div>
                                    <span class="reg-bar-track" aria-hidden="true">
                                        <span class="reg-bar-fill is-<?= e($pClass) ?>" style="--bar: <?= e((string) $barWidth) ?>%"></span>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>

    <section class="reg-sheet" aria-labelledby="regRiwayatTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">03 &mdash; Transkrip</span>
                <h3 id="regRiwayatTitle">Riwayat Nilai</h3>
            </div>
            <span class="reg-count"><?= count($nilaiRows) ?> entri nilai</span>
        </header>

        <?php if (empty($nilaiRows)): ?>
            <div class="reg-empty">
                <i class="bi bi-clipboard-x" aria-hidden="true"></i>
                <strong>Belum ada data nilai</strong>
                <span>Seluruh riwayat nilai ujian dan tugas akan tercatat di sini.</span>
            </div>
        <?php else: ?>
            <div class="table-responsive reg-table-wrap">
                <table class="reg-table">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Jenis Nilai</th>
                            <th>Semester</th>
                            <th>Tahun Ajaran</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Predikat</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nilaiRows as $row):
                            $score = (float) $row['nilai'];
                            $sClass = predikat_class($score);
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($row['nama_mapel']) ?></div>
                                    <div class="small text-muted"><?= e($row['kode_mapel']) ?></div>
                                </td>
                                <td><span class="reg-badge reg-badge-kelas"><?= e($row['jenis_nilai']) ?></span></td>
                                <td><?= e($row['semester']) ?></td>
                                <td><?= e($row['tahun_ajaran']) ?></td>
                                <td class="text-center">
                                    <span class="reg-score-chip is-<?= e($sClass) ?>"><?= e(angka($score)) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="reg-pred-badge is-<?= e($sClass) ?>"><?= e(predikat($score)) ?></span>
                                </td>
                                <td class="text-muted small"><?= e($row['keterangan'] ?: '&mdash;') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

</div>
