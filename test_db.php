<?php
require_once 'config.php';

try {
    $pdo = getPDO();
    echo "Database connection successful\n";
    
    // Test the logActivity function
    $result = logActivity(1, 'test', 'Test activity log', 1, 'test_table', 1);
    if ($result) {
        echo "Activity log successful\n";
    } else {
        echo "Activity log failed\n";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}
?>