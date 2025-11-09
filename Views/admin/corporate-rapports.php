<?php
/**
 * Rapports - Corporate
 */

$pageTitle = 'Rapports';
$currentPage = 'corporate-rapports';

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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Rapports & Analyses</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Consultez vos rapports détaillés</p>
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
                    <option value="consommation">Consommation Carburant</option>
                    <option value="vehicules">Performance Véhicules</option>
                    <option value="chauffeurs">Performance Chauffeurs</option>
                    <option value="couts">Analyse des Coûts</option>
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
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">45,230 L</h3>
            <p style="margin: 0; opacity: 0.9;">Consommation Totale</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">2,500,000 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Coût Total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">12.5 L/100km</h3>
            <p style="margin: 0; opacity: 0.9;">Consommation Moyenne</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 style="font-size: 2rem; font-weight: 700; margin: 0;">362,400 km</h3>
            <p style="margin: 0; opacity: 0.9;">Distance Parcourue</p>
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
                    Évolution de la Consommation
                </h3>
            </div>
            <div class="table-card-body">
                <canvas id="consommationChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="pie-chart" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Répartition des Coûts
                </h3>
            </div>
            <div class="table-card-body">
                <canvas id="coutsChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tableaux de Performance -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="truck" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Top Véhicules - Consommation
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Véhicule</th>
                            <th>Consommation</th>
                            <th>Distance</th>
                            <th>Moyenne</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>🚌 Mercedes Sprinter</strong></td>
                            <td>15,420 L</td>
                            <td>98,500 km</td>
                            <td><span class="badge bg-success">15.6 L/100km</span></td>
                        </tr>
                        <tr>
                            <td><strong>🚗 Toyota Hilux</strong></td>
                            <td>12,350 L</td>
                            <td>105,200 km</td>
                            <td><span class="badge bg-success">11.7 L/100km</span></td>
                        </tr>
                        <tr>
                            <td><strong>🚚 Nissan Patrol</strong></td>
                            <td>17,460 L</td>
                            <td>89,700 km</td>
                            <td><span class="badge bg-warning">19.5 L/100km</span></td>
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
                    Top Chauffeurs - Performance
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Chauffeur</th>
                            <th>Missions</th>
                            <th>Distance</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="badge" style="background: #fbbf24; color: #000;">🥇</span>
                                <strong>Jean Kabongo</strong>
                            </td>
                            <td>45</td>
                            <td>12,500 km</td>
                            <td><span class="badge bg-success">9.5/10</span></td>
                        </tr>
                        <tr>
                            <td>
                                <span class="badge" style="background: #d1d5db; color: #000;">🥈</span>
                                <strong>Marie Tshombe</strong>
                            </td>
                            <td>38</td>
                            <td>10,200 km</td>
                            <td><span class="badge bg-success">9.2/10</span></td>
                        </tr>
                        <tr>
                            <td>
                                <span class="badge" style="background: #cd7f32; color: #fff;">🥉</span>
                                <strong>Paul Mbuyi</strong>
                            </td>
                            <td>32</td>
                            <td>8,900 km</td>
                            <td><span class="badge bg-info">8.8/10</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Analyse des Coûts -->
<div class="row">
    <div class="col-md-12">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="dollar-sign" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Détail des Coûts par Véhicule
                </h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Véhicule</th>
                            <th>Carburant</th>
                            <th>Maintenance</th>
                            <th>Assurance</th>
                            <th>Autres</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>🚌 Mercedes Sprinter</strong></td>
                            <td>850,000 FC</td>
                            <td>120,000 FC</td>
                            <td>45,000 FC</td>
                            <td>15,000 FC</td>
                            <td><strong>1,030,000 FC</strong></td>
                        </tr>
                        <tr>
                            <td><strong>🚗 Toyota Hilux</strong></td>
                            <td>680,000 FC</td>
                            <td>95,000 FC</td>
                            <td>38,000 FC</td>
                            <td>12,000 FC</td>
                            <td><strong>825,000 FC</strong></td>
                        </tr>
                        <tr>
                            <td><strong>🚚 Nissan Patrol</strong></td>
                            <td>970,000 FC</td>
                            <td>150,000 FC</td>
                            <td>52,000 FC</td>
                            <td>18,000 FC</td>
                            <td><strong>1,190,000 FC</strong></td>
                        </tr>
                        <tr style="background: #f8fafc; font-weight: 700;">
                            <td>TOTAL</td>
                            <td>2,500,000 FC</td>
                            <td>365,000 FC</td>
                            <td>135,000 FC</td>
                            <td>45,000 FC</td>
                            <td><strong>3,045,000 FC</strong></td>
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
    // Graphique de consommation
    const consommationCtx = document.getElementById('consommationChart');
    if (consommationCtx) {
        new Chart(consommationCtx, {
            type: 'bar',
            data: {
                labels: ['Semaine 1', 'Semaine 2', 'Semaine 3', 'Semaine 4'],
                datasets: [{
                    label: 'Consommation (Litres)',
                    data: [10500, 11200, 12300, 11230],
                    backgroundColor: '#6366f1'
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
    
    // Graphique des coûts
    const coutsCtx = document.getElementById('coutsChart');
    if (coutsCtx) {
        new Chart(coutsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Carburant', 'Maintenance', 'Assurance', 'Autres'],
                datasets: [{
                    data: [2500000, 365000, 135000, 45000],
                    backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#8b5cf6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    function genererRapport() {
        const type = document.getElementById('typeRapport').value;
        alert('Génération du rapport: ' + type);
    }
    
    function exportRapport() {
        alert('Export PDF en cours...');
    }
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
