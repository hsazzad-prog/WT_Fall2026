-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 08:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wtf`
--

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `filename` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `phone`, `gender`, `department`, `filename`) VALUES
(1, 'Scott Contreras', 'javaduwyvi@mailinator.com', 'Pa$$w0rd!', '+1 (693) 979-4588', 'Other', 'BBA', '../uploads/1796189929abstract-logo-design-for-any-corporate-brand-business-company-vector.jpg'),
(2, 'Shea Sykes', 'kixufadyg@mailinator.com', 'Pa$$w0rd!', '+1 (539) 597-1094', 'Other', 'English', '../uploads/1796189969colorful-bird-gradient-illustration-logo-concept_1253202-1468.avif'),
(3, 'Roanna Vincent', 'hegacitidu@mailinator.com', '$2y$10$w4Evy1lWKJP15qFVdonliuxlfMQ75.cboU/jGjML.pMqWC1hO9wdG', '+1 (373) 131-2874', 'Male', 'BBA', '../uploads/1796192850abstract-logo-design-for-any-corporate-brand-business-company-vector.jpg'),
(4, 'Yvette Riddle', 'cihykoxi@mailinator.com', '$2y$10$qWZSboHz.8JzBx7wx2TlaOLiGs/UN55PCXUw6PTWVyTxT.0sozlfa', '+1 (897) 126-3198', 'Female', 'English', '../uploads/1796192883abstract-logo-design-for-any-corporate-brand-business-company-vector.jpg'),
(5, 'Guy Gardner', 'rojo@mailinator.com', '$2y$10$RQ8U1wbLkDLyJr0bGdqSXut.lSJ60Znvj3fuWuL0MG8sOeaqAilVO', '+1 (399) 735-8411', 'Male', 'CSE', '../uploads/1796712495abstract-logo-design-for-any-corporate-brand-business-company-vector.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
