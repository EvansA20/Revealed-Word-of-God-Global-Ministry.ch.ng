<?php
// config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "revealed_word_ministry";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// config/config.php
define('SITE_NAME', 'Revealed Word of God Global Ministry');
define('SITE_URL', 'http://localhost/revealed-word-ministry');
define('ADMIN_EMAIL', 'revealedwordng@gmail.com');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Start session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);