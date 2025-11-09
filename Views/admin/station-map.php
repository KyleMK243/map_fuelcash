<?php
/**
 * Carte Interactive des Stations
 */

$pageTitle = 'Carte des Stations';
$pageSubtitle = 'Visualisation géographique de toutes les stations';
$currentPage = 'station-map';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCokbp76WRQybewzj87ZwNeT6xdplTSyPA&callback=initMap&loading=async" async defer></script>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Carte des Stations</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Visualisation géographique de toutes les stations</p>
    </div>
</div>

<!-- Map Filters -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <select class="form-select" id="filterCorporate" style="border-radius: 8px;">
        <option value="">Tous les Corporates</option>
        <option value="1">Total Corporation</option>
        <option value="2">Shell Congo</option>
        <option value="3">Engen Congo</option>
        <option value="4">Puma Congo</option>
    </select>
    <select class="form-select" id="filterStatus" style="border-radius: 8px;">
        <option value="">Tous les Statuts</option>
        <option value="online">En ligne</option>
        <option value="offline">Hors ligne</option>
    </select>
    <input type="text" class="form-control" id="searchMap" placeholder="Rechercher une station..." style="border-radius: 8px;">
    <button class="btn btn-primary w-100" onclick="applyFilters()">
        <i data-feather="filter"></i> Appliquer les Filtres
    </button>
</div>

