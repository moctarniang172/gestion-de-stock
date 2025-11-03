-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : sam. 23 août 2025 à 17:11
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
-- Base de données : `gestion_stock`
--

-- --------------------------------------------------------

--
-- Structure de la table `decaissement`
--

CREATE TABLE `decaissement` (
  `id` int(11) NOT NULL,
  `motif` varchar(55) NOT NULL,
  `montant` decimal(10,0) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `decaissement`
--

INSERT INTO `decaissement` (`id`, `motif`, `montant`, `date`) VALUES
(1, 'sario', 500, '2025-07-25 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `dette`
--

CREATE TABLE `dette` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `nom_client` varchar(55) NOT NULL,
  `poids` decimal(10,0) NOT NULL,
  `prix` decimal(10,0) NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `dette`
--

INSERT INTO `dette` (`id`, `produit_id`, `nom_client`, `poids`, `prix`, `total`, `date`) VALUES
(1, 2, 'moctar', 6, 3500, 21000, '2025-07-26 00:00:00'),
(2, 2, 'moctar', 6, 3500, 21000, '2025-07-26 00:00:00'),
(3, 2, 'moctar', 6, 3500, 21000, '2025-07-26 00:00:00'),
(4, 2, 'moctar', 6, 3500, 21000, '2025-07-26 00:00:00'),
(5, 9, 'chiekh', 200, 9000, 1800000, '2025-08-15 00:00:00'),
(6, 9, 'aliou', 30, 9000, 270000, '2025-08-15 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `fournisseurs`
--

CREATE TABLE `fournisseurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiment_client`
--

CREATE TABLE `paiment_client` (
  `id` int(11) NOT NULL,
  `nom` varchar(55) NOT NULL,
  `nom_produit` varchar(55) NOT NULL,
  `poids` decimal(10,0) NOT NULL,
  `prix_unitaire` decimal(10,0) NOT NULL,
  `montant` decimal(10,0) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `paiment_client`
--

INSERT INTO `paiment_client` (`id`, `nom`, `nom_produit`, `poids`, `prix_unitaire`, `montant`, `date`) VALUES
(1, 'moctar', 'seud', 10, 3500, 35000, '2025-07-26 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `quantite` int(11) NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `date_achat` date NOT NULL,
  `seuil_alerte` decimal(10,2) DEFAULT 10.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `prix`, `quantite`, `total`, `date_achat`, `seuil_alerte`) VALUES
(1, 'seud', 3400.00, -322, 0, '0000-00-00', 10.00),
(2, 'seud', 3300.00, -54, 990000, '0000-00-00', 10.00),
(3, 'todie', 3000.00, 150, 450000, '0000-00-00', 10.00),
(4, 'beur', 2200.00, 1000, 2200000, '0000-00-00', 10.00),
(5, 'thiof', 4000.00, 200, 1000000, '2025-07-31', 10.00),
(6, 'couche numero 2', 4500.00, 618, 4500000, '2025-08-02', 10.00),
(7, 'xl', 3500.00, 10, 7000000, '2025-08-03', 10.00),
(8, 'mouchoir xl', 4250.00, 5000, 21250000, '2025-08-03', 10.00),
(9, 'couche numero 3', 9000.00, 760, 9000000, '2025-08-06', 10.00),
(10, 'poisson', 3000.00, 1300, 6000000, '2025-08-06', 10.00),
(11, 'ordinateur', 100000.00, 1498, 150000000, '2025-08-20', 10.00);

-- --------------------------------------------------------

--
-- Structure de la table `ventes`
--

CREATE TABLE `ventes` (
  `id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `poids` decimal(10,2) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `nom_client` varchar(100) DEFAULT NULL,
  `date_vente` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ventes`
--

INSERT INTO `ventes` (`id`, `produit_id`, `poids`, `prix_unitaire`, `total`, `nom_client`, `date_vente`) VALUES
(1, 1, 10.40, 3500.00, 36400.00, 'moctar', '2025-07-25 00:00:00'),
(2, 2, 30.50, 3000.00, 91500.00, 'niang', '2025-07-25 00:00:00'),
(3, 1, 12.00, 3800.00, 45600.00, 'adama', '2025-07-29 00:00:00'),
(4, 1, 300.00, 3500.00, 1050000.00, 'aminata', '2025-07-31 00:00:00'),
(5, 2, 300.00, 3500.00, 1050000.00, 'aichatou', '2025-07-31 00:00:00'),
(6, 6, 2.00, 9000.00, 18000.00, 'moctar', '2025-08-02 00:00:00'),
(7, 6, 300.00, 9800.00, 2940000.00, 'adama', '2025-08-03 00:00:00'),
(8, 6, 50.00, 9800.00, 490000.00, 'aminata', '2025-08-03 00:00:00'),
(9, 5, 50.00, 3000.00, 150000.00, 'aichatou', '2025-08-03 00:00:00'),
(10, 7, 25.00, 3500.00, 87500.00, 'aichatou', '2025-08-03 00:00:00'),
(11, 6, 30.00, 9000.00, 270000.00, 'abdou', '2025-08-03 00:00:00'),
(12, 7, 1965.00, 4500.00, 8842500.00, 'sokhna', '2025-08-03 00:00:00'),
(13, 9, 10.00, 10000.00, 100000.00, 'keba', '2025-08-06 00:00:00'),
(14, 10, 700.00, 3500.00, 2450000.00, 'keba', '2025-08-06 00:00:00'),
(15, 11, 2.00, 1500000.00, 3000000.00, 'sakho', '2025-08-20 00:00:00');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `decaissement`
--
ALTER TABLE `decaissement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `dette`
--
ALTER TABLE `dette`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- Index pour la table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiment_client`
--
ALTER TABLE `paiment_client`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `ventes`
--
ALTER TABLE `ventes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produit_id` (`produit_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `decaissement`
--
ALTER TABLE `decaissement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `dette`
--
ALTER TABLE `dette`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `paiment_client`
--
ALTER TABLE `paiment_client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `ventes`
--
ALTER TABLE `ventes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `dette`
--
ALTER TABLE `dette`
  ADD CONSTRAINT `dette_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `ventes`
--
ALTER TABLE `ventes`
  ADD CONSTRAINT `ventes_ibfk_1` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
