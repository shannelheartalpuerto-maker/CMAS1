<?php
// Test Script for Admin Signup

function makeRequest($method, $url, $data = null, $cookieFile = 'cookie_signup_test.txt', $headers = []) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    
    $httpHeaders = ['Content-Type: application/json'];
    if (!empty($headers)) {
        $httpHeaders = array_merge($httpHeaders, $headers);
    }
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpHeaders);
    
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

$baseUrl = 'http://localhost:8000/api';
$cookieFile = __DIR__ . '/cookie_signup_test.txt';

// 0. Get CSRF Token
echo "0. Fetching CSRF Token...\n";
$csrfRes = makeRequest('GET', "$baseUrl/csrf.php", null, $cookieFile);
$csrfToken = $csrfRes['csrf_token'] ?? '';
echo "Token: $csrfToken\n";

// 1. Signup as Admin
echo "\n1. Signing up as Admin...\n";
$signupData = [
    'role' => 'admin',
    'full_name' => 'New Public Admin',
    'user_id' => 'public_admin',
    'email' => 'public_admin@test.com',
    'password' => 'SecurePass123!',
    'contact_number' => '09123456789',
    'department' => 'IT Department',
    'confirm_password' => 'SecurePass123!' // Not sent to API but simulating form
];

$res = makeRequest('POST', "$baseUrl/signup.php", $signupData, $cookieFile, ['X-CSRF-Token: ' . $csrfToken]);
print_r($res);

if (($res['success'] ?? false) === true) {
    echo "Signup Successful!\n";
} else {
    echo "Signup Failed!\n";
    exit(1);
}

// 2. Verify Database
echo "\n2. Verifying Database...\n";
require_once __DIR__ . '/../api/db_connect.php';
$db = new Database();
$conn = $db->connect();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = 'public_admin'");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
        echo "User found in DB:\n";
        echo "Name: " . $user['name'] . "\n";
        echo "Role: " . $user['role'] . "\n";
        
        if ($user['role'] === 'admin') {
            echo "Data verified successfully.\n";
        } else {
            echo "Role mismatch!\n";
        }
    } else {
    echo "User NOT found in DB!\n";
}

// 3. Cleanup
echo "\n3. Cleanup...\n";
$conn->prepare("DELETE FROM users WHERE id = 'public_admin'")->execute();
if (file_exists($cookieFile)) unlink($cookieFile);
echo "Cleanup done.\n";
?>