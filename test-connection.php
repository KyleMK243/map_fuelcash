<?php
/**
 * Test de connexion à la base de données
 * ⚠️ SUPPRIMER CE FICHIER APRÈS TEST
 */

echo "<h1>Test de Connexion - EcofuelTrack</h1>";
echo "<hr>";

// 1. Informations serveur
echo "<h2>1. Informations Serveur</h2>";
echo "Host: " . ($_SERVER['HTTP_HOST'] ?? 'Non défini') . "<br>";
echo "Server Name: " . ($_SERVER['SERVER_NAME'] ?? 'Non défini') . "<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "<hr>";

// 2. Détection environnement
$host = $_SERVER['HTTP_HOST'] ?? '';
$isProduction = !in_array($host, ['localhost', '127.0.0.1', 'localhost:80']) && 
                strpos($host, 'localhost') === false;

echo "<h2>2. Détection Environnement</h2>";
echo "Environnement détecté: <strong>" . ($isProduction ? 'PRODUCTION' : 'DÉVELOPPEMENT') . "</strong><br>";
echo "<hr>";

// 3. Configuration BDD
if ($isProduction) {
    $db_host = 'localhost';
    $db_name = 'ngla4195_fuelcash';
    $db_user = 'ngla4195_fuelcash';
    $db_pass = 'B)httbt9JNSo';
} else {
    $db_host = 'localhost';
    $db_name = 'ecofueltrack';
    $db_user = 'root';
    $db_pass = '';
}

echo "<h2>3. Configuration Base de Données</h2>";
echo "Host: " . $db_host . "<br>";
echo "Database: " . $db_name . "<br>";
echo "User: " . $db_user . "<br>";
echo "Password: " . (empty($db_pass) ? '(vide)' : '***masqué***') . "<br>";
echo "<hr>";

// 4. Test connexion
echo "<h2>4. Test de Connexion</h2>";
try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "✅ <strong style='color: green;'>CONNEXION RÉUSSIE!</strong><br>";
    echo "<hr>";
    
    // 5. Test tables
    echo "<h2>5. Vérification Tables</h2>";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "✅ <strong style='color: green;'>" . count($tables) . " tables trouvées:</strong><br>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "⚠️ <strong style='color: orange;'>Aucune table trouvée. Importez les fichiers SQL!</strong><br>";
    }
    
    echo "<hr>";
    
    // 6. Test table users
    echo "<h2>6. Test Table Users</h2>";
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Table 'users' existe avec " . $result['count'] . " utilisateur(s)<br>";
    } catch (PDOException $e) {
        echo "❌ <strong style='color: red;'>Table 'users' introuvable ou erreur: " . $e->getMessage() . "</strong><br>";
    }
    
} catch(PDOException $e) {
    echo "❌ <strong style='color: red;'>ERREUR DE CONNEXION:</strong><br>";
    echo "<pre style='background: #fee; padding: 10px; border: 1px solid red;'>";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode();
    echo "</pre>";
    
    echo "<h3>Solutions possibles:</h3>";
    echo "<ol>";
    echo "<li>Vérifier que la base de données '$db_name' existe</li>";
    echo "<li>Vérifier les credentials (user/password)</li>";
    echo "<li>Vérifier que l'utilisateur '$db_user' a les permissions</li>";
    echo "<li>Vérifier que MySQL est actif</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<p style='background: #ffc; padding: 10px; border: 1px solid orange;'>";
echo "⚠️ <strong>IMPORTANT:</strong> Supprimez ce fichier après le test pour des raisons de sécurité!";
echo "</p>";
?>
