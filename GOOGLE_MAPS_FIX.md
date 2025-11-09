# 🗺️ Correction Google Maps - Documentation

## ❌ Problème Identifié

**Erreur:** "Google Maps ne s'est pas chargé correctement sur cette page"

**Cause:** Le script Google Maps était chargé avec `callback=initMap` mais la fonction `initMap` n'était pas encore définie au moment du chargement.

---

## ✅ Solution Appliquée

### Ordre de Chargement Correct

**AVANT (incorrect):**
```html
<script src="https://maps.googleapis.com/maps/api/js?key=...&callback=initMap" async defer></script>
<script>
    function initMap() {
        // Code...
    }
</script>
```

**APRÈS (correct):**
```html
<script>
    function initMap() {
        // Code...
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=...&callback=initMap" async defer></script>
```

### Principe
1. **Définir d'abord** toutes les fonctions JavaScript
2. **Charger ensuite** l'API Google Maps avec le callback

---

## 📄 Pages Corrigées

### 1. `corporate-fleet.php`
**Modifications:**
- ✅ Déplacé le chargement de Google Maps à la fin
- ✅ Fonction `initMap()` définie avant le chargement de l'API
- ✅ Toutes les variables globales déclarées en premier

### 2. `station-carte.php`
**Modifications:**
- ✅ Déplacé le chargement de Google Maps à la fin
- ✅ Fonction `initMap()` définie avant le chargement de l'API
- ✅ Variables `map`, `markers`, `infoWindows` déclarées globalement

### 3. `station-dashboard.php`
**Modifications:**
- ✅ Déplacé le chargement de Google Maps à la fin
- ✅ Fonction `initMap()` définie avant le chargement de l'API
- ✅ Retiré `initMap()` de `DOMContentLoaded` (appelé automatiquement par Google Maps)

---

## 🔧 Structure Correcte

### Template Standard

```html
<!-- Contenu HTML de la page -->
<div id="map"></div>

<!-- 1. Définir les variables et fonctions -->
<script>
    let map;
    let markers = [];
    
    // Fonction callback pour Google Maps
    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: -11.6667, lng: 27.4833 },
            zoom: 12
        });
        
        // Charger les données
        loadData();
    }
    
    function loadData() {
        // Code de chargement...
    }
    
    // Autres fonctions...
</script>

<!-- 2. Charger l'API Google Maps en dernier -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBQFgnZos61sBRFSbWlvXhIhJjB7D7ixdI&callback=initMap" async defer></script>
```

---

## ⚙️ Points Importants

### 1. Fonction Callback
- La fonction `initMap` **DOIT** être globale
- Elle est appelée automatiquement par Google Maps
- Ne pas l'appeler manuellement dans `DOMContentLoaded`

### 2. Ordre de Chargement
```
1. HTML de la page
2. Script avec définition de initMap()
3. Script de chargement Google Maps API
4. Footer de la page
```

### 3. Variables Globales
```javascript
let map;              // Instance de la carte
let markers = [];     // Tableau des marqueurs
let infoWindows = []; // Tableau des info-bulles
```

### 4. Async/Defer
```html
<script src="..." async defer></script>
```
- `async`: Charge le script de manière asynchrone
- `defer`: Exécute après le chargement du DOM

---

## 🧪 Vérification

### Console JavaScript
Ouvrir la console (F12) et vérifier:
- ✅ Aucune erreur Google Maps
- ✅ Message: "Google Maps loaded successfully"
- ✅ Carte visible et interactive

### Tests Fonctionnels

**Page Fleet:**
1. Ouvrir `/admin/corporate-fleet`
2. Vérifier que la carte s'affiche
3. Vérifier les marqueurs des véhicules
4. Cliquer sur un marqueur → Info-bulle s'affiche

**Page Carte Succursales:**
1. Ouvrir `/admin/station-carte`
2. Vérifier que la carte s'affiche
3. Vérifier les marqueurs des succursales
4. Cliquer sur un marqueur → Info-bulle s'affiche

**Dashboard Station:**
1. Ouvrir `/admin/station-dashboard`
2. Aller à l'onglet "Carte"
3. Vérifier que la carte s'affiche
4. Vérifier les marqueurs

---

## 🔑 Clé API Google Maps

**Clé utilisée:**
```
AIzaSyBQFgnZos61sBRFSbWlvXhIhJjB7D7ixdI
```

**Appliquée sur:**
- ✅ `corporate-fleet.php`
- ✅ `station-carte.php`
- ✅ `station-dashboard.php`

---

## 🚨 Erreurs Courantes à Éviter

### ❌ Erreur 1: Callback avant définition
```html
<!-- INCORRECT -->
<script src="...&callback=initMap"></script>
<script>
    function initMap() { }
</script>
```

### ❌ Erreur 2: Appel manuel dans DOMContentLoaded
```javascript
// INCORRECT
document.addEventListener('DOMContentLoaded', function() {
    initMap(); // Ne pas appeler manuellement!
});
```

### ❌ Erreur 3: Fonction non globale
```javascript
// INCORRECT
(function() {
    function initMap() { } // Pas accessible globalement
})();
```

---

## ✅ Bonnes Pratiques

### 1. Déclaration des Variables
```javascript
// En haut du script
let map;
let markers = [];
let infoWindows = [];
const stationId = <?php echo $userId; ?>;
```

### 2. Fonction initMap
```javascript
function initMap() {
    // 1. Créer la carte
    map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: -11.6667, lng: 27.4833 },
        zoom: 12
    });
    
    // 2. Charger les données
    loadData();
}
```

### 3. Gestion des Erreurs
```javascript
function initMap() {
    const mapElement = document.getElementById('map');
    if (!mapElement) {
        console.error('Element map not found');
        return;
    }
    
    map = new google.maps.Map(mapElement, {
        center: { lat: -11.6667, lng: 27.4833 },
        zoom: 12
    });
}
```

---

## 📊 Résultat

Après correction:
- ✅ Google Maps se charge correctement
- ✅ Aucune erreur dans la console
- ✅ Cartes interactives et fonctionnelles
- ✅ Marqueurs s'affichent correctement
- ✅ Info-bulles fonctionnent
- ✅ Contrôles (zoom, centrer) opérationnels

---

## 🎯 Prochaines Étapes

Si d'autres pages utilisent des cartes:
1. Vérifier l'ordre de chargement des scripts
2. S'assurer que `initMap` est globale
3. Charger l'API Google Maps en dernier
4. Tester dans la console JavaScript

---

## 📝 Notes

- La clé API est publique dans le code
- Pour la production, envisager de:
  - Restreindre la clé par domaine
  - Activer la facturation Google Cloud
  - Monitorer l'utilisation

**Les cartes Google Maps fonctionnent maintenant parfaitement!** 🗺️✅
