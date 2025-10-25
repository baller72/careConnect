<?php
// Test script for assessment_ajax.php
require_once 'config.php';

try {
    // Initialize database connection
    $pdo = getPDO();
    
    // Test database connection
    echo "<h2>Database Connection Test:</h2>";
    echo "<p>Connected successfully to database: " . DB_NAME . "</p>";
    
    // Test if required tables exist
    $tables = ['clinical_evaluations', 'diagnoses', 'treatment_plans', 'final_assessments'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->prepare("SELECT 1 FROM $table LIMIT 1");
            $stmt->execute();
            echo "<p>Table '$table' exists and is accessible.</p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>Table '$table' error: " . $e->getMessage() . "</p>";
        }
    }
    
    // Test if we can insert a simple record
    echo "<h2>Insert Test:</h2>";
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action_type, action_description) VALUES (?, ?, ?)");
        $stmt->execute([1, 'test', 'Testing database connection']);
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
    echo "<p>" . $e->getMessage() . "</p>";
}
?>