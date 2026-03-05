<?php
require_once __DIR__ . '/api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    echo "Optimizing database tables...\n";

    // 1. Index for Monitoring Sessions (Heartbeat) - Critical for "Active Sessions" query
    try {
        $conn->exec("CREATE INDEX idx_ms_heartbeat ON monitoring_sessions(last_heartbeat)");
        echo "[OK] Added index idx_ms_heartbeat to monitoring_sessions\n";
    } catch (PDOException $e) {
        echo "[INFO] Index idx_ms_heartbeat might already exist or failed: " . $e->getMessage() . "\n";
    }

    // 2. Index for Activity Logs (Security Alerts) - Critical for "Recent Alerts" query
    try {
        $conn->exec("CREATE INDEX idx_al_action_created ON activity_logs(action, created_at)");
        echo "[OK] Added index idx_al_action_created to activity_logs\n";
    } catch (PDOException $e) {
        echo "[INFO] Index idx_al_action_created might already exist or failed: " . $e->getMessage() . "\n";
    }

    // 3. Index for Class Sessions (Lab Status) - Critical for "Labs Status" query
    try {
        $conn->exec("CREATE INDEX idx_cs_lab_status ON class_sessions(lab_id, status)");
        echo "[OK] Added index idx_cs_lab_status to class_sessions\n";
    } catch (PDOException $e) {
        echo "[INFO] Index idx_cs_lab_status might already exist or failed: " . $e->getMessage() . "\n";
    }

    // 4. Index for Computer Issues (Status) - Critical for "Open Issues" query
    try {
        $conn->exec("CREATE INDEX idx_issues_status ON computer_issues(status)");
        echo "[OK] Added index idx_issues_status to computer_issues\n";
    } catch (PDOException $e) {
        echo "[INFO] Index idx_issues_status might already exist or failed: " . $e->getMessage() . "\n";
    }

    echo "Optimization complete.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
