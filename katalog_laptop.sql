-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 19, 2025 at 09:56 AM
-- Server version: 9.1.0
-- PHP Version: 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `katalog_laptop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `token`, `fullname`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$RBmrdFVdulSusXRSI4YKJ.MEedJr7EYrUbuY5.x2rQcShbBpBLnSq', 'f74bdd841392131cfff8c6fa0d7d61548beadc7d515a3b26dbd1a7d4dde157e9', 'Administrator', '2025-11-19 02:07:03', '2025-11-18 20:00:45');

-- --------------------------------------------------------

--
-- Table structure for table `api_keys`
--

DROP TABLE IF EXISTS `api_keys`;
CREATE TABLE IF NOT EXISTS `api_keys` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` char(64) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `api_keys`
--

INSERT INTO `api_keys` (`id`, `key`, `description`, `is_active`, `created_at`, `expires_at`) VALUES
(1, 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 'Default dev key', 1, '2025-11-19 02:07:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `first_name`, `last_name`, `email`, `message`, `created_at`) VALUES
(1, 'Syawal', 'Hakim', 'syawal@example.com', 'Halo bang, saya ada masalah sama laptop saya.', '2025-11-19 04:07:57');

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

DROP TABLE IF EXISTS `laptops`;
CREATE TABLE IF NOT EXISTS `laptops` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `brand` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `harga` bigint UNSIGNED DEFAULT '0',
  `spesifikasi` text COLLATE utf8mb4_general_ci,
  `gambar` varchar(512) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `nama`, `brand`, `kategori`, `harga`, `spesifikasi`, `gambar`, `created_at`, `updated_at`) VALUES
(2, 'Dell XPS 13', NULL, 'slim', 18500000, 'Intel i7, Intel Iris Xe, 16GB RAM, 512GB SSD', '/images/dell_xps13.jpg', '2025-11-19 02:07:03', NULL),
(3, 'Lenovo ThinkPad T14s', NULL, 'working', 20000000, 'Intel i5, 16GB RAM, 512GB SSD, Fingerprint', '/images/thinkpad_t14s.jpg', '2025-11-19 02:07:03', NULL),
(4, 'ROG Strix G15', NULL, 'gaming', 22000000, 'Ryzen 7, RTX 3060, 16GB RAM, 512GB SSD', '/images/rog_strix_g15.jpg', '2025-11-19 02:10:20', NULL),
(5, 'Dell XPS 13', NULL, 'slim', 18500000, 'Intel i7, Intel Iris Xe, 16GB RAM, 512GB SSD', '/images/dell_xps13.jpg', '2025-11-19 02:10:20', NULL),
(6, 'Lenovo ThinkPad T14s', NULL, 'working', 20000000, 'Intel i5, 16GB RAM, 512GB SSD, Fingerprint', '/images/thinkpad_t14s.jpg', '2025-11-19 02:10:20', NULL),
(7, 'Acer Nitro 17', NULL, 'gaming', 18000000, 'Ryzen 7, RTX 4060, 16GB RAM', '', '2025-11-18 20:05:49', '2025-11-18 20:05:49'),
(8, 'Acer Nitro 17', NULL, 'Gaming', 18000000, 'Ryzen 7, RTX 4060, 16GB RAM', '', '2025-11-18 20:24:02', '2025-11-18 20:24:02'),
(9, 'Acer Nitro 17', NULL, 'Gaming', 18000000, 'Ryzen 7, RTX 4060, 16GB RAM', '', '2025-11-18 20:51:48', '2025-11-18 20:51:48'),
(10, 'Asus TUF A15', 'Asus', 'gaming', 15000000, 'Ryzen 5, RTX 3050, 16GB RAM', '/images/tuf_a15.jpg', '2025-11-18 20:52:27', '2025-11-18 20:52:27');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
