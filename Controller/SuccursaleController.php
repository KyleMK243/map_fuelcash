<?php
/**
 * Contrôleur pour la gestion des succursales
 */

require_once __DIR__ . '/../Config/database.php';

class SuccursaleController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer une nouvelle succursale
     */
    public function create() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données
            $stationId = (int)($_POST['station_id'] ?? 0);
            $nomSuccursale = sanitizeInput($_POST['nom_succursale'] ?? '');
            $adresse = sanitizeInput($_POST['adresse'] ?? '');
            $ville = sanitizeInput($_POST['ville'] ?? '');
            $telephone = sanitizeInput($_POST['telephone'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $latitude = sanitizeInput($_POST['latitude'] ?? '');
            $longitude = sanitizeInput($_POST['longitude'] ?? '');
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($nomSuccursale) || empty($adresse) || $stationId === 0) {
                return $this->jsonResponse(false, 'Le nom, l\'adresse et la station sont requis');
            }

            // Préparer les données
            $data = [
                'station_id' => $stationId,
                'nom_succursale' => $nomSuccursale,
                'adresse' => $adresse,
                'ville' => $ville,
                'telephone' => $telephone,
                'email' => $email,
                'latitude' => !empty($latitude) ? $latitude : null,
                'longitude' => !empty($longitude) ? $longitude : null,
                'status' => 'active'
            ];

            // Ajouter username et password si fournis
            if (!empty($username)) {
                // Vérifier si le username existe déjà
                $checkSql = "SELECT id FROM succursales WHERE username = :username LIMIT 1";
                $checkStmt = $this->db->prepare($checkSql);
                $checkStmt->execute(['username' => $username]);
                
                if ($checkStmt->fetch()) {
                    return $this->jsonResponse(false, 'Ce nom d\'utilisateur existe déjà');
                }

                $data['username'] = $username;
                
                if (!empty($password)) {
                    $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                }
            }

            // Construire la requête SQL dynamiquement
            $fields = array_keys($data);
            $placeholders = array_map(function($field) { return ":$field"; }, $fields);
            
            $sql = "INSERT INTO succursales (" . implode(', ', $fields) . ") 
                    VALUES (" . implode(', ', $placeholders) . ")";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            return $this->jsonResponse(true, 'Succursale créée avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur création succursale: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création de la succursale');
        }
    }

    /**
     * Récupérer les succursales d'une station
     */
    public function getByStation() {
        try {
            // Obtenir le filtre de sécurité selon le rôle
            $filter = getDataFilter('succursales');
            
            // Construire la requête avec le filtre
            $sql = "SELECT * FROM succursales WHERE " . $filter['where'] . " ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($filter['params']);
            
            $succursales = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Succursales récupérées', ['succursales' => $succursales]);

        } catch (PDOException $e) {
            error_log("Erreur récupération succursales: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération des succursales');
        }
    }

    /**
     * Supprimer une succursale
     */
    public function delete($id) {
        try {
            // Vérifier le token CSRF
            if (!$this->verifyCsrf()) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }
            
            // Vérifier que l'utilisateur a accès à cette succursale
            if (!hasAccessTo('succursale', $id)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }
            
            $sql = "DELETE FROM succursales WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $this->jsonResponse(true, 'Succursale supprimée avec succès');

        } catch (PDOException $e) {
            error_log("Erreur suppression succursale: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la suppression de la succursale');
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
