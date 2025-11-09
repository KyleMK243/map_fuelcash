# 🗄️ Mapping Formulaires → Tables de Base de Données

## 📊 Vue d'Ensemble

Ce document montre pour **chaque formulaire et action** dans quelle **table** les données sont enregistrées.

---

## 🔐 AUTHENTIFICATION

### 1. **Formulaire de Connexion** (`/login`)

**Tables consultées:**
```sql
-- Ordre de vérification:
1. users          -- Admin/Superadmin
2. corporates     -- Corporate
3. stations       -- Station
4. succursales    -- Succursale
5. pompistes      -- Pompiste
```

**Champs utilisés:**
- `username` ou `email`
- `password` (vérifié avec bcrypt)
- `statut/status` (doit être 'actif'/'active')

**Aucune insertion** - Lecture seule

---

## 👥 GESTION DES UTILISATEURS (Admin)

### 2. **Créer un Utilisateur Admin** (`/admin/users`)

**Table:** `users`
```sql
INSERT INTO users (
    username,           -- Nom d'utilisateur unique
    email,             -- Email unique
    password,          -- Hash bcrypt
    nom,               -- Nom complet
    role,              -- 'admin' ou 'superadmin'
    statut,            -- 'actif', 'inactif', 'suspendu'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, NOW());
```

---

## 🏢 GESTION CORPORATE

### 3. **Créer un Corporate** (`/admin/corporates`)

**Table:** `corporates`
```sql
INSERT INTO corporates (
    nom,               -- Nom de l'entreprise
    email,             -- Email unique
    username,          -- Username unique
    password,          -- Hash bcrypt
    telephone,         -- Téléphone
    adresse,           -- Adresse
    ville,             -- Ville
    statut,            -- 'actif', 'inactif'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW());
```

### 4. **Créer un Chauffeur** (`/admin/corporate-chauffeurs`)

**Table:** `chauffeurs`
```sql
INSERT INTO chauffeurs (
    corporate_id,      -- ID du corporate (depuis $_SESSION)
    nom,               -- Nom complet
    telephone,         -- Téléphone
    permis_numero,     -- Numéro de permis
    permis_expiration, -- Date d'expiration
    statut,            -- 'actif', 'inactif'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, NOW());
```

### 5. **Créer un Véhicule** (`/admin/corporate-vehicules`)

**Table:** `vehicules`
```sql
INSERT INTO vehicules (
    corporate_id,      -- ID du corporate (depuis $_SESSION)
    immatriculation,   -- Plaque unique
    marque,            -- Marque du véhicule
    modele,            -- Modèle
    type,              -- 'bus', 'camion', 'voiture'
    capacite_carburant,-- Capacité en litres
    statut,            -- 'actif', 'en_maintenance', 'inactif'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, NOW());
```

---

## ⛽ GESTION STATION

### 6. **Créer une Station** (`/admin/stations`)

**Table:** `stations`
```sql
INSERT INTO stations (
    nom,               -- Nom de la station
    email,             -- Email unique
    username,          -- Username unique
    password,          -- Hash bcrypt
    telephone,         -- Téléphone
    adresse,           -- Adresse
    ville,             -- Ville
    latitude,          -- Coordonnées GPS
    longitude,         -- Coordonnées GPS
    statut,            -- 'actif', 'inactif'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());
```

### 7. **Créer une Succursale** (`/admin/station-succursales`)

**Table:** `succursales`
```sql
INSERT INTO succursales (
    station_id,        -- ID de la station (depuis $_SESSION['user_id'])
    nom_succursale,    -- Nom de la succursale
    adresse,           -- Adresse
    ville,             -- Ville
    telephone,         -- Téléphone
    email,             -- Email
    username,          -- Username (optionnel pour connexion)
    password,          -- Hash bcrypt (optionnel)
    latitude,          -- Coordonnées GPS
    longitude,         -- Coordonnées GPS
    status,            -- 'active', 'inactive', 'suspended'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());
```

