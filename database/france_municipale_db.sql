-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 17 oct. 2026 à 22:24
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
  `Date_Debut_Election` date DEFAULT NULL,
  `Date_Fin_Election` date DEFAULT NULL,
  `Raison_Election` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Second_Tour` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`Code_INSEE_Arrondissement`),
  UNIQUE KEY `uq_arrondissement_conseil` (`id_Conseil_Municipal`),
  KEY `idx_arrondissement_commune` (`Code_INSEE_Commune`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  UNIQUE KEY `uq_candidats_compte` (`id_Compte`),
  UNIQUE KEY `uq_candidats_place` (`id_Liste`,`Numero_Place`),
  KEY `idx_candidats_parti` (`id_Parti_Politique`),
  KEY `idx_candidats_groupe` (`id_Groupe_Politique`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `Date_Debut_Election` date DEFAULT NULL,
  `Date_Fin_Election` date DEFAULT NULL,
  `Raison_Election` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Second_Tour` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`Code_INSEE_Commune`),
  UNIQUE KEY `uq_commune_conseil` (`id_Conseil_Municipal`),
  KEY `idx_commune_departement` (`id_Departement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commune_metropole`
--

DROP TABLE IF EXISTS `commune_metropole`;
CREATE TABLE IF NOT EXISTS `commune_metropole` (
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_Metropole` int NOT NULL,
  PRIMARY KEY (`Code_INSEE_Commune`),
  KEY `idx_commune_metropole_metropole` (`id_Metropole`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_electeur`
--

DROP TABLE IF EXISTS `compte_electeur`;
CREATE TABLE IF NOT EXISTS `compte_electeur` (
  `id_Compte` int NOT NULL,
  `Code_Electeur` int NOT NULL,
  `Lien_Fichier_signature_av` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `a_vote` tinyint DEFAULT '0',
  `Lien_Fichier_signature_ap` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_Compte`),
  UNIQUE KEY `uq_electeur_code` (`Code_Electeur`),
  UNIQUE KEY `uq_electeur_signature_av` (`Lien_Fichier_signature_av`),
  UNIQUE KEY `uq_electeur_signature_ap` (`Lien_Fichier_signature_ap`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_maintenance`
--

DROP TABLE IF EXISTS `compte_maintenance`;
CREATE TABLE IF NOT EXISTS `compte_maintenance` (
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  KEY `idx_compte_mairie_compte` (`id_Compte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_ministere`
--

DROP TABLE IF EXISTS `compte_ministere`;
CREATE TABLE IF NOT EXISTS `compte_ministere` (
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_prefecture`
--

DROP TABLE IF EXISTS `compte_prefecture`;
CREATE TABLE IF NOT EXISTS `compte_prefecture` (
  `id_Departement` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Departement`,`id_Compte`),
  KEY `idx_compte_prefecture_compte` (`id_Compte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `compte_tribunal`
--

DROP TABLE IF EXISTS `compte_tribunal`;
CREATE TABLE IF NOT EXISTS `compte_tribunal` (
  `id_Compte` int NOT NULL,
  PRIMARY KEY (`id_Compte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `conseil_municipal`
--

DROP TABLE IF EXISTS `conseil_municipal`;
CREATE TABLE IF NOT EXISTS `conseil_municipal` (
  `id_Conseil_Municipal` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id_Conseil_Municipal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste`
--

DROP TABLE IF EXISTS `liste`;
CREATE TABLE IF NOT EXISTS `liste` (
  `id_Liste` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id_Liste`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_arrondissement`
--

DROP TABLE IF EXISTS `liste_candidats_arrondissement`;
CREATE TABLE IF NOT EXISTS `liste_candidats_arrondissement` (
  `id_Liste` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_INSEE_Arrondissement` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `idx_liste_arrondissement_arr` (`Code_INSEE_Arrondissement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_communes`
--

DROP TABLE IF EXISTS `liste_candidats_communes`;
CREATE TABLE IF NOT EXISTS `liste_candidats_communes` (
  `id_Liste` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `idx_liste_communes_commune` (`Code_INSEE_Commune`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_metropole`
--

DROP TABLE IF EXISTS `liste_candidats_metropole`;
CREATE TABLE IF NOT EXISTS `liste_candidats_metropole` (
  `id_Liste` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_Metropole` int NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `idx_liste_metropole_metropole` (`id_Metropole`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_candidats_secteur`
--

DROP TABLE IF EXISTS `liste_candidats_secteur`;
CREATE TABLE IF NOT EXISTS `liste_candidats_secteur` (
  `id_Liste` int NOT NULL,
  `Nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Sigle` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_INSEE_Commune` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Numero` int NOT NULL,
  `Statut_Validation` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en attente',
  `Nombre_Votes_Tour_1` int DEFAULT NULL,
  `Nombre_Votes_Tour_2` int DEFAULT NULL,
  PRIMARY KEY (`id_Liste`),
  KEY `idx_liste_secteur_secteur` (`Code_INSEE_Commune`,`Numero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `Date_Debut_Election` date DEFAULT NULL,
  `Date_Fin_Election` date DEFAULT NULL,
  `Raison_Election` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Second_Tour` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_Metropole`),
  UNIQUE KEY `uq_metropole_nom` (`Nom_Metropole`),
  UNIQUE KEY `uq_metropole_conseil` (`id_Conseil_Municipal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  KEY `idx_nouveau_conseil_id` (`id_Conseil_Municipal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  KEY `idx_parti_groupe` (`id_Groupe_Politique`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `Date_Debut_Election` date DEFAULT NULL,
  `Date_Fin_Election` date DEFAULT NULL,
  `Raison_Election` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Second_Tour` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`Code_INSEE_Commune`,`Numero`),
  UNIQUE KEY `uq_secteur_conseil` (`id_Conseil_Municipal`),
  KEY `idx_secteur_commune` (`Code_INSEE_Commune`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `arrondissement`
--
ALTER TABLE `arrondissement`
  ADD CONSTRAINT `fk_arrondissement_commune` FOREIGN KEY (`Code_INSEE_Commune`) REFERENCES `commune` (`Code_INSEE_Commune`),
  ADD CONSTRAINT `fk_arrondissement_conseil` FOREIGN KEY (`id_Conseil_Municipal`) REFERENCES `conseil_municipal` (`id_Conseil_Municipal`);

--
-- Contraintes pour la table `candidats`
--
ALTER TABLE `candidats`
  ADD CONSTRAINT `fk_candidats_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`),
  ADD CONSTRAINT `fk_candidats_groupe` FOREIGN KEY (`id_Groupe_Politique`) REFERENCES `groupe_politique` (`id_Groupe_Politique`),
  ADD CONSTRAINT `fk_candidats_liste` FOREIGN KEY (`id_Liste`) REFERENCES `liste` (`id_Liste`),
  ADD CONSTRAINT `fk_candidats_parti` FOREIGN KEY (`id_Parti_Politique`) REFERENCES `parti_politique` (`id_Parti_Politique`);

--
-- Contraintes pour la table `commune`
--
ALTER TABLE `commune`
  ADD CONSTRAINT `fk_commune_conseil` FOREIGN KEY (`id_Conseil_Municipal`) REFERENCES `conseil_municipal` (`id_Conseil_Municipal`),
  ADD CONSTRAINT `fk_commune_prefecture` FOREIGN KEY (`id_Departement`) REFERENCES `prefecture` (`id_Departement`);

--
-- Contraintes pour la table `commune_metropole`
--
ALTER TABLE `commune_metropole`
  ADD CONSTRAINT `fk_commune_metropole_commune` FOREIGN KEY (`Code_INSEE_Commune`) REFERENCES `commune` (`Code_INSEE_Commune`),
  ADD CONSTRAINT `fk_commune_metropole_metropole` FOREIGN KEY (`id_Metropole`) REFERENCES `metropole` (`id_Metropole`);

--
-- Contraintes pour la table `compte_electeur`
--
ALTER TABLE `compte_electeur`
  ADD CONSTRAINT `fk_electeur_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`);

--
-- Contraintes pour la table `compte_maintenance`
--
ALTER TABLE `compte_maintenance`
  ADD CONSTRAINT `fk_maintenance_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`);

--
-- Contraintes pour la table `compte_mairie`
--
ALTER TABLE `compte_mairie`
  ADD CONSTRAINT `fk_mairie_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`),
  ADD CONSTRAINT `fk_mairie_conseil` FOREIGN KEY (`id_Conseil_Municipal`) REFERENCES `conseil_municipal` (`id_Conseil_Municipal`);

--
-- Contraintes pour la table `compte_ministere`
--
ALTER TABLE `compte_ministere`
  ADD CONSTRAINT `fk_ministere_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`);

--
-- Contraintes pour la table `compte_prefecture`
--
ALTER TABLE `compte_prefecture`
  ADD CONSTRAINT `fk_compte_prefecture_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`),
  ADD CONSTRAINT `fk_compte_prefecture_departement` FOREIGN KEY (`id_Departement`) REFERENCES `prefecture` (`id_Departement`);

--
-- Contraintes pour la table `compte_tribunal`
--
ALTER TABLE `compte_tribunal`
  ADD CONSTRAINT `fk_tribunal_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`);

--
-- Contraintes pour la table `liste_candidats_arrondissement`
--
ALTER TABLE `liste_candidats_arrondissement`
  ADD CONSTRAINT `fk_liste_arrondissement_arr` FOREIGN KEY (`Code_INSEE_Arrondissement`) REFERENCES `arrondissement` (`Code_INSEE_Arrondissement`),
  ADD CONSTRAINT `fk_liste_arrondissement_liste` FOREIGN KEY (`id_Liste`) REFERENCES `liste` (`id_Liste`);

--
-- Contraintes pour la table `liste_candidats_communes`
--
ALTER TABLE `liste_candidats_communes`
  ADD CONSTRAINT `fk_liste_communes_commune` FOREIGN KEY (`Code_INSEE_Commune`) REFERENCES `commune` (`Code_INSEE_Commune`),
  ADD CONSTRAINT `fk_liste_communes_liste` FOREIGN KEY (`id_Liste`) REFERENCES `liste` (`id_Liste`);

--
-- Contraintes pour la table `liste_candidats_metropole`
--
ALTER TABLE `liste_candidats_metropole`
  ADD CONSTRAINT `fk_liste_metropole_liste` FOREIGN KEY (`id_Liste`) REFERENCES `liste` (`id_Liste`),
  ADD CONSTRAINT `fk_liste_metropole_metropole` FOREIGN KEY (`id_Metropole`) REFERENCES `metropole` (`id_Metropole`);

--
-- Contraintes pour la table `liste_candidats_secteur`
--
ALTER TABLE `liste_candidats_secteur`
  ADD CONSTRAINT `fk_liste_secteur_liste` FOREIGN KEY (`id_Liste`) REFERENCES `liste` (`id_Liste`),
  ADD CONSTRAINT `fk_liste_secteur_secteur` FOREIGN KEY (`Code_INSEE_Commune`,`Numero`) REFERENCES `secteur` (`Code_INSEE_Commune`, `Numero`);

--
-- Contraintes pour la table `metropole`
--
ALTER TABLE `metropole`
  ADD CONSTRAINT `fk_metropole_conseil` FOREIGN KEY (`id_Conseil_Municipal`) REFERENCES `conseil_municipal` (`id_Conseil_Municipal`);

--
-- Contraintes pour la table `nouveau_conseil_municipal`
--
ALTER TABLE `nouveau_conseil_municipal`
  ADD CONSTRAINT `fk_nouveau_conseil_compte` FOREIGN KEY (`id_Compte`) REFERENCES `compte` (`id_Compte`),
  ADD CONSTRAINT `fk_nouveau_conseil_conseil` FOREIGN KEY (`id_Conseil_Municipal`) REFERENCES `conseil_municipal` (`id_Conseil_Municipal`);

--
-- Contraintes pour la table `parti_politique`
--
ALTER TABLE `parti_politique`
  ADD CONSTRAINT `fk_parti_groupe` FOREIGN KEY (`id_Groupe_Politique`) REFERENCES `groupe_politique` (`id_Groupe_Politique`);

--
-- Contraintes pour la table `secteur`
--
ALTER TABLE `secteur`
  ADD CONSTRAINT `fk_secteur_commune` FOREIGN KEY (`Code_INSEE_Commune`) REFERENCES `commune` (`Code_INSEE_Commune`),
  ADD CONSTRAINT `fk_secteur_conseil` FOREIGN KEY (`id_Conseil_Municipal`) REFERENCES `conseil_municipal` (`id_Conseil_Municipal`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
