<?php
/**
 * Controller d'authentification
 * Gère la connexion, déconnexion et vérification des utilisateurs
 */

require_once ROOT_PATH . '/Model/Auth.php';

class AuthController {
    
    private $authModel;
    
    public function __construct() {
        $this->authModel = new Auth();
    }

    /**
     * Afficher la page de login
     */
    public function afficherLogin() {
        // Si déjà connecté, rediriger vers le dashboard approprié
        if ($this->authModel->isLoggedIn()) {
            $this->redirigerSelonRole($_SESSION['user_role']);
            exit;
        }
        
        require VIEW_PATH . '/auth/login.php';
    }

    /**
     * Traiter la connexion
     */
    public function login() {
        // Vérifier que c'est une requête POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/login');
            exit;
        }

        // Valider le token CSRF
        if (!validateCSRFToken(post('csrf_token'))) {
            $_SESSION['error'] = "Token de sécurité invalide. Veuillez réessayer.";
            redirect('/login');
            exit;
        }

        // Récupérer et nettoyer les données
        $identifier = post('identifier'); // Email ou username
        $password = $_POST['password'] ?? ''; // Ne pas sanitizer le mot de passe

        // Validation des champs
        if (empty($identifier) || empty($password)) {
            $_SESSION['error'] = "Veuillez remplir tous les champs.";
            redirect('/login');
            exit;
        }

        // Tentative de connexion
        $result = $this->authModel->login($identifier, $password);

