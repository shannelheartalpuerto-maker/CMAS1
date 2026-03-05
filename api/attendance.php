<?php
require_once __DIR__ . '/db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$userId = $input['user_id'] ?? '';

if (empty($userId)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid QR Code']);
    exit;
}

$db = new Database();
$conn = $db->connect();

try {
    // 1. Check if user exists
    $userStmt = $conn->prepare("SELECT id FROM users WHERE id = :user_id");
    $userStmt->bindParam(':user_id', $userId);
    $userStmt->execute();
    if ($userStmt->rowCount() === 0) {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
        exit;
    }

    // 2. Get Last Log for Cooldown and Status Check
    $lastLogStmt = $conn->prepare("SELECT id, time_in, time_out FROM attendance_logs WHERE user_id = :user_id ORDER BY time_in DESC LIMIT 1");
    $lastLogStmt->bindParam(':user_id', $userId);
    $lastLogStmt->execute();
    $lastEntry = $lastLogStmt->fetch(PDO::FETCH_ASSOC);

    // 3. Cooldown Check (60 seconds)
    if ($lastEntry) {
        $lastActionTime = $lastEntry['time_out'] ? strtotime($lastEntry['time_out']) : strtotime($lastEntry['time_in']);
        $currentTime = time();
        
        if ($currentTime - $lastActionTime < 60) {
            echo json_encode(['status' => 'error', 'message' => 'Please wait 60 seconds before scanning again.']);
            exit;
        }
    }

    // 4. Determine Action (Time In vs Time Out)
    // If last entry has no time_out, it means user is currently checked in.
    if ($lastEntry && $lastEntry['time_out'] === null) {
        // TIME OUT
        $updateStmt = $conn->prepare("UPDATE attendance_logs SET time_out = NOW() WHERE id = :id");
        $updateStmt->bindParam(':id', $lastEntry['id']);
        $updateStmt->execute();

        echo json_encode(['status' => 'success', 'message' => 'Time Out Successful!']);
    } else {
        // TIME IN
        $insertStmt = $conn->prepare("INSERT INTO attendance_logs (user_id, time_in) VALUES (:user_id, NOW())");
        $insertStmt->bindParam(':user_id', $userId);
        $insertStmt->execute();

        echo json_encode(['status' => 'success', 'message' => 'Time In Successful!']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>