<!-- Map Container -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="table-card" style="height: 600px;">
        <div id="map" style="width: 100%; height: 100%; border-radius: 12px;"></div>
    </div>
    
    <!-- Station Info Sidebar -->
    <div class="table-card" style="height: 600px; overflow-y: auto;">
        <!-- Default State -->
        <div id="noStationSelected" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; padding: 2rem; text-align: center;">
            <i data-feather="map-pin" style="width: 64px; height: 64px; color: #d1d5db; margin-bottom: 1rem;"></i>
            <h5 style="font-weight: 600; color: #6b7280; margin-bottom: 0.5rem;">Aucune station sélectionnée</h5>
            <p style="color: #9ca3af; font-size: 14px; margin: 0;">Cliquez sur une station sur la carte pour voir ses détails</p>
        </div>
        
        <!-- Station Info (Selected) -->
        <div id="stationInfo" style="display: none; height: 100%;">
            <div style="padding: 1.5rem; border-bottom: 2px solid #e2e8f0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 style="font-weight: 700; margin: 0;" id="selectedStationName">Station sélectionnée</h5>
                    <button onclick="closeStationInfo()" style="background: rgba(255,255,255,0.2); border: none; cursor: pointer; color: white; border-radius: 6px; padding: 4px 8px;">
                        <i data-feather="x" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>
                <small style="opacity: 0.9;" id="selectedCorporate">-</small>
            </div>
            
            <div style="padding: 1.5rem;">
                <!-- Statut -->
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small style="color: var(--text-secondary); font-weight: 600; text-transform: uppercase; font-size: 11px;">Statut</small>
                    </div>
                    <div id="selectedStatus">-</div>
                </div>
                
                <!-- Adresse -->
                <div class="mb-4">
                    <small style="color: var(--text-secondary); font-weight: 600; text-transform: uppercase; font-size: 11px; display: block; margin-bottom: 0.5rem;">
                        <i data-feather="map-pin" style="width: 14px; height: 14px;"></i> Adresse
                    </small>
                    <div style="font-size: 14px; color: #374151;" id="selectedAddress">-</div>
                </div>
                
                <!-- Dernière connexion -->
                <div class="mb-4">
                    <small style="color: var(--text-secondary); font-weight: 600; text-transform: uppercase; font-size: 11px; display: block; margin-bottom: 0.5rem;">
                        <i data-feather="clock" style="width: 14px; height: 14px;"></i> Dernière connexion
                    </small>
                    <div style="font-weight: 600; color: #374151;" id="selectedLastConnection">-</div>
                </div>
                
                <!-- Actions -->
                <div style="border-top: 1px solid #e5e7eb; padding-top: 1rem; margin-top: 2rem;">
                    <button class="btn btn-primary btn-sm w-100 mb-2" onclick="viewStationDetails()">
                        <i data-feather="eye" style="width: 16px; height: 16px;"></i> Voir les détails
                    </button>
                    <button class="btn btn-outline-secondary btn-sm w-100" onclick="centerMapOnStation()">
                        <i data-feather="crosshair" style="width: 16px; height: 16px;"></i> Centrer sur la carte
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stations List Below Map -->
<div class="table-card" style="margin-top: 1.5rem;">
    <div class="table-card-header">
        <h3 class="table-card-title">Liste des Stations</h3>
        <small style="color: var(--text-secondary);">156 stations au total</small>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; padding: 1.5rem;">
                <!-- Station Item 1 -->
                <div class="station-item" style="padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 1rem; cursor: pointer; transition: all 0.3s ease;" onclick="focusStation(1)">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 style="font-weight: 600; margin-bottom: 4px;">Station Total Gombe</h6>
                            <small style="color: var(--text-secondary);">Total Corporation</small>
                        </div>
                        <span class="status-badge active" style="font-size: 10px; padding: 4px 8px;">
                            <span class="status-dot" style="width: 6px; height: 6px;"></span>
                            En ligne
                        </span>
                    </div>
                    <div style="font-size: 13px; color: var(--text-secondary); margin-bottom: 8px;">
                        <i data-feather="map-pin"></i> Av. du Port, Gombe, Kinshasa
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        <i data-feather="clock"></i> Dernière connexion: Il y a 2 min
                    </div>
                </div>
                
                <!-- Station Item 2 -->
                <div class="station-item" style="padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 1rem; cursor: pointer; transition: all 0.3s ease;" onclick="focusStation(2)">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 style="font-weight: 600; margin-bottom: 4px;">Station Shell Limete</h6>
                            <small style="color: var(--text-secondary);">Shell Congo</small>
                        </div>
                        <span class="status-badge inactive" style="font-size: 10px; padding: 4px 8px;">
                            <span class="status-dot" style="width: 6px; height: 6px;"></span>
                            Hors ligne
                        </span>
                    </div>
                    <div style="font-size: 13px; color: var(--text-secondary); margin-bottom: 8px;">
                        <i data-feather="map-pin"></i> Blvd Lumumba, Limete, Kinshasa
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        <i data-feather="clock"></i> Dernière connexion: Il y a 3h
                    </div>
                </div>
                
                <!-- Station Item 3 -->
                <div class="station-item" style="padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 1rem; cursor: pointer; transition: all 0.3s ease;" onclick="focusStation(3)">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 style="font-weight: 600; margin-bottom: 4px;">Station Engen Matadi</h6>
                            <small style="color: var(--text-secondary);">Engen Congo</small>
                        </div>
                        <span class="status-badge active" style="font-size: 10px; padding: 4px 8px;">
                            <span class="status-dot" style="width: 6px; height: 6px;"></span>
                            En ligne
                        </span>
                    </div>
                    <div style="font-size: 13px; color: var(--text-secondary); margin-bottom: 8px;">
                        <i data-feather="map-pin"></i> Route Nationale, Matadi
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        <i data-feather="clock"></i> Dernière connexion: Il y a 5 min
                    </div>
                </div>
                
                <!-- Station Item 4 -->
                <div class="station-item" style="padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 1rem; cursor: pointer; transition: all 0.3s ease;" onclick="focusStation(4)">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 style="font-weight: 600; margin-bottom: 4px;">Station Puma Lubumbashi</h6>
                            <small style="color: var(--text-secondary);">Puma Congo</small>
                        </div>
                        <span class="status-badge active" style="font-size: 10px; padding: 4px 8px;">
                            <span class="status-dot" style="width: 6px; height: 6px;"></span>
                            En ligne
                        </span>
                    </div>
                    <div style="font-size: 13px; color: var(--text-secondary); margin-bottom: 8px;">
                        <i data-feather="map-pin"></i> Av. Lumumba, Lubumbashi
                    </div>
                    <div style="font-size: 12px; color: var(--text-secondary);">
                        <i data-feather="clock"></i> Dernière connexion: Il y a 1 min
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Map Legend -->
<div class="row g-3 mt-3">
    <div class="col-12">
        <div class="table-card">
            <div class="d-flex align-items-center justify-content-center gap-4 p-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 16px; height: 16px; background: var(--success-color); border-radius: 50%;"></div>
                    <span style="font-size: 14px; font-weight: 500;">Station En ligne</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 16px; height: 16px; background: var(--danger-color); border-radius: 50%;"></div>
                    <span style="font-size: 14px; font-weight: 500;">Station Hors ligne</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 16px; height: 16px; background: var(--warning-color); border-radius: 50%;"></div>
                    <span style="font-size: 14px; font-weight: 500;">Station en Maintenance</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.station-item:hover {
    background: var(--light-bg);
    border-color: var(--primary-color) !important;
    transform: translateX(4px);
}
</style>

<script>
// Variable globale pour la carte
let map;
let markers = {};

