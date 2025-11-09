-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 29, 2025 at 02:31 AM
-- Server version: 11.4.8-MariaDB
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ngla4195_fuelcash`
--

-- --------------------------------------------------------

--
-- Table structure for table `affectations`
--

CREATE TABLE `affectations` (
  `id` int(11) NOT NULL,
  `pompiste_id` int(11) NOT NULL,
  `pompe_id` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `index_debut` decimal(10,2) DEFAULT NULL COMMENT 'Index du compteur de la pompe au début de l''affectation',
  `date_fin` datetime DEFAULT NULL,
  `index_fin` decimal(10,2) DEFAULT NULL COMMENT 'Index du compteur de la pompe à la fin de l''affectation',
  `remarques` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Affectations des pompistes aux pompes avec suivi des index';

-- --------------------------------------------------------

--
-- Table structure for table `affectations_vehicules`
--

CREATE TABLE `affectations_vehicules` (
  `id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL COMMENT 'ID du véhicule corporate',
  `chauffeur_id` int(11) NOT NULL COMMENT 'ID du chauffeur',
  `date_debut` date NOT NULL COMMENT 'Date de début d''affectation',
  `date_fin` date DEFAULT NULL COMMENT 'Date de fin d''affectation (NULL si en cours)',
  `statut` enum('actif','termine','suspendu') DEFAULT 'actif',
  `observations` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Affectations des chauffeurs aux véhicules';

-- --------------------------------------------------------

--
-- Table structure for table `approvisionnements`
--

CREATE TABLE `approvisionnements` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `produit_id` int(11) NOT NULL,
  `numero_bon_livraison` varchar(50) DEFAULT NULL COMMENT 'Numéro du bon de livraison',
  `fournisseur` varchar(255) DEFAULT NULL,
  `quantite_livree` decimal(10,2) NOT NULL COMMENT 'Quantité livrée en litres',
  `quantite_acceptee` decimal(10,2) DEFAULT NULL COMMENT 'Quantité acceptée après vérification',
  `quantite_refusee` decimal(10,2) DEFAULT 0.00 COMMENT 'Quantité refusée',
  `prix_unitaire` decimal(8,2) NOT NULL COMMENT 'Prix d''achat par litre',
  `cout_total` decimal(12,2) GENERATED ALWAYS AS (`quantite_livree` * `prix_unitaire`) STORED,
  `temperature` decimal(5,2) DEFAULT NULL COMMENT 'Température du carburant à la livraison',
  `densite` decimal(5,4) DEFAULT NULL COMMENT 'Densité du carburant',
  `date_livraison` datetime NOT NULL,
  `date_commande` date DEFAULT NULL,
  `receptionne_par` int(11) DEFAULT NULL COMMENT 'ID du pompiste/responsable',
  `chauffeur_livreur` varchar(255) DEFAULT NULL,
  `immatriculation_camion` varchar(50) DEFAULT NULL,
  `index_cuve_avant` decimal(10,2) DEFAULT NULL COMMENT 'Niveau de la cuve avant livraison',
  `index_cuve_apres` decimal(10,2) DEFAULT NULL COMMENT 'Niveau de la cuve après livraison',
  `statut` enum('en_attente','en_cours','livree','validee','refusee','partielle') NOT NULL DEFAULT 'en_attente',
  `observations` text DEFAULT NULL,
  `documents` text DEFAULT NULL COMMENT 'JSON des documents (bons, factures, photos)',
  `validé` tinyint(1) DEFAULT 0,
  `validé_par` int(11) DEFAULT NULL,
  `date_validation` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des approvisionnements en carburant';

-- --------------------------------------------------------

--
-- Table structure for table `categories_produits`
--

CREATE TABLE `categories_produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `station_id` int(11) DEFAULT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `statut` enum('actif','inactif') DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chauffeurs`
--

CREATE TABLE `chauffeurs` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `permis_type` enum('B','C','C1','CE','D','D1','DE') NOT NULL DEFAULT 'B',
  `date_permis` date DEFAULT NULL,
  `date_embauche` date DEFAULT NULL,
  `salaire` decimal(10,2) DEFAULT NULL,
  `statut` enum('actif','conge','arret_maladie','suspendu','demissionne') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `numero_permis` varchar(100) DEFAULT NULL COMMENT 'Numéro de permis de conduire',
  `date_naissance` date DEFAULT NULL COMMENT 'Date de naissance',
  `adresse` text DEFAULT NULL COMMENT 'Adresse du chauffeur',
  `type_permis` varchar(20) DEFAULT NULL COMMENT 'Type de permis (A, B, C, D, E)',
  `date_expiration_permis` date DEFAULT NULL COMMENT 'Date d''expiration du permis'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `code_client` varchar(20) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `firebase_uid` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `ville` varchar(50) DEFAULT NULL,
  `code_postal` varchar(10) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `type_client` enum('particulier','professionnel','entreprise') DEFAULT 'particulier',
  `statut` enum('actif','inactif','suspendu') DEFAULT 'actif',
  `credit_limit` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `client_uid` varchar(100) DEFAULT NULL COMMENT 'Identifiant unique du client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `numero_commande` varchar(50) NOT NULL,
  `produit` varchar(255) NOT NULL,
  `quantite` decimal(10,2) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `currency_id` int(11) DEFAULT 1 COMMENT 'Devise (1=USD)',
  `price_usd` decimal(15,2) DEFAULT NULL COMMENT 'Montant en USD',
  `total` decimal(15,2) NOT NULL,
  `station_destination` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','confirmee','preparation','expediee','livree','annulee') NOT NULL DEFAULT 'en_attente',
  `date_commande` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_livraison` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `commandes_approvisionnement`
--

CREATE TABLE `commandes_approvisionnement` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `fournisseur_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `numero_commande` varchar(50) NOT NULL,
  `quantite_commandee` decimal(12,2) NOT NULL COMMENT 'Quantité en litres',
  `prix_unitaire_prevu` decimal(8,2) DEFAULT NULL,
  `cout_total_prevu` decimal(15,2) DEFAULT NULL,
  `date_commande` datetime NOT NULL DEFAULT current_timestamp(),
  `date_livraison_prevue` datetime DEFAULT NULL,
  `statut` enum('brouillon','envoyee','confirmee','en_cours','livree','annulee') NOT NULL DEFAULT 'brouillon',
  `cree_par` int(11) DEFAULT NULL COMMENT 'ID de l''utilisateur qui a créé la commande',
  `observations` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des commandes d''approvisionnement';

