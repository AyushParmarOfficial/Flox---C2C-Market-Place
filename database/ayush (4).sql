-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2025 at 08:40 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ayush`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(3) NOT NULL,
  `name` varchar(20) NOT NULL,
  `mobile` varchar(11) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `mobile`, `email`, `password`) VALUES
(1, 'Ayush', '8140706086', 'ayushparmar857@gmail', '123456@#$%!'),
(2, 'jay', '9913906021', 'kaklotarjay03@gmail.', '456789@#$%!');

-- --------------------------------------------------------

--
-- Table structure for table `area`
--

CREATE TABLE `area` (
  `aid` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `area`
--

INSERT INTO `area` (`aid`, `name`, `status`) VALUES
(1, 'Amroli', 'dective'),
(2, 'Dabholi', 'active'),
(3, 'Katargam', 'active'),
(7, 'vapi', 'dective');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cid` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cid`, `name`, `status`, `img`) VALUES
(1, 'electronics', 'active', 'electronics.jpg'),
(2, 'car', 'active', 'car.jpg'),
(3, 'furniture', 'active', 'furniture.jpg'),
(4, 'machinery', 'active', 'machinery.jpg'),
(8, 'bike', 'active', 'bike.jpg'),
(13, 'bicycle', 'active', 'bicycle.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `delete`
--

CREATE TABLE `delete` (
  `did` int(11) NOT NULL,
  `pid` int(3) NOT NULL,
  `userid` int(3) NOT NULL,
  `uploaddate` date NOT NULL,
  `category` varchar(10) NOT NULL,
  `subcategory` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `price` int(6) NOT NULL,
  `discription` text NOT NULL,
  `pdate` date NOT NULL,
  `month` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `delete`
--

INSERT INTO `delete` (`did`, `pid`, `userid`, `uploaddate`, `category`, `subcategory`, `name`, `price`, `discription`, `pdate`, `month`) VALUES
(7, 5, 2, '2025-03-05', 'furniture', 'curtain', 'roller curtains', 2000, 'nice  febric.\r\nsun light prof', '2024-02-21', 12),
(8, 20, 6, '2025-03-20', 'car', 'luxury', 'maruti alto', 2500, 'good', '2023-06-20', 21);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(3) NOT NULL,
  `name` varchar(20) NOT NULL,
  `area` varchar(20) NOT NULL,
  `mobile` varchar(11) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `name`, `area`, `mobile`, `email`, `password`) VALUES
(2, 'ayush', '0', '8140706086', 'ayushparmar857@gmail', '123456@#$%!'),
(3, 'Jay', '0', '9913906021', 'kaklotarjay28@gmail.', '456789@#$%!'),
(4, 'Aryan', '0', '9023852771', 'patelaryan232004@gma', '456789@#$%!'),
(5, 'Ayush1', 'Amroli', '8140706087', 'ayushparmar857@gmail', '123456@#$%!'),
(6, 'dhruv', 'Amroli', '1234567891', 'kaklotarjay28@gmail.', '456789@#$%!');

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

CREATE TABLE `package` (
  `id` int(3) NOT NULL,
  `qty` int(4) NOT NULL,
  `price` int(6) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`id`, `qty`, `price`, `status`) VALUES
(3, 10, 249, 'active'),
(4, 20, 499, 'active'),
(5, 1, 50, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `package_buy`
--

CREATE TABLE `package_buy` (
  `id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `qty` int(5) NOT NULL,
  `upi` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `package_buy`
--

INSERT INTO `package_buy` (`id`, `pid`, `userid`, `price`, `qty`, `upi`) VALUES
(1, 3, 2, 249, 10, 'scanner'),
(2, 4, 2, 499, 20, 'scanner'),
(3, 5, 6, 50, 1, 'scanner'),
(4, 5, 6, 50, 1, 'scanner'),
(5, 5, 6, 50, 1, 'scanner'),
(7, 5, 3, 50, 1, 'scanner');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `pid` int(3) NOT NULL,
  `userid` int(3) NOT NULL,
  `uploaddate` date NOT NULL,
  `category` varchar(10) NOT NULL,
  `subcategory` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `price` int(6) NOT NULL,
  `discription` text NOT NULL,
  `pdate` date NOT NULL,
  `month` int(4) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`pid`, `userid`, `uploaddate`, `category`, `subcategory`, `name`, `price`, `discription`, `pdate`, `month`, `status`) VALUES
