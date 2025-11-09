<?php
/**
 * Contrôleur pour la gestion des pompistes
 */

require_once __DIR__ . '/../Config/database.php';

class PompisteController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer un nouveau pompiste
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
            
            $name = sanitizeInput($_POST['name'] ?? '');
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $email = sanitizeInput($_POST['email'] ?? '');
            $status = sanitizeInput($_POST['status'] ?? 'active');

            // Validation
            if (empty($name) || empty($username) || empty($password) || $stationId === 0) {
                return $this->jsonResponse(false, 'Le nom, username et mot de passe sont requis');
            }

            // Validation mot de passe
            if (strlen($password) < 6) {
                return $this->jsonResponse(false, 'Le mot de passe doit contenir au moins 6 caractères');
            }

            // Vérifier si le username existe déjà
            $checkSql = "SELECT id FROM pompistes WHERE username = :username LIMIT 1";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute(['username' => $username]);
            
            if ($checkStmt->fetch()) {
                return $this->jsonResponse(false, 'Ce nom d\'utilisateur existe déjà');
            }

            // Validation email si fourni
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->jsonResponse(false, 'Email invalide');
            }

            // Hash du mot de passe
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Insérer le pompiste
            $sql = "INSERT INTO pompistes (station_id, succursale_id, name, username, password, email, status) 
                    VALUES (:station_id, :succursale_id, :name, :username, :password, :email, :status)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'station_id' => $stationId,
                'succursale_id' => $succursaleId,
                'name' => $name,
                'username' => $username,
                'password' => $passwordHash,
                'email' => $email,
                'status' => $status
            ]);

            return $this->jsonResponse(true, 'Pompiste créé avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur création pompiste: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création du pompiste');
        }
    }

    /**
     * Récupérer les pompistes d'une station
     */
    public function getByStation() {
        try {
            // Obtenir le filtre de sécurité
            $filter = getDataFilter('pompistes');
            
            $sql = "SELECT id, name, username, email, status, created_at 
                    FROM pompistes 
                    WHERE " . $filter['where'] . " 
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($filter['params']);
            $pompistes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Pompistes récupérés', ['pompistes' => $pompistes]);

        } catch (PDOException $e) {
            error_log("Erreur récupération pompistes: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération des pompistes');
        }
    }

    /**
     * Supprimer un pompiste
     */
    public function delete($id) {
        try {
            // Vérifier l'accès
            if (!hasAccessTo('pompiste', $id)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }
            
            $sql = "DELETE FROM pompistes WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $this->jsonResponse(true, 'Pompiste supprimé avec succès');

        } catch (PDOException $e) {
            error_log("Erreur suppression pompiste: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la suppression du pompiste');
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
