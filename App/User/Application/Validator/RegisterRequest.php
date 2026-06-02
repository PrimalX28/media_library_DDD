<?php

namespace App\User\Application\Validator;

class RegisterRequest
{
    public static function rules(): array
    {
        return [
            'name' => [
                'required',
                'safeString'
            ],
            'email' => [
                'required',
                'email',
                'unique:users,email'
            ],
            'password' => [
                'required',
                'min:6'
            ]
        ];
    }
}
