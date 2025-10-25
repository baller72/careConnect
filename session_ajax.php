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
        case 'get_session_details':
            $sessionId = intval($_POST['session_id'] ?? 0);
            if ($sessionId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid session ID']);
                exit;
            }
            
            $stmt = $pdo->prepare("SELECT 
                ts.*, 
                p.first_name as patient_first_name, 
                p.last_name as patient_last_name,
                tp.plan_name,
                u.first_name as therapist_first_name,
                u.last_name as therapist_last_name
                FROM treatment_sessions ts
                LEFT JOIN patients p ON ts.patient_id = p.id
                LEFT JOIN treatment_plans tp ON ts.treatment_plan_id = tp.id
                LEFT JOIN users u ON ts.user_id = u.id
                WHERE ts.id = ?");
            $stmt->execute([$sessionId]);
            $session = $stmt->fetch();
            
            if (!$session) {
                echo json_encode(['success' => false, 'message' => 'Session not found']);
                exit;
            }
            
            // Format session data
            $sessionData = [
                'patient_name' => $session['patient_first_name'] . ' ' . $session['patient_last_name'],
                'session_date' => date('d/m/Y', strtotime($session['session_date'])),
                'session_number' => $session['session_number'],
                'session_status' => formatSessionStatus($session['session_status']),
                'plan_name' => $session['plan_name'],
                'therapist_name' => $session['therapist_first_name'] . ' ' . $session['therapist_last_name'],
                'duration_minutes' => $session['duration_minutes'],
                'goals_worked_on' => $session['goals_worked_on'],
                'treatments_applied' => $session['treatments_applied'],
                'patient_response' => $session['patient_response']
            ];
            
            echo json_encode(['success' => true, 'session' => $sessionData]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("Session AJAX error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}

function formatSessionStatus($status) {
    $statusMap = [
        'scheduled' => 'Planifiée',
        'completed' => 'Terminée',
        'cancelled' => 'Annulée',
        'no_show' => 'Absent'
    ];
    return $statusMap[$status] ?? ucfirst($status);
}
?>