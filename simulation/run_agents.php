<?php
// Simulator for Client Agents
// Run this from command line: php simulation/run_agents.php

$apiUrl = "http://localhost:8000/api/monitor_heartbeat.php";

$computers = [
    ['name' => 'LAB-PC-01', 'ip' => '192.168.1.101', 'user' => 'student1', 'window' => 'Google Chrome', 'url' => 'https://khanacademy.org/math'],
    ['name' => 'LAB-PC-02', 'ip' => '192.168.1.102', 'user' => 'student2', 'window' => 'Visual Studio Code', 'url' => ''],
    ['name' => 'LAB-PC-03', 'ip' => '192.168.1.103', 'user' => 'student3', 'window' => 'Google Chrome', 'url' => 'https://facebook.com'], // Blocked
    ['name' => 'LAB-PC-04', 'ip' => '192.168.1.104', 'user' => 'student4', 'window' => 'Microsoft Word', 'url' => ''],
    ['name' => 'LAB-PC-05', 'ip' => '192.168.1.105', 'user' => null, 'window' => 'Lock Screen', 'url' => '']
];

echo "Starting Client Agent Simulator...\n";
echo "Target API: $apiUrl\n";
echo "Press Ctrl+C to stop.\n\n";

while (true) {
    foreach ($computers as $pc) {
        // Randomize activity slightly
        if (rand(0, 10) > 8) {
             // Change activity occasionally
             if ($pc['window'] == 'Google Chrome') {
                 $pc['url'] = 'https://wikipedia.org/wiki/Computer_science';
             }
        }

        $payload = [
            'computer_name' => $pc['name'],
            'ip_address' => $pc['ip'],
            'user_id' => $pc['user'],
            'active_window' => $pc['window'],
            'current_url' => $pc['url']
        ];

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $status = "OK";
        if ($httpCode != 200) {
            $status = "ERROR $httpCode";
        } else {
            $json = json_decode($response, true);
            if (($json['command'] ?? '') === 'close_browser') {
                $status = "BLOCKED (Browser Closed)";
                // Reset url in simulation to simulate blocking
                $pc['url'] = ''; 
                $pc['window'] = 'Desktop';
            }
        }

        echo "[{$pc['name']}] Sending heartbeat... $status\n";
    }

    echo "Waiting 5 seconds...\n";
    sleep(5);
}
?>
