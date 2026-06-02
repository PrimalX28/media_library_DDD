<?php

namespace App\Format\Application\UseCase;

use App\Format\Domain\Repository\FormatRepositoryInterface;
use App\Suggestion\Domain\Suggestion;
use App\Format\Infrastructure\Persistence\FormatRepository;
use App\Shared\Application\Validator\Validator;
use App\Shared\Infrastructure\Database;

class FormatService
{
    private FormatRepositoryInterface $repo;
    private Validator $validator;

    public function __construct(?FormatRepositoryInterface $repo = null)
    {
        $db = Database::getConnection();

        $this->repo = $repo ?? new FormatRepository($db);
        $this->validator = new Validator($db);
    }

    // Get format dropdown data
    public function format_array($category = null)
    {
        return $this->repo->getFormatDropDown($category);
    }

    // Get category dropdown data
    function category_drop_down()
    {
        return $this->repo->getCategoryDropDown();
    }

    // Get genres dropdown data
    function genres_array($category = null)
    {
        return $this->repo->getGenresDropDown($category);
    }

    public function handleSuggestionForm(array $post): array
    {
        $data = [
            'name' => trim((string) ($post['name'] ?? '')),
            'email' => trim((string) ($post['email'] ?? '')),
            'category' => trim((string) ($post['category'] ?? '')),
            'title' => trim((string) ($post['title'] ?? '')),
            'format' => trim((string) ($post['format'] ?? '')),
            'genre' => trim((string) ($post['genre'] ?? '')),
            'year' => trim((string) ($post['year'] ?? '')),
            'details' => trim((string) ($post['details'] ?? '')),
            'address' => trim((string) ($post['address'] ?? '')),
        ];

        $rules = [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'category' => ['required'],
            'title' => ['required'],
            'address' => ['honeypot'],
        ];

        if (!$this->validator->validate($data, $rules)) {
            return [
                'success' => false,
                'errors' => $this->validator->errors(),
                'old' => $data
            ];
        }

        $suggestion = Suggestion::fromArray($data);

        return [
            'success' => true,
            'data' => $suggestion->toArray(),
            'suggestion' => $suggestion
        ];
    }
}