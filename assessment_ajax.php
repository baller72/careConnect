<?php
// Enable error reporting for debugging during development
// Comment out these lines in production
ini_set('display_errors', 1); // Set to 0 to prevent HTML output
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Start output buffering to catch any errors
ob_start();

require_once 'config.php';

header('Content-Type: application/json');

try {
    // Initialize database connection
    $pdo = getPDO();

    // Check if user is authenticated
    if (!isset($_SESSION['user_id'])) {
        // For testing purposes or if session is not available, use a default user ID
        // In a real application, this should always require proper authentication
        $user_id = 1; // Default user ID for testing
    } else {
        $user_id = $_SESSION['user_id'];
    }

    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'save_evaluation':
            saveClinicalEvaluation($pdo, $user_id);
            break;

        case 'save_diagnostic':
            saveDiagnostic($pdo, $user_id);
            break;

        case 'save_cat':
            saveTreatmentPlan($pdo, $user_id);
            break;

        case 'save_final_assessment':
            saveFinalAssessment($pdo, $user_id);
            break;

        default:
            throw new Exception('Invalid action: ' . $action);
    }
} catch (Exception $e) {
    error_log("Exception in assessment_ajax.php: " . $e->getMessage());
    // Clear any output that might have been generated before this point
    ob_clean();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
} finally {
    // End output buffering
    ob_end_flush();
}

function saveClinicalEvaluation($pdo, $user_id) {
    try {
        $patient_id = $_POST['patient_id'] ?? null;
        $evaluation_date = $_POST['evaluation_date'] ?? null;
        
        if (!$patient_id || !$evaluation_date) {
            throw new Exception('Patient ID and evaluation date are required');
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Check if an evaluation already exists for this patient and date
        $stmt = $pdo->prepare("SELECT id FROM clinical_evaluations WHERE patient_id = ? AND evaluation_date = ?");
        $stmt->execute([$patient_id, $evaluation_date]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update existing evaluation
            $stmt = $pdo->prepare("
                UPDATE clinical_evaluations SET
                    user_id = ?,
                    pain_history = ?,
                    pain_location = ?,
                    pain_intensity = ?,
                    pain_duration = ?,
                    aggravating_factors = ?,
                    relieving_factors = ?,
                    functional_limitations = ?,
                    observation = ?,
                    palpation = ?,
                    mobility_percentage = ?,
                    muscle_strength = ?,
                    sensitivity_evaluation = ?,
                    reflexes = ?,
                    special_tests = ?,
                    motor_assessment_scale = ?,
                    motor_assessment_result = ?,
                    functional_assessment_scale = ?,
                    functional_assessment_result = ?,
                    postural_assessment_scale = ?,
                    postural_assessment_result = ?,
                    sensory_assessment_scale = ?,
                    sensory_assessment_result = ?,
                    psychological_assessment_scale = ?,
                    psychological_assessment_result = ?,
                    global_assessment_scale = ?,
                    global_assessment_result = ?,
                    clinical_impression = ?,
                    priority_problems = ?,
                    recommendations = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $user_id,
                $_POST['pain_history'] ?? '',
                $_POST['pain_location'] ?? '',
                $_POST['pain_intensity'] ?? null,
                $_POST['pain_duration'] ?? '',
                $_POST['aggravating_factors'] ?? '',
                $_POST['relieving_factors'] ?? '',
                $_POST['functional_limitations'] ?? '',
                $_POST['observation'] ?? '',
                $_POST['palpation'] ?? '',
                $_POST['mobility_percentage'] ?? null,
                $_POST['muscle_strength'] ?? '',
                $_POST['sensitivity_evaluation'] ?? '',
                $_POST['reflexes'] ?? '',
                $_POST['special_tests'] ?? '',
                $_POST['motor_assessment_scale'] ?? '',
                $_POST['motor_assessment_result'] ?? '',
                $_POST['functional_assessment_scale'] ?? '',
                $_POST['functional_assessment_result'] ?? '',
                $_POST['postural_assessment_scale'] ?? '',
                $_POST['postural_assessment_result'] ?? '',
                $_POST['sensory_assessment_scale'] ?? '',
                $_POST['sensory_assessment_result'] ?? '',
                $_POST['psychological_assessment_scale'] ?? '',
                $_POST['psychological_assessment_result'] ?? '',
                $_POST['global_assessment_scale'] ?? '',
                $_POST['global_assessment_result'] ?? '',
                $_POST['clinical_impression'] ?? '',
                $_POST['priority_problems'] ?? '',
                $_POST['recommendations'] ?? '',
                'completed',
                $existing['id']
            ]);

            $evaluation_id = $existing['id'];
        } else {
            // Insert new clinical evaluation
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
                    ?, ?, ?, 'initial',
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
                    'completed'
                )
            ");

            $stmt->execute([
                $patient_id, $user_id, $evaluation_date,
                $_POST['pain_history'] ?? '',
                $_POST['pain_location'] ?? '',
                $_POST['pain_intensity'] ?? null,
                $_POST['pain_duration'] ?? '',
                $_POST['aggravating_factors'] ?? '',
                $_POST['relieving_factors'] ?? '',
                $_POST['functional_limitations'] ?? '',
                $_POST['observation'] ?? '',
                $_POST['palpation'] ?? '',
                $_POST['mobility_percentage'] ?? null,
                $_POST['muscle_strength'] ?? '',
                $_POST['sensitivity_evaluation'] ?? '',
                $_POST['reflexes'] ?? '',
                $_POST['special_tests'] ?? '',
                $_POST['motor_assessment_scale'] ?? '',
                $_POST['motor_assessment_result'] ?? '',
                $_POST['functional_assessment_scale'] ?? '',
                $_POST['functional_assessment_result'] ?? '',
                $_POST['postural_assessment_scale'] ?? '',
                $_POST['postural_assessment_result'] ?? '',
                $_POST['sensory_assessment_scale'] ?? '',
                $_POST['sensory_assessment_result'] ?? '',
                $_POST['psychological_assessment_scale'] ?? '',
                $_POST['psychological_assessment_result'] ?? '',
                $_POST['global_assessment_scale'] ?? '',
                $_POST['global_assessment_result'] ?? '',
                $_POST['clinical_impression'] ?? '',
                $_POST['priority_problems'] ?? '',
                $_POST['recommendations'] ?? ''
            ]);

            $evaluation_id = $pdo->lastInsertId();
        }

        // Log activity
        logActivity($user_id, 'save', 'Saved clinical evaluation', $patient_id, 'clinical_evaluations', $evaluation_id);

        // Commit transaction
        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Évaluation clinique enregistrée avec succès',
            'evaluation_id' => $evaluation_id
        ]);
    } catch (Exception $e) {
        $pdo->rollback();
        error_log("Error in saveClinicalEvaluation: " . $e->getMessage());
        throw $e;
    }
}

