<?php
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';

checkAuth('admin');

$type = $_GET['type'] ?? 'attendance';
$format = $_GET['format'] ?? 'json';
$startDate = !empty($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$endDate = !empty($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$role = $_GET['role'] ?? 'all';

$db = new Database();
$conn = $db->connect();

$data = [];

try {
    if ($type === 'attendance') {
        $sql = "SELECT u.name, u.role, u.id as user_id, a.time_in, a.time_out, 
                TIMESTAMPDIFF(MINUTE, a.time_in, a.time_out) as duration_minutes 
                FROM attendance_logs a 
                JOIN users u ON a.user_id = u.id 
                WHERE DATE(a.time_in) BETWEEN :start AND :end";
        
        if ($role !== 'all') {
            $sql .= " AND u.role = :role";
        }
        
        $sql .= " ORDER BY a.time_in DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        if ($role !== 'all') $stmt->bindParam(':role', $role);
        
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } elseif ($type === 'activity') {
        $sql = "SELECT u.name, u.role, al.action, al.details, al.ip_address, al.created_at 
                FROM activity_logs al 
                JOIN users u ON al.user_id = u.id 
                WHERE DATE(al.created_at) BETWEEN :start AND :end";
                
        if ($role !== 'all') {
            $sql .= " AND u.role = :role";
        }
        
        $sql .= " ORDER BY al.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':start', $startDate);
        $stmt->bindParam(':end', $endDate);
        if ($role !== 'all') $stmt->bindParam(':role', $role);
        
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    if ($format === 'csv') {
        die("Error generating report: " . $e->getMessage());
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

// Output
if ($format === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="report_' . $type . '_' . date('Ymd') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Headers
    if (!empty($data)) {
        fputcsv($output, array_keys($data[0]));
    } else {
        fputcsv($output, ['No Data Found']);
    }
    
    // Rows
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit;
} else {
    header('Content-Type: application/json');
    echo json_encode($data);
}
?>