<?php
// src/Config/database.php
// Database credentials. Override via environment variables (.env) when available.

declare(strict_types=1);

return [
    'host'    => getenv('DB_HOST') ?: 'localhost',
    'port'    => (int) (getenv('DB_PORT') ?: 3306),
    'dbname'  => getenv('DB_NAME') ?: 'uitm_vehicle_rental',
    'user'    => getenv('DB_USER') ?: 'root',
    'pass'    => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
];