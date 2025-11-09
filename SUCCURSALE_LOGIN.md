# 🏢 Connexion Succursale - Documentation

## ✅ Fonctionnalité Ajoutée

### Authentification Succursale
- ✅ Connexion via table `succursales`
- ✅ Vérification username/password
- ✅ Rôle automatique: `succursale`
- ✅ Redirection vers dashboard dédié

---

## 🔐 Authentification Multi-Tables (Mise à Jour)

### Ordre de Vérification
1. **`users`** → Rôle défini dans la table
2. **`corporates`** → Rôle = `corporate`
3. **`stations`** → Rôle = `station`
4. **`succursales`** → Rôle = `succursale` ⭐ NOUVEAU

### Redirection par Rôle
- `admin/superadmin` → `/admin/dashboard`
- `corporate` → `/admin/corporates`
- `station` → `/admin/station-dashboard`
- **`succursale`** → `/admin/succursale-dashboard` ⭐ NOUVEAU
- `pompiste` → `/admin/station-status`

---

## 📋 Menu Succursale (6 items)

```
Succursale Menu
├── 🏠 Dashboard
├── ⛽ Mes Pompes
├── 👥 Mes Pompistes
├── 💼 Mes Clients
├── 🛒 Ventes
└── 📊 Rapports
```

### Différence avec Station
**Station a 8 menus:**
- Dashboard
- Mes Succursales ❌ (retiré pour succursale)
- Carte ❌ (retiré pour succursale)
- Mes Pompes ✅
- Mes Pompistes ✅
- Mes Clients ✅
- Ventes ✅
- Rapports ✅

**Succursale a 6 menus:**
- Dashboard ✅
- Mes Pompes ✅
- Mes Pompistes ✅
- Mes Clients ✅
- Ventes ✅
- Rapports ✅

---

## 📄 Pages Créées

### 1. **Dashboard** (`succursale-dashboard.php`) ⭐ NOUVEAU
**Route:** `/admin/succursale-dashboard`

**Fonctionnalités:**
- Vue d'ensemble avec onglets
- Statistiques: Pompes, Pompistes, Clients, Ventes
- 4 onglets: Pompes, Pompistes, Clients, Ventes

### 2-6. **Pages Réutilisées**
Les autres pages utilisent les mêmes vues que les stations:
- `succursale-pompes` → `station-pompes.php`
- `succursale-pompistes` → `station-pompistes.php`
- `succursale-clients` → `station-clients.php`
- `succursale-ventes` → `station-ventes.php`
- `succursale-rapports` → `station-rapports.php`

---

## 🔧 Modifications Apportées

### 1. **Model/Auth.php**
Ajout de la méthode `checkSuccursalesTable()`:

```php
private function checkSuccursalesTable($identifier, $password) {
    $sql = "SELECT * FROM succursales 
            WHERE (email = :identifier1 OR username = :identifier2)
            AND status = 'active' 
            LIMIT 1";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        'identifier1' => $identifier,
        'identifier2' => $identifier
    ]);
    $succursale = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($succursale && password_verify($password, $succursale['password'])) {
        $user = [
            'id' => $succursale['id'],
            'username' => $succursale['username'],
            'email' => $succursale['email'],
            'name' => $succursale['nom_succursale'],
            'role' => 'succursale',
            'status' => $succursale['status'],
            'source_table' => 'succursales',
            'station_id' => $succursale['station_id']
        ];
        
        $this->createSession($user);
        $this->updateLastLogin($succursale['id'], 'succursales');
        
        return [
            'success' => true,
            'message' => 'Connexion réussie',
            'user' => $user
        ];
    }
    
    return null;
}
```

### 2. **Controller/AuthController.php**
Ajout de la redirection:

```php
case 'succursale':
    redirect('/admin/succursale-dashboard');
    break;
```

### 3. **Views/includes/sidebar.php**
Ajout du menu succursale avec 6 items (sans Succursales et Carte)

### 4. **index.php**
Ajout des routes:
- `/admin/succursale-dashboard`
- `/admin/succursale-pompes`
- `/admin/succursale-pompistes`
- `/admin/succursale-clients`
- `/admin/succursale-ventes`
- `/admin/succursale-rapports`

---

## 🗄️ Structure Base de Données

### Table `succursales`
**Champs requis pour l'authentification:**
- `username` (unique)
- `password` (hash bcrypt)
- `email`
- `nom_succursale`
- `status` ('active', 'inactive', 'suspended')
- `station_id` (FK → stations.id)

