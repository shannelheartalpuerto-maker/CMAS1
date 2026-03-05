<?php
require_once __DIR__ . '/api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    echo "Connected to database: " . getenv('DB_NAME') . "\n";
    
    $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found:\n";
    print_r($tables);
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
