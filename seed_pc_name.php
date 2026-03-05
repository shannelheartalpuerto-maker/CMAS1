<?php
require_once 'api/db_connect.php';
$db = new Database();
$conn = $db->connect();

$ip = '::1';
$name = 'Admin-PC';

// Check if exists
$stmt = $conn->prepare("SELECT id FROM monitoring_sessions WHERE ip_address = ?");
$stmt->execute([$ip]);
if (!$stmt->fetch()) {
    $stmt = $conn->prepare("INSERT INTO monitoring_sessions (computer_name, ip_address, status, last_heartbeat) VALUES (?, ?, 'active', NOW())");
    $stmt->execute([$name, $ip]);
    echo "Inserted mapping: $ip -> $name";
} else {
    echo "Mapping already exists for $ip";
}
?>