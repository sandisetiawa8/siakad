<?php
$pageKicker = 'Registri · Profil Guru';
$pageSubtitle = 'Profil guru dan penugasan akademik.';
$pageActions = '<a href="' . e(route('guru/edit', ['id' => $guru['id']])) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-pencil-square me-1"></i> Edit</a>'
    . '<a href="' . e(route('guru')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$mapelCount = count($guru['mapel']);
$kelasCount = count($guru['kelas_diampu']);
$statusClass = $guru['status'] === 'aktif' ? 'aktif' : 'nonaktif';
?>
<div class="registry">

    <section class="reg-profile-hero mb-4" aria-labelledby="regGuruName">
        <span class="reg-profile-monogram" aria-hidden="true"><?= e(inisial($guru['nama'])) ?></span>
        <div class="reg-profile-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Profil Registri Guru &middot; NIP <?= e($guru['nip']) ?>
            </span>
            <h2 id="regGuruName" class="reg-profile-name"><?= e($guru['nama']) ?></h2>
            <p class="reg-profile-meta">
                <?= e(jk_label($guru['jenis_kelamin'])) ?> &middot; Tanggal lahir <?= e(tanggal($guru['tanggal_lahir'])) ?>
            </p>
            <div class="reg-profile-badges">
                <span class="reg-chip reg-chip-gold">
                    <i class="bi bi-journal-bookmark" aria-hidden="true"></i> <?= e($mapelCount) ?> mapel diampu
                </span>
                <span class="reg-chip">
                    <i class="bi bi-building" aria-hidden="true"></i> <?= e($kelasCount) ?> kelas wali
                </span>
                <span class="reg-chip <?= $guru['status'] === 'aktif' ? 'reg-chip-gold' : '' ?>">
                    Status: <?= e(ucfirst($guru['status'])) ?>
                </span>
            </div>
        </div>
        <div class="reg-hero-stats">
            <div class="reg-stat">
                <span>Mapel Diampu</span>
                <strong><?= e(number_format($mapelCount, 0, ',', '.')) ?></strong>
                <small>Mata pelajaran</small>
            </div>
            <div class="reg-stat">
                <span>Wali Kelas</span>
                <strong><?= e(number_format($kelasCount, 0, ',', '.')) ?></strong>
                <small>Kelas yang dipegang</small>
            </div>
        </div>
    </section>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <section class="reg-panel h-100" aria-labelledby="regInfoGuruTitle">
                <header class="reg-panel-head">
                    <div>
                        <span class="reg-kicker">01 &mdash; Biografi</span>
                        <h3 id="regInfoGuruTitle">Informasi Pribadi</h3>
                    </div>
                    <i class="bi bi-person-vcard reg-panel-icon" aria-hidden="true"></i>
                </header>
                <div class="reg-panel-body">
                    <ul class="reg-info">
                        <li>
                            <span class="label">NIP</span>
                            <span class="value"><?= e($guru['nip']) ?></span>
                        </li>
                        <li>
                            <span class="label">Tanggal Lahir</span>
                            <span class="value"><?= e(tanggal($guru['tanggal_lahir'])) ?></span>
                        </li>
                        <li>
                            <span class="label">No. HP</span>
                            <span class="value"><?= e($guru['no_hp'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Email</span>
                            <span class="value"><?= e($guru['email'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Alamat</span>
                            <span class="value"><?= e($guru['alamat'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Terdaftar</span>
                            <span class="value"><?= e(tanggal($guru['created_at'])) ?></span>
                        </li>
                    </ul>
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="reg-panel h-100" aria-labelledby="regMapelGuruTitle">
                <header class="reg-panel-head">
                    <div>
                        <span class="reg-kicker">02 &mdash; Pengampu</span>
                        <h3 id="regMapelGuruTitle">Mata Pelajaran Diampu</h3>
                    </div>
                    <span class="reg-count"><?= $mapelCount ?> mapel</span>
                </header>
                <?php if (empty($guru['mapel'])): ?>
                    <div class="reg-empty py-4">
                        <i class="bi bi-journal-x" aria-hidden="true"></i>
                        <strong>Belum ada mapel</strong>
                        <span>Tetapkan guru ini sebagai pengampu pada menu Mata Pelajaran.</span>
                    </div>
                <?php else: ?>
                    <div class="table-responsive reg-table-wrap">
                        <table class="reg-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Kelompok</th>
                                    <th class="text-center">KKM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($guru['mapel'] as $mapel): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($mapel['kode']) ?></td>
                                        <td><?= e($mapel['nama_mapel']) ?></td>
                                        <td><span class="reg-badge reg-badge-kelas"><?= e($mapel['kelompok']) ?></span></td>
                                        <td class="text-center fw-semibold"><?= (int) $mapel['kkm'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <section class="reg-sheet" aria-labelledby="regWaliTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">03 &mdash; Penugasan</span>
                <h3 id="regWaliTitle">Kelas sebagai Wali Kelas</h3>
            </div>
            <span class="reg-count"><?= $kelasCount ?> kelas</span>
        </header>

        <?php if (empty($guru['kelas_diampu'])): ?>
            <div class="reg-empty">
                <i class="bi bi-building" aria-hidden="true"></i>
                <strong>Belum menjadi wali kelas</strong>
                <span>Tetapkan pada menu Data Kelas.</span>
            </div>
        <?php else: ?>
            <ul class="reg-list">
                <?php foreach ($guru['kelas_diampu'] as $kelas): ?>
                    <li class="reg-list-item">
                        <div>
                            <div class="reg-list-title"><?= e($kelas['nama_kelas']) ?></div>
                            <div class="reg-list-meta">Tingkat <?= e($kelas['tingkat']) ?> &middot; <?= e($kelas['tahun_ajaran']) ?></div>
                        </div>
                        <a href="<?= e(route('kelas/show', ['id' => $kelas['id']])) ?>" class="reg-icon-btn" title="Detail kelas">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

</div>
