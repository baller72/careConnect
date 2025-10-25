<?php
require_once 'config.php';

try {
    $pdo = getPDO();
    
    echo "<h2>Database Connection Test</h2>";
    echo "<p>Connected successfully to database: " . DB_NAME . "</p>";
    
    // Test if clinical_evaluations table exists
    echo "<h3>Table Existence Tests:</h3>";
    
    $tables = ['clinical_evaluations', 'diagnoses', 'treatment_plans', 'final_assessments'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->prepare("DESCRIBE $table");
            $stmt->execute();
            $columns = $stmt->fetchAll();
            echo "<p style='color: green;'>Table '$table' exists with " . count($columns) . " columns</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>Table '$table' error: " . $e->getMessage() . "</p>";
        }
    }
    
    // Test a simple insert
    echo "<h3>Insert Test:</h3>";
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action_type, action_description) VALUES (?, ?, ?)");
        $stmt->execute([1, 'test', 'Database connection test']);
        $id = $pdo->lastInsertId();
        echo "<p style='color: green;'>Successfully inserted test record with ID: $id</p>";
        
        // Clean up
        $stmt = $pdo->prepare("DELETE FROM activity_logs WHERE id = ?");
        $stmt->execute([$id]);
        echo "<p>Cleaned up test record.</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>Insert test failed: " . $e->getMessage() . "</p>";
    }
    
} catch (Exception $e) {
    echo "<h2>Error:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>