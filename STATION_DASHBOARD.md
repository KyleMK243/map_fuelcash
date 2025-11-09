# Dashboard Station - Documentation

## Vue d'ensemble

Le dashboard station est une interface complète permettant aux gestionnaires de stations de gérer leurs succursales, pompes et pompistes.

## Fonctionnalités

### 1. 📊 Statistiques en temps réel
- Nombre total de succursales
- Nombre total de pompes
- Nombre total de pompistes
- Nombre d'éléments actifs

### 2. 🏢 Gestion des Succursales

#### Créer une succursale
**Champs:**
- Nom de la succursale * (requis)
- Ville
- Adresse * (requis)
- Téléphone
- Email
- Latitude / Longitude (pour la carte)
- Username (optionnel, pour connexion)
- Mot de passe (optionnel)

#### Liste des succursales
- Affichage en tableau avec:
  - Nom
  - Adresse
  - Ville
  - Téléphone
  - Statut (active/inactive/suspended)
  - Actions (modifier, supprimer)

### 3. 🗺️ Carte des Succursales

- Visualisation géographique de toutes les succursales
- Marqueurs interactifs avec popup d'informations
- Zoom automatique sur les succursales
- Utilise OpenStreetMap (Leaflet.js)

### 4. ⛽ Gestion des Pompes

#### Créer une pompe
**Champs:**
- Code Pompe * (requis, unique par station)
- Type de Produit * (essence/diesel/autre)
- Latitude / Longitude
- Statut (active/inactive/maintenance)

#### Liste des pompes
- Affichage en tableau avec:
  - Code pompe
  - Type de produit
  - Statut
  - Date de création
  - Actions (supprimer)

### 5. 👥 Gestion des Pompistes

#### Créer un pompiste
**Champs:**
- Nom Complet * (requis)
- Email
- Nom d'utilisateur * (requis, unique)
- Mot de passe * (requis, min 6 caractères)
- Statut (active/inactive/suspended)

#### Liste des pompistes
- Affichage en tableau avec:
  - Nom
  - Username
  - Email
  - Statut
  - Date de création
  - Actions (supprimer)

**Note:** Les pompistes peuvent se connecter au système avec leurs identifiants.

## Structure des fichiers

### Vues
```
Views/admin/
├── station-dashboard.php          # Page principale
└── modals/
    ├── succursale-modals.php     # Modals pour succursales
    ├── pompe-modals.php          # Modals pour pompes
    └── pompiste-modals.php       # Modals pour pompistes
```

### Contrôleurs
```
Controller/
├── SuccursaleController.php      # CRUD succursales
├── PompeController.php           # CRUD pompes
└── PompisteController.php        # CRUD pompistes
```

## Routes API

### Succursales
- `GET /api/succursales?station_id={id}` - Liste des succursales
- `POST /api/succursales/create` - Créer une succursale
- `POST /api/succursales/delete/{id}` - Supprimer une succursale

### Pompes
- `GET /api/pompes?station_id={id}` - Liste des pompes
- `POST /api/pompes/create` - Créer une pompe
- `POST /api/pompes/delete/{id}` - Supprimer une pompe

### Pompistes
- `GET /api/pompistes?station_id={id}` - Liste des pompistes
- `POST /api/pompistes/create` - Créer un pompiste
- `POST /api/pompistes/delete/{id}` - Supprimer un pompiste

## Sécurité

### Authentification
- Seuls les utilisateurs avec rôle `station` peuvent accéder
- Vérification de l'authentification via `AuthController->verifierAuth()`
- Redirection automatique si non autorisé

### Protection CSRF
- Token CSRF requis pour toutes les opérations POST
- Validation avec `hash_equals()` pour éviter timing attacks

### Mots de passe
- Hash avec `password_hash()` (bcrypt)
- Validation de la longueur minimale (6 caractères)
- Jamais stockés en clair

### Validation des données
- Sanitization avec `sanitizeInput()`
- Vérification de l'unicité des usernames
- Validation des emails
- Vérification des codes pompes uniques par station

## Accès au dashboard

