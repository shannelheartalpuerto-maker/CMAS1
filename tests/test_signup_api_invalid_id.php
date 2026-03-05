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
echo "Signup API Invalid ID Test\n";
$email = 'badid_' . time() . '@gmail.com';
$payload = [
    'full_name' => 'Bad Id',
    'email' => $email,
    'user_id' => '2025-0000', 
    'password' => 'Passw0rd!@#',
    'role' => 'student'
];
$res = request('POST', '/api/signup.php', $payload, []);
echo "HTTP: " . $res['code'] . "\n";
echo "Resp: " . $res['raw'] . "\n";
if ($res['code'] != 400 || ($res['body']['success'] ?? true) !== false) die("Expected invalid ID failure\n");
echo "OK\n";
