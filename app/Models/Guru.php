<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;
use PDO;

final class Guru extends BaseModel
{
    protected $table = 'guru';
    protected $fillable = [
        'nip', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'email', 'alamat', 'status',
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
            $where[] = '(nama LIKE :q1 OR nip LIKE :q2 OR email LIKE :q3)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
            $params[':q3'] = '%' . $q . '%';
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status !== '') {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare('SELECT COUNT(*) FROM guru' . $whereSql);
        $countStmt->execute($params);
        $meta = Paginator::meta((int) $countStmt->fetchColumn(), $perPage, $page);

        $sql = 'SELECT g.*,
                       (SELECT COUNT(*) FROM mapel m WHERE m.guru_id = g.id) AS jumlah_mapel,
                       (SELECT COUNT(*) FROM kelas k WHERE k.wali_kelas_id = g.id) AS jumlah_kelas
                FROM guru g' . $whereSql
            . ' ORDER BY g.nama ASC LIMIT :limit OFFSET :offset';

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
        $guru = $this->find($id);
        if (!$guru) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT * FROM mapel WHERE guru_id = :id ORDER BY nama_mapel ASC');
        $stmt->execute([':id' => $id]);
        $guru['mapel'] = $stmt->fetchAll();

        $stmt = $this->db->prepare('SELECT * FROM kelas WHERE wali_kelas_id = :id ORDER BY nama_kelas ASC');
        $stmt->execute([':id' => $id]);
        $guru['kelas_diampu'] = $stmt->fetchAll();

        return $guru;
    }

    /** @return array<int,array<string,mixed>> */
    public function options(): array
    {
        return $this->db->query(
            'SELECT id, nip, nama FROM guru WHERE status = "aktif" ORDER BY nama ASC'
        )->fetchAll();
    }

    public function countActive(): int
    {
        return $this->countAll('status = :status', [':status' => 'aktif']);
    }

    /** @return array<string,int> */
    public function stats(): array
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS total,
                    SUM(CASE WHEN status = "aktif" THEN 1 ELSE 0 END) AS aktif
             FROM guru'
        )->fetch();

        $total = (int) ($row['total'] ?? 0);
        $aktif = (int) ($row['aktif'] ?? 0);

        $mapel = (int) $this->db->query(
            'SELECT COUNT(*) FROM mapel WHERE guru_id IS NOT NULL'
        )->fetchColumn();

        $wali = (int) $this->db->query(
            'SELECT COUNT(DISTINCT wali_kelas_id) FROM kelas WHERE wali_kelas_id IS NOT NULL'
        )->fetchColumn();

        return [
            'total'    => $total,
            'aktif'    => $aktif,
            'nonaktif' => max(0, $total - $aktif),
            'mapel'    => $mapel,
            'wali'     => $wali,
        ];
    }

    /** @param array<string,mixed> $filters @return array<int,array<string,mixed>> */
    public function reportData(array $filters): array
    {
        $where = [];
        $params = [];

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(nama LIKE :q1 OR nip LIKE :q2)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status !== '') {
            $where[] = 'status = :status';
            $params[':status'] = $status;
        }

        $sql = 'SELECT nip, nama, jenis_kelamin, tanggal_lahir, no_hp, email, alamat, status
                FROM guru'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY nama ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
