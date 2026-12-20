-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 09:55 AM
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
-- Database: `nursery`
--

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

CREATE TABLE `plants` (
  `name` varchar(255) DEFAULT NULL,
  `plantname` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `price` int(100) DEFAULT NULL,
  `quantity` int(50) DEFAULT NULL,
  `sunlight` varchar(255) DEFAULT NULL,
  `watering` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `added` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`name`, `plantname`, `category`, `price`, `quantity`, `sunlight`, `watering`, `email`, `added`) VALUES
('plant 1', 'plant', 'flowering', 2026, 12, '3', 'yes', 'yes', '0000-00-00'),
('plant 1', 'plant', 'flowering', 2026, 12, '3', 'yes', 'yes', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` int(10) DEFAULT NULL,
  `BirthDate` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `account` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`name`, `email`, `password`, `phone`, `BirthDate`, `address`, `city`, `account`, `contact`) VALUES
('Harshika', 'harshikagawade@gmai.com', '$2y$10$T7I5WyZx7UyROXaxRplqFOb9IKVO0Fnde7zPIOqhY/A3xVvmf2sry', 2147483647, '0000-00-00', 'A-201 , Sai Darshan Apt\r\nNear Sainath Nagar, Tulinj Road ,Nallasopara East', 'mumbai', 'customer', 'phone'),
('Harshika', 'harshikagawade@gmai.com', '$2y$10$pMMv6RfpdbKrNpJvrb5W1uIyU9G2E11fanYSJX0.GN4OTzjeJMUam', 2147483647, '0000-00-00', 'A-201 , Sai Darshan Apt\r\nNear Sainath Nagar, Tulinj Road ,Nallasopara East', 'mumbai', 'customer', 'phone');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
