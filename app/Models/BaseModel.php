<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Basis model: operasi CRUD generik dengan prepared statement.
 */
abstract class BaseModel
{
    /** @var PDO */
    protected $db;

    /** @var string */
    protected $table = '';

    /** @var string */
    protected $primaryKey = 'id';

    /** @var array<int,string> */
    protected $fillable = [];

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /** @return array<string,mixed>|null */
    public function find($id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM `' . $this->table . '` WHERE `' . $this->primaryKey . '` = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @return array<string,mixed>|null */
    public function findBy(string $column, $value): ?array
    {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $column)) {
            return null;
        }
        $stmt = $this->db->prepare(
            'SELECT * FROM `' . $this->table . '` WHERE `' . $column . '` = :value LIMIT 1'
        );
        $stmt->execute([':value' => $value]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @return array<int,array<string,mixed>> */
    public function all(?string $orderBy = null): array
    {
        $orderBy = $orderBy ?: '`' . $this->primaryKey . '` ASC';
        $stmt = $this->db->query('SELECT * FROM `' . $this->table . '` ORDER BY ' . $orderBy);

        return $stmt->fetchAll();
    }

    /** @param array<string,mixed> $data */
    public function create(array $data): int
    {
        $data = $this->onlyFillable($data);
        if ($data === []) {
            throw new \InvalidArgumentException('Tidak ada data yang dapat disimpan.');
        }

        $now = date('Y-m-d H:i:s');
        if (!array_key_exists('created_at', $data)) {
            $data['created_at'] = $now;
        }
        if (!array_key_exists('updated_at', $data)) {
            $data['updated_at'] = $now;
        }

        $columns = array_keys($data);
        $sql = 'INSERT INTO `' . $this->table . '` (`' . implode('`, `', $columns) . '`) VALUES (:'
            . implode(', :', $columns) . ')';

        $stmt = $this->db->prepare($sql);
        foreach ($data as $column => $value) {
            $this->bindValue($stmt, ':' . $column, $value);
        }
        $stmt->execute();

        return (int) $this->db->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public function update($id, array $data): bool
    {
        $data = $this->onlyFillable($data);
        if ($data === []) {
            return false;
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = [];
        foreach (array_keys($data) as $column) {
            $sets[] = '`' . $column . '` = :' . $column;
        }

        $sql = 'UPDATE `' . $this->table . '` SET ' . implode(', ', $sets)
            . ' WHERE `' . $this->primaryKey . '` = :__id';

        $stmt = $this->db->prepare($sql);
        foreach ($data as $column => $value) {
            $this->bindValue($stmt, ':' . $column, $value);
        }
        $stmt->bindValue(':__id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM `' . $this->table . '` WHERE `' . $this->primaryKey . '` = :id'
        );

        return $stmt->execute([':id' => $id]);
    }

    public function countAll(?string $where = null, array $params = []): int
    {
        $sql = 'SELECT COUNT(*) FROM `' . $this->table . '`';
        if ($where !== null && $where !== '') {
            $sql .= ' WHERE ' . $where;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    /** @param array<string,mixed> $data */
    protected function onlyFillable(array $data): array
    {
        if ($this->fillable === []) {
            return $data;
        }

        return array_intersect_key($data, array_flip($this->fillable));
    }

    /** @param mixed $value */
    protected function bindValue(\PDOStatement $stmt, string $placeholder, $value): void
    {
        if ($value === null || $value === '') {
            $stmt->bindValue($placeholder, $value === '' ? null : $value, PDO::PARAM_NULL);
        } elseif (is_int($value)) {
            $stmt->bindValue($placeholder, $value, PDO::PARAM_INT);
        } elseif (is_bool($value)) {
            $stmt->bindValue($placeholder, $value ? 1 : 0, PDO::PARAM_INT);
        } else {
            $stmt->bindValue($placeholder, (string) $value, PDO::PARAM_STR);
        }
    }
}
