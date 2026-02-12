-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 14 mai 2025 à 23:24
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
-- Base de données : `justfootball`
--

-- --------------------------------------------------------

--
-- Structure de la table `follows`
--

CREATE TABLE `follows` (
  `follower_id` int(11) NOT NULL,
  `followed_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `follows`
--

INSERT INTO `follows` (`follower_id`, `followed_id`) VALUES
(1, 2),
(1, 6),
(2, 1),
(2, 3),
(6, 1),
(6, 5);

-- --------------------------------------------------------

--
-- Structure de la table `match_comments`
--

CREATE TABLE `match_comments` (
  `id` int(11) NOT NULL,
  `match_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `match_comments`
--

INSERT INTO `match_comments` (`id`, `match_id`, `user_id`, `message`, `created_at`) VALUES
(1, 498961, 2, 'Yo', '2025-05-08 01:38:54'),
(2, 524119, 2, 'Milan a gagné juste avec de la chance', '2025-05-08 01:40:24'),
(3, 524119, 1, 'Barca >>>>>>>>>>>> Real', '2025-05-08 01:43:10'),
(4, 524119, 3, 'Visca Barca y Visca Cataluniya', '2025-05-08 01:46:23'),
(5, 524119, 3, 'Absolute cinema', '2025-05-08 01:47:15'),
(6, 524118, 3, 'HAKIMIIIII', '2025-05-08 01:51:12'),
(7, 524118, 1, 'MV¨P', '2025-05-08 01:53:15'),
(8, 498961, 1, 'yo', '2025-05-10 00:14:09'),
(9, 497761, 1, 'beau match', '2025-05-10 12:54:51'),
(11, 498959, 1, 'beau match', '2025-05-10 14:23:55'),
(12, 498957, 1, 'barca wa3ra', '2025-05-11 17:17:19'),
(13, 524119, 2, 'yo', '2025-05-12 13:52:21');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `sent_at` datetime DEFAULT current_timestamp(),
  `deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `content`, `sent_at`, `deleted`) VALUES
(1, 1, 2, 'Yo bg', '2025-05-10 00:37:34', 0),
(2, 1, 2, 'Yo bg', '2025-05-10 00:38:45', 0),
(3, 2, 1, 'cv frr', '2025-05-10 00:57:08', 1),
(4, 2, 1, 'cv bg', '2025-05-10 01:08:06', 0),
(5, 1, 2, 't es raciste', '2025-05-10 12:58:09', 0),
(6, 2, 1, 'youssef racist nigga', '2025-05-10 13:00:21', 0),
(7, 1, 2, 'oui tu as raison', '2025-05-10 13:02:30', 1),
(8, 1, 2, 't\'as raison', '2025-05-10 14:24:55', 1),
(9, 6, 5, 'yo frero', '2025-05-13 23:45:50', 0),
(10, 6, 1, 'Bonjour tu peux me dire ton dernier pari stp', '2025-05-13 23:47:11', 0),
(11, 1, 6, 'oui bien sure', '2025-05-13 23:49:47', 0),
(12, 1, 6, 'j\'ai parier sur barca', '2025-05-13 23:49:58', 0);

-- --------------------------------------------------------

--
-- Structure de la table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer` varchar(255) NOT NULL,
  `submitted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `quiz_answers`
--

INSERT INTO `quiz_answers` (`id`, `user_id`, `question_id`, `answer`, `submitted_at`) VALUES
(16, 1, 2, 'C', '2025-05-14 08:41:25'),
(17, 1, 3, 'C', '2025-05-14 08:41:29'),
(18, 1, 4, 'A', '2025-05-14 08:41:33'),
(19, 1, 1, 'B', '2025-05-14 08:42:14');

-- --------------------------------------------------------

--
-- Structure de la table `quiz_chat`
--

CREATE TABLE `quiz_chat` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `sent_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `quiz_chat`
--

INSERT INTO `quiz_chat` (`id`, `user_id`, `message`, `created_at`, `sent_at`) VALUES
(1, 1, 'Yo les gens', '2025-05-07 00:12:56', '2025-05-07 00:12:56'),
(2, 1, 'salut', '2025-05-07 00:15:45', '2025-05-07 00:15:45'),
(3, 1, 'yoyoyo', '2025-05-07 00:20:54', '2025-05-07 00:20:54'),
(6, 1, 'ta race', '2025-05-07 00:27:49', '2025-05-07 00:27:49'),
(7, 1, 'yo', '2025-05-07 00:34:12', '2025-05-07 00:34:12'),
(8, 1, 'aha', '2025-05-07 00:34:52', '2025-05-07 00:34:52'),
(9, 1, 'youhou', '2025-05-07 00:39:29', '2025-05-07 00:39:29'),
(10, 1, 'blabla bla', '2025-05-07 00:41:47', '2025-05-07 00:41:47'),
(11, 1, 'aha', '2025-05-07 00:50:55', '2025-05-07 00:50:55'),
(12, 1, 'yo', '2025-05-07 01:02:43', '2025-05-07 01:02:43'),
(13, 1, 'ohw', '2025-05-07 01:44:23', '2025-05-07 01:44:23'),
(14, 2, 'yo', '2025-05-07 01:47:07', '2025-05-07 01:47:07'),
(15, 2, 'yo', '2025-05-07 13:55:36', '2025-05-07 13:55:36'),
(16, 2, 'bla', '2025-05-07 14:15:39', '2025-05-07 14:15:39'),
(17, 2, 'youhou', '2025-05-08 01:33:22', '2025-05-08 01:33:22'),
(18, 2, 'Yo', '2025-05-08 01:34:23', '2025-05-08 01:34:23'),
(19, 2, 'Yo', '2025-05-08 01:37:13', '2025-05-08 01:37:13'),
(20, 2, 'Yo', '2025-05-08 01:38:45', '2025-05-08 01:38:45');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `pseudo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client','moderator') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT 'default.png',
  `bio` text DEFAULT NULL,
  `favorite_team` varchar(255) DEFAULT NULL,
  `favorite_team_logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `pseudo`, `email`, `password`, `role`, `created_at`, `avatar`, `bio`, `favorite_team`, `favorite_team_logo`) VALUES
