<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Diagnostic Clinique';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

$pdo = getPDO();
?>

<!-- Diagnostic Section -->
<div id="diagnostic-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Diagnostic Clinique</h2>
        <p class="text-gray-600 mt-2">Établissez le diagnostic clinique de vos patients</p>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <div class="flex justify-between relative">
            <!-- Progress line -->
            <div class="absolute top-4 left-0 right-0 h-1 bg-gray-200 z-0"></div>
            <div class="absolute top-4 left-0 w-2/4 h-1 bg-blue-500 z-10"></div>

            <!-- Steps -->
            <div class="progress-step completed relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium">Évaluation</span>
            </div>
            <div class="progress-step active relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center mb-2">2</div>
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
                <label class="block text-sm font-medium text-gray-700 mb-2">Évaluation associée</label>
                <select id="evaluationSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Sélectionnez une évaluation</option>
                    <!-- Will be populated dynamically -->
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date du diagnostic</label>
                <input type="date" id="diagnosticDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <!-- Diagnostic Form -->
    <form id="diagnosticForm">
        <input type="hidden" id="patientId" name="patient_id">
        <input type="hidden" id="evaluationId" name="evaluation_id">
        <input type="hidden" name="action" value="save_diagnostic">
        
        <!-- Primary Diagnosis -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Diagnostic Principal</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Diagnostic principal</label>
                        <input type="text" name="primary_diagnosis" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Entrez le diagnostic principal...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Code CIM-10</label>
                        <input type="text" name="primary_diagnosis_code" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Code CIM-10 (ex: M54.5)">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Justification clinique</label>
                    <textarea name="clinical_justification" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Justifiez votre diagnostic..."></textarea>
                </div>
            </div>
        </div>

        <!-- Secondary Diagnosis -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Diagnostic Secondaire</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Diagnostic secondaire</label>
                        <input type="text" name="secondary_diagnosis" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Entrez le diagnostic secondaire (optionnel)...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Code CIM-10</label>
                        <input type="text" name="secondary_diagnosis_code" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Code CIM-10 (ex: M54.5)">
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Diagnoses -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Diagnostics Complémentaires</h3>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Diagnostics complémentaires</label>
                    <textarea name="additional_diagnoses" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Listez les diagnostics complémentaires (optionnel)..."></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Examens complémentaires recommandés</label>
                        <textarea name="paraclinical_exams" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Examens complémentaires (radiographies, IRM, etc.)..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ordonnance médicale</label>
                        <textarea name="medical_prescription" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Médicaments prescrits (optionnel)..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Medical Team -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Équipe Médicale</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Médecin référent</label>
                        <input type="text" name="referring_doctor" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nom du médecin référent...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contact du médecin</label>
                        <input type="text" name="doctor_contact" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Email ou téléphone...">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Niveau de certitude</label>
                    <div class="flex space-x-4">
                        <label class="inline-flex items-center">
                            <input type="radio" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" name="certainty_level" value="suspected">
                            <span class="ml-2">Suspecté</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" name="certainty_level" value="probable" checked>
                            <span class="ml-2">Probable</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" name="certainty_level" value="confirmed">
                            <span class="ml-2">Confirmé</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="saveDraft()" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Enregistrer comme brouillon
            </button>
            <button type="button" onclick="saveAndProceedToCAT()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-arrow-right mr-2"></i>
                Continuer vers la CAT
            </button>
        </div>
    </form>
</div>

<script>
    // Initialize the diagnostic date
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('diagnosticDate').value = new Date().toISOString().split('T')[0];
        
        // Set patient from session storage if available
        const patientId = sessionStorage.getItem('patient_id');
        if (patientId) {
            document.getElementById('patientSelect').value = patientId;
            document.getElementById('patientId').value = patientId;
            loadEvaluations(patientId);
        }
        
        // Load evaluations when patient is selected
        document.getElementById('patientSelect').addEventListener('change', function() {
            const patientId = this.value;
            document.getElementById('patientId').value = patientId;
            loadEvaluations(patientId);
        });
        
        // Update evaluation ID when evaluation is selected
        document.getElementById('evaluationSelect').addEventListener('change', function() {
            document.getElementById('evaluationId').value = this.value;
        });
    });

    function loadEvaluations(patientId) {
        if (!patientId) return;
        
        // In a real application, you would fetch evaluations from the server
        // For now, we'll just show a placeholder
        const evaluationSelect = document.getElementById('evaluationSelect');
        evaluationSelect.innerHTML = '<option value="">Sélectionnez une évaluation</option>';
        
        // Get evaluation ID from session storage if available
        const evaluationId = sessionStorage.getItem('evaluation_id');
        if (evaluationId) {
            // Add a placeholder option with the evaluation ID
            const option = document.createElement('option');
            option.value = evaluationId;
            option.textContent = 'Évaluation du ' + new Date().toLocaleDateString('fr-FR');
            option.selected = true;
            evaluationSelect.appendChild(option);
            document.getElementById('evaluationId').value = evaluationId;
        }
    }

    // Diagnostic functions
    function saveDraft() {
        // Get form data
        const form = document.getElementById('diagnosticForm');
        const formData = new FormData(form);
        formData.append('diagnostic_date', document.getElementById('diagnosticDate').value);
        formData.append('action', 'save_diagnostic');
        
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
                    // Store diagnosis ID in session storage
                    if (data.diagnosis_id) {
                        sessionStorage.setItem('diagnosis_id', data.diagnosis_id);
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
            showNotification('Erreur lors de l\'enregistrement du diagnostic: ' + error.message, 'error');
        });
    }

    function saveAndProceedToCAT() {
        // Get form data
        const form = document.getElementById('diagnosticForm');
        const formData = new FormData(form);
        formData.append('diagnostic_date', document.getElementById('diagnosticDate').value);
        formData.append('action', 'save_diagnostic');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        if (!formData.get('primary_diagnosis')) {
            showNotification('Veuillez entrer un diagnostic principal', 'error');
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
                    // Store diagnosis ID in session storage
                    if (data.diagnosis_id) {
                        sessionStorage.setItem('diagnosis_id', data.diagnosis_id);
                    }
                    // Proceed to CAT
                    setTimeout(() => {
                        updateProgressStep(3);
                        window.location.href = 'cat.php';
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
            showNotification('Erreur lors de l\'enregistrement du diagnostic: ' + error.message, 'error');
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