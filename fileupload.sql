-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 27, 2025 at 04:57 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `papervault`
--

-- --------------------------------------------------------

--
-- Table structure for table `file`
--

DROP TABLE IF EXISTS `file`;
CREATE TABLE IF NOT EXISTS `file` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `photo` varchar(100) NOT NULL,
  `user` varchar(10) NOT NULL,
  `date` varchar(10) NOT NULL,
  `password` varchar(300) DEFAULT NULL,
  `data` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `file`
--

INSERT INTO `file` (`id`, `name`, `description`, `photo`, `user`, `date`, `password`, `data`) VALUES
(0, 'sahil123', '11', 'Genetic_Algorithm_Optimized_Stacking_Approach_to_Skin_Disease_Detection.pdf', 'sahil', '2025-03-27', '$2y$10$D41J8f95ZOn3IpRUhoQR2Or9Q2j1RD6mLqKg4jvnfZM.JtAzwiDsa', '{\"title\":\"Genetic Algorithm Optimized Stacking Approach\nto Skin Disease Detection\",\"authors\":\"Ayesha Shaik (Ayesha.sk@vit.ac.in)\",\"abstract\":\"Detection and treatment of skin diseases is a complicated process given the existence of about\n3000 skin diseases. This adds complexity to the process of diagnosing skin diseases, highlighting the need\nfor accurate detection to effectively treat the condition. Current deep learning-based skin detection tools\ngenerally focus on a narrow subset of skin diseases, work on relatively small datasets, and rarely achieve\na Top-5 accuracy above 70%. Ideally, disease detection systems should possess the capability to detect\nand classify skin diseases, taking into account various environmental and situational factors. To overcome\nthese challenges in detecting skin diseases, a deep learning-based system is proposed, utilizing an ensemble\nmethod with existing architectures to enhance performance through the integration of multiple models along\nwith encoding to better adapt to varying inputs. The proposed deep learning-based system is trained on\nthe DermNet dataset and uses a genetic algorithm optimized ensembling to enhance overall performance,\nresulting in a Top-5 accuracy of 74% on the DermNet dataset, a 5% improvement over the compared\nworks. The system’s performance is also evaluated using the HAM10000 dataset where the proposed system\ndemonstrates an accuracy of 91.73%, a 2% improvement over the highest accuracy reported in the compared\nworks.\",\"experimental\":\"The experimental setup of the proposed work included the\nuse of the TensorFlow library to help build a machine\nlearning system and OpenCV to perform image augmentation\nis trained on the DermNet\nand processing. The model\ndataset obtained from the Dermatology Resource.\"}');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `token` varchar(191) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `expiry` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `pattern` varchar(100) NOT NULL,
  `is_verified` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `pattern`, `is_verified`) VALUES
(22, 'HACHKI', 'test@gmail.com', '202cb962ac59075b964b07152d234b70', '', 1),
(23, 'hicham', 'test@gamil.com', '202cb962ac59075b964b07152d234b70', '1', 0),
(24, 'omar', 'bytecode78@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', '1', 1),
(25, 'rapol', 'rapol16000@amgens.com', '202cb962ac59075b964b07152d234b70', '1,5,9', 0),
(0, 'sahil', 'sahilsolse13@gmail.com', '23382dc77d93892b58bf232dc34eda09', '1,4,7', 0),
(0, 'sahil13', 'sahil.17243@sakec.ac.in', '23382dc77d93892b58bf232dc34eda09', '1,4', 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
