-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2022 at 07:50 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hla`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `display_patient` ()  BEGIN 
SELECT * FROM patient;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `Admin_Name` varchar(100) NOT NULL,
  `Admin_Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`Admin_Name`, `Admin_Password`) VALUES
('Admin', 'admin321');

-- --------------------------------------------------------

--
-- Table structure for table `donate`
--

CREATE TABLE `donate` (
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Birth_Date` varchar(10) NOT NULL,
  `Contact_Number` bigint(10) NOT NULL,
  `Email_Id` varchar(30) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Amount` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `donate`
--

INSERT INTO `donate` (`First_Name`, `Last_Name`, `Gender`, `Birth_Date`, `Contact_Number`, `Email_Id`, `Address`, `Amount`) VALUES
('Reginald', 'Kenneth Dwight', 'Male', '1991-09-11', 869542107, '11dwight@gmail.com', 'Paris', 85210),
('Anirudh', 'Rao', 'Male', '2022-02-23', 9874452103, 'a@gmail.com', 'Bangalore', 5600),
('Akshy', 'Sharma', 'Male', '2003-01-02', 8974563210, 'aks@gmail.com', 'Bangalore', 5842),
('Anna', 'Hans', 'Female', '2009-01-07', 8798974520, 'an@gmail.com', 'Delhi', 6000),
('Ashwin', 'Srikar', 'Male', '2000-06-08', 8569721054, 'ashwin@gmail.com', 'UK', 25410),
('George', 'Bob', 'Male', '2014-07-17', 8974563210, 'bob@gmail.com', 'New york', 56000),
('Cary', 'Grant', 'Other', '1990-07-08', 9866547230, 'grant08@hotmail.com', 'Denver', 85420),
('Guru', 'Thakur', 'Male', '1994-01-06', 9874563310, 'guru1994@yahoo.com', 'Allahabad', 2584),
('Hemanth', 'Sundar', 'Male', '1988-06-24', 9666325874, 'hemanth06@gmail.com', 'Greater Noida', 65420),
('Sophia', 'Loren', 'Female', '2012-12-22', 9899654201, 'loren2012@hotmail.com', 'Vienna', 4520),
('George', 'Mason', 'Male', '2000-02-02', 9875623145, 'mason@gmail.com', 'California', 56822),
('Nandini', 'Kamath', 'Female', '1992-11-12', 9123689760, 'nan12@gamil.com', 'Chennai', 45260),
('Charlotte', 'Patel', 'Female', '1986-05-06', 8752140301, 'patel05@hotmail.com', 'Mysore', 5000),
('Rajendra', 'Ahuja', 'Male', '1985-11-04', 9865214714, 'rajendra04@yahoo.com', 'Munar', 9800),
('Saketh', 'Rao', 'Male', '1990-08-10', 8965741230, 'sak10@yahoo.com', 'Delhi', 9850),
('Mithul', 'Sharma', 'Male', '2006-08-11', 8883339562, 'sharma@gmail.com', 'Pune', 25600),
(' Nyra', 'Shetty', 'Female', '1991-02-01', 9888564712, 'shetty@gmail.com', 'Jammu and Kashmir', 6585),
('Suniddhi', 'Archaya', 'Female', '1992-08-20', 9652314702, 'suni1992@gmail.com', 'Tumkur', 6520),
('Natalie', 'Wood', 'Other', '1983-11-18', 8964712325, 'wood83@gmail.com', 'Tokyo', 9858);

--
-- Triggers `donate`
--
DELIMITER $$
CREATE TRIGGER `insertLog` AFTER INSERT ON `donate` FOR EACH ROW INSERT INTO logs_donate VALUES(null,new.Email_Id,new.Amount,'Inserted',NOW())
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `logs_donate`
--

CREATE TABLE `logs_donate` (
  `Id` int(11) NOT NULL,
  `Email_Id` varchar(30) NOT NULL,
  `Amount` int(20) NOT NULL,
  `Action` varchar(30) NOT NULL,
  `cdate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `logs_donate`
--

INSERT INTO `logs_donate` (`Id`, `Email_Id`, `Amount`, `Action`, `cdate`) VALUES
(11, 'bob@gmail.com', 56000, 'Inserted', '2022-01-20 11:02:27'),
(12, 'an@gmail.com', 6000, 'Inserted', '2022-01-20 11:03:47'),
(13, 'sharma@gmail.com', 25600, 'Inserted', '2022-01-20 11:05:08'),
(14, 'a@gmail.com', 5600, 'Inserted', '2022-01-20 12:10:55'),
(15, 'alex@gmail.co.us', 258100, 'Inserted', '2022-01-30 20:02:10'),
(16, 'mason@gmail.com', 56822, 'Inserted', '2022-01-31 00:17:24'),
(17, 'aks@gmail.com', 5842, 'Inserted', '2022-01-31 00:18:18'),
(18, 'guru1994@yahoo.com', 2584, 'Inserted', '2022-01-31 11:37:35'),
(19, 'sak10@yahoo.com', 9850, 'Inserted', '2022-01-31 11:41:50'),
(20, 'hemanth06@gmail.com', 65420, 'Inserted', '2022-01-31 11:43:28'),
(21, 'shetty@gmail.com', 6585, 'Inserted', '2022-01-31 11:44:48'),
(22, 'grant08@hotmail.com', 85420, 'Inserted', '2022-01-31 11:46:50'),
(23, 'loren2012@hotmail.com', 4520, 'Inserted', '2022-01-31 11:48:40'),
(24, '11dwight@gmail.com', 85210, 'Inserted', '2022-01-31 11:50:21'),
(25, 'wood83@gmail.com', 9858, 'Inserted', '2022-01-31 11:51:41'),
(26, 'patel05@hotmail.com', 5000, 'Inserted', '2022-01-31 11:54:47'),
(27, 'suni1992@gmail.com', 6520, 'Inserted', '2022-01-31 11:56:23'),
(28, 'nan12@gamil.com', 45260, 'Inserted', '2022-01-31 11:57:31'),
(29, 'ashwin@gmail.com', 25410, 'Inserted', '2022-02-03 22:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `medical_info`
--

CREATE TABLE `medical_info` (
  `Email_Id` varchar(30) NOT NULL,
  `HLA_Type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `medical_info`
--

INSERT INTO `medical_info` (`Email_Id`, `HLA_Type`) VALUES
('2007sophia@gmail.com', 'HLA-B'),
('ahuja07@hotmail.com', 'HLA-B'),
('alexa@gmail.com.com', 'HLA-DR'),
('anne@gmail.com', 'HLA-A'),
('grant@gmail.com', 'HLA-B'),
('gthakur14@gmail.com', 'HLA-DR'),
('john@gmail.com', 'HLA-A'),
('nyra1999@gmail.com', 'HLA-DR'),
('ol@gmail.com', 'HLA-A'),
('raj@yahoo.com', 'HLA-DR'),
('reddy@yahoo.com', 'HLA-B'),
('sams@hotmail.com', 'HLA-A'),
('sharma06@gmail.com', 'HLA-A'),
('shree@gmail.com', 'HLA-A'),
('sun2006@gmail.com', 'HLA-DR'),
('wood04@gmail.com', 'HLA-B');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `First_Name` varchar(50) NOT NULL,
  `Last_Name` varchar(50) NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Birth_Date` varchar(10) NOT NULL,
  `Contact_Number` bigint(10) NOT NULL,
  `Email_Id` varchar(30) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Hospital_Name` varchar(50) NOT NULL,
  `Blood_Group` varchar(5) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `HLA_Type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`First_Name`, `Last_Name`, `Gender`, `Birth_Date`, `Contact_Number`, `Email_Id`, `Address`, `Hospital_Name`, `Blood_Group`, `Password`, `HLA_Type`) VALUES
('Sophia', 'Jackson', 'Other', '2007-06-06', 9658742154, '2007sophia@gmail.com', 'London', 'St. Bartholomews Hospital', 'B+ve', 'sop2007', 'HLA-B'),
('Rajendra', 'Ahuja', 'Male', '1997-02-07', 9865324712, 'ahuja07@hotmail.com', 'Allahabad', 'St Thomas', 'A+ve', '2584ahuj', 'HLA-B'),
('Alexa', 'Snow', 'Female', '2015-06-24', 7896541230, 'alexa@gmail.com', 'New England', 'The Johns Hopkins', 'O+ve', '123450', 'HLA-DR'),
('Anne', 'Frank', 'Female', '2007-06-21', 9875632418, 'anne@gmail.com', 'Ohio', 'Maya Clinic', 'AB-ve', 'anneohio', 'HLA-A'),
('Ashwin', 'Srikar', 'Male', '2005-10-13', 8989745320, 'ashwin@gmail.com', 'Hyderabad', 'Andhra State Clinic', 'B-ve', 'ash321', 'HLA-B'),
('Cary', 'Grant', 'Male', '1998-10-21', 9637748250, 'grant@gmail.com', 'Denver', 'North York General Hospital', 'O+ve', 'grant1021', 'HLA-A'),
('Guru', 'Thakur', 'Male', '1991-11-14', 8965412307, 'gthakur14@gmail.com', 'Durham', 'Duke', 'B-ve', 'gthakur1991', 'HLA-DR'),
('John', 'Smith', 'Male', '1997-05-15', 9874563211, 'john@gmail.com', 'Bangalore', 'Columbia', 'AB+ve', '12345', 'HLA-A'),
('Nyra', 'Shetty', 'Female', '1999-11-19', 8754210365, 'nyra1999@gmail.com', 'Verona', 'Ospedale Borgo Trento', 'B+ve', 'nyra1999', 'HLA-DR'),
('Olivia', 'Jack', 'Female', '2017-07-13', 9874563210, 'ol@gmail.com', 'Girinagar, Bangalore', 'Apollo', 'O-ve', '1235', 'HLA-A'),
('Nandini', 'Reddy', 'Female', '2004-05-04', 8954712032, 'reddy@yahoo.com', 'Gurgaon', 'Medanta The Medicity', 'A-ve', 'reddy0504', 'HLA-B'),
('Anglina', 'Sams', 'Female', '1997-07-17', 9856147741, 'sams@hotmali.com', 'Tokyo', 'Kameda Medical Center', 'B+ve', '19970717', 'HLA-A'),
('Mithul', 'Sharma', 'Male', '1990-06-06', 8957413201, 'sharma06@gmail.com', 'Pune', 'UCSF Medical Center', 'AB+ve', 'mithul66', 'HLA-A'),
('Shree', 'Latha', 'Other', '2004-01-22', 8796532410, 'shree@gamil.com', 'Mumbai', 'Shivaji', 'B+ve', '03214', 'HLA-A'),
('Hemanth', 'Sundar', 'Male', '2006-11-18', 8974510021, 'sun2006@gmail.com', 'New Delhi', 'All India Institute of Medical Sciences', 'O+ve', 'sundar11818', 'HLA-DR'),
('Natalie', 'Wood', 'Other', '1988-06-04', 9855232210, 'wood04@gmail.com', 'Bergen', 'Haukeland Universitetssykehus', 'O-ve', '041988', 'HLA-B');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donate`
--
ALTER TABLE `donate`
  ADD PRIMARY KEY (`Email_Id`);

--
-- Indexes for table `logs_donate`
--
ALTER TABLE `logs_donate`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `medical_info`
--
ALTER TABLE `medical_info`
  ADD PRIMARY KEY (`Email_Id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`Email_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logs_donate`
--
ALTER TABLE `logs_donate`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
