<?php
echo "Running Quick Actions Validation...\n";

$files = [
    'admin/users.php',
    'admin/reports.php',
    'admin/settings.php',
    'admin/dashboard.php'
];

$errors = 0;

foreach ($files as $file) {
    $path = __DIR__ . '/../' . $file;
    if (file_exists($path)) {
        echo "[PASS] File exists: $file\n";
        
        // Syntax Check
        $output = [];
        $return_var = 0;
        $phpPath = '"C:\xampp\php\php.exe"';
        exec("$phpPath -l \"$path\"", $output, $return_var);
        if ($return_var === 0) {
             echo "       Syntax OK\n";
        } else {
             echo "       [FAIL] Syntax Error in $file\n";
             $errors++;
        }

    } else {
        echo "[FAIL] File missing: $file\n";
        $errors++;
    }
}

// Check Dashboard Links
$dashboardPath = __DIR__ . '/../admin/dashboard.php';
$content = file_get_contents($dashboardPath);

$links = [
    'href="users.php"',
    'href="reports.php"',
    'href="settings.php"'
];

foreach ($links as $link) {
    if (strpos($content, $link) !== false) {
        echo "[PASS] Dashboard contains link: " . htmlspecialchars($link) . "\n";
    } else {
        echo "[FAIL] Dashboard missing link: " . htmlspecialchars($link) . "\n";
        $errors++;
    }
}

if ($errors === 0) {
    echo "\nAll Quick Actions checks passed!\n";
    exit(0);
} else {
    echo "\n$errors errors found.\n";
    exit(1);
}
?>
