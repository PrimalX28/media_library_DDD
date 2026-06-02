<?php

namespace App\Shared\Infrastructure;

class Auth
{
    public static function requireLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user'])) {
            $_SESSION['info'] = ['Please login first.'];
            header("Location: index.php?page=login");
            exit;
        }
    }
}
