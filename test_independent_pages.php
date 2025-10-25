<?php
require_once 'config.php';
require_once 'includes/auth.php';

$page_title = 'Test Independent Pages';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Test Independent Pages</h2>
        <p class="text-gray-600 mt-2">Test that each assessment page can save data independently</p>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">How to Test</h3>
        <ol class="list-decimal list-inside space-y-2">
            <li>Go to each assessment page individually (Evaluation, Diagnostic, CAT, Final Assessment)</li>
            <li>Fill in the form with test data</li>
            <li>Click "Save Draft" or "Save and Continue"</li>
            <li>Verify that the data is saved to the database without requiring previous steps</li>
        </ol>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Direct Links</h3>
        <ul class="space-y-2">
            <li><a href="evaluation.php" class="text-blue-600 hover:underline">Évaluation Clinique</a></li>
            <li><a href="diagnostic.php" class="text-blue-600 hover:underline">Diagnostic Clinique</a></li>
            <li><a href="cat.php" class="text-blue-600 hover:underline">Conduite À Tenir</a></li>
            <li><a href="final_assessment.php" class="text-blue-600 hover:underline">Bilan Final</a></li>
        </ul>
    </div>
</div>

<?php
include 'includes/footer.php';
?>