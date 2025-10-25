<?php
require_once 'config.php';

try {
    $pdo = getPDO();
    
    echo "<h2>Database Insert Test</h2>";
    
    // Test inserting into clinical_evaluations table
    $stmt = $pdo->prepare("
        INSERT INTO clinical_evaluations (
            patient_id, user_id, evaluation_date, evaluation_type,
            pain_history, pain_location, pain_intensity, pain_duration,
            aggravating_factors, relieving_factors, functional_limitations,
            observation, palpation, mobility_percentage, muscle_strength,
            sensitivity_evaluation, reflexes, special_tests,
            motor_assessment_scale, motor_assessment_result,
            functional_assessment_scale, functional_assessment_result,
            postural_assessment_scale, postural_assessment_result,
            sensory_assessment_scale, sensory_assessment_result,
            psychological_assessment_scale, psychological_assessment_result,
            global_assessment_scale, global_assessment_result,
            clinical_impression, priority_problems, recommendations,
            status
        ) VALUES (
            ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?,
            ?, ?,
            ?, ?,
            ?, ?,
            ?, ?,
            ?, ?,
            ?, ?,
            ?, ?, ?,
            ?
        )
    ");
    
    $result = $stmt->execute([
        1, 1, '2023-12-01', 'initial',
        'Test pain history', 'Lower back', 7, '2 weeks',
        'Sitting', 'Lying down', 'Difficulty standing',
        'Normal observation', 'Normal palpation', 80, 'Normal strength',
        'Normal sensitivity', 'Normal reflexes', 'Negative special tests',
        'Scale used', 'Result',
        'Scale used', 'Result',
        'Scale used', 'Result',
        'Scale used', 'Result',
        'Scale used', 'Result',
        'Scale used', 'Result',
        'Test clinical impression', 'Priority problems', 'Recommendations',
        'completed'
    ]);
    
    if ($result) {
        $id = $pdo->lastInsertId();
        echo "<p style='color: green;'>Successfully inserted record with ID: $id</p>";
        
        // Clean up
        $stmt = $pdo->prepare("DELETE FROM clinical_evaluations WHERE id = ?");
        $stmt->execute([$id]);
        echo "<p>Cleaned up test record.</p>";
    } else {
        echo "<p style='color: red;'>Failed to insert record</p>";
    }
    
} catch (Exception $e) {
    echo "<h2>Error:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>