-- --------------------------------------------------------

--
-- Table structure for table `corporates`
--

CREATE TABLE `corporates` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` text DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `statut` enum('actif','inactif','suspendu') DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` int(11) NOT NULL,
  `code` varchar(3) NOT NULL COMMENT 'Code ISO 4217 (USD, EUR, CDF, etc.)',
  `name` varchar(50) NOT NULL COMMENT 'Nom de la devise',
  `symbol` varchar(10) NOT NULL COMMENT 'Symbole ($, €, FC, etc.)',
  `is_base` tinyint(1) DEFAULT 0 COMMENT 'Devise de base (USD)',
  `is_active` tinyint(1) DEFAULT 1 COMMENT 'Devise active',
  `decimal_places` tinyint(4) DEFAULT 2 COMMENT 'Nombre de décimales',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cuves`
--

CREATE TABLE `cuves` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `produit_id` int(11) NOT NULL,
  `numero_cuve` varchar(20) NOT NULL,
  `capacite_totale` decimal(10,2) NOT NULL COMMENT 'Capacité totale en litres',
  `capacite_utile` decimal(10,2) NOT NULL COMMENT 'Capacité utile en litres',
  `niveau_actuel` decimal(10,2) DEFAULT 0.00 COMMENT 'Niveau actuel en litres',
  `niveau_alerte` decimal(10,2) DEFAULT NULL COMMENT 'Seuil d''alerte pour réapprovisionnement',
  `niveau_critique` decimal(10,2) DEFAULT NULL COMMENT 'Seuil critique',
  `type_cuve` enum('aerienne','enterree','semi_enterree') DEFAULT 'enterree',
  `materiau` varchar(100) DEFAULT NULL COMMENT 'Matériau de la cuve',
  `date_installation` date DEFAULT NULL,
  `date_derniere_inspection` date DEFAULT NULL,
  `statut` enum('active','inactive','maintenance','hors_service') NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des cuves de stockage de carburant';

-- --------------------------------------------------------

--
-- Table structure for table `exchange_rates`
--

CREATE TABLE `exchange_rates` (
  `id` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL COMMENT 'Devise cible',
  `rate` decimal(15,6) NOT NULL COMMENT 'Taux par rapport au USD (1 USD = X devise)',
  `date` date NOT NULL COMMENT 'Date du taux',
  `is_current` tinyint(1) DEFAULT 1 COMMENT 'Taux actuel',
  `created_by` int(11) DEFAULT NULL COMMENT 'Utilisateur qui a créé le taux',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `float_assignments`
--

CREATE TABLE `float_assignments` (
  `id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL,
  `chauffeur_id` int(11) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `statut` enum('actif','termine','suspendu') NOT NULL DEFAULT 'actif',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `float_maintenance`
--

CREATE TABLE `float_maintenance` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL,
  `type_maintenance` enum('revision','reparation','controle_technique','changement_pneus','vidange','autre') NOT NULL,
  `description` text NOT NULL,
  `cout` decimal(8,2) NOT NULL,
  `date_maintenance` date NOT NULL,
  `garage` varchar(100) DEFAULT NULL,
  `statut` enum('planifie','en_cours','termine','annule') DEFAULT 'planifie',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fournisseurs`
--

CREATE TABLE `fournisseurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `code_fournisseur` varchar(50) DEFAULT NULL,
  `contact_nom` varchar(255) DEFAULT NULL,
  `contact_telephone` varchar(50) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `conditions_paiement` text DEFAULT NULL COMMENT 'Conditions de paiement (ex: 30 jours)',
  `statut` enum('actif','inactif','suspendu') NOT NULL DEFAULT 'actif',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des fournisseurs de carburant';

-- --------------------------------------------------------

--
-- Table structure for table `historique_approvisionnement_vehicules`
--

