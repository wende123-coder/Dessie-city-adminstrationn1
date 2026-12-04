-- ============================================================
-- Dessie City Administration - Customer/Public Database Schema
-- Database: customer
-- Last updated: December 2026
-- ============================================================
-- This database stores public-facing data:
-- contact submissions, vacancy listings, scheduled appointments

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Create the database if it doesn't exist
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `customer` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `customer`;

-- --------------------------------------------------------
-- Table: service2
-- Contact form submissions from the public website
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `service2` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: vacancy
-- Vacancy announcements posted by admin
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `vacancy` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `typeofvacancy` varchar(255) NOT NULL,
  `needsofemploy` int(10) NOT NULL,
  `Criteria` text NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: list_of_scheduled
-- Scheduled appointments/client meetings
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `list_of_scheduled` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
