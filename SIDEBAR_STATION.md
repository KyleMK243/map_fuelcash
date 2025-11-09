# Sidebar Personnalisée pour les Stations

## 🎯 Objectif

Afficher une sidebar spécifique avec seulement 4 menus lorsqu'un utilisateur est connecté en tant que **station**.

## ✅ Implémentation

### Modification de `Views/includes/sidebar.php`

La sidebar détecte maintenant le rôle de l'utilisateur (`$_SESSION['user_role']`) et affiche des menus différents:

#### Pour les STATIONS (`role = 'station'`)

1. **Dashboard** 
   - Lien vers `/admin/station-dashboard`
   - Icône: `home`

2. **Créer une Succursale**
   - Ouvre le modal de création de succursale
   - Icône: `plus-circle`
   - Action: `openCreateSuccursale()`

3. **Voir la Carte**
   - Active l'onglet carte dans le dashboard
   - Icône: `map`
   - Action: `showMapTab()`

4. **Créer une Pompe**
   - Active l'onglet pompes et ouvre le modal
   - Icône: `droplet`
   - Action: `openCreatePompe()`

5. **Créer un Pompiste**
   - Active l'onglet pompistes et ouvre le modal
   - Icône: `user-plus`
   - Action: `openCreatePompiste()`

#### Pour les ADMIN/SUPERADMIN

Menu complet avec:
- Dashboard
- Gestion Corporate
- Gestion des Stations
- État des Stations
- Carte des Stations
- Statistiques

## 🔧 Fonctions JavaScript

Les fonctions suivantes ont été ajoutées dans `station-dashboard.php`:

### `openCreateSuccursale()`
```javascript
function openCreateSuccursale() {
    window.location.hash = '';
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('addSuccursaleModal'));
        modal.show();
    }, 100);
}
```
- Ouvre le modal de création de succursale

### `showMapTab()`
```javascript
function showMapTab() {
    const mapTab = document.getElementById('map-tab');
    if (mapTab) {
        mapTab.click();
        setTimeout(() => {
            if (map) {
                map.invalidateSize();
            }
        }, 300);
    }
}
```
- Active l'onglet carte
- Rafraîchit la carte pour un affichage correct

### `openCreatePompe()`
```javascript
function openCreatePompe() {
    const pompesTab = document.getElementById('pompes-tab');
    if (pompesTab) {
        pompesTab.click();
    }
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('addPompeModal'));
        modal.show();
    }, 100);
}
```
- Active l'onglet pompes
- Ouvre le modal de création de pompe

### `openCreatePompiste()`
```javascript
function openCreatePompiste() {
    const pompistesTab = document.getElementById('pompistes-tab');
    if (pompistesTab) {
        pompistesTab.click();
    }
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('addPompisteModal'));
        modal.show();
    }, 100);
}
```
- Active l'onglet pompistes
- Ouvre le modal de création de pompiste

## 🧪 Test

### 1. Se connecter en tant que station
```
Username: station_test
Password: password123
```

### 2. Vérifier la sidebar
La sidebar doit afficher uniquement:
- ✅ Dashboard
- ✅ Créer une Succursale
- ✅ Voir la Carte
- ✅ Créer une Pompe
- ✅ Créer un Pompiste

### 3. Tester chaque menu

**Dashboard:**
- Cliquer → Affiche le dashboard station

**Créer une Succursale:**
- Cliquer → Ouvre le modal de création
- Remplir le formulaire
- Vérifier l'ajout dans la liste

**Voir la Carte:**
- Cliquer → Active l'onglet carte
- Vérifier que la carte s'affiche correctement
- Vérifier les marqueurs des succursales

**Créer une Pompe:**
- Cliquer → Active l'onglet pompes et ouvre le modal
- Remplir le formulaire
- Vérifier l'ajout dans la liste

**Créer un Pompiste:**
- Cliquer → Active l'onglet pompistes et ouvre le modal
- Remplir le formulaire
- Vérifier l'ajout dans la liste

## 🔐 Sécurité

- ✅ Vérification du rôle côté serveur (`$_SESSION['user_role']`)
- ✅ Menus affichés uniquement selon les permissions
- ✅ Redirection automatique si accès non autorisé

## 📊 Comparaison

### Avant
- Tous les utilisateurs voyaient le même menu
- Pas de personnalisation selon le rôle

### Après
- **Stations:** 5 menus spécifiques
- **Admin:** Menu complet (6+ menus)
- **Corporate:** Menu personnalisé (à définir)
- **Pompiste:** Menu simplifié (à définir)

## 🎨 Design

La sidebar conserve:
- ✅ Le même style visuel
- ✅ Les mêmes couleurs
- ✅ Les mêmes icônes Feather
- ✅ Les mêmes animations
- ✅ Le même comportement responsive

## 📝 Notes

1. Les fonctions JavaScript sont globales et accessibles depuis la sidebar
2. Les modals sont déjà présents dans la page (inclus via les fichiers modals)
3. Le changement d'onglet est instantané avec animation Bootstrap
4. La carte se rafraîchit automatiquement lors de l'activation de l'onglet

## 🚀 Améliorations futures

- [ ] Ajouter des badges de notification
- [ ] Ajouter des raccourcis clavier
- [ ] Ajouter un menu déroulant pour les actions rapides
- [ ] Personnaliser la sidebar pour les corporates
- [ ] Personnaliser la sidebar pour les pompistes