function saveDiagnostic($pdo, $user_id) {
    try {
        $patient_id = $_POST['patient_id'] ?? null;
        $evaluation_id = $_POST['evaluation_id'] ?? null;
        $diagnostic_date = $_POST['diagnostic_date'] ?? null;

        if (!$patient_id || !$diagnostic_date) {
            throw new Exception('Patient ID and diagnostic date are required');
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Check if a diagnostic already exists for this patient and date
        $stmt = $pdo->prepare("SELECT id FROM diagnoses WHERE patient_id = ? AND diagnostic_date = ?");
        $stmt->execute([$patient_id, $diagnostic_date]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update existing diagnostic
            $stmt = $pdo->prepare("
                UPDATE diagnoses SET
                    user_id = ?,
                    evaluation_id = ?,
                    primary_diagnosis = ?,
                    primary_diagnosis_code = ?,
                    secondary_diagnosis = ?,
                    secondary_diagnosis_code = ?,
                    additional_diagnoses = ?,
                    clinical_justification = ?,
                    paraclinical_exams = ?,
                    medical_prescription = ?,
                    referring_doctor = ?,
                    doctor_contact = ?,
                    certainty_level = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $user_id,
                $evaluation_id,
                $_POST['primary_diagnosis'] ?? '',
                $_POST['primary_diagnosis_code'] ?? '',
                $_POST['secondary_diagnosis'] ?? '',
                $_POST['secondary_diagnosis_code'] ?? '',
                $_POST['additional_diagnoses'] ?? '',
                $_POST['clinical_justification'] ?? '',
                $_POST['paraclinical_exams'] ?? '',
                $_POST['medical_prescription'] ?? '',
                $_POST['referring_doctor'] ?? '',
                $_POST['doctor_contact'] ?? '',
                $_POST['certainty_level'] ?? 'probable',
                'active',
                $existing['id']
            ]);

            $diagnosis_id = $existing['id'];
        } else {
            // Insert diagnostic
            $stmt = $pdo->prepare("
                INSERT INTO diagnoses (
                    patient_id, user_id, evaluation_id,
                    primary_diagnosis, primary_diagnosis_code,
                    secondary_diagnosis, secondary_diagnosis_code,
                    additional_diagnoses, clinical_justification,
                    paraclinical_exams, medical_prescription,
                    referring_doctor, doctor_contact,
                    diagnostic_date, certainty_level,
                    status
                ) VALUES (
                    ?, ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    'active'
                )
            ");

            $stmt->execute([
                $patient_id,
                $user_id,
                $evaluation_id,
                $_POST['primary_diagnosis'] ?? '',
                $_POST['primary_diagnosis_code'] ?? '',
                $_POST['secondary_diagnosis'] ?? '',
                $_POST['secondary_diagnosis_code'] ?? '',
                $_POST['additional_diagnoses'] ?? '',
                $_POST['clinical_justification'] ?? '',
                $_POST['paraclinical_exams'] ?? '',
                $_POST['medical_prescription'] ?? '',
                $_POST['referring_doctor'] ?? '',
                $_POST['doctor_contact'] ?? '',
                $diagnostic_date,
                $_POST['certainty_level'] ?? 'probable'
            ]);

            $diagnosis_id = $pdo->lastInsertId();
        }

        // Log activity
        logActivity($user_id, 'save', 'Saved diagnosis', $patient_id, 'diagnoses', $diagnosis_id);

        // Commit transaction
        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Diagnostic enregistré avec succès',
            'diagnosis_id' => $diagnosis_id
        ]);
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

function saveTreatmentPlan($pdo, $user_id) {
    try {
        $patient_id = $_POST['patient_id'] ?? null;
        $diagnosis_id = $_POST['diagnosis_id'] ?? null;
        $plan_name = $_POST['plan_name'] ?? '';
        $start_date = $_POST['start_date'] ?? null;

        if (!$patient_id || !$plan_name || !$start_date) {
            throw new Exception('Patient ID, plan name and start date are required');
        }

        // Calculate expected end date based on planned sessions and sessions per week
        $planned_sessions = $_POST['planned_sessions_count'] ?? 1;
        $sessions_per_week = $_POST['sessions_per_week'] ?? 2;

        // Simple calculation: weeks needed = planned_sessions / sessions_per_week
        $weeks_needed = ceil($planned_sessions / $sessions_per_week);
        $expected_end_date = date('Y-m-d', strtotime($start_date . " +{$weeks_needed} weeks"));

        // Begin transaction
        $pdo->beginTransaction();

        // Check if a treatment plan already exists for this patient and start date
        $stmt = $pdo->prepare("SELECT id FROM treatment_plans WHERE patient_id = ? AND start_date = ?");
        $stmt->execute([$patient_id, $start_date]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update existing treatment plan
            $stmt = $pdo->prepare("
                UPDATE treatment_plans SET
                    user_id = ?,
                    diagnosis_id = ?,
                    plan_name = ?,
                    global_objective = ?,
                    planned_sessions_count = ?,
                    sessions_per_week = ?,
                    expected_end_date = ?,
                    therapist_comments = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $user_id,
                $diagnosis_id,
                $plan_name,
                $_POST['global_objective'] ?? '',
                $planned_sessions,
                $sessions_per_week,
                $expected_end_date,
                $_POST['therapist_comments'] ?? '',
                'active',
                $existing['id']
            ]);

            $treatment_plan_id = $existing['id'];

            // Delete existing goals for this plan
            $stmt = $pdo->prepare("DELETE FROM treatment_goals WHERE treatment_plan_id = ?");
            $stmt->execute([$treatment_plan_id]);
        } else {
            // Insert treatment plan
            $stmt = $pdo->prepare("
                INSERT INTO treatment_plans (
                    patient_id, user_id, diagnosis_id,
                    plan_name, global_objective,
                    planned_sessions_count, sessions_per_week,
                    start_date, expected_end_date,
                    therapist_comments, status
                ) VALUES (
                    ?, ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, 'active'
                )
            ");

            $stmt->execute([
                $patient_id,
                $user_id,
                $diagnosis_id,
                $plan_name,
                $_POST['global_objective'] ?? '',
                $planned_sessions,
                $sessions_per_week,
                $start_date,
                $expected_end_date,
                $_POST['therapist_comments'] ?? ''
            ]);

            $treatment_plan_id = $pdo->lastInsertId();
        }

        // Insert treatment goals if provided
        if (isset($_POST['goals']) && is_array($_POST['goals'])) {
            foreach ($_POST['goals'] as $goal) {
                $stmt = $pdo->prepare("
                    INSERT INTO treatment_goals (
                        treatment_plan_id, goal_description,
                        specific_treatment, priority_level,
                        target_date
                    ) VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $treatment_plan_id,
                    $goal['description'] ?? '',
                    $goal['specific_treatment'] ?? '',
                    $goal['priority'] ?? 'medium',
                    $goal['target_date'] ?? null
                ]);
            }
        }

        // Log activity
        logActivity($user_id, 'save', 'Saved treatment plan', $patient_id, 'treatment_plans', $treatment_plan_id);

        // Commit transaction
        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Conduite à tenir enregistrée avec succès',
            'treatment_plan_id' => $treatment_plan_id
        ]);
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

