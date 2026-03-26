-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 25 mars 2026 à 11:23
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `parc_des_princes_bdd`
--

-- --------------------------------------------------------

--
-- Structure de la table `compte`
--

CREATE TABLE `compte` (
  `id_compte` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `mdp` char(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `compte`
--

INSERT INTO `compte` (`id_compte`, `nom`, `prenom`, `email`, `mdp`) VALUES
(6, 'Paccard', 'Tom', 'tom.paccard@gmail.com', '723f030d20b2f64439b611403c8db5e9b93062b7');

-- --------------------------------------------------------

--
-- Structure de la table `evenement`
--

CREATE TABLE `evenement` (
  `id_evenement` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `date` date DEFAULT NULL,
  `heure` time DEFAULT NULL,
  `description` text DEFAULT NULL,
  `url_img` varchar(255) DEFAULT NULL,
  `id_offre` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `evenement`
--

INSERT INTO `evenement` (`id_evenement`, `nom`, `date`, `heure`, `description`, `url_img`, `id_offre`) VALUES
(1, 'Stadium Tour', '2026-04-12', '10:00:00', 'Visitez les coulisses du Parc - vestiaires, pelouse, tunnel des joueurs et tribunes - lors d\\\'une expérience guidée inoubliable.', 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?w=800', 1),
(2, 'BUSINESS TO BUSINESS', '2026-04-20', '14:00:00', 'Tournages, shootings, séminaires d\'entreprise - louez les espaces iconiques du Parc pour vos événements professionnels.', 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?w=800', 3);

-- --------------------------------------------------------

--
-- Structure de la table `offre`
--

CREATE TABLE `offre` (
  `id_offre` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `tarif` decimal(10,2) DEFAULT NULL,
  `duree` int(11) DEFAULT NULL,
  `type_public` varchar(30) DEFAULT NULL,
  `creneau` varchar(30) DEFAULT NULL,
  `url_img` varchar(255) DEFAULT NULL,
  `nb_personne` int(11) DEFAULT NULL,
  `type_offre` enum('stadium_tour','b2b') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `offre`
--

INSERT INTO `offre` (`id_offre`, `nom`, `description`, `tarif`, `duree`, `type_public`, `creneau`, `url_img`, `nb_personne`, `type_offre`) VALUES
(1, 'Offre Standard', 'Découvrez les coulisses du Parc des Princes : vestiaires, tunnel, bord de pelouse et salle de presse. Visite autonome avec audioguide.', 19.00, 90, 'Tous public', '10h00,11h00,12h00,13h00,14h00', 'https://stadiumtour.psg.fr/media/avenue-du-parc.jpg', 20, 'stadium_tour'),
(2, 'Offre Anniversaire', 'Célébrez votre anniversaire dans un cadre unique avec visite privée et photos souvenirs exclusives.', 29.00, 120, 'Tous public', '10h00,11h00,12h00,13h00,14h00', 'https://billetterie.psg.fr/media/bloc2-anniversaire-2324.jpg', 15, 'stadium_tour'),
(3, 'Visite Guidée', 'Accompagné d\'un guide expert, plongez au cœur de l\'histoire du Parc des Princes.', 39.00, 120, 'Tous public', '10h00,11h00,12h00,13h00,14h00', 'https://stadiumtour.psg.fr/media/stadium-tour-vestiaire-2425-2.jpg', 12, 'stadium_tour'),
(4, 'Tournage / Shooting', 'Transformez vos projets audiovisuels en moments historiques en choisissant le Parc des Princes comme décor.', NULL, NULL, 'Professionnel', NULL, 'https://prdm2static.cap-adrenaline.com/media/catalog/product/cache/ffc0f3f61351c9e09b9d78c87ef39df2/p/s/psg_stadium_tour_visite_immersive_du_parc_des_princes_a_paris-85736.jpg', NULL, 'b2b'),
(5, 'Séminaire d\'entreprise', 'Organisez vos événements d\'entreprise dans un cadre prestigieux.', NULL, NULL, 'Professionnel', NULL, 'https://billetterie.psg.fr/media/espace%20terrain62b41ae4753df1.15080236.jpeg', NULL, 'b2b');

--
-- Structure de la table `reserver`
--
CREATE TABLE Reserver (
    id_compte    INT NOT NULL,
    id_evenement INT NOT NULL,
    PRIMARY KEY (id_compte, id_evenement),
    FOREIGN KEY (id_compte)    REFERENCES Compte(id_compte)       ON DELETE CASCADE,
    FOREIGN KEY (id_evenement) REFERENCES Evenement(id_evenement) ON DELETE CASCADE
);
--
-- Structure de la table `zone`
--

CREATE TABLE `zone` (
  `id_zone` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `surface_m2` decimal(10,2) DEFAULT NULL,
  `url_img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `zone`
--

INSERT INTO `zone` (`id_zone`, `nom`, `surface_m2`, `url_img`) VALUES
(1, 'Bord de pelouse', 3200.00, 'https://billetterie.psg.fr/media/HallJoueurs262b41ae3312492.70328108.jpeg'),
(2, 'Loge VIP', 120.00, 'https://cloudfront-eu-central-1.images.arcpublishing.com/leparisien/JXFL55ZOA2EIELR5SWETPUJORY.jpg'),
(3, 'Vestiaires', 80.00, 'https://stadiumtour.psg.fr/media/premium-stadium-tour-vestiaire-2425.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `zone_offre`
--

CREATE TABLE `zone_offre` (
  `id_offre` int(11) NOT NULL,
  `id_zone` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `zone_offre`
--

INSERT INTO `zone_offre` (`id_offre`, `id_zone`) VALUES
(4, 1),
(4, 2),
(4, 3),
(5, 1),
(5, 2),
(5, 3);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `compte`
--
ALTER TABLE `compte`
  ADD PRIMARY KEY (`id_compte`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `evenement`
--
ALTER TABLE `evenement`
  ADD PRIMARY KEY (`id_evenement`),
  ADD KEY `id_offre` (`id_offre`);

--
-- Index pour la table `offre`
--
ALTER TABLE `offre`
  ADD PRIMARY KEY (`id_offre`);

--
-- Index pour la table `reserver`
--
ALTER TABLE `reserver`
  ADD PRIMARY KEY (`id_compte`,`id_evenement`),
  ADD KEY `id_evenement` (`id_evenement`);

--
-- Index pour la table `zone`
--
ALTER TABLE `zone`
  ADD PRIMARY KEY (`id_zone`);

--
-- Index pour la table `zone_offre`
--
ALTER TABLE `zone_offre`
  ADD PRIMARY KEY (`id_offre`,`id_zone`),
  ADD KEY `id_zone` (`id_zone`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `compte`
--
ALTER TABLE `compte`
  MODIFY `id_compte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `evenement`
--
ALTER TABLE `evenement`
  MODIFY `id_evenement` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `offre`
--
ALTER TABLE `offre`
  MODIFY `id_offre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `zone`
--
ALTER TABLE `zone`
  MODIFY `id_zone` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `evenement`
--
ALTER TABLE `evenement`
  ADD CONSTRAINT `evenement_ibfk_1` FOREIGN KEY (`id_offre`) REFERENCES `offre` (`id_offre`) ON DELETE SET NULL;

--
-- Contraintes pour la table `reserver`
--
ALTER TABLE `reserver`
  ADD CONSTRAINT `reserver_ibfk_1` FOREIGN KEY (`id_compte`) REFERENCES `compte` (`id_compte`) ON DELETE CASCADE,
  ADD CONSTRAINT `reserver_ibfk_2` FOREIGN KEY (`id_evenement`) REFERENCES `evenement` (`id_evenement`) ON DELETE CASCADE;

--
-- Contraintes pour la table `zone_offre`
--
ALTER TABLE `zone_offre`
  ADD CONSTRAINT `zone_offre_ibfk_1` FOREIGN KEY (`id_offre`) REFERENCES `offre` (`id_offre`),
  ADD CONSTRAINT `zone_offre_ibfk_2` FOREIGN KEY (`id_zone`) REFERENCES `zone` (`id_zone`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
