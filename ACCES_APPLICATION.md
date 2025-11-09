# 🔐 Accès à l'Application EcofuelTrack

## 🎯 URLs d'Accès

### Page de Connexion
```
http://fuelcash.hakika.events/login
```
**OU**
```
http://fuelcash.hakika.events
```
→ Redirige automatiquement vers `/login` si non connecté

---

## 👤 Comptes par Défaut

### 1. **Admin / Superadmin**
```
URL: http://fuelcash.hakika.events/login
Username: admin
Password: (à créer)
```

### 2. **Corporate**
```
URL: http://fuelcash.hakika.events/login
Username: corporate_test
Password: (à créer)
```

### 3. **Station**
```
URL: http://fuelcash.hakika.events/login
Username: station_test
Password: (à créer)
```

### 4. **Succursale**
```
URL: http://fuelcash.hakika.events/login
Username: succursale_test
Password: (à créer)
```

### 5. **Pompiste**
```
URL: http://fuelcash.hakika.events/login
Username: pompiste_test
Password: (à créer)
```

---

## 🗄️ Créer les Comptes de Test

### Via phpMyAdmin

**1. Créer un Admin:**
```sql
INSERT INTO users (username, email, password, nom, role, statut, created_at) 
VALUES (
    'admin',
    'admin@fuelcash.cd',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Administrateur',
    'admin',
    'actif',
    NOW()
);
```
**Mot de passe:** `password`

**2. Créer un Corporate:**
```sql
INSERT INTO corporates (nom, email, username, password, telephone, adresse, ville, statut, created_at) 
VALUES (
    'Test Corporate',
    'corporate@test.cd',
    'corporate_test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '+243 800 000 001',
    'Avenue Test',
    'Kinshasa',
    'actif',
    NOW()
);
```
**Mot de passe:** `password`

**3. Créer une Station:**
```sql
INSERT INTO stations (nom, email, username, password, telephone, adresse, ville, statut, created_at) 
VALUES (
    'Station Test',
    'station@test.cd',
    'station_test',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '+243 800 000 002',
    'Avenue Station',
    'Kinshasa',
    'actif',
    NOW()
);
```
**Mot de passe:** `password`

---

## 🔄 Flux de Connexion

### Étape 1: Accès Initial
```
http://fuelcash.hakika.events
    ↓
Vérification: Utilisateur connecté?
    ↓ NON
http://fuelcash.hakika.events/login
```

### Étape 2: Connexion
```
Page Login
    ↓
Saisir: Username + Password
    ↓
Validation
    ↓ Succès
Redirection selon rôle:
- Admin → /admin/dashboard
- Corporate → /admin/corporates
- Station → /admin/stations
- Succursale → /admin/succursales
- Pompiste → /admin/pompiste-dashboard
```

### Étape 3: Accès Dashboard
```
http://fuelcash.hakika.events/admin/dashboard
    ↓
Vérification: Utilisateur connecté?
    ↓ OUI
Affichage Dashboard
    ↓ NON
Redirection → /login
```

---

## 🔧 Dépannage

### Problème 1: "Une erreur est survenue"

**Cause:** Problème de connexion BDD

**Solution:**
1. Accéder à: `http://fuelcash.hakika.events/test-connection.php`
2. Vérifier les erreurs affichées
3. Corriger la configuration

### Problème 2: Page blanche

**Cause:** Erreur PHP non affichée

**Solution:**
1. Accéder à: `http://fuelcash.hakika.events/debug.php`
2. Voir les erreurs détaillées
3. Corriger le problème

### Problème 3: Redirection infinie

**Cause:** Session non démarrée ou cookies bloqués

**Solution:**
1. Vider le cache navigateur
2. Autoriser les cookies
3. Vérifier que `session_start()` fonctionne

### Problème 4: "Access denied"

**Cause:** Mauvais credentials BDD

**Solution:**
1. Vérifier `Config/env.php`
2. Vérifier que la BDD existe
3. Vérifier les privilèges utilisateur

---

## 📋 Checklist Première Connexion

### Avant de se connecter
- [ ] Base de données créée (`ngla4195_fuelcash`)
- [ ] Tables importées (users, corporates, stations, etc.)
- [ ] Au moins 1 compte créé (admin recommandé)
- [ ] Fichiers uploadés sur le serveur
- [ ] `Config/env.php` présent

### Test de connexion
- [ ] Accéder à `http://fuelcash.hakika.events`
- [ ] Redirection vers `/login` fonctionne
- [ ] Page login s'affiche
- [ ] Formulaire visible
- [ ] Pas d'erreur PHP

### Connexion
- [ ] Saisir username + password
- [ ] Cliquer "Se connecter"
- [ ] Pas d'erreur "Access denied"
- [ ] Redirection vers dashboard
- [ ] Dashboard s'affiche correctement

---

## 🎯 URLs Principales

### Publiques
- `/` - Accueil (redirige vers login ou dashboard)
- `/login` - Page de connexion
- `/logout` - Déconnexion

### Admin
- `/admin/dashboard` - Dashboard admin
- `/admin/corporates` - Gestion corporates
- `/admin/stations` - Gestion stations

### Corporate
- `/admin/corporates` - Dashboard corporate
- `/admin/corporate-vehicules` - Véhicules
- `/admin/corporate-chauffeurs` - Chauffeurs
- `/admin/corporate-approvisionnements` - Commandes carburant

### Station
- `/admin/stations` - Dashboard station
- `/admin/station-succursales` - Succursales
- `/admin/station-pompes` - Pompes
- `/admin/station-pompistes` - Pompistes
- `/admin/station-affectations` - Affectations
- `/admin/station-produits` - Produits

### Succursale
- `/admin/succursales` - Dashboard succursale
- `/admin/station-pompes` - Pompes
- `/admin/station-pompistes` - Pompistes
- `/admin/station-affectations` - Affectations
- `/admin/station-produits` - Produits

### Pompiste
- `/admin/pompiste-dashboard` - Dashboard pompiste
- `/admin/pompiste-rapports` - Rapports

---

## ✅ Résumé

**Pour accéder à l'application:**

1. **Aller sur:** `http://fuelcash.hakika.events`
2. **Vous serez redirigé vers:** `/login`
3. **Se connecter avec:** Username + Password
4. **Accès au dashboard** selon votre rôle

**Première fois?**
- Créer un compte admin via SQL
- Username: `admin`
- Password: `password` (hash fourni ci-dessus)

**Problème d'accès?**
- Tester: `http://fuelcash.hakika.events/test-connection.php`
- Debug: `http://fuelcash.hakika.events/debug.php`

**Bon succès avec EcofuelTrack!** 🚀🔐
