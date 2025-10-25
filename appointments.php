<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Gestion des Rendez-vous';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

$pdo = getPDO();

// Get current week start date (Monday)
$weekStartDate = isset($_GET['week_start']) ? $_GET['week_start'] : date('Y-m-d', strtotime('monday this week'));
$weekStart = new DateTime($weekStartDate);
$weekEnd = clone $weekStart;
$weekEnd->modify('+6 days');

// Pagination variables
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Number of appointments per page
$offset = ($page - 1) * $limit;

// Build the query with filters
$whereClause = "WHERE a.appointment_date BETWEEN ? AND ?";
$params = [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')];

// Apply filters if they exist
if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $whereClause .= " AND a.status = ?";
    $params[] = $status;
}

if (!empty($_GET['specialty'])) {
    $specialty = $_GET['specialty'];
    $whereClause .= " AND a.specialization = ?";
    $params[] = $specialty;
}

// Get total count for pagination
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments a $whereClause");
$stmt->execute($params);
$total_appointments = $stmt->fetchColumn();

// Get appointments with pagination
$stmt = $pdo->prepare("SELECT a.*, p.first_name, p.last_name FROM appointments a LEFT JOIN patients p ON a.patient_id = p.id $whereClause ORDER BY a.appointment_date ASC, a.start_time ASC LIMIT ? OFFSET ?");
$params[] = $limit;
$params[] = $offset;
$stmt->execute($params);
$appointments = $stmt->fetchAll();

// Get statistics
$stmt1 = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()");
$stmt1->execute();
$today_appointments = $stmt1->fetchColumn();

$stmt2 = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date BETWEEN ? AND ?");
$weekStartStr = $weekStart->format('Y-m-d');
$weekEndStr = $weekEnd->format('Y-m-d');
$stmt2->execute([$weekStartStr, $weekEndStr]);
$week_appointments = $stmt2->fetchColumn();

$stmt3 = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE status = 'scheduled'");
$stmt3->execute();
$pending_appointments = $stmt3->fetchColumn();

$stmt4 = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE status = 'cancelled'");
$stmt4->execute();
$cancelled_appointments = $stmt4->fetchColumn();

// Fetch upcoming appointments (next 5)
$stmt = $pdo->prepare("SELECT a.*, p.first_name, p.last_name FROM appointments a LEFT JOIN patients p ON a.patient_id = p.id WHERE a.appointment_date >= CURDATE() ORDER BY a.appointment_date ASC, a.start_time ASC LIMIT 5");
$stmt->execute();
$upcoming_appointments = $stmt->fetchAll();

// Fetch upcoming reminders (next 5 from notes_reminders table)
$stmt = $pdo->prepare("SELECT nr.*, p.first_name, p.last_name FROM notes_reminders nr LEFT JOIN patients p ON nr.patient_id = p.id WHERE nr.due_date >= NOW() AND nr.note_type = 'reminder' ORDER BY nr.due_date ASC LIMIT 5");
$stmt->execute();
$upcoming_reminders = $stmt->fetchAll();

// Fetch therapist availability for next 7 days
$stmt = $pdo->prepare("SELECT * FROM therapist_availability WHERE user_id = ? ORDER BY FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')");
$stmt->execute([$_SESSION['user_id']]);
$availability = $stmt->fetchAll();

// Group availability by day
$availabilityByDay = [];
foreach ($availability as $slot) {
    $availabilityByDay[$slot['day_of_week']][] = $slot;
}

// Calculate total pages
$total_pages = ceil($total_appointments / $limit);

// Generate days for the week view
$days = [];
for ($i = 0; $i < 7; $i++) {
    $day = clone $weekStart;
    $day->modify("+$i days");
    $days[] = $day;
}

