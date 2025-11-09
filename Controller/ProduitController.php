<?php
/**
 * Contrôleur pour la gestion des produits (huiles, accessoires, etc.)
 */

require_once __DIR__ . '/../Config/database.php';

class ProduitController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Créer un nouveau produit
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
            
            $nom = sanitizeInput($_POST['nom'] ?? '');
            $categorie = sanitizeInput($_POST['categorie'] ?? 'autre');
            $description = sanitizeInput($_POST['description'] ?? '');
            $prixUnitaire = floatval($_POST['prix_unitaire'] ?? 0);
            $stockActuel = intval($_POST['stock_actuel'] ?? 0);
            $stockMinimum = intval($_POST['stock_minimum'] ?? 10);
            $unite = sanitizeInput($_POST['unite'] ?? 'unité');

            // Validation
            if (empty($nom) || $prixUnitaire <= 0) {
                return $this->jsonResponse(false, 'Nom et prix requis');
            }

            // Insérer le produit
            $sql = "INSERT INTO produits (
                        station_id, succursale_id, nom, categorie, description, 
                        prix_unitaire, stock_actuel, stock_minimum, unite, statut
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'disponible')";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $stationId,
                $succursaleId,
                $nom,
                $categorie,
                $description,
                $prixUnitaire,
                $stockActuel,
                $stockMinimum,
                $unite
            ]);

            return $this->jsonResponse(true, 'Produit créé avec succès', [
                'id' => $this->db->lastInsertId()
            ]);

        } catch (PDOException $e) {
            error_log("Erreur création produit: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la création du produit');
        }
    }

    /**
     * Récupérer les produits
     */
    public function getAll() {
        try {
            // Obtenir le filtre de sécurité
            $filter = getDataFilter('produits');
            
            $sql = "SELECT * FROM produits 
                    WHERE " . $filter['where'] . " 
                    ORDER BY categorie, nom ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($filter['params']);
            $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $this->jsonResponse(true, 'Produits récupérés', [
                'produits' => $produits
            ]);

        } catch (PDOException $e) {
            error_log("Erreur récupération produits: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la récupération');
        }
    }

    /**
     * Mettre à jour le stock d'un produit
     */
    public function updateStock() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            $produitId = intval($_POST['produit_id'] ?? 0);
            $quantite = intval($_POST['quantite'] ?? 0);
            $operation = sanitizeInput($_POST['operation'] ?? 'ajouter'); // ajouter ou retirer

            if ($produitId === 0) {
                return $this->jsonResponse(false, 'ID produit requis');
            }

            // Vérifier l'accès
            if (!hasAccessTo('produit', $produitId)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }

            // Mettre à jour le stock
            if ($operation === 'ajouter') {
                $sql = "UPDATE produits 
                       SET stock_actuel = stock_actuel + ?,
                           statut = CASE 
                               WHEN stock_actuel + ? > 0 THEN 'disponible'
                               ELSE statut 
                           END
                       WHERE id = ?";
            } else {
                $sql = "UPDATE produits 
                       SET stock_actuel = GREATEST(0, stock_actuel - ?),
                           statut = CASE 
                               WHEN stock_actuel - ? <= 0 THEN 'rupture_stock'
                               ELSE 'disponible'
                           END
                       WHERE id = ?";
            }

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$quantite, $quantite, $produitId]);

            return $this->jsonResponse(true, 'Stock mis à jour');

        } catch (PDOException $e) {
            error_log("Erreur mise à jour stock: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la mise à jour');
        }
    }

    /**
     * Vendre un produit
     */
    public function vendre() {
        try {
            // Validation CSRF
            if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
                return $this->jsonResponse(false, 'Token CSRF invalide');
            }

            $userRole = $_SESSION['user_role'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0;
            
            // Déterminer les IDs
            if ($userRole === 'station') {
                $stationId = $userId;
                $succursaleId = null;
                $pompisteId = null;
            } elseif ($userRole === 'succursale') {
                $stationId = $_SESSION['station_id'] ?? 0;
                $succursaleId = $userId;
                $pompisteId = null;
            } elseif ($userRole === 'pompiste') {
                $stationId = $_SESSION['station_id'] ?? 0;
                $succursaleId = $_SESSION['succursale_id'] ?? null;
                $pompisteId = $userId;
            } else {
                return $this->jsonResponse(false, 'Rôle non autorisé');
            }

            $produitId = intval($_POST['produit_id'] ?? 0);
            $quantite = intval($_POST['quantite'] ?? 0);
            $client = sanitizeInput($_POST['client'] ?? '');
            $remarques = sanitizeInput($_POST['remarques'] ?? '');

            if ($produitId === 0 || $quantite <= 0) {
                return $this->jsonResponse(false, 'Produit et quantité requis');
            }

            // Vérifier le stock
            $checkSql = "SELECT prix_unitaire, stock_actuel FROM produits WHERE id = ?";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([$produitId]);
            $produit = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if (!$produit) {
                return $this->jsonResponse(false, 'Produit introuvable');
            }

            if ($produit['stock_actuel'] < $quantite) {
                return $this->jsonResponse(false, 'Stock insuffisant');
            }

            $prixUnitaire = $produit['prix_unitaire'];
            $montantTotal = $quantite * $prixUnitaire;

            // Démarrer une transaction
            $this->db->beginTransaction();

            // Enregistrer la vente
            $sql = "INSERT INTO ventes_produits (
                        station_id, succursale_id, pompiste_id, produit_id,
                        client, quantite, prix_unitaire, montant_total, remarques
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $stationId, $succursaleId, $pompisteId, $produitId,
                $client, $quantite, $prixUnitaire, $montantTotal, $remarques
            ]);

            // Mettre à jour le stock
            $updateSql = "UPDATE produits 
                         SET stock_actuel = stock_actuel - ?,
                             statut = CASE 
                                 WHEN stock_actuel - ? <= 0 THEN 'rupture_stock'
                                 ELSE 'disponible'
                             END
                         WHERE id = ?";
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->execute([$quantite, $quantite, $produitId]);

            $this->db->commit();

            return $this->jsonResponse(true, 'Vente enregistrée avec succès', [
                'montant_total' => $montantTotal
            ]);

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("Erreur vente produit: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la vente');
        }
    }

    /**
     * Supprimer un produit
     */
    public function delete($id) {
        try {
            // Vérifier l'accès
            if (!hasAccessTo('produit', $id)) {
                http_response_code(403);
                return $this->jsonResponse(false, 'Accès refusé');
            }
            
            $sql = "DELETE FROM produits WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);

            return $this->jsonResponse(true, 'Produit supprimé');

        } catch (PDOException $e) {
            error_log("Erreur suppression produit: " . $e->getMessage());
            return $this->jsonResponse(false, 'Erreur lors de la suppression');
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
