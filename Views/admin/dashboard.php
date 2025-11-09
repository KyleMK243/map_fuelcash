<?php
/**
 * Dashboard Admin
 * Vue d'ensemble du système avec statistiques dynamiques
 */

// Définir les variables pour le header
$pageTitle = 'Tableau de bord';
$pageSubtitle = 'Vue d\'ensemble du système';
$currentPage = 'dashboard';

// Inclure le header
require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Tableau de bord</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Bienvenue, <?php echo e($user['name']); ?></p>
    </div>
    <div>
        <button class="btn btn-primary" onclick="window.location.reload()">
            <i data-feather="refresh-cw" style="width: 16px; height: 16px;"></i>
            Actualiser
        </button>
    </div>
</div>

<?php if (!empty($alertes)): ?>
<!-- Alertes -->
<div class="mb-4">
    <?php foreach ($alertes as $alerte): ?>
        <div class="alert alert-<?php echo $alerte['type']; ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 8px; margin-bottom: 10px;">
            <i data-feather="<?php echo $alerte['icon']; ?>" style="width: 20px; height: 20px;"></i>
            <span><?php echo e($alerte['message']); ?></span>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Stats Cards Row -->
<div class="stats-row">
    <!-- Corporates Card -->
    <div class="stat-card green">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Total Corporates</div>
            </div>
            <div class="stat-card-icon">
                <i data-feather="briefcase"></i>
            </div>
        </div>
        <div class="stat-card-value"><?php echo number_format($stats['total_corporates'] ?? 0); ?></div>
        <div class="stat-card-footer">
            <small style="color: var(--text-secondary);">Entreprises actives</small>
        </div>
    </div>
    
    <!-- Stations Card -->
    <div class="stat-card yellow">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Stations Actives</div>
            </div>
            <div class="stat-card-icon">
                <i data-feather="map-pin"></i>
            </div>
        </div>
        <div class="stat-card-value"><?php echo number_format($stats['total_stations'] ?? 0); ?></div>
        <div class="stat-card-footer">
            <small style="color: var(--text-secondary);">Stations opérationnelles</small>
        </div>
    </div>
    
    <!-- Vehicles Card -->
    <div class="stat-card purple">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Véhicules</div>
            </div>
            <div class="stat-card-icon">
                <i data-feather="truck"></i>
            </div>
        </div>
        <div class="stat-card-value"><?php echo number_format($stats['total_vehicules'] ?? 0); ?></div>
        <div class="stat-card-footer">
            <small style="color: var(--text-secondary);">Véhicules enregistrés</small>
        </div>
    </div>
    
    <!-- Chauffeurs Card -->
    <div class="stat-card blue">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-label">Chauffeurs</div>
            </div>
            <div class="stat-card-icon">
                <i data-feather="users"></i>
            </div>
        </div>
        <div class="stat-card-value"><?php echo number_format($stats['total_chauffeurs'] ?? 0); ?></div>
        <div class="stat-card-footer">
            <small style="color: var(--text-secondary);">Chauffeurs actifs</small>
        </div>
    </div>
</div>


<!-- Carte des Stations -->
<?php if (!empty($stations)): ?>
<div class="table-card mb-4">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="map" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Carte des Stations
        </h3>
        <small style="color: var(--text-secondary);"><?php echo count($stations); ?> station(s) avec GPS</small>
    </div>
    <div id="map" style="height: 400px; width: 100%; border-radius: 0 0 12px 12px;"></div>
</div>
<?php endif; ?>

<!-- Top Corporates -->
<?php if (!empty($top_corporates)): ?>
<div class="table-card mb-4">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="star" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Top 5 Corporates
        </h3>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Corporate</th>
                    <th>Type</th>
                    <th>Véhicules</th>
                    <th>Ravitaillements</th>
                    <th>Volume (L)</th>
                    <th>Montant (FC)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top_corporates as $index => $corp): ?>
                <tr>
                    <td>
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 50%; background: <?php echo $index == 0 ? 'linear-gradient(135deg, #fbbf24, #f59e0b)' : ($index == 1 ? 'linear-gradient(135deg, #94a3b8, #64748b)' : 'linear-gradient(135deg, #cd7f32, #b45309)'); ?>; color: white; font-weight: 700; font-size: 14px;">
                            <?php echo $index + 1; ?>
                        </span>
                    </td>
                    <td><strong><?php echo e($corp['nom']); ?></strong></td>
                    <td>
                        <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: #6366f1; padding: 4px 8px; border-radius: 6px;">
                            <?php echo e($corp['type_entreprise']); ?>
                        </span>
                    </td>
                    <td><?php echo number_format($corp['nombre_vehicules']); ?></td>
                    <td><?php echo number_format($corp['nombre_ravitaillements']); ?></td>
                    <td><?php echo number_format($corp['volume_total'], 2, ',', ' '); ?></td>
                    <td><strong style="color: var(--success-color);"><?php echo number_format($corp['montant_total'], 0, ',', ' '); ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Dernières Activités -->
