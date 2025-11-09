<?php
/**
 * Dashboard Succursale
 */

$pageTitle = 'Dashboard Succursale';
$currentPage = 'succursale-dashboard';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    $userName = $_SESSION['user_name'] ?? 'Succursale';
    $stationId = $_SESSION['station_id'] ?? 0;
    
    // Vérifier que c'est bien une succursale
    if ($userRole !== 'succursale') {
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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Dashboard Succursale</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Bienvenue <?php echo e($userName); ?></p>
    </div>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalPompes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Pompes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalPompistes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Pompistes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalClients" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Clients</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalVentes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Ventes Aujourd'hui</p>
        </div>
    </div>
</div>

<!-- Onglets -->
<ul class="nav nav-tabs" id="succursaleTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0; margin-bottom: 2rem;">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pompes-tab" data-bs-toggle="tab" data-bs-target="#pompes" type="button" style="border: none; color: #64748b; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="droplet"></i>
            Pompes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pompistes-tab" data-bs-toggle="tab" data-bs-target="#pompistes" type="button" style="border: none; color: #64748b; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="users"></i>
            Pompistes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="clients-tab" data-bs-toggle="tab" data-bs-target="#clients" type="button" style="border: none; color: #64748b; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="briefcase"></i>
            Clients
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="ventes-tab" data-bs-toggle="tab" data-bs-target="#ventes" type="button" style="border: none; color: #64748b; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="shopping-cart"></i>
            Ventes
        </button>
    </li>
</ul>

<style>
.nav-tabs .nav-link:hover {
    color: #6366f1;
    border-color: transparent;
}
.nav-tabs .nav-link.active {
    color: #6366f1;
    border-bottom: 2px solid #6366f1;
    background: transparent;
}
</style>

<!-- Contenu des onglets -->
<div class="tab-content" id="succursaleTabsContent">
    <!-- Onglet Pompes -->
    <div class="tab-pane fade show active" id="pompes" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="droplet" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Liste des Pompes
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Code Pompe</th>
                            <th>Type Produit</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                        </tr>
                    </thead>
                    <tbody id="pompesTableBody">
                        <tr>
                            <td colspan="4" class="text-center">Chargement...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Onglet Pompistes -->
    <div class="tab-pane fade" id="pompistes" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="users" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Liste des Pompistes
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                        </tr>
                    </thead>
                    <tbody id="pompistesTableBody">
                        <tr>
                            <td colspan="5" class="text-center">Chargement...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Onglet Clients -->
    <div class="tab-pane fade" id="clients" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="briefcase" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Liste des Clients
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Ville</th>
                        </tr>
                    </thead>
                    <tbody id="clientsTableBody">
                        <tr>
                            <td colspan="4" class="text-center">Chargement...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Onglet Ventes -->
    <div class="tab-pane fade" id="ventes" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="shopping-cart" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Historique des Ventes
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Pompiste</th>
                            <th>Client</th>
                            <th>Produit</th>
                            <th>Quantité (L)</th>
                            <th>Montant Total</th>
                        </tr>
                    </thead>
                    <tbody id="ventesTableBody">
                        <tr>
                            <td colspan="6" class="text-center">Chargement...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>

<script>
    const succursaleId = <?php echo $userId; ?>;
    const stationId = <?php echo $stationId; ?>;
    
    // Charger les données (utilise les mêmes APIs que la station)
    function loadPompes() {
        // Simuler des données
        document.getElementById('totalPompes').textContent = '3';
    }
    
    function loadPompistes() {
        document.getElementById('totalPompistes').textContent = '5';
    }
    
    function loadClients() {
        document.getElementById('totalClients').textContent = '12';
    }
    
    function loadVentes() {
        document.getElementById('totalVentes').textContent = '8';
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        loadPompes();
        loadPompistes();
        loadClients();
        loadVentes();
    });
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
