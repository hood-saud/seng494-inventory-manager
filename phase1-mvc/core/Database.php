<?php

class Database
{
    public static function connect(): PDO
    {
        $path = __DIR__.'/../config/database.php';
        if (! is_file($path)) {
            throw new RuntimeException('Copy config/database.example.php to config/database.php first.');
        }
        $config = require $path;
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['host'], $config['port'], $config['name']);

        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
