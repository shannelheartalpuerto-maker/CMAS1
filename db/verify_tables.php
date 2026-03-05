<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    $tables = ['class_sessions', 'session_restrictions', 'attendance_logs'];
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW COLUMNS FROM $table");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Table $table columns: " . implode(', ', $columns) . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
