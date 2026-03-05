<?php
$baseUrl = 'http://localhost/CLMAS1';
function get($url) {
    global $baseUrl;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_NOBODY, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'raw' => $resp];
}
echo "Guard Redirect Student Test\n";
$res = get('/student/dashboard.php');
echo "HTTP: " . $res['code'] . "\n";
if ($res['code'] != 302 && $res['code'] != 303) {
    echo $res['raw'] . "\n";
    die("Expected 302/303 redirect\n");
}
if (!preg_match('/Location:\\s*\\/CLMAS1\\/index\\.php/i', $res['raw'])) {
    echo $res['raw'] . "\n";
    die("Location header missing or incorrect\n");
}
echo "OK\n";
