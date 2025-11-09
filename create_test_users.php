<?php
/**
 * Script pour créer des utilisateurs de test dans les tables corporates et stations
 * À exécuter une seule fois pour initialiser les comptes
 */

require_once __DIR__ . '/Config/init.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Création des utilisateurs de test</h2>";
    
    // 1. Créer un utilisateur corporate de test
    $corporateUsername = 'corporate_test';
    $corporatePassword = 'password123';
    $corporatePasswordHash = password_hash($corporatePassword, PASSWORD_DEFAULT);
    
    $sql = "UPDATE corporates 
            SET username = :username, password = :password 
            WHERE id = 18 
            LIMIT 1";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'username' => $corporateUsername,
        'password' => $corporatePasswordHash
    ]);
    
    echo "<p>✅ Corporate créé:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> $corporateUsername</li>";
    echo "<li><strong>Password:</strong> $corporatePassword</li>";
    echo "<li><strong>Rôle:</strong> corporate (automatique)</li>";
    echo "</ul>";
    
    // 2. Créer un utilisateur station de test
    $stationUsername = 'station_test';
    $stationPassword = 'password123';
    $stationPasswordHash = password_hash($stationPassword, PASSWORD_DEFAULT);
    
    $sql = "UPDATE stations 
            SET username = :username, password = :password 
            WHERE id = 1 
            LIMIT 1";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([
        'username' => $stationUsername,
        'password' => $stationPasswordHash
    ]);
    
    echo "<p>✅ Station créée:</p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> $stationUsername</li>";
    echo "<li><strong>Password:</strong> $stationPassword</li>";
    echo "<li><strong>Rôle:</strong> station (automatique)</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>Récapitulatif des comptes de test:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Table</th><th>Username</th><th>Password</th><th>Rôle</th></tr>";
    echo "<tr><td>users</td><td>admin</td><td>admin123</td><td>admin</td></tr>";
    echo "<tr><td>users</td><td>manager</td><td>manager123</td><td>corporate</td></tr>";
    echo "<tr><td>users</td><td>station_mgr</td><td>station123</td><td>station</td></tr>";
    echo "<tr><td>users</td><td>pompiste</td><td>pompiste123</td><td>pompiste</td></tr>";
    echo "<tr><td>corporates</td><td>$corporateUsername</td><td>$corporatePassword</td><td>corporate (auto)</td></tr>";
    echo "<tr><td>stations</td><td>$stationUsername</td><td>$stationPassword</td><td>station (auto)</td></tr>";
    echo "</table>";
    
    echo "<hr>";
    echo "<p><strong>Note:</strong> Le système vérifie automatiquement les 3 tables (users, corporates, stations) lors du login et détermine le rôle en fonction de la table source.</p>";
    echo "<p><a href='/ecofueltrack/login'>→ Aller à la page de login</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}
