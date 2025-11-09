<?php
/**
 * État des Stations en temps réel
 */

$pageTitle = 'État des Stations';
$pageSubtitle = 'Surveillance en temps réel de la connexion des stations';
$currentPage = 'station-status';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">État des Stations</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Surveillance en temps réel de la connexion des stations</p>
    </div>
</div>

<!-- Stats Overview -->
<div class="stats-row">
    <div class="stat-card green">
            <div class="stat-card-header">
                <div class="stat-card-label">Taux de Disponibilité</div>
                <div class="stat-card-icon"><i data-feather="check-circle"></i></div>
            </div>
            <div class="stat-card-value">91.2%</div>
            <div class="stat-card-footer">
                <small style="color: var(--text-secondary);">142 sur 156 stations</small>
            </div>
        </div>
    <div class="stat-card blue">
        <div class="stat-card-header">
            <div class="stat-card-label">Connectées</div>
            <div class="stat-card-icon"><i data-feather="wifi"></i></div>
        </div>
        <div class="stat-card-value">142</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div class="stat-card-label">Hors Ligne</div>
            <div class="stat-card-icon"><i data-feather="wifi-off"></i></div>
        </div>
        <div class="stat-card-value">14</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-card-header">
            <div class="stat-card-label">Temps Moyen Uptime</div>
            <div class="stat-card-icon"><i data-feather="clock"></i></div>
        </div>
        <div class="stat-card-value">23.5h</div>
    </div>
</div>

<!-- Connection Chart -->
<div class="chart-card" style="margin-bottom: 2rem;">
    <div class="chart-card-header">
        <h3 class="chart-card-title">Connexions des Stations (24h)</h3>
        <div class="chart-card-actions">
            <button class="chart-card-btn">Jour</button>
            <button class="chart-card-btn">Semaine</button>
            <button class="chart-card-btn">Mois</button>
        </div>
    </div>
    <div class="chart-card-body">
        <canvas id="connectionChart" height="80"></canvas>
    </div>
</div>

<!-- Stations Status Grid -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">État de Toutes les Stations</h3>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-secondary">
                <i data-feather="filter"></i> Filtrer
            </button>
            <button class="btn btn-sm btn-success" onclick="refreshStatus()">
                <i data-feather="refresh-cw"></i> Actualiser
            </button>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; padding: 1.5rem;">
        <!-- Station Card 1 -->
        <div class="card" style="border-radius: 12px; border: 1px solid #e2e8f0;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 style="font-weight: 600; margin-bottom: 4px;">Station Total Gombe</h6>
                        <small style="color: var(--text-secondary);">Total Corporation</small>
                    </div>
                    <span class="status-badge active">
                        <span class="status-dot"></span>
                        En ligne
                    </span>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Dernière connexion:</small>
                    <div style="font-weight: 600; font-size: 14px;">Il y a 2 minutes</div>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Uptime:</small>
                    <div style="font-weight: 600; font-size: 14px;">23h 45min</div>
                </div>
                <div class="progress" style="height: 6px; border-radius: 3px;">
                    <div class="progress-bar bg-success" style="width: 99%"></div>
                </div>
                <small style="color: var(--text-secondary); font-size: 11px;">99% disponibilité</small>
            </div>
        </div>
        
        <!-- Station Card 2 -->
        <div class="card" style="border-radius: 12px; border: 1px solid #e2e8f0;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 style="font-weight: 600; margin-bottom: 4px;">Station Shell Limete</h6>
                        <small style="color: var(--text-secondary);">Shell Congo</small>
                    </div>
                    <span class="status-badge inactive">
                        <span class="status-dot"></span>
                        Hors ligne
                    </span>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Dernière connexion:</small>
                    <div style="font-weight: 600; font-size: 14px;">Il y a 3 heures</div>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Uptime:</small>
                    <div style="font-weight: 600; font-size: 14px;">18h 12min</div>
                </div>
                <div class="progress" style="height: 6px; border-radius: 3px;">
                    <div class="progress-bar bg-danger" style="width: 76%"></div>
                </div>
                <small style="color: var(--text-secondary); font-size: 11px;">76% disponibilité</small>
            </div>
        </div>
        
        <!-- Station Card 3 -->
        <div class="card" style="border-radius: 12px; border: 1px solid #e2e8f0;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 style="font-weight: 600; margin-bottom: 4px;">Station Engen Matadi</h6>
                        <small style="color: var(--text-secondary);">Engen Congo</small>
                    </div>
                    <span class="status-badge active">
                        <span class="status-dot"></span>
                        En ligne
                    </span>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Dernière connexion:</small>
                    <div style="font-weight: 600; font-size: 14px;">Il y a 5 minutes</div>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Uptime:</small>
                    <div style="font-weight: 600; font-size: 14px;">24h 00min</div>
                </div>
                <div class="progress" style="height: 6px; border-radius: 3px;">
                    <div class="progress-bar bg-success" style="width: 100%"></div>
                </div>
                <small style="color: var(--text-secondary); font-size: 11px;">100% disponibilité</small>
            </div>
        </div>
        
        <!-- Station Card 4 -->
        <div class="card" style="border-radius: 12px; border: 1px solid #e2e8f0;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 style="font-weight: 600; margin-bottom: 4px;">Station Puma Lubumbashi</h6>
                        <small style="color: var(--text-secondary);">Puma Congo</small>
                    </div>
                    <span class="status-badge pending">
                        <span class="status-dot"></span>
                        Maintenance
                    </span>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Dernière connexion:</small>
                    <div style="font-weight: 600; font-size: 14px;">Il y a 1 heure</div>
                </div>
                <div class="mb-2">
                    <small style="color: var(--text-secondary);">Uptime:</small>
                    <div style="font-weight: 600; font-size: 14px;">20h 30min</div>
                </div>
                <div class="progress" style="height: 6px; border-radius: 3px;">
                    <div class="progress-bar bg-warning" style="width: 85%"></div>
                </div>
                <small style="color: var(--text-secondary); font-size: 11px;">85% disponibilité</small>
            </div>
        </div>
    </div>
</div>

<script>
// Connection Chart
const connectionCtx = document.getElementById('connectionChart');
if (connectionCtx) {
    new Chart(connectionCtx, {
        type: 'line',
        data: {
            labels: ['00h', '02h', '04h', '06h', '08h', '10h', '12h', '14h', '16h', '18h', '20h', '22h', '24h'],
            datasets: [{
                label: 'Stations Connectées',
                data: [138, 142, 145, 148, 150, 152, 154, 151, 149, 147, 145, 143, 142],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 4,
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
                    beginAtZero: true,
                    max: 160,
                    ticks: {
                        callback: function(value) {
                            return value;
                        }
                    }
                }
            }
        }
    });
}

function refreshStatus() {
    showNotification('Actualisation des statuts...', 'info');
    // TODO: Implement AJAX refresh
    setTimeout(() => {
        showNotification('Statuts actualisés avec succès!', 'success');
    }, 1000);
}

// Initialiser les icônes Feather
if (typeof feather !== 'undefined') {
    feather.replace();
}
</script>

</div>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
