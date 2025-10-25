<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Conduite À Tenir';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

$pdo = getPDO();
?>

<!-- CAT Section -->
<div id="cat-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Conduite À Tenir (CAT)</h2>
        <p class="text-gray-600 mt-2">Définissez la conduite à tenir pour le traitement de votre patient</p>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <div class="flex justify-between relative">
            <!-- Progress line -->
            <div class="absolute top-4 left-0 right-0 h-1 bg-gray-200 z-0"></div>
            <div class="absolute top-4 left-0 w-3/4 h-1 bg-blue-500 z-10"></div>

            <!-- Steps -->
            <div class="progress-step completed relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium">Évaluation</span>
            </div>
            <<div class="progress-step completed relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium">Diagnostic</span>
            </div>
            <div class="progress-step active relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center mb-2">3</div>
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
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                <label class="block text-sm font-medium text-gray-700 mb-2">Diagnostic associé</label>
                <select id="diagnosisSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Sélectionnez un diagnostic</option>
                    <!-- Will be populated dynamically -->
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date de la CAT</label>
                <input type="date" id="catDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <!-- CAT Form -->
    <form id="catForm">
        <input type="hidden" id="patientId" name="patient_id">
        <input type="hidden" id="diagnosisId" name="diagnosis_id">
        <input type="hidden" name="action" value="save_cat">
        
        <!-- Treatment Plan -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Plan de Traitement</h3>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom du plan de traitement</label>
                    <input type="text" name="plan_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Traitement lombalgie chronique...">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Objectif global</label>
                    <textarea name="global_objective" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Décrivez l'objectif global du traitement..."></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de séances prévues</label>
                        <input type="number" name="planned_sessions_count" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nombre de séances">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Séances par semaine</label>
                        <input type="number" name="sessions_per_week" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Séances par semaine" value="2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                        <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Treatment Goals -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Objectifs de Traitement</h3>
            </div>
            <div class="p-6">
                <div class="mb-4" id="goal1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Objectif 1</label>
                    <div class="flex space-x-2 mb-2">
                        <input type="text" name="goals[0][description]" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Décrivez l'objectif...">
                        <select name="goals[0][priority]" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="low">Faible</option>
                            <option value="medium" selected>Modéré</option>
                            <option value="high">Élevé</option>
                        </select>
                        <input type="date" name="goals[0][target_date]" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Date cible">
                    </div>
                    <input type="text" name="goals[0][specific_treatment]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Traitement spécifique pour cet objectif...">
                </div>
                <div class="mb-4" id="goal2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Objectif 2</label>
                    <div class="flex space-x-2 mb-2">
                        <input type="text" name="goals[1][description]" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Décrivez l'objectif...">
                        <select name="goals[1][priority]" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="low">Faible</option>
                            <option value="medium" selected>Modéré</option>
                            <option value="high">Élevé</option>
                        </select>
                        <input type="date" name="goals[1][target_date]" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Date cible">
                    </div>
                    <input type="text" name="goals[1][specific_treatment]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Traitement spécifique pour cet objectif...">
                </div>
                <div id="additionalGoals"></div>
                <button type="button" id="addGoalBtn" class="text-blue-600 hover:text-blue-800 flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Ajouter un objectif
                </button>
            </div>
        </div>

        <!-- Therapist Comments -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Commentaires du Thérapeute</h3>
            </div>
            <div class="p-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Commentaires et recommandations</label>
                    <textarea name="therapist_comments" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Vos commentaires et recommandations..."></textarea>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="saveDraft()" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Enregistrer comme brouillon
            </button>
            <button type="button" onclick="saveAndProceedToFinalAssessment()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-arrow-right mr-2"></i>
                Continuer vers le bilan final
            </button>
        </div>
    </form>
</div>

