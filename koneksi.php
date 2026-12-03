<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

$host = '127.0.0.1';
$database = 'evoting_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) {
    http_response_code(500);
    exit('Database tidak dapat dihubungkan. Import database.sql terlebih dahulu melalui phpMyAdmin.');
}
