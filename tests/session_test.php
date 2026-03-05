<?php
$url = "http://localhost:8000/admin/dashboard.php";

echo "Testing Dashboard Session Protection...\n";

// Use stream context to prevent following redirects
$options = [
    'http' => [
        'method' => 'GET',
        'follow_location' => 0,
        'ignore_errors' => true
    ]
];
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);
$headers = $http_response_header;

// Check for 302 Found or Location header
$isRedirect = false;
$location = '';

foreach ($headers as $header) {
    if (strpos($header, 'Location:') !== false) {
        $isRedirect = true;
        $location = trim(substr($header, 9));
        break;
    }
}

if ($isRedirect && strpos($location, 'index.php') !== false) {
    echo "[SUCCESS] Redirected to login page ($location).\n";
} else {
    echo "[FAILED] No redirect detected.\n";
    print_r($headers);
    exit(1);
}
?>
