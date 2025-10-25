<?php
require_once 'config.php';
require_once 'includes/auth.php';

// This is a test script to verify the assessment flow functionality
$page_title = 'Test Assessment Flow';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Test Assessment Flow</h2>
        <p class="text-gray-600 mt-2">Test script to verify the assessment flow functionality</p>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Test Instructions</h3>
        <ol class="list-decimal list-inside space-y-2">
            <li>Go to <a href="evaluation.php" class="text-blue-600 hover:underline">Évaluation Clinique</a> and fill in the form</li>
            <li>Click "Continuer vers le diagnostic" to save and proceed</li>
            <li>Fill in the diagnostic form and click "Continuer vers la CAT"</li>
            <li>Fill in the CAT form and click "Continuer vers le bilan final"</li>
            <li>Fill in the final assessment form and click "Terminer le bilan"</li>
            <li>Check the database tables to verify data was saved correctly</li>
        </ol>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Database Verification</h3>
        <p class="mb-4">You can verify the data was saved by checking these tables:</p>
        <ul class="list-disc list-inside space-y-2">
            <li><code>clinical_evaluations</code> - Contains clinical evaluation data</li>
            <li><code>diagnoses</code> - Contains diagnostic data</li>
            <li><code>treatment_plans</code> - Contains treatment plan data</li>
            <li><code>treatment_goals</code> - Contains treatment goals data</li>
            <li><code>final_assessments</code> - Contains final assessment data</li>
            <li><code>activity_logs</code> - Contains activity logs</li>
        </ul>
    </div>
</div>

<?php
include 'includes/footer.php';
?>