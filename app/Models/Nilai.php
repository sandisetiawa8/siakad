<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;
use PDO;

final class Nilai extends BaseModel
{
    protected $table = 'nilai';
    protected $fillable = [
        'siswa_id', 'mapel_id', 'jenis_nilai', 'nilai', 'semester', 'tahun_ajaran', 'keterangan',
    ];

    /**
     * @param array<string,mixed> $filters
     * @return array{data:array<int,array<string,mixed>>,meta:array<string,int>}
     */
    public function paginateFiltered(array $filters, int $page, int $perPage = 10): array
    {
        [$whereSql, $params] = $this->buildFilters($filters);

        $countSql = 'SELECT COUNT(*)
                     FROM nilai n
                     JOIN siswa s ON s.id = n.siswa_id
                     JOIN mapel m ON m.id = n.mapel_id'
            . $whereSql;
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $meta = Paginator::meta((int) $countStmt->fetchColumn(), $perPage, $page);

        $sql = 'SELECT n.*, s.nis, s.nama AS nama_siswa, k.nama_kelas,
                       m.nama_mapel, m.kode AS kode_mapel, m.kkm
                FROM nilai n
                JOIN siswa s ON s.id = n.siswa_id
                JOIN mapel m ON m.id = n.mapel_id
                LEFT JOIN kelas k ON k.id = s.kelas_id'
            . $whereSql
            . ' ORDER BY n.updated_at DESC, n.id DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $meta['per_page'], PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], PDO::PARAM_INT);
        $stmt->execute();

        return ['data' => $stmt->fetchAll(), 'meta' => $meta];
    }

    public function existsCombination(
        int $siswaId,
        int $mapelId,
        string $jenisNilai,
        string $semester,
        string $tahunAjaran,
        ?int $ignoreId = null
    ): bool {
        $sql = 'SELECT COUNT(*) FROM nilai
                WHERE siswa_id = :siswa AND mapel_id = :mapel
                  AND jenis_nilai = :jenis AND semester = :semester
                  AND tahun_ajaran = :tahun';
        $params = [
            ':siswa'    => (string) $siswaId,
            ':mapel'    => (string) $mapelId,
            ':jenis'    => $jenisNilai,
            ':semester' => $semester,
            ':tahun'    => $tahunAjaran,
        ];

        if ($ignoreId !== null && $ignoreId > 0) {
            $sql .= ' AND id <> :ignore_id';
            $params[':ignore_id'] = (string) $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /** @return array<string,mixed>|null */
    public function findDetail(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT n.*, s.nis, s.nama AS nama_siswa, k.nama_kelas,
                    m.nama_mapel, m.kode AS kode_mapel, m.kkm
             FROM nilai n
             JOIN siswa s ON s.id = n.siswa_id
             JOIN mapel m ON m.id = n.mapel_id
             LEFT JOIN kelas k ON k.id = s.kelas_id
             WHERE n.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @return array<int,array<string,mixed>> */
    public function bySiswa(int $siswaId): array
    {
        $stmt = $this->db->prepare(
            'SELECT n.*, m.nama_mapel, m.kode AS kode_mapel, m.kkm
             FROM nilai n
             JOIN mapel m ON m.id = n.mapel_id
             WHERE n.siswa_id = :id
             ORDER BY n.semester ASC, m.nama_mapel ASC,
                      FIELD(n.jenis_nilai, "Tugas", "UTS", "UAS", "Praktik") ASC'
        );
        $stmt->execute([':id' => $siswaId]);

        return $stmt->fetchAll();
    }

    /** @return array<int,array<string,mixed>> */
    public function latest(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT n.id, n.nilai, n.jenis_nilai, n.created_at,
                    s.nama AS nama_siswa, m.nama_mapel
             FROM nilai n
             JOIN siswa s ON s.id = n.siswa_id
             JOIN mapel m ON m.id = n.mapel_id
             ORDER BY n.created_at DESC, n.id DESC LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @param array<string,mixed> $filters */
    public function average(?array $filters = null): float
    {
        [$whereSql, $params] = $this->buildFilters($filters ?? []);
        $stmt = $this->db->prepare(
            'SELECT ROUND(AVG(n.nilai), 2) FROM nilai n
             JOIN siswa s ON s.id = n.siswa_id
             JOIN mapel m ON m.id = n.mapel_id' . $whereSql
        );
        $stmt->execute($params);

        return (float) ($stmt->fetchColumn() ?: 0);
    }

    /** @param array<string,mixed> $filters @return array<int,array<string,mixed>> */
    public function reportData(array $filters): array
    {
        [$whereSql, $params] = $this->buildFilters($filters);

        $sql = 'SELECT s.nis, s.nama AS nama_siswa, k.nama_kelas,
                       m.kode AS kode_mapel, m.nama_mapel,
                       n.jenis_nilai, n.nilai, n.semester, n.tahun_ajaran, n.keterangan
                FROM nilai n
                JOIN siswa s ON s.id = n.siswa_id
                JOIN mapel m ON m.id = n.mapel_id
                LEFT JOIN kelas k ON k.id = s.kelas_id'
            . $whereSql
            . ' ORDER BY k.nama_kelas ASC, s.nama ASC, m.nama_mapel ASC,
                       FIELD(n.jenis_nilai, "Tugas", "UTS", "UAS", "Praktik") ASC, n.semester ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * @param array<string,mixed> $filters
     * @return array{0:string,1:array<string,string>}
     */
    private function buildFilters(array $filters): array
    {
        $where = [];
        $params = [];

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(s.nama LIKE :q1 OR s.nis LIKE :q2)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
        }

        $kelasId = (int) ($filters['kelas_id'] ?? 0);
        if ($kelasId > 0) {
            $where[] = 's.kelas_id = :kelas_id';
            $params[':kelas_id'] = (string) $kelasId;
        }

        $mapelId = (int) ($filters['mapel_id'] ?? 0);
        if ($mapelId > 0) {
            $where[] = 'n.mapel_id = :mapel_id';
            $params[':mapel_id'] = (string) $mapelId;
        }

        $semester = (string) ($filters['semester'] ?? '');
        if ($semester !== '') {
            $where[] = 'n.semester = :semester';
            $params[':semester'] = $semester;
        }

        $tahun = (string) ($filters['tahun_ajaran'] ?? '');
        if ($tahun !== '') {
            $where[] = 'n.tahun_ajaran = :tahun';
            $params[':tahun'] = $tahun;
        }

        $jenis = (string) ($filters['jenis_nilai'] ?? '');
        if ($jenis !== '') {
            $where[] = 'n.jenis_nilai = :jenis';
            $params[':jenis'] = $jenis;
        }

        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }
}
