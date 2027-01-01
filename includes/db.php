<?php
function db(): PDO
{
    static $connection;
    if (!$connection) {
        $host = getenv('FOUND_DB_HOST') ?: '127.0.0.1';
        $port = getenv('FOUND_DB_PORT') ?: '3306';
        $name = getenv('FOUND_DB_NAME') ?: 'found_it';
        $connection = new PDO(
            "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",
            getenv('FOUND_DB_USER') ?: 'root',
            getenv('FOUND_DB_PASSWORD') ?: '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $connection;
}

function runQuery(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}
