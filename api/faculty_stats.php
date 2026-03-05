<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Ensure only Faculty can access
checkAuth('faculty');
$user = $_SESSION;

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

try {
    // 1. Total Classes
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM courses WHERE instructor_id = :id");
    $stmt->bindParam(':id', $user['user_id']);
    $stmt->execute();
    $totalClasses = $stmt->fetch()['count'];

    // 2. Total Students (Unique students enrolled in my courses)
    $stmt = $conn->prepare("
        SELECT COUNT(DISTINCT ce.student_id) as count 
        FROM course_enrollments ce
        JOIN courses c ON ce.course_id = c.id
        WHERE c.instructor_id = :id
    ");
    $stmt->bindParam(':id', $user['user_id']);
    $stmt->execute();
    $totalStudents = $stmt->fetch()['count'];

    // 3. Next Class (Simplified: just finding the first course with a schedule string)
    // Real implementation would require parsing schedule string or storing structured schedule
    $stmt = $conn->prepare("SELECT code, schedule FROM courses WHERE instructor_id = :id AND schedule IS NOT NULL LIMIT 1");
    $stmt->bindParam(':id', $user['user_id']);
    $stmt->execute();
    $nextClass = $stmt->fetch();

    // 4. Today's Schedule (Get all courses for now)
    $stmt = $conn->prepare("
        SELECT c.code, c.name, c.room, c.schedule, 
               (SELECT COUNT(*) FROM course_enrollments ce WHERE ce.course_id = c.id) as student_count
        FROM courses c 
        WHERE c.instructor_id = :id
    ");
    $stmt->bindParam(':id', $user['user_id']);
    $stmt->execute();
    $schedule = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'data' => [
            'total_classes' => $totalClasses,
            'total_students' => $totalStudents,
            'next_class' => $nextClass ? $nextClass['code'] . ' (' . $nextClass['schedule'] . ')' : 'No upcoming classes',
            'schedule' => $schedule
        ]
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
