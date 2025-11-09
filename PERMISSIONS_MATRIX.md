# 🔐 Matrice des Permissions - Qui Peut Créer Quoi ?

## 📊 Vue d'Ensemble

Ce document clarifie **qui peut créer quoi** dans le système EcofuelTrack.

---

## 👤 ADMIN / SUPERADMIN

### ✅ Peut Créer:
1. **Utilisateurs Admin** (`users`)
   - Autres admins
   - Superadmins

2. **Corporates** (`corporates`) ⭐
   - Créer des comptes corporate
   - Gérer les corporates

3. **Stations** (`stations`)
   - Créer des stations
   - Gérer les stations

4. **Tout le reste**
   - Accès complet au système
   - Peut tout voir et tout modifier

### ❌ Ne Peut PAS Créer:
- Rien - Accès total

---

## 🏢 CORPORATE

### ✅ Peut Créer:
1. **Chauffeurs** (`chauffeurs`)
   - Ses propres chauffeurs
   - `corporate_id` = son ID

2. **Véhicules** (`vehicules`)
   - Ses propres véhicules
   - `corporate_id` = son ID

3. **Approvisionnements** (`approvisionnements`)
   - Commandes de carburant
   - Pour ses véhicules uniquement

### ❌ Ne Peut PAS Créer:
- ❌ **Corporates** - Seul l'admin peut créer des corporates
- ❌ Stations
- ❌ Succursales
- ❌ Pompes
- ❌ Pompistes
- ❌ Utilisateurs admin

### 📋 Résumé Corporate:
> Un corporate gère sa propre flotte (chauffeurs + véhicules) et commande du carburant. Il ne peut PAS créer d'autres corporates.

---

## ⛽ STATION

### ✅ Peut Créer:
1. **Succursales** (`succursales`)
   - Ses propres succursales
   - `station_id` = son ID

2. **Pompes** (`pompes`)
   - Ses propres pompes
   - `station_id` = son ID
   - `succursale_id` = NULL

3. **Pompistes** (`pompistes`)
   - Ses propres pompistes
   - `station_id` = son ID
   - `succursale_id` = NULL

4. **Clients** (`clients`)
   - Ses propres clients
   - `station_id` = son ID

5. **Ventes** (`ventes`)
   - Enregistrer des ventes
   - `station_id` = son ID

6. **Affectations** (`affectations`)
   - Affecter pompistes aux pompes
   - Pour ses pompistes et pompes uniquement

### ❌ Ne Peut PAS Créer:
- ❌ Corporates
- ❌ Autres stations
- ❌ Utilisateurs admin
- ❌ Chauffeurs (réservé aux corporates)
- ❌ Véhicules (réservé aux corporates)

### 📋 Résumé Station:
> Une station gère ses succursales, pompes, pompistes et ventes. Elle ne peut PAS créer de corporates ou d'autres stations.

---

## 🏪 SUCCURSALE

### ✅ Peut Créer:
1. **Pompes** (`pompes`)
   - Ses propres pompes
   - `station_id` = ID de la station parente
   - `succursale_id` = son ID

2. **Pompistes** (`pompistes`)
   - Ses propres pompistes
   - `station_id` = ID de la station parente
   - `succursale_id` = son ID

3. **Clients** (`clients`)
   - Ses propres clients
   - `succursale_id` = son ID

4. **Ventes** (`ventes`)
   - Enregistrer des ventes
   - `succursale_id` = son ID

5. **Affectations** (`affectations`)
   - Affecter pompistes aux pompes
   - Pour ses pompistes et pompes uniquement

### ❌ Ne Peut PAS Créer:
- ❌ Corporates
- ❌ Stations
- ❌ Autres succursales
- ❌ Utilisateurs admin
- ❌ Chauffeurs
- ❌ Véhicules

### 📋 Résumé Succursale:
> Une succursale gère ses pompes, pompistes et ventes. Elle ne peut PAS créer de succursales, corporates ou stations.

---

## 👷 POMPISTE

### ✅ Peut Créer:
1. **Ventes** (`ventes`)
   - Enregistrer ses propres ventes
   - `pompiste_id` = son ID
   - `station_id` = ID de sa station
   - `succursale_id` = ID de sa succursale (si applicable)

### ❌ Ne Peut PAS Créer:
- ❌ Corporates
- ❌ Stations
- ❌ Succursales
- ❌ Pompes
- ❌ Autres pompistes
- ❌ Clients
- ❌ Chauffeurs
- ❌ Véhicules
- ❌ Affectations
- ❌ Utilisateurs admin

### 📋 Résumé Pompiste:
> Un pompiste peut uniquement enregistrer des ventes. Il ne peut rien créer d'autre.

---

## 📊 Tableau Récapitulatif

| Entité | Admin | Corporate | Station | Succursale | Pompiste |
|--------|-------|-----------|---------|------------|----------|
| **Users (Admin)** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Corporates** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Stations** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Succursales** | ✅ | ❌ | ✅ | ❌ | ❌ |
| **Pompes** | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Pompistes** | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Chauffeurs** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Véhicules** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Clients** | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Ventes** | ✅ | ❌ | ✅ | ✅ | ✅ |
| **Affectations** | ✅ | ❌ | ✅ | ✅ | ❌ |
| **Approvisionnements** | ✅ | ✅ | ❌ | ❌ | ❌ |

