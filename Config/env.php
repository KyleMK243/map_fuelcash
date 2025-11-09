<?php
/**
 * Configuration des variables d'environnement
 * Détection automatique développement/production
 */

// Détection de l'environnement
$host = $_SERVER['HTTP_HOST'] ?? '';
$isProduction = !in_array($host, ['localhost', '127.0.0.1', 'localhost:80']) && 
                strpos($host, 'localhost') === false;

if ($isProduction) {
    // ===================================
    // CONFIGURATION PRODUCTION
    // ===================================
    putenv('DB_HOST=localhost');
    putenv('DB_NAME=ngla4195_fuelcash');
    putenv('DB_USER=ngla4195_fuelcash');
    putenv('DB_PASS=B)httbt9JNSo');
    
    // Application
    define('APP_ENV', 'production');
    define('APP_DEBUG', false);
    
    // Sécurité renforcée
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(0);
    
} else {
    // ===================================
    // CONFIGURATION DÉVELOPPEMENT
    // ===================================
    putenv('DB_HOST=localhost');
    putenv('DB_NAME=ecofueltrack');
    putenv('DB_USER=root');
    putenv('DB_PASS=');
    
    // Application
    define('APP_ENV', 'development');
    define('APP_DEBUG', true);
    
    // Afficher les erreurs en dev
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

// Configuration commune
putenv('DB_CHARSET=utf8mb4');

// Logs
if ($isProduction) {
    ini_set('error_log', __DIR__ . '/../logs/error.log');
}
