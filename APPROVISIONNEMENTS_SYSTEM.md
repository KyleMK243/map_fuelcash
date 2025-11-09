# ⛽ Système d'Approvisionnements - Documentation Complète

## ✅ Fonctionnalité Implémentée

### Objectif
Permettre aux **corporates** de commander du carburant pour plusieurs véhicules auprès d'une station, avec calcul automatique et choix du mode de paiement.

---

## 📁 Fichiers Créés

### 1. **Controller** ✅
- `Controller/ApprovisionnementController.php`
  - `create()` - Créer une commande
  - `getByCorporate()` - Liste des commandes
  - `getDetails($id)` - Détails d'une commande
  - `cancel($id)` - Annuler une commande

### 2. **Vue** ✅
- `Views/admin/corporate-approvisionnements.php`
  - Page de gestion complète
  - Modal de commande multi-véhicules
  - Calcul automatique en temps réel
  - Historique des commandes

### 3. **Base de Données** ✅
- `database/approvisionnements.sql`
  - Table `approvisionnements` (commandes)
  - Table `approvisionnement_details` (détails par véhicule)

---

## 🗄️ Structure des Tables

### Table: `approvisionnements`
```sql
CREATE TABLE approvisionnements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    corporate_id INT NOT NULL,              -- FK corporates
    station_id INT NOT NULL,                -- FK stations
    type_paiement ENUM('avant_livraison', 'apres_livraison'),
    date_livraison DATE NOT NULL,
    quantite_totale DECIMAL(10,2),          -- Total litres
    montant_total DECIMAL(12,2),            -- Total FC
    statut ENUM('en_attente', 'en_cours', 'livre', 'annule'),
    remarques TEXT,
    created_at TIMESTAMP,
    
    FOREIGN KEY (corporate_id) REFERENCES corporates(id),
    FOREIGN KEY (station_id) REFERENCES stations(id)
);
```

### Table: `approvisionnement_details`
```sql
CREATE TABLE approvisionnement_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    approvisionnement_id INT NOT NULL,      -- FK approvisionnements
    vehicule_id INT NOT NULL,               -- FK vehicules
    quantite DECIMAL(10,2),                 -- Litres pour ce véhicule
    prix_unitaire DECIMAL(10,2),            -- Prix/litre
    montant DECIMAL(12,2),                  -- quantite × prix_unitaire
    created_at TIMESTAMP,
    
    FOREIGN KEY (approvisionnement_id) REFERENCES approvisionnements(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(id) ON DELETE CASCADE
);
```

---

## 🎯 Fonctionnalités

### 1. **Créer une Commande**

**Formulaire:**
1. Sélectionner une station
2. Date de livraison
3. Type de paiement (Avant/Après livraison)
4. Ajouter des véhicules:
   - Sélectionner véhicule
   - Quantité (litres)
   - Prix unitaire (FC/litre)
5. Remarques (optionnel)

**Calcul Automatique:**
```javascript
// Pour chaque véhicule:
montant_vehicule = quantite × prix_unitaire

// Total:
quantite_totale = Σ quantite
montant_total = Σ montant_vehicule
```

**Exemple:**
```
Véhicule 1: 100L × 2500 FC/L = 250,000 FC
Véhicule 2: 150L × 2500 FC/L = 375,000 FC
Véhicule 3: 80L × 2500 FC/L = 200,000 FC

Total: 330L = 825,000 FC
```

### 2. **Voir l'Historique**

**Tableau:**
- N° Commande
- Station (nom + ville)
- Date livraison
- Nombre de véhicules
- Quantité totale
- Montant total
- Type paiement
- Statut
- Actions

**Statuts:**
- 🟡 **En Attente** - Commande créée
- 🔵 **En Cours** - En préparation
- 🟢 **Livré** - Terminé
- 🔴 **Annulé** - Annulé

### 3. **Annuler une Commande**

**Conditions:**
- Statut = "en_attente"
- Propriétaire = corporate connecté

**Action:**
- Statut → "annule"
- Conservé dans l'historique

---

## 📊 Statistiques

**4 Cartes:**
1. **Commandes Total** - Nombre total de commandes
2. **En Attente** - Commandes en attente
3. **Volume Total** - Total litres commandés
4. **Montant Total** - Total dépensé (FC)

---

## 🔔 Notifications

### Création
- ✅ Succès: "✅ Commande créée avec succès! Montant: XXX FC"
- ❌ Erreur: "❌ [message d'erreur]"
- ⚠️ Validation: "⚠️ Veuillez ajouter au moins un véhicule"

### Annulation
- ⚠️ Confirmation: "⚠️ Êtes-vous sûr de vouloir annuler cette commande?"
- 🔄 En cours: "🔄 Annulation en cours..."
- ✅ Succès: "✅ Commande annulée"

---

## 🔧 Routes à Ajouter

