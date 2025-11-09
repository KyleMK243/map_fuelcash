<?php
/**
 * Carte des Succursales - Station
 */

$pageTitle = 'Carte des Succursales';
$currentPage = 'station-carte';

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

// Ajouter Google Maps CSS
$additionalCSS = '<style>
#map { height: 600px; border-radius: 12px; }
</style>';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Carte des Succursales</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Visualisez toutes vos succursales sur la carte</p>
    </div>
    <a href="<?php echo BASE_URL; ?>/admin/station-succursales" class="btn btn-primary">
        <i data-feather="list"></i> Voir la Liste
    </a>
</div>

<!-- Carte -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="map" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Localisation des Succursales
        </h3>
        <div>
            <span id="markerCount" class="badge" style="background: #6366f1; color: white; padding: 0.5rem 1rem; border-radius: 8px;">
                0 succursales
            </span>
        </div>
    </div>
    <div class="table-card-body">
        <div id="map"></div>
    </div>
</div>

<!-- Légende -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="info" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Légende
                </h3>
            </div>
            <div class="table-card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div style="width: 20px; height: 20px; background: #10b981; border-radius: 50%;"></div>
                            <span>Succursale Active</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div style="width: 20px; height: 20px; background: #ef4444; border-radius: 50%;"></div>
                            <span>Succursale Inactive</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div style="width: 20px; height: 20px; background: #f59e0b; border-radius: 50%;"></div>
                            <span>Succursale Suspendue</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<script>
    const stationId = <?php echo $userId; ?>;
    let map;
    let markers = [];
    let infoWindows = [];
    
    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: -11.6667, lng: 27.4833 },
            zoom: 12
        });
        
        loadSuccursales();
    }
    
    function loadSuccursales() {
        fetch(`<?php echo BASE_URL; ?>/api/succursales`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    updateMap(data.succursales);
                }
            });
    }
    
    function updateMap(succursales) {
        // Effacer les marqueurs existants
        markers.forEach(m => m.setMap(null));
        markers = [];
        infoWindows.forEach(iw => iw.close());
        infoWindows = [];
        
        let count = 0;
        
        // Ajouter les nouveaux marqueurs
        succursales.forEach(s => {
            if (s.latitude && s.longitude) {
                count++;
                
                // Choisir la couleur selon le statut
                let color = '#10b981'; // Vert
                if (s.status === 'inactive') color = '#ef4444'; // Rouge
                if (s.status === 'suspended') color = '#f59e0b'; // Orange
                
                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(s.latitude), lng: parseFloat(s.longitude) },
                    map: map,
                    title: s.nom_succursale,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 10,
                        fillColor: color,
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 2
                    }
                });
                
                const infoContent = `
                    <div style="min-width: 200px; padding: 10px;">
                        <h6 style="margin: 0 0 8px 0; font-weight: 700;">${s.nom_succursale}</h6>
                        <p style="margin: 0; font-size: 13px;"><strong>Adresse:</strong> ${s.adresse || '-'}</p>
                        <p style="margin: 0; font-size: 13px;"><strong>Ville:</strong> ${s.ville || '-'}</p>
                        <p style="margin: 0; font-size: 13px;"><strong>Téléphone:</strong> ${s.telephone || '-'}</p>
                        <p style="margin: 4px 0 0 0;">
                            <span style="padding: 4px 8px; border-radius: 4px; background: ${s.status === 'active' ? '#10b981' : '#ef4444'}; color: white; font-size: 12px;">${s.status}</span>
                        </p>
                    </div>
                `;
                
                const infoWindow = new google.maps.InfoWindow({
                    content: infoContent
                });
                
                marker.addListener('click', () => {
                    infoWindows.forEach(iw => iw.close());
                    infoWindow.open(map, marker);
                });
                
                markers.push(marker);
                infoWindows.push(infoWindow);
            }
        });
        
        // Mettre à jour le compteur
        document.getElementById('markerCount').textContent = `${count} succursale${count > 1 ? 's' : ''}`;
        
        // Centrer la carte sur les marqueurs
        if (markers.length > 0) {
            const bounds = new google.maps.LatLngBounds();
            markers.forEach(marker => bounds.extend(marker.getPosition()));
            map.fitBounds(bounds);
        }
    }
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCokbp76WRQybewzj87ZwNeT6xdplTSyPA&callback=initMap&loading=async" async defer></script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
