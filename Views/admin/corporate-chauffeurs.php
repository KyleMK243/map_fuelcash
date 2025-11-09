<?php
/**
 * Gestion des Chauffeurs - Corporate
 */

$pageTitle = 'Mes Chauffeurs';
$currentPage = 'corporate-chauffeurs';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    
    if ($userRole !== 'corporate') {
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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Chauffeurs</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez tous vos chauffeurs</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addChauffeurModal">
        <i data-feather="user-plus"></i> Nouveau Chauffeur
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalChauffeurs" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Chauffeurs</p>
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
            <h3 id="totalEnMission" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">En Mission</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalInactifs" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Inactifs</p>
        </div>
    </div>
</div>

<!-- Liste des Chauffeurs -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="users" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Chauffeurs
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchChauffeurs">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Chauffeur</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>N° Permis</th>
                    <th>Véhicule Assigné</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="chauffeursTableBody">
                <tr>
                    <td colspan="7" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Modal: Ajouter Chauffeur -->
<div class="modal fade" id="addChauffeurModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="user-plus"></i>
                    Nouveau Chauffeur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addChauffeurForm">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="corporate_id" value="<?php echo $userId; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom Complet *</label>
                            <input type="text" class="form-control" name="nom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone *</label>
                            <input type="tel" class="form-control" name="telephone" placeholder="+243 XXX XXX XXX" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="chauffeur@example.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">N° Permis de Conduire *</label>
                            <input type="text" class="form-control" name="numero_permis" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de Naissance</label>
                            <input type="date" class="form-control" name="date_naissance">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date d'Expiration Permis</label>
                            <input type="date" class="form-control" name="date_expiration_permis">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Véhicule Assigné</label>
                            <select class="form-select" name="vehicule_id">
                                <option value="">Aucun</option>
                                <!-- Liste des véhicules à charger dynamiquement -->
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" name="statut">
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                                <option value="en_conge">En Congé</option>
                            </select>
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
                <button type="submit" form="addChauffeurForm" class="btn btn-primary">
                    <i data-feather="save"></i>
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const corporateId = <?php echo $userId; ?>;
    
    // Données de démonstration
    const chauffeursDemo = [
        {
            id: 1,
            nom: 'Jean Kabongo',
            telephone: '+243 812 345 678',
            email: 'jean.k@example.com',
            numero_permis: 'DL-2024-001',
            vehicule: 'Toyota Hilux - ABC-123',
            statut: 'actif'
        },
        {
            id: 2,
            nom: 'Marie Tshombe',
            telephone: '+243 823 456 789',
            email: 'marie.t@example.com',
            numero_permis: 'DL-2024-002',
            vehicule: 'Nissan Patrol - XYZ-456',
            statut: 'en_mission'
        },
        {
            id: 3,
            nom: 'Paul Mbuyi',
            telephone: '+243 834 567 890',
            email: 'paul.m@example.com',
            numero_permis: 'DL-2024-003',
            vehicule: 'Non assigné',
            statut: 'actif'
        }
    ];
    
    function loadChauffeurs() {
        setTimeout(() => {
            displayChauffeurs(chauffeursDemo);
            updateStats(chauffeursDemo);
        }, 500);
    }
    
    function displayChauffeurs(chauffeurs) {
        const tbody = document.getElementById('chauffeursTableBody');
        if (chauffeurs.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Aucun chauffeur</td></tr>';
            return;
        }
        
        tbody.innerHTML = chauffeurs.map(c => `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; display: flex; align-items-center; justify-content: center; color: white; font-weight: 700;">
                            ${c.nom.substring(0, 2).toUpperCase()}
                        </div>
                        <div>
                            <div style="font-weight: 600;">${c.nom}</div>
                        </div>
                    </div>
                </td>
                <td>${c.telephone}</td>
                <td>${c.email}</td>
                <td><code>${c.numero_permis}</code></td>
                <td>${c.vehicule}</td>
                <td>
                    <span class="status-badge ${c.statut === 'actif' ? 'active' : c.statut === 'en_mission' ? 'pending' : 'inactive'}">
                        <span class="status-dot"></span>${c.statut}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewChauffeur(${c.id})" title="Voir">
                            <i data-feather="eye"></i>
                        </button>
                        <button class="action-btn edit" onclick="editChauffeur(${c.id})" title="Modifier">
                            <i data-feather="edit-2"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteChauffeur(${c.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(chauffeurs) {
        document.getElementById('totalChauffeurs').textContent = chauffeurs.length;
        const actifs = chauffeurs.filter(c => c.statut === 'actif').length;
        const enMission = chauffeurs.filter(c => c.statut === 'en_mission').length;
        const inactifs = chauffeurs.filter(c => c.statut === 'inactif').length;
        
        document.getElementById('totalActifs').textContent = actifs;
        document.getElementById('totalEnMission').textContent = enMission;
        document.getElementById('totalInactifs').textContent = inactifs;
    }
    
    function viewChauffeur(id) {
        alert('Détails du chauffeur #' + id);
    }
    
    function editChauffeur(id) {
        alert('Édition du chauffeur #' + id);
    }
    
    function deleteChauffeur(id) {
        if (confirm('Supprimer ce chauffeur?')) {
            alert('Chauffeur supprimé');
            loadChauffeurs();
        }
    }
    
    document.addEventListener('DOMContentLoaded', loadChauffeurs);
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
