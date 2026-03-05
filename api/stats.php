<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Ensure only Admin/Instructor can access
checkAuth(); 

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

// 1. Total Users
$stmt = $conn->query("SELECT COUNT(*) as count FROM users");
$totalUsers = $stmt->fetch()['count'];

// 2. Active Sessions
$stmt = $conn->query("SELECT COUNT(*) as count FROM attendance_logs WHERE time_out IS NULL");
$activeSessions = $stmt->fetch()['count'];

// 3. Attendance over last 7 days
$stmt = $conn->query("
    SELECT DATE(time_in) as date, COUNT(*) as count 
    FROM attendance_logs 
    WHERE time_in > NOW() - INTERVAL 7 DAY
    GROUP BY DATE(time_in)
    ORDER BY date ASC
");
$attendanceData = $stmt->fetchAll();

$stmt = $conn->query("
    SELECT COUNT(*) as count
    FROM activity_logs 
    WHERE action = 'SECURITY_ALERT' 
      AND created_at > NOW() - INTERVAL 1 DAY
");
$securityAlerts = $stmt->fetch()['count'];

$systemStatus = $activeSessions >= 0 ? 'Operational' : 'Degraded';

echo json_encode([
    'total_users' => $totalUsers,
    'active_sessions' => $activeSessions,
    'attendance_trend' => $attendanceData,
    'security_alerts' => $securityAlerts,
    'system_status' => $systemStatus
]);
?>
