# Système d'Authentification Multi-Tables

## Vue d'ensemble

Le système d'authentification vérifie **3 tables** lors du login et détermine automatiquement le rôle de l'utilisateur en fonction de la table source.

## Tables vérifiées (dans l'ordre)

### 1. Table `users`
- **Champs**: `username`, `password`, `email`, `role`, `status`
- **Rôles possibles**: `pompiste`, `station`, `corporate`, `admin`, `superadmin`
- **Statut**: `active`, `inactive`, `suspended`
- Le rôle est **explicitement défini** dans la table

### 2. Table `corporates`
- **Champs**: `username`, `password`, `email`, `nom`, `statut`
- **Rôle automatique**: `corporate`
- **Statut**: `actif`, `inactif`, `suspendu`
- Utilisé pour les gestionnaires de corporates

### 3. Table `stations`
- **Champs**: `username`, `password`, `email`, `nom`, `statut`
- **Rôle automatique**: `station`
- **Statut**: `actif`, `inactif`, `suspendu`
- Utilisé pour les gestionnaires de stations

## Flux d'authentification

```
Login (username/email + password)
    ↓
1. Vérifier table `users`
    ↓ (si non trouvé)
2. Vérifier table `corporates` → Rôle = 'corporate'
    ↓ (si non trouvé)
3. Vérifier table `stations` → Rôle = 'station'
    ↓ (si non trouvé)
Échec de connexion
```

## Redirection selon le rôle

Après connexion réussie, l'utilisateur est redirigé vers:

| Rôle | Redirection |
|------|-------------|
| `superadmin` | `/admin/dashboard` |
| `admin` | `/admin/dashboard` |
| `corporate` | `/admin/corporates` |
| `station` | `/admin/stations` |
| `pompiste` | `/admin/station-status` |

## Comptes de test

### Table `users`
- **Admin**: `admin` / `admin123`
- **Manager Corporate**: `manager` / `manager123`
- **Manager Station**: `station_mgr` / `station123`
- **Pompiste**: `pompiste` / `pompiste123`

### Table `corporates`
- **Corporate Test**: `corporate_test` / `password123`
  - Rôle automatique: `corporate`

### Table `stations`
- **Station Test**: `station_test` / `password123`
  - Rôle automatique: `station`

## Création de nouveaux utilisateurs

### Pour un utilisateur dans `users`
```sql
INSERT INTO users (username, password, name, email, role, status)
VALUES ('nouveau_user', '$2y$10$...', 'Nom Complet', 'email@example.com', 'pompiste', 'active');
```

### Pour un corporate
```sql
UPDATE corporates 
SET username = 'corporate_nom', 
    password = '$2y$10$...' 
WHERE id = X;
```

### Pour une station
```sql
UPDATE stations 
SET username = 'station_nom', 
    password = '$2y$10$...' 
WHERE id = X;
```

## Génération de mot de passe hashé

```php
<?php
$password = 'mon_mot_de_passe';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
```

## Sécurité

- ✅ Mots de passe hashés avec `password_hash()` (bcrypt)
- ✅ Vérification avec `password_verify()`
- ✅ Protection CSRF sur les formulaires
- ✅ Sessions sécurisées avec régénération d'ID
- ✅ Timeout de session (30 minutes d'inactivité)
- ✅ Validation de l'IP et User-Agent
- ✅ Statut vérifié (`active`/`actif` uniquement)

## Fichiers modifiés

- `Model/Auth.php` - Logique d'authentification multi-tables
- `Controller/AuthController.php` - Gestion des redirections selon rôle
- `Config/init.php` - Middleware `requireAuth()`
- `Config/config.php` - Détection automatique de `BASE_URL`

## Script d'initialisation

Exécutez `create_test_users.php` pour créer les comptes de test dans `corporates` et `stations`.

```
http://127.0.0.1/ecofueltrack/create_test_users.php
```