// Function to format day names in French
function formatDayName($date) {
    $days = [
        'Monday' => 'Lun',
        'Tuesday' => 'Mar',
        'Wednesday' => 'Mer',
        'Thursday' => 'Jeu',
        'Friday' => 'Ven',
        'Saturday' => 'Sam',
        'Sunday' => 'Dim'
    ];
    return $days[$date->format('l')] ?? $date->format('D');
}

// Function to format full day names in French
function formatFullDayName($date) {
    $days = [
        'Monday' => 'Lundi',
        'Tuesday' => 'Mardi',
        'Wednesday' => 'Mercredi',
        'Thursday' => 'Jeudi',
        'Friday' => 'Vendredi',
        'Saturday' => 'Samedi',
        'Sunday' => 'Dimanche'
    ];
    return $days[$date->format('l')] ?? $date->format('l');
}

// Function to format month names in French
function formatMonthName($date) {
    $months = [
        'January' => 'Jan',
        'February' => 'Fév',
        'March' => 'Mar',
        'April' => 'Avr',
        'May' => 'Mai',
        'June' => 'Jui',
        'July' => 'Juil',
        'August' => 'Aoû',
        'September' => 'Sep',
        'October' => 'Oct',
        'November' => 'Nov',
        'December' => 'Déc'
    ];
    return $months[$date->format('F')] ?? $date->format('M');
}

// Function to format full month names in French
function formatFullMonthName($date) {
    $months = [
        'January' => 'janvier',
        'February' => 'février',
        'March' => 'mars',
        'April' => 'avril',
        'May' => 'mai',
        'June' => 'juin',
        'July' => 'juillet',
        'August' => 'août',
        'September' => 'septembre',
        'October' => 'octobre',
        'November' => 'novembre',
        'December' => 'décembre'
    ];
    return $months[$date->format('F')] ?? $date->format('F');
}

// Fetch all patients for the appointment form
$stmt = $pdo->query("SELECT id, first_name, last_name FROM patients WHERE status = 'active' ORDER BY last_name, first_name");
$patients = $stmt->fetchAll();

// Fetch appointment types for the form
$appointment_types = [
    'initial_evaluation' => 'Évaluation initiale',
    'follow_up' => 'Suivi',
    'treatment_session' => 'Séance de traitement',
    're_evaluation' => 'Réévaluation',
    'emergency' => 'Urgence',
    'consultation' => 'Consultation'
];

// Fetch specializations for the form
$specializations = [
    'rhumatologie' => 'Rhumatologie',
    'neuro_adulte' => 'Neuro Adulte',
    'neuro_enfant' => 'Neuro Enfant',
    'cardio_respiratoire' => 'Cardio-Respiratoire',
    'perineale' => 'Périnéale',
    'autres' => 'Autres'
];

// Fetch statuses for the form
$statuses = [
    'scheduled' => 'En attente',
    'confirmed' => 'Confirmé',
    'in_progress' => 'En cours',
    'completed' => 'Terminé',
    'cancelled' => 'Annulé',
    'no_show' => 'Absent'
];
?>

