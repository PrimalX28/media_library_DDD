<?php

namespace App\User\Domain\ValueObject;

use InvalidArgumentException;
class Email
{
    private string $value;

    public function __construct(string $email)
    {
        $email = trim($email);

        if ($email === '') {
            throw new InvalidArgumentException('Email is required.');
        }

        if (!mb_check_encoding($email, 'UTF-8')) {
            throw new InvalidArgumentException('Email must be valid UTF-8.');
        }

        if (strpos($email, '@') === false) {
            throw new InvalidArgumentException('Email is not valid.');
        }

        [$local, $domain] = explode('@', $email, 2);

        $domain = strtolower($domain);

        $local = $this->sanitizeLocal($local);

        $this->value = $local . '@' . $domain;
    }

    private function sanitizeLocal(string $local): string
    {
        // remove control characters which may cause issues when stored or displayed
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $local);
        return $clean === null ? $local : $clean;
    }

    public function value(): string
    {
        return $this->value;
    }
}
