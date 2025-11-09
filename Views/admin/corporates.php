<?php
/**
 * Gestion des Corporates
 */

$pageTitle = 'Gestion des Corporates';
$currentPage = 'corporates';
require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Gestion des Corporates</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez tous vos corporates depuis cette page</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i data-feather="plus-circle"></i> Nouveau Corporate
    </button>
</div>

<!-- Tableau des Corporates -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="briefcase" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Liste des Corporates
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchCorporates">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom du Corporate</th>
                    <th>Administrateur</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date Création</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#001</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                TC
                            </div>
                            <div>
                                <div style="font-weight: 600;">Total Corporation</div>
                                <small style="color: var(--text-secondary);">Kinshasa, RDC</small>
                            </div>
                        </div>
                    </td>
                    <td>Jean Kabongo</td>
                    <td>jean.kabongo@total.cd</td>
                    <td>+243 812 345 678</td>
                    <td>15/01/2024</td>
                    <td>
                        <span class="status-badge active">
                            <span class="status-dot"></span>
                            Actif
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
                    <td>#002</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #34d399); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                SC
                            </div>
                            <div>
                                <div style="font-weight: 600;">Shell Congo</div>
                                <small style="color: var(--text-secondary);">Lubumbashi, RDC</small>
                            </div>
                        </div>
                    </td>
                    <td>Marie Tshimanga</td>
                    <td>marie.t@shell.cd</td>
                    <td>+243 823 456 789</td>
                    <td>22/01/2024</td>
                    <td>
                        <span class="status-badge active">
                            <span class="status-dot"></span>
                            Actif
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
                    <td>#003</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                EC
                            </div>
                            <div>
                                <div style="font-weight: 600;">Engen Congo</div>
                                <small style="color: var(--text-secondary);">Matadi, RDC</small>
                            </div>
                        </div>
                    </td>
                    <td>Patrick Mukendi</td>
                    <td>p.mukendi@engen.cd</td>
                    <td>+243 834 567 890</td>
                    <td>05/02/2024</td>
                    <td>
                        <span class="status-badge pending">
                            <span class="status-dot"></span>
                            En Attente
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
                    <td>#004</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #ef4444, #f87171); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                PC
                            </div>
                            <div>
                                <div style="font-weight: 600;">Puma Congo</div>
                                <small style="color: var(--text-secondary);">Goma, RDC</small>
                            </div>
                        </div>
                    </td>
                    <td>Sarah Mbuyi</td>
                    <td>s.mbuyi@puma.cd</td>
                    <td>+243 845 678 901</td>
                    <td>18/02/2024</td>
                    <td>
                        <span class="status-badge inactive">
                            <span class="status-dot"></span>
                            Inactif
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
                    Créer un nouveau Corporate
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addForm">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label">Nom du Corporate *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div>
                            <label class="form-label">Email Administrateur *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Téléphone *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        <div>
                            <label class="form-label">Pays *</label>
                            <select class="form-select" name="country" required>
                                <option value="">Sélectionner...</option>
                                <option value="RDC">République Démocratique du Congo</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <label class="form-label">Adresse *</label>
                        <textarea class="form-control" name="address" rows="2" required></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" name="username" placeholder="corporate_nom">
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
                    Détails du Corporate
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label class="text-muted small">Nom du Corporate</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">Total Corporation</p>
                    </div>
                    <div>
                        <label class="text-muted small">Administrateur</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">Jean Kabongo</p>
                    </div>
                    <div>
                        <label class="text-muted small">Email</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">jean.kabongo@total.cd</p>
                    </div>
                    <div>
                        <label class="text-muted small">Téléphone</label>
                        <p class="fw-bold" style="margin: 0.5rem 0 0 0;">+243 812 345 678</p>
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
                    Modifier Corporate
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <?php echo csrfField(); ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label">Nom du Corporate *</label>
                            <input type="text" class="form-control" name="name" value="Total Corporation" required>
                        </div>
                        <div>
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" value="jean.kabongo@total.cd" required>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Téléphone *</label>
                            <input type="tel" class="form-control" name="phone" value="+243 812 345 678" required>
                        </div>
                        <div>
                            <label class="form-label">Statut *</label>
                            <select class="form-select" name="status" required>
                                <option value="active" selected>Actif</option>
                                <option value="pending">En Attente</option>
                                <option value="inactive">Inactif</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                        <div>
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" name="username" placeholder="corporate_nom">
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

<script>
if (typeof feather !== 'undefined') {
    feather.replace();
}

document.getElementById('searchCorporates').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
});

function confirmDelete(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce corporate ?')) {
        showNotification('Corporate supprimé avec succès', 'success');
    }
}
</script>

<?php
// Pagination
include VIEW_PATH . '/components/pagination.php';
renderPagination(1, 4, 24, 10);
?>

</div>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
