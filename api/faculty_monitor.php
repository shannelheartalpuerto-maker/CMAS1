<?php
include_once 'db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Ensure user is faculty
$user = checkAuth('faculty');

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->connect();
    
    $facultyId = $user['id'];

    // 1. Get Labs assigned to this faculty
    $stmt = $conn->prepare("SELECT id, name, description FROM labs WHERE assigned_faculty_id = :fid");
    $stmt->bindParam(':fid', $facultyId);
    $stmt->execute();
    $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If no labs assigned, return empty
    if (empty($labs)) {
        echo json_encode(["success" => true, "labs" => [], "sessions" => []]);
        exit;
    }

    $labIds = array_column($labs, 'id');
    $labIdsStr = implode(',', $labIds); // Safe because integers

    // 2. Get all computers/sessions for these labs
    // We want to show offline computers too, so we remove the 5 minute filter from the query
    // and let the frontend calculate status
    $sql = "
        SELECT ms.*, u.name as user_name, l.name as lab_name
        FROM monitoring_sessions ms
        LEFT JOIN users u ON ms.current_user_id = u.id
        LEFT JOIN labs l ON ms.lab_id = l.id
        WHERE ms.lab_id IN ($labIdsStr)
        ORDER BY ms.computer_name ASC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "labs" => $labs,
        "sessions" => $sessions
    ]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
