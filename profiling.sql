-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2024 at 06:44 AM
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
-- Database: `profiling`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrators`
--

CREATE TABLE `administrators` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `residentID` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrators`
--

INSERT INTO `administrators` (`id`, `username`, `password`, `role`, `residentID`) VALUES
(1, 'admin', 'admin2024', 'Admin', ''),
(2, 'barangay', 'saripongpong2024', 'Barangay Council', '');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `event_name`, `event_date`) VALUES
(6, 'All Saint\'s Day', '2024-11-01'),
(13, 'Christmas Eve.', '2024-12-24'),
(14, 'Sarawayan', '2024-11-26');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `residentID` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_submitted` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `residentID`, `rating`, `feedback`, `submission_date`, `date_submitted`, `username`) VALUES
(18, 0, 5, 'Accurate', '2024-12-08 05:27:40', '2024-12-08 05:27:40', ''),
(19, 0, 4, 'Good', '2024-12-08 05:32:49', '2024-12-08 05:32:49', ''),
(20, 0, 3, 'Average', '2024-12-08 05:38:19', '2024-12-08 05:38:19', ''),
(22, 0, 5, 'Excellent', '2024-12-08 05:41:46', '2024-12-08 05:41:46', '');

-- --------------------------------------------------------

--
-- Table structure for table `resident_accounts`
--

CREATE TABLE `resident_accounts` (
  `id` int(11) NOT NULL,
  `residentID` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('Administrator','Resident') NOT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resident_accounts`
--

