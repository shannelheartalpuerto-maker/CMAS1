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
require_once __DIR__ . '/../api/db_connect.php';
$db = new Database();
$pdo = $db->connect();
echo "Signup API Duplicate Test\n";
$email = 'dup_' . time() . '@gmail.com';
$payload = [
    'full_name' => 'Duplicate Tester',
    'email' => $email,
    'user_id' => '2025-' . rand(10000, 99999),
    'password' => 'Passw0rd!@#',
    'role' => 'student',
    'section' => 'BSIT-3A',
    'major_course' => 'Industrial Technology'
];
$res1 = request('POST', '/api/signup.php', $payload, []);
echo "First HTTP: " . $res1['code'] . "\n";
if (($res1['body']['success'] ?? false) !== true) die("First signup failed\n");
$res2 = request('POST', '/api/signup.php', $payload, []);
echo "Second HTTP: " . $res2['code'] . "\n";
echo "Second Resp: " . $res2['raw'] . "\n";
if ($res2['code'] != 409 || ($res2['body']['success'] ?? true) !== false) die("Expected duplicate failure\n");
$pdo->prepare("DELETE FROM users WHERE email=?")->execute([$email]);
if (file_exists($cookieFile)) unlink($cookieFile);
echo "OK\n";
