-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 07 jan. 2026 à 11:14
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
-- Base de données : `bd_arabe`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `login` varchar(20) NOT NULL,
  `pass` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`login`, `pass`) VALUES
('admin', 'cfdadmin');

-- --------------------------------------------------------

--
-- Structure de la table `cycle`
--

CREATE TABLE `cycle` (
  `id` int(5) NOT NULL,
  `num_act` varchar(10) NOT NULL,
  `theme` varchar(50) NOT NULL,
  `date_deb` date NOT NULL,
  `date_fin` date NOT NULL,
  `for1` varchar(50) NOT NULL,
  `for2` varchar(50) NOT NULL,
  `for3` varchar(50) NOT NULL,
  `num_salle` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `cycle`
--

INSERT INTO `cycle` (`id`, `num_act`, `theme`, `date_deb`, `date_fin`, `for1`, `for2`, `for3`, `num_salle`) VALUES
(1, '117/2025', 'تونابس', '2025-12-03', '2025-12-05', 'حبيب الدريدي', 'إضافة مكون', 'إضافة مكون', 7);

-- --------------------------------------------------------

--
-- Structure de la table `formateur`
--

CREATE TABLE `formateur` (
  `id` int(5) NOT NULL,
  `nom_prenom` varchar(50) NOT NULL,
  `specialite` varchar(150) NOT NULL,
  `direction` varchar(50) NOT NULL,
  `entreprise` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `formateur`
--

INSERT INTO `formateur` (`id`, `nom_prenom`, `specialite`, `direction`, `entreprise`) VALUES
(1, 'حبيب الدريدي', 'صفقات عمومية', 'haicop', 'haicop'),
(2, 'رفقة العمري', 'منقولات', 'daca', 'المركز الوطني للإعلامية');

-- --------------------------------------------------------

--
-- Structure de la table `participant`
--

CREATE TABLE `participant` (
  `id` int(10) NOT NULL,
  `nom_prenom` varchar(50) NOT NULL,
  `cin` int(10) NOT NULL,
  `entreprise` varchar(100) NOT NULL,
  `tel_fix` int(15) NOT NULL,
  `fax` varchar(100) NOT NULL,
  `tel_port` int(15) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `theme_part` varchar(150) NOT NULL,
  `num_salle` int(50) NOT NULL,
  `date_debut` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `participant`
--

INSERT INTO `participant` (`id`, `nom_prenom`, `cin`, `entreprise`, `tel_fix`, `fax`, `tel_port`, `mail`, `theme_part`, `num_salle`, `date_debut`) VALUES
(0, 'محمد علي', 91832562, 'المركز االوطني للإعلامية ', 71783055, '71781862', 99702895, 'msaadaoui', 'تونابس', 7, '2025-12-03');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cycle`
--
ALTER TABLE `cycle`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `formateur`
--
ALTER TABLE `formateur`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `participant`
--
ALTER TABLE `participant`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cycle`
--
ALTER TABLE `cycle`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `formateur`
--
ALTER TABLE `formateur`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
