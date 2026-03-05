<?php
require_once __DIR__ . '/api/db_connect.php';

function safeExec($conn, $sql, $ignoreErrors = []) {
    try {
        $conn->exec($sql);
        echo "[OK] Executed SQL successfully.\n";
    } catch (PDOException $e) {
        foreach ($ignoreErrors as $err) {
            if (strpos($e->getMessage(), $err) !== false) {
                echo "[INFO] Ignored expected error: " . $e->getMessage() . "\n";
                return;
            }
        }
        echo "[WARN] SQL Execution Failed: " . $e->getMessage() . "\n";
    }
}

try {
    $db = new Database();
    $conn = $db->connect();
    echo "Starting Database Migration...\n";

    // 1. Labs
    $sql = "CREATE TABLE IF NOT EXISTS labs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        assigned_faculty_id VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (assigned_faculty_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    safeExec($conn, $sql);

    // 2. Monitoring Sessions
    $sql = "CREATE TABLE IF NOT EXISTS monitoring_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        computer_name VARCHAR(100) NOT NULL,
        ip_address VARCHAR(45),
        current_user_id VARCHAR(50),
        active_window VARCHAR(255),
        current_url TEXT,
        status ENUM('active', 'idle', 'offline') DEFAULT 'offline',
        last_heartbeat DATETIME,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (current_user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    safeExec($conn, $sql);

    // 2.1 Add lab_id to monitoring_sessions
    safeExec($conn, "ALTER TABLE monitoring_sessions ADD COLUMN lab_id INT NULL", ["Duplicate column"]);
    safeExec($conn, "ALTER TABLE monitoring_sessions ADD CONSTRAINT fk_ms_lab FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE SET NULL", ["Duplicate key", "already exists"]);

    // 3. Site Restrictions
    $sql = "CREATE TABLE IF NOT EXISTS site_restrictions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        url_pattern VARCHAR(255) NOT NULL,
        category VARCHAR(50) DEFAULT 'general',
        restriction_type ENUM('blocked', 'allowed', 'warn') DEFAULT 'blocked',
        created_by VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    safeExec($conn, $sql);

    // 4. Class Sessions
    $sql = "CREATE TABLE IF NOT EXISTS class_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        faculty_id VARCHAR(50) NOT NULL,
        lab_id INT NOT NULL,
        course_name VARCHAR(100),
        start_time DATETIME DEFAULT CURRENT_TIMESTAMP,
        end_time DATETIME NULL,
        status ENUM('active', 'completed') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE CASCADE
    )";
    safeExec($conn, $sql);

    // 5. Session Restrictions
    $sql = "CREATE TABLE IF NOT EXISTS session_restrictions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id INT NOT NULL,
        url_pattern VARCHAR(255) NOT NULL,
        is_blocked TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (session_id) REFERENCES class_sessions(id) ON DELETE CASCADE
    )";
    safeExec($conn, $sql);

    // 6. Computer Issues
    $sql = "CREATE TABLE IF NOT EXISTS computer_issues (
        id INT AUTO_INCREMENT PRIMARY KEY,
        computer_name VARCHAR(100) NOT NULL,
        lab_name VARCHAR(100) DEFAULT NULL,
        reported_by VARCHAR(50) NULL,
        issue_type VARCHAR(50) DEFAULT 'hardware',
        description TEXT NOT NULL,
        status ENUM('open', 'in_progress', 'resolved') DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        resolved_at DATETIME NULL,
        resolved_by VARCHAR(50) NULL,
        FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (resolved_by) REFERENCES users(id) ON DELETE SET NULL
    )";
    safeExec($conn, $sql);

    // 7. Update Attendance Logs
    safeExec($conn, "ALTER TABLE attendance_logs ADD COLUMN session_id INT NULL", ["Duplicate column"]);
    safeExec($conn, "ALTER TABLE attendance_logs ADD COLUMN computer_name VARCHAR(100) NULL", ["Duplicate column"]);
    safeExec($conn, "ALTER TABLE attendance_logs ADD CONSTRAINT fk_al_session FOREIGN KEY (session_id) REFERENCES class_sessions(id) ON DELETE SET NULL", ["Duplicate key", "already exists"]);

    // 8. Courses
    $sql = "CREATE TABLE IF NOT EXISTS courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(20) NOT NULL UNIQUE,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        instructor_id VARCHAR(50) NOT NULL,
        schedule VARCHAR(100),
        room VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (instructor_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    safeExec($conn, $sql);

    // 9. Course Enrollments
    $sql = "CREATE TABLE IF NOT EXISTS course_enrollments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_id INT NOT NULL,
        student_id VARCHAR(50) NOT NULL,
        enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_enrollment (course_id, student_id)
    )";
    safeExec($conn, $sql);

    // 10. Seed Data
    safeExec($conn, "INSERT IGNORE INTO labs (id, name, description) VALUES (1, 'Computer Lab 101', 'Main Computer Science Lab')");
    
    // 11. Indexes (Re-run optimize)
    echo "Applying Indexes...\n";
    safeExec($conn, "CREATE INDEX idx_ms_heartbeat ON monitoring_sessions(last_heartbeat)", ["Duplicate key", "already exists"]);
    safeExec($conn, "CREATE INDEX idx_al_action_created ON activity_logs(action, created_at)", ["Duplicate key", "already exists"]);
    safeExec($conn, "CREATE INDEX idx_cs_lab_status ON class_sessions(lab_id, status)", ["Duplicate key", "already exists"]);
    safeExec($conn, "CREATE INDEX idx_issues_status ON computer_issues(status)", ["Duplicate key", "already exists"]);

    // 12. Add Section & Major Course to Users
    safeExec($conn, "ALTER TABLE users ADD COLUMN section VARCHAR(50) NULL", ["Duplicate column", "exists"]);
    safeExec($conn, "ALTER TABLE users ADD COLUMN major_course VARCHAR(100) NULL", ["Duplicate column", "exists"]);

    echo "Migration Complete.\n";

} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
?>
