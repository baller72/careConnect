<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Gestion des Patients';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

$pdo = getPDO();

// Pagination variables
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5; // Number of patients per page
$offset = ($page - 1) * $limit;

// Build the query with filters
$whereClause = "WHERE 1=1";
$params = [];

// Apply filters if they exist
if (!empty($_GET['search'])) {
    $search = $_GET['search'];
    $whereClause .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $whereClause .= " AND status = ?";
    $params[] = $status;
}

if (!empty($_GET['specialty'])) {
    // We'll need to join with appointments to get specialty
    $specialty = $_GET['specialty'];
    // For simplicity, we'll filter by known_allergies which currently shows specialty in the UI
    $whereClause .= " AND known_allergies = ?";
    $params[] = $specialty;
}

if (!empty($_GET['date'])) {
    $date = $_GET['date'];
    $whereClause .= " AND DATE(created_at) = ?";
    $params[] = $date;
}

// Get total count for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) FROM patients $whereClause");
$stmt->execute($params);
$total_patients = $stmt->fetchColumn();

// Get patients with pagination
$stmt = $pdo->prepare("SELECT * FROM patients $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?");
$params[] = $limit;
$params[] = $offset;
$stmt->execute($params);
$patients = $stmt->fetchAll();

// Get statistics
$stmt1 = $pdo->query("SELECT COUNT(*) AS total_patients FROM patients");
$total_patients_all = $stmt1->fetchColumn();

$stmt2 = $pdo->query("SELECT COUNT(*) AS total_active FROM patients WHERE status = 'active'");
$total_active = $stmt2->fetchColumn();

$stmt3 = $pdo->query("SELECT COUNT(*) AS total_newers FROM patients WHERE MONTH(created_at) = MONTH(NOW())");
$newers_patients = $stmt3->fetchColumn();

$stmt4 = $pdo->query("SELECT COUNT(*) AS total_contuners FROM treatment_sessions ts INNER JOIN patients p ON ts.patient_id = p.id WHERE ts.session_status = 'scheduled'");
$continuers_patients = $stmt4->fetchColumn();

