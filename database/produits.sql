-- Table des produits (huiles, accessoires, etc.)
CREATE TABLE IF NOT EXISTS `produits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `nom` varchar(255) NOT NULL,
  `categorie` enum('huile_moteur','huile_transmission','liquide_frein','liquide_refroidissement','accessoire','autre') NOT NULL,
  `description` text,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `stock_actuel` int(11) NOT NULL DEFAULT 0,
  `stock_minimum` int(11) NOT NULL DEFAULT 10,
  `unite` varchar(50) NOT NULL DEFAULT 'unité' COMMENT 'unité, litre, kg, etc.',
  `statut` enum('disponible','rupture_stock','discontinue') NOT NULL DEFAULT 'disponible',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `station_id` (`station_id`),
  KEY `succursale_id` (`succursale_id`),
  KEY `categorie` (`categorie`),
  KEY `statut` (`statut`),
  CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des ventes de produits
CREATE TABLE IF NOT EXISTS `ventes_produits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `pompiste_id` int(11) DEFAULT NULL,
  `produit_id` int(11) NOT NULL,
  `client` varchar(255) DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `montant_total` decimal(12,2) NOT NULL,
  `remarques` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `station_id` (`station_id`),
  KEY `succursale_id` (`succursale_id`),
  KEY `pompiste_id` (`pompiste_id`),
  KEY `produit_id` (`produit_id`),
  CONSTRAINT `ventes_produits_ibfk_1` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ventes_produits_ibfk_2` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ventes_produits_ibfk_3` FOREIGN KEY (`pompiste_id`) REFERENCES `pompistes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ventes_produits_ibfk_4` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mise à jour de la table pompes pour supporter tous les types
ALTER TABLE `pompes` 
MODIFY COLUMN `type_produit` enum('essence','diesel','electrique','gaz','autre') NOT NULL DEFAULT 'essence';

-- Mise à jour de la table ventes pour supporter tous les types de carburant
ALTER TABLE `ventes` 
MODIFY COLUMN `type_produit` enum('essence','diesel','electrique','gaz','autre') NOT NULL DEFAULT 'essence';

-- Mise à jour de la table approvisionnements pour ajouter le type de carburant
ALTER TABLE `approvisionnement_details`
ADD COLUMN `type_carburant` enum('essence','diesel','electrique','gaz','autre') NOT NULL DEFAULT 'diesel' AFTER `vehicule_id`;

-- Index pour les requêtes fréquentes
CREATE INDEX idx_produits_station_categorie ON produits(station_id, categorie);
CREATE INDEX idx_produits_stock ON produits(stock_actuel, stock_minimum);
CREATE INDEX idx_ventes_produits_date ON ventes_produits(created_at);
