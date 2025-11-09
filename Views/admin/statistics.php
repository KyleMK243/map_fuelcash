<?php
/**
 * Statistiques Générales Super Admin
 */

$pageTitle = 'Statistiques';
$pageSubtitle = 'Analyse des performances globales du système';
$currentPage = 'statistics';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Statistiques Globales</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Analyse des performances globales du système</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-secondary">Aujourd'hui</button>
        <button class="btn btn-sm btn-secondary">Cette Semaine</button>
        <button class="btn btn-sm btn-primary">Ce Mois</button>
        <button class="btn btn-sm btn-secondary">Cette Année</button>
    </div>
</div>

<!-- KPI Cards -->
<div class="stats-row">
    <div class="stat-card green">
            <div class="stat-card-header">
                <div class="stat-card-label">Revenus Totaux</div>
                <div class="stat-card-icon"><i data-feather="dollar-sign"></i></div>
            </div>
            <div class="stat-card-value">$456K</div>
            <div class="stat-card-footer">
                <div class="stat-card-change positive">
                    <i data-feather="arrow-up"></i>
                    <span>+18.2%</span>
                </div>
            </div>
        </div>
    <div class="stat-card blue">
        <div class="stat-card-header">
            <div class="stat-card-label">Transactions</div>
            <div class="stat-card-icon"><i data-feather="credit-card"></i></div>
        </div>
        <div class="stat-card-value">12,847</div>
        <div class="stat-card-footer">
            <div class="stat-card-change positive">
                <i data-feather="arrow-up"></i>
                <span>+12.5%</span>
            </div>
        </div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div class="stat-card-label">Volume Carburant</div>
            <div class="stat-card-icon"><i data-feather="droplet"></i></div>
        </div>
        <div class="stat-card-value">2.4M L</div>
        <div class="stat-card-footer">
            <div class="stat-card-change positive">
                <i data-feather="arrow-up"></i>
                <span>+8.7%</span>
            </div>
        </div>
    </div>
    <div class="stat-card purple">
        <div class="stat-card-header">
            <div class="stat-card-label">Profit Moyen</div>
            <div class="stat-card-icon"><i data-feather="trending-up"></i></div>
        </div>
        <div class="stat-card-value">$35.50</div>
        <div class="stat-card-footer">
            <div class="stat-card-change positive">
                <i data-feather="arrow-up"></i>
                <span>+5.3%</span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="chart-card">
        <div class="chart-card-header">
            <h3 class="chart-card-title">Revenus par Corporate</h3>
            <div class="chart-card-actions">
                <button class="chart-card-btn">Mois</button>
                <button class="chart-card-btn">Trimestre</button>
                <button class="chart-card-btn">Année</button>
            </div>
        </div>
        <div class="chart-card-body">
            <canvas id="revenueChart" height="80"></canvas>
        </div>
    </div>
    
    <div class="chart-card">
        <div class="chart-card-header">
            <h3 class="chart-card-title">Répartition par Type</h3>
        </div>
        <div class="chart-card-body">
            <canvas id="typeChart" height="80"></canvas>
        </div>
    </div>
</div>

<!-- Top Performers -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="table-card">
        <div class="table-card-header">
            <h3 class="table-card-title">Top 5 Stations Performantes</h3>
        </div>
        <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Station</th>
                            <th>Revenus</th>
                            <th>Transactions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    1
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Station Total Gombe</div>
                                <small style="color: var(--text-secondary);">Total Corporation</small>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$45,230</td>
                            <td>1,847</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #94a3b8, #64748b); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    2
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Station Shell Limete</div>
                                <small style="color: var(--text-secondary);">Shell Congo</small>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$38,920</td>
                            <td>1,523</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #fb923c, #f97316); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    3
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Station Engen Matadi</div>
                                <small style="color: var(--text-secondary);">Engen Congo</small>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$32,450</td>
                            <td>1,289</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: var(--light-bg); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-primary); font-weight: 700;">
                                    4
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Station Puma Lubumbashi</div>
                                <small style="color: var(--text-secondary);">Puma Congo</small>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$28,670</td>
                            <td>1,156</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: var(--light-bg); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-primary); font-weight: 700;">
                                    5
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Station Total Kolwezi</div>
                                <small style="color: var(--text-secondary);">Total Corporation</small>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$25,340</td>
                            <td>1,034</td>
                        </tr>
                    </tbody>
                </table>
        </div>
    </div>
    
    <div class="table-card">
        <div class="table-card-header">
            <h3 class="table-card-title">Top 5 Corporates</h3>
        </div>
        <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Rang</th>
                            <th>Corporate</th>
                            <th>Revenus</th>
                            <th>Stations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #fbbf24, #f59e0b); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    1
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Total Corporation</div>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$156,780</td>
                            <td>45</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #94a3b8, #64748b); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    2
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Shell Congo</div>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$134,560</td>
                            <td>38</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #fb923c, #f97316); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    3
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Engen Congo</div>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$98,230</td>
                            <td>28</td>
                        </tr>
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background: var(--light-bg); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-primary); font-weight: 700;">
                                    4
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Puma Congo</div>
                            </td>
                            <td style="font-weight: 600; color: var(--success-color);">$67,450</td>
                            <td>21</td>
                        </tr>
                    </tbody>
                </table>
        </div>
    </div>
</div>

<!-- Connection Rate Chart -->
<div class="chart-card">
    <div class="chart-card-header">
        <h3 class="chart-card-title">Taux de Connexion des Stations (30 jours)</h3>
    </div>
    <div class="chart-card-body">
        <canvas id="connectionRateChart" height="80"></canvas>
    </div>
</div>

<script>
// Revenue by Corporate Chart
const revenueCtx = document.getElementById('revenueChart');
if (revenueCtx) {
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: ['Total Corp', 'Shell Congo', 'Engen Congo', 'Puma Congo'],
            datasets: [{
                label: 'Revenus ($)',
                data: [156780, 134560, 98230, 67450],
                backgroundColor: [
                    'rgba(99, 102, 241, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(139, 92, 246, 0.8)'
                ],
                borderRadius: 8,
                barThickness: 50
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + (value / 1000) + 'K';
                        }
                    }
                }
            }
        }
    });
}

// Type Distribution Chart
const typeCtx = document.getElementById('typeChart');
if (typeCtx) {
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Essence', 'Diesel', 'GPL'],
            datasets: [{
                data: [45, 40, 15],
                backgroundColor: [
                    '#6366f1',
                    '#10b981',
                    '#f59e0b'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                }
            },
            cutout: '70%'
        }
    });
}

// Connection Rate Chart
const connectionRateCtx = document.getElementById('connectionRateChart');
if (connectionRateCtx) {
    new Chart(connectionRateCtx, {
        type: 'line',
        data: {
            labels: Array.from({length: 30}, (_, i) => `J${i + 1}`),
            datasets: [{
                label: 'Taux de Connexion (%)',
                data: [88, 90, 92, 89, 91, 93, 94, 92, 90, 91, 93, 95, 94, 92, 91, 93, 94, 96, 95, 93, 92, 94, 95, 96, 94, 93, 91, 92, 93, 91],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 3,
                pointBackgroundColor: '#10b981'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 80,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

// Initialiser les icônes Feather
if (typeof feather !== 'undefined') {
    feather.replace();
}
</script>

</div>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
