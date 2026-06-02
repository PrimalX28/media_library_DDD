<?php

namespace App\Catalog\Domain\Entity;

final class CatalogItem
{
    private array $attributes;

    private function __construct(array $attributes)
    {
        $this->attributes = $attributes;
    }

    public static function fromRecord(array $record): self
    {
        return new self($record);
    }

    public function getId(): ?int
    {
        return isset($this->attributes['media_id']) ? (int) $this->attributes['media_id'] : null;
    }

    public function getTitle(): string
    {
        return (string) ($this->attributes['title'] ?? '');
    }

    public function getCategory(): string
    {
        return (string) ($this->attributes['category'] ?? '');
    }

    public function toArray(): array
    {
        return $this->attributes;
    }
}
