<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;
use PDO;

final class Kelas extends BaseModel
{
    protected $table = 'kelas';
    protected $fillable = ['nama_kelas', 'tingkat', 'jurusan', 'wali_kelas_id', 'tahun_ajaran'];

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
            $where[] = '(k.nama_kelas LIKE :q1 OR k.jurusan LIKE :q2 OR g.nama LIKE :q3)';
            $params[':q1'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
            $params[':q3'] = '%' . $q . '%';
        }

        $tahun = (string) ($filters['tahun_ajaran'] ?? '');
        if ($tahun !== '') {
            $where[] = 'k.tahun_ajaran = :tahun';
            $params[':tahun'] = $tahun;
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare(
            'SELECT COUNT(*) FROM kelas k LEFT JOIN guru g ON g.id = k.wali_kelas_id' . $whereSql
        );
        $countStmt->execute($params);
        $meta = Paginator::meta((int) $countStmt->fetchColumn(), $perPage, $page);

        $sql = 'SELECT k.*, g.nama AS wali_kelas,
                       (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id) AS jumlah_siswa
                FROM kelas k
                LEFT JOIN guru g ON g.id = k.wali_kelas_id'
            . $whereSql
            . ' ORDER BY k.tingkat ASC, k.nama_kelas ASC LIMIT :limit OFFSET :offset';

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
            'SELECT k.*, g.nama AS wali_kelas, g.nip AS wali_nip,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id) AS jumlah_siswa
             FROM kelas k
             LEFT JOIN guru g ON g.id = k.wali_kelas_id
             WHERE k.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @return array<int,array<string,mixed>> */
    public function students(int $kelasId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM siswa WHERE kelas_id = :id ORDER BY nama ASC'
        );
        $stmt->execute([':id' => $kelasId]);

        return $stmt->fetchAll();
    }

    public function existsNamaTahun(string $namaKelas, string $tahunAjaran, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM kelas WHERE nama_kelas = :nama AND tahun_ajaran = :tahun';
        $params = [':nama' => $namaKelas, ':tahun' => $tahunAjaran];

        if ($ignoreId !== null && $ignoreId > 0) {
            $sql .= ' AND id <> :ignore_id';
            $params[':ignore_id'] = (string) $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function studentCount(int $kelasId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM siswa WHERE kelas_id = :id');
        $stmt->execute([':id' => $kelasId]);

        return (int) $stmt->fetchColumn();
    }

    /** @return array<int,array<string,mixed>> */
    public function options(?string $tahunAjaran = null): array
    {
        $sql = 'SELECT id, nama_kelas, tahun_ajaran FROM kelas';
        $params = [];
        if ($tahunAjaran !== null && $tahunAjaran !== '') {
            $sql .= ' WHERE tahun_ajaran = :tahun';
            $params[':tahun'] = $tahunAjaran;
        }
        $sql .= ' ORDER BY tingkat ASC, nama_kelas ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /** @return array<int,string> */
    public function tahunAjaranList(): array
    {
        return $this->db->query(
            'SELECT DISTINCT tahun_ajaran FROM kelas ORDER BY tahun_ajaran DESC'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    /** @return array<string,int> */
    public function stats(): array
    {
        $total = $this->countAll();
        $siswa = (int) $this->db->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
        $aktif = (int) $this->db->query('SELECT COUNT(*) FROM siswa WHERE status = "aktif"')->fetchColumn();
        $tanpaWali = $this->countAll('wali_kelas_id IS NULL');

        return [
            'total'      => $total,
            'siswa'      => $siswa,
            'aktif'      => $aktif,
            'tanpa_wali' => $tanpaWali,
            'tahun'      => count($this->tahunAjaranList()),
        ];
    }

    /** @param array<string,mixed> $filters @return array<int,array<string,mixed>> */
    public function reportData(array $filters): array
    {
        $where = [];
        $params = [];

        $tahun = (string) ($filters['tahun_ajaran'] ?? '');
        if ($tahun !== '') {
            $where[] = 'k.tahun_ajaran = :tahun';
            $params[':tahun'] = $tahun;
        }

        $sql = 'SELECT k.nama_kelas, k.tingkat, k.jurusan, k.tahun_ajaran,
                       g.nama AS wali_kelas, g.nip AS wali_nip,
                       (SELECT COUNT(*) FROM siswa s WHERE s.kelas_id = k.id) AS jumlah_siswa
                FROM kelas k LEFT JOIN guru g ON g.id = k.wali_kelas_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY k.tingkat ASC, k.nama_kelas ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
