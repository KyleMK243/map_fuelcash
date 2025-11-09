<?php
/**
 * Gestion des Permissions et Filtres de Données
 */

/**
 * Vérifier si l'utilisateur a accès à une ressource
 * 
 * @param string $resource Type de ressource (station, succursale, pompiste, etc.)
 * @param int $resourceId ID de la ressource
 * @return bool
 */
function hasAccessTo($resource, $resourceId) {
    $userRole = $_SESSION['user_role'] ?? '';
    $userId = $_SESSION['user_id'] ?? 0;
    $stationId = $_SESSION['station_id'] ?? 0;
    
    // Admin a accès à tout
    if (in_array($userRole, ['admin', 'superadmin'])) {
        return true;
    }
    
    switch ($resource) {
        case 'station':
            // Station peut voir ses propres données
            return $userRole === 'station' && $userId == $resourceId;
            
        case 'succursale':
            // Station peut voir ses succursales
            if ($userRole === 'station') {
                return checkStationOwnsSuccursale($userId, $resourceId);
            }
            // Succursale peut voir ses propres données
            if ($userRole === 'succursale') {
                return $userId == $resourceId;
            }
            return false;
            
        case 'pompiste':
            // Station peut voir ses pompistes
            if ($userRole === 'station') {
                return checkStationOwnsPompiste($userId, $resourceId);
            }
            // Succursale peut voir ses pompistes
            if ($userRole === 'succursale') {
                return checkSuccursaleOwnsPompiste($userId, $resourceId);
            }
            // Pompiste peut voir ses propres données
            if ($userRole === 'pompiste') {
                return $userId == $resourceId;
            }
            return false;
            
        case 'pompe':
            // Station peut voir ses pompes
            if ($userRole === 'station') {
                return checkStationOwnsPompe($userId, $resourceId);
            }
            // Succursale peut voir ses pompes
            if ($userRole === 'succursale') {
                return checkSuccursaleOwnsPompe($userId, $resourceId);
            }
            return false;
            
        case 'vente':
            // Chaque rôle peut voir ses ventes
            if ($userRole === 'station') {
                return checkStationOwnsVente($userId, $resourceId);
            }
            if ($userRole === 'succursale') {
                return checkSuccursaleOwnsVente($userId, $resourceId);
            }
            if ($userRole === 'pompiste') {
                return checkPompisteOwnsVente($userId, $resourceId);
            }
            return false;
            
        case 'corporate':
            // Corporate peut voir ses propres données
            return $userRole === 'corporate' && $userId == $resourceId;
            
        case 'vehicule':
            // Corporate peut voir ses véhicules
            return $userRole === 'corporate' && checkCorporateOwnsVehicule($userId, $resourceId);
            
        case 'chauffeur':
            // Corporate peut voir ses chauffeurs
            return $userRole === 'corporate' && checkCorporateOwnsChauffeur($userId, $resourceId);
        
        case 'produit':
            // Station peut voir ses produits
            if ($userRole === 'station') {
                return checkStationOwnsProduit($userId, $resourceId);
            }
            // Succursale peut voir ses produits
            if ($userRole === 'succursale') {
                return checkSuccursaleOwnsProduit($userId, $resourceId);
            }
            return false;
            
        default:
            return false;
    }
}

/**
 * Obtenir le filtre SQL pour les requêtes selon le rôle
 * 
 * @param string $table Nom de la table
 * @return array ['where' => condition SQL, 'params' => paramètres]
 */
function getDataFilter($table) {
    $userRole = $_SESSION['user_role'] ?? '';
    $userId = $_SESSION['user_id'] ?? 0;
    $stationId = $_SESSION['station_id'] ?? 0;
    
    // Admin voit tout
    if (in_array($userRole, ['admin', 'superadmin'])) {
        return ['where' => '1=1', 'params' => []];
    }
    
    switch ($table) {
        case 'succursales':
            if ($userRole === 'station') {
                return ['where' => 'station_id = :station_id', 'params' => ['station_id' => $userId]];
            }
            if ($userRole === 'succursale') {
                return ['where' => 'id = :succursale_id', 'params' => ['succursale_id' => $userId]];
            }
            break;
            
        case 'pompes':
            if ($userRole === 'station') {
                return ['where' => 'station_id = :station_id', 'params' => ['station_id' => $userId]];
            }
            if ($userRole === 'succursale') {
                return ['where' => 'succursale_id = :succursale_id', 'params' => ['succursale_id' => $userId]];
            }
            break;
            
        case 'pompistes':
            if ($userRole === 'station') {
                return ['where' => 'station_id = :station_id', 'params' => ['station_id' => $userId]];
            }
            if ($userRole === 'succursale') {
                return ['where' => 'succursale_id = :succursale_id', 'params' => ['succursale_id' => $userId]];
            }
            if ($userRole === 'pompiste') {
                return ['where' => 'id = :pompiste_id', 'params' => ['pompiste_id' => $userId]];
            }
            break;
            
        case 'ventes':
            if ($userRole === 'station') {
                return ['where' => 'station_id = :station_id', 'params' => ['station_id' => $userId]];
            }
            if ($userRole === 'succursale') {
                return ['where' => 'succursale_id = :succursale_id', 'params' => ['succursale_id' => $userId]];
            }
            if ($userRole === 'pompiste') {
                return ['where' => 'pompiste_id = :pompiste_id', 'params' => ['pompiste_id' => $userId]];
            }
            break;
            
        case 'vehicules':
            if ($userRole === 'corporate') {
                return ['where' => 'corporate_id = :corporate_id', 'params' => ['corporate_id' => $userId]];
            }
            break;
            
        case 'chauffeurs':
            if ($userRole === 'corporate') {
                return ['where' => 'corporate_id = :corporate_id', 'params' => ['corporate_id' => $userId]];
            }
            break;
            
        case 'stations':
            if ($userRole === 'station') {
                return ['where' => 'id = :station_id', 'params' => ['station_id' => $userId]];
            }
            break;
            
        case 'corporates':
            if ($userRole === 'corporate') {
                return ['where' => 'id = :corporate_id', 'params' => ['corporate_id' => $userId]];
            }
            break;
        
        case 'produits':
            if ($userRole === 'station') {
                return ['where' => 'station_id = :station_id', 'params' => ['station_id' => $userId]];
            }
            if ($userRole === 'succursale') {
                return ['where' => 'succursale_id = :succursale_id', 'params' => ['succursale_id' => $userId]];
            }
            break;
    }
    
    // Par défaut, ne rien retourner
    return ['where' => '1=0', 'params' => []];
}

