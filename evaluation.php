<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Évaluation Clinique';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

$pdo = getPDO();
?>

<!-- Evaluation Section -->
<div id="evaluation-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Évaluation Clinique</h2>
        <p class="text-gray-600 mt-2">Créez et gérez les évaluations cliniques de vos patients</p>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <div class="flex justify-between relative">
            <!-- Progress line -->
            <div class="absolute top-4 left-0 right-0 h-1 bg-gray-200 z-0"></div>
            <div class="absolute top-4 left-0 w-1/4 h-1 bg-blue-500 z-10"></div>

            <!-- Steps -->
            <div class="progress-step active relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center mb-2">1</div>
                <span class="text-sm font-medium">Évaluation</span>
            </div>
            <div class="progress-step relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center mb-2">2</div>
                <span class="text-sm font-medium">Diagnostic</span>
            </div>
            <div class="progress-step relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center mb-2">3</div>
                <span class="text-sm font-medium">CAT</span>
            </div>
            <div class="progress-step relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center mb-2">4</div>
                <span class="text-sm font-medium">Bilan Final</span>
            </div>
        </div>
    </div>

    <!-- Patient Selection -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Sélection du Patient</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Patient</label>
                <select id="patientSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Sélectionnez un patient</option>
                    <?php
                    // Fetch patients from database
                    try {
                        $stmt = $pdo->prepare("SELECT id, first_name, last_name FROM patients WHERE status = 'active' ORDER BY last_name, first_name");
                        $stmt->execute();
                        $patients = $stmt->fetchAll();
                        
                        foreach ($patients as $patient) {
                            echo "<option value='" . htmlspecialchars($patient['id']) . "'>" . 
                                 htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) . "</option>";
                        }
                    } catch (Exception $e) {
                        // Handle error silently
                        echo "<!-- Error fetching patients: " . $e->getMessage() . " -->";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date d'évaluation</label>
                <input type="date" id="evaluationDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <!-- Clinical Evaluation Form -->
    <form id="evaluationForm" method="POST">
        <input type="hidden" id="patientId" name="patient_id">
        <input type="hidden" name="action" value="save_evaluation">
        
        <!-- Anamnèse -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Anamnèse</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Motif de consultation</label>
                        <textarea name="pain_history" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Décrivez le motif de consultation..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Antécédents médicaux</label>
                        <textarea name="functional_limitations" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Antécédents médicaux pertinents..."></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Localisation de la douleur</label>
                        <input type="text" name="pain_location" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Localisation...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Intensité de la douleur (0-10)</label>
                        <input type="number" name="pain_intensity" min="0" max="10" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0-10">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Durée des symptômes</label>
                        <input type="text" name="pain_duration" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Depuis combien de temps...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facteurs aggravants</label>
                        <textarea name="aggravating_factors" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Facteurs qui aggravent la douleur..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Facteurs soulageants</label>
                        <textarea name="relieving_factors" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Facteurs qui soulagent la douleur..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clinical Examination -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Examen Clinique</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Inspection/observation</label>
                        <textarea name="observation" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Observations visuelles..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Palpation</label>
                        <textarea name="palpation" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultats de la palpation..."></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mobilité (%)</label>
                        <input type="number" name="mobility_percentage" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0-100%">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Force musculaire</label>
                        <input type="text" name="muscle_strength" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Description de la force...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Évaluation de la sensibilité</label>
                        <input type="text" name="sensitivity_evaluation" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Sensibilité...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Réflexes</label>
                        <textarea name="reflexes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Réflexes observés..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tests spécifiques</label>
                        <textarea name="special_tests" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Tests orthopédiques ou neurologiques..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Specific Assessments -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Bilans Spécifiques</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bilan moteur</label>
                        <div class="flex space-x-2">
                            <input type="text" name="motor_assessment_scale" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Échelle utilisée">
                            <input type="text" name="motor_assessment_result" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultat">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bilan fonctionnel</label>
                        <div class="flex space-x-2">
                            <input type="text" name="functional_assessment_scale" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Échelle utilisée">
                            <input type="text" name="functional_assessment_result" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultat">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bilan postural</label>
                        <div class="flex space-x-2">
                            <input type="text" name="postural_assessment_scale" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Échelle utilisée">
                            <input type="text" name="postural_assessment_result" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultat">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bilan sensoriel</label>
                        <div class="flex space-x-2">
                            <input type="text" name="sensory_assessment_scale" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Échelle utilisée">
                            <input type="text" name="sensory_assessment_result" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultat">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bilan psychologique</label>
                        <div class="flex space-x-2">
                            <input type="text" name="psychological_assessment_scale" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Échelle utilisée">
                            <input type="text" name="psychological_assessment_result" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultat">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bilan global</label>
                        <div class="flex space-x-2">
                            <input type="text" name="global_assessment_scale" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Échelle utilisée">
                            <input type="text" name="global_assessment_result" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Résultat">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clinical Impression -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Impression Clinique</h3>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Impression clinique générale</label>
                    <textarea name="clinical_impression" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Votre impression clinique..."></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Problèmes prioritaires</label>
                    <textarea name="priority_problems" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Listez les problèmes prioritaires..."></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recommandations</label>
                    <textarea name="recommendations" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Recommandations pour le patient..."></textarea>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="saveEvaluationDraft()" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Enregistrer comme brouillon
            </button>
            <button type="button" onclick="saveAndProceedToDiagnostic()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-arrow-right mr-2"></i>
                Continuer vers le diagnostic
            </button>
        </div>
    </form>
</div>

<script>
    // Initialize the evaluation date
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('evaluationDate').value = new Date().toISOString().split('T')[0];
        
        // Update patient ID when patient is selected
        document.getElementById('patientSelect').addEventListener('change', function() {
            document.getElementById('patientId').value = this.value;
        });
    });

    // Evaluation functions
    function saveEvaluationDraft() {
        // Get form data
        const form = document.getElementById('evaluationForm');
        const formData = new FormData(form);
        formData.append('evaluation_date', document.getElementById('evaluationDate').value);
        formData.append('action', 'save_evaluation');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        // Send data to server
        fetch('assessment_ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // Check if response is OK
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.text(); // Get text first to check if it's valid JSON
        })
        .then(text => {
            try {
                // Try to parse as JSON
                const data = JSON.parse(text);
                if (data.success) {
                    showNotification(data.message, 'success');
                    // Store evaluation ID in session storage
                    if (data.evaluation_id) {
                        sessionStorage.setItem('evaluation_id', data.evaluation_id);
                        sessionStorage.setItem('patient_id', formData.get('patient_id'));
                    }
                } else {
                    showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (e) {
                // If JSON parsing fails, show the raw response
                console.error('Failed to parse JSON:', e);
                console.error('Raw response:', text);
                showNotification('Erreur serveur: ' + text, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors de l\'enregistrement de l\'évaluation: ' + error.message, 'error');
        });
    }

    function saveAndProceedToDiagnostic() {
        // Get form data
        const form = document.getElementById('evaluationForm');
        const formData = new FormData(form);
        formData.append('evaluation_date', document.getElementById('evaluationDate').value);
        formData.append('action', 'save_evaluation');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        // Send data to server
        fetch('assessment_ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // Check if response is OK
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.text(); // Get text first to check if it's valid JSON
        })
        .then(text => {
            try {
                // Try to parse as JSON
                const data = JSON.parse(text);
                if (data.success) {
                    showNotification(data.message, 'success');
                    // Store evaluation ID in session storage
                    if (data.evaluation_id) {
                        sessionStorage.setItem('evaluation_id', data.evaluation_id);
                        sessionStorage.setItem('patient_id', formData.get('patient_id'));
                    }
                    // Proceed to diagnostic
                    setTimeout(() => {
                        updateProgressStep(2);
                        window.location.href = 'diagnostic.php';
                    }, 1500);
                } else {
                    showNotification('Erreur: ' + data.message, 'error');
                }
            } catch (e) {
                // If JSON parsing fails, show the raw response
                console.error('Failed to parse JSON:', e);
                console.error('Raw response:', text);
                showNotification('Erreur serveur: ' + text, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors de l\'enregistrement de l\'évaluation: ' + error.message, 'error');
        });
    }

    function updateProgressStep(step) {
        const steps = document.querySelectorAll('.progress-step');
        steps.forEach((stepEl, index) => {
            stepEl.classList.remove('active', 'completed');
            if (index + 1 < step) {
                stepEl.classList.add('completed');
            } else if (index + 1 === step) {
                stepEl.classList.add('active');
            }
        });
    }
</script>

<?php
include 'includes/footer.php';
?>