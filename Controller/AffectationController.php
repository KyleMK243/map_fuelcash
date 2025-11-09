<?php
/**
 * Contrôleur pour la gestion des affectations pompiste-pompe
 */

require_once __DIR__ . '/../Config/database.php';

class AffectationController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Affecter un pompiste à une pompe
     */
    public function affecter() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            $pompisteId = (int)($_POST['pompiste_id'] ?? 0);
            $pompeId = (int)($_POST['pompe_id'] ?? 0);
            $dateDebut = sanitizeInput($_POST['date_debut'] ?? date('Y-m-d'));
            $remarques = sanitizeInput($_POST['remarques'] ?? '');

            // Validation
            if ($pompisteId === 0 || $pompeId === 0) {
                return $this->jsonResponse(false, 'Pompiste et pompe requis');
            }

            // Vérifier les permissions
            if (!hasAccessTo('pompiste', $pompisteId) || !hasAccessTo('pompe', $pompeId)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }

            // Vérifier si le pompiste est déjà affecté à cette pompe
            $checkSql = "SELECT id FROM affectations 
                        WHERE pompiste_id = :pompiste_id 
                        AND pompe_id = :pompe_id 
                        AND date_fin IS NULL 
                        LIMIT 1";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([
                'pompiste_id' => $pompisteId,
                'pompe_id' => $pompeId
            ]);

            if ($checkStmt->fetch()) {
                return $this->jsonResponse(false, 'Ce pompiste est déjà affecté à cette pompe');
            }

            // Désaffecter le pompiste de toutes ses pompes actuelles
            $updateSql = "UPDATE affectations 
                         SET date_fin = NOW() 
                         WHERE pompiste_id = :pompiste_id 
                         AND date_fin IS NULL";
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->execute(['pompiste_id' => $pompisteId]);

            // Créer la nouvelle affectation
            $sql = "INSERT INTO affectations (pompiste_id, pompe_id, date_debut, remarques) 
                    VALUES (:pompiste_id, :pompe_id, :date_debut, :remarques)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'pompiste_id' => $pompisteId,
                'pompe_id' => $pompeId,
                'date_debut' => $dateDebut,
                'remarques' => $remarques
            ]);

            return $this->jsonResponse(true, 'Pompiste affecté avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur affectation: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de l\'affectation');
        }
    }

    /**
     * Désaffecter un pompiste d'une pompe
     */
    public function desaffecter() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            $affectationId = (int)($_POST['affectation_id'] ?? 0);
            $pompisteId = (int)($_POST['pompiste_id'] ?? 0);

            // Validation
            if ($affectationId === 0 && $pompisteId === 0) {
                return $this->jsonResponse(false, 'ID affectation ou pompiste requis');
            }

            // Vérifier les permissions
            if ($pompisteId > 0 && !hasAccessTo('pompiste', $pompisteId)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }

            // Désaffecter
            if ($affectationId > 0) {
                $sql = "UPDATE affectations 
                       SET date_fin = NOW() 
                       WHERE id = :id 
                       AND date_fin IS NULL";
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['id' => $affectationId]);
            } else {
                $sql = "UPDATE affectations 
                       SET date_fin = NOW() 
                       WHERE pompiste_id = :pompiste_id 
                       AND date_fin IS NULL";
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['pompiste_id' => $pompisteId]);
            }

            return $this->jsonResponse(true, 'Pompiste désaffecté avec succès');

        } catch (PDOException $e) {
            error_log("Erreur désaffectation: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la désaffectation');
        }
    }

    /**
     * Récupérer les affectations actives
     */
    public function getAffectations() {
        try {
            // Obtenir le filtre de sécurité
            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;

            // Construire la requête selon le rôle
            if ($userRole === 'station') {
                $sql = "SELECT a.*, 
                              po.name as pompiste_name,
                              po.email as pompiste_email,
                              pm.code_pompe,
                              pm.type_produit
                       FROM affectations a
                       INNER JOIN pompistes po ON a.pompiste_id = po.id
                       INNER JOIN pompes pm ON a.pompe_id = pm.id
                       WHERE po.station_id = :entity_id
                       AND a.date_fin IS NULL
                       ORDER BY a.date_debut DESC";
                $params = ['entity_id' => $userId];
            } elseif ($userRole === 'succursale') {
                $sql = "SELECT a.*, 
                              po.name as pompiste_name,
                              po.email as pompiste_email,
                              pm.code_pompe,
                              pm.type_produit
                       FROM affectations a
                       INNER JOIN pompistes po ON a.pompiste_id = po.id
                       INNER JOIN pompes pm ON a.pompe_id = pm.id
                       WHERE po.succursale_id = :entity_id
                       AND a.date_fin IS NULL
                       ORDER BY a.date_debut DESC";
                $params = ['entity_id' => $userId];
            } else {
                return $this->jsonResponse(false, 'Rôle non autorisé');
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $affectations = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Affectations récupérées', [
                'affectations' => $affectations
            ]);

        } catch (PDOException $e) {
            error_log("Erreur récupération affectations: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération');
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
