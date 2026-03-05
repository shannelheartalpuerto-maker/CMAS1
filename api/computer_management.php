<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json');

// Only authorized users
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$db = new Database();
$conn = $db->connect();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // GET DETAILS
    $computer_name = $_GET['computer_name'] ?? '';
    
    if (empty($computer_name)) {
        echo json_encode(['success' => false, 'message' => 'Computer name required']);
        exit;
    }

    try {
        // 1. Get Current Status & Session
        $stmt = $conn->prepare("
            SELECT ms.*, u.name as user_name, u.id as user_id_val, l.name as lab_name
            FROM monitoring_sessions ms
            LEFT JOIN users u ON ms.current_user_id = u.id
            LEFT JOIN labs l ON ms.lab_id = l.id
            WHERE ms.computer_name = :comp
            LIMIT 1
        ");
        $stmt->execute([':comp' => $computer_name]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Get Open Issues
        $stmt = $conn->prepare("
            SELECT ci.*, u.name as reporter_name 
            FROM computer_issues ci
            LEFT JOIN users u ON ci.reported_by = u.id
            WHERE ci.computer_name = :comp AND ci.status != 'resolved'
            ORDER BY ci.created_at DESC
        ");
        $stmt->execute([':comp' => $computer_name]);
        $issues = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Get History (Last 5 users)
        // Linking attendance logs to users
        $stmt = $conn->prepare("
            SELECT al.*, u.name as user_name
            FROM attendance_logs al
            LEFT JOIN users u ON al.user_id = u.id
            WHERE al.computer_name = :comp
            ORDER BY al.time_in DESC
            LIMIT 5
        ");
        $stmt->execute([':comp' => $computer_name]);
        $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => [
                'current' => $current,
                'issues' => $issues,
                'history' => $history
            ]
        ]);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }

} elseif ($method === 'POST') {
    // REPORT ISSUE
    $data = json_decode(file_get_contents('php://input'), true);
    
    $computer_name = $data['computer_name'] ?? '';
    $description = $data['description'] ?? '';
    $issue_type = $data['issue_type'] ?? 'hardware';
    $lab_name = $data['lab_name'] ?? '';
    
    if (empty($computer_name) || empty($description)) {
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
        exit;
    }

    try {
        $stmt = $conn->prepare("
            INSERT INTO computer_issues (computer_name, lab_name, reported_by, issue_type, description, status)
            VALUES (:comp, :lab, :user, :type, :desc, 'open')
        ");
        
        $stmt->execute([
            ':comp' => $computer_name,
            ':lab' => $lab_name,
            ':user' => $_SESSION['user_id'], // Assumes auth_check sets this or we use session
            ':type' => $issue_type,
            ':desc' => $description
        ]);

        echo json_encode(['success' => true, 'message' => 'Issue reported successfully']);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>