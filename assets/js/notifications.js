/**
 * Système de Notifications Toast
 * Affiche des messages élégants de succès, erreur, avertissement et info
 */

class NotificationSystem {
    constructor() {
        this.container = null;
        this.init();
    }

    init() {
        // Créer le conteneur de notifications s'il n'existe pas
        if (!document.getElementById('toast-container')) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            this.container.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                display: flex;
                flex-direction: column;
                gap: 10px;
                max-width: 400px;
            `;
            document.body.appendChild(this.container);
        } else {
            this.container = document.getElementById('toast-container');
        }
    }

    show(message, type = 'info', duration = 4000) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        // Icônes selon le type
        const icons = {
            success: '<i data-feather="check-circle"></i>',
            error: '<i data-feather="x-circle"></i>',
            warning: '<i data-feather="alert-triangle"></i>',
            info: '<i data-feather="info"></i>'
        };

        // Couleurs selon le type
        const colors = {
            success: '#10b981',
            error: '#ef4444',
            warning: '#f59e0b',
            info: '#3b82f6'
        };

        toast.innerHTML = `
            <div style="
                background: white;
                border-left: 4px solid ${colors[type]};
                border-radius: 8px;
                padding: 16px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 300px;
                animation: slideIn 0.3s ease-out;
            ">
                <div style="color: ${colors[type]}; flex-shrink: 0;">
                    ${icons[type]}
                </div>
                <div style="flex: 1; color: #1f2937; font-size: 14px; line-height: 1.5;">
                    ${message}
                </div>
                <button onclick="this.closest('.toast').remove()" style="
                    background: none;
                    border: none;
                    color: #9ca3af;
                    cursor: pointer;
                    padding: 4px;
                    display: flex;
                    align-items: center;
                    flex-shrink: 0;
                ">
                    <i data-feather="x" style="width: 16px; height: 16px;"></i>
                </button>
            </div>
        `;

        this.container.appendChild(toast);

        // Initialiser les icônes Feather
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        // Animation d'entrée
        toast.style.animation = 'slideIn 0.3s ease-out';

        // Auto-suppression
        if (duration > 0) {
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
    }

    success(message, duration = 4000) {
        this.show(message, 'success', duration);
    }

    error(message, duration = 5000) {
        this.show(message, 'error', duration);
    }

    warning(message, duration = 4500) {
        this.show(message, 'warning', duration);
    }

    info(message, duration = 4000) {
        this.show(message, 'info', duration);
    }
}

// Créer une instance globale
window.notify = new NotificationSystem();

// Ajouter les animations CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }

    .toast {
        transition: all 0.3s ease;
    }

    .toast:hover {
        transform: translateX(-5px);
    }

    @media (max-width: 640px) {
        #toast-container {
            left: 10px;
            right: 10px;
            max-width: none;
        }
    }
`;
document.head.appendChild(style);
