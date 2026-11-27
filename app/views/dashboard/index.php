<?php
/** @var array<string,mixed> $stats */
/** @var array<string,array<int,mixed>> $chartKelas */
/** @var array<string,array<int,mixed>> $chartMapel */
/** @var array<int,array<string,mixed>> $latestSiswa */
/** @var array<int,array<string,mixed>> $latestNilai */
/** @var string $tahunAjaran */
/** @var string $semester */

$pageSubtitle = 'Ringkasan operasional dan capaian akademik sekolah.';
$pageActions = '';

$authUser = \App\Core\Auth::user() ?? [];
$namaUser = trim((string) ($authUser['nama'] ?? 'Administrator'));
$namaDepan = explode(' ', $namaUser)[0] ?: 'Administrator';

$jam = (int) date('G');
if ($jam < 11) {
    $salam = 'Selamat pagi';
} elseif ($jam < 15) {
    $salam = 'Selamat siang';
} elseif ($jam < 18) {
    $salam = 'Selamat sore';
} else {
    $salam = 'Selamat malam';
}

$totalSiswa = (int) $stats['siswa'];
$aktifSiswa = (int) $stats['siswa_aktif'];
$nonaktifSiswa = max(0, $totalSiswa - $aktifSiswa);
$rasioAktif = $totalSiswa > 0 ? (int) round($aktifSiswa / $totalSiswa * 100) : 0;

