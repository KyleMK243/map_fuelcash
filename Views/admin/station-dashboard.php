<?php
/**
 * Dashboard Station - Gestion des succursales, pompes et pompistes
 */

$pageTitle = 'Gestion Station';
$currentPage = 'station-dashboard';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    $userName = $_SESSION['user_name'] ?? 'Station';
    
    // Vérifier que c'est bien une station
    if ($userRole !== 'station') {
        redirect('/admin/dashboard');
    }
} else {
    redirect('/login');
}

// Ajouter Google Maps CSS
$additionalCSS = '<style>
#map { height: 500px; border-radius: 12px; }
.stat-card { margin-bottom: 1.5rem; }
</style>';

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Gestion Station</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez vos succursales, pompes et pompistes</p>
    </div>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalSuccursales" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Succursales</p>
        </div>
    </div>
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
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalActifs" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Actifs</p>
        </div>
    </div>
</div>

<!-- Onglets -->
<ul class="nav nav-tabs" id="stationTabs" role="tablist" style="border-bottom: 2px solid #e2e8f0; margin-bottom: 2rem;">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="succursales-tab" data-bs-toggle="tab" data-bs-target="#succursales" type="button" style="border: none; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="map-pin"></i> Succursales
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="map-tab" data-bs-toggle="tab" data-bs-target="#map-view" type="button" style="border: none; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="map"></i> Carte
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pompes-tab" data-bs-toggle="tab" data-bs-target="#pompes" type="button" style="border: none; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="droplet"></i> Pompes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pompistes-tab" data-bs-toggle="tab" data-bs-target="#pompistes" type="button" style="border: none; padding: 1rem 1.5rem; font-weight: 500;">
            <i data-feather="users"></i> Pompistes
        </button>
    </li>
</ul>

<!-- Contenu des onglets -->
<div class="tab-content" id="stationTabsContent">
    <!-- Onglet Succursales -->
    <div class="tab-pane fade show active" id="succursales" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="map-pin" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Liste des Succursales
                </h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSuccursaleModal">
                    <i data-feather="plus-circle"></i> Nouvelle Succursale
                </button>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Ville</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="succursalesTableBody">
                        <tr>
                            <td colspan="6" class="text-center">Chargement...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Onglet Carte -->
    <div class="tab-pane fade" id="map-view" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="map" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Carte des Succursales
                </h3>
            </div>
            <div class="table-card-body">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <!-- Onglet Pompes -->
    <div class="tab-pane fade" id="pompes" role="tabpanel">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="droplet" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Liste des Pompes
                </h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPompeModal">
                    <i data-feather="plus-circle"></i> Nouvelle Pompe
                </button>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Code Pompe</th>
                            <th>Type Produit</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pompesTableBody">
                        <tr>
                            <td colspan="5" class="text-center">Chargement...</td>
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
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPompisteModal">
                    <i data-feather="user-plus"></i> Nouveau Pompiste
                </button>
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pompistesTableBody">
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

<?php include 'modals/succursale-modals.php'; ?>
<?php include 'modals/pompe-modals.php'; ?>
<?php include 'modals/pompiste-modals.php'; ?>
<?php include VIEW_PATH . '/components/map-selector.php'; ?>