**Règle:** `station_id` vient de `$_SESSION['user_id']` (pas du formulaire)

### 8. **Créer une Pompe** (`/admin/station-pompes`)

**Table:** `pompes`
```sql
-- Si créée par STATION:
INSERT INTO pompes (
    station_id,        -- ID de la station (depuis $_SESSION['user_id'])
    succursale_id,     -- NULL
    code_pompe,        -- Code unique (ex: P001)
    type_produit,      -- 'essence', 'diesel', 'autre'
    latitude,          -- Coordonnées GPS
    longitude,         -- Coordonnées GPS
    statut,            -- 'active', 'inactive', 'maintenance'
    created_at
) VALUES (?, NULL, ?, ?, ?, ?, ?, NOW());

-- Si créée par SUCCURSALE:
INSERT INTO pompes (
    station_id,        -- ID de la station parente (depuis $_SESSION['station_id'])
    succursale_id,     -- ID de la succursale (depuis $_SESSION['user_id'])
    code_pompe,        -- Code unique
    type_produit,      -- 'essence', 'diesel', 'autre'
    latitude,          -- Coordonnées GPS
    longitude,         -- Coordonnées GPS
    statut,            -- 'active', 'inactive', 'maintenance'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, NOW());
```

**Règle:** Les IDs viennent de `$_SESSION`, pas du formulaire

### 9. **Créer un Pompiste** (`/admin/station-pompistes`)

**Table:** `pompistes`
```sql
-- Si créé par STATION:
INSERT INTO pompistes (
    station_id,        -- ID de la station (depuis $_SESSION['user_id'])
    succursale_id,     -- NULL
    name,              -- Nom complet
    username,          -- Username unique
    password,          -- Hash bcrypt (min 6 caractères)
    email,             -- Email
    status,            -- 'active', 'inactive', 'suspended'
    created_at
) VALUES (?, NULL, ?, ?, ?, ?, ?, NOW());

-- Si créé par SUCCURSALE:
INSERT INTO pompistes (
    station_id,        -- ID de la station parente (depuis $_SESSION['station_id'])
    succursale_id,     -- ID de la succursale (depuis $_SESSION['user_id'])
    name,              -- Nom complet
    username,          -- Username unique
    password,          -- Hash bcrypt
    email,             -- Email
    status,            -- 'active', 'inactive', 'suspended'
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, NOW());
```

**Règle:** Les IDs viennent de `$_SESSION`, pas du formulaire

---

## 🔗 GESTION DES AFFECTATIONS

### 10. **Affecter un Pompiste à une Pompe** (`/admin/station-affectations`)

**Table:** `affectations`
```sql
-- Étape 1: Désaffecter les affectations existantes du pompiste
UPDATE affectations 
SET date_fin = NOW() 
WHERE pompiste_id = ? 
AND date_fin IS NULL;

-- Étape 2: Créer la nouvelle affectation
INSERT INTO affectations (
    pompiste_id,       -- ID du pompiste sélectionné
    pompe_id,          -- ID de la pompe sélectionnée
    date_debut,        -- Date de début (par défaut: aujourd'hui)
    date_fin,          -- NULL (affectation active)
    remarques,         -- Instructions spéciales
    created_at
) VALUES (?, ?, ?, NULL, ?, NOW());
```

**Règle:** Un pompiste ne peut être affecté qu'à une seule pompe à la fois

### 11. **Désaffecter un Pompiste** (`/admin/station-affectations`)

**Table:** `affectations`
```sql
-- Terminer l'affectation
UPDATE affectations 
SET date_fin = NOW() 
WHERE id = ? 
AND date_fin IS NULL;
```

**Règle:** `date_fin = NULL` signifie affectation active

---

## 💼 GESTION DES CLIENTS

### 12. **Créer un Client Corporate** (`/admin/station-clients`)

