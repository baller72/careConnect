<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Log the request
error_log("Debug assessment_ajax.php called at " . date('Y-m-d H:i:s'));

// Start output buffering
ob_start();

require_once 'config.php';

// Log config inclusion
error_log("Config included successfully");

try {
    // Initialize database connection
    $pdo = getPDO();
    error_log("Database connection established");
    
    // Simulate a logged-in user for testing
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['user_id'] = 1; // Default user ID for testing
        error_log("Set default user_id for testing");
    }
    
    $user_id = $_SESSION['user_id'];
    error_log("User ID: " . $user_id);
    
    // Return success response
    echo json_encode(['success' => true, 'message' => 'Debug successful', 'user_id' => $user_id]);
    
} catch (Exception $e) {
    error_log("Exception in debug_assessment_ajax.php: " . $e->getMessage());
    // Clear any output that might have been generated before this point
    ob_clean();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    // End output buffering
    ob_end_flush();
}
?>