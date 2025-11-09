<?php
/**
 * Vérification des tables et structure
 * ⚠️ SUPPRIMER APRÈS VÉRIFICATION
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/Config/init.php';

echo "<h1>Vérification Tables - EcofuelTrack</h1>";
echo "<hr>";

try {
    $db = Database::getInstance()->getConnection();
    
    // 1. Vérifier table users
    echo "<h2>1. Table: users</h2>";
    try {
        $stmt = $db->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td><strong>" . $col['Field'] . "</strong></td>";
            echo "<td>" . $col['Type'] . "</td>";
            echo "<td>" . $col['Null'] . "</td>";
            echo "<td>" . $col['Key'] . "</td>";
            echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Vérifier les données
        $stmt = $db->query("SELECT id, username, email, role, statut FROM users LIMIT 5");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Données (5 premiers):</h3>";
        if (count($users) > 0) {
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Statut</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . $user['id'] . "</td>";
                echo "<td>" . $user['username'] . "</td>";
                echo "<td>" . $user['email'] . "</td>";
                echo "<td>" . $user['role'] . "</td>";
                echo "<td><strong>" . $user['statut'] . "</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: orange;'>⚠️ Aucun utilisateur dans la table users</p>";
            echo "<p>Créer un admin:</p>";
            echo "<pre style='background: #f0f0f0; padding: 10px;'>";
            echo "INSERT INTO users (username, email, password, nom, role, statut, created_at) \n";
            echo "VALUES ('admin', 'admin@fuelcash.cd', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrateur', 'admin', 'actif', NOW());";
            echo "</pre>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    
    // 2. Vérifier table corporates
    echo "<h2>2. Table: corporates</h2>";
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM corporates");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>✅ Table existe - " . $result['count'] . " corporate(s)</p>";
        
        if ($result['count'] > 0) {
            $stmt = $db->query("SELECT id, username, email, nom, statut FROM corporates LIMIT 3");
            $corporates = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Nom</th><th>Statut</th></tr>";
            foreach ($corporates as $corp) {
                echo "<tr>";
                echo "<td>" . $corp['id'] . "</td>";
                echo "<td>" . $corp['username'] . "</td>";
                echo "<td>" . $corp['email'] . "</td>";
                echo "<td>" . $corp['nom'] . "</td>";
                echo "<td><strong>" . $corp['statut'] . "</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    
    // 3. Vérifier table stations
    echo "<h2>3. Table: stations</h2>";
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM stations");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>✅ Table existe - " . $result['count'] . " station(s)</p>";
        
        if ($result['count'] > 0) {
            $stmt = $db->query("SELECT id, username, email, nom, statut FROM stations LIMIT 3");
            $stations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Nom</th><th>Statut</th></tr>";
            foreach ($stations as $station) {
                echo "<tr>";
                echo "<td>" . $station['id'] . "</td>";
                echo "<td>" . $station['username'] . "</td>";
                echo "<td>" . $station['email'] . "</td>";
                echo "<td>" . $station['nom'] . "</td>";
                echo "<td><strong>" . $station['statut'] . "</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    
    // 4. Test requête login
    echo "<h2>4. Test Requête Login</h2>";
    try {
        $identifier = 'admin';
        $sql = "SELECT * FROM users 
                WHERE (email = :identifier1 OR username = :identifier2)
                AND statut = 'actif' 
                LIMIT 1";
        
        echo "<p>Requête SQL:</p>";
        echo "<pre style='background: #f0f0f0; padding: 10px;'>" . $sql . "</pre>";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            'identifier1' => $identifier,
            'identifier2' => $identifier
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            echo "<p style='color: green;'>✅ Utilisateur trouvé!</p>";
            echo "<pre style='background: #e8f5e9; padding: 10px;'>";
            print_r([
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'statut' => $user['statut']
            ]);
            echo "</pre>";
            
            // Test password_verify
            $testPassword = 'password';
            $passwordHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
            
            echo "<h3>Test password_verify:</h3>";
            echo "<p>Password: " . $testPassword . "</p>";
            echo "<p>Hash BDD: " . substr($user['password'], 0, 30) . "...</p>";
            echo "<p>Hash test: " . substr($passwordHash, 0, 30) . "...</p>";
            
            if (password_verify($testPassword, $user['password'])) {
                echo "<p style='color: green;'>✅ Password verify: SUCCÈS</p>";
            } else {
                echo "<p style='color: red;'>❌ Password verify: ÉCHEC</p>";
                echo "<p>Le hash dans la BDD ne correspond pas à 'password'</p>";
                echo "<p>Solution: Mettre à jour le mot de passe:</p>";
                echo "<pre style='background: #f0f0f0; padding: 10px;'>";
                echo "UPDATE users SET password = '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'admin';";
                echo "</pre>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Aucun utilisateur trouvé avec identifier: " . $identifier . "</p>";
            echo "<p>Vérifier:</p>";
            echo "<ul>";
            echo "<li>Le username existe</li>";
            echo "<li>Le champ statut = 'actif' (pas 'active')</li>";
            echo "</ul>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Erreur SQL: " . $e->getMessage() . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur générale: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p style='background: #fff3cd; padding: 10px;'>⚠️ <strong>Supprimez ce fichier après vérification!</strong></p>";
?>
