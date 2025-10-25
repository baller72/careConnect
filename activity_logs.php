<?php
require_once 'config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Get activity logs
try {
    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT al.*, u.first_name, u.last_name FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 50");
    $stmt->execute();
    $logs = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Error fetching activity logs: " . $e->getMessage();
    $logs = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Care Connect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Activity Logs</h1>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Date/Time</th>
                                <th class="py-3 px-6 text-left">User</th>
                                <th class="py-3 px-6 text-left">Action Type</th>
                                <th class="py-3 px-6 text-left">Description</th>
                                <th class="py-3 px-6 text-left">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php foreach ($logs as $log): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left whitespace-nowrap">
                                        <?php echo htmlspecialchars(formatDate($log['created_at'], 'd/m/Y H:i:s')); ?>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <?php echo htmlspecialchars($log['first_name'] . ' ' . $log['last_name']); ?>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="px-2 py-1 rounded <?php echo $log['action_type'] === 'login' ? 'bg-green-200 text-green-800' : ($log['action_type'] === 'login_failed' ? 'bg-red-200 text-red-800' : 'bg-blue-200 text-blue-800'); ?>">
                                            <?php echo htmlspecialchars($log['action_type']); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left max-w-md">
                                        <?php echo htmlspecialchars($log['action_description']); ?>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <?php echo htmlspecialchars($log['ip_address']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>