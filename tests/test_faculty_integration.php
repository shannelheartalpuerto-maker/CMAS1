<?php
require_once __DIR__ . '/../api/db_connect.php';

// Helper to make requests
function makeRequest($url, $method = 'GET', $data = [], $token = null) {
    $curl = curl_init();
    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }

    curl_setopt($curl, CURLOPT_URL, "http://localhost:8000" . $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
    if (!empty($data)) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
    }
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    
    // Cookie handling for session fallback
    $cookieFile = __DIR__ . '/cookie_test.txt';
    curl_setopt($curl, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($curl, CURLOPT_COOKIEFILE, $cookieFile);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    
    return ['code' => $httpCode, 'body' => json_decode($response, true)];
}

echo "1. Login as Faculty...\n";
$loginData = ['email' => 'faculty@clmas.com', 'password' => '123'];
// Need CSRF? login.php might require it.
// Let's check login.php logic. It usually requires CSRF.
// For integration testing against a running server, it's hard to get CSRF without parsing HTML.
// However, the previous test used `makeRequestWithCsrf` but it was a local PHP include test, not HTTP.

// Let's try to hit the API. If login requires CSRF, we might need to fetch the login page first to get the token.
// Or we can cheat by using `api/login.php` if it doesn't enforce CSRF strictly for JSON?
// `api/login.php` usually does.

// Alternative: Use `api/test_hello.php` style or just use the DB directly to generate a JWT token for the test.
require_once __DIR__ . '/../api/jwt_helper.php';
$payload = [
    'iss' => 'clmas',
    'sub' => '2014',
    'role' => 'faculty',
    'name' => 'Prof. Faculty Test',
    'email' => 'faculty@clmas.com',
    'iat' => time(),
    'exp' => time() + 3600
];
$jwt = JwtHelper::encode($payload);
echo "Generated JWT: $jwt\n";

echo "2. Fetch Faculty Stats...\n";
$res = makeRequest('/api/faculty_stats.php', 'GET', [], $jwt);

if ($res['code'] === 200 && $res['body']['status'] === 'success') {
    echo "Success!\n";
    print_r($res['body']['data']);
    
    $data = $res['body']['data'];
    if ($data['total_classes'] == 2) echo "PASS: Total Classes is 2\n";
    else echo "FAIL: Total Classes is {$data['total_classes']}\n";
    
    if ($data['total_students'] == 3) echo "PASS: Total Students is 3\n";
    else echo "FAIL: Total Students is {$data['total_students']}\n";
    
} else {
    echo "Failed. Code: " . $res['code'] . "\n";
    print_r($res['body']);
}

// Cleanup
if (file_exists(__DIR__ . '/cookie_test.txt')) unlink(__DIR__ . '/cookie_test.txt');
?>
