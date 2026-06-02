<?php

namespace App\Shared\Infrastructure;

use App\Shared\Infrastructure\HttpException;
use Throwable;

class ErrorHandler
{
    private static ?string $logFile = null;
    private static bool $isWritingLog = false;

    public static function register(?string $logFile = null): void
    {
        if ($logFile !== null) {
            self::$logFile = $logFile;
        } else {
            self::$logFile = __DIR__ . '/../../../logs/error.log';
        }

        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handleException(Throwable $e): void
    {
        self::log(sprintf("Uncaught exception: %s in %s:%d\nStack: %s", $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString()));

        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        $status = 500;
        $title = 'Server Error';

        $code = $e->getCode();
        if ($e instanceof HttpException || ($code >= 400 && $code <= 599)) {
            $status = max(400, min(599, $code));
            $title = self::getStatusTitle($status);
        }

        $_SESSION['errors'] = ['server' => [$e->getMessage()]];

        http_response_code($status);

        $templateStatus = $status;
        $templateTitle = $title;

        $errorView = __DIR__ . '/../../../view/layout/error.php';
        if (file_exists($errorView)) {
            include $errorView;
        } else {
            echo sprintf('<h1>%s</h1><p>An unexpected error occurred. The incident has been logged.</p>', htmlspecialchars($title, ENT_QUOTES, 'UTF-8'));
        }

        unset($_SESSION['errors']);
        exit(1);
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        // Ignore warnings generated while writing the log file itself.
        if (self::$isWritingLog) {
            return true;
        }

        // Respect @ suppression: if error_reporting() is zero, ignore the error.
        if (error_reporting() === 0) {
            return true;
        }

        // Convert PHP errors to ErrorException so they can be handled by the exception handler.
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }

    public static function handleShutdown(): void
    {
        $err = error_get_last();
        if ($err !== null) {
            $msg = sprintf("Shutdown error: %s in %s:%d", $err['message'] ?? '', $err['file'] ?? '', $err['line'] ?? 0);
            self::log($msg);

            if (session_status() === PHP_SESSION_NONE) {
                @session_start();
            }

            $_SESSION['errors'] = ['server' => [$msg]];

            $status = 500;
            $title = self::getStatusTitle($status);
            http_response_code($status);

            $templateStatus = $status;
            $templateTitle = $title;

            $errorView = __DIR__ . '/../../../view/layout/error.php';
            if (file_exists($errorView)) {
                include $errorView;
            }

            unset($_SESSION['errors']);
        }
    }

    private static function log(string $message): void
    {
        $date = date('Y-m-d H:i:s');
        $entry = sprintf("[%s] %s\n", $date, $message);
        $path = self::$logFile ?? (__DIR__ . '/../../../logs/error.log');
        $dir = dirname($path);

        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return;
        }

        self::$isWritingLog = true;
        @file_put_contents($path, $entry, FILE_APPEND | LOCK_EX);
        self::$isWritingLog = false;
    }

    private static function getStatusTitle(int $status): string
    {
        return match ($status) {
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Page Not Found.',
            422 => 'Unprocessable Entity',
            500 => 'Server Error',
            502 => 'Bad Gateway',
            503 => 'Service Unavailable',
            default => 'Error',
        };
    }
}
