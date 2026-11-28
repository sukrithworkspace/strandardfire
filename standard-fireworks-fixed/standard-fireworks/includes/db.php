<?php
/**
 * PDO database connection (singleton).
 */

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        if (APP_DEBUG) {
            exit('<h1>Database connection failed</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>'
                . '<p>Start MySQL in XAMPP and import <code>database/standard_fireworks.sql</code>.</p>');
        }
        exit('<h1>Sorry, the site is temporarily unavailable.</h1>');
    }

    return $pdo;
}
