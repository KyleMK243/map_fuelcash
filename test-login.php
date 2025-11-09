<?php
/**
 * Test de connexion - Diagnostic
 * ⚠️ SUPPRIMER APRÈS TEST
 */

// Activer les erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Test de Connexion - Diagnostic</h1>";
echo "<hr>";

// Charger la configuration
require_once __DIR__ . '/Config/init.php';

echo "<h2>1. Configuration Chargée ✅</h2>";
echo "BASE_URL: " . BASE_URL . "<br>";
echo "APP_ENV: " . APP_ENV . "<br>";
echo "<hr>";

// Test connexion BDD
echo "<h2>2. Test Connexion Base de Données</h2>";
try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Connexion BDD réussie<br>";
    
    // Vérifier table users
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Table users: " . $result['count'] . " utilisateur(s)<br>";
    
} catch (Exception $e) {
    echo "❌ Erreur BDD: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// Test de login
echo "<h2>3. Test de Login</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = $_POST['identifier'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<strong>Tentative de connexion:</strong><br>";
    echo "Identifier: " . htmlspecialchars($identifier) . "<br>";
    echo "Password: " . (empty($password) ? '(vide)' : '***') . "<br><br>";
    
    try {
        require_once __DIR__ . '/Model/Auth.php';
        $auth = new Auth();
        
        $result = $auth->login($identifier, $password);
        
        echo "<pre style='background: #f0f0f0; padding: 10px;'>";
        print_r($result);
        echo "</pre>";
        
        if ($result['success']) {
            echo "<h3 style='color: green;'>✅ CONNEXION RÉUSSIE!</h3>";
            echo "<p>Rôle: " . $result['user']['role'] . "</p>";
            echo "<p>Session créée: " . (isset($_SESSION['user_id']) ? 'OUI' : 'NON') . "</p>";
        } else {
            echo "<h3 style='color: red;'>❌ ÉCHEC DE CONNEXION</h3>";
            echo "<p>Message: " . $result['message'] . "</p>";
        }
        
    } catch (Exception $e) {
        echo "<h3 style='color: red;'>❌ ERREUR</h3>";
        echo "<pre style='background: #fee; padding: 10px;'>";
        echo $e->getMessage() . "\n";
        echo $e->getTraceAsString();
        echo "</pre>";
    }
    
    echo "<hr>";
}

// Formulaire de test
?>
<h2>Formulaire de Test</h2>
<form method="POST" style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Username ou Email:</label>
        <input type="text" name="identifier" value="admin" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Mot de passe:</label>
        <input type="password" name="password" value="password" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
    </div>
    
    <button type="submit" style="background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
        Tester Connexion
    </button>
</form>

<hr>
<h2>Comptes de Test</h2>
<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
    <tr>
        <th>Rôle</th>
        <th>Username</th>
        <th>Password</th>
        <th>Action</th>
    </tr>
    <tr>
        <td>Admin</td>
        <td>admin</td>
        <td>password</td>
        <td>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="identifier" value="admin">
                <input type="hidden" name="password" value="password">
                <button type="submit">Tester</button>
            </form>
        </td>
    </tr>
    <tr>
        <td>Corporate</td>
        <td>corporate_total</td>
        <td>password</td>
        <td>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="identifier" value="corporate_total">
                <input type="hidden" name="password" value="password">
                <button type="submit">Tester</button>
            </form>
        </td>
    </tr>
    <tr>
        <td>Station</td>
        <td>station_gombe</td>
        <td>password</td>
        <td>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="identifier" value="station_gombe">
                <input type="hidden" name="password" value="password">
                <button type="submit">Tester</button>
            </form>
        </td>
    </tr>
</table>

<hr>
<p style="background: #fff3cd; padding: 10px; border: 1px solid #ffc107;">
    ⚠️ <strong>IMPORTANT:</strong> Supprimez ce fichier après le test!
</p>
