<?php
$pageTitle = 'Notifications';
$pageSubtitle = 'Toutes vos notifications';
$currentPage = 'notifications';
require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Notifications</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez toutes vos notifications</p>
    </div>
    <button class="btn btn-outline-primary" onclick="markAllAsRead()">
        <i data-feather="check-circle"></i> Tout marquer comme lu
    </button>
</div>

<!-- Notification Filters -->
<div class="table-card" style="margin-bottom: 1.5rem;">
    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid #e5e7eb;">
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-primary" onclick="filterNotifications('all')">Toutes</button>
            <button class="btn btn-sm btn-outline-secondary" onclick="filterNotifications('unread')">Non lues</button>
            <button class="btn btn-sm btn-outline-secondary" onclick="filterNotifications('system')">Système</button>
            <button class="btn btn-sm btn-outline-secondary" onclick="filterNotifications('stations')">Stations</button>
            <button class="btn btn-sm btn-outline-secondary" onclick="filterNotifications('corporates')">Corporates</button>
        </div>
    </div>
</div>

<!-- Notifications List -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="bell"></i> Liste des Notifications
        </h3>
    </div>
    
    <div id="notificationsList">
        <!-- Notification Item 1 - Non lue -->
        <div class="notification-item unread" data-type="stations">
            <div class="notification-icon danger">
                <i data-feather="wifi-off"></i>
            </div>
            <div class="notification-content">
                <div class="notification-header">
                    <h6 class="notification-title">Station Hors Ligne</h6>
                    <span class="notification-time">Il y a 5 min</span>
                </div>
                <p class="notification-message">La station Shell Limete est hors ligne depuis 3 heures.</p>
                <div class="notification-actions">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewStation(2)">
                        <i data-feather="eye"></i> Voir la station
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="markAsRead(1)">
                        <i data-feather="check"></i> Marquer comme lu
                    </button>
                </div>
            </div>
        </div>

        <!-- Notification Item 2 - Non lue -->
        <div class="notification-item unread" data-type="corporates">
            <div class="notification-icon success">
                <i data-feather="briefcase"></i>
            </div>
            <div class="notification-content">
                <div class="notification-header">
                    <h6 class="notification-title">Nouveau Corporate Enregistré</h6>
                    <span class="notification-time">Il y a 1 heure</span>
                </div>
                <p class="notification-message">Le corporate "Puma Congo" a été ajouté avec succès au système.</p>
                <div class="notification-actions">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewCorporate(4)">
                        <i data-feather="eye"></i> Voir le corporate
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="markAsRead(2)">
                        <i data-feather="check"></i> Marquer comme lu
                    </button>
                </div>
            </div>
        </div>

        <!-- Notification Item 3 - Lue -->
        <div class="notification-item read" data-type="stations">
            <div class="notification-icon success">
                <i data-feather="wifi"></i>
            </div>
            <div class="notification-content">
                <div class="notification-header">
                    <h6 class="notification-title">Station Reconnectée</h6>
                    <span class="notification-time">Il y a 2 heures</span>
                </div>
                <p class="notification-message">La station Total Gombe est de nouveau en ligne.</p>
            </div>
        </div>

        <!-- Notification Item 4 - Lue -->
        <div class="notification-item read" data-type="system">
            <div class="notification-icon info">
                <i data-feather="info"></i>
            </div>
            <div class="notification-content">
                <div class="notification-header">
                    <h6 class="notification-title">Mise à Jour Système</h6>
                    <span class="notification-time">Il y a 5 heures</span>
                </div>
                <p class="notification-message">Le système a été mis à jour vers la version 1.2.0.</p>
            </div>
        </div>

        <!-- Notification Item 5 - Lue -->
        <div class="notification-item read" data-type="stations">
            <div class="notification-icon warning">
                <i data-feather="alert-triangle"></i>
            </div>
            <div class="notification-content">
                <div class="notification-header">
                    <h6 class="notification-title">Maintenance Programmée</h6>
                    <span class="notification-time">Hier</span>
                </div>
                <p class="notification-message">La station Engen Matadi sera en maintenance demain de 8h à 12h.</p>
            </div>
        </div>

        <!-- Notification Item 6 - Lue -->
        <div class="notification-item read" data-type="corporates">
            <div class="notification-icon info">
                <i data-feather="user-check"></i>
            </div>
            <div class="notification-content">
                <div class="notification-header">
                    <h6 class="notification-title">Compte Corporate Activé</h6>
                    <span class="notification-time">Il y a 2 jours</span>
                </div>
                <p class="notification-message">Le compte de Total Corporation a été activé avec succès.</p>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div style="padding: 1.5rem; border-top: 1px solid #e5e7eb; display: flex; justify-content: center;">
        <nav>
            <ul class="pagination mb-0">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">Précédent</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Suivant</a>
                </li>
            </ul>
        </nav>
    </div>
</div>

</div>

<style>
/* Notification Item Styles */
.notification-item {
    display: flex;
    gap: 1rem;
    padding: 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.2s ease;
    background: white;
}

.notification-item:hover {
    background: #f9fafb;
}

.notification-item.unread {
    background: #eff6ff;
    border-left: 4px solid var(--primary-color);
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.notification-icon.success {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.notification-icon.danger {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.notification-icon.warning {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.notification-icon.info {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.notification-icon i {
    width: 24px;
    height: 24px;
}

.notification-content {
    flex: 1;
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.notification-title {
    font-size: 15px;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.notification-time {
    font-size: 13px;
    color: #9ca3af;
}

.notification-message {
    font-size: 14px;
    color: #6b7280;
    margin: 0 0 1rem 0;
    line-height: 1.5;
}

.notification-actions {
    display: flex;
    gap: 0.5rem;
}

.notification-actions .btn {
    font-size: 13px;
    padding: 0.375rem 0.875rem;
}
</style>

<script>
function filterNotifications(type) {
    const items = document.querySelectorAll('.notification-item');
    const buttons = document.querySelectorAll('[onclick^="filterNotifications"]');
    
    // Update button states
    buttons.forEach(btn => {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-secondary');
    });
    event.target.classList.remove('btn-outline-secondary');
    event.target.classList.add('btn-primary');
    
    // Filter items
    items.forEach(item => {
        if (type === 'all') {
            item.style.display = 'flex';
        } else if (type === 'unread') {
            item.style.display = item.classList.contains('unread') ? 'flex' : 'none';
        } else {
            item.style.display = item.dataset.type === type ? 'flex' : 'none';
        }
    });
}

function markAsRead(id) {
    const item = event.target.closest('.notification-item');
    item.classList.remove('unread');
    item.classList.add('read');
    item.querySelector('.notification-actions').remove();
    showNotification('Notification marquée comme lue', 'success');
}

function markAllAsRead() {
    const unreadItems = document.querySelectorAll('.notification-item.unread');
    unreadItems.forEach(item => {
        item.classList.remove('unread');
        item.classList.add('read');
        const actions = item.querySelector('.notification-actions');
        if (actions) actions.remove();
    });
    showNotification(`${unreadItems.length} notification(s) marquée(s) comme lue(s)`, 'success');
}

function viewStation(id) {
    window.location.href = '<?php echo BASE_URL; ?>/admin/stations';
}

function viewCorporate(id) {
    window.location.href = '<?php echo BASE_URL; ?>/admin/corporates';
}

// Initialiser les icônes Feather
if (typeof feather !== 'undefined') {
    feather.replace();
}
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
