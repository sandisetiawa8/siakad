<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Guru;
use App\Models\Mapel;
use PDOException;

final class MapelController extends Controller
{
    /** @var Mapel */
    private $mapel;

    public function __construct()
    {
        $this->mapel = new Mapel();
    }

    public function index(): void
    {
        $filters = [
            'q'        => input_get('q'),
            'kelompok' => input_get('kelompok'),
        ];

        $result = $this->mapel->paginateFiltered(
            $filters,
            $this->currentPageNumber(),
            APP_ITEMS_PER_PAGE
        );

        $this->view('mapel/index', [
            'title'         => 'Data Mata Pelajaran',
            'mapel'         => $result['data'],
            'meta'          => $result['meta'],
            'filters'       => $filters,
            'paginationUrl' => array_filter($filters, static function ($value): bool {
                return $value !== '' && $value !== null;
            }),
            'kelompokList'  => $this->mapel->kelompokList(),
        ]);
    }

    public function create(): void
    {
        $this->view('mapel/create', [
            'title'        => 'Tambah Mata Pelajaran',
            'guruOptions'  => (new Guru())->options(),
            'kelompokList' => $this->mapel->kelompokList(),
        ]);
    }

    public function store(): void
    {
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'mapel/create');
        }

        try {
            $this->mapel->create($data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(['kode' => 'Kode mata pelajaran sudah digunakan.'], $data, 'mapel/create');
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data mata pelajaran berhasil ditambahkan.', 'mapel');
    }

    public function edit(): void
    {
        $id = $this->requireId();
        $mapel = $this->mapel->find($id);
        if (!$mapel) {
            $this->notFound('Data mata pelajaran tidak ditemukan.');
        }

        $this->view('mapel/edit', [
            'title'        => 'Edit Mata Pelajaran',
            'mapel'        => $mapel,
            'guruOptions'  => (new Guru())->options(),
            'kelompokList' => $this->mapel->kelompokList(),
        ]);
    }

    public function update(): void
    {
        $id = $this->requireId();
        $mapel = $this->mapel->find($id);
        if (!$mapel) {
            $this->notFound('Data mata pelajaran tidak ditemukan.');
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'mapel/edit', ['id' => $id]);
        }

        try {
            $this->mapel->update($id, $data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['kode' => 'Kode mata pelajaran sudah digunakan.'],
                    $data,
                    'mapel/edit',
                    ['id' => $id]
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data mata pelajaran berhasil diperbarui.', 'mapel');
    }

    public function delete(): void
    {
        $id = $this->requireId();
        $mapel = $this->mapel->find($id);
        if (!$mapel) {
            $this->notFound('Data mata pelajaran tidak ditemukan.');
        }

        $jumlahNilai = $this->mapel->nilaiCount($id);
        if ($jumlahNilai > 0) {
            $this->redirectWith(
                'danger',
                'Mata pelajaran tidak dapat dihapus karena masih memiliki ' . $jumlahNilai
                . ' data nilai. Hapus data nilai terkait terlebih dahulu.',
                'mapel'
            );
        }

        $this->mapel->delete($id);
        $this->redirectWith(
            'success',
            'Data mata pelajaran "' . $mapel['nama_mapel'] . '" berhasil dihapus.',
            'mapel'
        );
    }

    /** @return array<string,mixed> */
    private function collectInput(): array
    {
        return [
            'kode'       => strtoupper(input_post('kode')),
            'nama_mapel' => input_post('nama_mapel'),
            'kelompok'   => input_post('kelompok') !== '' ? input_post('kelompok') : 'Umum',
            'kkm'        => input_post('kkm') !== '' ? (int) input_post('kkm') : 75,
            'guru_id'    => input_post('guru_id') !== '' ? (int) input_post('guru_id') : null,
        ];
    }

    /** @param array<string,mixed> $data @return array<string,string> */
    private function validate(array $data, ?int $ignoreId): array
    {
        $ignore = $ignoreId !== null ? ',' . $ignoreId : '';
        $validator = new Validator($data);

        return $validator->validate([
            'kode'       => 'required|maxlen:20|unique:mapel,kode' . $ignore,
            'nama_mapel' => 'required|maxlen:100',
            'kelompok'   => 'required|maxlen:50',
            'kkm'        => 'required|integer|between:0,100',
            'guru_id'    => 'integer',
        ], [
            'kode'       => 'Kode mapel',
            'nama_mapel' => 'Nama mata pelajaran',
            'kelompok'   => 'Kelompok',
            'kkm'        => 'KKM',
            'guru_id'    => 'Guru pengampu',
        ]);
    }
}
