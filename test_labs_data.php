<?php
// Test API output
$output = shell_exec('php "d:\computer-lab-monitoring-system - Stable\api\monitor_data.php"');
// Mocking session for auth check is hard in CLI without modifying api, 
// but monitor_data.php checks session.
// I'll just check the DB directly to see if class_sessions has the data.
require_once 'api/db_connect.php';
$db = new Database();
$conn = $db->connect();

$stmt = $conn->query("
    SELECT l.name, cs.course_name, u.name as faculty 
    FROM labs l 
    LEFT JOIN class_sessions cs ON l.id = cs.lab_id AND cs.status = 'active'
    LEFT JOIN users u ON cs.faculty_id = u.id
");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>