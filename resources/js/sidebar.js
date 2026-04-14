// public/js/sidebar.js
// SIDEBAR INTERACTIVITY

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar-container');
    const menuItems = document.querySelectorAll('.sidebar-menu-item');
    const currentPath = window.location.pathname;
    
    // 1. Highlight Active Menu
    function highlightActiveMenu() {
        menuItems.forEach(item => {
            const href = item.getAttribute('href');
            if (href) {
                // Remove all active classes first
                item.classList.remove('sidebar-menu-active', 'bg-blue-50', 'text-blue-700', 'border-r-4', 'border-blue-500');
                
                // Check if current path matches
                if (currentPath === href || 
                    (href !== '/' && currentPath.startsWith(href)) ||
                    (currentPath.includes('jabatan') && href.includes('jabatan'))) {
                    
                    // Add active classes
                    item.classList.add('sidebar-menu-active', 'bg-blue-50', 'text-blue-700', 'border-r-4', 'border-blue-500');
                }
            }
        });
    }
    
    // 2. Mobile Sidebar Toggle
    function initMobileToggle() {
        const toggleBtn = document.getElementById('sidebar-toggle');
        const overlay = document.getElementById('sidebar-overlay');
        
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                if (overlay) {
                    overlay.classList.toggle('active');
                }
            });
            
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                });
            }
        }
    }
    
    // 3. Menu Item Click Animation
    function initMenuAnimations() {
        menuItems.forEach(item => {
            item.addEventListener('click', function(e) {
                // Add click animation
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 200);
                
                // Close mobile sidebar on click
                if (window.innerWidth < 768) {
                    sidebar.classList.remove('open');
                    const overlay = document.getElementById('sidebar-overlay');
                    if (overlay) overlay.classList.remove('active');
                }
            });
        });
    }
    
    // 4. Logout Confirmation
    function initLogoutConfirmation() {
        const logoutBtn = document.querySelector('.logout-btn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
                    e.preventDefault();
                }
            });
        }
    }
    
    // 5. Auto-collapse on mobile
    function handleResponsive() {
        if (window.innerWidth < 768 && sidebar) {
            sidebar.classList.remove('open');
        }
    }
    
    // Initialize all functions
    highlightActiveMenu();
    initMobileToggle();
    initMenuAnimations();
    initLogoutConfirmation();
    handleResponsive();
    
    // Listen for resize events
    window.addEventListener('resize', handleResponsive);
    
    // Dispatch custom event when sidebar is ready
    window.dispatchEvent(new CustomEvent('sidebar:ready'));
});

// Sidebar utility functions
window.Sidebar = {
    toggle: function() {
        const sidebar = document.querySelector('.sidebar-container');
        const overlay = document.getElementById('sidebar-overlay');
        
        if (sidebar) {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        }
    },
    
    close: function() {
        const sidebar = document.querySelector('.sidebar-container');
        const overlay = document.getElementById('sidebar-overlay');
        
        if (sidebar) sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('active');
    },
    
    open: function() {
        const sidebar = document.querySelector('.sidebar-container');
        const overlay = document.getElementById('sidebar-overlay');
        
        if (sidebar) sidebar.classList.add('open');
        if (overlay) overlay.classList.add('active');
    }
};