<?php if (!empty($ravitaillements_recents)): ?>
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="clock" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            5 Dernières Activités
        </h3>
        <button class="btn btn-sm btn-secondary" onclick="window.location.reload()">
            <i data-feather="refresh-cw" style="width: 14px; height: 14px;"></i>
            Actualiser
        </button>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>DATE & HEURE</th>
                    <th>TYPE</th>
                    <th>UTILISATEUR</th>
                    <th>ACTION</th>
                    <th>DÉTAILS</th>
                    <th>STATUT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ravitaillements_recents as $activite): ?>
                <tr>
                    <td>
                        <div style="font-weight: 600; font-size: 13px;">
                            <?php echo date('d M Y', strtotime($activite['date_ravitaillement'])); ?>
                        </div>
                        <small style="color: var(--text-secondary);">
                            <?php echo date('H:i:s', strtotime($activite['date_ravitaillement'])); ?>
                        </small>
                    </td>
                    <td>
                        <?php if (isset($activite['type_activite']) && $activite['type_activite'] == 'vehicule_ajoute'): ?>
                            <span class="badge" style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                <i data-feather="truck" style="width: 12px; height: 12px;"></i> Véhicule
                            </span>
                        <?php elseif (isset($activite['type']) && $activite['type'] == 'credit'): ?>
                            <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                <i data-feather="arrow-down-circle" style="width: 12px; height: 12px;"></i> Crédit
                            </span>
                        <?php else: ?>
                            <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                <i data-feather="arrow-up-circle" style="width: 12px; height: 12px;"></i> Débit
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px;">
                                <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 13px;"><?php echo e($user['name']); ?></div>
                                <small style="color: var(--text-secondary); text-transform: capitalize;"><?php echo e($user['role']); ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?php if (isset($activite['type_activite']) && $activite['type_activite'] == 'vehicule_ajoute'): ?>
                            <strong>Ajout Véhicule</strong>
                        <?php elseif (isset($activite['type'])): ?>
                            <strong><?php echo $activite['type'] == 'credit' ? 'Crédit Portefeuille' : 'Débit Portefeuille'; ?></strong>
                        <?php else: ?>
                            <strong>Transaction</strong>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (isset($activite['type_activite']) && $activite['type_activite'] == 'vehicule_ajoute'): ?>
                            Véhicule "<?php echo e($activite['immatriculation']); ?>" enregistré
                            <?php if ($activite['corporate_nom']): ?>
                                pour <?php echo e($activite['corporate_nom']); ?>
                            <?php endif; ?>
                        <?php elseif (isset($activite['description']) && $activite['description']): ?>
                            <?php echo e($activite['description']); ?>
                        <?php elseif (isset($activite['corporate_nom']) && $activite['corporate_nom']): ?>
                            Corporate: <?php echo e($activite['corporate_nom']); ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status-badge active">
                            <span class="status-dot"></span>
                            Succès
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="clock" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            5 Dernières Activités
        </h3>
    </div>
    <div style="padding: 40px; text-align: center; color: var(--text-secondary);">
        <i data-feather="inbox" style="width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.5;"></i>
        <p>Aucune activité enregistrée pour le moment</p>
    </div>
</div>
<?php endif; ?>

</div>

<style>
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: #5558dd;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
}

.btn-secondary:hover {
    background: #e5e7eb;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status-badge.active {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.d-flex {
    display: flex;
}

.align-items-center {
    align-items: center;
}

.gap-2 {
    gap: 8px;
}

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.stat-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.stat-card-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-card.green .stat-card-icon {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
}

.stat-card.yellow .stat-card-icon {
    background: rgba(251, 191, 36, 0.1);
    color: #fbbf24;
}

