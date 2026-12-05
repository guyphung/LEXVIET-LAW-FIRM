-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2026 at 04:04 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `law_firm_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `consultation_requests`
--

CREATE TABLE `consultation_requests` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `issue_description` text NOT NULL,
  `preferred_contact` enum('Email','Phone','In-Person') NOT NULL,
  `preferred_time` datetime NOT NULL,
  `status` enum('Submitted','Under Review','Accepted','Completed') DEFAULT 'Submitted',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_profiles`
--

CREATE TABLE `lawyer_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `practice_area_id` int(11) NOT NULL,
  `position` varchar(100) NOT NULL,
  `biography` text NOT NULL,
  `expertise` varchar(255) NOT NULL,
  `photo_url` varchar(255) DEFAULT 'default_lawyer.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyer_profiles`
--

INSERT INTO `lawyer_profiles` (`id`, `user_id`, `practice_area_id`, `position`, `biography`, `expertise`, `photo_url`) VALUES
(1, 101, 1, 'Senior Managing Partner', 'Over 15 years advising multinational corporations on cross-border M&A and corporate compliance.', 'Corporate Governance, M&A, Commercial Contracts', 'images/tuan.jpg'),
(2, 102, 2, 'Lead Family & Civil Counsel', 'Dedicated specialist in family mediation, civil litigation, and intellectual property rights.', 'Family Mediation, Civil Litigation, Trademarks', 'images/ha.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `legal_services`
--

CREATE TABLE `legal_services` (
  `id` int(11) NOT NULL,
  `practice_area_id` int(11) DEFAULT 1,
  `service_name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `consultation_fee` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `legal_services`
--

INSERT INTO `legal_services` (`id`, `practice_area_id`, `service_name`, `description`, `consultation_fee`) VALUES
(1, 1, 'Corporate Merger Advisory', 'Comprehensive legal due diligence and contract drafting for company acquisitions.', 350.00),
(2, 1, 'Startup Incorporation', 'Entity selection, articles of incorporation, and shareholder agreements.', 200.00),
(3, 2, 'Divorce & Custody Mediation', 'Legal representation and mediation for family separation and asset division.', 180.00),
(4, 3, 'Trademark Registration', 'Full brand search, filing, and prosecution for national trademark protection.', 250.00),
(5, 4, 'Commercial Lease Review', 'Drafting and negotiating commercial property lease agreements.', 220.00);

-- --------------------------------------------------------

--
-- Table structure for table `practice_areas`
--

CREATE TABLE `practice_areas` (
  `id` int(11) NOT NULL,
  `area_name` varchar(100) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `practice_areas`
--

INSERT INTO `practice_areas` (`id`, `area_name`, `description`) VALUES
(1, 'Corporate Law', 'Business formation, contracts, mergers, and corporate governance.'),
(2, 'Family Law', 'Divorce, child custody, adoption, and prenuptial agreements.'),
(3, 'Intellectual Property', 'Patents, trademarks, copyrights, and trade secret protection.'),
(4, 'Real Estate Law', 'Property transactions, zoning, landlord-tenant disputes, and title review.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Lawyer','Client') DEFAULT 'Client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Phung Gia Minh', 'MinhPhung05@icloud.com', '$2y$10$uj4uZAJ0ldcoVraxU82IfeuYle3RBl57i.dbDzHxZGEGu8AZCzioq', 'Lawyer', '2026-10-25 19:11:15'),
(3, 'Phung Gia Han', 'HanPhung05@icloud.com', '$2y$10$0UD4ruufHyMnVKUOuULGduAEKYTRb4nQDUAETBWDOFlCiC921/Y/2', 'Client', '2026-10-26 06:40:03'),
(101, 'Atty. Nguyễn Minh Tuấn', 'tuan.nguyen@lawfirm.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lawyer', '2026-11-07 15:15:50'),
(102, 'Atty. Trần Thu Hà', 'ha.tran@lawfirm.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lawyer', '2026-11-07 15:15:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `consultation_requests`
--
ALTER TABLE `consultation_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `lawyer_id` (`lawyer_id`);

--
-- Indexes for table `lawyer_profiles`
--
ALTER TABLE `lawyer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `practice_area_id` (`practice_area_id`);

--
-- Indexes for table `legal_services`
--
ALTER TABLE `legal_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `practice_area_id` (`practice_area_id`);

--
-- Indexes for table `practice_areas`
--
ALTER TABLE `practice_areas`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `consultation_requests`
--
ALTER TABLE `consultation_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lawyer_profiles`
--
ALTER TABLE `lawyer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `legal_services`
--
ALTER TABLE `legal_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `practice_areas`
--
ALTER TABLE `practice_areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `consultation_requests`
--
ALTER TABLE `consultation_requests`
  ADD CONSTRAINT `consultation_requests_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultation_requests_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `legal_services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultation_requests_ibfk_3` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer_profiles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lawyer_profiles`
--
ALTER TABLE `lawyer_profiles`
  ADD CONSTRAINT `lawyer_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lawyer_profiles_ibfk_2` FOREIGN KEY (`practice_area_id`) REFERENCES `practice_areas` (`id`);

--
-- Constraints for table `legal_services`
--
ALTER TABLE `legal_services`
  ADD CONSTRAINT `legal_services_ibfk_1` FOREIGN KEY (`practice_area_id`) REFERENCES `practice_areas` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
