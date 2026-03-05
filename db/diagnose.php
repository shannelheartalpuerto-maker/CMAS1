<?php
// Diagnostic Script
require_once __DIR__ . '/../api/db_connect.php';

echo "Diagnostics Started...\n";

try {
    $db = new Database();
    $conn = $db->connect();
    echo "Database Connection: SUCCESS\n";
    
    // Check Tables
    $tables = ['users', 'monitoring_sessions', 'activity_logs', 'attendance_logs', 'labs', 'courses', 'course_enrollments'];
    foreach ($tables as $table) {
        try {
            $stmt = $conn->query("SELECT 1 FROM $table LIMIT 1");
            echo "Table '$table': EXISTS\n";
        } catch (PDOException $e) {
            echo "Table '$table': MISSING or ERROR (" . $e->getMessage() . ")\n";
        }
    }
    
} catch (Exception $e) {
    echo "Database Connection: FAILED (" . $e->getMessage() . ")\n";
}
?>
