<?php
/**
 * Infinityfree Configuration
 * Use this file for Infinityfree deployment
 * Replace the original config.php with this one
 */

// config/database.php
class Database {
    private $host = "localhost";                    // Infinityfree typically uses localhost
    private $db_name = "rwggm_db";                  // Your database name (CHANGE THIS)
    private $username = "your_infinityfree_user";  // Your MySQL username (CHANGE THIS)
    private $password = "your_infinityfree_pass";  // Your MySQL password (CHANGE THIS)
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                )
            );
        } catch(PDOException $exception) {
            error_log("Database Connection Error: " . $exception->getMessage());
            die("Database connection failed. Please check your configuration.");
        }
        return $this->conn;
    }
}

// config/config.php
define('SITE_NAME', 'Revealed Word of God Global Ministry');
define('SITE_URL', 'https://rwggm.epizy.com');  // CHANGE to your domain
define('ADMIN_EMAIL', 'revealedwordng@gmail.com');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Security settings
define('ENABLE_DEBUG', false);  // Set to false in production
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// Start session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Error reporting (disable in production)
if (!defined('ENABLE_DEBUG') || !ENABLE_DEBUG) {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Security: Prevent direct access to sensitive files
$restricted_files = array('config.php', 'db.sql', '.env', '.htaccess');
$current_file = basename($_SERVER['SCRIPT_FILENAME']);
if (in_array($current_file, $restricted_files)) {
    header('HTTP/1.0 403 Forbidden');
    exit('Access Denied');
}
?>
