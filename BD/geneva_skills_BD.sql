-- --------------------------------------------------------
-- Hôte:                         hhad.myd.infomaniak.com
-- Version du serveur:           5.7.29-log - MySQL Community Server (GPL)
-- SE du serveur:                Linux
-- HeidiSQL Version:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Listage de la structure de la base pour hhad_ict_2504_expert
CREATE DATABASE IF NOT EXISTS `hhad_ict_2504_expert` /*!40100 DEFAULT CHARACTER SET utf8 */;
USE `hhad_ict_2504_expert`;

-- Listage de la structure de table hhad_ict_2504_expert. categorie
CREATE TABLE IF NOT EXISTS `categorie` (
  `id_cate` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int(10) unsigned NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_cate`),
  UNIQUE KEY `uniq_user_nom` (`id_user`,`nom`),
  CONSTRAINT `fk_categorie_user` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table hhad_ict_2504_expert. tache
CREATE TABLE IF NOT EXISTS `tache` (
  `id_tache` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int(10) unsigned DEFAULT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `date_limite` date DEFAULT NULL,
  `etat` enum('en cours','terminée') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en cours',
  PRIMARY KEY (`id_tache`),
  KEY `fk_tache_utilisateur_ref` (`id_user`),
  CONSTRAINT `fk_tache_user` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `fk_tache_utilisateur_ref` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table hhad_ict_2504_expert. tache_categorie
CREATE TABLE IF NOT EXISTS `tache_categorie` (
  `id_tc` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_cate` int(10) unsigned NOT NULL,
  `id_tache` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id_tc`),
  UNIQUE KEY `uniq_cate_tache` (`id_cate`,`id_tache`),
  KEY `idx_tc_id_cate` (`id_cate`),
  KEY `idx_tc_id_tache` (`id_tache`),
  CONSTRAINT `fk_tc_categorie` FOREIGN KEY (`id_cate`) REFERENCES `categorie` (`id_cate`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tc_tache` FOREIGN KEY (`id_tache`) REFERENCES `tache` (`id_tache`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table hhad_ict_2504_expert. user_token
CREATE TABLE IF NOT EXISTS `user_token` (
  `id_token` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int(10) unsigned NOT NULL,
  `token` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id_token`),
  UNIQUE KEY `uniq_token` (`token`),
  KEY `fk_token_user` (`id_user`),
  CONSTRAINT `fk_token_user` FOREIGN KEY (`id_user`) REFERENCES `utilisateur` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Les données exportées n'étaient pas sélectionnées.

-- Listage de la structure de table hhad_ict_2504_expert. utilisateur
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_user` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Les données exportées n'étaient pas sélectionnées.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
