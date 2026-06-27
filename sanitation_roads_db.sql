-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 29 نوفمبر 2025 الساعة 20:13
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sanitation_roads_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `issue_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `location_lat` decimal(10,7) DEFAULT NULL,
  `location_lng` decimal(10,7) DEFAULT NULL,
  `location_address` varchar(255) DEFAULT NULL,
  `status` enum('Under Review','In Progress','Resolved','Rejected') DEFAULT 'Under Review',
  `priority` enum('Low','Medium','High') DEFAULT 'Medium',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `reports`
--

INSERT INTO `reports` (`report_id`, `user_id`, `issue_type`, `description`, `image`, `location_lat`, `location_lng`, `location_address`, `status`, `priority`, `admin_notes`, `created_at`, `updated_at`, `resolved_at`) VALUES
(1, 2, 'Sanitation', 'There is garbage scattered around the park entrance. Please send a cleaning crew.', NULL, 27.5213000, 41.6906000, 'Hail, Saudi Arabia', 'Resolved', 'High', NULL, '2025-11-19 18:14:17', '2025-11-29 18:56:45', NULL),
(2, 3, 'Roads', 'Large pothole on 5th Avenue near the intersection. Very dangerous for vehicles.', NULL, 27.5213000, 41.6906000, 'Hail, Saudi Arabia', 'In Progress', 'High', NULL, '2025-11-22 18:14:17', '2025-11-29 18:56:45', NULL),
(3, 2, 'Lighting', 'Street light is broken on Park Avenue. Dark area at night.', NULL, 27.5213000, 41.6906000, 'Hail, Saudi Arabia', 'Under Review', 'Medium', NULL, '2025-11-24 18:14:17', '2025-11-29 18:56:45', NULL),
(4, 4, 'Other', 'Broken bench in the public square needs repair.', NULL, 27.5213000, 41.6906000, 'Hail, Saudi Arabia', 'Resolved', 'Low', NULL, '2025-11-26 18:14:17', '2025-11-29 18:56:45', NULL),
(5, 3, 'Sanitation', 'Overflowing trash bins near the subway station.', NULL, 27.5213000, 41.6906000, 'Hail, Saudi Arabia', 'Resolved', 'Medium', 'we solve the problem', '2025-11-27 18:14:17', '2025-11-29 19:10:52', '2025-11-29 17:10:52'),
(6, 2, 'Roads', 'Cracks in the road surface on Broadway.', NULL, 27.5213000, 41.6906000, 'Hail, Saudi Arabia', 'Under Review', 'Medium', '', '2025-11-28 18:14:17', '2025-11-29 18:56:45', NULL),
(7, 2, 'Lighting', 'There is no light on the street', NULL, 27.5002322, 41.6469895, 'Hail, Saudi Arabia', 'Under Review', 'Medium', NULL, '2025-11-29 19:02:41', '2025-11-29 19:02:41', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `system_settings`
--

INSERT INTO `system_settings` (`setting_id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'site_name', 'Sanitation and Roads Reporting System', '2025-11-29 18:14:17'),
(2, 'site_email', 'admin@sanitation-roads.local', '2025-11-29 18:14:17'),
(3, 'map_center_lat', '40.7128', '2025-11-29 18:14:17'),
(4, 'map_center_lng', '-74.0060', '2025-11-29 18:14:17'),
(5, 'map_zoom', '12', '2025-11-29 18:14:17');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('citizen','admin') DEFAULT 'citizen',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `phone`, `address`, `city`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'admin', '555-0001', NULL, 'Hail', '2025-11-29 18:14:17', '2025-11-29 18:22:28', 1),
(2, 'Ahmed', 'ahmed@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'citizen', '555-0002-555', 'd', 'Hail', '2025-11-29 18:14:17', '2025-11-29 18:57:21', 1),
(3, 'Sara', 'sara@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'citizen', '555-0003', NULL, 'Hail', '2025-11-29 18:14:17', '2025-11-29 18:22:13', 1),
(4, 'Bob Johnson', 'bob@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'citizen', '555-0004', NULL, 'New York', '2025-11-29 18:14:17', '2025-11-29 18:14:17', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_reports_status` (`status`),
  ADD KEY `idx_reports_user` (`user_id`),
  ADD KEY `idx_reports_created` (`created_at`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
