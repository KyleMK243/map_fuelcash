# 🛢️ Système Produits & Types de Carburants - Documentation

## ✅ Améliorations Implémentées

### 1. **Types de Carburants Étendus** ⭐
- ✅ Essence
- ✅ Diesel
- ✅ Électrique
- ✅ Gaz (GPL/GNV)
- ✅ Autre

### 2. **Gestion des Produits** ⭐ NOUVEAU
- ✅ Huiles moteur
- ✅ Huiles transmission
- ✅ Liquides de frein
- ✅ Liquides de refroidissement
- ✅ Accessoires
- ✅ Autres produits

---

## 🗄️ Tables Créées/Modifiées

### Table: `produits` ⭐ NOUVEAU
```sql
CREATE TABLE produits (
    id INT PRIMARY KEY,
    station_id INT NOT NULL,
    succursale_id INT NULL,
    nom VARCHAR(255),                    -- Ex: "Huile Moteur 5W30"
    categorie ENUM(
        'huile_moteur',
        'huile_transmission',
        'liquide_frein',
        'liquide_refroidissement',
        'accessoire',
        'autre'
    ),
    description TEXT,
    prix_unitaire DECIMAL(10,2),
    stock_actuel INT,
    stock_minimum INT DEFAULT 10,
    unite VARCHAR(50) DEFAULT 'unité',  -- unité, litre, kg
    statut ENUM('disponible', 'rupture_stock', 'discontinue'),
    image VARCHAR(255),
    created_at TIMESTAMP
);
```

### Table: `ventes_produits` ⭐ NOUVEAU
```sql
CREATE TABLE ventes_produits (
    id INT PRIMARY KEY,
    station_id INT NOT NULL,
    succursale_id INT NULL,
    pompiste_id INT NULL,
    produit_id INT NOT NULL,
    client VARCHAR(255),
    quantite INT,
    prix_unitaire DECIMAL(10,2),
    montant_total DECIMAL(12,2),
    remarques TEXT,
    created_at TIMESTAMP
);
```

### Modifications: `pompes`
```sql
ALTER TABLE pompes 
MODIFY COLUMN type_produit ENUM(
    'essence',
    'diesel',
    'electrique',  -- ⭐ NOUVEAU
    'gaz',         -- ⭐ NOUVEAU
    'autre'
);
```

### Modifications: `ventes`
```sql
ALTER TABLE ventes 
MODIFY COLUMN type_produit ENUM(
    'essence',
    'diesel',
    'electrique',  -- ⭐ NOUVEAU
    'gaz',         -- ⭐ NOUVEAU
    'autre'
);
```

### Modifications: `approvisionnement_details`
```sql
ALTER TABLE approvisionnement_details
ADD COLUMN type_carburant ENUM(
    'essence',
    'diesel',
    'electrique',  -- ⭐ NOUVEAU
    'gaz',         -- ⭐ NOUVEAU
    'autre'
) AFTER vehicule_id;
```

---

## 🎯 Fonctionnalités Produits

### 1. **Créer un Produit** (Station/Succursale)
```php
// Formulaire:
- Nom du produit
- Catégorie (huile_moteur, liquide_frein, etc.)
- Description
- Prix unitaire
- Stock initial
- Stock minimum (alerte)
- Unité (unité, litre, kg)

// Enregistrement:
INSERT INTO produits (
    station_id,      -- Depuis $_SESSION
    succursale_id,   -- NULL ou depuis $_SESSION
    nom,
    categorie,
    prix_unitaire,
    stock_actuel,
    stock_minimum,
    unite
);
```

### 2. **Gérer le Stock**
```php
// Ajouter au stock:
UPDATE produits 
SET stock_actuel = stock_actuel + quantite
WHERE id = ?;

// Retirer du stock:
UPDATE produits 
SET stock_actuel = stock_actuel - quantite,
    statut = CASE 
        WHEN stock_actuel - quantite <= 0 
        THEN 'rupture_stock'
        ELSE 'disponible'
    END
WHERE id = ?;
```

### 3. **Vendre un Produit**
```php
// Enregistrer vente:
INSERT INTO ventes_produits (
    station_id,
    succursale_id,
    pompiste_id,
    produit_id,
    client,
    quantite,
    prix_unitaire,
    montant_total
);

// Mettre à jour stock automatiquement:
UPDATE produits 
SET stock_actuel = stock_actuel - quantite
WHERE id = produit_id;
```

### 4. **Alertes Stock**
```sql
-- Produits en rupture ou stock faible:
SELECT * FROM produits 
WHERE stock_actuel <= stock_minimum
OR statut = 'rupture_stock';
```

---

## 📊 Routes à Ajouter

