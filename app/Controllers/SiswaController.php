<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use PDOException;

final class SiswaController extends Controller
{
    /** @var Siswa */
    private $siswa;

    public function __construct()
    {
        $this->siswa = new Siswa();
    }

    public function index(): void
    {
        $filters = [
            'q'        => input_get('q'),
            'kelas_id' => input_get('kelas_id'),
            'status'   => input_get('status'),
        ];

        $result = $this->siswa->paginateFiltered(
            $filters,
            $this->currentPageNumber(),
            APP_ITEMS_PER_PAGE
        );

        $this->view('siswa/index', [
            'title'         => 'Data Siswa',
            'siswa'         => $result['data'],
            'meta'          => $result['meta'],
            'filters'       => $filters,
            'stats'         => $this->siswa->statusCounts() + [
                'tanpa_kelas' => $this->siswa->countWithoutKelas(),
            ],
            'paginationUrl' => array_filter($filters, static function ($value): bool {
                return $value !== '' && $value !== null;
            }),
            'kelasOptions'  => (new Kelas())->options(),
        ]);
    }

    public function create(): void
    {
        $this->view('siswa/create', [
            'title'        => 'Tambah Siswa',
            'kelasOptions' => (new Kelas())->options(),
            'tahunAjaran'  => config('academic_year'),
        ]);
    }

    public function store(): void
    {
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'siswa/create');
        }

        try {
            $this->siswa->create($data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['nis' => 'NIS atau NISN sudah digunakan oleh siswa lain.'],
                    $data,
                    'siswa/create'
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data siswa berhasil ditambahkan.', 'siswa');
    }

    public function edit(): void
    {
        $id = $this->requireId();
        $siswa = $this->siswa->find($id);
        if (!$siswa) {
            $this->notFound('Data siswa tidak ditemukan.');
        }

        $this->view('siswa/edit', [
            'title'        => 'Edit Siswa',
            'siswa'        => $siswa,
            'kelasOptions' => (new Kelas())->options(),
        ]);
    }

    public function update(): void
    {
        $id = $this->requireId();
        $siswa = $this->siswa->find($id);
        if (!$siswa) {
            $this->notFound('Data siswa tidak ditemukan.');
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'siswa/edit', ['id' => $id]);
        }

        try {
            $this->siswa->update($id, $data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(
                    ['nis' => 'NIS atau NISN sudah digunakan oleh siswa lain.'],
                    $data,
                    'siswa/edit',
                    ['id' => $id]
                );
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data siswa berhasil diperbarui.', 'siswa');
    }

    public function delete(): void
    {
        $id = $this->requireId();
        $siswa = $this->siswa->find($id);
        if (!$siswa) {
            $this->notFound('Data siswa tidak ditemukan.');
        }

        $this->siswa->delete($id);
        $this->redirectWith(
            'success',
            'Data siswa "' . $siswa['nama'] . '" berhasil dihapus.',
            'siswa'
        );
    }

    public function show(): void
    {
        $id = $this->requireId();
        $siswa = $this->siswa->findDetail($id);
        if (!$siswa) {
            $this->notFound('Data siswa tidak ditemukan.');
        }

        $nilaiModel = new Nilai();
        $nilaiRows = $nilaiModel->bySiswa($id);

        $total = 0.0;
        $count = 0;
        $perMapel = [];
        foreach ($nilaiRows as $row) {
            $total += (float) $row['nilai'];
            $count++;

            $mapelId = (int) $row['mapel_id'];
            if (!isset($perMapel[$mapelId])) {
                $perMapel[$mapelId] = [
                    'mapel'    => $row['nama_mapel'],
                    'kode'     => $row['kode_mapel'],
                    'kkm'      => (int) $row['kkm'],
                    'nilai'    => [],
                    'total'    => 0.0,
                    'jumlah'   => 0,
                ];
            }
            $perMapel[$mapelId]['nilai'][$row['jenis_nilai']] = $row['nilai'];
            $perMapel[$mapelId]['total'] += (float) $row['nilai'];
            $perMapel[$mapelId]['jumlah']++;
        }

        foreach ($perMapel as $mapelId => $item) {
            $perMapel[$mapelId]['rata_rata'] = $item['jumlah'] > 0
                ? round($item['total'] / $item['jumlah'], 2)
                : 0.0;
        }

        $this->view('siswa/show', [
            'title'     => 'Detail Siswa',
            'siswa'     => $siswa,
            'nilaiRows' => $nilaiRows,
            'perMapel'  => $perMapel,
            'rataRata'  => $count > 0 ? round($total / $count, 2) : 0.0,
        ]);
    }

    /** @return array<string,mixed> */
    private function collectInput(): array
    {
        return [
            'nis'           => input_post('nis'),
            'nisn'          => input_post('nisn') !== '' ? input_post('nisn') : null,
            'nama'          => input_post('nama'),
            'jenis_kelamin' => input_post('jenis_kelamin'),
            'tempat_lahir'  => input_post('tempat_lahir') !== '' ? input_post('tempat_lahir') : null,
            'tanggal_lahir' => input_post('tanggal_lahir') !== '' ? input_post('tanggal_lahir') : null,
            'alamat'        => input_post('alamat') !== '' ? input_post('alamat') : null,
            'no_hp'         => input_post('no_hp') !== '' ? input_post('no_hp') : null,
            'email'         => input_post('email') !== '' ? input_post('email') : null,
            'kelas_id'      => input_post('kelas_id') !== '' ? (int) input_post('kelas_id') : null,
            'tahun_masuk'   => input_post('tahun_masuk') !== '' ? (int) input_post('tahun_masuk') : null,
            'status'        => input_post('status') !== '' ? input_post('status') : 'aktif',
        ];
    }

    /** @param array<string,mixed> $data @return array<string,string> */
    private function validate(array $data, ?int $ignoreId): array
    {
        $ignore = $ignoreId !== null ? ',' . $ignoreId : '';

        $validator = new Validator($data);

        return $validator->validate([
            'nis'           => 'required|maxlen:20|unique:siswa,nis' . $ignore,
            'nisn'          => 'maxlen:20|unique:siswa,nisn' . $ignore,
            'nama'          => 'required|maxlen:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'maxlen:100',
            'tanggal_lahir' => 'date',
            'no_hp'         => 'maxlen:20',
            'email'         => 'email|maxlen:100',
            'kelas_id'      => 'integer',
            'tahun_masuk'   => 'integer|min:1900|max:2100',
            'status'        => 'required|in:aktif,lulus,pindah,nonaktif',
        ], [
            'nis'           => 'NIS',
            'nisn'          => 'NISN',
            'nama'          => 'Nama siswa',
            'jenis_kelamin' => 'Jenis kelamin',
            'tempat_lahir'  => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'no_hp'         => 'No. HP',
            'email'         => 'Email',
            'kelas_id'      => 'Kelas',
            'tahun_masuk'   => 'Tahun masuk',
            'status'        => 'Status',
        ]);
    }
}