INSERT INTO `resident_accounts` (`id`, `residentID`, `username`, `password`, `role`, `picture`, `full_name`) VALUES
(105, 2025100, 'Jencent', 'admin2025', 'Resident', NULL, NULL),
(106, 2025101, 'Joris', 'admin2025', 'Resident', NULL, NULL),
(109, 2025102, 'Nilda', 'admin2025', 'Resident', NULL, NULL),
(110, 2025103, 'Sassy Nicole', 'admin2025', 'Resident', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `resident_data`
--

CREATE TABLE `resident_data` (
  `photo` varchar(255) DEFAULT NULL,
  `lastName` varchar(255) DEFAULT NULL,
  `firstName` varchar(255) DEFAULT NULL,
  `middleName` varchar(255) DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `civilStatus` varchar(50) DEFAULT NULL,
  `dateOfBirth` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `livingWithParents` tinyint(1) DEFAULT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `educationalAttainment` varchar(255) DEFAULT NULL,
  `employmentStatus` varchar(255) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `monthlyIncome` decimal(10,2) DEFAULT NULL,
  `householdNumber` varchar(255) DEFAULT NULL,
  `motherLastName` varchar(255) DEFAULT NULL,
  `motherFirstName` varchar(255) DEFAULT NULL,
  `motherMiddleName` varchar(255) DEFAULT NULL,
  `motherPhone` varchar(255) DEFAULT NULL,
  `fatherLastName` varchar(255) DEFAULT NULL,
  `fatherFirstName` varchar(255) DEFAULT NULL,
  `fatherMiddleName` varchar(255) DEFAULT NULL,
  `fatherPhone` varchar(255) DEFAULT NULL,
  `residentID` int(11) DEFAULT NULL,
  `contactNumber` varchar(255) DEFAULT NULL,
  `emailAddress` varchar(255) DEFAULT NULL,
  `zone` varchar(255) DEFAULT NULL,
  `membership` text DEFAULT NULL,
  `soloParent` tinyint(4) DEFAULT 0,
  `pwd` tinyint(4) DEFAULT 0,
  `outOfSchoolYouth` tinyint(4) DEFAULT 0,
  `ofw` tinyint(4) DEFAULT 0,
  `waterLine` varchar(50) DEFAULT NULL,
  `toilet` varchar(50) DEFAULT NULL,
  `voter` tinyint(4) DEFAULT 0,
  `dateOfMarriage` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resident_data`
--

INSERT INTO `resident_data` (`photo`, `lastName`, `firstName`, `middleName`, `gender`, `civilStatus`, `dateOfBirth`, `age`, `address`, `livingWithParents`, `religion`, `educationalAttainment`, `employmentStatus`, `occupation`, `monthlyIncome`, `householdNumber`, `motherLastName`, `motherFirstName`, `motherMiddleName`, `motherPhone`, `fatherLastName`, `fatherFirstName`, `fatherMiddleName`, `fatherPhone`, `residentID`, `contactNumber`, `emailAddress`, `zone`, `membership`, `soloParent`, `pwd`, `outOfSchoolYouth`, `ofw`, `waterLine`, `toilet`, `voter`, `dateOfMarriage`) VALUES
('', 'Bolo', 'Jencent', 'Nebran', 'Male', 'Single', '2003-09-28', 21, 'Saripongpong, Lagonoy, Camarines Sur', 1, 'Roman Catholic', 'College', 'Student', 'N/A', 200.00, '7', 'Bolo', 'Marites', 'Nebran', '09876543211', 'Bolo', 'Frederick', 'Dela Rosa', 'N/A', 2025100, '0956746320', 'bolojencent14@gmail.com', 'Zone 3', '4Ps', 0, 0, 0, 0, 'Level 2 - Communal Faucet', 'Pour flush toilet w/septic tank', 1, '0000-00-00'),
('', 'Gavarra', 'Joris Jay', 'Lovete', 'Male', 'Single', '2000-04-10', 24, 'Saripongpong, Lagonoy, Camarines Sur', 1, 'Roman Catholic', 'College', 'Unemployed', 'N/A', 200.00, '6', 'Gavarra', 'Norie', 'Lovete', 'N/A', 'Gavarra', 'Tibo', 'Dadis', 'N/A', 2025101, '0956746320', 'jorisjay10@gmail.com', 'Zone 3', 'N/A', 0, 0, 0, 0, 'Level 2 - Communal Faucet', 'Pour flush toilet w/septic tank', 1, '0000-00-00'),
('', 'Bolo', 'Nilda', 'Dela Rosa', 'Female', 'Widowed', '1974-11-27', 50, 'Saripongpong, Lagonoy, Camarines Sur', 0, 'Roman Catholic', 'College', 'Unemployed', 'N/A', 1900.00, '1', 'Dela Rosa', 'Betty', 'Sample', 'N/A', 'Dela Rosa', 'unkown', 'unkown', 'NA', 2025102, '09123456789', 'nilda@gmail.com', 'Zone 5', 'N/A', 1, 0, 0, 0, 'Level 2 - Communal Faucet', 'Flush toilet w/septic tank', 1, '0000-00-00'),
('', 'Bolo', 'Sassy Nicole', 'Nebran', 'Female', 'Single', '2009-09-05', 15, 'Saripongpong, Lagonoy, Camarines Sur', 1, 'Roman Catholic', 'Highschool', 'Student', 'N/A', 50.00, '7', 'Bolo', 'Marites', 'Nebran', '0927476430', 'Bolo', 'Frederick', 'Dela Rosa', 'NA', 2025103, '09123456789', 'sassybolo@gmail.com', 'Zone 3', 'N/A', 0, 0, 0, 0, 'Level 1 - Gripo', 'Pour flush toilet w/septic tank', 0, '0000-00-00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resident_accounts`
--
ALTER TABLE `resident_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `resident_id` (`residentID`);

--
-- Indexes for table `resident_data`
--
ALTER TABLE `resident_data`
  ADD KEY `fk_resident_account` (`residentID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `resident_accounts`
--
ALTER TABLE `resident_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `resident_data`
--
ALTER TABLE `resident_data`
  ADD CONSTRAINT `fk_resident_account` FOREIGN KEY (`residentID`) REFERENCES `resident_accounts` (`residentID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
