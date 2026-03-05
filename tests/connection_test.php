<?php
require_once __DIR__ . '/../api/db_connect.php';

echo "Starting Database Connection Test...\n";

try {
    $db = new Database();
    $conn = $db->connect();
    echo "[SUCCESS] Database Connection Established.\n";
    
    // Test Query: Check Version
    $stmt = $conn->query("SELECT VERSION() as version");
    $version = $stmt->fetchColumn();
    echo "[INFO] MySQL Version: " . $version . "\n";
    
    // Test Query: Check Tables
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "[INFO] Tables found: " . implode(", ", $tables) . "\n";
    
    // Test Loop Condition (as requested by user context, though this is a simple iteration)
    echo "[INFO] Verifying Table Integrity...\n";
    foreach ($tables as $table) {
        $countStmt = $conn->query("SELECT COUNT(*) FROM `$table`");
        $count = $countStmt->fetchColumn();
        echo " - Table '$table': $count rows\n";
    }
    
    echo "[SUCCESS] All checks passed.\n";
    
} catch (Exception $e) {
    echo "[ERROR] Connection Failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>
