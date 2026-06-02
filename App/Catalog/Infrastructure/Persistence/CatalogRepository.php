<?php

namespace App\Catalog\Infrastructure\Persistence;

use App\Catalog\Domain\Repository\CatalogRepositoryInterface;
use App\Shared\Infrastructure\Persistence\BaseRepository;

use PDO;

class CatalogRepository extends BaseRepository implements CatalogRepositoryInterface
{
    protected string $table = 'view_catalog';
    protected string $primaryKey = 'media_id';

    protected ?string $countProcedure = 'sp_search_catalog_count';
    protected ?string $listProcedure = 'sp_get_full_catalog';
    protected ?string $searchProcedure = 'sp_search_catalog';
    protected ?string $findProcedure = 'sp_get_item_full_detail';

    public function getByCategory(string $category, ?int $limit = null, int $offset = 0): array
    {
        return $this->findMany(['category' => $category], $limit, $offset);
    }

    public function getRandom(): array
    {
        return $this->findMany(['media_id' => ['operator' => 'IS NOT NULL']], null, 0);
    }

    public function findById(int $id): ?array
    {
        if ($this->findProcedure) {
            $stmt = $this->db->prepare('CALL sp_get_item_full_detail(?)');
            $stmt->execute([$id]);

            $item = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

            // Move to next rowset for people/roles
            $stmt->nextRowset();
            $people = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            $stmt->closeCursor();

            if (!$item) {
                return null;
            }

            // Map people into role-specific arrays
            foreach ($people as $p) {
                $role = strtolower($p['role'] ?? '');
                $name = $p['fullname'] ?? null;

                if (!$name) {
                    continue;
                }

                if ($role === 'author' || $role === 'authors') {
                    $item['author'][] = $name;
                    continue;
                }

                if ($role === 'director') {
                    $item['director'][] = $name;
                    continue;
                }

                if (in_array($role, ['star', 'actor', 'actor/actress', 'stars'], true)) {
                    $item['star'][] = $name;
                    continue;
                }

                if ($role === 'artist') {
                    $item['artist'][] = $name;
                    continue;
                }

                // fallback
                $item['people'][] = $name;
            }

            return $item;
        }

        return parent::findById($id);
    }
}
