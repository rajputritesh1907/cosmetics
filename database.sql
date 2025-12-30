SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
--
-- Database: `bargain1_bar`
--




CREATE TABLE `products` (
  `id` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT 4.0,
  `reviews_count` int(11) DEFAULT 0,
  `category` varchar(50) DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO products VALUES
("1","Nykaa Cosmetics So Creme! Creamy Matte Lipstick - Bon Bon","","599.00","799.00","assets/images/products/NykaaCosmeticsSoCreme!CreamyMatteLipstick-Bon.png","4.5","1200","Makeup","2025-12-29 18:29:05"),
("2","Minimalist 10% Vitamin C Face Serum","","699.00","699.00","assets/images/products/Minimalist10VitaminCFaceSerum.png","4.8","5000","Skin","2025-12-29 18:30:17"),
("3","Maybelline New York Colossal Mascara","","299.00","399.00","assets/images/products/MaybellineNewYorkColossalMascara.png","4.3","8900","Makeup","2025-12-29 18:29:05"),
("4","Lakme Absolute Blur Perfect Makeup Primer","","550.00","800.00","assets/images/products/LakmeAbsoluteBlurPerfectMakeupPrimer.png","4.4","2300","Makeup","2025-12-29 18:29:05"),
("5","Kay Beauty Matte Drama Lipstick","","799.00","999.00","assets/images/products/KayBeautyMatteDramaLipstick.png","4.6","1500","Makeup","2025-12-29 18:29:05"),
("6","Cetaphil Gentle Skin Cleanser","","305.00","305.00","assets/images/products/CetaphilGentleSkinCleanser.png","4.7","10000","Skin","2025-12-29 18:29:05"),
("7","Huda Beauty Nude Obsessions Eyeshadow Palette","","1552.00","1918.00","assets/images/products/HudaBeautyNudeObsessionsEyeshadow.png","4.0","795","Makeup","2025-12-29 18:29:05"),
("8","MAC Retro Matte Lipstick - Ruby Woo","","1357.00","1565.00","assets/images/products/MACRetroMatteLipstickRuby_Woo.png","4.0","173","Makeup","2025-12-29 18:29:05"),
("9","Estee Lauder Advanced Night Repair Serum","","1306.00","1680.00","https://placehold.co/300x300?text=Estee+Lauder+Serum","4.0","227","Skin","2025-12-29 18:28:55"),
("10","Clinique Moisture Surge 100H Auto-Replenishing Hydrator","","278.00","457.00","https://placehold.co/300x300?text=Clinique+Moisture","4.0","688","Skin","2025-12-29 18:28:55"),
("11","L\'Oreal Paris Loreal Professional Absolut Repair","","885.00","1280.00","https://placehold.co/300x300?text=Loreal+Series","4.0","107","Hair","2025-12-29 18:28:55"),
("12","Laneige Lip Sleeping Mask - Berry","","1524.00","1985.00","https://placehold.co/300x300?text=Laneige+Lip+Mask","4.0","748","Skin","2025-12-29 18:28:55"),
("13","Benefit Cosmetics Benetint Rose-Tinted Lip & Cheek Stain","","261.00","343.00","https://placehold.co/300x300?text=Benetint","4.0","528","Makeup","2025-12-29 18:28:55"),
("14","Neutrogena Hydro Boost Water Gel","","434.00","594.00","https://placehold.co/300x300?text=Neutrogena+Hydro","4.0","652","Skin","2025-12-29 18:28:55"),
("15","Cosmeties Beauty Item 15","","377.00","675.00","0","4.0","395","General","2025-12-29 18:26:12"),
("16","Cosmeties Beauty Item 16","","1887.00","2094.00","0","4.0","551","General","2025-12-29 18:26:12"),
("17","Cosmeties Beauty Item 17","","337.00","772.00","0","4.0","751","General","2025-12-29 18:26:12"),
("18","Cosmeties Beauty Item 18","","1960.00","2149.00","0","4.0","105","General","2025-12-29 18:26:12"),
("19","Cosmeties Beauty Item 19","","1031.00","1407.00","0","4.0","121","General","2025-12-29 18:26:12"),
("20","Cosmeties Beauty Item 20","","679.00","1010.00","0","4.0","174","General","2025-12-29 18:26:12");




CREATE TABLE `users` (
  `id` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;