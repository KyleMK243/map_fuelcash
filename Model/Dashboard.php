<?php
/**
 * Model Dashboard
 * Gère les statistiques et données du tableau de bord
 */

class Dashboard {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtenir les statistiques globales
     * 
     * @return array
     */
    public function getStatistiquesGlobales() {
        try {
            $stats = [];

            // Nombre total de corporates
            $sql = "SELECT COUNT(*) as total FROM corporates WHERE statut = 'actif'";
            $stats['total_corporates'] = $this->db->query($sql)->fetchColumn();

            // Nombre total de stations
            $sql = "SELECT COUNT(*) as total FROM stations WHERE statut = 'actif'";
            $stats['total_stations'] = $this->db->query($sql)->fetchColumn();

            // Nombre total de véhicules
            $sql = "SELECT COUNT(*) as total FROM vehicules WHERE statut = 'actif'";
            $stats['total_vehicules'] = $this->db->query($sql)->fetchColumn();

            // Nombre total de chauffeurs
            $sql = "SELECT COUNT(*) as total FROM chauffeurs WHERE statut = 'actif'";
            $stats['total_chauffeurs'] = $this->db->query($sql)->fetchColumn();

            // Transactions aujourd'hui (portefeuille_transactions)
            $sql = "SELECT COUNT(*) as total FROM portefeuille_transactions WHERE DATE(date_transaction) = CURDATE()";
            $stats['ravitaillements_aujourdhui'] = $this->db->query($sql)->fetchColumn();

            // Montant total aujourd'hui
            $sql = "SELECT COALESCE(SUM(CASE WHEN type = 'debit' THEN montant ELSE 0 END), 0) as total 
                    FROM portefeuille_transactions 
                    WHERE DATE(date_transaction) = CURDATE() AND categorie = 'carburant'";
            $stats['montant_aujourdhui'] = $this->db->query($sql)->fetchColumn();

            // Volume aujourd'hui (estimation basée sur le montant)
            $stats['volume_aujourdhui'] = 0;

            // Volume total ce mois (estimation)
            $stats['volume_mois'] = 0;

            // Montant total ce mois
            $sql = "SELECT COALESCE(SUM(CASE WHEN type = 'debit' THEN montant ELSE 0 END), 0) as total 
                    FROM portefeuille_transactions 
                    WHERE MONTH(date_transaction) = MONTH(CURDATE()) 
                    AND YEAR(date_transaction) = YEAR(CURDATE())
                    AND categorie = 'carburant'";
            $stats['montant_mois'] = $this->db->query($sql)->fetchColumn();

            return $stats;

        } catch (PDOException $e) {
            error_log("Erreur statistiques globales: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les dernières activités (transactions, ajouts, etc.)
     * 
     * @param int $limit Nombre de résultats
     * @return array
     */
    public function getRavitaillementsRecents($limit = 10) {
        try {
            $activites = [];

            // Récupérer les dernières transactions
            $sql = "SELECT 
                        pt.id,
                        pt.date_transaction as date_ravitaillement,
                        pt.montant as montant_total,
                        pt.type,
                        pt.categorie as type_carburant,
                        pt.description,
                        c.nom as corporate_nom
                    FROM portefeuille_transactions pt
                    LEFT JOIN corporates c ON pt.corporate_id = c.id
                    ORDER BY pt.date_transaction DESC
                    LIMIT :limit";

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($transactions as $trans) {
                $activites[] = [
                    'id' => $trans['id'],
                    'date_ravitaillement' => $trans['date_ravitaillement'],
                    'type_activite' => 'transaction',
                    'type' => $trans['type'],
                    'montant_total' => $trans['montant_total'],
                    'type_carburant' => $trans['type_carburant'],
                    'description' => $trans['description'],
                    'corporate_nom' => $trans['corporate_nom'],
                    'immatriculation' => null,
                    'marque' => null,
                    'modele' => null,
                    'station_nom' => null,
                    'chauffeur_nom' => null,
                    'chauffeur_prenom' => null,
                    'quantite' => 0,
                    'prix_unitaire' => 0
                ];
            }

            // Si pas assez de transactions, ajouter les derniers véhicules ajoutés
            if (count($activites) < $limit) {
                $remaining = $limit - count($activites);
                $sql = "SELECT 
                            v.id,
                            v.created_at as date_ravitaillement,
                            v.immatriculation,
                            v.marque,
                            v.modele,
                            v.type_vehicule,
                            c.nom as corporate_nom
                        FROM vehicules v
                        LEFT JOIN corporates c ON v.corporate_id = c.id
                        ORDER BY v.created_at DESC
                        LIMIT :limit";

                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':limit', (int)$remaining, PDO::PARAM_INT);
                $stmt->execute();
                $vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($vehicules as $veh) {
                    $activites[] = [
                        'id' => $veh['id'],
                        'date_ravitaillement' => $veh['date_ravitaillement'],
                        'type_activite' => 'vehicule_ajoute',
                        'immatriculation' => $veh['immatriculation'],
                        'marque' => $veh['marque'],
                        'modele' => $veh['modele'],
                        'type_carburant' => $veh['type_vehicule'],
                        'corporate_nom' => $veh['corporate_nom'],
                        'station_nom' => null,
                        'chauffeur_nom' => null,
                        'chauffeur_prenom' => null,
                        'quantite' => 0,
                        'prix_unitaire' => 0,
                        'montant_total' => 0,
                        'description' => 'Nouveau véhicule ajouté'
                    ];
                }
            }

            return $activites;

        } catch (PDOException $e) {
            error_log("Erreur activités récentes: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les statistiques par type de carburant (basé sur les véhicules)
     * 
     * @return array
     */
    public function getStatistiquesParCarburant() {
        try {
            $sql = "SELECT 
                        type_carburant,
                        COUNT(*) as nombre_ravitaillements,
                        0 as volume_total,
                        0 as montant_total
                    FROM vehicules
                    WHERE statut = 'actif'
                    GROUP BY type_carburant
                    ORDER BY nombre_ravitaillements DESC";

            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Erreur stats par carburant: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les top stations
     * 
     * @param int $limit Nombre de résultats
     * @return array
     */
    public function getStatistiquesParStation($limit = 5) {
        try {
            $sql = "SELECT 
                        s.id,
                        s.nom,
                        s.ville,
                        0 as nombre_ravitaillements,
                        0 as volume_total,
                        0 as montant_total
                    FROM stations s
                    WHERE s.statut = 'actif'
                    ORDER BY s.created_at DESC
                    LIMIT :limit";

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Erreur stats par station: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les top corporates (par nombre de véhicules)
     * 
     * @param int $limit Nombre de résultats
     * @return array
     */
    public function getStatistiquesParCorporate($limit = 5) {
        try {
            $sql = "SELECT 
                        c.id,
                        c.nom,
                        c.type_entreprise,
                        0 as nombre_ravitaillements,
                        0 as volume_total,
                        0 as montant_total,
                        (SELECT COUNT(*) FROM vehicules WHERE corporate_id = c.id AND statut = 'actif') as nombre_vehicules
                    FROM corporates c
                    WHERE c.statut = 'actif'
                    ORDER BY nombre_vehicules DESC
                    LIMIT :limit";

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Erreur stats par corporate: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les données pour le graphique (7 derniers jours)
     * 
     * @return array
     */
    public function getGraphiqueRavitaillements7Jours() {
        try {
            $sql = "SELECT 
                        DATE(date_transaction) as date,
                        COUNT(*) as nombre,
                        0 as volume,
                        SUM(CASE WHEN type = 'debit' THEN montant ELSE 0 END) as montant
                    FROM portefeuille_transactions
                    WHERE date_transaction >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                    GROUP BY DATE(date_transaction)
                    ORDER BY date ASC";

            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Erreur graphique 7 jours: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les alertes et notifications
     * 
     * @return array
     */
    public function getAlertes() {
        try {
            $alertes = [];

            // Véhicules en maintenance
            $sql = "SELECT COUNT(*) as total FROM vehicules WHERE statut = 'maintenance'";
            $count = $this->db->query($sql)->fetchColumn();
            if ($count > 0) {
                $alertes[] = [
                    'type' => 'warning',
                    'message' => "$count véhicule(s) en maintenance",
                    'icon' => 'tool'
                ];
            }

            // Chauffeurs en arrêt
            $sql = "SELECT COUNT(*) as total FROM chauffeurs WHERE statut IN ('arret_maladie', 'suspendu')";
            $count = $this->db->query($sql)->fetchColumn();
            if ($count > 0) {
                $alertes[] = [
                    'type' => 'info',
                    'message' => "$count chauffeur(s) indisponible(s)",
                    'icon' => 'user-x'
                ];
            }

            // Stations inactives
            $sql = "SELECT COUNT(*) as total FROM stations WHERE statut = 'inactif'";
            $count = $this->db->query($sql)->fetchColumn();
            if ($count > 0) {
                $alertes[] = [
                    'type' => 'danger',
                    'message' => "$count station(s) inactive(s)",
                    'icon' => 'alert-circle'
                ];
            }

            return $alertes;

        } catch (PDOException $e) {
            error_log("Erreur alertes: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir les statistiques pour un corporate spécifique
     * 
     * @param int $corporateId ID du corporate
     * @return array
     */
    public function getStatistiquesCorporate($corporateId) {
        try {
            $stats = [];

            // Info du corporate
            $sql = "SELECT * FROM corporates WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $corporateId]);
            $stats['corporate'] = $stmt->fetch(PDO::FETCH_ASSOC);

            // Nombre de véhicules
            $sql = "SELECT COUNT(*) FROM vehicules WHERE corporate_id = :id AND statut = 'actif'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $corporateId]);
            $stats['total_vehicules'] = $stmt->fetchColumn();

            // Nombre de chauffeurs
            $sql = "SELECT COUNT(*) FROM chauffeurs WHERE corporate_id = :id AND statut = 'actif'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $corporateId]);
            $stats['total_chauffeurs'] = $stmt->fetchColumn();

            // Consommation ce mois
            $sql = "SELECT COALESCE(SUM(quantite), 0) FROM ravitaillements 
                    WHERE corporate_id = :id 
                    AND MONTH(date_ravitaillement) = MONTH(CURDATE())
                    AND YEAR(date_ravitaillement) = YEAR(CURDATE())";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $corporateId]);
            $stats['consommation_mois'] = $stmt->fetchColumn();

            // Montant ce mois
            $sql = "SELECT COALESCE(SUM(montant_total), 0) FROM ravitaillements 
                    WHERE corporate_id = :id 
                    AND MONTH(date_ravitaillement) = MONTH(CURDATE())
                    AND YEAR(date_ravitaillement) = YEAR(CURDATE())";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $corporateId]);
            $stats['montant_mois'] = $stmt->fetchColumn();

            return $stats;

        } catch (PDOException $e) {
            error_log("Erreur stats corporate: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtenir toutes les stations avec leurs coordonnées GPS
     * 
     * @return array
     */
    public function getStationsAvecCoordonnees() {
        try {
            $sql = "SELECT 
                        s.id,
                        s.nom,
                        s.adresse,
                        s.ville,
                        s.telephone,
                        s.email,
                        s.latitude,
                        s.longitude,
                        s.statut,
                        s.status,
                        c.nom as corporate_nom,
                        c.id as corporate_id
                    FROM stations s
                    LEFT JOIN corporates c ON s.corporate_id = c.id
                    WHERE s.latitude IS NOT NULL 
                    AND s.longitude IS NOT NULL
                    ORDER BY s.nom ASC";

            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Erreur récupération stations: " . $e->getMessage());
            return [];
        }
    }
}
