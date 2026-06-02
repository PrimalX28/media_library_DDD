<?php

namespace App\Catalog\Application\UseCase;

use App\Catalog\Domain\Repository\CatalogRepositoryInterface;
use App\Catalog\Domain\Filter\CatalogFilter;
use App\Catalog\Domain\Entity\CatalogItem;

class CatalogService
{
    private CatalogRepositoryInterface $repo;

    public function __construct(CatalogRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /* =========================================================
     * HOME PAGE DATA
     * ========================================================= */
    public function getHomePageData(): array
    {
        $items = array_map(
            static fn(array $record) => CatalogItem::fromRecord($record)->toArray(),
            $this->repo->getRandom()
        );

        return [
            'random' => $items,
            'pageTitle' => 'Personal Media Library',
            'section' => 'catalog'
        ];
    }

    /* =========================================================
     * MAIN CATALOG PAGE ORCHESTRATION
     * ========================================================= */
    public function getCatalogPage(array $queryParams): array
    {
        $filter = CatalogFilter::fromQuery($queryParams);
        $conditions = $filter->toConditions();
        $totalItems = $this->repo->count($conditions);

        $itemsPerPage = $filter->getLimit();
        $totalPages = max(1, (int) ceil($totalItems / $itemsPerPage));
        $currentPage = min($filter->getCurrentPage(), $totalPages);
        $offset = ($currentPage - 1) * $itemsPerPage;

        $items = array_map(
            static fn(array $record) => CatalogItem::fromRecord($record)->toArray(),
            $this->loadCatalogData($filter, $offset)
        );

        return [
            'catalog' => $items,
            'section' => $filter->getCategory(),
            'search' => $filter->getSearch(),
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'pageTitle' => $filter->getPageTitle(),
            'queryString' => $filter->getQueryString()
        ];
    }

    private function loadCatalogData(CatalogFilter $filter, int $offset): array
    {
        $section = $filter->getCategory();
        $search = $filter->getSearch();

        if ($search !== null && $section !== null) {
            return $this->repo->findMany([
                'category' => $section,
                'title' => ['operator' => 'LIKE', 'value' => "%{$search}%"]
            ], $filter->getLimit(), $offset);
        }

        if ($search !== null) {
            return $this->repo->findMany(
                [
                    'title' => ['operator' => 'LIKE', 'value' => "%{$search}%"]
                ],
                $filter->getLimit(),
                $offset
            );
        }

        if ($section !== null) {
            return $this->repo->getByCategory($section, $filter->getLimit(), $offset);
        }

        return $this->repo->getAll($filter->getLimit(), $offset);
    }

    /* =========================================================
     * SINGLE ITEM (OPTIONAL BUSINESS LOGIC LAYER)
     * ========================================================= */
    public function getSingleItem(int $id): array
    {
        $item = $this->repo->findById($id);

        if ($item === null) {
            return [];
        }

        return CatalogItem::fromRecord($item)->toArray();
    }



}