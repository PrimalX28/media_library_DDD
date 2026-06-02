<?php

namespace App\User\Domain\ValueObject;

use InvalidArgumentException;

class Password
{
    private string $value;

    public function __construct(string $password)
    {
        $password = trim($password);

        if ($password === '') {
            throw new InvalidArgumentException('Password is required.');
        }

        if (!mb_check_encoding($password, 'UTF-8')) {
            throw new InvalidArgumentException('Password must be valid UTF-8.');
        }

        // Reject control characters to avoid injection/storage issues
        if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $password)) {
            throw new InvalidArgumentException('Password contains invalid characters.');
        }

        $this->value = $password;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function hash(): string
    {
        return password_hash($this->value, PASSWORD_BCRYPT);
    }

    public function verify(string $hash): bool
    {
        return password_verify($this->value, $hash);
    }

    public function erase(): void
    {
        $this->value = '';
    }
}
