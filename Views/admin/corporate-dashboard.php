<?php
/**
 * Dashboard Corporate
 */

$pageTitle = 'Dashboard Corporate';
$currentPage = 'corporates';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    $userName = $_SESSION['user_name'] ?? 'Corporate';
    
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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Bienvenue, <?php echo e($userName); ?></h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Vue d'ensemble de votre flotte et approvisionnements</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" onclick="window.location.href='<?php echo BASE_URL; ?>/admin/corporate-approvisionnements'">
            <i data-feather="droplet"></i> Nouvelle Commande
        </button>
    </div>
</div>

<!-- Statistiques Principales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p style="margin: 0; opacity: 0.9; font-size: 14px;">Total Véhicules</p>
                    <h3 id="totalVehicules" style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0 0 0;">0</h3>
                </div>
                <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                    <i data-feather="truck" style="width: 24px; height: 24px;"></i>
                </div>
            </div>
            <div style="font-size: 12px; opacity: 0.8;">
                <i data-feather="trending-up" style="width: 14px; height: 14px;"></i>
                <span id="vehiculesActifs">0</span> actifs
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p style="margin: 0; opacity: 0.9; font-size: 14px;">Total Chauffeurs</p>
                    <h3 id="totalChauffeurs" style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0 0 0;">0</h3>
                </div>
                <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                    <i data-feather="users" style="width: 24px; height: 24px;"></i>
                </div>
            </div>
            <div style="font-size: 12px; opacity: 0.8;">
                <i data-feather="check-circle" style="width: 14px; height: 14px;"></i>
                <span id="chauffeursActifs">0</span> disponibles
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p style="margin: 0; opacity: 0.9; font-size: 14px;">Commandes en Cours</p>
                    <h3 id="commandesEnCours" style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0 0 0;">0</h3>
                </div>
                <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                    <i data-feather="shopping-cart" style="width: 24px; height: 24px;"></i>
                </div>
            </div>
            <div style="font-size: 12px; opacity: 0.8;">
                <i data-feather="clock" style="width: 14px; height: 14px;"></i>
                En attente de livraison
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p style="margin: 0; opacity: 0.9; font-size: 14px;">Dépenses du Mois</p>
                    <h3 id="depensesMois" style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0 0 0;">0 FC</h3>
                </div>
                <div style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 10px;">
                    <i data-feather="dollar-sign" style="width: 24px; height: 24px;"></i>
                </div>
            </div>
            <div style="font-size: 12px; opacity: 0.8;">
                <i data-feather="calendar" style="width: 14px; height: 14px;"></i>
                Carburant & Maintenance
            </div>
        </div>
    </div>
</div>

<!-- Actions Rapides -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="zap" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Actions Rapides
                </h3>
            </div>
            <div class="table-card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="<?php echo BASE_URL; ?>/admin/corporate-vehicules" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                                <i data-feather="truck"></i>
                            </div>
                            <h4>Gérer Véhicules</h4>
                            <p>Ajouter ou modifier vos véhicules</p>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo BASE_URL; ?>/admin/corporate-chauffeurs" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                                <i data-feather="users"></i>
                            </div>
                            <h4>Gérer Chauffeurs</h4>
                            <p>Ajouter ou modifier vos chauffeurs</p>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo BASE_URL; ?>/admin/corporate-approvisionnements" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                <i data-feather="droplet"></i>
                            </div>
                            <h4>Commander Carburant</h4>
                            <p>Nouvelle commande d'approvisionnement</p>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo BASE_URL; ?>/admin/corporate-rapports" class="quick-action-card">
                            <div class="quick-action-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                                <i data-feather="bar-chart-2"></i>
                            </div>
                            <h4>Voir Rapports</h4>
                            <p>Statistiques et analyses</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dernières Commandes et Véhicules -->
