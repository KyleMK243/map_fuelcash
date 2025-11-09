<?php
$pageTitle = 'Paramètres';
$pageSubtitle = 'Configuration du système';
$currentPage = 'settings';
require_once VIEW_PATH . '/includes/admin_header.php';
?>

<div class="page-container">

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin: 0;">Paramètres du Système</h2>
        <p style="font-size: 14px; color: #6b7280; margin: 0;">Configuration et gestion du système</p>
    </div>
</div>

<!-- Settings Tabs -->
<div class="table-card" style="margin-bottom: 2rem;">
    <div style="border-bottom: 1px solid #e5e7eb;">
        <ul class="nav nav-tabs" style="border: none; padding: 0 1.5rem;">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#general" style="border: none; border-bottom: 3px solid var(--primary-color); color: var(--primary-color);">
                    <i data-feather="settings" style="width: 16px; height: 16px;"></i> Général
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#security" style="border: none;">
                    <i data-feather="shield" style="width: 16px; height: 16px;"></i> Sécurité
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#notifications" style="border: none;">
                    <i data-feather="bell" style="width: 16px; height: 16px;"></i> Notifications
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#api" style="border: none;">
                    <i data-feather="code" style="width: 16px; height: 16px;"></i> API
                </a>
            </li>
        </ul>
    </div>
    
    <div class="tab-content" style="padding: 2rem;">
        <!-- General Tab -->
        <div class="tab-pane fade show active" id="general">
            <h5 style="font-weight: 600; margin-bottom: 1.5rem;">Paramètres Généraux</h5>
            
            <form>
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Nom de l'Application</label>
                    <input type="text" class="form-control" value="EcoFuelTrack" placeholder="Nom de l'application">
                    <small class="text-muted">Le nom affiché dans l'interface</small>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label class="form-label" style="font-weight: 600;">Email de Contact</label>
                        <input type="email" class="form-control" value="contact@ecofueltrack.cd" placeholder="email@example.com">
                    </div>
                    <div>
                        <label class="form-label" style="font-weight: 600;">Téléphone de Support</label>
                        <input type="tel" class="form-control" value="+243 812 345 678" placeholder="+243 XXX XXX XXX">
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Fuseau Horaire</label>
                    <select class="form-select">
                        <option value="Africa/Kinshasa" selected>Africa/Kinshasa (GMT+1)</option>
                        <option value="Africa/Lubumbashi">Africa/Lubumbashi (GMT+2)</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Langue par Défaut</label>
                    <select class="form-select">
                        <option value="fr" selected>Français</option>
                        <option value="en">English</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Mode Maintenance</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="maintenanceMode">
                        <label class="form-check-label" for="maintenanceMode">
                            Activer le mode maintenance (désactive l'accès pour les utilisateurs)
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i data-feather="save" style="width: 16px; height: 16px;"></i> Enregistrer les modifications
                </button>
            </form>
        </div>
        
        <!-- Security Tab -->
        <div class="tab-pane fade" id="security">
            <h5 style="font-weight: 600; margin-bottom: 1.5rem;">Paramètres de Sécurité</h5>
            
            <form>
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Durée de Session (minutes)</label>
                    <input type="number" class="form-control" value="60" min="5" max="1440">
                    <small class="text-muted">Durée avant déconnexion automatique</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Tentatives de Connexion Maximum</label>
                    <input type="number" class="form-control" value="5" min="3" max="10">
                    <small class="text-muted">Nombre de tentatives avant blocage du compte</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Politique de Mot de Passe</label>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="requireUppercase" checked>
                        <label class="form-check-label" for="requireUppercase">
                            Exiger au moins une majuscule
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="requireNumber" checked>
                        <label class="form-check-label" for="requireNumber">
                            Exiger au moins un chiffre
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="requireSpecial" checked>
                        <label class="form-check-label" for="requireSpecial">
                            Exiger au moins un caractère spécial
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="minLength" checked>
                        <label class="form-check-label" for="minLength">
                            Longueur minimale de 8 caractères
                        </label>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Authentification à Deux Facteurs (2FA)</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="enable2FA">
                        <label class="form-check-label" for="enable2FA">
                            Activer le 2FA pour tous les utilisateurs
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i data-feather="save" style="width: 16px; height: 16px;"></i> Enregistrer les modifications
                </button>
            </form>
        </div>
        
        <!-- Notifications Tab -->
        <div class="tab-pane fade" id="notifications">
            <h5 style="font-weight: 600; margin-bottom: 1.5rem;">Paramètres de Notifications</h5>
            
            <form>
                <div style="margin-bottom: 2rem;">
                    <h6 style="font-weight: 600; margin-bottom: 1rem;">Notifications Email</h6>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div>
                            <label class="form-label">Serveur SMTP</label>
                            <input type="text" class="form-control" value="smtp.gmail.com" placeholder="smtp.example.com">
                        </div>
                        <div>
                            <label class="form-label">Port SMTP</label>
                            <input type="number" class="form-control" value="587" placeholder="587">
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div>
                            <label class="form-label">Utilisateur SMTP</label>
                            <input type="email" class="form-control" value="noreply@ecofueltrack.cd" placeholder="email@example.com">
                        </div>
                        <div>
                            <label class="form-label">Mot de Passe SMTP</label>
                            <input type="password" class="form-control" placeholder="••••••••">
                        </div>
                    </div>
                </div>
                
                <div style="margin-bottom: 2rem;">
                    <h6 style="font-weight: 600; margin-bottom: 1rem;">Types de Notifications</h6>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifStationOffline" checked>
                        <label class="form-check-label" for="notifStationOffline">
                            Station hors ligne
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifNewCorporate" checked>
                        <label class="form-check-label" for="notifNewCorporate">
                            Nouveau corporate enregistré
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifNewStation" checked>
                        <label class="form-check-label" for="notifNewStation">
                            Nouvelle station ajoutée
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notifSystemAlert" checked>
                        <label class="form-check-label" for="notifSystemAlert">
                            Alertes système
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i data-feather="save" style="width: 16px; height: 16px;"></i> Enregistrer les modifications
                </button>
            </form>
        </div>
        
        <!-- API Tab -->
        <div class="tab-pane fade" id="api">
            <h5 style="font-weight: 600; margin-bottom: 1.5rem;">Configuration API</h5>
            
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 style="font-weight: 600; margin: 0;">Clé API Principale</h6>
                        <small class="text-muted">Utilisée pour l'authentification des requêtes API</small>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" onclick="generateApiKey()">
                        <i data-feather="refresh-cw" style="width: 14px; height: 14px;"></i> Régénérer
                    </button>
                </div>
                <div class="input-group">
                    <input type="text" class="form-control" id="apiKey" value="sk_live_51HxYZ..." readonly>
                    <button class="btn btn-outline-secondary" onclick="copyApiKey()">
                        <i data-feather="copy" style="width: 16px; height: 16px;"></i>
                    </button>
                </div>
            </div>
            
            <form>
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">URL de Base API</label>
                    <input type="text" class="form-control" value="https://api.ecofueltrack.cd/v1" readonly>
                    <small class="text-muted">Point d'entrée de l'API</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Limite de Requêtes (par heure)</label>
                    <input type="number" class="form-control" value="1000" min="100" max="10000">
                    <small class="text-muted">Nombre maximum de requêtes API par heure</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">CORS - Origines Autorisées</label>
                    <textarea class="form-control" rows="3" placeholder="https://example.com&#10;https://app.example.com">https://ecofueltrack.cd
https://app.ecofueltrack.cd</textarea>
                    <small class="text-muted">Une origine par ligne</small>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600;">Webhooks</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="enableWebhooks" checked>
                        <label class="form-check-label" for="enableWebhooks">
                            Activer les webhooks pour les événements système
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i data-feather="save" style="width: 16px; height: 16px;"></i> Enregistrer les modifications
                </button>
            </form>
            
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;">
                <h6 style="font-weight: 600; margin-bottom: 1rem;">Documentation API</h6>
                <a href="#" class="btn btn-outline-primary">
                    <i data-feather="book-open" style="width: 16px; height: 16px;"></i> Voir la Documentation
                </a>
            </div>
        </div>
    </div>
</div>

</div>

<script>
function generateApiKey() {
    const key = 'sk_live_' + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
    document.getElementById('apiKey').value = key;
    showNotification('Nouvelle clé API générée', 'success');
}

function copyApiKey() {
    const apiKey = document.getElementById('apiKey');
    apiKey.select();
    document.execCommand('copy');
    showNotification('Clé API copiée dans le presse-papiers', 'success');
}

// Initialiser les icônes Feather
if (typeof feather !== 'undefined') {
    feather.replace();
}
</script>

<?php require_once VIEW_PATH . '/includes/admin_footer.php'; ?>
