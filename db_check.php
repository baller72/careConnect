<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'care_connect_physio');

echo "Checking database connection...\n";

try {
    // Connect to MySQL server without specifying database
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    
    echo "MySQL connection successful\n";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    $databaseExists = $stmt->fetch();
    
    if ($databaseExists) {
        echo "Database '" . DB_NAME . "' exists\n";
        
        // Connect to the specific database
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        
        // Check if required tables exist
        $tables = [
            'clinical_evaluations',
            'diagnoses',
            'treatment_plans',
            'treatment_goals',
            'final_assessments',
            'activity_logs'
        ];
        
        foreach ($tables as $table) {
            try {
                $stmt = $pdo->query("DESCRIBE " . $table);
                echo "Table '" . $table . "' exists\n";
            } catch (PDOException $e) {
                echo "Table '" . $table . "' does not exist or is not accessible\n";
            }
        }
    } else {
        echo "Database '" . DB_NAME . "' does not exist\n";
        echo "You need to create the database and tables\n";
    }
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}
?>