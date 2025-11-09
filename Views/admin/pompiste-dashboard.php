<?php
/**
 * Dashboard Pompiste
 */

$pageTitle = 'Dashboard Pompiste';
$currentPage = 'pompiste-dashboard';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    $userName = $_SESSION['user_name'] ?? 'Pompiste';
    $stationId = $_SESSION['station_id'] ?? 0;
    
    // Vérifier que c'est bien un pompiste
    if ($userRole !== 'pompiste') {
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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Bienvenue <?php echo e($userName); ?></h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Gérez vos ventes quotidiennes</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVenteModal">
        <i data-feather="plus-circle"></i> Nouvelle Vente
    </button>
</div>

<!-- Statistiques du Jour -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="ventesAujourdhui" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Ventes Aujourd'hui</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="montantTotal" style="font-size: 2rem; font-weight: 700; margin: 0;">0 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Montant Total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="litresVendus" style="font-size: 2rem; font-weight: 700; margin: 0;">0 L</h3>
            <p style="margin: 0; opacity: 0.9;">Litres Vendus</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="derniereMaj" style="font-size: 1.2rem; font-weight: 700; margin: 0;">--:--</h3>
            <p style="margin: 0; opacity: 0.9;">Dernière Vente</p>
        </div>
    </div>
</div>

<!-- Ventes du Jour -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="shopping-cart" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Mes Ventes du Jour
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
                    <th>Heure</th>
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
                    <td colspan="7" class="text-center">Aucune vente enregistrée aujourd'hui</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Résumé Hebdomadaire -->
<div class="row">
    <div class="col-md-12">
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">
                    <i data-feather="bar-chart-2" style="width: 20px; height: 20px; margin-right: 8px;"></i>
                    Performance de la Semaine
                </h3>
            </div>
            <div class="table-card-body">
                <canvas id="performanceChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Modal: Nouvelle Vente -->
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
                    <input type="hidden" name="pompiste_id" value="<?php echo $userId; ?>">
                    <input type="hidden" name="station_id" value="<?php echo $stationId; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Client</label>
                            <input type="text" class="form-control" name="client" placeholder="Nom du client">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type Produit *</label>
                            <select class="form-select" name="type_produit" required>
                                <option value="">Sélectionner...</option>
                                <option value="essence">Essence</option>
                                <option value="diesel">Diesel</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Quantité (Litres) *</label>
                            <input type="number" class="form-control" name="quantite" id="quantite" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prix Unitaire (FC) *</label>
                            <input type="number" class="form-control" name="prix_unitaire" id="prixUnitaire" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant Total (FC)</label>
                            <input type="number" class="form-control" name="montant_total" id="montantTotal" readonly>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const pompisteId = <?php echo $userId; ?>;
    
    // Données de démonstration
    const ventesDemo = [
        {
            id: 1,
            heure: '08:30',
            client: 'Jean Kabongo',
            produit: 'essence',
            quantite: 25,
            prix_unitaire: 2500,
            montant_total: 62500
        },
        {
            id: 2,
            heure: '09:15',
            client: 'Marie Tshombe',
            produit: 'diesel',
            quantite: 40,
            prix_unitaire: 2300,
            montant_total: 92000
        }
    ];
    
    function loadVentes() {
        displayVentes(ventesDemo);
        updateStats(ventesDemo);
    }
    
    function displayVentes(ventes) {
        const tbody = document.getElementById('ventesTableBody');
        if (ventes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Aucune vente enregistrée aujourd'hui</td></tr>';
            return;
        }
        
        tbody.innerHTML = ventes.map(v => `
            <tr>
                <td><strong>${v.heure}</strong></td>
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
                    </div>
                </td>
            </tr>
        `).join('');
        feather.replace();
    }
    
    function updateStats(ventes) {
        document.getElementById('ventesAujourdhui').textContent = ventes.length;
        const total = ventes.reduce((sum, v) => sum + v.montant_total, 0);
        document.getElementById('montantTotal').textContent = total.toLocaleString() + ' FC';
        const litres = ventes.reduce((sum, v) => sum + v.quantite, 0);
        document.getElementById('litresVendus').textContent = litres + ' L';
        
        if (ventes.length > 0) {
            document.getElementById('derniereMaj').textContent = ventes[ventes.length - 1].heure;
        }
    }
    
    function viewVente(id) {
        alert('Détails de la vente #' + id);
    }
    
    // Calcul automatique du montant
    document.addEventListener('DOMContentLoaded', function() {
        loadVentes();
        
        const quantite = document.getElementById('quantite');
        const prixUnitaire = document.getElementById('prixUnitaire');
        const montantTotal = document.getElementById('montantTotal');
        
        function calculateTotal() {
            const q = parseFloat(quantite.value) || 0;
            const p = parseFloat(prixUnitaire.value) || 0;
            montantTotal.value = (q * p).toFixed(2);
        }
        
        quantite?.addEventListener('input', calculateTotal);
        prixUnitaire?.addEventListener('input', calculateTotal);
        
        // Graphique de performance
        const ctx = document.getElementById('performanceChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                    datasets: [{
                        label: 'Ventes (FC)',
                        data: [120000, 150000, 180000, 140000, 200000, 170000, 154500],
                        backgroundColor: '#6366f1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
        
        // Soumission du formulaire
        document.getElementById('addVenteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Vente enregistrée avec succès!');
            bootstrap.Modal.getInstance(document.getElementById('addVenteModal')).hide();
            this.reset();
            loadVentes();
        });
    });
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
