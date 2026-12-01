-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 01:33 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent','Late') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `subject`, `attendance_date`, `status`) VALUES
(1, 2, '', '2026-12-01', 'Present'),
(2, 2, '', '2026-12-01', 'Late'),
(3, 2, '', '2026-12-02', 'Absent');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `grade` decimal(3,1) NOT NULL,
  `exam_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `grade_date` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject`, `grade`, `exam_date`, `created_at`, `grade_date`) VALUES
(5, 2, 'matematik', 5.0, '0000-00-00', '2026-12-01 12:19:12', '2026-12-01'),
(6, 2, 'gjuhe shqipe', 3.0, '0000-00-00', '2026-12-01 12:19:27', '2026-12-01');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `course` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `email`, `phone`, `course`, `created_at`) VALUES
(2, 'art', 'millaku', 'artmillaku@gmail.com', '0433333234', 'Matematik', '2026-11-26 13:34:27'),
(3, 'Ardit', 'Krasniqi', 'ardit.krasniqi@gmail.com', '044111222', 'IT', '2026-12-01 12:22:56'),
(4, 'Leon', 'Berisha', 'leon.berisha@gmail.com', '045222333', 'Computer Science', '2026-12-01 12:24:03'),
(5, 'Erion', 'Gashi', 'erion.gashi@gmail.com', '049333444', 'Matematik', '2026-12-01 12:25:08'),
(6, 'Dren', 'Hoxha', 'dren.hoxha@gmail.com', '044444555', 'Engineering', '2026-12-01 12:26:21'),
(7, 'Luan', 'Shala', 'luan.shala@gmail.com', '045555666', 'IT', '2026-12-01 12:27:01'),
(8, 'Blend', 'Kelmendi', 'blend.kelmendi@gmail.com', '049666777', 'Computer Science', '2026-12-01 12:27:46'),
(9, 'Altin', 'Morina', 'altin.morina@gmail.com', '044777888', 'IT', '2026-12-01 12:28:54'),
(10, 'Dion', 'Bytyqi', 'dion.bytyqi@gmail.com', '045888999', 'Matematik', '2026-12-01 12:29:28'),
(11, 'Endrit', 'Rexhepi', 'endrit.rexhepi@gmail.com', '049111222', 'Engineering', '2026-12-01 12:30:20'),
(12, 'Rron', 'Hasani', 'rron.hasani@gmail.com', '044222333', 'Computer Science', '2026-12-01 12:31:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `created_at`) VALUES
(1, 'kron', 'millaku', 'millakukron13@gmail.com', '$2y$10$wOsWFvPQJKKkzXBCtfY/AuN0AcEaSdnn4F/uiXxwHyu0RRBGWjj2e', '2026-11-19 17:41:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