<!-- Appointments Section -->
<div id="appointments-section" class="fade-in">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Gestion des Rendez-vous</h2>
            <button onclick="openAppointmentModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Nouveau RDV
            </button>
        </div>
        <p class="text-gray-600 mt-2">Planifiez et gérez les rendez-vous de vos patients</p>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-calendar-day text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">RDV Aujourd'hui</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $today_appointments; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-calendar-week text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Cette semaine</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $week_appointments; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-user-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">En attente</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $pending_appointments; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-times-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Annulés</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $cancelled_appointments; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et vue calendrier/semaine -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <!-- Navigation calendrier -->
                <div class="flex items-center space-x-4 mb-4 md:mb-0">
                    <a href="?week_start=<?= $weekStart->modify('-7 days')->format('Y-m-d') ?>" class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <h3 class="text-lg font-semibold text-gray-800">Semaine du <?= $weekStart->modify('+7 days')->format('d M Y') ?></h3>
                    <a href="?week_start=<?= $weekStart->modify('+7 days')->format('Y-m-d') ?>" class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="?week_start=<?= date('Y-m-d', strtotime('monday this week')) ?>" class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Aujourd'hui
                    </a>
                </div>

                <!-- Vue et filtres -->
                <div class="flex items-center space-x-4">
                    <select
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option>Vue Semaine</option>
                        <option>Vue Jour</option>
                        <option>Vue Mois</option>
                        <option>Vue Liste</option>
                    </select>

                    <select id="appointmentStatusFilter" onchange="applyFilters()"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Tous les statuts</option>
                        <option value="scheduled" <?= (($_GET['status'] ?? '') == 'scheduled') ? 'selected' : '' ?>>En attente</option>
                        <option value="confirmed" <?= (($_GET['status'] ?? '') == 'confirmed') ? 'selected' : '' ?>>Confirmé</option>
                        <option value="in_progress" <?= (($_GET['status'] ?? '') == 'in_progress') ? 'selected' : '' ?>>En cours</option>
                        <option value="completed" <?= (($_GET['status'] ?? '') == 'completed') ? 'selected' : '' ?>>Terminé</option>
                        <option value="cancelled" <?= (($_GET['status'] ?? '') == 'cancelled') ? 'selected' : '' ?>>Annulé</option>
                        <option value="no_show" <?= (($_GET['status'] ?? '') == 'no_show') ? 'selected' : '' ?>>Absent</option>
                    </select>
                    
                    <select id="appointmentSpecialtyFilter" onchange="applyFilters()"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Toutes spécialités</option>
                        <option value="rhumatologie" <?= (($_GET['specialty'] ?? '') == 'rhumatologie') ? 'selected' : '' ?>>Rhumatologie</option>
                        <option value="neuro_adulte" <?= (($_GET['specialty'] ?? '') == 'neuro_adulte') ? 'selected' : '' ?>>Neuro Adulte</option>
                        <option value="neuro_enfant" <?= (($_GET['specialty'] ?? '') == 'neuro_enfant') ? 'selected' : '' ?>>Neuro Enfant</option>
                        <option value="cardio_respiratoire" <?= (($_GET['specialty'] ?? '') == 'cardio_respiratoire') ? 'selected' : '' ?>>Cardio-Respiratoire</option>
                        <option value="perineale" <?= (($_GET['specialty'] ?? '') == 'perineale') ? 'selected' : '' ?>>Périnéale</option>
                        <option value="autres" <?= (($_GET['specialty'] ?? '') == 'autres') ? 'selected' : '' ?>>Autres</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- En-têtes des jours -->
        <div class="p-4 border-b border-gray-200">
            <div class="grid grid-cols-7 gap-2 text-center">
                <?php foreach ($days as $day): ?>
                    <div class="p-2 <?= ($day->format('Y-m-d') == date('Y-m-d')) ? 'bg-blue-50 rounded-lg' : '' ?>">
                        <div class="text-sm font-medium text-gray-500"><?= formatDayName($day) ?></div>
                        <div class="text-sm font-medium <?= ($day->format('Y-m-d') == date('Y-m-d')) ? 'text-blue-600' : 'text-gray-900' ?>"><?= $day->format('d') ?></div>
                        <?php if ($day->format('Y-m-d') == date('Y-m-d')): ?>
                            <div class="text-xs text-blue-500">Aujourd'hui</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Grille des créneaux horaires -->
        <div class="p-4">
            <div class="grid grid-cols-7 gap-2">
                <?php foreach ($days as $index => $day): ?>
                    <div class="min-h-32 space-y-2">
                        <?php 
                        // Filter appointments for this day
                        $dayAppointments = array_filter($appointments, function($apt) use ($day) {
                            return $apt['appointment_date'] == $day->format('Y-m-d');
                        });
                        
                        if (!empty($dayAppointments)) {
                            foreach ($dayAppointments as $appointment) {
                                $statusClass = '';
                                $statusText = '';
                                switch ($appointment['status']) {
                                    case 'scheduled':
                                        $statusClass = 'bg-yellow-100 border-yellow-200 text-yellow-800';
                                        $statusText = 'En attente';
                                        break;
                                    case 'confirmed':
                                        $statusClass = 'bg-green-100 border-green-200 text-green-800';
                                        $statusText = 'Confirmé';
                                        break;
                                    case 'in_progress':
                                        $statusClass = 'bg-blue-100 border-blue-200 text-blue-800';
                                        $statusText = 'En cours';
                                        break;
                                    case 'completed':
                                        $statusClass = 'bg-purple-100 border-purple-200 text-purple-800';
                                        $statusText = 'Terminé';
                                        break;
                                    case 'cancelled':
                                        $statusClass = 'bg-red-100 border-red-200 text-red-800';
                                        $statusText = 'Annulé';
                                        break;
                                    case 'no_show':
                                        $statusClass = 'bg-gray-100 border-gray-200 text-gray-800';
                                        $statusText = 'Absent';
                                        break;
                                }
                                ?>
                                <div class="<?= $statusClass ?> border rounded-lg p-3 cursor-pointer hover:opacity-90 transition-opacity"
                                    onclick="viewAppointment(<?= $appointment['id'] ?>)">
                                    <div class="flex justify-between items-start">
                                        <span class="text-xs font-medium"><?= date('H:i', strtotime($appointment['start_time'])) ?></span>
                                        <span class="px-1 py-0.5 bg-gray-500 text-white text-xs rounded"><?= $statusText ?></span>
                                    </div>
                                    <p class="text-sm font-medium mt-1"><?= htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']) ?></p>
                                    <p class="text-xs"><?= htmlspecialchars(str_replace('_', ' ', $appointment['specialization'])) ?></p>
                                </div>
                            <?php }
                        } else {
                            // Show availability slots
                            $dayOfWeek = strtolower($day->format('l'));
                            if (isset($availabilityByDay[$dayOfWeek])) {
                                foreach ($availabilityByDay[$dayOfWeek] as $slot) {
                                    ?>
                                    <div class="bg-gray-100 border border-gray-200 rounded-lg p-2 text-center">
                                        <span class="text-xs text-gray-600"><?= date('H:i', strtotime($slot['start_time'])) ?> - <?= date('H:i', strtotime($slot['end_time'])) ?></span>
                                    </div>
                                    <?php
                                }
                            } else {
                                ?>
                                <div class="text-center text-gray-400 text-sm py-4">
                                    <i class="fas fa-times-circle text-lg mb-1"></i>
                                    <p>Fermé</p>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Liste des rendez-vous à venir -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Rendez-vous à venir</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Patient</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date & Heure</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Durée</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($upcoming_appointments)): ?>
                            <?php foreach($upcoming_appointments as $appointment): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-medium">
                                                <?= htmlspecialchars(substr($appointment['first_name'], 0, 1) . substr($appointment['last_name'], 0, 1)); ?>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?= htmlspecialchars(str_replace('_', ' ', $appointment['specialization'])); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?= formatDayName(new DateTime($appointment['appointment_date'])) ?> <?= $day->format('d') ?> <?= formatMonthName(new DateTime($appointment['appointment_date'])) ?>, <?= date('H:i', strtotime($appointment['start_time'])); ?></div>
                                        <div class="text-sm text-gray-500">
                                            <?php
                                            $appointmentDate = new DateTime($appointment['appointment_date'] . ' ' . $appointment['start_time']);
                                            $now = new DateTime();
                                            $interval = $appointmentDate->diff($now);
                                            if ($appointmentDate > $now) {
                                                if ($interval->days == 0) {
                                                    echo "Aujourd'hui";
                                                } elseif ($interval->days == 1) {
                                                    echo "Demain";
                                                } else {
                                                    echo "Dans " . $interval->days . " jours";
                                                }
                                            } else {
                                                echo "Passé";
                                            }
                                            ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars(str_replace('_', ' ', $appointment['appointment_type'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $appointment['duration_minutes']; ?> min</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                        $statusClass = '';
                                        $statusText = '';
                                        switch ($appointment['status']) {
                                            case 'scheduled':
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                $statusText = 'En attente';
                                                break;
                                            case 'confirmed':
                                                $statusClass = 'bg-green-100 text-green-800';
                                                $statusText = 'Confirmé';
                                                break;
                                            case 'in_progress':
                                                $statusClass = 'bg-blue-100 text-blue-800';
                                                $statusText = 'En cours';
                                                break;
                                            case 'completed':
                                                $statusClass = 'bg-purple-100 text-purple-800';
                                                $statusText = 'Terminé';
                                                break;
                                            case 'cancelled':
                                                $statusClass = 'bg-red-100 text-red-800';
                                                $statusText = 'Annulé';
                                                break;
                                            case 'no_show':
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                $statusText = 'Absent';
                                                break;
                                        }
                                        ?>
                                        <span class="px-2 py-1 <?= $statusClass ?> text-xs font-medium rounded-full"><?= htmlspecialchars($statusText); ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button onclick="confirmAppointment(<?= $appointment['id'] ?>)"
                                                class="text-green-600 hover:text-green-900" title="Confirmer">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button onclick="editAppointment(<?= $appointment['id'] ?>)"
                                                class="text-blue-600 hover:text-blue-900" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="cancelAppointment(<?= $appointment['id'] ?>)"
                                                class="text-red-600 hover:text-red-900" title="Annuler">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Aucun rendez-vous à venir
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Affichage de <span class="font-medium"><?= min(1, $total_appointments); ?></span> à <span class="font-medium"><?= min($limit, $total_appointments); ?></span>
                    sur <span class="font-medium"><?= $total_appointments; ?></span> rendez-vous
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

    <!-- Rappels et notifications -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Rappels à envoyer</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php if (!empty($upcoming_reminders)): ?>
                        <?php foreach ($upcoming_reminders as $reminder): ?>
                            <div class="flex items-center justify-between p-3 <?= $reminder['priority'] == 'high' ? 'bg-red-50' : ($reminder['priority'] == 'medium' ? 'bg-yellow-50' : 'bg-blue-50') ?> rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900"><?= htmlspecialchars($reminder['title']); ?></p>
                                    <p class="text-sm text-gray-600">
                                        <?= htmlspecialchars($reminder['first_name'] . ' ' . $reminder['last_name']); ?> - 
                                        <?= date('d/m/Y H:i', strtotime($reminder['due_date'])); ?>
                                    </p>
                                </div>
                                <button onclick="sendReminder(<?= $reminder['id'] ?>)"
                                    class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                    Envoyer
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Aucun rappel à envoyer</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Disponibilités</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php 
                    // Get next 7 days
                    $nextDays = [];
                    for ($i = 0; $i < 7; $i++) {
                        $day = new DateTime();
                        $day->modify("+$i days");
                        $nextDays[] = $day;
                    }
                    
                    foreach ($nextDays as $day): 
                        $dayOfWeek = strtolower($day->format('l'));
                        $slots = isset($availabilityByDay[$dayOfWeek]) ? $availabilityByDay[$dayOfWeek] : [];
                        $availableSlots = count($slots);
                    ?>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900"><?= formatFullDayName($day) ?> <?= $day->format('d') ?> <?= formatFullMonthName($day) ?></p>
                                <p class="text-sm text-gray-600">
                                    <?= $availableSlots > 0 ? "$availableSlots créneau" . ($availableSlots > 1 ? 'x' : '') . " disponible" . ($availableSlots > 1 ? 's' : '') : 'Aucun créneau disponible' ?>
                                </p>
                            </div>
                            <button onclick="viewAvailability('<?= $day->format('Y-m-d') ?>')"
                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                <?= $availableSlots > 0 ? 'Voir' : 'Ajouter' ?>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-200">
                    <button onclick="manageAvailability()"
                        class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                        Gérer les disponibilités
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function calculateAge(birthDate) {
        const today = new Date();
        const birth = new Date(birthDate);

        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        const dayDiff = today.getDate() - birth.getDate();

        // Adjust if the birthday hasn't occurred yet this year
        if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
            age--;
        }

        return age;
    }

    // Appointment management functions
    function openAppointmentModal() {
        document.getElementById('appointmentModalTitle').textContent = 'Nouveau Rendez-vous';
        document.getElementById('appointmentForm').reset();
        document.getElementById('appointmentId').value = '';
        openModal('appointmentModal');
    }

    function viewAppointment(appointmentId) {
        fetch('appointment_ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_appointment&appointment_id=' + appointmentId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const appointment = data.appointment;
                
                // Populate the view modal with appointment details
                document.getElementById('viewAppointmentTitle').textContent = 'Rendez-vous avec ' + appointment.first_name + ' ' + appointment.last_name;
                document.getElementById('viewAppointmentDate').textContent = formatFullDayName(new Date(appointment.appointment_date)) + ' ' + 
                    new Date(appointment.appointment_date).getDate() + ' ' + 
                    formatFullMonthName(new Date(appointment.appointment_date)) + ' ' + 
                    new Date(appointment.appointment_date).getFullYear() + ', ' + 
                    appointment.start_time.substring(0, 5) + ' - ' + 
                    appointment.end_time.substring(0, 5);
                
                // Format appointment type
                const appointmentTypes = {
                    'initial_evaluation': 'Évaluation initiale',
                    'follow_up': 'Suivi',
                    'treatment_session': 'Séance de traitement',
                    're_evaluation': 'Réévaluation',
                    'emergency': 'Urgence',
                    'consultation': 'Consultation'
                };
                
                document.getElementById('viewAppointmentType').textContent = appointmentTypes[appointment.appointment_type] || appointment.appointment_type;
                
                // Format specialization
                const specializations = {
                    'rhumatologie': 'Rhumatologie',
                    'neuro_adulte': 'Neuro Adulte',
                    'neuro_enfant': 'Neuro Enfant',
                    'cardio_respiratoire': 'Cardio-Respiratoire',
                    'perineale': 'Périnéale',
                    'autres': 'Autres'
                };
                
                document.getElementById('viewAppointmentSpecialty').textContent = specializations[appointment.specialization] || appointment.specialization;
                
                // Format status
                const statuses = {
                    'scheduled': { text: 'En attente', class: 'bg-yellow-100 text-yellow-800' },
                    'confirmed': { text: 'Confirmé', class: 'bg-green-100 text-green-800' },
                    'in_progress': { text: 'En cours', class: 'bg-blue-100 text-blue-800' },
                    'completed': { text: 'Terminé', class: 'bg-purple-100 text-purple-800' },
                    'cancelled': { text: 'Annulé', class: 'bg-red-100 text-red-800' },
                    'no_show': { text: 'Absent', class: 'bg-gray-100 text-gray-800' }
                };
                
                const statusInfo = statuses[appointment.status] || { text: appointment.status, class: 'bg-gray-100 text-gray-800' };
                document.getElementById('viewAppointmentStatus').innerHTML = '<span class="px-2 py-1 ' + statusInfo.class + ' text-xs font-medium rounded-full">' + statusInfo.text + '</span>';
                
                // Patient details
                document.querySelector('#viewAppointmentModal .text-gray-900').textContent = appointment.first_name + ' ' + appointment.last_name;
                
                // Notes
                document.getElementById('viewAppointmentNotes').textContent = appointment.notes || 'Aucune note';

                document.getElementById('viewAppointmentPatient').textContent = appointment.first_name + ' ' + appointment.last_name;
                document.getElementById('viewAppointmentAge').textContent = calculateAge(appointment.birth_date) + ' ans';
                document.getElementById('viewAppointmentTel').textContent = appointment.phone || 'Aucun numéro de téléphone';
                document.getElementById('viewAppointmentEmail').textContent = appointment.email;
                
                // Store appointment ID for actions
                document.getElementById('viewAppointmentModal').setAttribute('data-appointment-id', appointmentId);
                
                openModal('viewAppointmentModal');
            } else {
                showNotification('Erreur lors du chargement du rendez-vous: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors du chargement du rendez-vous', 'error');
        });
    }

    function editAppointmentFromView() {
        const appointmentId = document.getElementById('viewAppointmentModal').getAttribute('data-appointment-id');
        closeModal('viewAppointmentModal');
        editAppointment(appointmentId);
    }

    function editAppointment(appointmentId) {
        fetch('appointment_ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=get_appointment&appointment_id=' + appointmentId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const appointment = data.appointment;
                
                document.getElementById('appointmentModalTitle').textContent = 'Modifier Rendez-vous';
                document.getElementById('appointmentId').value = appointment.id;
                document.getElementById('patientId').value = appointment.patient_id;
                document.getElementById('appointmentDate').value = appointment.appointment_date;
                document.getElementById('startTime').value = appointment.start_time.substring(0, 5);
                document.getElementById('duration').value = appointment.duration_minutes;
                document.getElementById('appointmentType').value = appointment.appointment_type;
                document.getElementById('specialization').value = appointment.specialization;
                document.getElementById('status').value = appointment.status;
                document.getElementById('notes').value = appointment.notes || '';
                
                openModal('appointmentModal');
            } else {
                showNotification('Erreur lors du chargement du rendez-vous: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors du chargement du rendez-vous', 'error');
        });
    }

    function confirmAppointment(appointmentId) {
        // In a real implementation, this would update the appointment status
        showNotification('Rendez-vous confirmé', 'success');
    }

    function cancelAppointment(appointmentId) {
        if (confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')) {
            fetch('appointment_ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=cancel_appointment&appointment_id=' + appointmentId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Rendez-vous annulé avec succès!', 'success');
                    // Refresh the page to show updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Erreur lors de l\'annulation: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Erreur lors de l\'annulation du rendez-vous', 'error');
            });
        }
    }

    function deleteAppointment(appointmentId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer définitivement ce rendez-vous ?')) {
            fetch('appointment_ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=delete_appointment&appointment_id=' + appointmentId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Rendez-vous supprimé avec succès!', 'success');
                    // Close modal and refresh the page
                    closeModal('viewAppointmentModal');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Erreur lors de la suppression: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Erreur lors de la suppression du rendez-vous', 'error');
            });
        }
    }

    function sendReminder(reminderId) {
        // In a real implementation, this would send a reminder
        showNotification('Rappel envoyé avec succès!', 'success');
    }

    function viewAvailability(date) {
        // In a real implementation, this would show availability for the selected date
        showNotification('Affichage des disponibilités pour le ' + date, 'info');
    }

    function manageAvailability() {
        // In a real implementation, this would open the availability management interface
        showNotification('Gestion des disponibilités', 'info');
    }
    
    function applyFilters() {
        const status = document.getElementById('appointmentStatusFilter').value;
        const specialty = document.getElementById('appointmentSpecialtyFilter').value;
        
        let url = new URL(window.location);
        url.searchParams.set('page', 1); // Reset to first page
        
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        
        if (specialty) {
            url.searchParams.set('specialty', specialty);
        } else {
            url.searchParams.delete('specialty');
        }
        
        window.location.href = url;
    }
    
    function saveAppointment() {
        const formData = new FormData(document.getElementById('appointmentForm'));
        formData.append('action', 'save_appointment');
        
        fetch('appointment_ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                closeModal('appointmentModal');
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
            showNotification('Erreur lors de l\'enregistrement du rendez-vous', 'error');
        });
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
    });
    
    // Helper functions for date formatting
    function formatFullDayName(date) {
        const days = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        return days[date.getDay()];
    }
    
    function formatFullMonthName(date) {
        const months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        return months[date.getMonth()];
    }
