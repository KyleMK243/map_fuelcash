<?php
/**
 * Gestion des Stations
 */

$pageTitle = 'Gestion des Stations';
$currentPage = 'stations';
require_once VIEW_PATH . '/includes/admin_header.php';
?>

<!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCokbp76WRQybewzj87ZwNeT6xdplTSyPA&libraries=places"></script>

<style>
#locationMap {
    width: 100%;
    height: 400px;
    border-radius: 8px;
    margin-top: 1rem;
}
</style>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Gestion des Stations</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez toutes les stations de carburant</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i data-feather="plus-circle"></i> Nouvelle Station
    </button>
</div>

<!-- Tableau des Stations -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="map-pin" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Stations
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchStations">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom Station</th>
                    <th>Corporate</th>
                    <th>Adresse</th>
                    <th>Coordonnées</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ST001</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i data-feather="map-pin" style="width: 24px; height: 24px; color: var(--success-color);"></i>
                            <div>
                                <div style="font-weight: 600;">Station Total Gombe</div>
                                <small style="color: var(--text-secondary);">Zone: Centre-ville</small>
                            </div>
                        </div>
                    </td>
                    <td>Total Corporation</td>
                    <td>Av. du Port, Gombe, Kinshasa</td>
                    <td>
                        <small style="color: var(--text-secondary);">
                            -4.3276° S, 15.3136° E
                        </small>
                    </td>
                    <td>
                        <span class="status-badge active">
                            <span class="status-dot"></span>
                            Connectée
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" data-bs-toggle="modal" data-bs-target="#viewModal" title="Voir détails">
                                <i data-feather="eye"></i>
                            </button>
                            <button class="action-btn edit" data-bs-toggle="modal" data-bs-target="#editModal" title="Modifier">
                                <i data-feather="edit-2"></i>
                            </button>
                            <button class="action-btn delete" onclick="confirmDelete(1)" title="Supprimer">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ST002</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i data-feather="map-pin" style="width: 24px; height: 24px; color: var(--warning-color);"></i>
                            <div>
                                <div style="font-weight: 600;">Station Shell Limete</div>
                                <small style="color: var(--text-secondary);">Zone: Limete</small>
                            </div>
                        </div>
                    </td>
                    <td>Shell Congo</td>
                    <td>Blvd Lumumba, Limete, Kinshasa</td>
                    <td>
                        <small style="color: var(--text-secondary);">
                            -4.3897° S, 15.3085° E
                        </small>
                    </td>
                    <td>
                        <span class="status-badge inactive">
                            <span class="status-dot"></span>
                            Hors Ligne
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" data-bs-toggle="modal" data-bs-target="#viewModal" title="Voir détails">
                                <i data-feather="eye"></i>
                            </button>
                            <button class="action-btn edit" data-bs-toggle="modal" data-bs-target="#editModal" title="Modifier">
                                <i data-feather="edit-2"></i>
                            </button>
                            <button class="action-btn delete" onclick="confirmDelete(2)" title="Supprimer">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ST003</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i data-feather="map-pin" style="width: 24px; height: 24px; color: var(--success-color);"></i>
                            <div>
                                <div style="font-weight: 600;">Station Engen Matadi</div>
                                <small style="color: var(--text-secondary);">Zone: Port</small>
                            </div>
                        </div>
                    </td>
                    <td>Engen Congo</td>
                    <td>Route Nationale 1, Matadi</td>
                    <td>
                        <small style="color: var(--text-secondary);">
                            -5.8167° S, 13.4500° E
                        </small>
                    </td>
                    <td>
                        <span class="status-badge active">
                            <span class="status-dot"></span>
                            Connectée
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" data-bs-toggle="modal" data-bs-target="#viewModal" title="Voir détails">
                                <i data-feather="eye"></i>
                            </button>
                            <button class="action-btn edit" data-bs-toggle="modal" data-bs-target="#editModal" title="Modifier">
                                <i data-feather="edit-2"></i>
                            </button>
                            <button class="action-btn delete" onclick="confirmDelete(3)" title="Supprimer">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ST004</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i data-feather="map-pin" style="width: 24px; height: 24px; color: var(--danger-color);"></i>
                            <div>
                                <div style="font-weight: 600;">Station Puma Lubumbashi</div>
                                <small style="color: var(--text-secondary);">Zone: Industrielle</small>
                            </div>
                        </div>
                    </td>
                    <td>Puma Congo</td>
                    <td>Av. Mobutu, Lubumbashi</td>
                    <td>
                        <small style="color: var(--text-secondary);">
                            -11.6667° S, 27.4833° E
                        </small>
                    </td>
                    <td>
                        <span class="status-badge pending">
                            <span class="status-dot"></span>
                            Maintenance
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" data-bs-toggle="modal" data-bs-target="#viewModal" title="Voir détails">
                                <i data-feather="eye"></i>
                            </button>
                            <button class="action-btn edit" data-bs-toggle="modal" data-bs-target="#editModal" title="Modifier">
                                <i data-feather="edit-2"></i>
                            </button>
                            <button class="action-btn delete" onclick="confirmDelete(4)" title="Supprimer">
                                <i data-feather="trash-2"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="plus-circle"></i>
                    Créer une nouvelle Station
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addForm">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label">Nom de la Station *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div>
                            <label class="form-label">Corporate Associée *</label>
                            <select class="form-select" name="corporate_id" required>
                                <option value="">Sélectionner...</option>
                                <option value="1">Total Corporation</option>
                                <option value="2">Shell Congo</option>
                                <option value="3">Engen Congo</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <label class="form-label">Adresse *</label>
                        <input type="text" class="form-control" name="address" required>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Latitude *</label>
                            <input type="text" class="form-control" id="latitude" name="latitude" placeholder="-11.6792" readonly required>
                            <small class="text-muted">Cliquez sur le bouton ci-dessous</small>
                        </div>
                        <div>
                            <label class="form-label">Longitude *</label>
                            <input type="text" class="form-control" id="longitude" name="longitude" placeholder="27.4794" readonly required>
                            <small class="text-muted">Cliquez sur le bouton ci-dessous</small>
                        </div>
                    </div>
                    
                    <!-- Bouton pour ouvrir le modal de sélection de position -->
                    <div style="margin-top: 1rem;">
                        <button type="button" class="btn btn-outline-primary w-100" onclick="openMapModal()">
                            <i data-feather="map-pin" style="width: 16px; height: 16px;"></i>
                            Sélectionner la position sur la carte
                        </button>
                        <small class="text-muted d-block mt-2">
                            <i data-feather="info" style="width: 14px; height: 14px;"></i>
                            Cliquez pour ouvrir la carte et sélectionner l'emplacement exact de la station
                        </small>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" name="username" placeholder="station_nom">
                            <small class="text-muted">Pour la connexion au système</small>
                        </div>
                        <div>
                            <label class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" name="password" placeholder="Mot de passe">
                            <small class="text-muted">Laisser vide si non utilisé</small>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addForm" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: View -->
