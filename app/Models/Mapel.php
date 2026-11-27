<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;
use PDO;

final class Mapel extends BaseModel
{
    protected $table = 'mapel';
    protected $fillable = ['kode', 'nama_mapel', 'kelompok', 'kkm', 'guru_id'];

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
            $where[] = '(m.nama_mapel LIKE :q1 OR m.kode LIKE :q2 OR g.nama LIKE :q3)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
            $params[':q3'] = '%' . $q . '%';
        }

        $kelompok = (string) ($filters['kelompok'] ?? '');
        if ($kelompok !== '') {
            $where[] = 'm.kelompok = :kelompok';
            $params[':kelompok'] = $kelompok;
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare(
            'SELECT COUNT(*) FROM mapel m LEFT JOIN guru g ON g.id = m.guru_id' . $whereSql
        );
        $countStmt->execute($params);
        $meta = Paginator::meta((int) $countStmt->fetchColumn(), $perPage, $page);

        $sql = 'SELECT m.*, g.nama AS guru_pengampu,
                       (SELECT COUNT(*) FROM nilai n WHERE n.mapel_id = m.id) AS jumlah_nilai
                FROM mapel m LEFT JOIN guru g ON g.id = m.guru_id'
            . $whereSql
            . ' ORDER BY m.nama_mapel ASC LIMIT :limit OFFSET :offset';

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
            'SELECT m.*, g.nama AS guru_pengampu, g.nip AS guru_nip
             FROM mapel m LEFT JOIN guru g ON g.id = m.guru_id
             WHERE m.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @return array<int,array<string,mixed>> */
    public function options(): array
    {
        return $this->db->query('SELECT id, kode, nama_mapel, kkm FROM mapel ORDER BY nama_mapel ASC')
            ->fetchAll();
    }

    /** @return array<int,string> */
    public function kelompokList(): array
    {
        return $this->db->query('SELECT DISTINCT kelompok FROM mapel ORDER BY kelompok ASC')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function nilaiCount(int $mapelId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM nilai WHERE mapel_id = :id');
        $stmt->execute([':id' => $mapelId]);

        return (int) $stmt->fetchColumn();
    }

    /** @return array<int,array<string,mixed>> */
    public function averagePerMapel(): array
    {
        return $this->db->query(
            'SELECT m.nama_mapel, ROUND(AVG(n.nilai), 2) AS rata_rata
             FROM mapel m LEFT JOIN nilai n ON n.mapel_id = m.id
             GROUP BY m.id, m.nama_mapel
             ORDER BY m.nama_mapel ASC'
        )->fetchAll();
    }

    /** @param array<string,mixed> $filters @return array<int,array<string,mixed>> */
    public function reportData(array $filters): array
    {
        $where = [];
        $params = [];

        $kelompok = (string) ($filters['kelompok'] ?? '');
        if ($kelompok !== '') {
            $where[] = 'm.kelompok = :kelompok';
            $params[':kelompok'] = $kelompok;
        }

        $sql = 'SELECT m.kode, m.nama_mapel, m.kelompok, m.kkm,
                       g.nama AS guru_pengampu, g.nip AS guru_nip
                FROM mapel m LEFT JOIN guru g ON g.id = m.guru_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY m.nama_mapel ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
