<?php
// scripts/init_sqlite.php
// Creates the SQLite database from schema_sqlite.sql.
// Run from the project root: php scripts/init_sqlite.php

declare(strict_types=1);

$root   = dirname(__DIR__);
$dataDir = $root . DIRECTORY_SEPARATOR . 'data';
$dbPath  = $dataDir . DIRECTORY_SEPARATOR . 'uitm_vehicle_rental.sqlite';
$schema  = $root . DIRECTORY_SEPARATOR . 'sql' . DIRECTORY_SEPARATOR . 'schema_sqlite.sql';

if (!is_dir($dataDir) && !mkdir($dataDir, 0755, true)) {
    fwrite(STDERR, "ERROR: Could not create data/ directory at $dataDir\n");
    exit(1);
}

if (!file_exists($schema)) {
    fwrite(STDERR, "ERROR: Schema not found at $schema\n");
    exit(1);
}

$db  = new PDO('sqlite:' . $dbPath);
$sql = file_get_contents($schema);

if ($sql === false) {
    fwrite(STDERR, "ERROR: Could not read schema file.\n");
    exit(1);
}

$db->exec($sql);
echo "SQLite database created at $dbPath\n";
