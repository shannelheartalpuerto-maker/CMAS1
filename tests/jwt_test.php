<?php
require_once __DIR__ . '/../api/jwt_helper.php';
require_once __DIR__ . '/../api/db_connect.php';

// Function to make a request
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();
    // Using PHP built-in server port 8000
    curl_setopt($ch, CURLOPT_URL, "http://localhost:8000/api" . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }
    
    // We do NOT send cookies here to test purely JWT
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    // For local testing without valid SSL
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['code' => $httpCode, 'body' => json_decode($response, true)];
}

// 1. Login to get Token
echo "1. Testing Login to get JWT...\n";
// First, we need a valid user. Assuming admin exists from seed.
// We need the CSRF token first? Login API requires CSRF token in header.
// But wait, my makeRequest doesn't handle CSRF token fetching.
// And api/login.php CHECKS for CSRF token.
// So I need to fetch CSRF token first.
// But CSRF token is session based.
// If I use a script, I need to maintain a cookie jar for the session to keep the CSRF token valid during login.
// AFTER login, I will get the JWT.
// THEN I can drop the cookie and use only JWT.

$cookieFile = tempnam(sys_get_temp_dir(), 'cookie');

function makeRequestWithCookie($url, $method = 'GET', $data = null, $headers = []) {
    global $cookieFile;
    $ch = curl_init();
    // Using PHP built-in server port 8000
    curl_setopt($ch, CURLOPT_URL, "http://localhost:8000/api" . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    
    $defaultHeaders = ['Content-Type: application/json'];
    $allHeaders = array_merge($defaultHeaders, $headers);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $allHeaders);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// Get CSRF
$csrfData = makeRequestWithCookie('/csrf.php');
$csrfToken = $csrfData['csrf_token'] ?? '';
echo "CSRF Token: $csrfToken\n";

if (!$csrfToken) {
    echo "Failed to get CSRF token. Aborting.\n";
    exit(1);
}

// Login
$loginData = [
    'email' => 'admin@clmas.com',
    'password' => 'admin'
];

$loginResponse = makeRequestWithCookie('/login.php', 'POST', $loginData, ["X-CSRF-Token: $csrfToken"]);

if (empty($loginResponse['success']) || !$loginResponse['success']) {
    echo "Login failed.\n";
    print_r($loginResponse);
    exit(1);
}

$jwt = $loginResponse['token'];
echo "JWT Obtained: $jwt\n\n";

// 2. Access Protected API using ONLY JWT (No Cookies)
echo "2. Testing Protected API (users.php) with JWT (No Cookies)...\n";
// We use the first function `makeRequest` which does NOT use the cookie file.
// So session is not sent. Only Bearer token.

$response = makeRequest('/users.php', 'GET', null, $jwt);

if ($response['code'] === 200) {
    echo "SUCCESS: Accessed protected API with JWT.\n";
    // Check data count
    $count = count($response['body']['data'] ?? []);
    echo "Users found: $count\n";
} else {
    echo "FAILED: Could not access API with JWT.\n";
    print_r($response);
}

// 3. Access Protected API without Token
echo "\n3. Testing Protected API without Token...\n";
$failResponse = makeRequest('/users.php', 'GET', null, null);

// Expecting 401 Unauthorized (since we send JSON headers) or 302 Redirect
if ($failResponse['code'] === 401 || $failResponse['code'] === 302 || strpos(($failResponse['body'][0] ?? ''), 'html') !== false) {
    echo "SUCCESS: Access denied as expected (Code: " . $failResponse['code'] . ").\n";
} else {
    echo "FAILED: Unexpected response.\n";
    print_r($failResponse);
}

// Clean up
unlink($cookieFile);
?>
