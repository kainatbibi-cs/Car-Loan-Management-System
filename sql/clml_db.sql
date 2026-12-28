-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 18, 2025 at 06:29 PM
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
-- Database: `clml_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(6) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'password123');

-- --------------------------------------------------------

--
-- Table structure for table `bank_charges`
--

CREATE TABLE `bank_charges` (
  `id` int(11) NOT NULL,
  `manager_name` varchar(255) NOT NULL,
  `processing_charges` decimal(10,2) NOT NULL,
  `estimated_tax` decimal(10,2) NOT NULL,
  `user_income_estimation` decimal(10,2) NOT NULL,
  `documentation_charges` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bank_managers`
--

CREATE TABLE `bank_managers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `branch` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_managers`
--

INSERT INTO `bank_managers` (`id`, `name`, `username`, `password`, `branch`, `email`) VALUES
(3, 'Saba', 'saba', '123', 'abc411', 'saba@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `bank_manager_data`
--

CREATE TABLE `bank_manager_data` (
  `id` int(11) NOT NULL,
  `car_company` varchar(50) DEFAULT NULL,
  `processing_charges` decimal(10,2) DEFAULT NULL,
  `estimated_tax` decimal(10,2) DEFAULT NULL,
  `income_estimation_charges` decimal(10,2) DEFAULT NULL,
  `documentation_charges` decimal(10,2) DEFAULT NULL,
  `monthly_installment` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `car_company` varchar(50) NOT NULL,
  `car_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `car_charges`
--

CREATE TABLE `car_charges` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `processing_charges` decimal(10,2) NOT NULL,
  `estimated_tax` decimal(10,2) NOT NULL,
  `user_income_estimation_charges` decimal(10,2) NOT NULL,
  `documentation_charges` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_charges`
--

INSERT INTO `car_charges` (`id`, `car_id`, `processing_charges`, `estimated_tax`, `user_income_estimation_charges`, `documentation_charges`) VALUES
(12, 17, 1500.00, 7200.00, 800.00, 250.00),
(13, 18, 1000.00, 1750.00, 500.00, 200.00),
(14, 20, 1200.00, 2800.00, 650.00, 250.00),
(15, 19, 1800.00, 3900.00, 750.00, 300.00);

-- --------------------------------------------------------

--
-- Table structure for table `car_dealers`
--

CREATE TABLE `car_dealers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `dealer_name` varchar(255) DEFAULT NULL,
  `dealer_email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_dealers`
--

INSERT INTO `car_dealers` (`id`, `name`, `email`, `username`, `password`, `dealer_name`, `dealer_email`) VALUES
(3, 'Nouman', 'nouman@gmail.com', 'nouman', '123', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_delivery`
--

CREATE TABLE `car_delivery` (
  `id` int(11) NOT NULL,
  `delivery_months` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `car_inventory`
--

CREATE TABLE `car_inventory` (
  `id` int(11) NOT NULL,
  `dealer_username` varchar(50) NOT NULL,
  `car_company` varchar(100) NOT NULL,
  `car_name` varchar(100) NOT NULL,
  `car_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_inventory`
--

INSERT INTO `car_inventory` (`id`, `dealer_username`, `car_company`, `car_name`, `car_price`) VALUES
(17, 'nouman', 'Tesla', 'Model S', 89990.00),
(18, 'nouman', 'Toyota', 'Corolla', 21550.00),
(19, 'nouman', 'BMW', 'BMW 3 Series', 45800.00),
(20, 'nouman', 'Ford', 'F-150', 34445.00);

-- --------------------------------------------------------

--
-- Table structure for table `car_loans`
--

CREATE TABLE `car_loans` (
  `id` int(11) NOT NULL,
  `visitor_username` varchar(255) DEFAULT NULL,
  `car_company` varchar(255) DEFAULT NULL,
  `car_name` varchar(255) DEFAULT NULL,
  `installment_years` int(11) DEFAULT NULL,
  `advance_deposit` decimal(10,2) DEFAULT NULL,
  `car_delivery` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_loans`
--

INSERT INTO `car_loans` (`id`, `visitor_username`, `car_company`, `car_name`, `installment_years`, `advance_deposit`, `car_delivery`, `status`) VALUES
(3, 'arslan', 'Toyota', '18', 3, 2000.00, 1, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `car_loan_requests`
--

CREATE TABLE `car_loan_requests` (
  `id` int(11) NOT NULL,
  `visitor_id` int(11) DEFAULT NULL,
  `car_company` varchar(50) DEFAULT NULL,
  `car_name` varchar(50) DEFAULT NULL,
  `installment_years` int(2) DEFAULT NULL,
  `advance_deposit` decimal(10,2) DEFAULT NULL,
  `car_delivery` int(2) DEFAULT NULL,
  `processing_charges` decimal(10,2) DEFAULT NULL,
  `estimated_tax` decimal(10,2) DEFAULT NULL,
  `income_estimation` decimal(10,2) DEFAULT NULL,
  `documentation_charges` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `installment_years`
--

CREATE TABLE `installment_years` (
  `id` int(11) NOT NULL,
  `years` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_applications`
--

CREATE TABLE `loan_applications` (
  `id` int(11) NOT NULL,
  `visitor_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `installment_years` int(11) NOT NULL,
  `advance_deposit` decimal(10,2) NOT NULL,
  `car_delivery` int(11) NOT NULL,
  `car_price` decimal(10,2) NOT NULL,
  `processing_charges` decimal(10,2) NOT NULL,
  `estimated_tax` decimal(10,2) NOT NULL,
  `user_income_estimation_charges` decimal(10,2) NOT NULL,
  `documentation_charges` decimal(10,2) NOT NULL,
  `monthly_installment` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loan_charges`
--

CREATE TABLE `loan_charges` (
  `id` int(11) NOT NULL,
  `processing_charges` decimal(10,2) DEFAULT NULL,
  `estimated_tax` decimal(10,2) DEFAULT NULL,
  `income_estimation_charges` decimal(10,2) DEFAULT NULL,
  `documentation_charges` decimal(10,2) DEFAULT NULL,
  `monthly_installment` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_charges`
--

INSERT INTO `loan_charges` (`id`, `processing_charges`, `estimated_tax`, `income_estimation_charges`, `documentation_charges`, `monthly_installment`) VALUES
(1, 3000.00, 3000.00, 4000.00, 5000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `address`) VALUES
(1, 'arslan', '123', 'Arslan Asghar', 'arslan@gmail.com', '03032046086', 'Lahore');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bank_charges`
--
ALTER TABLE `bank_charges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bank_managers`
--
ALTER TABLE `bank_managers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bank_manager_data`
--
ALTER TABLE `bank_manager_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_charges`
--
ALTER TABLE `car_charges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `car_dealers`
--
ALTER TABLE `car_dealers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_delivery`
--
ALTER TABLE `car_delivery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_inventory`
--
ALTER TABLE `car_inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_loans`
--
ALTER TABLE `car_loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_loan_requests`
--
ALTER TABLE `car_loan_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitor_id` (`visitor_id`);

--
-- Indexes for table `installment_years`
--
ALTER TABLE `installment_years`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_applications`
--
ALTER TABLE `loan_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visitor_id` (`visitor_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `loan_charges`
--
ALTER TABLE `loan_charges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bank_charges`
--
ALTER TABLE `bank_charges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bank_managers`
--
ALTER TABLE `bank_managers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bank_manager_data`
--
ALTER TABLE `bank_manager_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `car_charges`
--
ALTER TABLE `car_charges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `car_dealers`
--
ALTER TABLE `car_dealers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `car_delivery`
--
ALTER TABLE `car_delivery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `car_inventory`
--
ALTER TABLE `car_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `car_loans`
--
ALTER TABLE `car_loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `car_loan_requests`
--
ALTER TABLE `car_loan_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `installment_years`
--
ALTER TABLE `installment_years`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_applications`
--
ALTER TABLE `loan_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `loan_charges`
--
ALTER TABLE `loan_charges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `car_charges`
--
ALTER TABLE `car_charges`
  ADD CONSTRAINT `car_charges_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `car_inventory` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `car_loan_requests`
--
ALTER TABLE `car_loan_requests`
  ADD CONSTRAINT `car_loan_requests_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`id`);

--
-- Constraints for table `loan_applications`
--
ALTER TABLE `loan_applications`
  ADD CONSTRAINT `loan_applications_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`id`),
  ADD CONSTRAINT `loan_applications_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `car_inventory` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
