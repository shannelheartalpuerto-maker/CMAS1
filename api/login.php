<?php
session_start();
include_once 'db_connect.php';
require_once __DIR__ . '/log_activity.php';
require_once __DIR__ . '/jwt_helper.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    // CSRF removed for simplified flow

    if (!empty($data->email) && !empty($data->password)) {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $data->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Check Maintenance Mode
            try {
                $stmtSettings = $conn->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'");
                $maintenanceMode = $stmtSettings->fetchColumn();
                
                if ($maintenanceMode === '1' && $user['role'] !== 'admin') {
                    echo json_encode(["success" => false, "message" => "System is currently in maintenance mode. Please try again later."]);
                    exit;
                }
            } catch (PDOException $e) {
                // Ignore if table missing
            }

            if (password_verify($data->password, $user['password'])) {
                // Check Verification
                if (isset($user['is_verified']) && $user['is_verified'] == 0) {
                    echo json_encode(["success" => false, "message" => "Please verify your email before logging in."]);
                    exit;
                }

                // Password correct
                
                // Generate JWT
                $payload = [
                    'sub' => $user['id'], // Subject
                    'role' => $user['role'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'iat' => time(),
                    'exp' => time() + (60 * 60 * 24) // 24 hours
                ];
                
                $jwt = JwtHelper::encode($payload);
                
                // Set HttpOnly Cookie for security
                setcookie('jwt', $jwt, [
                    'expires' => time() + (60 * 60 * 24),
                    'path' => '/',
                    'domain' => '', // Current domain
                    'secure' => false, // Set to true if HTTPS
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]);

                // Also set Session for legacy compatibility and CSRF continuity
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                
                logActivity($user['id'], 'login', "User logged in");

                unset($user['password']); // Don't send password back
                echo json_encode(["success" => true, "user" => $user, "token" => $jwt]);
            } else {
                http_response_code(401);
                echo json_encode(["success" => false, "message" => "Invalid credentials"]);
            }
        } else {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Invalid credentials"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Incomplete data"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
