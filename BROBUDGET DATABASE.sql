-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2025 at 10:31 AM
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
-- Database: `brobudget`
--
CREATE DATABASE IF NOT EXISTS `brobudget` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `brobudget`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `ADMIN_ID` int(4) NOT NULL,
  `FIRSTNAME` varchar(255) NOT NULL,
  `LASTNAME` varchar(255) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`ADMIN_ID`, `FIRSTNAME`, `LASTNAME`, `EMAIL`, `PASSWORD`) VALUES
(1001, 'ADIB', 'ZUHAIRI', 'adibfz04@gmail.com', '$2y$10$LJSFCzwZk17yTr4a.1qMmO/yqimAbqGUiHeB0vyrEG/1m4bq.D0OC'),
(1002, 'SHAUQI', 'OTHMAN', 'shauqiOthman2510@gmail.com', '$2y$10$7RV1e1IutZNmp56GQDxcK.Sk52JFrIKmWODiyAk1Ql1.PQ3kZA1bG'),
(1003, 'IZZAT', 'MOHAMAD', 'izzatmd0101@gmail.com', '$2y$10$59xyQYSOdSHvzJzibhIf.OHNA46f1CfygmpFWFIs7CZ1tLRPwUdXK'),
(1004, 'NAUFAL', 'BAKRI', 'naufalBakri2312@gmail.com', '$2y$10$ED0BGPBknGN.Ix5FNbBdRe7g/NQ.Hu13cDYRF.FzgWjNvt1E6aqxa'),
(1010, 'MOHAMAD ADIB FAWZAN', 'MOHD ZUHAIRI', 'adibfwznxxx48@gmail.com', '$2y$10$zk58.MMVsmwS6R11q1422eUsqx6oVfxVZjtxmvTkUnWzY6OFT9cqu');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `COMPLAINT_ID` int(11) NOT NULL,
  `DESCRIPTION` text NOT NULL,
  `DATE_TIME` timestamp NOT NULL DEFAULT current_timestamp(),
  `REPLY` text DEFAULT NULL,
  `IS_READ` tinyint(1) NOT NULL,
  `USER_ID` bigint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint`
--

INSERT INTO `complaint` (`COMPLAINT_ID`, `DESCRIPTION`, `DATE_TIME`, `REPLY`, `IS_READ`, `USER_ID`) VALUES
(6, 'The system is not secure enough. Maybe try improved it next time.\r\n', '2025-06-13 03:17:18', 'We\'re still new in this system. Thank you for your feedback! We\'re trying our best to improve it :)', 1, 33),
(7, 'The interface is too childish.', '2025-06-13 03:17:51', 'Thank you for your feedback, we will come up with a new and fresh interface in the next update. Stay tuned!', 1, 33),
(8, 'The system lighting is too dark. Make it clearer!!!!\r\n', '2025-06-13 03:19:08', 'We still working on it. Thank you for your feedback!', 1, 33),
(12, 'saya tk ingt password', '2025-06-15 02:38:34', 'okay nanti saya buat', 1, 36),
(14, 'The function is a bit difficult\r\n', '2025-07-06 19:26:21', 'We will try to improve our system', 1, 37),
(15, 'No have', '2025-07-08 06:13:57', NULL, 0, 38);

-- --------------------------------------------------------

--
-- Table structure for table `financial_record`
--

CREATE TABLE `financial_record` (
  `RECORD_ID` bigint(4) NOT NULL,
  `INCOME` double NOT NULL,
  `SPENDING` double DEFAULT NULL,
  `BALANCE` double DEFAULT NULL,
  `USER_ID` bigint(4) NOT NULL,
  `REPORT_ID` int(11) NOT NULL,
  `ACADEMIC_AMOUNT` double DEFAULT NULL,
  `FOOD_AMOUNT` double DEFAULT NULL,
  `TRANSPORT_AMOUNT` double DEFAULT NULL,
  `TECH_AMOUNT` double DEFAULT NULL,
  `CARE_AMOUNT` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `financial_record`
--

INSERT INTO `financial_record` (`RECORD_ID`, `INCOME`, `SPENDING`, `BALANCE`, `USER_ID`, `REPORT_ID`, `ACADEMIC_AMOUNT`, `FOOD_AMOUNT`, `TRANSPORT_AMOUNT`, `TECH_AMOUNT`, `CARE_AMOUNT`) VALUES
(11, 1000, 367, 633, 21, 10, 220, 450, 140, 324, 30),
(12, 2000, 776, 1224, 20, 11, 340, 580, 640, 335, 45),
(14, 1234, 575, 659, 20, 13, 1040, 750, 690, 357, 140),
(15, 5000, 1547, 3453, 20, 14, 2040, 870, 920, 480, 214),
(16, 123, 60, 63, 20, 15, 2060, 880, 930, 490, 224),
(17, 1234, 660, 574, 20, 16, 200, 100, 120, 110, 130),
(18, 1234, 1205, 29, 20, 17, 200, 130, 205, 250, 420),
(19, 3000, 500, 2500, 20, 18, 0, 0, 0, 0, 500),
(24, 750, 886.25, -136.25, 34, 23, 10.416666666667, 530, 200.83333333333, 50, 95),
(26, 1700, 642.5, 1057.5, 33, 25, 15.833333333333, 412, 55, 76.333333333333, 83.333333333333),
(27, 750, 607.5, 142.5, 36, 26, 10.833333333333, 250, 201.66666666667, 50, 95),
(28, 1000, 304, 696, 33, 27, 34, 120, 20, 50, 80),
(29, 500, 395, 105, 33, 28, 30, 130, 62, 48, 125),
(30, 2200, 845, 1355, 37, 29, 40, 535, 80, 95, 95);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `REGISTRATION_ID` bigint(4) NOT NULL,
  `FIRSTNAME` varchar(255) NOT NULL,
  `LASTNAME` varchar(255) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `PHONE_NUM` varchar(20) DEFAULT NULL,
  `PASSWORD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`REGISTRATION_ID`, `FIRSTNAME`, `LASTNAME`, `EMAIL`, `PHONE_NUM`, `PASSWORD`) VALUES