function saveFinalAssessment($pdo, $user_id)
{
    try {
        $patient_id = $_POST['patient_id'] ?? null;
        $treatment_plan_id = $_POST['treatment_plan_id'] ?? null;
        $assessment_date = $_POST['assessment_date'] ?? null;

        if (!$patient_id || !$treatment_plan_id || !$assessment_date) {
            throw new Exception('Patient ID, treatment plan ID and assessment date are required');
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Check if a final assessment already exists for this patient and date
        $stmt = $pdo->prepare("SELECT id FROM final_assessments WHERE patient_id = ? AND assessment_date = ?");
        $stmt->execute([$patient_id, $assessment_date]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update existing final assessment
            $stmt = $pdo->prepare("
                UPDATE final_assessments SET
                    user_id = ?,
                    treatment_plan_id = ?,
                    initial_comparison = ?,
                    scale_comparison = ?,
                    global_result = ?,
                    improvement_percentage = ?,
                    therapeutic_conclusion = ?,
                    recommendations = ?,
                    continuation_recommended = ?,
                    continuation_type = ?,
                    patient_preferences = ?,
                    follow_up_date = ?,
                    follow_up_responsible = ?,
                    therapist_signature = ?,
                    signature_date = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $user_id,
                $treatment_plan_id,
                $_POST['initial_comparison'] ?? '',
                $_POST['scale_comparison'] ?? '',
                $_POST['global_result'] ?? 'stable',
                $_POST['improvement_percentage'] ?? null,
                $_POST['therapeutic_conclusion'] ?? '',
                $_POST['recommendations'] ?? '',
                isset($_POST['continuation_recommended']) ? 1 : 0,
                $_POST['continuation_type'] ?? null,
                $_POST['patient_preferences'] ?? '',
                $_POST['follow_up_date'] ?? null,
                $_POST['follow_up_responsible'] ?? '',
                $_POST['therapist_signature'] ?? '',
                $_POST['signature_date'] ?? null,
                'completed',
                $existing['id']
            ]);

            $final_assessment_id = $existing['id'];
        } else {
            // Insert final assessment
            $stmt = $pdo->prepare("
                INSERT INTO final_assessments (
                    patient_id, user_id, treatment_plan_id,
                    assessment_date, initial_comparison,
                    scale_comparison, global_result,
                    improvement_percentage, therapeutic_conclusion,
                    recommendations, continuation_recommended,
                    continuation_type, patient_preferences,
                    follow_up_date, follow_up_responsible,
                    therapist_signature, signature_date,
                    status
                ) VALUES (
                    ?, ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    ?, ?,
                    'completed'
                )
            ");

            $stmt->execute([
                $patient_id,
                $user_id,
                $treatment_plan_id,
                $assessment_date,
                $_POST['initial_comparison'] ?? '',
                $_POST['scale_comparison'] ?? '',
                $_POST['global_result'] ?? 'stable',
                $_POST['improvement_percentage'] ?? null,
                $_POST['therapeutic_conclusion'] ?? '',
                $_POST['recommendations'] ?? '',
                isset($_POST['continuation_recommended']) ? 1 : 0,
                $_POST['continuation_type'] ?? null,
                $_POST['patient_preferences'] ?? '',
                $_POST['follow_up_date'] ?? null,
                $_POST['follow_up_responsible'] ?? '',
                $_POST['therapist_signature'] ?? '',
                $_POST['signature_date'] ?? null
            ]);

            $final_assessment_id = $pdo->lastInsertId();
        }

        // Log activity
        logActivity($user_id, 'save', 'Saved final assessment', $patient_id, 'final_assessments', $final_assessment_id);

        // Commit transaction
        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Bilan final enregistré avec succès',
            'final_assessment_id' => $final_assessment_id
        ]);
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

