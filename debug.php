<?php
/**
 * Fichier de debug
 * ⚠️ SUPPRIMER APRÈS DEBUG
 */

// Activer l'affichage des erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Mode Debug - EcofuelTrack</h1>";
echo "<hr>";

// Charger la configuration
try {
    require_once __DIR__ . '/Config/env.php';
    echo "✅ env.php chargé<br>";
    
    require_once __DIR__ . '/Config/config.php';
    echo "✅ config.php chargé<br>";
    
    require_once __DIR__ . '/Config/database.php';
    echo "✅ database.php chargé<br>";
    
    echo "<hr>";
    
    // Tester la connexion
    echo "<h2>Test Connexion Database</h2>";
    $db = Database::getInstance();
    echo "✅ Instance Database créée<br>";
    
    $conn = $db->getConnection();
    echo "✅ Connexion obtenue<br>";
    
    // Test requête
    $stmt = $conn->query("SELECT 1");
    echo "✅ Requête test réussie<br>";
    
    echo "<hr>";
    echo "<h2 style='color: green;'>✅ Tout fonctionne!</h2>";
    
} catch (Exception $e) {
    echo "<hr>";
    echo "<h2 style='color: red;'>❌ ERREUR DÉTECTÉE</h2>";
    echo "<pre style='background: #fee; padding: 10px; border: 1px solid red;'>";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n\n";
    echo "Trace:\n" . $e->getTraceAsString();
    echo "</pre>";
}

echo "<hr>";
echo "<p style='background: #ffc; padding: 10px;'>";
echo "⚠️ <strong>Supprimez ce fichier après debug!</strong>";
echo "</p>";
?>
