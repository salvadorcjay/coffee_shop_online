-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 11:55 PM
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
-- Database: `coffee_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nickname` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `contact_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `username`, `nickname`, `password`, `profile_pic`, `email`, `created_at`, `contact_number`, `address`) VALUES
(1, 'CJ SALVADOR', 'CJ', '$2y$10$tgmjTSQ9iYBI8ixssZLnMuzi6cnuG1RaOg1mGBNdHSDHHJi6hwaL2\r\n', 'default.png', 'salvadorcjay18@gmail.com', '2026-04-11 07:24:13', '09927178123', 'Sison Pangasinan'),
(2, 'admin', 'admin karl', 'Karl Dias', 'default.png', 'karldias@gmail', '2026-04-11 11:18:07', '09925071506', 'Sison Pangasinan'),
(5, 'sheila mae', 'sheila', 'sheila', 'default.png', 'sheilamaesalvador42@gmail.com', '2026-04-11 11:20:00', '09925071506', 'Sison Pangasinan'),
(7, 'James', 'james', '$2y$10$jMUsk0TzM5hnFSAI3wL0nuoxOwTtzKJEyG9Kgp3s4mtDczO.UNoHi', 'default.png', 'James@gmail.com', '2026-04-11 11:30:40', '09925071506', 'Sison Pangasinan'),
(8, 'cjay123', 'jayc', '$2y$10$Fgm1MhNzxGnXx6JoST4.J.2fjOa7lkfU0RqQQ/qVIwJo3Y5QeUrY2', 'default.png', 'cjay@gmail.com', '2026-04-11 11:31:19', '09925071506', 'Sison Pangasinan'),
(9, 'Anna Jungco', 'anna', '$2y$10$AhlJtA1uB0.nHqoGF.yvy.TGsMrQNqymp/mQBU5YJNEMNsAoW2eEy', 'default.png', 'annajungco@gmail.com', '2026-04-13 03:03:02', '09925071506', 'Sison Pangasinan'),
(12, 'Lance', 'lance', '$2y$10$ef2LX0nxJWW708155QJWfOZYv/cR65oNrMr3DLQ5XtnHDKPHLLFXG', 'default.png', 'Lance@gmail.com', '2026-04-13 11:23:18', '09925071506', 'Sison Pangasinan'),
(13, 'Ashley Nicolas', 'Ash', '$2y$10$Oeo/QTHHn26ycI720jQPC.PM3GyHTfjQIsiWLbCH.ebHHvJ6/M8Wm', 'default.png', 'ashleynicolas@gmail', '2026-04-13 13:40:05', '09925071506', 'Sison Pangasinan'),
(14, 'Carl James', 'carl', '$2y$10$RPiRSn8DPQz0OEaPiBbcQeaU6y0CE115SH6I3xvGTVOD./pqjzXGK', 'default.png', 'cjaysalvador@gmail.com', '2026-04-14 03:28:59', '09925071506', 'Sison Pangasinan'),
(15, 'justine', 'jus', '$2y$10$E5imFC0TlUcW5O68KENcvuF1soz6D9CeUDD1xJ0niYnwfaMJm.azC', 'default.png', 'justine@gmail.com', '2026-04-14 03:32:30', '09925071506', 'Sison Pangasinan'),
(17, 'christian', 'chris', '$2y$10$u609g4Rm7GXNUPfhfhWKDeY1Aae6Ftsabh3DjHsIOEDZN.vCcs5Xu', 'default.png', 'christian@gmail.com', '2026-04-14 07:31:46', '09925071506', 'Sison Pangasinan'),
(19, 'justine', 'Jus', '$2y$10$zOCCQVVc4B58ec9nzHFhruvSdwBNfSUHEAAZBBbCTEIpvxi/CwBXi', 'default.png', 'email@gmail', '2026-04-14 22:00:50', '09925071506', 'Sison Pangasinan'),
(20, 'CJSalvador', 'cm', '$2y$10$LijCOe/je3lnTfZA02MEF.gEj7xkCtdKgGzJ.OYK5zLLrGW07Q2IS', 'cjay.jpg', 'salvadorcjay18@gmail.com', '2026-04-14 22:55:03', '09925071506', 'Sison Pangasinan'),
(21, 'CJSalvador', 'CEEJAY', '$2y$10$uKXlN4mXIvP91SXTPN4bweSXCJ7kNwtx5ILI1SDx7tTuuNErBo9ri', 'cjay.jpg', 'salvadorcjay18@gmail.com', '2026-04-18 00:38:38', '09925071506', 'Sison Pangasinan'),
(22, 'CJSalvador', 'CJ', '$2y$10$nnTcWz94qMZyMhOQ.rk9oOe0Fq6I7UR0td79AgWpFSz3kYqIab8XG', 'cjay.jpg', 'salvadorcjay18@gmail.com', '2026-04-18 00:40:52', '09925071506', 'Sison Pangasinan'),
(23, 'CJSalvador', 'Cjay', '$2y$10$kVxfyKhmj.o.pBYcWxOtCerJoS10l39fkrsYBMkktvIjtCcHF3wm.', 'cjay.jpg', 'salvadorcjay18@gmail.com', '2026-04-18 00:42:09', '09925071506', 'Sison Pangasinan'),
(24, 'Clark Smith', 'clark', '$2y$10$3.ikdalQ0WfwpBrdwH0KieWXHHy3MW.NpwfQzvVV.SYHrJOCqh/9W', 'Clark Smith_1776654792.jpg', 'smith@gmail', '2026-04-20 03:13:13', '09925071506', 'SISON'),
(25, 'Justine Balajadia', 'justine bb', '$2y$10$GbOdLI3vK9bFR7e2JyC9feNe9LxSpVrndx.fVHIy2FjGnbxBTW/vy', 'Justine Balajadia_1776897752.jpg', 'justinebalajadia@gmail', '2026-04-22 22:42:32', '0991881560', 'manila lang ako'),
(26, 'cjaysalvador', 'CJay', '$2y$10$E/cjiAN25gMurlXo8uavxu3LP9glcq8Nk3p7r/aY89fH0SJpr/z2u', '1777986989_Polish_20260422_115909897.jpg', 'email@gmail', '2026-04-27 05:25:38', '09919116010', 'ASAN NORTE SISON PANGASINAN '),
(27, 'JaySum', 'samjay lng', '$2y$10$yz4Btz4Q7glEln9gbEv/BOItxQr5m1qhLobWNBq1SxcLsOg6ex7QO', 'default.png', 'jaysum@gmail.com', '2026-05-02 23:53:12', '0978125567', 'la union'),
(28, 'JaySum', 'sumlng', '$2y$10$ZTjkGjbrdCAReUW5UCu36uTdXI45CGrBL3.EgGeGuxXcfDIlj189G', 'default.png', 'jaysum@gmail.com', '2026-05-02 23:53:13', '09353738363', 'sa tabi ng dagat '),
(29, 'JaySum', '09722681904', '$2y$10$hhah6AWPixgtqtlRqyBCFOkbT2AGYnHu//C731C/EBqGzGwVmmDPC', 'default.png', 'jaysum@gmail.com', '2026-05-02 23:53:13', '094747494842', 'sa ilalim ng buwan'),
(30, 'JaySum', '09262327256', '$2y$10$Aos/ks9hyg.PKGq0VNX5SuQ3wAYEj5iAz4sjEgvO4FN6TQrkQif6C', 'default.png', 'jaysum@gmail.com', '2026-05-02 23:53:13', '98234567123', 'sa tabi mo'),
(31, 'JaySum', 'okay lng ako', '$2y$10$6pvhSPx0QjFhM.GC5MWviup2CZ4SZuRu4t2n3q7N0Eqdt/A1xUaHm', 'default.png', 'jaysum@gmail.com', '2026-05-02 23:53:13', '09241697563', 'puwede ba sa inyo'),
(32, 'Sum Jay', 'Sum jay', '$2y$10$n4ZkENSaKe.DCjYSdXW1s.xTKQdKT0YDm5.qC6aEC2bREP4L7dVwS', '1777985988_Iced Matcha Latte.png', 'sumjay@gmail', '2026-05-02 23:54:15', '09925071506', ' Sison, Pangasinan'),
(33, 'CJ SALVADOR', NULL, '$2y$10$xdQ6JmrJdRoaRQeluiuC9OXSkPkfIElzJMUQfxbpWVtvmcA9jy/VO', 'CJ SALVADOR_1778014111.jpg', 'salvadorcjay18@gmail.com', '2026-05-05 20:48:31', NULL, NULL),
(34, 'Kian Lian', NULL, '$2y$10$G4UAtFKNxmjkLo4nHx54v.OB8SiprCjOtcNtoeZew0jELXyuNngdS', 'Kian Lian_1778014267.jpg', 'kianlian@gmail', '2026-05-05 20:51:07', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `items` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `order_date` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `items`, `total_amount`, `contact`, `address`, `payment_method`, `status`, `order_date`, `is_read`) VALUES
(1, NULL, 'Tuna Sandwich', 135.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-13 18:59:37', 0),
(2, 12, 'Strawberry Frappe', 160.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-13 20:17:06', 0),
(3, 8, 'Ham&Cheese Sandwich', 140.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-13 20:17:32', 0),
(4, 9, 'Chocolate Chip Cookie, PREFIX NOTAION, Ham&Cheese Sandwich', 353.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-13 20:28:13', 0),
(5, 9, 'Strawberry Frappe', 160.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-13 20:28:24', 0),
(6, 1, 'Tuna Sandwich, Chocolate Chip Cookie, Ham&Cheese Sandwich', 365.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-13 20:54:43', 0),
(7, 13, 'Espresso ', 75.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-13 21:40:35', 1),
(8, 13, 'Chocolate Croissant', 95.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-14 07:08:17', 1),
(9, 13, 'Tuna Sandwich, PREFIX NOTAION', 258.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-14 07:17:55', 1),
(10, 13, 'Strawberry Frappe', 160.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-14 07:55:41', 1),
(11, 13, 'Strawberry Frappe, Cookies & Cream ', 320.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-14 08:09:09', 1),
(12, 13, 'Chocolate Chip Cookie', 90.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-04-14 08:10:47', 1),
(13, 13, 'Caramel Macchiato', 180.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-04-14 08:11:26', 1),
(14, 15, 'Pain au Chocolat, Wintermelon Milk Tea, Chocolate Chip Cookie', 372.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-14 11:33:45', 0),
(15, 15, 'Tuna Sandwich', 135.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-14 11:35:23', 0),
(16, 17, 'Irish Coffee, Affogato', 350.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-14 15:35:02', 0),
(17, 20, 'Cookies & Cream , Chocolate Chip Cookie', 250.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-15 06:55:49', 1),
(18, 20, ' Iced Matcha Latte', 120.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-16 07:02:01', 1),
(19, 20, 'Pain au Chocolat', 137.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-17 09:20:12', 1),
(20, 20, 'Affogato (Small), Affogato (Medium), Pain au Chocolat (Large)', 437.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-17 10:08:17', 1),
(21, 20, 'Pain au Chocolat', 137.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-17 10:40:11', 1),
(22, 20, 'Affogato (Large)', 180.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-17 10:40:49', 1),
(23, 20, 'Iced Coffee (Small)', 150.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-04-17 10:41:03', 1),
(24, 20, 'Iced Coffee (Small)', 150.00, 'No Contact', 'No Address', 'COD', 'PENDING', '2026-04-17 10:56:39', 1),
(25, 20, 'Affogato (Large)', 180.00, 'No Contact', 'No Address', 'Landbank App', 'PENDING', '2026-04-17 10:56:56', 1),
(26, 20, 'Iced Coffee (Small)', 150.00, 'No Contact', 'No Address', 'GCash', 'PENDING', '2026-04-17 10:58:20', 1),
(27, 20, 'Strawberry Frappe (Small)', 160.00, 'No Contact', 'No Address', 'Cash', 'PENDING', '2026-04-17 11:03:18', 1),
(28, 20, 'Irish Coffee (Small)', 200.00, 'No Contact', 'No Address', 'COD', 'PENDING', '2026-04-17 11:20:33', 1),
(29, 20, 'Pain au Chocolat', 137.00, 'No Contact', 'No Address', 'Landbank App', 'PENDING', '2026-04-17 11:27:59', 1),
(30, 20, 'Irish Coffee (Small)', 200.00, 'No Contact', 'No Address', 'Cash', 'Pending', '2026-04-17 11:29:40', 1),
(31, 20, 'Affogato (Small)', 150.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-17 11:30:04', 1),
(32, 20, 'Affogato (Small)', 150.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-17 11:34:16', 1),
(33, 20, 'Chocolate Chip Cookie', 90.00, 'No Contact', 'No Address', 'GCash', 'Completed', '2026-04-17 11:40:44', 1),
(34, 20, 'Iced Coffee (Large), Affogato (Medium), Tuna Sandwich, Pain au Chocolat, Ube Latte (Large)', 762.00, 'No Contact', 'No Address', 'Union Bank Online', 'Completed', '2026-04-17 11:44:51', 1),
(35, 20, 'Iced Coffee (Large, 75% Sugar)', 180.00, 'No Contact', 'No Address', 'Landbank App', 'Completed', '2026-04-17 16:18:18', 1),
(36, 20, 'Affogato (Small, 100% Sugar), Iced Coffee (Large, 100% Sugar), Pain au Chocolat, Irish Coffee (Small, 100% Sugar),  Iced Matcha Latte (Small, 100% Sugar), Caramel Macchiato (Small, 100% Sugar), Caramel Macchiato (Medium, 100% Sugar)', 1162.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-17 16:32:04', 1),
(37, 20, 'Tuna Sandwich', 135.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-17 17:00:02', 1),
(38, 20, 'Affogato (Large, 50% Sugar)', 180.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-17 17:00:50', 1),
(39, 13, 'Iced Coffee (Small, 100% Sugar)', 150.00, 'No Contact', 'No Address', 'BDO Online', 'Completed', '2026-04-17 17:11:20', 1),
(40, 13, 'Iced Coffee (Small, 100% Sugar)', 150.00, 'No Contact', 'No Address', 'COD', 'Pending', '2026-04-17 17:21:01', 1),
(41, 20, 'Iced Coffee (Small, 100% Sugar)', 150.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-20 09:36:39', 1),
(42, 20, 'Affogato (Large, 100% Sugar)', 180.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-20 09:48:46', 1),
(43, 13, 'Iced Coffee (Small, 100% Sugar), Iced Coffee (Small, 100% Sugar)', 300.00, 'No Contact', 'No Address', 'GCash', 'Pending', '2026-04-20 09:56:02', 1),
(44, 13, 'Iced Coffee (Small, 100% Sugar)', 150.00, 'No Contact', 'No Address', 'COD', 'Pending', '2026-04-20 09:57:01', 1),
(45, 13, 'Affogato (Small, 100% Sugar)', 150.00, 'No Contact', 'No Address', 'COD', 'Pending', '2026-04-20 10:11:05', 1),
(46, 13, 'Affogato (Small, 100% Sugar)', 150.00, 'No Contact', 'No Address', 'COD', 'Preparing', '2026-04-20 10:11:09', 1),
(47, 20, 'Pain au Chocolat', 137.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-04-21 08:22:37', 1),
(48, 20, 'Wintermelon Milk Tea (Large, 100% Sugar)', 175.00, 'No Contact', 'No Address', 'GCash', 'Completed', '2026-04-21 08:42:14', 1),
(49, 20, 'Iced Coffee [Small | 50%], Espresso  [Large | 50%], Cappuccino  [Small | 100%]', 335.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-04-21 08:52:03', 1),
(50, 24, 'Espresso  [Small | 100%], Chocolate Croissant', 170.00, 'No Contact', 'No Address', 'Metrobank App', 'Completed', '2026-04-21 12:04:25', 1),
(51, 24, 'Wintermelon Milk Tea [Small | 100%]', 145.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 12:10:46', 1),
(52, 24, 'Cappuccino  [Small | 100%]', 80.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 12:21:43', 1),
(53, 24, 'Americano  [Small | 100%]', 110.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-04-21 12:30:16', 1),
(54, 20, 'Ube Latte [Small | 100%]', 115.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 12:45:19', 1),
(55, 24, 'Cookies & Cream  [Medium | 50%]', 175.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 12:51:12', 1),
(56, 13, 'Ham&Cheese Sandwich, Strawberry Frappe [Small | 100%]', 300.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 12:56:50', 1),
(57, 24, 'Ube Latte [Small | 100%]', 115.00, 'No Contact', 'No Address', 'Cash', 'Completed', '2026-04-21 13:02:41', 1),
(58, 24, ' Iced Matcha Latte [Medium | 100%]', 135.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 13:12:06', 1),
(59, 24, 'Iced Coffee [Small | 100%]', 150.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 13:18:43', 1),
(60, 24, 'Caramel Macchiato [Small | 100%]', 180.00, 'No Contact', 'No Address', 'Union Bank Online', 'Completed', '2026-04-21 13:44:02', 1),
(61, 20, 'Irish Coffee [Large | 0%]', 230.00, 'No Contact', 'No Address', 'BDO Online', 'Completed', '2026-04-21 13:52:56', 1),
(62, 20, 'Americano  [Medium | 75%]', 125.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 14:00:38', 1),
(63, 20, 'Ube Latte [Small | 100%]', 115.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-21 14:06:30', 1),
(64, 25, 'Iced Coffee [Small | 100%]', 150.00, 'No Contact', 'No Address', 'Landbank App', 'Completed', '2026-04-23 06:43:36', 1),
(65, 25, 'Tuna Sandwich', 135.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-23 07:29:34', 1),
(66, 26, 'Affogato [Small | 100%]', 150.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-04-27 13:28:38', 1),
(67, 26, 'Iced Coffee [Large | 50%]', 180.00, 'No Contact', 'No Address', 'BDO Online', 'Pending', '2026-05-02 09:52:18', 1),
(68, 26, 'Lungo [Large | 25%]', 155.00, 'No Contact', 'No Address', 'Cash', 'Preparing', '2026-05-02 11:09:13', 1),
(69, 32, 'Lemongrass Tea [Small | 100%]', 146.00, 'No Contact', 'No Address', 'COD', 'Completed', '2026-05-03 08:24:21', 1),
(70, 32, 'Oolong Tea (Small, 100%), Oolong Tea (Small, 100%)', 246.00, 'No Contact', 'No Address', 'Maya', 'Preparing', '2026-05-03 08:56:03', 1),
(71, 32, 'Oolong Tea (S, 100%), Lemon Iced Tea (S, 100%)', 233.00, '09919117010', 'asan norte', 'Cash on Delivery', 'Completed', '2026-05-03 09:44:50', 1),
(72, 26, 'Lemongrass Tea (S, 100% Sugar), Oolong Tea (S, 100% Sugar)', 269.00, '09282828765', 'Asan Nortek Gitna na ng Daan', 'Cash on Delivery', 'Preparing', '2026-05-03 10:05:41', 1),
(73, 32, 'Thai Milk Tea (L, 100% Sugar)', 148.00, '', '', 'Cash on Delivery', 'Pending', '2026-05-03 10:18:12', 1),
(74, 32, 'Honey Citron Tea (S, 100% Sugar)', 135.00, '', '', 'GCash', 'Pending', '2026-05-03 10:18:31', 1),
(75, 32, 'Lemongrass Tea (S), Ristretto (S)', 256.00, '098765432', 'asan sur', 'Maya', 'Pending', '2026-05-03 10:22:48', 1),
(76, 32, 'Peach Iced Tea (M, 50% Sugar)', 160.00, '09925071506', 'asdghjkl', 'Maya', 'Pending', '2026-05-03 10:29:22', 1),
(77, 32, 'Tuna Sandwich (S, 100% Sugar), Tuna Sandwich (S, 100% Sugar), Tuna Sandwich (S, 100% Sugar)', 405.00, '09925071506', 'weruio', 'Cash on Delivery', 'Pending', '2026-05-03 10:52:02', 1),
(78, 32, 'Lemongrass Tea (M, 50% Sugar)', 161.00, '09925071506', '2345678', 'Cash on Delivery', 'Preparing', '2026-05-03 10:54:54', 1),
(79, 32, 'Lemongrass Tea (S | Sugar: 0%)', 146.00, '09925071506', ' Sison, Pangasinan', 'Cash on Delivery', 'Pending', '2026-05-05 21:19:27', 1),
(80, 32, 'Lemongrass Tea (S | 0% Sugar), Peach Iced Tea (S | 25% Sugar), Peach Iced Tea (L | 25% Sugar)', 466.00, '09925071506', ' Sison, Pangasinan', 'Cash on Delivery', 'Pending', '2026-05-05 21:29:15', 1),
(81, 32, 'Chocolate Chip Cookie (Not Warmed | + Extra Syrup)', 90.00, '09925071506', ' Sison, Pangasinan', 'Cash on Delivery', 'Pending', '2026-05-05 21:37:32', 1),
(82, 32, 'Jasmine Milk Tea (M | 50% Sugar)', 105.00, '09925071506', ' Sison, Pangasinan', 'Cash on Delivery', 'Pending', '2026-05-05 21:43:47', 1),
(83, 32, 'Chocolate Croissant (Not Warmed)', 95.00, '09925071506', ' Sison, Pangasinan', 'Maya', 'Pending', '2026-05-05 21:52:10', 1),
(84, 32, 'Peach Iced Tea (M | 50% Sugar)', 160.00, '09925071506', ' Sison, Pangasinan', 'UnionBank App', 'Completed', '2026-05-05 21:52:38', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `description`, `image`, `created_at`) VALUES
(1, 'Americano ', 110.00, 'coffee', '“A smooth, classic coffee made by diluting rich espresso with hot water bold yet easy to sip, with a clean finish.”', 'images/Americano.png', '2026-04-11 22:45:01'),
(2, 'Chocolate Croissant', 95.00, 'pastries', '\"Flaky, golden layers wrapped around rich melted chocolate crispy outside, melt in your mouth inside. A sweet indulgence that pairs perfectly with your favorite coffee.\"', 'images/Chocolate Croissant.png', '2026-04-11 22:53:22'),
(3, 'Cappuccino ', 80.00, 'coffee', '\"A bold espresso softened by silky steamed milk and crowned with velvety foam. Smooth, balanced, and comforting your classic coffee delight.\"', 'images/Cappuccino.png', '2026-04-11 22:54:44'),
(4, 'Espresso ', 75.00, 'coffee', '“A bold Italian classic rich, concentrated coffee topped with silky crema. Small in size, big in flavor.”', 'images/Espresso.png', '2026-04-11 22:56:16'),
(5, 'Ube Latte', 115.00, 'tea', '“A creamy fusion of espresso and purple yam, with subtle notes of vanilla and coconut. Vibrant, sweet, and uniquely Filipino.”', 'images/Ube Latte (Layered Iced Drink).png', '2026-04-11 22:57:09'),
(6, ' Iced Matcha Latte', 120.00, 'tea', '“A creamy fusion of espresso and purple yam, with subtle notes of vanilla and coconut. Vibrant, sweet, and uniquely Filipino.”', 'images/Matcha Latte.png', '2026-04-11 23:00:34'),
(7, 'Caramel Macchiato', 180.00, 'coffee', '“Smooth espresso layered with steamed milk and vanilla, finished with golden caramel drizzle. Sweet comfort in every sip.”', 'images/Caramel Macchiato.png', '2026-04-11 23:43:34'),
(8, 'Cookies & Cream ', 160.00, 'tea', '“A decadent blend of cookies and milk, topped with whipped cream and cookie crumbles. Dessert in a cup.”', 'images/Cookies & Cream Frappe.png', '2026-04-11 23:49:11'),
(9, 'Wintermelon Milk Tea', 145.00, 'tea', '“Refreshing milk tea infused with the mellow sweetness of wintermelon syrup. Light, caramel-like flavor with chewy pearls.”', 'images/Wintermelon Milk Tea.png', '2026-04-11 23:54:03'),
(10, 'Strawberry Frappe', 160.00, 'tea', '“A frosty blend of strawberries, milk, and ice, crowned with whipped cream and strawberry drizzle. Sweet, fruity, and refreshing.”', 'images/Strawberry Frappe.png', '2026-04-12 00:25:30'),
(11, 'Ham&Cheese Sandwich', 140.00, 'pastries', '“A hearty classic savory ham layered with melted cheese in soft bread, toasted to golden perfection.”', 'images/Ham & Cheese Sandwich.png', '2026-04-12 00:27:34'),
(12, 'Chocolate Chip Cookie', 90.00, 'pastries', '“Freshly baked, chewy and crisp, loaded with gooey chocolate chips for the ultimate sweet treat.”', 'images/Chocolate Chip Cookie.png', '2026-04-12 01:07:21'),
(13, 'Tuna Sandwich', 135.00, 'pastries', '“Creamy tuna salad with crisp veggies, served in soft bread for a light yet satisfying bite.”', 'images/Tuna Sandwich.png', '2026-04-12 01:12:52'),
(14, 'Irish Coffee', 200.00, 'coffee', '“Bold espresso blended with Irish cream and topped with frothy milk—smooth, rich, and indulgent.”', 'images/Irish Coffee.png', '2026-04-13 02:53:57'),
(15, 'Pain au Chocolat', 137.00, 'pastries', '“Flaky French pastry filled with rich dark chocolate crispy outside, melt iny our mouth inside.”', 'images/Pain au Chocolat.png', '2026-04-13 13:02:20'),
(16, 'Affogato', 150.00, 'coffee', '“A scoop of vanilla ice cream drowned in hot espresso sweet, creamy, and bold all at once.”', 'images/69ddb62f6dee5_Affogato.png', '2026-04-14 03:36:15'),
(17, 'Iced Coffee', 150.00, 'coffee', '“Chilled, refreshing coffee poured over ice smooth, energizing, and perfect for any time of day.”', 'images/69ddeea0b9867_Iced Coffee.png', '2026-04-14 07:37:04'),
(18, 'Caffè Latte', 160.00, 'coffee', '\"A smooth blend of bold espresso and steamed milk, topped with a silky layer of creamy foam. Comforting, balanced, and perfect any time of day. \"', 'images/69f55e2d30160_Copilot_20260502_101334.png', '2026-05-02 02:15:09'),
(19, 'Mocha', 170.00, 'coffee', '\"A luscious blend of bold espresso, velvety steamed milk, and rich chocolate syrup, topped with whipped cream and a drizzle of chocolate sauce. A sweet, indulgent favorite for coffee lovers. \"', 'images/69f55ec582c1d_Copilot_20260502_101706.png', '2026-05-02 02:17:41'),
(20, 'Macchiato', 150.00, 'coffee', '\"A bold shot of espresso marked with a touch of frothy milk strong, smooth, and elegantly simple. Perfect for those who love pure coffee flavor with a creamy finish.\"', 'images/69f55f68648b1_Copilot_20260502_102011.png', '2026-05-02 02:20:24'),
(21, 'Flat White', 160.00, 'coffee', '\"A velvety blend of rich espresso and steamed milk, finished with a thin layer of microfoam. Smooth, balanced, and crafted for those who love a creamy texture with bold coffee flavor.\"', 'images/69f55fa34191a_Copilot_20260502_102043.png', '2026-05-02 02:21:23'),
(22, 'Frappuccino', 140.00, 'coffee', '\" A rich blend of coffee, milk, and ice topped with whipped cream and chocolate drizzle for a cool, creamy treat.\"', 'images/1.png', '2026-05-02 02:36:45'),
(23, 'Cortado', 120.00, 'coffee', '\"A smooth balance of espresso and steamed milk served in a small glass for a rich, velvety taste.\"', 'images/69f5669299275_Copilot_20260502_105014.png', '2026-05-02 02:50:58'),
(24, 'Ristretto', 110.00, 'coffee', '\"A short, intense espresso shot with a rich crema and bold flavor.\"', 'images/69f566e01bae3_Copilot_20260502_105143.png', '2026-05-02 02:52:16'),
(25, 'Café au Lait', 129.99, 'coffee', '\"A smooth blend of freshly brewed coffee and steamed milk, served in a cozy cup.\"', 'images/69f5679303b6e_Copilot_20260502_105505.png', '2026-05-02 02:55:15'),
(26, 'Red Eye Coffee', 140.00, 'coffee', '\"A bold cup of brewed coffee with an added espresso shot for an extra boost of energy.\"', 'images/69f568809b169_Copilot_20260502_105902.png', '2026-05-02 02:59:12'),
(27, 'Breve', 145.00, 'coffee', '\"A smooth espresso blended with steamed half‑and‑half for a rich, velvety flavor and creamy finish.\"', 'images/69f5696f2deb5_Copilot_20260502_110215.png', '2026-05-02 03:03:11'),
(28, 'Lungo', 125.00, 'coffee', '\"A long espresso shot with a smooth, rich flavor and a light crema finish.\"', 'images/69f569e0bfb1f_Copilot_20260502_110422.png', '2026-05-02 03:05:04'),
(29, 'Lungo', 125.00, 'coffee', '\"A long espresso shot with a smooth, rich flavor and a light crema finish.\"', 'images/69f56ae028ed0_Copilot_20260502_110422.png', '2026-05-02 03:09:20'),
(30, 'Taro Frappe', 130.00, 'tea', '\"A creamy taro blend topped with whipped cream and purple drizzle for a smooth, refreshing treat.\"', 'images/69f56df8f0c49_Copilot_20260502_112125.png', '2026-05-02 03:22:32'),
(31, 'Mango Smoothie', 124.99, 'tea', '\"A refreshing blend of ripe mangoes and ice, perfectly smooth and naturally sweet.\"', 'images/69f56e6ec0154_Copilot_20260502_112401.png', '2026-05-02 03:24:30'),
(32, 'Green Tea', 120.00, 'tea', '\"A soothing cup of hot green tea with a delicate aroma and a clean, refreshing finish.\"', 'images/69f56eabe7bb6_Copilot_20260502_112455.png', '2026-05-02 03:25:31'),
(33, 'Earl Grey Tea ', 130.00, 'tea', '\"A fragrant black tea infused with bergamot, served with a slice of lemon for a refreshing citrus twist.\"', 'images/69f56f6bb0798_Copilot_20260502_112828.png', '2026-05-02 03:28:43'),
(34, 'Jasmine Milk Tea', 90.00, 'tea', '\"A smooth blend of jasmine tea and milk, served over ice with chewy tapioca pearls for a floral twist.\"', 'images/69f5703cb8d3b_Copilot_20260502_113204.png', '2026-05-02 03:32:12'),
(35, 'Peppermint Tea', 120.00, 'tea', '\"A cool, soothing blend of peppermint leaves served over ice for a crisp and refreshing finish.\"', 'images/69f571069dc42_Copilot_20260502_113453.png', '2026-05-02 03:35:34'),
(36, 'Honey Citron Tea', 135.00, 'tea', '\"A sweet and tangy blend of honey and citron fruit served over ice for a bright, revitalizing flavor.\"', 'images/69f571600fb0a_Copilot_20260502_113631.png', '2026-05-02 03:37:04'),
(37, 'Chamomile Tea', 120.00, 'tea', '\"A gentle floral infusion with soothing aroma and golden warmth, ideal for relaxation and comfort.\"', 'images/69f571e270aa1_Copilot_20260502_113905.png', '2026-05-02 03:39:14'),
(38, 'Thai Milk Tea', 118.00, 'tea', '\"A bold blend of black tea and sweetened milk, served over ice for a smooth, creamy finish.\"', 'images/69f5724beb4b0_Copilot_20260502_114034.png', '2026-05-02 03:40:59'),
(39, 'Peach Iced Tea', 145.00, 'tea', '\"A refreshing blend of iced tea and juicy peach slices, served over ice for a sweet, fruity delight.\"', 'images/69f572ff4b191_Copilot_20260502_114326.png', '2026-05-02 03:43:59'),
(40, 'Lemon Iced Tea', 110.00, 'tea', '\"A zesty blend of black tea and lemon, served over ice for a crisp and refreshing taste.\"', 'images/69f5733ac8779_Copilot_20260502_114425.png', '2026-05-02 03:44:58'),
(41, 'Oolong Tea', 123.00, 'tea', '\"A smooth, roasted tea with a balanced floral aroma and deep golden color, served over ice for a refined finish.\"', 'images/69f574638b949_Copilot_20260502_114906.png', '2026-05-02 03:49:55'),
(42, 'Lemongrass Tea', 146.00, 'tea', '\"A fragrant herbal tea with a citrusy aroma and soothing warmth, served over ice for a clean, revitalizing taste.\"', 'images/69f574e5c8319_Copilot_20260502_115146.png', '2026-05-02 03:52:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