(20, 'Ahmad', 'Naufal', 'nauffaall@gmail.com', '0179147681', '$2y$10$nXQlrCv99MOHaIpr/I56HORn1XlGKB744t5c20sKOqNeD/nUWqLMK'),
(21, 'Adibuddin', 'Fawzaniah', 'adibuddin@gmail.com', '0123456789', '$2y$10$4cNqdLvq4pdcOeW3XzKy1OJkkOLZO9haibkuJu8p6NJ1OGfFk14VG'),
(33, 'MOHAMAD', 'ZUHAIRI', 'adibfz04@gmail.com', '01155550265', '$2y$10$f6Ih28SVqg4VOJqkCRlNNeEwnuNjDWkkyPVvWjaGoIiwTtfl4QW.C'),
(34, 'Izzat', 'Mohamad', 'izzatmohamad@gmail.com', '0179146014', '$2y$10$9NQ7MPWGCrUxjwtN4wX/FeVQyecY.qD6/6KuzCViB1VdnPxbseAfa'),
(36, 'JUKI', 'JOKIE', 'juki04@gmail.com', '01155550265', '$2y$10$JMQk54Qm3xXxz1Nj3l3oP.cFkJfp9y10FP4vxbrlcn6LgkKJHebqy'),
(37, 'Adibun', 'Fawzan', 'adibf04@gmail.com', '013 939 4408', '$2y$10$dNV.oiiH8CNOnqy0a6xi1u6r2uZHSuRlxS0gJmjH.V0J/qGs1FOai'),
(38, 'Noor Ashafiqa', 'Zamani', 'ashafiqa@uitm.edu.my', '017922118', '$2y$10$1jEtbVdwqxYtpx3YW2MJPOwH614.CwaqzymaTylGQgmtDyJlx.dyS');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `REPORT_ID` int(11) NOT NULL,
  `DATE_TIME` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`REPORT_ID`, `DATE_TIME`) VALUES
(1, '2025-05-15 14:41:53'),
(2, '2025-05-15 14:42:39'),
(3, '2025-05-17 10:31:33'),
(4, '2025-05-17 10:32:53'),
(5, '2025-05-17 10:34:42'),
(6, '2025-05-17 10:35:11'),
(7, '2025-05-17 10:35:33'),
(8, '2025-05-20 01:28:28'),
(9, '2025-05-27 09:21:23'),
(10, '2025-05-27 09:26:18'),
(11, '2025-05-27 09:42:51'),
(12, '2025-05-27 09:56:27'),
(13, '2025-05-27 09:58:10'),
(14, '2025-05-27 10:00:01'),
(15, '2025-05-27 10:04:34'),
(16, '2025-05-27 10:10:08'),
(17, '2025-05-27 10:14:03'),
(18, '2025-05-27 10:15:54'),
(19, '2025-05-29 04:19:19'),
(20, '2025-06-06 14:00:37'),
(21, '2025-06-11 15:00:47'),
(22, '2025-06-11 23:08:09'),
(23, '2025-06-12 05:40:00'),
(24, '2025-06-12 07:37:03'),
(25, '2025-06-13 13:41:42'),
(26, '2025-06-15 02:42:06'),
(27, '2025-06-19 09:45:59'),
(28, '2025-06-28 13:47:07'),
(29, '2025-07-06 19:25:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`ADMIN_ID`),
  ADD UNIQUE KEY `EMAIL` (`EMAIL`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`COMPLAINT_ID`),
  ADD KEY `USER_ID` (`USER_ID`);

--
-- Indexes for table `financial_record`
--
ALTER TABLE `financial_record`
  ADD PRIMARY KEY (`RECORD_ID`),
  ADD KEY `FK_REPORT_ID` (`REPORT_ID`),
  ADD KEY `FK_USER_ID` (`USER_ID`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`REGISTRATION_ID`),
  ADD UNIQUE KEY `EMAIL` (`EMAIL`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`REPORT_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `ADMIN_ID` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1012;

--
-- AUTO_INCREMENT for table `complaint`
--
ALTER TABLE `complaint`
  MODIFY `COMPLAINT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `financial_record`
--
ALTER TABLE `financial_record`
  MODIFY `RECORD_ID` bigint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `REGISTRATION_ID` bigint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `REPORT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaint`
--
ALTER TABLE `complaint`
  ADD CONSTRAINT `complaint_ibfk_1` FOREIGN KEY (`USER_ID`) REFERENCES `registration` (`REGISTRATION_ID`);

--
-- Constraints for table `financial_record`
--
ALTER TABLE `financial_record`
  ADD CONSTRAINT `FK_REPORT_ID` FOREIGN KEY (`REPORT_ID`) REFERENCES `report` (`REPORT_ID`),
  ADD CONSTRAINT `FK_USER_ID` FOREIGN KEY (`USER_ID`) REFERENCES `registration` (`REGISTRATION_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