CREATE TABLE `historique_approvisionnement_vehicules` (
  `id` int(11) NOT NULL,
  `vehicule_type` enum('corporate','client') NOT NULL COMMENT 'Type de véhicule (corporate ou client)',
  `vehicule_id` int(11) DEFAULT NULL COMMENT 'ID du véhicule dans sa table respective',
  `client_uid` varchar(100) DEFAULT NULL COMMENT 'UID du client si véhicule client',
  `station_id` int(11) DEFAULT NULL COMMENT 'Station où le plein a été effectué',
  `date_approvisionnement` datetime NOT NULL COMMENT 'Date et heure du plein',
  `quantite_litres` decimal(10,2) NOT NULL COMMENT 'Quantité de carburant en litres',
  `prix_unitaire` decimal(8,2) NOT NULL COMMENT 'Prix par litre',
  `montant_total` decimal(12,2) NOT NULL COMMENT 'Montant total payé',
  `type_carburant` enum('essence','diesel','hybride','gaz') NOT NULL COMMENT 'Type de carburant',
  `kilometrage` int(11) DEFAULT NULL COMMENT 'Kilométrage du véhicule au moment du plein',
  `latitude` decimal(10,8) DEFAULT NULL COMMENT 'Position GPS au moment du plein - Latitude',
  `longitude` decimal(11,8) DEFAULT NULL COMMENT 'Position GPS au moment du plein - Longitude',
  `mode_paiement` enum('especes','carte','mobile_money','wallet','credit') DEFAULT 'especes' COMMENT 'Mode de paiement utilisé',
  `numero_transaction` varchar(100) DEFAULT NULL COMMENT 'Numéro unique de transaction',
  `observations` text DEFAULT NULL COMMENT 'Notes ou observations',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Historique complet des approvisionnements en carburant pour tous les véhicules';

-- --------------------------------------------------------

--
-- Table structure for table `inventaire`
--

CREATE TABLE `inventaire` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `stock_actuel` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_minimum` decimal(10,2) NOT NULL DEFAULT 100.00,
  `stock_maximum` decimal(10,2) NOT NULL DEFAULT 5000.00,
  `derniere_livraison` date DEFAULT NULL,
  `prochaine_livraison` date DEFAULT NULL,
  `status` enum('ok','bas','critique','rupture') DEFAULT 'ok',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jaugeages_cuves`
--

CREATE TABLE `jaugeages_cuves` (
  `id` int(11) NOT NULL,
  `cuve_id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `niveau_mesure` decimal(10,2) NOT NULL COMMENT 'Niveau mesuré en litres',
  `hauteur_liquide` decimal(6,2) DEFAULT NULL COMMENT 'Hauteur du liquide en cm',
  `temperature` decimal(5,2) DEFAULT NULL,
  `eau_fond_cuve` decimal(6,2) DEFAULT 0.00 COMMENT 'Eau au fond de la cuve en cm',
  `type_jaugeage` enum('manuel','automatique','controle') NOT NULL DEFAULT 'manuel',
  `effectue_par` int(11) DEFAULT NULL,
  `date_jaugeage` datetime NOT NULL DEFAULT current_timestamp(),
  `observations` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des jaugeages des cuves';

-- --------------------------------------------------------

--
-- Table structure for table `missions`
--

CREATE TABLE `missions` (
  `id` int(11) NOT NULL,
  `numero_mission` varchar(100) NOT NULL,
  `vehicule_id` int(11) NOT NULL COMMENT 'Véhicule assigné',
  `chauffeur_id` int(11) NOT NULL COMMENT 'Chauffeur assigné',
  `corporate_id` int(11) NOT NULL COMMENT 'Corporate propriétaire',
  `station_depart_id` int(11) DEFAULT NULL COMMENT 'Station de départ',
  `station_arrivee_id` int(11) DEFAULT NULL COMMENT 'Station d''arrivée',
  `ville_depart` varchar(100) DEFAULT NULL,
  `ville_arrivee` varchar(100) DEFAULT NULL,
  `latitude_depart` decimal(10,8) DEFAULT NULL,
  `longitude_depart` decimal(11,8) DEFAULT NULL,
  `latitude_arrivee` decimal(10,8) DEFAULT NULL,
  `longitude_arrivee` decimal(11,8) DEFAULT NULL,
  `date_debut` datetime NOT NULL,
  `date_fin_prevue` datetime DEFAULT NULL,
  `date_fin_reelle` datetime DEFAULT NULL,
  `distance_km` decimal(10,2) DEFAULT NULL COMMENT 'Distance en kilomètres',
  `statut` enum('planifiee','en_cours','terminee','annulee') DEFAULT 'planifiee',
  `type_mission` enum('livraison','transport','maintenance','autre') DEFAULT 'livraison',
  `description` text DEFAULT NULL,
  `observations` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Missions des véhicules corporates';

-- --------------------------------------------------------

--
-- Table structure for table `mouvements_stock`
--

CREATE TABLE `mouvements_stock` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `cuve_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `type_mouvement` enum('entree','sortie','ajustement','transfert') NOT NULL,
  `quantite` decimal(12,2) NOT NULL COMMENT 'Quantité en litres (positive pour entrée, négative pour sortie)',
  `niveau_avant` decimal(12,2) DEFAULT NULL COMMENT 'Niveau avant le mouvement',
  `niveau_apres` decimal(12,2) DEFAULT NULL COMMENT 'Niveau après le mouvement',
  `reference_type` enum('approvisionnement','releve','jaugeage','manuel') DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL COMMENT 'ID de la référence (appro_id, releve_id, etc.)',
  `date_mouvement` datetime NOT NULL DEFAULT current_timestamp(),
  `effectue_par` int(11) DEFAULT NULL,
  `observations` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des mouvements de stock pour traçabilité complète';

-- --------------------------------------------------------

--
-- Table structure for table `pompes`
--

CREATE TABLE `pompes` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `code_pompe` varchar(50) NOT NULL,
  `type_produit` enum('essence','diesel','electrique','gaz','autre') NOT NULL DEFAULT 'essence',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `statut` enum('active','inactive','maintenance') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `numero_pompe` varchar(20) DEFAULT NULL,
  `marque` varchar(50) DEFAULT NULL,
  `modele` varchar(50) DEFAULT NULL,
  `index_actuel` decimal(10,2) DEFAULT 0.00 COMMENT 'Index actuel du compteur de la pompe en litres'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des pompes à carburant avec suivi de l''index actuel';

-- --------------------------------------------------------

--
-- Table structure for table `pompistes`
--

CREATE TABLE `pompistes` (
  `id` int(11) NOT NULL,
  `station_id` int(11) DEFAULT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portefeuille_budgets`
--

CREATE TABLE `portefeuille_budgets` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `mois` int(11) NOT NULL,
  `annee` int(11) NOT NULL,
  `budget_carburant` decimal(10,2) DEFAULT 0.00,
  `budget_maintenance` decimal(10,2) DEFAULT 0.00,
  `budget_salaires` decimal(10,2) DEFAULT 0.00,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portefeuille_transactions`
--

CREATE TABLE `portefeuille_transactions` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `type` enum('credit','debit') NOT NULL,
  `montant` decimal(15,2) NOT NULL,
  `currency_id` int(11) DEFAULT 1 COMMENT 'Devise (1=USD)',
  `amount_usd` decimal(15,2) DEFAULT NULL COMMENT 'Montant en USD',
  `categorie` enum('carburant','maintenance','salaire','autre') NOT NULL DEFAULT 'autre',
  `description` text DEFAULT NULL,
  `date_transaction` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `nom` varchar(255) NOT NULL,
  `categorie` varchar(50) DEFAULT 'autre',
  `description` text DEFAULT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `stock_actuel` int(11) DEFAULT 0,
  `stock_minimum` int(11) DEFAULT 10,
  `unite` varchar(20) DEFAULT 'unité',
  `statut` enum('disponible','rupture_stock','indisponible') DEFAULT 'disponible',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `releves_index`
--

CREATE TABLE `releves_index` (
  `id` int(11) NOT NULL,
  `pompe_id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `pompiste_id` int(11) DEFAULT NULL COMMENT 'Pompiste qui a fait le relevé',
  `type_releve` enum('ouverture','fermeture','intermediaire','controle') NOT NULL DEFAULT 'intermediaire',
  `index_compteur` decimal(12,2) NOT NULL COMMENT 'Index du compteur de la pompe en litres',
  `index_precedent` decimal(12,2) DEFAULT NULL COMMENT 'Index précédent (à renseigner manuellement)',
  `quantite_vendue` decimal(10,2) DEFAULT NULL COMMENT 'Quantité vendue (calculée côté application)',
  `montant_total` decimal(12,2) DEFAULT NULL COMMENT 'Montant total des ventes',
  `prix_unitaire` decimal(8,2) DEFAULT NULL COMMENT 'Prix au litre au moment du relevé',
  `date_releve` datetime NOT NULL DEFAULT current_timestamp(),
  `shift` enum('matin','apres_midi','soir','nuit') DEFAULT NULL COMMENT 'Période de travail',
  `observations` text DEFAULT NULL,
  `photo_compteur` varchar(255) DEFAULT NULL COMMENT 'Photo du compteur pour preuve',
  `validé` tinyint(1) DEFAULT 0 COMMENT 'Relevé validé par un superviseur',
  `validé_par` int(11) DEFAULT NULL COMMENT 'ID du superviseur qui a validé',
  `date_validation` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des relevés d''index des pompes pour suivre la consommation';

-- --------------------------------------------------------

--
-- Table structure for table `stations`
--

CREATE TABLE `stations` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `adresse` text DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `statut` enum('actif','inactif','suspendu') DEFAULT 'actif',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` enum('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `pays` varchar(100) DEFAULT 'RDC' COMMENT 'Pays',
  `manager_nom` varchar(100) DEFAULT NULL COMMENT 'Nom du manager de la station',
  `type_station` enum('principale','succursale') DEFAULT 'principale' COMMENT 'Type de station',
  `station_principale_id` int(11) DEFAULT NULL COMMENT 'ID de la station principale si succursale'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `station_points`
--

CREATE TABLE `station_points` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `type` enum('pompe','service','boutique','lavage','aire_repos','autre') NOT NULL DEFAULT 'pompe',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `statut` enum('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `station_sessions`
--

CREATE TABLE `station_sessions` (
  `id` int(11) NOT NULL,
  `station_user_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `station_users`
--

CREATE TABLE `station_users` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('manager','employee','pompiste') DEFAULT 'employee',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `full_name` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'actif',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `succursales`
--

CREATE TABLE `succursales` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `nom_succursale` varchar(255) NOT NULL,
  `adresse` text DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('pompiste','station','corporate','admin','superadmin') DEFAULT 'pompiste',
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `email`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$.otAzY85ZbbHEgaCDzl.OupJZcCi8Yu93e2TTjAO.Ge9.Q5YEglqi', 'Admin', 'admin@fuel.cd', 'admin', 'active', '2025-10-26 16:40:43', '2025-10-28 18:55:52'),
(2, 'manager', '$2y$10$jCLtrL3ac9pUgW5aoBuGHOi7vIHYwjB6gFdcCfxhwViFHN5g65lFy', 'Manager', 'manager@fuel.cd', '', 'active', '2025-10-26 16:40:43', '2025-10-26 19:08:18');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_positions`
--

CREATE TABLE `vehicle_positions` (
  `id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `speed_kmh` decimal(6,2) DEFAULT NULL,
  `heading_deg` decimal(5,2) DEFAULT NULL,
  `fuel_level_pct` decimal(5,2) DEFAULT NULL,
  `odometer_km` decimal(10,2) DEFAULT NULL,
  `engine_on` tinyint(1) DEFAULT 0,
  `status` enum('moving','stopped','idle','offline') DEFAULT 'offline',
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vehicules`
--

CREATE TABLE `vehicules` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `marque` varchar(100) NOT NULL,
  `modele` varchar(100) NOT NULL,
  `immatriculation` varchar(50) NOT NULL,
  `type_vehicule` enum('voiture','camion','fourgon','moto','autre') NOT NULL DEFAULT 'voiture',
  `type_carburant` enum('essence','diesel','electrique','hybride','gpl') NOT NULL DEFAULT 'essence',
  `capacite_reservoir` decimal(8,2) DEFAULT NULL,
  `consommation_moyenne` decimal(8,2) DEFAULT NULL,
  `statut` enum('actif','inactif','maintenance','vendu') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL COMMENT 'Position GPS - Latitude',
  `longitude` decimal(11,8) DEFAULT NULL COMMENT 'Position GPS - Longitude',
  `niveau_carburant` decimal(10,2) DEFAULT 50.00 COMMENT 'Niveau actuel de carburant en litres',
  `type` varchar(50) DEFAULT NULL COMMENT 'Type de véhicule (Camion, Camionnette, etc.)',
  `plaque` varchar(20) DEFAULT NULL COMMENT 'Numéro de plaque d''immatriculation',
  `annee` int(4) DEFAULT NULL COMMENT 'Année de fabrication'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vehicules_clients`
--

CREATE TABLE `vehicules_clients` (
  `id` int(11) NOT NULL,
  `client_uid` varchar(100) DEFAULT NULL COMMENT 'UID du client propri├®taire',
  `marque` varchar(50) DEFAULT NULL COMMENT 'Marque du v├®hicule',
  `model` varchar(50) DEFAULT NULL COMMENT 'Mod├¿le du v├®hicule',
  `annee` varchar(20) DEFAULT NULL COMMENT 'Année de fabrication',
  `plaque` varchar(10) DEFAULT NULL COMMENT 'Numéro de plaque d''immatriculation',
  `fuel_type` varchar(30) DEFAULT NULL COMMENT 'Type de carburant (essence, diesel, etc.)',
  `color` varchar(30) NOT NULL COMMENT 'Couleur du v├®hicule',
  `custom_name` varchar(30) NOT NULL COMMENT 'Nom personnalis├® donn├® par le client',
  `description` longtext DEFAULT NULL COMMENT 'Description ou notes supplémentaires',
  `is_default` varchar(10) DEFAULT 'false' COMMENT 'Véhicule par défaut du client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL COMMENT 'Position GPS - Latitude',
  `longitude` decimal(11,8) DEFAULT NULL COMMENT 'Position GPS - Longitude',
  `capacite_reservoir` decimal(10,2) DEFAULT 60.00 COMMENT 'Capacité totale du réservoir en litres',
  `niveau_carburant` decimal(10,2) DEFAULT 30.00 COMMENT 'Niveau actuel de carburant en litres'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des véhicules enregistrés par les clients';

-- --------------------------------------------------------

--
-- Table structure for table `ventes`
--

CREATE TABLE `ventes` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL COMMENT 'Station où la vente a eu lieu',
  `client_uid` varchar(100) DEFAULT NULL COMMENT 'UID du client (si client enregistré)',
  `vehicule_id` int(11) DEFAULT NULL COMMENT 'ID du véhicule utilisé',
  `produit_id` int(11) NOT NULL COMMENT 'Produit vendu',
  `type_produit` enum('essence','diesel','electrique','gaz','autre') NOT NULL DEFAULT 'essence' COMMENT 'Type de carburant',
  `quantite` decimal(10,2) NOT NULL COMMENT 'Quantité vendue en litres',
  `prix_unitaire` decimal(8,2) NOT NULL COMMENT 'Prix par litre',
  `montant_total` decimal(12,2) NOT NULL COMMENT 'Montant total de la vente',
  `pompe_id` int(11) DEFAULT NULL COMMENT 'Pompe utilisée',
  `pompiste_id` int(11) DEFAULT NULL COMMENT 'Pompiste qui a effectué la vente',
  `mode_paiement` enum('especes','carte','mobile_money','wallet','credit') DEFAULT 'especes' COMMENT 'Mode de paiement',
  `statut` enum('en_attente','validee','annulee','remboursee') NOT NULL DEFAULT 'validee' COMMENT 'Statut de la vente',
  `numero_transaction` varchar(100) DEFAULT NULL COMMENT 'Numéro de transaction unique',
  `date_vente` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Date et heure de la vente',
  `observations` text DEFAULT NULL COMMENT 'Notes ou observations',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des ventes de carburant';

-- --------------------------------------------------------

--
-- Table structure for table `ventes_produits`
--

CREATE TABLE `ventes_produits` (
  `id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `succursale_id` int(11) DEFAULT NULL,
  `pompiste_id` int(11) DEFAULT NULL,
  `produit_id` int(11) NOT NULL,
  `client` varchar(255) DEFAULT NULL,
  `quantite` int(11) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `montant_total` decimal(12,2) NOT NULL,
  `remarques` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `affectations`
--
ALTER TABLE `affectations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pompiste_id` (`pompiste_id`),
  ADD KEY `pompe_id` (`pompe_id`),
  ADD KEY `date_fin` (`date_fin`),
  ADD KEY `idx_affectations_active` (`pompiste_id`,`date_fin`),
  ADD KEY `idx_affectations_pompe_active` (`pompe_id`,`date_fin`);

--
-- Indexes for table `affectations_vehicules`
--
ALTER TABLE `affectations_vehicules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vehicule` (`vehicule_id`),
  ADD KEY `idx_chauffeur` (`chauffeur_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_dates` (`date_debut`,`date_fin`);

--
-- Indexes for table `approvisionnements`
--
ALTER TABLE `approvisionnements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_produit_id` (`produit_id`),
  ADD KEY `idx_date_livraison` (`date_livraison`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_numero_bon` (`numero_bon_livraison`),
  ADD KEY `idx_receptionne_par` (`receptionne_par`),
  ADD KEY `idx_station_date` (`station_id`,`date_livraison`),
  ADD KEY `idx_produit_date` (`produit_id`,`date_livraison`),
  ADD KEY `idx_approvisionnements_succursale` (`succursale_id`);

--
-- Indexes for table `categories_produits`
--
ALTER TABLE `categories_produits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categories_station` (`station_id`),
  ADD KEY `idx_categories_succursale` (`succursale_id`),
  ADD KEY `idx_categories_statut` (`statut`);

--
-- Indexes for table `chauffeurs`
--
ALTER TABLE `chauffeurs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `corporate_id` (`corporate_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_numero_permis` (`numero_permis`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_client` (`code_client`),
  ADD UNIQUE KEY `client_uid` (`client_uid`),
  ADD KEY `idx_firebase_uid` (`firebase_uid`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_client_uid` (`client_uid`),
  ADD KEY `idx_nom` (`nom`,`prenom`),
  ADD KEY `idx_telephone` (`telephone`),
  ADD KEY `idx_ville` (`ville`);

--
-- Indexes for table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_commande` (`numero_commande`),
  ADD KEY `corporate_id` (`corporate_id`),
  ADD KEY `idx_commandes_currency` (`currency_id`);

--
-- Indexes for table `commandes_approvisionnement`
--
ALTER TABLE `commandes_approvisionnement`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_numero_commande` (`numero_commande`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_fournisseur_id` (`fournisseur_id`),
  ADD KEY `idx_produit_id` (`produit_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_date_commande` (`date_commande`),
  ADD KEY `fk_commande_user` (`cree_par`);

--
-- Indexes for table `corporates`
--
ALTER TABLE `corporates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username_corporate` (`username`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_currency_code` (`code`),
  ADD KEY `idx_currency_active` (`is_active`);

--
-- Indexes for table `cuves`
--
ALTER TABLE `cuves`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_station_cuve` (`station_id`,`numero_cuve`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_produit_id` (`produit_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_cuves_succursale` (`succursale_id`);

--
-- Indexes for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_currency_date` (`currency_id`,`date`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_exchange_rate_date` (`date`),
  ADD KEY `idx_exchange_rate_current` (`is_current`);

--
-- Indexes for table `float_assignments`
--
ALTER TABLE `float_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicule_id` (`vehicule_id`),
  ADD KEY `chauffeur_id` (`chauffeur_id`);

--
-- Indexes for table `float_maintenance`
--
ALTER TABLE `float_maintenance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_code_fournisseur` (`code_fournisseur`),
  ADD KEY `idx_statut` (`statut`);

--
-- Indexes for table `historique_approvisionnement_vehicules`
--
ALTER TABLE `historique_approvisionnement_vehicules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_transaction` (`numero_transaction`),
  ADD KEY `idx_vehicule_type_id` (`vehicule_type`,`vehicule_id`),
  ADD KEY `idx_client_uid` (`client_uid`),
  ADD KEY `idx_station` (`station_id`),
  ADD KEY `idx_date` (`date_approvisionnement`),
  ADD KEY `idx_gps` (`latitude`,`longitude`),
  ADD KEY `idx_type_carburant` (`type_carburant`),
  ADD KEY `idx_mode_paiement` (`mode_paiement`);

--
-- Indexes for table `inventaire`
--
ALTER TABLE `inventaire`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_station_produit` (`station_id`,`produit_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Indexes for table `jaugeages_cuves`
--
ALTER TABLE `jaugeages_cuves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cuve_id` (`cuve_id`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_date_jaugeage` (`date_jaugeage`),
  ADD KEY `idx_effectue_par` (`effectue_par`);

--
-- Indexes for table `missions`
--
ALTER TABLE `missions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_mission` (`numero_mission`),
  ADD UNIQUE KEY `unique_numero_mission` (`numero_mission`),
  ADD KEY `idx_vehicule` (`vehicule_id`),
  ADD KEY `idx_chauffeur` (`chauffeur_id`),
  ADD KEY `idx_corporate` (`corporate_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_dates` (`date_debut`,`date_fin_reelle`),
  ADD KEY `idx_gps_depart` (`latitude_depart`,`longitude_depart`),
  ADD KEY `idx_gps_arrivee` (`latitude_arrivee`,`longitude_arrivee`);

--
-- Indexes for table `mouvements_stock`
--
ALTER TABLE `mouvements_stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_cuve_id` (`cuve_id`),
  ADD KEY `idx_produit_id` (`produit_id`),
  ADD KEY `idx_type_mouvement` (`type_mouvement`),
  ADD KEY `idx_date_mouvement` (`date_mouvement`),
  ADD KEY `idx_reference` (`reference_type`,`reference_id`),
  ADD KEY `fk_mouvement_user` (`effectue_par`),
  ADD KEY `idx_mouvements_stock_succursale` (`succursale_id`);

--
-- Indexes for table `pompes`
--
ALTER TABLE `pompes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_station_code` (`station_id`,`code_pompe`),
  ADD KEY `station_id` (`station_id`),
  ADD KEY `fk_pompes_succursale` (`succursale_id`);

--
-- Indexes for table `pompistes`
--
ALTER TABLE `pompistes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username_pompiste` (`username`),
  ADD KEY `station_id` (`station_id`),
  ADD KEY `succursale_id` (`succursale_id`);

--
-- Indexes for table `portefeuille_budgets`
--
ALTER TABLE `portefeuille_budgets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_budget` (`corporate_id`,`mois`,`annee`);

--
-- Indexes for table `portefeuille_transactions`
--
ALTER TABLE `portefeuille_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `corporate_id` (`corporate_id`),
  ADD KEY `idx_portefeuille_transactions_currency` (`currency_id`);

--
-- Indexes for table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_station` (`station_id`),
  ADD KEY `idx_succursale` (`succursale_id`),
  ADD KEY `idx_categorie` (`categorie`),
  ADD KEY `idx_statut` (`statut`);

--
-- Indexes for table `releves_index`
--
ALTER TABLE `releves_index`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pompe_id` (`pompe_id`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_pompiste_id` (`pompiste_id`),
  ADD KEY `idx_date_releve` (`date_releve`),
  ADD KEY `idx_type_releve` (`type_releve`),
  ADD KEY `idx_shift` (`shift`),
  ADD KEY `idx_date_station` (`station_id`,`date_releve`),
  ADD KEY `idx_pompe_date` (`pompe_id`,`date_releve`),
  ADD KEY `idx_releves_index_succursale` (`succursale_id`);

--
-- Indexes for table `stations`
--
ALTER TABLE `stations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username_station` (`username`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_ville` (`ville`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_nom` (`nom`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_type_station` (`type_station`),
  ADD KEY `idx_station_principale` (`station_principale_id`);

--
-- Indexes for table `station_points`
--
ALTER TABLE `station_points`
  ADD PRIMARY KEY (`id`),
  ADD KEY `station_id` (`station_id`);

--
-- Indexes for table `station_sessions`
--
ALTER TABLE `station_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_token` (`session_token`),
  ADD KEY `station_user_id` (`station_user_id`);

--
-- Indexes for table `station_users`
--
ALTER TABLE `station_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `station_id` (`station_id`),
  ADD KEY `idx_username_station` (`username`);

--
-- Indexes for table `succursales`
--
ALTER TABLE `succursales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username_succursale` (`username`),
  ADD KEY `station_id` (`station_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vehicle_positions`
--
ALTER TABLE `vehicle_positions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicule_id` (`vehicule_id`),
  ADD KEY `corporate_id` (`corporate_id`),
  ADD KEY `idx_vehicle_positions_recent` (`vehicule_id`,`recorded_at`);

--
-- Indexes for table `vehicules`
--
ALTER TABLE `vehicules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `immatriculation` (`immatriculation`),
  ADD KEY `corporate_id` (`corporate_id`),
  ADD KEY `idx_gps` (`latitude`,`longitude`),
  ADD KEY `idx_niveau_carburant` (`niveau_carburant`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_plaque` (`plaque`),
  ADD KEY `idx_immatriculation` (`immatriculation`);

--
-- Indexes for table `vehicules_clients`
--
ALTER TABLE `vehicules_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client_uid` (`client_uid`),
  ADD KEY `idx_plaque` (`plaque`),
  ADD KEY `idx_is_default` (`is_default`),
  ADD KEY `idx_gps` (`latitude`,`longitude`),
  ADD KEY `idx_niveau_carburant` (`niveau_carburant`);

--
-- Indexes for table `ventes`
--
ALTER TABLE `ventes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_transaction` (`numero_transaction`),
  ADD KEY `idx_station_id` (`station_id`),
  ADD KEY `idx_client_uid` (`client_uid`),
  ADD KEY `idx_vehicule_id` (`vehicule_id`),
  ADD KEY `idx_produit_id` (`produit_id`),
  ADD KEY `idx_type_produit` (`type_produit`),
  ADD KEY `idx_date_vente` (`date_vente`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_mode_paiement` (`mode_paiement`),
  ADD KEY `fk_vente_pompe` (`pompe_id`),
  ADD KEY `fk_vente_pompiste` (`pompiste_id`);

--
-- Indexes for table `ventes_produits`
--
ALTER TABLE `ventes_produits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `station_id` (`station_id`),
  ADD KEY `succursale_id` (`succursale_id`),
  ADD KEY `pompiste_id` (`pompiste_id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `affectations`
--
ALTER TABLE `affectations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `affectations_vehicules`
--
ALTER TABLE `affectations_vehicules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `approvisionnements`
--
ALTER TABLE `approvisionnements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories_produits`
--
ALTER TABLE `categories_produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chauffeurs`
--
ALTER TABLE `chauffeurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `commandes_approvisionnement`
--
ALTER TABLE `commandes_approvisionnement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `corporates`
--
ALTER TABLE `corporates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cuves`
--
ALTER TABLE `cuves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `float_assignments`
--
ALTER TABLE `float_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `float_maintenance`
--
ALTER TABLE `float_maintenance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `historique_approvisionnement_vehicules`
--
ALTER TABLE `historique_approvisionnement_vehicules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventaire`
--
ALTER TABLE `inventaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jaugeages_cuves`
--
ALTER TABLE `jaugeages_cuves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `missions`
--
ALTER TABLE `missions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mouvements_stock`
--
ALTER TABLE `mouvements_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pompes`
--
ALTER TABLE `pompes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pompistes`
--
ALTER TABLE `pompistes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portefeuille_budgets`
--
ALTER TABLE `portefeuille_budgets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portefeuille_transactions`
--
ALTER TABLE `portefeuille_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `releves_index`
--
ALTER TABLE `releves_index`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stations`
--
ALTER TABLE `stations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `station_points`
--
ALTER TABLE `station_points`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `station_sessions`
--
ALTER TABLE `station_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `station_users`
--
ALTER TABLE `station_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `succursales`
--
ALTER TABLE `succursales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicle_positions`
--
ALTER TABLE `vehicle_positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vehicules`
--
ALTER TABLE `vehicules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vehicules_clients`
--
ALTER TABLE `vehicules_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ventes`
--
ALTER TABLE `ventes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ventes_produits`
--
ALTER TABLE `ventes_produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `affectations`
--
ALTER TABLE `affectations`
  ADD CONSTRAINT `affectations_ibfk_1` FOREIGN KEY (`pompiste_id`) REFERENCES `pompistes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `affectations_ibfk_2` FOREIGN KEY (`pompe_id`) REFERENCES `pompes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `approvisionnements`
--
ALTER TABLE `approvisionnements`
  ADD CONSTRAINT `fk_appro_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `fk_appro_receptionne` FOREIGN KEY (`receptionne_par`) REFERENCES `station_users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_appro_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_approvisionnements_succursale` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories_produits`
--
ALTER TABLE `categories_produits`
  ADD CONSTRAINT `fk_categories_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_categories_succursale` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `chauffeurs`
--
ALTER TABLE `chauffeurs`
  ADD CONSTRAINT `chauffeurs_ibfk_1` FOREIGN KEY (`corporate_id`) REFERENCES `corporates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`corporate_id`) REFERENCES `corporates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`);

--
-- Constraints for table `commandes_approvisionnement`
--
ALTER TABLE `commandes_approvisionnement`
  ADD CONSTRAINT `fk_commande_fournisseur` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`),
  ADD CONSTRAINT `fk_commande_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `fk_commande_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_commande_user` FOREIGN KEY (`cree_par`) REFERENCES `station_users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cuves`
--
ALTER TABLE `cuves`
  ADD CONSTRAINT `fk_cuves_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `fk_cuves_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cuves_succursale` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  ADD CONSTRAINT `exchange_rates_ibfk_1` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exchange_rates_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `float_assignments`
--
ALTER TABLE `float_assignments`
  ADD CONSTRAINT `float_assignments_ibfk_1` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `float_assignments_ibfk_2` FOREIGN KEY (`chauffeur_id`) REFERENCES `chauffeurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventaire`
--
ALTER TABLE `inventaire`
  ADD CONSTRAINT `inventaire_ibfk_1` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventaire_ibfk_2` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jaugeages_cuves`
--
ALTER TABLE `jaugeages_cuves`
  ADD CONSTRAINT `fk_jaugeage_cuve` FOREIGN KEY (`cuve_id`) REFERENCES `cuves` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jaugeage_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jaugeage_user` FOREIGN KEY (`effectue_par`) REFERENCES `station_users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `mouvements_stock`
--
ALTER TABLE `mouvements_stock`
  ADD CONSTRAINT `fk_mouvement_cuve` FOREIGN KEY (`cuve_id`) REFERENCES `cuves` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mouvement_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `fk_mouvement_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mouvement_user` FOREIGN KEY (`effectue_par`) REFERENCES `station_users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_mouvements_stock_succursale` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pompes`
--
ALTER TABLE `pompes`
  ADD CONSTRAINT `fk_pompes_succursale` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pompes_station_fk` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pompistes`
--
ALTER TABLE `pompistes`
  ADD CONSTRAINT `pompistes_station_fk` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pompistes_succursale_fk` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portefeuille_transactions`
--
ALTER TABLE `portefeuille_transactions`
  ADD CONSTRAINT `portefeuille_transactions_ibfk_1` FOREIGN KEY (`corporate_id`) REFERENCES `corporates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `portefeuille_transactions_ibfk_2` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`id`);

--
-- Constraints for table `releves_index`
--
ALTER TABLE `releves_index`
  ADD CONSTRAINT `fk_releves_index_succursale` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_releves_pompe` FOREIGN KEY (`pompe_id`) REFERENCES `pompes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_releves_pompiste` FOREIGN KEY (`pompiste_id`) REFERENCES `station_users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_releves_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `station_sessions`
--
ALTER TABLE `station_sessions`
  ADD CONSTRAINT `station_sessions_ibfk_1` FOREIGN KEY (`station_user_id`) REFERENCES `station_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `station_users`
--
ALTER TABLE `station_users`
  ADD CONSTRAINT `station_users_ibfk_1` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `succursales`
--
ALTER TABLE `succursales`
  ADD CONSTRAINT `succursales_station_fk` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicle_positions`
--
ALTER TABLE `vehicle_positions`
  ADD CONSTRAINT `vehicle_positions_corporate_fk` FOREIGN KEY (`corporate_id`) REFERENCES `corporates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vehicle_positions_vehicule_fk` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicules`
--
ALTER TABLE `vehicules`
  ADD CONSTRAINT `vehicules_ibfk_1` FOREIGN KEY (`corporate_id`) REFERENCES `corporates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ventes`
--
ALTER TABLE `ventes`
  ADD CONSTRAINT `fk_vente_pompe` FOREIGN KEY (`pompe_id`) REFERENCES `pompes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_vente_pompiste` FOREIGN KEY (`pompiste_id`) REFERENCES `station_users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_vente_produit` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `fk_vente_station` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_vente_vehicule` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicules_clients` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ventes_produits`
--
ALTER TABLE `ventes_produits`
  ADD CONSTRAINT `ventes_produits_ibfk_1` FOREIGN KEY (`station_id`) REFERENCES `stations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ventes_produits_ibfk_2` FOREIGN KEY (`succursale_id`) REFERENCES `succursales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ventes_produits_ibfk_3` FOREIGN KEY (`pompiste_id`) REFERENCES `pompistes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventes_produits_ibfk_4` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
