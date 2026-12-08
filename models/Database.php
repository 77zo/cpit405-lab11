<?php
// Abdulaziz Bukhari - 2338742
declare(strict_types=1);

function db(): PDO
{
    static $connection;
    return $connection ??= new PDO(
        getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=movie_night_lab11;charset=utf8mb4',
        getenv('DB_USER') ?: 'movie_lab11',
        getenv('DB_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
    );
}


