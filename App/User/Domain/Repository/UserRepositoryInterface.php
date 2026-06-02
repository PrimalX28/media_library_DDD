<?php

namespace App\User\Domain\Repository;

use App\Shared\Domain\Repository\BaseRepositoryInterface;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?array;
}
