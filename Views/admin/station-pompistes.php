<?php
/**
 * Gestion des Pompistes - Station
 */

$pageTitle = 'Mes Pompistes';
$currentPage = 'station-pompistes';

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

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Pompistes</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez tous vos employés pompistes</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPompisteModal">
        <i data-feather="user-plus"></i> Nouveau Pompiste
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalPompistes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Pompistes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalActifs" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Actifs</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalSuspendus" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Suspendus</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalInactifs" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Inactifs</p>
        </div>
    </div>
</div>

<!-- Liste des Pompistes -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="users" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Pompistes
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchPompistes">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nom Complet</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Date Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="pompistesTableBody">
                <tr>
                    <td colspan="6" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php include 'modals/pompiste-modals.php'; ?>

<script>
    const stationId = <?php echo $userId; ?>;
    
    function loadPompistes() {
        fetch(`<?php echo BASE_URL; ?>/api/pompistes`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayPompistes(data.pompistes);
                    updateStats(data.pompistes);
                }
            });
    }
    
    function displayPompistes(pompistes) {
        const tbody = document.getElementById('pompistesTableBody');
        if (pompistes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucun pompiste</td></tr>';
            return;
        }
        
        tbody.innerHTML = pompistes.map(p => `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                            ${p.name.substring(0, 2).toUpperCase()}
                        </div>
                        <div>
                            <div style="font-weight: 600;">${p.name}</div>
                        </div>
                    </div>
                </td>
                <td><code>${p.username}</code></td>
                <td>${p.email || '-'}</td>
                <td>
                    <span class="status-badge ${p.status === 'active' ? 'active' : p.status === 'suspended' ? 'pending' : 'inactive'}">
                        <span class="status-dot"></span>${p.status}
                    </span>
                </td>
                <td>${new Date(p.created_at).toLocaleDateString()}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewPompiste(${p.id})" title="Voir">
                            <i data-feather="eye"></i>
                        </button>
                        <button class="action-btn edit" onclick="editPompiste(${p.id})" title="Modifier">
                            <i data-feather="edit-2"></i>
                        </button>
                        <button class="action-btn delete" onclick="deletePompiste(${p.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(pompistes) {
        document.getElementById('totalPompistes').textContent = pompistes.length;
        const actifs = pompistes.filter(p => p.status === 'active').length;
        const suspendus = pompistes.filter(p => p.status === 'suspended').length;
        const inactifs = pompistes.filter(p => p.status === 'inactive').length;
        
        document.getElementById('totalActifs').textContent = actifs;
        document.getElementById('totalSuspendus').textContent = suspendus;
        document.getElementById('totalInactifs').textContent = inactifs;
    }
    
    function deletePompiste(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce pompiste?')) return;
        
        fetch(`<?php echo BASE_URL; ?>/api/pompistes/delete/${id}`, {
            method: 'POST'
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('Pompiste supprimé');
                loadPompistes();
            } else {
                alert('Erreur: ' + data.message);
            }
        });
    }
    
    function viewPompiste(id) {
        alert('Fonctionnalité de visualisation à venir');
    }
    
    function editPompiste(id) {
        alert('Fonctionnalité d\'édition à venir');
    }
    
    document.addEventListener('DOMContentLoaded', loadPompistes);
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
