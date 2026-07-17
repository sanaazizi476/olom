<?php
/**
 * connection.php - اتصال امن به دیتابیس با PDO + .env
 */

defined('APP_ROOT') or define('APP_ROOT', dirname(__DIR__));

// لود .env اگر وجود داشته باشد
$envFile = APP_ROOT . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || $line[0] === '#') continue;
        [$key, $value] = explode('=', $line, 2) + [null, null];
        if ($key) $_ENV[trim($key)] = trim($value);
    }
}

// تابع اتصال
function getPDO(): PDO {
    $host      = $_ENV['DB_HOST']      ?? '127.0.0.1';
    $port      = $_ENV['DB_PORT']      ?? '3306';
    $dbname    = $_ENV['DB_NAME']      ?? 'olom';
    $user      = $_ENV['DB_USERNAME']  ?? 'root';
    $pass      = $_ENV['DB_PASSWORD']  ?? '';
    $charset   = $_ENV['DB_CHARSET']   ?? 'utf8mb4';

    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        $debug = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';
        if ($debug) {
            die("خطای اتصال:<br><pre>" . htmlspecialchars($e->getMessage()) . "</pre>");
        }
        error_log("PDO Connection Failed: " . $e->getMessage());
        http_response_code(503);
        die("سرویس موقتاً در دسترس نیست.");
    }
}