<?php
require_once __DIR__ . '/../api/db_connect.php';

$db = new Database();
$conn = $db->connect();

// 1. Create Faculty User
$facultyId = '2014';
$email = 'faculty@clmas.com';
$password = password_hash('123', PASSWORD_DEFAULT);
$name = 'Prof. Faculty Test';
$role = 'faculty';
$token = bin2hex(random_bytes(32));

$stmt = $conn->prepare("SELECT id FROM users WHERE id = :id");
$stmt->bindParam(':id', $facultyId);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    $stmt = $conn->prepare("INSERT INTO users (id, email, name, role, password, verification_token, is_verified, first_login) VALUES (:id, :email, :name, :role, :password, :token, 1, 1)");
    $stmt->bindParam(':id', $facultyId);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':token', $token);
    $stmt->execute();
    echo "Created Faculty User: $email\n";
} else {
    echo "Faculty User already exists.\n";
}

// 2. Create Courses
$courses = [
    ['code' => 'CS-101', 'name' => 'Intro to Computer Science', 'desc' => 'Basics of CS', 'sched' => 'Mon 09:00 AM', 'room' => '301'],
    ['code' => 'DB-200', 'name' => 'Database Systems', 'desc' => 'SQL and Relational DBs', 'sched' => 'Wed 02:00 PM', 'room' => 'Lab 2']
];

foreach ($courses as $c) {
    $stmt = $conn->prepare("SELECT id FROM courses WHERE code = :code");
    $stmt->bindParam(':code', $c['code']);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $stmt = $conn->prepare("INSERT INTO courses (code, name, description, instructor_id, schedule, room) VALUES (:code, :name, :desc, :inst, :sched, :room)");
        $stmt->bindParam(':code', $c['code']);
        $stmt->bindParam(':name', $c['name']);
        $stmt->bindParam(':desc', $c['desc']);
        $stmt->bindParam(':inst', $facultyId);
        $stmt->bindParam(':sched', $c['sched']);
        $stmt->bindParam(':room', $c['room']);
        $stmt->execute();
        echo "Created Course: {$c['code']}\n";
    }
}

// 3. Enroll Students
$students = ['student1', 'student2', 'student3'];
$courseCodes = ['CS-101', 'DB-200'];

foreach ($courseCodes as $code) {
    $stmt = $conn->prepare("SELECT id FROM courses WHERE code = :code");
    $stmt->bindParam(':code', $code);
    $stmt->execute();
    $courseId = $stmt->fetchColumn();

    foreach ($students as $sid) {
        // Check if student exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE id = :id");
        $stmt->bindParam(':id', $sid);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            // Enroll
            $stmt = $conn->prepare("INSERT IGNORE INTO course_enrollments (course_id, student_id) VALUES (:cid, :sid)");
            $stmt->bindParam(':cid', $courseId);
            $stmt->bindParam(':sid', $sid);
            $stmt->execute();
            echo "Enrolled $sid in $code\n";
        }
    }
}

echo "Seed Data Complete.\n";
?>
