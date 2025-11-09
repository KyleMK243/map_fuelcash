<?php
/**
 * Contrôleur pour la gestion des stations
 */

require_once __DIR__ . '/../Config/database.php';

class StationController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer une nouvelle station
     */
    public function create() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données
            $nom = sanitizeInput($_POST['name'] ?? '');
            $adresse = sanitizeInput($_POST['address'] ?? '');
            $latitude = sanitizeInput($_POST['latitude'] ?? '');
            $longitude = sanitizeInput($_POST['longitude'] ?? '');
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($nom) || empty($adresse)) {
                return $this->jsonResponse(false, 'Le nom et l\'adresse sont requis');
            }

            // Préparer les données
            $data = [
                'nom' => $nom,
                'adresse' => $adresse,
                'latitude' => !empty($latitude) ? $latitude : null,
                'longitude' => !empty($longitude) ? $longitude : null,
                'statut' => 'actif'
            ];

            // Ajouter username et password si fournis
            if (!empty($username)) {
                // Vérifier si le username existe déjà
                $checkSql = "SELECT id FROM stations WHERE username = :username LIMIT 1";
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
            
            $sql = "INSERT INTO stations (" . implode(', ', $fields) . ") 
                    VALUES (" . implode(', ', $placeholders) . ")";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            return $this->jsonResponse(true, 'Station créée avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur création station: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création de la station');
        }
    }

    /**
     * Mettre à jour une station
     */
    public function update($id) {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données
            $nom = sanitizeInput($_POST['name'] ?? '');
            $adresse = sanitizeInput($_POST['address'] ?? '');
            $statut = sanitizeInput($_POST['status'] ?? 'actif');
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($nom)) {
                return $this->jsonResponse(false, 'Le nom est requis');
            }

            // Préparer les données
            $data = [
                'nom' => $nom,
                'adresse' => $adresse,
                'statut' => $statut,
                'id' => $id
            ];

            $updateFields = ['nom = :nom', 'adresse = :adresse', 'statut = :statut'];

            // Ajouter username si fourni
            if (!empty($username)) {
                // Vérifier si le username existe déjà (sauf pour cette station)
                $checkSql = "SELECT id FROM stations WHERE username = :username AND id != :id LIMIT 1";
                $checkStmt = $this->db->prepare($checkSql);
                $checkStmt->execute(['username' => $username, 'id' => $id]);
                
                if ($checkStmt->fetch()) {
                    return $this->jsonResponse(false, 'Ce nom d\'utilisateur existe déjà');
                }

                $data['username'] = $username;
                $updateFields[] = 'username = :username';
            }

            // Ajouter password si fourni
            if (!empty($password)) {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                $updateFields[] = 'password = :password';
            }

            $sql = "UPDATE stations SET " . implode(', ', $updateFields) . " WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            return $this->jsonResponse(true, 'Station mise à jour avec succès');

        } catch (PDOException $e) {
            error_log("Erreur mise à jour station: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la mise à jour de la station');
        }
    }

    /**
     * Supprimer une station
     */
    public function delete($id) {
        try {
            $sql = "DELETE FROM stations WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $this->jsonResponse(true, 'Station supprimée avec succès');

        } catch (PDOException $e) {
            error_log("Erreur suppression station: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la suppression de la station');
        }
    }

    /**
     * Récupérer toutes les stations
     */
    public function getAll() {
        try {
            $sql = "SELECT id, nom, adresse, ville, telephone, email, username, 
                           statut, latitude, longitude, created_at 
                    FROM stations 
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->query($sql);
            $stations = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Stations récupérées', ['stations' => $stations]);

        } catch (PDOException $e) {
            error_log("Erreur récupération stations: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération des stations');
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
