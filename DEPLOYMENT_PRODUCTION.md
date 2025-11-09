# 🚀 Guide de Déploiement en Production - EcofuelTrack

## ⚠️ IMPORTANT - Sécurité

**Coordonnées Production:**
```
Base de données: ngla4195_fuelcash
Utilisateur: ngla4195_fuelcash
Mot de passe: B)httbt9JNSo
```

---

## 📋 Checklist Avant Déploiement

### 1. **Fichiers de Configuration** ✅

**Créer `.env` en production:**
```bash
# Copier le fichier de production
cp .env.production .env
```

**Contenu `.env`:**
```env
DB_HOST=localhost
DB_NAME=ngla4195_fuelcash
DB_USER=ngla4195_fuelcash
DB_PASS=B)httbt9JNSo
DB_CHARSET=utf8mb4

APP_ENV=production
APP_DEBUG=false
```

### 2. **Modifier `Config/database.php`**

**Option 1: Utiliser .env (Recommandé)**
```php
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'ngla4195_fuelcash';
    private $username = 'ngla4195_fuelcash';
    private $password = 'B)httbt9JNSo';
    private $charset = 'utf8mb4';
    
    // ... reste du code
}
```

**Option 2: Détection automatique environnement**
```php
<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset = 'utf8mb4';
    
    public function __construct() {
        // Détection environnement
        if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
            // Développement
            $this->host = 'localhost';
            $this->db_name = 'ecofueltrack';
            $this->username = 'root';
            $this->password = '';
        } else {
            // Production
            $this->host = 'localhost';
            $this->db_name = 'ngla4195_fuelcash';
            $this->username = 'ngla4195_fuelcash';
            $this->password = 'B)httbt9JNSo';
        }
    }
    
    // ... reste du code
}
```

### 3. **Modifier `Config/config.php`**

```php
// Mode Production
define('APP_ENV', 'production');
define('APP_DEBUG', false); // ⚠️ IMPORTANT: false en production

// URL de base (à adapter)
define('BASE_URL', 'https://votre-domaine.com');

// Sécurité renforcée
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
```

---

## 🗄️ Base de Données

### 1. **Créer la Base de Données**

**Via phpMyAdmin:**
1. Se connecter à phpMyAdmin
2. Base de données: `ngla4195_fuelcash` (déjà créée)
3. Vérifier l'utilisateur: `ngla4195_fuelcash`

### 2. **Importer les Tables**

**Ordre d'exécution des fichiers SQL:**

```sql
-- 1. Tables principales (si pas déjà créées)
-- users, corporates, stations, succursales, etc.

-- 2. Tables affectations
SOURCE database/affectations.sql;

-- 3. Tables approvisionnements
SOURCE database/approvisionnements.sql;

-- 4. Tables produits
SOURCE database/produits.sql;
```

**Via phpMyAdmin:**
1. Sélectionner la base `ngla4195_fuelcash`
2. Onglet "Importer"
3. Choisir chaque fichier SQL
4. Exécuter

### 3. **Vérifier les Tables**

```sql
-- Lister toutes les tables
SHOW TABLES;

-- Vérifier les structures
DESC users;
DESC corporates;
DESC stations;
DESC succursales;
DESC pompes;
DESC pompistes;
DESC affectations;
DESC approvisionnements;
DESC produits;
```

---

## 📁 Upload des Fichiers

### 1. **Fichiers à Uploader**

**Via FTP/cPanel File Manager:**

```
/public_html/
├── Config/
│   ├── config.php ✅
│   ├── database.php ✅ (avec credentials production)
│   ├── init.php ✅
│   └── permissions.php ✅
├── Controller/
│   └── *.php ✅
├── Model/
│   └── *.php ✅
├── Views/
│   └── *.php ✅
├── Public/
│   ├── css/ ✅
│   ├── js/ ✅
│   └── images/ ✅
├── assets/
│   └── js/notifications.js ✅
├── .htaccess ✅
└── index.php ✅
```

### 2. **Fichiers à NE PAS Uploader**

```
❌ .env.example
❌ .env.production
❌ database/*.sql (après import)
❌ *.md (documentation)
❌ .git/
❌ node_modules/
```

### 3. **Permissions des Fichiers**

```bash
# Dossiers: 755
chmod 755 Config/
chmod 755 Controller/
chmod 755 Views/

# Fichiers PHP: 644
chmod 644 index.php
chmod 644 Config/*.php

# Fichiers sensibles: 600
chmod 600 Config/database.php
```

---

## 🔒 Sécurité Production

### 1. **Fichier `.htaccess`**

**Créer/Vérifier `.htaccess` à la racine:**

```apache
# Activer la réécriture d'URL
RewriteEngine On
RewriteBase /

# Rediriger vers HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Cacher les fichiers sensibles
<FilesMatch "\.(env|sql|md|log)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Protéger les dossiers
RedirectMatch 403 ^/Config/
RedirectMatch 403 ^/database/

# Routage
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
</apache>
```

### 2. **Désactiver les Erreurs PHP**

**Dans `Config/config.php`:**
```php
if (APP_ENV === 'production') {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(0);
} else {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}
```

### 3. **Sécuriser `database.php`**

