-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 11 mai 2026 à 15:22
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `glory_impact_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id_client` int(11) NOT NULL,
  `nom_complet` varchar(150) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id_client`, `nom_complet`, `telephone`, `adresse`) VALUES
(1, 'Koné Awa', '0105552266', 'Agban gendarmerie');

-- --------------------------------------------------------

--
-- Structure de la table `evenements`
--

CREATE TABLE `evenements` (
  `id_evenement` int(11) NOT NULL,
  `libelle_evenement` varchar(100) DEFAULT NULL,
  `type_evenement` varchar(50) DEFAULT NULL,
  `date_evenement` date DEFAULT NULL,
  `lieu` varchar(100) DEFAULT NULL,
  `budget_total` decimal(10,2) DEFAULT NULL,
  `num_suivi_unique` varchar(20) DEFAULT NULL,
  `statut_evenement` varchar(20) DEFAULT 'en_cours',
  `id_client` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `evenements`
--

INSERT INTO `evenements` (`id_evenement`, `libelle_evenement`, `type_evenement`, `date_evenement`, `lieu`, `budget_total`, `num_suivi_unique`, `statut_evenement`, `id_client`) VALUES
(1, 'Baptême de petit frère', 'Anniversaire', '2026-05-14', 'agban gendarmerie', 200000.00, 'GLORY-QBJX2W', 'cloture', 1),
(2, 'Baptême de petit frère', 'Anniversaire', '2026-05-14', 'agban gendarmerie', 200000.00, 'GLORY-QDB8IO', 'cloture', 1);

-- --------------------------------------------------------

--
-- Structure de la table `planning`
--

CREATE TABLE `planning` (
  `id_tache` int(11) NOT NULL,
  `id_evenement` int(11) DEFAULT NULL,
  `libelle_tache` varchar(255) DEFAULT NULL,
  `acteur_concerne` varchar(100) DEFAULT NULL,
  `statut_tache` varchar(20) DEFAULT 'a_faire',
  `observations` text DEFAULT NULL,
  `id_prestataire` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `planning`
--

INSERT INTO `planning` (`id_tache`, `id_evenement`, `libelle_tache`, `acteur_concerne`, `statut_tache`, `observations`, `id_prestataire`) VALUES
(1, 2, 'livraisons de sono', 'Equipe Technique', 'termine', NULL, NULL),
(2, 2, 'decoration de salle', 'Prestataire', 'termine', NULL, NULL),
(3, 2, 'BILAN FINAL', 'Responsable', 'termine', 'l&#039;évenement était un succes', NULL),
(4, 2, 'BILAN FINAL', 'Responsable', 'termine', 'l&#039;évenement était un succes', NULL),
(5, 2, 'BILAN FINAL', 'Responsable', 'termine', 'l&#039;évenement était un succes', NULL),
(6, 1, 'BILAN FINAL', 'Responsable', 'termine', 'reussi avec quelque souci', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `prestataires`
--

CREATE TABLE `prestataires` (
  `id_prestataire` int(11) NOT NULL,
  `nom_societe` varchar(100) NOT NULL,
  `domaine` varchar(50) DEFAULT NULL,
  `contact_nom` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_utilisateur` int(11) NOT NULL,
  `nom_utilisateur` varchar(50) DEFAULT NULL,
  `mot_de_passe` varchar(255) DEFAULT NULL,
  `role` enum('admin','responsable','agent') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `nom_utilisateur`, `mot_de_passe`, `role`) VALUES
(1, 'admin', 'admin123', 'admin'),
(2, 'responsable', 'resp123', 'responsable'),
(3, 'agent', 'agent123', 'agent');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id_client`);

--
-- Index pour la table `evenements`
--
ALTER TABLE `evenements`
  ADD PRIMARY KEY (`id_evenement`),
  ADD KEY `id_client` (`id_client`);

--
-- Index pour la table `planning`
--
ALTER TABLE `planning`
  ADD PRIMARY KEY (`id_tache`),
  ADD KEY `id_evenement` (`id_evenement`),
  ADD KEY `fk_prestataire` (`id_prestataire`);

--
-- Index pour la table `prestataires`
--
ALTER TABLE `prestataires`
  ADD PRIMARY KEY (`id_prestataire`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_utilisateur`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id_client` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `evenements`
--
ALTER TABLE `evenements`
  MODIFY `id_evenement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `planning`
--
ALTER TABLE `planning`
  MODIFY `id_tache` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `prestataires`
--
ALTER TABLE `prestataires`
  MODIFY `id_prestataire` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `evenements`
--
ALTER TABLE `evenements`
  ADD CONSTRAINT `evenements_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id_client`);

--
-- Contraintes pour la table `planning`
--
ALTER TABLE `planning`
  ADD CONSTRAINT `fk_prestataire` FOREIGN KEY (`id_prestataire`) REFERENCES `prestataires` (`id_prestataire`),
  ADD CONSTRAINT `planning_ibfk_1` FOREIGN KEY (`id_evenement`) REFERENCES `evenements` (`id_evenement`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
