<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Séances pour Facturation';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

// Get database connection
$pdo = getPDO();

// Build query with filters
$whereClause = "";
$params = [];

// Apply filters if they exist
if (!empty($_GET['patient_id'])) {
    $whereClause .= " AND ts.patient_id = ?";
    $params[] = $_GET['patient_id'];
}

if (!empty($_GET['therapist_id'])) {
    $whereClause .= " AND ts.user_id = ?";
    $params[] = $_GET['therapist_id'];
}

if (!empty($_GET['start_date'])) {
    $whereClause .= " AND ts.session_date >= ?";
    $params[] = $_GET['start_date'];
}

if (!empty($_GET['end_date'])) {
    $whereClause .= " AND ts.session_date <= ?";
    $params[] = $_GET['end_date'];
}

// Fetch treatment sessions for billing
$query = "SELECT 
    ts.id, 
    ts.session_number, 
    ts.session_date, 
    ts.session_status,
    p.first_name, 
    p.last_name,
    p.address as patient_address,
    p.social_security_number as patient_ssn,
    tp.plan_name,
    tp.id as treatment_plan_id,
    u.first_name as therapist_first_name,
    u.last_name as therapist_last_name
FROM treatment_sessions ts
LEFT JOIN patients p ON ts.patient_id = p.id
LEFT JOIN treatment_plans tp ON ts.treatment_plan_id = tp.id
LEFT JOIN users u ON ts.user_id = u.id
WHERE 1=1 " . $whereClause . "
ORDER BY ts.session_date DESC, ts.session_number DESC
LIMIT 20";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$sessions = $stmt->fetchAll();

// Fetch patients for filter dropdown
$stmt = $pdo->query("SELECT id, first_name, last_name FROM patients ORDER BY last_name, first_name");
$patients = $stmt->fetchAll();

// Fetch therapists
$stmt = $pdo->query("SELECT id, first_name, last_name FROM users WHERE is_active = 1 ORDER BY last_name, first_name");
$therapists = $stmt->fetchAll();

// Fetch existing invoices for sessions
$invoiceStmt = $pdo->query("SELECT invoice_id, session_date, treatment_type FROM invoice_lines");
$invoiceLines = $invoiceStmt->fetchAll(PDO::FETCH_ASSOC);
$invoicedSessions = [];
foreach ($invoiceLines as $line) {
    $invoicedSessions[$line['session_date']] = $line['invoice_id'];
}
?>