$mapelRanking = [];
foreach ($chartMapel['labels'] as $index => $label) {
    $mapelRanking[] = [
        'label' => (string) $label,
        'value' => (float) ($chartMapel['values'][$index] ?? 0),
    ];
}
usort($mapelRanking, static function (array $a, array $b): int {
    return $b['value'] <=> $a['value'];
});
$totalMapelNilai = count($mapelRanking);
$mapelRanking = array_slice($mapelRanking, 0, 6);
?>
<div class="dashboard-page">

    <section class="dash-hero" aria-labelledby="dashGreeting">
        <div class="dash-hero-copy">
            <span class="dash-eyebrow">
                <span class="dash-eyebrow-dot" aria-hidden="true"></span>
                Ringkasan akademik &middot; TA <?= e($tahunAjaran) ?> &middot; <?= e($semester) ?>
            </span>
            <h2 id="dashGreeting"><?= e($salam) ?>, <em><?= e($namaDepan) ?></em>.</h2>
            <p>
                <?= e(number_format($aktifSiswa, 0, ',', '.')) ?> siswa aktif dari
                <?= e(number_format($totalSiswa, 0, ',', '.')) ?> siswa terdaftar.
                Pantau sebaran kelas dan capaian nilai tahun ini dari satu layar.
            </p>
            <div class="dash-actions">
                <a class="dash-btn dash-btn-gold" href="<?= e(route('siswa/create')) ?>">
                    <i class="bi bi-person-plus" aria-hidden="true"></i> Tambah siswa
                </a>
                <a class="dash-btn dash-btn-ghost" href="<?= e(route('nilai/create')) ?>">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Input nilai
                </a>
                <a class="dash-btn dash-btn-link" href="<?= e(route('laporan')) ?>">
                    Buat laporan <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="dash-ring-panel">
            <div class="dash-ring" style="--pct: <?= $rasioAktif ?>"
                 role="img" aria-label="<?= e($rasioAktif . '% siswa aktif') ?>">
                <div class="dash-ring-inner">
                    <strong><?= $rasioAktif ?><span>%</span></strong>
                    <span>Siswa aktif</span>
                </div>
            </div>
            <div class="dash-ring-meta">
                <span><strong><?= e(number_format($aktifSiswa, 0, ',', '.')) ?></strong> dari
                    <?= e(number_format($totalSiswa, 0, ',', '.')) ?> siswa</span>
                <span><?= e(number_format($nonaktifSiswa, 0, ',', '.')) ?> tidak aktif</span>
            </div>
        </div>
    </section>

    <div class="dash-ledger" aria-label="Angka kunci akademik">
        <div class="dash-metric">
            <span class="dash-metric-index">01</span>
            <div class="dash-metric-body">
                <span class="dash-metric-label">Guru</span>
                <strong class="dash-metric-value"><?= e(number_format((int) $stats['guru'], 0, ',', '.')) ?></strong>
                <span class="dash-metric-hint"><?= e(number_format((int) $stats['guru_aktif'], 0, ',', '.')) ?> aktif</span>
            </div>
        </div>
        <div class="dash-metric">
            <span class="dash-metric-index">02</span>
            <div class="dash-metric-body">
                <span class="dash-metric-label">Kelas</span>
                <strong class="dash-metric-value"><?= e(number_format((int) $stats['kelas'], 0, ',', '.')) ?></strong>
                <span class="dash-metric-hint">TA <?= e($tahunAjaran) ?></span>
            </div>
        </div>
        <div class="dash-metric">
            <span class="dash-metric-index">03</span>
            <div class="dash-metric-body">
                <span class="dash-metric-label">Mata pelajaran</span>
                <strong class="dash-metric-value"><?= e(number_format((int) $stats['mapel'], 0, ',', '.')) ?></strong>
                <span class="dash-metric-hint"><?= e(number_format((int) $stats['nilai'], 0, ',', '.')) ?> entri nilai</span>
            </div>
        </div>
        <div class="dash-metric">
            <span class="dash-metric-index">04</span>
            <div class="dash-metric-body">
                <span class="dash-metric-label">Rata-rata nilai</span>
                <strong class="dash-metric-value"><?= e(angka($stats['rata_nilai'], 1)) ?></strong>
                <span class="dash-metric-hint">Skala 0&ndash;100</span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <section class="dash-panel h-100" aria-labelledby="dashChartTitle">
                <header class="dash-panel-head">
                    <div>
                        <span class="dash-kicker">01 &mdash; Distribusi</span>
                        <h3 id="dashChartTitle">Sebaran siswa per kelas</h3>
                    </div>
                    <span class="dash-tag">TA <?= e($tahunAjaran) ?></span>
                </header>
                <div class="dash-panel-body">
                    <?php if (empty($chartKelas['labels'])): ?>
                        <div class="empty-state dash-empty">
                            <i class="bi bi-bar-chart" aria-hidden="true"></i>
                            <strong>Belum ada data kelas</strong>
                            <span>Tambahkan kelas dan siswa untuk melihat grafik.</span>
                        </div>
                    <?php else: ?>
                        <div class="dash-chart"><canvas id="chartSiswaKelas"></canvas></div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <div class="col-xl-5">
            <section class="dash-panel h-100" aria-labelledby="dashRankTitle">
                <header class="dash-panel-head">
                    <div>
                        <span class="dash-kicker">02 &mdash; Capaian</span>
                        <h3 id="dashRankTitle">Rata-rata nilai per mapel</h3>
                    </div>
                    <span class="dash-tag">Rata-rata <?= e(angka($stats['rata_nilai'], 1)) ?></span>
                </header>
                <div class="dash-panel-body">
                    <?php if (empty($mapelRanking)): ?>
                        <div class="empty-state dash-empty">
                            <i class="bi bi-graph-up" aria-hidden="true"></i>
                            <strong>Belum ada data nilai</strong>
                            <span>Input nilai untuk melihat peringkat capaian.</span>
                        </div>
                    <?php else: ?>
                        <ol class="dash-rank">
                            <?php foreach ($mapelRanking as $item):
                                $lebar = max(0, min(100, round($item['value'], 1)));
                            ?>
                                <li class="dash-rank-item">
                                    <span class="dash-rank-name" title="<?= e($item['label']) ?>"><?= e($item['label']) ?></span>
                                    <span class="dash-rank-value"><?= e(angka($item['value'], 1)) ?></span>
                                    <span class="dash-rank-track" aria-hidden="true">
                                        <span class="dash-rank-fill" style="--bar: <?= e((string) $lebar) ?>%"></span>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                        <p class="dash-rank-note">
                            <?php if ($totalMapelNilai > count($mapelRanking)): ?>
                                Menampilkan <?= count($mapelRanking) ?> dari <?= $totalMapelNilai ?> mapel dengan rata-rata tertinggi.
                            <?php else: ?>
                                Diurutkan dari rata-rata nilai tertinggi.
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <section class="dash-panel h-100" aria-labelledby="dashSiswaTitle">
                <header class="dash-panel-head">
                    <div>
                        <span class="dash-kicker">03 &mdash; Pendaftaran</span>
                        <h3 id="dashSiswaTitle">Siswa terbaru</h3>
                    </div>
                    <a class="dash-panel-link" href="<?= e(route('siswa')) ?>">
                        Lihat semua <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </header>
                <?php if (empty($latestSiswa)): ?>
                    <div class="empty-state dash-empty">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        <strong>Belum ada siswa</strong>
                        <span>Data siswa akan tampil di sini.</span>
                    </div>
                <?php else: ?>
                    <ul class="dash-list">
                        <?php foreach ($latestSiswa as $row): ?>
                            <li class="dash-list-item">
                                <span class="dash-avatar" aria-hidden="true"><?= e(inisial($row['nama'])) ?></span>
                                <div class="dash-item-main">
                                    <a class="dash-item-title" href="<?= e(route('siswa/show', ['id' => $row['id']])) ?>">
                                        <?= e($row['nama']) ?>
                                    </a>
                                    <span class="dash-item-meta">
                                        <?= e($row['nis']) ?> &middot; <?= e($row['nama_kelas'] ?: 'Belum ada kelas') ?>
                                    </span>
                                </div>
                                <?php if (!empty($row['created_at'])): ?>
                                    <span class="dash-item-date"><?= e(tanggal($row['created_at'])) ?></span>
                                <?php endif; ?>
                                <a class="dash-row-arrow" href="<?= e(route('siswa/show', ['id' => $row['id']])) ?>"
                                   aria-label="Lihat detail <?= e($row['nama']) ?>">
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>

        <div class="col-xl-5">
            <section class="dash-panel h-100" aria-labelledby="dashNilaiTitle">
                <header class="dash-panel-head">
                    <div>
                        <span class="dash-kicker">04 &mdash; Penilaian</span>
                        <h3 id="dashNilaiTitle">Nilai terbaru</h3>
                    </div>
                    <a class="dash-panel-link" href="<?= e(route('nilai')) ?>">
                        Lihat semua <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </header>
                <?php if (empty($latestNilai)): ?>
                    <div class="empty-state dash-empty">
                        <i class="bi bi-clipboard-data" aria-hidden="true"></i>
                        <strong>Belum ada nilai</strong>
                        <span>Data nilai akan tampil di sini.</span>
                    </div>
                <?php else: ?>
                    <ul class="dash-list">
                        <?php foreach ($latestNilai as $row): ?>
                            <li class="dash-list-item">
                                <span class="dash-score is-<?= e(predikat_class($row['nilai'])) ?>">
                                    <strong><?= e(angka($row['nilai'], 1)) ?></strong>
                                    <small><?= e(predikat($row['nilai'])) ?></small>
                                </span>
                                <div class="dash-item-main">
                                    <span class="dash-item-title"><?= e($row['nama_siswa']) ?></span>
                                    <span class="dash-item-meta">
                                        <?= e($row['nama_mapel']) ?> &middot; <?= e($row['jenis_nilai']) ?>
                                    </span>
                                </div>
                                <a class="dash-row-arrow" href="<?= e(route('nilai/edit', ['id' => $row['id']])) ?>"
                                   aria-label="Edit nilai <?= e($row['nama_siswa']) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>

</div>

<?php if (!empty($chartKelas['labels'])):
    $kelasJson = json_encode($chartKelas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $inlineScript = <<<HTML
<script>
(function () {
    if (typeof Chart === "undefined") { return; }

    var kelasData = {$kelasJson};
    var canvas = document.getElementById("chartSiswaKelas");
    if (!canvas || !kelasData.labels.length) { return; }

    new Chart(canvas, {
        type: "bar",
        data: {
            labels: kelasData.labels,
            datasets: [{
                label: "Jumlah siswa",
                data: kelasData.values,
                backgroundColor: "rgba(181, 133, 47, .82)",
                hoverBackgroundColor: "rgba(148, 105, 30, 1)",
                borderRadius: 4,
                maxBarThickness: 34
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "#101c2c",
                    padding: 10,
                    displayColors: false,
                    titleFont: { family: "Segoe UI, system-ui, sans-serif", size: 12 },
                    bodyFont: { family: "Segoe UI, system-ui, sans-serif", size: 12 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: "#6f6b61", font: { size: 11 } },
                    grid: { color: "#ece5d8" }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: "#6f6b61", font: { size: 11 }, maxRotation: 40, minRotation: 0 }
                }
            }
        }
    });
})();
</script>
HTML;
endif;
