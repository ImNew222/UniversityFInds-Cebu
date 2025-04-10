-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 07:27 PM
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
-- Database: `university_finds`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_programs`
--

CREATE TABLE `academic_programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_programs`
--

INSERT INTO `academic_programs` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'BS Computer Science', 'Focuses on algorithms, computation theory, software development, and system architecture. Ideal for backend, AI, or research roles.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(2, 'BS Information Technology', 'Blends coding with system administration, networking, and business applications. Prepares for IT support, system admin, web/app development roles.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(3, 'BS Computer Engineering', 'Combines computer science with electrical engineering, focusing on hardware design, embedded systems, and hardware-software integration.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(4, 'BS Nursing', 'Develops clinical skills, patient communication, and medical knowledge required for providing direct patient care in various healthcare settings.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(5, 'BS Business Administration', 'Provides a broad foundation in management, finance, marketing, and operations for careers in various business sectors.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(6, 'BA Communication', 'Focuses on media studies, public relations, writing, and interpersonal communication for careers in media, marketing, and corporate communications.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(7, 'Bachelor of Multimedia Arts', 'Perfect for visual and creative minds who enjoy design, animation, web interaction, and crafting user experiences across digital platforms.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(8, 'BS Civil Engineering', 'Applies physics and materials science principles to design, construct, and maintain infrastructure projects like buildings, roads, and bridges.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(9, 'BS Electronics Engineering', 'Deals with electronic circuits, devices, and systems. Essential for careers in telecommunications, electronics design, and automation.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(10, 'BS Accountancy', 'Prepares students for careers in public accounting, auditing, taxation, and financial management.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(11, 'BS Psychology', 'Studies human behavior and mental processes, preparing for roles in counseling, HR, research, or further clinical studies.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(12, 'BS Hospitality Management', 'Focuses on operations, management, and service within the hotel, restaurant, and tourism industries.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(13, 'BS Tourism Management', 'Covers tourism development, marketing, and management for careers in travel agencies, airlines, and tourism planning.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(14, 'Bachelor of Elementary Education', 'Prepares future teachers with pedagogical skills, classroom management techniques, and subject matter knowledge for elementary education.', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(15, 'Bachelor of Secondary Education', 'Prepares future teachers for secondary education, often with a major in a specific subject area.', '2025-04-10 08:30:20', '2025-04-10 08:30:20');

-- --------------------------------------------------------

--
-- Table structure for table `academic_program_skill`
--

CREATE TABLE `academic_program_skill` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `academic_program_id` bigint(20) UNSIGNED NOT NULL,
  `skill_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_program_skill`
--

INSERT INTO `academic_program_skill` (`id`, `academic_program_id`, `skill_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 5),
(6, 2, 1),
(8, 2, 4),
(7, 2, 5),
(9, 2, 6),
(10, 2, 7),
(11, 2, 8),
(12, 3, 1),
(14, 3, 3),
(13, 3, 9),
(15, 3, 10),
(16, 4, 11),
(17, 4, 12),
(18, 4, 13),
(19, 4, 14),
(24, 5, 2),
(21, 5, 6),
(20, 5, 7),
(22, 5, 15),
(23, 5, 16),
(29, 6, 6),
(26, 6, 7),
(25, 6, 12),
(27, 6, 15),
(28, 6, 17),
(31, 7, 5),
(33, 7, 6),
(34, 7, 12),
(32, 7, 15),
(30, 7, 18),
(36, 8, 6),
(37, 8, 10),
(35, 8, 19),
(41, 9, 1),
(39, 9, 3),
(38, 9, 9),
(40, 9, 10),
(43, 10, 2),
(42, 10, 7),
(45, 11, 2),
(44, 11, 12),
(49, 12, 7),
(48, 12, 12),
(46, 12, 16),
(47, 12, 20),
(52, 13, 12),
(53, 13, 15),
(50, 13, 16),
(51, 13, 20),
(55, 14, 6),
(56, 14, 7),
(54, 14, 12),
(58, 15, 6),
(59, 15, 7),
(57, 15, 12);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_04_04_055814_create_schools_table', 1),
(4, '2025_04_04_055815_create_programs_table', 1),
(5, '2025_04_04_055815_create_requirements_table', 1),
(6, '2025_04_04_074449_create_cache_table', 1),
(7, '2025_04_04_190042_add_is_admin_to_users_table', 1),
(8, '2025_04_10_124455_create_skills_table', 1),
(9, '2025_04_10_124456_create_academic_programs_table', 1),
(10, '2025_04_10_124457_create_academic_program_skill_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requirements`
--

CREATE TABLE `requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('public','private') NOT NULL DEFAULT 'private',
  `logo_path` varchar(255) DEFAULT NULL,
  `main_image_path` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `about` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `icon_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `name`, `slug`, `icon_path`, `created_at`, `updated_at`) VALUES
