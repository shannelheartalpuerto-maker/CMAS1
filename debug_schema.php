<?php
require_once 'api/db_connect.php';
$db = new Database();
$conn = $db->connect();

echo "Tables:\n";
$tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
print_r($tables);

echo "\nLabs:\n";
$labs = $conn->query("SELECT * FROM labs")->fetchAll(PDO::FETCH_ASSOC);
print_r($labs);

echo "\nClass Sessions Columns:\n";
$cols = $conn->query("DESCRIBE class_sessions")->fetchAll(PDO::FETCH_ASSOC);
print_r($cols);

echo "\nSample Class Session:\n";
$sess = $conn->query("SELECT * FROM class_sessions LIMIT 1")->fetchAll(PDO::FETCH_ASSOC);
print_r($sess);
?>