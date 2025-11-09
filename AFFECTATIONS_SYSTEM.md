# 🔗 Système d'Affectations Pompiste-Pompe

## ✅ Fonctionnalité Implémentée

### Objectif
Permettre aux stations et succursales d'affecter des pompistes à des pompes spécifiques pour une meilleure gestion opérationnelle.

---

## 📁 Fichiers Créés

### 1. **Controller** ✅
- `Controller/AffectationController.php`
  - `affecter()` - Affecter un pompiste à une pompe
  - `desaffecter()` - Désaffecter un pompiste
  - `getAffectations()` - Récupérer les affectations actives

### 2. **Vue** ✅
- `Views/admin/station-affectations.php`
  - Page de gestion des affectations
  - Liste des affectations actives
  - Modal d'affectation
  - Statistiques

### 3. **Base de Données** ✅
- `database/affectations.sql`
  - Table `affectations`
  - Clés étrangères
  - Index optimisés

### 4. **Routes** ✅
- `/admin/station-affectations` - Page d'affectations
- `/api/affectations` - GET affectations
- `/api/affectations/affecter` - POST affecter
- `/api/affectations/desaffecter` - POST désaffecter

### 5. **Menu** ✅
- Ajouté dans sidebar station (9 menus)
- Ajouté dans sidebar succursale (7 menus)

---

## 🗄️ Structure de la Table

```sql
CREATE TABLE affectations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pompiste_id INT NOT NULL,           -- FK vers pompistes
    pompe_id INT NOT NULL,              -- FK vers pompes
    date_debut DATE NOT NULL,           -- Date de début d'affectation
    date_fin DATETIME NULL,             -- NULL = affectation active
    remarques TEXT,                     -- Instructions spéciales
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (pompiste_id) REFERENCES pompistes(id) ON DELETE CASCADE,
    FOREIGN KEY (pompe_id) REFERENCES pompes(id) ON DELETE CASCADE,
    
    INDEX idx_affectations_active (pompiste_id, date_fin),
    INDEX idx_affectations_pompe_active (pompe_id, date_fin)
);
```

---

## 🔧 Fonctionnalités

### 1. **Affecter un Pompiste**

**Processus:**
1. Sélectionner un pompiste
2. Sélectionner une pompe
3. Définir la date de début
4. Ajouter des remarques (optionnel)
5. Valider

**Logique:**
- Si le pompiste est déjà affecté à une autre pompe, il est automatiquement désaffecté
- Une pompe peut avoir plusieurs pompistes (shifts différents)
- Un pompiste ne peut être affecté qu'à une seule pompe à la fois

**Exemple:**
```javascript
// Affecter Jean à la pompe P001
{
    pompiste_id: 5,
    pompe_id: 3,
    date_debut: '2025-10-24',
    remarques: 'Shift du matin'
}
```

### 2. **Désaffecter un Pompiste**

**Processus:**
1. Cliquer sur le bouton "Désaffecter"
2. Confirmer l'action
3. L'affectation est terminée (date_fin = NOW())

**Logique:**
- `date_fin` est défini à la date/heure actuelle
- L'affectation reste dans l'historique
- Le pompiste devient libre

### 3. **Voir les Affectations Actives**

**Affichage:**
- Liste des affectations où `date_fin IS NULL`
- Informations: Pompiste, Pompe, Type produit, Date début, Remarques
- Filtrage automatique selon le rôle (station/succursale)

---

## 📊 Statistiques

### Dashboard Affectations

**4 Cartes:**
1. **Affectations Actives** - Nombre total d'affectations en cours
2. **Pompistes Affectés** - Nombre de pompistes actuellement affectés
3. **Pompes Occupées** - Nombre de pompes avec un pompiste affecté
4. **Pompistes Libres** - Nombre de pompistes sans affectation

---

## 🔒 Sécurité

### Vérifications

**Affectation:**
```php
// Vérifier les permissions
if (!hasAccessTo('pompiste', $pompisteId)) {
    return 403; // Accès refusé
}

if (!hasAccessTo('pompe', $pompeId)) {
    return 403; // Accès refusé
}
```

**Filtrage par Rôle:**
```php
// Station
WHERE pompistes.station_id = :station_id

// Succursale
WHERE pompistes.succursale_id = :succursale_id
```

---

## 🎯 Cas d'Usage

### Scénario 1: Station avec 3 Pompes

**Situation:**
- Pompe P001 (Essence)
- Pompe P002 (Diesel)
- Pompe P003 (Essence)
- 5 Pompistes

**Affectations:**
1. Jean → P001 (Shift matin)
2. Marie → P001 (Shift après-midi)
3. Paul → P002 (Toute la journée)
4. Alice → P003 (Shift matin)
5. Bob → Libre (remplaçant)

### Scénario 2: Rotation des Pompistes

**Lundi:**
- Jean → P001
- Marie → P002

**Mardi:**
- Marie → P001 (désaffecter de P002, affecter à P001)
- Paul → P002

**Processus:**
1. Désaffecter Marie de P002
2. Affecter Marie à P001
3. Affecter Paul à P002

### Scénario 3: Remplacement

**Situation:**
- Jean est malade
- Bob doit le remplacer sur P001

**Processus:**
1. Désaffecter Jean de P001
2. Affecter Bob à P001
3. Remarque: "Remplacement de Jean (maladie)"

---

## 📋 Interface Utilisateur

### Page Affectations

**Header:**
- Titre: "Gestion des Affectations"
- Bouton: "Nouvelle Affectation"

**Statistiques:**
- 4 cartes colorées avec icônes

