<?php
session_start();
include_once 'db_connect.php';
require_once __DIR__ . '/log_activity.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    // CSRF removed for simplified flow

    if (!empty($data->token) && !empty($data->password)) {
        try {
            $db = new Database();
            $conn = $db->connect();
            
            // Validate token
            $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = :token AND expires_at > NOW()");
            $stmt->bindParam(':token', $data->token);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $email = $row['email'];
                
                // Update Password
                $passwordHash = password_hash($data->password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = :password WHERE email = :email");
                $stmt->bindParam(':password', $passwordHash);
                $stmt->bindParam(':email', $email);
                
                if ($stmt->execute()) {
                    // Delete used token
                    $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = :token");
                    $stmt->bindParam(':token', $data->token);
                    $stmt->execute();

                    echo json_encode(["success" => true, "message" => "Password has been reset successfully."]);
                } else {
                    echo json_encode(["success" => false, "message" => "Failed to update password."]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Invalid or expired token."]);
            }
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Incomplete data"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
