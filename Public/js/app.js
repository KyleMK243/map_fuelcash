/**
 * EcoFuelTrack - Admin Dashboard Scripts
 * Gestion des interactions et animations
 */

(function() {
    'use strict';
    
    // ==========================================
    // FEATHER ICONS - INITIALISATION GLOBALE
    // ==========================================
    // Fonction pour initialiser les icônes
    function initFeatherIcons() {
        if (typeof feather !== 'undefined') {
            feather.replace({
                width: 16,
                height: 16,
                'stroke-width': 2
            });
        }
    }
    
    // Initialiser immédiatement
    initFeatherIcons();
    
    // Réinitialiser après chargement DOM
    document.addEventListener('DOMContentLoaded', function() {
        initFeatherIcons();
    });
    
    // Réinitialiser après chaque modification DOM
    const observer = new MutationObserver(function() {
        initFeatherIcons();
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    
    // ==========================================
    // SIDEBAR TOGGLE (Mobile & Desktop)
    // ==========================================
    // Fonction globale pour toggle la sidebar
    window.toggleSidebar = function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        if (sidebar) {
            // Sur desktop (> 768px), on collapse la sidebar
            if (window.innerWidth > 768) {
                sidebar.classList.toggle('collapsed');
            } 
            // Sur mobile, on utilise active + overlay
            else if (sidebarOverlay) {
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            }
        }
    };
    
    // Sidebar Toggle avec Overlay
    const sidebarToggle = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarOverlay) {
        // Fermer sidebar en cliquant sur l'overlay
        sidebarOverlay.addEventListener('click', function() {
            if (sidebar) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }
    
    // Fermer sidebar sur redimensionnement si > 768px
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && sidebar && sidebarOverlay) {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // ==========================================
    // GLOBAL SEARCH
    // ==========================================
    const globalSearch = document.getElementById('globalSearch');
    
    if (globalSearch) {
        globalSearch.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            // Implement search logic here
            if (searchTerm.length > 2) {
                console.log('Searching for:', searchTerm);
                // TODO: Implement AJAX search
            }
        });
        
        // Search on Enter key
        globalSearch.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const searchTerm = e.target.value;
                console.log('Search submitted:', searchTerm);
                // TODO: Redirect to search results page
            }
        });
    }
    
    // ==========================================
    // NOTIFICATIONS DROPDOWN
    // ==========================================
    const notificationsBtn = document.getElementById('notificationsBtn');
    
    if (notificationsBtn) {
        notificationsBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            console.log('Notifications clicked');
            // TODO: Show notifications dropdown
            showNotification('Vous avez 3 nouvelles notifications', 'info');
        });
    }
    
    // ==========================================
    // MESSAGES DROPDOWN
    // ==========================================
    const messagesBtn = document.getElementById('messagesBtn');
    
    if (messagesBtn) {
        messagesBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            console.log('Messages clicked');
            // TODO: Show messages dropdown
            showNotification('Vous avez 5 nouveaux messages', 'info');
        });
    }
    
    // ==========================================
    // SETTINGS BUTTON
    // ==========================================
    const settingsBtn = document.getElementById('settingsBtn');
    
    if (settingsBtn) {
        settingsBtn.addEventListener('click', function() {
            console.log('Settings clicked');
            // TODO: Redirect to settings page or show settings modal
        });
    }
    
    // ==========================================
    // TOAST NOTIFICATION SYSTEM
    // ==========================================
    function showNotification(message, type = 'info', duration = 3000) {
        // Create toast container if it doesn't exist
        let toastContainer = document.getElementById('toastContainer');
        
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                display: flex;
                flex-direction: column;
                gap: 10px;
            `;
            document.body.appendChild(toastContainer);
        }
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        
        // Set color based on type
        let bgColor, icon;
        switch(type) {
            case 'success':
                bgColor = '#10b981';
                icon = '✓';
                break;
            case 'error':
                bgColor = '#ef4444';
                icon = '✕';
                break;
            case 'warning':
                bgColor = '#f59e0b';
                icon = '⚠';
                break;
            default:
                bgColor = '#3b82f6';
                icon = 'ℹ';
        }
        
        toast.style.cssText = `
            background: ${bgColor};
            color: white;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            animation: slideInRight 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        `;
        
        toast.innerHTML = `
            <span style="font-size: 20px;">${icon}</span>
            <span>${message}</span>
        `;
        
        toastContainer.appendChild(toast);
        
        // Auto remove after duration
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, duration);
    }
    
    // Add animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Make showNotification globally available
    window.showNotification = showNotification;
    
    // ==========================================
    // AJAX HELPER FUNCTIONS
    // ==========================================
    window.ajaxRequest = function(url, method = 'GET', data = null) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open(method, url, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-Token', csrfToken);
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        resolve(response);
                    } catch (e) {
                        resolve(xhr.responseText);
                    }
                } else {
                    reject({
                        status: xhr.status,
                        statusText: xhr.statusText
                    });
                }
            };
            
            xhr.onerror = function() {
                reject({
                    status: xhr.status,
                    statusText: xhr.statusText
                });
            };
            
            if (data) {
                xhr.send(JSON.stringify(data));
            } else {
                xhr.send();
            }
        });
    };
    
    // ==========================================
    // MODAL HELPER FUNCTIONS
    // ==========================================
    window.openModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    };
    
    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                bsModal.hide();
            }
        }
    };
    
    // ==========================================
    // CONFIRMATION DIALOG
    // ==========================================
    window.confirmAction = function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    };
    
    // ==========================================
    // TABLE SEARCH FUNCTIONALITY
    // ==========================================
    window.initTableSearch = function(searchInputId, tableId) {
        const searchInput = document.getElementById(searchInputId);
        const table = document.getElementById(tableId);
        
        if (searchInput && table) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
    };
    
    // ==========================================
    // TABLE SORTING
    // ==========================================
    window.initTableSort = function(tableId) {
        const table = document.getElementById(tableId);
        
        if (table) {
            const headers = table.querySelectorAll('thead th[data-sortable]');
            
            headers.forEach((header, index) => {
                header.style.cursor = 'pointer';
                header.innerHTML += ' <i class="bi bi-arrow-down-up" style="font-size: 12px; opacity: 0.5;"></i>';
                
                header.addEventListener('click', function() {
                    sortTable(table, index);
                });
            });
        }
    };
    
    function sortTable(table, columnIndex) {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.sort((a, b) => {
            const aText = a.cells[columnIndex].textContent.trim();
            const bText = b.cells[columnIndex].textContent.trim();
            
            return aText.localeCompare(bText, 'fr', { numeric: true });
        });
        
        rows.forEach(row => tbody.appendChild(row));
    }
    
    // ==========================================
    // FORM VALIDATION
    // ==========================================
    window.validateForm = function(formId) {
        const form = document.getElementById(formId);
        
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                    showNotification('Veuillez remplir tous les champs requis', 'error');
                }
                
                form.classList.add('was-validated');
            });
        }
    };
    
    // ==========================================
    // AUTO-REFRESH DATA (Optional)
    // ==========================================
    window.autoRefreshData = function(callback, interval = 30000) {
        setInterval(callback, interval);
    };
    
    // ==========================================
    // LOADING SPINNER
    // ==========================================
    window.showLoading = function() {
        let loader = document.getElementById('globalLoader');
        
        if (!loader) {
            loader = document.createElement('div');
            loader.id = 'globalLoader';
            loader.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 99999;
            `;
            loader.innerHTML = `
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center;">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p style="margin-top: 15px; color: #1a202c; font-weight: 600;">Chargement...</p>
                </div>
            `;
            document.body.appendChild(loader);
        }
        
        loader.style.display = 'flex';
    };
    
    window.hideLoading = function() {
        const loader = document.getElementById('globalLoader');
        if (loader) {
            loader.style.display = 'none';
        }
    };
    
    // ==========================================
    // INITIALIZE ON PAGE LOAD
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        console.log('EcoFuelTrack Admin Dashboard Loaded');
        
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Initialize Bootstrap tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Initialize Bootstrap popovers
        const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        popoverTriggerList.map(function(popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    });
    
})();
