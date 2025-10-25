
<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="flex items-center justify-between px-6 py-4">
            <div class="flex items-center space-x-4">
                <!-- <button id="sidebarToggle" onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bars"></i>
                </button> -->
                <h2 id="pageTitle" class="text-xl font-semibold text-gray-800"><?php echo $page_title ?? 'Tableau de bord'; ?></h2>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <div
                    class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                    <?php echo $_SESSION['first_name'][0] . $_SESSION['last_name'][0]; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Content Area -->
    <main class="flex-1 overflow-y-auto p-6">