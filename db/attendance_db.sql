-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 01:32 AM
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
-- Database: `attendance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'CREATE_COURSE', 'Added course: BS Information Technology (BS_IT)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 10:16:15'),
(2, 1, 'UPDATE_COURSE', 'Updated course: BS Information Technology (BSIT)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 10:24:29'),
(3, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 19:06:50'),
(4, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 1 on Monday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 20:55:29'),
(5, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 1 on Tuesday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 20:55:51'),
(6, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 3 on Thursday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 20:56:12'),
(7, 1, 'DELETE_STUDENT', 'Removed student ID: 6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 21:16:01'),
(8, 1, 'UPDATE_STUDENT', 'Updated student: Ali Asif (2024-CS-02)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 21:17:07'),
(9, 1, 'UPDATE_STUDENT', 'Updated student: Ali Asif (2024-CS-02)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 21:17:12'),
(10, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 21:18:31'),
(11, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-11 21:18:41'),
(12, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 05:14:59'),
(13, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 2 on 2026-03-12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 05:15:27'),
(14, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 22:56:19'),
(15, 1, 'UPDATE_FACULTY', 'Updated faculty: Umair Waqas (12345)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 23:05:51'),
(16, 16, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 23:06:28'),
(17, 1, 'CREATE_SUBJECT', 'Added subject: programming (it_123)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 23:09:13'),
(18, 1, 'CREATE_ASSIGNMENT', 'Assigned teacher 16 to subject 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-09 23:09:45'),
(19, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 02:59:13'),
(20, 1, 'UPDATE_FACULTY', 'Updated faculty: Prof. Sara Khan (FAC-002)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:06:26'),
(21, 1, 'CREATE_DEPT', 'Added department: BBIS (DBA)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:17:21'),
(22, 1, 'CREATE_FACULTY', 'Added faculty: Dr Atif Gill (FAC-005)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:18:41'),
(23, 1, 'UPDATE_FACULTY', 'Updated faculty: Dr Atif Gill (FAC-005)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:19:00'),
(24, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:20:32'),
(25, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 5 on 2026-03-12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:23:50'),
(26, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 5 on 2026-03-12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:24:41'),
(27, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 5 on 2026-03-12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-12 03:24:47'),
(28, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 5 on Monday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:23:27'),
(29, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:27:04'),
(30, 1, 'UPDATE_STUDENT', 'Updated student: Amna (2025_SE_63)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:28:57'),
(31, 1, 'CREATE_COURSE', 'Added course: Bacholour in Business and information system (BBIS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:32:23'),
(32, 1, 'UPDATE_COURSE', 'Updated course: Bacholour in Business and information system (BBIS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:32:53'),
(33, 1, 'UPDATE_DEPT', 'Updated department: DBA (DBA)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:33:33'),
(34, 1, 'UPDATE_DEPT', 'Updated department: DBA (BBIS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 09:33:52'),
(35, 1, 'DELETE_STUDENT', 'Removed student ID: 14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:02:30'),
(36, 1, 'DELETE_STUDENT', 'Removed student ID: 14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:03:52'),
(37, 1, 'UPDATE_STUDENT', 'Updated student: Ali (2025_CS_07)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:04:21'),
(38, 1, 'DELETE_STUDENT', 'Removed student ID: 14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:04:21'),
(39, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:08:55'),
(40, 1, 'UPDATE_STUDENT', 'Updated student: Asif (2025_CS_42)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:11:53'),
(41, 1, 'UPDATE_STUDENT', 'Updated student: Asif (2025_CS_42)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:12:35'),
(42, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:14:03'),
(43, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:14:15'),
(44, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-13 11:14:29'),
(45, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:13:36'),
(46, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:16:55'),
(47, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:17:05'),
(48, 1, 'UPDATE_FACULTY', 'Updated faculty: Umair Waqas (12345)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:19:20'),
(49, 1, 'UPDATE_FACULTY', 'Updated faculty: Umair Waqas (12345)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:19:31'),
(50, 1, 'UPDATE_FACULTY', 'Updated faculty: Umair Waqas (12345)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:19:50'),
(51, 1, 'UPDATE_STUDENT', 'Updated student: Amna (2025_SE_63)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:23:56'),
(52, 1, 'UPDATE_SUBJECT', 'Updated subject: programming (IT_123)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:28:28'),
(53, 1, 'UPDATE_SUBJECT', 'Updated subject: Project management (PM_504)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:32:07'),
(54, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 1 on 2026-03-21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:44:15'),
(55, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 2 on 2026-03-21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:44:43'),
(56, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 2 on 2026-03-21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-21 12:44:49'),
(57, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 3 on 2026-03-25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-25 06:41:18'),
(58, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 3 on 2026-03-25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-25 06:41:26'),
(59, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 4 on 2026-03-25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-25 06:42:04'),
(60, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 3 on 2026-03-25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-25 10:05:50'),
(61, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 3 on 2026-03-25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-25 11:53:29'),
(62, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 5 on 2026-03-25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-25 11:53:59'),
(63, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-26 06:27:52'),
(64, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-26 06:28:21'),
(65, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-26 06:28:29'),
(66, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-26 06:31:21'),
(67, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-27 04:17:52'),
(68, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-03-30 10:52:19'),
(69, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:22:11'),
(70, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:22:50'),
(71, 13, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:23:53'),
(72, 13, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:24:09'),
(73, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:25:35'),
(74, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:26:21'),
(75, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 00:30:30'),
(76, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 22:54:16'),
(77, 1, 'ENROLL_STUDENTS', 'Updated enrollments for Section ID: 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 22:55:03'),
(78, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 1, Section ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 23:13:19'),
(79, 1, 'CREATE_COURSE', 'Added course: BS ENGLISH (BS_EN)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 23:23:50'),
(80, 1, 'CREATE_SUBJECT', 'Added subject: Functional English (EN_66)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 23:24:56'),
(81, 1, 'CREATE_SECTION', 'Added section: BS_EN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 23:37:57'),
(82, 1, 'UPDATE_STUDENT', 'Updated student: Asif (2025_CS_42)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-26 23:40:26'),
(83, 1, 'DELETE_COURSE', 'Removed course ID: 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:08:00'),
(84, 1, 'DELETE_STUDENT', 'Removed student ID: 23', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:09:20'),
(85, 1, 'DELETE_STUDENT', 'Removed student ID: 26', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:09:24'),
(86, 1, 'DELETE_STUDENT', 'Removed student ID: 22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:09:27'),
(87, 1, 'CREATE_DEPT', 'Added department: Dept of Computer Science (Dept of CS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:16:09'),
(88, 1, 'CREATE_DEPT', 'Added department: Department of Business Administration (DBA)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:16:31'),
(89, 1, 'UPDATE_DEPT', 'Updated department: Deptartment of Computer Science (Dept of CS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:16:50'),
(90, 1, 'CREATE_DEPT', 'Added department: Department of Chemistry (Dept of CHEM)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:17:17'),
(91, 1, 'CREATE_STUDENT', 'Enrolled student: student 1 bscs (2024-BSCS-01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:18:12'),
(92, 1, 'CREATE_COURSE', 'Added course: BS Computer Science (BSCS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:18:41'),
(93, 1, 'CREATE_COURSE', 'Added course: BS Chemistry (BSCHEM)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:18:54'),
(94, 1, 'CREATE_COURSE', 'Added course: Bachelor of Information System (BSIS)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:19:38'),
(95, 1, 'CREATE_SUBJECT', 'Added subject: Intro to Programming (CS101)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:20:20'),
(96, 1, 'CREATE_SUBJECT', 'Added subject: Web Engineering (CS102)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:20:46'),
(97, 1, 'CREATE_SUBJECT', 'Added subject: Information Systems (DBA101)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:20:59'),
(98, 1, 'CREATE_SECTION', 'Added section: BBIS-8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:21:24'),
(99, 1, 'CREATE_SECTION', 'Added section: BSCS-1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:21:39'),
(100, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 8, Section ID: 9', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:31:45'),
(101, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 7 on 2026-04-27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:32:23'),
(102, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 7 on Tuesday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:34:32'),
(103, 1, 'DELETE_FACULTY', 'Removed faculty ID: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:35:52'),
(104, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 7 on 2026-04-27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 00:37:07'),
(105, 1, 'CREATE_STUDENT', 'Enrolled student: Nora (2026_BSCH_12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 11:59:42'),
(106, 1, 'CREATE_SECTION', 'Added section: BSCHEM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:01:07'),
(107, 1, 'UPDATE_SECTION', 'Updated section: BSCH_2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:01:35'),
(108, 1, 'UPDATE_STUDENT', 'Updated student: Nora (2026_BSCHEM_12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:03:31'),
(109, 1, 'CREATE_SUBJECT', 'Added subject: information security (CHEM_12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:05:15'),
(110, 1, 'UPDATE_SUBJECT', 'Updated subject: information security (CHEM12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:05:41'),
(111, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 9, Section ID: 8', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:06:17'),
(112, 1, 'CREATE_FACULTY', 'Added faculty: Mam Areeka (345)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:09:45'),
(113, 1, 'UPDATE_SUBJECT', 'Updated subject: information security (CH12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:13:15'),
(114, 1, 'UPDATE_COURSE', 'Updated course: BS Chemistry (BSCH)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:14:48'),
(115, 1, 'UPDATE_STUDENT', 'Updated student: Nora (2026_BSCH_12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:15:41'),
(116, 1, 'UPDATE_DEPT', 'Updated department: Department of Chemistry (Dept of CH)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:15:57'),
(117, 1, 'UPDATE_SUBJECT', 'Updated subject: information security (CH121)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:17:41'),
(118, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 10, Section ID: 10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 12:20:01'),
(119, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 8 on Monday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:31:58'),
(120, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 10, Section ID: 10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:32:26'),
(121, 1, 'CREATE_DEPT', 'Added department: Department of English (BSEN)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:34:57'),
(122, 1, 'UPDATE_DEPT', 'Updated department: Department of English (BSENG)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:35:09'),
(123, 1, 'UPDATE_DEPT', 'Updated department: Department of English (Dept of ENG)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:35:35'),
(124, 1, 'CREATE_FACULTY', 'Added faculty: Mam Alia (999)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:36:39'),
(125, 1, 'CREATE_STUDENT', 'Enrolled student: nabia (2025_EN_03)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:38:00'),
(126, 1, 'CREATE_SUBJECT', 'Added subject: English grammer (EN_77)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:39:14'),
(127, 1, 'CREATE_COURSE', 'Added course: BS ENGLISH (BS_EN)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:40:00'),
(128, 1, 'UPDATE_SUBJECT', 'Updated subject: English grammer (EN77)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:41:09'),
(129, 1, 'CREATE_SECTION', 'Added section: BS_EN', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:42:06'),
(130, 1, 'TIMETABLE_ADD', 'Added schedule for assignment 9 on Wednesday', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:43:08'),
(131, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 11, Section ID: 11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:43:26'),
(132, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 9 on 2026-04-28', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 22:43:40'),
(133, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:30:36'),
(134, 1, 'DELETE_FACULTY', 'Removed faculty ID: 31', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:32:39'),
(135, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:32:52'),
(136, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:35:00'),
(137, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:39:28'),
(138, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:43:16'),
(139, 1, 'UPDATE_FACULTY', 'Updated faculty: Mam Anaya (12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:43:53'),
(140, 1, 'UPDATE_FACULTY', 'Updated faculty: Mam Anaya (12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:44:50'),
(141, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 22:59:18'),
(142, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 23:00:25'),
(143, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/admin/manage_faculty.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:45:50'),
(144, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/faculty_contacts.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:03'),
(145, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/child_timetable.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:04'),
(146, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:05'),
(147, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:06'),
(148, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:06'),
(149, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:07'),
(150, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:07'),
(151, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:07'),
(152, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:07'),
(153, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:07'),
(154, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:07'),
(155, 34, 'UNAUTHORIZED_ACCESS', 'User attempted to access: dashboard/parent/my_children.php', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:08'),
(156, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:46:57'),
(157, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 8 on 2026-05-01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 10:55:24'),
(158, 1, 'UPDATE_FACULTY', 'Updated faculty: Dr. Ahmed Ali (FAC-001)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 11:09:37'),
(159, 1, 'CREATE_DEPT', 'Added department: Department of Math (BSMATH)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:43:44'),
(160, 1, 'UPDATE_FACULTY', 'Updated faculty: Dr. Ahmed Ali (FAC-001)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:43:55'),
(161, 1, 'CREATE_STUDENT', 'Enrolled student: Duaa (2025_MATH_44)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:45:25'),
(162, 1, 'CREATE_COURSE', 'Added course: BS MATH (BSMATH)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:46:08'),
(163, 1, 'CREATE_SECTION', 'Added section: BSMATH_3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:46:52'),
(164, 1, 'CREATE_SUBJECT', 'Added subject: Set theory (MATH108)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:49:05'),
(165, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 12, Section ID: 12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:50:23'),
(166, 1, 'UPDATE_DEPT', 'Updated department: Department of Math (BSMATH)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:53:25'),
(167, 1, 'UPDATE_DEPT', 'Updated department: Department of Math (Dep of MATH)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:53:51'),
(168, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 10 on 2026-05-01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 20:54:38'),
(169, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:03:55'),
(170, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:04:11'),
(171, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:05:35'),
(172, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:06:20'),
(173, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:07:42'),
(174, 1, 'DELETE_STUDENT', 'Removed student ID: 36', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:08:28'),
(175, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:09:03'),
(176, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:10:50'),
(177, 1, 'UPDATE_STUDENT', 'Updated student: Duaa (2025_BAMATH_02)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:11:56'),
(178, 37, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:13:07'),
(179, 1, 'UPDATE_STUDENT', 'Updated student: Duaa (2025_BAMATH_02)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:17:06'),
(180, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 12, Section ID: 12', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:18:58'),
(181, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 10 on 2026-05-01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-01 21:19:38'),
(182, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 05:18:57'),
(183, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 05:20:40'),
(184, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 05:23:07'),
(185, 37, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 05:24:27'),
(186, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 05:28:51'),
(187, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 10:54:42'),
(188, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 11:18:22'),
(189, 37, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 11:23:25'),
(190, 1, 'UPDATE_STUDENT', 'Updated student: Nimra (2026_BSCH_12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 11:28:29'),
(191, 1, 'ENROLL_SUBJECT', 'Updated enrollments for Subject ID: 10, Section ID: 10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 11:30:04'),
(192, 1, 'DELETE_STUDENT', 'Removed student ID: 30', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:39:02'),
(193, 1, 'LOGOUT', 'User logged out of the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:40:21'),
(194, 1, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:42:17'),
(195, 1, 'UPDATE_STUDENT', 'Updated student: Amna (2026_BSCH_08)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:42:46'),
(196, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:43:53'),
(197, 39, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:44:43'),
(198, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:53:59'),
(199, 34, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:59:21'),
(200, 39, 'LOGIN', 'User logged into the system.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 20:59:47'),
(201, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 7 on 2026-05-04', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 12:23:30'),
(202, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 6 on 2026-05-04', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 12:31:20'),
(203, 1, 'MARK_ATTENDANCE', 'Marked attendance for assignment ID: 6 on 2026-05-05', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 23:25:35');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `assignment_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('P','A','L') DEFAULT 'P',
  `marked_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `assignment_id`, `student_id`, `attendance_date`, `status`, `marked_by`, `created_at`) VALUES
(23, 7, 28, '2026-04-27', 'P', 1, '2026-04-27 00:32:23'),
(24, 7, 28, '2026-04-27', 'P', 1, '2026-04-27 00:37:07'),
(25, 9, 33, '2026-04-28', 'P', 1, '2026-04-27 22:43:39'),
(28, 10, 37, '2026-05-01', 'P', 1, '2026-05-01 21:19:38'),
(29, 7, 28, '2026-05-04', 'A', 1, '2026-05-04 12:23:30'),
(30, 6, 28, '2026-05-04', 'A', 1, '2026-05-04 12:31:20'),
(31, 6, 28, '2026-05-05', 'A', 1, '2026-05-04 23:25:35');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `dept_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `course_code`, `dept_id`) VALUES
(7, 'BS Computer Science', 'BSCS', 6),
(8, 'BS Chemistry', 'BSCH', 8),
(9, 'Bachelor of Information System', 'BSIS', 7),
(10, 'BS ENGLISH', 'BS_EN', 9),
(11, 'BS MATH', 'BSMATH', 10);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `dept_name` varchar(255) NOT NULL,
  `dept_code` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `dept_name`, `dept_code`) VALUES
