<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $siswaModel = new Siswa();
        $guruModel  = new Guru();
        $kelasModel = new Kelas();
        $mapelModel = new Mapel();
        $nilaiModel = new Nilai();

        $perKelas = $siswaModel->perKelas();
        $perMapel = $mapelModel->averagePerMapel();

        $stats = [
            'siswa'       => $siswaModel->countAll(),
            'siswa_aktif' => $siswaModel->countActive(),
            'guru'        => $guruModel->countAll(),
            'guru_aktif'  => $guruModel->countActive(),
            'kelas'       => $kelasModel->countAll(),
            'mapel'       => $mapelModel->countAll(),
            'nilai'       => $nilaiModel->countAll(),
            'rata_nilai'  => $nilaiModel->average(),
        ];

        $chartKelas = [
            'labels' => array_map(static function (array $row): string {
                return (string) $row['nama_kelas'];
            }, $perKelas),
            'values' => array_map(static function (array $row): int {
                return (int) $row['jumlah'];
            }, $perKelas),
        ];

        $chartMapel = [
            'labels' => array_map(static function (array $row): string {
                return (string) $row['nama_mapel'];
            }, $perMapel),
            'values' => array_map(static function (array $row): float {
                return round((float) $row['rata_rata'], 2);
            }, $perMapel),
        ];

        $this->view('dashboard/index', [
            'title'        => 'Dashboard',
            'stats'        => $stats,
            'chartKelas'   => $chartKelas,
            'chartMapel'   => $chartMapel,
            'latestSiswa'  => $siswaModel->latest(5),
            'latestNilai'  => $nilaiModel->latest(5),
            'tahunAjaran'  => config('academic_year'),
            'semester'     => config('semester'),
        ]);
    }
}
