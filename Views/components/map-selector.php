<?php
/**
 * Composant de sélection de position sur carte Google Maps
 * Utilisé pour sélectionner des coordonnées GPS dans les formulaires
 */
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
// Variables globales pour la carte
let locationMap;
let locationMarker;
let targetLatitudeField;
let targetLongitudeField;

// Ouvrir le modal de carte sans fermer le modal principal
function openMapModal(latFieldId, lngFieldId) {
    // Stocker les IDs des champs cibles
    targetLatitudeField = latFieldId || 'latitude';
    targetLongitudeField = lngFieldId || 'longitude';
    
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

// Confirmer la sélection et transférer les coordonnées au formulaire principal
function confirmLocationSelection() {
    const lat = document.getElementById('mapLatitude').value;
    const lng = document.getElementById('mapLongitude').value;
    
    if (lat && lng && lat !== '' && lng !== '') {
        // Transférer les coordonnées au formulaire principal
        const latField = document.getElementById(targetLatitudeField);
        const lngField = document.getElementById(targetLongitudeField);
        
        if (latField && lngField) {
            latField.value = lat;
            lngField.value = lng;
            
            // Fermer le modal de carte
            const mapModal = bootstrap.Modal.getInstance(document.getElementById('mapSelectionModal'));
            if (mapModal) {
                mapModal.hide();
            }
            
            // Notification de succès
            if (typeof showNotification === 'function') {
                showNotification('Position sélectionnée avec succès', 'success');
            } else if (typeof notify !== 'undefined' && typeof notify.success === 'function') {
                notify.success('✅ Position sélectionnée avec succès');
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
        // Alerter l'utilisateur
        if (typeof showNotification === 'function') {
            showNotification('Veuillez sélectionner une position sur la carte', 'error');
        } else if (typeof notify !== 'undefined' && typeof notify.error === 'function') {
            notify.error('❌ Veuillez sélectionner une position sur la carte');
        } else {
            alert('Veuillez sélectionner une position sur la carte');
        }
    }
}

// Réinitialiser la carte quand le modal de carte se ferme
document.getElementById('mapSelectionModal')?.addEventListener('hidden.bs.modal', function () {
    if (locationMarker) {
        locationMarker.setPosition({ lat: -11.6792, lng: 27.4794 });
        updateCoordinateFields(-11.6792, 27.4794);
    }
    // Réinitialiser le champ de recherche
    document.getElementById('searchLocation').value = '';
});
</script>
