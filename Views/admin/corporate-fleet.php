<?php
/**
 * Gestion de Fleet - Corporate
 */

$pageTitle = 'Gestion de Fleet';
$currentPage = 'corporate-fleet';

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

// Ajouter Google Maps
$additionalCSS = '<style>
#fleetMap { height: 600px; border-radius: 12px; }
.vehicle-info-window { min-width: 250px; }
.fuel-gauge { 
    width: 100%; 
    height: 20px; 
    background: #e5e7eb; 
    border-radius: 10px; 
    overflow: hidden;
}
.fuel-level {
    height: 100%;
    transition: width 0.3s;
}
</style>';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Gestion de Fleet en Temps Réel</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Suivez tous vos véhicules en déplacement</p>
    </div>
    <div>
        <button class="btn btn-success me-2" onclick="refreshFleet()">
            <i data-feather="refresh-cw"></i> Actualiser
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#affectationModal">
            <i data-feather="map-pin"></i> Affecter à une Station
        </button>
    </div>
</div>

<!-- Statistiques Globales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalVehicules" style="font-size: 2rem; font-weight: 700; margin: 0;">12</h3>
            <p style="margin: 0; opacity: 0.9;">Véhicules Total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="enRoute" style="font-size: 2rem; font-weight: 700; margin: 0;">8</h3>
            <p style="margin: 0; opacity: 0.9;">En Route</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="enStation" style="font-size: 2rem; font-weight: 700; margin: 0;">3</h3>
            <p style="margin: 0; opacity: 0.9;">En Station</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="carburantFaible" style="font-size: 2rem; font-weight: 700; margin: 0;">2</h3>
            <p style="margin: 0; opacity: 0.9;">Carburant Faible</p>
        </div>
    </div>
</div>

<!-- Carte Google Maps -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="map" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Localisation en Temps Réel
        </h3>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick="centerMap()">
                <i data-feather="crosshair"></i> Centrer
            </button>
            <button class="btn btn-sm btn-outline-secondary" onclick="toggleTraffic()">
                <i data-feather="activity"></i> Trafic
            </button>
        </div>
    </div>
    <div class="table-card-body">
        <div id="fleetMap"></div>
    </div>
</div>

<!-- Liste des Véhicules en Temps Réel -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="truck" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            État des Véhicules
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
                    <th>Chauffeur</th>
                    <th>Statut</th>
                    <th>Station Affectée</th>
                    <th>Carburant</th>
                    <th>Dernière Position</th>
                    <th>Approvisionnement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="vehiculesTableBody">
                <tr>
                    <td colspan="8" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Alertes -->
<div class="row">
    <div class="col-md-12">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="alert-triangle" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Alertes et Notifications
                </h3>
            </div>
            <div class="table-card-body" id="alertesContainer">
                <!-- Alertes dynamiques -->
            </div>
        </div>
    </div>
</div>

</div>

<!-- Modal: Affectation Station -->
<div class="modal fade" id="affectationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="map-pin"></i>
                    Affecter un Véhicule à une Station
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="affectationForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Véhicule *</label>
                        <select class="form-select" name="vehicule_id" id="selectVehicule" required>
                            <option value="">Sélectionner un véhicule...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Station d'Affectation *</label>
                        <select class="form-select" name="station_id" required>
                            <option value="">Sélectionner une station...</option>
                            <option value="1">Station Total Gombe</option>
                            <option value="2">Station Shell Lubumbashi</option>
                            <option value="3">Station Engen Kasumbalesa</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date d'Affectation</label>
                        <input type="datetime-local" class="form-control" name="date_affectation" value="<?php echo date('Y-m-d\TH:i'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarques</label>
                        <textarea class="form-control" name="remarques" rows="2" placeholder="Instructions spéciales..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i data-feather="info"></i>
                        <strong>Note:</strong> Le véhicule sera suivi jusqu'à son approvisionnement à la station affectée.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="affectationForm" class="btn btn-primary">
                    <i data-feather="check"></i>
                    Affecter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Google Maps API -->