---

## 🚫 Règles Importantes

### 1. **Corporates**
- ✅ Créés UNIQUEMENT par l'admin
- ❌ Un corporate ne peut PAS créer d'autres corporates
- ✅ Un corporate gère sa flotte (chauffeurs + véhicules)

### 2. **Stations**
- ✅ Créées UNIQUEMENT par l'admin
- ❌ Une station ne peut PAS créer d'autres stations
- ✅ Une station peut créer des succursales

### 3. **Succursales**
- ✅ Créées par la station parente
- ❌ Une succursale ne peut PAS créer d'autres succursales
- ✅ Une succursale peut créer des pompes et pompistes

### 4. **Hiérarchie**
```
Admin
  ├─ Corporate (créé par admin)
  │   ├─ Chauffeurs (créés par corporate)
  │   └─ Véhicules (créés par corporate)
  │
  └─ Station (créée par admin)
      ├─ Succursales (créées par station)
      │   ├─ Pompes (créées par succursale)
      │   └─ Pompistes (créés par succursale)
      │
      ├─ Pompes (créées par station)
      └─ Pompistes (créés par station)
```

---

## 🔒 Implémentation de la Sécurité

### Vérification dans les Controllers

**Exemple: CorporateController**
```php
public function create() {
    // Vérifier que c'est un admin
    $userRole = $_SESSION['user_role'] ?? '';
    
    if (!in_array($userRole, ['admin', 'superadmin'])) {
        http_response_code(403);
        return $this->jsonResponse(false, 'Seul un administrateur peut créer des corporates');
    }
    
    // Continuer la création...
}
```

**Exemple: VehiculeController**
```php
public function create() {
    // Vérifier que c'est un corporate
    $userRole = $_SESSION['user_role'] ?? '';
    
    if ($userRole !== 'corporate') {
        http_response_code(403);
        return $this->jsonResponse(false, 'Seul un corporate peut créer des véhicules');
    }
    
    // Utiliser l'ID du corporate connecté
    $corporateId = $_SESSION['user_id'];
    
    // Continuer la création...
}
```

---

## 🎯 Cas d'Usage

### Scénario 1: Admin Crée un Corporate
```
1. Admin se connecte
2. Va à "Gestion Corporates"
3. Clic "Nouveau Corporate"
4. Remplit le formulaire
5. ✅ Corporate créé avec succès
```

### Scénario 2: Corporate Essaie de Créer un Corporate
```
1. Corporate se connecte
2. N'a PAS accès à "Gestion Corporates"
3. Menu "Corporates" n'existe pas pour lui
4. ❌ Impossible de créer un corporate
```

### Scénario 3: Corporate Crée un Véhicule
```
1. Corporate se connecte
2. Va à "Mes Véhicules"
3. Clic "Nouveau Véhicule"
4. Remplit le formulaire
5. ✅ Véhicule créé avec corporate_id = son ID
```

### Scénario 4: Station Crée une Succursale
```
1. Station se connecte
2. Va à "Mes Succursales"
3. Clic "Nouvelle Succursale"
4. Remplit le formulaire
5. ✅ Succursale créée avec station_id = son ID
```

### Scénario 5: Succursale Essaie de Créer une Succursale
```
1. Succursale se connecte
2. N'a PAS accès à "Mes Succursales"
3. Menu "Succursales" n'existe pas pour elle
4. ❌ Impossible de créer une succursale
```

---

## ✅ Résumé

### Qui Crée les Entités Principales ?

**Corporates:**
- ✅ Créés par: **ADMIN uniquement**
- ❌ Ne peuvent PAS être créés par: Corporate, Station, Succursale, Pompiste

**Stations:**
- ✅ Créées par: **ADMIN uniquement**
- ❌ Ne peuvent PAS être créées par: Corporate, Station, Succursale, Pompiste

**Succursales:**
- ✅ Créées par: **ADMIN ou STATION parente**
- ❌ Ne peuvent PAS être créées par: Corporate, Succursale, Pompiste

**Véhicules:**
- ✅ Créés par: **ADMIN ou CORPORATE propriétaire**
- ❌ Ne peuvent PAS être créés par: Station, Succursale, Pompiste

**Pompistes:**
- ✅ Créés par: **ADMIN, STATION ou SUCCURSALE**
- ❌ Ne peuvent PAS être créés par: Corporate, Pompiste

---

## 🔐 Sécurité Garantie

**Le système garantit que:**
- ✅ Seul l'admin peut créer des corporates et des stations
- ✅ Un corporate ne peut gérer que sa propre flotte
- ✅ Une station ne peut gérer que ses succursales/pompes/pompistes
- ✅ Une succursale ne peut gérer que ses pompes/pompistes
- ✅ Un pompiste ne peut qu'enregistrer des ventes

**Aucun utilisateur ne peut créer d'entités au-dessus de son niveau hiérarchique!** 🔒✅
