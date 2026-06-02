<?php

namespace App\User\Domain\ValueObject;

use InvalidArgumentException;

class Name
{
    private string $value;

    public function __construct(string $name)
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Name is required.');
        }

        if (!mb_check_encoding($name, 'UTF-8')) {
            throw new InvalidArgumentException('Name must be valid UTF-8.');
        }

        // remove markup and control characters; keep a canonical plain string
        $clean = strip_tags($name);
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $clean) ?? $clean;

        $this->value = $clean;
    }

    public function value(): string
    {
        return $this->value;
    }
}
