<?php
/**
 * Rapports Pompiste
 */

$pageTitle = 'Mes Rapports';
$currentPage = 'pompiste-rapports';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    $userName = $_SESSION['user_name'] ?? 'Pompiste';
    
    // Vérifier que c'est bien un pompiste
    if ($userRole !== 'pompiste') {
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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Rapports</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Consultez vos performances</p>
    </div>
    <button class="btn btn-primary" onclick="window.print()">
        <i data-feather="printer"></i> Imprimer
    </button>
</div>

<!-- Filtres de Période -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="calendar" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Période du Rapport
        </h3>
    </div>
    <div class="table-card-body">
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Date Début</label>
                <input type="date" class="form-control" id="dateDebut" value="<?php echo date('Y-m-01'); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date Fin</label>
                <input type="date" class="form-control" id="dateFin" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button class="btn btn-primary w-100" onclick="genererRapport()">
                    <i data-feather="bar-chart-2"></i> Générer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques Globales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">156</h3>
            <p style="margin: 0; opacity: 0.9;">Total Ventes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">1,250,000 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Chiffre d'Affaires</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">5,420 L</h3>
            <p style="margin: 0; opacity: 0.9;">Volume Vendu</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">8,013 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Vente Moyenne</p>
        </div>
    </div>
</div>

<!-- Graphiques -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="trending-up" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Évolution des Ventes
                </h3>
            </div>
            <div class="table-card-body">
                <canvas id="ventesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="pie-chart" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Répartition Produits
                </h3>
            </div>
            <div class="table-card-body">
                <canvas id="produitsChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Détail des Ventes -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="list" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Détail des Ventes par Jour
        </h3>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Nombre de Ventes</th>
                    <th>Volume (L)</th>
                    <th>Montant (FC)</th>
                    <th>Vente Moyenne</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Lundi 21/10</strong></td>
                    <td>24</td>
                    <td>850 L</td>
                    <td>195,000 FC</td>
                    <td>8,125 FC</td>
                </tr>
                <tr>
                    <td><strong>Mardi 22/10</strong></td>
                    <td>28</td>
                    <td>920 L</td>
                    <td>210,000 FC</td>
                    <td>7,500 FC</td>
                </tr>
                <tr>
                    <td><strong>Mercredi 23/10</strong></td>
                    <td>22</td>
                    <td>780 L</td>
                    <td>178,000 FC</td>
                    <td>8,091 FC</td>
                </tr>
                <tr>
                    <td><strong>Jeudi 24/10</strong></td>
                    <td>26</td>
                    <td>890 L</td>
                    <td>203,000 FC</td>
                    <td>7,808 FC</td>
                </tr>
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td>TOTAL</td>
                    <td>100</td>
                    <td>3,440 L</td>
                    <td>786,000 FC</td>
                    <td>7,860 FC</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Graphique des ventes
    const ventesCtx = document.getElementById('ventesChart');
    if (ventesCtx) {
        new Chart(ventesCtx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Ventes (FC)',
                    data: [195000, 210000, 178000, 203000, 225000, 190000, 154500],
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
    
    // Graphique des produits
    const produitsCtx = document.getElementById('produitsChart');
    if (produitsCtx) {
        new Chart(produitsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Essence', 'Diesel', 'Autre'],
                datasets: [{
                    data: [65, 30, 5],
                    backgroundColor: ['#10b981', '#f59e0b', '#6366f1']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    function genererRapport() {
        alert('Génération du rapport...');
    }
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