**Table:** `clients` (ou `corporates` selon le type)
```sql
INSERT INTO clients (
    station_id,        -- ID de la station (depuis $_SESSION)
    nom,               -- Nom du client/entreprise
    type,              -- 'particulier', 'corporate'
    email,             -- Email
    telephone,         -- Téléphone
    adresse,           -- Adresse
    ville,             -- Ville
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, NOW());
```

---

## 🛒 GESTION DES VENTES

### 13. **Enregistrer une Vente** (`/admin/station-ventes` ou `/admin/pompiste-dashboard`)

**Table:** `ventes`
```sql
-- Si créée par STATION:
INSERT INTO ventes (
    station_id,        -- ID de la station (depuis $_SESSION['user_id'])
    succursale_id,     -- NULL
    pompiste_id,       -- ID du pompiste (optionnel)
    client,            -- Nom du client
    type_produit,      -- 'essence', 'diesel', 'autre'
    quantite,          -- Quantité en litres
    prix_unitaire,     -- Prix par litre
    montant_total,     -- quantite × prix_unitaire
    remarques,         -- Remarques
    created_at
) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, NOW());

-- Si créée par SUCCURSALE:
INSERT INTO ventes (
    station_id,        -- ID de la station parente (depuis $_SESSION['station_id'])
    succursale_id,     -- ID de la succursale (depuis $_SESSION['user_id'])
    pompiste_id,       -- ID du pompiste (optionnel)
    client,            -- Nom du client
    type_produit,      -- 'essence', 'diesel', 'autre'
    quantite,          -- Quantité en litres
    prix_unitaire,     -- Prix par litre
    montant_total,     -- quantite × prix_unitaire
    remarques,         -- Remarques
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());

-- Si créée par POMPISTE:
INSERT INTO ventes (
    station_id,        -- ID de la station (depuis $_SESSION['station_id'])
    succursale_id,     -- ID de la succursale (depuis $_SESSION si applicable)
    pompiste_id,       -- ID du pompiste (depuis $_SESSION['user_id'])
    client,            -- Nom du client
    type_produit,      -- 'essence', 'diesel', 'autre'
    quantite,          -- Quantité en litres
    prix_unitaire,     -- Prix par litre
    montant_total,     -- quantite × prix_unitaire
    remarques,         -- Remarques
    created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());
```

---

## 📊 RÉSUMÉ PAR TABLE

### Table: `users`
**Formulaires:**
- Création utilisateur admin

**Champs clés:**
- `username` (unique)
- `email` (unique)
- `password` (hash bcrypt)
- `role` ('admin', 'superadmin')

---

### Table: `corporates`
**Formulaires:**
- Création corporate

**Champs clés:**
- `username` (unique)
- `email` (unique)
- `password` (hash bcrypt)

---

### Table: `stations`
**Formulaires:**
- Création station

**Champs clés:**
- `username` (unique)
- `email` (unique)
- `password` (hash bcrypt)
- `latitude`, `longitude` (GPS)

---

### Table: `succursales`
**Formulaires:**
- Création succursale (par station)

**Champs clés:**
- `station_id` ← `$_SESSION['user_id']` (STATION)
- `username` (optionnel, unique)
- `password` (optionnel, hash bcrypt)

**Relations:**
- `station_id` → `stations.id` (FK)

---

### Table: `pompes`
**Formulaires:**
- Création pompe (par station ou succursale)

**Champs clés:**
- `station_id` ← `$_SESSION['user_id']` (STATION) ou `$_SESSION['station_id']` (SUCCURSALE)
- `succursale_id` ← NULL (STATION) ou `$_SESSION['user_id']` (SUCCURSALE)
- `code_pompe` (unique par station/succursale)

**Relations:**
- `station_id` → `stations.id` (FK)
- `succursale_id` → `succursales.id` (FK, nullable)

---

### Table: `pompistes`
**Formulaires:**
- Création pompiste (par station ou succursale)

