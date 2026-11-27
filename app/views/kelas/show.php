<?php
$pageKicker = 'Rombongan Belajar · Detail';
$pageSubtitle = 'Detail kelas, wali kelas, dan daftar siswa.';
$pageActions = '<a href="' . e(route('siswa/create')) . '" class="btn btn-primary btn-sm">'
    . '<i class="bi bi-person-plus me-1"></i> Tambah Siswa</a>'
    . '<a href="' . e(route('kelas/edit', ['id' => $kelas['id']])) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-pencil-square me-1"></i> Edit</a>'
    . '<a href="' . e(route('kelas')) . '" class="btn btn-light btn-sm">'
    . '<i class="bi bi-arrow-left me-1"></i> Kembali</a>';

$studentCount = count($students);
?>
<div class="registry">

    <section class="reg-profile-hero mb-4" aria-labelledby="regKelasName">
        <span class="reg-profile-monogram" style="background:rgba(47,85,112,0.16);color:#9fc0d8;border-color:rgba(159,192,216,0.4);" aria-hidden="true">
            <i class="bi bi-building" style="font-size:1.8rem;"></i>
        </span>
        <div class="reg-profile-copy">
            <span class="reg-eyebrow">
                <span class="reg-eyebrow-dot" aria-hidden="true"></span>
                Rombongan Belajar &middot; Tahun Ajaran <?= e($kelas['tahun_ajaran']) ?>
            </span>
            <h2 id="regKelasName" class="reg-profile-name"><?= e($kelas['nama_kelas']) ?></h2>
            <p class="reg-profile-meta">
                Tingkat <?= e($kelas['tingkat']) ?><?= $kelas['jurusan'] ? ' &middot; Jurusan ' . e($kelas['jurusan']) : '' ?>
            </p>
            <div class="reg-profile-badges">
                <span class="reg-chip reg-chip-gold">
                    <i class="bi bi-people" aria-hidden="true"></i> <?= (int) $kelas['jumlah_siswa'] ?> siswa terdaftar
                </span>
                <span class="reg-chip">
                    <i class="bi bi-person-badge" aria-hidden="true"></i> Wali: <?= e($kelas['wali_kelas'] ?: 'Belum ditentukan') ?>
                </span>
            </div>
        </div>
        <div class="reg-hero-stats" style="width:min(260px,100%);">
            <div class="reg-stat">
                <span>Jumlah Siswa</span>
                <strong><?= (int) $kelas['jumlah_siswa'] ?></strong>
                <small>Rombongan belajar</small>
            </div>
            <div class="reg-stat">
                <span>Tahun Ajaran</span>
                <strong style="font-size:1.15rem;"><?= e($kelas['tahun_ajaran']) ?></strong>
                <small>Periode aktif</small>
            </div>
        </div>
    </section>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <section class="reg-panel h-100" aria-labelledby="regInfoKelasTitle">
                <header class="reg-panel-head">
                    <div>
                        <span class="reg-kicker">01 &mdash; Identitas</span>
                        <h3 id="regInfoKelasTitle">Informasi Kelas</h3>
                    </div>
                    <i class="bi bi-building reg-panel-icon" aria-hidden="true"></i>
                </header>
                <div class="reg-panel-body">
                    <ul class="reg-info">
                        <li>
                            <span class="label">Nama Kelas</span>
                            <span class="value"><?= e($kelas['nama_kelas']) ?></span>
                        </li>
                        <li>
                            <span class="label">Tingkat</span>
                            <span class="value"><?= e($kelas['tingkat']) ?></span>
                        </li>
                        <li>
                            <span class="label">Jurusan</span>
                            <span class="value"><?= e($kelas['jurusan'] ?: '-') ?></span>
                        </li>
                        <li>
                            <span class="label">Tahun Ajaran</span>
                            <span class="value"><?= e($kelas['tahun_ajaran']) ?></span>
                        </li>
                        <li>
                            <span class="label">Jumlah Siswa</span>
                            <span class="value"><?= (int) $kelas['jumlah_siswa'] ?> siswa</span>
                        </li>
                        <li>
                            <span class="label">Wali Kelas</span>
                            <span class="value"><?= e($kelas['wali_kelas'] ?: 'Belum ditentukan') ?></span>
                        </li>
                    </ul>
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="reg-panel h-100" aria-labelledby="regRingkasTitle">
                <header class="reg-panel-head">
                    <div>
                        <span class="reg-kicker">02 &mdash; Ringkasan</span>
                        <h3 id="regRingkasTitle">Capaian Kelas</h3>
                    </div>
                    <span class="reg-count"><?= $studentCount ?> siswa</span>
                </header>
                <div class="reg-panel-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="reg-bar">
                            <div class="reg-bar-top">
                                <span class="reg-bar-name">Siswa terdaftar</span>
                                <span class="reg-bar-value"><?= (int) $kelas['jumlah_siswa'] ?></span>
                            </div>
                            <span class="reg-bar-track" aria-hidden="true">
                                <span class="reg-bar-fill is-primary" style="--bar: 100%"></span>
                            </span>
                        </div>
                        <p class="text-muted small mb-0">
                            Gunakan tombol <strong>Tambah Siswa</strong> untuk mendaftarkan siswa baru ke kelas ini.
                            Pengelolaan wali kelas dilakukan melalui formulir kelas.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <section class="reg-sheet" aria-labelledby="regSiswaKelasTitle">
        <header class="reg-sheet-head">
            <div>
                <span class="reg-kicker">03 &mdash; Rombongan</span>
                <h3 id="regSiswaKelasTitle">Siswa di Kelas Ini</h3>
            </div>
            <span class="reg-count"><?= $studentCount ?> siswa</span>
        </header>

        <?php if (empty($students)): ?>
            <div class="reg-empty">
                <i class="bi bi-person-x" aria-hidden="true"></i>
                <strong>Belum ada siswa</strong>
                <span>Tambahkan siswa dan pilih kelas ini pada formulir siswa.</span>
            </div>
        <?php else: ?>
            <div class="table-responsive reg-table-wrap">
                <table class="reg-table">
                    <thead>
                        <tr>
                            <th style="width: 44px;">#</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $index => $siswa): ?>
                            <tr>
                                <td class="reg-row-no"><?= $index + 1 ?></td>
                                <td>
                                    <div class="reg-person">
                                        <span class="reg-monogram" aria-hidden="true"><?= e(inisial($siswa['nama'])) ?></span>
                                        <div class="reg-person-main">
                                            <div class="reg-person-name"><?= e($siswa['nama']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="reg-id"><?= e($siswa['nis']) ?></div>
                                </td>
                                <td><?= e(jk_label($siswa['jenis_kelamin'])) ?></td>
                                <td>
                                    <span class="reg-badge reg-badge-<?= e($siswa['status']) ?>">
                                        <?= e(ucfirst($siswa['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= e(route('siswa/show', ['id' => $siswa['id']])) ?>" class="reg-icon-btn" title="Detail siswa">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

</div>
