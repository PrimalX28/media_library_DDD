<?php

// namespace App\Shared\Mapping;

// use App\User\Application\DTO\UserDTO;
// use App\User\Infrastructure\Persistence\UserModel;

// class UserMapper
// {
//     public static function toModel(UserDTO $dto): UserModel
//     {
//         return new UserModel(
//             name: $dto->name ?? '',
//             email: $dto->email,
//             password: $dto->password
//         );
//     }

//     public static function toDTO(array $data): UserDTO
//     {
//         return new UserDTO(
//             name: $data['name'] ?? null,
//             email: $data['email'] ?? '',
//             password: $data['password'] ?? ''
//         );
//     }
// }
