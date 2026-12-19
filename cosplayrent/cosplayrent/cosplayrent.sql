-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 06:15 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cosplayrent`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `costume_id` int(11) NOT NULL,
  `rental_date` date NOT NULL,
  `return_date` date NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `status` enum('Menunggu','Disetujui','Selesai','Ditolak') DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) NOT NULL DEFAULT 'Belum Bayar',
  `payment_method` varchar(150) DEFAULT NULL,
  `payment_proof` varchar(150) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `stock_held` tinyint(1) NOT NULL DEFAULT 0,
  `id_type` varchar(20) DEFAULT NULL,
  `id_number` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `customer_name`, `phone`, `costume_id`, `rental_date`, `return_date`, `quantity`, `notes`, `status`, `created_at`, `payment_status`, `payment_method`, `payment_proof`, `user_id`, `stock_held`, `id_type`, `id_number`, `address`) VALUES
(1, 'Ferdi Saputra', '081234567', 3, '2026-12-16', '2026-12-19', 1, 'wiwokdetok', 'Selesai', '2026-12-10 10:48:22', 'Lunas', NULL, NULL, NULL, 0, NULL, NULL, NULL),
(2, 'ferdiansyah', '088227811181', 3, '2026-12-13', '2026-12-16', 1, 'ukuran L', 'Disetujui', '2026-12-10 12:29:23', 'Lunas', NULL, NULL, NULL, 0, NULL, NULL, NULL),
(3, 'kiel', '089767667', 3, '2026-12-22', '2026-12-25', 1, 'uk L', 'Selesai', '2026-12-10 12:59:53', 'Lunas', 'QRIS', 'assets/bukti/90e48a10d7e8e3ad.png', NULL, 0, NULL, NULL, NULL),
(7, 'kopral', '0888987656', 5, '2026-12-18', '2026-12-20', 1, '', 'Selesai', '2026-12-17 05:07:40', 'Lunas', NULL, NULL, 3, 0, NULL, NULL, NULL),
(8, 'yanto', '0883748294', 22, '2026-12-19', '2026-12-21', 1, 'AKU FEMBOY', 'Selesai', '2026-12-18 08:02:11', 'Lunas', 'Transfer Bank', 'assets/bukti/73ef56901280e090.jpg', 5, 0, NULL, NULL, NULL),
(9, 'putri', '085694652799', 23, '2026-12-19', '2026-12-21', 1, 'Ukuran M', 'Ditolak', '2026-12-18 12:19:26', 'Belum Bayar', NULL, NULL, 6, 0, NULL, NULL, NULL),
(10, 'bagus herlambang', '085762517283', 7, '2026-12-20', '2026-12-22', 1, 'SEMOGA SAMPAI TEPAT WAKTU', 'Disetujui', '2026-12-19 02:20:26', 'Lunas', 'Transfer Bank', 'assets/bukti/09681394c422cb6a.png', 8, 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `costumes`
--

CREATE TABLE `costumes` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `anime` varchar(120) NOT NULL,
  `size` varchar(40) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `costumes`
--

INSERT INTO `costumes` (`id`, `name`, `anime`, `size`, `price`, `stock`, `image`, `description`) VALUES
(1, 'Gojo satoru', 'Jujutsu Kaisen', 'M, L', 60000.00, 2, 'assets/img/gojo.png', 'Termasuk wig, kostum, dan penutup mata. Karakter populer untuk event Jujutsu Kaisen.'),
(2, 'Kanao tsuyuri', 'Kimetsu no Yaiba', 'S, M', 30000.00, 2, 'assets/img/kanao.png', 'Termasuk kostum size S-M, aksesoris, dan jubah. Wig, pedang, dan sepatu tidak termasuk.'),
(3, 'Sasuke uchiha', 'Naruto Shippuden', 'L', 90000.00, 1, 'assets/img/sasuke.png', 'Termasuk wig dan kostum size L dengan aksesoris. Properti tambahan: pedang Kusanagi (+Rp20.000).'),
(4, 'Furina', 'Genshin impact', 'M', 140000.00, 1, 'assets/img/de1948a921a6.jpg', 'Termasuk wig dan kostum size M lengkap dengan aksesoris. Cocok untuk event dan sesi foto bertema Genshin Impact.'),
(5, 'Reze', 'Chainsaw man', 'M', 60000.00, 1, 'assets/img/reze.png', 'Kostum dan aksesoris karakter Chainsaw Man, siap pakai untuk event.'),
(7, 'Yuuta Okkotsu', 'Jujutsu Kaisen', 'L', 50000.00, 1, 'assets/img/yuuta.png', 'Kostum seragam dengan aksesoris. Cocok untuk cosplay karakter Jujutsu Kaisen.'),
(9, 'Naruto Rikudou', 'Naruto Shippuden', 'L, XL', 110000.00, 2, 'assets/img/naruto rikudo.png', 'Kostum mode Rikudou lengkap dengan aksesoris. Tampil mencolok di event cosplay.'),
(10, 'Hinata Hyuga The Last', 'Naruto Shippuden', 'M', 80000.00, 1, 'assets/img/ca57d47fb360.jpg', 'INCLUDE:\r\nWig\r\nCostum + Acc'),
(11, 'Obanai Iguro', 'Kimetsu no Yaiba', 'L,XL', 90000.00, 2, 'assets/img/a11e8dbe5db1.jpg', 'INCLUDE:\r\nWig\r\nCostume + Acc\r\nPedang Nichirin (+20k)'),
(12, 'Giyuu X Shinobu', 'Kimetsu no Yaiba', 'M,L', 160000.00, 1, 'assets/img/81d3c264b974.jpg', 'INCLUDE:\r\nCostume Giyuu dan Shinobu Full acc\r\nNichirin Giyuu (+20k)\r\nNichirin Shibobu (+20k)'),
(13, 'Yoriichi Tsugikuni', 'Kimetsu no Yaiba', 'M,L', 100000.00, 2, 'assets/img/a14b1c82fc58.jpg', 'INCLUDE:\r\nWig\r\nCostum + ALL ACC\r\nNichirin (+20k)'),
(14, 'Sasuke & Sakura Genin', 'Naruto Shippuden', 'M', 140000.00, 1, 'assets/img/240027336eda.jpg', 'INCLUDE:\r\nWig Sasuke & Sakura\r\nCostum Sasuke & Sakura + Full ACC\r\nKunai'),
(15, 'Himmel', 'Sousou no Frieren', 'M', 100000.00, 1, 'assets/img/6dbec50ca633.jpg', 'INCLUDE:\r\nWig\r\nCostume + Full Acc'),
(16, 'Frieren', 'Sousou no Frieren', 'M', 100000.00, 1, 'assets/img/ba08adb4f486.jpg', 'INCLUDE:\r\nWig\r\nCostume + Acc\r\nStocking'),
(17, 'Guinevere Butterfly', 'Mobile Legends', 'L,XL', 150000.00, 2, 'assets/img/046cf8486bbf.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(18, 'Ruby Aspirant', 'Mobile Legends', 'L', 175000.00, 1, 'assets/img/0afd468b208a.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(19, 'Cici Default', 'Mobile Legends', 'M,L', 150000.00, 2, 'assets/img/000aba521d42.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(20, 'Kagura Waterlily', 'Mobile Legends', 'L', 130000.00, 1, 'assets/img/f7604a523474.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(21, 'Kagura Exorcist', 'Mobile Legends', 'M,L', 130000.00, 2, 'assets/img/4b99559feace.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(22, 'Angela Sanrio', 'Mobile Legends', 'L', 120000.00, 1, 'assets/img/8fe7a2c7fbe5.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(23, 'Angela Collector', 'Mobile Legends', 'M,L', 120000.00, 2, 'assets/img/4deeff93e736.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(24, 'Megumi', 'Jujutsu Kaisen', 'M', 100000.00, 1, 'assets/img/ad8cb4084c72.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(25, 'Inumaki Toge', 'Jujutsu Kaisen', 'L', 100000.00, 1, 'assets/img/3580ee5bf6ac.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(26, 'Temari', 'Naruto Shippuden', 'All size', 110000.00, 1, 'assets/img/ab7a8b4dfb9a.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(27, 'Sasuke Gaiden', 'Naruto Shippuden', 'XL', 120000.00, 1, 'assets/img/ae633b8472a3.jpg', 'INCLUDE:\r\nWig \r\nCostume\r\nAcc'),
(28, 'Hutao', 'Genshin impact', 'L', 110000.00, 1, 'assets/img/ce03c4ff78b3.jpg', 'INCLUDE:\r\nCostume\r\nWig\r\nAcc\r\nShoes'),
(29, 'Nahida', 'Genshin impact', 'L', 100000.00, 1, 'assets/img/99d6240fd092.jpg', 'INCLUDE:\r\nCostume\r\nWig/Hijab\r\nAcc\r\nSandals'),
(30, 'Kafka', 'Honkai:Star Rail', 'L', 135000.00, 1, 'assets/img/2acea34b97d5.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig\r\nShoes'),
(31, 'Caelus', 'Honkai:Star Rail', 'XL', 100000.00, 1, 'assets/img/8d1e5560331d.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig'),
(32, 'Stelle', 'Honkai:Star Rail', 'L', 95000.00, 1, 'assets/img/b4ba6bcf4e0b.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig'),
(33, 'Sparkle', 'Honkai:Star Rail', 'M', 125000.00, 1, 'assets/img/32f3112bf1b6.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig\r\nSandals'),
(34, 'Columbina', 'Genshin impact', 'M', 145000.00, 1, 'assets/img/15eaf15c724d.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig\r\nSandals'),
(35, 'Klee', 'Genshin impact', 'M', 95000.00, 1, 'assets/img/defacb73361a.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig'),
(36, 'Sucrose', 'Genshin impact', 'L', 75000.00, 1, 'assets/img/d8e1dc619e01.jpg', 'INCLUDE:\r\nCostume\r\nAcc\r\nWig/Hijab\r\nLeging');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password_hash`, `created_at`, `role`) VALUES
(1, 'ferdiansyah', 'ferdian23@gmail.com', '$2y$12$wyjSWPfp2ua0Fy0ZJbVEPOkUm3Lulr.J0O5/aZKEXxgpaavfve8Zm', '2026-12-15 12:57:03', 'pelanggan'),
(2, 'pierdi', 'ferdy1234@gmail.com', '$2y$12$niar7x6WpgwDYJQm7y5KpuSHowcys11XuUX0Jwc1eWrv3GGcGPtNy', '2026-12-17 03:36:38', 'pelanggan'),
(3, 'kopral', 'ferdi1234@gmail.com', '$2y$12$CGnyTqP/BdGnOQ6Z0eQ1uuv5tx/WpERgUCODg7xr7TMUn4AlEHhO.', '2026-12-17 05:07:01', 'pelanggan'),
(4, 'naufal', 'naufal234@gmail.com', '$2y$12$aKrD.So0ipl6Ib3t07JV3uji21XZQ1zKduXxnaEBnav6wsvLqAfuu', '2026-12-18 03:15:14', 'pelanggan'),
(5, 'yanto', 'asukayang1234@gmail.com', '$2y$12$qUrEDApZi6BQjRfr/5OxZeFLMeaWEVot1qaa9foAD2A5Vmkqq14Xy', '2026-12-18 08:01:17', 'pelanggan'),
(6, 'putri', 'putri289@gmail.com', '$2y$12$2ScFHpCVNYucd44mYXBSwulyZjOfeoTBNaSf1h4QQTCrWmSXYv/Zq', '2026-12-18 12:18:24', 'pelanggan'),
(7, 'ferdiansyah', 'ferdibagus157@gmail.com', '$2y$12$RusY3K9embl4W7ixw9/8MuX/0Xa6bFlxOooJm.ivopLfK31F0w9nq', '2026-12-18 12:41:31', 'admin'),
(8, 'bagus herlambang', 'agushebat2673@gmail.com', '$2y$12$XV8hxDAMxOAXsuOvSBA5BuKQ35prhk8e74cIRrCrVINk0uVdyqtyO', '2026-12-19 02:19:28', 'pelanggan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_costume` (`costume_id`);

--
-- Indexes for table `costumes`
--
ALTER TABLE `costumes`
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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `costumes`
--
ALTER TABLE `costumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_costume` FOREIGN KEY (`costume_id`) REFERENCES `costumes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
