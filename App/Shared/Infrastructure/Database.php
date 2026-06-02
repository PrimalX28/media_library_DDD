<?php

namespace App\Shared\Infrastructure;

// System path (for PHP file includes)
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// Base URL (for CSS, JS, Images)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/PHP_OOP_DDD_MVC_SOLID');
}

use PDO;

class Database
{
    private static ?PDO $connection = null;

    private static string $host = 'localhost';
    private static string $port = '3307';
    private static string $dbname = 'database01';
    private static string $user = 'root';
    private static string $pass = '';

    public static function getConnection(): PDO
    {
        // Create the PDO connection only once (Singleton Pattern)
        if (self::$connection === null) {

            self::$connection = new PDO(

                // DSN (Data Source Name)
                "mysql:host=" . self::$host .
                ";port=" . self::$port .
                ";dbname=" . self::$dbname .
                ";charset=utf8",

                self::$user,
                self::$pass,

                [
                    // Throw exceptions when database errors occur
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    // Return query results as associative arrays
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        // Reuse the existing connection
        return self::$connection;
    }
}