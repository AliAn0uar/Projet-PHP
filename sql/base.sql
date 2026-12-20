-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 08:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bibliotheque`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nom`) VALUES
(5, 'Art militaire'),
(1, 'Classiques'),
(4, 'Informatique'),
(3, 'Jeunesse'),
(2, 'Science-Fiction');

-- --------------------------------------------------------

--
-- Table structure for table `livres`
--

CREATE TABLE `livres` (
  `id` int(10) UNSIGNED NOT NULL,
  `titre` varchar(150) NOT NULL,
  `auteur` varchar(100) NOT NULL,
  `categorie_id` int(10) UNSIGNED NOT NULL,
  `annee` smallint(5) UNSIGNED DEFAULT NULL,
  `exemplaires` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `nouveau` tinyint(1) NOT NULL DEFAULT 0,
  `date_ajout` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `categorie_id`, `annee`, `exemplaires`, `nouveau`, `date_ajout`) VALUES
(1, 'Les Misérables', 'Victor Hugo', 1, 1862, 4, 0, '2026-12-19 17:26:46'),
(2, 'The Art Of War', 'Sun Tzu', 5, 5, 2, 0, '2026-12-19 17:26:46'),
(3, '1984', 'George Orwell', 2, 1949, 0, 0, '2026-12-19 17:26:46'),
(4, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 3, 1943, 5, 1, '2026-12-19 17:26:46'),
(5, 'Clean Code', 'Robert C. Martin', 4, 2008, 3, 1, '2026-12-19 17:26:46'),
(6, 'Dune', 'Frank Herbert', 2, 1965, 4, 1, '2026-12-19 17:26:46'),
(7, 'L\'Étranger', 'Albert Camus', 1, 1942, 6, 0, '2026-12-19 17:26:46'),
(8, 'Harry Potter à l\'école des sorciers', 'J. K. Rowling', 3, 1997, 5, 0, '2026-12-19 17:26:46'),
(9, 'PHP et MySQL pour les débutants', 'L. Welling', 4, 2022, 3, 1, '2026-12-19 17:26:46'),
(10, 'Le Comte de Monte-Cristo', 'Alexandre Dumas', 1, 1844, 2, 0, '2026-12-19 17:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `objet` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `nom`, `email`, `objet`, `message`, `date_envoi`) VALUES
(1, 'Sara Alami', 'sara.alami@example.com', 'question', 'Le livre 1984 sera-t-il bientôt disponible ?', '2026-12-19 17:26:47'),
(2, 'Omar Bennani', 'omar.bennani@example.com', 'suggestion', 'Pouvez-vous ajouter plus de livres en informatique ?', '2026-12-19 17:26:47');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'membre',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `date_creation`) VALUES
(1, 'admin', 'admin@biblio.ma', '$2y$10$F1UjybKtmDY8WuDvzzN7Ku.BQ4V/mwahoigDVf8P/OOwtOtbbueUi', 'admin', '2026-12-19 19:02:27'),
(2, 'usertest', 'usertest@gmail.ma', '$2y$10$j/NhgHPafdxG6a0XTWMu6e75QlflDHIwLHyf9neFY4VQfIRf7zKIK', 'membre', '2026-12-19 19:08:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Indexes for table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `livres`
--
ALTER TABLE `livres`
  ADD CONSTRAINT `livres_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
