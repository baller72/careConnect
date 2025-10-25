<?php
require_once 'config.php';

try {
    // Test database connection
    $pdo = getPDO();
    echo "<h2>Database Connection Test:</h2>";
    echo "<p>Connected successfully to database: " . DB_NAME . "</p>";
    
    // Check if there are any patients in the database
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, status FROM patients ORDER BY last_name, first_name");
    $stmt->execute();
    $patients = $stmt->fetchAll();
    
    echo "<h2>Patients in Database:</h2>";
    if (count($patients) > 0) {
        echo "<ul>";
        foreach ($patients as $patient) {
            echo "<li>" . htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) . " (ID: " . $patient['id'] . ", Status: " . $patient['status'] . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No patients found in the database.</p>";
        
        // Ask if user wants to create sample patients
        echo "<p>Would you like to create some sample patients? <a href='?create_sample=1'>Click here</a></p>";
        
        // Create sample patients if requested
        if (isset($_GET['create_sample']) && $_GET['create_sample'] == '1') {
            try {
                // Create sample patients
                $samplePatients = [
                    ['Jean', 'Martin', '1985-06-15', 'male'],
                    ['Sophie', 'Leroy', '1990-03-22', 'female'],
                    ['Pierre', 'Dubois', '1978-11-08', 'male'],
                    ['Marie', 'Moreau', '1988-01-30', 'female'],
                    ['Luc', 'Bernard', '1995-09-12', 'male']
                ];
                
                $stmt = $pdo->prepare("INSERT INTO patients (user_id, patient_code, first_name, last_name, birth_date, gender, email, phone, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                foreach ($samplePatients as $index => $patient) {
                    $patientCode = 'PAT-' . date('Y') . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
                    $stmt->execute([
                        1, // user_id (assuming default user)
                        $patientCode,
                        $patient[0], // first_name
                        $patient[1], // last_name
                        $patient[2], // birth_date
                        $patient[3], // gender
                        strtolower($patient[0] . '.' . $patient[1] . '@example.com'), // email
                        '+3312345678' . $index, // phone
                        'active' // status
                    ]);
                }
                
                echo "<p style='color: green;'>Successfully created " . count($samplePatients) . " sample patients!</p>";
                echo "<p>Please refresh the page to see them in the list.</p>";
                
            } catch (Exception $e) {
                echo "<p style='color: red;'>Error creating sample patients: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    // Check specifically for active patients
    $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM patients WHERE status = 'active' ORDER BY last_name, first_name");
    $stmt->execute();
    $activePatients = $stmt->fetchAll();
    
    echo "<h2>Active Patients:</h2>";
    if (count($activePatients) > 0) {
        echo "<ul>";
        foreach ($activePatients as $patient) {
            echo "<li>" . htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) . " (ID: " . $patient['id'] . ")</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No active patients found in the database.</p>";
        echo "<p>This is likely why you can't select a patient on the evaluation page.</p>";
    }
    
} catch (Exception $e) {
    echo "<h2>Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>