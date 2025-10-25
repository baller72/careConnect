<?php
// Application configuration file

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'care_connect_physio');

// Application settings
define('APP_NAME', 'Care Connect Physiotherapy');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development');

// Paths
define('BASE_URL', 'http://localhost/careConnect');
define('INCLUDES_PATH', __DIR__ . '/includes');
define('PAGES_PATH', __DIR__ . '/pages');
define('ASSETS_PATH', __DIR__ . '/assets');

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

// Error reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Timezone
date_default_timezone_set('Europe/Paris');

// Function to get PDO connection
function getPDO() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Connection failed. Please check your database configuration.");
        }
    }
    
    return $pdo;
}

// Function to redirect to a page
function redirect($page) {
    header("Location: " . BASE_URL . "/" . $page);
    exit();
}

// Function to sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Function to format date for display
function formatDate($date, $format = 'd/m/Y') {
    $dateTime = new DateTime($date);
    return $dateTime->format($format);
}

// Function to generate a random string
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length));
}

// Function to log user activities
function logActivity($userId, $actionType, $actionDescription, $patientId = null, $tableAffected = null, $recordId = null) {
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, patient_id, action_type, action_description, table_affected, record_id, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            $patientId,
            $actionType,
            $actionDescription,
            $tableAffected,
            $recordId,
            $_SERVER['REMOTE_ADDR'] ?? '',
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ]);
        return true;
    } catch (Exception $e) {
        error_log("Activity logging error: " . $e->getMessage());
        return false;
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>