// Données des stations avec coordonnées
const stations = {
    1: {
        name: 'Station Total Gombe',
        corporate: 'Total Corporation',
        address: 'Av. du Port, Gombe, Kinshasa',
        lastConnection: 'Il y a 2 min',
        status: 'active',
        statusText: 'En ligne',
        lat: -4.3276,
        lng: 15.3136
    },
    2: {
        name: 'Station Shell Limete',
        corporate: 'Shell Congo',
        address: 'Blvd Lumumba, Limete, Kinshasa',
        lastConnection: 'Il y a 3h',
        status: 'inactive',
        statusText: 'Hors ligne',
        lat: -4.3850,
        lng: 15.2950
    },
    3: {
        name: 'Station Engen Matadi',
        corporate: 'Engen Congo',
        address: 'Route Nationale, Matadi',
        lastConnection: 'Il y a 5 min',
        status: 'active',
        statusText: 'En ligne',
        lat: -5.8167,
        lng: 13.4500
    },
    4: {
        name: 'Station Puma Lubumbashi',
        corporate: 'Puma Congo',
        address: 'Av. Lumumba, Lubumbashi',
        lastConnection: 'Il y a 1 min',
        status: 'active',
        statusText: 'En ligne',
        lat: -11.6792,
        lng: 27.4794
    }
};

function applyFilters() {
    const corporate = document.getElementById('filterCorporate').value;
    const status = document.getElementById('filterStatus').value;
    const search = document.getElementById('searchMap').value;
    
    showNotification('Filtres appliqués avec succès', 'success');
    // TODO: Implement filtering logic
}

function focusStation(stationId) {
    const station = stations[stationId];
    if (!station) return;
    
    // Cacher l'état par défaut et afficher les infos
    document.getElementById('noStationSelected').style.display = 'none';
    document.getElementById('stationInfo').style.display = 'block';
    
    // Remplir les informations
    document.getElementById('selectedStationName').textContent = station.name;
    document.getElementById('selectedCorporate').textContent = station.corporate;
    document.getElementById('selectedAddress').textContent = station.address;
    document.getElementById('selectedLastConnection').textContent = station.lastConnection;
    
    // Statut avec badge
    const statusBadge = `<span class="status-badge ${station.status}" style="font-size: 13px; padding: 6px 12px;">
        <span class="status-dot"></span>
        ${station.statusText}
    </span>`;
    document.getElementById('selectedStatus').innerHTML = statusBadge;
    
    // Réinitialiser les icônes
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    
    showNotification(`Station ${station.name} sélectionnée`, 'info');
}

function closeStationInfo() {
    document.getElementById('stationInfo').style.display = 'none';
    document.getElementById('noStationSelected').style.display = 'flex';
}

function viewStationDetails() {
    showNotification('Redirection vers les détails de la station...', 'info');
    // TODO: Redirect to station details page
}

function centerMapOnStation() {
    const stationName = document.getElementById('selectedStationName').textContent;
    // Trouver la station par son nom
    for (let id in stations) {
        if (stations[id].name === stationName) {
            const station = stations[id];
            map.setCenter({ lat: station.lat, lng: station.lng });
            map.setZoom(15);
            markers[id].infoWindow.open(map, markers[id].marker);
            showNotification('Carte centrée sur la station', 'success');
            break;
        }
    }
}

function initMap() {
    // Initialiser la carte centrée sur Lubumbashi
    map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: -11.6792, lng: 27.4794 },
        zoom: 12,
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: true
    });
    
    // Ajouter les marqueurs pour chaque station
    for (let id in stations) {
        const station = stations[id];
        
        // Créer le marqueur avec une icône personnalisée
        const marker = new google.maps.Marker({
            position: { lat: station.lat, lng: station.lng },
            map: map,
            title: station.name,
            icon: {
                path: google.maps.SymbolPath.CIRCLE,
                scale: 10,
                fillColor: station.status === 'active' ? '#10b981' : '#ef4444',
                fillOpacity: 1,
                strokeColor: '#ffffff',
                strokeWeight: 3
            }
        });
        
        // Créer le contenu de l'info window
        const infoWindowContent = `
            <div style="min-width: 200px; padding: 8px;">
                <h6 style="margin: 0 0 8px 0; font-weight: 600; color: #1a1a1a;">${station.name}</h6>
                <p style="margin: 0 0 4px 0; font-size: 13px; color: #6b7280;">${station.corporate}</p>
                <p style="margin: 0 0 8px 0; font-size: 12px; color: #9ca3af;">${station.address}</p>
                <span style="display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; background: ${station.status === 'active' ? '#d1fae5' : '#fee2e2'}; color: ${station.status === 'active' ? '#065f46' : '#991b1b'};">
                    ${station.statusText}
                </span>
            </div>
        `;
        
        const infoWindow = new google.maps.InfoWindow({
            content: infoWindowContent
        });
        
        // Ajouter un événement de clic sur le marqueur
        marker.addListener('click', function() {
            // Fermer toutes les autres info windows
            for (let otherId in markers) {
                markers[otherId].infoWindow.close();
            }
            infoWindow.open(map, marker);
            focusStation(id);
        });
        
        markers[id] = {
            marker: marker,
            infoWindow: infoWindow
        };
    }
    
    showNotification('Carte Google Maps chargée avec succès', 'success');
}

// Initialiser les icônes Feather au chargement
document.addEventListener('DOMContentLoaded', function() {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
});
</script>

</div>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
