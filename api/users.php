<?php
header('Content-Type: application/json');
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Ensure only Admin can access this
checkAuth('admin');

try {
    $db = new Database();
    $conn = $db->connect();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $stmt = $conn->prepare("SELECT id, name, email, role, is_verified, created_at FROM users ORDER BY created_at DESC");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
    }

    if ($method === 'POST') {
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->id) && !empty($data->name) && !empty($data->email) && !empty($data->password)) {
            // Check duplicate
            $check = $conn->prepare("SELECT id FROM users WHERE id = :id OR email = :email");
            $check->bindParam(':id', $data->id);
            $check->bindParam(':email', $data->email);
            $check->execute();
            
            if ($check->rowCount() > 0) {
                echo json_encode(["success" => false, "message" => "User ID or Email already exists"]);
                exit();
            }

            $stmt = $conn->prepare("INSERT INTO users (id, name, email, password, role, is_verified) VALUES (:id, :name, :email, :password, :role, 1)");
            $password_hash = password_hash($data->password, PASSWORD_DEFAULT);
            
            $stmt->bindParam(':id', $data->id);
            $stmt->bindParam(':name', $data->name);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':password', $password_hash);
            $role = $data->role ?? 'student';
            $stmt->bindParam(':role', $role);

            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "User created successfully"]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to create user"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Missing required fields"]);
        }
    }

    if ($method === 'PUT') {
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->id)) {
            $sql = "UPDATE users SET name = :name, email = :email, role = :role";
            $params = [
                ':id' => $data->id,
                ':name' => $data->name,
                ':email' => $data->email,
                ':role' => $data->role
            ];

            if (!empty($data->password)) {
                $sql .= ", password = :password";
                $params[':password'] = password_hash($data->password, PASSWORD_DEFAULT);
            }

            $sql .= " WHERE id = :id";
            
            $stmt = $conn->prepare($sql);
            if ($stmt->execute($params)) {
                echo json_encode(["success" => true, "message" => "User updated successfully"]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to update user"]);
            }
        }
    }

    if ($method === 'DELETE') {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->bindParam(':id', $data->id);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "User deleted"]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to delete"]);
            }
        }
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