(6, 'Deptartment of Computer Science', 'Dept of CS'),
(7, 'Department of Business Administration', 'DBA'),
(8, 'Department of Chemistry', 'Dept of CH'),
(9, 'Department of English', 'Dept of ENG'),
(10, 'Department of Math', 'Dep of MATH');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parent_student`
--

CREATE TABLE `parent_student` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_access`
--

CREATE TABLE `role_access` (
  `id` int(11) NOT NULL,
  `role_key` varchar(50) NOT NULL,
  `page_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_access`
--

INSERT INTO `role_access` (`id`, `role_key`, `page_id`) VALUES
(1, 'super_admin', 1),
(2, 'super_admin', 2),
(3, 'super_admin', 3),
(4, 'super_admin', 4),
(5, 'super_admin', 5),
(6, 'super_admin', 6),
(7, 'super_admin', 7),
(8, 'super_admin', 8),
(9, 'super_admin', 9),
(10, 'super_admin', 10),
(11, 'super_admin', 11),
(16, 'teacher', 1),
(17, 'teacher', 7),
(18, 'teacher', 8),
(19, 'teacher', 9),
(20, 'student', 1),
(21, 'student', 10),
(22, 'hod', 1),
(23, 'hod', 11),
(24, 'super_admin', 12),
(25, 'super_admin', 13),
(26, 'super_admin', 14),
(27, 'super_admin', 15),
(28, 'super_admin', 16),
(29, 'parent', 17),
(30, 'parent', 18),
(31, 'super_admin', 19),
(33, 'super_admin', 21),
(34, 'super_admin', 22),
(35, 'super_admin', 23),
(36, 'parent', 24),
(37, 'super_admin', 24),
(38, 'super_admin', 18),
(39, 'super_admin', 17),
(40, 'super_admin', 20),
(41, 'parent', 25),
(42, 'super_admin', 25),
(43, 'parent', 26),
(44, 'super_admin', 26),
(45, 'super_admin', 27),
(46, 'super_admin', 28),
(47, 'super_admin', 29),
(48, 'hod', 29),
(49, 'teacher', 29);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `course_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_name`, `course_id`) VALUES
(8, 'BBIS-8', 9),
(9, 'BSCS-1', 7),
(10, 'BSCH_2', 8),
(11, 'BS_EN', 10),
(12, 'BSMATH_3', 11);

