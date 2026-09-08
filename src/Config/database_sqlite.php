<?php
// src/Config/database.php — SQLite version

declare(strict_types=1);

$dbPath = __DIR__ . '/../../data/uitm_vehicle_rental.sqlite';
if (!is_dir(dirname($dbPath))) {
    mkdir(dirname($dbPath), 0777, true);
}

return [
    'dsn' => 'sqlite:' . $dbPath,
    'charset' => 'utf8',
];
