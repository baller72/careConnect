<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Gestion de la Facturation';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

// Get database connection
$pdo = getPDO();

// Fetch invoices from database
$stmt = $pdo->query("SELECT i.*, p.first_name, p.last_name FROM invoices i LEFT JOIN patients p ON i.patient_id = p.id ORDER BY i.invoice_date DESC LIMIT 10");
$invoices = $stmt->fetchAll();

// Fetch patients for filter dropdown
$stmt = $pdo->query("SELECT id, first_name, last_name FROM patients ORDER BY last_name, first_name");
$patients = $stmt->fetchAll();

// Calculate statistics
$stmt1 = $pdo->query("SELECT COUNT(*) as total_invoices FROM invoices WHERE MONTH(invoice_date) = MONTH(NOW()) AND YEAR(invoice_date) = YEAR(NOW())");
$monthly_invoices = $stmt1->fetchColumn();

$stmt2 = $pdo->query("SELECT COUNT(*) as paid_invoices FROM invoices WHERE status = 'paid'");
$paid_invoices = $stmt2->fetchColumn();

$stmt3 = $pdo->query("SELECT COUNT(*) as pending_invoices FROM invoices WHERE status = 'sent'");
$pending_invoices = $stmt3->fetchColumn();

$stmt4 = $pdo->query("SELECT COUNT(*) as overdue_invoices FROM invoices WHERE status = 'overdue'");
$overdue_invoices = $stmt4->fetchColumn();
?>

