<?php

namespace App\Catalog\Domain\Filter;

final class CatalogFilter
{
    private const ALLOWED_CATEGORIES = ['books', 'movies', 'music'];
    private const ITEMS_PER_PAGE = 8;

    private function __construct(
        private ?string $category,
        private ?string $search,
        private int $currentPage
    ) {
    }

    public static function fromQuery(array $query): self
    {
        $category = isset($query['cat']) ? trim((string) $query['cat']) : null;
        $category = $category !== '' && in_array($category, self::ALLOWED_CATEGORIES, true)
            ? $category
            : null;

        $search = isset($query['s']) ? trim((string) $query['s']) : null;
        $search = $search !== '' ? $search : null;

        $page = filter_var($query['pg'] ?? 1, FILTER_VALIDATE_INT);
        $currentPage = ($page === false || $page < 1) ? 1 : $page;

        return new self($category, $search, $currentPage);
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function getSearch(): ?string
    {
        return $this->search;
    }

    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    public function getLimit(): int
    {
        return self::ITEMS_PER_PAGE;
    }

    public function getOffset(): int
    {
        return ($this->currentPage - 1) * self::ITEMS_PER_PAGE;
    }

    public function toConditions(): array
    {
        $conditions = [];

        if ($this->category !== null) {
            $conditions['category'] = $this->category;
        }

        if ($this->search !== null) {
            $conditions['title'] = [
                'operator' => 'LIKE',
                'value' => "%{$this->search}%"
            ];
        }

        return $conditions;
    }

    public function getPageTitle(): string
    {
        return $this->category ? ucfirst($this->category) : 'Full Catalog';
    }

    public function getQueryString(): string
    {
        $params = [];

        if ($this->category !== null) {
            $params[] = 'cat=' . urlencode($this->category);
        }

        if ($this->search !== null) {
            $params[] = 's=' . urlencode($this->search);
        }

        return implode('&', $params);
    }
}
