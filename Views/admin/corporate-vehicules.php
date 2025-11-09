<?php
/**
 * Gestion des Véhicules - Corporate
 */

$pageTitle = 'Mes Véhicules';
$currentPage = 'corporate-vehicules';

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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Véhicules</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez votre flotte de véhicules (Bus & Voitures)</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehiculeModal">
        <i data-feather="plus-circle"></i> Nouveau Véhicule
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalVehicules" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Véhicules</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalOperationnels" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Opérationnels</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalMaintenance" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">En Maintenance</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalBus" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Bus</p>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="table-card mb-4">
    <div class="table-card-body">
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Type de Véhicule</label>
                <select class="form-select" id="filterType">
                    <option value="">Tous</option>
                    <option value="bus">Bus</option>
                    <option value="voiture">Voiture</option>
                    <option value="camion">Camion</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Statut</label>
                <select class="form-select" id="filterStatut">
                    <option value="">Tous</option>
                    <option value="operationnel">Opérationnel</option>
                    <option value="maintenance">En Maintenance</option>
                    <option value="hors_service">Hors Service</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Marque</label>
                <select class="form-select" id="filterMarque">
                    <option value="">Toutes</option>
                    <option value="Toyota">Toyota</option>
                    <option value="Nissan">Nissan</option>
                    <option value="Mercedes">Mercedes</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button class="btn btn-primary w-100" onclick="filterVehicules()">
                    <i data-feather="filter"></i> Filtrer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Liste des Véhicules -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="truck" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Véhicules
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchVehicules">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Véhicule</th>
                    <th>Immatriculation</th>
                    <th>Type</th>
                    <th>Chauffeur</th>
                    <th>Kilométrage</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="vehiculesTableBody">
                <tr>
                    <td colspan="7" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Modal: Ajouter Véhicule -->
<div class="modal fade" id="addVehiculeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="plus-circle"></i>
                    Nouveau Véhicule
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addVehiculeForm">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="corporate_id" value="<?php echo $userId; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type de Véhicule *</label>
                            <select class="form-select" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="bus">Bus</option>
                                <option value="voiture">Voiture</option>
                                <option value="camion">Camion</option>
                                <option value="pickup">Pickup</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Immatriculation *</label>
                            <input type="text" class="form-control" name="immatriculation" placeholder="ABC-123" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Marque *</label>
                            <input type="text" class="form-control" name="marque" placeholder="Toyota" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Modèle *</label>
                            <input type="text" class="form-control" name="modele" placeholder="Hilux" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Année</label>
                            <input type="number" class="form-control" name="annee" placeholder="2024" min="1990" max="2030">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Couleur</label>
                            <input type="text" class="form-control" name="couleur" placeholder="Blanc">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">N° Châssis</label>
                            <input type="text" class="form-control" name="numero_chassis">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kilométrage Actuel</label>
                            <input type="number" class="form-control" name="kilometrage" placeholder="50000">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Capacité Réservoir (L)</label>
                            <input type="number" class="form-control" name="capacite_reservoir" placeholder="80">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" name="statut">
                                <option value="operationnel">Opérationnel</option>
                                <option value="maintenance">En Maintenance</option>
                                <option value="hors_service">Hors Service</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Chauffeur Assigné</label>
                        <select class="form-select" name="chauffeur_id">
                            <option value="">Aucun</option>
                            <!-- Liste des chauffeurs à charger dynamiquement -->
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addVehiculeForm" class="btn btn-primary">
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
    const vehiculesDemo = [
        {
            id: 1,
            marque: 'Toyota',
            modele: 'Hilux',
            immatriculation: 'ABC-123',
            type: 'pickup',
            chauffeur: 'Jean Kabongo',
            kilometrage: 45000,
            statut: 'operationnel'
        },
        {
            id: 2,
            marque: 'Mercedes',
            modele: 'Sprinter',
            immatriculation: 'XYZ-456',
            type: 'bus',
            chauffeur: 'Marie Tshombe',
            kilometrage: 78000,
            statut: 'operationnel'
        },
        {
            id: 3,
            marque: 'Nissan',
            modele: 'Patrol',
            immatriculation: 'DEF-789',
            type: 'voiture',
            chauffeur: 'Non assigné',
            kilometrage: 32000,
            statut: 'maintenance'
        }
    ];
    
    function loadVehicules() {
        setTimeout(() => {
            displayVehicules(vehiculesDemo);
            updateStats(vehiculesDemo);
        }, 500);
    }
    
    function displayVehicules(vehicules) {
        const tbody = document.getElementById('vehiculesTableBody');
        if (vehicules.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Aucun véhicule</td></tr>';
            return;
        }
        
        const typeIcons = {
            'bus': '🚌',
            'voiture': '🚗',
            'camion': '🚚',
            'pickup': '🛻'
        };
        
        tbody.innerHTML = vehicules.map(v => `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; display: flex; align-items-center; justify-content: center; font-size: 20px;">
                            ${typeIcons[v.type] || '🚗'}
                        </div>
                        <div>
                            <div style="font-weight: 600;">${v.marque} ${v.modele}</div>
                            <small style="color: #6b7280;">${v.type}</small>
                        </div>
                    </div>
                </td>
                <td><code>${v.immatriculation}</code></td>
                <td>
                    <span class="badge" style="background: ${v.type === 'bus' ? '#8b5cf6' : '#6366f1'}; color: white;">
                        ${v.type}
                    </span>
                </td>
                <td>${v.chauffeur}</td>
                <td>${v.kilometrage.toLocaleString()} km</td>
                <td>
                    <span class="status-badge ${v.statut === 'operationnel' ? 'active' : v.statut === 'maintenance' ? 'pending' : 'inactive'}">
                        <span class="status-dot"></span>${v.statut}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewVehicule(${v.id})" title="Voir">
                            <i data-feather="eye"></i>
                        </button>
                        <button class="action-btn edit" onclick="editVehicule(${v.id})" title="Modifier">
                            <i data-feather="edit-2"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteVehicule(${v.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(vehicules) {
        document.getElementById('totalVehicules').textContent = vehicules.length;
        const operationnels = vehicules.filter(v => v.statut === 'operationnel').length;
        const maintenance = vehicules.filter(v => v.statut === 'maintenance').length;
        const bus = vehicules.filter(v => v.type === 'bus').length;
        
        document.getElementById('totalOperationnels').textContent = operationnels;
        document.getElementById('totalMaintenance').textContent = maintenance;
        document.getElementById('totalBus').textContent = bus;
    }
    
    function filterVehicules() {
        alert('Filtrage à implémenter');
    }
    
    function viewVehicule(id) {
        alert('Détails du véhicule #' + id);
    }
    
    function editVehicule(id) {
        alert('Édition du véhicule #' + id);
    }
    
    function deleteVehicule(id) {
        if (confirm('Supprimer ce véhicule?')) {
            alert('Véhicule supprimé');
            loadVehicules();
        }
    }
    
    document.addEventListener('DOMContentLoaded', loadVehicules);
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