// Fetch recent patients (last 5 created)
$stmt = $pdo->prepare("SELECT * FROM patients ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_patients = $stmt->fetchAll();

// Fetch upcoming reminders (next 5 from notes_reminders table)
$stmt = $pdo->prepare("SELECT nr.*, p.first_name, p.last_name FROM notes_reminders nr LEFT JOIN patients p ON nr.patient_id = p.id WHERE nr.due_date >= NOW() ORDER BY nr.due_date ASC LIMIT 5");
$stmt->execute();
$upcoming_reminders = $stmt->fetchAll();

// Calculate total pages
$total_pages = ceil($total_patients / $limit);
?>

<!-- Patients Section -->
<div id="patients-section" class="fade-in">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Gestion des Patients</h2>
            <button onclick="openAddPatientModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Nouveau Patient
            </button>
        </div>
        <p class="text-gray-600 mt-2">Gérez le dossier de vos patients et leurs informations médicales
        </p>
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                <input type="text" id="patientSearch" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Nom, prénom, email...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select id="patientStatusFilter" name="status"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les statuts</option>
                    <option value="active" <?= (($_GET['status'] ?? '') == 'active') ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= (($_GET['status'] ?? '') == 'inactive') ? 'selected' : '' ?>>Inactif</option>
                    <option value="completed" <?= (($_GET['status'] ?? '') == 'completed') ? 'selected' : '' ?>>Terminé</option>
                    <option value="transferred" <?= (($_GET['status'] ?? '') == 'transferred') ? 'selected' : '' ?>>Transféré</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Spécialité</label>
                <select id="patientSpecialtyFilter" name="specialty"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Toutes spécialités</option>
                    <option value="rhumatologie" <?= (($_GET['specialty'] ?? '') == 'rhumatologie') ? 'selected' : '' ?>>Rhumatologie</option>
                    <option value="neuro-adulte" <?= (($_GET['specialty'] ?? '') == 'neuro-adulte') ? 'selected' : '' ?>>Neuro Adulte</option>
                    <option value="neuro-enfant" <?= (($_GET['specialty'] ?? '') == 'neuro-enfant') ? 'selected' : '' ?>>Neuro Enfant</option>
                    <option value="cardio-respiratoire" <?= (($_GET['specialty'] ?? '') == 'cardio-respiratoire') ? 'selected' : '' ?>>Cardio-Respiratoire</option>
                    <option value="perineale" <?= (($_GET['specialty'] ?? '') == 'perineale') ? 'selected' : '' ?>>Périnéale</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date d'inscription</label>
                <input type="date" id="patientDateFilter" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end">
                <div class="flex flex-row space-x-2">
                    <button onclick="applyPatientFilters()"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Appliquer
                    </button>
                    <button onclick="resetPatientFilters()"
                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques patients -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Patients totaux</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $total_patients_all; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-user-check text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Patients actifs</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $total_active; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-calendar-plus text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Nouveaux ce mois</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $newers_patients; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-stethoscope text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">En traitement</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $continuers_patients; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des patients -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">Liste des Patients</h3>
            <div class="flex space-x-2">
                <button onclick="exportPatientsToPDF()"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center">
                    <i class="fas fa-file-pdf mr-2"></i>
                    Exporter PDF
                </button>
                <button onclick="refreshPatients()"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Actualiser
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox"
                                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Patient</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contact</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Specialité</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Dernière visite</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach($patients as $patient): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox"
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div
                                                class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium">
                                                <?= htmlspecialchars($patient['first_name'][0] . $patient['last_name'][0]); ?>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></div>
                                            <div class="text-sm text-gray-500"><?= date('Y') - date('Y', strtotime($patient['birth_date'])) ?> ans · <?= $patient['gender'] == 'female' ? 'Femme' : 'Homme'; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?= htmlspecialchars($patient['email']); ?></div>
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($patient['phone']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full"><?= htmlspecialchars($patient['known_allergies']); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch ($patient['status']) {
                                        case 'active':
                                            $statusClass = 'bg-green-100 text-green-800';
                                            $statusText = 'Actif';
                                            break;
                                        case 'inactive':
                                            $statusClass = 'bg-yellow-100 text-yellow-800';
                                            $statusText = 'Inactif';
                                            break;
                                        case 'completed':
                                            $statusClass = 'bg-blue-100 text-blue-800';
                                            $statusText = 'Terminé';
                                            break;
                                        case 'transferred':
                                            $statusClass = 'bg-purple-100 text-purple-800';
                                            $statusText = 'Transféré';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-100 text-gray-800';
                                            $statusText = $patient['status'];
                                    }
                                    ?>
                                    <span
                                        class="px-2 py-1 <?= $statusClass ?> text-xs font-medium rounded-full"><?= htmlspecialchars($statusText); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= date('d/m/Y', strtotime($patient['updated_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="openViewPatientModal(<?= $patient['id']; ?>)"
                                            class="text-blue-600 hover:text-blue-900"
                                            title="Voir le dossier">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="openEditPatientModal(<?= $patient['id']; ?>)"
                                            class="text-gray-600 hover:text-gray-900" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="viewPatientAppointments(<?= $patient['id']; ?>)"
                                            class="text-purple-600 hover:text-purple-900"
                                            title="Rendez-vous">
                                            <i class="fas fa-calendar-alt"></i>
                                        </button>
                                        <button onclick="patientDocuments(<?= $patient['id']; ?>)"
                                            class="text-green-600 hover:text-green-900" title="Documents">
                                            <i class="fas fa-folder"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach;?>
                        <?php if (empty($patients)): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Aucun patient trouvé
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Affichage de <span class="font-medium"><?= min(1, $total_patients); ?></span> à <span class="font-medium"><?= min($limit, $total_patients); ?></span>
                    sur <span class="font-medium"><?= $total_patients; ?></span> patients
                </div>
                <div class="flex space-x-2">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>&<?= http_build_query(array_filter($_GET)); ?>"
                            class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Précédent
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <a href="?page=<?= $i ?>&<?= http_build_query(array_filter($_GET)); ?>"
                            class="px-3 py-1 border <?= $i == $page ? 'border-blue-500 bg-blue-50 text-blue-600' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' ?> rounded-md text-sm font-medium">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?>&<?= http_build_query(array_filter($_GET)); ?>"
                            class="px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            Suivant
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Vue rapide des patients récents -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Patients Récents</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php if (!empty($recent_patients)): ?>
                        <?php foreach ($recent_patients as $patient): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div
                                        class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-medium mr-3">
                                        <?= htmlspecialchars($patient['first_name'][0] . $patient['last_name'][0]); ?>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></p>
                                        <p class="text-sm text-gray-600">Nouveau • <?= htmlspecialchars($patient['known_allergies']); ?></p>
                                    </div>
                                </div>
                                <span class="text-sm font-medium text-blue-600">
                                    <?php
                                    $createdDate = new DateTime($patient['created_at']);
                                    $now = new DateTime();
                                    $interval = $now->diff($createdDate);
                                    
                                    if ($interval->days == 0) {
                                        echo "Aujourd'hui";
                                    } elseif ($interval->days == 1) {
                                        echo "Hier";
                                    } else {
                                        echo $createdDate->format('d M');
                                    }
                                    ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Aucun patient récent</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Prochains Rappels</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php if (!empty($upcoming_reminders)): ?>
                        <?php foreach ($upcoming_reminders as $reminder): ?>
                            <?php
                            $borderClass = '';
                            $bgClass = '';
                            $textClass = '';
                            $reminderDate = new DateTime($reminder['due_date']);
                            $now = new DateTime();
                            $interval = $reminderDate->diff($now);
                            $daysUntil = $interval->days * ($reminderDate > $now ? 1 : -1);
                            
                            if ($daysUntil < 0) {
                                // Overdue
                                $borderClass = 'border-l-4 border-red-400';
                                $bgClass = 'bg-red-50';
                                $textClass = 'text-red-600';
                            } elseif ($daysUntil == 0) {
                                // Today
                                $borderClass = 'border-l-4 border-blue-400';
                                $bgClass = 'bg-blue-50';
                                $textClass = 'text-blue-600';
                            } elseif ($daysUntil <= 3) {
                                // Within 3 days
                                $borderClass = 'border-l-4 border-yellow-400';
                                $bgClass = 'bg-yellow-50';
                                $textClass = 'text-yellow-600';
                            } else {
                                // More than 3 days
                                $borderClass = 'border-l-4 border-green-400';
                                $bgClass = 'bg-green-50';
                                $textClass = 'text-green-600';
                            }
                            ?>
                            <div class="flex items-center justify-between p-3 <?= $bgClass ?> rounded-lg <?= $borderClass ?>">
                                <div>
                                    <p class="font-medium text-gray-900"><?= htmlspecialchars($reminder['title']); ?></p>
                                    <p class="text-sm text-gray-600">
                                        <?= htmlspecialchars($reminder['first_name'] . ' ' . $reminder['last_name']); ?> - 
                                        <?= htmlspecialchars(substr($reminder['content'], 0, 30)) ?><?= strlen($reminder['content']) > 30 ? '...' : '' ?>
                                    </p>
                                </div>
                                <span class="text-sm font-medium <?= $textClass ?>">
                                    <?php
                                    if ($daysUntil < 0) {
                                        echo "En retard";
                                    } elseif ($daysUntil == 0) {
                                        echo "Aujourd'hui";
                                    } elseif ($daysUntil == 1) {
                                        echo "Demain";
                                    } else {
                                        echo $reminderDate->format('d M');
                                    }
                                    ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Aucun rappel prévu</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Patient Modal -->
    <div id="patientModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-screen overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 id="patientModalTitle" class="text-xl font-semibold text-gray-800">Gestion du patient</h3>
                    <button onclick="closeModal('patientModal')" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <form id="patientForm">
                    <input type="hidden" id="patientId" name="patientId">
                    
                    <!-- Informations de base -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Informations de base</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prénom *</label>
                                <input type="text" id="firstName" name="firstName" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                                <input type="text" id="lastName" name="lastName" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date de naissance *</label>
                                <input type="date" id="birthDate" name="birthDate" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Genre *</label>
                                <select id="gender" name="gender" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Sélectionnez</option>
                                    <option value="male">Homme</option>
                                    <option value="female">Femme</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Coordonnées -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Coordonnées</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" id="email" name="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <input type="text" id="phone" name="phone"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                <input type="text" id="address" name="address"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                                <input type="text" id="city" name="city"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <!-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Code postal</label>
                                <input type="text" id="postalCode" name="postalCode"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div> -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pays</label>
                                <input type="text" id="country" name="country"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations administratives -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Informations administratives</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de la Carte Nationale d'identité</label>
                                <input type="text" id="socialSecurityNumber" name="socialSecurityNumber"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Occupation</label>
                                <input type="text" id="occupation" name="occupation"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Situation familiale</label>
                                <select id="familySituation" name="familySituation"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Sélectionnez</option>
                                    <option value="single">Célibataire</option>
                                    <option value="married">Marié(e)</option>
                                    <option value="divorced">Divorcé(e)</option>
                                    <option value="widowed">Veuf(ve)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre d'enfants</label>
                                <input type="number" id="childrenCount" name="childrenCount" min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Médecin référent -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Médecin référent</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom du médecin</label>
                                <input type="text" id="referringDoctor" name="referringDoctor"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Contact</label>
                                <input type="text" id="doctorContact" name="doctorContact"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Assurance -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Assurance</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Compagnie d'assurance</label>
                                <input type="text" id="insuranceCompany" name="insuranceCompany"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Numéro d'assurance</label>
                                <input type="text" id="insuranceNumber" name="insuranceNumber"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations médicales -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Informations médicales</h4>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Antécédents médicaux</label>
                                <textarea id="medicalHistory" name="medicalHistory" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Médicaments actuels</label>
                                <textarea id="currentMedications" name="currentMedications" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Allergies connues</label>
                                <textarea id="knownAllergies" name="knownAllergies" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Habitudes de vie</label>
                                <textarea id="lifestyleHabits" name="lifestyleHabits" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Motif de consultation initial</label>
                                <textarea id="initialComplaint" name="initialComplaint" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Statut -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Statut</h4>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut du patient</label>
                            <select id="status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="active">Actif</option>
                                <option value="inactive">Inactif</option>
                                <option value="completed">Terminé</option>
                                <option value="transferred">Transféré</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between">
                <div>
                    <button id="deletePatientBtn" onclick="deletePatient()" 
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors hidden">
                        <i class="fas fa-trash mr-2"></i>Supprimer
                    </button>
                </div>
                <div class="space-x-2">
                    <button id="closePatientBtn" onclick="closeModal('patientModal')"
                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                        Fermer
                    </button>
                    <button id="editPatientBtn" onclick="setFormMode('edit')" 
                        class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition-colors hidden">
                        <i class="fas fa-edit mr-2"></i>Modifier
                    </button>
                    <button id="savePatientBtn" onclick="savePatient()"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/patient_functions.js"></script>
<script>
    // Override the existing functions with our new modal functions
    function openPatientModal() {
        openAddPatientModal();
    }

    function viewPatient(patientId) {
        openViewPatientModal(patientId);
    }

    function editPatient(patientId) {
        openEditPatientModal(patientId);
    }

    function patientAppointments(patientId) {
        viewPatientAppointments(patientId);
    }

    function patientDocuments(patientId) {
        showNotification(`Voir les documents du patient #${patientId}`, 'info');
    }

    function applyPatientFilters() {
        const search = document.getElementById('patientSearch').value;
        const status = document.getElementById('patientStatusFilter').value;
        const specialty = document.getElementById('patientSpecialtyFilter').value;
        const date = document.getElementById('patientDateFilter').value;
        
        let url = window.location.pathname + '?';
        const params = [];
        
        if (search) params.push('search=' + encodeURIComponent(search));
        if (status) params.push('status=' + encodeURIComponent(status));
        if (specialty) params.push('specialty=' + encodeURIComponent(specialty));
        if (date) params.push('date=' + encodeURIComponent(date));
        
        window.location.href = url + params.join('&');
    }

    function resetPatientFilters() {
        document.getElementById('patientSearch').value = '';
        document.getElementById('patientStatusFilter').value = '';
        document.getElementById('patientSpecialtyFilter').value = '';
        document.getElementById('patientDateFilter').value = '';
        window.location.href = window.location.pathname;
    }

    function exportPatientsToPDF() {
        showNotification('Export PDF en cours...', 'info');
        // In a real implementation, this would generate a PDF
        setTimeout(() => {
            showNotification('Liste des patients exportée en PDF avec succès!', 'success');
        }, 1500);
    }

    function refreshPatients() {
        window.location.reload();
        showNotification('Liste des patients actualisée', 'success');
    }
</script>

<?php
include 'includes/footer.php';
?>