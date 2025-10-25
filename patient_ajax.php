<?php
require_once 'config.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$action = $_POST['action'] ?? '';

try {
    $pdo = getPDO();
    
    switch ($action) {
        case 'get_patient':
            $patientId = intval($_POST['patient_id'] ?? 0);
            if ($patientId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid patient ID']);
                exit;
            }
            
            $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
            $stmt->execute([$patientId]);
            $patient = $stmt->fetch();
            
            if (!$patient) {
                echo json_encode(['success' => false, 'message' => 'Patient not found']);
                exit;
            }
            
            echo json_encode(['success' => true, 'patient' => $patient]);
            break;
            
        case 'save_patient':
            $patientId = intval($_POST['patientId'] ?? 0);
            
            // Collect form data
            $firstName = sanitizeInput($_POST['firstName'] ?? '');
            $lastName = sanitizeInput($_POST['lastName'] ?? '');
            $birthDate = $_POST['birthDate'] ?? '';
            $gender = $_POST['gender'] ?? '';
            $email = sanitizeInput($_POST['email'] ?? '');
            $phone = sanitizeInput($_POST['phone'] ?? '');
            $address = sanitizeInput($_POST['address'] ?? '');
            $city = sanitizeInput($_POST['city'] ?? '');
            $postalCode = sanitizeInput($_POST['postalCode'] ?? '');
            $country = sanitizeInput($_POST['country'] ?? 'France');
            $socialSecurityNumber = sanitizeInput($_POST['socialSecurityNumber'] ?? '');
            $occupation = sanitizeInput($_POST['occupation'] ?? '');
            $familySituation = $_POST['familySituation'] ?? '';
            $childrenCount = intval($_POST['childrenCount'] ?? 0);
            $referringDoctor = sanitizeInput($_POST['referringDoctor'] ?? '');
            $doctorContact = sanitizeInput($_POST['doctorContact'] ?? '');
            $insuranceCompany = sanitizeInput($_POST['insuranceCompany'] ?? '');
            $insuranceNumber = sanitizeInput($_POST['insuranceNumber'] ?? '');
            $medicalHistory = sanitizeInput($_POST['medicalHistory'] ?? '');
            $currentMedications = sanitizeInput($_POST['currentMedications'] ?? '');
            $knownAllergies = sanitizeInput($_POST['knownAllergies'] ?? '');
            $lifestyleHabits = sanitizeInput($_POST['lifestyleHabits'] ?? '');
            $initialComplaint = sanitizeInput($_POST['initialComplaint'] ?? '');
            $status = $_POST['status'] ?? 'active';
            
            // Validation
            if (empty($firstName) || empty($lastName) || empty($birthDate) || empty($gender)) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            if ($patientId > 0) {
                // Update existing patient
                $stmt = $pdo->prepare("UPDATE patients SET 
                    first_name = ?, last_name = ?, birth_date = ?, gender = ?, email = ?, phone = ?, 
                    address = ?, city = ?, postal_code = ?, country = ?, social_security_number = ?, 
                    occupation = ?, family_situation = ?, children_count = ?, referring_doctor = ?, 
                    doctor_contact = ?, insurance_company = ?, insurance_number = ?, medical_history = ?, 
                    current_medications = ?, known_allergies = ?, lifestyle_habits = ?, 
                    initial_complaint = ?, status = ?, updated_at = NOW() 
                    WHERE id = ?");
                $result = $stmt->execute([
                    $firstName, $lastName, $birthDate, $gender, $email, $phone,
                    $address, $city, $postalCode, $country, $socialSecurityNumber,
                    $occupation, $familySituation, $childrenCount, $referringDoctor,
                    $doctorContact, $insuranceCompany, $insuranceNumber, $medicalHistory,
                    $currentMedications, $knownAllergies, $lifestyleHabits,
                    $initialComplaint, $status, $patientId
                ]);
                
                if ($result) {
                    // Log the activity
                    logActivity($_SESSION['user_id'], 'update_patient', 'Updated patient information for ' . $firstName . ' ' . $lastName, $patientId, 'patients', $patientId);
                    echo json_encode(['success' => true, 'message' => 'Patient updated successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to update patient']);
                }
            } else {
                // Create new patient
                $patientCode = 'PAT-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
                
                $stmt = $pdo->prepare("INSERT INTO patients (
                    user_id, patient_code, social_security_number, first_name, last_name, birth_date, gender,
                    email, phone, address, city, postal_code, country, occupation, family_situation,
                    children_count, referring_doctor, doctor_contact, insurance_company, insurance_number,
                    medical_history, current_medications, known_allergies, lifestyle_habits,
                    initial_complaint, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $result = $stmt->execute([
                    $_SESSION['user_id'], $patientCode, $socialSecurityNumber, $firstName, $lastName, 
                    $birthDate, $gender, $email, $phone, $address, $city, $postalCode, $country,
                    $occupation, $familySituation, $childrenCount, $referringDoctor, $doctorContact,
                    $insuranceCompany, $insuranceNumber, $medicalHistory, $currentMedications,
                    $knownAllergies, $lifestyleHabits, $initialComplaint, $status
                ]);
                
                if ($result) {
                    $newPatientId = $pdo->lastInsertId();
                    // Log the activity
                    logActivity($_SESSION['user_id'], 'create_patient', 'Created new patient ' . $firstName . ' ' . $lastName, $newPatientId, 'patients', $newPatientId);
                    echo json_encode(['success' => true, 'message' => 'Patient created successfully', 'patient_id' => $newPatientId]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to create patient']);
                }
            }
            break;
            
        case 'delete_patient':
            $patientId = intval($_POST['patient_id'] ?? 0);
            if ($patientId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid patient ID']);
                exit;
            }
            
            // First get patient name for logging
            $stmt = $pdo->prepare("SELECT first_name, last_name FROM patients WHERE id = ?");
            $stmt->execute([$patientId]);
            $patient = $stmt->fetch();
            
            if (!$patient) {
                echo json_encode(['success' => false, 'message' => 'Patient not found']);
                exit;
            }
            
            // Delete patient
            $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
            $result = $stmt->execute([$patientId]);
            
            if ($result) {
                // Log the activity
                logActivity($_SESSION['user_id'], 'delete_patient', 'Deleted patient ' . $patient['first_name'] . ' ' . $patient['last_name'], $patientId, 'patients', $patientId);
                echo json_encode(['success' => true, 'message' => 'Patient deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete patient']);
            }
            break;
            
        case 'get_appointments':
            $patientId = intval($_POST['patient_id'] ?? 0);
            if ($patientId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid patient ID']);
                exit;
            }
            
            $stmt = $pdo->prepare("SELECT * FROM appointments WHERE patient_id = ? ORDER BY appointment_date DESC, start_time DESC");
            $stmt->execute([$patientId]);
            $appointments = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'appointments' => $appointments]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("Patient AJAX error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>