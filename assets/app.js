// Care Connect JavaScript utilities

// Global variables
const BASE_URL = window.location.origin + '/careConnect';
const API_BASE_URL = BASE_URL + '/api';

// Utility functions
function showNotification(message, type = 'info') {
    // Remove any existing notifications
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white transition-all duration-300 transform translate-x-full`;
    
    // Set colors based on type
    const colors = {
        'success': 'bg-green-500',
        'error': 'bg-red-500',
        'warning': 'bg-yellow-500',
        'info': 'bg-blue-500'
    };
    
    notification.classList.add(colors[type] || colors['info']);
    notification.innerHTML = `
        <div class="flex items-center space-x-2">
            <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : type === 'warning' ? 'exclamation' : 'info'}-circle"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add to document
    document.body.appendChild(notification);
    
    // Show animation
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Hide after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Enhanced sidebar toggle functionality
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');
    const sidebarItems = document.querySelectorAll('.sidebar-item');
    const treatmentSubmenu = document.getElementById('treatmentSubmenu');
    
    // Toggle width classes
    sidebar.classList.toggle('w-64');
    sidebar.classList.toggle('w-16');
    
    // Handle text visibility with a slight delay for smoother transition
    if (sidebar.classList.contains('w-16')) {
        // Collapsing
        setTimeout(() => {
            sidebarTexts.forEach(text => {
                text.style.display = 'none';
            });
            
            // Hide treatment submenu when sidebar is collapsed
            if (treatmentSubmenu) {
                treatmentSubmenu.style.display = 'none';
            }
        }, 150);
    } else {
        // Expanding
        sidebarTexts.forEach(text => {
            text.style.display = 'inline';
        });
        
        // Show treatment submenu when sidebar is expanded (if it was open before)
        const treatmentArrow = document.getElementById('treatmentArrow');
        if (treatmentArrow && treatmentArrow.classList.contains('rotate-180') && treatmentSubmenu) {
            treatmentSubmenu.style.display = 'block';
        }
    }
}

// Patient functions
const patients = {
    getAll: function() {
        return api.get('/patients.php');
    },
    
    getById: function(id) {
        return api.get('/patients.php?id=' + id);
    },
    
    save: function(patientData) {
        return api.post('/patients.php', patientData);
    }
};

// DOM ready function
function domReady(callback) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
}

// Initialize when DOM is ready
domReady(function() {
    // Add any initialization code here
    console.log('Care Connect app initialized');
});

// Export for global use
window.showNotification = showNotification;
window.toggleSidebar = toggleSidebar;