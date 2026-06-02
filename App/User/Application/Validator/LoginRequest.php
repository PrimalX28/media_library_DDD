<?php

namespace App\User\Application\Validator;

class LoginRequest
{
    public static function rules(): array
    {
        return [
            'email' => [ 
                'required',
                'email'
            ],
            'password' => [
                'required'
            ]
        ];
    }
}