### Dans `index.php`:
```php
case 'admin/corporate-approvisionnements':
    require VIEW_PATH . '/admin/corporate-approvisionnements.php';
    break;

// API
case 'api/approvisionnements':
    require_once __DIR__ . '/Controller/ApprovisionnementController.php';
    $controller = new ApprovisionnementController();
    $controller->getByCorporate();
    break;

case 'api/approvisionnements/create':
    require_once __DIR__ . '/Controller/ApprovisionnementController.php';
    $controller = new ApprovisionnementController();
    $controller->create();
    break;

case 'api/approvisionnements/details':
    if (preg_match('#^api/approvisionnements/details/(\d+)$#', $route, $matches)) {
        require_once __DIR__ . '/Controller/ApprovisionnementController.php';
        $controller = new ApprovisionnementController();
        $controller->getDetails($matches[1]);
    }
    break;

case 'api/approvisionnements/cancel':
    if (preg_match('#^api/approvisionnements/cancel/(\d+)$#', $route, $matches)) {
        require_once __DIR__ . '/Controller/ApprovisionnementController.php';
        $controller = new ApprovisionnementController();
        $controller->cancel($matches[1]);
    }
    break;
```

### Dans `sidebar.php` (menu corporate):
```php
<li class="sidebar-menu-item">
    <a href="<?php echo BASE_URL; ?>/admin/corporate-approvisionnements" 
       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporate-approvisionnements') ? 'active' : ''; ?>">
        <span class="sidebar-menu-icon">
            <i data-feather="droplet"></i>
        </span>
        <span class="sidebar-menu-text">Approvisionnements</span>
    </a>
</li>
```

---

## 💾 Installation Base de Données

```sql
-- Exécuter le fichier:
source database/approvisionnements.sql;

-- Ou copier-coller le contenu dans phpMyAdmin
```

---

## 🎯 Cas d'Usage

### Scénario: Corporate avec 5 Bus

**Situation:**
- 5 bus en service
- Besoin de carburant pour la semaine
- Station préférée: Total Gombe

**Commande:**
1. Ouvrir "Approvisionnements"
2. Cliquer "Nouvelle Commande"
3. Sélectionner: Station Total Gombe
4. Date: Lundi prochain
5. Paiement: Après livraison
6. Ajouter véhicules:
   - Bus 1 (ABC-123): 200L × 2500 FC = 500,000 FC
   - Bus 2 (ABC-124): 180L × 2500 FC = 450,000 FC
   - Bus 3 (ABC-125): 220L × 2500 FC = 550,000 FC
   - Bus 4 (ABC-126): 190L × 2500 FC = 475,000 FC
   - Bus 5 (ABC-127): 210L × 2500 FC = 525,000 FC
7. **Total: 1000L = 2,500,000 FC**
8. Commander

**Résultat:**
- Commande #1 créée
- Statut: En Attente
- Notification: "✅ Commande créée avec succès! Montant: 2,500,000 FC"

---

## 📋 Données Enregistrées

### Table `approvisionnements`:
```sql
INSERT INTO approvisionnements (
    corporate_id,      -- 1 (depuis $_SESSION['user_id'])
    station_id,        -- 1 (Station Total Gombe)
    type_paiement,     -- 'apres_livraison'
    date_livraison,    -- '2025-10-28'
    quantite_totale,   -- 1000.00
    montant_total,     -- 2500000.00
    statut,            -- 'en_attente'
    remarques          -- 'Livraison le matin'
) VALUES (1, 1, 'apres_livraison', '2025-10-28', 1000.00, 2500000.00, 'en_attente', 'Livraison le matin');
```

### Table `approvisionnement_details`:
```sql
-- Pour chaque véhicule:
INSERT INTO approvisionnement_details (
    approvisionnement_id,  -- 1
    vehicule_id,           -- ID du bus
    quantite,              -- Litres
    prix_unitaire,         -- 2500.00
    montant                -- quantite × prix_unitaire
) VALUES 
(1, 1, 200.00, 2500.00, 500000.00),
(1, 2, 180.00, 2500.00, 450000.00),
(1, 3, 220.00, 2500.00, 550000.00),
(1, 4, 190.00, 2500.00, 475000.00),
(1, 5, 210.00, 2500.00, 525000.00);
```

---

## 🔒 Sécurité

### Vérifications
- ✅ `corporate_id` depuis `$_SESSION['user_id']`
- ✅ Vérification propriétaire avant annulation
- ✅ Transaction SQL (atomicité)
- ✅ Validation des données
- ✅ Protection CSRF

### Filtrage
```php
// Corporate voit uniquement ses commandes
WHERE corporate_id = $_SESSION['user_id']
```

---

## ✅ Checklist d'Installation

### Base de Données
- [ ] Exécuter `database/approvisionnements.sql`
- [ ] Vérifier les tables créées
- [ ] Tester les clés étrangères

### Fichiers
- [ ] `Controller/ApprovisionnementController.php` créé
- [ ] `Views/admin/corporate-approvisionnements.php` créé
- [ ] Routes ajoutées dans `index.php`
- [ ] Menu ajouté dans `sidebar.php`

### Tests
- [ ] Créer une commande
- [ ] Calcul automatique fonctionne
- [ ] Historique s'affiche
- [ ] Annulation fonctionne
- [ ] Notifications s'affichent

---

## 📊 Résumé

**Le système d'approvisionnements est maintenant opérationnel avec:**
- ✅ Commande multi-véhicules
- ✅ Calcul automatique en temps réel
- ✅ Choix paiement (avant/après livraison)
- ✅ Historique complet
- ✅ Statuts de suivi
- ✅ Annulation possible
- ✅ Statistiques détaillées
- ✅ Sécurité complète
- ✅ Notifications élégantes

**Les corporates peuvent maintenant commander du carburant pour plusieurs véhicules en une seule commande!** 🎉⛽🚌
