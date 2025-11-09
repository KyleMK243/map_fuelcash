<?php
/**
 * Contrôleur pour la gestion des pompes
 */

require_once __DIR__ . '/../Config/database.php';

class PompeController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer une nouvelle pompe
     */
    public function create() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données selon le rôle
            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;
            
            // Déterminer station_id et succursale_id
            if ($userRole === 'station') {
                $stationId = $userId;
                $succursaleId = null;
            } elseif ($userRole === 'succursale') {
                $stationId = $_SESSION['station_id'] ?? 0;
                $succursaleId = $userId;
            } else {
                return $this->jsonResponse(false, 'Rôle non autorisé');
            }
            
            $codePompe = sanitizeInput($_POST['code_pompe'] ?? '');
            $typeProduit = sanitizeInput($_POST['type_produit'] ?? 'essence');
            $latitude = sanitizeInput($_POST['latitude'] ?? '');
            $longitude = sanitizeInput($_POST['longitude'] ?? '');
            $statut = sanitizeInput($_POST['statut'] ?? 'active');

            // Validation
            if (empty($codePompe) || $stationId === 0) {
                return $this->jsonResponse(false, 'Le code pompe est requis');
            }

            // Vérifier si le code pompe existe déjà
            if ($succursaleId) {
                $checkSql = "SELECT id FROM pompes WHERE succursale_id = :succursale_id AND code_pompe = :code_pompe LIMIT 1";
                $checkStmt = $this->db->prepare($checkSql);
                $checkStmt->execute(['succursale_id' => $succursaleId, 'code_pompe' => $codePompe]);
            } else {
                $checkSql = "SELECT id FROM pompes WHERE station_id = :station_id AND code_pompe = :code_pompe LIMIT 1";
                $checkStmt = $this->db->prepare($checkSql);
                $checkStmt->execute(['station_id' => $stationId, 'code_pompe' => $codePompe]);
            }
            
            if ($checkStmt->fetch()) {
                return $this->jsonResponse(false, 'Ce code pompe existe déjà pour cette station');
            }

            // Insérer la pompe
            $sql = "INSERT INTO pompes (station_id, succursale_id, code_pompe, type_produit, latitude, longitude, statut) 
                    VALUES (:station_id, :succursale_id, :code_pompe, :type_produit, :latitude, :longitude, :statut)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'station_id' => $stationId,
                'succursale_id' => $succursaleId,
                'code_pompe' => $codePompe,
                'type_produit' => $typeProduit,
                'latitude' => !empty($latitude) ? $latitude : null,
                'longitude' => !empty($longitude) ? $longitude : null,
                'statut' => $statut
            ]);

            return $this->jsonResponse(true, 'Pompe créée avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur création pompe: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création de la pompe');
        }
    }

    /**
     * Récupérer les pompes d'une station
     */
    public function getByStation() {
        try {
            // Obtenir le filtre de sécurité
            $filter = getDataFilter('pompes');
            
            $sql = "SELECT id, code_pompe, type_produit, latitude, longitude, statut, created_at 
                    FROM pompes 
                    WHERE " . $filter['where'] . " 
                    ORDER BY code_pompe ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($filter['params']);
            $pompes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Pompes récupérées', ['pompes' => $pompes]);

        } catch (PDOException $e) {
            error_log("Erreur récupération pompes: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération des pompes');
        }
    }

    /**
     * Supprimer une pompe
     */
    public function delete($id) {
        try {
            // Vérifier l'accès
            if (!hasAccessTo('pompe', $id)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }
            
            $sql = "DELETE FROM pompes WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $this->jsonResponse(true, 'Pompe supprimée avec succès');

        } catch (PDOException $e) {
            error_log("Erreur suppression pompe: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la suppression de la pompe');
        }
    }

    /**
     * Réponse JSON standardisée
     */
    private function jsonResponse($success, $message, $data = []) {
        header('Content-Type: application/json');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $data));
        exit;
    }
}
