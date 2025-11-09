<?php
/**
 * Gestion des Ventes - Station
 */

$pageTitle = 'Mes Ventes';
$currentPage = 'station-ventes';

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

require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Mes Ventes</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Enregistrez et gérez vos ventes de carburant</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVenteModal">
        <i data-feather="plus-circle"></i> Nouvelle Vente
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalVentes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Total Ventes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalMontant" style="font-size: 2rem; font-weight: 700; margin: 0;">0 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Montant Total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalLitres" style="font-size: 2rem; font-weight: 700; margin: 0;">0 L</h3>
            <p style="margin: 0; opacity: 0.9;">Litres Vendus</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="ventesAujourdhui" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Aujourd'hui</p>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="table-card mb-4">
    <div class="table-card-body">
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Date Début</label>
                <input type="date" class="form-control" id="dateDebut">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date Fin</label>
                <input type="date" class="form-control" id="dateFin">
            </div>
            <div class="col-md-3">
                <label class="form-label">Type Produit</label>
                <select class="form-select" id="filterProduit">
                    <option value="">Tous</option>
                    <option value="essence">Essence</option>
                    <option value="diesel">Diesel</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button class="btn btn-primary w-100" onclick="filterVentes()">
                    <i data-feather="filter"></i> Filtrer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Liste des Ventes -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="shopping-cart" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Historique des Ventes
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchVentes">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Pompiste</th>
                    <th>Client</th>
                    <th>Produit</th>
                    <th>Quantité (L)</th>
                    <th>Prix Unitaire</th>
                    <th>Montant Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="ventesTableBody">
                <tr>
                    <td colspan="8" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Modal: Ajouter Vente -->
<div class="modal fade" id="addVenteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="plus-circle"></i>
                    Nouvelle Vente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addVenteForm">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="station_id" value="<?php echo $userId; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pompiste *</label>
                            <select class="form-select" name="pompiste_id" required>
                                <option value="">Sélectionner...</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Client</label>
                            <input type="text" class="form-control" name="client" placeholder="Nom du client">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type Produit *</label>
                            <select class="form-select" name="type_produit" required>
                                <option value="">Sélectionner...</option>
                                <option value="essence">Essence</option>
                                <option value="diesel">Diesel</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pompe</label>
                            <select class="form-select" name="pompe_id">
                                <option value="">Sélectionner...</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quantité (Litres) *</label>
                            <input type="number" class="form-control" name="quantite" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prix Unitaire (FC) *</label>
                            <input type="number" class="form-control" name="prix_unitaire" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant Total (FC)</label>
                            <input type="number" class="form-control" name="montant_total" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remarques</label>
                        <textarea class="form-control" name="remarques" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addVenteForm" class="btn btn-primary">
                    <i data-feather="save"></i>
                    Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const stationId = <?php echo $userId; ?>;
    
    // Données de démonstration
    const ventesDemo = [
        {
            id: 1,
            date: new Date().toISOString(),
            pompiste: 'Jean Kabongo',
            client: 'Total Corporation',
            produit: 'essence',
            quantite: 50,
            prix_unitaire: 2500,
            montant_total: 125000
        },
        {
            id: 2,
            date: new Date().toISOString(),
            pompiste: 'Marie Tshombe',
            client: 'Shell Congo',
            produit: 'diesel',
            quantite: 75,
            prix_unitaire: 2300,
            montant_total: 172500
        }
    ];
    
    function loadVentes() {
        // Simuler le chargement
        setTimeout(() => {
            displayVentes(ventesDemo);
            updateStats(ventesDemo);
        }, 500);
    }
    
    function displayVentes(ventes) {
        const tbody = document.getElementById('ventesTableBody');
        if (ventes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center">Aucune vente</td></tr>';
            return;
        }
        
        tbody.innerHTML = ventes.map(v => `
            <tr>
                <td>${new Date(v.date).toLocaleDateString()} ${new Date(v.date).toLocaleTimeString()}</td>
                <td>${v.pompiste}</td>
                <td>${v.client}</td>
                <td>
                    <span class="badge" style="background: ${v.produit === 'essence' ? '#10b981' : '#f59e0b'}; color: white;">
                        ${v.produit}
                    </span>
                </td>
                <td><strong>${v.quantite} L</strong></td>
                <td>${v.prix_unitaire.toLocaleString()} FC</td>
                <td><strong>${v.montant_total.toLocaleString()} FC</strong></td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view" onclick="viewVente(${v.id})" title="Voir">
                            <i data-feather="eye"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteVente(${v.id})" title="Supprimer">
                            <i data-feather="trash-2"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(ventes) {
        document.getElementById('totalVentes').textContent = ventes.length;
        const totalMontant = ventes.reduce((sum, v) => sum + v.montant_total, 0);
        document.getElementById('totalMontant').textContent = totalMontant.toLocaleString() + ' FC';
        const totalLitres = ventes.reduce((sum, v) => sum + v.quantite, 0);
        document.getElementById('totalLitres').textContent = totalLitres + ' L';
        
        const today = new Date().toDateString();
        const ventesAujourdhui = ventes.filter(v => new Date(v.date).toDateString() === today).length;
        document.getElementById('ventesAujourdhui').textContent = ventesAujourdhui;
    }
    
    function filterVentes() {
        alert('Filtrage à implémenter');
    }
    
    function viewVente(id) {
        alert('Détails de la vente #' + id);
    }
    
    function deleteVente(id) {
        if (confirm('Supprimer cette vente?')) {
            alert('Vente supprimée');
        }
    }
    
    // Calcul automatique du montant total
    document.addEventListener('DOMContentLoaded', function() {
        loadVentes();
        
        const form = document.getElementById('addVenteForm');
        if (form) {
            const quantite = form.querySelector('[name="quantite"]');
            const prixUnitaire = form.querySelector('[name="prix_unitaire"]');
            const montantTotal = form.querySelector('[name="montant_total"]');
            
            function calculateTotal() {
                const q = parseFloat(quantite.value) || 0;
                const p = parseFloat(prixUnitaire.value) || 0;
                montantTotal.value = (q * p).toFixed(2);
            }
            
            quantite?.addEventListener('input', calculateTotal);
            prixUnitaire?.addEventListener('input', calculateTotal);
        }
    });
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
