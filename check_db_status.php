<?php
$conn = new mysqli('localhost', 'root', '', 'clmas1');
if ($conn->connect_error) {
    if ($conn->connect_error == "Unknown database 'clmas1'") {
        echo "Database 'clmas1' does not exist.\n";
        exit(2);
    }
    die("Connection failed: " . $conn->connect_error . "\n");
}
echo "Connected successfully to clmas1\n";

// Check if tables exist
$result = $conn->query("SHOW TABLES");
if ($result->num_rows > 0) {
    echo "Tables found: " . $result->num_rows . "\n";
} else {
    echo "No tables found in database.\n";
    exit(3);
}
?>