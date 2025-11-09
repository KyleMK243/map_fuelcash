# 🔧 Dépannage - "Une erreur est survenue"

## 🎯 Diagnostic Rapide

### Étape 1: Tester la Connexion BDD

**Accéder à:**
```
http://fuelcash.hakika.events/test-connection.php
```

**Ce test va vérifier:**
- ✅ Détection environnement (Production/Dev)
- ✅ Configuration BDD utilisée
- ✅ Connexion à la base de données
- ✅ Présence des tables
- ✅ Table users accessible

### Étape 2: Mode Debug

**Accéder à:**
```
http://fuelcash.hakika.events/debug.php
```

**Ce test va:**
- ✅ Charger tous les fichiers de config
- ✅ Afficher les erreurs détaillées
- ✅ Tester la connexion Database

---

## 🔍 Problèmes Courants

### Problème 1: Base de Données Introuvable

**Erreur:** `Unknown database 'ngla4195_fuelcash'`

**Solutions:**
1. Vérifier que la BDD existe dans cPanel/phpMyAdmin
2. Créer la BDD si elle n'existe pas:
   ```sql
   CREATE DATABASE ngla4195_fuelcash CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### Problème 2: Accès Refusé

**Erreur:** `Access denied for user 'ngla4195_fuelcash'@'localhost'`

**Solutions:**
1. Vérifier le mot de passe dans `Config/env.php`
2. Vérifier que l'utilisateur existe:
   - cPanel → MySQL Databases
   - Vérifier utilisateur: `ngla4195_fuelcash`
3. Vérifier les privilèges:
   - L'utilisateur doit avoir TOUS les privilèges sur `ngla4195_fuelcash`

### Problème 3: Tables Manquantes

**Erreur:** `Table 'ngla4195_fuelcash.users' doesn't exist`

**Solutions:**
1. Importer les fichiers SQL:
   ```
   phpMyAdmin → ngla4195_fuelcash → Importer
   ```
2. Ordre d'import:
   - Tables principales (users, corporates, stations, etc.)
   - `database/affectations.sql`
   - `database/approvisionnements.sql`
   - `database/produits.sql`

### Problème 4: Permissions Fichiers

**Erreur:** Erreurs de lecture/écriture

**Solutions:**
```bash
# Dossiers: 755
chmod 755 Config/
chmod 755 Controller/
chmod 755 Views/

# Fichiers: 644
chmod 644 Config/*.php
chmod 644 index.php
```

### Problème 5: .htaccess

**Erreur:** 500 Internal Server Error

**Solutions:**
1. Vérifier que mod_rewrite est activé
2. Simplifier `.htaccess`:
   ```apache
   RewriteEngine On
   RewriteBase /
   
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php [QSA,L]
   ```

---

## 📋 Checklist de Vérification

### Base de Données
- [ ] La BDD `ngla4195_fuelcash` existe
- [ ] L'utilisateur `ngla4195_fuelcash` existe
- [ ] Le mot de passe est correct: `B)httbt9JNSo`
- [ ] L'utilisateur a tous les privilèges
- [ ] Les tables sont importées

### Fichiers
- [ ] Tous les fichiers sont uploadés
- [ ] `Config/env.php` est présent
- [ ] `Config/database.php` est présent
- [ ] Permissions correctes (755/644)

### Configuration
- [ ] `Config/env.php` détecte bien la production
- [ ] Les credentials sont corrects
- [ ] Le charset est utf8mb4

---

## 🛠️ Corrections Manuelles

### Si la détection auto ne fonctionne pas

**Modifier `Config/env.php`:**

```php
<?php
// Forcer la production
$isProduction = true; // ← Forcer à true

if ($isProduction) {
    putenv('DB_HOST=localhost');
    putenv('DB_NAME=ngla4195_fuelcash');
    putenv('DB_USER=ngla4195_fuelcash');
    putenv('DB_PASS=B)httbt9JNSo');
    
    define('APP_ENV', 'production');
    define('APP_DEBUG', false);
    
    ini_set('display_errors', 0);
    error_reporting(0);
}
```

### Ou modifier directement `Config/database.php`

**Remplacer le constructeur:**

```php
private function __construct() {
    try {
        // Configuration directe production
        $dsn = "mysql:host=localhost;dbname=ngla4195_fuelcash;charset=utf8mb4";
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $this->connection = new PDO(
            $dsn,
            'ngla4195_fuelcash',
            'B)httbt9JNSo',
            $options
        );
        
    } catch(PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        die('Erreur de connexion à la base de données');
    }
}
```

---

## 📞 Support Rapide

### Commandes SQL Utiles

**Vérifier la BDD:**
```sql
SHOW DATABASES LIKE 'ngla4195_fuelcash';
```

**Vérifier les tables:**
```sql
USE ngla4195_fuelcash;
SHOW TABLES;
```

**Vérifier table users:**
```sql
SELECT COUNT(*) FROM users;
```

**Créer un admin de test:**
```sql
INSERT INTO users (username, email, password, nom, role, statut) 
VALUES ('admin', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Test', 'admin', 'actif');
-- Mot de passe: password
```

---

## ✅ Après Résolution

**Supprimer les fichiers de test:**
```bash
rm test-connection.php
rm debug.php
```

**Désactiver le debug:**
```php
// Dans Config/env.php
define('APP_DEBUG', false);
ini_set('display_errors', 0);
```

---

## 🎯 Résumé Actions

1. **Accéder à:** `http://fuelcash.hakika.events/test-connection.php`
2. **Lire les erreurs** affichées
3. **Appliquer les solutions** correspondantes
4. **Réessayer** l'accès au dashboard
5. **Supprimer** les fichiers de test

**Besoin d'aide? Consultez les erreurs dans test-connection.php!** 🔧
