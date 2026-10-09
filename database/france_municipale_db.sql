-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 09 oct. 2026 à 11:56
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `france_municipale_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `citoyens`
--

DROP TABLE IF EXISTS `citoyens`;
CREATE TABLE IF NOT EXISTS `citoyens` (
  `numero_electeur` int NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_insee` char(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `signature_avant` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `a_vote` tinyint(1) NOT NULL DEFAULT '0',
  `signature_apres` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`numero_electeur`),
  KEY `fk_citoyen_commune` (`code_insee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communes`
--

DROP TABLE IF EXISTS `communes`;
CREATE TABLE IF NOT EXISTS `communes` (
  `code_insee` char(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `population` int NOT NULL,
  PRIMARY KEY (`code_insee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_mairie`
--

DROP TABLE IF EXISTS `compte_mairie`;
CREATE TABLE IF NOT EXISTS `compte_mairie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poste` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_insee` char(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_compte_mairie_identifiant` (`identifiant`),
  KEY `fk_compte_mairie_commune` (`code_insee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_prefecture`
--

DROP TABLE IF EXISTS `compte_prefecture`;
CREATE TABLE IF NOT EXISTS `compte_prefecture` (
  `id` int NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poste` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code_prefecture` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_compte_prefecture_identifiant` (`identifiant`),
  KEY `fk_compte_prefecture_prefecture` (`code_prefecture`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `elections`
--

DROP TABLE IF EXISTS `elections`;
CREATE TABLE IF NOT EXISTS `elections` (
  `annee` year NOT NULL,
  PRIMARY KEY (`annee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_commune`
--

DROP TABLE IF EXISTS `election_commune`;
CREATE TABLE IF NOT EXISTS `election_commune` (
  `code_insee` char(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nb_sieges` int NOT NULL,
  PRIMARY KEY (`code_insee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidat`
--

DROP TABLE IF EXISTS `liste_candidat`;
CREATE TABLE IF NOT EXISTS `liste_candidat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code_insee` char(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tour` tinyint NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_liste` (`code_insee`,`tour`,`nom`)
) ;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidat_parti`
--

DROP TABLE IF EXISTS `liste_candidat_parti`;
CREATE TABLE IF NOT EXISTS `liste_candidat_parti` (
  `liste_id` int NOT NULL,
  `parti_id` int NOT NULL,
  PRIMARY KEY (`liste_id`,`parti_id`),
  KEY `fk_liste_parti_parti` (`parti_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidat_personne`
--

DROP TABLE IF EXISTS `liste_candidat_personne`;
CREATE TABLE IF NOT EXISTS `liste_candidat_personne` (
  `liste_id` int NOT NULL,
  `personne_id` int NOT NULL,
  `position` int NOT NULL,
  PRIMARY KEY (`liste_id`,`personne_id`),
  UNIQUE KEY `uk_liste_position` (`liste_id`,`position`),
  KEY `fk_liste_personne_personne` (`personne_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `partis`
--

DROP TABLE IF EXISTS `partis`;
CREATE TABLE IF NOT EXISTS `partis` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sigle` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personnes`
--

DROP TABLE IF EXISTS `personnes`;
CREATE TABLE IF NOT EXISTS `personnes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `prefectures`
--

DROP TABLE IF EXISTS `prefectures`;
CREATE TABLE IF NOT EXISTS `prefectures` (
  `code` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `citoyens`
--
ALTER TABLE `citoyens`
  ADD CONSTRAINT `fk_citoyen_commune` FOREIGN KEY (`code_insee`) REFERENCES `communes` (`code_insee`);

--
-- Contraintes pour la table `compte_mairie`
--
ALTER TABLE `compte_mairie`
  ADD CONSTRAINT `fk_compte_mairie_commune` FOREIGN KEY (`code_insee`) REFERENCES `communes` (`code_insee`);

--
-- Contraintes pour la table `compte_prefecture`
--
ALTER TABLE `compte_prefecture`
  ADD CONSTRAINT `fk_compte_prefecture_prefecture` FOREIGN KEY (`code_prefecture`) REFERENCES `prefectures` (`code`);

--
-- Contraintes pour la table `election_commune`
--
ALTER TABLE `election_commune`
  ADD CONSTRAINT `fk_election_commune_commune` FOREIGN KEY (`code_insee`) REFERENCES `communes` (`code_insee`);

--
-- Contraintes pour la table `liste_candidat`
--
ALTER TABLE `liste_candidat`
  ADD CONSTRAINT `fk_liste_election_commune` FOREIGN KEY (`code_insee`) REFERENCES `election_commune` (`code_insee`);

--
-- Contraintes pour la table `liste_candidat_parti`
--
ALTER TABLE `liste_candidat_parti`
  ADD CONSTRAINT `fk_liste_parti_liste` FOREIGN KEY (`liste_id`) REFERENCES `liste_candidat` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_liste_parti_parti` FOREIGN KEY (`parti_id`) REFERENCES `partis` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `liste_candidat_personne`
--
ALTER TABLE `liste_candidat_personne`
  ADD CONSTRAINT `fk_liste_personne_liste` FOREIGN KEY (`liste_id`) REFERENCES `liste_candidat` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_liste_personne_personne` FOREIGN KEY (`personne_id`) REFERENCES `personnes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
