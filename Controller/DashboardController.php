<?php
/**
 * Controller Dashboard
 * Gère l'affichage et les données du tableau de bord
 */

require_once ROOT_PATH . '/Model/Dashboard.php';
require_once ROOT_PATH . '/Controller/AuthController.php';

class DashboardController {
    
    private $dashboardModel;
    private $authController;
    
    public function __construct() {
        $this->dashboardModel = new Dashboard();
        $this->authController = new AuthController();
    }

    /**
     * Afficher le dashboard principal
     */
    public function afficherDashboard() {
        // Vérifier l'authentification
        $this->authController->verifierAuth();
        
        // Récupérer l'utilisateur connecté
        $user = $this->authController->getUtilisateurConnecte();
        
        // Récupérer les données selon le rôle
        switch ($user['role']) {
            case 'superadmin':
            case 'admin':
                // Vue complète pour les admins
                $stats = $this->dashboardModel->getStatistiquesGlobales();
                $ravitaillements_recents = $this->dashboardModel->getRavitaillementsRecents(5);
                $top_corporates = $this->dashboardModel->getStatistiquesParCorporate(5);
                $alertes = $this->dashboardModel->getAlertes();
                $stations = $this->dashboardModel->getStationsAvecCoordonnees();
                break;
                
            case 'corporate':
                // Vue limitée au corporate
                $stats = $this->dashboardModel->getStatistiquesGlobales();
                $ravitaillements_recents = $this->dashboardModel->getRavitaillementsRecents(5);
                $top_corporates = [];
                $alertes = [];
                $stations = $this->dashboardModel->getStationsAvecCoordonnees();
                break;
                
            case 'station':
                // Vue limitée à la station
                $stats = $this->dashboardModel->getStatistiquesGlobales();
                $ravitaillements_recents = $this->dashboardModel->getRavitaillementsRecents(5);
                $top_corporates = [];
                $alertes = [];
                $stations = $this->dashboardModel->getStationsAvecCoordonnees();
                break;
                
            case 'pompiste':
                // Vue simplifiée pour pompiste
                $stats = [];
                $ravitaillements_recents = $this->dashboardModel->getRavitaillementsRecents(5);
                $top_corporates = [];
                $alertes = [];
                $stations = [];
                break;
                
            default:
                $stats = [];
                $ravitaillements_recents = [];
                $top_corporates = [];
                $alertes = [];
                $stations = [];
                break;
        }
        
        // Les variables sont maintenant disponibles directement dans la vue
        require VIEW_PATH . '/admin/dashboard.php';
    }

    /**
     * Obtenir les données pour les administrateurs
     * 
     * @return array
     */
    private function getDonneesAdmin() {
        return [
            'stats' => $this->dashboardModel->getStatistiquesGlobales(),
            'ravitaillements_recents' => $this->dashboardModel->getRavitaillementsRecents(10),
            'stats_carburant' => $this->dashboardModel->getStatistiquesParCarburant(),
            'top_stations' => $this->dashboardModel->getStatistiquesParStation(5),
            'top_corporates' => $this->dashboardModel->getStatistiquesParCorporate(5),
            'graphique_7jours' => $this->dashboardModel->getGraphiqueRavitaillements7Jours(),
            'alertes' => $this->dashboardModel->getAlertes()
        ];
    }

    /**
     * Obtenir les données pour un corporate
     * 
     * @param array $user Utilisateur connecté
     * @return array
     */
    private function getDonneesCorporate($user) {
        // TODO: Lier l'utilisateur à son corporate_id
        // Pour l'instant, on retourne des données génériques
        return [
            'stats' => $this->dashboardModel->getStatistiquesGlobales(),
            'ravitaillements_recents' => $this->dashboardModel->getRavitaillementsRecents(10)
        ];
    }

    /**
     * Obtenir les données pour une station
     * 
     * @param array $user Utilisateur connecté
     * @return array
     */
    private function getDonneesStation($user) {
        // TODO: Lier l'utilisateur à sa station_id
        return [
            'stats' => $this->dashboardModel->getStatistiquesGlobales(),
            'ravitaillements_recents' => $this->dashboardModel->getRavitaillementsRecents(10)
        ];
    }

    /**
     * Obtenir les données pour un pompiste
     * 
     * @param array $user Utilisateur connecté
     * @return array
     */
    private function getDonneesPompiste($user) {
        return [
            'ravitaillements_recents' => $this->dashboardModel->getRavitaillementsRecents(5)
        ];
    }

    /**
     * API: Obtenir les statistiques en JSON
     */
    public function getStatistiquesJSON() {
        $this->authController->verifierAuth();
        
        header('Content-Type: application/json');
        
        $stats = $this->dashboardModel->getStatistiquesGlobales();
        echo json_encode([
            'success' => true,
            'data' => $stats
        ]);
        exit;
    }

    /**
     * API: Obtenir les ravitaillements récents en JSON
     */
    public function getRavitaillementsJSON() {
        $this->authController->verifierAuth();
        
        header('Content-Type: application/json');
        
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $ravitaillements = $this->dashboardModel->getRavitaillementsRecents($limit);
        
        echo json_encode([
            'success' => true,
            'data' => $ravitaillements
        ]);
        exit;
    }

    /**
     * API: Obtenir les données du graphique
     */
    public function getGraphiqueJSON() {
        $this->authController->verifierAuth();
        
        header('Content-Type: application/json');
        
        $data = $this->dashboardModel->getGraphiqueRavitaillements7Jours();
        
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        exit;
    }

    /**
     * API: Rafraîchir les statistiques
     */
    public function rafraichirStats() {
        $this->authController->verifierAuth();
        
        header('Content-Type: application/json');
        
        $user = $this->authController->getUtilisateurConnecte();
        
        $data = [];
        switch ($user['role']) {
            case 'superadmin':
            case 'admin':
                $data = $this->getDonneesAdmin();
                break;
            default:
                $data = [
                    'stats' => $this->dashboardModel->getStatistiquesGlobales()
                ];
                break;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        exit;
    }
}