</script>

<!-- Add Appointment Modal -->
<div id="appointmentModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 id="appointmentModalTitle" class="text-xl font-semibold text-gray-800">Nouveau Rendez-vous</h3>
                <button onclick="closeModal('appointmentModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <form id="appointmentForm">
                <input type="hidden" id="appointmentId" name="appointmentId">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                        <select id="patientId" name="patientId" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez un patient</option>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?= $patient['id'] ?>"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
                        <input type="date" id="appointmentDate" name="appointmentDate" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure de début *</label>
                        <input type="time" id="startTime" name="startTime" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durée (minutes) *</label>
                        <input type="number" id="duration" name="duration" min="15" max="120" step="15" value="45" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type de rendez-vous *</label>
                        <select id="appointmentType" name="appointmentType" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez un type</option>
                            <?php foreach ($appointment_types as $key => $value): ?>
                                <option value="<?= $key ?>"><?= htmlspecialchars($value) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Spécialité *</label>
                        <select id="specialization" name="specialization" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez une spécialité</option>
                            <?php foreach ($specializations as $key => $value): ?>
                                <option value="<?= $key ?>"><?= htmlspecialchars($value) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select id="status" name="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <?php foreach ($statuses as $key => $value): ?>
                                <option value="<?= $key ?>" <?= $key === 'scheduled' ? 'selected' : '' ?>><?= htmlspecialchars($value) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea id="notes" name="notes" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Informations supplémentaires sur le rendez-vous..."></textarea>
                </div>
            </form>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
            <button onclick="closeModal('appointmentModal')"
                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors mr-2">
                Annuler
            </button>
            <button onclick="saveAppointment()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Enregistrer
            </button>
        </div>
    </div>
