<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Ensure user is logged in
checkAuth();
$user = $_SESSION; // checkAuth ensures session is valid

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$ensureTables = function(PDO $conn) {
    try {
        $conn->query("DESCRIBE courses");
    } catch (Exception $e) {
        $conn->exec("CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) NOT NULL,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            instructor_id VARCHAR(50),
            schedule VARCHAR(100),
            room VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_code_inst (code, instructor_id)
        )");
    }
    try {
        $conn->query("DESCRIBE course_enrollments");
    } catch (Exception $e) {
        $conn->exec("CREATE TABLE IF NOT EXISTS course_enrollments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_id INT NOT NULL,
            student_id VARCHAR(50) NOT NULL,
            enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
        )");
    }
};

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // List courses for the current user
    // If faculty, show courses they teach
    // If student, show courses they are enrolled in
    
    if ($user['role'] === 'faculty') {
        try {
            $ensureTables($conn);
            $stmt = $conn->prepare("SELECT * FROM courses WHERE instructor_id = :id ORDER BY created_at DESC");
            $stmt->bindParam(':id', $user['user_id']);
            $stmt->execute();
            $courses = $stmt->fetchAll();
            echo json_encode(['status' => 'success', 'data' => $courses]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } elseif ($user['role'] === 'student') {
        try {
            $ensureTables($conn);
            $stmt = $conn->prepare("
                SELECT c.* 
                FROM courses c 
                JOIN course_enrollments ce ON c.id = ce.course_id 
                WHERE ce.student_id = :id
            ");
            $stmt->bindParam(':id', $user['user_id']);
            $stmt->execute();
            $courses = $stmt->fetchAll();
            echo json_encode(['status' => 'success', 'data' => $courses]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        // Admin - show all?
        echo json_encode(['status' => 'error', 'message' => 'Not implemented for this role']);
    }

} elseif ($method === 'POST') {
    if ($user['role'] !== 'faculty' && $user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit;
    }
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action'] ?? 'create';
    try {
        $ensureTables($conn);
        if ($action === 'update') {
            if (empty($data['id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing course id']);
                exit;
            }
            $code = $data['code'] ?? null;
            $name = $data['name'] ?? null;
            $desc = $data['description'] ?? null;
            $schedule = $data['schedule'] ?? null;
            $room = $data['room'] ?? null;
            $stmt = $conn->prepare("UPDATE courses SET code = :code, name = :name, description = :desc, schedule = :sched, room = :room WHERE id = :id AND instructor_id = :inst");
            $stmt->bindParam(':code', $code);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':desc', $desc);
            $stmt->bindParam(':sched', $schedule);
            $stmt->bindParam(':room', $room);
            $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
            $stmt->bindParam(':inst', $user['user_id']);
            $stmt->execute();
            echo json_encode(['status' => 'success', 'message' => 'Course updated']);
        } elseif ($action === 'delete') {
            if (empty($data['id'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing course id']);
                exit;
            }
            $stmt = $conn->prepare("DELETE FROM courses WHERE id = :id AND instructor_id = :inst");
            $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
            $stmt->bindParam(':inst', $user['user_id']);
            $stmt->execute();
            echo json_encode(['status' => 'success', 'message' => 'Course deleted']);
        } else {
            if (empty($data['code']) || empty($data['name'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
                exit;
            }
            $schedule = $data['schedule'] ?? null;
            $room = $data['room'] ?? null;
            $desc = $data['description'] ?? null;
            $stmt = $conn->prepare("INSERT INTO courses (code, name, description, instructor_id, schedule, room) VALUES (:code, :name, :desc, :inst, :sched, :room)");
            $stmt->bindParam(':code', $data['code']);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':desc', $desc);
            $stmt->bindParam(':inst', $user['user_id']);
            $stmt->bindParam(':sched', $schedule);
            $stmt->bindParam(':room', $room);
            $stmt->execute();
            echo json_encode(['status' => 'success', 'message' => 'Course created successfully']);
        }
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'UNIQUE') !== false) {
            http_response_code(409);
            echo json_encode(['status' => 'error', 'message' => 'Course code already exists for this instructor']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
?>
