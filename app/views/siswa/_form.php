<?php
$siswa = $siswa ?? [];
$formAction = $formAction ?? route('siswa/store');
$submitLabel = $submitLabel ?? 'Simpan Siswa';
$isEdit = !empty($siswa['id']);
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
                            <h3>Identitas Siswa</h3>
                            <p>Data pokok yang dicatat pada buku induk kesiswaan.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('nis')) ?>" id="nis" name="nis"
                                   value="<?= e(old('nis', $siswa['nis'] ?? '')) ?>" maxlength="20" required>
                            <?php if (has_error('nis')): ?><div class="invalid-feedback"><?= e(error('nis')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="nisn" class="form-label">NISN</label>
                            <input type="text" class="form-control <?= e(error_class('nisn')) ?>" id="nisn" name="nisn"
                                   value="<?= e(old('nisn', $siswa['nisn'] ?? '')) ?>" maxlength="20">
                            <?php if (has_error('nisn')): ?><div class="invalid-feedback"><?= e(error('nisn')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('jenis_kelamin')) ?>" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="L"<?= selected(old('jenis_kelamin', $siswa['jenis_kelamin'] ?? 'L'), 'L') ?>>Laki-laki</option>
                                <option value="P"<?= selected(old('jenis_kelamin', $siswa['jenis_kelamin'] ?? 'L'), 'P') ?>>Perempuan</option>
                            </select>
                            <?php if (has_error('jenis_kelamin')): ?><div class="invalid-feedback"><?= e(error('jenis_kelamin')) ?></div><?php endif; ?>
                        </div>

                        <div class="col-md-8">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('nama')) ?>" id="nama" name="nama"
                                   value="<?= e(old('nama', $siswa['nama'] ?? '')) ?>" maxlength="100" required>
                            <?php if (has_error('nama')): ?><div class="invalid-feedback"><?= e(error('nama')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('status')) ?>" id="status" name="status" required>
                                <?php $statusValue = old('status', $siswa['status'] ?? 'aktif'); ?>
                                <option value="aktif"<?= selected($statusValue, 'aktif') ?>>Aktif</option>
                                <option value="lulus"<?= selected($statusValue, 'lulus') ?>>Lulus</option>
                                <option value="pindah"<?= selected($statusValue, 'pindah') ?>>Pindah</option>
                                <option value="nonaktif"<?= selected($statusValue, 'nonaktif') ?>>Nonaktif</option>
                            </select>
                            <?php if (has_error('status')): ?><div class="invalid-feedback"><?= e(error('status')) ?></div><?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                            <input type="text" class="form-control <?= e(error_class('tempat_lahir')) ?>" id="tempat_lahir" name="tempat_lahir"
                                   value="<?= e(old('tempat_lahir', $siswa['tempat_lahir'] ?? '')) ?>" maxlength="100">
                            <?php if (has_error('tempat_lahir')): ?><div class="invalid-feedback"><?= e(error('tempat_lahir')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control <?= e(error_class('tanggal_lahir')) ?>" id="tanggal_lahir" name="tanggal_lahir"
                                   value="<?= e(old('tanggal_lahir', tanggal_input($siswa['tanggal_lahir'] ?? null))) ?>">
                            <?php if (has_error('tanggal_lahir')): ?><div class="invalid-feedback"><?= e(error('tanggal_lahir')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">02</span>
                        <div>
                            <h3>Kontak &amp; Domisili</h3>
                            <p>Informasi komunikasi dan alamat tempat tinggal siswa.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control <?= e(error_class('no_hp')) ?>" id="no_hp" name="no_hp"
                                   value="<?= e(old('no_hp', $siswa['no_hp'] ?? '')) ?>" maxlength="20">
                            <?php if (has_error('no_hp')): ?><div class="invalid-feedback"><?= e(error('no_hp')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control <?= e(error_class('email')) ?>" id="email" name="email"
                                   value="<?= e(old('email', $siswa['email'] ?? '')) ?>" maxlength="100">
                            <?php if (has_error('email')): ?><div class="invalid-feedback"><?= e(error('email')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control <?= e(error_class('alamat')) ?>" id="alamat" name="alamat" rows="3"
                                      placeholder="Alamat lengkap siswa"><?= e(old('alamat', $siswa['alamat'] ?? '')) ?></textarea>
                            <?php if (has_error('alamat')): ?><div class="invalid-feedback"><?= e(error('alamat')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <section class="reg-form-block">
                    <header class="reg-form-block-head">
                        <span class="reg-form-index">03</span>
                        <div>
                            <h3>Data Akademik</h3>
                            <p>Penempatan kelas dan tahun masuk siswa.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="kelas_id" class="form-label">Kelas</label>
                            <select class="form-select <?= e(error_class('kelas_id')) ?>" id="kelas_id" name="kelas_id">
                                <option value="">— Belum ditentukan —</option>
                                <?php $kelasValue = old('kelas_id', $siswa['kelas_id'] ?? ''); ?>
                                <?php foreach ($kelasOptions as $kelas): ?>
                                    <option value="<?= (int) $kelas['id'] ?>"<?= selected($kelasValue, $kelas['id']) ?>>
                                        <?= e($kelas['nama_kelas']) ?> (<?= e($kelas['tahun_ajaran']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('kelas_id')): ?><div class="invalid-feedback"><?= e(error('kelas_id')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="tahun_masuk" class="form-label">Tahun Masuk</label>
                            <input type="number" class="form-control <?= e(error_class('tahun_masuk')) ?>" id="tahun_masuk" name="tahun_masuk"
                                   value="<?= e(old('tahun_masuk', $siswa['tahun_masuk'] ?? date('Y'))) ?>" min="1900" max="2100" step="1">
                            <?php if (has_error('tahun_masuk')): ?><div class="invalid-feedback"><?= e(error('tahun_masuk')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <div class="reg-form-actions">
                    <a href="<?= e(route('siswa')) ?>" class="reg-btn reg-btn-outline">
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
                <h3>Data siswa baru</h3>
                <ul class="reg-aside-list">
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>NIS wajib unik dan tidak dapat diubah setelah digunakan pada transaksi nilai.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>NISN bersifat opsional, namun bila diisi harus unik.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Pilih kelas yang sesuai dengan tahun ajaran aktif.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Status kesiswaan memengaruhi tampilan pada laporan dan dashboard.</span></li>
                </ul>
            </section>
            <div class="reg-aside-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi. Data akan divalidasi kembali oleh server sebelum disimpan.</p>
            </div>
            <?php if ($isEdit && !empty($siswa['updated_at'])): ?>
                <div class="reg-aside-meta">
                    <strong>Terakhir diperbarui</strong>
                    <?= e(tanggal($siswa['updated_at'])) ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>
