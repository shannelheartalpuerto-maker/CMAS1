<?php
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Only admin can manage policies
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$db = new Database();
$conn = $db->connect();

if ($method === 'GET') {
    try {
        $stmt = $conn->prepare("SELECT * FROM site_restrictions ORDER BY created_at DESC");
        $stmt->execute();
        $rules = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "rules" => $rules]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if (!empty($data->url_pattern) && !empty($data->category) && !empty($data->restriction_type)) {
        try {
            $stmt = $conn->prepare("INSERT INTO site_restrictions (url_pattern, category, restriction_type, created_by) VALUES (:url, :cat, :type, :by)");
            $stmt->bindParam(':url', $data->url_pattern);
            $stmt->bindParam(':cat', $data->category);
            $stmt->bindParam(':type', $data->restriction_type);
            $by = $_SESSION['user_id'] ?? null;
            $stmt->bindParam(':by', $by);
            $stmt->execute();
            
            echo json_encode(["success" => true, "message" => "Rule added"]);
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Missing fields"]);
    }
} elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        try {
            $stmt = $conn->prepare("DELETE FROM site_restrictions WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            echo json_encode(["success" => true, "message" => "Rule deleted"]);
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Missing ID"]);
    }
}
?>
