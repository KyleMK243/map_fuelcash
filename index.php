<?php
/**
 * Point d'entrée principal de l'application SafariSmartMobily
 * Gère le routage et la sécurité
 */

// Chargement de la configuration et initialisation
require_once __DIR__ . '/Config/init.php';

// Récupérer l'URL demandée (juste le chemin, sans query string)
$request_uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Déduire le chemin de base (exemple : /HarakaWays)
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$base_path = rtrim(str_replace('\\', '/', $script_name), '/');

// Extraire la route en enlevant le chemin de base
$route = '/';
if (strpos($request_uri, $base_path) === 0) {
    $route = substr($request_uri, strlen($base_path));
}
$route = trim($route, '/');

// Si route vide, on met 'index'
if (empty($route)) {
    $route = 'index';
}

// Validation de la route (sécurité contre path traversal)
if (preg_match('/\.\./', $route) || preg_match('/[^a-zA-Z0-9\-_\/]/', $route)) {
    http_response_code(400);
    die('Route invalide');
}

define('CURRENT_ROUTE', $route);

// Méthode HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Switch des routes
switch ($route) {
    case 'index':
        // Rediriger vers login si non connecté, sinon dashboard
        if (isLoggedIn()) {
            redirect('/admin/dashboard');
        } else {
            redirect('/login');
        }
        break;
    
    // Routes Admin
    case 'admin/dashboard':
        require_once __DIR__ . '/Controller/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->afficherDashboard();
        break;
    
    case 'admin/corporates':
        // Si c'est un corporate, afficher son dashboard
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'corporate') {
            require VIEW_PATH . '/admin/corporate-dashboard.php';
        } else {
            // Sinon, afficher la liste des corporates (admin)
            require VIEW_PATH . '/admin/corporates.php';
        }
        break;
    
    case 'admin/stations':
        require VIEW_PATH . '/admin/stations.php';
        break;
    
    case 'admin/station-status':
        require VIEW_PATH . '/admin/station-status.php';
        break;
    
    case 'admin/station-map':
        require VIEW_PATH . '/admin/station-map.php';
        break;
    
    case 'admin/station-dashboard':
        require VIEW_PATH . '/admin/station-dashboard.php';
        break;
    
    case 'admin/station-succursales':
        require VIEW_PATH . '/admin/station-succursales.php';
        break;
    
    case 'admin/station-carte':
        require VIEW_PATH . '/admin/station-carte.php';
        break;
    
    case 'admin/station-pompes':
        require VIEW_PATH . '/admin/station-pompes.php';
        break;
    
    case 'admin/station-pompistes':
        require VIEW_PATH . '/admin/station-pompistes.php';
        break;
    
    case 'admin/station-clients':
        require VIEW_PATH . '/admin/station-clients.php';
        break;
    
    case 'admin/station-ventes':
        require VIEW_PATH . '/admin/station-ventes.php';
        break;
    
    case 'admin/station-rapports':
        require VIEW_PATH . '/admin/station-rapports.php';
        break;
    
    case 'admin/station-affectations':
        require VIEW_PATH . '/admin/station-affectations.php';
        break;
    
    case 'admin/succursale-dashboard':
        require VIEW_PATH . '/admin/succursale-dashboard.php';
        break;
    
    case 'admin/succursale-pompes':
        require VIEW_PATH . '/admin/station-pompes.php';
        break;
    
    case 'admin/succursale-pompistes':
        require VIEW_PATH . '/admin/station-pompistes.php';
        break;
    
    case 'admin/succursale-clients':
        require VIEW_PATH . '/admin/station-clients.php';
        break;
    
    case 'admin/succursale-ventes':
        require VIEW_PATH . '/admin/station-ventes.php';
        break;
    
    case 'admin/succursale-rapports':
        require VIEW_PATH . '/admin/station-rapports.php';
        break;
    
    case 'admin/pompiste-dashboard':
        require VIEW_PATH . '/admin/pompiste-dashboard.php';
        break;
    
    case 'admin/pompiste-ventes':
        require VIEW_PATH . '/admin/pompiste-dashboard.php';
        break;
    
    case 'admin/pompiste-rapports':
        require VIEW_PATH . '/admin/pompiste-rapports.php';
        break;
    
    case 'admin/corporate-chauffeurs':
        require VIEW_PATH . '/admin/corporate-chauffeurs.php';
        break;
    
    case 'admin/corporate-vehicules':
        require VIEW_PATH . '/admin/corporate-vehicules.php';
        break;
    
    case 'admin/corporate-fleet':
        require VIEW_PATH . '/admin/corporate-fleet.php';
        break;
    
    case 'admin/corporate-rapports':
        require VIEW_PATH . '/admin/corporate-rapports.php';
        break;
    
    case 'admin/corporate-approvisionnements':
        require VIEW_PATH . '/admin/corporate-approvisionnements.php';
        break;
    
    case 'admin/statistics':
        require VIEW_PATH . '/admin/statistics.php';
        break;
    
    case 'settings':
        require VIEW_PATH . '/admin/settings.php';
        break;
    
    case 'notifications':
        require VIEW_PATH . '/admin/notifications.php';
        break;
    
    case 'login':
        require_once __DIR__ . '/Controller/AuthController.php';
        $authController = new AuthController();
        
        if ($method === 'POST') {
            $authController->login();
        } else {
            $authController->afficherLogin();
        }
        break;
    
    case 'logout':
        require_once __DIR__ . '/Controller/AuthController.php';
        $authController = new AuthController();
        $authController->logout();
        break;
    
    case 'change-password':
        require_once __DIR__ . '/Controller/AuthController.php';
        $authController = new AuthController();
        $authController->changerMotDePasse();
        break;
    
    // API Routes
    case 'api/auth/check':
        require_once __DIR__ . '/Controller/AuthController.php';
        $authController = new AuthController();
        $authController->verifierPermissionsAPI();
        break;
    
    case 'api/auth/refresh':
        require_once __DIR__ . '/Controller/AuthController.php';
        $authController = new AuthController();
        $authController->rafraichirSession();
        break;
    
    // API Dashboard
    case 'api/dashboard/stats':
        require_once __DIR__ . '/Controller/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->getStatistiquesJSON();
        break;
    
    case 'api/dashboard/ravitaillements':
        require_once __DIR__ . '/Controller/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->getRavitaillementsJSON();
        break;
    
    case 'api/dashboard/graphique':
        require_once __DIR__ . '/Controller/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->getGraphiqueJSON();
        break;
    
    case 'api/dashboard/refresh':
        require_once __DIR__ . '/Controller/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->rafraichirStats();
        break;
    
    // API Succursales
    case 'api/succursales':
        require_once __DIR__ . '/Controller/SuccursaleController.php';
        $controller = new SuccursaleController();
        $controller->getByStation();
        break;
    
    case 'api/succursales/create':
        require_once __DIR__ . '/Controller/SuccursaleController.php';
        $controller = new SuccursaleController();
        $controller->create();
        break;
    
    // API Pompes
    case 'api/pompes':
        require_once __DIR__ . '/Controller/PompeController.php';
        $controller = new PompeController();
        $controller->getByStation();
        break;
    
    case 'api/pompes/create':
        require_once __DIR__ . '/Controller/PompeController.php';
        $controller = new PompeController();
        $controller->create();
        break;
    
    // API Pompistes
    case 'api/pompistes':
        require_once __DIR__ . '/Controller/PompisteController.php';
        $controller = new PompisteController();
        $controller->getByStation();
        break;
    
    case 'api/pompistes/create':
        require_once __DIR__ . '/Controller/PompisteController.php';
        $controller = new PompisteController();
        $controller->create();
        break;
    
    // API Affectations
    case 'api/affectations':
        require_once __DIR__ . '/Controller/AffectationController.php';
        $controller = new AffectationController();
        $controller->getAffectations();
        break;
    
    case 'api/affectations/affecter':
        require_once __DIR__ . '/Controller/AffectationController.php';
        $controller = new AffectationController();
        $controller->affecter();
        break;
    
    case 'api/affectations/desaffecter':
        require_once __DIR__ . '/Controller/AffectationController.php';
        $controller = new AffectationController();
        $controller->desaffecter();
        break;
    
    // API Approvisionnements
    case 'api/approvisionnements':
        require_once __DIR__ . '/Controller/ApprovisionnementController.php';
        $controller = new ApprovisionnementController();
        $controller->getByCorporate();
        break;
    
    case 'api/approvisionnements/create':
        require_once __DIR__ . '/Controller/ApprovisionnementController.php';
        $controller = new ApprovisionnementController();
        $controller->create();
        break;

    // Page 404 par défaut
    default:
        // Routes dynamiques pour delete
        if (preg_match('#^api/succursales/delete/(\d+)$#', $route, $matches)) {
            require_once __DIR__ . '/Controller/SuccursaleController.php';
            $controller = new SuccursaleController();
            $controller->delete($matches[1]);
            break;
        }
        
        if (preg_match('#^api/pompes/delete/(\d+)$#', $route, $matches)) {
            require_once __DIR__ . '/Controller/PompeController.php';
            $controller = new PompeController();
            $controller->delete($matches[1]);
            break;
        }
        
        if (preg_match('#^api/pompistes/delete/(\d+)$#', $route, $matches)) {
            require_once __DIR__ . '/Controller/PompisteController.php';
            $controller = new PompisteController();
            $controller->delete($matches[1]);
            break;
        }
        
        if (preg_match('#^api/approvisionnements/cancel/(\d+)$#', $route, $matches)) {
            require_once __DIR__ . '/Controller/ApprovisionnementController.php';
            $controller = new ApprovisionnementController();
            $controller->cancel($matches[1]);
            break;
        }
        
        http_response_code(404);
        if (APP_DEBUG) {
            echo '<h1>404 - Page non trouvée</h1>';
            echo '<p>Route demandée : <code>' . e($route) . '</code></p>';
        } else {
            echo '404 - Page non trouvée';
        }
        break;
}
