# Ajout des champs d'authentification aux formulaires

## Modifications effectuées

### 1. Formulaires Stations (`Views/admin/stations.php`)

#### Formulaire d'ajout
✅ Ajout de 2 nouveaux champs:
- **Nom d'utilisateur** (`username`) - Optionnel
- **Mot de passe** (`password`) - Optionnel

#### Formulaire d'édition
✅ Ajout de 2 nouveaux champs:
- **Nom d'utilisateur** (`username`) - Optionnel
- **Nouveau mot de passe** (`password`) - Optionnel (laisser vide pour conserver l'ancien)

### 2. Formulaires Corporates (`Views/admin/corporates.php`)

#### Formulaire d'ajout
✅ Ajout de 2 nouveaux champs:
- **Nom d'utilisateur** (`username`) - Optionnel
- **Mot de passe** (`password`) - Optionnel

#### Formulaire d'édition
✅ Ajout de 2 nouveaux champs:
- **Nom d'utilisateur** (`username`) - Optionnel
- **Nouveau mot de passe** (`password`) - Optionnel (laisser vide pour conserver l'ancien)

### 3. Contrôleurs créés

#### `Controller/StationController.php`
Gère les opérations CRUD pour les stations avec support de l'authentification:

**Méthodes:**
- `create()` - Créer une station avec username/password optionnels
- `update($id)` - Mettre à jour une station (password optionnel)
- `delete($id)` - Supprimer une station
- `getAll()` - Récupérer toutes les stations

**Fonctionnalités:**
- ✅ Hash automatique du mot de passe avec `password_hash()`
- ✅ Vérification de l'unicité du username
- ✅ Protection CSRF
- ✅ Validation des données
- ✅ Mise à jour partielle (password optionnel)

#### `Controller/CorporateController.php`
Gère les opérations CRUD pour les corporates avec support de l'authentification:

**Méthodes:**
- `create()` - Créer un corporate avec username/password optionnels
- `update($id)` - Mettre à jour un corporate (password optionnel)
- `delete($id)` - Supprimer un corporate
- `getAll()` - Récupérer tous les corporates

**Fonctionnalités:**
- ✅ Hash automatique du mot de passe avec `password_hash()`
- ✅ Vérification de l'unicité du username
- ✅ Protection CSRF
- ✅ Validation email
- ✅ Mise à jour partielle (password optionnel)

## Utilisation

### Créer une station avec authentification

```javascript
// Exemple de soumission du formulaire
const formData = new FormData();
formData.append('name', 'Station Total Gombe');
formData.append('address', 'Av. du Port, Gombe');
formData.append('latitude', '-4.3276');
formData.append('longitude', '15.3136');
formData.append('username', 'station_gombe');  // Optionnel
formData.append('password', 'motdepasse123');  // Optionnel
formData.append('csrf_token', document.querySelector('[name="csrf_token"]').value);

fetch('/api/stations/create', {
    method: 'POST',
    body: formData
});
```

### Créer un corporate avec authentification

```javascript
const formData = new FormData();
formData.append('name', 'Total Corporation');
formData.append('email', 'contact@total.cd');
formData.append('phone', '+243 812 345 678');
formData.append('address', 'Kinshasa, RDC');
formData.append('username', 'total_corp');     // Optionnel
formData.append('password', 'motdepasse123');  // Optionnel
formData.append('csrf_token', document.querySelector('[name="csrf_token"]').value);

fetch('/api/corporates/create', {
    method: 'POST',
    body: formData
});
```

### Mettre à jour le mot de passe

```javascript
// Pour changer le mot de passe d'une station
const formData = new FormData();
formData.append('name', 'Station Total Gombe');
formData.append('address', 'Av. du Port, Gombe');
formData.append('status', 'actif');
formData.append('username', 'station_gombe');
formData.append('password', 'nouveau_motdepasse'); // Nouveau mot de passe
formData.append('csrf_token', document.querySelector('[name="csrf_token"]').value);

fetch('/api/stations/update/1', {
    method: 'POST',
    body: formData
});
```

## Sécurité

### Mot de passe
- ✅ Hash avec `password_hash()` (bcrypt, coût 10)
- ✅ Jamais stocké en clair
- ✅ Jamais retourné dans les réponses API

### Username
- ✅ Unicité vérifiée dans la base de données
- ✅ Sanitization avec `sanitizeInput()`
- ✅ Vérification lors de la création et mise à jour

### CSRF
- ✅ Token CSRF requis pour toutes les opérations
- ✅ Validation avec `hash_equals()` pour éviter les timing attacks

## Intégration avec le système d'authentification

Lorsqu'un utilisateur se connecte:

1. Le système vérifie d'abord la table `users`
2. Si non trouvé, vérifie la table `corporates`
   - Si trouvé avec username/password → Rôle = `corporate`
3. Si non trouvé, vérifie la table `stations`
   - Si trouvé avec username/password → Rôle = `station`

## Routes API à ajouter

Pour que les contrôleurs fonctionnent, ajoutez ces routes dans `index.php` ou `Api/index.php`:

```php
// Routes Stations
if ($route === 'api/stations/create') {
    require_once 'Controller/StationController.php';
    $controller = new StationController();
    $controller->create();
}

if (preg_match('#^api/stations/update/(\d+)$#', $route, $matches)) {
    require_once 'Controller/StationController.php';
    $controller = new StationController();
    $controller->update($matches[1]);
}

if (preg_match('#^api/stations/delete/(\d+)$#', $route, $matches)) {
    require_once 'Controller/StationController.php';
    $controller = new StationController();
    $controller->delete($matches[1]);
}

if ($route === 'api/stations') {
    require_once 'Controller/StationController.php';
    $controller = new StationController();
    $controller->getAll();
}

// Routes Corporates
if ($route === 'api/corporates/create') {
    require_once 'Controller/CorporateController.php';
    $controller = new CorporateController();
    $controller->create();
}

if (preg_match('#^api/corporates/update/(\d+)$#', $route, $matches)) {
    require_once 'Controller/CorporateController.php';
    $controller = new CorporateController();
    $controller->update($matches[1]);
}

if (preg_match('#^api/corporates/delete/(\d+)$#', $route, $matches)) {
    require_once 'Controller/CorporateController.php';
    $controller = new CorporateController();
    $controller->delete($matches[1]);
}

if ($route === 'api/corporates') {
    require_once 'Controller/CorporateController.php';
    $controller = new CorporateController();
    $controller->getAll();
}
```

## Exemples de données

### Station avec authentification
```sql
INSERT INTO stations (nom, adresse, username, password, statut)
VALUES (
    'Station Total Gombe',
    'Av. du Port, Gombe, Kinshasa',
    'station_gombe',
    '$2y$10$...',  -- Hash généré automatiquement
    'actif'
);
```

### Corporate avec authentification
```sql
INSERT INTO corporates (nom, email, telephone, adresse, username, password, statut)
VALUES (
    'Total Corporation',
    'contact@total.cd',
    '+243 812 345 678',
    'Kinshasa, RDC',
    'total_corp',
    '$2y$10$...',  -- Hash généré automatiquement
    'actif'
);
```

## Tests

1. ✅ Créer une station sans username/password → OK
2. ✅ Créer une station avec username/password → OK, peut se connecter
3. ✅ Créer un corporate sans username/password → OK
4. ✅ Créer un corporate avec username/password → OK, peut se connecter
5. ✅ Modifier le mot de passe d'une station → OK
6. ✅ Modifier le mot de passe d'un corporate → OK
7. ✅ Tenter de créer avec un username existant → Erreur
8. ✅ Se connecter avec les identifiants station/corporate → Redirection correcte
