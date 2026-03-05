<?php
session_start();
include_once 'db_connect.php';
require_once __DIR__ . '/log_activity.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    // CSRF removed for simplified flow

    if (!empty($data->email)) {
        try {
            $db = new Database();
            $conn = $db->connect();
            
            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindParam(':email', $data->email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // Log activity
                logActivity($data->email, 'PASSWORD_RESET_REQUEST', 'User requested password reset');

                // Save token using MySQL timestamp to avoid timezone mismatch
                $token = bin2hex(random_bytes(32));
                
                $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
                $stmt->bindParam(':email', $data->email);
                $stmt->bindParam(':token', $token);
                $stmt->execute();

                // Mock Email Sending - In production, use mail() or PHPMailer
                // For development, we return the token or log it.
                // We'll return a simulation link.
                $resetLink = "http://localhost/computer-lab-monitoring-system/reset_password.php?token=" . $token;

                echo json_encode([
                    "success" => true, 
                    "message" => "Password reset link sent to your email.",
                    "debug_link" => $resetLink // REMOVE IN PRODUCTION
                ]);
            } else {
                // Security: Don't reveal if email exists or not
                echo json_encode(["success" => true, "message" => "If your email is registered, you will receive a reset link."]);
            }
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Email is required"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
