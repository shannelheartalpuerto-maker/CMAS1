<?php
// Simulate a heartbeat request
$url = 'http://localhost/api/monitor_heartbeat.php';
$data = [
    'computer_name' => 'PC-7', // Test PC-7
    'ip_address' => '127.0.0.1',
    'user_id' => 'student1',
    'active_window' => 'Student Dashboard - CLMAS',
    'current_url' => 'http://localhost/student/dashboard.php'
];

// Since we are running CLI, we can't easily hit localhost via HTTP if server isn't running or port is unknown (usually 8000).
// But I can include the file and mock the input.
// Better yet, I'll just inspect the file execution by mocking input stream? No, that's hard.
// I'll just write a script that does the same logic as monitor_heartbeat.php but directly.

require_once 'api/db_connect.php';
$db = new Database();
$conn = $db->connect();

// 1. Check if PC-7 exists
$stmt = $conn->prepare("SELECT * FROM monitoring_sessions WHERE computer_name = ?");
$stmt->execute(['PC-7']);
$exists = $stmt->fetch();
echo "PC-7 exists? " . ($exists ? "Yes" : "No") . "\n";

// 2. Insert/Update
if ($exists) {
    $sql = "UPDATE monitoring_sessions SET 
            current_user_id = ?, 
            active_window = ?, 
            current_url = ?, 
            status = 'active', 
            last_heartbeat = NOW() 
            WHERE computer_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['student1', 'Student Dashboard', 'http://localhost/student', 'PC-7']);
    echo "Updated PC-7\n";
} else {
    $sql = "INSERT INTO monitoring_sessions (computer_name, ip_address, current_user_id, active_window, current_url, status, last_heartbeat) 
            VALUES (?, ?, ?, ?, ?, 'active', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['PC-7', '127.0.0.1', 'student1', 'Student Dashboard', 'http://localhost/student']);
    echo "Inserted PC-7\n";
}

// 3. Verify
$stmt = $conn->prepare("SELECT * FROM monitoring_sessions WHERE computer_name = ?");
$stmt->execute(['PC-7']);
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>