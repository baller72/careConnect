<?php
require_once 'config.php';
require_once 'includes/auth.php';
$page_title = 'Test Chatbot';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/header_section.php';
?>

<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Test de l'Assistant Virtuel</h1>
    <p class="text-gray-600 mb-6">Cette page permet de tester le fonctionnement de l'assistant virtuel qui doit apparaître en bas à droite de l'écran.</p>
    
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Fonctionnalités de l'Assistant Virtuel</h2>
        <ul class="list-disc pl-6 text-gray-600 space-y-2">
            <li>Accessible depuis toutes les pages de l'application</li>
            <li>Aide aux fonctionnalités principales (patients, rendez-vous, traitements, etc.)</li>
            <li>Interface conviviale avec messages utilisateur et bot</li>
            <li>Indicateur de saisie pour une expérience interactive</li>
        </ul>
    </div>
    
    <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">Comment utiliser l'assistant ?</h3>
        <p class="text-blue-700 mb-3">Cliquez sur l'icône de chat en bas à droite de l'écran pour ouvrir l'assistant virtuel.</p>
        <p class="text-blue-700">Posez des questions comme :</p>
        <ul class="list-disc pl-6 text-blue-700 mt-2 space-y-1">
            <li>"Comment ajouter un patient ?"</li>
            <li>"Où trouver les rendez-vous ?"</li>
            <li>"Comment fonctionne la facturation ?"</li>
            <li>"Quels rapports sont disponibles ?"</li>
        </ul>
    </div>
</div>

<?php
include 'includes/footer.php';
?>