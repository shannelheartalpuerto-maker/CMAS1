<?php
require_once __DIR__ . '/db_connect.php';

function logActivity($userId, $action, $details = '') {
    try {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (:user_id, :action, :details, :ip)");
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':details', $details);
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $stmt->bindParam(':ip', $ip);
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        // Silent fail to not disrupt main flow
        error_log("Log Activity Error: " . $e->getMessage());
        return false;
    }
}
?>
