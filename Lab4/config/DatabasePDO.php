<?php
declare(strict_types=1);

final class DatabasePDO
{
    private static string $host = 'localhost';
    private static int $port = 3306;
    private static string $database = 'trinhquangthuan_mydb1';
    private static string $username = 'root';
    private static string $password = '';

    public static function getConnection(): PDO
    {
        $dsn = 'mysql:host=' . self::$host . ';port=' . self::$port . ';dbname=' . self::$database . ';charset=utf8mb4';
        return new PDO($dsn, self::$username, self::$password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