<div class="row">
    <div class="col-md-8">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="shopping-cart" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Dernières Commandes
                </h3>
                <a href="<?php echo BASE_URL; ?>/admin/corporate-approvisionnements" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Date</th>
                            <th>Véhicules</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody id="dernieresCommandes">
                        <tr>
                            <td colspan="5" class="text-center">Chargement...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="alert-circle" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Alertes
                </h3>
            </div>
            <div class="table-card-body">
                <div id="alertes">
                    <div class="alert alert-warning mb-2">
                        <i data-feather="alert-triangle"></i>
                        <strong>Maintenance:</strong> 3 véhicules nécessitent une révision
                    </div>
                    <div class="alert alert-info mb-2">
                        <i data-feather="info"></i>
                        <strong>Permis:</strong> 2 permis expirent ce mois
                    </div>
                    <div class="alert alert-success mb-0">
                        <i data-feather="check-circle"></i>
                        <strong>Flotte:</strong> Tous les véhicules sont opérationnels
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<style>
.quick-action-card {
    display: block;
    padding: 1.5rem;
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
}

.quick-action-card:hover {
    border-color: #6366f1;
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(99, 102, 241, 0.1);
}

.quick-action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-bottom: 1rem;
}

.quick-action-icon i {
    width: 24px;
    height: 24px;
}

.quick-action-card h4 {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 0.5rem 0;
    color: #1a1a1a;
}

.quick-action-card p {
    font-size: 13px;
    color: #6b7280;
    margin: 0;
}
</style>

<script>
    // Charger les statistiques
    function loadStats() {
        // Véhicules
        fetch('<?php echo BASE_URL; ?>/api/vehicules')
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalVehicules').textContent = data.vehicules.length;
                    const actifs = data.vehicules.filter(v => v.statut === 'actif').length;
                    document.getElementById('vehiculesActifs').textContent = actifs;
                }
            });
        
        // Chauffeurs
        fetch('<?php echo BASE_URL; ?>/api/chauffeurs')
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('totalChauffeurs').textContent = data.chauffeurs.length;
                    const actifs = data.chauffeurs.filter(c => c.statut === 'actif').length;
                    document.getElementById('chauffeursActifs').textContent = actifs;
                }
            });
        
        // Approvisionnements
        fetch('<?php echo BASE_URL; ?>/api/approvisionnements')
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const enCours = data.approvisionnements.filter(a => a.statut === 'en_attente' || a.statut === 'en_cours').length;
                    document.getElementById('commandesEnCours').textContent = enCours;
                    
                    // Afficher dernières commandes
                    displayDernieresCommandes(data.approvisionnements.slice(0, 5));
                    
                    // Calculer dépenses du mois
                    const moisActuel = new Date().getMonth();
                    const depenses = data.approvisionnements
                        .filter(a => new Date(a.created_at).getMonth() === moisActuel)
                        .reduce((sum, a) => sum + parseFloat(a.montant_total), 0);
                    document.getElementById('depensesMois').textContent = depenses.toLocaleString('fr-FR') + ' FC';
                }
            });
    }
    
    function displayDernieresCommandes(commandes) {
        const tbody = document.getElementById('dernieresCommandes');
        
        if (commandes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Aucune commande</td></tr>';
            return;
        }
        
        const statutColors = {
            'en_attente': 'warning',
            'en_cours': 'info',
            'livre': 'success',
            'annule': 'danger'
        };
        
        const statutLabels = {
            'en_attente': 'En Attente',
            'en_cours': 'En Cours',
            'livre': 'Livré',
            'annule': 'Annulé'
        };
        
        tbody.innerHTML = commandes.map(c => `
            <tr>
                <td><strong>#${c.id}</strong></td>
                <td>${new Date(c.date_livraison).toLocaleDateString('fr-FR')}</td>
                <td><span class="badge bg-secondary">${c.nb_vehicules} véhicule(s)</span></td>
                <td><strong>${parseFloat(c.montant_total).toLocaleString('fr-FR')} FC</strong></td>
                <td><span class="badge bg-${statutColors[c.statut]}">${statutLabels[c.statut]}</span></td>
            </tr>
        `).join('');
    }
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        loadStats();
        feather.replace();
    });
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
