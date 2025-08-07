-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 26, 2025 at 07:44 PM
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
-- Database: `she_shine_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` int(11) NOT NULL,
  `adminName` varchar(30) DEFAULT NULL,
  `adminPhone` varchar(30) DEFAULT NULL,
  `adminEmail` varchar(50) DEFAULT NULL,
  `adminPassword` varchar(255) DEFAULT NULL,
  `adminAddress` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `adminName`, `adminPhone`, `adminEmail`, `adminPassword`, `adminAddress`) VALUES
(1, 'Myat Sandi', '0987631636', 'myatsandie@gmail.com', '$2y$10$l2c6XMZ2UgxV4CGBhyD6COXsg2YIXd9N89mA3zexhtP5eG.b7VJsm', '43 Pyay Rd, Yangon, Myanmar'),
(3, 'Su Latt Yee', '09788386926', 'sulattyee@gmail.com', 'Test@123', '14 Ma Kyee Kyee Street, Yangon, Myanmar'),
(4, 'Sandi Chel', '09278389980', 'sandichel@gmail.com', '$2y$10$sIMTz0tR/nYJ5VizG9ZdpOf/1r84RCaExRiZAqxzWkWG/6QkLnyd.', '30 War Kel Ma Street, Yangon, Myanmar');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `stylist_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `status` enum('pending','confirmed','canceled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `service_id`, `stylist_id`, `date`, `time`, `status`) VALUES
(1, 1, 8, 2, '2025-01-25', '11:00:00', 'confirmed'),
(2, 4, 11, 3, '2025-01-25', '17:00:00', 'canceled'),
(3, 1, 7, 6, '2025-01-31', '09:00:00', 'confirmed'),
(4, 3, 14, 5, '2025-01-26', '11:22:00', 'confirmed'),
(5, 4, 14, 2, '2025-01-30', '18:00:00', 'confirmed'),
(8, 1, 11, 4, '2025-01-30', '10:00:00', 'canceled'),
(17, 3, 7, 2, '2025-01-28', '13:00:00', 'confirmed'),
(18, 3, 8, 6, '2025-01-28', '17:00:00', 'canceled'),
(19, 3, 11, 4, '2025-02-28', '18:00:00', 'pending'),
(20, 3, 8, 2, '2025-01-31', '18:00:00', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(11) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `Time` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contact_id`, `phone`, `email`, `address`, `Time`) VALUES
(1, '+95 9798278615', 'sheshinesalon@gmail.com', '41 Pan Ta Naw Street, Yangon', 'Mon-Sun (-Wed) : 9 AM - 7 PM');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `enquiry_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`enquiry_id`, `customer_name`, `email`, `message`, `status`, `created_at`) VALUES
(1, 'Nandar', 'nandar@gmail.com', 'I love the blowdry service. I\'m coming again! ', 'read', '2025-01-24 22:01:50'),
(3, 'Nandar', 'nandar@gmail.com', 'Hi there, I recently visited your salon and I just wanted to let you know how impressed I was. The atmosphere was so relaxing and the interior design is beautiful. I felt very welcomed and comfortable. Thanks for providing such a wonderful experience. \r\n', 'read', '2025-01-24 22:18:49');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `image_id` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoice_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `service_description`, `price`, `duration`, `image_path`) VALUES
(7, 'Curtain Hair Cut', 'A haircut to refresh your look. Can show preference pictures.', 7000, 40, 'images/services/buthaircut.jpg'),
(8, 'Hair Color', 'A full hair color treatment, including consultation for the best color match.', 40000, 98, 'images/services/haircolor.jpg'),
(10, 'Hair Perm', 'A chemical process to add volume and curls to your hair, perfect for any occasion.', 80000, 120, 'images/services/hairperm.jpg'),
(11, 'Hair Treatment', 'A deep conditioning treatment to restore and hydrate your hair.', 58000, 45, 'images/services/hairtreatment.jpg'),
(12, 'Blow Dry', 'A blowout service to give you voluminous, shiny hair with lasting style.', 35000, 45, 'images/services/blowdry.jpg'),
(13, 'Hair Straightening', 'A straightening treatment to make your hair sleek, smooth, and frizz-free.', 100000, 120, 'images/services/hairstraightening.jpg'),
(14, 'Scalp Massage', 'A relaxing massage for the scalp that helps with relaxation and hair growth.', 14000, 30, 'images/services/scalpmassage.jpg'),
(15, 'Updo Hairstyle', 'An elegant hairstyle for weddings, parties, or special events.', 60000, 90, 'images/services/updo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `stylists`
--

CREATE TABLE `stylists` (
  `stylist_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stylists`
--

INSERT INTO `stylists` (`stylist_id`, `name`, `specialization`, `profile_picture`) VALUES
(2, 'May Kabyar', 'Haircuts & Styling', 'images/stylists/stylist1.jpg'),
(3, 'Thin Thu', 'Color Specialist', 'images/stylists/stylist2.jpg'),
(4, 'Ei Thazin Ko', 'Updos & Bridal Styles', 'images/stylists/stylist3.jpg'),
(5, 'Su Shoon Lei', 'Elegant Cuts & Trendy Styles', 'images/stylists/stylist4.jpg'),
(6, 'Hnin Thant', 'Blowouts & Styling', 'images/stylists/stylist5.jpg'),
(7, 'Saung Akari', 'Hair Extensions', 'images/stylists/stylist6.jpg'),
(10, 'Shwe Zin', 'Hair Extensions', 'images/stylists/stylist7.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `phone_number`, `email`, `registration_date`, `password`) VALUES
(1, 'Theint Nay Chi Tun', '09799273894', 'naychitun@gmail.com', '2025-01-24 15:28:35', '$2y$10$dOahqpaUic0sSzBE8NDdEu7XPlD412f7uB5d0sknC5OIlrCgidS8y'),
(3, 'Nandar', '095012893', 'nandar@gmail.com', '2025-01-24 22:05:28', '$2y$10$cQE9LFp5pisx4taYSHsulerhxdWegkiavSs0n6.Uisc6bO3V1rP4O'),
(4, 'Yamone Nwe', '09876545657', 'yamonenwe@gmail.com', '2025-01-25 04:52:53', '$2y$10$xhDAFy3l4GODldMX1FzK4ONcQ.M2.IggU4OHLYDfbq4VyS7tpu60.'),
(5, 'Nicoleman', '0978876543', 'nicoleman@gmail.com', '2025-01-25 20:22:30', '$2y$10$WDRdESEc5JovWO9LqsyRueMJfyzeAJHR9pwFur8ThFBJuZHz9pNiC');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`),
  ADD UNIQUE KEY `adminEmail` (`adminEmail`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `stylist_id` (`stylist_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`enquiry_id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`image_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `stylists`
--
ALTER TABLE `stylists`
  ADD PRIMARY KEY (`stylist_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `enquiry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `stylists`
--
ALTER TABLE `stylists`
  MODIFY `stylist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`),
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`stylist_id`) REFERENCES `stylists` (`stylist_id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `invoices_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
