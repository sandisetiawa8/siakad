<?php
$guru = $guru ?? [];
$formAction = $formAction ?? route('guru/store');
$submitLabel = $submitLabel ?? 'Simpan Guru';
$isEdit = !empty($guru['id']);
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
                            <h3>Identitas Guru</h3>
                            <p>Data pokok yang dicatat pada registri kepegawaian.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('nip')) ?>" id="nip" name="nip"
                                   value="<?= e(old('nip', $guru['nip'] ?? '')) ?>" maxlength="30" required>
                            <?php if (has_error('nip')): ?><div class="invalid-feedback"><?= e(error('nip')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-7">
                            <label for="nama" class="form-label">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('nama')) ?>" id="nama" name="nama"
                                   value="<?= e(old('nama', $guru['nama'] ?? '')) ?>" maxlength="100" required>
                            <?php if (has_error('nama')): ?><div class="invalid-feedback"><?= e(error('nama')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('jenis_kelamin')) ?>" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="L"<?= selected(old('jenis_kelamin', $guru['jenis_kelamin'] ?? 'L'), 'L') ?>>Laki-laki</option>
                                <option value="P"<?= selected(old('jenis_kelamin', $guru['jenis_kelamin'] ?? 'L'), 'P') ?>>Perempuan</option>
                            </select>
                            <?php if (has_error('jenis_kelamin')): ?><div class="invalid-feedback"><?= e(error('jenis_kelamin')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control <?= e(error_class('tanggal_lahir')) ?>" id="tanggal_lahir" name="tanggal_lahir"
                                   value="<?= e(old('tanggal_lahir', tanggal_input($guru['tanggal_lahir'] ?? null))) ?>">
                            <?php if (has_error('tanggal_lahir')): ?><div class="invalid-feedback"><?= e(error('tanggal_lahir')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('status')) ?>" id="status" name="status" required>
                                <?php $statusValue = old('status', $guru['status'] ?? 'aktif'); ?>
                                <option value="aktif"<?= selected($statusValue, 'aktif') ?>>Aktif</option>
                                <option value="nonaktif"<?= selected($statusValue, 'nonaktif') ?>>Nonaktif</option>
                            </select>
                            <?php if (has_error('status')): ?><div class="invalid-feedback"><?= e(error('status')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">02</span>
                        <div>
                            <h3>Kontak &amp; Domisili</h3>
                            <p>Informasi komunikasi dan alamat tempat tinggal guru.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control <?= e(error_class('no_hp')) ?>" id="no_hp" name="no_hp"
                                   value="<?= e(old('no_hp', $guru['no_hp'] ?? '')) ?>" maxlength="20">
                            <?php if (has_error('no_hp')): ?><div class="invalid-feedback"><?= e(error('no_hp')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control <?= e(error_class('email')) ?>" id="email" name="email"
                                   value="<?= e(old('email', $guru['email'] ?? '')) ?>" maxlength="100">
                            <?php if (has_error('email')): ?><div class="invalid-feedback"><?= e(error('email')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control <?= e(error_class('alamat')) ?>" id="alamat" name="alamat" rows="3"><?= e(old('alamat', $guru['alamat'] ?? '')) ?></textarea>
                            <?php if (has_error('alamat')): ?><div class="invalid-feedback"><?= e(error('alamat')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <div class="reg-form-actions">
                    <a href="<?= e(route('guru')) ?>" class="reg-btn reg-btn-outline">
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
                <h3>Data guru baru</h3>
                <ul class="reg-aside-list">
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>NIP wajib unik dan digunakan sebagai identitas pegawai.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Nama dapat mencantumkan gelar akademik.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Penugasan mapel dan wali kelas diatur pada menu Mata Pelajaran dan Data Kelas.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Status nonaktif menyembunyikan guru dari opsi pengampu.</span></li>
                </ul>
            </section>
            <div class="reg-aside-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi. Data akan divalidasi kembali oleh server sebelum disimpan.</p>
            </div>
            <?php if ($isEdit && !empty($guru['updated_at'])): ?>
                <div class="reg-aside-meta">
                    <strong>Terakhir diperbarui</strong>
                    <?= e(tanggal($guru['updated_at'])) ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>
