<?php
require_once 'config.php';
$page_title = 'Gestion des Séances';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';
?>

<!-- Sessions Section -->
<div id="sessions-section" class="fade-in">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Gestion des Séances</h2>
            <button onclick="openSessionModal()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Nouvelle Séance
            </button>
        </div>
        <p class="text-gray-600 mt-2">Planifiez et gérez les séances de traitement pour vos patients</p>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                <select id="patientFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les patients</option>
                    <option value="jean-martin">Jean Martin</option>
                    <option value="sophie-leroy">Sophie Leroy</option>
                    <option value="pierre-dubois">Pierre Dubois</option>
                    <option value="marie-rousseau">Marie Rousseau</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select id="statusFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous les statuts</option>
                    <option value="planned">Planifiée</option>
                    <option value="completed">Terminée</option>
                    <option value="cancelled">Annulée</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                <input type="date" id="startDateFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                <input type="date" id="endDateFilter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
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

    <!-- Liste des séances -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        <!-- Carte séance 1 -->
        <div class="session-card bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold text-gray-900">Séance #24</h3>
                        <p class="text-sm text-gray-600">Jean Martin</p>
                    </div>
                    <span
                        class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Terminée</span>
                </div>
            </div>
            <div class="p-4">
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span>15 Nov 2023, 10:00-11:00</span>
                </div>
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-stethoscope mr-2"></i>
                    <span>Rhumatologie</span>
                </div>
                <div class="text-sm text-gray-700 mb-3">
                    <p class="font-medium">Objectif:</p>
                    <p class="text-sm">Amélioration mobilité épaule droite</p>
                </div>
                <div class="text-sm text-gray-700 mb-4">
                    <p class="font-medium">Traitements appliqués:</p>
                    <ul class="list-disc pl-5 text-sm">
                        <li>Massage profond</li>
                        <li>Étirements actifs</li>
                        <li>Renforcement musculaire</li>
                    </ul>
                </div>
                <div class="flex justify-between">
                    <button onclick="viewSessionDetails(1)"
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Détails
                    </button>
                    <button onclick="editSession(1)"
                        class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                        Modifier
                    </button>
                </div>
            </div>
        </div>

        <!-- Carte séance 2 -->
        <div class="session-card bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold text-gray-900">Séance #12</h3>
                        <p class="text-sm text-gray-600">Sophie Leroy</p>
                    </div>
                    <span
                        class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">Planifiée</span>
                </div>
            </div>
            <div class="p-4">
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span>18 Nov 2023, 14:30-15:30</span>
                </div>
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-stethoscope mr-2"></i>
                    <span>Neuro Adulte</span>
                </div>
                <div class="text-sm text-gray-700 mb-3">
                    <p class="font-medium">Objectif:</p>
                    <p class="text-sm">Récupération motricité jambe gauche</p>
                </div>
                <div class="text-sm text-gray-700 mb-4">
                    <p class="font-medium">Traitements prévus:</p>
                    <ul class="list-disc pl-5 text-sm">
                        <li>Électrothérapie</li>
                        <li>Exercices d'équilibre</li>
                        <li>Marche assistée</li>
                    </ul>
                </div>
                <div class="flex justify-between">
                    <button onclick="viewSessionDetails(2)"
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Détails
                    </button>
                    <button onclick="editSession(2)"
                        class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                        Modifier
                    </button>
                </div>
            </div>
        </div>

        <!-- Carte séance 3 -->
        <div class="session-card bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold text-gray-900">Séance #8</h3>
                        <p class="text-sm text-gray-600">Pierre Dubois</p>
                    </div>
                    <span
                        class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">En
                        cours</span>
                </div>
            </div>
            <div class="p-4">
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span>16 Nov 2023, 09:00-10:00</span>
                </div>
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-stethoscope mr-2"></i>
                    <span>Cardio-Respiratoire</span>
                </div>
                <div class="text-sm text-gray-700 mb-3">
                    <p class="font-medium">Objectif:</p>
                    <p class="text-sm">Amélioration capacité respiratoire</p>
                </div>
                <div class="text-sm text-gray-700 mb-4">
                    <p class="font-medium">Traitements en cours:</p>
                    <ul class="list-disc pl-5 text-sm">
                        <li>Exercices respiratoires</li>
                        <li>Drainage postural</li>
                        <li>Vélos d'appartement</li>
                    </ul>
                </div>
                <div class="flex justify-between">
                    <button onclick="viewSessionDetails(3)"
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Détails
                    </button>
                    <button onclick="editSession(3)"
                        class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                        Modifier
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques des séances -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-calendar-check text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Séances cette semaine</p>
                    <p class="text-2xl font-semibold text-gray-900">18</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Séances terminées</p>
                    <p class="text-2xl font-semibold text-gray-900">142</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Séances à venir</p>
                    <p class="text-2xl font-semibold text-gray-900">24</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-times-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Séances annulées</p>
                    <p class="text-2xl font-semibold text-gray-900">5</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Session management functions
    function openSessionModal() {
        showNotification('Ouvrir le formulaire de nouvelle séance', 'info');
    }

    function viewSessionDetails(sessionId) {
        showNotification(`Voir les détails de la séance #${sessionId}`, 'info');
    }

    function editSession(sessionId) {
        showNotification(`Modifier la séance #${sessionId}`, 'info');
    }

    function applySessionFilters() {
        showNotification('Filtres de séances appliqués', 'success');
    }

    function resetSessionFilters() {
        document.getElementById('patientFilter').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('startDateFilter').value = '';
        document.getElementById('endDateFilter').value = '';
        showNotification('Filtres de séances réinitialisés', 'success');
    }
</script>

<?php
include 'includes/footer.php';
?>