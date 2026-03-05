<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

$user = checkAuth('faculty');

$facultyId = $user['id'];
$startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
$endDate = $_GET['end_date'] ?? date('Y-m-d');
$format = $_GET['format'] ?? 'json';

try {
    $db = new Database();
    $conn = $db->connect();

    $sql = "
        SELECT 
            u.name as student_name,
            u.email as student_email,
            al.computer_name,
            cs.course_name,
            al.time_in,
            al.time_out,
            TIMESTAMPDIFF(MINUTE, al.time_in, IFNULL(al.time_out, NOW())) as duration_minutes
        FROM attendance_logs al
        JOIN class_sessions cs ON al.session_id = cs.id
        JOIN users u ON al.user_id = u.id
        WHERE cs.faculty_id = :fid
        AND DATE(cs.start_time) BETWEEN :start AND :end
        ORDER BY al.time_in DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':fid' => $facultyId,
        ':start' => $startDate,
        ':end' => $endDate
    ]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($format === 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="attendance_report.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Student Name', 'Email', 'Computer', 'Course', 'Time In', 'Time Out', 'Duration (Mins)']);
        
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $data]);
    }

} catch (PDOException $e) {
    if ($format === 'json') {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
