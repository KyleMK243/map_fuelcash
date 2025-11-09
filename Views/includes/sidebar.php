<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <img src="<?php echo BASE_URL; ?>/Public/img/icons/logo.jpeg" 
                     alt="Logo" 
                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <i data-feather="droplet" style="display: none;"></i>
            </div>
            <span class="sidebar-logo-text">EcoFuelTrack</span>
        </div>
        
        <!-- User Profile -->
        <div class="sidebar-user">
            <img src="<?php echo BASE_URL; ?>/Public/img/avatars/admin-avatar.png" 
                 alt="Admin" 
                 class="sidebar-user-avatar"
                 onerror="this.src='<?php echo BASE_URL; ?>/Public/img/avatars/avatar-2.jpg'">
            <div class="sidebar-user-welcome">Bienvenue</div>
            <div class="sidebar-user-name">
                <?php echo isset($_SESSION['user_name']) ? e($_SESSION['user_name']) : 'Super Admin'; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar Menu -->
    <nav>
        <ul class="sidebar-menu">
            <?php 
            $userRole = $_SESSION['user_role'] ?? 'admin';
            
            // Menu pour les STATIONS
            if ($userRole === 'station'): ?>
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-dashboard" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-dashboard') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="home"></i>
                        </span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-succursales" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-succursales') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="map-pin"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Succursales</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-carte" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-carte') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="map"></i>
                        </span>
                        <span class="sidebar-menu-text">Carte</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-pompes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-pompes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="droplet"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Pompes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-pompistes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-pompistes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="users"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Pompistes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-affectations" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-affectations') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="link"></i>
                        </span>
                        <span class="sidebar-menu-text">Affectations</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-clients" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-clients') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="briefcase"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Clients</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-ventes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-ventes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="shopping-cart"></i>
                        </span>
                        <span class="sidebar-menu-text">Ventes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-rapports" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-rapports') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="bar-chart-2"></i>
                        </span>
                        <span class="sidebar-menu-text">Rapports</span>
                    </a>
                </li>
            
            <?php elseif ($userRole === 'succursale'): ?>
                <!-- Menu pour SUCCURSALE -->
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/succursale-dashboard" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'succursale-dashboard') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="home"></i>
                        </span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/succursale-pompes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'succursale-pompes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="droplet"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Pompes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/succursale-pompistes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'succursale-pompistes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="users"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Pompistes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-affectations" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-affectations') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="link"></i>
                        </span>
                        <span class="sidebar-menu-text">Affectations</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/succursale-clients" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'succursale-clients') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="briefcase"></i>
                        </span>
                        <span class="sidebar-menu-text">Mes Clients</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/succursale-ventes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'succursale-ventes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="shopping-cart"></i>
                        </span>
                        <span class="sidebar-menu-text">Ventes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/succursale-rapports" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'succursale-rapports') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="bar-chart-2"></i>
                        </span>
                        <span class="sidebar-menu-text">Rapports</span>
                    </a>
                </li>
            
            <?php elseif ($userRole === 'pompiste'): ?>
                <!-- Menu pour POMPISTE -->
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/pompiste-dashboard" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'pompiste-dashboard') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="home"></i>
                        </span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/pompiste-ventes" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'pompiste-ventes') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="shopping-cart"></i>
                        </span>
                        <span class="sidebar-menu-text">Ventes</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/pompiste-rapports" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'pompiste-rapports') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="bar-chart-2"></i>
                        </span>
                        <span class="sidebar-menu-text">Rapports</span>
                    </a>
                </li>
            
            <?php elseif ($userRole === 'corporate'): ?>
                <!-- Menu pour CORPORATE -->
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporates" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporates') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="home"></i>
                        </span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporate-chauffeurs" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporate-chauffeurs') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="users"></i>
                        </span>
                        <span class="sidebar-menu-text">Chauffeurs</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporate-vehicules" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporate-vehicules') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="truck"></i>
                        </span>
                        <span class="sidebar-menu-text">Véhicules</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporate-approvisionnements" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporate-approvisionnements') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="droplet"></i>
                        </span>
                        <span class="sidebar-menu-text">Approvisionnements</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporate-fleet" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporate-fleet') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="map"></i>
                        </span>
                        <span class="sidebar-menu-text">Fleet Management</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporate-rapports" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporate-rapports') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="bar-chart-2"></i>
                        </span>
                        <span class="sidebar-menu-text">Rapports</span>
                    </a>
                </li>
            
            <?php else: ?>
                <!-- Menu pour ADMIN/SUPERADMIN -->
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/dashboard" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'dashboard') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="home"></i>
                        </span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/corporates" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'corporates') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="briefcase"></i>
                        </span>
                        <span class="sidebar-menu-text">Gestion Corporate</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/stations" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'stations') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="map-pin"></i>
                        </span>
                        <span class="sidebar-menu-text">Gestion des Stations</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-status" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-status') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="activity"></i>
                        </span>
                        <span class="sidebar-menu-text">État des Stations</span>
                        <span class="sidebar-menu-badge">5</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/station-map" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'station-map') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="map"></i>
                        </span>
                        <span class="sidebar-menu-text">Carte des Stations</span>
                    </a>
                </li>
                
                <li class="sidebar-menu-item">
                    <a href="<?php echo BASE_URL; ?>/admin/statistics" 
                       class="sidebar-menu-link <?php echo (isset($currentPage) && $currentPage === 'statistics') ? 'active' : ''; ?>">
                        <span class="sidebar-menu-icon">
                            <i data-feather="bar-chart-2"></i>
                        </span>
                        <span class="sidebar-menu-text">Statistiques</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>
