<!DOCTYPE html>
<html lang="fr" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Connect Physiotherapy - Gestion Clinique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link href="assets/styles.css" rel="stylesheet">
    <link href="assets/chatbot.css" rel="stylesheet">
    <!-- <script src="assets/patient_modals.js"></script> -->
    <script src="assets/chatbot.js"></script>
    <style>
        body {
            box-sizing: border-box;
        }

        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .file-upload {
            border: 2px dashed #cbd5e0;
            transition: all 0.3s ease;
        }

        .file-upload:hover {
            border-color: #4299e1;
            background-color: #f7fafc;
        }

        .progress-step {
            transition: all 0.3s ease;
        }

        .progress-step.active {
            background-color: #4299e1;
            color: white;
        }

        .progress-step.completed {
            background-color: #48bb78;
            color: white;
        }

        .session-card {
            transition: all 0.3s ease;
        }

        .session-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="h-full bg-gray-50 font-sans">
    <div class="flex h-full">