<div class="modal fade modal-view" id="viewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="info"></i>
                    Détails de la Station
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label class="text-muted small">Nom de la Station</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">Station Total Gombe</p>
                    </div>
                    <div>
                        <label class="text-muted small">Corporate</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">Total Corporation</p>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <label class="text-muted small">Adresse</label>
                    <p class="fw-bold" style="margin: 0.5rem 0 0 0;">Av. du Port, Gombe, Kinshasa</p>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
                    <div>
                        <label class="text-muted small">Coordonnées GPS</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">-4.3276° S, 15.3136° E</p>
                    </div>
                    <div>
                        <label class="text-muted small">Statut</label>
                        <p style="margin: 0.5rem 0 0 0;"><span class="status-badge active"><span class="status-dot"></span>Connectée</span></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit -->
<div class="modal fade modal-edit" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="edit"></i>
                    Modifier Station
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label">Nom de la Station *</label>
                            <input type="text" class="form-control" name="name" value="Station Total Gombe" required>
                        </div>
                        <div>
                            <label class="form-label">Corporate *</label>
                            <select class="form-select" name="corporate_id" required>
                                <option value="1" selected>Total Corporation</option>
                                <option value="2">Shell Congo</option>
                                <option value="3">Engen Congo</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <label class="form-label">Adresse *</label>
                        <input type="text" class="form-control" name="address" value="Av. du Port, Gombe, Kinshasa" required>
                    </div>
                    <div style="margin-top: 1rem;">
                        <label class="form-label">Statut *</label>
                        <select class="form-select" name="status" required>
                            <option value="connected" selected>Connectée</option>
                            <option value="offline">Hors Ligne</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" name="username" placeholder="station_nom">
                            <small class="text-muted">Pour la connexion au système</small>
                        </div>
                        <div>
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-control" name="password" placeholder="Laisser vide pour ne pas modifier">
                            <small class="text-muted">Laisser vide pour conserver l'ancien</small>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="editForm" class="btn btn-primary">Mettre à jour</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Map Selection -->
