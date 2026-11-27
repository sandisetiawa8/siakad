<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Services\ReportService;

final class LaporanController extends Controller
{
    public function index(): void
    {
        $this->view('laporan/index', [
            'title'        => 'Laporan PDF & Excel',
            'kelasOptions' => (new Kelas())->options(),
            'mapelOptions' => (new Mapel())->options(),
            'tahunList'    => (new Kelas())->tahunAjaranList(),
            'counts'       => [
                'siswa' => (new Siswa())->countAll(),
                'guru'  => (new Guru())->countAll(),
                'kelas' => (new Kelas())->countAll(),
                'mapel' => (new Mapel())->countAll(),
                'nilai' => (new Nilai())->countAll(),
            ],
            'defaults'     => [
                'tahun_ajaran' => config('academic_year'),
                'semester'     => config('semester'),
            ],
        ]);
    }

    public function preview(): void
    {
        $type = $this->validType(input_get('jenis'));
        $filters = $this->filtersFromRequest();
        $report = ReportService::build($type, $filters);

        $this->view('laporan/preview', [
            'title'  => 'Pratinjau ' . $report['title'],
            'report' => $report,
            'filters' => $filters,
        ]);
    }

    public function export(): void
    {
        $type = $this->validType(input_post('jenis'));
        $format = input_post('format') === 'excel' ? 'excel' : 'pdf';
        $filters = $this->filtersFromRequest();
        $report = ReportService::build($type, $filters);

        $baseFilename = 'laporan-' . $type . '-' . date('Ymd-His');

        if ($format === 'excel') {
            ReportService::excel($report, $baseFilename);
        }

        ReportService::pdf($report, $baseFilename);
    }

    private function validType(string $type): string
    {
        return in_array($type, ReportService::TYPES, true) ? $type : 'siswa';
    }

    /** @return array<string,mixed> */
    private function filtersFromRequest(): array
    {
        $source = is_post() ? $_POST : $_GET;

        $semester = (string) ($source['semester'] ?? '');
        if (!in_array($semester, ['Ganjil', 'Genap'], true)) {
            $semester = '';
        }

        $jenisNilai = (string) ($source['jenis_nilai'] ?? '');
        if (!in_array($jenisNilai, ['Tugas', 'UTS', 'UAS', 'Praktik'], true)) {
            $jenisNilai = '';
        }

        $status = (string) ($source['status'] ?? '');
        if (!in_array($status, ['aktif', 'nonaktif', 'lulus', 'pindah'], true)) {
            $status = '';
        }

        return [
            'q'            => trim((string) ($source['q'] ?? '')),
            'kelas_id'     => (int) ($source['kelas_id'] ?? 0),
            'mapel_id'     => (int) ($source['mapel_id'] ?? 0),
            'semester'     => $semester,
            'tahun_ajaran' => trim((string) ($source['tahun_ajaran'] ?? '')),
            'jenis_nilai'  => $jenisNilai,
            'status'       => $status,
            'kelompok'     => trim((string) ($source['kelompok'] ?? '')),
        ];
    }
}