<script>
    // ID de la station connectée
    const stationId = <?php echo $userId; ?>;
    
    // Initialiser la carte
    let map;
    let markers = [];
    let infoWindows = [];
    
    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: -11.6667, lng: 27.4833 },
            zoom: 12
        });
    }
    
    // Charger les données
    function loadSuccursales() {
        fetch(`<?php echo BASE_URL; ?>/api/succursales`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displaySuccursales(data.succursales);
                    updateMap(data.succursales);
                    document.getElementById('totalSuccursales').textContent = data.succursales.length;
                }
            });
    }
    
    function loadPompes() {
        fetch(`<?php echo BASE_URL; ?>/api/pompes`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayPompes(data.pompes);
                    document.getElementById('totalPompes').textContent = data.pompes.length;
                }
            });
    }
    
    function loadPompistes() {
        fetch(`<?php echo BASE_URL; ?>/api/pompistes`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayPompistes(data.pompistes);
                    document.getElementById('totalPompistes').textContent = data.pompistes.length;
                }
            });
    }
    
    function displaySuccursales(succursales) {
        const tbody = document.getElementById('succursalesTableBody');
        if (succursales.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucune succursale</td></tr>';
            return;
        }
        
        tbody.innerHTML = succursales.map(s => `
            <tr>
                <td><strong>${s.nom_succursale}</strong></td>
                <td>${s.adresse || '-'}</td>
                <td>${s.ville || '-'}</td>
                <td>${s.telephone || '-'}</td>
                <td><span class="status-badge ${s.status === 'active' ? 'active' : 'inactive'}"><span class="status-dot"></span>${s.status}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn delete" onclick="deleteSuccursale(${s.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function displayPompes(pompes) {
        const tbody = document.getElementById('pompesTableBody');
        if (pompes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Aucune pompe</td></tr>';
            return;
        }
        
        tbody.innerHTML = pompes.map(p => `
            <tr>
                <td><strong>${p.code_pompe}</strong></td>
                <td>${p.type_produit}</td>
                <td><span class="status-badge ${p.statut === 'active' ? 'active' : 'inactive'}"><span class="status-dot"></span>${p.statut}</span></td>
                <td>${new Date(p.created_at).toLocaleDateString()}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn delete" onclick="deletePompe(${p.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function displayPompistes(pompistes) {
        const tbody = document.getElementById('pompistesTableBody');
        if (pompistes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucun pompiste</td></tr>';
            return;
        }
        
        tbody.innerHTML = pompistes.map(p => `
            <tr>
                <td><strong>${p.name}</strong></td>
                <td>${p.username}</td>
                <td>${p.email || '-'}</td>
                <td><span class="status-badge ${p.status === 'active' ? 'active' : 'inactive'}"><span class="status-dot"></span>${p.status}</span></td>
                <td>${new Date(p.created_at).toLocaleDateString()}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn delete" onclick="deletePompiste(${p.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateMap(succursales) {
        // Effacer les marqueurs existants
        markers.forEach(m => m.setMap(null));
        markers = [];
        infoWindows.forEach(iw => iw.close());
        infoWindows = [];
        
        // Ajouter les nouveaux marqueurs
        succursales.forEach(s => {
            if (s.latitude && s.longitude) {
                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(s.latitude), lng: parseFloat(s.longitude) },
                    map: map,
                    title: s.nom_succursale
                });
                
                const infoWindow = new google.maps.InfoWindow({
                    content: `<div style="padding: 10px;"><strong>${s.nom_succursale}</strong><br>${s.adresse || ''}</div>`
                });
                
                marker.addListener('click', () => {
                    infoWindows.forEach(iw => iw.close());
                    infoWindow.open(map, marker);
                });
                
                markers.push(marker);
                infoWindows.push(infoWindow);
            }
        });
        
        // Centrer la carte sur les marqueurs
        if (markers.length > 0) {
            const bounds = new google.maps.LatLngBounds();
            markers.forEach(marker => bounds.extend(marker.getPosition()));
            map.fitBounds(bounds);
        }
    }
    
    // Fonctions pour la sidebar
    function openCreateSuccursale() {
        // Aller au dashboard et ouvrir le modal
        window.location.hash = '';
        setTimeout(() => {
            const modal = new bootstrap.Modal(document.getElementById('addSuccursaleModal'));
            modal.show();
        }, 100);
    }
    
    function showMapTab() {
        // Activer l'onglet carte
        const mapTab = document.getElementById('map-tab');
        if (mapTab) {
            mapTab.click();
            // Rafraîchir la carte après un court délai
            setTimeout(() => {
                if (map) {
                    map.invalidateSize();
                }
            }, 300);
        }
    }
    
    function openCreatePompe() {
        // Aller à l'onglet pompes et ouvrir le modal
        const pompesTab = document.getElementById('pompes-tab');
        if (pompesTab) {
            pompesTab.click();
        }
        setTimeout(() => {
            const modal = new bootstrap.Modal(document.getElementById('addPompeModal'));
            modal.show();
        }, 100);
    }
    
    function openCreatePompiste() {
        // Aller à l'onglet pompistes et ouvrir le modal
        const pompistesTab = document.getElementById('pompistes-tab');
        if (pompistesTab) {
            pompistesTab.click();
        }
        setTimeout(() => {
            const modal = new bootstrap.Modal(document.getElementById('addPompisteModal'));
            modal.show();
        }, 100);
    }
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        loadSuccursales();
        loadPompes();
        loadPompistes();
    });
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCokbp76WRQybewzj87ZwNeT6xdplTSyPA&callback=initMap&loading=async" async defer></script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
