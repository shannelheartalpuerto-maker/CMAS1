<?php
require_once 'api/db_connect.php';
$db = new Database();
$conn = $db->connect();

echo "Users Columns:\n";
$cols = $conn->query("DESCRIBE users")->fetchAll(PDO::FETCH_ASSOC);
print_r($cols);

echo "\nSample Users:\n";
$users = $conn->query("SELECT id, name, role FROM users LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
print_r($users);
?>