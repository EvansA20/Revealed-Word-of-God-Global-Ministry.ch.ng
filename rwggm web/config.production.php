<?php
// Production-ready config.php
// Copy this to backend/config.php for production deployment

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        // Use environment variables for production
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->db_name = getenv('DB_NAME') ?: 'revealed_word_ministry';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: '';
    }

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
            // In production, don't show errors to users
            error_log("Database connection error: " . $exception->getMessage());
            die("Database connection failed. Please try again later.");
        }
        return $this->conn;
    }
}

// Site Configuration
define('SITE_NAME', getenv('SITE_NAME') ?: 'Revealed Word of God Global Ministry');
define('SITE_URL', getenv('SITE_URL') ?: 'https://yourdomain.com');
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'admin@yourdomain.com');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Environment settings
define('ENVIRONMENT', getenv('ENVIRONMENT') ?: 'development');

// Start session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Error reporting
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Security headers (add to .htaccess or nginx config)
if (ENVIRONMENT === 'production') {
    // These should be set in web server config for better performance
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
}