<!-- Billing Section -->
<div id="billing-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Gestion de la Facturation</h2>
        <p class="text-gray-600 mt-2">Gérez les factures, les paiements et la comptabilité</p>
    </div>

    <!-- Statistiques de facturation -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-file-invoice-dollar text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Factures ce mois</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $monthly_invoices; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Factures payées</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $paid_invoices; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">En attente</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $pending_invoices; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">En retard</p>
                    <p class="text-2xl font-semibold text-gray-900"><?php echo $overdue_invoices; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres de facturation -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select id="billingStatusFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les statuts</option>
                    <option value="draft">Brouillon</option>
                    <option value="sent">Envoyée</option>
                    <option value="paid">Payée</option>
                    <option value="overdue">En retard</option>
                    <option value="cancelled">Annulée</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                <input type="date" id="billingStartDateFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                <input type="date" id="billingEndDateFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                <select id="billingPatientFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les patients</option>
                    <?php foreach ($patients as $patient): ?>
                        <option value="<?php echo $patient['id']; ?>">
                            <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="flex justify-end mt-4">
            <button onclick="applyBillingFilters()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors mr-2">
                Appliquer
            </button>
            <button onclick="resetBillingFilters()"
                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Réinitialiser
            </button>
        </div>
    </div>

    <!-- Tableau des factures -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Factures</h3>
            <button onclick="openCreateInvoiceModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Nouvelle facture
            </button>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                N° Facture</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Patient</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Montant</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($invoice['first_name'] . ' ' . $invoice['last_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('d/m/Y', strtotime($invoice['invoice_date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo number_format($invoice['total_with_tax'], 2, ',', ' '); ?> €
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch ($invoice['status']) {
                                        case 'draft':
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = 'Brouillon';
                                            break;
                                        case 'sent':
                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                            $statusText = 'Envoyée';
                                            break;
                                        case 'paid':
                                            $statusClass = 'bg-green-100 text-green-800';
                                            $statusText = 'Payée';
                                            break;
                                        case 'overdue':
                                            $statusClass = 'bg-red-100 text-red-800';
                                            $statusText = 'En retard';
                                            break;
                                        case 'cancelled':
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = 'Annulée';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = ucfirst($invoice['status']);
                                    }
                                    ?>
                                    <span class="px-2 py-1 <?php echo $statusClass; ?> text-xs font-medium rounded-full">
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="viewInvoice(<?php echo $invoice['id']; ?>)"
                                        class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                                    <!-- <button onclick="editInvoice(<?php //echo $invoice['id']; ?>)"
                                        class="text-gray-600 hover:text-gray-900 mr-3">Modifier</button> -->
                                    <button onclick="downloadInvoice(<?php echo $invoice['id']; ?>)"
                                        class="text-purple-600 hover:text-purple-900">PDF</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Graphique des revenus -->
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Revenus mensuels</h3>
        <div class="h-64">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<!-- Create Invoice Modal -->
<div id="createInvoiceModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Créer une nouvelle facture</h3>
                <button onclick="closeModal('createInvoiceModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <form id="createInvoiceForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Patient *</label>
                        <select id="invoicePatient" name="patient_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez un patient</option>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['id']; ?>">
                                    <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de facture *</label>
                        <input type="date" id="invoiceDate" name="invoice_date" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance *</label>
                        <input type="date" id="dueDate" name="due_date" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Taux de TVA (%)</label>
                        <input type="number" id="taxRate" name="tax_rate" step="0.01" min="0" max="100" value="20.00"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description des services *</label>
                    <textarea id="servicesDescription" name="services_description" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Décrivez les services fournis..."></textarea>
                </div>
                
                <div class="mb-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Lignes de facture</h4>
                    <div id="invoiceLines">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-3 invoice-line">
                            <div class="md:col-span-5">
                                <input type="text" name="line_description[]" placeholder="Description"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <input type="number" name="quantity[]" placeholder="Qté" min="1" value="1"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <input type="number" name="unit_price[]" placeholder="Prix unit." step="0.01" min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <input type="number" name="total_line[]" placeholder="Total" step="0.01" min="0" readonly
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-100">
                            </div>
                            <div class="md:col-span-1">
                                <button type="button" onclick="removeInvoiceLine(this)"
                                    class="w-full h-full bg-red-100 text-red-600 rounded-md hover:bg-red-200 flex items-center justify-center">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="addInvoiceLine()"
                        class="text-blue-600 hover:text-blue-800 flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Ajouter une ligne
                    </button>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeModal('createInvoiceModal')"
                        class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Annuler
                    </button>
                    <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Créer la facture
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Invoice Modal -->
<div id="viewInvoiceModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Détails de la facture</h3>
                <button onclick="closeModal('viewInvoiceModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6" id="invoiceDetails">
            <!-- Invoice details will be loaded here via AJAX -->
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Enregistrer un paiement</h3>
                <button onclick="closeModal('paymentModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <form id="paymentForm">
                <input type="hidden" id="paymentInvoiceId" name="invoice_id">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Montant payé *</label>
                    <input type="number" id="amountPaid" name="amount_paid" step="0.01" min="0" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Méthode de paiement *</label>
                    <select id="paymentMethod" name="payment_method" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Sélectionnez une méthode</option>
                        <option value="cash">Espèces</option>
                        <option value="check">Chèque</option>
                        <option value="credit_card">Carte de crédit</option>
                        <option value="transfer">Virement</option>
                        <option value="insurance">Assurance</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Référence du paiement</label>
                    <input type="text" id="paymentReference" name="payment_reference"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de paiement *</label>
                    <input type="date" id="paymentDate" name="payment_date" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeModal('paymentModal')"
                        class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Annuler
                    </button>
                    <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        Enregistrer le paiement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Initialize revenue chart
    document.addEventListener('DOMContentLoaded', function () {
        // Set current date for invoice creation
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('invoiceDate').value = today;
        document.getElementById('dueDate').value = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
        document.getElementById('paymentDate').value = today;
        
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        window.revenueChart = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Juil', 'Août', 'Sep', 'Oct', 'Nov'],
                datasets: [{
                    label: 'Revenus (€)',
                    data: [3200, 3500, 3800, 4200, 4500],
                    backgroundColor: '#48bb78'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Revenus (€)'
                        }
                    }
                }
            }
        });
        
        // Add event listeners for invoice line calculations
        document.addEventListener('input', function(e) {
            if (e.target.name === 'quantity[]' || e.target.name === 'unit_price[]') {
                updateLineTotal(e.target.closest('.invoice-line'));
            }
        });
    });

    // Invoice line functions
    function addInvoiceLine() {
        const container = document.getElementById('invoiceLines');
        const line = document.createElement('div');
        line.className = 'grid grid-cols-1 md:grid-cols-12 gap-4 mb-3 invoice-line';
        line.innerHTML = `
            <div class="md:col-span-5">
                <input type="text" name="line_description[]" placeholder="Description"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <input type="number" name="quantity[]" placeholder="Qté" min="1" value="1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <input type="number" name="unit_price[]" placeholder="Prix unit." step="0.01" min="0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <input type="number" name="total_line[]" placeholder="Total" step="0.01" min="0" readonly
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-100">
            </div>
            <div class="md:col-span-1">
                <button type="button" onclick="removeInvoiceLine(this)"
                    class="w-full h-full bg-red-100 text-red-600 rounded-md hover:bg-red-200 flex items-center justify-center">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(line);
    }

    function removeInvoiceLine(button) {
        const line = button.closest('.invoice-line');
        if (document.querySelectorAll('.invoice-line').length > 1) {
            line.remove();
        } else {
            showNotification('Vous devez avoir au moins une ligne de facture', 'error');
        }
    }

    function updateLineTotal(lineElement) {
        const quantity = parseFloat(lineElement.querySelector('[name="quantity[]"]').value) || 0;
        const unitPrice = parseFloat(lineElement.querySelector('[name="unit_price[]"]').value) || 0;
        const total = quantity * unitPrice;
        lineElement.querySelector('[name="total_line[]"]').value = total.toFixed(2);
    }

    // Modal functions
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Billing functions
    function openCreateInvoiceModal() {
        document.getElementById('createInvoiceForm').reset();
        document.getElementById('invoiceDate').value = new Date().toISOString().split('T')[0];
        document.getElementById('dueDate').value = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
        openModal('createInvoiceModal');
    }

    function viewInvoice(invoiceId) {
        // In a real application, this would fetch invoice details from the server
        fetch('billing_ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_invoice&invoice_id=' + invoiceId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const amountDue = parseFloat(data.invoice.total_with_tax) - parseFloat(data.invoice.amount_paid);
                document.getElementById('invoiceDetails').innerHTML = `
                    <div class="mb-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Facture #${data.invoice.invoice_number}</h2>
                                <p class="text-gray-600">Date: ${formatDate(data.invoice.invoice_date)}</p>
                                <p class="text-gray-600">Échéance: ${formatDate(data.invoice.due_date)}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium ${
                                data.invoice.status === 'paid' ? 'bg-green-100 text-green-800' :
                                data.invoice.status === 'overdue' ? 'bg-red-100 text-red-800' :
                                data.invoice.status === 'sent' ? 'bg-yellow-100 text-yellow-800' :
                                'bg-gray-100 text-gray-800'
                            }">
                                ${getStatusText(data.invoice.status)}
                            </span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Patient</h3>
                            <p class="text-gray-700">${data.invoice.patient_name}</p>
                            <p class="text-gray-700">${data.invoice.patient_address || ''}</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Paiement</h3>
                            <p class="text-gray-700">Montant total: ${parseFloat(data.invoice.total_with_tax).toFixed(2)} €</p>
                            <p class="text-gray-700">Montant payé: ${parseFloat(data.invoice.amount_paid).toFixed(2)} €</p>
                            <p class="text-gray-700">Solde dû: ${amountDue.toFixed(2)} €</p>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Détails des services</h3>
                        <p class="text-gray-700 mb-4">${data.invoice.services_description}</p>
                        
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Quantité</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Prix unitaire</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                ${data.lines.map(line => `
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-900">${line.line_description}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900 text-right">${line.quantity}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900 text-right">${parseFloat(line.unit_price).toFixed(2)} €</td>
                                        <td class="px-4 py-2 text-sm text-gray-900 text-right">${parseFloat(line.total_line).toFixed(2)} €</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <button onclick="downloadInvoice(${invoiceId})"
                            class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="fas fa-file-pdf mr-2"></i>
                            Télécharger PDF
                        </button>
                        ${data.invoice.status !== 'paid' ? `
                            <button onclick="openPaymentModal(${invoiceId}, ${amountDue})"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-euro-sign mr-2"></i>
                                Enregistrer un paiement
                            </button>
                        ` : ''}
                    </div>
                `;
                openModal('viewInvoiceModal');
            } else {
                showNotification('Erreur lors du chargement de la facture: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors du chargement de la facture', 'error');
        });
    }

    function editInvoice(invoiceId) {
        showNotification(`Modifier la facture #${invoiceId}`, 'info');
    }

    function downloadInvoice(invoiceId) {
        showNotification(`Téléchargement de la facture #${invoiceId}`, 'success');
        // In a real application, this would generate and download a PDF
    }

    function openPaymentModal(invoiceId, amountDue) {
        document.getElementById('paymentInvoiceId').value = invoiceId;
        document.getElementById('amountPaid').value = amountDue.toFixed(2);
        document.getElementById('paymentDate').value = new Date().toISOString().split('T')[0];
        openModal('paymentModal');
    }

    function applyBillingFilters() {
        showNotification('Filtres de facturation appliqués', 'success');
    }

    function resetBillingFilters() {
        document.getElementById('billingStatusFilter').value = '';
        document.getElementById('billingStartDateFilter').value = '';
        document.getElementById('billingEndDateFilter').value = '';
        document.getElementById('billingPatientFilter').value = '';
        showNotification('Filtres de facturation réinitialisés', 'success');
    }

    // Helper functions
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR');
    }

    function getStatusText(status) {
        const statusMap = {
            'draft': 'Brouillon',
            'sent': 'Envoyée',
            'paid': 'Payée',
            'overdue': 'En retard',
            'cancelled': 'Annulée'
        };
        return statusMap[status] || status;
    }

    // Handle form submissions
    document.getElementById('createInvoiceForm').addEventListener('submit', function(e) {
        e.preventDefault();
        showNotification('Création de facture en cours...', 'info');
        
        // In a real application, this would send data to the server
        setTimeout(() => {
            closeModal('createInvoiceModal');
            showNotification('Facture créée avec succès!', 'success');
            // Refresh the page to show the new invoice
            window.location.reload();
        }, 1500);
    });

    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('action', 'record_payment');
        
        fetch('billing_ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeModal('paymentModal');
                showNotification('Paiement enregistré avec succès!', 'success');
                // Refresh the page to show the updated invoice status
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('Erreur: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors de l\'enregistrement du paiement', 'error');
        });
    });
</script>

<?php
include 'includes/footer.php';
?>