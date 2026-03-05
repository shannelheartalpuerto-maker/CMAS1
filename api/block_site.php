<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/log_activity.php';

header('Content-Type: application/json');

$user = checkAuth('faculty');

try {
    $db = new Database();
    $conn = $db->connect();
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    if ($method === 'GET') {
        $sessionId = $_GET['session_id'] ?? null;
        if (!$sessionId) throw new Exception("Session ID required");
        
        $stmt = $conn->prepare("SELECT * FROM session_restrictions WHERE session_id = :sid ORDER BY created_at DESC");
        $stmt->execute([':sid' => $sessionId]);
        $rules = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'rules' => $rules]);
    }
    
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';
        
        if ($action === 'block') {
            $sessionId = $input['session_id'];
            $url = $input['url'];
            
            // Verify ownership of session
            $check = $conn->prepare("SELECT id FROM class_sessions WHERE id = :sid AND faculty_id = :fid");
            $check->execute([':sid' => $sessionId, ':fid' => $user['id']]);
            if ($check->rowCount() === 0) throw new Exception("Unauthorized or invalid session");
            
            $stmt = $conn->prepare("INSERT INTO session_restrictions (session_id, url_pattern, is_blocked) VALUES (:sid, :url, 1)");
            $stmt->execute([':sid' => $sessionId, ':url' => $url]);
            
            logActivity($user['id'], 'SITE_BLOCK', "Blocked $url for session $sessionId");
            
            echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
            
        } elseif ($action === 'unblock') {
            $ruleId = $input['rule_id'];
            
            // Verify ownership via join
            $check = $conn->prepare("
                SELECT sr.id FROM session_restrictions sr
                JOIN class_sessions cs ON sr.session_id = cs.id
                WHERE sr.id = :rid AND cs.faculty_id = :fid
            ");
            $check->execute([':rid' => $ruleId, ':fid' => $user['id']]);
            if ($check->rowCount() === 0) throw new Exception("Unauthorized");
            
            $stmt = $conn->prepare("DELETE FROM session_restrictions WHERE id = :rid");
            $stmt->execute([':rid' => $ruleId]);
            
            logActivity($user['id'], 'SITE_UNBLOCK', "Unblocked rule $ruleId");
            
            echo json_encode(['success' => true]);
        }
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