(4, 2, '2025-03-05', 'vehical', 'car', 'maruti alto', 150000, 'working codition', '2022-10-19', 28, 'dismiss'),
(6, 3, '2025-03-06', 'vehical', 'car', 'maruti alto', 150000, 'working condition.', '2024-06-04', 9, 'dismiss'),
(7, 4, '2025-03-06', 'furniture', 'chair', 'wooden chair', 1500, 'best', '2024-02-05', 13, 'active'),
(8, 2, '2025-03-14', 'vehical', 'bike', 'bajaj', 50000, 'nice', '2024-02-06', 13, 'dismiss'),
(11, 2, '2025-03-17', 'furniture', 'curtain', 'window curtain', 15000, 'good and royal', '2024-07-08', 8, 'active'),
(12, 2, '2025-03-17', 'furniture', 'curtain', 'door curtain', 1500, 'good', '2024-02-01', 13, 'active'),
(15, 2, '2025-03-18', 'car', 'luxury', 'Audi GLS 200', 500000, 'good', '2023-02-06', 25, 'active'),
(16, 2, '2025-03-19', 'bike', 'sport', 'Yamaha MT', 50000, 'Full Fast', '2022-12-14', 27, 'active'),
(17, 6, '2025-03-20', 'car', 'luxury', 'BMW m4', 20000, 'good', '2022-07-12', 32, 'active'),
(18, 6, '2025-03-20', 'car', 'luxury', 'BMW m4', 20000, 'good', '2025-03-04', 0, 'active'),
(19, 6, '2025-03-20', 'car', 'luxury', 'BMW m4', 2500000, 'good', '2025-03-04', 0, 'dismiss'),
(24, 3, '2025-03-22', 'car', 'normal', 'maruti alto', 150000, 'good', '2022-02-08', 37, 'active'),
(25, 3, '2025-03-22', 'furniture', 'bed', 'hsa', 249, 'dshgh', '2024-02-21', 13, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `product-image`
--

CREATE TABLE `product-image` (
  `imageid` int(3) NOT NULL,
  `pid` int(3) NOT NULL,
  `url` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product-image`
--

INSERT INTO `product-image` (`imageid`, `pid`, `url`) VALUES
(5, 4, 'IMG-20240922-WA0003.jpg'),
(6, 5, 'IMG-20231023-WA0005.jpg'),
(7, 5, 'IMG-20231023-WA0009.jpg'),
(8, 5, 'IMG-20231023-WA0006.jpg'),
(10, 5, 'IMG-20231023-WA0011.jpg'),
(11, 6, 'IMG_20230107_220902.jpg'),
(12, 6, 'Picsart_23-06-28_19-07-25-783.jpg'),
(13, 7, 'Picsart_23-06-28_19-07-29-824.jpg'),
(14, 7, 'IMG_20230107_220902.jpg'),
(15, 8, 'SAVE_20241112_234219.jpg'),
(16, 8, 'SAVE_20241112_234227.jpg'),
(23, 10, 'furniture.jpg'),
(24, 11, 'IMG-20231023-WA0005.jpg'),
(25, 11, 'IMG-20231023-WA0006.jpg'),
(26, 11, 'IMG-20231023-WA0009.jpg'),
(27, 12, 'IMG-20231023-WA0005.jpg'),
(28, 12, 'IMG-20231023-WA0006.jpg'),
(29, 15, 'car.jpg'),
(30, 15, 'car.jpg'),
(31, 16, 'bike.jpg'),
(32, 17, 'car.jpg'),
(33, 17, 'car.jpg'),
(34, 18, 'bike.jpg'),
(35, 19, 'bike.jpg'),
(36, 20, 'images.jpg'),
(37, 21, '6354114567f505568350a817-hak5-usb-rubber-ducky-del'),
(38, 21, 'images.jpg'),
(39, 22, '51PS1Q9zagL._AC_UF1000,1000_QL80_.jpg'),
(40, 23, 'bike.jpg'),
(41, 24, 'car.jpg'),
(42, 25, '51PS1Q9zagL._AC_UF1000,1000_QL80_.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reason`
--

CREATE TABLE `reason` (
  `rid` int(11) NOT NULL,
  `pid` int(3) NOT NULL,
  `reason` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reason`
--

INSERT INTO `reason` (`rid`, `pid`, `reason`) VALUES
(1, 10, '*Any Data Missing or Invalid'),
(2, 5, '*Not Good for Public'),
(3, 5, '*Not Good for Public'),
(4, 5, '*Not Good for Public'),
(5, 8, '*Not Good for Public'),
(6, 6, '*Not Good for Public'),
(7, 4, '*Any Data Missing or Invalid'),
(8, 4, '*Any Data Missing or Invalid'),
(9, 19, '*Any Data Missing or Invalid'),
(10, 20, '*Not Good for Public'),
(11, 4, '*Subcategory Invalid'),
(12, 4, '*Subcategory Invalid');

-- --------------------------------------------------------

--
-- Table structure for table `send`
--

CREATE TABLE `send` (
  `mid` int(3) NOT NULL,
  `userid` int(3) NOT NULL,
  `msg` varchar(255) NOT NULL,
  `rid` int(3) NOT NULL,
  `pid` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `send`
--

INSERT INTO `send` (`mid`, `userid`, `msg`, `rid`, `pid`) VALUES
(22, 3, 'i am interested in your product', 2, 11),
(23, 2, 'i am interested in your product', 3, 25);

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `id` int(11) NOT NULL,
  `cid` int(3) NOT NULL,
  `subname` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `subcategory`
--

INSERT INTO `subcategory` (`id`, `cid`, `subname`, `status`) VALUES
(1, 1, 'mobile', 'active'),
(2, 1, 'ac', 'active'),
(3, 2, 'normal', 'active'),
(4, 8, 'normal', 'active'),
(5, 2, 'luxury', 'active'),
(6, 8, 'sport', 'active'),
(7, 3, 'bed', 'active'),
(8, 3, 'sofa', 'active'),
(16, 8, 'super', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `delete`
--
ALTER TABLE `delete`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package`
--
ALTER TABLE `package`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package_buy`
--
ALTER TABLE `package_buy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`pid`),
  ADD KEY `userid` (`userid`);

--
-- Indexes for table `product-image`
--
ALTER TABLE `product-image`
  ADD PRIMARY KEY (`imageid`);

--
-- Indexes for table `reason`
--
ALTER TABLE `reason`
  ADD PRIMARY KEY (`rid`);

--
-- Indexes for table `send`
--
ALTER TABLE `send`
  ADD PRIMARY KEY (`mid`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `area`
--
ALTER TABLE `area`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `delete`
--
ALTER TABLE `delete`
  MODIFY `did` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `package`
--
ALTER TABLE `package`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `package_buy`
--
ALTER TABLE `package_buy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `pid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `product-image`
--
ALTER TABLE `product-image`
  MODIFY `imageid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `reason`
--
ALTER TABLE `reason`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `send`
--
ALTER TABLE `send`
  MODIFY `mid` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `subcategory`
--
ALTER TABLE `subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `login` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
