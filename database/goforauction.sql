-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2019 at 11:58 PM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `goforauction`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(20) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `name`) VALUES
(1, 'Drawings'),
(2, 'Paintings'),
(3, 'Photographic Images'),
(4, 'Sculpture'),
(5, 'Carvings');

-- --------------------------------------------------------

--
-- Table structure for table `itemdetails`
--

CREATE TABLE `itemdetails` (
  `itemlotnumber` int(50) NOT NULL,
  `artistname` varchar(255) NOT NULL,
  `productionyear` date NOT NULL,
  `classify` varchar(255) NOT NULL,
  `description` mediumtext NOT NULL,
  `auctiondate` date NOT NULL,
  `estimateprice` int(200) NOT NULL,
  `categoryid` int(20) NOT NULL,
  `medium` varchar(255) NOT NULL,
  `framed` text NOT NULL,
  `dimension` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `itemdetails`
--

INSERT INTO `itemdetails` (`itemlotnumber`, `artistname`, `productionyear`, `classify`, `description`, `auctiondate`, `estimateprice`, `categoryid`, `medium`, `framed`, `dimension`, `type`, `status`) VALUES
(1, 'Sushmita karki', '2019-01-09', 'figure', 'SuperRetina HD display\r\n6.5â€‘inch (diagonal) allâ€‘screen OLED Multiâ€‘Touch display\r\nHDR display\r\n2436â€‘by-1125â€‘pixel resolution at 458 ppi\r\n1,000,000:1 contrast ratio (typical)\r\nA12 Bionic chip\r\nNext-generation Neural Engine\r\nDual 12MP wide-angle and telephoto cameras\r\nWide-angle: Æ’/1.8 aperture', '2019-05-03', 5600, 2, 'oil', 'No', '25 x 25 cm', 'Colour', 'approved'),
(2, 'junaid khan', '2019-01-30', 'seascape', 'SuperRetina HD display\r\n6.5â€‘inch (diagonal) allâ€‘screen OLED Multiâ€‘Touch display\r\nHDR display\r\n2436â€‘by-1125â€‘pixel resolution at 458 ppi\r\n1,000,000:1 contrast ratio (typical)\r\nA12 Bionic chip\r\nNext-generation Neural Engine\r\nDual 12MP wide-angle and telephoto cameras\r\nWide-angle: Æ’/1.8 aperture', '2019-05-02', 200, 1, 'pencil', 'No', '17.5 x 17.5 cm', 'Black and White', 'approved'),
(3, 'Raksha sharma', '2017-07-20', 'animal', 'Animal carvinig', '2019-05-02', 4500, 5, 'Marble', 'No', '30 x 30 cm', 'Colour', 'hide');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `Fullname` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `Fullname`, `Email`, `Password`, `Type`) VALUES
(1, 'Krishna', 'karki.80.krishna@gmail.com', '55655', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(20) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phonenumber` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `phonenumber`, `address`) VALUES
(1, 'Sami', 'krishna', 'sami80@gmail.com', '9813528099', 'Jorpati,kathmandu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `itemdetails`
--
ALTER TABLE `itemdetails`
  ADD PRIMARY KEY (`itemlotnumber`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `itemdetails`
--
ALTER TABLE `itemdetails`
  MODIFY `itemlotnumber` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
