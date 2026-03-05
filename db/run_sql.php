<?php
require_once __DIR__ . '/../api/env_loader.php';
loadEnv(__DIR__ . '/../.env');

$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server.\n";

    $file = $argv[1] ?? null;
    if (!$file) {
        die("Usage: php run_sql.php <file.sql>\n");
    }

    if (!file_exists($file)) {
        die("File not found: $file\n");
    }

    $sql = file_get_contents($file);
    $statements = array_filter(array_map('trim', explode(';', $sql)), 'strlen');

    foreach ($statements as $stmt) {
        try {
            $pdo->exec($stmt);
        } catch (PDOException $e) {
            echo "Error executing: " . substr($stmt, 0, 50) . "...\n";
            echo "Message: " . $e->getMessage() . "\n";
        }
    }

    echo "Done.\n";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
