<?php
// Simple test to check what's causing the 500 error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Starting simple test...\n";

// Test 1: Check if config.php can be included
require_once 'config.php';
echo "config.php included successfully\n";

// Test 2: Check if we can get PDO
try {
    $pdo = getPDO();
    echo "PDO connection successful\n";
} catch (Exception $e) {
    echo "PDO connection failed: " . $e->getMessage() . "\n";
    exit;
}

// Test 3: Check if we can query the database
try {
    $stmt = $pdo->query("SELECT 1");
    echo "Database query successful\n";
} catch (Exception $e) {
    echo "Database query failed: " . $e->getMessage() . "\n";
    exit;
}

// Test 4: Check session
echo "Session status: " . session_status() . "\n";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    echo "Session started\n";
} else {
    echo "Session already started\n";
}

echo "Test completed successfully!\n";
?>