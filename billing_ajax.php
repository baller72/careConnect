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
        case 'get_invoice':
            $invoiceId = intval($_POST['invoice_id'] ?? 0);
            if ($invoiceId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid invoice ID']);
                exit;
            }
            
            // Get invoice details
            $stmt = $pdo->prepare("SELECT i.*, p.first_name, p.last_name FROM invoices i LEFT JOIN patients p ON i.patient_id = p.id WHERE i.id = ?");
            $stmt->execute([$invoiceId]);
            $invoice = $stmt->fetch();
            
            if (!$invoice) {
                echo json_encode(['success' => false, 'message' => 'Invoice not found']);
                exit;
            }
            
            // Get invoice lines
            $stmt = $pdo->prepare("SELECT * FROM invoice_lines WHERE invoice_id = ?");
            $stmt->execute([$invoiceId]);
            $lines = $stmt->fetchAll();
            
            // Format patient name
            $invoice['patient_name'] = $invoice['first_name'] . ' ' . $invoice['last_name'];
            
            echo json_encode(['success' => true, 'invoice' => $invoice, 'lines' => $lines]);
            break;
            
        case 'create_invoice':
            // Collect form data
            $patientId = intval($_POST['patient_id'] ?? 0);
            $invoiceDate = $_POST['invoice_date'] ?? '';
            $dueDate = $_POST['due_date'] ?? '';
            $taxRate = floatval($_POST['tax_rate'] ?? 0);
            $servicesDescription = sanitizeInput($_POST['services_description'] ?? '');
            
            // Validate required fields
            if ($patientId <= 0 || empty($invoiceDate) || empty($dueDate) || empty($servicesDescription)) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            // Get patient details
            $stmt = $pdo->prepare("SELECT first_name, last_name, address, postal_code, city FROM patients WHERE id = ?");
            $stmt->execute([$patientId]);
            $patient = $stmt->fetch();
            
            if (!$patient) {
                echo json_encode(['success' => false, 'message' => 'Patient not found']);
                exit;
            }
            
            // Format patient address
            $patientAddress = $patient['address'];
            if ($patient['postal_code'] || $patient['city']) {
                $patientAddress .= "\n" . $patient['postal_code'] . ' ' . $patient['city'];
            }
            
            // Generate invoice number
            $stmt = $pdo->query("SELECT setting_value FROM system_settings WHERE setting_key = 'invoice_prefix'");
            $invoicePrefix = $stmt->fetchColumn() ?: 'FAC-';
            
            $stmt = $pdo->query("SELECT COUNT(*) FROM invoices WHERE YEAR(created_at) = YEAR(NOW())");
            $invoiceCount = $stmt->fetchColumn() + 1;
            
            $invoiceNumber = $invoicePrefix . date('Y') . '-' . str_pad($invoiceCount, 3, '0', STR_PAD_LEFT);
            
            // Calculate totals from lines
            $lineDescriptions = $_POST['line_description'] ?? [];
            $quantities = $_POST['quantity'] ?? [];
            $unitPrices = $_POST['unit_price'] ?? [];
            
            $totalAmount = 0;
            for ($i = 0; $i < count($lineDescriptions); $i++) {
                if (!empty($lineDescriptions[$i])) {
                    $quantity = intval($quantities[$i] ?? 1);
                    $unitPrice = floatval($unitPrices[$i] ?? 0);
                    $totalAmount += $quantity * $unitPrice;
                }
            }
            
            $taxAmount = $totalAmount * ($taxRate / 100);
            $totalWithTax = $totalAmount + $taxAmount;
            
            // Insert invoice
            $stmt = $pdo->prepare("INSERT INTO invoices (
                patient_id, user_id, invoice_number, invoice_date, due_date,
                patient_name, patient_address,
                services_description, sessions_count, unit_price, total_amount,
                tax_rate, tax_amount, total_with_tax,
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $result = $stmt->execute([
                $patientId, $_SESSION['user_id'], $invoiceNumber, $invoiceDate, $dueDate,
                $patient['first_name'] . ' ' . $patient['last_name'], $patientAddress,
                $servicesDescription, count($lineDescriptions), 0, $totalAmount,
                $taxRate, $taxAmount, $totalWithTax,
                'draft'
            ]);
            
            if ($result) {
                $invoiceId = $pdo->lastInsertId();
                
                // Insert invoice lines
                for ($i = 0; $i < count($lineDescriptions); $i++) {
                    if (!empty($lineDescriptions[$i])) {
                        $quantity = intval($quantities[$i] ?? 1);
                        $unitPrice = floatval($unitPrices[$i] ?? 0);
                        $totalLine = $quantity * $unitPrice;
                        
                        $stmt = $pdo->prepare("INSERT INTO invoice_lines (
                            invoice_id, line_description, quantity, unit_price, total_line
                        ) VALUES (?, ?, ?, ?, ?)");
                        
                        $stmt->execute([
                            $invoiceId, $lineDescriptions[$i], $quantity, $unitPrice, $totalLine
                        ]);
                    }
                }
                
                // Log the activity
                logActivity($_SESSION['user_id'], 'create_invoice', 'Created new invoice ' . $invoiceNumber, $patientId, 'invoices', $invoiceId);
                echo json_encode(['success' => true, 'message' => 'Invoice created successfully', 'invoice_id' => $invoiceId]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create invoice']);
            }
            break;
            
        case 'record_payment':
            $invoiceId = intval($_POST['invoice_id'] ?? 0);
            $amountPaid = floatval($_POST['amount_paid'] ?? 0);
            $paymentMethod = $_POST['payment_method'] ?? '';
            $paymentReference = sanitizeInput($_POST['payment_reference'] ?? '');
            $paymentDate = $_POST['payment_date'] ?? '';
            
            // Validate required fields
            if ($invoiceId <= 0 || $amountPaid <= 0 || empty($paymentMethod) || empty($paymentDate)) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            // Get current invoice details
            $stmt = $pdo->prepare("SELECT amount_paid, total_with_tax, status FROM invoices WHERE id = ?");
            $stmt->execute([$invoiceId]);
            $invoice = $stmt->fetch();
            
            if (!$invoice) {
                echo json_encode(['success' => false, 'message' => 'Invoice not found']);
                exit;
            }
            
            // Calculate new amount paid
            $newAmountPaid = $invoice['amount_paid'] + $amountPaid;
            $totalWithTax = $invoice['total_with_tax'];
            
            // Determine new status
            $newStatus = $invoice['status'];
            if ($newAmountPaid >= $totalWithTax) {
                $newStatus = 'paid';
            } elseif ($newAmountPaid > 0) {
                $newStatus = 'sent'; // Partial payment
            }
            
            // Update invoice with payment details
            $stmt = $pdo->prepare("UPDATE invoices SET 
                amount_paid = ?, 
                payment_date = ?, 
                payment_method = ?, 
                payment_reference = ?, 
                status = ?,
                updated_at = NOW()
                WHERE id = ?");
            
            $result = $stmt->execute([
                $newAmountPaid, $paymentDate, $paymentMethod, $paymentReference, $newStatus, $invoiceId
            ]);
            
            if ($result) {
                // Log the activity
                logActivity($_SESSION['user_id'], 'record_payment', 'Recorded payment of ' . $amountPaid . ' for invoice #' . $invoiceId, null, 'invoices', $invoiceId);
                echo json_encode(['success' => true, 'message' => 'Payment recorded successfully', 'new_status' => $newStatus]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to record payment']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("Billing AJAX error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>