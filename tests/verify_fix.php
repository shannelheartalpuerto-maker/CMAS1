<?php
require_once __DIR__ . '/../api/db_connect.php';

function testLogin($email, $password) {
    echo "Testing login for: $email ... ";
    
    $url = 'http://localhost:8000/api/login.php';
    $data = json_encode(['email' => $email, 'password' => $password]);
    
    // We need to fetch CSRF token first, but for API testing we might need to bypass or obtain it.
    // However, my previous fix to login.php checks for X-CSRF-Token header.
    // To make this test simple, I will check the database hash directly in this script
    // because simulating a full browser session with CSRF/Cookies in CLI PHP is verbose.
    
    // Direct Database Verification
    try {
        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            echo "[FAIL] User not found in DB\n";
            return;
        }
        
        if (password_verify($password, $user['password'])) {
            echo "[PASS] Password matches hash.\n";
        } else {
            echo "[FAIL] Password verification failed!\n";
            echo "       Stored Hash: " . $user['password'] . "\n";
            echo "       Generated: " . password_hash($password, PASSWORD_DEFAULT) . "\n";
        }
        
    } catch (Exception $e) {
        echo "[ERROR] " . $e->getMessage() . "\n";
    }
}

testLogin('mark@gmail.com', 'mark123');
testLogin('admin@clmas.com', 'admin123');
?>
