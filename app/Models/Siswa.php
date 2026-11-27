<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;
use PDO;

final class Siswa extends BaseModel
{
    protected $table = 'siswa';
    protected $fillable = [
        'nis', 'nisn', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'alamat', 'no_hp', 'email', 'kelas_id', 'tahun_masuk', 'status',
    ];

    /**
     * @param array<string,mixed> $filters
     * @return array{data:array<int,array<string,mixed>>,meta:array<string,int>}
     */
    public function paginateFiltered(array $filters, int $page, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(s.nama LIKE :q1 OR s.nis LIKE :q2 OR s.nisn LIKE :q3)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
            $params[':q3'] = '%' . $q . '%';
        }

        $kelasId = (int) ($filters['kelas_id'] ?? 0);
        if ($kelasId > 0) {
            $where[] = 's.kelas_id = :kelas_id';
            $params[':kelas_id'] = $kelasId;
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status !== '') {
            $where[] = 's.status = :status';
            $params[':status'] = $status;
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare('SELECT COUNT(*) FROM siswa s' . $whereSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = Paginator::meta($total, $perPage, $page);

        $sql = 'SELECT s.*, k.nama_kelas, k.tingkat, k.jurusan
                FROM siswa s
                LEFT JOIN kelas k ON k.id = s.kelas_id'
            . $whereSql
            . ' ORDER BY s.nama ASC LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $meta['per_page'], PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], PDO::PARAM_INT);
        $stmt->execute();

        return ['data' => $stmt->fetchAll(), 'meta' => $meta];
    }

    /** @return array<string,mixed>|null */
    public function findDetail(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, k.nama_kelas, k.tingkat, k.jurusan, k.tahun_ajaran,
                    g.nama AS wali_kelas
             FROM siswa s
             LEFT JOIN kelas k ON k.id = s.kelas_id
             LEFT JOIN guru g ON g.id = k.wali_kelas_id
             WHERE s.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @return array<int,array<string,mixed>> */
    public function options(bool $activeOnly = true): array
    {
        $sql = 'SELECT s.id, s.nis, s.nama, s.kelas_id, k.nama_kelas
                FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id';
        if ($activeOnly) {
            $sql .= ' WHERE s.status = "aktif"';
        }
        $sql .= ' ORDER BY s.nama ASC';

        return $this->db->query($sql)->fetchAll();
    }

    /** @return array<int,array<string,mixed>> */
    public function latest(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.id, s.nis, s.nama, s.jenis_kelamin, s.created_at, k.nama_kelas
             FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id
             ORDER BY s.created_at DESC, s.id DESC LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countActive(): int
    {
        return $this->countAll('status = :status', [':status' => 'aktif']);
    }

    /** @return array<string,int> */
    public function statusCounts(): array
    {
        $rows = $this->db->query(
            'SELECT status, COUNT(*) AS jumlah FROM siswa GROUP BY status'
        )->fetchAll();

        $counts = ['total' => 0, 'aktif' => 0, 'lulus' => 0, 'pindah' => 0, 'nonaktif' => 0];
        foreach ($rows as $row) {
            $status = (string) ($row['status'] ?? '');
            $jumlah = (int) ($row['jumlah'] ?? 0);
            $counts['total'] += $jumlah;
            if (array_key_exists($status, $counts)) {
                $counts[$status] = $jumlah;
            }
        }

        return $counts;
    }

    public function countWithoutKelas(): int
    {
        return $this->countAll('kelas_id IS NULL');
    }

    /** @return array<int,array<string,mixed>> */
    public function perKelas(): array
    {
        return $this->db->query(
            'SELECT k.id, k.nama_kelas, COUNT(s.id) AS jumlah
             FROM kelas k
             LEFT JOIN siswa s ON s.kelas_id = k.id AND s.status = "aktif"
             GROUP BY k.id, k.nama_kelas
             ORDER BY k.tingkat ASC, k.nama_kelas ASC'
        )->fetchAll();
    }

    /** @param array<string,mixed> $filters @return array<int,array<string,mixed>> */
    public function reportData(array $filters): array
    {
        $where = [];
        $params = [];

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(s.nama LIKE :q1 OR s.nis LIKE :q2 OR s.nisn LIKE :q3)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
            $params[':q3'] = '%' . $q . '%';
        }

        $kelasId = (int) ($filters['kelas_id'] ?? 0);
        if ($kelasId > 0) {
            $where[] = 's.kelas_id = :kelas_id';
            $params[':kelas_id'] = $kelasId;
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status !== '') {
            $where[] = 's.status = :status';
            $params[':status'] = $status;
        }

        $sql = 'SELECT s.nis, s.nisn, s.nama, s.jenis_kelamin, s.tempat_lahir,
                       s.tanggal_lahir, s.no_hp, s.email, s.alamat, s.status,
                       s.tahun_masuk, k.nama_kelas, k.tingkat, k.jurusan
                FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY k.nama_kelas ASC, s.nama ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
