<?php
/**
 * Model Auth
 * Gère l'authentification et les sessions
 * Adapté au schéma de BDD existant (table users)
 */

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Authentifier un utilisateur
     * Vérifie dans 3 tables: users, corporates, stations
     * 
     * @param string $identifier Email ou username
     * @param string $password Mot de passe en clair
     * @return array Résultat avec success, message et user
     */
    public function login($identifier, $password) {
        try {
            // 1. Vérifier dans la table users
            $user = $this->checkUsersTable($identifier, $password);
            if ($user) {
                return $user;
            }
            
            // 2. Vérifier dans la table corporates
            $corporate = $this->checkCorporatesTable($identifier, $password);
            if ($corporate) {
                return $corporate;
            }
            
            // 3. Vérifier dans la table stations
            $station = $this->checkStationsTable($identifier, $password);
            if ($station) {
                return $station;
            }
            
            // 4. Vérifier dans la table succursales
            $succursale = $this->checkSuccursalesTable($identifier, $password);
            if ($succursale) {
                return $succursale;
            }
            
            // 5. Vérifier dans la table pompistes
            $pompiste = $this->checkPompistesTable($identifier, $password);
            if ($pompiste) {
                return $pompiste;
            }

            // Aucun utilisateur trouvé
            return [
                'success' => false,
                'message' => 'Identifiant ou mot de passe incorrect'
            ];
            
        } catch (PDOException $e) {
            error_log("Erreur login: " . $e->getMessage());
            
            // En développement, afficher l'erreur détaillée
            if (defined('APP_DEBUG') && APP_DEBUG) {
                return [
                    'success' => false,
                    'message' => 'Erreur SQL: ' . $e->getMessage()
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Une erreur est survenue. Veuillez réessayer.'
            ];
        }
    }

    /**
     * Vérifier dans la table users
     */
    private function checkUsersTable($identifier, $password) {
        $sql = "SELECT * FROM users 
                WHERE (email = :identifier1 OR username = :identifier2)
                AND status = 'active' 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'identifier1' => $identifier,
            'identifier2' => $identifier
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Le rôle est déjà défini dans la table users
            $this->createSession($user);
            $this->updateLastLogin($user['id'], 'users');
            
            unset($user['password']);
            
            return [
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => $user
            ];
        }
        
        return null;
    }

    /**
     * Vérifier dans la table corporates
     */
    private function checkCorporatesTable($identifier, $password) {
        $sql = "SELECT * FROM corporates 
                WHERE (email = :identifier1 OR username = :identifier2)
                AND statut = 'actif' 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'identifier1' => $identifier,
            'identifier2' => $identifier
        ]);
        $corporate = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($corporate && password_verify($password, $corporate['password'])) {
            // Transformer en format user avec role = 'corporate'
            $user = [
                'id' => $corporate['id'],
                'username' => $corporate['username'],
                'email' => $corporate['email'],
                'name' => $corporate['nom'],
                'role' => 'corporate',
                'status' => $corporate['statut'],
                'source_table' => 'corporates'
            ];
            
            $this->createSession($user);
            $this->updateLastLogin($corporate['id'], 'corporates');
            
            return [
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => $user
            ];
        }
        
        return null;
    }

    /**
     * Vérifier dans la table stations
     */
    private function checkStationsTable($identifier, $password) {
        $sql = "SELECT * FROM stations 
                WHERE (email = :identifier1 OR username = :identifier2)
                AND status = 'active' 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'identifier1' => $identifier,
            'identifier2' => $identifier
        ]);
        $station = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($station && password_verify($password, $station['password'])) {
            // Transformer en format user avec role = 'station'
            $user = [
                'id' => $station['id'],
                'username' => $station['username'],
                'email' => $station['email'],
                'name' => $station['nom'],
                'role' => 'station',
                'status' => $station['status'],
                'source_table' => 'stations'
            ];
            
            $this->createSession($user);
            $this->updateLastLogin($station['id'], 'stations');
            
            return [
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => $user
            ];
        }
        
        return null;
    }

    private function checkSuccursalesTable($identifier, $password) {
        $sql = "SELECT * FROM succursales 
                WHERE (email = :identifier1 OR username = :identifier2)
                AND status = 'active' 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'identifier1' => $identifier,
            'identifier2' => $identifier
        ]);
        $succursale = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($succursale && password_verify($password, $succursale['password'])) {
            $user = [
                'id' => $succursale['id'],
                'username' => $succursale['username'],
                'email' => $succursale['email'],
                'name' => $succursale['nom_succursale'],
                'role' => 'succursale',
                'status' => $succursale['status'],
                'source_table' => 'succursales',
                'station_id' => $succursale['station_id']
            ];
            
            $this->createSession($user);
            $this->updateLastLogin($succursale['id'], 'succursales');
            
            return [
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => $user
            ];
        }
        
        return null;
    }
    
    private function checkPompistesTable($identifier, $password) {
        $sql = "SELECT * FROM pompistes 
                WHERE (email = :identifier1 OR username = :identifier2)
                AND status = 'active' 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'identifier1' => $identifier,
            'identifier2' => $identifier
        ]);
        $pompiste = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($pompiste && password_verify($password, $pompiste['password'])) {
            $user = [
                'id' => $pompiste['id'],
                'username' => $pompiste['username'],
                'email' => $pompiste['email'],
                'name' => $pompiste['name'],
                'role' => 'pompiste',
                'status' => $pompiste['status'],
                'source_table' => 'pompistes',
                'station_id' => $pompiste['station_id']
            ];
            
            $this->createSession($user);
            $this->updateLastLogin($pompiste['id'], 'pompistes');
            
            return [
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => $user
            ];
        }
        
        return null;
    }

    /**
     * Créer une session utilisateur sécurisée
     * 
     * @param array $user Données utilisateur
     */
    private function createSession($user) {
        // Régénérer l'ID de session pour éviter la fixation
        session_regenerate_id(true);
        
        // Stocker les données essentielles
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_email'] = $user['email'] ?? '';
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
    }

    /**
     * Déconnecter l'utilisateur
     * 
     * @return bool
     */
    public function logout() {
        // Détruire complètement la session
        $_SESSION = [];
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
        
        return true;
    }

    /**
     * Vérifier si l'utilisateur est connecté
     * 
     * @return bool
     */
    public function isLoggedIn() {
        if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
            return false;
        }
        
        // Vérifier la validité de la session
        if (!$this->validateSession()) {
            $this->logout();
            return false;
        }
        
        return true;
    }

    /**
     * Valider la session (timeout, IP, user agent)
     * 
     * @return bool
     */
    private function validateSession() {
        // Vérifier le timeout (30 minutes d'inactivité)
        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > 1800) {
                return false;
            }
        }
        
        // Vérifier l'IP
        if (isset($_SESSION['ip_address'])) {
            if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
                return false;
            }
        }
        
        // Vérifier le user agent
        if (isset($_SESSION['user_agent'])) {
            if ($_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
                return false;
            }
        }
        
        // Mettre à jour la dernière activité
        $_SESSION['last_activity'] = time();
        
        return true;
    }

    /**
     * Vérifier si un utilisateur a un rôle spécifique
     * 
     * @param string|array $roles Rôle(s) requis (pompiste, station, corporate, admin, superadmin)
     * @return bool
     */
    public function hasRole($roles) {
        if (!$this->isLoggedIn()) {
            return false;
        }
        
        $userRole = $_SESSION['user_role'] ?? '';
        
        if (is_array($roles)) {
            return in_array($userRole, $roles);
        }
        
        return $userRole === $roles;
    }

    /**
     * Obtenir l'utilisateur connecté
     * 
     * @return array|null
     */
    public function getUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['user_username'] ?? null,
            'email' => $_SESSION['user_email'] ?? null,
            'name' => $_SESSION['user_name'] ?? null,
            'role' => $_SESSION['user_role'] ?? null
        ];
    }

    /**
     * Mettre à jour updated_at
     * 
     * @param int $userId ID de l'utilisateur
     * @param string $table Table source (users, corporates, stations)
     */
    private function updateLastLogin($userId, $table = 'users') {
        try {
            $sql = "UPDATE {$table} 
                    SET updated_at = NOW()
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $userId]);
            
        } catch (PDOException $e) {
            error_log("Erreur mise à jour dernière connexion: " . $e->getMessage());
        }
    }
}
