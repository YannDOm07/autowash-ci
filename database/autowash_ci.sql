-- =========================================
-- AutoWash CI - Script SQL Complet
-- Compatible MySQL / MariaDB (XAMPP/WAMP)
-- =========================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `autowash_ci` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `autowash_ci`;

-- =====================
-- TABLE: users
-- =====================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','caissier','client') NOT NULL DEFAULT 'client',
  `telephone` varchar(20) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: clients
-- =====================
DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `niveau_fidelite` enum('bronze','silver','gold') NOT NULL DEFAULT 'bronze',
  `user_id` int(11) DEFAULT NULL COMMENT 'Si le client a un compte en ligne',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `telephone` (`telephone`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: vehicules
-- =====================
DROP TABLE IF EXISTS `vehicules`;
CREATE TABLE `vehicules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `marque` varchar(80) NOT NULL,
  `modele` varchar(80) DEFAULT NULL,
  `immatriculation` varchar(30) DEFAULT NULL,
  `couleur` varchar(50) DEFAULT NULL,
  `type_vehicule` enum('berline','suv','pickup','moto','camion','autre') NOT NULL DEFAULT 'berline',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: services
-- =====================
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,0) NOT NULL,
  `duree_minutes` int(11) NOT NULL DEFAULT 30,
  `categorie` enum('lavage','nettoyage','polishing','forfait','autre') NOT NULL DEFAULT 'lavage',
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: commandes
-- =====================
DROP TABLE IF EXISTS `commandes`;
CREATE TABLE `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `vehicule_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'Caissier qui a créé la commande',
  `statut` enum('en_attente','en_cours','termine','annule','paye') NOT NULL DEFAULT 'en_attente',
  `type_commande` enum('rdv','urgent','enligne') NOT NULL DEFAULT 'urgent',
  `date_rdv` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total` decimal(10,0) NOT NULL DEFAULT 0,
  `points_gagnes` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `vehicule_id` (`vehicule_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: commande_services (pivot)
-- =====================
DROP TABLE IF EXISTS `commande_services`;
CREATE TABLE `commande_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commande_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `prix_unitaire` decimal(10,0) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `commande_id` (`commande_id`),
  KEY `service_id` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: paiements
-- =====================
DROP TABLE IF EXISTS `paiements`;
CREATE TABLE `paiements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commande_id` int(11) NOT NULL,
  `montant` decimal(10,0) NOT NULL,
  `mode_paiement` enum('especes','orange_money','moov_money') NOT NULL DEFAULT 'especes',
  `statut` enum('en_attente','confirme','echoue') NOT NULL DEFAULT 'en_attente',
  `reference_mobile` varchar(100) DEFAULT NULL,
  `numero_mobile` varchar(20) DEFAULT NULL,
  `caissier_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `commande_id` (`commande_id`),
  KEY `caissier_id` (`caissier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: fidelite_transactions
-- =====================
DROP TABLE IF EXISTS `fidelite_transactions`;
CREATE TABLE `fidelite_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `commande_id` int(11) DEFAULT NULL,
  `type` enum('gain','utilisation') NOT NULL DEFAULT 'gain',
  `points` int(11) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `commande_id` (`commande_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: caisse_sessions
-- =====================
DROP TABLE IF EXISTS `caisse_sessions`;
CREATE TABLE `caisse_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `fond_ouverture` decimal(10,0) NOT NULL DEFAULT 0,
  `fond_fermeture` decimal(10,0) DEFAULT NULL,
  `total_especes` decimal(10,0) NOT NULL DEFAULT 0,
  `total_mobile` decimal(10,0) NOT NULL DEFAULT 0,
  `date_ouverture` datetime NOT NULL DEFAULT current_timestamp(),
  `date_fermeture` datetime DEFAULT NULL,
  `statut` enum('ouverte','fermee') NOT NULL DEFAULT 'ouverte',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================
-- TABLE: rendez_vous
-- =====================
DROP TABLE IF EXISTS `rendez_vous`;
CREATE TABLE `rendez_vous` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `vehicule_id` int(11) DEFAULT NULL,
  `date_rdv` datetime NOT NULL,
  `services_notes` text DEFAULT NULL,
  `statut` enum('confirme','annule','complete') NOT NULL DEFAULT 'confirme',
  `source` enum('en_ligne','caissier') NOT NULL DEFAULT 'caissier',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- CONTRAINTES CLÉS ÉTRANGÈRES
-- =========================================
ALTER TABLE `clients`
  ADD CONSTRAINT `fk_clients_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `vehicules`
  ADD CONSTRAINT `fk_vehicules_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_commandes_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `fk_commandes_vehicule` FOREIGN KEY (`vehicule_id`) REFERENCES `vehicules` (`id`),
  ADD CONSTRAINT `fk_commandes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `commande_services`
  ADD CONSTRAINT `fk_cs_commande` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cs_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

ALTER TABLE `paiements`
  ADD CONSTRAINT `fk_paiements_commande` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`),
  ADD CONSTRAINT `fk_paiements_caissier` FOREIGN KEY (`caissier_id`) REFERENCES `users` (`id`);

ALTER TABLE `fidelite_transactions`
  ADD CONSTRAINT `fk_ft_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `fk_ft_commande` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE SET NULL;

ALTER TABLE `caisse_sessions`
  ADD CONSTRAINT `fk_cs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `rendez_vous`
  ADD CONSTRAINT `fk_rdv_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);

-- =========================================
-- DONNÉES FACTICES (SEED DATA)
-- =========================================

-- Utilisateurs (password = bcrypt de "Admin@2024", "Caisse@2024", "Client@2024")
INSERT INTO `users` (`id`, `nom`, `email`, `password`, `role`, `telephone`) VALUES
(1, 'Koné Amadou', 'admin@autowash.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '0700000001'),
(2, 'Touré Mamadou', 'caissier@autowash.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'caissier', '0700000002'),
(3, 'Bamba Fatoumata', 'client@autowash.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', '0700000003');

-- NOTE: Le hash bcrypt ci-dessus correspond au mot de passe "password"
-- Pour la demo, utiliser: admin@autowash.ci / password
--                         caissier@autowash.ci / password
--                         client@autowash.ci / password

-- Services
INSERT INTO `services` (`id`, `nom`, `description`, `prix`, `duree_minutes`, `categorie`) VALUES
(1, 'Lavage Simple (Extérieur)', 'Lavage extérieur complet au jet haute pression', 2000, 20, 'lavage'),
(2, 'Lavage Complet (Intérieur + Extérieur)', 'Lavage extérieur + nettoyage intérieur aspiration', 4000, 45, 'lavage'),
(3, 'Lavage Moteur', 'Nettoyage du compartiment moteur', 2500, 30, 'nettoyage'),
(4, 'Nettoyage Cuir / Tissu', 'Nettoyage en profondeur des sièges', 5000, 60, 'nettoyage'),
(5, 'Polishing / Cirage', 'Polissage et cirage carrosserie brillant', 7500, 90, 'polishing'),
(6, 'Forfait Abidjan Pluie', 'Lavage complet spécial après pluie + protection carrosserie', 6000, 60, 'forfait');

-- Clients
INSERT INTO `clients` (`id`, `nom`, `prenom`, `telephone`, `email`, `points`, `niveau_fidelite`, `user_id`) VALUES
(1, 'Diallo', 'Ibrahim', '0701234567', 'ibrahim.diallo@gmail.com', 520, 'gold', 3),
(2, 'Coulibaly', 'Aïcha', '0709876543', 'aicha.coulibaly@gmail.com', 260, 'silver', NULL),
(3, 'Konaté', 'Sékou', '0707777777', 'sekou.konate@gmail.com', 85, 'bronze', NULL),
(4, 'Yao', 'Adjoua', '0771234567', 'adjoua.yao@gmail.com', 0, 'bronze', NULL),
(5, 'N\'Guessan', 'Koffi', '0779876543', NULL, 150, 'bronze', NULL);

-- Véhicules
INSERT INTO `vehicules` (`id`, `client_id`, `marque`, `modele`, `immatriculation`, `couleur`, `type_vehicule`) VALUES
(1, 1, 'Toyota', 'Land Cruiser', 'AB-1234-CI', 'Blanc', 'suv'),
(2, 1, 'Honda', 'Accord', 'AB-5678-CI', 'Noir', 'berline'),
(3, 2, 'Hyundai', 'i10', 'AA-9999-CI', 'Rouge', 'berline'),
(4, 3, 'Nissan', 'Pickup', 'BB-4567-CI', 'Gris', 'pickup'),
(5, 4, 'Mercedes', 'Classe C', 'AA-1111-CI', 'Argent', 'berline'),
(6, 5, 'Peugeot', '206', 'CC-2222-CI', 'Bleu', 'berline');

-- Commandes passées
INSERT INTO `commandes` (`id`, `client_id`, `vehicule_id`, `user_id`, `statut`, `type_commande`, `date_rdv`, `total`, `points_gagnes`, `created_at`) VALUES
(1, 1, 1, 2, 'paye', 'urgent', NULL, 6000, 6, '2026-02-28 09:00:00'),
(2, 1, 2, 2, 'paye', 'rdv', '2026-03-01 10:00:00', 4000, 4, '2026-03-01 10:30:00'),
(3, 2, 3, 2, 'paye', 'urgent', NULL, 7500, 7, '2026-03-01 14:00:00'),
(4, 3, 4, 2, 'paye', 'urgent', NULL, 2000, 2, '2026-03-02 11:00:00'),
(5, 5, 6, 2, 'en_cours', 'urgent', NULL, 4000, 4, '2026-03-03 09:00:00');

-- Détail commandes
INSERT INTO `commande_services` (`commande_id`, `service_id`, `prix_unitaire`, `quantite`) VALUES
(1, 6, 6000, 1),
(2, 2, 4000, 1),
(3, 5, 7500, 1),
(4, 1, 2000, 1),
(5, 2, 4000, 1);

-- Paiements
INSERT INTO `paiements` (`commande_id`, `montant`, `mode_paiement`, `statut`, `reference_mobile`, `numero_mobile`, `caissier_id`, `created_at`) VALUES
(1, 6000, 'orange_money', 'confirme', 'OM-2024-000001', '0701234567', 2, '2026-02-28 09:30:00'),
(2, 4000, 'especes', 'confirme', NULL, NULL, 2, '2026-03-01 11:00:00'),
(3, 7500, 'moov_money', 'confirme', 'MM-2024-000002', '0709876543', 2, '2026-03-01 14:30:00'),
(4, 2000, 'especes', 'confirme', NULL, NULL, 2, '2026-03-02 11:30:00');

-- Transactions fidélité
INSERT INTO `fidelite_transactions` (`client_id`, `commande_id`, `type`, `points`, `description`) VALUES
(1, 1, 'gain', 6, 'Points gagnés - Forfait Abidjan Pluie 6000 FCFA'),
(1, 2, 'gain', 4, 'Points gagnés - Lavage Complet 4000 FCFA'),
(2, 3, 'gain', 7, 'Points gagnés - Polishing 7500 FCFA'),
(3, 4, 'gain', 2, 'Points gagnés - Lavage Simple 2000 FCFA'),
(5, 5, 'gain', 4, 'Points gagnés - Lavage Complet 4000 FCFA');

-- Sessions caisse
INSERT INTO `caisse_sessions` (`user_id`, `fond_ouverture`, `fond_fermeture`, `total_especes`, `total_mobile`, `date_ouverture`, `date_fermeture`, `statut`) VALUES
(2, 50000, 56000, 6000, 13500, '2026-03-02 08:00:00', '2026-03-02 18:00:00', 'fermee'),
(2, 50000, NULL, 0, 0, '2026-03-03 08:00:00', NULL, 'ouverte');

-- Rendez-vous
INSERT INTO `rendez_vous` (`client_id`, `vehicule_id`, `date_rdv`, `services_notes`, `statut`, `source`) VALUES
(4, 5, '2026-03-04 09:00:00', 'Lavage complet + polishing', 'confirme', 'en_ligne'),
(1, 1, '2026-03-04 11:00:00', 'Lavage simple', 'confirme', 'caissier'),
(2, 3, '2026-03-05 10:00:00', 'Nettoyage cuir', 'confirme', 'en_ligne');

COMMIT;
