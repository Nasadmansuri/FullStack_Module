<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if ($password === 'YOUR_PASSWORD') {
    http_response_code(503);
    exit('Enter your database password in config.php or set WORKSHOP_PASSWORD.');
}

try {
    $pdo = new PDO("mysql:host=$server;dbname=$database;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed. SQLSTATE ' . $e->getCode());
    http_response_code(503);
    exit('Database unavailable. Check pdo_mysql, config.php and the SSH tunnel.');
}
unset($password);