```php
// Ne jamais afficher les credentials
// Utiliser des constantes ou variables d'environnement
private $password = 'B)httbt9JNSo'; // ✅ OK en privé
```

---

## 🧪 Tests Post-Déploiement

### 1. **Test Connexion Base de Données**

**Créer `test-db.php` (temporaire):**
```php
<?php
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=ngla4195_fuelcash;charset=utf8mb4',
        'ngla4195_fuelcash',
        'B)httbt9JNSo'
    );
    echo "✅ Connexion réussie!";
} catch(PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>
```

**Tester puis SUPPRIMER ce fichier!**

### 2. **Test Authentification**

```
1. Aller sur: https://votre-domaine.com/login
2. Tester connexion admin
3. Tester connexion corporate
4. Tester connexion station
```

### 3. **Test Fonctionnalités**

**Admin:**
- ✅ Créer un corporate
- ✅ Créer une station
- ✅ Voir dashboard

**Corporate:**
- ✅ Voir dashboard
- ✅ Créer véhicule
- ✅ Créer chauffeur
- ✅ Commander carburant

**Station:**
- ✅ Créer succursale
- ✅ Créer pompe
- ✅ Créer pompiste
- ✅ Affecter pompiste

---

## 🔧 Configuration Serveur

### 1. **PHP Version**

**Minimum requis: PHP 7.4+**

```bash
# Vérifier version PHP
php -v
```

### 2. **Extensions PHP Requises**

```
✅ pdo
✅ pdo_mysql
✅ mysqli
✅ json
✅ mbstring
✅ session
```

**Vérifier dans phpinfo():**
```php
<?php phpinfo(); ?>
```

### 3. **Configuration php.ini**

```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M
session.cookie_httponly = 1
session.cookie_secure = 1
```

---

## 📊 Monitoring

### 1. **Logs d'Erreurs**

**Créer dossier logs:**
```bash
mkdir logs
chmod 755 logs
```

**Dans `config.php`:**
```php
ini_set('error_log', __DIR__ . '/../logs/error.log');
```

### 2. **Monitoring Base de Données**

```sql
-- Vérifier les connexions
SHOW PROCESSLIST;

-- Vérifier la taille
SELECT 
    table_schema AS 'Database',
    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)'
FROM information_schema.tables
WHERE table_schema = 'ngla4195_fuelcash'
GROUP BY table_schema;
```

---

## 🔄 Backup

### 1. **Backup Base de Données**

**Via phpMyAdmin:**
1. Sélectionner `ngla4195_fuelcash`
2. Onglet "Exporter"
3. Format: SQL
4. Télécharger

**Via ligne de commande:**
```bash
mysqldump -u ngla4195_fuelcash -p ngla4195_fuelcash > backup_$(date +%Y%m%d).sql
```

### 2. **Backup Fichiers**

```bash
# Créer archive
tar -czf ecofueltrack_backup_$(date +%Y%m%d).tar.gz /path/to/ecofueltrack/

# Ou via cPanel Backup
```

### 3. **Automatisation**

**Créer un cron job (hebdomadaire):**
```bash
0 2 * * 0 /path/to/backup-script.sh
```

---

## ✅ Checklist Finale

### Avant Mise en Ligne
- [ ] Base de données créée et importée
- [ ] Credentials production dans `database.php`
- [ ] `APP_DEBUG = false` dans `config.php`
- [ ] `.htaccess` configuré
- [ ] Fichiers uploadés
- [ ] Permissions correctes

### Tests
- [ ] Connexion BDD fonctionne
- [ ] Login admin fonctionne
- [ ] Login corporate fonctionne
- [ ] Login station fonctionne
- [ ] Création données fonctionne
- [ ] Notifications fonctionnent

### Sécurité
- [ ] HTTPS activé
- [ ] Erreurs PHP masquées
- [ ] Fichiers sensibles protégés
- [ ] Sessions sécurisées
- [ ] Backup configuré

---

## 🆘 Dépannage

### Erreur: "Connection refused"
```
→ Vérifier credentials BDD
→ Vérifier que MySQL est actif
→ Vérifier host (localhost)
```

### Erreur: "Access denied"
```
→ Vérifier username: ngla4195_fuelcash
→ Vérifier password: B)httbt9JNSo
→ Vérifier privilèges utilisateur
```

### Page blanche
```
→ Activer temporairement display_errors
→ Vérifier logs PHP
→ Vérifier permissions fichiers
```

### CSS/JS ne chargent pas
```
→ Vérifier BASE_URL dans config.php
→ Vérifier chemins dans les vues
→ Vérifier permissions dossier Public/
```

---

## 📞 Support

**En cas de problème:**
1. Vérifier les logs: `/logs/error.log`
2. Vérifier phpMyAdmin
3. Tester connexion BDD
4. Vérifier permissions fichiers

---

## 🎉 Félicitations !

**Si tous les tests passent, votre application EcofuelTrack est en production!**

**URL de connexion:** `https://votre-domaine.com/login`

**Comptes par défaut à créer:**
- Admin
- Corporate de test
- Station de test

**Bon succès avec EcofuelTrack en production!** 🚀⛽
