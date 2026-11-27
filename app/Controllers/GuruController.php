<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Guru;
use PDOException;

final class GuruController extends Controller
{
    /** @var Guru */
    private $guru;

    public function __construct()
    {
        $this->guru = new Guru();
    }

    public function index(): void
    {
        $filters = [
            'q'      => input_get('q'),
            'status' => input_get('status'),
        ];

        $result = $this->guru->paginateFiltered(
            $filters,
            $this->currentPageNumber(),
            APP_ITEMS_PER_PAGE
        );

        $this->view('guru/index', [
            'title'         => 'Data Guru',
            'guru'          => $result['data'],
            'meta'          => $result['meta'],
            'filters'       => $filters,
            'stats'         => $this->guru->stats(),
            'paginationUrl' => array_filter($filters, static function ($value): bool {
                return $value !== '' && $value !== null;
            }),
        ]);
    }

    public function create(): void
    {
        $this->view('guru/create', [
            'title' => 'Tambah Guru',
        ]);
    }

    public function store(): void
    {
        $data = $this->collectInput();
        $errors = $this->validate($data, null);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'guru/create');
        }

        try {
            $this->guru->create($data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(['nip' => 'NIP sudah digunakan.'], $data, 'guru/create');
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data guru berhasil ditambahkan.', 'guru');
    }

    public function edit(): void
    {
        $id = $this->requireId();
        $guru = $this->guru->find($id);
        if (!$guru) {
            $this->notFound('Data guru tidak ditemukan.');
        }

        $this->view('guru/edit', [
            'title' => 'Edit Guru',
            'guru'  => $guru,
        ]);
    }

    public function update(): void
    {
        $id = $this->requireId();
        $guru = $this->guru->find($id);
        if (!$guru) {
            $this->notFound('Data guru tidak ditemukan.');
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            $this->backWithErrors($errors, $data, 'guru/edit', ['id' => $id]);
        }

        try {
            $this->guru->update($id, $data);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                $this->backWithErrors(['nip' => 'NIP sudah digunakan.'], $data, 'guru/edit', ['id' => $id]);
            }
            throw $e;
        }

        $this->redirectWith('success', 'Data guru berhasil diperbarui.', 'guru');
    }

    public function delete(): void
    {
        $id = $this->requireId();
        $guru = $this->guru->find($id);
        if (!$guru) {
            $this->notFound('Data guru tidak ditemukan.');
        }

        $this->guru->delete($id);
        $this->redirectWith('success', 'Data guru "' . $guru['nama'] . '" berhasil dihapus.', 'guru');
    }

    public function show(): void
    {
        $id = $this->requireId();
        $guru = $this->guru->findDetail($id);
        if (!$guru) {
            $this->notFound('Data guru tidak ditemukan.');
        }

        $this->view('guru/show', [
            'title' => 'Detail Guru',
            'guru'  => $guru,
        ]);
    }

    /** @return array<string,mixed> */
    private function collectInput(): array
    {
        return [
            'nip'           => input_post('nip'),
            'nama'          => input_post('nama'),
            'jenis_kelamin' => input_post('jenis_kelamin'),
            'tanggal_lahir' => input_post('tanggal_lahir') !== '' ? input_post('tanggal_lahir') : null,
            'no_hp'         => input_post('no_hp') !== '' ? input_post('no_hp') : null,
            'email'         => input_post('email') !== '' ? input_post('email') : null,
            'alamat'        => input_post('alamat') !== '' ? input_post('alamat') : null,
            'status'        => input_post('status') !== '' ? input_post('status') : 'aktif',
        ];
    }

    /** @param array<string,mixed> $data @return array<string,string> */
    private function validate(array $data, ?int $ignoreId): array
    {
        $ignore = $ignoreId !== null ? ',' . $ignoreId : '';

        $validator = new Validator($data);

        return $validator->validate([
            'nip'           => 'required|maxlen:30|unique:guru,nip' . $ignore,
            'nama'          => 'required|maxlen:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'date',
            'no_hp'         => 'maxlen:20',
            'email'         => 'email|maxlen:100',
            'status'        => 'required|in:aktif,nonaktif',
        ], [
            'nip'           => 'NIP',
            'nama'          => 'Nama guru',
            'jenis_kelamin' => 'Jenis kelamin',
            'tanggal_lahir' => 'Tanggal lahir',
            'no_hp'         => 'No. HP',
            'email'         => 'Email',
            'status'        => 'Status',
        ]);
    }
}
