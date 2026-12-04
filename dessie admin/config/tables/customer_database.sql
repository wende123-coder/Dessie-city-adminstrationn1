-- ============================================================
-- Customer database schema for Dessie City Administration
-- Run this script to create the required "customer" database
-- and all tables used by the contact/vacancy features.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `customer` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `customer`;

-- --------------------------------------------------------
-- Table: service2  (citizen contact-us messages)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `service2` (
  `id`       INT(10)      NOT NULL AUTO_INCREMENT,
  `fullname` VARCHAR(255) NOT NULL,
  `phone`    VARCHAR(30)  NOT NULL,
  `email`    VARCHAR(255) NOT NULL,
  `subject`  VARCHAR(255) NOT NULL DEFAULT '',
  `message`  TEXT         NOT NULL,
  `created_at` TIMESTAMP  NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: vacancy  (job/employment vacancy announcements)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `vacancy` (
  `id`             INT(10)      NOT NULL AUTO_INCREMENT,
  `typeofvacancy`  VARCHAR(255) NOT NULL,
  `needsofemploy`  VARCHAR(50)  NOT NULL,
  `Criteria`       TEXT         NOT NULL,
  `date`           DATE         NOT NULL,
  `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: list_of_scheduled  (client appointment scheduling)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `list_of_scheduled` (
  `id`         INT(10)      NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255) NOT NULL,
  `email`      VARCHAR(255) NOT NULL,
  `date`       DATE         NOT NULL,
  `time`       TIME         NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
