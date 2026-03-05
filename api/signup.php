<?php
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/log_activity.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->email) && !empty($data->password) && !empty($data->full_name) && !empty($data->user_id) && !empty($data->role)) {
        
        try {
            $db = new Database();
            $conn = $db->connect();
            
            // Check Global Settings (Allow Registration)
            try {
                $stmt = $conn->query("SELECT setting_value FROM system_settings WHERE setting_key = 'allow_registration'");
                $allowReg = $stmt->fetchColumn();
                // If explicitly set to '0', block registration. Default is allowed.
                if ($allowReg === '0') {
                    echo json_encode(['success' => false, 'message' => 'New user registration is currently disabled by administrator.']);
                    exit;
                }
            } catch (PDOException $e) {
                // Ignore if table doesn't exist yet
            }

            $role = $data->role;
            $userId = $data->user_id;
            $email = $data->email;

            // Role-based Validation
            if ($role === 'student') {
                // Validate Student ID format (e.g., 2023-00001)
                if (!preg_match('/^\d{4}-\d{5}$/', $userId)) {
                    http_response_code(400);
                    echo json_encode(["success" => false, "message" => "Invalid Student ID format (YYYY-XXXXX)"]);
                    exit;
                }
            } elseif ($role === 'faculty') {
                // Validate Institutional Email - allow both .edu, .com, and gmail for flexibility
                if (!str_ends_with($email, '@clmas.edu') && !str_ends_with($email, '@clmas.com') && !str_ends_with($email, '@gmail.com')) {
                     http_response_code(400);
                     echo json_encode(["success" => false, "message" => "Please use your institutional email (@clmas.edu, @clmas.com) or Gmail"]);
                     exit;
                }
            } elseif ($role === 'admin') {
                // Allow admin registration
            } else {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Invalid role"]);
                exit;
            }

            // Check if email or user_id exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email OR id = :id");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                error_log('[SIGNUP] Duplicate detected for email or id: ' . $email . ' / ' . $userId);
                http_response_code(409);
                echo json_encode(["success" => false, "message" => "Email or User ID already exists"]);
                exit;
            }

            $passwordHash = password_hash($data->password, PASSWORD_DEFAULT);
            
            // Generate Verification Token
            $verificationToken = bin2hex(random_bytes(32));
            $isVerified = 1; // Auto-verify all users for now since we don't have an email server

            $stmt = $conn->prepare("INSERT INTO users (id, email, name, role, password, verification_token, is_verified, first_login, section, major_course) VALUES (:id, :email, :name, :role, :password, :token, :verified, 1, :section, :major)");
            $stmt->bindParam(':id', $userId);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':name', $data->full_name);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':password', $passwordHash);
            $stmt->bindParam(':token', $verificationToken);
            $stmt->bindParam(':verified', $isVerified);
            $section = $data->section ?? null;
            $major = $data->major_course ?? null;
            $stmt->bindParam(':section', $section);
            $stmt->bindParam(':major', $major);

            if ($stmt->execute()) {
                // Log Activity
                logActivity($userId, 'REGISTER', "User registered as $role");
                if ($role === 'admin') {
                    logActivity($_SESSION['user_id'] ?? 'SYSTEM', 'ADMIN_CREATE', "Created admin: $userId");
                } else {
                    // "Send" Verification Email (Log it)
                    $rootSeg = explode('/', trim($_SERVER['SCRIPT_NAME'] ?? '/CLMAS1', '/'))[0] ?? 'CLMAS1';
                    $verifyLink = "http://localhost/" . $rootSeg . "/api/verify_email.php?token=$verificationToken";
                    $logMessage = "[" . date('Y-m-d H:i:s') . "] Email to $email: Verify account at $verifyLink\n";
                    
                    $logDir = __DIR__ . '/../logs';
                    if (!is_dir($logDir)) {
                        mkdir($logDir, 0777, true);
                    }
                    file_put_contents($logDir . '/email_log.txt', $logMessage, FILE_APPEND);
                }
                
                http_response_code(201);
                echo json_encode(["success" => true, "message" => "Registration successful. You can now log in.", "user_id" => $userId]);
            } else {
                error_log('[SIGNUP] Statement execute returned false');
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "Registration failed"]);
            }
        } catch (PDOException $e) {
            error_log('[SIGNUP] Database error: ' . $e->getMessage() . ' TRACE: ' . $e->getTraceAsString());
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    } else {
        error_log('[SIGNUP] Incomplete data: ' . file_get_contents("php://input"));
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Incomplete data"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
