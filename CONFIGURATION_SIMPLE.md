# ✅ Configuration Simplifiée - EcofuelTrack

## 🎯 Système Simplifié

**Toutes les sécurités env.php supprimées!**

Configuration directe dans les fichiers:
- ✅ `Config/database.php` - Credentials en dur
- ✅ `Config/config.php` - Configuration simple
- ✅ Pas de fichier .env requis
- ✅ Pas de détection environnement

---

## 🗄️ Configuration Base de Données

### Fichier: `Config/database.php`

```php
class Database {
    // Configuration directe
    private $host = 'localhost';
    private $db_name = 'ngla4195_fuelcash';
    private $username = 'ngla4195_fuelcash';
    private $password = 'B)httbt9JNSo';
    
    // Connexion simple
    $this->connection = new PDO($dsn, $this->username, $this->password, $options);
}
```

**Pour modifier:**
1. Ouvrir `Config/database.php`
2. Modifier les lignes 12-15:
   ```php
   private $host = 'localhost';
   private $db_name = 'votre_base';
   private $username = 'votre_user';
   private $password = 'votre_pass';
   ```

---

## ⚙️ Configuration Application

### Fichier: `Config/config.php`

```php
// Configuration simple
define('APP_ENV', 'production');
define('APP_DEBUG', false);
define('APP_SECRET', 'ecofueltrack_secret_key_2025');

// Erreurs cachées
ini_set('display_errors', 0);
error_reporting(0);
```

**Pour activer le debug (développement):**
```php
define('APP_DEBUG', true);
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

---

## 📁 Fichiers Modifiés

### 1. `Config/database.php` ✅
- Credentials en dur
- Pas de getenv()
- Configuration simple

### 2. `Config/config.php` ✅
- Pas de loadEnv()
- Configuration directe
- Mode production par défaut

### 3. `Config/init.php` ✅
- Pas de require env.php
- Chargement simple

---

## 🚀 Déploiement Simplifié

### Étape 1: Upload Fichiers
```
Via FTP/cPanel:
- Uploader TOUS les fichiers
- Aucune configuration à faire!
```

### Étape 2: Base de Données
```
1. Créer la BDD: ngla4195_fuelcash
2. Importer les tables SQL
3. C'est tout!
```

### Étape 3: Tester
```
http://fuelcash.hakika.events/login
→ Connexion automatique à la BDD
```

---

## 🔧 Modification des Credentials

### Pour Changer la Base de Données

**Éditer `Config/database.php`:**
```php
// Ligne 12-15
private $host = 'localhost';           // ← Modifier ici
private $db_name = 'ngla4195_fuelcash'; // ← Modifier ici
private $username = 'ngla4195_fuelcash'; // ← Modifier ici
private $password = 'B)httbt9JNSo';     // ← Modifier ici
```

**Sauvegarder et uploader!**

---

## ✅ Avantages

### Simple
- ✅ Pas de fichier .env
- ✅ Pas de détection environnement
- ✅ Configuration directe
- ✅ Facile à comprendre

### Rapide
- ✅ Upload et ça marche
- ✅ Pas de configuration complexe
- ✅ Pas de variables d'environnement

### Clair
- ✅ Tout dans 2 fichiers
- ✅ Facile à modifier
- ✅ Pas de magie

---

## 📋 Checklist Déploiement

### Upload
- [ ] Uploader tous les fichiers
- [ ] Vérifier `Config/database.php` présent
- [ ] Vérifier `Config/config.php` présent

### Base de Données
- [ ] BDD `ngla4195_fuelcash` créée
- [ ] Tables importées
- [ ] Credentials corrects dans database.php

### Test
- [ ] Accéder à http://fuelcash.hakika.events
- [ ] Redirection vers /login
- [ ] Page login s'affiche
- [ ] Connexion fonctionne

---

## 🔍 Dépannage

### Erreur: "Une erreur est survenue"

**Solution:**
1. Vérifier `Config/database.php` lignes 12-15
2. Vérifier que la BDD existe
3. Vérifier les credentials

### Erreur: "Access denied"

**Solution:**
1. Vérifier username dans database.php
2. Vérifier password dans database.php
3. Vérifier privilèges utilisateur MySQL

### Page blanche

**Solution:**
1. Activer temporairement le debug:
   ```php
   // Dans Config/config.php
   define('APP_DEBUG', true);
   ini_set('display_errors', 1);
   ```
2. Recharger la page
3. Voir l'erreur affichée

---

## 📝 Résumé

**Configuration ultra-simple:**
- ✅ Credentials dans `Config/database.php`
- ✅ Pas de fichier .env
- ✅ Pas de détection environnement
- ✅ Upload et ça marche!

**Pour modifier la BDD:**
1. Éditer `Config/database.php`
2. Modifier lignes 12-15
3. Uploader
4. Terminé!

**EcofuelTrack est maintenant configuré de manière simple et directe!** 🎉✅
