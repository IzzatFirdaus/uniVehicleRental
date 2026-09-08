<?php
$db = new PDO('sqlite:d:\Projects\uniVehicleRental\data\uitm_vehicle_rental.sqlite');
$sql = file_get_contents('sql\schema_sqlite.sql');
$db->exec($sql);
echo "SQLite DB created via PDO\n";
