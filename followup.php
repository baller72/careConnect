<?php
require_once 'config.php';
$page_title = 'Suivi et Progression';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';
?>

<!-- Follow-up Section -->
<div id="followup-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Suivi et Progression des Patients</h2>
        <p class="text-gray-600 mt-2">Visualisez et analysez la progression de vos patients au fil du
            temps</p>
    </div>

    <!-- Sélecteur de patient -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionner un
                    patient</label>
                <select id="patientSelect" onchange="updatePatientCharts()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="jean-martin">Jean Martin</option>
                    <option value="sophie-leroy">Sophie Leroy</option>
                    <option value="pierre-dubois">Pierre Dubois</option>
                    <option value="marie-rousseau">Marie Rousseau</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                <select id="periodSelect" onchange="updatePatientCharts()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">1 mois</option>
                    <option value="3" selected>3 mois</option>
                    <option value="6">6 mois</option>
                    <option value="12">1 an</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Indicateur</label>
                <select id="indicatorSelect" onchange="updatePatientCharts()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="pain">Douleur</option>
                    <option value="mobility">Mobilité</option>
                    <option value="function">Fonction</option>
                    <option value="strength">Force</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Graphiques de progression -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Évolution de la douleur (EVA)</h3>
            <div class="h-64">
                <canvas id="painChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Évolution de la mobilité</h3>
            <div class="h-64">
                <canvas id="mobilityChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Progression fonctionnelle</h3>
            <div class="h-64">
                <canvas id="functionChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Force musculaire</h3>
            <div class="h-64">
                <canvas id="strengthChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tableau de progression -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Détails des mesures</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Douleur (0-10)</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Mobilité (%)</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Fonction (%)</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Force (%)</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Commentaire</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15/11/2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">4</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">75%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">70%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">65%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Amélioration
                                notable de la mobilité</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08/11/2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">65%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">60%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">55%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Premiers
                                signes d'amélioration</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">01/11/2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">7</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">50%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">45%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">40%</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Début du
                                traitement</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end space-x-4">
        <button onclick="exportProgressReport()"
            class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition-colors">
            <i class="fas fa-file-pdf mr-2"></i>
            Exporter le rapport de progression
        </button>
        <button onclick="addProgressMeasurement()"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Ajouter une mesure
        </button>
    </div>
</div>

<script>
    // Chart initialization
    function initializeCharts() {
        // Pain Chart
        const painCtx = document.getElementById('painChart').getContext('2d');
        window.painChart = new Chart(painCtx, {
            type: 'line',
            data: {
                labels: ['01/11', '08/11', '15/11'],
                datasets: [{
                    label: 'Douleur (EVA 0-10)',
                    data: [7, 5, 4],
                    borderColor: '#e53e3e',
                    backgroundColor: 'rgba(229, 62, 62, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        title: {
                            display: true,
                            text: 'Niveau de douleur'
                        }
                    }
                }
            }
        });

        // Mobility Chart
        const mobilityCtx = document.getElementById('mobilityChart').getContext('2d');
        window.mobilityChart = new Chart(mobilityCtx, {
            type: 'line',
            data: {
                labels: ['01/11', '08/11', '15/11'],
                datasets: [{
                    label: 'Mobilité (%)',
                    data: [50, 65, 75],
                    borderColor: '#3182ce',
                    backgroundColor: 'rgba(49, 130, 206, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Pourcentage de mobilité'
                        }
                    }
                }
            }
        });

        // Function Chart
        const functionCtx = document.getElementById('functionChart').getContext('2d');
        window.functionChart = new Chart(functionCtx, {
            type: 'line',
            data: {
                labels: ['01/11', '08/11', '15/11'],
                datasets: [{
                    label: 'Fonction (%)',
                    data: [45, 60, 70],
                    borderColor: '#38a169',
                    backgroundColor: 'rgba(56, 161, 105, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Pourcentage de fonction'
                        }
                    }
                }
            }
        });

        // Strength Chart
        const strengthCtx = document.getElementById('strengthChart').getContext('2d');
        window.strengthChart = new Chart(strengthCtx, {
            type: 'line',
            data: {
                labels: ['01/11', '08/11', '15/11'],
                datasets: [{
                    label: 'Force (%)',
                    data: [40, 55, 65],
                    borderColor: '#d69e2e',
                    backgroundColor: 'rgba(214, 158, 46, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Pourcentage de force'
                        }
                    }
                }
            }
        });
    }

    // Update patient charts based on selection
    function updatePatientCharts() {
        const patient = document.getElementById('patientSelect').value;
        const period = parseInt(document.getElementById('periodSelect').value);
        const indicator = document.getElementById('indicatorSelect').value;

        // In a real app, this would fetch data from an API
        // For demo purposes, we'll just update with sample data
        const sampleData = {
            'jean-martin': {
                pain: [7, 5, 4],
                mobility: [50, 65, 75],
                function: [45, 60, 70],
                strength: [40, 55, 65]
            },
            'sophie-leroy': {
                pain: [8, 6, 5],
                mobility: [40, 55, 65],
                function: [35, 50, 60],
                strength: [30, 45, 55]
            },
            'pierre-dubois': {
                pain: [6, 4, 3],
                mobility: [60, 75, 85],
                function: [55, 70, 80],
                strength: [50, 65, 75]
            },
            'marie-rousseau': {
                pain: [9, 7, 6],
                mobility: [30, 45, 55],
                function: [25, 40, 50],
                strength: [20, 35, 45]
            }
        };

        const data = sampleData[patient] || sampleData['jean-martin'];

        // Update charts with new data
        window.painChart.data.datasets[0].data = data.pain;
        window.mobilityChart.data.datasets[0].data = data.mobility;
        window.functionChart.data.datasets[0].data = data.function;
        window.strengthChart.data.datasets[0].data = data.strength;

        window.painChart.update();
        window.mobilityChart.update();
        window.functionChart.update();
        window.strengthChart.update();
    }

    // Initialize charts when the page loads
    document.addEventListener('DOMContentLoaded', function () {
        initializeCharts();
        updatePatientCharts();
    });

    // Follow-up functions
    function exportProgressReport() {
        showNotification('Rapport de progression exporté', 'success');
    }

    function addProgressMeasurement() {
        showNotification('Ajouter une nouvelle mesure de progression', 'info');
    }
</script>

<?php
include 'includes/footer.php';
?>