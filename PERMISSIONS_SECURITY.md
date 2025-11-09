# 🔒 Système de Permissions et Sécurité

## ✅ Principe de Base

**Chaque utilisateur ne voit que les données qui lui appartiennent, sauf l'admin qui voit tout.**

---

## 📊 Matrice des Permissions

### 1. **Admin/Superadmin**
- ✅ Accès à **TOUTES** les données
- ✅ Aucune restriction
- ✅ Peut gérer tous les utilisateurs

### 2. **Corporate**
**Peut voir uniquement:**
- ✅ Ses propres données
- ✅ Ses véhicules (`corporate_id = user_id`)
- ✅ Ses chauffeurs (`corporate_id = user_id`)
- ✅ Ses rapports de fleet

**Ne peut PAS voir:**
- ❌ Données d'autres corporates
- ❌ Données des stations
- ❌ Données administratives

### 3. **Station**
**Peut voir uniquement:**
- ✅ Ses propres données
- ✅ Ses succursales (`station_id = user_id`)
- ✅ Ses pompes (`station_id = user_id`)
- ✅ Ses pompistes (`station_id = user_id`)
- ✅ Ses clients
- ✅ Ses ventes (`station_id = user_id`)
- ✅ Ses rapports

**Ne peut PAS voir:**
- ❌ Données d'autres stations
- ❌ Données des corporates
- ❌ Données administratives

### 4. **Succursale**
**Peut voir uniquement:**
- ✅ Ses propres données
- ✅ Ses pompes (`succursale_id = user_id`)
- ✅ Ses pompistes (`succursale_id = user_id`)
- ✅ Ses clients
- ✅ Ses ventes (`succursale_id = user_id`)
- ✅ Ses rapports

**Ne peut PAS voir:**
- ❌ Autres succursales de la même station
- ❌ Données de la station parente
- ❌ Données d'autres stations

### 5. **Pompiste**
**Peut voir uniquement:**
- ✅ Ses propres données
- ✅ Ses ventes (`pompiste_id = user_id`)
- ✅ Ses rapports personnels

**Ne peut PAS voir:**
- ❌ Ventes d'autres pompistes
- ❌ Données de la succursale
- ❌ Données de la station
- ❌ Données administratives

---

## 🔧 Fonctions de Sécurité

### 1. `hasAccessTo($resource, $resourceId)`
Vérifie si l'utilisateur a accès à une ressource spécifique.

**Exemple:**
```php
if (hasAccessTo('pompiste', $pompisteId)) {
    // Afficher les données du pompiste
} else {
    // Accès refusé
    redirect('/admin/dashboard');
}
```

### 2. `getDataFilter($table)`
Retourne le filtre SQL approprié selon le rôle.

**Exemple:**
```php
$filter = getDataFilter('pompes');
// Pour station: ['where' => 'station_id = :station_id', 'params' => ['station_id' => 1]]
// Pour succursale: ['where' => 'succursale_id = :succursale_id', 'params' => ['succursale_id' => 5]]
```

### 3. `getCurrentEntity()`
Retourne l'entité courante de l'utilisateur connecté.

**Exemple:**
```php
$entity = getCurrentEntity();
// Pour station: ['type' => 'station', 'id' => 1]
// Pour pompiste: ['type' => 'pompiste', 'id' => 5, 'station_id' => 1]
```

---

## 📋 Filtres par Table

### Succursales
```php
// Station
WHERE station_id = :station_id

// Succursale
WHERE id = :succursale_id

// Admin
WHERE 1=1 (tout)
```

### Pompes
```php
// Station
WHERE station_id = :station_id

// Succursale
WHERE succursale_id = :succursale_id

// Admin
WHERE 1=1
```

### Pompistes
```php
// Station
WHERE station_id = :station_id

// Succursale
WHERE succursale_id = :succursale_id

// Pompiste
WHERE id = :pompiste_id

// Admin
WHERE 1=1
```

### Ventes
```php
// Station
WHERE station_id = :station_id

// Succursale
WHERE succursale_id = :succursale_id

// Pompiste
WHERE pompiste_id = :pompiste_id

// Admin
WHERE 1=1
```

### Véhicules
```php
// Corporate
WHERE corporate_id = :corporate_id

// Admin
WHERE 1=1
```

### Chauffeurs
```php
// Corporate
WHERE corporate_id = :corporate_id

// Admin
WHERE 1=1
```

---

## 🛡️ Implémentation dans les Controllers

### Exemple: SuccursaleController

```php
public function getByStation() {
    // Vérifier les permissions
    $userRole = $_SESSION['user_role'] ?? '';
    $userId = $_SESSION['user_id'] ?? 0;
    
    // Obtenir le filtre approprié
    $filter = getDataFilter('succursales');
    
    // Construire la requête
    $sql = "SELECT * FROM succursales WHERE " . $filter['where'];
    $stmt = $this->db->prepare($sql);
    $stmt->execute($filter['params']);
    
    $succursales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'succursales' => $succursales
    ]);
}
```

### Exemple: VenteController

