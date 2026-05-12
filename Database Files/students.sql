-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2024 at 06:40 AM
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
-- Database: `learn_online_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `registrationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `fullName`, `email`, `password`, `registrationDate`) VALUES
(27, 'Aamish', 'aamish@gmail.com', '$2y$10$wlSPpaCCzfN0OtM76C1bZeUUvlS7wBunRXDk5LqZsScmzGrVf1a62', '2024-08-04 19:00:00'),
(31, 'Ali Ahmad', 'aliahmad@gmail.com', '$2y$10$S17SWOlTMmUYWyo1.IyyVuY95A6XFdgQ8Yooovs/foq0BW2xrbPiC', '2024-08-12 19:00:00'),
(45, 'Ahmad Shafique', 'ahmadshafique@gmail.com', '$2y$10$GWtowV7Z3aTMG7vLHv4ctuAv6uWB.5xYlFBByoeHBLqGWa/z3agr.', '2024-08-09 19:00:00'),
(46, 'Asma', 'asma221@outlook.com', '$2y$10$4K7c/GQWmNITWGTTJpLRH.7ST.8s4g6xrja3pUasSAJOgZQysfmAe', '2024-08-11 19:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
