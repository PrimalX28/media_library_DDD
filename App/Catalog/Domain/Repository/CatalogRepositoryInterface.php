<?php

namespace App\Catalog\Domain\Repository;

use App\Shared\Domain\Repository\BaseRepositoryInterface;

interface CatalogRepositoryInterface extends BaseRepositoryInterface
{
    public function getRandom(): array;

    public function getByCategory(string $category, ?int $limit = null, int $offset = 0): array;
}
