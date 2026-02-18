-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 28, 2026 at 12:32 PM
-- Server version: 10.4.10-MariaDB
-- PHP Version: 7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `violation_reports`
--

DROP TABLE IF EXISTS `violation_reports`;
CREATE TABLE IF NOT EXISTS `violation_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_name` varchar(150) NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `grade_level` varchar(50) NOT NULL,
  `violation_type` varchar(50) NOT NULL,
  `severity` enum('minor','moderate','major') NOT NULL,
  `status` varchar(50) NOT NULL,
  `incident_date` date NOT NULL,
  `incident_time` time DEFAULT NULL,
  `description` text NOT NULL,
  `evidence_files` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`evidence_files`)),
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `violation_reports`
--

INSERT INTO `violation_reports` (`id`, `student_name`, `student_id`, `grade_level`, `violation_type`, `severity`, `status`, `incident_date`, `incident_time`, `description`, `evidence_files`, `submitted_at`) VALUES
(3, 'ethan', '0039499234', 'Grade 8', 'uniform', 'minor', 'Pending Review', '2026-01-02', '08:30:00', 'cxzc', NULL, '2026-01-28 20:30:59'),
(4, 'ethan', '0039499234', 'Grade 9', 'cheating', 'minor', 'Pending Review', '2026-01-08', '20:34:00', 'scx', '[\"uploads\\/evidence\\/1769603492_697a01a449bb3.png\"]', '2026-01-28 20:31:32');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
