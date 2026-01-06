-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2024 at 06:11 PM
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
-- Database: `ktmbdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `otp_verifications`
--

CREATE TABLE `otp_verifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `otp_expiry` datetime NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_verifications`
--

INSERT INTO `otp_verifications` (`id`, `user_id`, `otp`, `otp_expiry`, `is_used`, `created_at`) VALUES
(1, 10, '119585', '2024-11-20 04:28:21', 0, '2024-11-20 03:18:21'),
(2, 10, '670361', '2024-11-20 05:01:19', 0, '2024-11-20 03:46:19'),
(3, 10, '401043', '2024-11-20 05:05:30', 0, '2024-11-20 03:50:30'),
(4, 11, '448753', '2024-11-20 05:07:34', 0, '2024-11-20 03:52:34'),
(5, 11, '756416', '2024-11-20 05:09:07', 0, '2024-11-20 03:54:07'),
(6, 11, '552171', '2024-11-20 05:10:32', 0, '2024-11-20 03:55:32'),
(7, 11, '599050', '2024-11-20 05:12:04', 0, '2024-11-20 03:57:04'),
(8, 11, '983927', '2024-11-20 05:14:03', 1, '2024-11-20 03:59:03'),
(9, 11, '687348', '2024-11-20 05:17:22', 1, '2024-11-20 04:02:22'),
(10, 11, '410622', '2024-11-20 05:19:00', 0, '2024-11-20 04:04:00'),
(11, 11, '256996', '2024-11-20 11:30:59', 1, '2024-11-20 10:15:59'),
(12, 11, '804944', '2024-11-20 14:42:13', 1, '2024-11-20 13:27:13'),
(13, 11, '786805', '2024-11-24 18:11:35', 1, '2024-11-24 16:56:35'),
(14, 13, '700697', '2024-11-26 19:12:50', 1, '2024-11-26 17:57:50'),
(15, 14, '960670', '2024-12-08 14:39:19', 1, '2024-12-08 13:24:19');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expiry` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expiry`) VALUES
(1, 11, '0790816eedbf51978f35d0576990d690cd3e94c9939982257b255f299863914e', '2024-11-20 12:30:03'),
(2, 11, 'f0fd99f96f4433894182da7fba081e8983391146a55668eaa7fb28400bf73406', '2024-11-20 12:31:05'),
(4, 11, 'bf91caf03401ee8537d74d65644722924499ef213b85322577de1f2efe42ddf6', '2024-11-20 12:43:27'),
(5, 11, 'c47a4e84687059976d27269a08d2999305e72619946c9f419b5be8fd3394d2fc', '2024-11-20 15:29:17'),
(8, 13, '637fa0881394a959415df683dfa860e4829ca098ba1937e979374fb1612ec719', '2024-11-26 20:06:36'),
(11, 14, '83b4aeea6b7dc6cab21d2cee7030cce97f065c5a8d4e1a5dd038949d6c0e1a34', '2024-12-08 15:25:31'),
(12, 11, '020ed0703b0bd4e46f9aa15284b1c10b0b754284b4bd9ff37f4e37b484e128e8', '2024-12-08 15:27:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `name`, `password`, `created_at`) VALUES
(1, 'user@example.com', 'John Doe', 'hashed_password', '2024-11-15 03:41:19'),
(5, 'test2@gmail.com', 'test2', '$2y$10$FgE1EzD8/BDDubRTfl8KPOJZUDz7Hb3PW.xMHwJytp2Joxw3uX4wa', '2024-11-15 04:57:53'),
(9, 'upin@gmail.com', 'upin', '$2y$10$N6SoKECKwCj/1RB9.AsEpOYM5HcBJOlruiIPhcfbY9DoD.UeYki5C', '2024-11-15 18:09:26'),
(10, 'cuba@gmail.com', 'cuba', '$2y$10$PirR0i5O6QDyFWHdlmlqh.spB199m4nwExvJ6VTeSA6Ruu/Gknq6q', '2024-11-20 03:18:06'),
(11, 'irfanyazid16@gmail.com', 'irfan', '$2y$10$8YLTwdf1oqfgrv.Lcq5IjehmMoN/Sx.f5nwm23QojEQsNkUJjX0HO', '2024-11-20 03:52:25'),
(12, 'testing1212121212121212121212@gmail.com', 'test', '$2y$10$mBuJwgAfY8q2iHERoco2Y.uhIVOkw6hOJDlh8UVff4wLEOokQARqG', '2024-11-20 05:59:25'),
(13, 'CI220130@student.uthm.edu.my', 'irfanyazid', '$2y$10$Klfty0ndpEQs1rMiv7NhhOqMB1HiMP1voLRTm1326LF8Frk6k3yny', '2024-11-26 17:57:26'),
(14, 'syafiqnzr01@gmail.com', 'capik', '$2y$10$TFFNcWQt.xElpmpJ2yBayO8l9vk2xMgSy.2JxRcr3g9Mp5WjZvSi2', '2024-12-08 13:23:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  ADD CONSTRAINT `otp_verifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
