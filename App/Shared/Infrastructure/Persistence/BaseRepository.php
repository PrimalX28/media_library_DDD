<?php

namespace App\Shared\Infrastructure\Persistence;

use PDO;
use App\Shared\Domain\Repository\BaseRepositoryInterface;

class BaseRepository implements BaseRepositoryInterface
{
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct(protected PDO $db) {}

    public function create(array $data): bool
    {
        $columns = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table}($columns)VALUES ($placeholders)";
        return $this->db
            ->prepare($sql)
            ->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key}=:{$key}";
        }
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET " . implode(',', $set) . "WHERE {$this->primaryKey}=:id";
        return $this->db
            ->prepare($sql)
            ->execute($data);
    }

    public function delete(int $id): bool
    {
        return $this->db
            ->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey}=:id")
            ->execute(['id' => $id]);
    }

    public function findById(int $id): ?array
    {
        return $this->findOne([$this->primaryKey => $id]);
    }

    public function getAll(?int $limit = null, int $offset = 0): array
    {
        return $this->findMany([], $limit, $offset);
    }

    public function findOne(array $conditions): ?array
    {
        $where = $this->buildWhere($conditions);
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} {$where['sql']} LIMIT 1");
        $stmt->execute($where['params']);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findMany(array $conditions = [], ?int $limit = null, int $offset = 0): array
    {
        $where = $this->buildWhere($conditions);
        $sql = "SELECT * FROM {$this->table} {$where['sql']}";
        if ($limit) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($where['params']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(array $conditions = []): int
    {
        $where = $this->buildWhere($conditions);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} {$where['sql']}");
        $stmt->execute($where['params']);
        return (int) $stmt->fetchColumn();
    }

    private function buildWhere(array $conditions): array
    {
        if (empty($conditions)) {
            return [
                'sql' => '',
                'params' => []
            ];
        }

        $parts = [];
        $params = [];

        foreach ($conditions as $column => $value) {
            if (is_array($value)) {
                // Numeric array -> IN clause
                if (array_values($value) === $value) {
                    $placeholders = [];
                    foreach ($value as $i => $v) {
                        $ph = str_replace('.', '_', $column) . "_{$i}";
                        $placeholders[] = ":{$ph}";
                        $params[$ph] = $v;
                    }
                    $parts[] = "{$column} IN (" . implode(', ', $placeholders) . ")";
                    continue;
                }

                $operator = strtoupper($value['operator'] ?? '=');

                // IS NULL / IS NOT NULL
                if (in_array($operator, ['IS NULL', 'IS NOT NULL'])) {
                    $parts[] = "{$column} {$operator}";
                    continue;
                }

                // IN with associative array
                if ($operator === 'IN' && isset($value['value']) && is_array($value['value'])) {
                    $placeholders = [];
                    foreach ($value['value'] as $i => $v) {
                        $ph = str_replace('.', '_', $column) . "_{$i}";
                        $placeholders[] = ":{$ph}";
                        $params[$ph] = $v;
                    }
                    $parts[] = "{$column} IN (" . implode(', ', $placeholders) . ")";
                    continue;
                }

                // Default operator with value
                $paramName = str_replace('.', '_', $column);
                $parts[] = "{$column} {$operator} :{$paramName}";
                $params[$paramName] = $value['value'] ?? null;
                continue;
            }

            // Default equality
            $parts[] = "{$column} = :{$column}";
            $params[$column] = $value;
        }

        return [
            'sql' => 'WHERE ' . implode(' AND ', $parts),
            'params' => $params
        ];
    }
}
