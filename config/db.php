<?php
/**
 * Database Configuration
 */

// Load environment variables
$dotenv = parse_ini_file(__DIR__ . '/../.env');

// Database configuration
$db_config = [
    'host' => $dotenv['DB_HOST'] ?? 'localhost',
    'dbname' => $dotenv['DB_NAME'] ?? 'e_learning',
    'username' => $dotenv['DB_USER'] ?? 'root',
    'password' => $dotenv['DB_PASS'] ?? '',
    'charset' => 'utf8mb4'
];

try {
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

return $pdo;