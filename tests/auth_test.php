<?php
require_once __DIR__ . '/../api/db_connect.php';

function runTest($name, $callback) {
    echo "Running Test: $name... ";
    try {
        $callback();
        echo "PASSED\n";
    } catch (Exception $e) {
        echo "FAILED: " . $e->getMessage() . "\n";
    }
}

function makeRequest($url, $method = 'POST', $data = [], $headers = []) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    if (!empty($data)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $defaultHeaders = ['Content-Type: application/json'];
    $allHeaders = array_merge($defaultHeaders, $headers);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $allHeaders);
    
    // Cookie jar for session testing
    $cookieFile = sys_get_temp_dir() . '/cookie.txt';
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $json = json_decode($response, true);
    if ($json === null && !empty($response)) {
        echo "RAW RESPONSE: " . $response . "\n";
    }
    
    return ['code' => $httpCode, 'body' => $json];
}

$baseUrl = 'http://localhost:8000/api';

// Cleanup
try {
    $db = new Database();
    $conn = $db->connect();
    $conn->exec("DELETE FROM users WHERE email LIKE '%@test.com' OR email LIKE '%@clmas.edu'");
} catch (Exception $e) {
    echo "Warning: DB Cleanup failed - " . $e->getMessage() . "\n";
}

// 0. Get CSRF Token
$csrfToken = '';
runTest('Get CSRF Token', function() use ($baseUrl, &$csrfToken) {
    $res = makeRequest("$baseUrl/csrf.php", 'GET');
    if (empty($res['body']['csrf_token'])) throw new Exception("Failed to get CSRF token");
    $csrfToken = $res['body']['csrf_token'];
});

// 1. Signup Student
runTest('Signup Student', function() use ($baseUrl) {
    $data = [
        'full_name' => 'Test Student',
        'user_id' => '2025-99999',
        'email' => 'student@test.com',
        'password' => 'Password123!',
        'role' => 'student'
    ];
    $headers = ["X-CSRF-Token: $GLOBALS[csrfToken]"];
    $res = makeRequest("$baseUrl/signup.php", 'POST', $data, $headers);
    if (!$res['body']['success']) throw new Exception("Signup failed: " . ($res['body']['message'] ?? 'Unknown'));
});

// 2. Signup Faculty (Valid)
runTest('Signup Faculty (Valid)', function() use ($baseUrl) {
    $data = [
        'full_name' => 'Test Faculty',
        'user_id' => 'FAC-999',
        'email' => 'faculty@clmas.edu',
        'password' => 'Password123!',
        'role' => 'faculty'
    ];
    $headers = ["X-CSRF-Token: $GLOBALS[csrfToken]"];
    $res = makeRequest("$baseUrl/signup.php", 'POST', $data, $headers);
    if (!$res['body']['success']) throw new Exception("Signup failed: " . ($res['body']['message'] ?? 'Unknown'));
});

// 3. Signup Faculty (Invalid Email)
runTest('Signup Faculty (Invalid Email)', function() use ($baseUrl) {
    $data = [
        'full_name' => 'Test Faculty Invalid',
        'user_id' => 'FAC-888',
        'email' => 'faculty@gmail.com',
        'password' => 'Password123!',
        'role' => 'faculty'
    ];
    $headers = ["X-CSRF-Token: $GLOBALS[csrfToken]"];
    $res = makeRequest("$baseUrl/signup.php", 'POST', $data, $headers);
    if ($res['body']['success']) throw new Exception("Should have failed with invalid email");
});

// 4. Signup Admin (Restricted)
runTest('Signup Admin (Restricted)', function() use ($baseUrl) {
    $data = [
        'full_name' => 'Test Admin',
        'user_id' => 'ADM-999',
        'email' => 'admin@test.com',
        'password' => 'Password123!',
        'role' => 'admin'
    ];
    $headers = ["X-CSRF-Token: $GLOBALS[csrfToken]"];
    $res = makeRequest("$baseUrl/signup.php", 'POST', $data, $headers);
    if ($res['body']['success']) throw new Exception("Should have failed (admin restricted)");
});

// 5. Login Student (With CSRF)
runTest('Login Student', function() use ($baseUrl, $csrfToken) {
    $data = [
        'email' => 'student@test.com',
        'password' => 'Password123!'
    ];
    $headers = ["X-CSRF-Token: $csrfToken"];
    $res = makeRequest("$baseUrl/login.php", 'POST', $data, $headers);
    if (!$res['body']['success']) throw new Exception("Login failed: " . ($res['body']['message'] ?? 'Unknown'));
    if ($res['body']['user']['role'] !== 'student') throw new Exception("Wrong role returned");
});

// 6. Login Faculty (With CSRF)
runTest('Login Faculty', function() use ($baseUrl, $csrfToken) {
    $data = [
        'email' => 'faculty@clmas.edu',
        'password' => 'Password123!'
    ];
    $headers = ["X-CSRF-Token: $csrfToken"];
    $res = makeRequest("$baseUrl/login.php", 'POST', $data, $headers);
    if (!$res['body']['success']) throw new Exception("Login failed: " . ($res['body']['message'] ?? 'Unknown'));
    if ($res['body']['user']['role'] !== 'faculty') {
        echo "User Dump: " . print_r($res['body']['user'], true) . "\n";
        throw new Exception("Wrong role returned: " . $res['body']['user']['role']);
    }
});

// 7. Password Recovery Flow
runTest('Password Recovery Flow', function() use ($baseUrl, $csrfToken) {
    // A. Request Reset
    $data = ['email' => 'student@test.com'];
    $headers = ["X-CSRF-Token: $csrfToken"];
    $res = makeRequest("$baseUrl/forgot_password.php", 'POST', $data, $headers);
    
    if (!$res['body']['success']) throw new Exception("Forgot Password request failed");
    if (empty($res['body']['debug_link'])) throw new Exception("Debug link missing (in dev mode)");
    
    // Extract token from link
    $parts = parse_url($res['body']['debug_link']);
    parse_str($parts['query'], $query);
    $resetToken = $query['token'];
    
    if (empty($resetToken)) throw new Exception("Token not found in debug link");

    // B. Reset Password
    $newData = [
        'token' => $resetToken,
        'password' => 'NewPassword123!',
        'confirmPassword' => 'NewPassword123!' // Although API only checks 'password', UI sends both
    ];
    $res = makeRequest("$baseUrl/reset_password.php", 'POST', $newData, $headers);
    if (!$res['body']['success']) throw new Exception("Reset Password failed: " . ($res['body']['message'] ?? 'Unknown'));

    // C. Login with New Password
    $loginData = [
        'email' => 'student@test.com',
        'password' => 'NewPassword123!'
    ];
    $res = makeRequest("$baseUrl/login.php", 'POST', $loginData, $headers);
    if (!$res['body']['success']) throw new Exception("Login with new password failed");
});
?>