### Dans `index.php`:
```php
// Pages
case 'admin/station-produits':
    require VIEW_PATH . '/admin/station-produits.php';
    break;

// API Produits
case 'api/produits':
    require_once __DIR__ . '/Controller/ProduitController.php';
    $controller = new ProduitController();
    $controller->getAll();
    break;

case 'api/produits/create':
    require_once __DIR__ . '/Controller/ProduitController.php';
    $controller = new ProduitController();
    $controller->create();
    break;

case 'api/produits/vendre':
    require_once __DIR__ . '/Controller/ProduitController.php';
    $controller = new ProduitController();
    $controller->vendre();
    break;

case 'api/produits/stock':
    require_once __DIR__ . '/Controller/ProduitController.php';
    $controller = new ProduitController();
    $controller->updateStock();
    break;

// Delete dynamique
if (preg_match('#^api/produits/delete/(\d+)$#', $route, $matches)) {
    require_once __DIR__ . '/Controller/ProduitController.php';
    $controller = new ProduitController();
    $controller->delete($matches[1]);
    break;
}
```

### Dans `sidebar.php` (Station):
```php
<li class="sidebar-menu-item">
    <a href="<?php echo BASE_URL; ?>/admin/station-produits">
        <span class="sidebar-menu-icon">
            <i data-feather="package"></i>
        </span>
        <span class="sidebar-menu-text">Produits</span>
    </a>
</li>
```

### Dans `sidebar.php` (Succursale):
```php
<li class="sidebar-menu-item">
    <a href="<?php echo BASE_URL; ?>/admin/station-produits">
        <span class="sidebar-menu-icon">
            <i data-feather="package"></i>
        </span>
        <span class="sidebar-menu-text">Produits</span>
    </a>
</li>
```

---

## 🎨 Page Produits (À Créer)

### `Views/admin/station-produits.php`

**Sections:**
1. **Header** - Titre + Bouton "Nouveau Produit"
2. **Statistiques:**
   - Total Produits
   - Produits Disponibles
   - Alertes Stock
   - Valeur Stock Total
3. **Filtres par Catégorie:**
   - Tous
   - Huiles Moteur
   - Huiles Transmission
   - Liquides
   - Accessoires
4. **Tableau Produits:**
   - Nom, Catégorie, Prix
   - Stock Actuel, Stock Min
   - Statut
   - Actions (Vendre, Ajuster Stock, Modifier, Supprimer)

**Modal Nouveau Produit:**
- Nom, Catégorie, Description
- Prix Unitaire, Stock Initial, Stock Minimum
- Unité de mesure

**Modal Vendre Produit:**
- Sélectionner produit
- Client (optionnel)
- Quantité
- Montant calculé automatiquement

**Modal Ajuster Stock:**
- Opération: Ajouter / Retirer
- Quantité
- Remarques

---

## 🔔 Notifications

### Produits
- ✅ "✅ Produit créé avec succès!"
- ✅ "✅ Stock mis à jour"
- ✅ "✅ Vente enregistrée - Montant: XXX FC"
- ⚠️ "⚠️ Stock faible pour [Produit]"
- ❌ "❌ Stock insuffisant"
- ❌ "❌ Produit supprimé"

---

## 📋 Exemples de Produits

### Huiles Moteur
```
- Huile Moteur 5W30 (4L) - 45,000 FC
- Huile Moteur 10W40 (4L) - 40,000 FC
- Huile Moteur Diesel 15W40 (5L) - 50,000 FC
```

### Huiles Transmission
```
- Huile Transmission ATF (1L) - 15,000 FC
- Huile Boîte Manuelle 75W90 (1L) - 12,000 FC
```

### Liquides
```
- Liquide de Frein DOT4 (500ml) - 8,000 FC
- Liquide de Refroidissement (1L) - 5,000 FC
- Lave-Glace (5L) - 3,000 FC
```

### Accessoires
```
- Filtre à Huile - 5,000 FC
- Filtre à Air - 8,000 FC
- Balais d'Essuie-Glace - 10,000 FC
- Ampoules H4 - 3,000 FC
```

---

## 💾 Installation

### 1. Exécuter le SQL
```sql
source database/produits.sql;
```

### 2. Vérifier les Tables
```sql
SHOW TABLES LIKE 'produits';
SHOW TABLES LIKE 'ventes_produits';
DESC pompes;  -- Vérifier type_produit
```

### 3. Ajouter les Routes
- Copier les routes dans `index.php`

### 4. Ajouter les Menus
- Station: Ajouter "Produits"
- Succursale: Ajouter "Produits"

### 5. Créer la Page
- `Views/admin/station-produits.php`

---

## ✅ Résumé

**Améliorations apportées:**
- ✅ Support de tous les types de carburants (essence, diesel, électrique, gaz)
- ✅ Gestion complète des produits (huiles, accessoires)
- ✅ Gestion des stocks avec alertes
- ✅ Ventes de produits
- ✅ Filtrage par catégorie
- ✅ Sécurité (station/succursale)

**Les stations et succursales peuvent maintenant vendre des produits en plus du carburant!** 🎉🛢️🔧