```php
public function getVentes() {
    $filter = getDataFilter('ventes');
    
    $sql = "SELECT v.*, p.name as pompiste_name 
            FROM ventes v
            LEFT JOIN pompistes p ON v.pompiste_id = p.id
            WHERE " . $filter['where'] . "
            ORDER BY v.created_at DESC";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute($filter['params']);
    
    $ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'ventes' => $ventes
    ]);
}
```

---

## 🔐 Vérifications de Sécurité

### 1. **Avant d'afficher des données**
```php
// Vérifier que l'utilisateur a accès
if (!hasAccessTo('pompiste', $pompisteId)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}
```

### 2. **Avant de modifier des données**
```php
// Vérifier la propriété
if (!hasAccessTo('vente', $venteId)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Vous ne pouvez pas modifier cette vente']);
    exit;
}
```

### 3. **Avant de supprimer des données**
```php
// Vérifier la propriété
if (!hasAccessTo('pompe', $pompeId)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Vous ne pouvez pas supprimer cette pompe']);
    exit;
}
```

---

## 📊 Exemples Concrets

### Scénario 1: Station avec 3 Succursales

**Station ID: 1**
- Succursale A (ID: 1)
- Succursale B (ID: 2)
- Succursale C (ID: 3)

**Connexion Station (ID: 1):**
```sql
SELECT * FROM succursales WHERE station_id = 1
-- Résultat: Succursales A, B, C
```

**Connexion Succursale A (ID: 1):**
```sql
SELECT * FROM succursales WHERE id = 1
-- Résultat: Succursale A uniquement
```

### Scénario 2: Pompistes

**Station ID: 1**
- Pompiste Jean (ID: 1, station_id: 1)
- Pompiste Marie (ID: 2, station_id: 1)

**Connexion Station (ID: 1):**
```sql
SELECT * FROM pompistes WHERE station_id = 1
-- Résultat: Jean, Marie
```

**Connexion Pompiste Jean (ID: 1):**
```sql
SELECT * FROM pompistes WHERE id = 1
-- Résultat: Jean uniquement
```

### Scénario 3: Ventes

**Pompiste Jean (ID: 1) a fait 5 ventes**
**Pompiste Marie (ID: 2) a fait 3 ventes**

**Connexion Station:**
```sql
SELECT * FROM ventes WHERE station_id = 1
-- Résultat: 8 ventes (toutes)
```

**Connexion Pompiste Jean:**
```sql
SELECT * FROM ventes WHERE pompiste_id = 1
-- Résultat: 5 ventes (uniquement les siennes)
```

---

## 🚨 Cas d'Erreur

### Tentative d'accès non autorisé

**Pompiste essaie de voir les ventes d'un autre:**
```php
// Pompiste ID: 1 essaie d'accéder à vente ID: 50 (appartient au pompiste ID: 2)
if (!hasAccessTo('vente', 50)) {
    // Retourne false
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}
```

**Succursale essaie de voir une autre succursale:**
```php
// Succursale ID: 1 essaie d'accéder à succursale ID: 2
if (!hasAccessTo('succursale', 2)) {
    // Retourne false
    redirect('/admin/dashboard');
}
```

---

## ✅ Checklist de Sécurité

### Pour chaque Controller:
- [ ] Vérifier le rôle de l'utilisateur
- [ ] Appliquer `getDataFilter()` sur les requêtes SELECT
- [ ] Vérifier `hasAccessTo()` avant UPDATE/DELETE
- [ ] Valider les données d'entrée
- [ ] Protéger contre les injections SQL
- [ ] Utiliser des requêtes préparées
- [ ] Logger les tentatives d'accès non autorisé

### Pour chaque Vue:
- [ ] Vérifier le rôle en haut de page
- [ ] Rediriger si rôle non autorisé
- [ ] Afficher uniquement les actions permises
- [ ] Masquer les boutons non autorisés

---

## 📝 Bonnes Pratiques

### 1. **Toujours filtrer les données**
```php
// ❌ MAUVAIS
$sql = "SELECT * FROM ventes";

// ✅ BON
$filter = getDataFilter('ventes');
$sql = "SELECT * FROM ventes WHERE " . $filter['where'];
```

### 2. **Vérifier avant toute action**
```php
// ❌ MAUVAIS
$this->deleteVente($venteId);

// ✅ BON
if (hasAccessTo('vente', $venteId)) {
    $this->deleteVente($venteId);
} else {
    throw new Exception('Accès refusé');
}
```

### 3. **Ne jamais faire confiance au client**
```php
// ❌ MAUVAIS - Utiliser l'ID envoyé par le client
$stationId = $_POST['station_id'];

// ✅ BON - Utiliser l'ID de la session
$stationId = $_SESSION['user_id'];
```

---

## 🎯 Résumé

**Règle d'or:** 
> Chaque utilisateur ne voit que ses propres données, sauf l'admin qui voit tout.

**Hiérarchie:**
```
Admin
  ↓ (voit tout)
Corporate → Véhicules, Chauffeurs
Station → Succursales, Pompes, Pompistes, Ventes
Succursale → Pompes, Pompistes, Ventes
Pompiste → Ses ventes uniquement
```

**Fichiers clés:**
- `Config/permissions.php` - Fonctions de sécurité
- Controllers - Appliquer les filtres
- Views - Vérifier les rôles

**Le système est maintenant sécurisé avec des permissions granulaires!** 🔒✅
