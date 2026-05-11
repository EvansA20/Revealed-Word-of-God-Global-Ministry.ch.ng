<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->host = getenv('DB_HOST') ?: 'db';
        $this->db_name = getenv('DB_NAME') ?: 'revealed_word_ministry';
        $this->username = getenv('DB_USER') ?: 'rwggm_user';
        $this->password = getenv('DB_PASS') ?: 'secure_password_123';
    }

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            die("Database connection failed. Please try again later.");
        }

        return $this->conn;
    }
}

define('SITE_NAME', getenv('SITE_NAME') ?: 'Revealed Word of God Global Ministry');
define('SITE_URL', getenv('SITE_URL') ?: 'http://localhost:8080');
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'revealedwordng@gmail.com');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880);
define('ENVIRONMENT', getenv('ENVIRONMENT') ?: 'production');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
