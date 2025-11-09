<!-- Modal: Ajouter Succursale -->
<div class="modal fade" id="addSuccursaleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="plus-circle"></i>
                    Nouvelle Succursale
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addSuccursaleForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom de la Succursale *</label>
                            <input type="text" class="form-control" name="nom_succursale" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <input type="text" class="form-control" name="ville" placeholder="Lubumbashi">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Adresse *</label>
                        <textarea class="form-control" name="adresse" rows="2" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" name="telephone" placeholder="+243 XXX XXX XXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="succursale@example.com">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" class="form-control" id="succursale_latitude" name="latitude" placeholder="-11.6667" readonly>
                            <small class="text-muted">Cliquez sur le bouton ci-dessous</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" class="form-control" id="succursale_longitude" name="longitude" placeholder="27.4833" readonly>
                            <small class="text-muted">Cliquez sur le bouton ci-dessous</small>
                        </div>
                    </div>
                    
                    <!-- Bouton pour ouvrir le modal de sélection de position -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary w-100" onclick="openMapModal('succursale_latitude', 'succursale_longitude')">
                            <i data-feather="map-pin" style="width: 16px; height: 16px;"></i>
                            Sélectionner la position sur la carte
                        </button>
                        <small class="text-muted d-block mt-2">
                            <i data-feather="info" style="width: 14px; height: 14px;"></i>
                            Cliquez pour ouvrir la carte et sélectionner l'emplacement exact de la succursale
                        </small>
                    </div>
                    
                    <hr>
                    <h6>Accès au système (optionnel)</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" name="username" placeholder="succursale_nom">
                            <small class="text-muted">Pour la connexion au système</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" name="password" placeholder="Mot de passe">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addSuccursaleForm" class="btn btn-primary">
                    <i data-feather="save"></i>
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addSuccursaleForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('<?php echo BASE_URL; ?>/api/succursales/create', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Succursale créée avec succès!');
            bootstrap.Modal.getInstance(document.getElementById('addSuccursaleModal')).hide();
            this.reset();
            loadSuccursales();
        } else {
            notify.error('❌ ' + data.message);
        }
    })
    .catch(err => {
        notify.error('❌ Erreur lors de la création de la succursale');
        console.error(err);
    });
});

function deleteSuccursale(id) {
    if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette succursale?\n\nCette action est irréversible.')) return;
    
    notify.info('🔄 Suppression en cours...');
    
    fetch(`<?php echo BASE_URL; ?>/api/succursales/delete/${id}`, {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Succursale supprimée avec succès');
            loadSuccursales();
        } else {
            notify.error('❌ ' + data.message);
        }
    })
    .catch(err => {
        notify.error('❌ Erreur lors de la suppression');
        console.error(err);
    });
}
</script>