-- --------------------------------------------------------

--
-- Table structure for table `student_enrollments`
--

CREATE TABLE `student_enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `course_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `enrolled_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_enrollments`
--

INSERT INTO `student_enrollments` (`id`, `student_id`, `subject_id`, `course_id`, `section_id`, `enrolled_at`) VALUES
(28, 28, 8, 7, 9, '2026-04-27 00:31:45'),
(29, 28, 9, 7, 8, '2026-04-27 12:06:17'),
(32, 33, 11, 10, 11, '2026-04-27 22:43:25'),
(34, 37, 12, 11, 12, '2026-05-01 21:18:58');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `subject_code` varchar(50) NOT NULL,
  `credit_hours` int(11) DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `subject_code`, `credit_hours`) VALUES
(7, 'Intro to Programming', 'CS101', 4),
(8, 'Web Engineering', 'CS102', 3),
(9, 'Information Systems', 'DBA101', 3),
(10, 'information security', 'CH121', 3),
(11, 'English grammer', 'EN77', 2),
(12, 'Set theory', 'MATH108', 3);

-- --------------------------------------------------------

--
-- Table structure for table `subject_assignments`
--

CREATE TABLE `subject_assignments` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subject_assignments`
--

INSERT INTO `subject_assignments` (`id`, `subject_id`, `section_id`) VALUES
(6, 9, 8),
(7, 8, 9),
(8, 10, 10),
(9, 11, 11),
(10, 12, 12);

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
('academic_year', '2024-2025'),
('footer_text', '© 2026 University ERP System'),
('system_logo', 'assets/img/logo.png'),
('system_name', 'University Attendance ERP');

-- --------------------------------------------------------

--
-- Table structure for table `sys_pages`
--

CREATE TABLE `sys_pages` (
  `id` int(11) NOT NULL,
  `page_name` varchar(100) NOT NULL,
  `page_url` varchar(255) NOT NULL,
  `icon_class` varchar(50) DEFAULT 'bi bi-circle',
  `parent_id` int(11) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sys_pages`
