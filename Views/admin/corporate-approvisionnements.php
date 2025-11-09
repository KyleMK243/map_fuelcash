<?php
/**
 * Gestion des Approvisionnements - Corporate
 */

$pageTitle = 'Approvisionnements';
$currentPage = 'corporate-approvisionnements';

// Récupérer l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'] ?? '';
    
    if ($userRole !== 'corporate') {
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
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Approvisionnements de Carburant</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Commandez du carburant pour vos véhicules</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#approModal">
        <i data-feather="plus-circle"></i> Nouvelle Commande
    </button>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalCommandes" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">Commandes Total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="enAttente" style="font-size: 2rem; font-weight: 700; margin: 0;">0</h3>
            <p style="margin: 0; opacity: 0.9;">En Attente</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalLitres" style="font-size: 2rem; font-weight: 700; margin: 0;">0 L</h3>
            <p style="margin: 0; opacity: 0.9;">Volume Total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1.5rem; border-radius: 12px;">
            <h3 id="totalMontant" style="font-size: 2rem; font-weight: 700; margin: 0;">0 FC</h3>
            <p style="margin: 0; opacity: 0.9;">Montant Total</p>
        </div>
    </div>
</div>

<!-- Liste des Approvisionnements -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i data-feather="truck" style="width: 20px; height: 20px; margin-right: 8px;"></i>
            Historique des Commandes
        </h3>
        <div class="header-search">
            <input type="text" placeholder="Rechercher..." id="searchAppro">
            <i data-feather="search" class="header-search-icon"></i>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Station</th>
                    <th>Date Livraison</th>
                    <th>Véhicules</th>
                    <th>Quantité</th>
                    <th>Montant</th>
                    <th>Paiement</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="approTableBody">
                <tr>
                    <td colspan="9" class="text-center">Chargement...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Modal: Nouvelle Commande -->
<div class="modal fade" id="approModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-feather="truck"></i>
                    Nouvelle Commande d'Approvisionnement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="approForm">
                    <?php echo csrfField(); ?>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Station de Livraison *</label>
                            <select class="form-select" name="station_id" id="selectStation" required>
                                <option value="">Sélectionner une station...</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date de Livraison *</label>
                            <input type="date" class="form-control" name="date_livraison" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type de Paiement *</label>
                            <select class="form-select" name="type_paiement" required>
                                <option value="apres_livraison">Après Livraison</option>
                                <option value="avant_livraison">Avant Livraison</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    <h6 class="mb-3">Véhicules à Approvisionner</h6>
                    
                    <div id="vehiculesContainer">
                        <!-- Ligne véhicule template -->
                    </div>
                    
                    <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="ajouterVehicule()">
                        <i data-feather="plus"></i> Ajouter un Véhicule
                    </button>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Remarques</label>
                            <textarea class="form-control" name="remarques" rows="2" placeholder="Instructions spéciales..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info mb-0">
                                <h6 style="margin: 0 0 10px 0;">Récapitulatif</h6>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Quantité Totale:</span>
                                    <strong id="recapQuantite">0 L</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Montant Total:</span>
                                    <strong id="recapMontant" style="font-size: 1.2rem; color: #6366f1;">0 FC</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="approForm" class="btn btn-primary">
                    <i data-feather="check"></i>
                    Commander
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let vehiculesDisponibles = [];
    let vehiculesSelectionnes = [];
    let compteurVehicule = 0;
    
    // Charger les données
    function loadApprovisionnements() {
        fetch(`<?php echo BASE_URL; ?>/api/approvisionnements`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayApprovisionnements(data.approvisionnements);
                    updateStats(data.approvisionnements);
                }
            });
    }
    
    function loadStations() {
        // Charger les stations (à implémenter l'API)
        const select = document.getElementById('selectStation');
        select.innerHTML = '<option value="">Sélectionner une station...</option>';
        // Données de démonstration
        select.innerHTML += '<option value="1">Station Total Gombe</option>';
        select.innerHTML += '<option value="2">Station Shell Lubumbashi</option>';
        select.innerHTML += '<option value="3">Station Engen Kasumbalesa</option>';
    }
    
    function loadVehicules() {
        fetch(`<?php echo BASE_URL; ?>/api/vehicules`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    vehiculesDisponibles = data.vehicules || [];
                }
            });
    }
    
    function ajouterVehicule() {
        compteurVehicule++;
        const container = document.getElementById('vehiculesContainer');
        
        const row = document.createElement('div');
        row.className = 'row mb-2 vehicule-row';
        row.id = `vehicule-${compteurVehicule}`;
        row.innerHTML = `
            <div class="col-md-4">
                <select class="form-select form-select-sm" name="vehicules[${compteurVehicule}][vehicule_id]" onchange="calculerTotal()" required>
                    <option value="">Sélectionner véhicule...</option>
                    ${vehiculesDisponibles.map(v => `<option value="${v.id}">${v.immatriculation} - ${v.marque} ${v.modele}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control form-control-sm" name="vehicules[${compteurVehicule}][quantite]" 
                       placeholder="Quantité (L)" step="0.01" min="0" onchange="calculerTotal()" required>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control form-control-sm" name="vehicules[${compteurVehicule}][prix_unitaire]" 
                       placeholder="Prix/L (FC)" step="0.01" min="0" value="2500" onchange="calculerTotal()" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-sm btn-danger w-100" onclick="retirerVehicule(${compteurVehicule})">
                    <i data-feather="x"></i>
                </button>
            </div>
        `;
        
        container.appendChild(row);
        feather.replace();
    }
    
    function retirerVehicule(id) {
        document.getElementById(`vehicule-${id}`).remove();
        calculerTotal();
    }
    
    function calculerTotal() {
        let quantiteTotale = 0;
        let montantTotal = 0;
        
        document.querySelectorAll('.vehicule-row').forEach(row => {
            const quantite = parseFloat(row.querySelector('input[name*="[quantite]"]')?.value || 0);
            const prixUnitaire = parseFloat(row.querySelector('input[name*="[prix_unitaire]"]')?.value || 0);
            
            quantiteTotale += quantite;
            montantTotal += quantite * prixUnitaire;
        });
        
        document.getElementById('recapQuantite').textContent = quantiteTotale.toFixed(2) + ' L';
        document.getElementById('recapMontant').textContent = montantTotal.toLocaleString('fr-FR', {minimumFractionDigits: 2}) + ' FC';
    }
    
    function displayApprovisionnements(appros) {
        const tbody = document.getElementById('approTableBody');
        
        if (appros.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center">Aucune commande</td></tr>';
            return;
        }
        
        tbody.innerHTML = appros.map(a => {
            const statutColors = {
                'en_attente': 'warning',
                'en_cours': 'info',
                'livre': 'success',
                'annule': 'danger'
            };
            
            const statutLabels = {
                'en_attente': 'En Attente',
                'en_cours': 'En Cours',
                'livre': 'Livré',
                'annule': 'Annulé'
            };
            
            return `
                <tr>
                    <td><strong>#${a.id}</strong></td>
                    <td>
                        <div style="font-weight: 600;">${a.station_nom}</div>
                        <small style="color: #6b7280;">${a.station_ville}</small>
                    </td>
                    <td>${new Date(a.date_livraison).toLocaleDateString('fr-FR')}</td>
                    <td><span class="badge bg-secondary">${a.nb_vehicules} véhicule(s)</span></td>
                    <td><strong>${parseFloat(a.quantite_totale).toFixed(2)} L</strong></td>
                    <td><strong>${parseFloat(a.montant_total).toLocaleString('fr-FR')} FC</strong></td>
                    <td>
                        <span class="badge ${a.type_paiement === 'avant_livraison' ? 'bg-primary' : 'bg-info'}">
                            ${a.type_paiement === 'avant_livraison' ? 'Avant' : 'Après'}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-${statutColors[a.statut]}">
                            ${statutLabels[a.statut]}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn view" onclick="voirDetails(${a.id})" title="Voir">
                                <i data-feather="eye"></i>
                            </button>
                            ${a.statut === 'en_attente' ? `
                                <button class="action-btn delete" onclick="annulerCommande(${a.id})" title="Annuler">
                                    <i data-feather="x-circle"></i>
                                </button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
        feather.replace();
    }
    
    function updateStats(appros) {
        document.getElementById('totalCommandes').textContent = appros.length;
        document.getElementById('enAttente').textContent = appros.filter(a => a.statut === 'en_attente').length;
        
        const totalLitres = appros.reduce((sum, a) => sum + parseFloat(a.quantite_totale), 0);
        document.getElementById('totalLitres').textContent = totalLitres.toFixed(2) + ' L';
        
        const totalMontant = appros.reduce((sum, a) => sum + parseFloat(a.montant_total), 0);
        document.getElementById('totalMontant').textContent = totalMontant.toLocaleString('fr-FR') + ' FC';
    }
    
    function voirDetails(id) {
        alert('Détails de la commande #' + id);
    }
    
    function annulerCommande(id) {
        if (!confirm('⚠️ Êtes-vous sûr de vouloir annuler cette commande?')) return;
        
        notify.info('🔄 Annulation en cours...');
        
        const formData = new FormData();
        formData.append('csrf_token', '<?php echo csrfToken(); ?>');
        
        fetch(`<?php echo BASE_URL; ?>/api/approvisionnements/cancel/${id}`, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                notify.success('✅ Commande annulée');
                loadApprovisionnements();
            } else {
                notify.error('❌ ' + data.message);
            }
        });
    }
    
    // Soumission du formulaire
    document.getElementById('approForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Préparer les données des véhicules
        const vehicules = [];
        document.querySelectorAll('.vehicule-row').forEach(row => {
            const vehiculeId = row.querySelector('select[name*="[vehicule_id]"]').value;
            const quantite = row.querySelector('input[name*="[quantite]"]').value;
            const prixUnitaire = row.querySelector('input[name*="[prix_unitaire]"]').value;
            
            if (vehiculeId && quantite && prixUnitaire) {
                vehicules.push({
                    vehicule_id: vehiculeId,
                    quantite: quantite,
                    prix_unitaire: prixUnitaire
                });
            }
        });
        
        if (vehicules.length === 0) {
            notify.warning('⚠️ Veuillez ajouter au moins un véhicule');
            return;
        }
        
        const formData = new FormData(this);
        formData.append('vehicules', JSON.stringify(vehicules));
        
        fetch('<?php echo BASE_URL; ?>/api/approvisionnements/create', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                notify.success('✅ Commande créée avec succès! Montant: ' + data.montant_total.toLocaleString('fr-FR') + ' FC');
                bootstrap.Modal.getInstance(document.getElementById('approModal')).hide();
                this.reset();
                document.getElementById('vehiculesContainer').innerHTML = '';
                compteurVehicule = 0;
                loadApprovisionnements();
            } else {
                notify.error('❌ ' + data.message);
            }
        })
        .catch(err => {
            notify.error('❌ Erreur lors de la création');
            console.error(err);
        });
    });
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        loadApprovisionnements();
        loadStations();
        loadVehicules();
        
        // Ajouter une ligne véhicule par défaut
        ajouterVehicule();
    });
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
