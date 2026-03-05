<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    echo "--- Courses Table Structure ---\n";
    $stmt = $conn->query("DESCRIBE courses");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    // If error is "table doesn't exist", I'll create it.
    if (strpos($e->getMessage(), "doesn't exist") !== false) {
        echo "Creating courses table...\n";
        $sql = "CREATE TABLE courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) NOT NULL,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            instructor_id VARCHAR(50),
            schedule VARCHAR(100),
            room VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->exec($sql);
        echo "Courses table created.\n";
        
        // Also course_enrollments
        $sql2 = "CREATE TABLE course_enrollments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_id INT NOT NULL,
            student_id VARCHAR(50) NOT NULL,
            enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
        )";
        $conn->exec($sql2);
        echo "Course enrollments table created.\n";

        // Insert dummy course
        $conn->exec("INSERT INTO courses (code, name, description, instructor_id, schedule, room) VALUES ('CS101', 'Intro to CS', 'Basic programming', '2025-00001', 'Mon/Wed 10-12', 'Lab 101')");
        echo "Inserted dummy course for James Jugarap.\n";
    }
}
?>
