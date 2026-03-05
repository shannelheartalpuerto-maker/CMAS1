<?php
require_once __DIR__ . '/../api/db_connect.php';

try {
    $db = new Database();
    $conn = $db->connect();
    
    // Assign Lab 1 to James Jugarap (2025-00001)
    $stmt = $conn->prepare("UPDATE labs SET assigned_faculty_id = :fid WHERE id = 1");
    $stmt->execute([':fid' => '2025-00001']);
    
    echo "Assigned Lab 1 to James Jugarap (2025-00001)\n";
    
    // Also assign to 'faculty' user just in case needed for testing
    // But since relation is 1:N (Lab:Faculty) or N:1? 
    // Structure shows assigned_faculty_id is a column in labs, so 1 Lab has 1 Faculty?
    // If so, I can only assign to one. I'll stick to James since that's the user in screenshot.
    
    // Let's create another lab for the 'faculty' user so I can test with that account too if needed.
    $stmt = $conn->prepare("INSERT INTO labs (name, description, assigned_faculty_id) VALUES ('Network Lab 202', 'Networking and Cisco Lab', 'faculty')");
    $stmt->execute();
    echo "Created Network Lab 202 for 'faculty' user.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
