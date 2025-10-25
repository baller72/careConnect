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
        case 'create_invoice':
            // Get form data
            $patientId = intval($_POST['patientId'] ?? 0);
            $invoiceDate = $_POST['invoiceDate'] ?? '';
            $dueDate = $_POST['dueDate'] ?? '';
            $taxRate = floatval($_POST['taxRate'] ?? 0);
            $notes = $_POST['notes'] ?? '';
            $sessionIds = $_POST['sessionIds'] ?? [];
            
            if ($patientId <= 0 || empty($invoiceDate) || empty($dueDate)) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            // Get patient details
            $stmt = $pdo->prepare("SELECT first_name, last_name, address, social_security_number FROM patients WHERE id = ?");
            $stmt->execute([$patientId]);
            $patient = $stmt->fetch();
            
            if (!$patient) {
                echo json_encode(['success' => false, 'message' => 'Patient not found']);
                exit;
            }
            
            // Generate invoice number
            $invoiceNumber = generateInvoiceNumber($pdo);
            
            // Calculate totals
            $totalAmount = 0;
            $sessionsCount = 0;
            
            // Get session details for invoice lines
            $sessionDetails = [];
            foreach ($sessionIds as $sessionId) {
                $stmt = $pdo->prepare("SELECT ts.*, tp.plan_name FROM treatment_sessions ts LEFT JOIN treatment_plans tp ON ts.treatment_plan_id = tp.id WHERE ts.id = ?");
                $stmt->execute([$sessionId]);
                $session = $stmt->fetch();
                
                if ($session) {
                    $sessionDetails[] = $session;
                    $totalAmount += 45.00; // Default price per session
                    $sessionsCount++;
                }
            }
            
            // Calculate tax
            $taxAmount = $totalAmount * ($taxRate / 100);
            $totalWithTax = $totalAmount + $taxAmount;
            
            // Start transaction
            $pdo->beginTransaction();
            
            try {
                // Create invoice
                $stmt = $pdo->prepare("INSERT INTO invoices (
                    patient_id, user_id, invoice_number, invoice_date, due_date,
                    patient_name, patient_address, patient_ssn,
                    services_description, sessions_count, unit_price, total_amount,
                    tax_rate, tax_amount, total_with_tax,
                    status, notes
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $servicesDescription = "Facturation des séances de traitement";
                $unitPrice = $sessionsCount > 0 ? $totalAmount / $sessionsCount : 0;
                
                $stmt->execute([
                    $patientId, $_SESSION['user_id'], $invoiceNumber, $invoiceDate, $dueDate,
                    $patient['first_name'] . ' ' . $patient['last_name'], $patient['address'], $patient['social_security_number'],
                    $servicesDescription, $sessionsCount, $unitPrice, $totalAmount,
                    $taxRate, $taxAmount, $totalWithTax,
                    'draft', $notes
                ]);
                
                $invoiceId = $pdo->lastInsertId();
                
                // Create invoice lines
                foreach ($sessionDetails as $session) {
                    $stmt = $pdo->prepare("INSERT INTO invoice_lines (
                        invoice_id, line_description, quantity, unit_price, total_line,
                        session_date, treatment_type
                    ) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    
                    $lineDescription = "Séance #" . $session['session_number'] . " - " . ($session['plan_name'] ?? 'Traitement');
                    $quantity = 1;
                    $unitPrice = 45.00; // Default price per session
                    $totalLine = $unitPrice;
                    
                    $stmt->execute([
                        $invoiceId, $lineDescription, $quantity, $unitPrice, $totalLine,
                        $session['session_date'], $session['plan_name'] ?? 'Traitement'
                    ]);
                }
                
                // Commit transaction
                $pdo->commit();
                
                // Log the activity
                logActivity($_SESSION['user_id'], 'create_invoice', 'Created invoice ' . $invoiceNumber . ' for patient ' . $patient['first_name'] . ' ' . $patient['last_name'], $patientId, 'invoices', $invoiceId);
                
                echo json_encode(['success' => true, 'message' => 'Invoice created successfully', 'invoice_id' => $invoiceId]);
            } catch (Exception $e) {
                $pdo->rollback();
                throw $e;
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("Invoice AJAX error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}

function generateInvoiceNumber($pdo) {
    // Get the current year
    $year = date('Y');
    
    // Get the latest invoice number for this year
    $stmt = $pdo->prepare("SELECT invoice_number FROM invoices WHERE invoice_number LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute(["FAC-$year-%"]);
    $lastInvoice = $stmt->fetch();
    
    if ($lastInvoice) {
        // Extract the sequence number and increment it
        $parts = explode('-', $lastInvoice['invoice_number']);
        $sequence = intval($parts[2]) + 1;
    } else {
        // Start with sequence 1
        $sequence = 1;
    }
    
    // Format the sequence with leading zeros
    return "FAC-$year-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
}
?>