<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    $email = 'jaketolin29@gmail.com';
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "User Found:\n";
        print_r($user);
        
        // Test password 'tolin123' (from screenshot)
        $inputPass = 'tolin123';
        if (password_verify($inputPass, $user['password'])) {
            echo "\nPassword Verification: SUCCESS\n";
        } else {
            echo "\nPassword Verification: FAILED\n";
            echo "Stored Hash: " . $user['password'] . "\n";
            echo "New Hash of 'tolin123': " . password_hash($inputPass, PASSWORD_DEFAULT) . "\n";
        }
    } else {
        echo "User '$email' not found in database.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