        if ($result['success']) {
            // Logger la connexion
            logMessage("Connexion réussie pour: {$result['user']['username']} (ID: {$result['user']['id']})", "INFO");
            
            // Redirection selon le rôle
            $this->redirigerSelonRole($result['user']['role']);
            exit;
            
        } else {
            // Échec de connexion
            logMessage("Tentative de connexion échouée pour: $identifier", "WARNING");
            
            $_SESSION['error'] = $result['message'];
            $_SESSION['old_identifier'] = $identifier;
            
            redirect('/login');
            exit;
        }
    }

    /**
     * Déconnexion
     */
    public function logout() {
        // Logger la déconnexion
        if ($this->authModel->isLoggedIn()) {
            logMessage("Déconnexion de l'utilisateur: {$_SESSION['user_username']} (ID: {$_SESSION['user_id']})", "INFO");
        }
        
        // Déconnecter via le modèle
        $this->authModel->logout();
        
        // Rediriger vers la page de login
        redirect('/login');
        exit;
    }

    /**
     * Vérifier si l'utilisateur est connecté (middleware)
     */
    public function verifierAuth() {
        if (!$this->authModel->isLoggedIn()) {
            $_SESSION['error'] = "Vous devez être connecté pour accéder à cette page.";
            redirect('/login');
            exit;
        }
    }

    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     * 
     * @param string|array $roles Rôle(s) autorisé(s) (pompiste, station, corporate, admin, superadmin)
     */
    public function verifierRole($roles) {
        $this->verifierAuth();
        
        if (!$this->authModel->hasRole($roles)) {
            $_SESSION['error'] = "Vous n'avez pas les permissions nécessaires.";
            $this->redirigerSelonRole($_SESSION['user_role']);
            exit;
        }
    }

    /**
     * Obtenir l'utilisateur connecté
     * 
     * @return array|null
     */
    public function getUtilisateurConnecte() {
        return $this->authModel->getUser();
    }

    /**
     * Alias pour getUtilisateurConnecte()
     * 
     * @return array|null
     */
    public function getUser() {
        return $this->authModel->getUser();
    }

    /**
     * Rediriger selon le rôle
     * 
     * @param string $role Rôle de l'utilisateur (pompiste, station, corporate, admin, superadmin)
     */
    private function redirigerSelonRole($role) {
        switch ($role) {
            case 'superadmin':
            case 'admin':
                // Administrateurs - accès complet
                redirect('/admin/dashboard');
                break;
                
            case 'corporate':
                // Gestionnaire corporate - vue d'ensemble des stations
                redirect('/admin/corporates');
                break;
                
            case 'station':
                // Gestionnaire de station - gestion d'une station
                redirect('/admin/station-dashboard');
                break;
            
            case 'succursale':
                // Gestionnaire de succursale - interface simplifiée
                redirect('/admin/succursale-dashboard');
                break;
                
            case 'pompiste':
                // Pompiste - interface simplifiée
                redirect('/admin/pompiste-dashboard');
                break;
                
            default:
                // Si rôle inconnu, déconnecter
                $_SESSION['error'] = "Rôle non reconnu. Veuillez contacter l'administrateur.";
                $this->logout();
                break;
        }
    }

    /**
     * Changer le mot de passe de l'utilisateur connecté
     */
    public function changerMotDePasse() {
        $this->verifierAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/settings');
            exit;
        }

        // Valider le token CSRF
        if (!validateCSRFToken(post('csrf_token'))) {
            $_SESSION['error'] = "Token de sécurité invalide.";
            redirect('/settings');
            exit;
        }

        $ancienMotDePasse = $_POST['ancien_mot_de_passe'] ?? '';
        $nouveauMotDePasse = $_POST['nouveau_mot_de_passe'] ?? '';
        $confirmationMotDePasse = $_POST['confirmation_mot_de_passe'] ?? '';

        // Validation
        if (empty($ancienMotDePasse) || empty($nouveauMotDePasse) || empty($confirmationMotDePasse)) {
            $_SESSION['error'] = "Veuillez remplir tous les champs.";
            redirect('/settings');
            exit;
        }

        if ($nouveauMotDePasse !== $confirmationMotDePasse) {
            $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
            redirect('/settings');
            exit;
        }

        // Vérifier la force du mot de passe (minimum 8 caractères)
        if (strlen($nouveauMotDePasse) < 8) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères.";
            redirect('/settings');
            exit;
        }

        // Vérifier l'ancien mot de passe en tentant une connexion
        $user = $this->authModel->getUser();
        $verificationResult = $this->authModel->login($user['username'], $ancienMotDePasse);
        
        if (!$verificationResult['success']) {
            $_SESSION['error'] = "L'ancien mot de passe est incorrect.";
            redirect('/settings');
            exit;
        }

        // Changer le mot de passe
        try {
            $sql = "UPDATE users SET password = :password WHERE id = :id";
            $stmt = Database::getInstance()->getConnection()->prepare($sql);
            $success = $stmt->execute([
                'password' => password_hash($nouveauMotDePasse, PASSWORD_DEFAULT),
                'id' => $_SESSION['user_id']
            ]);
            
            if ($success) {
                logMessage("Changement de mot de passe pour l'utilisateur ID: {$_SESSION['user_id']}", "INFO");
                $_SESSION['success'] = "Mot de passe modifié avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors du changement de mot de passe.";
            }
        } catch (PDOException $e) {
            error_log("Erreur changement mot de passe: " . $e->getMessage());
            $_SESSION['error'] = "Erreur lors du changement de mot de passe.";
        }

        redirect('/settings');
        exit;
    }

    /**
     * Vérifier les permissions pour l'API (retourne JSON)
     */
    public function verifierPermissionsAPI() {
        header('Content-Type: application/json');
        
        if (!$this->authModel->isLoggedIn()) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Non authentifié'
            ]);
            exit;
        }

        $user = $this->authModel->getUser();
        echo json_encode([
            'success' => true,
            'user' => $user
        ]);
        exit;
    }

    /**
     * Rafraîchir la session (pour éviter le timeout)
     */
    public function rafraichirSession() {
        header('Content-Type: application/json');
        
        if ($this->authModel->isLoggedIn()) {
            $_SESSION['last_activity'] = time();
            echo json_encode([
                'success' => true,
                'message' => 'Session rafraîchie'
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Session expirée'
            ]);
        }
        exit;
    }
}
