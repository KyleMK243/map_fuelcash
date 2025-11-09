<?php
/**
 * Rapports - Station
 */

$pageTitle = 'Rapports';
$currentPage = 'station-rapports';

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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Rapports & Statistiques</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Consultez vos rapports d'activité</p>
    </div>
    <button class="btn btn-primary" onclick="exportRapport()">
        <i data-feather="download"></i> Exporter PDF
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
            <div class="col-md-3">
                <label class="form-label">Date Début</label>
                <input type="date" class="form-control" id="dateDebut" value="<?php echo date('Y-m-01'); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date Fin</label>
                <input type="date" class="form-control" id="dateFin" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Type de Rapport</label>
                <select class="form-select" id="typeRapport">
                    <option value="ventes">Ventes</option>
                    <option value="stock">Stock</option>
                    <option value="clients">Clients</option>
                    <option value="pompistes">Pompistes</option>
                </select>
            </div>
            <div class="col-md-3">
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
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">1,250,000 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Chiffre d'Affaires</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">5,420 L</h3>
            <p style="margin: 0; opacity: 0.9;">Volume Vendu</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">156</h3>
            <p style="margin: 0; opacity: 0.9;">Transactions</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">42</h3>
            <p style="margin: 0; opacity: 0.9;">Clients Actifs</p>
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

<!-- Top Performers -->
<div class="row">
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="award" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Top Pompistes
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Pompiste</th>
                            <th>Ventes</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge" style="background: #fbbf24; color: #000;">🥇 1</span></td>
                            <td><strong>Jean Kabongo</strong></td>
                            <td>45</td>
                            <td>450,000 FC</td>
                        </tr>
                        <tr>
                            <td><span class="badge" style="background: #d1d5db; color: #000;">🥈 2</span></td>
                            <td><strong>Marie Tshombe</strong></td>
                            <td>38</td>
                            <td>380,000 FC</td>
                        </tr>
                        <tr>
                            <td><span class="badge" style="background: #cd7f32; color: #fff;">🥉 3</span></td>
                            <td><strong>Paul Mbuyi</strong></td>
                            <td>32</td>
                            <td>320,000 FC</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="users" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Top Clients
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Client</th>
                            <th>Transactions</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge" style="background: #fbbf24; color: #000;">🥇 1</span></td>
                            <td><strong>Total Corporation</strong></td>
                            <td>28</td>
                            <td>560,000 FC</td>
                        </tr>
                        <tr>
                            <td><span class="badge" style="background: #d1d5db; color: #000;">🥈 2</span></td>
                            <td><strong>Shell Congo</strong></td>
                            <td>22</td>
                            <td>440,000 FC</td>
                        </tr>
                        <tr>
                            <td><span class="badge" style="background: #cd7f32; color: #fff;">🥉 3</span></td>
                            <td><strong>Engen Congo</strong></td>
                            <td>18</td>
                            <td>360,000 FC</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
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
                    data: [120000, 150000, 180000, 140000, 200000, 170000, 190000],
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
                    data: [60, 35, 5],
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
    
    function exportRapport() {
        alert('Export PDF en cours...');
    }
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
