<?php
// Typical local XAMPP settings. A private config.local.php can override these.
function connect(): PDO {
    $config = ['host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'password' => ''];
    $file = __DIR__ . '/../config.local.php';
    if (is_file($file)) {
        $config = array_replace($config, require $file);
    }
    $dsn = "mysql:host={$config['host']};port={$config['port']};charset=utf8mb4";
    $db = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

    try {
        $db->exec('USE relay_helpdesk');
        $db->query('SELECT 1 FROM users, tickets, updates LIMIT 0');
    } catch (PDOException $error) {
        // First use, or an interrupted installation. Never drop existing data.
        if (!in_array($error->errorInfo[1], [1049, 1146], true)) {
            throw $error;
        }
        $db->exec('CREATE DATABASE IF NOT EXISTS relay_helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $db->exec('USE relay_helpdesk');
        foreach (explode(';', file_get_contents(__DIR__ . '/schema.sql')) as $sql) {
            if (trim($sql) !== '') {
                $db->exec($sql);
            }
        }
    }
    $db->exec("SET time_zone = '+08:00'");
    return $db;
}

function query(string $sql, array $values = []): PDOStatement {
    global $db;
    $statement = $db->prepare($sql);
    $statement->execute($values);
    return $statement;
}
