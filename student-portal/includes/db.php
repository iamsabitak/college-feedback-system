<?php
$env = parse_ini_file(__DIR__ . '/../../.env', false, INI_SCANNER_RAW);
if ($env === false) {
    throw new RuntimeException('Unable to load the .env file. Copy .env.example to .env and configure MySQL credentials.');
}

$DB_HOST = getenv('DB_HOST') ?: ($env['DB_HOST'] ?? 'localhost');
$DB_NAME = getenv('DB_NAME') ?: ($env['DB_NAME'] ?? 'college_feedback_system');
$DB_USER = getenv('DB_USER') ?: ($env['DB_USER'] ?? 'root');
$DB_PASS = getenv('DB_PASS') ?: ($env['DB_PASS'] ?? '');

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Student portal DB error: ' . $e->getMessage());
    http_response_code(500);
    die('Student portal database connection failed. Please import the database schema first.');
}