<div class="modal fade" id="mapSelectionModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="map" style="width: 20px; height: 20px;"></i>
                    Sélectionner la position sur la carte
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 1rem;">
                    <label class="form-label" style="font-weight: 600;">
                        <i data-feather="search" style="width: 16px; height: 16px;"></i>
                        Rechercher une adresse ou un lieu
                    </label>
                    <input type="text" id="searchLocation" class="form-control" placeholder="Ex: Avenue du Port, Gombe, Kinshasa...">
                    <small class="text-muted">Ou cliquez directement sur la carte pour placer le marqueur</small>
                </div>
                <div id="locationMap"></div>
                <div style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">
                                <i data-feather="navigation" style="width: 14px; height: 14px;"></i>
                                Latitude
                            </label>
                            <input type="text" class="form-control" id="mapLatitude" readonly>
                        </div>
                        <div>
                            <label class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">
                                <i data-feather="navigation" style="width: 14px; height: 14px;"></i>
                                Longitude
                            </label>
                            <input type="text" class="form-control" id="mapLongitude" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="confirmLocationSelection()">
                    <i data-feather="check" style="width: 16px; height: 16px;"></i>
                    Confirmer la position
                </button>
            </div>
        </div>
    </div>
</div>

<script>
if (typeof feather !== 'undefined') {
    feather.replace();
}

document.getElementById('searchStations').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
});

function confirmDelete(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette station ?')) {
        showNotification('Station supprimée avec succès', 'success');
    }
}

// Variables pour la carte
let locationMap;
let locationMarker;

// Note: L'initialisation de la carte est maintenant gérée par openMapModal()

function initLocationMap() {
    // Centre par défaut : Lubumbashi
    const defaultCenter = { lat: -11.6792, lng: 27.4794 };
    
    // Créer la carte
    locationMap = new google.maps.Map(document.getElementById('locationMap'), {
        center: defaultCenter,
        zoom: 13,
        mapTypeControl: true,
        streetViewControl: true,
        fullscreenControl: false
    });
    
    // Créer un marqueur draggable
    locationMarker = new google.maps.Marker({
        position: defaultCenter,
        map: locationMap,
        draggable: true,
        title: 'Faites glisser pour ajuster la position',
        icon: {
            path: google.maps.SymbolPath.CIRCLE,
            scale: 12,
            fillColor: '#6366f1',
            fillOpacity: 1,
            strokeColor: '#ffffff',
            strokeWeight: 3
        }
    });
    
    // Mettre à jour les coordonnées quand on clique sur la carte
    locationMap.addListener('click', function(event) {
        updateMarkerPosition(event.latLng);
    });
    
    // Mettre à jour les coordonnées quand on déplace le marqueur
    locationMarker.addListener('dragend', function(event) {
        updateMarkerPosition(event.latLng);
    });
    
    // Initialiser les champs avec la position par défaut
    updateCoordinateFields(defaultCenter.lat, defaultCenter.lng);
    
    // Ajouter l'autocomplete pour la recherche de lieu
    const searchInput = document.getElementById('searchLocation');
    
    if (searchInput && google.maps.places) {
        const autocomplete = new google.maps.places.Autocomplete(searchInput, {
            fields: ['geometry', 'name', 'formatted_address'],
            componentRestrictions: { country: 'cd' } // Limiter à la RDC
        });
        
        // Lier l'autocomplete à la carte pour de meilleurs résultats
        autocomplete.bindTo('bounds', locationMap);
        
        // Quand un lieu est sélectionné dans l'autocomplete
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            
            // Vérifier si un lieu valide a été sélectionné
            if (!place.geometry || !place.geometry.location) {
                // Ne rien faire si l'utilisateur a juste effacé le champ
                return;
            }
            
            // Centrer la carte sur le lieu trouvé
            locationMap.setCenter(place.geometry.location);
            locationMap.setZoom(17);
            
            // Déplacer le marqueur
            updateMarkerPosition(place.geometry.location);
        });
    } else {
        console.error('Google Places API non disponible');
    }
}

