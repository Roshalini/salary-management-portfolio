-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2026 at 07:11 PM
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
-- Database: `salary_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `attendance_date`, `status`) VALUES
(1, 4, '2026-06-29', 'Present'),
(2, 7, '2026-05-14', 'Present'),
(3, 9, '2026-06-07', 'Present'),
(4, 7, '2026-06-29', 'Absent'),
(5, 9, '2026-06-29', 'Present'),
(6, 10, '2026-06-29', 'Present'),
(7, 11, '2026-06-29', 'Present'),
(8, 12, '2026-06-29', 'Absent'),
(9, 4, '2026-06-07', 'Present'),
(10, 7, '2026-06-07', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `staff_code` varchar(10) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `basic_salary` decimal(10,2) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','employee') DEFAULT 'employee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `staff_code`, `name`, `position`, `join_date`, `basic_salary`, `username`, `password`, `role`) VALUES
(1, '0001', 'Admin', 'Administrator', '2025-10-01', 30000.00, 'admin', 'admin123', 'admin'),
(4, '0002', 'Staff1', 'Manager', '2025-02-02', 35000.00, 'staff1', 'staff123', 'employee'),
(7, '0003', 'Staff2', 'Lecturer', '2025-02-16', 30000.00, 'staff2', 'staff234', 'employee'),
(9, '0004', 'Staff3', 'Lecturer', '2025-02-16', 30000.00, 'staff3', 'staff345', 'employee'),
(10, '0005', 'Staff4', 'Lecturer', '2025-02-09', 30000.00, 'staff4', 'staff456', 'employee'),
(11, '0006', 'Roshalini', 'Lecturer', '2024-07-07', 30000.00, 'staff5', 'staff567', 'employee'),
(12, '0007', 'Black Lover', 'HOD', '2026-03-01', 35000.00, 'staff6', 'staff678', 'employee');

-- --------------------------------------------------------

--
-- Table structure for table `payroll`
--

CREATE TABLE `payroll` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `month` varchar(20) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `gross_salary` decimal(10,2) DEFAULT NULL,
  `total_deduction` decimal(10,2) DEFAULT NULL,
  `net_salary` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Paid','Not Paid') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payroll`
--

INSERT INTO `payroll` (`id`, `employee_id`, `month`, `year`, `gross_salary`, `total_deduction`, `net_salary`, `payment_status`) VALUES
(1, 4, 'January', '2026', 42000.00, 15800.00, 26200.00, 'Paid'),
(2, 7, 'January', '2026', 30000.00, 0.00, 30000.00, 'Paid'),
(6, 6, 'January', '2026', 30000.00, 0.00, 30000.00, 'Paid'),
(11, 11, 'January', '2026', 37500.00, 15800.00, 21700.00, 'Paid'),
(12, 9, 'January', '2026', 30000.00, 0.00, 30000.00, 'Paid'),
(17, 10, 'January', '2026', 30000.00, 0.00, 30000.00, 'Paid'),
(20, 4, 'February', '2026', 42000.00, 15800.00, 26200.00, 'Paid'),
(21, 7, 'February', '2026', 37000.00, 10800.00, 26200.00, 'Paid'),
(22, 9, 'February', '2026', 36500.00, 14300.00, 22200.00, 'Paid'),
(23, 10, 'February', '2026', 30000.00, 0.00, 30000.00, 'Paid'),
(24, 11, 'February', '2026', 37500.00, 15800.00, 21700.00, 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `salary_config`
--

CREATE TABLE `salary_config` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `working_days` int(11) DEFAULT NULL,
  `bonus` decimal(10,2) DEFAULT NULL,
  `facilities` decimal(10,2) DEFAULT NULL,
  `loan` decimal(10,2) DEFAULT NULL,
  `advance_amount` decimal(10,2) DEFAULT NULL,
  `epf` decimal(10,2) DEFAULT NULL,
  `etf` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_config`
--

INSERT INTO `salary_config` (`id`, `employee_id`, `working_days`, `bonus`, `facilities`, `loan`, `advance_amount`, `epf`, `etf`) VALUES
(1, 4, 0, 5000.00, 2000.00, 5000.00, 10000.00, 300.00, 500.00),
(2, 11, 0, 5000.00, 2500.00, 5000.00, 10000.00, 300.00, 500.00),
(3, 7, 0, 5000.00, 2000.00, 0.00, 10000.00, 300.00, 500.00),
(4, 9, 2, 5000.00, 1500.00, 3500.00, 10000.00, 300.00, 500.00),
(5, 4, 2, 2000.00, 3000.00, 4000.00, 15000.00, 300.00, 500.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_code` (`staff_code`);

--
-- Indexes for table `payroll`
--
ALTER TABLE `payroll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_config`
--
ALTER TABLE `salary_config`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payroll`
--
ALTER TABLE `payroll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `salary_config`
--
ALTER TABLE `salary_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Constraints for table `salary_config`
--
ALTER TABLE `salary_config`
  ADD CONSTRAINT `salary_config_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
