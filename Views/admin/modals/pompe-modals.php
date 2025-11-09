<!-- Modal: Ajouter Pompe -->
<div class="modal fade" id="addPompeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="plus-circle"></i>
                    Nouvelle Pompe
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addPompeForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Code Pompe *</label>
                        <input type="text" class="form-control" name="code_pompe" placeholder="P001" required>
                        <small class="text-muted">Identifiant unique de la pompe</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Type de Produit *</label>
                        <select class="form-select" name="type_produit" required>
                            <option value="essence">Essence</option>
                            <option value="diesel">Diesel</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" class="form-control" id="pompe_latitude" name="latitude" placeholder="-11.6667" readonly>
                            <small class="text-muted">Cliquez sur le bouton ci-dessous</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" class="form-control" id="pompe_longitude" name="longitude" placeholder="27.4833" readonly>
                            <small class="text-muted">Cliquez sur le bouton ci-dessous</small>
                        </div>
                    </div>
                    
                    <!-- Bouton pour ouvrir le modal de sélection de position -->
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary w-100" onclick="openMapModal('pompe_latitude', 'pompe_longitude')">
                            <i data-feather="map-pin" style="width: 16px; height: 16px;"></i>
                            Sélectionner la position sur la carte
                        </button>
                        <small class="text-muted d-block mt-2">
                            <i data-feather="info" style="width: 14px; height: 14px;"></i>
                            Cliquez pour ouvrir la carte et sélectionner l'emplacement exact de la pompe
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select class="form-select" name="statut">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">En Maintenance</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addPompeForm" class="btn btn-primary">
                    <i data-feather="save"></i>
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addPompeForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('<?php echo BASE_URL; ?>/api/pompes/create', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Pompe créée avec succès!');
            bootstrap.Modal.getInstance(document.getElementById('addPompeModal')).hide();
            this.reset();
            loadPompes();
        } else {
            notify.error('❌ ' + data.message);
        }
    })
    .catch(err => {
        notify.error('❌ Erreur lors de la création de la pompe');
        console.error(err);
    });
});

function deletePompe(id) {
    if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette pompe?\n\nCette action est irréversible.')) return;
    
    notify.info('🔄 Suppression en cours...');
    
    fetch(`<?php echo BASE_URL; ?>/api/pompes/delete/${id}`, {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Pompe supprimée avec succès');
            loadPompes();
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
