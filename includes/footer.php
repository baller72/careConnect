    </main>
</div>
</div>

<script>
    // Navigation functions
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');
        const sidebarItems = document.querySelectorAll('.sidebar-item');
        
        sidebar.classList.toggle('w-64');
        sidebar.classList.toggle('w-16');
        
        // Toggle visibility of text elements
        sidebarTexts.forEach(text => {
            text.classList.toggle('hidden');
        });
        
        // Adjust padding for items when sidebar is collapsed
        if (sidebar.classList.contains('w-16')) {
            sidebarItems.forEach(item => {
                item.classList.add('justify-center');
                item.classList.remove('px-6');
                item.classList.add('px-4');
            });
        } else {
            sidebarItems.forEach(item => {
                item.classList.remove('justify-center');
                item.classList.remove('px-4');
                item.classList.add('px-6');
            });
        }
    }

    function toggleTreatmentMenu() {
        const submenu = document.getElementById('treatmentSubmenu');
        const arrow = document.getElementById('treatmentArrow');

        submenu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white transition-all duration-300 transform translate-x-full`;

        const colors = {
            'success': 'bg-green-500',
            'error': 'bg-red-500',
            'warning': 'bg-yellow-500',
            'info': 'bg-blue-500'
        };

        notification.classList.add(colors[type]);
        notification.innerHTML = `
            <div class="flex items-center space-x-2">
                <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : type === 'warning' ? 'exclamation' : 'info'}-circle"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);

        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }
</script>
</body>
</html>