**Exemple:**
```sql
INSERT INTO succursales (
    station_id,
    nom_succursale,
    adresse,
    ville,
    username,
    password,
    email,
    status
) VALUES (
    1,
    'Succursale Gombe',
    'Av. du Port',
    'Kinshasa',
    'succ_gombe',
    '$2y$10$...', -- Hash de 'password123'
    'gombe@station.cd',
    'active'
);
```

---

## 🧪 Tests

### 1. Créer un Compte Succursale

**Via l'interface Station:**
1. Se connecter en tant que station
2. Aller à "Mes Succursales"
3. Créer une succursale avec username/password

**Via SQL:**
```sql
UPDATE succursales 
SET 
    username = 'succ_test',
    password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE id = 1;
-- Mot de passe: password
```

### 2. Se Connecter

**URL:** `http://127.0.0.1/ecofueltrack/login`

**Identifiants:**
- Username: `succ_test`
- Password: `password123`

**Résultat attendu:**
- ✅ Connexion réussie
- ✅ Redirection vers `/admin/succursale-dashboard`
- ✅ Sidebar avec 6 menus
- ✅ Nom de la succursale affiché

### 3. Vérifier les Menus

**Sidebar doit afficher:**
- ✅ Dashboard
- ✅ Mes Pompes
- ✅ Mes Pompistes
- ✅ Mes Clients
- ✅ Ventes
- ✅ Rapports

**Sidebar NE doit PAS afficher:**
- ❌ Mes Succursales
- ❌ Carte

---

## 📊 Session Succursale

### Variables de Session
```php
$_SESSION['user_id']          // ID de la succursale
$_SESSION['user_role']        // 'succursale'
$_SESSION['user_name']        // Nom de la succursale
$_SESSION['user_email']       // Email
$_SESSION['user_username']    // Username
$_SESSION['station_id']       // ID de la station parente
$_SESSION['source_table']     // 'succursales'
```

### Utilisation dans les Pages
```php
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $userRole = $_SESSION['user_role'];
    $stationId = $_SESSION['station_id'];
    
    if ($userRole !== 'succursale') {
        redirect('/admin/dashboard');
    }
}
```

---

## 🔒 Sécurité

### Vérifications
- ✅ Hash bcrypt pour les mots de passe
- ✅ Vérification du statut (`status = 'active'`)
- ✅ Protection CSRF
- ✅ Validation des données
- ✅ Vérification du rôle sur chaque page

### Permissions
Une succursale peut:
- ✅ Voir ses propres pompes
- ✅ Gérer ses pompistes
- ✅ Voir ses clients
- ✅ Enregistrer des ventes
- ✅ Consulter ses rapports

Une succursale NE peut PAS:
- ❌ Créer d'autres succursales
- ❌ Voir la carte des succursales
- ❌ Accéder aux données d'autres succursales

---

## 🎯 Cas d'Usage

### Scénario 1: Chaîne de Stations
**Station Principale:**
- Gère plusieurs succursales
- Crée des comptes pour chaque succursale
- Voit toutes les données consolidées

**Succursales:**
- Se connectent individuellement
- Gèrent leurs propres opérations
- Remontent les données à la station

### Scénario 2: Franchise
**Station (Franchiseur):**
- Supervise le réseau
- Accès global

**Succursales (Franchisés):**
- Autonomie opérationnelle
- Accès limité à leurs données

---

## 📝 Notes Importantes

1. **Relation Station-Succursale:**
   - Une succursale appartient à UNE station
   - `station_id` stocké dans la session
   - Permet de filtrer les données

2. **Réutilisation des Pages:**
   - Les pages station sont réutilisées
   - Même logique, mêmes APIs
   - Filtrage par `station_id` ou `succursale_id`

3. **Évolutivité:**
   - Facile d'ajouter des permissions spécifiques
   - Possibilité de créer des pages dédiées
   - Architecture modulaire

---

## ✨ Résumé

Le système supporte maintenant:
- ✅ **5 types d'utilisateurs:**
  - Admin/Superadmin
  - Corporate
  - Station
  - **Succursale** ⭐ NOUVEAU
  - Pompiste

- ✅ **Authentification multi-tables:**
  - users
  - corporates
  - stations
  - **succursales** ⭐ NOUVEAU

- ✅ **Menu personnalisé succursale:**
  - 6 menus (sans Succursales et Carte)
  - Réutilisation des pages station
  - Design cohérent

**Le système de connexion succursale est opérationnel!** 🎉