(1, 'khalil', 'khalilphelps8@gmail.com', '$2y$10$wvkOiNsp1Xpd5QgVQn5Wquj/p7Ai00W1ZcT6gwI4KCjyaXsnkhv4i', 'admin', '2025-05-06 23:22:52', 'khalil.png', 'Je gagne tous les Paris', 'FC Barcelona', 'https://crests.football-data.org/81.png'),
(2, 'khalilouro', 'khaliphelps8@gmail.com', '$2y$10$KDZMuJ3Jq3ZtdC7nFLVVJOntiihWaVyGl5SPUCGn4WcL2M5ELVFu6', 'client', '2025-05-06 23:46:39', 'default.png', 'Le meilleur', '', ''),
(3, 'fanBarca', 'fanBarca@gmail.com', '$2y$10$Uc29s4D86bmFXXmkq/A1uuWnzaVhGyYz/C74SaLT.ojnD3UQommmi', 'client', '2025-05-07 23:45:05', 'default.png', NULL, NULL, NULL),
(5, 'raed', 'raed.laasmer@gmail.com', '$2y$10$oD89M8dBmSm9dfUE4xDgp.eAzuIZHK3Qpv26mbO8bEWSLvAEFAYVO', 'client', '2025-05-13 21:31:34', NULL, NULL, NULL, NULL),
(6, 'khalil-raed', 'khalilraed@gmail.com', '$2y$10$6IeGrhGmLDkDsMTkYZT6teN0jdVLx2u8i8qtXAe2dY.s.AT8FQ3K6', 'client', '2025-05-13 21:32:56', NULL, NULL, NULL, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `follows`
--
ALTER TABLE `follows`
  ADD PRIMARY KEY (`follower_id`,`followed_id`),
  ADD KEY `followed_id` (`followed_id`);

--
-- Index pour la table `match_comments`
--
ALTER TABLE `match_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Index pour la table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `quiz_chat`
--
ALTER TABLE `quiz_chat`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `match_comments`
--
ALTER TABLE `match_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `quiz_chat`
--
ALTER TABLE `quiz_chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `follows`
--
ALTER TABLE `follows`
  ADD CONSTRAINT `follows_ibfk_1` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `follows_ibfk_2` FOREIGN KEY (`followed_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `match_comments`
--
ALTER TABLE `match_comments`
  ADD CONSTRAINT `match_comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
