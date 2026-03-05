-- Computer Issues / Maintenance Log
CREATE TABLE IF NOT EXISTS computer_issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    computer_name VARCHAR(100) NOT NULL,
    lab_name VARCHAR(100) DEFAULT NULL, -- 'IT Room' or 'CS Room'
    reported_by VARCHAR(50) NULL,
    issue_type VARCHAR(50) DEFAULT 'hardware', -- hardware, software, network, other
    description TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'resolved') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME NULL,
    resolved_by VARCHAR(50) NULL,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (resolved_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Index for faster lookups
CREATE INDEX idx_issues_computer ON computer_issues(computer_name, status);
