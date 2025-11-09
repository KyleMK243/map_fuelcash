# 🔐 Comptes d'Accès - EcofuelTrack

## 🌐 URL de Connexion

```
http://fuelcash.hakika.events/login
```

---

## 👥 Types d'Utilisateurs

### 1. 🔴 ADMIN / SUPERADMIN

**Table:** `users`

**Accès:**
- Gestion complète du système
- Créer corporates, stations
- Voir toutes les données
- Statistiques globales

**Créer un compte Admin:**
```sql
INSERT INTO users (username, email, password, nom, role, statut, created_at) 
VALUES (
    'admin',
    'admin@fuelcash.cd',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Administrateur Système',
    'admin',
    'actif',
    NOW()
);
```

**Connexion:**
- 🔑 Username: `admin`
- 🔑 Password: `password`

**Dashboard:** `/admin/dashboard`

---

### 2. 🟢 CORPORATE

**Table:** `corporates`

**Accès:**
- Gérer ses véhicules
- Gérer ses chauffeurs
- Commander du carburant
- Voir ses rapports

**Créer un compte Corporate:**
```sql
INSERT INTO corporates (nom, email, username, password, telephone, adresse, ville, statut, created_at) 
VALUES (
    'Total Corporation',
    'corporate@total.cd',
    'corporate_total',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '+243 812 345 678',
    'Avenue Lumumba, Gombe',
    'Kinshasa',
    'actif',
    NOW()
);
```

**Connexion:**
- 🔑 Username: `corporate_total`
- 🔑 Password: `password`

**Dashboard:** `/admin/corporates`

**Menus disponibles:**
- Dashboard
- Chauffeurs
- Véhicules
- Approvisionnements
- Fleet Management
- Rapports

---

### 3. 🔵 STATION

**Table:** `stations`

**Accès:**
- Gérer ses succursales
- Gérer ses pompes
- Gérer ses pompistes
- Affecter pompistes aux pompes
- Gérer produits (huiles, accessoires)
- Enregistrer ventes

**Créer un compte Station:**
```sql
INSERT INTO stations (nom, email, username, password, telephone, adresse, ville, latitude, longitude, statut, created_at) 
VALUES (
    'Station Total Gombe',
    'station@total-gombe.cd',
    'station_gombe',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '+243 823 456 789',
    'Boulevard du 30 Juin',
    'Kinshasa',
    '-4.3276',
    '15.3136',
    'actif',
    NOW()
);
```

**Connexion:**
- 🔑 Username: `station_gombe`
- 🔑 Password: `password`

**Dashboard:** `/admin/stations`

**Menus disponibles:**
- Dashboard
- Mes Succursales
- Carte
- Mes Pompes
- Mes Pompistes
- Affectations
- Produits
- Mes Clients
- Ventes
- Rapports

---

### 4. 🟡 SUCCURSALE

**Table:** `succursales`

**Accès:**
- Gérer ses pompes
- Gérer ses pompistes
- Affecter pompistes aux pompes
- Gérer produits
- Enregistrer ventes

**Créer un compte Succursale:**
```sql
-- D'abord, récupérer l'ID de la station parente
-- Exemple: station_id = 1

INSERT INTO succursales (station_id, nom_succursale, adresse, ville, telephone, email, username, password, latitude, longitude, status, created_at) 
VALUES (
    1,  -- ID de la station parente
    'Succursale Limete',
    'Avenue Kasa-Vubu',
    'Kinshasa',
    '+243 834 567 890',
    'succursale@limete.cd',
    'succursale_limete',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '-4.3850',
    '15.3350',
    'active',
    NOW()
);
```

**Connexion:**
- 🔑 Username: `succursale_limete`
- 🔑 Password: `password`

**Dashboard:** `/admin/succursales`

**Menus disponibles:**
- Dashboard
- Mes Pompes
- Mes Pompistes
- Affectations
- Produits
- Mes Clients
- Ventes
- Rapports

---

### 5. 🟠 POMPISTE

**Table:** `pompistes`

**Accès:**
- Enregistrer ventes de carburant
- Voir ses rapports personnels

**Créer un compte Pompiste:**
```sql
-- Option 1: Pompiste de STATION (succursale_id = NULL)
INSERT INTO pompistes (station_id, succursale_id, name, username, password, email, status, created_at) 
VALUES (
    1,    -- ID de la station
    NULL, -- Pas de succursale
    'Jean Kabongo',
    'pompiste_jean',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'jean@station.cd',
    'active',
    NOW()
);

-- Option 2: Pompiste de SUCCURSALE
INSERT INTO pompistes (station_id, succursale_id, name, username, password, email, status, created_at) 
VALUES (
    1,  -- ID de la station parente
    1,  -- ID de la succursale
    'Marie Tshimanga',
    'pompiste_marie',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'marie@succursale.cd',
    'active',
    NOW()
);
```

**Connexion:**
- 🔑 Username: `pompiste_jean` ou `pompiste_marie`
- 🔑 Password: `password`

**Dashboard:** `/admin/pompiste-dashboard`

**Menus disponibles:**
- Dashboard
- Ventes
- Rapports

---

## 📊 Tableau Récapitulatif

