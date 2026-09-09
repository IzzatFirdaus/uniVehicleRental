<?php
// src/Models/Database.php
// PDO connection factory — singleton per request.
// Defaults to MySQL via src/Config/database.php.
// Throws RuntimeException immediately on missing credentials or connection failure
// so misconfigured deployments fail loudly rather than silently using SQLite.

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $instance = null;

    /**
     * Get the shared PDO instance (MySQL by default).
     *
     * Pass a $config array to override the default src/Config/database.php.
     * Expected keys: host, port, dbname, user, pass, charset.
     *
     * @param array<string, mixed>|null $config  Optional override config array.
     * @return PDO
     * @throws RuntimeException on missing credentials or connection failure.
     */
    public static function getConnection(?array $config = null): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $config ??= require __DIR__ . '/../Config/database.php';

        // Guard: required keys must be present and non-empty.
        foreach (['host', 'dbname', 'user'] as $required) {
            if (empty($config[$required])) {
                throw new RuntimeException(
                    'Database misconfiguration: "' . $required . '" is missing or empty in database.php.'
                );
            }
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            (int) ($config['port'] ?? 3306),
            $config['dbname'],
            $config['charset'] ?? 'utf8mb4'
        );

        try {
            self::$instance = new PDO(
                $dsn,
                (string) ($config['user'] ?? ''),
                (string) ($config['pass'] ?? ''),
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }

        return self::$instance;
    }

    /** Prevent instantiation. */
    private function __construct() {}
    private function __clone() {}
}