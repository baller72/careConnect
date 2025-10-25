<!-- Sidebar -->
<div id="sidebar" class="w-64 bg-blue-900 text-white sidebar-transition">
    <div class="p-6">
        <div class="flex items-center space-x-3">
            <i class="fas fa-heartbeat text-2xl text-blue-300"></i>
            <h1 class="text-xl font-bold">Care Connect</h1>
        </div>
        <p class="text-blue-200 text-sm mt-1">Physiothérapie</p>
    </div>

    <nav class="mt-8">
        <a href="index.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Tableau de bord
        </a>
        <a href="patients.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-users mr-3"></i>
            Patients
        </a>
        <a href="appointments.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-calendar-alt mr-3"></i>
            Rendez-vous
        </a>
        <div class="px-6 py-3">
            <div class="flex items-center justify-between cursor-pointer" onclick="toggleTreatmentMenu()">
                <div class="flex items-center">
                    <i class="fas fa-stethoscope mr-3"></i>
                    Traitements
                </div>
                <i id="treatmentArrow" class="fas fa-chevron-down transition-transform"></i>
            </div>
            <div id="treatmentSubmenu" class="ml-6 mt-2 space-y-1 hidden">
                <a href="evaluation.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-clipboard-check mr-2"></i>
                    Évaluation Clinique
                </a>
                <a href="diagnostic.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-diagnoses mr-2"></i>
                    Diagnostic Clinique
                </a>
                <a href="cat.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-tasks mr-2"></i>
                    Conduite À Tenir
                </a>
                <a href="final_assessment.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-file-medical mr-2"></i>
                    Bilan Final
                </a>
                <a href="sessions.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-dumbbell mr-2"></i>
                    Séances
                </a>
                <a href="followup.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-chart-line mr-2"></i>
                    Suivi / Progression
                </a>
                <a href="test_assessment_flow.php" class="block py-2 text-blue-200 hover:text-white transition-colors">
                    <i class="fas fa-vial mr-2"></i>
                    Test Assessment Flow
                </a>
            </div>
        </div>
        <a href="billing.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-file-invoice-dollar mr-3"></i>
            Facturation
        </a>
        <a href="sessions_for_billing.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-receipt mr-3"></i>
            Séances à Facturer
        </a>
        <a href="reports.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-chart-bar mr-3"></i>
            Rapports
        </a>
        <a href="activity_logs.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors">
            <i class="fas fa-history mr-3"></i>
            Activity Logs
        </a>
        <a href="logout.php" class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-800 transition-colors mt-8">
            <i class="fas fa-sign-out-alt mr-3"></i>
            Déconnexion
        </a>
    </nav>
</div>