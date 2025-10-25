<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    echo "Attempting to connect to MySQL...\n";
    $pdo = new PDO("mysql:host=localhost;dbname=care_connect_physio;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected successfully\n";
    
    // Test a simple query
    $stmt = $pdo->query("SELECT DATABASE() as db_name");
    $result = $stmt->fetch();
    echo "Current database: " . $result['db_name'] . "\n";
    
    // Test if tables exist
    $tables = ['clinical_evaluations', 'diagnoses', 'treatment_plans', 'final_assessments'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM " . $table);
            $result = $stmt->fetch();
            echo "Table '" . $table . "' exists with " . $result['count'] . " records\n";
        } catch (PDOException $e) {
            echo "Table '" . $table . "' does not exist or is not accessible: " . $e->getMessage() . "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
?>