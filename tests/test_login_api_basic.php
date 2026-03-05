<?php
$baseUrl = 'http://localhost/CLMAS1';
function request($method, $url, $data = [], $headers = []) {
    global $baseUrl;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $httpHeaders[] = 'Content-Type: application/json';
    }
    foreach ($headers as $key => $value) {
        $httpHeaders[] = "$key: $value";
    }
    if (!empty($httpHeaders)) curl_setopt($ch, CURLOPT_HTTPHEADER, $httpHeaders);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => json_decode($resp, true), 'raw' => $resp];
}
echo "Login API Basic Test\n";
require_once __DIR__ . '/../api/db_connect.php';
$db = new Database();
$pdo = $db->connect();
$email = 'login_test_' . time() . '@gmail.com';
$id = '2025-' . rand(10000, 99999);
$hash = password_hash('Passw0rd!@#', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (id,email,name,role,password,is_verified,first_login) VALUES (?,?,?,?,?,1,1)");
$stmt->execute([$id, $email, 'Login Tester', 'student', $hash]);
$res = request('POST', '/api/login.php', ['email' => $email, 'password' => 'Passw0rd!@#']);
echo "HTTP: " . $res['code'] . "\n";
echo "Resp: " . $res['raw'] . "\n";
if (($res['body']['success'] ?? false) !== true) die("Login failed\n");
$pdo->prepare("DELETE FROM users WHERE email=?")->execute([$email]);
echo "OK\n";
