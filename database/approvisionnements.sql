-- Table des approvisionnements (commandes de carburant)
CREATE TABLE IF NOT EXISTS `approvisionnements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `corporate_id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `type_paiement` enum('avant_livraison','apres_livraison') NOT NULL DEFAULT 'apres_livraison',
  `date_livraison` date NOT NULL,
  `quantite_totale` decimal(10,2) NOT NULL,
  `montant_total` decimal(12,2) NOT NULL,
  `statut` enum('en_attente','en_cours','livre','annule') NOT NULL DEFAULT 'en_attente',
  `remarques` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `corporate_id` (`corporate_id`),
  KEY `station_id` (`station_id`),
  KEY `statut` (`statut`),
  KEY `date_livraison` (`date_livraison`),
  CONSTRAINT `approvisionnements_ibfk_1` FOREIGN KEY (`corporate_id`) REFERENCES `corporates` (`id`) ON DELETE CASCADE,
  CONSTRAINT `approvisionnements_ibfk_2` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des détails d'approvisionnement (par véhicule)
CREATE TABLE IF NOT EXISTS `approvisionnement_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `approvisionnement_id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL,
  `quantite` decimal(10,2) NOT NULL COMMENT 'Quantité en litres',
  `prix_unitaire` decimal(10,2) NOT NULL COMMENT 'Prix par litre',
  `montant` decimal(12,2) NOT NULL COMMENT 'Montant total pour ce véhicule',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `approvisionnement_id` (`approvisionnement_id`),
  KEY `vehicule_id` (`vehicule_id`),
  CONSTRAINT `approvisionnement_details_ibfk_1` FOREIGN KEY (`approvisionnement_id`) REFERENCES `approvisionnements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `approvisionnement_details_ibfk_2` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour les requêtes fréquentes
CREATE INDEX idx_approvisionnements_corporate_statut ON approvisionnements(corporate_id, statut);
CREATE INDEX idx_approvisionnements_station_date ON approvisionnements(station_id, date_livraison);
