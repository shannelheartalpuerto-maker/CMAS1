<?php
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';

header('Content-Type: application/json');

// Allow Admin or Faculty to scan
// checkAuth(['admin', 'faculty']); // strict check might be annoying for kiosk mode, but let's keep it secure.
// For now, let's assume the client is authenticated as admin.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!empty($data->user_id)) {
        $db = new Database();
        $conn = $db->connect();
        $source = isset($data->source) && in_array($data->source, ['qr','manual']) ? $data->source : 'qr';
        
        // 1. Verify User Exists
        $stmt = $conn->prepare("SELECT name, role FROM users WHERE id = :id");
        $stmt->bindParam(':id', $data->user_id);
        $stmt->execute();
        
        if ($stmt->rowCount() == 0) {
            echo json_encode(["success" => false, "message" => "User not found."]);
            exit;
        }
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // server-side cooldown check (10 seconds) to prevent rapid duplicate scans
        $cooldownStmt = $conn->prepare("SELECT GREATEST(IFNULL(time_out, time_in), time_in) as last_action FROM attendance_logs WHERE user_id = :id ORDER BY last_action DESC LIMIT 1");
        $cooldownStmt->bindParam(':id', $data->user_id);
        $cooldownStmt->execute();
        $lastAct = $cooldownStmt->fetch(PDO::FETCH_ASSOC);
        if ($lastAct && !empty($lastAct['last_action'])) {
            $lastTime = strtotime($lastAct['last_action']);
            if (time() - $lastTime < 10) {
                echo json_encode(["success" => false, "message" => "Please wait a moment before scanning again."]);
                exit;
            }
        }
        
        // 2. Check for Open Session (Time In but no Time Out)
        // We look for the LATEST record for this user
        $checkStmt = $conn->prepare("SELECT id, time_in FROM attendance_logs WHERE user_id = :id AND time_out IS NULL ORDER BY time_in DESC LIMIT 1");
        $checkStmt->bindParam(':id', $data->user_id);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            // Found open session -> Time Out
            $session = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            $updateStmt = $conn->prepare("UPDATE attendance_logs SET time_out = NOW() WHERE id = :id");
            $updateStmt->bindParam(':id', $session['id']);
            
            if ($updateStmt->execute()) {
                // Calculate duration (optional, for display)
                $timeIn = new DateTime($session['time_in']);
                $timeOut = new DateTime();
                $interval = $timeIn->diff($timeOut);
                $duration = $interval->format('%H:%I:%S');
                try {
                    $log = $conn->prepare("INSERT INTO activity_logs (user_id, action, message) VALUES (:uid, 'ATTENDANCE_OUT', :msg)");
                    $msg = $user['name'] . " logged OUT via " . strtoupper($source);
                    $log->execute([':uid' => $data->user_id, ':msg' => $msg]);
                } catch (Exception $e) {}
                
                $outMessage = "Thank you for visiting! See you next time, " . $user['name'] . ".";
                
                echo json_encode([
                    "success" => true, 
                    "type" => "out", 
                    "title" => "Check-Out Recorded",
                    "message" => $outMessage, 
                    "user" => $user,
                    "time" => date('h:i A'),
                    "duration" => $duration,
                    "greeting" => true
                ]);
            } else {
                echo json_encode(["success" => false, "message" => "Error logging out."]);
            }
            
        } else {
            // No open session -> Time In
            
            $insertStmt = $conn->prepare("INSERT INTO attendance_logs (user_id, time_in) VALUES (:id, NOW())");
            $insertStmt->bindParam(':id', $data->user_id);
            
            if ($insertStmt->execute()) {
                try {
                    $log = $conn->prepare("INSERT INTO activity_logs (user_id, action, message) VALUES (:uid, 'ATTENDANCE_IN', :msg)");
                    $msg = $user['name'] . " logged IN via " . strtoupper($source);
                    $log->execute([':uid' => $data->user_id, ':msg' => $msg]);
                } catch (Exception $e) {}
                
                $inMessage = "Welcome to the Computer Lab, " . $user['name'] . "! Your attendance has been recorded.";
                
                echo json_encode([
                    "success" => true, 
                    "type" => "in", 
                    "title" => "Check-In Recorded",
                    "message" => $inMessage, 
                    "user" => $user,
                    "time" => date('h:i A'),
                    "greeting" => true
                ]);
            } else {
                echo json_encode(["success" => false, "message" => "Error logging in."]);
            }
        }
    } else {
        echo json_encode(["success" => false, "message" => "No ID provided."]);
    }
}
?>
