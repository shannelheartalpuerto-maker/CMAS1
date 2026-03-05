<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    $email = 'jaketolin29@gmail.com';
    $password = 'tolin123';
    $name = 'Jake Tolin';
    $role = 'admin'; // Giving admin access as requested in previous turn
    $userId = 'admin-' . bin2hex(random_bytes(4)); // Random Admin ID

    // Check if exists first
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        echo "User already exists (unexpectedly).\n";
        // Update password just in case
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = :pass WHERE email = :email");
        $stmt->execute([':pass' => $hash, ':email' => $email]);
        echo "Password updated.\n";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(32));
        
        $sql = "INSERT INTO users (id, email, name, role, password, verification_token, is_verified, first_login) 
                VALUES (:id, :email, :name, :role, :pass, :token, 1, 1)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':id' => $userId,
            ':email' => $email,
            ':name' => $name,
            ':role' => $role,
            ':pass' => $hash,
            ':token' => $token
        ]);
        
        echo "User '$email' created successfully with ID: $userId\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
