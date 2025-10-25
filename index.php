<?php
require_once 'config.php';
$page_title = 'Tableau de bord';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';


$pdo = getPDO();

$stmt = $pdo->query("SELECT COUNT(*) FROM patients ");
$patients = $stmt->fetchColumn();

$stmt1 = $pdo->query("SELECT COUNT(*) AS total_rdv FROM appointments WHERE appointment_date >= CURDATE()");
$rdv = $stmt1->fetchColumn();

$stmt2 = $pdo->query("SELECT COUNT(*) AS treatment_continue FROM treatment_plans WHERE status = 'active'");
$treatments_continues = $stmt2->fetchColumn();


$success_rate = ($treatments_continues / $patients) * 100;

// Fetch upcoming appointments
$stmt = $pdo->prepare("SELECT a.*, p.first_name, p.last_name FROM appointments a LEFT JOIN patients p ON a.patient_id = p.id WHERE a.appointment_date >= CURDATE() AND a.status = 'scheduled' ORDER BY a.appointment_date ASC, a.start_time ASC LIMIT 5");
$stmt->execute();
$upcoming_appointments = $stmt->fetchAll();

// Fetch recent activity logs
$stmt = $pdo->prepare("SELECT al.*, u.first_name, u.last_name FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 5");
$stmt->execute();
$recent_activities = $stmt->fetchAll();

?>

<!-- Dashboard Section -->
<div id="dashboard-section" class="fade-in">
    <!-- Contenu du tableau de bord existant -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Patients Actifs</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $patients; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-calendar-check text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">RDV Aujourd'hui</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $rdv; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-stethoscope text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Traitements en cours</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $treatments_continues; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Taux de réussite</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= number_format($success_rate, 2); ?>%</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Prochains Rendez-vous</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php if (!empty($upcoming_appointments)): ?>
                        <?php foreach ($upcoming_appointments as $appointment): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900"><?= htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></p>
                                    <p class="text-sm text-gray-600"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $appointment['specialization']))); ?> - <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $appointment['appointment_type']))); ?></p>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-medium text-blue-600"><?= date('H:i', strtotime($appointment['start_time'])); ?></span>
                                    <p class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($appointment['appointment_date'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Aucun rendez-vous prévu</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Activité Récente</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php if (!empty($recent_activities)): ?>
                        <?php foreach ($recent_activities as $activity): ?>
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-green-400 rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm text-gray-900"><?= htmlspecialchars($activity['action_description']); ?></p>
                                    <p class="text-xs text-gray-500">
                                        Par <?= htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?> - 
                                        <?php 
                                        $activity_time = new DateTime($activity['created_at']);
                                        $now = new DateTime();
                                        $interval = $now->diff($activity_time);
                                        
                                        if ($interval->days > 0) {
                                            echo "Il y a " . $interval->days . " jour" . ($interval->days > 1 ? 's' : '');
                                        } elseif ($interval->h > 0) {
                                            echo "Il y a " . $interval->h . " heure" . ($interval->h > 1 ? 's' : '');
                                        } elseif ($interval->i > 0) {
                                            echo "Il y a " . $interval->i . " minute" . ($interval->i > 1 ? 's' : '');
                                        } else {
                                            echo "À l'instant";
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Aucune activité récente</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>