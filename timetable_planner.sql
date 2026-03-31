-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 05, 2026 at 09:23 PM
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
-- Database: `timetable_planner`
--

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `day` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`id`, `user_id`, `subject`, `day`, `start_time`, `end_time`) VALUES
(6, 2, 'data mining', 'Wednesday', '08:00:00', '09:00:00'),
(7, 2, 'data mining', 'Monday', '08:00:00', '09:00:00'),
(8, 2, 'Adbms', 'Monday', '10:00:00', '11:00:00'),
(9, 2, 'Data Structure', 'Monday', '13:00:00', '14:00:00'),
(10, 2, 'ADBMS', 'Tuesday', '08:00:00', '09:00:00'),
(11, 2, 'data mining', 'Tuesday', '13:00:00', '14:00:00'),
(14, 2, 'Data Structure', 'Friday', '08:00:00', '09:00:00'),
(15, 2, 'Java', 'Thursday', '08:00:00', '09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `todo_list`
--

CREATE TABLE `todo_list` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task` text NOT NULL,
  `deadline` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` varchar(20) DEFAULT NULL,
  `deleted` tinyint(1) DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `todo_list`
--

INSERT INTO `todo_list` (`id`, `user_id`, `task`, `deadline`, `status`, `created_at`, `type`, `deleted`, `deleted_at`) VALUES
(3, 1, 'project work', '2026-03-09', 'Pending', '2026-03-03 17:05:15', NULL, 0, NULL),
(4, 1, 'asignment', '2026-03-03', 'Pending', '2026-03-03 17:31:27', NULL, 0, NULL),
(9, 2, 'asignment', '2026-03-06', 'Pending', '2026-03-05 07:07:35', 'Assignment', 1, '2026-03-05 07:12:47'),
(10, 2, 'assignment', '2026-03-07', 'Completed', '2026-03-05 18:53:35', 'Assignment', 1, '2026-03-05 18:54:02'),
(11, 2, 'assignment', '2026-03-06', 'Pending', '2026-03-05 18:54:02', 'Assignment', 1, '2026-03-05 20:03:16'),
(12, 2, 'reading', '2026-03-06', 'Pending', '2026-03-05 19:19:14', 'Task', 1, '2026-03-05 20:16:12'),
(13, 2, 'friend\'s birthday', '2026-03-06', 'Pending', '2026-03-05 19:22:00', 'Event', 1, '2026-03-05 20:16:06'),
(14, 2, 'friend\'s birthday', '2026-03-06', 'Completed', '2026-03-05 20:16:27', 'Event', 0, NULL),
(15, 2, 'assignment', '2026-03-06', 'Pending', '2026-03-05 20:16:39', 'Assignment', 0, NULL),
(16, 2, 'Reading', '2026-03-06', 'Pending', '2026-03-05 20:16:56', 'Task', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `theme` varchar(20) DEFAULT 'light',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `theme`, `created_at`) VALUES
(1, 'Bari', 'bari@gmail.com', '$2y$10$IuyTdk1UuL1sdGwDUtJBdO4AXHU5KHRxSyS60JMCtR2bmBr9Iug2m', 'light', '2026-03-03 14:20:59'),
(2, 'carry', 'carry@gmail.com', '$2y$10$6uUzfjQwqlAVXp6zbeiWhe3HDp42OebA5Gih0ar2p3.Z.giqqGgGW', 'light', '2026-03-04 07:10:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `todo_list`
--
ALTER TABLE `todo_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `todo_list`
--
ALTER TABLE `todo_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `timetable`
--
ALTER TABLE `timetable`
  ADD CONSTRAINT `timetable_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `todo_list`
--
ALTER TABLE `todo_list`
  ADD CONSTRAINT `todo_list_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
