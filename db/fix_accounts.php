<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    echo "Fixing User Accounts...\n";
    echo "------------------------------------------------\n";

    $users = [
        [
            'id' => 'admin',
            'email' => 'admin@clmas.com',
            'name' => 'System Administrator',
            'role' => 'admin',
            'password' => 'admin123'
        ],
        [
            'id' => 'faculty',
            'email' => 'faculty@clmas.com',
            'name' => 'Faculty Member',
            'role' => 'faculty',
            'password' => 'faculty123'
        ],
        [
            'id' => 'student1',
            'email' => 'student1@clmas.com',
            'name' => 'Student User',
            'role' => 'student',
            'password' => 'student123'
        ],
        [
            'id' => 'mark_user',
            'email' => 'mark@gmail.com',
            'name' => 'Mark',
            'role' => 'student', // Defaulting to student
            'password' => 'mark123'
        ],
        [
            'id' => 'jake_admin',
            'email' => 'jaketolin29@gmail.com',
            'name' => 'Jake Tolin',
            'role' => 'admin',
            'password' => 'tolin123'
        ]
    ];

    foreach ($users as $u) {
        $hash = password_hash($u['password'], PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(32));

        // Check if user exists by email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $u['email']]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update existing user
            $sql = "UPDATE users SET 
                    password = :password, 
                    is_verified = 1, 
                    role = :role,
                    name = :name
                    WHERE email = :email";
            
            $updateStmt = $conn->prepare($sql);
            $updateStmt->execute([
                ':password' => $hash,
                ':role' => $u['role'],
                ':name' => $u['name'],
                ':email' => $u['email']
            ]);
            
            echo "[UPDATED] {$u['email']} | Role: {$u['role']} | Pass: {$u['password']}\n";
        } else {
            // Insert new user
            $sql = "INSERT INTO users (id, email, name, role, password, verification_token, is_verified, first_login) 
                    VALUES (:id, :email, :name, :role, :password, :token, 1, 1)";
            
            $insertStmt = $conn->prepare($sql);
            // Ensure ID is unique if we hardcoded it, but we might collide if ID exists with different email.
            // Safe bet: use the email-based check above. 
            // If ID collides (e.g. 'admin' exists but email changed), we might have issue.
            // But for this fix, we assume standard IDs or new ones.
            // Let's use a random ID if we are inserting to be safe, OR use the hardcoded one if it doesn't exist.
            
            // Check if ID exists
            $checkId = $conn->prepare("SELECT id FROM users WHERE id = :id");
            $checkId->execute([':id' => $u['id']]);
            if ($checkId->fetch()) {
                $u['id'] = $u['id'] . '_' . bin2hex(random_bytes(2));
            }

            $insertStmt->execute([
                ':id' => $u['id'],
                ':email' => $u['email'],
                ':name' => $u['name'],
                ':role' => $u['role'],
                ':password' => $hash,
                ':token' => $token
            ]);
            
            echo "[CREATED] {$u['email']} | Role: {$u['role']} | Pass: {$u['password']}\n";
        }
    }
    
    echo "------------------------------------------------\n";
    echo "All accounts fixed and verified.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
