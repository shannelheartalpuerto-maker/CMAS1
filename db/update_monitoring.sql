-- Create Monitoring Sessions Table (if not exists)
CREATE TABLE IF NOT EXISTS monitoring_sessions (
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
);

-- Site Restrictions / Policies
CREATE TABLE IF NOT EXISTS site_restrictions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    url_pattern VARCHAR(255) NOT NULL,
    category VARCHAR(50) DEFAULT 'general',
    restriction_type ENUM('blocked', 'allowed', 'warn') DEFAULT 'blocked',
    created_by VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add Labs Table
CREATE TABLE IF NOT EXISTS labs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    assigned_faculty_id VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_faculty_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Add lab_id to monitoring_sessions to link computers to labs
-- Check if column exists first (MySQL doesn't support IF NOT EXISTS for columns easily in one line without procedure)
-- So we use a safe alter approach or just run it and ignore error if exists
-- For this environment, we can just try to add it.
-- However, since I can't do conditional ALTER easily in raw SQL without stored proc, 
-- I will assume it doesn't exist or use a separate script if I care about errors.
-- But given I am "running migration", I can just use a separate block.

ALTER TABLE monitoring_sessions ADD COLUMN lab_id INT NULL;
ALTER TABLE monitoring_sessions ADD CONSTRAINT fk_ms_lab FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE SET NULL;

-- Seed a Lab (Idempotent)
INSERT IGNORE INTO labs (id, name, description) VALUES (1, 'Computer Lab 101', 'Main Computer Science Lab');

-- Assign computers to lab 1 for demo
UPDATE monitoring_sessions SET lab_id = 1 WHERE lab_id IS NULL;