(1, 'Programming', 'programming', 'images/icons/programming.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(2, 'Data Analysis', 'data-analysis', 'images/icons/data-analysis.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(3, 'Robotics and Automation', 'robotics-and-automation', 'images/icons/robotics-and-automation.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(4, 'Cybersecurity Basics', 'cybersecurity-basics', 'images/icons/cybersecurity-basics.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(5, 'Web Development', 'web-development', 'images/icons/web-development.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(6, 'Project Management', 'project-management', 'images/icons/project-management.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(7, 'Business Communication', 'business-communication', 'images/icons/business-communication.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(8, 'Networking', 'networking', 'images/icons/networking.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(9, 'Circuit Design', 'circuit-design', 'images/icons/circuit-design.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(10, 'MATLAB or LabVIEW', 'matlab-or-labview', 'images/icons/matlab-or-labview.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(11, 'Patient Care and Assessment Skills', 'patient-care-and-assessment-skills', 'images/icons/patient-care-and-assessment-skills.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(12, 'Communication and Empathy', 'communication-and-empathy', 'images/icons/communication-and-empathy.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(13, 'First Aid and CPR Certification', 'first-aid-and-cpr-certification', 'images/icons/first-aid-and-cpr-certification.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(14, 'Medical Technology Operation', 'medical-technology-operation', 'images/icons/medical-technology-operation.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(15, 'Digital Marketing', 'digital-marketing', 'images/icons/digital-marketing.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(16, 'Customer Service Excellence', 'customer-service-excellence', 'images/icons/customer-service-excellence.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(17, 'Multilingual Communication Skills', 'multilingual-communication-skills', 'images/icons/multilingual-communication-skills.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(18, 'UI/UX Design', 'uiux-design', 'images/icons/uiux-design.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(19, 'Structural Analysis', 'structural-analysis', 'images/icons/structural-analysis.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20'),
(20, 'Event Management and Planning', 'event-management-and-planning', 'images/icons/event-management-and-planning.png', '2025-04-10 08:30:20', '2025-04-10 08:30:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_programs`
--
ALTER TABLE `academic_programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academic_programs_name_unique` (`name`);

--
-- Indexes for table `academic_program_skill`
--
ALTER TABLE `academic_program_skill`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academic_program_skill_academic_program_id_skill_id_unique` (`academic_program_id`,`skill_id`),
  ADD KEY `academic_program_skill_skill_id_foreign` (`skill_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `programs_school_id_foreign` (`school_id`);

--
-- Indexes for table `requirements`
--
ALTER TABLE `requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `requirements_school_id_foreign` (`school_id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `schools_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `skills_name_unique` (`name`),
  ADD UNIQUE KEY `skills_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_programs`
--
ALTER TABLE `academic_programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `academic_program_skill`
--
ALTER TABLE `academic_program_skill`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requirements`
--
ALTER TABLE `requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `academic_program_skill`
--
ALTER TABLE `academic_program_skill`
  ADD CONSTRAINT `academic_program_skill_academic_program_id_foreign` FOREIGN KEY (`academic_program_id`) REFERENCES `academic_programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `academic_program_skill_skill_id_foreign` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `requirements`
--
ALTER TABLE `requirements`
  ADD CONSTRAINT `requirements_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
