<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Ensure user is logged in
$user = checkAuth();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$rating = $input['rating'] ?? 0;
$comments = $input['comments'] ?? '';

if ($rating < 1 || $rating > 5) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Rating']);
    exit;
}

$db = new Database();
$conn = $db->connect();

try {
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comments) VALUES (:user_id, :rating, :comments)");
    $stmt->bindParam(':user_id', $user['id']);
    $stmt->bindParam(':rating', $rating);
    $stmt->bindParam(':comments', $comments);
    $stmt->execute();
    echo json_encode(['status' => 'success', 'message' => 'Thank you for your feedback!']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error']);
}
?>
