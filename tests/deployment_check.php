<?php
/**
 * CLMAS Deployment Readiness Test
 * This script verifies the core functionality of the system before deployment.
 * It tests Authentication, Registration, and Role-based Access Control.
 */

// Configuration
$baseUrl = 'http://localhost:8000/api'; // Assuming running on port 8000
$testEmail = 'test_student_' . time() . '@test.com';
$testFacultyEmail = 'test_faculty_' . time() . '@clmas.edu';
$testPassword = 'password123';
$testStudentId = date('Y') . '-' . rand(10000, 99999);
$testFacultyId = 'EMP-' . rand(100, 999);

// Initialize Cookie Jar
$cookieJar = __DIR__ . '/cookie.txt';
if (file_exists($cookieJar)) unlink($cookieJar);

// Helper to fetch CSRF token
function getCsrfToken() {
    global $baseUrl, $cookieJar;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/csrf.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($response, true);
    return $data['csrf_token'] ?? '';
}

echo "Starting Deployment Readiness Test...\n";
echo "=====================================\n";

// Get Initial CSRF Token
$csrfToken = getCsrfToken();
echo "CSRF Token obtained: " . ($csrfToken ? "Yes ($csrfToken)" : "No") . "\n";

function makeRequestWithCsrf($url, $method = 'GET', $data = null, $token = null, $useCookies = true) {
    global $baseUrl, $cookieJar, $csrfToken;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    if ($useCookies) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
    }
    
    $headers = [
        'Content-Type: application/json',
        'X-CSRF-Token: ' . $csrfToken
    ];
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['code' => $httpCode, 'body' => json_decode($response, true)];
}

function printResult($testName, $success, $details = '') {
    echo $success ? "[PASS] $testName\n" : "[FAIL] $testName - $details\n";
}

// 1. Test Admin Login (Seed Account)
echo "\nTesting Admin Authentication...\n";
$loginData = ['email' => 'admin@clmas.com', 'password' => 'admin123'];
$res = makeRequestWithCsrf('/login.php', 'POST', $loginData);

if (($res['body']['success'] ?? false) && isset($res['body']['token'])) {
    $adminToken = $res['body']['token'];
    printResult("Admin Login", true);
} else {
    printResult("Admin Login", false, json_encode($res['body']));
    exit("Critical failure: Cannot login as admin.\n");
}

// 2. Test Student Registration
echo "\nTesting Student Registration...\n";
$studentData = [
    'email' => $testEmail,
    'password' => $testPassword,
    'full_name' => 'Test Student',
    'user_id' => $testStudentId,
    'role' => 'student'
];
$res = makeRequestWithCsrf('/signup.php', 'POST', $studentData);
printResult("Student Registration", $res['body']['success'] ?? false, $res['body']['message'] ?? 'Unknown error');

// 3. Test Faculty Registration (Valid)
echo "\nTesting Faculty Registration (Valid)...\n";
$facultyData = [
    'email' => $testFacultyEmail,
    'password' => $testPassword,
    'full_name' => 'Test Faculty',
    'user_id' => $testFacultyId,
    'role' => 'faculty'
];
$res = makeRequestWithCsrf('/signup.php', 'POST', $facultyData);
printResult("Faculty Registration (Valid)", $res['body']['success'] ?? false, $res['body']['message'] ?? 'Unknown error');

// 4. Test Faculty Registration (Invalid Domain)
echo "\nTesting Faculty Registration (Invalid Domain)...\n";
$invalidFacultyData = $facultyData;
$invalidFacultyData['email'] = 'bad_faculty@yahoo.com';
$invalidFacultyData['user_id'] = 'EMP-' . rand(100, 999);
$res = makeRequestWithCsrf('/signup.php', 'POST', $invalidFacultyData);
printResult("Faculty Registration (Invalid Domain Check)", ($res['body']['success'] === false), "Should fail. Response: " . json_encode($res['body']));

// 5. Test Student Login
echo "\nTesting Student Login...\n";
$loginData = ['email' => $testEmail, 'password' => $testPassword];
$res = makeRequestWithCsrf('/login.php', 'POST', $loginData);
$studentToken = $res['body']['token'] ?? null;
printResult("Student Login", isset($studentToken), $res['body']['message'] ?? '');

// 6. Test Faculty Login
echo "\nTesting Faculty Login...\n";
$loginData = ['email' => $testFacultyEmail, 'password' => $testPassword];
$res = makeRequestWithCsrf('/login.php', 'POST', $loginData);
$facultyToken = $res['body']['token'] ?? null;
printResult("Faculty Login", isset($facultyToken), $res['body']['message'] ?? '');

// 7. Verify Dashboard Access (API protection check)
echo "\nVerifying API Access Control...\n";

// Student accessing Admin API (should fail)
$res = makeRequestWithCsrf('/users.php', 'GET', null, $studentToken);
printResult("Student accessing Admin API (Should be 401/403)", ($res['code'] == 401 || $res['code'] == 403), "Got code: " . $res['code']);

// Admin accessing Admin API (should pass)
$res = makeRequestWithCsrf('/users.php', 'GET', null, $adminToken);
printResult("Admin accessing Admin API", ($res['code'] == 200), "Got code: " . $res['code']);

// 8. Verify Monitoring System APIs
echo "\nVerifying Monitoring System APIs...\n";

// Check if class_session API exists and handles auth
$res = makeRequestWithCsrf('/class_session.php', 'POST', ['action' => 'start'], null, false); // No token, No cookies
printResult("Class Session API Auth Check", ($res['code'] == 401 || $res['code'] == 403), "Got code: " . $res['code']);

// Check if block_site API exists and handles auth
$res = makeRequestWithCsrf('/block_site.php', 'POST', ['action' => 'block'], null, false); // No token, No cookies
printResult("Block Site API Auth Check", ($res['code'] == 401 || $res['code'] == 403), "Got code: " . $res['code']);


// Check if heartbeat API is accessible (public with API Key usually, but here checking response)
$res = makeRequestWithCsrf('/monitor_heartbeat.php', 'POST', ['computer_name' => 'TEST-PC', 'ip_address' => '127.0.0.1']);
// It might fail with DB error if tables missing, or succeed. 
// If tables missing, it returns success: false.
printResult("Heartbeat API Accessibility", ($res['code'] == 200), "Got code: " . $res['code']);

echo "\n=====================================\n";
echo "Test Complete.\n";
if (file_exists($cookieJar)) unlink($cookieJar);
?>
