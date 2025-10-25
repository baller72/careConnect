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
        case 'get_appointment':
            $appointmentId = intval($_POST['appointment_id'] ?? 0);
            if ($appointmentId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid appointment ID']);
                exit;
            }
            
            $stmt = $pdo->prepare("SELECT a.*, p.first_name, p.last_name, p.email, p.phone, p.birth_date FROM appointments a LEFT JOIN patients p ON a.patient_id = p.id WHERE a.id = ?");
            $stmt->execute([$appointmentId]);
            $appointment = $stmt->fetch();
            
            if (!$appointment) {
                echo json_encode(['success' => false, 'message' => 'Appointment not found']);
                exit;
            }
            
            echo json_encode(['success' => true, 'appointment' => $appointment]);
            break;
            
        case 'save_appointment':
            $appointmentId = intval($_POST['appointmentId'] ?? 0);
            $patientId = intval($_POST['patientId'] ?? 0);
            $appointmentDate = $_POST['appointmentDate'] ?? '';
            $startTime = $_POST['startTime'] ?? '';
            $duration = intval($_POST['duration'] ?? 0);
            $appointmentType = $_POST['appointmentType'] ?? '';
            $specialization = $_POST['specialization'] ?? '';
            $status = $_POST['status'] ?? 'scheduled';
            $notes = $_POST['notes'] ?? '';
            
            // Validation
            if (empty($patientId) || empty($appointmentDate) || empty($startTime) || empty($duration) || empty($appointmentType) || empty($specialization)) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            // Calculate end time
            $startDateTime = new DateTime($appointmentDate . ' ' . $startTime);
            $endDateTime = clone $startDateTime;
            $endDateTime->modify('+' . $duration . ' minutes');
            $endTime = $endDateTime->format('H:i:s');
            
            if ($appointmentId > 0) {
                // Update existing appointment
                $stmt = $pdo->prepare("UPDATE appointments SET patient_id = ?, appointment_date = ?, start_time = ?, end_time = ?, duration_minutes = ?, appointment_type = ?, specialization = ?, status = ?, notes = ? WHERE id = ?");
                $result = $stmt->execute([$patientId, $appointmentDate, $startTime, $endTime, $duration, $appointmentType, $specialization, $status, $notes, $appointmentId]);
                
                if ($result) {
                    echo json_encode(['success' => true, 'message' => 'Appointment updated successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to update appointment']);
                }
            } else {
                // Create new appointment
                $appointmentCode = 'RDV-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
                
                $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, user_id, appointment_code, appointment_date, start_time, end_time, duration_minutes, appointment_type, specialization, status, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $result = $stmt->execute([$patientId, $_SESSION['user_id'], $appointmentCode, $appointmentDate, $startTime, $endTime, $duration, $appointmentType, $specialization, $status, $notes]);
                
                if ($result) {
                    echo json_encode(['success' => true, 'message' => 'Appointment created successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to create appointment']);
                }
            }
            break;
            
        case 'cancel_appointment':
            $appointmentId = intval($_POST['appointment_id'] ?? 0);
            if ($appointmentId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid appointment ID']);
                exit;
            }
            
            $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
            $result = $stmt->execute([$appointmentId]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to cancel appointment']);
            }
            break;
            
        case 'delete_appointment':
            $appointmentId = intval($_POST['appointment_id'] ?? 0);
            if ($appointmentId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid appointment ID']);
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $result = $stmt->execute([$appointmentId]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Appointment deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete appointment']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("Appointment AJAX error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>