-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 03, 2026 at 03:39 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zoulnecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int NOT NULL,
  `category_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Tops', 'Luxury blazers, coats, shirts and blouses'),
(2, 'Bottoms', 'Luxury trousers and denim'),
(3, 'Bags', 'Luxury leather bags and accessories');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int NOT NULL,
  `product_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `category_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `price`, `image`, `category_id`) VALUES
(1, 'Charcoal Royale Double Breasted Blazer', 'Sculpted with uncompromising precision in our Parisian atelier, the Charcoal Royale features sharp, commanding peak lapels and a meticulously tailored hourglass drape. Crafted from a rare organic wool-blend, it serves as the ultimate study in quiet authority and fluid architecture.', 12500.00, 'blazer.jpg', 1),
(2, 'Sovereign Tailored Overcoat', 'A refined full-length overcoat tailored from premium wool for timeless elegance and exceptional warmth.', 18000.00, 'longcoat.jpg', 1),
(3, 'Zephyr Linen Button Down', 'Lightweight linen shirt designed with breathable comfort and sophisticated everyday styling.', 5200.00, 'linenbuttondown.jpg', 1),
(4, 'Pointed Collar Silhouette Blouse', 'An elegant blouse featuring a structured pointed collar with graceful contemporary tailoring.', 6500.00, 'pointedcollar.jpg', 1),
(5, 'Titanium Heathered Straight Leg Trouser', 'Modern straight-leg trousers crafted with premium heathered fabric for versatile formal wear.', 3200.00, 'trouser1.jpg', 2),
(6, 'Cerulean Vintage Wash Denim', 'Premium vintage-wash denim offering comfort with an elevated luxury finish.', 3100.00, 'denimjean.jpg', 2),
(7, 'Wide Brim Denim Trouser', 'Relaxed-fit denim trousers combining structured tailoring with casual sophistication.', 3500.00, 'widetrouser.jpg', 2),
(8, 'Sterling Fluid Drape Trouser', 'Soft draping trousers designed for effortless movement and understated elegance.', 3450.00, 'trouser3.jpg', 2),
(9, 'Espresso Suede Voyager Briefcase', 'Luxury suede briefcase handcrafted for professionals seeking timeless refinement.', 14600.00, 'voyagerbriefcase.jpg', 3),
(10, 'Caviar Nappa Leather Baguette', 'Premium Nappa leather baguette bag showcasing exceptional craftsmanship and minimalist design.', 11500.00, 'carry1.jpg', 3),
(11, 'Noir Minimalist Nappa Tote', 'Spacious minimalist tote crafted from luxurious Nappa leather for everyday sophistication.', 12500.00, 'nappa3.jpg', 3),
(12, 'Onyx Heritage Calfskin Carryall', 'Signature calfskin carryall featuring timeless styling with generous interior space.', 16500.00, 'nappatote.jpg', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
