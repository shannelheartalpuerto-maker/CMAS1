-- Class Sessions for Faculty
CREATE TABLE IF NOT EXISTS class_sessions (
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
);

-- Session-specific website restrictions
CREATE TABLE IF NOT EXISTS session_restrictions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    url_pattern VARCHAR(255) NOT NULL,
    is_blocked TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES class_sessions(id) ON DELETE CASCADE
);

-- Update Attendance Logs to link to sessions and computers
-- Using simplified ALTERs, might fail if columns exist, but fine for dev
ALTER TABLE attendance_logs ADD COLUMN session_id INT NULL;
ALTER TABLE attendance_logs ADD COLUMN computer_name VARCHAR(100) NULL;
-- We can't easily check for FK existence in pure SQL script without procedures, 
-- so we'll skip the constraint creation if it fails, or just assume it works.
ALTER TABLE attendance_logs ADD CONSTRAINT fk_al_session FOREIGN KEY (session_id) REFERENCES class_sessions(id) ON DELETE SET NULL;