<script>
    // Initialize the CAT date
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('catDate').value = new Date().toISOString().split('T')[0];
        document.querySelector('input[name="start_date"]').value = new Date().toISOString().split('T')[0];
        
        // Set patient from session storage if available
        const patientId = sessionStorage.getItem('patient_id');
        if (patientId) {
            document.getElementById('patientSelect').value = patientId;
            document.getElementById('patientId').value = patientId;
            loadDiagnoses(patientId);
        }
        
        // Load diagnoses when patient is selected
        document.getElementById('patientSelect').addEventListener('change', function() {
            const patientId = this.value;
            document.getElementById('patientId').value = patientId;
            loadDiagnoses(patientId);
        });
        
        // Update diagnosis ID when diagnosis is selected
        document.getElementById('diagnosisSelect').addEventListener('change', function() {
            document.getElementById('diagnosisId').value = this.value;
        });
        
        // Add goal button
        document.getElementById('addGoalBtn').addEventListener('click', function() {
            addGoal();
        });
    });

    function loadDiagnoses(patientId) {
        if (!patientId) return;
        
        // In a real application, you would fetch diagnoses from the server
        // For now, we'll just show a placeholder
        const diagnosisSelect = document.getElementById('diagnosisSelect');
        diagnosisSelect.innerHTML = '<option value="">Sélectionnez un diagnostic</option>';
        
        // Get diagnosis ID from session storage if available
        const diagnosisId = sessionStorage.getItem('diagnosis_id');
        if (diagnosisId) {
            // Add a placeholder option with the diagnosis ID
            const option = document.createElement('option');
            option.value = diagnosisId;
            option.textContent = 'Diagnostic du ' + new Date().toLocaleDateString('fr-FR');
            option.selected = true;
            diagnosisSelect.appendChild(option);
            document.getElementById('diagnosisId').value = diagnosisId;
        }
    }

    let goalCounter = 2;
    function addGoal() {
        goalCounter++;
        const additionalGoals = document.getElementById('additionalGoals');
        const goalDiv = document.createElement('div');
        goalDiv.className = 'mb-4';
        goalDiv.id = 'goal' + goalCounter;
        goalDiv.innerHTML = `
            <label class="block text-sm font-medium text-gray-700 mb-2">Objectif ${goalCounter}</label>
            <div class="flex space-x-2 mb-2">
                <input type="text" name="goals[${goalCounter-1}][description]" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Décrivez l'objectif...">
                <select name="goals[${goalCounter-1}][priority]" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="low">Faible</option>
                    <option value="medium" selected>Modéré</option>
                    <option value="high">Élevé</option>
                </select>
                <input type="date" name="goals[${goalCounter-1}][target_date]" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Date cible">
                <button type="button" onclick="removeGoal(${goalCounter})" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <input type="text" name="goals[${goalCounter-1}][specific_treatment]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Traitement spécifique pour cet objectif...">
        `;
        additionalGoals.appendChild(goalDiv);
    }

    function removeGoal(goalNumber) {
        const goalDiv = document.getElementById('goal' + goalNumber);
        if (goalDiv) {
            goalDiv.remove();
        }
    }

    // CAT functions
    function saveDraft() {
        // Get form data
        const form = document.getElementById('catForm');
        const formData = new FormData(form);
        formData.append('start_date', document.querySelector('input[name="start_date"]').value);
        formData.append('action', 'save_cat');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        if (!formData.get('plan_name')) {
            showNotification('Veuillez entrer un nom de plan de traitement', 'error');
            return;
        }
        
        if (!formData.get('start_date')) {
            showNotification('Veuillez entrer une date de début', 'error');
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
                    // Store treatment plan ID in session storage
                    if (data.treatment_plan_id) {
                        sessionStorage.setItem('treatment_plan_id', data.treatment_plan_id);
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
            showNotification('Erreur lors de l\'enregistrement de la conduite à tenir: ' + error.message, 'error');
        });
    }

    function saveAndProceedToFinalAssessment() {
        // Get form data
        const form = document.getElementById('catForm');
        const formData = new FormData(form);
        formData.append('start_date', document.querySelector('input[name="start_date"]').value);
        formData.append('action', 'save_cat');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        if (!formData.get('plan_name')) {
            showNotification('Veuillez entrer un nom de plan de traitement', 'error');
            return;
        }
        
        if (!formData.get('start_date')) {
            showNotification('Veuillez entrer une date de début', 'error');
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
                    // Store treatment plan ID in session storage
                    if (data.treatment_plan_id) {
                        sessionStorage.setItem('treatment_plan_id', data.treatment_plan_id);
                    }
                    // Proceed to final assessment
                    setTimeout(() => {
                        updateProgressStep(4);
                        window.location.href = 'final_assessment.php';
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
            showNotification('Erreur lors de l\'enregistrement de la conduite à tenir: ' + error.message, 'error');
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