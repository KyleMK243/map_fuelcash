# 🔔 Système de Notifications - Documentation

## ✅ Implémentation Complète

### 1. **Fichier Créé**
- ✅ `assets/js/notifications.js` - Système de toast notifications

### 2. **Intégration**
- ✅ Ajouté dans `admin_footer.php`
- ✅ Disponible globalement via `window.notify`

### 3. **Modals Mis à Jour**
- ✅ `modals/succursale-modals.php`
- ✅ `modals/pompe-modals.php`
- ✅ `modals/pompiste-modals.php`

---

## 🎨 Types de Notifications

### 1. **Succès** (Vert)
```javascript
notify.success('✅ Opération réussie!');
```
**Utilisation:**
- Création réussie
- Modification réussie
- Suppression réussie

### 2. **Erreur** (Rouge)
```javascript
notify.error('❌ Une erreur est survenue');
```
**Utilisation:**
- Échec de création
- Échec de modification
- Échec de suppression
- Erreurs de validation

### 3. **Avertissement** (Orange)
```javascript
notify.warning('⚠️ Attention: mot de passe trop court');
```
**Utilisation:**
- Validation échouée
- Champs manquants
- Avertissements

### 4. **Information** (Bleu)
```javascript
notify.info('🔄 Chargement en cours...');
```
**Utilisation:**
- Processus en cours
- Information générale
- État de chargement

---

## 📋 Exemples d'Utilisation

### Création de Succursale
```javascript
fetch('/api/succursales/create', {
    method: 'POST',
    body: formData
})
.then(r => r.json())
.then(data => {
    if (data.success) {
        notify.success('✅ Succursale créée avec succès!');
        // Fermer modal, recharger liste...
    } else {
        notify.error('❌ ' + data.message);
    }
})
.catch(err => {
    notify.error('❌ Erreur lors de la création');
});
```

### Suppression avec Confirmation
```javascript
function deleteSuccursale(id) {
    if (!confirm('⚠️ Êtes-vous sûr?\n\nCette action est irréversible.')) {
        return;
    }
    
    notify.info('🔄 Suppression en cours...');
    
    fetch(`/api/succursales/delete/${id}`, {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Succursale supprimée');
            loadSuccursales();
        } else {
            notify.error('❌ ' + data.message);
        }
    });
}
```

### Validation de Formulaire
```javascript
const password = formData.get('password');
if (password.length < 6) {
    notify.warning('⚠️ Le mot de passe doit contenir au moins 6 caractères');
    return;
}
```

---

## 🎯 Caractéristiques

### Design
- ✅ Toast notifications élégantes
- ✅ Animations fluides (slide in/out)
- ✅ Icônes Feather intégrées
- ✅ Couleurs selon le type
- ✅ Bordure colorée à gauche

### Fonctionnalités
- ✅ Auto-fermeture après X secondes
- ✅ Bouton de fermeture manuelle
- ✅ Empilage des notifications
- ✅ Responsive (mobile-friendly)
- ✅ Hover effect

### Durées par Défaut
- **Success:** 4000ms (4 secondes)
- **Error:** 5000ms (5 secondes)
- **Warning:** 4500ms (4.5 secondes)
- **Info:** 4000ms (4 secondes)

### Personnalisation
```javascript
// Durée personnalisée
notify.success('Message', 3000); // 3 secondes

// Notification permanente (ne se ferme pas automatiquement)
notify.error('Erreur critique', 0);
```

---

## 📊 Messages Implémentés

### Succursales
**Création:**
- ✅ Succès: "✅ Succursale créée avec succès!"
- ❌ Erreur: "❌ [message d'erreur]"
- ❌ Catch: "❌ Erreur lors de la création de la succursale"

**Suppression:**
- ⚠️ Confirmation: "⚠️ Êtes-vous sûr de vouloir supprimer cette succursale?"
- 🔄 En cours: "🔄 Suppression en cours..."
- ✅ Succès: "✅ Succursale supprimée avec succès"
- ❌ Erreur: "❌ [message d'erreur]"

### Pompes
**Création:**
- ✅ Succès: "✅ Pompe créée avec succès!"
- ❌ Erreur: "❌ [message d'erreur]"
- ❌ Catch: "❌ Erreur lors de la création de la pompe"

**Suppression:**
- ⚠️ Confirmation: "⚠️ Êtes-vous sûr de vouloir supprimer cette pompe?"
- 🔄 En cours: "🔄 Suppression en cours..."
- ✅ Succès: "✅ Pompe supprimée avec succès"
- ❌ Erreur: "❌ [message d'erreur]"

### Pompistes
**Création:**
- ⚠️ Validation: "⚠️ Le mot de passe doit contenir au moins 6 caractères"
- ✅ Succès: "✅ Pompiste créé avec succès!"
- ❌ Erreur: "❌ [message d'erreur]"
- ❌ Catch: "❌ Erreur lors de la création du pompiste"