### Connexion
1. Se connecter avec un compte station:
   - Username: `station_test`
   - Password: `password123`

2. Redirection automatique vers `/admin/station-dashboard`

### Navigation
Le dashboard contient 4 onglets:
1. **Succursales** - Liste et gestion
2. **Carte** - Visualisation géographique
3. **Pompes** - Liste et gestion
4. **Pompistes** - Liste et gestion

## Technologies utilisées

### Frontend
- **Bootstrap 5.3** - Framework CSS
- **Feather Icons** - Icônes
- **Leaflet.js** - Cartographie interactive
- **Vanilla JavaScript** - Logique client

### Backend
- **PHP 7.4+** - Langage serveur
- **PDO** - Accès base de données
- **MySQL** - Base de données

## Base de données

### Tables utilisées

#### `succursales`
```sql
- id (PK)
- station_id (FK → stations.id)
- nom_succursale
- adresse
- ville
- telephone
- email
- latitude, longitude
- username, password (optionnels)
- status (active/inactive/suspended)
- created_at, updated_at
```

#### `pompes`
```sql
- id (PK)
- station_id (FK → stations.id)
- code_pompe (unique par station)
- type_produit (essence/diesel/autre)
- latitude, longitude
- statut (active/inactive/maintenance)
- created_at, updated_at
```

#### `pompistes`
```sql
- id (PK)
- station_id (FK → stations.id)
- username (unique)
- password (hash)
- name
- email
- status (active/inactive/suspended)
- created_at
```

## Exemples d'utilisation

### Créer une succursale avec authentification

```javascript
const formData = new FormData();
formData.append('station_id', '1');
formData.append('nom_succursale', 'Succursale Gombe');
formData.append('adresse', 'Av. du Port, Gombe');
formData.append('ville', 'Kinshasa');
formData.append('telephone', '+243 XXX XXX XXX');
formData.append('email', 'gombe@station.cd');
formData.append('latitude', '-4.3276');
formData.append('longitude', '15.3136');
formData.append('username', 'succ_gombe');
formData.append('password', 'motdepasse123');
formData.append('csrf_token', token);

fetch('/ecofueltrack/api/succursales/create', {
    method: 'POST',
    body: formData
});
```

### Créer un pompiste

```javascript
const formData = new FormData();
formData.append('station_id', '1');
formData.append('name', 'Jean Kabongo');
formData.append('username', 'pompiste_jean');
formData.append('password', 'password123');
formData.append('email', 'jean@station.cd');
formData.append('status', 'active');
formData.append('csrf_token', token);

fetch('/ecofueltrack/api/pompistes/create', {
    method: 'POST',
    body: formData
});
```

## Tests

### Scénarios de test

1. ✅ **Connexion station**
   - Se connecter avec `station_test` / `password123`
   - Vérifier redirection vers `/admin/station-dashboard`

2. ✅ **Créer une succursale**
   - Remplir le formulaire
   - Vérifier l'ajout dans la liste
   - Vérifier l'apparition sur la carte

3. ✅ **Créer une pompe**
   - Remplir le formulaire avec un code unique
   - Vérifier l'ajout dans la liste

4. ✅ **Créer un pompiste**
   - Remplir le formulaire
   - Vérifier l'ajout dans la liste
   - Se déconnecter et se connecter avec les identifiants du pompiste

5. ✅ **Supprimer des éléments**
   - Tester la suppression de succursale, pompe, pompiste
   - Vérifier la mise à jour des statistiques

## Améliorations futures

- [ ] Édition des succursales
- [ ] Édition des pompes
- [ ] Édition des pompistes (changement de mot de passe)
- [ ] Filtres et recherche dans les listes
- [ ] Export des données (CSV, PDF)
- [ ] Statistiques détaillées par succursale
- [ ] Affectation de pompistes à des pompes spécifiques
- [ ] Historique des modifications
- [ ] Notifications en temps réel

## Support

Pour toute question ou problème:
1. Vérifier les logs d'erreur PHP
2. Vérifier la console du navigateur
3. Vérifier que les tables existent dans la base de données
4. Vérifier les permissions de l'utilisateur connecté
