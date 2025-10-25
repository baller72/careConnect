<?php
require_once 'config.php';
$page_title = 'Rapports et Analyses';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';
?>

<!-- Reports Section -->
<div id="reports-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Rapports et Analyses</h2>
        <p class="text-gray-600 mt-2">Générez des rapports détaillés sur l'activité de votre cabinet</p>
    </div>

    <!-- Types de rapports -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6 text-center cursor-pointer hover:bg-blue-50 transition-colors"
            onclick="generateReport('activity')">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 inline-flex">
                <i class="fas fa-chart-bar text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Rapport d'activité</h3>
            <p class="mt-2 text-sm text-gray-600">Activité mensuelle du cabinet</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center cursor-pointer hover:bg-green-50 transition-colors"
            onclick="generateReport('financial')">
            <div class="p-3 rounded-full bg-green-100 text-green-600 inline-flex">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Rapport financier</h3>
            <p class="mt-2 text-sm text-gray-600">Revenus et facturation</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center cursor-pointer hover:bg-purple-50 transition-colors"
            onclick="generateReport('patient')">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 inline-flex">
                <i class="fas fa-user-injured text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Rapport patients</h3>
            <p class="mt-2 text-sm text-gray-600">Statistiques par patient</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 text-center cursor-pointer hover:bg-yellow-50 transition-colors"
            onclick="generateReport('treatment')">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 inline-flex">
                <i class="fas fa-stethoscope text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Rapport traitements</h3>
            <p class="mt-2 text-sm text-gray-600">Efficacité des traitements</p>
        </div>
    </div>

    <!-- Paramètres du rapport -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Paramètres du rapport</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type de rapport</label>
                <select id="reportType"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="activity">Rapport d'activité</option>
                    <option value="financial">Rapport financier</option>
                    <option value="patient">Rapport patients</option>
                    <option value="treatment">Rapport traitements</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                <select id="reportPeriod"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="week">Cette semaine</option>
                    <option value="month" selected>Ce mois</option>
                    <option value="quarter">Ce trimestre</option>
                    <option value="year">Cette année</option>
                    <option value="custom">Personnalisée</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Format</label>
                <select id="reportFormat"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel</option>
                    <option value="html">HTML</option>
                </select>
            </div>
        </div>
        <div id="customDateRange" class="mt-4 hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                    <input type="date" id="reportStartDate"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de fin</label>
                    <input type="date" id="reportEndDate"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button onclick="generateSelectedReport()"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-chart-bar mr-2"></i>
                Générer le rapport
            </button>
        </div>
    </div>

    <!-- Aperçu des statistiques -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Activité du cabinet</h3>
            <div class="h-64">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Répartition des spécialités</h3>
            <div class="h-64">
                <canvas id="specialtyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tableau des indicateurs clés -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Indicateurs Clés de Performance</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <p class="text-3xl font-bold text-blue-600">94%</p>
                    <p class="text-sm text-gray-600 mt-1">Taux de réussite</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold text-green-600">87%</p>
                    <p class="text-sm text-gray-600 mt-1">Satisfaction patients</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold text-purple-600">12.4</p>
                    <p class="text-sm text-gray-600 mt-1">Séances/mois/patient</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold text-yellow-600">2.3</p>
                    <p class="text-sm text-gray-600 mt-1">Mois/traitement moyen</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des rapports -->
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Rapports générés récemment</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nom du rapport</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date de génération</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Période</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                Rapport d'activité Novembre 2023</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Activité</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">01/12/2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Novembre 2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="downloadReport(1)"
                                    class="text-blue-600 hover:text-blue-900 mr-3">Télécharger</button>
                                <button onclick="viewReport(1)"
                                    class="text-gray-600 hover:text-gray-900">Voir</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                Rapport financier T4 2023</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Financier</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15/11/2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Octobre-Décembre 2023</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="downloadReport(2)"
                                    class="text-blue-600 hover:text-blue-900 mr-3">Télécharger</button>
                                <button onclick="viewReport(2)"
                                    class="text-gray-600 hover:text-gray-900">Voir</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                Analyse patients chroniques</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Patients</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">05/11/2023
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Janvier-Octobre 2023</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="downloadReport(3)"
                                    class="text-blue-600 hover:text-blue-900 mr-3">Télécharger</button>
                                <button onclick="viewReport(3)"
                                    class="text-gray-600 hover:text-gray-900">Voir</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize report charts
    document.addEventListener('DOMContentLoaded', function () {
        // Setup report period change listener
        document.getElementById('reportPeriod').addEventListener('change', function () {
            const customRange = document.getElementById('customDateRange');
            if (this.value === 'custom') {
                customRange.classList.remove('hidden');
            } else {
                customRange.classList.add('hidden');
            }
        });

        // Activity Chart
        const activityCtx = document.getElementById('activityChart').getContext('2d');
        window.activityChart = new Chart(activityCtx, {
            type: 'bar',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
                datasets: [{
                    label: 'Séances',
                    data: [12, 15, 14, 18, 16, 8],
                    backgroundColor: '#4299e1'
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
                            text: 'Nombre de séances'
                        }
                    }
                }
            }
        });

        // Specialty Chart
        const specialtyCtx = document.getElementById('specialtyChart').getContext('2d');
        window.specialtyChart = new Chart(specialtyCtx, {
            type: 'doughnut',
            data: {
                labels: ['Rhumatologie', 'Neuro Adulte', 'Cardio-Respiratoire', 'Périnéale', 'Autres'],
                datasets: [{
                    data: [35, 25, 20, 15, 5],
                    backgroundColor: [
                        '#4299e1',
                        '#48bb78',
                        '#ed8936',
                        '#9f7aea',
                        '#e53e3e'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });

    // Report functions
    function generateReport(type) {
        document.getElementById('reportType').value = type;
        showNotification(`Préparation du rapport ${type}`, 'info');
    }

    function generateSelectedReport() {
        const type = document.getElementById('reportType').value;
        const period = document.getElementById('reportPeriod').value;
        const format = document.getElementById('reportFormat').value;

        showNotification(`Génération du rapport ${type} au format ${format} pour ${period}`, 'success');
    }

    function downloadReport(reportId) {
        showNotification(`Télécharger le rapport #${reportId}`, 'success');
    }

    function viewReport(reportId) {
        showNotification(`Voir le rapport #${reportId}`, 'info');
    }
</script>

<?php
include 'includes/footer.php';
?>