<?php

declare(strict_types=1);
$root = dirname(__DIR__);
require_once $root . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable($root);
$dotenv->load();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db_credentials.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Bird.php';
require_once __DIR__ . '/classes/Member.php';

try {
    // Open one PDO connection and give that same object to both Active Record
    // classes. Their methods can reuse it instead of opening a connection per query.
    $pdo = Database::connect();
    Bird::set_database($pdo);
    Member::set_database($pdo);
} catch (Throwable $exception) {
    // Without a database connection the application cannot continue this request.
    error_log('Database connection: ' . $exception->getMessage());
    http_response_code(500);
    exit('Could not connect to MySQL. Check .env and your local server.');
}
