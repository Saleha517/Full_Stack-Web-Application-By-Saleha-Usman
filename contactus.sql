-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 03:20 PM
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
-- Database: `contactus`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `attended` tinyint(1) DEFAULT NULL,
  `marked_on` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `event_id`, `student_id`, `attended`, `marked_on`) VALUES
(1, 2, 41, 1, '2005-12-31 15:02:00'),
(3, 30, 54, 0, '2014-11-09 14:11:00'),
(4, 23, 678, 1, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `certificate_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `certificate_url` varchar(255) NOT NULL,
  `issued_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`certificate_id`, `event_id`, `student_id`, `certificate_url`, `issued_on`) VALUES
(2, 11, 100, 'images/imagedfdff.PNG', '2043-03-31 00:00:00'),
(3, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(4, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(5, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(6, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(7, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(8, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(9, 11, 100, 'images/imagedfdff.PNG', '2025-09-04 00:00:00'),
(10, 11, 100, 'images/imagedfdff.PNG', '2025-09-04 00:00:00'),
(11, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(12, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(13, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(14, 11, 100, 'images/imagedfdff.PNG', '2025-09-03 00:00:00'),
(15, 11, 100, 'images/imagedfdff.PNG', '2025-09-02 00:00:00'),
(16, 11, 100, 'images/imagedfdff.PNG', '2025-09-02 00:00:00'),
(17, 23, 678, 'images/133982740807682394.jpg', '2025-08-09 00:00:00'),
(18, 23, 678, 'images/133982740807682394.jpg', '2025-08-09 00:00:00'),
(19, 23, 678, 'images/1.jpg', '2025-04-05 00:00:00'),
(20, 23, 678, 'images/1.jpg', '2025-04-05 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `contact_message`
--

CREATE TABLE `contact_message` (
  `Id` int(11) NOT NULL,
  `Name` varchar(250) NOT NULL,
  `Email` varchar(250) NOT NULL,
  `Subject` varchar(250) NOT NULL,
  `Message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_message`
--

INSERT INTO `contact_message` (`Id`, `Name`, `Email`, `Subject`, `Message`) VALUES
(1, 'abdul samad', ' 123abdulsamad2211@gmail.com', ' english', 'tfgghhnbb'),
(2, 'abdul samad', ' 123abdulsamad2211@gmail.com', ' english', 'efedv'),
(3, 'abdul samad', ' 123abdulsamad2211@gmail.com', ' english', 'ghjmbh'),
(4, 'Hedwig Herring', ' qujivypehy@mailinator.com', ' Quam cumque aspernat', 'Nulla enim tempor no'),
(5, 'Hedwig Herring', ' qujivypehy@mailinator.com', ' Quam cumque aspernat', 'Nulla enim tempor no'),
(6, 'Hedwig Herring', ' qujivypehy@mailinator.com', ' Quam cumque aspernat', 'Nulla enim tempor no'),
(7, 'Katell Padilla', ' jygul@mailinator.com', ' Quis repudiandae obc', 'Voluptatem dolores a'),
(8, 'Saboor', ' sabboor@gmail.com', ' english', 'wertyuioasdfghjkx');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Venue` varchar(100) DEFAULT NULL,
  `organizer_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `Title`, `description`, `category`, `Date`, `Time`, `Venue`, `organizer_id`) VALUES
(1, 'Tech Conference 2025', 'A full-day conference on AI, cloud, and modern technologies.', 'Technology', '2025-10-05', '10:00:00', 'Expo Center, Karachi', 101),
(0, 'Non molestias iusto ', 'Voluptate eos ratio', 'Technical', '1981-12-05', '05:41:00', 'Ea dolorem totam aut', 22),
(0, 'Est sint ipsum pro', 'Sit cumque ea in est', 'Technical', '1980-05-22', '10:59:00', 'Tempora excepturi cu', 98),
(0, 'Explicabo Totam adi', 'Duis rem aliquam lab', 'Technical', '1972-06-09', '06:51:00', 'Minima id corporis ', 59);

-- --------------------------------------------------------

--
-- Table structure for table `event_seating`
--

CREATE TABLE `event_seating` (
  `event_id` int(11) NOT NULL,
  `venue_id` int(11) NOT NULL,
  `total_seats` int(11) NOT NULL,
  `seats_booked` int(11) DEFAULT 0,
  `seats_available` int(11) GENERATED ALWAYS AS (`total_seats` - `seats_booked`) STORED,
  `waitlist_enabled` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_seating`
--

INSERT INTO `event_seating` (`event_id`, `venue_id`, `total_seats`, `seats_booked`, `waitlist_enabled`) VALUES
(0, 2, 67, 1, 1),
(1, 2, 56, 9, 1),
(4, 2, 52, 23, 1),
(5, 3, 3131, 31, 0),
(6, 3, 6, 0, 0),
(9, 5, 56, 9, 0),
(11, 3, 4363, 42, 0);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` between 1 and 5),
  `comments` text DEFAULT NULL,
  `submitted_on` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `event_id`, `student_id`, `rating`, `comments`, `submitted_on`) VALUES
(7, 1, 100, 2, 'k', '2025-09-13 15:07:47'),
(8, 1, 100, 2, 'k', '2025-09-13 15:09:56'),
(9, 1, 100, 3, 'good', '2025-09-13 15:10:11'),
(0, 1, 100, 2, 'Modi velit numquam f', '2025-09-13 03:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `registration_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `registered_on` datetime DEFAULT current_timestamp(),
  `status` enum('confirmed','cancelled','waitlist') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `userdetails`
--

CREATE TABLE `userdetails` (
  `detail_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `enrollment_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userdetails`
--

INSERT INTO `userdetails` (`detail_id`, `user_id`, `full_name`, `mobile`, `department`, `enrollment_no`) VALUES
(1, 39, 'Danielle Frederick', 'Necessitatibus ', 'Officia quae minima ', '35'),
(2, 40, 'Noor', '9876', 'IT', '0977777'),
(3, 41, 'umehani', '8989', 'IT', '0356778'),
(4, 42, 'Zachary Gaines', '234567', 'xcvbnm', '3456789'),
(5, 44, 'Hu Wise', 'Ut possimus dol', 'Et quas quis qui a n', '79'),
(6, 47, 'Hope Henderson', 'Quia dolor repe', 'Unde ipsum similique', '87');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Role` enum('participant','organizer','admin') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `Email`, `password`, `Role`, `created_at`) VALUES
(1, 'ali@gmail.com', '123', '', '0000-00-00 00:00:00'),
(4, 'h@gmail.com', '23456', 'admin', '0000-00-00 00:00:00'),
(6, 'ali677@gmail.com', '8686', '', '2025-09-12 11:43:28'),
(11, 'abbas@gmail.com', '12345', '', '2025-09-12 11:58:15'),
(12, 'w244@gmail.com', '09876', '', '2025-09-12 11:59:35'),
(13, 'kfc@gmail.com', '6474', 'admin', '2025-09-12 12:01:27'),
(17, 'sky@gmail.com', '7636', '', '2025-09-12 12:09:49'),
(19, 'dishu.k473@gmail.com', '7744', 'organizer', '2025-09-12 12:12:12'),
(21, 's@gmail.com', '767677', '', '2025-09-12 12:17:08'),
(22, 'ee@gamail.com', '6676', '', '2025-09-12 12:39:23'),
(23, 'jjj@gmail.com', '9069', 'participant', '2025-09-12 12:41:06'),
(25, 'h898@gmail.com', '8786', 'admin', '2025-09-12 12:42:28'),
(26, 'hk@gmail.com', '6567', 'organizer', '2025-09-12 12:42:51'),
(27, 'h66@gmail.com', '64', 'admin', '2025-09-12 12:43:14'),
(28, '', '', '', '2025-09-12 12:52:35'),
(36, 'dishu.k42273@gmail.com', '6788', 'participant', '2025-09-12 13:04:14'),
(37, 'h8o89@gmail.com', '777', '', '2025-09-12 13:09:19'),
(38, 'fyjo@mailinator.com', 'Pa$$w0rd!', 'admin', '2025-09-12 13:27:04'),
(39, 'bizugot@mailinator.com', 'Pa$$w0rd!', 'admin', '2025-09-12 13:28:03'),
(40, 'nisa@gmail.com', '12345', 'admin', '2025-09-12 13:28:47'),
(41, 'hani@gmail.com', '12345', 'participant', '2025-09-12 13:38:19'),
(42, 'dfghjk@gmail.com', 'sdfghj', 'admin', '2025-09-13 09:57:32'),
(44, 'cavudel@mailinator.com', 'Pa$$w0rd!', 'admin', '2025-09-13 09:57:47'),
(47, 'wiqi@mailinator.com', 'Pa$$w0rd!', 'admin', '2025-09-13 10:25:39');

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `venue_id` int(11) NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `location` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venues`
--

INSERT INTO `venues` (`venue_id`, `venue_name`, `location`) VALUES
(1, 'Main Auditorium', 'Central Campus'),
(2, 'Sports Complex', 'West Wing'),
(3, 'Conference Hall A', 'Admin Block'),
(4, 'Conference Hall B', 'Admin Block'),
(5, 'Computer Lab 1', 'IT Department'),
(6, 'Computer Lab 2', 'Engineering Block'),
(7, 'Open Air Theatre', 'Garden Area'),
(8, 'Cultural Center', 'Arts Block'),
(9, 'Library Hall', 'Main Library'),
(10, 'Cafeteria Stage', 'Food Court');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`certificate_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `contact_message`
--
ALTER TABLE `contact_message`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `fk_venue` (`venue_id`);

--
-- Indexes for table `userdetails`
--
ALTER TABLE `userdetails`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`venue_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `certificate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `contact_message`
--
ALTER TABLE `contact_message`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `userdetails`
--
ALTER TABLE `userdetails`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `venue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `userdetails`
--
ALTER TABLE `userdetails`
  ADD CONSTRAINT `userdetails_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
