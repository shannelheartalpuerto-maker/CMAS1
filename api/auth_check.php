<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/jwt_helper.php';

function checkAuth($requiredRole = null) {
    $user = null;

    // 1. Try JWT from Authorization Header (Bearer Token)
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (empty($authHeader) && function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        $authHeader = $headers['Authorization'] ?? '';
    }
    
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $user = JwtHelper::decode($matches[1]);
    }

    // 2. Try JWT from Cookie
    if (!$user && isset($_COOKIE['jwt'])) {
        $user = JwtHelper::decode($_COOKIE['jwt']);
    }

    // 3. Fallback to Session (if JWT failed or missing, but Session exists)
    // This maintains compatibility if someone logged in before JWT update, or if cookie fails
    if (!$user && isset($_SESSION['user_id'])) {
        $user = [
            'sub' => $_SESSION['user_id'],
            'role' => $_SESSION['role'] ?? 'student',
            'name' => $_SESSION['name'] ?? 'User',
            'email' => $_SESSION['email'] ?? ''
        ];
    }

    if (!$user) {
        // Not authenticated
        
        // Return 401 for JSON/API requests
        if ((!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) || 
            (!empty($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false)) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        // Redirect for page requests
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $segments = explode('/', trim($script, '/'));
        $root = '/' . ($segments[0] ?? '');
        if ($root === '//') { $root = '/'; }
        $loginPath = rtrim($root, '/') . '/index.php';
        header("Location: " . $loginPath);
        exit;
    }

    // Sync Session with JWT (ensure consistency)
    if (isset($user['sub'])) {
        $_SESSION['user_id'] = $user['sub'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
    }

    $role = $user['role'] ?? 'student';

    if ($requiredRole && $role !== $requiredRole) {
        if ($role !== 'admin') { 
            // Return 403 for JSON/API requests
            if ((!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) || 
                (!empty($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
                (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => "Access Denied. $requiredRole role required."]);
                exit;
            }
            
            echo "Access Denied. You do not have the required role: $requiredRole";
            exit;
        }
    }

    return [
        'id' => $user['sub'] ?? $_SESSION['user_id'],
        'role' => $role,
        'name' => $user['name'] ?? $_SESSION['name'],
        'email' => $user['email'] ?? $_SESSION['email']
    ];
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function verifyCSRF() {
    $token = $_POST['csrf_token'] ?? '';
    
    // Fallback to Header for AJAX
    if (empty($token)) {
        $headers = [];
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
        }
        $token = $headers['X-CSRF-Token'] ?? '';
    }
    
    if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        // If it's a page load (GET), we don't verify CSRF usually, but verifyCSRF() is called on POST
        // So assuming this is called only on protected actions
        http_response_code(403);
        if ((!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
             echo json_encode(['success' => false, 'message' => 'Invalid CSRF Token']);
        } else {
             die('Invalid CSRF Token');
        }
        exit;
    }
}
?>
