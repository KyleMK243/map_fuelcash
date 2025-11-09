<?php
/**
 * Gestion des Succursales - Station
 */

$pageTitle = 'Mes Succursales';
$currentPage = 'station-succursales';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    
    if ($userRole !== 'station') {
        redirect('/admin/dashboard');
    }
} else {
    redirect('/login');
}

// Ajouter Leaflet CSS
$additionalCSS = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Succursales</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez toutes vos succursales</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSuccursaleModal">
        <i data-feather="plus-circle"></i> Nouvelle Succursale
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalSuccursales" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Succursales</p>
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
            <h3 id="totalInactives" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Inactives</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalVilles" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Villes</p>
        </div>
    </div>
</div>

<!-- Liste des Succursales -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="map-pin" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Succursales
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchSuccursales">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="succursalesTableBody">
                <tr>
                    <td colspan="7" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php include 'modals/succursale-modals.php'; ?>
<?php include VIEW_PATH . '/components/map-selector.php'; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const stationId = <?php echo $userId; ?>;
    
    function loadSuccursales() {
        fetch(`<?php echo BASE_URL; ?>/api/succursales`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displaySuccursales(data.succursales);
                    updateStats(data.succursales);
                }
            });
    }
    
    function displaySuccursales(succursales) {
        const tbody = document.getElementById('succursalesTableBody');
        if (succursales.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Aucune succursale</td></tr>';
            return;
        }
        
        tbody.innerHTML = succursales.map(s => `
            <tr>
                <td><strong>${s.nom_succursale}</strong></td>
                <td>${s.adresse || '-'}</td>
                <td>${s.ville || '-'}</td>
                <td>${s.telephone || '-'}</td>
                <td>${s.email || '-'}</td>
                <td><span class="status-badge ${s.status === 'active' ? 'active' : 'inactive'}"><span class="status-dot"></span>${s.status}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewSuccursale(${s.id})" title="Voir">
                            <i data-feather="eye"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteSuccursale(${s.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(succursales) {
        document.getElementById('totalSuccursales').textContent = succursales.length;
        const actives = succursales.filter(s => s.status === 'active').length;
        document.getElementById('totalActives').textContent = actives;
        document.getElementById('totalInactives').textContent = succursales.length - actives;
        const villes = [...new Set(succursales.map(s => s.ville).filter(v => v))].length;
        document.getElementById('totalVilles').textContent = villes;
    }
    
    function deleteSuccursale(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette succursale?')) return;
        
        fetch(`<?php echo BASE_URL; ?>/api/succursales/delete/${id}`, {
            method: 'POST'
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('Succursale supprimée');
                loadSuccursales();
            } else {
                alert('Erreur: ' + data.message);
            }
        });
    }
    
    document.addEventListener('DOMContentLoaded', loadSuccursales);
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
