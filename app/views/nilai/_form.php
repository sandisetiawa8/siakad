<?php
$nilai = $nilai ?? [];
$formAction = $formAction ?? route('nilai/store');
$submitLabel = $submitLabel ?? 'Simpan Nilai';

$siswaValue = old('siswa_id', $nilai['siswa_id'] ?? ($preselectSiswa ?? ''));
$mapelValue = old('mapel_id', $nilai['mapel_id'] ?? '');
$jenisValue = old('jenis_nilai', $nilai['jenis_nilai'] ?? 'Tugas');
$semesterValue = old('semester', $nilai['semester'] ?? ($semesterDefault ?? config('semester')));
$tahunValue = old('tahun_ajaran', $nilai['tahun_ajaran'] ?? ($tahunDefault ?? config('academic_year')));
$isEdit = !empty($nilai['id']);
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
                            <h3>Data Nilai</h3>
                            <p>Siswa, mata pelajaran, dan jenis penilaian.</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('siswa_id')) ?>" id="siswa_id" name="siswa_id" required>
                                <option value="">— Pilih siswa —</option>
                                <?php foreach ($siswaOptions as $siswa): ?>
                                    <option value="<?= (int) $siswa['id'] ?>"<?= selected($siswaValue, $siswa['id']) ?>>
                                        <?= e($siswa['nama']) ?> — <?= e($siswa['nis']) ?>
                                        <?= $siswa['nama_kelas'] ? ' (' . e($siswa['nama_kelas']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('siswa_id')): ?><div class="invalid-feedback"><?= e(error('siswa_id')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label for="mapel_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('mapel_id')) ?>" id="mapel_id" name="mapel_id" required>
                                <option value="">— Pilih mata pelajaran —</option>
                                <?php foreach ($mapelOptions as $mapel): ?>
                                    <option value="<?= (int) $mapel['id'] ?>"<?= selected($mapelValue, $mapel['id']) ?>>
                                        <?= e($mapel['kode']) ?> — <?= e($mapel['nama_mapel']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('mapel_id')): ?><div class="invalid-feedback"><?= e(error('mapel_id')) ?></div><?php endif; ?>
                        </div>

                        <div class="col-md-3">
                            <label for="jenis_nilai" class="form-label">Jenis Nilai <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('jenis_nilai')) ?>" id="jenis_nilai" name="jenis_nilai" required>
                                <?php foreach (['Tugas', 'UTS', 'UAS', 'Praktik'] as $jenis): ?>
                                    <option value="<?= e($jenis) ?>"<?= selected($jenisValue, $jenis) ?>><?= e($jenis) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('jenis_nilai')): ?><div class="invalid-feedback"><?= e(error('jenis_nilai')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label for="nilai" class="form-label">Nilai (0–100) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control <?= e(error_class('nilai')) ?>" id="nilai" name="nilai"
                                       value="<?= e(old('nilai', $nilai['nilai'] ?? '')) ?>" min="0" max="100" step="0.01" required>
                                <span class="input-group-text" style="background:#fffdf9;border-color:#e0d8c9;">
                                    <span id="predikatPreview" class="reg-pred-badge is-secondary">—</span>
                                </span>
                            </div>
                            <?php if (has_error('nilai')): ?><div class="invalid-feedback d-block"><?= e(error('nilai')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select class="form-select <?= e(error_class('semester')) ?>" id="semester" name="semester" required>
                                <option value="Ganjil"<?= selected($semesterValue, 'Ganjil') ?>>Ganjil</option>
                                <option value="Genap"<?= selected($semesterValue, 'Genap') ?>>Genap</option>
                            </select>
                            <?php if (has_error('semester')): ?><div class="invalid-feedback"><?= e(error('semester')) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-3">
                            <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= e(error_class('tahun_ajaran')) ?>" id="tahun_ajaran" name="tahun_ajaran"
                                   value="<?= e($tahunValue) ?>" maxlength="9" placeholder="2025/2026" required>
                            <?php if (has_error('tahun_ajaran')): ?><div class="invalid-feedback"><?= e(error('tahun_ajaran')) ?></div><?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control <?= e(error_class('keterangan')) ?>" id="keterangan" name="keterangan"
                                      rows="2" maxlength="255" placeholder="Opsional"><?= e(old('keterangan', $nilai['keterangan'] ?? '')) ?></textarea>
                            <?php if (has_error('keterangan')): ?><div class="invalid-feedback"><?= e(error('keterangan')) ?></div><?php endif; ?>
                        </div>
                    </div>
                </section>

                <div class="reg-aside-note mt-0 mx-0" style="margin:1rem 1.3rem 0;">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <p>Satu siswa hanya dapat memiliki satu nilai untuk kombinasi mata pelajaran, jenis nilai, semester, dan tahun ajaran yang sama.</p>
                </div>

                <div class="reg-form-actions">
                    <a href="<?= e(route('nilai')) ?>" class="reg-btn reg-btn-outline">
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
                <h3>Data nilai</h3>
                <ul class="reg-aside-list">
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Pilih siswa dan mata pelajaran yang sesuai.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Jenis nilai menentukan komponen penilaian.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Nilai 0–100, predikat dihitung otomatis.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Kombinasi siswa-mapel-jenis-semester-tahun harus unik.</span></li>
                </ul>
            </section>
            <?php if ($isEdit && !empty($nilai['updated_at'])): ?>
                <div class="reg-aside-meta">
                    <strong>Terakhir diperbarui</strong>
                    <?= e(tanggal($nilai['updated_at'])) ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>

<?php
$inlineScript = <<<'HTML'
<script>
(function () {
    var input = document.getElementById("nilai");
    var badge = document.getElementById("predikatPreview");
    if (!input || !badge) { return; }

    function update() {
        var value = parseFloat(input.value);
        if (isNaN(value)) {
            badge.textContent = "—";
            badge.className = "reg-pred-badge is-secondary";
            return;
        }
        var p = value >= 90 ? "A" : value >= 80 ? "B" : value >= 70 ? "C" : "D";
        var cls = p === "A" ? "success" : p === "B" ? "primary" : p === "C" ? "warning" : "danger";
        badge.textContent = p + " · " + value.toFixed(2).replace(".", ",");
        badge.className = "reg-pred-badge is-" + cls;
    }

    input.addEventListener("input", update);
    update();
})();
</script>
HTML;
?>
