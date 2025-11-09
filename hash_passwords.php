<?php
/**
 * Script pour hacher les mots de passe en clair dans la base de données
 * À exécuter une seule fois puis à supprimer
 */

require_once __DIR__ . '/Config/init.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Définir les mots de passe par défaut
    $defaultPasswords = [
        'admin' => 'admin123',
        'manager' => 'password',
        'station_mgr' => 'password',
        'pompiste' => 'password',
        'station' => 'password',
        'corporate' => 'password'
    ];
    
    // Récupérer tous les utilisateurs
    $sql = "SELECT id, username, password FROM users";
    $stmt = $db->query($sql);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updated = 0;
    
    foreach ($users as $user) {
        $newPassword = null;
        
        // Si le username existe dans notre liste, utiliser le mot de passe défini
        if (isset($defaultPasswords[$user['username']])) {
            $newPassword = $defaultPasswords[$user['username']];
        }
        // Sinon, si le mot de passe n'est pas haché, le hacher tel quel
        elseif (strpos($user['password'], '$2y$') !== 0) {
            $newPassword = $user['password'];
        }
        
        // Si on a un nouveau mot de passe à hacher
        if ($newPassword !== null) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $updateSql = "UPDATE users SET password = :password WHERE id = :id";
            $updateStmt = $db->prepare($updateSql);
            $updateStmt->execute([
                'password' => $hashedPassword,
                'id' => $user['id']
            ]);
            
            echo "✅ Mot de passe haché pour l'utilisateur: <strong>{$user['username']}</strong> (mot de passe: {$newPassword})<br>";
            $updated++;
        } else {
            echo "⏭️ Mot de passe déjà haché pour: {$user['username']}<br>";
        }
    }
    
    echo "<br><strong>✅ Terminé ! {$updated} mot(s) de passe mis à jour.</strong><br>";
    echo "<br><strong style='color: red;'>⚠️ IMPORTANT: Supprimez ce fichier maintenant pour des raisons de sécurité !</strong>";
    
} catch (PDOException $e) {
    echo "❌ Erreur: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hachage des mots de passe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Hachage des mots de passe</h1>
        <hr>
        <p>Les mots de passe suivants ont été traités :</p>
    </div>
</body>
</html>