function updateMarkerPosition(latLng) {
    locationMarker.setPosition(latLng);
    updateCoordinateFields(latLng.lat(), latLng.lng());
    
    // Animation du marqueur
    locationMarker.setAnimation(google.maps.Animation.BOUNCE);
    setTimeout(() => locationMarker.setAnimation(null), 750);
}

function updateCoordinateFields(lat, lng) {
    // Mettre à jour les champs dans le modal de carte
    document.getElementById('mapLatitude').value = lat.toFixed(6);
    document.getElementById('mapLongitude').value = lng.toFixed(6);
}

// Ouvrir le modal de carte sans fermer le modal principal
function openMapModal() {
    const mapModal = new bootstrap.Modal(document.getElementById('mapSelectionModal'));
    mapModal.show();
    
    // Initialiser la carte après un court délai
    setTimeout(function() {
        if (typeof google !== 'undefined' && google.maps) {
            initLocationMap();
        }
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }, 300);
}

// Confirmer la sélection et transférer les coordonnées au formulaire principal
function confirmLocationSelection() {
    const lat = document.getElementById('mapLatitude').value;
    const lng = document.getElementById('mapLongitude').value;
    
    console.log('Coordonnées à transférer:', { lat, lng });
    
    if (lat && lng && lat !== '' && lng !== '') {
        // Transférer les coordonnées au formulaire principal
        const latField = document.getElementById('latitude');
        const lngField = document.getElementById('longitude');
        
        if (latField && lngField) {
            latField.value = lat;
            lngField.value = lng;
            console.log('Coordonnées transférées avec succès');
            
            // Fermer le modal de carte
            const mapModal = bootstrap.Modal.getInstance(document.getElementById('mapSelectionModal'));
            if (mapModal) {
                mapModal.hide();
            }
            
            // Notification de succès
            if (typeof showNotification === 'function') {
                showNotification('Position sélectionnée avec succès', 'success');
            }
            
            // Réinitialiser les icônes Feather
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        } else {
            console.error('Champs latitude/longitude non trouvés dans le formulaire principal');
            alert('Erreur: Impossible de transférer les coordonnées');
        }
    } else {
        console.warn('Coordonnées manquantes ou invalides');
        // Alerter l'utilisateur
        if (typeof showNotification === 'function') {
            showNotification('Veuillez sélectionner une position sur la carte', 'error');
        } else {
            alert('Veuillez sélectionner une position sur la carte');
        }
    }
}

// Réinitialiser le formulaire quand le modal principal se ferme
document.getElementById('addModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('addForm').reset();
});

// Réinitialiser la carte quand le modal de carte se ferme
document.getElementById('mapSelectionModal').addEventListener('hidden.bs.modal', function () {
    if (locationMarker) {
        locationMarker.setPosition({ lat: -11.6792, lng: 27.4794 });
        updateCoordinateFields(-11.6792, 27.4794);
    }
    // Réinitialiser le champ de recherche
    document.getElementById('searchLocation').value = '';
});
</script>

<?php
// Pagination
include VIEW_PATH . '/components/pagination.php';
renderPagination(1, 4, 156, 10);
?>

</div>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
