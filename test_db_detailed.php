<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

echo "Testing database connection...\n";

try {
    $pdo = getPDO();
    echo "Database connection successful\n";
    echo "PDO object: " . get_class($pdo) . "\n";
    
    // Test a simple query
    $stmt = $pdo->query("SELECT 1 as test");
    $result = $stmt->fetch();
    echo "Simple query result: " . $result['test'] . "\n";
    
    // Test the logActivity function
    echo "Testing logActivity function...\n";
    $result = logActivity(1, 'test', 'Test activity log', 1, 'test_table', 1);
    if ($result) {
        echo "Activity log successful\n";
    } else {
        echo "Activity log failed\n";
    }
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
    echo "Exception trace: " . $e->getTraceAsString() . "\n";
} catch (Error $e) {
    echo "Database connection error: " . $e->getMessage() . "\n";
    echo "Error trace: " . $e->getTraceAsString() . "\n";
}
?>