<!-- Sessions for Billing Section -->
<div id="sessions-billing-section" class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Séances pour Facturation</h2>
            <p class="text-gray-600 mt-2">Gérez les séances de traitement et générez des factures</p>
        </div>

        <button onclick="openCreateInvoiceModal()"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
            <i class="fas fa-file-invoice-dollar mr-2"></i>
            Nouvelle facture
        </button>
    </div>
    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                <select id="patientFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les patients</option>
                    <?php foreach ($patients as $patient): ?>
                        <option value="<?php echo $patient['id']; ?>" <?php echo (isset($_GET['patient_id']) && $_GET['patient_id'] == $patient['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Thérapeute</label>
                <select id="therapistFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les thérapeutes</option>
                    <?php foreach ($therapists as $therapist): ?>
                        <option value="<?php echo $therapist['id']; ?>" <?php echo (isset($_GET['therapist_id']) && $_GET['therapist_id'] == $therapist['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($therapist['first_name'] . ' ' . $therapist['last_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                <input type="date" id="startDateFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="<?php echo isset($_GET['start_date']) ? htmlspecialchars($_GET['start_date']) : ''; ?>">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                <input type="date" id="endDateFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="<?php echo isset($_GET['end_date']) ? htmlspecialchars($_GET['end_date']) : ''; ?>">
            </div>
        </div>
        <div class="flex justify-end mt-4">
            <button onclick="applySessionFilters()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors mr-2">
                Appliquer
            </button>
            <button onclick="resetSessionFilters()"
                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Réinitialiser
            </button>
        </div>
    </div>

    <!-- Tableau des séances -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Séances de Traitement</h3>
            
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" id="selectAllSessions" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Patient</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Plan de traitement</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date & Séance</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Thérapeute</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($sessions as $session): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($session['session_status'] === 'completed'): ?>
                                        <input type="checkbox" 
                                               class="session-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                               data-session-id="<?php echo $session['id']; ?>"
                                               data-patient-id="<?php echo $session['id']; ?>">
                                    <?php else: ?>
                                        <input type="checkbox" 
                                               class="session-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                               disabled>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($session['first_name'] . ' ' . $session['last_name']); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <?php echo htmlspecialchars($session['plan_name']); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <?php echo date('d/m/Y', strtotime($session['session_date'])); ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        Séance <?php echo $session['session_number']; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($session['therapist_first_name'] . ' ' . $session['therapist_last_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch ($session['session_status']) {
                                        case 'scheduled':
                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                            $statusText = 'Planifiée';
                                            break;
                                        case 'completed':
                                            $statusClass = 'bg-green-100 text-green-800';
                                            $statusText = 'Terminée';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'bg-red-100 text-red-800';
                                            $statusText = 'Annulée';
                                            break;
                                        case 'no_show':
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = 'Absent';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = ucfirst($session['session_status']);
                                    }
                                    ?>
                                    <span class="px-2 py-1 <?php echo $statusClass; ?> text-xs font-medium rounded-full">
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="viewSessionDetails(<?php echo $session['id']; ?>)"
                                        class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                                    <?php if ($session['session_status'] === 'completed'): ?>
                                        <button onclick="createInvoiceForSession(<?php echo $session['id']; ?>)"
                                            class="text-green-600 hover:text-green-900">Facturer</button>
                                    <?php else: ?>
                                        <span class="text-gray-400">Facturer</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Session Details Modal -->
<div id="viewSessionModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Détails de la Séance</h3>
                <button onclick="closeModal('viewSessionModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div id="sessionDetailsContent">
                <!-- Session details will be loaded here via AJAX -->
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
            <button onclick="closeModal('viewSessionModal')"
                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Fermer
            </button>
        </div>
    </div>
</div>

<!-- Create Invoice Modal -->
<div id="createInvoiceModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Créer une Facture</h3>
                <button onclick="closeModal('createInvoiceModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <form id="createInvoiceForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                        <select id="invoicePatientId" name="patientId" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez un patient</option>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?= $patient['id'] ?>"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date de facture *</label>
                        <input type="date" id="invoiceDate" name="invoiceDate" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="<?= date('Y-m-d') ?>">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance *</label>
                        <input type="date" id="dueDate" name="dueDate" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Taux de TVA (%)</label>
                        <input type="number" id="taxRate" name="taxRate" step="0.01" min="0" max="100" value="20.00"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea id="invoiceNotes" name="notes" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Informations supplémentaires sur la facture..."></textarea>
                </div>
                
                <div class="mb-4">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Séances à facturer</h4>
                    <div id="selectedSessionsList" class="bg-gray-50 p-3 rounded-lg">
                        <p class="text-gray-500 text-center">Aucune séance sélectionnée</p>
                    </div>
                </div>
                
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <span class="text-lg font-medium text-gray-900">Total HT:</span>
                        <span id="totalAmount" class="text-lg font-semibold text-gray-900">0.00 €</span>
                    </div>
                    <div>
                        <span class="text-lg font-medium text-gray-900">Total TTC:</span>
                        <span id="totalWithTax" class="text-lg font-semibold text-gray-900">0.00 €</span>
                    </div>
                </div>
            </form>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
            <button onclick="closeModal('createInvoiceModal')"
                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors mr-2">
                Annuler
            </button>
            <button onclick="saveInvoice()"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                Créer la facture
            </button>
        </div>
    </div>
</div>

<script>
    // Select all sessions checkbox
    document.getElementById('selectAllSessions').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.session-checkbox:not(:disabled)');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedSessionsList();
    });

    // Session functions
    function viewSessionDetails(sessionId) {
        fetch('session_ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_session_details&session_id=' + sessionId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('sessionDetailsContent').innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Informations de la Séance</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Patient</label>
                                <p class="text-gray-900">${data.session.patient_name}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Date</label>
                                <p class="text-gray-900">${data.session.session_date}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Séance #</label>
                                <p class="text-gray-900">${data.session.session_number}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Statut</label>
                                <p class="text-gray-900">${data.session.session_status}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Détails du Traitement</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Plan de traitement</label>
                                <p class="text-gray-900">${data.session.plan_name}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Thérapeute</label>
                                <p class="text-gray-900">${data.session.therapist_name}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Durée</label>
                                <p class="text-gray-900">${data.session.duration_minutes} minutes</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Objectifs travaillés</h4>
                    <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">${data.session.goals_worked_on || 'Aucun objectif spécifié'}</p>
                </div>
                <div class="mt-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Traitements appliqués</h4>
                    <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">${data.session.treatments_applied || 'Aucun traitement spécifié'}</p>
                </div>
                <div class="mt-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Notes</h4>
                    <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">${data.session.patient_response || 'Aucune note'}</p>
                </div>
            `;
                openModal('viewSessionModal');
            } else {
                showNotification('Erreur lors du chargement des détails: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors du chargement des détails de la séance', 'error');
        });
    }

    function createInvoiceForSession(sessionId) {
        // Add the session to the selected sessions list
        const checkbox = document.querySelector(`.session-checkbox[data-session-id="${sessionId}"]`);
        if (checkbox) {
            checkbox.checked = true;
        }
        updateSelectedSessionsList();
        openCreateInvoiceModal();
    }

    function openCreateInvoiceModal() {
        updateSelectedSessionsList();
        openModal('createInvoiceModal');
    }

    function updateSelectedSessionsList() {
        const selectedSessions = document.querySelectorAll('.session-checkbox:checked');
        const listContainer = document.getElementById('selectedSessionsList');
        
        if (selectedSessions.length === 0) {
            listContainer.innerHTML = '<p class="text-gray-500 text-center">Aucune séance sélectionnée</p>';
            document.getElementById('totalAmount').textContent = '0.00 €';
            document.getElementById('totalWithTax').textContent = '0.00 €';
            return;
        }
        
        let html = '<div class="space-y-2">';
        let total = 0;
        
        selectedSessions.forEach(checkbox => {
            const sessionId = checkbox.dataset.sessionId;
            // In a real implementation, we would fetch session details via AJAX
            // For now, we'll use placeholder data
            html += `
                <div class="flex justify-between items-center p-2 bg-white border rounded">
                    <span>Séance #${sessionId} - ${checkbox.closest('tr').querySelector('td:nth-child(2)').textContent}</span>
                    <span>45.00 €</span>
                </div>
            `;
            total += 45.00; // Default price per session
        });
        
        html += '</div>';
        listContainer.innerHTML = html;
        
        const taxRate = parseFloat(document.getElementById('taxRate').value) || 0;
        const taxAmount = total * (taxRate / 100);
        const totalWithTax = total + taxAmount;
        
        document.getElementById('totalAmount').textContent = total.toFixed(2) + ' €';
        document.getElementById('totalWithTax').textContent = totalWithTax.toFixed(2) + ' €';
    }

    function saveInvoice() {
        const selectedSessions = document.querySelectorAll('.session-checkbox:checked');
        if (selectedSessions.length === 0) {
            showNotification('Veuillez sélectionner au moins une séance', 'error');
            return;
        }
        
        const patientId = document.getElementById('invoicePatientId').value;
        const invoiceDate = document.getElementById('invoiceDate').value;
        const dueDate = document.getElementById('dueDate').value;
        const taxRate = document.getElementById('taxRate').value;
        const notes = document.getElementById('invoiceNotes').value;
        
        if (!patientId || !invoiceDate || !dueDate) {
            showNotification('Veuillez remplir tous les champs obligatoires', 'error');
            return;
        }
        
        // Collect session IDs
        const sessionIds = Array.from(selectedSessions).map(checkbox => checkbox.dataset.sessionId);
        
        // Prepare form data
        const formData = new FormData();
        formData.append('action', 'create_invoice');
        formData.append('patientId', patientId);
        formData.append('invoiceDate', invoiceDate);
        formData.append('dueDate', dueDate);
        formData.append('taxRate', taxRate);
        formData.append('notes', notes);
        sessionIds.forEach(id => formData.append('sessionIds[]', id));
        
        // Send request
        fetch('invoice_ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Facture créée avec succès!', 'success');
                closeModal('createInvoiceModal');
                // Refresh the page to show updated data
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('Erreur: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors de la création de la facture', 'error');
        });
    }

    function generateInvoicesForSelected() {
        const selectedSessions = document.querySelectorAll('.session-checkbox:checked');
        if (selectedSessions.length === 0) {
            showNotification('Veuillez sélectionner au moins une séance', 'error');
            return;
        }
        
        openCreateInvoiceModal();
    }

    function applySessionFilters() {
        const patientId = document.getElementById('patientFilter').value;
        const therapistId = document.getElementById('therapistFilter').value;
        const startDate = document.getElementById('startDateFilter').value;
        const endDate = document.getElementById('endDateFilter').value;
        
        let url = new URL(window.location);
        
        if (patientId) {
            url.searchParams.set('patient_id', patientId);
        } else {
            url.searchParams.delete('patient_id');
        }
        
        if (therapistId) {
            url.searchParams.set('therapist_id', therapistId);
        } else {
            url.searchParams.delete('therapist_id');
        }
        
        if (startDate) {
            url.searchParams.set('start_date', startDate);
        } else {
            url.searchParams.delete('start_date');
        }
        
        if (endDate) {
            url.searchParams.set('end_date', endDate);
        } else {
            url.searchParams.delete('end_date');
        }
        
        window.location.href = url;
    }

    function resetSessionFilters() {
        document.getElementById('patientFilter').value = '';
        document.getElementById('therapistFilter').value = '';
        document.getElementById('startDateFilter').value = '';
        document.getElementById('endDateFilter').value = '';
        
        let url = new URL(window.location);
        url.searchParams.delete('patient_id');
        url.searchParams.delete('therapist_id');
        url.searchParams.delete('start_date');
        url.searchParams.delete('end_date');
        
        window.location.href = url;
    }
    
    // Function to open a modal
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    // Function to close a modal
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Close modal when clicking on the backdrop
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal(modal.id);
                }
            });
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const openModal = document.querySelector('.modal:not(.hidden)');
                if (openModal) {
                    closeModal(openModal.id);
                }
            }
        });
        
        // Update invoice totals when tax rate changes
        document.getElementById('taxRate').addEventListener('input', updateSelectedSessionsList);
    });
</script>

<?php
include 'includes/footer.php';
?>