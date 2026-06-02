<?php

namespace App\Shared\Infrastructure;

use Exception;

class HttpException extends Exception
{
    public function __construct(int $statusCode, string $message = '', ?Exception $previous = null)
    {
        parent::__construct($message, $statusCode, $previous);
    }
}
