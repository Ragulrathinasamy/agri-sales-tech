-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Feb 08, 2026 at 04:42 AM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `bcomca`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `amt` float NOT NULL,
  `amt2` float NOT NULL,
  `amt3` float NOT NULL,
  `amt4` float NOT NULL,
  `amt5` float NOT NULL,
  `amt6` float NOT NULL,
  `amt7` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`amt`, `amt2`, `amt3`, `amt4`, `amt5`, `amt6`, `amt7`) VALUES
(2400, 3000, 3300, 2100, 3900, 3000, 4200),
(2400, 3000, 0, 0, 0, 0, 0),
(2400, 3000, 3300, 0, 3900, 3000, 4200),
(0, 0, 0, 0, 0, 0, 1400),
(0, 0, 0, 0, 0, 0, 2800),
(2400, 0, 0, 0, 0, 0, 4200),
(0, 0, 0, 0, 0, 2000, 2800),
(1600, 0, 0, 0, 0, 0, 4200),
(0, 0, 0, 0, 0, 0, 1400);