**Suppression:**
- ⚠️ Confirmation: "⚠️ Êtes-vous sûr de vouloir supprimer ce pompiste?"
- 🔄 En cours: "🔄 Suppression en cours..."
- ✅ Succès: "✅ Pompiste supprimé avec succès"
- ❌ Erreur: "❌ [message d'erreur]"

---

## 🎨 Apparence

### Position
- **Desktop:** Coin supérieur droit (top: 20px, right: 20px)
- **Mobile:** Pleine largeur (left: 10px, right: 10px)

### Couleurs
- **Success:** #10b981 (Vert)
- **Error:** #ef4444 (Rouge)
- **Warning:** #f59e0b (Orange)
- **Info:** #3b82f6 (Bleu)

### Animations
```css
@keyframes slideIn {
    from { transform: translateX(400px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(400px); opacity: 0; }
}
```

### Hover
```css
.toast:hover {
    transform: translateX(-5px);
}
```

---

## 🔧 Code Source

### Structure HTML Générée
```html
<div class="toast toast-success">
    <div style="background: white; border-left: 4px solid #10b981; ...">
        <div style="color: #10b981;">
            <i data-feather="check-circle"></i>
        </div>
        <div style="flex: 1;">
            Message de succès
        </div>
        <button onclick="this.closest('.toast').remove()">
            <i data-feather="x"></i>
        </button>
    </div>
</div>
```

### Classe NotificationSystem
```javascript
class NotificationSystem {
    constructor() { ... }
    init() { ... }
    show(message, type, duration) { ... }
    success(message, duration) { ... }
    error(message, duration) { ... }
    warning(message, duration) { ... }
    info(message, duration) { ... }
}

// Instance globale
window.notify = new NotificationSystem();
```

---

## 📱 Responsive

### Desktop (> 640px)
- Position: Coin supérieur droit
- Largeur: max-width: 400px
- Empilage vertical

### Mobile (≤ 640px)
- Position: Pleine largeur
- Marges: 10px gauche/droite
- Empilage vertical

---

## 🚀 Prochaines Améliorations

### Court Terme
- [ ] Ajouter des sons (optionnel)
- [ ] Historique des notifications
- [ ] Bouton "Tout effacer"
- [ ] Compteur de notifications

### Moyen Terme
- [ ] Notifications persistantes (stockage local)
- [ ] Groupement de notifications similaires
- [ ] Actions dans les notifications (Annuler, Réessayer)
- [ ] Notifications push (WebSocket)

### Long Terme
- [ ] Centre de notifications
- [ ] Préférences utilisateur
- [ ] Templates personnalisables
- [ ] Intégration email/SMS

---

## ✅ Checklist d'Intégration

Pour ajouter des notifications à une nouvelle page:

1. [ ] La page inclut `admin_footer.php` (notifications.js chargé)
2. [ ] Remplacer `alert()` par `notify.success()` / `notify.error()`
3. [ ] Ajouter `notify.info()` pour les processus en cours
4. [ ] Ajouter `notify.warning()` pour les validations
5. [ ] Tester sur desktop et mobile
6. [ ] Vérifier les icônes Feather

---

## 📝 Exemple Complet

```javascript
// Formulaire de création
document.getElementById('myForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validation
    if (!validateForm()) {
        notify.warning('⚠️ Veuillez remplir tous les champs requis');
        return;
    }
    
    // Indication de chargement
    notify.info('🔄 Enregistrement en cours...');
    
    const formData = new FormData(this);
    
    fetch('/api/resource/create', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Enregistrement réussi!');
            closeModal();
            reloadData();
        } else {
            notify.error('❌ ' + data.message);
        }
    })
    .catch(err => {
        notify.error('❌ Erreur de connexion au serveur');
        console.error(err);
    });
});

// Suppression
function deleteItem(id) {
    if (!confirm('⚠️ Confirmer la suppression?')) return;
    
    notify.info('🔄 Suppression en cours...');
    
    fetch(`/api/resource/delete/${id}`, {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            notify.success('✅ Élément supprimé');
            reloadData();
        } else {
            notify.error('❌ ' + data.message);
        }
    })
    .catch(err => {
        notify.error('❌ Erreur lors de la suppression');
    });
}
```

---

## 🎉 Résumé

**Le système de notifications est maintenant opérationnel avec:**
- ✅ 4 types de notifications (success, error, warning, info)
- ✅ Design élégant et moderne
- ✅ Animations fluides
- ✅ Responsive
- ✅ Intégré dans tous les modals
- ✅ Messages clairs avec emojis
- ✅ Auto-fermeture configurable
- ✅ Fermeture manuelle

**Plus besoin des alert() JavaScript basiques!** 🎊
