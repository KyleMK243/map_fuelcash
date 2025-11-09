# 📊 Dashboard Corporate - Documentation

## ✅ Nouveau Dashboard Créé

### Objectif
Transformer la page `/admin/corporates` en un dashboard moderne et fonctionnel pour les utilisateurs corporate.

---

## 🎨 Nouveau Design

### Page: `corporate-dashboard.php` ⭐ NOUVEAU

**Sections:**

### 1. **Header**
- Message de bienvenue personnalisé: "Bienvenue, [Nom Corporate]"
- Bouton action rapide: "Nouvelle Commande"

### 2. **Statistiques Principales** (4 Cartes)

**Carte 1: Total Véhicules** (Violet)
- Nombre total de véhicules
- Nombre de véhicules actifs
- Icône: Camion

**Carte 2: Total Chauffeurs** (Vert)
- Nombre total de chauffeurs
- Nombre de chauffeurs disponibles
- Icône: Utilisateurs

**Carte 3: Commandes en Cours** (Orange)
- Nombre de commandes en attente/en cours
- Indication: "En attente de livraison"
- Icône: Panier

**Carte 4: Dépenses du Mois** (Violet foncé)
- Total dépensé ce mois (carburant)
- Indication: "Carburant & Maintenance"
- Icône: Dollar

### 3. **Actions Rapides** (4 Cartes Cliquables)

**Gérer Véhicules** (Violet)
- Lien: `/admin/corporate-vehicules`
- Description: "Ajouter ou modifier vos véhicules"

**Gérer Chauffeurs** (Vert)
- Lien: `/admin/corporate-chauffeurs`
- Description: "Ajouter ou modifier vos chauffeurs"

**Commander Carburant** (Orange)
- Lien: `/admin/corporate-approvisionnements`
- Description: "Nouvelle commande d'approvisionnement"

**Voir Rapports** (Violet foncé)
- Lien: `/admin/corporate-rapports`
- Description: "Statistiques et analyses"

### 4. **Dernières Commandes** (Tableau)
- N° Commande
- Date
- Nombre de véhicules
- Montant
- Statut (badge coloré)
- Lien "Voir tout" vers approvisionnements

### 5. **Alertes** (Panneau latéral)
- Maintenance: Véhicules nécessitant révision
- Permis: Permis expirant bientôt
- Flotte: État général

---

## 🔧 Fonctionnalités

### Chargement Dynamique des Données

**API Appelées:**
```javascript
// 1. Véhicules
GET /api/vehicules
→ Total véhicules
→ Véhicules actifs

// 2. Chauffeurs
GET /api/chauffeurs
→ Total chauffeurs
→ Chauffeurs disponibles

// 3. Approvisionnements
GET /api/approvisionnements
→ Commandes en cours
→ Dépenses du mois
→ Dernières commandes
```

### Calculs Automatiques

**Dépenses du Mois:**
```javascript
const moisActuel = new Date().getMonth();
const depenses = approvisionnements
    .filter(a => new Date(a.created_at).getMonth() === moisActuel)
    .reduce((sum, a) => sum + parseFloat(a.montant_total), 0);
```

**Commandes en Cours:**
```javascript
const enCours = approvisionnements
    .filter(a => a.statut === 'en_attente' || a.statut === 'en_cours')
    .length;
```

---

## 🎨 Styles

### Cartes Statistiques
```css
- Dégradés colorés
- Icônes avec fond semi-transparent
- Indicateurs avec icônes
- Animations au survol
```

### Actions Rapides
```css
.quick-action-card {
    - Bordure 2px
    - Border-radius 12px
    - Transition smooth
    - Hover: translateY(-4px)
    - Hover: box-shadow
}
```

### Couleurs
- **Violet:** #6366f1 → #8b5cf6
- **Vert:** #10b981 → #059669
- **Orange:** #f59e0b → #d97706
- **Violet foncé:** #8b5cf6 → #7c3aed

---

## 📋 Route Modifiée

### Dans `index.php`:
```php
case 'admin/corporates':
    // Si c'est un corporate, afficher son dashboard
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'corporate') {
        require VIEW_PATH . '/admin/corporate-dashboard.php';
    } else {
        // Sinon, afficher la liste des corporates (admin)
        require VIEW_PATH . '/admin/corporates.php';
    }
    break;
```

**Logique:**
- Corporate connecté → Dashboard personnalisé
- Admin connecté → Liste de tous les corporates

---

## 🔔 Alertes Affichées

### Types d'Alertes

**Warning (Orange):**
- Véhicules nécessitant maintenance
- Permis expirant bientôt

**Info (Bleu):**
- Informations générales
- Rappels

**Success (Vert):**
- État positif de la flotte
- Confirmations

---

## 📊 Données Affichées

### Statistiques en Temps Réel
- ✅ Total véhicules (depuis API)
- ✅ Véhicules actifs (calculé)
- ✅ Total chauffeurs (depuis API)
- ✅ Chauffeurs disponibles (calculé)
- ✅ Commandes en cours (filtré)
- ✅ Dépenses du mois (calculé)

### Dernières Commandes
- ✅ 5 dernières commandes
- ✅ Statut coloré
- ✅ Lien vers détails

---

## 🎯 Avantages du Nouveau Dashboard

### Pour le Corporate
1. **Vue d'ensemble rapide** - Toutes les infos importantes
2. **Actions rapides** - Accès direct aux fonctions principales
3. **Statistiques en temps réel** - Données actualisées
4. **Design moderne** - Interface élégante et professionnelle
5. **Alertes importantes** - Ne rien manquer

### Comparaison

**Avant:**
- Page statique avec données de démonstration
- Pas de statistiques
- Pas d'actions rapides
- Design basique

**Après:**
- Dashboard dynamique avec vraies données
- 4 statistiques principales
- 4 actions rapides
- Design moderne avec dégradés
- Alertes et dernières commandes

---

## 🧪 Test

### 1. Se Connecter en Corporate
```
URL: http://127.0.0.1/EcofuelTrack/login
Username: corporate_test
Password: password
```

### 2. Accéder au Dashboard
```
URL: http://127.0.0.1/EcofuelTrack/admin/corporates
→ Affiche le nouveau dashboard
```

### 3. Vérifier les Statistiques
```
✅ Total Véhicules s'affiche
✅ Total Chauffeurs s'affiche
✅ Commandes en cours s'affiche
✅ Dépenses du mois s'affiche
```

### 4. Tester les Actions Rapides
```
✅ Clic "Gérer Véhicules" → Redirige vers /corporate-vehicules
✅ Clic "Commander Carburant" → Redirige vers /corporate-approvisionnements
```

---

## ✅ Résumé

**Nouveau dashboard corporate avec:**
- ✅ 4 statistiques principales en temps réel
- ✅ 4 actions rapides cliquables
- ✅ Tableau des dernières commandes
- ✅ Panneau d'alertes
- ✅ Design moderne avec dégradés
- ✅ Chargement dynamique via API
- ✅ Responsive et élégant

**Le dashboard corporate est maintenant moderne, fonctionnel et informatif!** 🎉📊

---

## 📁 Fichiers

### Créés
- ✅ `Views/admin/corporate-dashboard.php` - Nouveau dashboard

### Modifiés
- ✅ `index.php` - Route conditionnelle

### Conservés
- ✅ `Views/admin/corporates.php` - Liste pour admin
