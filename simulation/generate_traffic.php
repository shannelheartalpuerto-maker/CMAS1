<?php
// Simulation Script to generate traffic for 5 computers
require_once __DIR__ . '/../api/env_loader.php';
loadEnv(__DIR__ . '/../.env');

// Direct DB connection to update monitoring_sessions
// This simulates the behavior of 5 agents calling monitor_heartbeat.php (but faster/direct for demo)

$host = getenv('DB_HOST');
$db_name = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASS');
$port = getenv('DB_PORT');

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $computers = [
        ['name' => 'LAB-PC-01', 'ip' => '192.168.1.101', 'user' => 'student1', 'window' => 'Visual Studio Code', 'url' => ''],
        ['name' => 'LAB-PC-02', 'ip' => '192.168.1.102', 'user' => 'student2', 'window' => 'Google Chrome', 'url' => 'https://stackoverflow.com/questions/123'],
        ['name' => 'LAB-PC-03', 'ip' => '192.168.1.103', 'user' => 'student3', 'window' => 'Word', 'url' => ''],
        ['name' => 'LAB-PC-04', 'ip' => '192.168.1.104', 'user' => null, 'window' => 'Login Screen', 'url' => ''],
        ['name' => 'LAB-PC-05', 'ip' => '192.168.1.105', 'user' => 'student4', 'window' => 'Google Chrome', 'url' => 'https://facebook.com'], // Should trigger alert if blocked
    ];

    // Ensure users exist
    // We assume student1-4 exist from seed data.

    echo "Simulating traffic...\n";

    foreach ($computers as $pc) {
        // Upsert session
        // Get user ID
        $userId = null;
        if ($pc['user']) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
            $stmt->execute([$pc['user']]);
            $userId = $stmt->fetchColumn();
            if (!$userId) $userId = null;
        }

        // Check if exists
        $stmt = $conn->prepare("SELECT id FROM monitoring_sessions WHERE computer_name = ?");
        $stmt->execute([$pc['name']]);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            $sql = "UPDATE monitoring_sessions SET 
                    ip_address = :ip, 
                    current_user_id = :uid, 
                    active_window = :win, 
                    current_url = :url, 
                    status = 'active', 
                    last_heartbeat = NOW() 
                    WHERE id = :id";
            $params = [
                ':ip' => $pc['ip'],
                ':uid' => $userId,
                ':win' => $pc['window'],
                ':url' => $pc['url'],
                ':id' => $exists['id']
            ];
            $conn->prepare($sql)->execute($params);
            echo "Updated " . $pc['name'] . "\n";
        } else {
            $sql = "INSERT INTO monitoring_sessions (computer_name, ip_address, current_user_id, active_window, current_url, status, lab_id) 
                    VALUES (:name, :ip, :uid, :win, :url, 'active', 1)"; // Default to Lab 1
            $params = [
                ':name' => $pc['name'],
                ':ip' => $pc['ip'],
                ':uid' => $userId,
                ':win' => $pc['window'],
                ':url' => $pc['url']
            ];
            $conn->prepare($sql)->execute($params);
            echo "Inserted " . $pc['name'] . "\n";
        }
    }

    echo "Simulation complete. Refresh dashboard.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
