<?php
require_once __DIR__ . '/../api/db_connect.php';

$apiUrl = "http://localhost:8000/api/attendance.php";
$testUserId = "test_student_" . time(); // Unique ID
$testEmail = "test_" . time() . "@test.com";

function sendRequest($url, $data) {
    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
            'ignore_errors' => true
        ]
    ];
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    return json_decode($result, true);
}

// 1. Setup Test User (Insert into users table if needed, but attendance.php currently doesn't strictly enforce FK if we use INSERT IGNORE or if FK constraints are loose. 
// However, the schema has FKs. So we must insert a user.)
$db = new Database();
$conn = $db->connect();
try {
    $conn->prepare("INSERT IGNORE INTO users (id, email, name, role, password) VALUES (:id, :email, 'Test User', 'student', 'pass')")
         ->execute([':id' => $testUserId, ':email' => $testEmail]);
} catch (Exception $e) {
    // Ignore
}

echo "Testing Attendance Logic for User: $testUserId\n";

// 2. First Scan (Time In)
echo "1. Performing First Scan (Time In)... ";
$response1 = sendRequest($apiUrl, ['user_id' => $testUserId]);
if ($response1['status'] === 'success') {
    echo "OK\n";
} else {
    echo "FAILED: " . ($response1['message'] ?? 'Unknown error') . "\n";
    exit(1);
}

// 3. Second Scan (Rapid Toggle Attempt)
echo "2. Performing Rapid Second Scan (Should be blocked)... ";
$response2 = sendRequest($apiUrl, ['user_id' => $testUserId]);

if ($response2['status'] === 'error' && strpos($response2['message'], 'wait') !== false) {
    echo "OK (Blocked as expected)\n";
} else {
    echo "FAILED: Request was not blocked. Status: " . ($response2['status'] ?? 'null') . "\n";
    print_r($response2);
}

// Cleanup
$conn->exec("DELETE FROM attendance_logs WHERE user_id = '$testUserId'");
$conn->exec("DELETE FROM users WHERE id = '$testUserId'");

echo "Test Completed.\n";
?>