.stat-card.purple .stat-card-icon {
    background: rgba(168, 85, 247, 0.1);
    color: #a855f7;
}

.stat-card.blue .stat-card-icon {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.stat-card-value {
    font-size: 32px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.stat-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
}

.table-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    overflow: hidden;
}

.table-card-header {
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-card-title {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    display: flex;
    align-items: center;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
}

.custom-table thead {
    background: #f9fafb;
}

.custom-table th {
    padding: 12px 20px;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.custom-table td {
    padding: 16px 20px;
    border-top: 1px solid #e5e7eb;
    font-size: 14px;
    color: #374151;
}

.custom-table tbody tr:hover {
    background: #f9fafb;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -10px;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
    padding: 0 10px;
}

@media (max-width: 768px) {
    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .stats-row {
        grid-template-columns: 1fr;
    }
}

/* Styles pour la carte Leaflet */
#map {
    z-index: 1;
}

.leaflet-popup-content-wrapper {
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.leaflet-popup-content {
    margin: 12px;
    font-family: inherit;
}

.station-popup h6 {
    margin: 0 0 8px 0;
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
}

.station-popup p {
    margin: 4px 0;
    font-size: 13px;
    color: #6b7280;
}

.station-popup .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    margin-top: 8px;
}
</style>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
    crossorigin=""/>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
    crossorigin=""></script>

<?php if (!empty($stations)): ?>
<script>
// Données des stations depuis PHP
const stationsData = <?php echo json_encode($stations); ?>;

// Initialiser la carte
document.addEventListener('DOMContentLoaded', function() {
    if (stationsData && stationsData.length > 0) {
        // Centre par défaut (Kinshasa, RDC)
        const defaultCenter = [-4.3276, 15.3136];
        const defaultZoom = 6;
        
        // Créer la carte
        const map = L.map('map').setView(defaultCenter, defaultZoom);
        
        // Ajouter la couche de tuiles OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Créer un groupe de marqueurs pour ajuster automatiquement le zoom
        const markers = [];
        
        // Ajouter les marqueurs pour chaque station
        stationsData.forEach(station => {
            if (station.latitude && station.longitude) {
                const lat = parseFloat(station.latitude);
                const lng = parseFloat(station.longitude);
                
                // Déterminer la couleur du marqueur selon le statut
                let markerColor = 'green';
                let statusText = 'Active';
                let statusClass = 'active';
                
                if (station.statut === 'inactif' || station.status === 'inactive') {
                    markerColor = 'red';
                    statusText = 'Inactive';
                    statusClass = 'inactive';
                } else if (station.status === 'maintenance') {
                    markerColor = 'orange';
                    statusText = 'Maintenance';
                    statusClass = 'maintenance';
                }
                
                // Créer l'icône personnalisée
                const customIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background-color: ${markerColor}; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                           </div>`,
                    iconSize: [30, 30],
                    iconAnchor: [15, 30],
                    popupAnchor: [0, -30]
                });
                
                // Créer le contenu du popup
                const popupContent = `
                    <div class="station-popup">
                        <h6>${station.nom || 'Station sans nom'}</h6>
                        <p><strong>Corporate:</strong> ${station.corporate_nom || 'N/A'}</p>
                        <p><strong>Adresse:</strong> ${station.adresse || 'N/A'}</p>
                        <p><strong>Ville:</strong> ${station.ville || 'N/A'}</p>
                        ${station.telephone ? `<p><strong>Tél:</strong> ${station.telephone}</p>` : ''}
                        <span class="status-badge ${statusClass}" style="background: ${markerColor === 'green' ? 'rgba(34, 197, 94, 0.1)' : markerColor === 'red' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(251, 191, 36, 0.1)'}; color: ${markerColor === 'green' ? '#22c55e' : markerColor === 'red' ? '#ef4444' : '#fbbf24'};">
                            <span class="status-dot"></span>
                            ${statusText}
                        </span>
                    </div>
                `;
                
                // Créer et ajouter le marqueur
                const marker = L.marker([lat, lng], { icon: customIcon })
                    .bindPopup(popupContent)
                    .addTo(map);
                
                markers.push(marker);
            }
        });
        
        // Ajuster le zoom pour afficher tous les marqueurs
        if (markers.length > 0) {
            const group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
    }
});
</script>
<?php endif; ?>

<?php
// Inclure le footer
require_once VIEW_PATH . '/includes/admin_footer.php';
?>
