<?php
/**
 * Gestion des Affectations Pompiste-Pompe
 */

$pageTitle = 'Affectations';
$currentPage = 'station-affectations';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    
    // Vérifier le rôle (station ou succursale)
    if (!in_array($userRole, ['station', 'succursale'])) {
        redirect('/admin/dashboard');
    }
} else {
    redirect('/login');
}

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Gestion des Affectations</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Affectez les pompistes aux pompes</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#affectationModal">
        <i data-feather="link"></i> Nouvelle Affectation
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalAffectations" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Affectations Actives</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="pompistesAffectes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Pompistes Affectés</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="pompesOccupees" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Pompes Occupées</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="pompistesLibres" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Pompistes Libres</p>
        </div>
    </div>
</div>

<!-- Liste des Affectations -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="link" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Affectations Actives
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchAffectations">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Pompiste</th>
                    <th>Pompe</th>
                    <th>Type Produit</th>
                    <th>Date Début</th>
                    <th>Remarques</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="affectationsTableBody">
                <tr>
                    <td colspan="6" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Modal: Nouvelle Affectation -->
<div class="modal fade" id="affectationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="link"></i>
                    Nouvelle Affectation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="affectationForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Pompiste *</label>
                        <select class="form-select" name="pompiste_id" id="selectPompiste" required>
                            <option value="">Sélectionner un pompiste...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Pompe *</label>
                        <select class="form-select" name="pompe_id" id="selectPompe" required>
                            <option value="">Sélectionner une pompe...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date de Début</label>
                        <input type="date" class="form-control" name="date_debut" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarques</label>
                        <textarea class="form-control" name="remarques" rows="2" placeholder="Instructions spéciales..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i data-feather="info"></i>
                        <strong>Note:</strong> Si le pompiste est déjà affecté à une autre pompe, il sera automatiquement désaffecté.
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

<script>
    const userId = <?php echo $userId; ?>;
    
    // Charger les données
    function loadAffectations() {
        fetch(`<?php echo BASE_URL; ?>/api/affectations`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayAffectations(data.affectations);
                    updateStats(data.affectations);
                }
            });
    }
    
    function loadPompistes() {
        fetch(`<?php echo BASE_URL; ?>/api/pompistes`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const select = document.getElementById('selectPompiste');
                    select.innerHTML = '<option value="">Sélectionner un pompiste...</option>';
                    data.pompistes.forEach(p => {
                        select.innerHTML += `<option value="${p.id}">${p.name} (${p.email || 'Pas d\'email'})</option>`;
                    });
                }
            });
    }
    
    function loadPompes() {
        fetch(`<?php echo BASE_URL; ?>/api/pompes`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const select = document.getElementById('selectPompe');
                    select.innerHTML = '<option value="">Sélectionner une pompe...</option>';
                    data.pompes.forEach(p => {
                        select.innerHTML += `<option value="${p.id}">${p.code_pompe} - ${p.type_produit}</option>`;
                    });
                }
            });
    }
    
    function displayAffectations(affectations) {
        const tbody = document.getElementById('affectationsTableBody');
        
        if (affectations.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucune affectation active</td></tr>';
            return;
        }
        
        tbody.innerHTML = affectations.map(a => `
            <tr>
                <td>
                    <div style="font-weight: 600;">${a.pompiste_name}</div>
                    <small style="color: #6b7280;">${a.pompiste_email || ''}</small>
                </td>
                <td><strong>${a.code_pompe}</strong></td>
                <td>
                    <span class="badge" style="background: ${a.type_produit === 'essence' ? '#10b981' : '#f59e0b'}; color: white;">
                        ${a.type_produit}
                    </span>
                </td>
                <td>${new Date(a.date_debut).toLocaleDateString('fr-FR')}</td>
                <td>${a.remarques || '-'}</td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn delete" onclick="desaffecter(${a.id}, ${a.pompiste_id})" title="Désaffecter">
                            <i data-feather="x-circle"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(affectations) {
        document.getElementById('totalAffectations').textContent = affectations.length;
        
        const pompistesUniques = new Set(affectations.map(a => a.pompiste_id));
        document.getElementById('pompistesAffectes').textContent = pompistesUniques.size;
        
        const pompesUniques = new Set(affectations.map(a => a.pompe_id));
        document.getElementById('pompesOccupees').textContent = pompesUniques.size;
        
        // Calculer pompistes libres (à implémenter avec le total)
        document.getElementById('pompistesLibres').textContent = '-';
    }
    
    function desaffecter(affectationId, pompisteId) {
        if (!confirm('⚠️ Êtes-vous sûr de vouloir désaffecter ce pompiste?\n\nIl ne sera plus assigné à cette pompe.')) return;
        
        notify.info('🔄 Désaffectation en cours...');
        
        const formData = new FormData();
        formData.append('csrf_token', '<?php echo csrfToken(); ?>');
        formData.append('affectation_id', affectationId);
        formData.append('pompiste_id', pompisteId);
        
        fetch('<?php echo BASE_URL; ?>/api/affectations/desaffecter', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                notify.success('✅ Pompiste désaffecté avec succès');
                loadAffectations();
            } else {
                notify.error('❌ ' + data.message);
            }
        })
        .catch(err => {
            notify.error('❌ Erreur lors de la désaffectation');
            console.error(err);
        });
    }
    
    // Soumission du formulaire
    document.getElementById('affectationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('<?php echo BASE_URL; ?>/api/affectations/affecter', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                notify.success('✅ Pompiste affecté avec succès!');
                bootstrap.Modal.getInstance(document.getElementById('affectationModal')).hide();
                this.reset();
                loadAffectations();
            } else {
                notify.error('❌ ' + data.message);
            }
        })
        .catch(err => {
            notify.error('❌ Erreur lors de l\'affectation');
            console.error(err);
        });
    });
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        loadAffectations();
        loadPompistes();
        loadPompes();
    });
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
