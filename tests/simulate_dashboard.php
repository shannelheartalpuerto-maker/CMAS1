<?php
// Simulate Admin Dashboard Request
$_SESSION['user_id'] = 'admin';
$_SESSION['role'] = 'admin';
$_SESSION['name'] = 'System Admin';
$_SESSION['email'] = 'admin@clmas.com';

// Define globals that might be expected
$_SERVER['REQUEST_URI'] = '/admin/dashboard.php';

// Capture output
ob_start();
try {
    require_once __DIR__ . '/../admin/dashboard.php';
} catch (Throwable $e) {
    echo "FATAL ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString();
}
$output = ob_get_clean();

echo "Output Length: " . strlen($output) . "\n";
if (strlen($output) < 500) {
    echo "Output Content:\n" . $output . "\n";
} else {
    echo "Output Content (First 500 chars):\n" . substr($output, 0, 500) . "\n";
}
?>