| Rôle | Table | Username Exemple | Dashboard | Nombre Menus |
|------|-------|------------------|-----------|--------------|
| **Admin** | users | `admin` | /admin/dashboard | Tous |
| **Corporate** | corporates | `corporate_total` | /admin/corporates | 6 |
| **Station** | stations | `station_gombe` | /admin/stations | 10 |
| **Succursale** | succursales | `succursale_limete` | /admin/succursales | 8 |
| **Pompiste** | pompistes | `pompiste_jean` | /admin/pompiste-dashboard | 3 |

---

## 🔑 Mot de Passe Hash

**Pour tous les comptes ci-dessus:**
```
Password en clair: password
Hash bcrypt: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```

**Pour créer un nouveau hash:**
```php
<?php
echo password_hash('votre_mot_de_passe', PASSWORD_BCRYPT);
?>
```

---

## 🗄️ Script SQL Complet

### Créer Tous les Comptes de Test

```sql
-- 1. ADMIN
INSERT INTO users (username, email, password, nom, role, statut, created_at) 
VALUES ('admin', 'admin@fuelcash.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrateur', 'admin', 'actif', NOW());

-- 2. CORPORATE
INSERT INTO corporates (nom, email, username, password, telephone, adresse, ville, statut, created_at) 
VALUES ('Total Corporation', 'corporate@total.cd', 'corporate_total', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+243 812 345 678', 'Avenue Lumumba', 'Kinshasa', 'actif', NOW());

-- 3. STATION
INSERT INTO stations (nom, email, username, password, telephone, adresse, ville, latitude, longitude, statut, created_at) 
VALUES ('Station Total Gombe', 'station@gombe.cd', 'station_gombe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+243 823 456 789', 'Boulevard du 30 Juin', 'Kinshasa', '-4.3276', '15.3136', 'actif', NOW());

-- 4. SUCCURSALE (nécessite station_id de la station créée ci-dessus)
INSERT INTO succursales (station_id, nom_succursale, adresse, ville, telephone, email, username, password, status, created_at) 
VALUES (1, 'Succursale Limete', 'Avenue Kasa-Vubu', 'Kinshasa', '+243 834 567 890', 'succursale@limete.cd', 'succursale_limete', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', NOW());

-- 5. POMPISTE (nécessite station_id)
INSERT INTO pompistes (station_id, succursale_id, name, username, password, email, status, created_at) 
VALUES (1, NULL, 'Jean Kabongo', 'pompiste_jean', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'jean@station.cd', 'active', NOW());
```

---

## 🧪 Test de Connexion

### Pour Chaque Compte

1. **Aller sur:** `http://fuelcash.hakika.events/login`

2. **Tester Admin:**
   - Username: `admin`
   - Password: `password`
   - ✅ Redirige vers `/admin/dashboard`

3. **Tester Corporate:**
   - Username: `corporate_total`
   - Password: `password`
   - ✅ Redirige vers `/admin/corporates`

4. **Tester Station:**
   - Username: `station_gombe`
   - Password: `password`
   - ✅ Redirige vers `/admin/stations`

5. **Tester Succursale:**
   - Username: `succursale_limete`
   - Password: `password`
   - ✅ Redirige vers `/admin/succursales`

6. **Tester Pompiste:**
   - Username: `pompiste_jean`
   - Password: `password`
   - ✅ Redirige vers `/admin/pompiste-dashboard`

---

## 📋 Checklist Création Comptes

### Avant de créer les comptes
- [ ] Base de données `ngla4195_fuelcash` existe
- [ ] Tables créées (users, corporates, stations, etc.)
- [ ] phpMyAdmin accessible

### Création
- [ ] Copier le script SQL complet ci-dessus
- [ ] Ouvrir phpMyAdmin
- [ ] Sélectionner `ngla4195_fuelcash`
- [ ] Onglet "SQL"
- [ ] Coller le script
- [ ] Exécuter

### Vérification
- [ ] Vérifier dans table `users` → 1 admin
- [ ] Vérifier dans table `corporates` → 1 corporate
- [ ] Vérifier dans table `stations` → 1 station
- [ ] Vérifier dans table `succursales` → 1 succursale
- [ ] Vérifier dans table `pompistes` → 1 pompiste

### Test Connexion
- [ ] Tester connexion admin
- [ ] Tester connexion corporate
- [ ] Tester connexion station
- [ ] Tester connexion succursale
- [ ] Tester connexion pompiste

---

## 🔒 Sécurité

### Mots de Passe

**En production, CHANGER les mots de passe!**

```sql
-- Exemple: Changer le mot de passe admin
UPDATE users 
SET password = '$2y$10$VotreNouveauHash' 
WHERE username = 'admin';
```

**Générer un nouveau hash:**
```php
<?php
// Créer un fichier hash.php temporaire
echo password_hash('nouveau_mot_de_passe', PASSWORD_BCRYPT);
// Accéder via navigateur, copier le hash
// SUPPRIMER le fichier après!
?>
```

---

## ✅ Résumé

**5 Types d'Utilisateurs:**
1. 🔴 **Admin** - Accès total
2. 🟢 **Corporate** - Gestion flotte
3. 🔵 **Station** - Gestion station complète
4. 🟡 **Succursale** - Gestion succursale
5. 🟠 **Pompiste** - Ventes uniquement

**Tous avec le même mot de passe test:** `password`

**URL de connexion:** `http://fuelcash.hakika.events/login`

**Script SQL complet fourni pour créer tous les comptes!** 🔐✅
