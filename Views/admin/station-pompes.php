<?php
/**
 * Gestion des Pompes - Station
 */

$pageTitle = 'Mes Pompes';
$currentPage = 'station-pompes';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    
    // Vérifier le rôle (station ou succursale)
    if (!in_array($userRole, ['station', 'succursale'])) {
        redirect('/admin/dashboard');
    }
    
    // Pour les succursales, utiliser l'ID de la succursale
    $entityId = $userRole === 'succursale' ? $userId : $userId;
} else {
    redirect('/login');
}

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Pompes</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez toutes vos pompes à carburant</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPompeModal">
        <i data-feather="plus-circle"></i> Nouvelle Pompe
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalPompes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Pompes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalActives" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Actives</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalMaintenance" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">En Maintenance</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalInactives" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Inactives</p>
        </div>
    </div>
</div>

<!-- Liste des Pompes -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="droplet" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Pompes
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchPompes">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Code Pompe</th>
                    <th>Type Produit</th>
                    <th>Statut</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Date Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="pompesTableBody">
                <tr>
                    <td colspan="7" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php include 'modals/pompe-modals.php'; ?>
<?php include VIEW_PATH . '/components/map-selector.php'; ?>

<script>
    const stationId = <?php echo $userId; ?>;
    
    function loadPompes() {
        fetch(`<?php echo BASE_URL; ?>/api/pompes`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayPompes(data.pompes);
                    updateStats(data.pompes);
                }
            });
    }
    
    function displayPompes(pompes) {
        const tbody = document.getElementById('pompesTableBody');
        if (pompes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Aucune pompe</td></tr>';
            return;
        }
        
        tbody.innerHTML = pompes.map(p => `
            <tr>
                <td><strong>${p.code_pompe}</strong></td>
                <td>
                    <span class="badge" style="background: ${p.type_produit === 'essence' ? '#10b981' : p.type_produit === 'diesel' ? '#f59e0b' : '#6366f1'}; color: white;">
                        ${p.type_produit}
                    </span>
                </td>
                <td>
                    <span class="status-badge ${p.statut === 'active' ? 'active' : p.statut === 'maintenance' ? 'pending' : 'inactive'}">
                        <span class="status-dot"></span>${p.statut}
                    </span>
                </td>
                <td>${p.latitude || '-'}</td>
                <td>${p.longitude || '-'}</td>
                <td>${new Date(p.created_at).toLocaleDateString()}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn edit" onclick="editPompe(${p.id})" title="Modifier">
                            <i data-feather="edit-2"></i>
                        </button>
                        <button class="action-btn delete" onclick="deletePompe(${p.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(pompes) {
        document.getElementById('totalPompes').textContent = pompes.length;
        const actives = pompes.filter(p => p.statut === 'active').length;
        const maintenance = pompes.filter(p => p.statut === 'maintenance').length;
        const inactives = pompes.filter(p => p.statut === 'inactive').length;
        
        document.getElementById('totalActives').textContent = actives;
        document.getElementById('totalMaintenance').textContent = maintenance;
        document.getElementById('totalInactives').textContent = inactives;
    }
    
    function deletePompe(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette pompe?')) return;
        
        fetch(`<?php echo BASE_URL; ?>/api/pompes/delete/${id}`, {
            method: 'POST'
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('Pompe supprimée');
                loadPompes();
            } else {
                alert('Erreur: ' + data.message);
            }
        });
    }
    
    function editPompe(id) {
        alert('Fonctionnalité d\'édition à venir');
    }
    
    document.addEventListener('DOMContentLoaded', loadPompes);
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
