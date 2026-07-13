-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2026 at 05:04 PM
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
-- Database: `college`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `period` int(11) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  `staff` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `department`, `year`, `subject`, `attendance_date`, `period`, `status`, `staff`) VALUES
(16, 7, 'CSE', 'final year', 'maths', '2026-03-02', 1, 'Present', 'ucer2008'),
(17, 10, 'CSE', 'final year', 'maths', '2026-03-02', 1, 'Present', 'ucer2008'),
(18, 8, 'CSE', 'final year', 'maths', '2026-03-02', 1, 'Present', 'ucer2008'),
(19, 9, 'CSE', 'final year', 'maths', '2026-03-02', 1, 'Present', 'ucer2008'),
(20, 11, 'CSE', 'final year', 'maths', '2026-03-02', 1, 'Present', 'ucer2008'),
(22, 7, 'CSE', 'final year', 'maths', '2026-03-02', 2, 'Present', 'ucer2008'),
(24, 10, 'CSE', 'final year', 'maths', '2026-03-02', 2, 'Present', 'ucer2008'),
(25, 8, 'CSE', 'final year', 'maths', '2026-03-02', 2, 'Present', 'ucer2008'),
(26, 9, 'CSE', 'final year', 'maths', '2026-03-02', 2, 'Present', 'ucer2008'),
(27, 11, 'CSE', 'final year', 'maths', '2026-03-02', 2, 'Present', 'ucer2008'),
(28, 7, 'CSE', 'final year', 'english', '2026-02-20', 1, 'Present', 'ucer2008'),
(29, 10, 'CSE', 'final year', 'english', '2026-02-20', 1, 'Present', 'ucer2008'),
(30, 8, 'CSE', 'final year', 'english', '2026-02-20', 1, 'Present', 'ucer2008'),
(31, 9, 'CSE', 'final year', 'english', '2026-02-20', 1, 'Present', 'ucer2008'),
(32, 11, 'CSE', 'final year', 'english', '2026-02-20', 1, 'Present', 'ucer2008'),
(33, 7, 'CSE', 'final year', 'maths', '2026-03-07', 6, 'Present', 'ucer2008'),
(34, 10, 'CSE', 'final year', 'maths', '2026-03-07', 6, 'Present', 'ucer2008'),
(35, 8, 'CSE', 'final year', 'maths', '2026-03-07', 6, 'Absent', 'ucer2008'),
(36, 9, 'CSE', 'final year', 'maths', '2026-03-07', 6, 'Absent', 'ucer2008'),
(37, 11, 'CSE', 'final year', 'maths', '2026-03-07', 6, 'Present', 'ucer2008'),
(38, 15, 'CSE', 'third year', 'tamil', '2026-03-06', 1, 'Absent', 'ucer2008'),
(39, 15, 'CSE', 'third year', 'tamil', '2026-03-06', 3, 'Present', 'ucer2008'),
(40, 15, 'CSE', 'third year', 'tamil', '2026-03-06', 4, 'Absent', 'ucer2008'),
(43, 7, 'CSE', 'final year', 'tamil', '2026-03-01', 1, 'Present', NULL),
(44, 8, 'CSE', 'final year', 'tamil', '2026-03-01', 2, 'Present', NULL),
(45, 11, 'CSE', 'final year', 'tamil', '2026-03-01', 3, 'Present', NULL),
(46, 7, 'CSE', 'final year', 'english', '2026-03-05', 7, 'Present', NULL),
(47, 10, 'CSE', 'final year', 'english', '2026-03-05', 7, 'Absent', NULL),
(48, 8, 'CSE', 'final year', 'english', '2026-03-05', 7, 'Present', NULL),
(49, 9, 'CSE', 'final year', 'english', '2026-03-05', 7, 'Absent', NULL),
(50, 11, 'CSE', 'final year', 'english', '2026-03-05', 7, 'Present', NULL),
(51, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 1, 'Present', NULL),
(52, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 2, 'Present', NULL),
(53, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 3, 'Present', NULL),
(54, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 4, 'Absent', NULL),
(55, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 5, 'Absent', NULL),
(56, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 6, 'Absent', NULL),
(57, 15, 'CSE', 'third year', 'tamil', '2026-02-12', 7, 'Absent', NULL),
(58, 15, 'CSE', 'third year', 'tamil', '2026-02-05', 6, 'Present', NULL),
(59, 15, 'CSE', 'third year', 'tamil', '2026-02-05', 7, 'Present', NULL),
(60, 14, 'MECH', 'final year', 'maths', '2026-03-02', 6, 'Absent', NULL),
(61, 14, 'MECH', 'final year', 'maths', '2026-03-02', 7, 'Absent', NULL),
(62, 7, 'CSE', 'final year', 'tamil', '2026-03-02', 6, 'Present', NULL),
(63, 7, 'CSE', 'final year', 'tamil', '2026-03-02', 7, 'Present', NULL),
(64, 10, 'CSE', 'final year', 'tamil', '2026-03-02', 6, 'Present', NULL),
(65, 8, 'CSE', 'final year', 'tamil', '2026-03-02', 6, 'Present', NULL),
(66, 9, 'CSE', 'final year', 'tamil', '2026-03-02', 6, 'Present', NULL),
(67, 11, 'CSE', 'final year', 'tamil', '2026-03-02', 6, 'Present', NULL),
(68, 14, 'MECH', 'final year', 'english', '2026-03-02', 1, 'Present', NULL),
(69, 14, 'MECH', 'final year', 'english', '2026-03-02', 2, 'Absent', NULL),
(70, 14, 'MECH', 'final year', 'english', '2026-03-02', 3, 'Absent', NULL),
(71, 14, 'MECH', 'final year', 'english', '2026-03-02', 4, 'Present', NULL),
(72, 14, NULL, NULL, 'maths', '0000-00-00', 1, 'Present', NULL),
(73, 14, NULL, NULL, 'maths', '0000-00-00', 2, 'Present', NULL),
(74, 14, NULL, NULL, 'maths', '0000-00-00', 3, 'Absent', NULL),
(75, 14, NULL, NULL, 'maths', '0000-00-00', 4, 'Present', NULL),
(76, 7, 'CSE', 'final year', 'maths', '2026-03-02', 3, 'Present', NULL),
(77, 10, 'CSE', 'final year', 'maths', '2026-03-02', 3, 'Absent', NULL),
(78, 8, 'CSE', 'final year', 'maths', '2026-03-02', 3, 'Present', NULL),
(79, 9, 'CSE', 'final year', 'maths', '2026-03-02', 3, 'Absent', NULL),
(80, 11, 'CSE', 'final year', 'maths', '2026-03-02', 3, 'Present', NULL),
(81, 7, 'CSE', 'final year', 'os', '2026-03-23', 1, 'Present', NULL),
(82, 10, 'CSE', 'final year', 'os', '2026-03-23', 1, 'Present', NULL),
(83, 8, 'CSE', 'final year', 'os', '2026-03-23', 1, 'Present', NULL),
(84, 9, 'CSE', 'final year', 'os', '2026-03-23', 1, 'Present', NULL),
(85, 11, 'CSE', 'final year', 'os', '2026-03-23', 1, 'Present', NULL),
(86, 7, 'CSE', 'final year', 'maths', '2026-04-06', 2, 'Present', NULL),
(87, 7, 'CSE', 'final year', 'maths', '2026-04-06', 1, 'Present', NULL),
(88, 8, 'CSE', 'final year', 'maths', '2026-04-06', 1, 'Present', NULL),
(89, 9, 'CSE', 'final year', 'maths', '2026-04-06', 1, 'Absent', NULL),
(90, 7, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Present', NULL),
(91, 20, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Absent', NULL),
(92, 10, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Present', NULL),
(93, 21, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Present', NULL),
(94, 8, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Absent', NULL),
(95, 9, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Present', NULL),
(96, 11, 'CSE', 'final year', 'maths', '2026-05-15', 1, 'Present', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `book_name` varchar(200) DEFAULT NULL,
  `book_code` varchar(255) NOT NULL,
  `author` varchar(200) DEFAULT NULL,
  `total_quantity` int(11) DEFAULT NULL,
  `available_quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `book_name`, `book_code`, `author`, `total_quantity`, `available_quantity`) VALUES
(1, 'oops', '2345', 'uma', 10, 10),
(2, 'discrete maths', '6789', 'robert', 10, 10),
(3, 'professional english', '8220', 'shakespeare', 5, 5),
(4, 'discrete maths', '', 'robert', 10, 10),
(5, 'english', '2588', 'shakespeare', 5, 5),
(6, 'tamil', '9130', 'vishnukanth', 15, 15);

-- --------------------------------------------------------

--
-- Table structure for table `college`
--

CREATE TABLE `college` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `mobile_no` int(11) NOT NULL,
  `father_name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pincode` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `college`
--

INSERT INTO `college` (`id`, `student_name`, `email`, `course`, `department`, `mobile_no`, `father_name`, `address`, `pincode`) VALUES
(10, 'Swetha S', 'swe435@gmail.com', 'BE', 'CSE', 2147483647, 'Sevugaperumal ', '11,karaikudi,sivagangai(dt)', 630305),
(32, 'Abinaya R', 'abi822025@gmail.com', 'BE', 'CSE', 2147483647, 'Rajappa ', '11,Aranthangi', 614616),
(45, 'Atchaya', 'atchaya2007@gmail.com', 'Bsc', 'Biotech', 988677578, 'Rajappa ', '11,Aranthangi', 614616),
(46, 'Mani', 'mani04@gmail.com', 'BE', 'Ece', 768787979, 'Sivakumar', 'Tiruvapadi', 614616),
(48, 'Sushmitha', 'susi28@gmail.com', 'Bsc', 'Nursing', 766328738, 'Jeyaraman', 'karaikudi', 630305),
(52, 'Sugasini', 'suga93@gmail.com', 'MA', 'Education', 2147483647, 'Jeyaraman', 'karaikudi', 630305),
(53, 'Sugasini', 'suga93@gmail.com', 'Med', 'Education', 878664689, 'Jeyaraman', 'karaikudi', 630305);

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `complaint_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `reg_no` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complaint_id`, `name`, `reg_no`, `department`, `type`, `location`, `description`, `image`, `status`, `created_at`, `remarks`) VALUES
(1, 'CMP72113', 'abinaya', '978675', 'Computer Science and Engineering', 'Infrastructure', '', 'KHKGHGJ', '', 'Resolved', '2026-04-12 15:10:13', ''),
(2, 'CMP74901', 'abinaya', '978675', 'Computer Science and Engineering', 'Infrastructure', '22', 'retrefg', '', 'Pending', '2026-04-15 10:44:27', ''),
(3, 'CMP12800', 'abinaya', '978675', 'Computer Science and Engineering', 'Academic', '22', 'hhjok', '', 'In Progress', '2026-06-22 08:07:46', ''),
(4, 'CMP93541', 'Swetha', '913022104022', 'Computer Science and Engineering', 'Library', 'books are damaged', 'Most of the books are missing', '', 'Pending', '2026-05-15 14:40:13', ''),
(5, 'CMP54584', 'kaviya k', '913022104013', 'Computer Science and Engineering', 'Infrastructure', '1st floor', 'Some building damages', '', 'Pending', '2026-05-15 14:52:10', ''),
(6, 'CMP57443', 'Ram', '913022104008', 'Computer Science and Engineering', 'IT Support', '1st floor', 'wifi password is changed', '', 'Resolved', '2026-06-22 08:07:52', '');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `id` int(11) NOT NULL,
  `ProgrammeA` varchar(255) NOT NULL,
  `std1` int(11) NOT NULL,
  `Number_of_boys` int(11) NOT NULL,
  `Number_of_girls` int(11) NOT NULL,
  `Total` int(11) NOT NULL,
  `ProgrammeB` varchar(255) NOT NULL,
  `Std2` int(11) NOT NULL,
  `Number_of_boys2` int(11) NOT NULL,
  `Number_of_girls2` int(11) NOT NULL,
  `Total2` int(11) NOT NULL,
  `ProgrammeC` varchar(255) NOT NULL,
  `Std3` int(11) NOT NULL,
  `Number_of_boys3` int(11) NOT NULL,
  `Number_of_girls3` int(11) NOT NULL,
  `Total3` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`id`, `ProgrammeA`, `std1`, `Number_of_boys`, `Number_of_girls`, `Total`, `ProgrammeB`, `Std2`, `Number_of_boys2`, `Number_of_girls2`, `Total2`, `ProgrammeC`, `Std3`, `Number_of_boys3`, `Number_of_girls3`, `Total3`) VALUES
(1, '', 0, 10, 20, 0, '', 0, 0, 0, 0, '', 0, 0, 0, 0),
(2, 'Robotic level 2', 12, 20, 35, 0, '', 0, 0, 0, 0, '', 0, 0, 0, 0),
(3, 'Artificial intelligence', 12, 40, 20, 0, '', 0, 0, 0, 0, '', 0, 0, 0, 0),
(4, 'Robotic level3', 11, 15, 25, 0, '', 0, 0, 0, 0, '', 0, 0, 0, 0),
(5, 'Design', 9, 30, 25, 0, '', 0, 0, 0, 0, '', 0, 0, 0, 0),
(6, 'Python', 10, 20, 15, 35, 'JavaScript', 11, 26, 15, 41, 'Oracle', 12, 20, 20, 40);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `mobile_no` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `customer_name`, `mobile_no`, `address`, `email`) VALUES
(NULL, 'Abinaya R', 2147483647, '11,Aranthangi', 'abinaya35@gmail.com'),
(NULL, 'Abinaya R', 2147483647, '11,Aranthangi', 'abinaya35@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `email_otps`
--

CREATE TABLE `email_otps` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `purpose` enum('register','login','forgot_password','change_email') DEFAULT 'register',
  `expires_at` datetime NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_used` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_otps`
--

INSERT INTO `email_otps` (`id`, `user_id`, `email`, `otp_hash`, `otp`, `purpose`, `expires_at`, `verified`, `created_at`, `is_used`) VALUES
(6, 34, 'ayuga@gmail.com', '$2y$10$F/Pzq2dnsBnOUpkAHGOLzuWriqT5Hp.gcjr/fwOAwScPI0ZuDn/la', '', 'register', '2026-07-08 13:15:15', 0, '2026-07-08 11:05:15', 0),
(9, 37, 'subramani.kumar30@gmail.com', '$2y$10$C9a7YOJXGE1pSrIG5OlJ4OjIr7DhYiOKvduD/MqfhskKFWzjGBNkC', '', 'register', '2026-07-08 13:49:14', 0, '2026-07-08 11:39:14', 0),
(10, 38, 'subramani032004@gmail.com', '$2y$10$uPbMK41rP.b62vlOKM3hz.BJHdkQilwU/eCpl5iB30NsrDmrJy3Ka', '', 'register', '2026-07-08 14:12:59', 0, '2026-07-08 12:03:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `user_name`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `news_events`
--

CREATE TABLE `news_events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `expiry_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news_events`
--

INSERT INTO `news_events` (`id`, `title`, `description`, `event_date`, `event_time`, `expiry_date`) VALUES
(1, 'Symposium', 'conducted by cse dept ', '2026-03-05', '0000-00-00 00:00:00', '2026-03-07'),
(2, 'Farewell celebration', 'for final year cse student', '2026-05-23', '0000-00-00 00:00:00', '2026-05-25'),
(3, 'Fresher day ', 'for 1st year all department', '2026-02-28', '0000-00-00 00:00:00', '2026-03-02'),
(4, 'independent day', '79th independent day', '2026-08-15', '0000-00-00 00:00:00', '2026-08-17');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `date` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `date`, `image`, `description`, `created_at`) VALUES
(6, 2023, 'PONGAL.png', 'Pongal celebration ', '2026-02-20 09:29:31'),
(7, 2025, 'inauguaration.png', 'Inauguaration program for SAP Waste Management', '2026-02-20 10:36:34'),
(8, 2026, 'Screenshot 2026-02-23 132206.png', '74th Independent day', '2026-02-23 07:54:31'),
(9, 2026, 'Screenshot 2026-02-25 113912.png', 'all images', '2026-02-26 07:21:20');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `username`, `password`) VALUES
(1, 'ucer2008', 'ucer2008');

-- --------------------------------------------------------

--
-- Table structure for table `stu`
--

CREATE TABLE `stu` (
  `id` int(11) NOT NULL,
  `student_name` varchar(200) DEFAULT NULL,
  `student_id` varchar(255) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stu`
--

INSERT INTO `stu` (`id`, `student_name`, `student_id`, `department`, `year`) VALUES
(1, 'abinaya', '913022104001', 'cse', 'final year');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) DEFAULT NULL,
  `register_no` varchar(255) NOT NULL,
  `gender` enum('male','female','others','') DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `subject_name` varchar(255) DEFAULT NULL,
  `boys_count` int(11) DEFAULT NULL,
  `girls_count` int(11) DEFAULT NULL,
  `total_count` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `student_name`, `register_no`, `gender`, `age`, `subject_name`, `boys_count`, `girls_count`, `total_count`, `created_at`, `updated_at`) VALUES
(1, '', '', 'male', 0, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Abinaya R', '4001', 'female', 21, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'Swetha S', '4022', 'female', 21, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'shruthi S', '4018', 'female', 25, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'shruthi  HJ N', '4010', 'female', 45, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Anu', '5432', 'female', 25, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `register_no` varchar(255) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `email` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `register_no`, `student_name`, `department`, `year`, `email`) VALUES
(7, '913022104001', 'Abinaya', 'CSE', 'final year', NULL),
(8, '913022104002', 'Ragasudha', 'CSE', 'final year', NULL),
(9, '913022104003', 'Rohith', 'CSE', 'final year', NULL),
(10, '913022104005', 'paul melchidek arul', 'CSE', 'final year', NULL),
(11, '913022104007', 'Sushmitha', 'CSE', 'final year', NULL),
(12, '913022103001', 'preethika', 'ECE', 'final year', NULL),
(13, '913022103007', 'abinaya v', 'ECE', 'final year', NULL),
(14, '913022102001', 'gayathri', 'MECH', 'final year', NULL),
(15, '913023104001', 'Ramya', 'CSE', 'third year', NULL),
(16, '913023104001', 'divya', 'ECE', 'third year', NULL),
(17, '657890', 'syed', 'ECE', 'first year', NULL),
(18, '7676767', 'nisha', 'MECH', 'second year', NULL),
(19, '9765689', 'arun', 'EEE', 'third year', NULL),
(20, '913022104001', 'Abinaya R', 'CSE', 'final year', 'abi822025@gmail.com'),
(21, '913022104009', 'Perikalish', 'CSE', 'final year', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `udemy_assessments`
--

CREATE TABLE `udemy_assessments` (
  `id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(100) NOT NULL,
  `duration_mins` int(11) NOT NULL,
  `passing_score` int(11) NOT NULL,
  `questions_json` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_attendance`
--

CREATE TABLE `udemy_attendance` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `student_code` varchar(50) NOT NULL,
  `is_present` tinyint(4) DEFAULT 1,
  `marked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_attendance`
--

INSERT INTO `udemy_attendance` (`id`, `session_id`, `student_name`, `student_code`, `is_present`, `marked_at`) VALUES
(1, 1, 'Aarav Shah', 'TRN001', 1, '2026-06-24 14:04:01'),
(2, 1, 'Bhavna Mehta', 'TRN002', 1, '2026-06-24 14:04:01'),
(3, 1, 'Chirag Joshi', 'TRN003', 1, '2026-06-24 14:04:01'),
(4, 1, 'Devika Rao', 'TRN004', 1, '2026-06-24 14:04:01'),
(5, 1, 'Eshan Patel', 'TRN005', 1, '2026-06-24 14:04:01'),
(6, 1, 'Farah Ahmed', 'TRN006', 1, '2026-06-24 14:04:01'),
(7, 4, 'Aarav Shah', 'TRN001', 0, '2026-06-29 07:34:08'),
(8, 4, 'Bhavna Mehta', 'TRN002', 0, '2026-06-29 07:34:08'),
(9, 4, 'Chirag Joshi', 'TRN003', 1, '2026-06-29 07:34:08'),
(10, 4, 'Devika Rao', 'TRN004', 1, '2026-06-29 07:34:08'),
(11, 4, 'Eshan Patel', 'TRN005', 1, '2026-06-29 07:34:08'),
(12, 4, 'Farah Ahmed', 'TRN006', 1, '2026-06-29 07:34:08');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_auto_actions_log`
--

CREATE TABLE `udemy_auto_actions_log` (
  `id` int(11) NOT NULL,
  `action_type` varchar(100) NOT NULL,
  `target_table` varchar(100) DEFAULT '',
  `target_id` int(11) DEFAULT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_auto_actions_log`
--

INSERT INTO `udemy_auto_actions_log` (`id`, `action_type`, `target_table`, `target_id`, `description`, `created_at`) VALUES
(1, 'opp_auto_assign', 'udemy_training_opportunities', 2, 'Auto-assigned trainer anu (ID: 7) to training program \"AI & Machine Learning Workshop\" for TCS Technologies', '2026-06-25 08:30:30'),
(2, 'opp_auto_assign', 'udemy_training_opportunities', 5, 'Auto-assigned trainer malar (ID: 9) to training program \"Leadership & Communication Skills\" for Accenture', '2026-06-25 08:30:30'),
(3, 'opp_auto_assign', 'udemy_training_opportunities', 9, 'Auto-assigned trainer malar (ID: 9) to training program \"Prompt engineering\" for Infosystem IT solution', '2026-06-25 08:30:30'),
(4, 'auto_assign_trainer', 'udemy_corp_online_classes', 1, 'Auto-assigned trainer ID 7 to online class \"python programming\" based on skill match', '2026-06-25 08:49:56'),
(5, 'student_class_auto_assign', 'udemy_student_training', 1, 'Auto-assigned trainer ID 7 to student class \"python\"', '2026-06-25 10:46:52'),
(6, 'student_class_auto_assign', 'udemy_student_training', 2, 'Auto-assigned trainer ID 9 to student class \"java\"', '2026-06-25 10:53:47'),
(7, 'student_class_auto_assign', 'udemy_student_training', 3, 'Auto-assigned trainer ID 9 to student class \"aiml\"', '2026-06-25 11:20:42'),
(8, 'student_class_auto_assign', 'udemy_student_training', 4, 'Auto-assigned trainer ID 7 to student class \"python\"', '2026-06-25 11:39:06'),
(9, 'student_class_auto_assign', 'udemy_student_training', 5, 'Auto-assigned trainer ID 9 to student class \"aiml\"', '2026-06-25 11:41:07'),
(10, 'auto_assign_trainer', 'udemy_corp_online_classes', 2, 'Auto-assigned trainer ID 7 to online class \"python programming\" based on skill match', '2026-06-25 15:44:23'),
(11, 'zoom_generated', 'udemy_corp_online_classes', 2, 'Zoom meeting ID 245-3559-8673 generated after payment TXN202606251745242140', '2026-06-25 15:45:25'),
(12, 'auto_assign_trainer', 'udemy_corp_online_classes', 3, 'Auto-assigned trainer ID 9 to online class \"Amazon\" based on skill match', '2026-06-28 13:41:55'),
(13, 'auto_assign_trainer', 'udemy_corp_online_classes', 4, 'Auto-assigned trainer ID 9 to online class \"java\" based on skill match', '2026-06-28 13:43:02'),
(14, 'auto_assign_trainer', 'udemy_corp_online_classes', 5, 'Auto-assigned trainer ID 7 to online class \"python programming\" based on skill match', '2026-06-28 13:54:21'),
(15, 'student_class_auto_assign', 'udemy_student_training', 6, 'Auto-assigned trainer ID 7 to student class \"python programming\"', '2026-06-29 07:29:49'),
(16, 'trainer_auto_approve', 'udemy_trainer_profiles', 12, 'Auto-verified faculty/trainer profile for dharsha (User ID: 21)', '2026-06-29 09:36:10'),
(17, 'opp_auto_assign', 'udemy_training_opportunities', 10, 'Auto-assigned trainer malar (ID: 9) to training program \"React\" for mirror technology', '2026-06-29 09:36:10'),
(18, 'opp_auto_assign', 'udemy_training_opportunities', 12, 'Auto-assigned trainer malar (ID: 9) to training program \"python\" for Amazon', '2026-06-29 09:36:10');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_categories`
--

CREATE TABLE `udemy_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_categories`
--

INSERT INTO `udemy_categories` (`id`, `name`, `slug`, `icon`, `created_at`) VALUES
(1, 'Web Development', 'development', 'code', '2026-06-22 12:21:06'),
(2, 'Business & Management', 'business', 'briefcase', '2026-06-22 12:21:06'),
(3, 'IT & Cyber Security', 'it-software', 'terminal', '2026-06-22 12:21:06'),
(4, 'Design & UI/UX', 'design', 'layout', '2026-06-22 12:21:06'),
(5, 'Marketing & SEO', 'marketing', 'trending-up', '2026-06-22 12:21:06'),
(6, 'Personal Development', 'personal-development', 'smile', '2026-06-22 12:21:06');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_certificates`
--

CREATE TABLE `udemy_certificates` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `cert_type` enum('video','online_training') DEFAULT 'video',
  `ref_id` int(11) DEFAULT NULL,
  `grade` varchar(20) DEFAULT 'Pass',
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_certificates`
--

INSERT INTO `udemy_certificates` (`id`, `user_id`, `course_name`, `cert_type`, `ref_id`, `grade`, `issued_at`) VALUES
(1, 7, 'software development', 'video', 5, 'Pass', '2026-06-28 14:28:44'),
(2, 19, 'software development', 'video', 5, 'Pass', '2026-06-29 07:28:07');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_corporate`
--

CREATE TABLE `udemy_corporate` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `company_size` varchar(50) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `contact_person` varchar(150) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `gst_number` varchar(50) DEFAULT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_corporate_enrollments`
--

CREATE TABLE `udemy_corporate_enrollments` (
  `id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_corporate_enrollments`
--

INSERT INTO `udemy_corporate_enrollments` (`id`, `opportunity_id`, `student_name`, `created_at`) VALUES
(1, 7, 'John Doe', '2026-06-24 12:51:09');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_corporate_profiles`
--

CREATE TABLE `udemy_corporate_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `industry` varchar(100) DEFAULT '',
  `company_size` varchar(50) DEFAULT '',
  `contact_person` varchar(100) DEFAULT '',
  `phone` varchar(20) DEFAULT '',
  `gst_number` varchar(50) DEFAULT '',
  `address` text DEFAULT NULL,
  `website` varchar(255) DEFAULT '',
  `logo_url` varchar(255) DEFAULT '',
  `is_profile_complete` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_corporate_profiles`
--

INSERT INTO `udemy_corporate_profiles` (`id`, `user_id`, `company_name`, `industry`, `company_size`, `contact_person`, `phone`, `gst_number`, `address`, `website`, `logo_url`, `is_profile_complete`, `created_at`) VALUES
(1, 14, 'ABC SOLUTION', 'IT & Software', '1-50', 'Ragavan', '91 6327263575', '', 'trichy', 'https://abc.com', '', 1, '2026-06-25 08:44:49'),
(2, 15, 'elite solution', 'IT & Software', '1-50', 'Arjun', '91 6327263575', '', 'pudukkottai', 'https://abc.com', '', 1, '2026-06-25 09:07:52'),
(3, 17, 'mirror technology', 'IT & Software', '1-50', 'Madhan', '+918220250562', '', 'velachery,chennai', 'https://abc.com', '', 1, '2026-06-25 15:20:52'),
(4, 18, 'Amazon', 'IT & Software', '1-50', 'vishnu', '91 8234589302', '', 'chennai', 'https://amazon.com', '', 1, '2026-06-28 13:39:42'),
(5, 20, 'minto pvt', 'IT & Software', '1-50', 'Minto pvt', '919098754632', '', 'coimbatore', 'https://minto@gmail.com', '', 1, '2026-06-29 08:26:07'),
(6, 23, 'Amazon', 'IT & Software', '1-50', 'abhinaya', '91 8234589302', '', 'chennai', 'https://amazon.com', '', 1, '2026-06-29 09:35:36'),
(7, 25, 'Amazon', 'IT & Software', '1-50', 'abitha', '91 8234589302', '', 'chennai', 'https://amazon.com', '', 1, '2026-06-29 10:14:13');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_corp_instructor_reviews`
--

CREATE TABLE `udemy_corp_instructor_reviews` (
  `id` int(11) NOT NULL,
  `corp_user_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `instructor_type` enum('trainer','course_instructor') DEFAULT 'trainer',
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_corp_instructor_reviews`
--

INSERT INTO `udemy_corp_instructor_reviews` (`id`, `corp_user_id`, `instructor_id`, `instructor_type`, `rating`, `comment`, `created_at`) VALUES
(1, 18, 9, 'trainer', 5, 'great teaching', '2026-06-28 13:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_corp_online_classes`
--

CREATE TABLE `udemy_corp_online_classes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `skills_required` varchar(255) DEFAULT '',
  `participants` int(11) DEFAULT 10,
  `preferred_date` date DEFAULT NULL,
  `preferred_time` time DEFAULT NULL,
  `duration_hours` int(11) DEFAULT 2,
  `assigned_trainer_id` int(11) DEFAULT NULL,
  `trainer_assigned_at` datetime DEFAULT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `payment_status` enum('unpaid','paid') DEFAULT 'unpaid',
  `amount` decimal(10,2) DEFAULT 0.00,
  `zoom_meeting_id` varchar(50) DEFAULT '',
  `zoom_passcode` varchar(20) DEFAULT '',
  `zoom_link` varchar(255) DEFAULT '',
  `class_status` enum('pending','trainer_assigned','payment_pending','scheduled','in_progress','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_corp_online_classes`
--

INSERT INTO `udemy_corp_online_classes` (`id`, `user_id`, `title`, `skills_required`, `participants`, `preferred_date`, `preferred_time`, `duration_hours`, `assigned_trainer_id`, `trainer_assigned_at`, `payment_id`, `payment_status`, `amount`, `zoom_meeting_id`, `zoom_passcode`, `zoom_link`, `class_status`, `created_at`) VALUES
(1, 14, 'python programming', 'python', 10, '2026-12-10', '10:00:00', 2, 7, '2026-06-25 14:19:56', NULL, 'unpaid', 4000.00, '', '', '', 'trainer_assigned', '2026-06-25 08:49:56'),
(2, 17, 'python programming', 'python', 10, '2026-07-01', '10:00:00', 2, 7, '2026-06-25 21:14:23', 2, 'paid', 4000.00, '245-3559-8673', '88A694', 'https://zoom.us/j/24535598673?pwd=88A694', 'scheduled', '2026-06-25 15:44:23'),
(3, 18, 'Amazon', 'java', 10, '2026-07-07', '10:00:00', 2, 9, '2026-06-28 19:11:55', NULL, 'unpaid', 4000.00, '', '', '', 'trainer_assigned', '2026-06-28 13:41:55'),
(4, 18, 'java', 'java', 15, '2026-07-07', '10:00:00', 2, 9, '2026-06-28 19:13:02', NULL, 'unpaid', 4000.00, '', '', '', 'trainer_assigned', '2026-06-28 13:43:02'),
(5, 18, 'python programming', 'python', 10, '2026-07-12', '10:00:00', 2, 7, '2026-06-28 19:24:21', NULL, 'unpaid', 4000.00, '', '', '', 'trainer_assigned', '2026-06-28 13:54:21');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_corp_video_access`
--

CREATE TABLE `udemy_corp_video_access` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `granted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_corp_video_access`
--

INSERT INTO `udemy_corp_video_access` (`id`, `user_id`, `course_id`, `payment_id`, `granted_at`, `expires_at`) VALUES
(1, 17, 3, 1, '2026-06-25 15:40:15', '2027-06-25');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_courses`
--

CREATE TABLE `udemy_courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rating` decimal(3,2) DEFAULT 4.50,
  `reviews_count` int(11) DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `level` enum('Beginner','Intermediate','Expert','All Levels') DEFAULT 'All Levels',
  `instructor_name` varchar(100) NOT NULL,
  `instructor_id` int(11) NOT NULL DEFAULT 1,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_courses`
--

INSERT INTO `udemy_courses` (`id`, `title`, `subtitle`, `description`, `price`, `rating`, `reviews_count`, `image`, `level`, `instructor_name`, `instructor_id`, `category_id`, `created_at`, `status`) VALUES
(1, 'The Ultimate 2026 Full-Stack Web Development Bootcamp', 'Learn HTML, CSS, JavaScript, Node.js, React, SQL, and build modern cloud applications from scratch!', 'Welcome to the most complete Web Development course on the internet. With over 60 hours of training, this course is designed for absolute beginners and junior developers looking to level up. You will learn modern frontend frameworks, build APIs, deploy serverless functions, and work on professional grade projects.', 499.00, 4.80, 12450, 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop&q=80', 'All Levels', 'Dr. Sarah Jenkins', 1, 1, '2026-06-22 12:21:06', 'approved'),
(2, 'Cyber Security Masterclass: Learn Hacking & Defense', 'Go from zero to hero in ethical hacking, penetration testing, network security, and secure coding practices.', 'Master the core principles of information security. You will learn how to identify vulnerabilities, configure firewalls, conduct security audits, write secure code, and understand threat mitigation. Hands-on labs are included for active learning.', 699.00, 4.70, 5420, 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&auto=format&fit=crop&q=80', 'Intermediate', 'Alex Rivers (SecOps)', 1, 3, '2026-06-22 12:21:06', 'approved'),
(3, 'Modern UI/UX Design Fundamentals with Figma', 'Learn user research, wireframing, prototyping, typography, and create jaw-dropping app and web designs.', 'Design is not just what it looks like, design is how it works. This course takes you through the entire user experience lifecycle. You will master Figma, build interactive mockups, conduct user testing, and compile a professional design portfolio.', 299.00, 4.90, 8100, 'https://images.unsplash.com/photo-1561070791-26c113006238?w=600&auto=format&fit=crop&q=80', 'Beginner', 'Emma Stone (Designer)', 1, 4, '2026-06-22 12:21:06', 'approved'),
(4, 'full stack', '', 'it include html,css,react,python,mysql', 19.00, 4.50, 0, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop&q=80', 'Beginner', 'Akshanth', 8, 1, '2026-06-24 08:40:52', 'approved'),
(5, 'software development', 'sql,power bi', 'both practical and technical', 149.00, 4.50, 0, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop&q=80', 'Intermediate', 'Rakini', 12, 6, '2026-06-24 14:09:57', 'approved'),
(9, 'UI/UX', 'designing', 'web page designing', 1000.00, 4.50, 15000, '', 'Beginner', 'dr.harshanth', 10, 12, '2026-06-25 15:33:07', 'verified');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_enrollments`
--

CREATE TABLE `udemy_enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_enrollments`
--

INSERT INTO `udemy_enrollments` (`id`, `user_id`, `course_id`, `enrolled_at`) VALUES
(1, 16, 4, '2026-06-25 12:25:00'),
(2, 16, 5, '2026-06-25 12:25:17'),
(3, 17, 3, '2026-06-25 15:40:15'),
(4, 7, 5, '2026-06-25 15:51:00'),
(5, 19, 5, '2026-06-29 07:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_feedback`
--

CREATE TABLE `udemy_feedback` (
  `id` int(11) NOT NULL,
  `from_user_id` int(11) NOT NULL,
  `to_trainer_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_lectures`
--

CREATE TABLE `udemy_lectures` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `duration` varchar(50) NOT NULL DEFAULT '10:00',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_lectures`
--

INSERT INTO `udemy_lectures` (`id`, `section_id`, `title`, `video_url`, `duration`, `sort_order`, `created_at`) VALUES
(1, 1, '1. Welcome to the Bootcamp!', 'https://www.youtube.com/embed/zjsYhbXv5n8', '05:30', 1, '2026-06-22 12:21:06'),
(2, 1, '2. Setting Up Your Developer Sandbox', 'https://www.youtube.com/embed/zjsYhbXv5n8', '12:15', 2, '2026-06-22 12:21:06'),
(3, 2, '3. Semantic Markup & Accessible Design', 'https://www.youtube.com/embed/zjsYhbXv5n8', '18:45', 1, '2026-06-22 12:21:06'),
(4, 2, '4. CSS Flexbox & CSS Grid Explained', 'https://www.youtube.com/embed/zjsYhbXv5n8', '22:10', 2, '2026-06-22 12:21:06'),
(5, 3, '5. Variables, Arrays, and Dynamic Functions', 'https://www.youtube.com/embed/zjsYhbXv5n8', '15:20', 1, '2026-06-22 12:21:06'),
(6, 3, '6. Working with JSON and Fetch APIs', 'https://www.youtube.com/embed/zjsYhbXv5n8', '24:05', 2, '2026-06-22 12:21:06'),
(7, 4, '1. Introduction to Ethical Hacking', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '08:45', 1, '2026-06-22 12:21:06'),
(8, 4, '2. Understanding Threat Vectors', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '14:20', 2, '2026-06-22 12:21:06'),
(9, 5, '3. Port Scanning & Banner Grabbing', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '19:10', 1, '2026-06-22 12:21:06'),
(10, 5, '4. Exploit Databases & Metasploit basics', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '27:35', 2, '2026-06-22 12:21:06'),
(11, 6, '1. Course Syllabus & Figma Workspace Setup', 'https://www.youtube.com/embed/c8nKz59Gf3g', '07:15', 1, '2026-06-22 12:21:06'),
(12, 6, '2. Typography, Colors, and Spacing Grids', 'https://www.youtube.com/embed/c8nKz59Gf3g', '16:40', 2, '2026-06-22 12:21:06'),
(13, 7, '3. Creating Reusable Component Sets', 'https://www.youtube.com/embed/c8nKz59Gf3g', '21:50', 1, '2026-06-22 12:21:06'),
(14, 7, '4. Smart Animate & Micro-interactions', 'https://www.youtube.com/embed/c8nKz59Gf3g', '29:10', 2, '2026-06-22 12:21:06'),
(15, 8, 'introduction', 'https://youtu.be/pCtkD5AMbDo', '2 Weeks', 1, '2026-06-24 14:14:27');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_lecture_progress`
--

CREATE TABLE `udemy_lecture_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lecture_id` int(11) NOT NULL,
  `completed` tinyint(1) DEFAULT 0,
  `watched_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_notifications`
--

CREATE TABLE `udemy_notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `target_role` varchar(50) DEFAULT 'all',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_notifications`
--

INSERT INTO `udemy_notifications` (`id`, `title`, `body`, `target_role`, `created_at`) VALUES
(1, 'discount 50% for ai course', '3 days only', 'student', '2026-06-24 11:38:16');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_payments`
--

CREATE TABLE `udemy_payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_type` enum('video_access','online_class','training_request') NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) DEFAULT 'INR',
  `razorpay_order_id` varchar(100) DEFAULT '',
  `razorpay_payment_id` varchar(100) DEFAULT '',
  `transaction_id` varchar(100) DEFAULT '',
  `status` enum('pending','processing','paid','failed','refunded') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT 'card',
  `card_last4` varchar(4) DEFAULT '',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_payments`
--

INSERT INTO `udemy_payments` (`id`, `user_id`, `payment_type`, `reference_id`, `amount`, `currency`, `razorpay_order_id`, `razorpay_payment_id`, `transaction_id`, `status`, `payment_method`, `card_last4`, `paid_at`, `created_at`) VALUES
(1, 17, 'video_access', 3, 299.00, 'INR', 'order_E5D25BDCADE936', 'pay_976267E6F8CDF9', 'TXN202606251740155632', 'paid', 'card', '8990', '2026-06-25 21:10:15', '2026-06-25 15:40:15'),
(2, 17, 'online_class', 2, 4000.00, 'INR', 'order_94E36B8E877351', 'pay_211C24FE2FF30A', 'TXN202606251745242140', 'paid', 'card', '9089', '2026-06-25 21:15:24', '2026-06-25 15:45:24');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_program_enrollment`
--

CREATE TABLE `udemy_program_enrollment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `enrolled_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_sections`
--

CREATE TABLE `udemy_sections` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_sections`
--

INSERT INTO `udemy_sections` (`id`, `course_id`, `title`, `sort_order`, `created_at`) VALUES
(1, 1, 'Section 1: Course Overview & Introduction', 1, '2026-06-22 12:21:06'),
(2, 1, 'Section 2: Mastering Modern Frontend (HTML5 & CSS3)', 2, '2026-06-22 12:21:06'),
(3, 1, 'Section 3: JavaScript Programming Essentials', 3, '2026-06-22 12:21:06'),
(4, 2, 'Section 1: Security Landscape & Basics', 1, '2026-06-22 12:21:06'),
(5, 2, 'Section 2: Network Penetration Testing', 2, '2026-06-22 12:21:06'),
(6, 3, 'Section 1: Design Principles & Figma Layouts', 1, '2026-06-22 12:21:06'),
(7, 3, 'Section 2: Design Systems & Interactive Prototyping', 2, '2026-06-22 12:21:06'),
(8, 5, 'designing', 1, '2026-06-24 14:10:27');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_student_reviews`
--

CREATE TABLE `udemy_student_reviews` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `instructor_type` enum('trainer','course_instructor') DEFAULT 'course_instructor',
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_student_reviews`
--

INSERT INTO `udemy_student_reviews` (`id`, `student_id`, `instructor_id`, `instructor_type`, `rating`, `comment`, `created_at`) VALUES
(1, 7, 12, 'course_instructor', 5, 'great job', '2026-06-28 14:34:42');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_student_submissions`
--

CREATE TABLE `udemy_student_submissions` (
  `id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `score` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `is_certified` tinyint(4) DEFAULT 0,
  `feedback` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_student_training`
--

CREATE TABLE `udemy_student_training` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `skills_required` varchar(255) DEFAULT '',
  `mode` enum('online','offline') NOT NULL,
  `participants` int(11) DEFAULT 1,
  `preferred_date` date DEFAULT NULL,
  `preferred_time` time DEFAULT NULL,
  `duration_hours` int(11) DEFAULT 2,
  `assigned_trainer_id` int(11) DEFAULT NULL,
  `trainer_assigned_at` datetime DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT 0.00,
  `payment_status` enum('unpaid','paid') DEFAULT 'unpaid',
  `payment_id` int(11) DEFAULT NULL,
  `zoom_meeting_id` varchar(50) DEFAULT '',
  `zoom_passcode` varchar(20) DEFAULT '',
  `zoom_link` varchar(255) DEFAULT '',
  `venue_address` varchar(255) DEFAULT '',
  `class_status` enum('pending','trainer_assigned','payment_pending','scheduled','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_student_training`
--

INSERT INTO `udemy_student_training` (`id`, `user_id`, `title`, `skills_required`, `mode`, `participants`, `preferred_date`, `preferred_time`, `duration_hours`, `assigned_trainer_id`, `trainer_assigned_at`, `amount`, `payment_status`, `payment_id`, `zoom_meeting_id`, `zoom_passcode`, `zoom_link`, `venue_address`, `class_status`, `created_at`) VALUES
(1, 7, 'python', 'python', 'online', 1, '2026-06-28', '10:00:00', 2, 7, '2026-06-25 16:16:52', 2000.00, 'paid', 193263, '657 4159 5983', 'dbaf85', 'https://zoom.us/j/65741595983?pwd=dbaf85', '', 'scheduled', '2026-06-25 10:46:52'),
(2, 7, 'java', 'java', 'offline', 1, '2026-06-26', '10:00:00', 2, 9, '2026-06-25 16:23:47', 3000.00, 'paid', 321341, '', '', '', 'UCER Training Center, Block B, Floor 2, Room 204', 'scheduled', '2026-06-25 10:53:47'),
(3, 7, 'aiml', 'aiml', 'online', 1, '2026-06-30', '11:00:00', 2, 9, '2026-06-25 16:50:42', 2000.00, 'paid', 558047, '329 9033 2431', '6159e1', 'https://zoom.us/j/32990332431?pwd=6159e1', '', 'scheduled', '2026-06-25 11:20:42'),
(4, 7, 'python', 'python', 'online', 1, '2026-06-28', '10:00:00', 2, 7, '2026-06-25 17:09:06', 2000.00, 'paid', 802022, '810 1521 7644', '0c6c7f', 'https://zoom.us/j/81015217644?pwd=0c6c7f', '', 'scheduled', '2026-06-25 11:39:05'),
(5, 7, 'aiml', 'aiml', 'online', 1, '2026-07-10', '02:00:00', 2, 9, '2026-06-25 17:11:07', 2000.00, 'paid', 184136, '888 6383 4283', '7ea876', 'https://zoom.us/j/88863834283?pwd=7ea876', '', 'scheduled', '2026-06-25 11:41:07'),
(6, 19, 'python programming', 'python', 'online', 1, '2026-07-29', '10:00:00', 2, 7, '2026-06-29 12:59:49', 2000.00, 'paid', 931243, '543 3072 9822', 'bc88a0', 'https://zoom.us/j/54330729822?pwd=bc88a0', '', 'scheduled', '2026-06-29 07:29:49');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_trainer_applications`
--

CREATE TABLE `udemy_trainer_applications` (
  `id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `proposed_fee` varchar(100) NOT NULL,
  `proposal_text` text NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_trainer_applications`
--

INSERT INTO `udemy_trainer_applications` (`id`, `opportunity_id`, `trainer_id`, `proposed_fee`, `proposal_text`, `status`, `created_at`) VALUES
(1, 4, 12, '5000', '3 years experience', 'pending', '2026-06-24 11:44:46'),
(2, 3, 9, '1500', '2 year experience', 'selected', '2026-06-24 11:57:30'),
(3, 6, 12, '5000', 'rating based', 'selected', '2026-06-24 14:01:44'),
(4, 11, 9, '5000', 'rating', 'selected', '2026-06-28 13:58:18');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_trainer_feedback`
--

CREATE TABLE `udemy_trainer_feedback` (
  `id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `rating` decimal(3,2) NOT NULL,
  `comment` text NOT NULL,
  `source` varchar(50) DEFAULT 'corporate',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_trainer_feedback`
--

INSERT INTO `udemy_trainer_feedback` (`id`, `opportunity_id`, `trainer_id`, `rating`, `comment`, `source`, `created_at`) VALUES
(1, 3, 9, 5.00, 'great teaching', 'corporate', '2026-06-28 13:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_trainer_profiles`
--

CREATE TABLE `udemy_trainer_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `college_name` varchar(255) NOT NULL,
  `department` varchar(100) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `experience_years` int(11) NOT NULL,
  `skills` text NOT NULL,
  `certifications` text NOT NULL,
  `bio` text DEFAULT NULL,
  `available_days` varchar(255) DEFAULT 'Monday, Tuesday, Wednesday, Thursday, Friday',
  `available_timings` varchar(255) DEFAULT '9:00 AM - 5:00 PM',
  `is_verified` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_trainer_profiles`
--

INSERT INTO `udemy_trainer_profiles` (`id`, `user_id`, `college_name`, `department`, `designation`, `experience_years`, `skills`, `certifications`, `bio`, `available_days`, `available_timings`, `is_verified`, `created_at`) VALUES
(1, 9, 'syed college of engineering', 'Computer Science & Engineering', 'Assistant Professor', 2, 'JAVA', 'aws', 'UI/UX', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-24 09:13:22'),
(2, 7, 'University College of Engineering', 'Computer Science & Engineering', 'Assistant Professor', 5, 'Java, Python, Web Development', 'AWS Certified', 'Faculty Trainer', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-24 10:10:32'),
(3, 10, 'University College of Engineering', 'Computer Science & Engineering', 'Assistant Professor', 5, 'Java, Python, Web Development', 'AWS Certified', 'Faculty Trainer', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 2, '2026-06-24 11:01:20'),
(4, 12, 'KRCE', 'Information Technology', 'Assistant Professor', 2, '0', '', 'SCRIPT', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-24 11:25:18'),
(10, 13, 'ucer', 'Computer Science & Engineering', 'Head of Department (HoD)', 5, 'JAVA', '', 'UI/UX', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-24 16:01:34'),
(11, 16, 'ucer', 'Computer Science & Engineering', 'Lecturer', 5, 'JAVA', '', 'UI/UX', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-25 12:05:25'),
(12, 21, '', '', '', 1, 'softskill', 'cognizant certified', 'business development', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-29 08:50:47'),
(13, 22, 'KRCE', 'Computer Science & Engineering', 'Lecturer', 5, 'design', '', 'Designing', 'Monday, Tuesday, Wednesday, Thursday, Friday', '9:00 AM - 5:00 PM', 1, '2026-06-29 09:32:16');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_training_opportunities`
--

CREATE TABLE `udemy_training_opportunities` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `mode` varchar(50) NOT NULL,
  `trainees` int(11) NOT NULL,
  `budget` varchar(100) NOT NULL,
  `deadline` date NOT NULL,
  `tags` varchar(255) NOT NULL,
  `urgent` tinyint(4) DEFAULT 0,
  `status` varchar(50) DEFAULT 'matching',
  `assigned_trainer_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `roadmap` text DEFAULT NULL,
  `trainer_response` text DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'unpaid',
  `payment_id` varchar(50) DEFAULT NULL,
  `class_id` varchar(50) DEFAULT NULL,
  `participants` int(11) DEFAULT 20,
  `zoom_meeting_id` varchar(100) DEFAULT NULL,
  `zoom_password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_training_opportunities`
--

INSERT INTO `udemy_training_opportunities` (`id`, `company_name`, `title`, `duration`, `mode`, `trainees`, `budget`, `deadline`, `tags`, `urgent`, `status`, `assigned_trainer_id`, `created_at`, `roadmap`, `trainer_response`, `payment_status`, `payment_id`, `class_id`, `participants`, `zoom_meeting_id`, `zoom_password`) VALUES
(1, 'Infosys Ltd.', 'Full-Stack Development Bootcamp', '5 Days', 'Physical', 25, '₹80,000', '2026-06-30', 'React,Node.js,MongoDB', 1, 'assigned', 1, '2026-06-24 09:08:36', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(2, 'TCS Technologies', 'AI & Machine Learning Workshop', '3 Days', 'Live Online', 40, '₹60,000', '2026-07-05', 'Python,TensorFlow,ML', 0, 'assigned', 7, '2026-06-24 09:08:36', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(3, 'Wipro', 'Cloud Computing Fundamentals', '2 Days', 'On-Demand', 60, '₹45,000', '2026-07-10', 'AWS,Azure,DevOps', 0, 'assigned', 9, '2026-06-24 09:08:36', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(4, 'HCL Group', 'Cybersecurity Awareness Training', '1 Day', 'Physical', 50, '₹35,000', '2026-06-28', 'Security,CompTIA,CEH', 1, 'proposal_submitted', NULL, '2026-06-24 09:08:36', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(5, 'Accenture', 'Leadership & Communication Skills', '4 Days', 'Live Online', 30, '₹55,000', '2026-07-15', 'Soft Skills,Leadership', 0, 'assigned', 9, '2026-06-24 09:08:36', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(6, 'Cognizant', 'Agile & Scrum Masterclass', '2 Days', 'Physical', 20, '₹40,000', '2026-07-08', 'Agile,Scrum,PMP', 0, 'assigned', 12, '2026-06-24 09:08:36', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(7, 'TechCorp Solutions', 'java', '2 Weeks', 'Physical Training', 20, '4000', '2026-08-01', 'React.js', 0, 'Planning', 7, '2026-06-24 11:55:08', NULL, '1. Initial Setup & Concepts\r\n2. Practical Delivery Models\r\n3. Competency Assessment', 'Paid', 'PAY-EDF4CC63EC', 'CLASS-E1AB283C6B', 20, NULL, NULL),
(8, 'Intellect solution', 'python ai', '4 Weeks', 'Live Online', 0, '20000', '2026-06-25', 'python', 0, 'assigned', 1, '2026-06-24 13:20:01', NULL, NULL, 'completed', NULL, NULL, 15, NULL, NULL),
(9, 'Infosystem IT solution', 'Prompt engineering', '4 Weeks', 'Live Online', 0, '50000', '2026-06-28', 'prompt writng', 0, 'assigned', 9, '2026-06-25 08:26:15', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(10, 'mirror technology', 'React', '4 Weeks', 'Live Online', 0, '50000', '2026-06-30', 'React', 0, 'assigned', 9, '2026-06-25 15:17:34', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL),
(11, 'Amazon', 'java', '4 Weeks', 'Live Online', 0, '50000', '2026-07-25', 'java', 0, 'assigned', 9, '2026-06-28 13:36:55', NULL, NULL, 'unpaid', NULL, NULL, 10, NULL, NULL),
(12, 'Amazon', 'python', '4 Weeks', 'Live Online', 0, '50000', '2026-07-25', 'java', 0, 'assigned', 9, '2026-06-29 09:34:21', NULL, NULL, 'unpaid', NULL, NULL, 20, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `udemy_training_programs`
--

CREATE TABLE `udemy_training_programs` (
  `id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `trainer_id` int(11) NOT NULL,
  `corporate_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `training_type` enum('physical','live_online','on_demand') DEFAULT 'live_online',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `meeting_link` varchar(500) DEFAULT NULL,
  `max_seats` int(11) DEFAULT 30,
  `status` enum('scheduled','ongoing','completed','cancelled') DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_training_requests`
--

CREATE TABLE `udemy_training_requests` (
  `id` int(11) NOT NULL,
  `corporate_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `training_type` enum('physical','live_online','on_demand') DEFAULT 'live_online',
  `skills_required` text DEFAULT NULL,
  `duration_days` int(11) DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `budget` decimal(12,2) DEFAULT 0.00,
  `max_participants` int(11) DEFAULT 30,
  `status` enum('open','in_review','closed','cancelled') DEFAULT 'open',
  `admin_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udemy_training_sessions`
--

CREATE TABLE `udemy_training_sessions` (
  `id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `session_date` date NOT NULL,
  `session_time` time NOT NULL,
  `duration` varchar(50) NOT NULL,
  `mode` varchar(50) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_training_sessions`
--

INSERT INTO `udemy_training_sessions` (`id`, `opportunity_id`, `trainer_id`, `title`, `session_date`, `session_time`, `duration`, `mode`, `venue`, `meeting_link`, `created_at`) VALUES
(1, 6, 12, 'Agile & Scrum Masterclass - Technical Seminar', '2026-06-25', '10:00:00', '3 Hours', 'Physical', 'Block-3 Seminar Hall', NULL, '2026-06-24 14:02:20'),
(2, 6, 12, 'Agile & Scrum Masterclass - Interactive Lab', '2026-06-27', '14:00:00', '2 Hours', 'Live Online', 'Zoom Room #921-395', 'https://zoom.us/j/9213958044', '2026-06-24 14:02:20'),
(3, 2, 7, 'Corporate Training: AI & Machine Learning Workshop', '2026-07-02', '10:00:00', '2 Hours', 'Online', 'Zoom Video Call', 'https://zoom.us/j/mock-opp-2', '2026-06-25 08:30:30'),
(4, 5, 9, 'Corporate Training: Leadership & Communication Skills', '2026-07-02', '10:00:00', '2 Hours', 'Online', 'Zoom Video Call', 'https://zoom.us/j/mock-opp-5', '2026-06-25 08:30:30'),
(5, 9, 9, 'Corporate Training: Prompt engineering', '2026-07-02', '10:00:00', '2 Hours', 'Online', 'Zoom Video Call', 'https://zoom.us/j/mock-opp-9', '2026-06-25 08:30:30'),
(6, 3, 9, 'Cloud Computing Fundamentals - Technical Seminar', '2026-06-26', '10:00:00', '3 Hours', 'Physical', 'Block-3 Seminar Hall', NULL, '2026-06-25 11:09:51'),
(7, 3, 9, 'Cloud Computing Fundamentals - Interactive Lab', '2026-06-28', '14:00:00', '2 Hours', 'Live Online', 'Zoom Room #921-395', 'https://zoom.us/j/9213958044', '2026-06-25 11:09:51'),
(8, 11, 9, 'java - Technical Seminar', '2026-06-30', '10:00:00', '3 Hours', 'Physical', 'Block-3 Seminar Hall', NULL, '2026-06-29 07:33:03'),
(9, 11, 9, 'java - Interactive Lab', '2026-07-02', '14:00:00', '2 Hours', 'Live Online', 'Zoom Room #921-395', 'https://zoom.us/j/9213958044', '2026-06-29 07:33:03'),
(10, 10, 9, 'Corporate Training: React', '2026-07-06', '10:00:00', '2 Hours', 'Online', 'Zoom Video Call', 'https://zoom.us/j/mock-opp-10', '2026-06-29 09:36:10'),
(11, 12, 9, 'Corporate Training: python', '2026-07-06', '10:00:00', '2 Hours', 'Online', 'Zoom Video Call', 'https://zoom.us/j/mock-opp-12', '2026-06-29 09:36:10');

-- --------------------------------------------------------

--
-- Table structure for table `udemy_users`
--

CREATE TABLE `udemy_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','instructor','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active',
  `email_verified` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udemy_users`
--

INSERT INTO `udemy_users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `status`, `email_verified`) VALUES
(1, 'Dr. Sarah Jenkins', 'instructor@udemy.com', '$2y$10$lFWSGroZYEauk5pnLVNh1O5FV1Z.kUV20A4y77Cx34bDaPpASFSx6', 'instructor', '2026-06-22 12:21:06', 'active', 0),
(2, 'John Doe', 'student@udemy.com', '$2y$10$lFWSGroZYEauk5pnLVNh1O5FV1Z.kUV20A4y77Cx34bDaPpASFSx6', 'student', '2026-06-22 12:21:06', 'active', 0),
(3, 'abinaya', 'abi123@gmail.com', '$2y$10$BlCDD/v58VX7Jg9CddKQRetgc/pDsXGWVHvF/jwTBiG4te2JbcMJS', 'student', '2026-06-23 14:04:21', 'active', 0),
(5, 'Atchaya', 'john@gmail.com', '$2y$10$DqtE49lt9C50aHd1zlzD/e.nZckBauvMwSCFq1ePPBhbO0C5poi.W', 'instructor', '2026-06-23 14:38:39', 'active', 0),
(7, 'anu', 'anu822025@gmail.com', '$2y$10$jwrWyRCX5sWf3990PUnkbOVth2uBYrR/G2tKFyEm9JH3z0jwx7mkG', 'student', '2026-06-23 15:39:10', 'suspended', 0),
(8, 'Akshanth', 'akshanth23@gmail.com', '$2y$10$TrHZooCBHOUeTm0hf9ItQ.3VA/Vh/kv4U0K3NFRaAg4QWUW/DW0D.', 'instructor', '2026-06-24 07:12:32', 'active', 0),
(9, 'malar', 'malar123@gmail.com', '$2y$10$bWrHwZPlmzAdmIPzWGMYye7dHieznac8CEBpuLtHwBBDK.EJ6NRze', 'instructor', '2026-06-24 09:13:22', 'active', 0),
(10, 'Admin', 'admin@udemy.com', '$2y$10$vpAWA3hqFrkhfgiDSer1regrm6FayJGgASxhhsuymDygvYJVU5TA2', 'admin', '2026-06-24 10:15:49', 'active', 0),
(11, 'Surya', 'surya@gmail.com', '$2y$10$kyenazKIjD49HN8W3GeqtuF2UjZ4BwL9pZNDMRE3pEJkkKFOg9XyC', 'student', '2026-06-24 11:17:12', 'active', 0),
(12, 'Rakini', 'rakini@gmail.com', '$2y$10$ERDrcVMKox26VXTYp49bZufmJ2TYTRsNY8x9yR3fF24h39a.cA/2C', 'instructor', '2026-06-24 11:25:18', 'active', 0),
(13, 'uma', 'uma@gmail.com', '$2y$10$hov/yqLlHvnIhb0W1Px3.erRduRtW9ctzMQbM/a6wWDnGNXz5S/ja', 'instructor', '2026-06-24 16:01:34', 'active', 0),
(14, 'Ragavan', 'ragavan@gmail.com', '$2y$10$3i8MSRcx4iPe5LaPCeLeJOmlcQ8rhKFJ4nt0UlnjRNvFgkXZnFD8m', '', '2026-06-25 08:43:35', 'active', 0),
(15, 'Arjun', 'arjun@gmail.com', '$2y$10$QULIiPh1G2.LfbblT4VYn.syDQFAFJgLz7j9RwADDTrCHuEJMEDou', '', '2026-06-25 09:06:00', 'active', 0),
(16, 'mala', 'mala123@gmail.com', '$2y$10$YPai/5eUvMZqL/1KNM9q/uHlvRFngme/8BjWMjMB4xuYdLwNLLEWO', 'instructor', '2026-06-25 12:05:25', 'active', 0),
(17, 'Madhan', 'madhan123@gmail.com', '$2y$10$zlIBTxVg3H5P/d5hpkha2OMtDENKlidjH.RPi6M7CVmScScCy91Te', '', '2026-06-25 15:19:48', 'active', 0),
(18, 'vishnu', 'vishnu@gmail.com', '$2y$10$sXA45HMDv81wlVAvP7Kuf.M2Y3808fANdjbdJd5AKEcgfmYqsV6UO', '', '2026-06-28 13:38:21', 'active', 0),
(19, 'vishu', 'vishu@gmail.com', '$2y$10$ypQTk7YvrqN6ocv5No2RuOKHtM/kXRCfNwZLxuX9UfUnIrlwYcd6.', 'student', '2026-06-29 07:20:33', 'active', 0),
(20, 'Minto pvt', 'minto@gmail.com', '$2y$10$y6UUpfMT8jELMo1/v4SgleeswM2z20Mksxc8cPFV4bHiX1EBYBcx2', '', '2026-06-29 08:17:08', 'active', 0),
(21, 'dharsha', 'dharsa@gmail.com', '$2y$10$y2dRJuZTd88oSxwvR7kRYOeG9ev/8U5LH1ofuPRDnICgakQBsJCqy', 'instructor', '2026-06-29 08:38:04', 'active', 0),
(22, 'Ruba', 'ruba@gmmail.com', '$2y$10$2jLBO.EMtD.HUt80TzWujuiu/gfjtQR4vQraRmnTecvPgOqNtlPvq', 'instructor', '2026-06-29 09:32:16', 'active', 0),
(23, 'abhinaya', 'abi82225@gmail.com', '$2y$10$msuFtyOx9ovvOabtv.LPcebyId03eV0zlCs.RUj1NwYQDexaFQxF6', '', '2026-06-29 09:35:18', 'active', 0),
(24, 'Janu', 'janu@gmail.com', '$2y$10$UCo8zbwlxDA/0FRf6Jvr0uyJ3oubqFH/0aZhC119/ABB54TY.pg2u', 'instructor', '2026-06-29 10:08:40', 'active', 0),
(25, 'abitha', 'abitha@gmail.com', '$2y$10$SfixvQuRN3ffCGfsUhU1xOsIHD0V/30SkBMSsDXbgynI7Atum/G4W', '', '2026-06-29 10:13:48', 'active', 0),
(26, 'abinaya', 'abi12345@gmail.com', '$2y$10$dp3IGoW0c9HXwL6ipEGg9emxLQv9qjfWrJx6tNS5DkDS0FFOBAclq', 'student', '2026-07-07 17:13:48', 'active', 0),
(27, 'Ruby', 'ruby12345@gmail.com', '$2y$10$rQ1BzqEP4FdGEWlr0QlF0./oJTW8Bfqb7H4w5EcBxao78HCo2q.Ja', 'student', '2026-07-07 17:16:42', 'active', 0),
(28, 'sheela', 'sheela@123gmail.com', '$2y$10$kTQiaP2ZU5D/2E7uBKeISeD9b1JP/KNplITnreRKGznPHDzcWUdqe', 'student', '2026-07-08 06:54:44', 'active', 0),
(29, 'malar', 'malar24@gmail.com', '$2y$10$rp03hSnXVmGlcBA4rjobWOHhwFowpGXQx9aa45KU3Aze9yvAtr8Le', 'student', '2026-07-08 07:13:57', 'active', 0),
(30, 'atchaya', 'atchu0204@gmail.com', '$2y$10$krjiHsQrQO1YWtvGKsMmMuxXzDlMjo1K7oyQACEHNpEDZBsQupjhe', 'student', '2026-07-08 07:19:12', 'active', 0),
(31, 'krish', 'abi822025@gmail.com', '$2y$10$OCP9WP1T/FoxJtO1V2qrzewIJ5DL5TXEqlr85SfWT8uZcrTwUx8IS', 'student', '2026-07-08 07:45:53', 'active', 0),
(32, 'subramani', 'abinayar629@gmail.com', '$2y$10$JSs/AqMplJeb2bffKehwfORouYyP8coXMY/HjLBy1RC8I7PFzd99m', 'student', '2026-07-08 10:33:06', 'active', 0),
(33, 'akshu', 'atchu024@gmail.com', '$2y$10$05ydUGSvEBfRPj9np2V.POQX9PsuPI7SYNuVnXS2wfxCdpQ1Fdip6', 'student', '2026-07-08 10:58:51', 'active', 0),
(34, 'abinaya', 'ayuga@gmail.com', '$2y$10$8R64Y5lmvlyPSlIkU.6wge8yfVbYHL7m3sNbbHZiDm1QoLMDGb0Bm', 'student', '2026-07-08 11:05:15', 'active', 0),
(37, 'mani', 'subramani.kumar30@gmail.com', '$2y$10$aEj2BXJvdS2yvozYsZOU0eIZIIAyr9O3/jiUYS6sQuBDXgEiZ..Si', 'student', '2026-07-08 11:39:14', 'active', 0),
(38, 'subumani', 'subramani032004@gmail.com', '$2y$10$0GG8RJ0FUIm8jrHmvGghFe2VVuJXOP.a8VhmyEcsv/GoyT2xuD4Yy', 'student', '2026-07-08 12:03:00', 'active', 1);

-- --------------------------------------------------------

--
-- Table structure for table `udemy_venues`
--

CREATE TABLE `udemy_venues` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` text DEFAULT NULL,
  `capacity` int(11) DEFAULT 30,
  `facilities` text DEFAULT NULL,
  `contact` varchar(150) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`attendance_date`,`period`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `college`
--
ALTER TABLE `college`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_otps`
--
ALTER TABLE `email_otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `otp` (`otp`),
  ADD KEY `expires_at` (`expires_at`),
  ADD KEY `fk_email_otps_user` (`user_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_events`
--
ALTER TABLE `news_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stu`
--
ALTER TABLE `stu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_assessments`
--
ALTER TABLE `udemy_assessments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_attendance`
--
ALTER TABLE `udemy_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_auto_actions_log`
--
ALTER TABLE `udemy_auto_actions_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_categories`
--
ALTER TABLE `udemy_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `udemy_certificates`
--
ALTER TABLE `udemy_certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_corporate`
--
ALTER TABLE `udemy_corporate`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `udemy_corporate_enrollments`
--
ALTER TABLE `udemy_corporate_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `opp_student` (`opportunity_id`,`student_name`);

--
-- Indexes for table `udemy_corporate_profiles`
--
ALTER TABLE `udemy_corporate_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `udemy_corp_instructor_reviews`
--
ALTER TABLE `udemy_corp_instructor_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `corp_instructor_review` (`corp_user_id`,`instructor_id`,`instructor_type`);

--
-- Indexes for table `udemy_corp_online_classes`
--
ALTER TABLE `udemy_corp_online_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_corp_video_access`
--
ALTER TABLE `udemy_corp_video_access`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_course` (`user_id`,`course_id`);

--
-- Indexes for table `udemy_courses`
--
ALTER TABLE `udemy_courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_enrollments`
--
ALTER TABLE `udemy_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_course` (`user_id`,`course_id`);

--
-- Indexes for table `udemy_feedback`
--
ALTER TABLE `udemy_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_lectures`
--
ALTER TABLE `udemy_lectures`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_lecture_progress`
--
ALTER TABLE `udemy_lecture_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `lecture_id` (`lecture_id`);

--
-- Indexes for table `udemy_notifications`
--
ALTER TABLE `udemy_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_payments`
--
ALTER TABLE `udemy_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_program_enrollment`
--
ALTER TABLE `udemy_program_enrollment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_sections`
--
ALTER TABLE `udemy_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_student_reviews`
--
ALTER TABLE `udemy_student_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_instr_review` (`student_id`,`instructor_id`,`instructor_type`);

--
-- Indexes for table `udemy_student_submissions`
--
ALTER TABLE `udemy_student_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_student_training`
--
ALTER TABLE `udemy_student_training`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_trainer_applications`
--
ALTER TABLE `udemy_trainer_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_trainer_feedback`
--
ALTER TABLE `udemy_trainer_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_trainer_profiles`
--
ALTER TABLE `udemy_trainer_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `udemy_training_opportunities`
--
ALTER TABLE `udemy_training_opportunities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_training_programs`
--
ALTER TABLE `udemy_training_programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_training_requests`
--
ALTER TABLE `udemy_training_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `corporate_id` (`corporate_id`);

--
-- Indexes for table `udemy_training_sessions`
--
ALTER TABLE `udemy_training_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `udemy_users`
--
ALTER TABLE `udemy_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `udemy_venues`
--
ALTER TABLE `udemy_venues`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `college`
--
ALTER TABLE `college`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `email_otps`
--
ALTER TABLE `email_otps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `news_events`
--
ALTER TABLE `news_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stu`
--
ALTER TABLE `stu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `udemy_assessments`
--
ALTER TABLE `udemy_assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_attendance`
--
ALTER TABLE `udemy_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `udemy_auto_actions_log`
--
ALTER TABLE `udemy_auto_actions_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `udemy_categories`
--
ALTER TABLE `udemy_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `udemy_certificates`
--
ALTER TABLE `udemy_certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `udemy_corporate`
--
ALTER TABLE `udemy_corporate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_corporate_enrollments`
--
ALTER TABLE `udemy_corporate_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udemy_corporate_profiles`
--
ALTER TABLE `udemy_corporate_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `udemy_corp_instructor_reviews`
--
ALTER TABLE `udemy_corp_instructor_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udemy_corp_online_classes`
--
ALTER TABLE `udemy_corp_online_classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `udemy_corp_video_access`
--
ALTER TABLE `udemy_corp_video_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udemy_courses`
--
ALTER TABLE `udemy_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `udemy_enrollments`
--
ALTER TABLE `udemy_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `udemy_feedback`
--
ALTER TABLE `udemy_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_lectures`
--
ALTER TABLE `udemy_lectures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `udemy_lecture_progress`
--
ALTER TABLE `udemy_lecture_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_notifications`
--
ALTER TABLE `udemy_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udemy_payments`
--
ALTER TABLE `udemy_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `udemy_program_enrollment`
--
ALTER TABLE `udemy_program_enrollment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_sections`
--
ALTER TABLE `udemy_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `udemy_student_reviews`
--
ALTER TABLE `udemy_student_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udemy_student_submissions`
--
ALTER TABLE `udemy_student_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_student_training`
--
ALTER TABLE `udemy_student_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `udemy_trainer_applications`
--
ALTER TABLE `udemy_trainer_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `udemy_trainer_feedback`
--
ALTER TABLE `udemy_trainer_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udemy_trainer_profiles`
--
ALTER TABLE `udemy_trainer_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `udemy_training_opportunities`
--
ALTER TABLE `udemy_training_opportunities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `udemy_training_programs`
--
ALTER TABLE `udemy_training_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_training_requests`
--
ALTER TABLE `udemy_training_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `udemy_training_sessions`
--
ALTER TABLE `udemy_training_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `udemy_users`
--
ALTER TABLE `udemy_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `udemy_venues`
--
ALTER TABLE `udemy_venues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `email_otps`
--
ALTER TABLE `email_otps`
  ADD CONSTRAINT `fk_email_otps_user` FOREIGN KEY (`user_id`) REFERENCES `udemy_users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
