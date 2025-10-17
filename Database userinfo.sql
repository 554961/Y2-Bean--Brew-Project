-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 10, 2025 at 01:16 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `userinfo`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `firstName` text NOT NULL,
  `email` text NOT NULL,
  `passwd` text NOT NULL,
  `passwdConfirm` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`firstName`, `email`, `passwd`, `passwdConfirm`) VALUES
('dan', 'a@a.com', '123', '123'),
('dan', 'a@a.com', '123', '123'),
('test', 'a@a.com', '123', '123'),
('test', 'a@a.com', '123', '123'),
('test', 'a@a.com', '123', '123'),
('test', 'a@a.com', '123', '123'),
('test', 'a@a.com', '123', '123'),
('test', 'a@a.com', '123', '123'),
('hghh', 'a@bbb.com', '123', '123'),
('monkeyman', 'a@bbb.com', '1234', '1234'),
('monkeyman', 'a@bbb.com', '1234', '1234'),
('monkeyman', 'a@bbb.com', '1234', '1234'),
('dolphin', 'hrt@hgrt.comj', '333', '333'),
('dolphin', 'hrt@hgrt.comj', '333', '333'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('123123', 'hrt@hgrt.comj', '2', '2'),
('kjjjjjj', 'k@k.j', '55', '55'),
('kjjjjjj', 'k@k.j', '55', '55'),
('kjjjjjj', 'k@k.j', '55', '55'),
('kjjjjjj', 'k@k.j', '55', '55'),
('kjjjjjj', 'k@k.j', '55', '55'),
('kjjjjjj', 'k@k.j', '55', '55');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
