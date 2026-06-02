<?php

namespace App\User\Application\UseCase;

use App\User\Application\DTO\UserDTO;
use App\User\Domain\Entity\User;
use App\User\Application\Validator\LoginRequest;
use App\User\Application\Validator\RegisterRequest;
use App\Shared\Application\Validator\Validator;
use App\User\Domain\Repository\UserRepositoryInterface;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepo,
        private Validator $validator
    ) {
    }

    public function register(UserDTO $dto): array
    {
        $data = [
            'name' => $dto->name ?? '',
            'email' => $dto->email,
            'password' => $dto->password
        ];

        if (!$this->validator->validate($data, RegisterRequest::rules())) {
            return [
                'errors' => $this->validator->errors()
            ];
        }

        $user = User::registerFromDTO($dto);
        $this->userRepo->create($user->toStorageArray());

        // clear sensitive data from memory
        $user->getPassword()->erase();

        return ['success' => true];
    }

    public function login(UserDTO $dto): array
    {
        $data = [
            'email' => $dto->email,
            'password' => $dto->password
        ];

        if (!$this->validator->validate($data, LoginRequest::rules())) {
            return [
                'errors' => $this->validator->errors()
            ];
        }
        //From User Entity -> loginFromDto
        $user = User::loginFromDTO($dto);
        $dbRow = $this->userRepo->findByEmail($user->getEmail()->value());

        if (!$dbRow) {
            return [
                'errors' => [
                    'auth' => ['Invalid email or password']
                ]
            ];
        }

        $dbUser = User::fromStorage($dbRow);

        if (!$dbUser->verifyPassword($user->getPassword()->value())) {
            return [
                'errors' => [
                    'auth' => ['Invalid email or password']
                ]
            ];
        }

        $_SESSION['user'] = [
            'name' => $dbUser->getName()?->value() ?? '',
            'email' => $dbUser->getEmail()->value()
        ];

        // erase raw password from memory after successful auth
        $user->getPassword()->erase();

        return ['success' => true];
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
    }
}
