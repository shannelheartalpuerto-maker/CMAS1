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
echo "Login API Invalid Test\n";
$res = request('POST', '/api/login.php', ['email' => 'nouser@example.com', 'password' => 'wrong']);
echo "HTTP: " . $res['code'] . "\n";
echo "Resp: " . $res['raw'] . "\n";
if ($res['code'] != 401 || ($res['body']['success'] ?? true) !== false) die("Expected 401 invalid credentials\n");
echo "OK\n";
