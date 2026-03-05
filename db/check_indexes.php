<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    $tables = ['class_sessions', 'attendance_logs', 'monitoring_sessions'];
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW INDEX FROM $table");
        $indexes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "\nTable: $table\n";
        foreach ($indexes as $idx) {
            echo " - " . $idx['Key_name'] . ": " . $idx['Column_name'] . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
