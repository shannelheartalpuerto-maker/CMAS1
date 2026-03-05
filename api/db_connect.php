<?php
date_default_timezone_set('Asia/Manila');
require_once __DIR__ . '/env_loader.php';
loadEnv(__DIR__ . '/../.env');
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $port;
    public $conn;

    public function __construct() {
        $this->host = getenv('DB_HOST');
        $this->db_name = getenv('DB_NAME');
        $this->username = getenv('DB_USER');
        $this->password = getenv('DB_PASS');
        $this->port = getenv('DB_PORT');
    }

    public function connect() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec("SET time_zone = '+08:00'");
        } catch(PDOException $e) {
            // Log error
            error_log("Database Connection Error: " . $e->getMessage());
            // Return null or handle gracefully? 
            // Ideally we should throw, but legacy code might expect echo.
            // Let's being robust:
            if ((!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
                echo json_encode(['status' => 'error', 'message' => 'Database Connection Failed']);
                exit;
            }
            die("Database Connection Error. Please check your configuration.");
        }

        return $this->conn;
    }
}
?>
