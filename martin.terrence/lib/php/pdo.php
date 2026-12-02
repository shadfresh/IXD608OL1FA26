<?php
// GEMWHIZ - PDO Database Connection

$config = dirname(__DIR__, 5) . '/private_config/pdo_config.php';

if (!is_file($config)) {
    http_response_code(500);
    exit('Database configuration unavailable.');
}

require $config;

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}