<?php

namespace App\User\Domain\Entity;

use App\User\Application\DTO\UserDTO;
use App\User\Domain\ValueObject\Email;
use App\User\Domain\ValueObject\Name;
use App\User\Domain\ValueObject\Password;

class User
{
    private ?string $passwordHash = null;

    public function __construct(
        private ?Name $name,
        private Email $email,
        private ?Password $password
    ) {}
    public function getName(): ?Name
    {
        return $this->name;
    }
    public function getEmail(): Email
    {
        return $this->email;
    }
    public function getPassword(): Password
    {
        return $this->password;
    }

    public static function registerFromDTO(UserDTO $dto): self
    {
        return new self(
            new Name($dto->name ?? ''),
            new Email($dto->email),
            new Password($dto->password)
        );
    }

    public static function loginFromDTO(UserDTO $dto): self
    {
        return new self(
            null,
            new Email($dto->email),
            new Password($dto->password)
        );
    }

    public static function fromStorage(array $row): self
    {
        $name = isset($row['name']) ? new Name($row['name']) : null;
        $email = new Email($row['email']);

        $user = new self($name, $email, null);
        $user->passwordHash = $row['password'] ?? null;

        return $user;
    }

    // public function toArray(): array
    // {
    //     $data = [
    //         'email' => $this->email->value(),
    //         'password' => $this->password->value()
    //     ];

    //     if ($this->name !== null) {
    //         $data['name'] = $this->name->value();
    //     }

    //     return $data;
    // }

    public function toStorageArray(): array
    {
        if ($this->name === null) {
            throw new \LogicException('Cannot build storage payload without a name.');
        }

        return [
            'name' => $this->name->value(),
            'email' => $this->email->value(),
            'password' => $this->password?->hash() ?? $this->passwordHash
        ];
    }

    public function verifyPassword(string $plainPassword): bool
    {
        if ($this->password !== null) {
            return $this->password->verify($plainPassword);
        }

        if ($this->passwordHash !== null) {
            return password_verify($plainPassword, $this->passwordHash);
        }

        return false;
    }

    public function changeName(Name $name): void
    {
        $this->name = $name;
    }

    public function changeEmail(Email $email): void
    {
        $this->email = $email;
    }

    /**
     * Change password using a provided current password hash for verification.
     * Returns true on success, false on verification failure.
     */
    public function changePassword(Password $newPassword, string $currentPasswordHash = null, string $currentPlain = null): bool
    {
        // If a current hash is supplied, verify using provided plain
        if ($currentPasswordHash !== null && $currentPlain !== null) {
            if (!password_verify($currentPlain, $currentPasswordHash)) {
                return false;
            }
        }

        // Apply new password and clear stored hash
        $this->password = $newPassword;
        $this->passwordHash = null;

        return true;
    }
}
