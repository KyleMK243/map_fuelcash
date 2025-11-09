<?php
/**
 * Contrôleur pour la gestion des approvisionnements de carburant
 */

require_once __DIR__ . '/../Config/database.php';

class ApprovisionnementController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer une demande d'approvisionnement
     */
    public function create() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            // Récupérer les données
            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;

            if ($userRole !== 'corporate') {
                return $this->jsonResponse(false, 'Accès réservé aux corporates');
            }

            $stationId = (int)($_POST['station_id'] ?? 0);
            $typePaiement = sanitizeInput($_POST['type_paiement'] ?? 'apres_livraison');
            $dateLivraison = sanitizeInput($_POST['date_livraison'] ?? date('Y-m-d'));
            $remarques = sanitizeInput($_POST['remarques'] ?? '');
            $vehicules = json_decode($_POST['vehicules'] ?? '[]', true);

            // Validation
            if ($stationId === 0 || empty($vehicules)) {
                return $this->jsonResponse(false, 'Station et véhicules requis');
            }

            // Calculer le montant total
            $montantTotal = 0;
            $quantiteTotale = 0;

            foreach ($vehicules as $v) {
                $quantite = floatval($v['quantite'] ?? 0);
                $prixUnitaire = floatval($v['prix_unitaire'] ?? 0);
                $montantTotal += $quantite * $prixUnitaire;
                $quantiteTotale += $quantite;
            }

            // Démarrer une transaction
            $this->db->beginTransaction();

            // Insérer la commande principale
            $sql = "INSERT INTO approvisionnements (
                        corporate_id, 
                        station_id, 
                        type_paiement, 
                        date_livraison, 
                        quantite_totale, 
                        montant_total, 
                        statut, 
                        remarques
                    ) VALUES (?, ?, ?, ?, ?, ?, 'en_attente', ?)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $userId,
                $stationId,
                $typePaiement,
                $dateLivraison,
                $quantiteTotale,
                $montantTotal,
                $remarques
            ]);

            $approvisionnementId = $this->db->lastInsertId();

            // Insérer les détails par véhicule
            $sqlDetail = "INSERT INTO approvisionnement_details (
                            approvisionnement_id, 
                            vehicule_id, 
                            quantite, 
                            prix_unitaire, 
                            montant
                          ) VALUES (?, ?, ?, ?, ?)";
            $stmtDetail = $this->db->prepare($sqlDetail);

            foreach ($vehicules as $v) {
                $vehiculeId = (int)($v['vehicule_id'] ?? 0);
                $quantite = floatval($v['quantite'] ?? 0);
                $prixUnitaire = floatval($v['prix_unitaire'] ?? 0);
                $montant = $quantite * $prixUnitaire;

                $stmtDetail->execute([
                    $approvisionnementId,
                    $vehiculeId,
                    $quantite,
                    $prixUnitaire,
                    $montant
                ]);
            }

            $this->db->commit();

            return $this->jsonResponse(true, 'Approvisionnement créé avec succès', [
                'id' => $approvisionnementId,
                'montant_total' => $montantTotal
            ]);

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Erreur création approvisionnement: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création');
        }
    }

    /**
     * Récupérer les approvisionnements d'un corporate
     */
    public function getByCorporate() {
        try {
            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;

            if ($userRole !== 'corporate') {
                return $this->jsonResponse(false, 'Accès réservé aux corporates');
            }

            $sql = "SELECT a.*, 
                          s.nom as station_nom,
                          s.ville as station_ville,
                          (SELECT COUNT(*) FROM approvisionnement_details WHERE approvisionnement_id = a.id) as nb_vehicules
                   FROM approvisionnements a
                   INNER JOIN stations s ON a.station_id = s.id
                   WHERE a.corporate_id = :corporate_id
                   ORDER BY a.created_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['corporate_id' => $userId]);
            $approvisionnements = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Approvisionnements récupérés', [
                'approvisionnements' => $approvisionnements
            ]);

        } catch (PDOException $e) {
            error_log("Erreur récupération approvisionnements: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération');
        }
    }

    /**
     * Récupérer les détails d'un approvisionnement
     */
    public function getDetails($id) {
        try {
            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;

            if ($userRole !== 'corporate') {
                return $this->jsonResponse(false, 'Accès réservé aux corporates');
            }

            // Vérifier l'accès
            $checkSql = "SELECT id FROM approvisionnements WHERE id = ? AND corporate_id = ?";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([$id, $userId]);

            if (!$checkStmt->fetch()) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }

            // Récupérer les détails
            $sql = "SELECT ad.*, 
                          v.immatriculation,
                          v.marque,
                          v.modele
                   FROM approvisionnement_details ad
                   INNER JOIN vehicules v ON ad.vehicule_id = v.id
                   WHERE ad.approvisionnement_id = ?";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $details = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Détails récupérés', [
                'details' => $details
            ]);

        } catch (PDOException $e) {
            error_log("Erreur récupération détails: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération');
        }
    }

    /**
     * Annuler un approvisionnement
     */
    public function cancel($id) {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;

            if ($userRole !== 'corporate') {
                return $this->jsonResponse(false, 'Accès réservé aux corporates');
            }

            // Vérifier l'accès et le statut
            $checkSql = "SELECT statut FROM approvisionnements WHERE id = ? AND corporate_id = ?";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([$id, $userId]);
            $appro = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if (!$appro) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }

            if ($appro['statut'] !== 'en_attente') {
                return $this->jsonResponse(false, 'Impossible d\'annuler cet approvisionnement');
            }

            // Annuler
            $sql = "UPDATE approvisionnements SET statut = 'annule' WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);

            return $this->jsonResponse(true, 'Approvisionnement annulé');

        } catch (PDOException $e) {
            error_log("Erreur annulation: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de l\'annulation');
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
