<?php
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Only admin/faculty can view monitor data
// We assume session is started by auth_check
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'faculty')) {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->connect();

    // Helpers
    $tableExists = function(PDO $conn, string $name): bool {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t");
        $stmt->execute([':t' => $name]);
        return (int)$stmt->fetchColumn() > 0;
    };

    $scope = $_GET['scope'] ?? 'all';
    $labName = $_GET['lab'] ?? null;

    $activeSessions = [];
    $alerts = [];
    $issues = [];
    $labs = [];

    if ($scope === 'labs') {
        if (!$tableExists($conn, 'labs')) {
            echo json_encode(["success" => true, "labs" => []]);
            exit;
        }
        $hasCS = $tableExists($conn, 'class_sessions');
        $hasMS = $tableExists($conn, 'monitoring_sessions');
        $stationsExpr = $hasMS ? "(SELECT COUNT(*) FROM monitoring_sessions ms WHERE ms.lab_id = l.id)" : "0";
        $sql = "
            SELECT l.id, l.name, l.description,
                   " . ($hasCS ? "cs.course_name, cs.start_time, cs.end_time," : "NULL AS course_name, NULL AS start_time, NULL AS end_time,") . "
                   " . ($hasCS ? "u.name as faculty_name, u.id as faculty_id," : "NULL AS faculty_name, NULL AS faculty_id,") . "
                   $stationsExpr as stations_count
            FROM labs l
            " . ($hasCS ? "LEFT JOIN class_sessions cs ON l.id = cs.lab_id AND cs.status = 'active' AND cs.start_time = (SELECT MAX(start_time) FROM class_sessions WHERE lab_id = l.id AND status = 'active')" : "") . "
            " . ($hasCS ? "LEFT JOIN users u ON cs.faculty_id = u.id" : "") . "
        ";
        $labStmt = $conn->prepare($sql);
        $labStmt->execute();
        $labs = $labStmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "labs" => $labs]);
        exit;
    }

    if ($scope === 'room' && $labName) {
        // Sessions for specific lab
        $stmt = $conn->prepare("
            SELECT ms.*, u.name as user_name, u.id as user_identifier, l.name as lab_name
            FROM monitoring_sessions ms
            LEFT JOIN users u ON ms.current_user_id = u.id
            LEFT JOIN labs l ON ms.lab_id = l.id
            WHERE l.name = :labName
            ORDER BY ms.computer_name ASC
        ");
        $stmt->execute([':labName' => $labName]);
        $activeSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Issues for this lab
        $issueStmt = $conn->prepare("
            SELECT * FROM computer_issues WHERE status != 'resolved' AND (lab_name = :labName OR lab_name IS NULL)
        ");
        $issueStmt->execute([':labName' => $labName]);
        $issues = $issueStmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(["success" => true, "sessions" => $activeSessions, "issues" => $issues]);
        exit;
    }

    // Default: full payload

    // Fetch Recent Alerts (Activity logs with 'SECURITY_ALERT' action)
    $alertStmt = $conn->prepare("
        SELECT al.*, u.name as user_name
        FROM activity_logs al
        LEFT JOIN users u ON al.user_id = u.id
        WHERE al.action = 'SECURITY_ALERT'
        ORDER BY al.created_at DESC
        LIMIT 10
    ");
    $alertStmt->execute();
    $alerts = $alertStmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Open Issues
    $issueStmt = $conn->prepare("
        SELECT * FROM computer_issues WHERE status != 'resolved'
    ");
    $issueStmt->execute();
    $issues = $issueStmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Labs Status (Schedules)
    if ($tableExists($conn, 'labs')) {
        $hasCS = $tableExists($conn, 'class_sessions');
        $hasMS = $tableExists($conn, 'monitoring_sessions');
        $stationsExpr = $hasMS ? "(SELECT COUNT(*) FROM monitoring_sessions ms WHERE ms.lab_id = l.id)" : "0";
        $sql = "
            SELECT l.id, l.name, l.description,
                   " . ($hasCS ? "cs.course_name, cs.start_time, cs.end_time," : "NULL AS course_name, NULL AS start_time, NULL AS end_time,") . "
                   " . ($hasCS ? "u.name as faculty_name, u.id as faculty_id," : "NULL AS faculty_name, NULL AS faculty_id,") . "
                   $stationsExpr as stations_count
            FROM labs l
            " . ($hasCS ? "LEFT JOIN class_sessions cs ON l.id = cs.lab_id AND cs.status = 'active' AND cs.start_time = (SELECT MAX(start_time) FROM class_sessions WHERE lab_id = l.id AND status = 'active')" : "") . "
            " . ($hasCS ? "LEFT JOIN users u ON cs.faculty_id = u.id" : "") . "
        ";
        $labStmt = $conn->prepare($sql);
        $labStmt->execute();
        $labs = $labStmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $labs = [];
    }

    echo json_encode([
        "success" => true,
        "sessions" => (function() use ($conn, $tableExists) {
            if (!$tableExists($conn, 'monitoring_sessions')) return [];
            $stmt = $conn->prepare("
                SELECT ms.*, u.name as user_name, u.id as user_identifier, l.name as lab_name
                FROM monitoring_sessions ms
                LEFT JOIN users u ON ms.current_user_id = u.id
                LEFT JOIN labs l ON ms.lab_id = l.id
                ORDER BY ms.computer_name ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        })(),
        "alerts" => $alerts,
        "issues" => $issues,
        "labs" => $labs
    ]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
