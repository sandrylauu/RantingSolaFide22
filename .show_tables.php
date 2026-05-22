<?php
require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
$pdo = new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_DATABASE']), $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD']);
foreach ($pdo->query('SHOW TABLES') as $row) {
    echo $row[0] . PHP_EOL;
}
