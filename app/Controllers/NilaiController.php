<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use PDOException;

final class NilaiController extends Controller
{
    /** @var Nilai */
    private $nilai;

    public function __construct()
    {
        $this->nilai = new Nilai();
    }

    public function index(): void
    {
        $filters = [
            'q'            => input_get('q'),
            'kelas_id'     => input_get('kelas_id'),
            'mapel_id'     => input_get('mapel_id'),
            'semester'     => input_get('semester'),
            'tahun_ajaran' => input_get('tahun_ajaran'),
            'jenis_nilai'  => input_get('jenis_nilai'),
        ];

        $result = $this->nilai->paginateFiltered(
            $filters,
            $this->currentPageNumber(),
            APP_ITEMS_PER_PAGE
        );

        $this->view('nilai/index', [
            'title'         => 'Data Nilai',
            'nilai'         => $result['data'],
            'meta'          => $result['meta'],
            'filters'       => $filters,
            'paginationUrl' => array_filter($filters, static function ($value): bool {
                return $value !== '' && $value !== null;
            }),
            'kelasOptions'  => (new Kelas())->options(),
            'mapelOptions'  => (new Mapel())->options(),
            'tahunList'     => (new Kelas())->tahunAjaranList(),
        ]);
    }

    public function create(): void
    {
        $this->view('nilai/create', [
            'title'          => 'Tambah Nilai',
            'siswaOptions'   => (new Siswa())->options(false),
            'mapelOptions'   => (new Mapel())->options(),
            'tahunDefault'   => config('academic_year'),
            'semesterDefault' => config('semester'),
            'preselectSiswa' => (int) input_get('siswa_id', 0),
        ]);
    }

    public function store(): void
    {
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'nilai/create');
        }

        try {
            $this->nilai->create($data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['mapel_id' => 'Nilai untuk kombinasi siswa, mapel, jenis, semester, dan tahun ajaran ini sudah ada.'],
                    $data,
                    'nilai/create'
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data nilai berhasil ditambahkan.', 'nilai');
    }

    public function edit(): void
    {
        $id = $this->requireId();
        $nilai = $this->nilai->findDetail($id);
        if (!$nilai) {
            $this->notFound('Data nilai tidak ditemukan.');
        }

        $this->view('nilai/edit', [
            'title'        => 'Edit Nilai',
            'nilai'        => $nilai,
            'siswaOptions' => (new Siswa())->options(false),
            'mapelOptions' => (new Mapel())->options(),
        ]);
    }

    public function update(): void
    {
        $id = $this->requireId();
        $nilai = $this->nilai->find($id);
        if (!$nilai) {
            $this->notFound('Data nilai tidak ditemukan.');
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'nilai/edit', ['id' => $id]);
        }

        try {
            $this->nilai->update($id, $data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['mapel_id' => 'Nilai untuk kombinasi siswa, mapel, jenis, semester, dan tahun ajaran ini sudah ada.'],
                    $data,
                    'nilai/edit',
                    ['id' => $id]
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data nilai berhasil diperbarui.', 'nilai');
    }

    public function delete(): void
    {
        $id = $this->requireId();
        $nilai = $this->nilai->findDetail($id);
        if (!$nilai) {
            $this->notFound('Data nilai tidak ditemukan.');
        }

        $this->nilai->delete($id);
        $this->redirectWith(
            'success',
            'Nilai ' . $nilai['nama_mapel'] . ' (' . $nilai['jenis_nilai'] . ') untuk '
            . $nilai['nama_siswa'] . ' berhasil dihapus.',
            'nilai'
        );
    }

    /** @return array<string,mixed> */
    private function collectInput(): array
    {
        return [
            'siswa_id'     => (int) input_post('siswa_id'),
            'mapel_id'     => (int) input_post('mapel_id'),
            'jenis_nilai'  => input_post('jenis_nilai'),
            'nilai'        => input_post('nilai'),
            'semester'     => input_post('semester'),
            'tahun_ajaran' => input_post('tahun_ajaran'),
            'keterangan'   => input_post('keterangan') !== '' ? input_post('keterangan') : null,
        ];
    }

    /** @param array<string,mixed> $data @return array<string,string> */
    private function validate(array $data, ?int $ignoreId): array
    {
        $validator = new Validator($data);
        $errors = $validator->validate([
            'siswa_id'     => 'required|integer',
            'mapel_id'     => 'required|integer',
            'jenis_nilai'  => 'required|in:Tugas,UTS,UAS,Praktik',
            'nilai'        => 'required|numeric|between:0,100',
            'semester'     => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|maxlen:9',
            'keterangan'   => 'maxlen:255',
        ], [
            'siswa_id'     => 'Siswa',
            'mapel_id'     => 'Mata pelajaran',
            'jenis_nilai'  => 'Jenis nilai',
            'nilai'        => 'Nilai',
            'semester'     => 'Semester',
            'tahun_ajaran' => 'Tahun ajaran',
            'keterangan'   => 'Keterangan',
        ]);

        if (!isset($errors['tahun_ajaran']) && !preg_match('#^\d{4}/\d{4}$#', (string) $data['tahun_ajaran'])) {
            $errors['tahun_ajaran'] = 'Format tahun ajaran harus YYYY/YYYY, contoh 2025/2026.';
        }

        if ($errors === []) {
            if (!(new Siswa())->find((int) $data['siswa_id'])) {
                $errors['siswa_id'] = 'Siswa tidak ditemukan.';
            } elseif (!(new Mapel())->find((int) $data['mapel_id'])) {
                $errors['mapel_id'] = 'Mata pelajaran tidak ditemukan.';
            } elseif ($this->nilai->existsCombination(
                (int) $data['siswa_id'],
                (int) $data['mapel_id'],
                (string) $data['jenis_nilai'],
                (string) $data['semester'],
                (string) $data['tahun_ajaran'],
                $ignoreId
            )) {
                $errors['mapel_id'] = 'Nilai untuk kombinasi siswa, mapel, jenis, semester, dan tahun ajaran ini sudah ada.';
            }
        }

        return $errors;
    }
}
