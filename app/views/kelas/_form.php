<?php
$kelas = $kelas ?? [];
$formAction = $formAction ?? route('kelas/store');
$submitLabel = $submitLabel ?? 'Simpan Kelas';
$tahunValue = old('tahun_ajaran', $kelas['tahun_ajaran'] ?? ($tahunDefault ?? config('academic_year')));
$isEdit = !empty($kelas['id']);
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
                            <h3>Informasi Kelas</h3>
                            <p>Identitas rombongan belajar yang tercatat pada sistem.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('nama_kelas')) ?>" id="nama_kelas" name="nama_kelas"
                                   value="<?= e(old('nama_kelas', $kelas['nama_kelas'] ?? '')) ?>" maxlength="50"
                                   placeholder="Contoh: X IPA 1" required>
                            <?php if (has_error('nama_kelas')): ?><div class="invalid-feedback"><?= e(error('nama_kelas')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('tingkat')) ?>" id="tingkat" name="tingkat" required>
                                <?php $tingkatValue = old('tingkat', $kelas['tingkat'] ?? 'X'); ?>
                                <option value="X"<?= selected($tingkatValue, 'X') ?>>X</option>
                                <option value="XI"<?= selected($tingkatValue, 'XI') ?>>XI</option>
                                <option value="XII"<?= selected($tingkatValue, 'XII') ?>>XII</option>
                            </select>
                            <?php if (has_error('tingkat')): ?><div class="invalid-feedback"><?= e(error('tingkat')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <input type="text" class="form-control <?= e(error_class('jurusan')) ?>" id="jurusan" name="jurusan"
                                   value="<?= e(old('jurusan', $kelas['jurusan'] ?? '')) ?>" maxlength="50"
                                   placeholder="Contoh: IPA / IPS">
                            <?php if (has_error('jurusan')): ?><div class="invalid-feedback"><?= e(error('jurusan')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">02</span>
                        <div>
                            <h3>Penugasan &amp; Periode</h3>
                            <p>Wali kelas dan tahun ajaran rombongan belajar.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                            <select class="form-select <?= e(error_class('wali_kelas_id')) ?>" id="wali_kelas_id" name="wali_kelas_id">
                                <option value="">— Belum ditentukan —</option>
                                <?php $waliValue = old('wali_kelas_id', $kelas['wali_kelas_id'] ?? ''); ?>
                                <?php foreach ($guruOptions as $guru): ?>
                                    <option value="<?= (int) $guru['id'] ?>"<?= selected($waliValue, $guru['id']) ?>>
                                        <?= e($guru['nama']) ?> — <?= e($guru['nip']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('wali_kelas_id')): ?><div class="invalid-feedback"><?= e(error('wali_kelas_id')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-5">
                            <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('tahun_ajaran')) ?>" id="tahun_ajaran" name="tahun_ajaran"
                                   value="<?= e($tahunValue) ?>" maxlength="9" placeholder="2025/2026" required>
                            <?php if (has_error('tahun_ajaran')): ?><div class="invalid-feedback"><?= e(error('tahun_ajaran')) ?></div><?php endif; ?>
                            <div class="form-text">Format: YYYY/YYYY, contoh 2025/2026.</div>
                        </div>
                    </div>
                </section>

                <div class="reg-form-actions">
                    <a href="<?= e(route('kelas')) ?>" class="reg-btn reg-btn-outline">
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
                <h3>Data kelas baru</h3>
                <ul class="reg-aside-list">
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Nama kelas harus unik pada tahun ajaran yang sama.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Tingkat menentukan jenjang rombongan belajar (X, XI, XII).</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Wali kelas dapat ditetapkan dari guru yang berstatus aktif.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Kelas tidak dapat dihapus selama masih memiliki siswa.</span></li>
                </ul>
            </section>
            <div class="reg-aside-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi. Data akan divalidasi kembali oleh server sebelum disimpan.</p>
            </div>
            <?php if ($isEdit && !empty($kelas['updated_at'])): ?>
                <div class="reg-aside-meta">
                    <strong>Terakhir diperbarui</strong>
                    <?= e(tanggal($kelas['updated_at'])) ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>
