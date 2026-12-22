<?php
$host = 'localhost';
$port = '3306';
$dbname = 'smallclinic';
$username = 'root';
$password = '';
try {
    $conn = new PDO("mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check MySQL, the smallclinic database, and config/database.php settings.');
}
