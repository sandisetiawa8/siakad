<?php
$pageKicker = 'Pelaporan · Dokumen';
$pageSubtitle = 'Buat dan unduh laporan dalam format PDF atau Excel.';

$typeOptions = [
    'siswa' => ['label' => 'Data Siswa', 'icon' => 'bi-people-fill', 'count' => $counts['siswa']],
    'guru'  => ['label' => 'Data Guru', 'icon' => 'bi-person-badge-fill', 'count' => $counts['guru']],
    'kelas' => ['label' => 'Data Kelas', 'icon' => 'bi-building', 'count' => $counts['kelas']],
    'mapel' => ['label' => 'Data Mata Pelajaran', 'icon' => 'bi-journal-bookmark-fill', 'count' => $counts['mapel']],
    'nilai' => ['label' => 'Data Nilai', 'icon' => 'bi-clipboard-data-fill', 'count' => $counts['nilai']],
];
?>
<div class="registry">
    <div class="reg-form-layout">
        <div class="reg-form-card">
            <form method="post" action="<?= e(route('laporan/export')) ?>">
                <?= csrf_field() ?>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">01</span>
                        <div>
                            <h3>Pengaturan Laporan</h3>
                            <p>Pilih jenis laporan dan format unduhan.</p>
                        </div>
                    </header>
                    <div class="mb-3">
                        <label for="jenisLaporan" class="form-label">Jenis Laporan <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg" id="jenisLaporan" name="jenis" required>
                            <?php foreach ($typeOptions as $value => $option): ?>
                                <option value="<?= e($value) ?>">
                                    <?= e($option['label']) ?> (<?= (int) $option['count'] ?> data)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </section>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">02</span>
                        <div>
                            <h3>Filter Laporan</h3>
                            <p>Opsional, sesuaikan dengan kebutuhan laporan.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6" data-report-filter="siswa,guru,mapel,nilai">
                            <label for="q" class="form-label">Pencarian</label>
                            <input type="text" class="form-control" id="q" name="q"
                                   placeholder="Nama, NIS, NIP, atau kode">
                        </div>

                        <div class="col-md-6" data-report-filter="siswa,nilai">
                            <label for="kelas_id" class="form-label">Kelas</label>
                            <select class="form-select" id="kelas_id" name="kelas_id">
                                <option value="">Semua kelas</option>
                                <?php foreach ($kelasOptions as $kelas): ?>
                                    <option value="<?= (int) $kelas['id'] ?>"><?= e($kelas['nama_kelas']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6" data-report-filter="nilai">
                            <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                            <select class="form-select" id="mapel_id" name="mapel_id">
                                <option value="">Semua mapel</option>
                                <?php foreach ($mapelOptions as $mapel): ?>
                                    <option value="<?= (int) $mapel['id'] ?>"><?= e($mapel['nama_mapel']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6" data-report-filter="nilai">
                            <label for="jenis_nilai" class="form-label">Jenis Nilai</label>
                            <select class="form-select" id="jenis_nilai" name="jenis_nilai">
                                <option value="">Semua jenis</option>
                                <option value="Tugas">Tugas</option>
                                <option value="UTS">UTS</option>
                                <option value="UAS">UAS</option>
                                <option value="Praktik">Praktik</option>
                            </select>
                        </div>

                        <div class="col-md-6" data-report-filter="siswa,guru">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Semua status</option>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                                <option value="lulus">Lulus</option>
                                <option value="pindah">Pindah</option>
                            </select>
                        </div>

                        <div class="col-md-6" data-report-filter="mapel">
                            <label for="kelompok" class="form-label">Kelompok Mapel</label>
                            <input type="text" class="form-control" id="kelompok" name="kelompok"
                                   placeholder="Contoh: MIPA">
                        </div>

                        <div class="col-md-6" data-report-filter="nilai">
                            <label for="semester" class="form-label">Semester</label>
                            <select class="form-select" id="semester" name="semester">
                                <option value="">Semua semester</option>
                                <option value="Ganjil"<?= selected($defaults['semester'], 'Ganjil') ?>>Ganjil</option>
                                <option value="Genap"<?= selected($defaults['semester'], 'Genap') ?>>Genap</option>
                            </select>
                        </div>

                        <div class="col-md-6" data-report-filter="kelas,nilai">
                            <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                            <select class="form-select" id="tahun_ajaran" name="tahun_ajaran">
                                <option value="">Semua tahun</option>
                                <?php foreach ($tahunList as $tahun): ?>
                                    <option value="<?= e($tahun) ?>"<?= selected($defaults['tahun_ajaran'], $tahun) ?>>
                                        <?= e($tahun) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </section>

                <div class="reg-form-actions">
                    <button type="submit" class="reg-btn reg-btn-outline"
                            formaction="<?= e(route('laporan/preview')) ?>">
                        <i class="bi bi-eye" aria-hidden="true"></i> Pratinjau
                    </button>
                    <button type="submit" class="reg-btn reg-btn-danger" name="format" value="pdf">
                        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Unduh PDF
                    </button>
                    <button type="submit" class="reg-btn reg-btn-gold" name="format" value="excel">
                        <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Unduh Excel
                    </button>
                </div>
            </form>
        </div>

        <aside class="reg-form-aside">
            <section class="reg-aside-card">
                <span class="reg-kicker">Jenis Laporan</span>
                <h3>Ringkasan data</h3>
                <ul class="reg-aside-list">
                    <?php foreach ($typeOptions as $value => $option): ?>
                        <li>
                            <i class="bi <?= e($option['icon']) ?>" aria-hidden="true"></i>
                            <span><?= e($option['label']) ?> <strong>(<?= (int) $option['count'] ?>)</strong></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <div class="reg-aside-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <p><strong>PDF</strong> siap cetak A4 landscape; <strong>Excel</strong> .xlsx dengan header berwarna; <strong>Pratinjau</strong> 100 baris pertama.</p>
            </div>
        </aside>
    </div>
</div>
