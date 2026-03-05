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
ALTER TABLE monitoring_sessions ADD COLUMN IF NOT EXISTS lab_id INT NULL;
ALTER TABLE monitoring_sessions ADD CONSTRAINT fk_ms_lab FOREIGN KEY (lab_id) REFERENCES labs(id) ON DELETE SET NULL;

-- Seed a Lab
INSERT INTO labs (name, description, assigned_faculty_id) 
SELECT 'Computer Lab 101', 'Main Computer Science Lab', id FROM users WHERE role = 'faculty' LIMIT 1;

-- If no faculty exists, just insert without faculty
INSERT INTO labs (name, description) 
SELECT 'Computer Lab 101', 'Main Computer Science Lab' 
WHERE NOT EXISTS (SELECT 1 FROM labs WHERE name = 'Computer Lab 101');

-- Update existing sessions to belong to this lab (for demo)
UPDATE monitoring_sessions SET lab_id = (SELECT id FROM labs WHERE name = 'Computer Lab 101' LIMIT 1);
