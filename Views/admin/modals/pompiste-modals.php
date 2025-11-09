<!-- Modal: Ajouter Pompiste -->
<div class="modal fade" id="addPompisteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="user-plus"></i>
                    Nouveau Pompiste
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addPompisteForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom Complet *</label>
                            <input type="text" class="form-control" name="name" placeholder="Jean Kabongo" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="pompiste@example.com">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom d'utilisateur *</label>
                            <input type="text" class="form-control" name="username" placeholder="pompiste_jean" required>
                            <small class="text-muted">Pour la connexion au système</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mot de passe *</label>
                            <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
                            <small class="text-muted">Minimum 6 caractères</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select class="form-select" name="status">
                            <option value="active">Actif</option>
                            <option value="inactive">Inactif</option>
                            <option value="suspended">Suspendu</option>
                        </select>
                    </div>
                    
                    <div class="alert alert-info">
                        <i data-feather="info"></i>
                        <strong>Note:</strong> Le pompiste pourra se connecter au système avec ces identifiants pour gérer les transactions de carburant.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addPompisteForm" class="btn btn-primary">
                    <i data-feather="save"></i>
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addPompisteForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Validation du mot de passe
    const password = formData.get('password');
    if (password.length < 6) {
        notify.warning('⚠️ Le mot de passe doit contenir au moins 6 caractères');
        return;
    }
    
    fetch('<?php echo BASE_URL; ?>/api/pompistes/create', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Pompiste créé avec succès!');
            bootstrap.Modal.getInstance(document.getElementById('addPompisteModal')).hide();
            this.reset();
            loadPompistes();
        } else {
            notify.error('❌ ' + data.message);
        }
    })
    .catch(err => {
        notify.error('❌ Erreur lors de la création du pompiste');
        console.error(err);
    });
});

function deletePompiste(id) {
    if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce pompiste?\n\nCette action est irréversible.')) return;
    
    notify.info('🔄 Suppression en cours...');
    
    fetch(`<?php echo BASE_URL; ?>/api/pompistes/delete/${id}`, {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Pompiste supprimé avec succès');
            loadPompistes();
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
