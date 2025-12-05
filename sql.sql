-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server Version:               8.0.30 - MySQL Community Server - GPL
-- Server Betriebssystem:        Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Exportiere Datenbank Struktur für lap_shop
CREATE DATABASE IF NOT EXISTS `lap_shop` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `lap_shop`;

-- Exportiere Struktur von Tabelle lap_shop.cartitems
CREATE TABLE IF NOT EXISTS `cartitems` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid` varchar(255) NOT NULL,
  `pid` int NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Exportiere Daten aus Tabelle lap_shop.cartitems: ~0 rows (ungefähr)

-- Exportiere Struktur von Tabelle lap_shop.orderitems
CREATE TABLE IF NOT EXISTS `orderitems` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `pid` int NOT NULL,
  `price` float NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Exportiere Daten aus Tabelle lap_shop.orderitems: ~12 rows (ungefähr)
INSERT INTO `orderitems` (`id`, `order_id`, `pid`, `price`, `quantity`) VALUES
	(1, 10, 2, 2.49, 2),
	(2, 10, 3, 14.99, 6),
	(3, 11, 2, 2.49, 2),
	(4, 11, 3, 14.99, 6),
	(5, 12, 2, 2.49, 2),
	(6, 12, 3, 14.99, 6),
	(7, 14, 1, 3.51, 4),
	(8, 16, 2, 2.49, 5),
	(9, 18, 3, 14.99, 4),
	(10, 19, 2, 2.49, 20),
	(11, 20, 3, 14.99, 3),
	(12, 20, 9, 4.99, 2);

-- Exportiere Struktur von Tabelle lap_shop.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid` varchar(255) NOT NULL,
  `is_paid` tinyint NOT NULL DEFAULT '0',
  `ordered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Exportiere Daten aus Tabelle lap_shop.orders: ~8 rows (ungefähr)
INSERT INTO `orders` (`id`, `uid`, `is_paid`, `ordered_at`) VALUES
	(10, '68415ba8ea371', 0, '2025-04-25 09:36:42'),
	(11, '68415ba8ea371', 1, '2025-04-25 09:48:25'),
	(12, '68415ba8ea371', 1, '2025-04-25 09:54:59'),
	(14, '68415ba8ea371', 1, '2025-04-25 09:56:19'),
	(16, '68415ba8ea371', 0, '2025-06-25 09:57:24'),
	(18, '68415ba8ea371', 1, '2025-06-25 09:59:02'),
	(19, '68415ba8ea371', 1, '2025-07-09 09:58:04'),
	(20, '68415ba8ea371', 1, '2025-07-09 10:01:36');

-- Exportiere Struktur von Tabelle lap_shop.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` float NOT NULL,
  `active` tinyint NOT NULL DEFAULT '1',
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Exportiere Daten aus Tabelle lap_shop.products: ~4 rows (ungefähr)
INSERT INTO `products` (`id`, `name`, `description`, `image`, `price`, `active`, `added_at`, `updated_at`) VALUES
	(1, 'Apfel', 'Die besten und frischesten Äpfel aus der Region', 'apfel.jpg', 3.51, 1, '2025-06-05 09:47:46', '2025-06-11 11:36:54'),
	(2, 'Avocados', 'Frisch aus dem Süden eingeflogen', 'avocado.jpg', 2.49, 1, '2025-06-05 09:48:30', '2025-06-11 09:46:29'),
	(3, 'Kaffee', 'Frisch gemahlen aus den besten Bohnen Afrikas', 'kaffee.jpg', 14.99, 1, '2025-06-05 09:49:04', '2025-06-11 11:36:57'),
	(9, 'Kirsche', 'Super geile Kirschen', 'kirsche.jpg', 4.99, 1, '2025-06-12 07:24:22', NULL),
	(10, 'Tomate', 'Rote Tomaten', 'tomaten.jpg', 1.99, 0, '2025-06-12 07:25:12', NULL);

-- Exportiere Struktur von Tabelle lap_shop.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` int NOT NULL DEFAULT '1',
  `reg_since` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `delivery_address` text,
  `billing_address` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uid` (`uid`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Exportiere Daten aus Tabelle lap_shop.users: ~1 rows (ungefähr)
INSERT INTO `users` (`id`, `uid`, `username`, `email`, `password`, `role`, `reg_since`, `delivery_address`, `billing_address`) VALUES
	(1, '68415ba8ea371', 'admin', 'admin@admin.at', '$2y$12$6lBMn9/GE6fkVEHwSTguP.p.fj2s1elE95KEz5Un86I2xGnS/cVxO', 7, '2025-06-05 08:56:08', 'Musterstraße 84, 1111 Musterhausen', 'Musterstraße 84, 1111 Musterhausen');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
