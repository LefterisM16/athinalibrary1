<?php
declare(strict_types=1);

function database(): PDO
{
    static $connection;
    if ($connection === null) {
        $host = getenv('LIBRARY_DB_HOST') ?: 'localhost';
        $port = getenv('LIBRARY_DB_PORT') ?: '3306';
        $name = getenv('LIBRARY_DB_NAME') ?: 'athina_library';
        $connection = new PDO(
            "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            getenv('LIBRARY_DB_USER') ?: 'root',
            (string) getenv('LIBRARY_DB_PASSWORD'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
    }
    return $connection;
}
