-- Optimization Indexes
CREATE INDEX IF NOT EXISTS idx_ms_computer_name ON monitoring_sessions(computer_name);
CREATE INDEX IF NOT EXISTS idx_cs_lab_status ON class_sessions(lab_id, status);
CREATE INDEX IF NOT EXISTS idx_al_user_computer_timeout ON attendance_logs(user_id, computer_name, time_out);
