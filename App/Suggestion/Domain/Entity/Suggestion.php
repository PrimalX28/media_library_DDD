<?php

namespace App\Suggestion\Domain\Entity;

final class Suggestion
{
    public function __construct(
        private string $name,
        private string $email,
        private string $category,
        private string $title,
        private string $format,
        private string $genre,
        private string $year,
        private string $details,
        private string $address
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            trim((string) ($data['name'] ?? '')),
            trim((string) ($data['email'] ?? '')),
            trim((string) ($data['category'] ?? '')),
            trim((string) ($data['title'] ?? '')),
            trim((string) ($data['format'] ?? '')),
            trim((string) ($data['genre'] ?? '')),
            trim((string) ($data['year'] ?? '')),
            trim((string) ($data['details'] ?? '')),
            trim((string) ($data['address'] ?? ''))
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'category' => $this->category,
            'title' => $this->title,
            'format' => $this->format,
            'genre' => $this->genre,
            'year' => $this->year,
            'details' => $this->details,
            'address' => $this->address,
        ];
    }

    public function toEmailBody(): string
    {
        return "Name: {$this->name}\n"
            . "Email: {$this->email}\n\n"
            . "Category: {$this->category}\n"
            . "Title: {$this->title}\n"
            . "Format: {$this->format}\n"
            . "Genre: {$this->genre}\n"
            . "Year: {$this->year}\n"
            . "Details:\n{$this->details}\n";
    }
}
