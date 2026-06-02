<?php

namespace App\Shared\Domain\Repository;

interface BaseRepositoryInterface
{
    public function create(array $data): bool;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function findById(int $id): ?array;
    public function getAll(?int $limit = null, int $offset = 0): array;
    public function findOne(array $conditions): ?array;
    public function findMany(array $conditions = [],?int $limit = null,int $offset = 0): array;
    public function count(array $conditions = []): int;
}