**Champs clés:**
- `station_id` ← `$_SESSION['user_id']` (STATION) ou `$_SESSION['station_id']` (SUCCURSALE)
- `succursale_id` ← NULL (STATION) ou `$_SESSION['user_id']` (SUCCURSALE)
- `username` (unique)
- `password` (hash bcrypt, min 6 caractères)

**Relations:**
- `station_id` → `stations.id` (FK)
- `succursale_id` → `succursales.id` (FK, nullable)

---

### Table: `affectations`
**Formulaires:**
- Affectation pompiste-pompe
- Désaffectation

**Champs clés:**
- `pompiste_id` (sélectionné dans le formulaire)
- `pompe_id` (sélectionné dans le formulaire)
- `date_debut` (date de début)
- `date_fin` (NULL = actif, NOW() = terminé)

**Relations:**
- `pompiste_id` → `pompistes.id` (FK, CASCADE)
- `pompe_id` → `pompes.id` (FK, CASCADE)

**Logique:**
- Un pompiste = 1 pompe à la fois
- Une pompe = plusieurs pompistes (shifts)
- `date_fin IS NULL` = affectation active

---

### Table: `ventes`
**Formulaires:**
- Enregistrement vente (station/succursale/pompiste)

**Champs clés:**
- `station_id` ← `$_SESSION['user_id']` ou `$_SESSION['station_id']`
- `succursale_id` ← NULL ou `$_SESSION['user_id']`
- `pompiste_id` ← `$_SESSION['user_id']` (si pompiste)
- `montant_total` = `quantite` × `prix_unitaire`

**Relations:**
- `station_id` → `stations.id` (FK)
- `succursale_id` → `succursales.id` (FK, nullable)
- `pompiste_id` → `pompistes.id` (FK, nullable)

---

### Table: `vehicules`
**Formulaires:**
- Création véhicule (par corporate)

**Champs clés:**
- `corporate_id` ← `$_SESSION['user_id']`
- `immatriculation` (unique)

**Relations:**
- `corporate_id` → `corporates.id` (FK)

---

### Table: `chauffeurs`
**Formulaires:**
- Création chauffeur (par corporate)

**Champs clés:**
- `corporate_id` ← `$_SESSION['user_id']`
- `permis_numero` (unique)

**Relations:**
- `corporate_id` → `chauffeurs.id` (FK)

---

## 🔒 RÈGLES DE SÉCURITÉ

### ✅ Ce qui est SÉCURISÉ
```php
// Les IDs viennent de la SESSION
$stationId = $_SESSION['user_id'];
$succursaleId = $_SESSION['user_id'];
$pompisteId = $_SESSION['user_id'];
```

### ❌ Ce qui est DANGEREUX (et évité)
```php
// NE JAMAIS FAIRE ÇA:
$stationId = $_POST['station_id'];  // ❌ Manipulable
$succursaleId = $_POST['succursale_id'];  // ❌ Manipulable
```

---

## 📋 CHECKLIST DE VÉRIFICATION

Pour chaque formulaire, vérifier:
- [ ] Les IDs viennent de `$_SESSION`, pas de `$_POST`
- [ ] Les mots de passe sont hashés avec `password_hash()`
- [ ] Les champs uniques sont vérifiés avant insertion
- [ ] Les clés étrangères sont valides
- [ ] Le token CSRF est vérifié
- [ ] Les permissions sont vérifiées avec `hasAccessTo()`

---

## ✅ RÉSUMÉ

**Toutes les données de formulaires vont dans les tables appropriées avec:**
- ✅ IDs sécurisés depuis `$_SESSION`
- ✅ Validation des données
- ✅ Hash des mots de passe
- ✅ Vérification des doublons
- ✅ Relations de clés étrangères
- ✅ Filtrage par rôle

**Le système garantit que chaque utilisateur ne peut créer/modifier que ses propres données!** 🔒✅
