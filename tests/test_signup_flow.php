<?php
$baseUrl = 'http://localhost:8000';
$cookieFile = __DIR__ . '/cookie.txt';
if (file_exists($cookieFile)) unlink($cookieFile);

function request($method, $url, $data = [], $headers = []) {
    global $baseUrl, $cookieFile;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    
    $httpHeaders = [];
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $httpHeaders[] = 'Content-Type: application/json';
    }
    
    foreach ($headers as $key => $value) {
        $httpHeaders[] = "$key: $value";
    }
    
    if (!empty($httpHeaders)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $httpHeaders);
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['code' => $httpCode, 'body' => json_decode($response, true), 'raw' => $response];
}

echo "Starting Signup Flow Test...\n";

// 1. Get CAPTCHA
echo "1. Fetching CAPTCHA...\n";
$res = request('GET', '/api/captcha.php');
if (!$res['body'] || !isset($res['body']['question'])) {
    die("Failed to get CAPTCHA: " . $res['raw'] . "\n");
}
$question = $res['body']['question'];
$csrfToken = $res['body']['csrf_token'] ?? '';
echo "   Question: $question\n";
echo "   CSRF Token: $csrfToken\n";

// Solve CAPTCHA
if (preg_match('/(\d+)\s*([\+\-\*x])\s*(\d+)/', $question, $matches)) {
    $n1 = intval($matches[1]);
    $op = $matches[2];
    $n2 = intval($matches[3]);
    $answer = 0;
    if ($op == '+') $answer = $n1 + $n2;
    elseif ($op == '-') $answer = $n1 - $n2;
    elseif ($op == '*' || $op == 'x') $answer = $n1 * $n2;
    echo "   Solved: $answer\n";
} else {
    die("Failed to parse CAPTCHA question: $question\n");
}

// 2. Signup
echo "2. Submitting Signup...\n";
$testEmail = 'testuser_' . time() . '@example.com';
$signupData = [
    'full_name' => 'Test User',
    'email' => $testEmail,
    'user_id' => '2023-' . rand(10000, 99999), // Valid student ID format
    'password' => 'Password123!',
    'role' => 'student',
    'captcha' => $answer
];

$res = request('POST', '/api/signup.php', $signupData, ['X-CSRF-Token' => $csrfToken]);
echo "   HTTP Code: " . $res['code'] . "\n";
if ($res['body'] === null) {
    echo "   Raw Response: " . $res['raw'] . "\n";
} else {
    echo "   Response: " . json_encode($res['body']) . "\n";
}

if (($res['body']['success'] ?? false) !== true) {
    die("Signup failed.\n");
}

// 3. Verify Database State
require_once __DIR__ . '/../api/db_connect.php';
$db = new Database();
$pdo = $db->connect();
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$testEmail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found in DB.\n");
}
if ($user['is_verified'] != 0) {
    die("User should not be verified yet.\n");
}
echo "   User created in DB (unverified).\n";

// 4. Try Login (Should fail)
echo "3. Attempting Login (Unverified)...\n";
$loginData = ['email' => $testEmail, 'password' => 'Password123!'];
$res = request('POST', '/api/login.php', $loginData, ['X-CSRF-Token' => $csrfToken]);

if (($res['body']['success'] ?? false) === true) {
    die("Login should have failed.\n");
}
echo "   Login failed as expected: " . ($res['body']['message'] ?? 'No message') . "\n";

// 5. Verify Email
echo "4. Verifying Email...\n";
$token = $user['verification_token'];
$res = request('GET', "/api/verify_email.php?token=$token");
echo "   HTTP Code: " . $res['code'] . "\n";

// Verify DB directly as verify_email redirects
$stmt->execute([$testEmail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['is_verified'] != 1) {
    die("Verification failed (DB check).\n");
}
echo "   Verification successful (DB checked).\n";

// 6. Try Login (Should success)
echo "5. Attempting Login (Verified)...\n";
$res = request('POST', '/api/login.php', $loginData, ['X-CSRF-Token' => $csrfToken]);
if (($res['body']['success'] ?? false) !== true) {
    die("Login failed: " . ($res['body']['message'] ?? 'Unknown error') . "\n");
}
echo "   Login successful.\n";

// 7. Check First Login
echo "6. Checking First Login Status...\n";
$stmt->execute([$testEmail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if ($user['first_login'] != 1) {
    die("first_login should be 1.\n");
}
echo "   first_login is 1.\n";

// 8. Acknowledge Onboarding
echo "7. Acknowledging Onboarding...\n";
$res = request('POST', '/api/acknowledge_onboarding.php', []);
echo "   Response: " . json_encode($res['body']) . "\n";

if (($res['body']['success'] ?? false) !== true) {
    die("Onboarding acknowledgement failed.\n");
}

// 9. Verify First Login Updated
$stmt->execute([$testEmail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if ($user['first_login'] != 0) {
    die("first_login should be 0.\n");
}
echo "   first_login is 0.\n";

// Cleanup
echo "Cleaning up...\n";
$pdo->prepare("DELETE FROM users WHERE email = ?")->execute([$testEmail]);
if (file_exists($cookieFile)) unlink($cookieFile);

echo "Test Passed Successfully!\n";
?>