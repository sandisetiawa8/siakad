<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Guru;
use App\Models\Kelas;
use PDOException;

final class KelasController extends Controller
{
    /** @var Kelas */
    private $kelas;

    public function __construct()
    {
        $this->kelas = new Kelas();
    }

    public function index(): void
    {
        $filters = [
            'q'            => input_get('q'),
            'tahun_ajaran' => input_get('tahun_ajaran'),
        ];

        $result = $this->kelas->paginateFiltered(
            $filters,
            $this->currentPageNumber(),
            APP_ITEMS_PER_PAGE
        );

        $this->view('kelas/index', [
            'title'         => 'Data Kelas',
            'kelas'         => $result['data'],
            'meta'          => $result['meta'],
            'filters'       => $filters,
            'stats'         => $this->kelas->stats(),
            'paginationUrl' => array_filter($filters, static function ($value): bool {
                return $value !== '' && $value !== null;
            }),
            'tahunList'     => $this->kelas->tahunAjaranList(),
        ]);
    }

    public function create(): void
    {
        $this->view('kelas/create', [
            'title'        => 'Tambah Kelas',
            'guruOptions'  => (new Guru())->options(),
            'tahunDefault' => config('academic_year'),
        ]);
    }

    public function store(): void
    {
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'kelas/create');
        }

        try {
            $this->kelas->create($data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['nama_kelas' => 'Nama kelas sudah ada pada tahun ajaran tersebut.'],
                    $data,
                    'kelas/create'
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data kelas berhasil ditambahkan.', 'kelas');
    }

    public function edit(): void
    {
        $id = $this->requireId();
        $kelas = $this->kelas->find($id);
        if (!$kelas) {
            $this->notFound('Data kelas tidak ditemukan.');
        }

        $this->view('kelas/edit', [
            'title'       => 'Edit Kelas',
            'kelas'       => $kelas,
            'guruOptions' => (new Guru())->options(),
        ]);
    }

    public function update(): void
    {
        $id = $this->requireId();
        $kelas = $this->kelas->find($id);
        if (!$kelas) {
            $this->notFound('Data kelas tidak ditemukan.');
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'kelas/edit', ['id' => $id]);
        }

        try {
            $this->kelas->update($id, $data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['nama_kelas' => 'Nama kelas sudah ada pada tahun ajaran tersebut.'],
                    $data,
                    'kelas/edit',
                    ['id' => $id]
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data kelas berhasil diperbarui.', 'kelas');
    }

    public function delete(): void
    {
        $id = $this->requireId();
        $kelas = $this->kelas->find($id);
        if (!$kelas) {
            $this->notFound('Data kelas tidak ditemukan.');
        }

        $jumlahSiswa = $this->kelas->studentCount($id);
        if ($jumlahSiswa > 0) {
            $this->redirectWith(
                'danger',
                'Kelas tidak dapat dihapus karena masih memiliki ' . $jumlahSiswa . ' siswa. '
                . 'Pindahkan siswa ke kelas lain terlebih dahulu.',
                'kelas'
            );
        }

        $this->kelas->delete($id);
        $this->redirectWith('success', 'Data kelas "' . $kelas['nama_kelas'] . '" berhasil dihapus.', 'kelas');
    }

    public function show(): void
    {
        $id = $this->requireId();
        $kelas = $this->kelas->findDetail($id);
        if (!$kelas) {
            $this->notFound('Data kelas tidak ditemukan.');
        }

        $this->view('kelas/show', [
            'title'    => 'Detail Kelas',
            'kelas'    => $kelas,
            'students' => $this->kelas->students($id),
        ]);
    }

    /** @return array<string,mixed> */
    private function collectInput(): array
    {
        return [
            'nama_kelas'    => input_post('nama_kelas'),
            'tingkat'       => input_post('tingkat'),
            'jurusan'       => input_post('jurusan') !== '' ? input_post('jurusan') : null,
            'wali_kelas_id' => input_post('wali_kelas_id') !== '' ? (int) input_post('wali_kelas_id') : null,
            'tahun_ajaran'  => input_post('tahun_ajaran'),
        ];
    }

    /** @param array<string,mixed> $data @return array<string,string> */
    private function validate(array $data, ?int $ignoreId): array
    {
        $validator = new Validator($data);
        $errors = $validator->validate([
            'nama_kelas'    => 'required|maxlen:50',
            'tingkat'       => 'required|in:X,XI,XII',
            'jurusan'       => 'maxlen:50',
            'wali_kelas_id' => 'integer',
            'tahun_ajaran'  => 'required|maxlen:9',
        ], [
            'nama_kelas'    => 'Nama kelas',
            'tingkat'       => 'Tingkat',
            'jurusan'       => 'Jurusan',
            'wali_kelas_id' => 'Wali kelas',
            'tahun_ajaran'  => 'Tahun ajaran',
        ]);

        if (!isset($errors['tahun_ajaran']) && !preg_match('#^\d{4}/\d{4}$#', (string) $data['tahun_ajaran'])) {
            $errors['tahun_ajaran'] = 'Format tahun ajaran harus YYYY/YYYY, contoh 2025/2026.';
        }

        if ($errors === [] && $this->kelas->existsNamaTahun(
            (string) $data['nama_kelas'],
            (string) $data['tahun_ajaran'],
            $ignoreId
        )) {
            $errors['nama_kelas'] = 'Nama kelas sudah ada pada tahun ajaran tersebut.';
        }

        return $errors;
    }
}
