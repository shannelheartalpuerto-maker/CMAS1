<?php
session_start();
$_SESSION['user_id'] = 'admin';
$_SESSION['role'] = 'admin';

// Capture output
ob_start();
require_once __DIR__ . '/api/monitor_data.php';
$output = ob_get_clean();

echo "API Output:\n";
echo $output . "\n";

$json = json_decode($output, true);
if ($json && isset($json['success']) && $json['success'] === true) {
    echo "TEST PASSED: API returns success.\n";
    echo "Labs found: " . count($json['labs']) . "\n";
} else {
    echo "TEST FAILED: Invalid response.\n";
}
?>