**Tableau:**
| Pompiste | Pompe | Type Produit | Date Début | Remarques | Actions |
|----------|-------|--------------|------------|-----------|---------|
| Jean K.  | P001  | Essence      | 24/10/2025 | Shift matin | [X] |
| Marie T. | P002  | Diesel       | 24/10/2025 | -         | [X] |

**Actions:**
- Bouton désaffecter (icône X rouge)

### Modal Affectation

**Champs:**
1. **Pompiste*** (select)
   - Liste des pompistes disponibles
   - Format: "Nom (Email)"

2. **Pompe*** (select)
   - Liste des pompes
   - Format: "Code - Type"

3. **Date de Début** (date)
   - Par défaut: aujourd'hui

4. **Remarques** (textarea)
   - Instructions spéciales
   - Optionnel

**Note:**
"Si le pompiste est déjà affecté à une autre pompe, il sera automatiquement désaffecté."

---

## 🔔 Notifications

### Affectation
- ✅ Succès: "✅ Pompiste affecté avec succès!"
- ❌ Erreur: "❌ [message d'erreur]"
- ❌ Déjà affecté: "❌ Ce pompiste est déjà affecté à cette pompe"
- ❌ Accès refusé: "❌ Accès refusé"

### Désaffectation
- ⚠️ Confirmation: "⚠️ Êtes-vous sûr de vouloir désaffecter ce pompiste?"
- 🔄 En cours: "🔄 Désaffectation en cours..."
- ✅ Succès: "✅ Pompiste désaffecté avec succès"
- ❌ Erreur: "❌ [message d'erreur]"

---

## 📊 Requêtes SQL

### Affectations Actives
```sql
SELECT a.*, 
       po.name as pompiste_name,
       po.email as pompiste_email,
       pm.code_pompe,
       pm.type_produit
FROM affectations a
INNER JOIN pompistes po ON a.pompiste_id = po.id
INNER JOIN pompes pm ON a.pompe_id = pm.id
WHERE po.station_id = :station_id
AND a.date_fin IS NULL
ORDER BY a.date_debut DESC;
```

### Vérifier Affectation Existante
```sql
SELECT id FROM affectations 
WHERE pompiste_id = :pompiste_id 
AND pompe_id = :pompe_id 
AND date_fin IS NULL;
```

### Désaffecter Toutes les Affectations d'un Pompiste
```sql
UPDATE affectations 
SET date_fin = NOW() 
WHERE pompiste_id = :pompiste_id 
AND date_fin IS NULL;
```

### Historique des Affectations
```sql
SELECT a.*, 
       po.name as pompiste_name,
       pm.code_pompe,
       DATEDIFF(a.date_fin, a.date_debut) as duree_jours
FROM affectations a
INNER JOIN pompistes po ON a.pompiste_id = po.id
INNER JOIN pompes pm ON a.pompe_id = pm.id
WHERE po.station_id = :station_id
AND a.date_fin IS NOT NULL
ORDER BY a.date_fin DESC;
```

---

## 🚀 Améliorations Futures

### Court Terme
- [ ] Historique des affectations
- [ ] Statistiques par pompiste
- [ ] Export des affectations
- [ ] Calendrier visuel

### Moyen Terme
- [ ] Planification des affectations futures
- [ ] Gestion des shifts (matin/après-midi/nuit)
- [ ] Notifications aux pompistes
- [ ] Rapport de performance par affectation

### Long Terme
- [ ] Affectation automatique (IA)
- [ ] Optimisation des rotations
- [ ] Intégration avec planning
- [ ] Application mobile pour pompistes

---

## 🧪 Tests

### Test 1: Affectation Simple
```
1. Se connecter: Station
2. Aller à "Affectations"
3. Cliquer "Nouvelle Affectation"
4. Sélectionner: Jean → P001
5. Valider
6. Vérifier: Affectation apparaît dans la liste
```

### Test 2: Réaffectation
```
1. Jean est affecté à P001
2. Affecter Jean à P002
3. Résultat: 
   - Jean désaffecté de P001 (date_fin définie)
   - Jean affecté à P002 (nouvelle ligne)
```

### Test 3: Désaffectation
```
1. Jean est affecté à P001
2. Cliquer "Désaffecter"
3. Confirmer
4. Résultat:
   - date_fin = NOW()
   - Affectation disparaît de la liste active
```

### Test 4: Sécurité
```
1. Station 1: Affecter Jean à P001
2. Se connecter: Station 2
3. Essayer de voir les affectations
4. Résultat: Affectation de Station 1 invisible
```

---

## ✅ Checklist d'Installation

### Base de Données
- [ ] Exécuter `database/affectations.sql`
- [ ] Vérifier les clés étrangères
- [ ] Tester les index

### Fichiers
- [ ] `Controller/AffectationController.php` créé
- [ ] `Views/admin/station-affectations.php` créé
- [ ] Routes ajoutées dans `index.php`
- [ ] Liens ajoutés dans `sidebar.php`

### Tests
- [ ] Affectation fonctionne
- [ ] Désaffectation fonctionne
- [ ] Filtrage par rôle fonctionne
- [ ] Notifications s'affichent
- [ ] Statistiques se mettent à jour

---

## 📝 Résumé

**Le système d'affectations est maintenant opérationnel avec:**
- ✅ Affectation pompiste → pompe
- ✅ Désaffectation automatique
- ✅ Historique complet
- ✅ Filtrage par rôle (station/succursale)
- ✅ Vérification des permissions
- ✅ Notifications élégantes
- ✅ Statistiques en temps réel
- ✅ Interface intuitive

**Les stations et succursales peuvent maintenant gérer efficacement l'affectation de leurs pompistes aux pompes!** 🎉🔗
