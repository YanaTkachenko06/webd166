<?php
/**
 * Chapter 12 shared MySQLi connection and form helpers.
 * Local XAMPP defaults: myblog / root / blank password.
 * For deployed sites, configure DB_HOST, DB_USER, DB_PASSWORD and DB_NAME
 * through environment variables with a limited-privilege database user.
 */
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db_connect(): mysqli
{
    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD');
    $database = getenv('DB_NAME') ?: 'myblog';

    $dbc = new mysqli($host, $user, $password === false ? '' : $password, $database);
    $dbc->set_charset('utf8mb4');
    return $dbc;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function valid_id(mixed $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_valid(mixed $token): bool
{
    return is_string($token) && hash_equals(csrf_token(), $token);
}

function log_database_error(Throwable $error): void
{
    error_log('Chapter 12 database error: ' . $error->getMessage());
}

function title_too_long(string $title): bool
{
    return (function_exists('mb_strlen') ? mb_strlen($title, 'UTF-8') : strlen($title)) > 100;
}