<script>
    let map;
    let markers = [];
    let trafficLayer;
    let infoWindows = [];
    
    // Données de démonstration des véhicules
    const vehiculesData = [
        {
            id: 1,
            nom: 'Mercedes Sprinter',
            immatriculation: 'ABC-123',
            type: 'bus',
            chauffeur: 'Jean Kabongo',
            statut: 'en_route',
            station_affectee: 'Station Total Gombe',
            carburant: 75,
            lat: -11.6667,
            lng: 27.4833,
            vitesse: 45,
            approvisionne: false,
            derniere_maj: 'Il y a 2 min'
        },
        {
            id: 2,
            nom: 'Toyota Hilux',
            immatriculation: 'XYZ-456',
            type: 'pickup',
            chauffeur: 'Marie Tshombe',
            statut: 'en_station',
            station_affectee: 'Station Shell Lubumbashi',
            carburant: 30,
            lat: -11.6700,
            lng: 27.4900,
            vitesse: 0,
            approvisionne: true,
            derniere_maj: 'Il y a 1 min'
        },
        {
            id: 3,
            nom: 'Nissan Patrol',
            immatriculation: 'DEF-789',
            type: 'voiture',
            chauffeur: 'Paul Mbuyi',
            statut: 'en_route',
            station_affectee: 'Station Engen Kasumbalesa',
            carburant: 60,
            lat: -11.6600,
            lng: 27.4700,
            vitesse: 60,
            approvisionne: false,
            derniere_maj: 'Il y a 3 min'
        },
        {
            id: 4,
            nom: 'Mercedes Bus',
            immatriculation: 'GHI-012',
            type: 'bus',
            chauffeur: 'Alice Mukendi',
            statut: 'en_route',
            station_affectee: 'Station Total Gombe',
            carburant: 20,
            lat: -11.6750,
            lng: 27.4850,
            vitesse: 40,
            approvisionne: false,
            derniere_maj: 'Il y a 1 min'
        }
    ];
    
    // Initialiser Google Maps
    function initMap() {
        map = new google.maps.Map(document.getElementById('fleetMap'), {
            center: { lat: -11.6667, lng: 27.4833 },
            zoom: 13,
            styles: [
                {
                    featureType: 'poi',
                    elementType: 'labels',
                    stylers: [{ visibility: 'off' }]
                }
            ]
        });
        
        trafficLayer = new google.maps.TrafficLayer();
        
        // Charger les véhicules
        loadVehicules();
        
        // Actualiser toutes les 30 secondes
        setInterval(refreshFleet, 30000);
    }
    
    function loadVehicules() {
        // Effacer les anciens marqueurs
        markers.forEach(marker => marker.setMap(null));
        markers = [];
        infoWindows.forEach(iw => iw.close());
        infoWindows = [];
        
        // Ajouter les marqueurs
        vehiculesData.forEach(vehicule => {
            const icon = getVehiculeIcon(vehicule);
            
            const marker = new google.maps.Marker({
                position: { lat: vehicule.lat, lng: vehicule.lng },
                map: map,
                title: vehicule.nom,
                icon: icon,
                animation: vehicule.statut === 'en_route' ? google.maps.Animation.DROP : null
            });
            
            const infoContent = createInfoWindowContent(vehicule);
            const infoWindow = new google.maps.InfoWindow({
                content: infoContent
            });
            
            marker.addListener('click', () => {
                infoWindows.forEach(iw => iw.close());
                infoWindow.open(map, marker);
            });
            
            markers.push(marker);
            infoWindows.push(infoWindow);
        });
        
        // Afficher dans le tableau
        displayVehiculesTable();
        updateStats();
        updateAlertes();
    }
    
    function getVehiculeIcon(vehicule) {
        let color = '#10b981'; // Vert par défaut
        if (vehicule.carburant < 30) color = '#ef4444'; // Rouge
        else if (vehicule.carburant < 50) color = '#f59e0b'; // Orange
        
        return {
            path: google.maps.SymbolPath.CIRCLE,
            scale: 10,
            fillColor: color,
            fillOpacity: 1,
            strokeColor: '#ffffff',
            strokeWeight: 2
        };
    }
    
    function createInfoWindowContent(vehicule) {
        const fuelColor = vehicule.carburant > 50 ? '#10b981' : vehicule.carburant > 30 ? '#f59e0b' : '#ef4444';
        
        return `
            <div class="vehicle-info-window" style="padding: 10px;">
                <h6 style="margin: 0 0 10px 0; font-weight: 700;">${vehicule.type === 'bus' ? '🚌' : vehicule.type === 'pickup' ? '🛻' : '🚗'} ${vehicule.nom}</h6>
                <p style="margin: 5px 0;"><strong>Immatriculation:</strong> ${vehicule.immatriculation}</p>
                <p style="margin: 5px 0;"><strong>Chauffeur:</strong> ${vehicule.chauffeur}</p>
                <p style="margin: 5px 0;"><strong>Station:</strong> ${vehicule.station_affectee}</p>
                <p style="margin: 5px 0;"><strong>Vitesse:</strong> ${vehicule.vitesse} km/h</p>
                <p style="margin: 5px 0;"><strong>Carburant:</strong></p>
                <div class="fuel-gauge">
                    <div class="fuel-level" style="width: ${vehicule.carburant}%; background: ${fuelColor};"></div>
                </div>
                <p style="margin: 5px 0; text-align: center;"><strong>${vehicule.carburant}%</strong></p>
                <p style="margin: 5px 0;"><strong>Approvisionnement:</strong> 
                    <span style="color: ${vehicule.approvisionne ? '#10b981' : '#ef4444'};">
                        ${vehicule.approvisionne ? '✅ Effectué' : '❌ En attente'}
                    </span>
                </p>
                <p style="margin: 5px 0; font-size: 12px; color: #6b7280;">${vehicule.derniere_maj}</p>
            </div>
        `;
    }
    
    function displayVehiculesTable() {
        const tbody = document.getElementById('vehiculesTableBody');
        
        tbody.innerHTML = vehiculesData.map(v => {
            const fuelColor = v.carburant > 50 ? 'success' : v.carburant > 30 ? 'warning' : 'danger';
            const statutBadge = v.statut === 'en_route' ? 'active' : 'pending';
            const approBadge = v.approvisionne ? 'bg-success' : 'bg-danger';
            
            return `
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="font-size: 24px;">${v.type === 'bus' ? '🚌' : v.type === 'pickup' ? '🛻' : '🚗'}</div>
                            <div>
                                <div style="font-weight: 600;">${v.nom}</div>
                                <small style="color: #6b7280;">${v.immatriculation}</small>
                            </div>
                        </div>
                    </td>
                    <td>${v.chauffeur}</td>
                    <td>
                        <span class="status-badge ${statutBadge}">
                            <span class="status-dot"></span>${v.statut === 'en_route' ? 'En Route' : 'En Station'}
                        </span>
                    </td>
                    <td>${v.station_affectee}</td>
                    <td>
                        <div class="progress" style="height: 20px; width: 100px;">
                            <div class="progress-bar bg-${fuelColor}" style="width: ${v.carburant}%">${v.carburant}%</div>
                        </div>
                    </td>
                    <td>${v.derniere_maj}</td>
                    <td>
                        <span class="badge ${approBadge}">
                            ${v.approvisionne ? '✅ Approvisionné' : '⏳ En attente'}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" onclick="focusVehicule(${v.id})" title="Localiser">
                                <i data-feather="crosshair"></i>
                            </button>
                            <button class="action-btn edit" onclick="affecterVehicule(${v.id})" title="Affecter">
                                <i data-feather="map-pin"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
        
        feather.replace();
    }
    
    function updateStats() {
        document.getElementById('totalVehicules').textContent = vehiculesData.length;
        document.getElementById('enRoute').textContent = vehiculesData.filter(v => v.statut === 'en_route').length;
        document.getElementById('enStation').textContent = vehiculesData.filter(v => v.statut === 'en_station').length;
        document.getElementById('carburantFaible').textContent = vehiculesData.filter(v => v.carburant < 30).length;
    }
    
    function updateAlertes() {
        const container = document.getElementById('alertesContainer');
        let alertes = [];
        
        vehiculesData.forEach(v => {
            if (v.carburant < 30 && !v.approvisionne) {
                alertes.push(`
                    <div class="alert alert-danger mb-2">
                        <strong>🚨 ${v.nom} (${v.immatriculation})</strong><br>
                        Niveau de carburant critique (${v.carburant}%) - Approvisionnement urgent requis
                    </div>
                `);
            } else if (v.carburant < 50 && !v.approvisionne) {
                alertes.push(`
                    <div class="alert alert-warning mb-2">
                        <strong>⚠️ ${v.nom} (${v.immatriculation})</strong><br>
                        Niveau de carburant faible (${v.carburant}%) - Planifier approvisionnement
                    </div>
                `);
            }
            
            if (v.statut === 'en_station' && v.approvisionne) {
                alertes.push(`
                    <div class="alert alert-success mb-2">
                        <strong>✅ ${v.nom} (${v.immatriculation})</strong><br>
                        Approvisionnement effectué à ${v.station_affectee}
                    </div>
                `);
            }
        });
        
        if (alertes.length === 0) {
            container.innerHTML = '<p class="text-muted">Aucune alerte</p>';
        } else {
            container.innerHTML = alertes.join('');
        }
    }
    
    function focusVehicule(id) {
        const vehicule = vehiculesData.find(v => v.id === id);
        if (vehicule) {
            map.setCenter({ lat: vehicule.lat, lng: vehicule.lng });
            map.setZoom(15);
            
            const markerIndex = vehiculesData.indexOf(vehicule);
            google.maps.event.trigger(markers[markerIndex], 'click');
        }
    }
    
    function affecterVehicule(id) {
        const vehicule = vehiculesData.find(v => v.id === id);
        if (vehicule) {
            document.getElementById('selectVehicule').value = id;
            new bootstrap.Modal(document.getElementById('affectationModal')).show();
        }
    }
    
    function centerMap() {
        if (markers.length > 0) {
            const bounds = new google.maps.LatLngBounds();
            markers.forEach(marker => bounds.extend(marker.getPosition()));
            map.fitBounds(bounds);
        }
    }
    
    function toggleTraffic() {
        if (trafficLayer.getMap()) {
            trafficLayer.setMap(null);
        } else {
            trafficLayer.setMap(map);
        }
    }
    
    function refreshFleet() {
        loadVehicules();
        alert('Fleet actualisé!');
    }
    
    // Charger les véhicules dans le select
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('selectVehicule');
        vehiculesData.forEach(v => {
            const option = document.createElement('option');
            option.value = v.id;
            option.textContent = `${v.nom} (${v.immatriculation}) - ${v.chauffeur}`;
            select.appendChild(option);
        });
        
        // Gérer la soumission du formulaire
        document.getElementById('affectationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Véhicule affecté avec succès!');
            bootstrap.Modal.getInstance(document.getElementById('affectationModal')).hide();
            this.reset();
        });
    });
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCokbp76WRQybewzj87ZwNeT6xdplTSyPA&callback=initMap&loading=async" async defer></script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
