<?php
// Server-Sent Events Endpoint for Real-Time Monitoring
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/auth_check.php';

// Disable time limit for long-running script
set_time_limit(0);
// Close session to prevent locking other requests
session_write_close();

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no'); // Nginx: unbuffered

// Authenticate via Cookie/Token (passed in header or cookie)
// Since EventSource sends cookies, we can use our helper, 
// but we need to re-enable session read if checkAuth uses it.
// Actually checkAuth uses $_SESSION, but we closed it.
// We should check auth BEFORE closing session.

// Re-open session for auth check
session_start();
$user = checkAuth('faculty');
session_write_close(); // Close again

if (!$user) {
    echo "data: " . json_encode(['error' => 'Unauthorized']) . "\n\n";
    flush();
    exit;
}

$facultyId = $user['id'];
$lastHash = '';
$startTime = time();

// Connect to DB
$db = new Database();

// Run for 25 seconds (client reconnects automatically)
while (time() - $startTime < 25) {
    try {
        $conn = $db->connect(); // Reconnect each time or keep open? 
        // Keeping open is better, but if wait_timeout is low, it might drop.
        // For 25s, open is fine.
        
        // 1. Get Labs
        $stmt = $conn->prepare("SELECT id, name FROM labs WHERE assigned_faculty_id = :fid");
        $stmt->execute([':fid' => $facultyId]);
        $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($labs)) {
            $data = ['labs' => [], 'sessions' => []];
        } else {
            $labIds = array_column($labs, 'id');
            $labIdsStr = implode(',', $labIds);

            // 2. Get Computers/Sessions
            $sql = "
                SELECT ms.*, u.name as user_name, l.name as lab_name, cs.course_name as active_class,
                (SELECT time_in FROM attendance_logs al WHERE al.user_id = ms.current_user_id AND al.time_out IS NULL ORDER BY time_in DESC LIMIT 1) as login_time
                FROM monitoring_sessions ms
                LEFT JOIN users u ON ms.current_user_id = u.id
                LEFT JOIN labs l ON ms.lab_id = l.id
                LEFT JOIN class_sessions cs ON (cs.lab_id = ms.lab_id AND cs.status = 'active')
                WHERE ms.lab_id IN ($labIdsStr)
                ORDER BY ms.computer_name ASC
            ";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // 3. Get Active Class Info
            $activeClasses = [];
            foreach ($labIds as $lid) {
                $cStmt = $conn->prepare("SELECT * FROM class_sessions WHERE lab_id = :lid AND status = 'active'");
                $cStmt->execute([':lid' => $lid]);
                if ($row = $cStmt->fetch(PDO::FETCH_ASSOC)) {
                    $activeClasses[$lid] = $row;
                }
            }

            $data = [
                'labs' => $labs,
                'sessions' => $sessions,
                'active_classes' => $activeClasses,
                'timestamp' => time()
            ];
        }
        
        $currentHash = md5(json_encode($data));
        
        // Send data if changed or heartbeat every 5s
        if ($currentHash !== $lastHash || (time() % 5 === 0)) {
            echo "data: " . json_encode($data) . "\n\n";
            $lastHash = $currentHash;
            
            // Send buffer
            if (ob_get_level() > 0) ob_flush();
            flush();
        }
        
        // Disconnect PDO to avoid "Sleeping" connections pile up if we loop long?
        // No, standard PDO connection closes on script end.
        // But in a loop, it stays open.
        $conn = null; 

    } catch (Exception $e) {
        // Send error event?
        // echo "event: error\ndata: " . $e->getMessage() . "\n\n";
    }

    sleep(1); // Poll DB every 1s
}
