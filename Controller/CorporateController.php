<?php
/**
 * Contrôleur pour la gestion des corporates
 */

require_once __DIR__ . '/../Config/database.php';

class CorporateController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer un nouveau corporate
     */
    public function create() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données
            $nom = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $telephone = sanitizeInput($_POST['phone'] ?? '');
            $adresse = sanitizeInput($_POST['address'] ?? '');
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($nom) || empty($email)) {
                return $this->jsonResponse(false, 'Le nom et l\'email sont requis');
            }

            // Validation email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->jsonResponse(false, 'Email invalide');
            }

            // Préparer les données
            $data = [
                'nom' => $nom,
                'email' => $email,
                'telephone' => $telephone,
                'adresse' => $adresse,
                'statut' => 'actif'
            ];

            // Ajouter username et password si fournis
            if (!empty($username)) {
                // Vérifier si le username existe déjà
                $checkSql = "SELECT id FROM corporates WHERE username = :username LIMIT 1";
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
            
            $sql = "INSERT INTO corporates (" . implode(', ', $fields) . ") 
                    VALUES (" . implode(', ', $placeholders) . ")";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            return $this->jsonResponse(true, 'Corporate créé avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur création corporate: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création du corporate');
        }
    }

    /**
     * Mettre à jour un corporate
     */
    public function update($id) {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données
            $nom = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $telephone = sanitizeInput($_POST['phone'] ?? '');
            $statut = sanitizeInput($_POST['status'] ?? 'actif');
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation
            if (empty($nom) || empty($email)) {
                return $this->jsonResponse(false, 'Le nom et l\'email sont requis');
            }

            // Validation email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->jsonResponse(false, 'Email invalide');
            }

            // Préparer les données
            $data = [
                'nom' => $nom,
                'email' => $email,
                'telephone' => $telephone,
                'statut' => $statut,
                'id' => $id
            ];

            $updateFields = ['nom = :nom', 'email = :email', 'telephone = :telephone', 'statut = :statut'];

            // Ajouter username si fourni
            if (!empty($username)) {
                // Vérifier si le username existe déjà (sauf pour ce corporate)
                $checkSql = "SELECT id FROM corporates WHERE username = :username AND id != :id LIMIT 1";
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

            $sql = "UPDATE corporates SET " . implode(', ', $updateFields) . " WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            return $this->jsonResponse(true, 'Corporate mis à jour avec succès');

        } catch (PDOException $e) {
            error_log("Erreur mise à jour corporate: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la mise à jour du corporate');
        }
    }

    /**
     * Supprimer un corporate
     */
    public function delete($id) {
        try {
            $sql = "DELETE FROM corporates WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);

            return $this->jsonResponse(true, 'Corporate supprimé avec succès');

        } catch (PDOException $e) {
            error_log("Erreur suppression corporate: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la suppression du corporate');
        }
    }

    /**
     * Récupérer tous les corporates
     */
    public function getAll() {
        try {
            $sql = "SELECT id, nom, adresse, ville, telephone, email, username, 
                           statut, created_at 
                    FROM corporates 
                    ORDER BY created_at DESC";
            
            $stmt = $this->db->query($sql);
            $corporates = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Corporates récupérés', ['corporates' => $corporates]);

        } catch (PDOException $e) {
            error_log("Erreur récupération corporates: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération des corporates');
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