</div>

<!-- View Appointment Modal -->
<div id="viewAppointmentModal" class="modal hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-screen overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 id="viewAppointmentTitle" class="text-xl font-semibold text-gray-800">Détails du Rendez-vous</h3>
                <button onclick="closeModal('viewAppointmentModal')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Informations du Rendez-vous</h4>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Date et Heure</label>
                            <p id="viewAppointmentDate" class="text-gray-900">-</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Type de Rendez-vous</label>
                            <p id="viewAppointmentType" class="text-gray-900">-</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Spécialité</label>
                            <p id="viewAppointmentSpecialty" class="text-gray-900">-</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Statut</label>
                            <p id="viewAppointmentStatus">-</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Détails du Patient</h4>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Patient</label>
                            <p id="viewAppointmentPatient" class="text-gray-900">-</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Âge</label>
                            <p id="viewAppointmentAge" class="text-gray-900">-</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Téléphone</label>
                            <p id="viewAppointmentTel" class="text-gray-900">-</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p id="viewAppointmentEmail" class="text-gray-900">-</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6">
                <h4 class="text-lg font-medium text-gray-900 mb-2">Notes</h4>
                <p id="viewAppointmentNotes" class="text-gray-700 bg-gray-50 p-3 rounded-lg">-</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between">
            <div>
                <button onclick="deleteAppointment(document.getElementById('viewAppointmentModal').getAttribute('data-appointment-id'))"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                    Supprimer
                </button>
            </div>
            <div class="space-x-2">
                <button onclick="closeModal('viewAppointmentModal')"
                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                    Fermer
                </button>
                <button onclick="editAppointmentFromView()"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Modifier
                </button>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>