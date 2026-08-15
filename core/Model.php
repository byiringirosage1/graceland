<?php

declare(strict_types=1);

namespace Core;

abstract class Model
{
    protected Database $db;
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected bool $timestamps = true;
    protected bool $softDeletes = false;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find(int|string $id): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?";
        if ($this->softDeletes) {
            $sql .= ' AND deleted_at IS NULL';
        }
        return $this->db->fetch($sql, [$id]);
    }

    public function findBy(string $column, mixed $value): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$column}` = ?";
        if ($this->softDeletes) {
            $sql .= ' AND deleted_at IS NULL';
        }
        return $this->db->fetch($sql . ' LIMIT 1', [$value]);
    }

    public function all(string $orderBy = 'id', string $dir = 'DESC'): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($this->softDeletes) {
            $sql .= ' WHERE deleted_at IS NULL';
        }
        $sql .= " ORDER BY `{$orderBy}` {$dir}";
        return $this->db->fetchAll($sql);
    }

    public function where(string $column, mixed $value, string $operator = '='): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$column}` {$operator} ?";
        if ($this->softDeletes) {
            $sql .= ' AND deleted_at IS NULL';
        }
        return $this->db->fetchAll($sql, [$value]);
    }

    public function create(array $data): int
    {
        $data = $this->filterFillable($data);
        if ($this->timestamps) {
            $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
            $data['updated_at'] = $data['updated_at'] ?? date('Y-m-d H:i:s');
        }
        return $this->db->insert($this->table, $data);
    }

    public function update(int|string $id, array $data): int
    {
        $data = $this->filterFillable($data);
        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->update($this->table, $data, "`{$this->primaryKey}` = ?", [$id]);
    }

    public function delete(int|string $id): int
    {
        if ($this->softDeletes) {
            return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
        }
        return $this->db->delete($this->table, "`{$this->primaryKey}` = ?", [$id]);
    }

    public function paginate(int $page = 1, int $perPage = 12, string $where = '1=1', array $params = [], string $orderBy = 'id DESC'): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        $countSql = "SELECT COUNT(*) as total FROM `{$this->table}` WHERE {$where}";
        if ($this->softDeletes) {
            $countSql .= ' AND deleted_at IS NULL';
        }
        $total = (int) ($this->db->fetch($countSql, $params)['total'] ?? 0);

        $sql = "SELECT * FROM `{$this->table}` WHERE {$where}";
        if ($this->softDeletes) {
            $sql .= ' AND deleted_at IS NULL';
        }
        $sql .= " ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";
        $items = $this->db->fetchAll($sql, $params);

        return [
            'data' => $items,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int) ceil($total / $perPage) ?: 1,
        ];
    }

    public function count(string $where = '1=1', array $params = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM `{$this->table}` WHERE {$where}";
        if ($this->softDeletes) {
            $sql .= ' AND deleted_at IS NULL';
        }
        return (int) ($this->db->fetch($sql, $params)['total'] ?? 0);
    }

    public function raw(string $sql, array $params = []): array
    {
        return $this->db->fetchAll($sql, $params);
    }

    public function rawOne(string $sql, array $params = []): ?array
    {
        return $this->db->fetch($sql, $params);
    }

    public function query(string $sql, array $params = []): \PDOStatement
    {
        return $this->db->query($sql, $params);
    }

    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function getTable(): string
    {
        return $this->table;
    }
}
