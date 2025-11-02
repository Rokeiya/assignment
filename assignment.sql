-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 02, 2025 at 04:49 PM
-- Server version: 8.0.31
-- PHP Version: 8.1.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `assignment`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`) VALUES
(1, 'test', 'test@gmail.com', '9564843643', 'test', 'test');

-- --------------------------------------------------------

--
-- Table structure for table `package_details`
--

DROP TABLE IF EXISTS `package_details`;
CREATE TABLE IF NOT EXISTS `package_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `detail_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `package_details`
--

INSERT INTO `package_details` (`id`, `package_id`, `detail_name`) VALUES
(1, 1, '5 Nights'),
(2, 1, 'Flights Included'),
(3, 1, 'Luxury Stay'),
(4, 1, 'Water Sports'),
(5, 1, 'Daily Breakfast'),
(6, 2, '7 Nights'),
(7, 2, 'Mountain View Hotel'),
(8, 2, 'Cable Car Ride'),
(9, 2, 'City Tour'),
(10, 2, 'Complimentary Dinner'),
(11, 3, '6 Nights'),
(12, 3, 'Beachfront Villa'),
(13, 3, 'Scuba Diving'),
(14, 3, 'Romantic Dinner'),
(15, 3, 'Airport Transfers');

-- --------------------------------------------------------

--
-- Table structure for table `travel_packages`
--

DROP TABLE IF EXISTS `travel_packages`;
CREATE TABLE IF NOT EXISTS `travel_packages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `package_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `destination` varchar(150) NOT NULL,
  `country` varchar(150) NOT NULL,
  `days` int NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `travel_packages`
--

INSERT INTO `travel_packages` (`id`, `package_name`, `price`, `destination`, `country`, `days`, `image`) VALUES
(1, 'Bali Adventure Escape', '45000.00', 'Bali', 'Indonesia', 5, 'images/slider1.jpg'),
(2, 'Swiss Alpine Getaway', '85000.00', 'Zurich', 'Switzerland', 7, 'images/slider2.jpg'),
(3, 'Maldives Beach Bliss', '65000.00', 'Male', 'Maldives', 6, 'images/slider3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `travel_reviews`
--

DROP TABLE IF EXISTS `travel_reviews`;
CREATE TABLE IF NOT EXISTS `travel_reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `traveler_name` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `review_text` text NOT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT '5.0',
  `image` varchar(255) DEFAULT 'avatar.png',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `travel_reviews`
--

INSERT INTO `travel_reviews` (`id`, `traveler_name`, `location`, `review_text`, `rating`, `image`) VALUES
(1, 'Sophia Sharma', 'Goa, India', 'An amazing experience! The arrangements were smooth, the staff was helpful, and every moment felt luxurious and relaxing.', '4.5', 'avatar.png'),
(2, 'Rahul Verma', 'Bali, Indonesia', 'One of the best travel experiences I’ve ever had! The team handled everything perfectly. Highly recommended for stress-free vacations.', '5.0', 'avatar.png'),
(3, 'Neha Kapoor', 'Maldives', 'From booking to return — everything was seamless. The beach villa and candlelight dinner were unforgettable!', '5.0', 'avatar.png');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
