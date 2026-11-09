-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 06 nov. 2026 à 14:30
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
-- Structure de la table `arrondissement`
--

DROP TABLE IF EXISTS `arrondissement`;
CREATE TABLE IF NOT EXISTS `arrondissement` (
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Code_INSEE_Arrondissement` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Population` int NOT NULL,
  `Nb_Sieges` int DEFAULT NULL,
  `id_Conseil_Municipal` int NOT NULL,
  PRIMARY KEY (`Code_INSEE_Arrondissement`),
  UNIQUE KEY `id_Conseil_Municipal` (`id_Conseil_Municipal`),
  KEY `Code_INSEE_Commune` (`Code_INSEE_Commune`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `candidats`
--

DROP TABLE IF EXISTS `candidats`;
CREATE TABLE IF NOT EXISTS `candidats` (
  `id_Liste` int NOT NULL,
  `id_Compte` int NOT NULL,
  `Numero_Place` int NOT NULL,
  `id_Parti_Politique` int DEFAULT NULL,
  `id_Groupe_Politique` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`,`id_Compte`),
  UNIQUE KEY `id_Compte` (`id_Compte`),
  UNIQUE KEY `Candidats_index_4` (`id_Liste`,`Numero_Place`),
  KEY `id_Groupe_Politique` (`id_Groupe_Politique`),
  KEY `id_Parti_Politique` (`id_Parti_Politique`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commune`
--

DROP TABLE IF EXISTS `commune`;
CREATE TABLE IF NOT EXISTS `commune` (
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Population` int NOT NULL,
  `id_Departement` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nb_Sieges` int DEFAULT NULL,
  `id_Conseil_Municipal` int NOT NULL,
  PRIMARY KEY (`Code_INSEE_Commune`),
  UNIQUE KEY `id_Conseil_Municipal` (`id_Conseil_Municipal`),
  KEY `id_Departement` (`id_Departement`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commune_metropole`
--

DROP TABLE IF EXISTS `commune_metropole`;
CREATE TABLE IF NOT EXISTS `commune_metropole` (
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_Metropole` int NOT NULL,
  PRIMARY KEY (`Code_INSEE_Commune`),
  KEY `id_Metropole` (`id_Metropole`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte`
--

DROP TABLE IF EXISTS `compte`;
CREATE TABLE IF NOT EXISTS `compte` (
  `id_Compte` int NOT NULL AUTO_INCREMENT,
  `Nom` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prenom` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sexe` varchar(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Date_Naissance` date NOT NULL,
  `Mdp_Hash` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_electeur`
--

DROP TABLE IF EXISTS `compte_electeur`;
CREATE TABLE IF NOT EXISTS `compte_electeur` (
  `id_Compte` int NOT NULL,
  `Code_Electeur` int NOT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Code_INSEE_Arrondissement` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Numero_Secteur` int DEFAULT NULL,
  `Lien_Fichier_signature_av` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `a_vote` tinyint DEFAULT '0',
  `Lien_Fichier_signature_ap` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_Compte`),
  UNIQUE KEY `Code_Electeur` (`Code_Electeur`),
  UNIQUE KEY `Lien_Fichier_signature_av` (`Lien_Fichier_signature_av`),
  UNIQUE KEY `Lien_Fichier_signature_ap` (`Lien_Fichier_signature_ap`),
  KEY `Code_INSEE_Arrondissement` (`Code_INSEE_Arrondissement`),
  KEY `Code_INSEE_Commune` (`Code_INSEE_Commune`,`Numero_Secteur`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_maintenance`
--

DROP TABLE IF EXISTS `compte_maintenance`;
CREATE TABLE IF NOT EXISTS `compte_maintenance` (
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_mairie`
--

DROP TABLE IF EXISTS `compte_mairie`;
CREATE TABLE IF NOT EXISTS `compte_mairie` (
  `id_Conseil_Municipal` int NOT NULL,
  `id_Compte` int NOT NULL,
  `Maire` tinyint NOT NULL,
  PRIMARY KEY (`id_Conseil_Municipal`,`id_Compte`),
  KEY `id_Compte` (`id_Compte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_ministere`
--

DROP TABLE IF EXISTS `compte_ministere`;
CREATE TABLE IF NOT EXISTS `compte_ministere` (
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_prefecture`
--

DROP TABLE IF EXISTS `compte_prefecture`;
CREATE TABLE IF NOT EXISTS `compte_prefecture` (
  `id_Departement` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Departement`,`id_Compte`),
  KEY `id_Compte` (`id_Compte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_tribunal`
--

DROP TABLE IF EXISTS `compte_tribunal`;
CREATE TABLE IF NOT EXISTS `compte_tribunal` (
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `conseil_municipal`
--

DROP TABLE IF EXISTS `conseil_municipal`;
CREATE TABLE IF NOT EXISTS `conseil_municipal` (
  `id_Conseil_Municipal` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id_Conseil_Municipal`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election`
--

DROP TABLE IF EXISTS `election`;
CREATE TABLE IF NOT EXISTS `election` (
  `id_election` int NOT NULL AUTO_INCREMENT,
  `Date_Debut_Election_Tour_1` date DEFAULT NULL,
  `Date_Fin_Election_Tour_1` date DEFAULT NULL,
  `Date_Debut_Election_Tour_2` date DEFAULT NULL,
  `Date_Fin_Election_Tour_2` date DEFAULT NULL,
  `Raison_Election` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Second_Tour` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_election`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_arrondissement`
--

DROP TABLE IF EXISTS `election_arrondissement`;
CREATE TABLE IF NOT EXISTS `election_arrondissement` (
  `id_election` int NOT NULL,
  `Code_INSEE_Arrondissement` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_election`),
  UNIQUE KEY `Election_Arrondissement_index_1` (`id_election`,`Code_INSEE_Arrondissement`),
  KEY `Code_INSEE_Arrondissement` (`Code_INSEE_Arrondissement`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_commune`
--

DROP TABLE IF EXISTS `election_commune`;
CREATE TABLE IF NOT EXISTS `election_commune` (
  `id_election` int NOT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_election`),
  UNIQUE KEY `Election_Commune_index_0` (`id_election`,`Code_INSEE_Commune`),
  KEY `Code_INSEE_Commune` (`Code_INSEE_Commune`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_metropole`
--

DROP TABLE IF EXISTS `election_metropole`;
CREATE TABLE IF NOT EXISTS `election_metropole` (
  `id_election` int NOT NULL,
  `id_Metropole` int NOT NULL,
  PRIMARY KEY (`id_election`),
  UNIQUE KEY `Election_Metropole_index_3` (`id_election`,`id_Metropole`),
  KEY `id_Metropole` (`id_Metropole`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_secteur`
--

DROP TABLE IF EXISTS `election_secteur`;
CREATE TABLE IF NOT EXISTS `election_secteur` (
  `id_election` int NOT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Numero` int NOT NULL,
  PRIMARY KEY (`id_election`),
  UNIQUE KEY `Election_Secteur_index_2` (`id_election`,`Code_INSEE_Commune`,`Numero`),
  KEY `Code_INSEE_Commune` (`Code_INSEE_Commune`,`Numero`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `groupe_politique`
--

DROP TABLE IF EXISTS `groupe_politique`;
CREATE TABLE IF NOT EXISTS `groupe_politique` (
  `id_Groupe_Politique` int NOT NULL AUTO_INCREMENT,
  `Nom_Groupe_Politique` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_Groupe_Politique`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste`
--

DROP TABLE IF EXISTS `liste`;
CREATE TABLE IF NOT EXISTS `liste` (
  `id_Liste` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id_Liste`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_arrondissement`
--

DROP TABLE IF EXISTS `liste_candidats_arrondissement`;
CREATE TABLE IF NOT EXISTS `liste_candidats_arrondissement` (
  `id_Liste` int NOT NULL,
  `id_election` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_INSEE_Arrondissement` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `id_election` (`id_election`,`Code_INSEE_Arrondissement`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_communes`
--

DROP TABLE IF EXISTS `liste_candidats_communes`;
CREATE TABLE IF NOT EXISTS `liste_candidats_communes` (
  `id_Liste` int NOT NULL,
  `id_election` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `id_election` (`id_election`,`Code_INSEE_Commune`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_metropole`
--

DROP TABLE IF EXISTS `liste_candidats_metropole`;
CREATE TABLE IF NOT EXISTS `liste_candidats_metropole` (
  `id_Liste` int NOT NULL,
  `id_election` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_Metropole` int NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `id_election` (`id_election`,`id_Metropole`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_secteur`
--

DROP TABLE IF EXISTS `liste_candidats_secteur`;
CREATE TABLE IF NOT EXISTS `liste_candidats_secteur` (
  `id_Liste` int NOT NULL,
  `id_election` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Numero` int NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `id_election` (`id_election`,`Code_INSEE_Commune`,`Numero`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `metropole`
--

DROP TABLE IF EXISTS `metropole`;
CREATE TABLE IF NOT EXISTS `metropole` (
  `id_Metropole` int NOT NULL AUTO_INCREMENT,
  `Nom_Metropole` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nb_Sieges` int DEFAULT NULL,
  `id_Conseil_Municipal` int NOT NULL,
  PRIMARY KEY (`id_Metropole`),
  UNIQUE KEY `Nom_Metropole` (`Nom_Metropole`),
  UNIQUE KEY `id_Conseil_Municipal` (`id_Conseil_Municipal`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `nouveau_conseil_municipal`
--

DROP TABLE IF EXISTS `nouveau_conseil_municipal`;
CREATE TABLE IF NOT EXISTS `nouveau_conseil_municipal` (
  `id_Compte` int NOT NULL,
  `id_Conseil_Municipal` int NOT NULL,
  `Maire` tinyint NOT NULL,
  PRIMARY KEY (`id_Compte`,`id_Conseil_Municipal`),
  KEY `id_Conseil_Municipal` (`id_Conseil_Municipal`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `parti_politique`
--

DROP TABLE IF EXISTS `parti_politique`;
CREATE TABLE IF NOT EXISTS `parti_politique` (
  `id_Parti_Politique` int NOT NULL AUTO_INCREMENT,
  `Nom_Parti_Politique` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_Groupe_Politique` int DEFAULT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_Parti_Politique`),
  KEY `id_Groupe_Politique` (`id_Groupe_Politique`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `prefecture`
--

DROP TABLE IF EXISTS `prefecture`;
CREATE TABLE IF NOT EXISTS `prefecture` (
  `id_Departement` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom_Departement` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom_Region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_Departement`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `secteur`
--

DROP TABLE IF EXISTS `secteur`;
CREATE TABLE IF NOT EXISTS `secteur` (
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Numero` int NOT NULL,
  `Population` int NOT NULL,
  `Nb_Sieges` int DEFAULT NULL,
  `id_Conseil_Municipal` int NOT NULL,
  PRIMARY KEY (`Code_INSEE_Commune`,`Numero`),
  UNIQUE KEY `id_Conseil_Municipal` (`id_Conseil_Municipal`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
