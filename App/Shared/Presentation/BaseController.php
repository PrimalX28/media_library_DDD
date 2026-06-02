<?php

namespace App\Shared\Presentation;

use App\Shared\Infrastructure\ErrorHandler;

class BaseController
{
    protected function view(string $path, array $data = []): void
    {
        extract($data);
        require BASE_PATH . "/view/{$path}.php";
    }

    protected function redirect(string $page): void
    {
        header('Location: ' . BASE_URL . "/Public/index.php?page={$page}");
        exit;
    }

    protected function message(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $value;
    }

    /**
     * Run controller action inside centralized try/catch.
     * On exception, delegate to the global ErrorHandler.
     */
    protected function handle(callable $action): void
    {
        try {
            $action();
        } catch (\Throwable $e) {
            ErrorHandler::handleException($e);
        }
    }
}
