-- Table des affectations pompiste-pompe
CREATE TABLE IF NOT EXISTS `affectations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pompiste_id` int(11) NOT NULL,
  `pompe_id` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` datetime DEFAULT NULL,
  `remarques` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pompiste_id` (`pompiste_id`),
  KEY `pompe_id` (`pompe_id`),
  KEY `date_fin` (`date_fin`),
  CONSTRAINT `affectations_ibfk_1` FOREIGN KEY (`pompiste_id`) REFERENCES `pompistes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `affectations_ibfk_2` FOREIGN KEY (`pompe_id`) REFERENCES `pompes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour les requêtes fréquentes
CREATE INDEX idx_affectations_active ON affectations(pompiste_id, date_fin);
CREATE INDEX idx_affectations_pompe_active ON affectations(pompe_id, date_fin);
