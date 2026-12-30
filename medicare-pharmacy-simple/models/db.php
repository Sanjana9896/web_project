<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $host = getenv('MEDICARE_DB_HOST') ?: '127.0.0.1';
        $port = getenv('MEDICARE_DB_PORT') ?: '3306';
        $user = getenv('MEDICARE_DB_USER') ?: 'root';
        $password = getenv('MEDICARE_DB_PASSWORD') ?: '';

        return new PDO("mysql:host=$host;port=$port;dbname=medicare_pharmacy;charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
