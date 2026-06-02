<?php

namespace App\User\Infrastructure\Persistence;

use App\User\Domain\Repository\UserRepositoryInterface;
use App\Shared\Infrastructure\Persistence\BaseRepository;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array 
    {
        return $this->findOne(['email' => $email]);
    }
}