--

INSERT INTO `sys_pages` (`id`, `page_name`, `page_url`, `icon_class`, `parent_id`, `sort_order`, `is_active`) VALUES
(1, 'Dashboard', 'dashboard/overview.php', 'bi bi-speedometer2', 0, 1, 1),
(2, 'Administration', '#', 'bi bi-shield-lock', 0, 2, 1),
(3, 'Manage Faculty', 'dashboard/admin/manage_faculty.php', 'bi bi-person-video3', 2, 1, 1),
(4, 'Manage Students', 'dashboard/admin/manage_students.php', 'bi bi-people', 2, 2, 1),
(5, 'Academic Setup', '#', 'bi bi-journal-text', 0, 3, 1),
(6, 'Manage Degrees', 'dashboard/admin/manage_degrees.php', 'bi bi-book', 5, 1, 1),
(7, 'Attendance', '#', 'bi bi-calendar-check', 0, 4, 1),
(8, 'Mark Attendance', 'dashboard/faculty/mark_attendance.php', 'bi bi-check-square', 7, 1, 1),
(9, 'Attendance Reports', 'dashboard/faculty/attendance_reports.php', 'bi bi-file-earmark-bar-graph', 7, 2, 1),
(10, 'My Attendance', 'dashboard/student/my_attendance.php', 'bi bi-person-badge', 0, 5, 1),
(11, 'Dept Reports', 'dashboard/hod/dept_reports.php', 'bi bi-building', 0, 6, 1),
(12, 'Manage Subjects', 'dashboard/admin/manage_subjects.php', 'bi bi-book', 5, 2, 1),
(13, 'Activity Audit', 'dashboard/admin/activity_logs.php', 'bi bi-journal-text', 2, 5, 1),
(14, 'Manage Timetable', 'dashboard/admin/manage_timetable.php', 'bi bi-calendar3', 5, 3, 1),
(15, 'Manage Departments', 'dashboard/admin/manage_departments.php', 'bi bi-building', 2, 6, 1),
(16, 'Subject-Section Assignment', 'dashboard/admin/manage_assignments.php', 'bi bi-person-workspace', 5, 5, 1),
(17, 'Portal', '#', 'bi bi-house-heart', 0, 7, 1),
(18, 'My Children', 'dashboard/parent/my_children.php', 'bi bi-person-hearts', 17, 1, 1),
(19, 'Manage Enrollments', 'dashboard/admin/manage_enrollments.php', 'bi bi-person-lines-fill', 5, 5, 1),
(20, 'System Settings', '#', 'bi bi-gear-fill', 0, 100, 1),
(21, 'Manage Pages', 'dashboard/super_admin/manage_pages.php', 'bi bi-file-earmark-plus', 20, 0, 1),
(22, 'Manage Roles', 'dashboard/super_admin/manage_roles.php', 'bi bi-person-badge', 20, 0, 1),
(23, 'Manage Users', 'dashboard/super_admin/manage_users.php', 'bi bi-people-fill', 20, 0, 1),
(24, 'Child Attendance', 'dashboard/parent/child_attendance.php', 'bi bi-calendar3', 17, 0, 1),
(25, 'Child Timetable', 'dashboard/parent/child_timetable.php', 'bi bi-calendar2-week', 17, 3, 1),
(26, 'Faculty Contacts', 'dashboard/parent/faculty_contacts.php', 'bi bi-person-lines-fill', 17, 4, 1),
(27, 'Manage Sections', 'dashboard/admin/manage_sections.php', 'bi bi-grid-3x3-gap', 5, 2, 1),
(28, 'Teacher Allocation', 'dashboard/admin/teacher_allocation.php', 'bi bi-person-badge-fill', 5, 3, 1),
(29, 'Defaulter List', 'dashboard/admin/defaulter_list.php', 'bi bi-person-x-fill', 7, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sys_roles`
--

CREATE TABLE `sys_roles` (
  `role_key` varchar(50) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `is_system_role` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sys_roles`
--

INSERT INTO `sys_roles` (`role_key`, `role_name`, `is_system_role`) VALUES
('hod', 'Department Head', 0),
('parent', 'Parent/Guardian', 0),
('student', 'University Student', 0),
('super_admin', 'System Administrator', 1),
('teacher', 'Subject Teacher', 0);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_allocations`
--

CREATE TABLE `teacher_allocations` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `allocated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_allocations`
--

INSERT INTO `teacher_allocations` (`id`, `teacher_id`, `subject_id`, `allocated_at`) VALUES
(1, 19, 9, '2026-04-27 00:21:58'),
(2, 16, 8, '2026-04-27 00:22:06'),
(3, 2, 12, '2026-04-27 12:06:48'),
(4, 32, 11, '2026-04-27 22:40:36'),
(5, 34, 10, '2026-05-01 11:11:16');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`id`, `assignment_id`, `day_of_week`, `start_time`, `end_time`, `room_no`) VALUES
(5, 7, 'Tuesday', '12:30:00', '13:30:00', '3'),
(6, 8, 'Monday', '08:30:00', '09:30:00', '4'),
(7, 9, 'Wednesday', '22:00:00', '14:00:00', '7');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `identity_no` varchar(50) DEFAULT NULL,
  `registration_no` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `dept_id`, `identity_no`, `registration_no`, `is_active`, `phone`, `avatar`, `created_at`) VALUES
(1, 'FYP Administrator', 'admin@university.edu', '$2y$10$soWgPaOjjFts1d5WdYPPNud0aDKNsPTA.ZoaLSegt3svmMJgH.4ha', 'super_admin', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-25 17:19:09'),
(2, 'Dr. Ahmed Ali', 'teacher@university.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 10, 'FAC-001', NULL, 1, '03001234567', NULL, '2026-02-25 17:21:51'),
(13, 'Test Parent', 'parent@university.edu', '$2y$10$YIj8NXOVwCHKlHPhNWqCB.rAwM00p7h7LXSDfYaHpdrLpQUszcfOu', 'parent', NULL, NULL, NULL, 1, NULL, NULL, '2026-03-11 20:45:27'),
(16, 'Umair Waqas', 'umair@university.edu', '$2y$10$9qF3F6ZLL7qKKSlOgOMCaeoeH5MflQh5ZjzFT9WimxnbvehRbPF4i', 'teacher', 3, '12345', '10', 1, '03046768449', NULL, '2026-03-09 23:04:40'),
(19, 'Dr Atif Gill', 'Atif@university.edu', '$2y$10$vuf9VS6bAxTyVzsYSp7C6.U8ZqQyzAaOkj4LH3tWTIKxBL6/T29va', 'teacher', 5, 'FAC-005', NULL, 1, '03425778789', NULL, '2026-03-12 03:18:41'),
(28, 'student 1 bscs', 'student1bscs@gmail.com', '$2y$10$Mgfb9KuRSBGpsKMHe/LR9e/X0qEJsryECLkYnyWGBKz03YkPeLvfi', 'student', 6, '1', '2024-BSCS-01', 1, '1', NULL, '2026-04-27 00:18:12'),
(32, 'Mam Alia', 'alia@university.edu', '$2y$10$2RDV7ctLTxzH.498yIttqefjan8MJlJSHisYhO6puvWsnOiEOpVDW', 'teacher', 9, '999', NULL, 1, '2445667778', NULL, '2026-04-27 22:36:39'),
(33, 'nabia', 'nabia@student.com', '$2y$10$Wkfi9kEihFiFRfoY4ZamLuc9gG.tLzoFOeBqyVhG7ih5kEAIVc9NC', 'student', 9, '55667', '2025_EN_03', 1, '567889', NULL, '2026-04-27 22:38:00'),
(34, 'Mam Anaya', 'anaya@1212', '$2y$10$nO9AXPtK6QSMMcClaqE5PeD8mxQ9uMDMbjGrs1qQUEXBl.lEdpISe', 'teacher', 8, '12', '', 1, '', NULL, '2026-04-29 22:42:48'),
(37, 'Duaa', 'dua@2323', '$2y$10$XJVa9N2883aYEduOGfjBKeR3mNzgVo0.i4jpC2.JBweQJaty0u3JG', 'student', 10, '11', '2025_BAMATH_02', 1, '', NULL, '2026-05-01 21:10:20'),
(38, 'Ahmad', 'ahmad@4444', '$2y$10$ZJ2EMctf1v9LLibjcHDymeyz7Le1VeW0cB5LmFJ.z4jHn4LJ6JcSm', 'parent', NULL, '123', 'a123', 0, NULL, NULL, '2026-05-02 05:20:20'),
(39, 'Amna', 'amna@999', '$2y$10$R1wG40ZsM/Q8qsWbYCsqKe5D6VlqSLzphC1gYWiI3cKg0RNUUSUZ.', 'student', 8, '33', '2026_BSCH_08', 1, '', NULL, '2026-05-02 20:41:57'),
(40, 'Hasan', 'hasan@123', '$2y$10$1rHip5DhTi8xeAvdyVQH6e3pwj5rjWVVa4ONAOLmKw3FDCfKBHJPO', 'parent', NULL, NULL, NULL, 1, NULL, NULL, '2026-05-02 21:25:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignment_id` (`assignment_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `marked_by` (`marked_by`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dept_code` (`dept_code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent_student`
--
ALTER TABLE `parent_student`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `role_access`
--
ALTER TABLE `role_access`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_key` (`role_key`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `student_enrollments`
--
ALTER TABLE `student_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`student_id`,`course_id`,`section_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`);

--
-- Indexes for table `subject_assignments`
--
ALTER TABLE `subject_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `sys_pages`
--
ALTER TABLE `sys_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sys_roles`
--
ALTER TABLE `sys_roles`
  ADD PRIMARY KEY (`role_key`);

--
-- Indexes for table `teacher_allocations`
--
ALTER TABLE `teacher_allocations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `fk_ta_subject` (`subject_id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignment_id` (`assignment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `identity_no` (`identity_no`),
  ADD UNIQUE KEY `registration_no` (`registration_no`),
  ADD KEY `role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parent_student`
--
ALTER TABLE `parent_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `role_access`
--
ALTER TABLE `role_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_enrollments`
--
ALTER TABLE `student_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `subject_assignments`
--
ALTER TABLE `subject_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sys_pages`
--
ALTER TABLE `sys_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `teacher_allocations`
--
ALTER TABLE `teacher_allocations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `subject_assignments` (`id`),
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`marked_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `departments` (`id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`);

--
-- Constraints for table `parent_student`
--
ALTER TABLE `parent_student`
  ADD CONSTRAINT `parent_student_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `parent_student_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `role_access`
--
ALTER TABLE `role_access`
  ADD CONSTRAINT `role_access_ibfk_1` FOREIGN KEY (`role_key`) REFERENCES `sys_roles` (`role_key`),
  ADD CONSTRAINT `role_access_ibfk_2` FOREIGN KEY (`page_id`) REFERENCES `sys_pages` (`id`);

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `student_enrollments`
--
ALTER TABLE `student_enrollments`
  ADD CONSTRAINT `student_enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_enrollments_ibfk_3` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_enrollments_ibfk_4` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `subject_assignments`
--
ALTER TABLE `subject_assignments`
  ADD CONSTRAINT `subject_assignments_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`),
  ADD CONSTRAINT `subject_assignments_ibfk_3` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`);

--
-- Constraints for table `teacher_allocations`
--
ALTER TABLE `teacher_allocations`
  ADD CONSTRAINT `fk_ta_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`),
  ADD CONSTRAINT `teacher_allocations_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `timetable`
--
ALTER TABLE `timetable`
  ADD CONSTRAINT `timetable_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `subject_assignments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role`) REFERENCES `sys_roles` (`role_key`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
