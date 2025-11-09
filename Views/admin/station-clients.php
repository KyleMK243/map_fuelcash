<?php
/**
 * Gestion des Clients (Corporates) - Station
 */

$pageTitle = 'Mes Clients';
$currentPage = 'station-clients';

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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Clients (Corporates)</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez vos clients corporates</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">
        <i data-feather="plus-circle"></i> Nouveau Client
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalClients" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Clients</p>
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
            <h3 id="totalVehicules" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Véhicules</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalTransactions" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Transactions</p>
        </div>
    </div>
</div>

<!-- Liste des Clients -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="briefcase" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Clients Corporates
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchClients">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nom du Corporate</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Ville</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="clientsTableBody">
                <tr>
                    <td colspan="7" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Modal: Ajouter Client -->
<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="plus-circle"></i>
                    Nouveau Client Corporate
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addClientForm">
                    <?php echo csrfField(); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom du Corporate *</label>
                            <input type="text" class="form-control" name="nom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" name="telephone" placeholder="+243 XXX XXX XXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <input type="text" class="form-control" name="ville" placeholder="Lubumbashi">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adresse</label>
                        <textarea class="form-control" name="adresse" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addClientForm" class="btn btn-primary">
                    <i data-feather="save"></i>
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const stationId = <?php echo $userId; ?>;
    
    function loadClients() {
        fetch(`<?php echo BASE_URL; ?>/api/corporates`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayClients(data.corporates || []);
                    updateStats(data.corporates || []);
                }
            })
            .catch(err => {
                console.error('Erreur:', err);
                document.getElementById('clientsTableBody').innerHTML = 
                    '<tr><td colspan="7" class="text-center text-danger">Erreur de chargement</td></tr>';
            });
    }
    
    function displayClients(clients) {
        const tbody = document.getElementById('clientsTableBody');
        if (clients.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Aucun client</td></tr>';
            return;
        }
        
        tbody.innerHTML = clients.map(c => `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                            ${c.nom.substring(0, 2).toUpperCase()}
                        </div>
                        <div>
                            <div style="font-weight: 600;">${c.nom}</div>
                            <small style="color: #6b7280;">${c.ville || '-'}</small>
                        </div>
                    </div>
                </td>
                <td>${c.nom}</td>
                <td>${c.email || '-'}</td>
                <td>${c.telephone || '-'}</td>
                <td>${c.ville || '-'}</td>
                <td>
                    <span class="status-badge ${c.statut === 'actif' ? 'active' : 'inactive'}">
                        <span class="status-dot"></span>${c.statut}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewClient(${c.id})" title="Voir">
                            <i data-feather="eye"></i>
                        </button>
                        <button class="action-btn edit" onclick="editClient(${c.id})" title="Modifier">
                            <i data-feather="edit-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(clients) {
        document.getElementById('totalClients').textContent = clients.length;
        const actifs = clients.filter(c => c.statut === 'actif').length;
        document.getElementById('totalActifs').textContent = actifs;
        document.getElementById('totalVehicules').textContent = '0'; // À implémenter
        document.getElementById('totalTransactions').textContent = '0'; // À implémenter
    }
    
    function viewClient(id) {
        alert('Fonctionnalité de visualisation à venir');
    }
    
    function editClient(id) {
        alert('Fonctionnalité d\'édition à venir');
    }
    
    document.addEventListener('DOMContentLoaded', loadClients);
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
