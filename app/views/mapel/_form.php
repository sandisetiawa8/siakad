<?php
$mapel = $mapel ?? [];
$formAction = $formAction ?? route('mapel/store');
$submitLabel = $submitLabel ?? 'Simpan Mapel';
$kelompokValue = old('kelompok', $mapel['kelompok'] ?? 'Umum');
$isEdit = !empty($mapel['id']);
?>
<div class="registry">
    <div class="reg-form-layout">
        <div class="reg-form-card">
            <form method="post" action="<?= e($formAction) ?>" novalidate>
                <?= csrf_field() ?>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">01</span>
                        <div>
                            <h3>Informasi Mata Pelajaran</h3>
                            <p>Identitas mapel, kelompok, dan standar ketuntasan minimal.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="kode" class="form-label">Kode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-uppercase <?= e(error_class('kode')) ?>" id="kode" name="kode"
                                   value="<?= e(old('kode', $mapel['kode'] ?? '')) ?>" maxlength="20"
                                   placeholder="Contoh: MTK" required>
                            <?php if (has_error('kode')): ?><div class="invalid-feedback"><?= e(error('kode')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-9">
                            <label for="nama_mapel" class="form-label">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('nama_mapel')) ?>" id="nama_mapel" name="nama_mapel"
                                   value="<?= e(old('nama_mapel', $mapel['nama_mapel'] ?? '')) ?>" maxlength="100"
                                   placeholder="Contoh: Matematika" required>
                            <?php if (has_error('nama_mapel')): ?><div class="invalid-feedback"><?= e(error('nama_mapel')) ?></div><?php endif; ?>
                        </div>

                        <div class="col-md-5">
                            <label for="kelompok" class="form-label">Kelompok <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('kelompok')) ?>" id="kelompok" name="kelompok"
                                   value="<?= e($kelompokValue) ?>" list="kelompokList" maxlength="50" required>
                            <datalist id="kelompokList">
                                <?php foreach ($kelompokList as $kelompok): ?>
                                    <option value="<?= e($kelompok) ?>"></option>
                                <?php endforeach; ?>
                                <option value="Umum"></option>
                                <option value="MIPA"></option>
                                <option value="IPS"></option>
                                <option value="Bahasa"></option>
                                <option value="Muatan Lokal"></option>
                            </datalist>
                            <?php if (has_error('kelompok')): ?><div class="invalid-feedback"><?= e(error('kelompok')) ?></div><?php endif; ?>
                            <div class="form-text">Pilih dari daftar atau ketik kelompok baru.</div>
                        </div>
                        <div class="col-md-2">
                            <label for="kkm" class="form-label">KKM <span class="text-danger">*</span></label>
                            <input type="number" class="form-control <?= e(error_class('kkm')) ?>" id="kkm" name="kkm"
                                   value="<?= e(old('kkm', $mapel['kkm'] ?? 75)) ?>" min="0" max="100" step="1" required>
                            <?php if (has_error('kkm')): ?><div class="invalid-feedback"><?= e(error('kkm')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-5">
                            <label for="guru_id" class="form-label">Guru Pengampu</label>
                            <select class="form-select <?= e(error_class('guru_id')) ?>" id="guru_id" name="guru_id">
                                <option value="">— Belum ditentukan —</option>
                                <?php $guruValue = old('guru_id', $mapel['guru_id'] ?? ''); ?>
                                <?php foreach ($guruOptions as $guru): ?>
                                    <option value="<?= (int) $guru['id'] ?>"<?= selected($guruValue, $guru['id']) ?>>
                                        <?= e($guru['nama']) ?> — <?= e($guru['nip']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('guru_id')): ?><div class="invalid-feedback"><?= e(error('guru_id')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <div class="reg-form-actions">
                    <a href="<?= e(route('mapel')) ?>" class="reg-btn reg-btn-outline">
                        <i class="bi bi-x-lg" aria-hidden="true"></i> Batal
                    </a>
                    <button type="submit" class="reg-btn reg-btn-gold">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i> <?= e($submitLabel) ?>
                    </button>
                </div>
            </form>
        </div>

        <aside class="reg-form-aside">
            <section class="reg-aside-card">
                <span class="reg-kicker">Panduan Pengisian</span>
                <h3>Data mata pelajaran</h3>
                <ul class="reg-aside-list">
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Kode mapel sebaiknya singkat dan unik, contoh MTK.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>KKM digunakan sebagai ambang kelulusan per mapel.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Guru pengampu dapat ditetapkan dari guru aktif.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Kelompok mapel memengaruhi pengelompokan laporan.</span></li>
                </ul>
            </section>
            <div class="reg-aside-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi. Data akan divalidasi kembali oleh server sebelum disimpan.</p>
            </div>
            <?php if ($isEdit && !empty($mapel['updated_at'])): ?>
                <div class="reg-aside-meta">
                    <strong>Terakhir diperbarui</strong>
                    <?= e(tanggal($mapel['updated_at'])) ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>
