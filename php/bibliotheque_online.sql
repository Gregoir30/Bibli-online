-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 20 déc. 2025 à 13:19
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bibliotheque_online`
--

-- --------------------------------------------------------

--
-- Structure de la table `lecteurs`
--

DROP TABLE IF EXISTS `lecteurs`;
CREATE TABLE IF NOT EXISTS `lecteurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` varchar(100) NOT NULL,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_lecteurs_email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `lecteurs`
--

INSERT INTO `lecteurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`, `date_inscription`) VALUES
(1, 'Dupont', 'Jean', 'jean.dupont@email.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '', '2025-12-19 01:49:36'),
(2, 'Martin', 'Sophie', 'sophie.martin@email.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '', '2025-12-19 01:49:36'),
(3, 'Dubois', 'Pierre', 'pierre.dubois@email.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '', '2025-12-19 01:49:36'),
(4, 'Laurent', 'Marie', 'marie.laurent@email.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '', '2025-12-19 01:49:36'),
(5, 'Bernard', 'Luc', 'luc.bernard@email.com', 'ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f', '', '2025-12-19 01:49:36'),
(6, 'M', 'Grégoir', 'gregoiresaba16@gmail.com', '$2y$10$TSnowxWIynz5ew.oYguDIe5yfJ8ItJrTAz96JJQon3rhhJHHajo52', 'user', '2025-12-20 09:43:33'),
(7, 'M', 'Grégoir', 'gregoiresaba15@gmail.com', '$2y$10$MIGo8JY3RoEdy3tGfzus..G6PSM3njWYsZh1bsoYeJa73jZJHzRqS', 'admin', '2025-12-20 10:35:18');

-- --------------------------------------------------------

--
-- Structure de la table `liste_lecture`
--

DROP TABLE IF EXISTS `liste_lecture`;
CREATE TABLE IF NOT EXISTS `liste_lecture` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_livre` int DEFAULT NULL,
  `id_lecteur` int DEFAULT NULL,
  `date_emprunt` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_retour` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_livre` (`id_livre`),
  KEY `id_lecteur` (`id_lecteur`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `liste_lecture`
--

INSERT INTO `liste_lecture` (`id`, `id_livre`, `id_lecteur`, `date_emprunt`, `date_retour`) VALUES
(1, 1, 1, '2024-01-15 00:00:00', '2024-01-30'),
(2, 3, 1, '2024-01-20 00:00:00', '2024-02-05'),
(3, 5, 2, '2024-02-01 00:00:00', '2024-02-20'),
(4, 2, 3, '2024-02-10 00:00:00', NULL),
(5, 4, 4, '2024-03-01 00:00:00', NULL),
(6, 6, 1, '2024-03-05 00:00:00', NULL),
(7, 7, 2, '2024-03-10 00:00:00', '2024-03-25'),
(8, 8, 3, '2024-03-15 00:00:00', NULL),
(9, 9, 4, '2024-03-20 00:00:00', NULL),
(10, 10, 5, '2024-03-25 00:00:00', NULL),
(11, 8, 1, '2025-12-19 00:00:00', NULL),
(14, 11, 1, '2025-12-19 00:00:00', NULL),
(13, 2, 1, '2025-12-19 00:00:00', NULL),
(15, 12, 1, '2025-12-19 00:00:00', '2026-01-02'),
(16, 10, 1, '2025-12-19 00:00:00', '2026-01-02'),
(17, 4, 7, '2025-12-20 00:00:00', '2026-01-03'),
(18, 7, 7, '2025-12-20 00:00:00', '2026-01-03');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

DROP TABLE IF EXISTS `livres`;
CREATE TABLE IF NOT EXISTS `livres` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(100) NOT NULL,
  `auteur` varchar(100) NOT NULL,
  `description` text,
  `maison_edition` varchar(100) DEFAULT NULL,
  `nombre_exemplaire` int DEFAULT '1',
  `disponible` int DEFAULT '1',
  `image` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_livres_titre` (`titre`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplaire`, `disponible`, `image`, `date_ajout`) VALUES
(1, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un conte poétique et philosophique qui suit les aventures d\'un jeune prince visitant diverses planètes.', 'Gallimard', 5, 1, NULL, '2025-12-19 01:49:34'),
(2, 'Les Misérables', 'Victor Hugo', 'Roman historique français qui explore la nature de la justice, de l\'amour et de la rédemption.', 'Larousse', 2, 1, NULL, '2025-12-19 01:49:34'),
(3, 'L\'Étranger', 'Albert Camus', 'Roman philosophique sur l\'absurde de la vie et la condition humaine.', 'Gallimard', 4, 1, NULL, '2025-12-19 01:49:34'),
(4, 'Madame Bovary', 'Gustave Flaubert', 'Roman réaliste du XIXe siècle critiquant la bourgeoisie provinciale.', 'Flammarion', 1, 1, 'uploads/1766152734_vingt_mille.png', '2025-12-19 01:49:34'),
(5, 'Le Comte de Monte-Cristo', 'Alexandre Dumas', 'Roman d\'aventures sur la vengeance et la justice.', 'Le Livre de Poche', 6, 1, NULL, '2025-12-19 01:49:34'),
(6, 'Les Fleurs du Mal', 'Charles Baudelaire', 'Recueil de poèmes explorant la beauté dans la décadence.', 'Pocket', 3, 1, NULL, '2025-12-19 01:49:34'),
(7, 'Germinal', 'Émile Zola', 'Roman naturaliste sur les conditions des mineurs dans le nord de la France.', 'LGF', 4, 1, NULL, '2025-12-19 01:49:34'),
(8, 'Candide', 'Voltaire', 'Conte philosophique satirique critiquant l\'optimisme de Leibniz.', 'Folio', 5, 1, NULL, '2025-12-19 01:49:34'),
(9, 'Le Rouge et le Noir', 'Stendhal', 'Roman réaliste explorant l’ambition et la passion amoureuse.', 'Gallimard', 3, 1, NULL, '2025-12-19 01:49:34'),
(10, 'Notre-Dame de Paris', 'Victor Hugo', 'Roman historique et gothique centré sur la cathédrale et ses personnages.', 'Hachette', 3, 1, 'uploads/1766152751_homme.png', '2025-12-19 01:49:34'),
(11, 'Les Misérables', 'v', 'lorem', 'hugo', 0, 1, 'uploads/1766152767_impardonnable.png', '2025-12-19 01:54:29'),
(12, 'Les Misérables tome 2', 'v', 'lorem', 'hugo', 0, 1, 'uploads/1766152640_fable.png', '2025-12-19 13:57:20'),
(13, 'Les Misérables tome 3', 'v', 'lorem', 'hugo', 7, 1, 'uploads/1766232910_hero.jpg', '2025-12-20 12:14:43');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
