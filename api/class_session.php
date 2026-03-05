<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/log_activity.php';

header('Content-Type: application/json');

$user = checkAuth('faculty');
$userId = $user['id'];

try {
    $db = new Database();
    $conn = $db->connect();
    
    $method = $_SERVER['REQUEST_METHOD'];
    $input = json_decode(file_get_contents('php://input'), true);
    
    // GET: Fetch active session for a lab
    if ($method === 'GET') {
        $labId = $_GET['lab_id'] ?? null;
        if (!$labId) {
            throw new Exception("Lab ID required");
        }
        
        $stmt = $conn->prepare("
            SELECT * FROM class_sessions 
            WHERE lab_id = :lab_id 
            AND faculty_id = :fid 
            AND status = 'active' 
            ORDER BY start_time DESC 
            LIMIT 1
        ");
        $stmt->execute([':lab_id' => $labId, ':fid' => $userId]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'session' => $session]);
        exit;
    }
    
    // POST: Start or End session
    if ($method === 'POST') {
        $action = $input['action'] ?? '';
        
        if ($action === 'start') {
            $labId = $input['lab_id'];
            $courseName = $input['course_name'];
            
            // Check if already active
            $check = $conn->prepare("SELECT id FROM class_sessions WHERE lab_id = :lid AND status = 'active'");
            $check->execute([':lid' => $labId]);
            if ($check->rowCount() > 0) {
                // Optionally end previous session or return error. 
                // Let's return error to be safe.
                echo json_encode(['success' => false, 'message' => 'A session is already active in this lab.']);
                exit;
            }
            
            $stmt = $conn->prepare("INSERT INTO class_sessions (faculty_id, lab_id, course_name, status) VALUES (:fid, :lid, :cname, 'active')");
            $stmt->execute([
                ':fid' => $userId,
                ':lid' => $labId,
                ':cname' => $courseName
            ]);
            
            $sessionId = $conn->lastInsertId();
            logActivity($userId, 'CLASS_START', "Started class $courseName in Lab $labId");
            
            echo json_encode(['success' => true, 'session_id' => $sessionId]);
            
        } elseif ($action === 'end') {
            $sessionId = $input['session_id'];
            
            $stmt = $conn->prepare("UPDATE class_sessions SET status = 'completed', end_time = NOW() WHERE id = :sid AND faculty_id = :fid");
            $stmt->execute([':sid' => $sessionId, ':fid' => $userId]);
            
            logActivity($userId, 'CLASS_END', "Ended class session $sessionId");
            
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Invalid action");
        }
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
