<?php
session_start();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

header('Content-Type: application/json');

// Verify Auth
$user = checkAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("UPDATE users SET first_login = 0 WHERE id = :id");
        $stmt->bindParam(':id', $user['id']);
        
        if ($stmt->execute()) {
            // Update session/cookie if needed (optional)
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>