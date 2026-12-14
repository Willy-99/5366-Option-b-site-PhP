-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 11 déc. 2026 à 10:00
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
-- Base de données : `tomtroc`
--

-- --------------------------------------------------------

--
-- Structure de la table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `author` varchar(160) NOT NULL,
  `genre` varchar(80) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `cover_color` varchar(24) NOT NULL DEFAULT 'sage',
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `status` varchar(24) NOT NULL DEFAULT 'available',
  `published_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `books`
--

INSERT INTO `books` (`id`, `owner_id`, `title`, `author`, `genre`, `description`, `image_path`, `cover_color`, `is_available`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Esther', 'Alabaster', 'Photographie', NULL, 'public/images/Esther.jpg', 'sage', 1, 'available', '2026-12-02 21:15:28', '2026-12-02 21:15:28'),
(2, 10, 'Milk & honey', 'Rupi Kaur', 'Poésie', NULL, 'public/images/milkhoneybook.jpg', 'yellow', 1, 'available', '2026-12-02 21:12:28', '2026-12-02 21:15:28'),
(3, 9, 'Wabi Sabi', 'Beth Kempton', 'Bien-être', NULL, 'public/images/wabi_sabi.png', 'blue', 1, 'available', '2026-12-02 21:13:28', '2026-12-02 21:15:28'),
(4, 9, 'The Kinfolk Table', 'Nathan Williams', 'Cuisine', 'J\'ai récemment plongé dans les pages de \'The Kinfolk Table\' et j\'ai été enchanté par cette œuvre captivante. Ce livre va bien au-delà d\'une simple collection de recettes ; il célèbre l\'art de partager des moments authentiques autour de la table.\r\n\r\nLes photographies magnifiques et le ton chaleureux captivent dès le départ, transportant le lecteur dans un voyage à travers des recettes et des histoires qui mettent en avant la beauté de la simplicité et de la convivialité.\r\n\r\nChaque page est une invitation à ralentir, à savourer et à créer des souvenirs durables avec les êtres chers.\r\n\r\n\'The Kinfolk Table\' incarne parfaitement l\'esprit de la cuisine et de la camaraderie, et il est certain que ce livre trouvera une place spéciale dans le cœur de tout amoureux de la cuisine et des rencontres inspirantes.', 'public/images/frosty-ilze-tfYL1j1jKNo-unsplash 1.png', 'terracotta', 1, 'available', '2026-12-02 21:14:28', '2026-12-10 23:07:51'),
(5, 10, 'Hygge', 'Meik Wiking', 'Non renseigné', NULL, 'public/images/hygge.jpeg', 'sage', 1, 'available', '2026-12-02 21:08:28', '2026-12-02 21:15:28'),
(6, 12, 'Delight!', 'Justin Rossow', 'Non renseigné', NULL, 'public/images/Delight!.jpg', 'sage', 1, 'available', '2026-12-02 21:11:28', '2026-12-02 21:15:28'),
(7, 13, 'Milwaukee Mission', 'Elder Cooper Low', 'Non renseigné', NULL, 'public/images/milwaukee mission.jpg', 'sage', 1, 'available', '2026-12-02 21:10:28', '2026-12-02 21:15:28'),
(8, 14, 'Minimalist Graphics', 'Julia Schonlau', 'Non renseigné', NULL, 'public/images/minimalist graphics.jpeg', 'sage', 1, 'available', '2026-12-02 21:09:28', '2026-12-02 21:15:28'),
(9, 15, 'Innovation', 'Matt Ridley', 'Non renseigné', NULL, 'public/images/Innovation.jpeg', 'sage', 1, 'available', '2026-12-02 21:07:28', '2026-12-02 21:15:28'),
(10, 16, 'Psalms', 'Alabaster', 'Non renseigné', NULL, 'public/images/Psalms.jpeg', 'sage', 1, 'available', '2026-12-02 21:06:28', '2026-12-02 21:15:28'),
(11, 17, 'Thinking, Fast & Slow', 'Daniel Kahneman', 'Non renseigné', NULL, 'public/images/Thinking Fast and Slow.jpeg', 'sage', 1, 'available', '2026-12-02 21:05:28', '2026-12-02 21:15:28'),
(12, 18, 'A Book Full Of Hope', 'Rupi Kaur', 'Non renseigné', NULL, 'public/images/A Bool Full Of Hope.jpeg', 'sage', 1, 'available', '2026-12-02 21:04:28', '2026-12-02 21:15:28'),
(13, 19, 'The Subtle Art Of Not Giving A F*ck', 'Mark Manson', 'Non renseigné', NULL, 'public/images/The Subtle Art Of Not Giving A F_ck.jpeg', 'sage', 1, 'available', '2026-12-02 21:03:28', '2026-12-02 21:15:28'),
(14, 20, 'Narnia', 'C.S Lewis', 'Non renseigné', NULL, 'public/images/Narnia.jpeg', 'sage', 1, 'available', '2026-12-02 21:02:28', '2026-12-02 21:15:28'),
(15, 21, 'Company Of One', 'Paul Jarvis', 'Non renseigné', NULL, 'public/images/Company Of One.jpeg', 'sage', 1, 'available', '2026-12-02 21:01:28', '2026-12-02 21:15:28'),
(16, 22, 'The Two Towers', 'J.R.R Tolkien', 'Non renseigné', NULL, 'public/images/The Two Towers.jpeg', 'sage', 1, 'available', '2026-12-02 21:00:28', '2026-12-02 21:15:28');

-- Date de mise en ligne destinée au tri du catalogue.
UPDATE `books`
SET `published_at` = CASE `title`
  WHEN 'Esther' THEN '2026-12-02 21:15:28'
  WHEN 'The Kinfolk Table' THEN '2026-12-02 21:14:28'
  WHEN 'Wabi Sabi' THEN '2026-12-02 21:13:28'
  WHEN 'Milk & honey' THEN '2026-12-02 21:12:28'
  WHEN 'Delight!' THEN '2026-12-02 21:11:28'
  WHEN 'Milwaukee Mission' THEN '2026-12-02 21:10:28'
  WHEN 'Minimalist Graphics' THEN '2026-12-02 21:09:28'
  WHEN 'Hygge' THEN '2026-12-02 21:08:28'
  WHEN 'Innovation' THEN '2026-12-02 21:07:28'
  WHEN 'Psalms' THEN '2026-12-02 21:06:28'
  WHEN 'Thinking, Fast & Slow' THEN '2026-12-02 21:05:28'
  WHEN 'A Book Full Of Hope' THEN '2026-12-02 21:04:28'
  WHEN 'The Subtle Art Of Not Giving A F*ck' THEN '2026-12-02 21:03:28'
  WHEN 'Narnia' THEN '2026-12-02 21:02:28'
  WHEN 'Company Of One' THEN '2026-12-02 21:01:28'
  WHEN 'The Two Towers' THEN '2026-12-02 21:00:28'
  ELSE `published_at`
END;

-- --------------------------------------------------------

--
-- Structure de la table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_one_id` bigint(20) UNSIGNED NOT NULL,
  `user_two_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `conversations`
--

INSERT INTO `conversations` (`id`, `book_id`, `user_one_id`, `user_two_id`, `created_at`) VALUES
(1, 4, 9, 26, '2026-12-11 00:47:51');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `body`, `created_at`, `read_at`) VALUES
(1, 1, 26, 'Essai messagerie', '2026-12-11 00:47:51', '2026-12-11 08:02:10');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pseudo` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `pseudo`, `email`, `password_hash`, `avatar_path`, `created_at`) VALUES
(1, 'CamilleClubLit', 'camille@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'public/images/avatar_04.jpg', '2026-11-20 07:54:57'),
(2, 'Noé Bernard', 'noe@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-11-20 07:54:57'),
(3, 'Mila Perrin', 'mila@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-11-20 07:54:57'),
(4, 'Louis Arnaud', 'louis@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-11-20 07:54:57'),
(9, 'Alexlecture', 'alexlecture@example.test', '$2y$10$fKfMmeYaeQtI6UPAAFk88u5DgZIsVsiO76wKW5JZG1QONSCdMqVdi', 'public/uploads/avatars/7f4a92894bc3c999cbbd5bd647c13bef.jpg', '2026-12-02 10:15:01'),
(10, 'Hugo1990_12', 'hugo1990@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'public/images/avatar_05.jpg', '2026-12-02 10:15:01'),
(12, 'Juju1432', 'juju1432@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'public/images/avatar_06.jpeg', '2026-12-02 21:15:28'),
(13, 'Christiane75014', 'christiane75014@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(14, 'Hamzalecture', 'hamzalecture@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(15, 'Lou&Ben50', 'louben50@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(16, 'Lolobzh', 'lolobzh@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(17, 'Sas634', 'sas634@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(18, 'ML95', 'ml95@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(19, 'Verogo33', 'verogo33@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(20, 'AnnikaBrahms', 'annikabrahms@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(21, 'Victoirefabr912', 'victoirefabr912@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(22, 'Lotrfanclub67', 'lotrfanclub67@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, '2026-12-02 21:15:28'),
(26, 'AdminTT', 'admin@tomtroc.fr', '$2y$10$dzp3QCPF3PxO2GAKlpXB1e0X3wNuFZNHlSJblkwD5ScRLYYBiE2qq', 'public/uploads/avatars/79283b606ab2d4d01f6c3498b5fd5842.jpg', '2026-12-03 11:50:34');

-- Garantit la présence et la disponibilité de Wabi Sabi sans créer de doublon.
INSERT INTO `books` (`owner_id`, `title`, `author`, `genre`, `description`, `image_path`, `cover_color`, `is_available`, `status`)
SELECT `users`.`id`, 'Wabi Sabi', 'Beth Kempton', 'Bien-être', NULL, 'public/images/wabi_sabi.png', 'blue', 1, 'available'
FROM `users`
WHERE `users`.`pseudo` = 'Alexlecture'
  AND NOT EXISTS (SELECT 1 FROM `books` WHERE `books`.`title` = 'Wabi Sabi')
LIMIT 1;

UPDATE `books`
SET `is_available` = 1,
    `status` = 'available',
    `published_at` = '2026-12-02 21:13:28'
WHERE `title` = 'Wabi Sabi';

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_books_available_created` (`is_available`,`created_at`),
  ADD KEY `idx_books_available_published` (`is_available`,`published_at`,`id`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `fk_books_owner` (`owner_id`),
  ADD KEY `idx_books_status_created` (`status`,`created_at`);

--
-- Index pour la table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_conversations_book_users` (`book_id`,`user_one_id`,`user_two_id`),
  ADD KEY `idx_conversations_user_one` (`user_one_id`),
  ADD KEY `idx_conversations_user_two` (`user_two_id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_messages_conversation_created` (`conversation_id`,`created_at`,`id`),
  ADD KEY `idx_messages_sender` (`sender_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `fk_conversations_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conversations_user_one` FOREIGN KEY (`user_one_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conversations_user_two` FOREIGN KEY (`user_two_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_conversation` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
