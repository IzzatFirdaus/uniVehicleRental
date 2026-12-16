<?php
// src/Models/Database.php
// PDO connection factory — singleton per request.
// Defaults to MySQL via src/Config/database.php.
// Set DB_DRIVER=sqlite to use SQLite instead (development / no-MySQL environments).
// Throws RuntimeException immediately on missing credentials or connection failure
// so misconfigured deployments fail loudly rather than silently.

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $instance = null;

    /**
     * Get the shared PDO instance.
     *
     * Driver selection (checked in order):
     *   1. $config['driver'] if supplied
     *   2. DB_DRIVER environment variable
     *   3. Falls back to 'mysql'
     *
     * For SQLite, DB_PATH (or $config['path']) sets the file path.
     * Defaults to <project-root>/data/uitm_vehicle_rental.sqlite.
     *
     * For MySQL, expected config keys: host, port, dbname, user, pass, charset.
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

        $driver = strtolower((string) ($config['driver'] ?? getenv('DB_DRIVER') ?: 'mysql'));

        try {
            if ($driver === 'sqlite') {
                self::$instance = self::connectSqlite($config);
            } else {
                self::$instance = self::connectMysql($config);
            }
        } catch (PDOException $e) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }

        return self::$instance;
    }

    /**
     * Build a SQLite PDO connection.
     *
     * @param array<string, mixed> $config
     * @return PDO
     */
    private static function connectSqlite(array $config): PDO
    {
        $path = (string) ($config['path'] ?? getenv('DB_PATH') ?: '');

        if ($path === '') {
            // Default: <project-root>/data/uitm_vehicle_rental.sqlite
            $path = dirname(__DIR__, 2) . '/data/uitm_vehicle_rental.sqlite';
        }

        if (!file_exists($path)) {
            throw new RuntimeException(
                'SQLite database not found at "' . $path . '". '
                . 'Run: php scripts/init_sqlite.php'
            );
        }

        return new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    /**
     * Build a MySQL PDO connection.
     *
     * @param array<string, mixed> $config
     * @return PDO
     */
    private static function connectMysql(array $config): PDO
    {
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

        return new PDO(
            $dsn,
            (string) ($config['user'] ?? ''),
            (string) ($config['pass'] ?? ''),
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    /** Prevent instantiation. */
    private function __construct() {}
    private function __clone() {}
}