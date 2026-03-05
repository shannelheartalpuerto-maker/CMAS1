<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/log_activity.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT id, email, role FROM users WHERE verification_token = :token");
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify User
            $updateStmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = :id");
            $updateStmt->bindParam(':id', $user['id']);
            
            if ($updateStmt->execute()) {
                logActivity($user['id'], 'VERIFY_EMAIL', "Email verified successfully");
                
                // Redirect to Login with Success Message
                header("Location: /index.php?verified=true");
                exit;
            } else {
                echo "Verification failed. Please try again.";
            }
        } else {
            echo "Invalid or expired verification link.";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    echo "No token provided.";
}
?>