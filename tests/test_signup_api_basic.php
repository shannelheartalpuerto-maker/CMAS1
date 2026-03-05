<?php
$baseUrl = 'http://localhost/CLMAS1';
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

echo "Signup API Basic Test\n";
$email = 'test_' . time() . '@gmail.com';
$payload = [
    'full_name' => 'Basic Tester',
    'email' => $email,
    'user_id' => '2025-' . rand(10000, 99999),
    'password' => 'Passw0rd!@#',
    'role' => 'student',
    'section' => 'BSIT-3A',
    'major_course' => 'Industrial Technology'
];
$res = request('POST', '/api/signup.php', $payload, []);
echo "HTTP: " . $res['code'] . "\n";
echo "Resp: " . $res['raw'] . "\n";
if (($res['body']['success'] ?? false) !== true) {
    die("Signup failed\n");
}
require_once __DIR__ . '/../api/db_connect.php';
$db = new Database();
$pdo = $db->connect();
$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$u) die("User not found in DB\n");
echo "User created with ID: " . $u['id'] . "\n";
$pdo->prepare("DELETE FROM users WHERE email=?")->execute([$email]);
if (file_exists($cookieFile)) unlink($cookieFile);
echo "OK\n";
