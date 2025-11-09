<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - EcoFuelTrack' : 'EcoFuelTrack - Super Admin'; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>/Public/img/icons/logo.jpeg">
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Plus -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/Public/css/styles.css">
    
    <?php if (isset($additionalCSS)): ?>
        <?php echo $additionalCSS; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="admin-wrapper">
        <?php require_once VIEW_PATH . '/includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <nav class="navbar navbar-expand navbar-light navbar-bg">
                <button class="sidebar-toggle-btn" id="toggleSidebar" onclick="toggleSidebar()">
                    <i data-feather="menu"></i>
                </button>

                <div class="navbar-collapse collapse">
                    <ul class="navbar-nav navbar-align">
                        <!-- Notifications -->
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
                                <div class="position-relative">
                                    <i class="align-middle" data-feather="bell"></i>
                                    <span class="indicator">0</span>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
                                <div class="dropdown-menu-header">Aucune nouvelle notification</div>
                                <div class="list-group"></div>
                                <div class="dropdown-menu-footer">
                                    <a href="<?php echo BASE_URL; ?>/notifications" class="text-muted">Voir toutes les notifications</a>
                                </div>
                            </div>
                        </li>

                        <!-- Profil & Paramètres -->
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                                <i class="align-middle" data-feather="settings"></i>
                            </a>
                            <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                                <img src="<?php 
                                    echo isset($_SESSION['utilisateur']['photo']) && !empty($_SESSION['utilisateur']['photo']) 
                                        ? BASE_URL . '/Public/img/avatars/' . htmlspecialchars($_SESSION['utilisateur']['photo']) 
                                        : BASE_URL . '/Public/img/avatars/default-avatar.JPG'; 
                                ?>" 
                                class="avatar img-fluid rounded me-1" 
                                alt="<?php echo htmlspecialchars($_SESSION['utilisateur']['nom_complet'] ?? 'Super Admin'); ?>" />

                                <span class="text-dark">
                                    <?php echo htmlspecialchars($_SESSION['utilisateur']['nom_complet'] ?? 'Super Admin'); ?>
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/profile">
                                    <i class="align-middle me-1" data-feather="user"></i> Profil
                                </a>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/rapports">
                                    <i class="align-middle me-1" data-feather="bar-chart-2"></i> Rapports
                                </a>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/settings">
                                    <i class="align-middle me-1" data-feather="settings"></i> Configuration
                                </a>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/centre-aide">
                                    <i class="align-middle me-1" data-feather="help-circle"></i> Centre d'aide
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php echo BASE_URL; ?>/logout">
                                    <i class="align-middle me-1" data-feather="log-out"></i> Déconnexion
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Dashboard Content -->
            <div class="dashboard-content">
