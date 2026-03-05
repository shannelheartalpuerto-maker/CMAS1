<?php
// API Endpoint for Client Agents to send heartbeat and status
include_once 'db_connect.php';
require_once __DIR__ . '/log_activity.php';

header('Content-Type: application/json');

$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->computer_name) && !empty($data->ip_address)) {
        try {
            $db = new Database();
            $conn = $db->connect();

            // 1. Get existing computer state
            $stmt = $conn->prepare("SELECT id, lab_id, current_user_id FROM monitoring_sessions WHERE computer_name = :computer_name");
            $stmt->bindParam(':computer_name', $data->computer_name);
            $stmt->execute();
            $computer = $stmt->fetch(PDO::FETCH_ASSOC);

            $userId = !empty($data->user_id) ? $data->user_id : null;
            
            // Validate User ID
            if ($userId) {
                $checkUser = $conn->prepare("SELECT id FROM users WHERE id = :uid");
                $checkUser->bindParam(':uid', $userId);
                $checkUser->execute();
                if ($checkUser->rowCount() == 0) $userId = null;
            }

            // 2. Attendance Logic
            $activeSessionId = null;
            
            // Determine active session for this lab
            if ($computer && $computer['lab_id']) {
                $sessionQuery = $conn->prepare("SELECT id FROM class_sessions WHERE lab_id = :lid AND status = 'active' ORDER BY start_time DESC LIMIT 1");
                $sessionQuery->execute([':lid' => $computer['lab_id']]);
                if ($sess = $sessionQuery->fetch(PDO::FETCH_ASSOC)) {
                    $activeSessionId = $sess['id'];
                }
            }

            if ($computer) {
                $oldUserId = $computer['current_user_id'];
                
                // If user changed
                if ($oldUserId !== $userId) {
                    // Logout old user
                    if ($oldUserId) {
                        $logoutStmt = $conn->prepare("UPDATE attendance_logs SET time_out = NOW() WHERE user_id = :uid AND time_out IS NULL AND computer_name = :cname");
                        $logoutStmt->execute([':uid' => $oldUserId, ':cname' => $data->computer_name]);
                    }
                    
                    // Login new user
                    if ($userId) {
                        $loginStmt = $conn->prepare("INSERT INTO attendance_logs (user_id, computer_name, session_id, time_in) VALUES (:uid, :cname, :sid, NOW())");
                        $loginStmt->execute([
                            ':uid' => $userId,
                            ':cname' => $data->computer_name,
                            ':sid' => $activeSessionId
                        ]);
                    }
                }
                
                // Update Session
                $sql = "UPDATE monitoring_sessions SET 
                        ip_address = :ip, 
                        current_user_id = :user_id, 
                        active_window = :window, 
                        current_url = :url, 
                        status = 'active', 
                        last_heartbeat = NOW() 
                        WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':id', $computer['id']);
            } else {
                // New Computer
                $sql = "INSERT INTO monitoring_sessions (computer_name, ip_address, current_user_id, active_window, current_url, status, last_heartbeat) 
                        VALUES (:computer_name, :ip, :user_id, :window, :url, 'active', NOW())";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':computer_name', $data->computer_name);
                
                // If new computer has user immediately (unlikely but possible)
                if ($userId) {
                     $loginStmt = $conn->prepare("INSERT INTO attendance_logs (user_id, computer_name, session_id, time_in) VALUES (:uid, :cname, :sid, NOW())");
                     $loginStmt->execute([
                        ':uid' => $userId,
                        ':cname' => $data->computer_name,
                        ':sid' => $activeSessionId
                    ]);
                }
            }

            $stmt->bindParam(':ip', $data->ip_address);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':window', $data->active_window);
            $stmt->bindParam(':url', $data->current_url);
            $stmt->execute();

            // 3. Check Restrictions
            $blocked = false;
            $violation = "";
            $blockedRules = [];

            // A. Global Restrictions
            $checkUrl = $conn->prepare("SELECT * FROM site_restrictions WHERE restriction_type = 'blocked'");
            $checkUrl->execute();
            $blockedRules = array_merge($blockedRules, $checkUrl->fetchAll(PDO::FETCH_ASSOC));

            // B. Session Restrictions
            if ($activeSessionId) {
                $checkSession = $conn->prepare("SELECT url_pattern FROM session_restrictions WHERE session_id = :sid AND is_blocked = 1");
                $checkSession->execute([':sid' => $activeSessionId]);
                while ($row = $checkSession->fetch(PDO::FETCH_ASSOC)) {
                    $blockedRules[] = ['url_pattern' => $row['url_pattern']];
                }
            }

            if (!empty($data->current_url)) {
                foreach ($blockedRules as $rule) {
                    if (strpos($data->current_url, $rule['url_pattern']) !== false) {
                        $blocked = true;
                        $violation = "Accessing blocked site: " . $rule['url_pattern'];
                        break;
                    }
                }
            }

            if ($blocked) {
                $logUser = $userId ?? 'admin'; // Fallback
                logActivity($logUser, 'SECURITY_ALERT', $violation . " on " . $data->computer_name);
            }

            // Return active session info and blocked sites to agent (so agent can enforce locally if capable)
            // Ideally agent enforces, but here we just report.
            echo json_encode([
                "success" => true, 
                "blocked" => $blocked,
                "message" => $blocked ? "VIOLATION DETECTED" : "OK"
            ]);

        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Invalid Data"]);
    }
}
?>
