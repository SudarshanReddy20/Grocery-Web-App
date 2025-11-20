-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2023 at 11:48 AM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 7.0.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vsmdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `state_code` char(2) NOT NULL,
  `city_name` varchar(20) NOT NULL,
  `sales_amt` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tblcourse`
--

CREATE TABLE `tblcourse` (
  `coursecode` varchar(10) NOT NULL,
  `course` varchar(20) NOT NULL,
  `programcode` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcourse`
--

INSERT INTO `tblcourse` (`coursecode`, `course`, `programcode`) VALUES
('CSE', 'CSE', 'ENGG'),
('ECE', 'ECE', 'ENGG'),
('MATHS', 'MATHS', 'DEG'),
('MECH', 'mech', 'ENGG'),
('PHY', 'PHY', 'DEG');

-- --------------------------------------------------------

--
-- Table structure for table `tbldept`
--

CREATE TABLE `tbldept` (
  `deptcode` varchar(5) NOT NULL,
  `deptname` varchar(30) NOT NULL,
  `location` varchar(10) NOT NULL,
  `estddate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbldept`
--

INSERT INTO `tbldept` (`deptcode`, `deptname`, `location`, `estddate`) VALUES
('fgfdg', 'bvnvnbvbnv', 'bvnv', '2023-08-18'),
('jjjjj', 'fgdgfdf', 'kjkjkjk', '2023-08-22');

-- --------------------------------------------------------

--
-- Table structure for table `tblprograms`
--

CREATE TABLE `tblprograms` (
  `programcode` varchar(8) NOT NULL,
  `program` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblprograms`
--

INSERT INTO `tblprograms` (`programcode`, `program`) VALUES
('DEG', 'DEGREE'),
('DIPLO', 'DIPLOMA'),
('ENGG', 'ENGGRING'),
('PG', 'PG');

-- --------------------------------------------------------

--
-- Table structure for table `tblstudentreg`
--

CREATE TABLE `tblstudentreg` (
  `programcode` varchar(8) NOT NULL,
  `coursecode` varchar(8) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `age` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblstudentreg`
--

INSERT INTO `tblstudentreg` (`programcode`, `coursecode`, `name`, `email`, `age`) VALUES
('DEG', 'MATHS', 'sri', 'def@gmail.com', 23),
('DEG', 'MATHS', 'sri', 'sr23i@gmail.com', 18),
('DEG', 'MATHS', 'raju', 'tt76tt555@g.com', 34),
('DEG', 'MATHS', 'ttttytuyrytrytr', 'tt76tt6555@g.com', 34),
('ENGG', 'ECE', 'jghgjghjghj', 'tt76tt777555@g.com', 66),
('DEG', 'MATHS', 'jghgjghjghj', 'tt76tt7n77555@g.com', 54),
('ENGG', 'CSE', 'jghgjghjghj', 'tt76tt@g.com', 65),
('DEG', 'MATHS', 'tttt', 'tt7tt@g.com', 45),
('DEG', 'MATHS', 'tttt', 'tttt@g.com', 43),
('DEG', 'MATHS', 'tttt', 'tttte@g.com', 54),
('ENGG', 'mech', 'rsssssssss', 'tttteyyy@g.com', 444);

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `username` varchar(20) NOT NULL,
  `password` varchar(60) NOT NULL,
  `level` varchar(10) NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`username`, `password`, `level`, `userid`) VALUES
('a', '0cc175b9c0f1b6a831c399e269772661', 'admin', 1),
('b', '92eb5ffee6ae2fec3ad71c777531578f', 'user', 2),
('c', '4a8a08f09d37b73795649038408b5f33', 'gst', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`state_code`,`city_name`);

--
-- Indexes for table `tblcourse`
--
ALTER TABLE `tblcourse`
  ADD PRIMARY KEY (`coursecode`),
  ADD KEY `p_c_fk` (`programcode`);

--
-- Indexes for table `tbldept`
--
ALTER TABLE `tbldept`
  ADD PRIMARY KEY (`deptcode`);

--
-- Indexes for table `tblprograms`
--
ALTER TABLE `tblprograms`
  ADD PRIMARY KEY (`programcode`);

--
-- Indexes for table `tblstudentreg`
--
ALTER TABLE `tblstudentreg`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblcourse`
--
ALTER TABLE `tblcourse`
  ADD CONSTRAINT `p_c_fk` FOREIGN KEY (`programcode`) REFERENCES `tblprograms` (`programcode`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
