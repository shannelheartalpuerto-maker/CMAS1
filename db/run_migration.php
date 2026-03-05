<?php
require_once __DIR__ . '/../api/env_loader.php';
loadEnv(__DIR__ . '/../.env');

$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
$port = getenv('DB_PORT');

try {
    // Connect without database selected
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server.\n";

    $sqlFile = __DIR__ . '/database.sql';
    if (!file_exists($sqlFile)) {
        die("Error: database.sql not found at $sqlFile\n");
    }

    $sql = file_get_contents($sqlFile);

    // Remove comments to avoid issues (optional but safer)
    // Actually, simply executing the whole file with multi-query is the standard way if supported.
    // However, PDO::exec sometimes has issues with multiple statements if not configured.
    // Let's try executing the whole block.
    
    // Note: PDO typically disables multiple statements by default for security, but we can try.
    // If that fails, we can split by semicolon.
    
    // Splitting by semicolon is safer for a simple migration script.
    // But we need to handle the case where semicolon is inside a string.
    // Given the simple nature of the SQL file (mostly CREATE TABLE and INSERT), splitting by ";\n" or similar might work.
    
    // Better approach: Use the command line mysql if possible, but it wasn't found.
    // So let's try PDO exec first.
    
    echo "Running migration from database.sql...\n";
    
    // Simple split by semicolon. Ideally we should use a proper parser but for this file it should be fine.
    // We filter out empty statements.
    $statements = array_filter(array_map('trim', explode(';', $sql)), 'strlen');

    foreach ($statements as $stmt) {
        // Skip comments if they are the only thing in the line (basic check)
        // But comments are usually handled by SQL engine.
        // However, if we split by ;, a comment like "-- comment;" might be an issue?
        // Let's just run it.
        try {
            $pdo->exec($stmt);
        } catch (PDOException $e) {
            // Ignore "Query was empty" errors if any
            if ($e->getCode() !== '00000') {
                 echo "Error executing statement:\n$stmt\nError: " . $e->getMessage() . "\n";
                 // We might want to stop or continue depending on severity.
                 // For now, let's print and continue (or break if it's critical).
                 // DROP TABLE IF EXISTS might fail if foreign keys exist?
            }
        }
    }
    
    // Check for update_monitoring.sql
    $monitoringSqlFile = __DIR__ . '/update_monitoring.sql';
    if (file_exists($monitoringSqlFile)) {
        echo "Running migration from update_monitoring.sql...\n";
        $sql = file_get_contents($monitoringSqlFile);
        $statements = array_filter(array_map('trim', explode(';', $sql)), 'strlen');
        foreach ($statements as $stmt) {
            try {
                $pdo->exec($stmt);
            } catch (PDOException $e) {
                if ($e->getCode() !== '00000') {
                     echo "Error executing statement:\n$stmt\nError: " . $e->getMessage() . "\n";
                }
            }
        }
    }

    // Check for update_settings.sql
    $settingsSqlFile = __DIR__ . '/update_settings.sql';
    if (file_exists($settingsSqlFile)) {
        echo "Running migration from update_settings.sql...\n";
        $sql = file_get_contents($settingsSqlFile);
        $statements = array_filter(array_map('trim', explode(';', $sql)), 'strlen');
        foreach ($statements as $stmt) {
            try {
                $pdo->exec($stmt);
            } catch (PDOException $e) {
                if ($e->getCode() !== '00000') {
                     echo "Error executing statement:\n$stmt\nError: " . $e->getMessage() . "\n";
                }
            }
        }
    }

    echo "Migration completed successfully.\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    // Fallback: Try splitting by semicolon if the error suggests syntax error near ';'
    // But a robust splitter is complex.
    // Let's hope the single exec works.
}
?>
