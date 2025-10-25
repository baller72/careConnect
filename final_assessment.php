<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Bilan de Fin de Traitement';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';

$pdo = getPDO();
?>

<!-- Final Assessment Section -->
<div id="final-assessment-section" class="fade-in">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Bilan de Fin de Traitement</h2>
        <p class="text-gray-600 mt-2">Réalisez le bilan final de fin de traitement pour vos patients</p>
    </div>

    <!-- Progress Steps -->
    <div class="bg-white rounded-lg shadow mb-6 p-6">
        <div class="flex justify-between relative">
            <!-- Progress line -->
            <div class="absolute top-4 left-0 right-0 h-1 bg-gray-200 z-0"></div>
            <div class="absolute top-4 left-0 w-full h-1 bg-blue-500 z-10"></div>

            <!-- Steps -->
            <div class="progress-step completed relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium">Évaluation</span>
            </div>
            <div class="progress-step completed relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium">Diagnostic</span>
            </div>
            <div class="progress-step completed relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                    <i class="fas fa-check"></i>
                </div>
                <span class="text-sm font-medium">CAT</span>
            </div>
            <div class="progress-step active relative z-20 flex flex-col items-center">
                <div class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center mb-2">4</div>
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
                <label class="block text-sm font-medium text-gray-700 mb-2">Plan de traitement associé</label>
                <select id="treatmentPlanSelect" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Sélectionnez un plan de traitement</option>
                    <!-- Will be populated dynamically -->
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date du bilan</label>
                <input type="date" id="assessmentDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <!-- Final Assessment Form -->
    <form id="finalAssessmentForm">
        <input type="hidden" id="patientId" name="patient_id">
        <input type="hidden" id="treatmentPlanId" name="treatment_plan_id">
        <input type="hidden" name="action" value="save_final_assessment">
        
        <!-- Comparison with Initial Assessment -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Comparaison avec l'Évaluation Initiale</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Comparaison globale</label>
                        <textarea name="initial_comparison" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Comparaison avec l'évaluation initiale..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Comparaison avec les échelles</label>
                        <textarea name="scale_comparison" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Comparaison des résultats aux échelles utilisées..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Résultats</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Résultat global</label>
                        <select name="global_result" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez un résultat</option>
                            <option value="improvement">Amélioration</option>
                            <option value="stable">Stabilisation</option>
                            <option value="worsening">Aggravation</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pourcentage d'amélioration</label>
                        <input type="number" name="improvement_percentage" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="0-100%">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Conclusion thérapeutique</label>
                    <textarea name="therapeutic_conclusion" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Conclusion sur l'efficacité du traitement..."></textarea>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recommandations</label>
                    <textarea name="recommendations" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Recommandations post-traitement..."></textarea>
                </div>
            </div>
        </div>

        <!-- Follow-up -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Suite à Donner</h3>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Suite recommandée</label>
                    <div class="flex space-x-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="continuation_recommended" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">Continuer le traitement</span>
                        </label>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Préférences du patient</label>
                        <textarea name="patient_preferences" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Préférences exprimées par le patient..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de suivi</label>
                        <input type="date" name="follow_up_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de suivi</label>
                        <select name="continuation_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sélectionnez un type de suivi</option>
                            <option value="home">Suivi à domicile</option>
                            <option value="center">Suivi en centre</option>
                            <option value="teleconsultation">Téléconsultation</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Responsable du suivi</label>
                        <input type="text" name="follow_up_responsible" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nom du professionnel responsable du suivi...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Signature -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Signature</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Signature du thérapeute</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                            <i class="fas fa-signature text-2xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">Zone de signature</p>
                            <button type="button" class="mt-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Signer numériquement
                            </button>
                        </div>
                        <input type="hidden" name="therapist_signature" id="therapistSignature">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de signature</label>
                        <input type="date" name="signature_date" id="signatureDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="saveDraft()" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition-colors">
                Enregistrer comme brouillon
            </button>
            <button type="button" onclick="completeAssessment()" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                Terminer le bilan
            </button>
        </div>
    </form>
</div>

<script>
    // Initialize the dates
    document.addEventListener('DOMContentLoaded', function () {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('assessmentDate').value = today;
        document.getElementById('signatureDate').value = today;
        
        // Set patient from session storage if available
        const patientId = sessionStorage.getItem('patient_id');
        if (patientId) {
            document.getElementById('patientSelect').value = patientId;
            document.getElementById('patientId').value = patientId;
            loadTreatmentPlans(patientId);
        }
        
        // Load treatment plans when patient is selected
        document.getElementById('patientSelect').addEventListener('change', function() {
            const patientId = this.value;
            document.getElementById('patientId').value = patientId;
            loadTreatmentPlans(patientId);
        });
        
        // Update treatment plan ID when treatment plan is selected
        document.getElementById('treatmentPlanSelect').addEventListener('change', function() {
            document.getElementById('treatmentPlanId').value = this.value;
        });
    });

    function loadTreatmentPlans(patientId) {
        if (!patientId) return;
        
        // In a real application, you would fetch treatment plans from the server
        // For now, we'll just show a placeholder
        const treatmentPlanSelect = document.getElementById('treatmentPlanSelect');
        treatmentPlanSelect.innerHTML = '<option value="">Sélectionnez un plan de traitement</option>';
        
        // Get treatment plan ID from session storage if available
        const treatmentPlanId = sessionStorage.getItem('treatment_plan_id');
        if (treatmentPlanId) {
            // Add a placeholder option with the treatment plan ID
            const option = document.createElement('option');
            option.value = treatmentPlanId;
            option.textContent = 'Plan de traitement du ' + new Date().toLocaleDateString('fr-FR');
            option.selected = true;
            treatmentPlanSelect.appendChild(option);
            document.getElementById('treatmentPlanId').value = treatmentPlanId;
        }
    }

    // Final assessment functions
    function saveDraft() {
        // Get form data
        const form = document.getElementById('finalAssessmentForm');
        const formData = new FormData(form);
        formData.append('assessment_date', document.getElementById('assessmentDate').value);
        formData.append('action', 'save_final_assessment');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        if (!formData.get('treatment_plan_id')) {
            showNotification('Veuillez sélectionner un plan de traitement', 'error');
            return;
        }
        
        if (!formData.get('global_result')) {
            showNotification('Veuillez sélectionner un résultat global', 'error');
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
            showNotification('Erreur lors de l\'enregistrement du bilan final: ' + error.message, 'error');
        });
    }

    function completeAssessment() {
        // Get form data
        const form = document.getElementById('finalAssessmentForm');
        const formData = new FormData(form);
        formData.append('assessment_date', document.getElementById('assessmentDate').value);
        formData.append('action', 'save_final_assessment');
        
        // Validate required fields
        if (!formData.get('patient_id')) {
            showNotification('Veuillez sélectionner un patient', 'error');
            return;
        }
        
        if (!formData.get('treatment_plan_id')) {
            showNotification('Veuillez sélectionner un plan de traitement', 'error');
            return;
        }
        
        if (!formData.get('global_result')) {
            showNotification('Veuillez sélectionner un résultat global', 'error');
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
                    // Clear session storage
                    sessionStorage.removeItem('evaluation_id');
                    sessionStorage.removeItem('patient_id');
                    sessionStorage.removeItem('diagnosis_id');
                    sessionStorage.removeItem('treatment_plan_id');
                    // Redirect to home
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 2000);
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
            showNotification('Erreur lors de l\'enregistrement du bilan final: ' + error.message, 'error');
        });
    }
</script>

<?php
include 'includes/footer.php';
?>