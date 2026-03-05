<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    echo "--- Labs Table Structure ---\n";
    $stmt = $conn->query("DESCRIBE labs");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    
    echo "\n--- Faculty Users ---\n";
    $stmt = $conn->query("SELECT id, email, name FROM users WHERE role='faculty'");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    
    echo "\n--- Existing Labs ---\n";
    $stmt = $conn->query("SELECT * FROM labs");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