/**
 * Vérifier si une station possède une succursale
 */
function checkStationOwnsSuccursale($stationId, $succursaleId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM succursales WHERE id = ? AND station_id = ?");
    $stmt->execute([$succursaleId, $stationId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une station possède un pompiste
 */
function checkStationOwnsPompiste($stationId, $pompisteId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM pompistes WHERE id = ? AND station_id = ?");
    $stmt->execute([$pompisteId, $stationId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une succursale possède un pompiste
 */
function checkSuccursaleOwnsPompiste($succursaleId, $pompisteId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM pompistes WHERE id = ? AND succursale_id = ?");
    $stmt->execute([$pompisteId, $succursaleId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une station possède une pompe
 */
function checkStationOwnsPompe($stationId, $pompeId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM pompes WHERE id = ? AND station_id = ?");
    $stmt->execute([$pompeId, $stationId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une succursale possède une pompe
 */
function checkSuccursaleOwnsPompe($succursaleId, $pompeId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM pompes WHERE id = ? AND succursale_id = ?");
    $stmt->execute([$pompeId, $succursaleId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une station possède une vente
 */
function checkStationOwnsVente($stationId, $venteId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM ventes WHERE id = ? AND station_id = ?");
    $stmt->execute([$venteId, $stationId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une succursale possède une vente
 */
function checkSuccursaleOwnsVente($succursaleId, $venteId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM ventes WHERE id = ? AND succursale_id = ?");
    $stmt->execute([$venteId, $succursaleId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si un pompiste possède une vente
 */
function checkPompisteOwnsVente($pompisteId, $venteId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM ventes WHERE id = ? AND pompiste_id = ?");
    $stmt->execute([$venteId, $pompisteId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si un corporate possède un véhicule
 */
function checkCorporateOwnsVehicule($corporateId, $vehiculeId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM vehicules WHERE id = ? AND corporate_id = ?");
    $stmt->execute([$vehiculeId, $corporateId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si un corporate possède un chauffeur
 */
function checkCorporateOwnsChauffeur($corporateId, $chauffeurId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM chauffeurs WHERE id = ? AND corporate_id = ?");
    $stmt->execute([$chauffeurId, $corporateId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une station possède un produit
 */
function checkStationOwnsProduit($stationId, $produitId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM produits WHERE id = ? AND station_id = ?");
    $stmt->execute([$produitId, $stationId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Vérifier si une succursale possède un produit
 */
function checkSuccursaleOwnsProduit($succursaleId, $produitId) {
    global $db;
    $stmt = $db->prepare("SELECT COUNT(*) FROM produits WHERE id = ? AND succursale_id = ?");
    $stmt->execute([$produitId, $succursaleId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Obtenir l'ID de l'entité selon le rôle
 * 
 * @return array ['type' => type d'entité, 'id' => ID]
 */
function getCurrentEntity() {
    $userRole = $_SESSION['user_role'] ?? '';
    $userId = $_SESSION['user_id'] ?? 0;
    $stationId = $_SESSION['station_id'] ?? 0;
    
    switch ($userRole) {
        case 'station':
            return ['type' => 'station', 'id' => $userId];
        case 'succursale':
            return ['type' => 'succursale', 'id' => $userId, 'station_id' => $stationId];
        case 'pompiste':
            return ['type' => 'pompiste', 'id' => $userId, 'station_id' => $stationId];
        case 'corporate':
            return ['type' => 'corporate', 'id' => $userId];
        case 'admin':
        case 'superadmin':
            return ['type' => 'admin', 'id' => $userId];
        default:
            return ['type' => 'unknown', 'id' => 0];
    }
}
