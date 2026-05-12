-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 11:43 AM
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
-- Database: `zenteams`
--

-- --------------------------------------------------------

--
-- Table structure for table `apply_clicks`
--

CREATE TABLE `apply_clicks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `source` varchar(50) NOT NULL DEFAULT 'zensol',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_authenticated` tinyint(1) NOT NULL DEFAULT 0,
  `is_profile_complete` tinyint(1) NOT NULL DEFAULT 0,
  `tracking_id` varchar(255) DEFAULT NULL,
  `redirect_type` varchar(50) DEFAULT NULL,
  `clicked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `apply_clicks`
--

INSERT INTO `apply_clicks` (`id`, `job_id`, `user_id`, `source`, `ip_address`, `user_agent`, `is_authenticated`, `is_profile_complete`, `tracking_id`, `redirect_type`, `clicked_at`, `created_at`, `updated_at`) VALUES
(4, 1, NULL, 'zensol', '192.168.1.6', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777706558', 'login', '2026-05-02 02:22:38', '2026-05-02 02:22:38', '2026-05-02 02:22:38'),
(5, 1, NULL, 'zensol', '192.168.1.6', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777707349', 'login', '2026-05-02 02:35:49', '2026-05-02 02:35:49', '2026-05-02 02:35:49'),
(6, 1, NULL, 'zensol', '192.168.1.8', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777875538', 'login', '2026-05-04 01:18:58', '2026-05-04 01:18:58', '2026-05-04 01:18:58'),
(7, 1, NULL, 'zensol', '192.168.1.8', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777877001', 'login', '2026-05-04 01:43:21', '2026-05-04 01:43:21', '2026-05-04 01:43:21'),
(8, 1, NULL, 'zensol', '192.168.1.8', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777878383', 'login', '2026-05-04 02:06:23', '2026-05-04 02:06:23', '2026-05-04 02:06:23'),
(9, 1, NULL, 'zensol', '192.168.1.8', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777880942', 'login', '2026-05-04 02:49:02', '2026-05-04 02:49:02', '2026-05-04 02:49:02'),
(10, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777887478', 'login', '2026-05-04 04:37:58', '2026-05-04 04:37:58', '2026-05-04 04:37:58'),
(11, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777889359', 'login', '2026-05-04 05:09:19', '2026-05-04 05:09:19', '2026-05-04 05:09:19'),
(12, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777889540', 'login', '2026-05-04 05:12:20', '2026-05-04 05:12:20', '2026-05-04 05:12:20'),
(13, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777889638', 'login', '2026-05-04 05:13:58', '2026-05-04 05:13:58', '2026-05-04 05:13:58'),
(14, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777890122', 'login', '2026-05-04 05:22:02', '2026-05-04 05:22:02', '2026-05-04 05:22:02'),
(15, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777890151', 'login', '2026-05-04 05:22:31', '2026-05-04 05:22:31', '2026-05-04 05:22:31'),
(16, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777891325', 'login', '2026-05-04 05:42:05', '2026-05-04 05:42:05', '2026-05-04 05:42:05'),
(17, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777891329', 'login', '2026-05-04 05:42:09', '2026-05-04 05:42:09', '2026-05-04 05:42:09'),
(18, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777891365', 'login', '2026-05-04 05:42:45', '2026-05-04 05:42:45', '2026-05-04 05:42:45'),
(19, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777891560', 'login', '2026-05-04 05:46:00', '2026-05-04 05:46:00', '2026-05-04 05:46:00'),
(20, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777891944', 'login', '2026-05-04 05:52:24', '2026-05-04 05:52:24', '2026-05-04 05:52:24'),
(21, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777892447', 'login', '2026-05-04 06:00:47', '2026-05-04 06:00:47', '2026-05-04 06:00:47'),
(22, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777893544', 'login', '2026-05-04 06:19:04', '2026-05-04 06:19:04', '2026-05-04 06:19:04'),
(23, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777893579', 'login', '2026-05-04 06:19:39', '2026-05-04 06:19:39', '2026-05-04 06:19:39'),
(24, 1, 5, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 1, 1, 'zensol_1_1777893789', 'apply', '2026-05-04 06:23:09', '2026-05-04 06:23:09', '2026-05-04 06:23:09'),
(25, 1, 5, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 1, 1, 'zensol_1_1777893817', 'apply', '2026-05-04 06:23:37', '2026-05-04 06:23:37', '2026-05-04 06:23:37'),
(26, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777895305', 'login', '2026-05-04 06:48:25', '2026-05-04 06:48:25', '2026-05-04 06:48:25'),
(27, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777895427', 'login', '2026-05-04 06:50:27', '2026-05-04 06:50:27', '2026-05-04 06:50:27'),
(28, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777895887', 'login', '2026-05-04 06:58:07', '2026-05-04 06:58:07', '2026-05-04 06:58:07'),
(29, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777896329', 'login', '2026-05-04 07:05:29', '2026-05-04 07:05:29', '2026-05-04 07:05:29'),
(30, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1777897534', 'login', '2026-05-04 07:25:34', '2026-05-04 07:25:34', '2026-05-04 07:25:34'),
(31, 1, NULL, 'zensol', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, 0, 'zensol_1_1777958402', 'login', '2026-05-05 00:20:02', '2026-05-05 00:20:02', '2026-05-05 00:20:02'),
(32, 2, NULL, 'zensol', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, 0, 'zensol_2_1777958711', 'login', '2026-05-05 00:25:11', '2026-05-05 00:25:11', '2026-05-05 00:25:11'),
(33, 1, NULL, 'zensol', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 0, 0, 'zensol_1_1777959058', 'login', '2026-05-05 00:30:58', '2026-05-05 00:30:58', '2026-05-05 00:30:58'),
(34, 1, NULL, 'zensol', '192.168.1.11', 'PostmanRuntime/7.53.0', 0, 0, 'zensol_1_1778130160', 'login', '2026-05-07 00:02:40', '2026-05-07 00:02:40', '2026-05-07 00:02:40'),
(35, 1, NULL, 'zensol', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 0, 0, 'zensol_1_1778133322', 'login', '2026-05-07 00:55:22', '2026-05-07 00:55:22', '2026-05-07 00:55:22'),
(36, 3, NULL, 'zensol', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 0, 0, 'zensol_3_1778133409', 'login', '2026-05-07 00:56:49', '2026-05-07 00:56:49', '2026-05-07 00:56:49'),
(37, 1, NULL, 'zensol', '192.168.18.57', 'PostmanRuntime/7.54.0', 0, 0, 'zensol_1_1778241187', 'login', '2026-05-08 06:53:07', '2026-05-08 06:53:07', '2026-05-08 06:53:07');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `month` varchar(50) DEFAULT NULL,
  `date` date NOT NULL,
  `check_in` datetime DEFAULT NULL,
  `check_out` datetime DEFAULT NULL,
  `total_hours` decimal(5,2) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `attendance_type` enum('on_site','remote') NOT NULL DEFAULT 'on_site',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `month`, `date`, `check_in`, `check_out`, `total_hours`, `latitude`, `longitude`, `attendance_type`, `verified_by`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, '2026-05-06', '2026-05-06 09:00:00', '2026-05-06 18:00:00', NULL, NULL, NULL, 'on_site', NULL, '2026-05-07 02:28:46', '2026-05-07 02:28:46'),
(3, 3, 'May', '2026-05-08', '2026-05-08 10:44:33', '2026-05-08 10:46:42', 0.04, 32.50663857, 74.52075518, 'on_site', NULL, '2026-05-08 05:44:33', '2026-05-08 05:46:42'),
(4, 1, 'May', '2026-05-11', NULL, NULL, NULL, NULL, NULL, 'on_site', NULL, '2026-05-11 01:14:21', '2026-05-11 01:14:21'),
(5, 2, 'May', '2026-05-11', NULL, NULL, NULL, NULL, NULL, 'on_site', NULL, '2026-05-11 01:14:21', '2026-05-11 01:14:21'),
(6, 3, 'May', '2026-05-11', NULL, NULL, NULL, NULL, NULL, 'on_site', NULL, '2026-05-11 01:14:21', '2026-05-11 01:14:21'),
(7, 5, 'May', '2026-05-11', NULL, NULL, NULL, NULL, NULL, 'on_site', NULL, '2026-05-11 01:14:21', '2026-05-11 01:14:21'),
(8, 18, 'May', '2026-05-11', NULL, NULL, NULL, NULL, NULL, 'on_site', NULL, '2026-05-11 01:14:21', '2026-05-11 01:14:21');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_corrections`
--

CREATE TABLE `attendance_corrections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_id` bigint(20) UNSIGNED DEFAULT NULL,
  `request_date` date NOT NULL,
  `attendance_type` enum('missed_check_in','missed_check_out','missed_both') NOT NULL DEFAULT 'missed_both',
  `original_check_in` datetime DEFAULT NULL,
  `original_check_out` datetime DEFAULT NULL,
  `requested_check_in` datetime NOT NULL,
  `requested_check_out` datetime NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_corrections`
--

INSERT INTO `attendance_corrections` (`id`, `user_id`, `attendance_id`, `request_date`, `attendance_type`, `original_check_in`, `original_check_out`, `requested_check_in`, `requested_check_out`, `reason`, `status`, `approved_by`, `approved_at`, `rejected_by`, `rejected_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, '2026-05-06', 'missed_check_in', NULL, NULL, '2026-05-06 09:00:00', '2026-05-06 18:00:00', 'i forgot', 'approved', 2, '2026-05-07 07:28:46', NULL, NULL, '2026-05-07 02:14:30', '2026-05-07 02:28:46');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.27', NULL, '{\"ip_address\":\"192.168.1.27\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-25T05:32:16.299893Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-25 00:32:16', NULL),
(2, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-25T05:34:51.265420Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-25 00:34:51', NULL),
(3, 2, 'login', 'User', 2, 'User Amjad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T05:36:46.340805Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 00:36:46', NULL),
(4, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-04-25T05:41:44.384720Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-25 00:41:44', NULL),
(5, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-25T06:01:10.181776Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-25 01:01:10', NULL),
(6, 3, 'login', 'User', 3, 'User Ahmad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-04-25T06:29:25.058456Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-25 01:29:25', NULL),
(7, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-25T06:56:07.245620Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 01:56:07', NULL),
(8, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T06:56:12.070320Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 01:56:12', NULL),
(9, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T06:57:09.111017Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 01:57:09', NULL),
(10, 3, 'login', 'User', 3, 'User Ahmad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-04-25T06:57:19.741582Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-25 01:57:19', NULL),
(11, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-25T07:04:01.958017Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:04:01', NULL),
(12, 2, 'login', 'User', 2, 'User Amjad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T07:04:11.708194Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:04:11', NULL),
(13, 2, 'login', 'User', 2, 'User Amjad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T07:13:01.128612Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:13:01', NULL),
(14, 2, 'login', 'User', 2, 'User Amjad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T07:16:26.737869Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:16:26', NULL),
(15, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-25T07:23:52.168915Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:23:52', NULL),
(16, 2, 'login', 'User', 2, 'User Amjad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T07:23:59.570283Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:23:59', NULL),
(17, 2, 'login', 'User', 2, 'User Amjad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T07:51:59.133350Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 02:51:59', NULL),
(18, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-25T09:16:37.121302Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 04:16:37', NULL),
(19, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T09:16:45.785421Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 04:16:45', NULL),
(20, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-04-25T09:18:20.351779Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-25 04:18:20', NULL),
(21, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.27', NULL, '{\"ip_address\":\"192.168.1.27\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-25T09:21:10.048586Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-25 04:21:10', NULL),
(22, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T09:21:17.958149Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 04:21:17', NULL),
(23, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T11:11:11.745122Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 06:11:11', NULL),
(24, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-25T11:19:17.565725Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-25 06:19:17', NULL),
(25, 3, 'login', 'User', 3, 'User Ahmad logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-04-25T12:10:25.110527Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-25 07:10:25', NULL),
(26, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T04:45:33.990336Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 23:45:33', NULL),
(27, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.27', NULL, '{\"ip_address\":\"192.168.1.27\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T04:45:42.550988Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-27 23:45:42', NULL),
(28, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.27', NULL, '{\"ip_address\":\"192.168.1.27\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T05:06:59.227982Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 00:06:59', NULL),
(29, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.27', NULL, '{\"ip_address\":\"192.168.1.27\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T06:18:19.365052Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 01:18:19', NULL),
(30, NULL, 'login', 'User', 4, 'User Atif logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T07:26:36.415172Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 02:26:36', NULL),
(31, NULL, 'logout', 'User', 4, 'User Atif logged out', NULL, '{\"logout_time\":\"2026-04-28T07:28:26.238170Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 02:28:26', NULL),
(32, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T07:28:35.473353Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 02:28:35', NULL),
(33, NULL, 'login', 'User', 4, 'User Atif logged in from 192.168.18.58', NULL, '{\"ip_address\":\"192.168.18.58\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T07:32:16.355616Z\"}', '192.168.18.58', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 02:32:16', NULL),
(34, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.18.58', NULL, '{\"ip_address\":\"192.168.18.58\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T07:37:50.931376Z\"}', '192.168.18.58', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 02:37:50', NULL),
(35, 5, 'logout', 'User', 5, 'User Atif logged out', NULL, '{\"logout_time\":\"2026-04-28T07:40:46.384300Z\"}', '192.168.18.58', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 02:40:46', NULL),
(36, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-28T07:40:49.221084Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 02:40:49', NULL),
(37, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.18.58', NULL, '{\"ip_address\":\"192.168.18.58\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T07:40:58.414773Z\"}', '192.168.18.58', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 02:40:58', NULL),
(38, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T07:41:02.465082Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 02:41:02', NULL),
(39, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.18.58', NULL, '{\"ip_address\":\"192.168.18.58\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T09:07:40.679903Z\"}', '192.168.18.58', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 04:07:40', NULL),
(40, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T10:01:01.320550Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 05:01:01', NULL),
(41, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.27', NULL, '{\"ip_address\":\"192.168.1.27\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-04-28T10:07:29.580485Z\"}', '192.168.1.27', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-04-28 05:07:29', NULL),
(42, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-04-28T11:08:21.520644Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-28 06:08:21', NULL),
(43, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T11:14:41.421104Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 06:14:41', NULL),
(44, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-28T12:29:32.737311Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 07:29:32', NULL),
(45, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T04:16:19.929244Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-28 23:16:19', NULL),
(46, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T08:23:32.211128Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 03:23:32', NULL),
(47, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-29T08:23:55.560530Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 03:23:55', NULL),
(48, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T08:26:23.239037Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 03:26:23', NULL),
(49, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T08:26:47.200951Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 03:26:47', NULL),
(50, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T08:27:00.846793Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 03:27:00', NULL),
(51, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T09:40:14.121207Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 04:40:14', NULL),
(52, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-29T10:41:23.214713Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 05:41:23', NULL),
(53, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-29T11:01:19.113955Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-29 06:01:19', NULL),
(54, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:13:34.796818Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:13:34', NULL),
(55, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-30T05:18:50.066050Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:18:50', NULL),
(56, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:18:55.195344Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:18:55', NULL),
(57, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-30T05:20:10.063613Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:20:10', NULL),
(58, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:20:18.764750Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:20:18', NULL),
(59, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-04-30T05:20:57.898035Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:20:57', NULL),
(60, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:21:04.873568Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:21:04', NULL),
(61, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-30T05:21:24.038844Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:21:24', NULL),
(62, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:21:34.064338Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:21:34', NULL),
(63, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-04-30T05:26:03.921767Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:26:03', NULL),
(64, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:26:11.680012Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:26:11', NULL),
(65, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-04-30T05:35:32.011901Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:35:32', NULL),
(66, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:35:36.631050Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:35:36', NULL),
(67, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-30T05:47:37.430442Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:47:37', NULL),
(68, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:47:44.374752Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:47:44', NULL),
(69, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-30T05:50:06.971262Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:50:06', NULL),
(70, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:50:56.402167Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:50:56', NULL),
(71, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-30T05:55:38.407651Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:55:38', NULL),
(72, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:55:44.239325Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:55:44', NULL),
(73, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:56:56.216193Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:56:56', NULL),
(74, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:58:16.677161Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:58:16', NULL),
(75, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:58:40.641815Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:58:40', NULL),
(76, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T05:59:47.125630Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 00:59:47', NULL),
(77, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T06:22:39.474063Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 01:22:39', NULL),
(78, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T06:22:56.428603Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 01:22:56', NULL),
(79, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T06:31:05.378243Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 01:31:05', NULL),
(80, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T06:31:10.337641Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 01:31:10', NULL),
(81, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T06:44:38.439306Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 01:44:38', NULL),
(82, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T07:47:11.219955Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 02:47:11', NULL),
(83, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-04-30T09:10:35.010451Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 04:10:35', NULL),
(84, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-04-30T11:52:45.957276Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-30 06:52:45', NULL),
(85, NULL, 'login', 'User', 16, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T07:53:41.682835Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 02:53:41', NULL),
(86, NULL, 'login', 'User', 16, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T09:28:30.632834Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 04:28:30', NULL),
(87, NULL, 'login', 'User', 16, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T09:31:10.852740Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 04:31:10', NULL),
(88, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-02T09:35:15.973485Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-02 04:35:15', NULL),
(89, NULL, 'login', 'User', 16, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T09:44:21.617105Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 04:44:21', NULL),
(90, NULL, 'login', 'User', 16, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T10:57:58.894966Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 05:57:58', NULL),
(91, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T11:09:34.477687Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 06:09:34', NULL),
(92, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-02T11:33:10.815181Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 06:33:10', NULL),
(93, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T11:42:15.559740Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 06:42:15', NULL),
(94, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-02T11:42:18.954561Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 06:42:18', NULL),
(95, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.6', NULL, '{\"ip_address\":\"192.168.1.6\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-02T11:54:50.986438Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 06:54:50', NULL),
(96, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-02T11:55:11.196572Z\"}', '192.168.1.6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-02 06:55:11', NULL),
(97, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T04:40:54.490960Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-03 23:40:54', NULL),
(98, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T04:41:14.811022Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-03 23:41:14', NULL),
(99, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T04:42:33.837719Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-03 23:42:33', NULL),
(100, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-05-04T04:43:05.132419Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-03 23:43:05', NULL),
(101, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T04:43:35.613632Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-03 23:43:35', NULL),
(102, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-04T05:19:00.710394Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-04 00:19:00', NULL),
(103, 5, 'logout', 'User', 5, 'User Atif logged out', NULL, '{\"logout_time\":\"2026-05-04T05:19:07.459024Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-04 00:19:07', NULL),
(104, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-04T05:31:24.824320Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 00:31:24', NULL),
(105, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T05:32:20.266921Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 00:32:20', NULL),
(106, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T06:20:52.491474Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 01:20:52', NULL),
(107, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T06:33:00.441615Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 01:33:00', NULL),
(108, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T06:33:03.872730Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 01:33:03', NULL),
(109, 17, 'login', 'User', 17, 'User Admin logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Symfony\",\"login_time\":\"2026-05-04T07:18:44.525916Z\"}', '127.0.0.1', 'Symfony', '2026-05-04 02:18:44', NULL),
(110, 17, 'login', 'User', 17, 'User Admin logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Symfony\",\"login_time\":\"2026-05-04T07:19:22.793790Z\"}', '127.0.0.1', 'Symfony', '2026-05-04 02:19:22', NULL),
(111, 17, 'login', 'User', 17, 'User Admin logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell\\/5.1.26100.8115\",\"login_time\":\"2026-05-04T07:19:30.185951Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8115', '2026-05-04 02:19:30', NULL),
(112, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T07:22:10.326308Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:22:10', NULL),
(113, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T07:24:09.423512Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:24:09', NULL),
(114, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T07:24:24.336882Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:24:24', NULL),
(115, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T07:24:31.929518Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:24:31', NULL),
(116, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T07:24:49.363488Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:24:49', NULL),
(117, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T07:26:03.788284Z\"}', '192.168.1.8', 'PostmanRuntime/7.53.0', '2026-05-04 02:26:03', NULL),
(118, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T07:26:16.671958Z\"}', '192.168.1.8', 'PostmanRuntime/7.53.0', '2026-05-04 02:26:16', NULL),
(119, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T07:26:38.039746Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:26:38', NULL),
(120, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T07:26:54.687776Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:26:54', NULL),
(121, 17, 'login', 'User', 17, 'User Admin logged in from 127.0.0.1', NULL, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell\\/5.1.26100.8115\",\"login_time\":\"2026-05-04T07:35:55.584035Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.8115', '2026-05-04 02:35:55', NULL),
(122, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T07:42:23.711592Z\"}', '192.168.1.8', 'PostmanRuntime/7.53.0', '2026-05-04 02:42:23', NULL),
(123, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T07:42:39.967319Z\"}', '192.168.1.8', 'PostmanRuntime/7.53.0', '2026-05-04 02:42:39', NULL),
(124, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T07:43:02.980090Z\"}', '192.168.1.8', 'PostmanRuntime/7.53.0', '2026-05-04 02:43:02', NULL),
(125, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T07:52:03.465419Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 02:52:03', NULL);
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(126, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T08:01:50.585045Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 03:01:50', NULL),
(127, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T08:01:54.244095Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 03:01:54', NULL),
(128, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T09:19:20.850036Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 04:19:20', NULL),
(129, 5, 'logout', 'User', 5, 'User Atif logged out', NULL, '{\"logout_time\":\"2026-05-04T09:20:38.769181Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 04:20:38', NULL),
(130, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T09:24:50.061104Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 04:24:50', NULL),
(131, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.8', NULL, '{\"ip_address\":\"192.168.1.8\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-04T09:26:03.189036Z\"}', '192.168.1.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-04 04:26:03', NULL),
(132, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T09:37:48.766369Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 04:37:48', NULL),
(133, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T09:47:29.485519Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 04:47:29', NULL),
(134, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T09:52:20.922497Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 04:52:20', NULL),
(135, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T10:00:59.862196Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 05:00:59', NULL),
(136, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T10:04:41.437376Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 05:04:41', NULL),
(137, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T10:21:41.343026Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 05:21:41', NULL),
(138, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T10:21:48.790758Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 05:21:48', NULL),
(139, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T10:22:09.442273Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 05:22:09', NULL),
(140, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T10:35:05.111178Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 05:35:05', NULL),
(141, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T10:35:07.854667Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 05:35:07', NULL),
(142, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T10:42:35.759529Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 05:42:35', NULL),
(143, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T10:45:52.864311Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 05:45:52', NULL),
(144, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T10:51:41.865627Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 05:51:41', NULL),
(145, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T11:00:25.081123Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 06:00:25', NULL),
(146, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T11:18:09.254929Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 06:18:09', NULL),
(147, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T11:22:54.203253Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 06:22:54', NULL),
(148, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T11:44:02.854961Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 06:44:02', NULL),
(149, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-04T11:45:45.509696Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-04 06:45:45', NULL),
(150, 5, 'logout', 'User', 5, 'User Atif logged out', NULL, '{\"logout_time\":\"2026-05-04T12:02:51.869347Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:02:51', NULL),
(151, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T12:13:15.061778Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:13:15', NULL),
(152, 5, 'logout', 'User', 5, 'User Atif logged out', NULL, '{\"logout_time\":\"2026-05-04T12:13:19.657303Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:13:19', NULL),
(153, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T12:13:23.729890Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:13:23', NULL),
(154, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T12:13:26.755244Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:13:26', NULL),
(155, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T12:13:44.835142Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:13:44', NULL),
(156, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-04T12:19:34.458417Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:19:34', NULL),
(157, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-04T12:19:37.554064Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 07:19:37', NULL),
(158, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-05T04:37:16.605906Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-04 23:37:16', NULL),
(159, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-05T04:38:07.751676Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-04 23:38:07', NULL),
(160, 18, 'login', 'User', 18, 'User Abdullah logged in from 192.168.1.42', NULL, '{\"ip_address\":\"192.168.1.42\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-05T05:22:12.755876Z\"}', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-05 00:22:12', NULL),
(161, 18, 'logout', 'User', 18, 'User Abdullah logged out', NULL, '{\"logout_time\":\"2026-05-05T05:31:12.458147Z\"}', '192.168.1.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-05 00:31:12', NULL),
(162, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-05T05:36:39.632671Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-05 00:36:39', NULL),
(163, 5, 'login', 'User', 5, 'User Atif logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"PostmanRuntime\\/7.53.0\",\"login_time\":\"2026-05-05T05:59:00.630647Z\"}', '192.168.1.11', 'PostmanRuntime/7.53.0', '2026-05-05 00:59:00', NULL),
(164, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-05T10:18:12.216806Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-05 05:18:12', NULL),
(165, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-05T10:20:32.563257Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-05 05:20:32', NULL),
(166, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-06T04:33:16.085533Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-05 23:33:16', NULL),
(167, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.18.57', NULL, '{\"ip_address\":\"192.168.18.57\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-06T04:33:43.905828Z\"}', '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-05 23:33:43', NULL),
(168, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-06T05:51:16.477965Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-06 00:51:16', NULL),
(169, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-06T06:21:20.994869Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 01:21:20', NULL),
(170, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-06T06:23:49.713706Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 01:23:49', NULL),
(171, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-06T09:24:53.480105Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-06 04:24:53', NULL),
(172, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-07T04:09:55.661591Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-06 23:09:55', NULL),
(173, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-07T04:13:34.201959Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 23:13:34', NULL),
(174, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-05-07T04:37:32.105438Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 23:37:32', NULL),
(175, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-07T04:37:40.169316Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 23:37:40', NULL),
(176, 2, 'approved', 'LeaveRequest', 1, 'Approved leave request for Ahmad (2026-05-06 to 2026-05-07)', NULL, NULL, '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 23:37:57', NULL),
(177, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-05-07T06:13:41.787638Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 01:13:41', NULL),
(178, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-07T06:13:49.330407Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 01:13:49', NULL),
(179, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-05-07T07:14:54.205389Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 02:14:54', NULL),
(180, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-07T07:15:02.689507Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 02:15:02', NULL),
(181, 2, 'approved', 'LeaveRequest', 2, 'Approved leave request for Subhan Shahid (2026-05-07 to 2026-05-09)', NULL, NULL, '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 02:23:04', NULL),
(182, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36 Edg\\/147.0.0.0\",\"login_time\":\"2026-05-07T09:41:45.584905Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 04:41:45', NULL),
(183, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-07T09:42:43.434440Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 04:42:43', NULL),
(184, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-07T09:54:13.329654Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 04:54:13', NULL),
(185, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-07T09:57:51.739329Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 04:57:51', NULL),
(186, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-07T09:57:56.302084Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 04:57:56', NULL),
(187, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-07T09:58:15.984762Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 04:58:15', NULL),
(188, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-05-07T10:19:14.117416Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-07 05:19:14', NULL),
(189, 2, 'login', 'User', 2, 'User Amjad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-07T10:19:21.123488Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 05:19:21', NULL),
(190, 2, 'logout', 'User', 2, 'User Amjad logged out', NULL, '{\"logout_time\":\"2026-05-07T12:19:57.752891Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:19:57', NULL),
(191, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-07T12:20:04.730848Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:20:04', NULL),
(192, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T04:31:34.467791Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 23:31:34', NULL),
(193, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-05-08T04:32:28.683613Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 23:32:28', NULL),
(194, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T04:38:17.717459Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 23:38:17', NULL),
(195, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-05-08T04:43:14.336214Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 23:43:14', NULL),
(196, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T04:50:36.231576Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 23:50:36', NULL),
(197, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.18', NULL, '{\"ip_address\":\"192.168.1.18\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/148.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-05-08T05:02:46.064971Z\"}', '192.168.1.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', '2026-05-08 00:02:46', NULL),
(198, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-08T05:03:34.166160Z\"}', '192.168.1.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', '2026-05-08 00:03:34', NULL),
(199, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.18', NULL, '{\"ip_address\":\"192.168.1.18\",\"user_agent\":\"Mozilla\\/5.0 (Linux; Android 10; K) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/148.0.0.0 Mobile Safari\\/537.36\",\"login_time\":\"2026-05-08T05:03:41.316875Z\"}', '192.168.1.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', '2026-05-08 00:03:41', NULL),
(200, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-05-08T05:05:04.601147Z\"}', '192.168.1.18', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', '2026-05-08 00:05:04', NULL),
(201, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-08T05:06:30.972291Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 00:06:30', NULL),
(202, 3, 'login', 'User', 3, 'User Ahmad logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T05:06:38.492034Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 00:06:38', NULL),
(203, 3, 'logout', 'User', 3, 'User Ahmad logged out', NULL, '{\"logout_time\":\"2026-05-08T05:07:50.440062Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 00:07:50', NULL),
(204, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T05:08:01.835913Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 00:08:01', NULL),
(205, 17, 'logout', 'User', 17, 'User Admin logged out', NULL, '{\"logout_time\":\"2026-05-08T05:12:08.000739Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 00:12:08', NULL),
(206, 1, 'login', 'User', 1, 'User Subhan Shahid logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T05:12:15.499887Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 00:12:15', NULL),
(207, 1, 'logout', 'User', 1, 'User Subhan Shahid logged out', NULL, '{\"logout_time\":\"2026-05-08T06:24:37.545510Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 01:24:37', NULL),
(208, 17, 'login', 'User', 17, 'User Admin logged in from 192.168.1.11', NULL, '{\"ip_address\":\"192.168.1.11\",\"user_agent\":\"Mozilla\\/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit\\/537.36 (KHTML, like Gecko) Chrome\\/147.0.0.0 Safari\\/537.36\",\"login_time\":\"2026-05-08T06:24:48.985308Z\"}', '192.168.1.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 01:24:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-655703b4f5f48d20ce65dd4b937a64a5a980fa90', 'i:1;', 1778473048),
('laravel-cache-655703b4f5f48d20ce65dd4b937a64a5a980fa90:timer', 'i:1778473048;', 1778473048),
('laravel-cache-chart_data_3', 'a:3:{s:10:\"attendance\";a:3:{s:6:\"labels\";a:1:{i:0;s:8:\"May 2026\";}s:7:\"present\";a:1:{i:0;i:0;}s:6:\"absent\";a:1:{i:0;i:0;}}s:5:\"leave\";a:3:{s:6:\"labels\";a:4:{i:0;s:12:\"Annual Leave\";i:1;s:10:\"Sick Leave\";i:2;s:12:\"Casual Leave\";i:3;s:12:\"Unpaid Leave\";}s:9:\"available\";a:4:{i:0;i:20;i:1;d:8;i:2;i:5;i:3;i:0;}s:4:\"used\";a:4:{i:0;i:0;i:1;s:3:\"2.0\";i:2;i:0;i:3;i:0;}}s:11:\"weeklyHours\";a:2:{s:6:\"labels\";a:5:{i:0;s:3:\"Mon\";i:1;s:3:\"Tue\";i:2;s:3:\"Wed\";i:3;s:3:\"Thu\";i:4;s:3:\"Fri\";}s:4:\"data\";a:5:{i:0;i:0;i:1;i:0;i:2;i:0;i:3;i:0;i:4;i:0;}}}', 1778227050),
('laravel-cache-chart_data_5', 'a:3:{s:10:\"attendance\";a:3:{s:6:\"labels\";a:1:{i:0;s:8:\"May 2026\";}s:7:\"present\";a:1:{i:0;i:0;}s:6:\"absent\";a:1:{i:0;i:0;}}s:5:\"leave\";a:3:{s:6:\"labels\";a:4:{i:0;s:12:\"Annual Leave\";i:1;s:10:\"Sick Leave\";i:2;s:12:\"Casual Leave\";i:3;s:12:\"Unpaid Leave\";}s:9:\"available\";a:4:{i:0;i:20;i:1;i:10;i:2;i:5;i:3;i:0;}s:4:\"used\";a:4:{i:0;i:0;i:1;i:0;i:2;i:0;i:3;i:0;}}s:11:\"weeklyHours\";a:2:{s:6:\"labels\";a:5:{i:0;s:3:\"Mon\";i:1;s:3:\"Tue\";i:2;s:3:\"Wed\";i:3;s:3:\"Thu\";i:4;s:3:\"Fri\";}s:4:\"data\";a:5:{i:0;i:0;i:1;i:0;i:2;i:0;i:3;i:0;i:4;i:0;}}}', 1778234787),
('laravel-cache-dashboard_stats_3', 'a:4:{s:14:\"total_projects\";i:2;s:15:\"active_projects\";i:2;s:15:\"approved_leaves\";i:1;s:14:\"pending_leaves\";i:0;}', 1778227050),
('laravel-cache-dashboard_stats_5', 'a:4:{s:14:\"total_projects\";i:0;s:15:\"active_projects\";i:0;s:15:\"approved_leaves\";i:0;s:14:\"pending_leaves\";i:0;}', 1778234787),
('laravel-cache-hr_chart_data', 'a:2:{s:17:\"weekly_attendance\";a:3:{s:6:\"labels\";a:5:{i:0;s:3:\"Mon\";i:1;s:3:\"Tue\";i:2;s:3:\"Wed\";i:3;s:3:\"Thu\";i:4;s:3:\"Fri\";}s:7:\"present\";a:5:{i:0;i:0;i:1;i:0;i:2;i:1;i:3;i:0;i:4;i:1;}s:6:\"absent\";a:5:{i:0;i:2;i:1;i:2;i:2;i:1;i:3;i:2;i:4;i:1;}}s:20:\"recruitment_pipeline\";a:4:{s:7:\"Applied\";i:3;s:11:\"Interviewed\";i:2;s:10:\"Offer Sent\";i:2;s:5:\"Hired\";i:2;}}', 1778240142),
('laravel-cache-hr_dashboard_stats', 'a:11:{s:15:\"total_employees\";i:2;s:16:\"active_employees\";i:2;s:14:\"pending_leaves\";i:1;s:16:\"today_attendance\";i:1;s:14:\"open_positions\";i:6;s:20:\"pending_applications\";i:0;s:16:\"total_applicants\";i:3;s:16:\"interviews_today\";i:0;s:18:\"pending_interviews\";i:0;s:14:\"actions_needed\";i:1;s:20:\"new_hires_this_month\";i:1;}', 1778240142),
('laravel-cache-hr_leave_distribution', 'a:4:{i:0;a:3:{s:4:\"name\";s:12:\"Annual Leave\";s:5:\"count\";i:0;s:5:\"color\";s:7:\"#10b981\";}i:1;a:3:{s:4:\"name\";s:10:\"Sick Leave\";s:5:\"count\";i:2;s:5:\"color\";s:7:\"#ef4444\";}i:2;a:3:{s:4:\"name\";s:12:\"Casual Leave\";s:5:\"count\";i:0;s:5:\"color\";s:7:\"#6366f1\";}i:3;a:3:{s:4:\"name\";s:12:\"Unpaid Leave\";s:5:\"count\";i:0;s:5:\"color\";s:7:\"#6b7280\";}}', 1778240142),
('laravel-cache-leave_balances_3', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:1;s:15:\"leave_type_name\";s:12:\"Annual Leave\";s:10:\"total_days\";i:20;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:20;s:7:\"is_paid\";N;}i:1;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:2;s:15:\"leave_type_name\";s:10:\"Sick Leave\";s:10:\"total_days\";i:10;s:9:\"used_days\";s:3:\"2.0\";s:14:\"remaining_days\";d:8;s:7:\"is_paid\";N;}i:2;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:3;s:15:\"leave_type_name\";s:12:\"Casual Leave\";s:10:\"total_days\";i:5;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:5;s:7:\"is_paid\";N;}i:3;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:4;s:15:\"leave_type_name\";s:12:\"Unpaid Leave\";s:10:\"total_days\";N;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:0;s:7:\"is_paid\";N;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1778227350),
('laravel-cache-leave_balances_5', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:4:{i:0;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:1;s:15:\"leave_type_name\";s:12:\"Annual Leave\";s:10:\"total_days\";i:20;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:20;s:7:\"is_paid\";N;}i:1;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:2;s:15:\"leave_type_name\";s:10:\"Sick Leave\";s:10:\"total_days\";i:10;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:10;s:7:\"is_paid\";N;}i:2;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:3;s:15:\"leave_type_name\";s:12:\"Casual Leave\";s:10:\"total_days\";i:5;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:5;s:7:\"is_paid\";N;}i:3;O:8:\"stdClass\":6:{s:13:\"leave_type_id\";i:4;s:15:\"leave_type_name\";s:12:\"Unpaid Leave\";s:10:\"total_days\";N;s:9:\"used_days\";i:0;s:14:\"remaining_days\";i:0;s:7:\"is_paid\";N;}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1778235087);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidate_profiles`
--

CREATE TABLE `candidate_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `cnic` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `current_address` text DEFAULT NULL,
  `permanent_address` text DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_profiles`
--

INSERT INTO `candidate_profiles` (`id`, `user_id`, `cnic`, `date_of_birth`, `gender`, `nationality`, `current_address`, `permanent_address`, `emergency_contact_name`, `emergency_contact_phone`, `created_at`, `updated_at`) VALUES
(1, 1, '3550241826382', '2001-04-22', 'male', 'Pakistani', 'Shahab Pura', 'Shahab Pura', 'Shahid', '03006109104', '2026-04-25 00:30:09', '2026-04-25 00:42:17'),
(2, 2, '3550241826832', '1998-08-23', 'male', 'Pakistani', 'Shahab Pura', 'Shahab Pura', 'Ali', '03006109104', '2026-04-25 00:30:53', '2026-05-08 02:56:01'),
(3, 3, '3550241826382', '1999-04-13', 'female', 'Pakistani', 'HajiPura', 'HajiPura', 'Anas', '03006109104', '2026-04-25 01:29:05', '2026-04-25 01:30:11'),
(5, 5, '3550241826389', '2001-04-28', 'female', 'Pakistani', 'I fxigcyf', 'Ixfjcuxfcutc', 'Drox', '03347163788', '2026-04-28 02:37:34', '2026-04-28 02:38:45'),
(6, 18, '5798752374734', '2005-01-05', 'male', 'Pakistan', 'nsxj,ahvcksagfovgwaorfvlwabrflbawl.rfb', 'xcvsjvcj,shv,cv,shvcwh', 'Huygftfu', '04457284783', '2026-05-05 00:22:01', '2026-05-05 00:23:19');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `department_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `description`, `department_code`, `created_at`, `updated_at`) VALUES
(1, 'Software Development', 'Software Development Department', 'SD', '2026-05-06 23:50:43', '2026-05-06 23:50:43'),
(2, 'Artificial Intelligence', 'Artificial Intelligence Department', 'AI', '2026-05-06 23:50:43', '2026-05-06 23:50:43'),
(3, 'Marketing', 'Marketing Department', 'MKT', '2026-05-06 23:50:43', '2026-05-06 23:50:43'),
(4, 'HR', 'Human Resources Department', 'HR', '2026-05-06 23:50:43', '2026-05-06 23:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `employee_profiles`
--

CREATE TABLE `employee_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `hire_date` date NOT NULL,
  `nationality` varchar(25) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `permanent_address` varchar(255) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `cnic` bigint(20) DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(15) DEFAULT NULL,
  `remote_eligible` tinyint(1) NOT NULL DEFAULT 0,
  `manager_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_profiles`
--

INSERT INTO `employee_profiles` (`id`, `user_id`, `employee_id`, `department`, `position`, `hire_date`, `nationality`, `address`, `permanent_address`, `gender`, `date_of_birth`, `cnic`, `emergency_contact_name`, `emergency_contact_phone`, `remote_eligible`, `manager_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'TSM01', 'Software Development', 'Laravel Web Developer', '2026-04-25', 'Pakistani', 'Shahab Pura', NULL, 'male', '2001-04-22', 3550241826382, 'Shahid', '03006109104', 0, NULL, '2026-04-25 00:54:00', '2026-04-25 00:54:00'),
(2, 3, 'TSF01', 'Software Development', 'Laravel Web Developer', '2026-04-25', 'Pakistani', 'HajiPura', 'HajiPura', 'female', '1999-04-13', 3550241826382, 'Anas', '03006109104', 0, NULL, '2026-04-25 01:37:18', '2026-04-27 23:49:42'),
(3, 18, 'TSM02', 'General', 'Employee', '2026-05-08', NULL, NULL, NULL, 'Male', NULL, NULL, NULL, NULL, 0, NULL, '2026-05-08 04:53:53', '2026-05-08 04:53:53'),
(4, 5, 'TSM03', 'General', 'Employee', '2026-05-08', 'Pakistani', 'Shahab Pura', 'Shahab Pura', 'Male', '2000-08-31', 3550241826832, 'Ali', '03006109104', 0, NULL, '2026-05-08 04:56:25', '2026-05-08 05:01:53');

-- --------------------------------------------------------

--
-- Table structure for table `geo_fences`
--

CREATE TABLE `geo_fences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `radius` int(11) NOT NULL DEFAULT 50,
  `address` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `geo_fences`
--

INSERT INTO `geo_fences` (`id`, `name`, `latitude`, `longitude`, `radius`, `address`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Main Office', 32.50663857, 74.52075518, 50, 'Your Office Address Here', 1, '2026-05-08 05:34:10', '2026-05-08 05:34:10');

-- --------------------------------------------------------

--
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_application_id` bigint(20) UNSIGNED NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `interview_type` enum('phone','video','onsite') NOT NULL DEFAULT 'video',
  `location` varchar(255) NOT NULL,
  `interviewer_name` varchar(255) NOT NULL,
  `status` enum('scheduled','completed','cancelled','pending') NOT NULL DEFAULT 'scheduled',
  `outcome` enum('pass','fail','pending') NOT NULL DEFAULT 'pending',
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interviews`
--

INSERT INTO `interviews` (`id`, `job_application_id`, `scheduled_at`, `duration`, `interview_type`, `location`, `interviewer_name`, `status`, `outcome`, `feedback`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-04-25 11:00:00', 60, 'onsite', 'City Square, Khadim Ali Road, Sialkot.', 'Amjad', 'completed', 'pass', NULL, '2026-04-25 00:51:21', '2026-04-25 00:51:53'),
(2, 2, '2026-04-26 10:00:00', 60, 'onsite', 'City Square, Khadim Ali Road, Sialkot.', 'Amjad', 'completed', 'pass', NULL, '2026-04-25 01:35:27', '2026-04-25 01:35:54');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `job_position_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('submitted','under_review','shortlisted','interview_scheduled','interview_completed','selected','offer_sent','offer_accepted','hired','rejected','withdrawn') NOT NULL DEFAULT 'submitted',
  `cover_letter` text DEFAULT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `additional_documents_path` varchar(255) DEFAULT NULL,
  `applied_at` datetime NOT NULL DEFAULT current_timestamp(),
  `offer_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `candidate_id`, `job_position_id`, `status`, `cover_letter`, `resume_path`, `additional_documents_path`, `applied_at`, `offer_sent_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'offer_accepted', NULL, 'applications/resumes/bQnbhPYLhuicTXYjiAumt28mbnaZqcR6w3CSMOoT.pdf', 'applications/additional/kg0lQYh95ul6RkgFfaht1cZTlC2oOKiKlHOm6Kbj.pdf', '2026-04-25 05:43:12', '2026-04-25 00:53:13', '2026-04-25 00:43:12', '2026-04-25 00:54:00'),
(2, 3, 1, 'offer_accepted', NULL, 'applications/resumes/JMsN9QoDY0ejH9RiAuP8RG8oYsec4c2xJ4nxKMsD.docx', 'applications/additional/XX7FGJe2p9NDRIvNqeqjql7H76QMRjD9UFAcUKOn.png', '2026-04-25 06:30:33', '2026-04-25 01:36:57', '2026-04-25 01:30:33', '2026-04-25 01:37:18'),
(4, 5, 1, 'rejected', 'Chvyvbyv', 'applications/resumes/FdRyyRAlwy4ctCgaAgolAL8xpBy3JDWxkGE6dtvG.pdf', 'applications/additional/oG0nLLfRSCEkjve3jMfIh4GKycTHxWYCvnR1EemD.pdf', '2026-04-28 07:39:23', NULL, '2026-04-28 02:39:23', '2026-04-28 02:39:52');

-- --------------------------------------------------------

--
-- Table structure for table `job_apply_clicks`
--

CREATE TABLE `job_apply_clicks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `source` varchar(50) NOT NULL DEFAULT 'zensol',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `is_authenticated` tinyint(1) NOT NULL DEFAULT 0,
  `is_profile_complete` tinyint(1) NOT NULL DEFAULT 0,
  `tracking_id` varchar(255) DEFAULT NULL,
  `redirect_type` varchar(50) NOT NULL DEFAULT 'apply',
  `clicked_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_positions`
--

CREATE TABLE `job_positions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `requirements` text NOT NULL,
  `department` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `employment_type` enum('full_time','part_time','contract','internship') NOT NULL DEFAULT 'full_time',
  `status` enum('open','closed','on_hold') NOT NULL DEFAULT 'open',
  `posted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_positions`
--

INSERT INTO `job_positions` (`id`, `title`, `description`, `requirements`, `department`, `location`, `salary`, `employment_type`, `status`, `posted_by`, `created_at`, `updated_at`) VALUES
(1, 'Laravel Web Developer', 'We are looking for a passionate and motivated Laravel Web Developer to join our development team. The ideal candidate will be responsible for building and maintaining dynamic web applications using the Laravel framework, ensuring high performance, responsiveness, and security. This role is perfect for someone who is eager to learn, grow, and work on real-world projects in a collaborative environment.\n\nAs a Laravel developer, you will be responsible for developing, testing, and maintaining web applications, writing clean and efficient code, and designing and managing databases using MySQL. You will also integrate third-party APIs, collaborate with front-end developers and designers, and troubleshoot or upgrade existing systems. Ensuring application security and participating in code reviews will also be part of your responsibilities.\n\nThe candidate should have a basic to intermediate understanding of Laravel along with strong knowledge of PHP, MySQL, HTML, CSS, and JavaScript. Familiarity with MVC architecture, RESTful APIs, and version control tools like Git is important. Good problem-solving skills, attention to detail, and the ability to work both independently and in a team are highly valued.\n\nCandidates with additional knowledge of modern front-end frameworks such as Vue.js or React, experience with Laravel Blade and Eloquent ORM, and an understanding of authentication systems will have an added advantage. Experience in deploying applications on servers such as cPanel or VPS environments is also a plus.\n\nWe offer a supportive and growth-oriented environment where you will gain hands-on experience working on real-world projects. This position provides an excellent opportunity to enhance your skills, learn from experienced developers, and potentially secure a long-term role within the company. Interested candidates are encouraged to apply by submitting their CV along with a portfolio or GitHub profile.', 'Basic to intermediate experience with Laravel (PHP Framework)\nStrong understanding of PHP, MySQL, HTML, CSS, JavaScript\nFamiliarity with MVC architecture\nKnowledge of Git/GitHub for version control\nUnderstanding of RESTful APIs\nProblem-solving skills and attention to detail', 'Software Development', 'City Square, Khadim Ali Road, Sialkot.', 30000.00, 'full_time', 'open', 2, '2026-04-25 00:37:48', '2026-05-03 23:42:53'),
(2, 'Laravel Web Developer (Copy)', 'We are looking for a passionate and motivated Laravel Web Developer to join our development team. The ideal candidate will be responsible for building and maintaining dynamic web applications using the Laravel framework, ensuring high performance, responsiveness, and security. This role is perfect for someone who is eager to learn, grow, and work on real-world projects in a collaborative environment.\n\nAs a Laravel developer, you will be responsible for developing, testing, and maintaining web applications, writing clean and efficient code, and designing and managing databases using MySQL. You will also integrate third-party APIs, collaborate with front-end developers and designers, and troubleshoot or upgrade existing systems. Ensuring application security and participating in code reviews will also be part of your responsibilities.\n\nThe candidate should have a basic to intermediate understanding of Laravel along with strong knowledge of PHP, MySQL, HTML, CSS, and JavaScript. Familiarity with MVC architecture, RESTful APIs, and version control tools like Git is important. Good problem-solving skills, attention to detail, and the ability to work both independently and in a team are highly valued.\n\nCandidates with additional knowledge of modern front-end frameworks such as Vue.js or React, experience with Laravel Blade and Eloquent ORM, and an understanding of authentication systems will have an added advantage. Experience in deploying applications on servers such as cPanel or VPS environments is also a plus.\n\nWe offer a supportive and growth-oriented environment where you will gain hands-on experience working on real-world projects. This position provides an excellent opportunity to enhance your skills, learn from experienced developers, and potentially secure a long-term role within the company. Interested candidates are encouraged to apply by submitting their CV along with a portfolio or GitHub profile.', 'Basic to intermediate experience with Laravel (PHP Framework)\nStrong understanding of PHP, MySQL, HTML, CSS, JavaScript\nFamiliarity with MVC architecture\nKnowledge of Git/GitHub for version control\nUnderstanding of RESTful APIs\nProblem-solving skills and attention to detail', 'Software Development', 'City Square, Khadim Ali Road, Sialkot.', 30000.00, 'full_time', 'open', 2, '2026-05-04 04:26:10', '2026-05-04 04:26:10'),
(3, 'Digital Marketing', 'snfnaonfsoija sjfoijsaifj afjaijfioafjaifasifja fjiajfiajifjaoif jaof ijsfiajsofjajosfi jaoifjaoisjfoaijsfoia', 'jfoiajsfija fasjf afiajsf of oahfohaosifaiofioajso ifahs foahs', 'Marketing', 'City Square Khadim Ali Road', 30000.00, 'internship', 'open', 2, '2026-05-07 00:54:45', '2026-05-07 00:54:45'),
(4, 'Machine Leaning Python', 'asdiasnnfuausfnun sfjoisajfoajoifjoiajsj oijsfiojoisjaoifjaiojsf jsjaoijfo', 'aofaoisjfoiaj oisjfoijasoifjaoij oajfajsofja sj', 'Artificial Intelligence', 'City Square Khadim Ali Road', 50000.00, 'full_time', 'open', 2, '2026-05-07 00:55:33', '2026-05-07 00:55:33'),
(6, 'Machine Leaning Python (Copy)', 'asdiasnnfuausfnun sfjoisajfoajoifjoiajsj oijsfiojoisjaoifjaiojsf jsjaoijfo', 'aofaoisjfoiaj oisjfoijasoifjaoij oajfajsofja sj', 'Artificial Intelligence', 'City Square Khadim Ali Road', 50000.00, 'full_time', 'open', 2, '2026-05-07 06:27:10', '2026-05-07 06:27:10'),
(8, 'Digital Marketing (Copy)', 'snfnaonfsoija sjfoijsaifj afjaijfioafjaifasifja fjiajfiajifjaoif jaof ijsfiajsofjajosfi jaoifjaoisjfoaijsfoia', 'jfoiajsfija fasjf afiajsf of oahfohaosifaiofioajso ifahs foahs', 'Marketing', 'City Square Khadim Ali Road', 30000.00, 'internship', 'open', 2, '2026-05-07 06:27:19', '2026-05-07 06:27:19');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days_requested` decimal(4,1) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `user_id`, `leave_type_id`, `start_date`, `end_date`, `days_requested`, `reason`, `status`, `approved_by`, `approved_at`, `rejected_by`, `rejected_at`, `created_at`, `updated_at`) VALUES
(1, 3, 2, '2026-05-06', '2026-05-07', 2.0, 'oifnoasnfoia', 'approved', 2, '2026-05-07 04:37:57', NULL, NULL, '2026-05-06 01:38:49', '2026-05-06 23:37:57'),
(2, 1, 2, '2026-05-07', '2026-05-09', 3.0, 'I am sick', 'approved', 2, '2026-05-07 07:23:04', NULL, NULL, '2026-05-07 01:09:08', '2026-05-07 02:23:04'),
(3, 5, 1, '2026-05-20', '2026-05-22', 3.0, 'Family trip to the mountains', 'rejected', NULL, NULL, 2, '2026-05-08 11:31:11', '2026-05-08 06:30:05', '2026-05-08 06:31:11');

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `code` varchar(20) NOT NULL,
  `days_allowed_per_year` int(11) DEFAULT NULL,
  `requires_approval` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `name`, `code`, `days_allowed_per_year`, `requires_approval`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Annual Leave', 'AL', 20, 1, 1, NULL, NULL),
(2, 'Sick Leave', 'SL', 10, 1, 1, NULL, NULL),
(3, 'Casual Leave', 'CL', 5, 1, 1, NULL, NULL),
(4, 'Unpaid Leave', 'UL', NULL, 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_03_30_150000_create_departments_table', 1),
(3, '2026_03_30_150001_create_employee_profiles_table', 1),
(4, '2026_03_30_150002_create_candidate_profiles_table', 1),
(5, '2026_03_30_150003_create_attendance_table', 1),
(6, '2026_03_30_150004_create_attendance_corrections_table', 1),
(7, '2026_03_30_150005_create_leave_types_table', 1),
(8, '2026_03_30_150006_create_leave_requests_table', 1),
(9, '2026_03_30_150007_create_projects_table', 1),
(10, '2026_03_30_150008_create_tasks_table', 1),
(11, '2026_03_30_150009_create_task_assignments_table', 1),
(12, '2026_03_30_150010_create_job_positions_table', 1),
(13, '2026_03_30_150011_create_job_applications_table', 1),
(14, '2026_03_30_150012_create_interviews_table', 1),
(15, '2026_03_30_150013_create_system_settings_table', 1),
(16, '2026_03_30_150014_create_notifications_table', 1),
(17, '2026_03_30_150015_create_sessions_table', 1),
(18, '2026_03_31_090000_create_cache_table', 1),
(19, '2026_04_03_000000_create_task_updates_table', 1),
(20, '2026_04_03_000001_create_daily_updates_table', 1),
(21, '2026_04_04_000000_create_project_team_members_table', 1),
(22, '2026_04_07_094000_create_project_updates_table', 1),
(23, '2026_04_10_104903_create_audit_logs_table', 1),
(24, '2026_04_18_115000_create_offers_table', 1),
(25, '2026_04_23_080013_create_project_attachments_table', 1),
(26, '2025_04_30_000001_create_login_attempts_table', 2),
(27, '2025_05_02_000001_create_admins_table', 3),
(28, '2026_05_02_063500_create_apply_clicks_table', 4),
(29, '2026_04_25_052439_create_personal_access_tokens_table', 5),
(30, '2026_05_05_161000_add_message_id_to_project_attachments_table', 6),
(31, '2026_05_05_113238_create_jobs_table', 7),
(32, '2026_05_05_000000_fix_jobs_table_structure', 8),
(33, '2026_03_30_150016_create_geo_fences_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `read_at` datetime DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `data`, `read_at`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 'alert', 'New Applicant: Laravel Web Developer', 'Subhan Shahid submitted an application', '{\"application_id\":1,\"candidate_id\":1}', '2026-04-25 05:43:33', 1, '2026-04-25 00:43:12', '2026-04-25 00:43:33'),
(2, 1, 'info', 'Application Under Review', 'Your application for Laravel Web Developer is now under review by our hiring team.', '{\"application_id\":1,\"job_position_id\":1}', '2026-04-25 05:52:00', 1, '2026-04-25 00:50:49', '2026-04-25 00:52:00'),
(3, 1, 'success', 'Congratulations! You have been shortlisted', 'You have been shortlisted for the position: Laravel Web Developer. Our team will contact you soon for the next steps.', '{\"application_id\":1,\"job_position_id\":1}', '2026-04-25 05:52:00', 1, '2026-04-25 00:50:53', '2026-04-25 00:52:00'),
(4, 1, 'interview', 'Interview Scheduled: Laravel Web Developer', 'Your interview has been scheduled for Apr 25, 2026 at 11:00 AM. Type: Onsite | Interviewer: Amjad', '{\"interview_id\":1,\"job_application_id\":1}', '2026-04-25 05:52:00', 1, '2026-04-25 00:51:21', '2026-04-25 00:52:00'),
(5, 1, 'info', 'Interview Result: Laravel Web Developer', 'Your interview has been completed. HR will review and update the final status soon. the interview for Laravel Web Developer.', '{\"interview_id\":1,\"outcome\":\"pending\"}', '2026-04-25 05:52:00', 1, '2026-04-25 00:51:43', '2026-04-25 00:52:00'),
(6, 1, 'success', 'Congratulations! You have been selected', 'Great news! You have been selected for the position: Laravel Web Developer. HR will contact you with the offer letter shortly.', '{\"application_id\":1,\"job_position_id\":1}', '2026-04-25 05:52:00', 1, '2026-04-25 00:51:53', '2026-04-25 00:52:00'),
(7, 1, 'offer', 'Offer Letter Received', 'You have received an offer letter for the position of Laravel Web Developer. Salary: PKR 30,000/month. Valid until: Apr 26, 2026. Please review and respond.', '{\"offer_id\":1,\"job_application_id\":1}', '2026-04-25 05:53:52', 1, '2026-04-25 00:53:17', '2026-04-25 00:53:52'),
(8, 2, 'offer', 'Offer Accepted', 'Subhan Shahid has accepted the offer for Laravel Web Developer. The candidate has been converted to an employee.', '{\"job_application_id\":1,\"offer_id\":1,\"candidate_id\":1,\"candidate_name\":\"Subhan Shahid\",\"position\":\"Laravel Web Developer\",\"action\":\"accepted\"}', '2026-04-25 05:56:28', 1, '2026-04-25 00:54:00', '2026-04-25 00:56:28'),
(9, 2, 'alert', 'New Applicant: Laravel Web Developer', 'Ahmad submitted an application', '{\"application_id\":2,\"candidate_id\":3}', '2026-04-25 06:30:48', 1, '2026-04-25 01:30:33', '2026-04-25 01:30:48'),
(10, 3, 'info', 'Application Under Review', 'Your application for Laravel Web Developer is now under review by our hiring team.', '{\"application_id\":2,\"job_position_id\":1}', '2026-04-28 04:52:28', 1, '2026-04-25 01:34:26', '2026-04-27 23:52:28'),
(11, 3, 'success', 'Congratulations! You have been shortlisted', 'You have been shortlisted for the position: Laravel Web Developer. Our team will contact you soon for the next steps.', '{\"application_id\":2,\"job_position_id\":1}', '2026-04-28 04:52:23', 1, '2026-04-25 01:34:41', '2026-04-27 23:52:23'),
(12, 3, 'interview', 'Interview Scheduled: Laravel Web Developer', 'Your interview has been scheduled for Apr 26, 2026 at 10:00 AM. Type: Onsite | Interviewer: Amjad', '{\"interview_id\":2,\"job_application_id\":2}', '2026-04-25 06:37:21', 1, '2026-04-25 01:35:27', '2026-04-25 01:37:21'),
(13, 3, 'info', 'Interview Result: Laravel Web Developer', 'Your interview has been completed. HR will review and update the final status soon. the interview for Laravel Web Developer.', '{\"interview_id\":2,\"outcome\":\"pending\"}', '2026-04-25 06:37:21', 1, '2026-04-25 01:35:41', '2026-04-25 01:37:21'),
(14, 3, 'success', 'Congratulations! You have been selected', 'Great news! You have been selected for the position: Laravel Web Developer. HR will contact you with the offer letter shortly.', '{\"application_id\":2,\"job_position_id\":1}', '2026-04-25 06:37:21', 1, '2026-04-25 01:35:54', '2026-04-25 01:37:21'),
(15, 3, 'offer', 'Offer Letter Received', 'You have received an offer letter for the position of Laravel Web Developer. Salary: PKR 30,000/month. Valid until: Apr 26, 2026. Please review and respond.', '{\"offer_id\":2,\"job_application_id\":2}', '2026-04-25 09:23:40', 1, '2026-04-25 01:37:02', '2026-04-25 04:23:40'),
(16, 2, 'offer', 'Offer Accepted', 'Ahmad has accepted the offer for Laravel Web Developer. The candidate has been converted to an employee.', '{\"job_application_id\":2,\"offer_id\":2,\"candidate_id\":3,\"candidate_name\":\"Ahmad\",\"position\":\"Laravel Web Developer\",\"action\":\"accepted\"}', '2026-04-25 06:56:05', 1, '2026-04-25 01:37:18', '2026-04-25 01:56:05'),
(17, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hello\",\"type\":\"project_message\"}', '2026-04-25 07:04:17', 1, '2026-04-25 01:57:35', '2026-04-25 02:04:17'),
(18, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hello\",\"type\":\"project_message\"}', '2026-04-25 09:23:43', 1, '2026-04-25 01:57:36', '2026-04-25 04:23:43'),
(19, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"nah\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-25 04:43:27', '2026-04-28 02:30:46'),
(20, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"nah\",\"type\":\"project_message\"}', '2026-04-25 09:48:28', 1, '2026-04-25 04:43:27', '2026-04-25 04:48:28'),
(21, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"osnofa\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-25 04:43:30', '2026-04-28 02:30:46'),
(22, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"osnofa\",\"type\":\"project_message\"}', '2026-04-25 09:48:28', 1, '2026-04-25 04:43:30', '2026-04-25 04:48:28'),
(23, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"asoasfa\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-25 04:43:31', '2026-04-28 02:30:46'),
(24, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"asoasfa\",\"type\":\"project_message\"}', '2026-04-25 09:48:28', 1, '2026-04-25 04:43:31', '2026-04-25 04:48:28'),
(25, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"aifa\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-25 04:43:33', '2026-04-28 02:30:46'),
(26, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"aifa\",\"type\":\"project_message\"}', '2026-04-25 09:48:28', 1, '2026-04-25 04:43:33', '2026-04-25 04:48:28'),
(27, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"K\",\"type\":\"project_message\"}', '2026-04-25 09:48:39', 1, '2026-04-25 04:46:17', '2026-04-25 04:48:39'),
(28, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"K\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-25 04:46:17', '2026-04-28 02:30:46'),
(29, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"apprentice_undertaking.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"apprentice_undertaking.pdf\",\"type\":\"project_attachment\"}', '2026-04-25 09:48:39', 1, '2026-04-25 04:46:39', '2026-04-25 04:48:39'),
(30, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"apprentice_undertaking.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"apprentice_undertaking.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 04:46:39', '2026-04-28 02:30:46'),
(31, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:08:21', '2026-04-28 02:30:46'),
(32, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-25 12:10:35', 1, '2026-04-25 07:08:21', '2026-04-25 07:10:35'),
(33, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:08:35', '2026-04-28 02:30:46'),
(34, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-25 12:10:35', 1, '2026-04-25 07:08:35', '2026-04-25 07:10:35'),
(35, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"APPRENTICE AGREEMENT.docx\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"APPRENTICE AGREEMENT.docx\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:09:13', '2026-04-28 02:30:46'),
(36, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"APPRENTICE AGREEMENT.docx\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"APPRENTICE AGREEMENT.docx\",\"type\":\"project_attachment\"}', '2026-04-25 12:10:35', 1, '2026-04-25 07:09:13', '2026-04-25 07:10:35'),
(37, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:12:31', '2026-04-28 02:30:46'),
(38, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-25 12:14:52', 1, '2026-04-25 07:12:31', '2026-04-25 07:14:52'),
(39, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:14:02', '2026-04-28 02:30:46'),
(40, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-25 12:14:52', 1, '2026-04-25 07:14:02', '2026-04-25 07:14:52'),
(41, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:19:03', '2026-04-28 02:30:46'),
(42, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 04:45:55', 1, '2026-04-25 07:19:03', '2026-04-27 23:45:55'),
(43, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:22:54', '2026-04-28 02:30:46'),
(44, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 04:45:55', 1, '2026-04-25 07:22:54', '2026-04-27 23:45:55'),
(45, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"Gemini_Generated_Image_8palr38palr38pal.png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal.png\",\"type\":\"project_attachment\"}', '2026-04-28 04:45:49', 1, '2026-04-25 07:23:25', '2026-04-27 23:45:49'),
(46, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"Gemini_Generated_Image_8palr38palr38pal.png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal.png\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-25 07:23:25', '2026-04-28 02:30:46'),
(47, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"DOC-20251220-WA0002..pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"DOC-20251220-WA0002..pdf\",\"type\":\"project_attachment\"}', '2026-04-28 05:32:33', 1, '2026-04-28 00:31:33', '2026-04-28 00:32:33'),
(48, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"DOC-20251220-WA0002..pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"DOC-20251220-WA0002..pdf\",\"type\":\"project_attachment\"}', '2026-04-28 07:30:46', 1, '2026-04-28 00:31:34', '2026-04-28 02:30:46'),
(49, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Aby tu gatya\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:01:59', '2026-04-28 01:15:26'),
(50, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Aby tu gatya\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:01:59', '2026-04-28 02:30:46'),
(51, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Chal beew\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:02:05', '2026-04-28 01:15:26'),
(52, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Chal beew\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:02:05', '2026-04-28 02:30:46'),
(53, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Betaaa g\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:02:23', '2026-04-28 01:15:26'),
(54, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Betaaa g\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:02:23', '2026-04-28 02:30:46'),
(55, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Or sunaooo\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:02:30', '2026-04-28 01:15:26'),
(56, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Or sunaooo\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:02:30', '2026-04-28 02:30:46'),
(57, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"y\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:02:37', '2026-04-28 02:30:46'),
(58, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"y\",\"type\":\"project_message\"}', '2026-04-28 06:04:13', 1, '2026-04-28 01:02:37', '2026-04-28 01:04:13'),
(59, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hhahsh\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:02:55', '2026-04-28 01:15:26'),
(60, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hhahsh\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:02:55', '2026-04-28 02:30:46'),
(61, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"iviv\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:03:03', '2026-04-28 02:30:46'),
(62, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"iviv\",\"type\":\"project_message\"}', '2026-04-28 06:04:13', 1, '2026-04-28 01:03:03', '2026-04-28 01:04:13'),
(63, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Jsjs\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:03:06', '2026-04-28 01:15:26'),
(64, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Jsjs\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:03:06', '2026-04-28 02:30:46'),
(65, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"fdc\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:03:08', '2026-04-28 02:30:46'),
(66, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"fdc\",\"type\":\"project_message\"}', '2026-04-28 06:04:13', 1, '2026-04-28 01:03:08', '2026-04-28 01:04:13'),
(67, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Fjjxhd\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:03:13', '2026-04-28 01:15:26'),
(68, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Fjjxhd\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:03:13', '2026-04-28 02:30:46'),
(69, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hdhsjs\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:03:17', '2026-04-28 01:15:26'),
(70, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hdhsjs\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:03:17', '2026-04-28 02:30:46'),
(71, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hehshshs\",\"type\":\"project_message\"}', '2026-04-28 06:15:26', 1, '2026-04-28 01:03:21', '2026-04-28 01:15:26'),
(72, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hehshshs\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:03:21', '2026-04-28 02:30:46'),
(73, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Abe ni oye\",\"type\":\"project_message\"}', '2026-04-28 06:36:20', 1, '2026-04-28 01:31:24', '2026-04-28 01:36:20'),
(74, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Abe ni oye\",\"type\":\"project_message\"}', '2026-04-28 07:30:46', 1, '2026-04-28 01:31:24', '2026-04-28 02:30:46'),
(75, 2, 'alert', 'New Applicant: Laravel Web Developer', 'Atif submitted an application', '{\"application_id\":3,\"candidate_id\":4}', '2026-04-28 07:30:46', 1, '2026-04-28 02:28:10', '2026-04-28 02:30:46'),
(82, 2, 'alert', 'New Applicant: Laravel Web Developer', 'Atif submitted an application', '{\"application_id\":4,\"candidate_id\":5}', '2026-04-28 07:39:32', 1, '2026-04-28 02:39:23', '2026-04-28 02:39:32'),
(83, 5, 'warning', 'Application Status Update', 'Thank you for your interest in Laravel Web Developer. After careful review, we have decided not to move forward with your application at this time. Reason: naonfonf sfjapfjpa j', '{\"application_id\":4,\"job_position_id\":1}', '2026-04-28 07:40:05', 1, '2026-04-28 02:39:52', '2026-04-28 02:40:05'),
(84, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hey\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:43:53', '2026-04-30 00:21:13'),
(85, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hey\",\"type\":\"project_message\"}', '2026-04-28 07:44:13', 1, '2026-04-28 02:43:53', '2026-04-28 02:44:13'),
(86, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hi\",\"type\":\"project_message\"}', '2026-04-28 07:44:30', 1, '2026-04-28 02:44:18', '2026-04-28 02:44:30'),
(87, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hi\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:44:18', '2026-04-30 00:21:13'),
(88, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"huui\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:44:36', '2026-04-30 00:21:13'),
(89, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"huui\",\"type\":\"project_message\"}', '2026-04-28 07:45:32', 1, '2026-04-28 02:44:36', '2026-04-28 02:45:32'),
(90, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Nah\",\"type\":\"project_message\"}', '2026-04-28 07:47:43', 1, '2026-04-28 02:44:39', '2026-04-28 02:47:43'),
(91, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Nah\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:44:39', '2026-04-30 00:21:13'),
(92, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"iji\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:47:48', '2026-04-30 00:21:13'),
(93, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"iji\",\"type\":\"project_message\"}', '2026-04-28 07:48:29', 1, '2026-04-28 02:47:48', '2026-04-28 02:48:29'),
(94, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Shs\",\"type\":\"project_message\"}', '2026-04-28 07:48:36', 1, '2026-04-28 02:47:50', '2026-04-28 02:48:36'),
(95, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Shs\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:47:50', '2026-04-30 00:21:13'),
(96, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"noiohou\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:47:58', '2026-04-30 00:21:13'),
(97, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"noiohou\",\"type\":\"project_message\"}', '2026-04-28 07:48:29', 1, '2026-04-28 02:47:58', '2026-04-28 02:48:29'),
(98, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hsjsbs\",\"type\":\"project_message\"}', '2026-04-28 07:48:36', 1, '2026-04-28 02:48:02', '2026-04-28 02:48:36'),
(99, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hsjsbs\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:48:02', '2026-04-30 00:21:13'),
(100, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hi\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:52:51', '2026-04-30 00:21:13'),
(101, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hi\",\"type\":\"project_message\"}', '2026-04-28 07:55:20', 1, '2026-04-28 02:52:51', '2026-04-28 02:55:20'),
(102, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Jjg\",\"type\":\"project_message\"}', '2026-04-28 07:53:22', 1, '2026-04-28 02:52:54', '2026-04-28 02:53:22'),
(103, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Jjg\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:52:54', '2026-04-30 00:21:13'),
(104, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hiji\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:52:59', '2026-04-30 00:21:13'),
(105, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"hiji\",\"type\":\"project_message\"}', '2026-04-28 07:55:20', 1, '2026-04-28 02:52:59', '2026-04-28 02:55:20'),
(106, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Lol ni oye\",\"type\":\"project_message\"}', '2026-04-28 07:53:22', 1, '2026-04-28 02:53:03', '2026-04-28 02:53:22'),
(107, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Lol ni oye\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:53:03', '2026-04-30 00:21:13'),
(108, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Gshs\",\"type\":\"project_message\"}', '2026-04-28 07:53:22', 1, '2026-04-28 02:53:12', '2026-04-28 02:53:22'),
(109, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Gshs\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:53:12', '2026-04-30 00:21:13'),
(110, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"oho\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:53:29', '2026-04-30 00:21:13'),
(111, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"oho\",\"type\":\"project_message\"}', '2026-04-28 07:55:20', 1, '2026-04-28 02:53:29', '2026-04-28 02:55:20'),
(112, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Bsjvd\",\"type\":\"project_message\"}', '2026-04-28 07:55:26', 1, '2026-04-28 02:53:31', '2026-04-28 02:55:26'),
(113, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Bsjvd\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:53:31', '2026-04-30 00:21:13'),
(114, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"jjoioi\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:55:34', '2026-04-30 00:21:13'),
(115, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"jjoioi\",\"type\":\"project_message\"}', '2026-04-28 07:57:10', 1, '2026-04-28 02:55:34', '2026-04-28 02:57:10'),
(116, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Ndkd\",\"type\":\"project_message\"}', '2026-04-28 07:57:09', 1, '2026-04-28 02:55:37', '2026-04-28 02:57:09'),
(117, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Ndkd\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:55:37', '2026-04-30 00:21:13'),
(118, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"oho\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:55:44', '2026-04-30 00:21:13'),
(119, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"oho\",\"type\":\"project_message\"}', '2026-04-28 07:57:10', 1, '2026-04-28 02:55:44', '2026-04-28 02:57:10'),
(120, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Vzjvz\",\"type\":\"project_message\"}', '2026-04-28 07:57:09', 1, '2026-04-28 02:55:46', '2026-04-28 02:57:09'),
(121, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Vzjvz\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:55:46', '2026-04-30 00:21:13'),
(122, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hush\",\"type\":\"project_message\"}', '2026-04-28 07:57:09', 1, '2026-04-28 02:55:47', '2026-04-28 02:57:09'),
(123, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Hush\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:55:47', '2026-04-30 00:21:13'),
(124, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Bsub\",\"type\":\"project_message\"}', '2026-04-28 07:57:45', 1, '2026-04-28 02:57:38', '2026-04-28 02:57:45'),
(125, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Bsub\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 02:57:38', '2026-04-30 00:21:13'),
(126, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"gig\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 03:01:52', '2026-04-30 00:21:13'),
(127, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"gig\",\"type\":\"project_message\"}', '2026-04-28 09:03:20', 1, '2026-04-28 03:01:52', '2026-04-28 04:03:20'),
(128, 1, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Sjibs\",\"type\":\"project_message\"}', '2026-04-28 09:03:25', 1, '2026-04-28 03:01:56', '2026-04-28 04:03:25'),
(129, 2, 'info', 'New Message in Project', 'Ahmad sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"message\":\"Sjibs\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 03:01:56', '2026-04-30 00:21:13'),
(130, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"20260411_181628.jpg\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"20260411_181628.jpg\",\"type\":\"project_attachment\"}', '2026-04-28 09:03:25', 1, '2026-04-28 03:02:38', '2026-04-28 04:03:25'),
(131, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"20260411_181628.jpg\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"20260411_181628.jpg\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 03:02:38', '2026-04-30 00:21:13'),
(132, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"20260411_181628.jpg\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"20260411_181628.jpg\",\"type\":\"project_attachment\"}', '2026-04-28 09:03:25', 1, '2026-04-28 03:02:48', '2026-04-28 04:03:25'),
(133, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"20260411_181628.jpg\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"20260411_181628.jpg\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 03:02:48', '2026-04-30 00:21:13'),
(134, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 03:02:51', '2026-04-30 00:21:13'),
(135, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 09:03:20', 1, '2026-04-28 03:02:51', '2026-04-28 04:03:20'),
(136, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:03:36', '2026-04-30 00:21:13'),
(137, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 09:08:52', 1, '2026-04-28 04:03:36', '2026-04-28 04:08:52'),
(138, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"20260411_181628.jpg\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"20260411_181628.jpg\",\"type\":\"project_attachment\"}', '2026-04-28 09:25:24', 1, '2026-04-28 04:08:11', '2026-04-28 04:25:24'),
(139, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"20260411_181628.jpg\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"20260411_181628.jpg\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:08:11', '2026-04-30 00:21:13'),
(140, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:25:39', '2026-04-30 00:21:13'),
(141, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 09:28:05', 1, '2026-04-28 04:25:39', '2026-04-28 04:28:05'),
(142, 2, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"s\",\"type\":\"project_message\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:26:45', '2026-04-30 00:21:13'),
(143, 3, 'info', 'New Message in Project', 'Subhan Shahid sent a message in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"message\":\"s\",\"type\":\"project_message\"}', '2026-04-28 09:28:05', 1, '2026-04-28 04:26:45', '2026-04-28 04:28:05'),
(144, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:27:01', '2026-04-30 00:21:13'),
(145, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 09:28:05', 1, '2026-04-28 04:27:01', '2026-04-28 04:28:05'),
(146, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:34:29', '2026-04-30 00:21:13'),
(147, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 09:35:08', 1, '2026-04-28 04:34:29', '2026-04-28 04:35:08'),
(148, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 04:34:37', '2026-04-30 00:21:13'),
(149, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 09:35:08', 1, '2026-04-28 04:34:37', '2026-04-28 04:35:08'),
(150, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 05:01:48', '2026-04-30 00:21:13'),
(151, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 10:07:38', 1, '2026-04-28 05:01:48', '2026-04-28 05:07:38'),
(152, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Daud_2026-04-24.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Daud_2026-04-24.pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 05:10:32', '2026-04-30 00:21:13'),
(153, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Daud_2026-04-24.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Daud_2026-04-24.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 11:08:57', 1, '2026-04-28 05:10:32', '2026-04-28 06:08:57');
INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `data`, `read_at`, `is_read`, `created_at`, `updated_at`) VALUES
(154, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 05:47:52', '2026-04-30 00:21:13'),
(155, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 11:08:57', 1, '2026-04-28 05:47:52', '2026-04-28 06:08:57'),
(156, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 05:50:05', '2026-04-30 00:21:13'),
(157, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 11:08:57', 1, '2026-04-28 05:50:05', '2026-04-28 06:08:57'),
(158, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"APPRENTICE AGREEMENT.docx\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"APPRENTICE AGREEMENT.docx\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 05:58:23', '2026-04-30 00:21:13'),
(159, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"APPRENTICE AGREEMENT.docx\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"APPRENTICE AGREEMENT.docx\",\"type\":\"project_attachment\"}', '2026-04-28 11:08:57', 1, '2026-04-28 05:58:23', '2026-04-28 06:08:57'),
(160, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_7ovvej7ovvej7ovv1.png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_7ovvej7ovvej7ovv1.png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 05:58:30', '2026-04-30 00:21:13'),
(161, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Gemini_Generated_Image_7ovvej7ovvej7ovv1.png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Gemini_Generated_Image_7ovvej7ovvej7ovv1.png\",\"type\":\"project_attachment\"}', '2026-04-28 11:08:57', 1, '2026-04-28 05:58:30', '2026-04-28 06:08:57'),
(162, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Subhan Shahid_2026-04-23.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Subhan Shahid_2026-04-23.pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:04:31', '2026-04-30 00:21:13'),
(163, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Subhan Shahid_2026-04-23.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Subhan Shahid_2026-04-23.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 11:08:57', 1, '2026-04-28 06:04:31', '2026-04-28 06:08:57'),
(164, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"cm-it clone-Requirement_document.docx\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"cm-it clone-Requirement_document.docx\",\"type\":\"project_attachment\"}', '2026-04-28 11:14:46', 1, '2026-04-28 06:09:19', '2026-04-28 06:14:46'),
(165, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"cm-it clone-Requirement_document.docx\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"cm-it clone-Requirement_document.docx\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:09:19', '2026-04-30 00:21:13'),
(166, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-20 (1).pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-20 (1).pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:15:15', '2026-04-30 00:21:13'),
(167, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-20 (1).pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-20 (1).pdf\",\"type\":\"project_attachment\"}', '2026-04-28 11:45:03', 1, '2026-04-28 06:15:15', '2026-04-28 06:45:03'),
(168, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-23.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-23.pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:26:47', '2026-04-30 00:21:13'),
(169, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-23.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-23.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 11:45:03', 1, '2026-04-28 06:26:47', '2026-04-28 06:45:03'),
(170, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-20.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-20.pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:30:43', '2026-04-30 00:21:13'),
(171, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-20.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-20.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 11:45:03', 1, '2026-04-28 06:30:44', '2026-04-28 06:45:03'),
(172, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-28 11:48:11', 1, '2026-04-28 06:45:15', '2026-04-28 06:48:11'),
(173, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"Gemini_Generated_Image_8palr38palr38pal1 (1).png\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"Gemini_Generated_Image_8palr38palr38pal1 (1).png\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:45:15', '2026-04-30 00:21:13'),
(174, 2, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-23.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-23.pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:48:28', '2026-04-30 00:21:13'),
(175, 3, 'info', 'New Attachment in Project', 'Subhan Shahid shared \"Offer_Letter_Ahmad_2026-04-23.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Subhan Shahid\",\"filename\":\"Offer_Letter_Ahmad_2026-04-23.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 11:57:15', 1, '2026-04-28 06:48:28', '2026-04-28 06:57:15'),
(176, 1, 'info', 'New Attachment in Project', 'Ahmad shared \"Offer_Letter_Daud_2026-04-24.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"Offer_Letter_Daud_2026-04-24.pdf\",\"type\":\"project_attachment\"}', '2026-04-28 12:03:58', 1, '2026-04-28 06:57:27', '2026-04-28 07:03:58'),
(177, 2, 'info', 'New Attachment in Project', 'Ahmad shared \"Offer_Letter_Daud_2026-04-24.pdf\" in project \"E-commerce Platform\"', '{\"project_id\":1,\"project_name\":\"E-commerce Platform\",\"sender_name\":\"Ahmad\",\"filename\":\"Offer_Letter_Daud_2026-04-24.pdf\",\"type\":\"project_attachment\"}', '2026-04-30 05:21:13', 1, '2026-04-28 06:57:27', '2026-04-30 00:21:13'),
(178, 3, 'project', 'Project Assignment', 'You\'ve been added to \'ZenTeams\' as a team member', '{\"project_id\":8}', '2026-05-05 10:22:13', 1, '2026-05-05 05:12:03', '2026-05-05 05:22:13'),
(179, 3, 'project', 'Project Assignment', 'You\'ve been added to \'ZenTeamsn\' as a team member', '{\"project_id\":9}', '2026-05-05 10:32:09', 1, '2026-05-05 05:27:09', '2026-05-05 05:32:09'),
(180, 3, 'project', 'Project Updated', '\'ZenTeams\' has been updated by Subhan Shahid', '{\"project_id\":9,\"updated_by\":1}', '2026-05-05 10:51:11', 1, '2026-05-05 05:50:53', '2026-05-05 05:51:11'),
(181, 3, 'project', 'Project Updated', '\'ZenTeamssfa\' has been updated by Subhan Shahid', '{\"project_id\":9,\"updated_by\":1}', '2026-05-05 11:16:33', 1, '2026-05-05 05:52:55', '2026-05-05 06:16:33'),
(182, 3, 'project', 'Project Updated', '\'ZenTeams\' has been updated by Subhan Shahid', '{\"project_id\":9,\"updated_by\":1}', '2026-05-05 11:16:33', 1, '2026-05-05 05:54:49', '2026-05-05 06:16:33'),
(183, 3, 'project', 'Project Updated', '\'ZenTeamss\' has been updated by Subhan Shahid', '{\"project_id\":9,\"updated_by\":1}', '2026-05-05 12:19:18', 1, '2026-05-05 07:19:10', '2026-05-05 07:19:18'),
(184, 1, 'info', 'Test Notification', 'This is a test notification at 04:46:52', '{\"test\":true}', NULL, 1, '2026-05-05 23:46:52', '2026-05-05 23:55:16'),
(185, 3, 'chat', 'New message from Subhan Shahid', 'gdga', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":141}', '2026-05-06 05:00:23', 1, '2026-05-06 00:00:03', '2026-05-06 00:00:23'),
(186, 3, 'chat', 'New message from Subhan Shahid', 'sfsaonf', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":142}', '2026-05-06 05:00:16', 1, '2026-05-06 00:00:09', '2026-05-06 00:00:16'),
(187, 3, 'chat', 'New message from Subhan Shahid', 'asfas', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":143}', '2026-05-06 05:05:15', 1, '2026-05-06 00:00:31', '2026-05-06 00:05:15'),
(188, 1, 'info', 'Test Notification', 'This is a test notification to verify the manager notification system is working properly.', '{\"test\":true,\"timestamp\":\"2026-05-06T05:04:06.883749Z\"}', NULL, 1, '2026-05-06 00:04:06', '2026-05-06 00:04:48'),
(189, 3, 'chat', 'New message from Subhan Shahid', 'nsfubasuf', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":147}', '2026-05-06 05:07:57', 1, '2026-05-06 00:07:41', '2026-05-06 00:07:57'),
(190, 1, 'chat', 'New message from Ahmad', 'This is a test chat message from employee to manager.', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":999}', NULL, 1, '2026-05-06 00:09:54', '2026-05-06 00:10:40'),
(191, 1, 'chat', 'New message from Ahmad', 'This is a test chat message from employee to manager.', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":999}', NULL, 1, '2026-05-06 00:10:18', '2026-05-06 00:10:40'),
(192, 1, 'chat', 'New message from Ahmad', 'asfsa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":148}', NULL, 1, '2026-05-06 00:10:47', '2026-05-06 00:10:55'),
(193, 1, 'chat', 'New message from Ahmad', 'Test message 1 - should show notification', '{\"project_id\":9,\"project_name\":\"Test Project\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":12345}', NULL, 1, '2026-05-06 00:13:51', '2026-05-06 00:14:20'),
(194, 1, 'chat', 'New message from Ahmad', 'Test message 2 - should be suppressed as duplicate', '{\"project_id\":9,\"project_name\":\"Test Project\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":12345}', NULL, 1, '2026-05-06 00:13:51', '2026-05-06 00:14:20'),
(195, 3, 'chat', 'New message from Subhan Shahid', 'sfvxzv', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":149}', '2026-05-06 05:14:41', 1, '2026-05-06 00:14:32', '2026-05-06 00:14:41'),
(196, 1, 'chat', 'Test Complete Flow', 'This is a test to verify notification persistence across page refreshes. Message ID: test-flow-1778044584', '{\"project_id\":9,\"project_name\":\"Test Project\",\"sender_name\":\"Test Employee\",\"sender_id\":999,\"message_id\":\"test-flow-1778044584\"}', NULL, 1, '2026-05-06 00:16:24', '2026-05-06 00:16:55'),
(197, 3, 'chat', 'New message from Subhan Shahid', 'asfafa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":150}', '2026-05-06 05:17:15', 1, '2026-05-06 00:17:03', '2026-05-06 00:17:15'),
(198, 1, 'chat', 'Test Complete Flow', 'This is a test to verify notification persistence across page refreshes. Message ID: test-flow-1778044709', '{\"project_id\":9,\"project_name\":\"Test Project\",\"sender_name\":\"Test Employee\",\"sender_id\":999,\"message_id\":\"test-flow-1778044709\"}', NULL, 1, '2026-05-06 00:18:29', '2026-05-06 00:21:10'),
(199, 3, 'chat', 'New message from Subhan Shahid', 'safaa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":151}', '2026-05-06 05:21:44', 1, '2026-05-06 00:21:40', '2026-05-06 00:21:44'),
(200, 1, 'chat', 'New message from Ahmad', 'nkssnfan', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":152}', NULL, 1, '2026-05-06 00:21:47', '2026-05-06 00:21:58'),
(201, 1, 'chat', 'New message from Ahmad', 'sfasfa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":153}', NULL, 1, '2026-05-06 00:23:16', '2026-05-06 00:23:30'),
(202, 1, 'chat', 'New message from Ahmad', 'SFASFA', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":154}', NULL, 1, '2026-05-06 00:24:45', '2026-05-06 00:25:14'),
(203, 1, 'chat', 'New message from Ahmad', 'SFASFA', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":155}', NULL, 1, '2026-05-06 00:25:25', '2026-05-06 00:25:35'),
(204, 3, 'chat', 'New message from Subhan Shahid', 'ASFSAFA', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":156}', '2026-05-06 05:27:51', 1, '2026-05-06 00:26:46', '2026-05-06 00:27:51'),
(205, 1, 'chat', 'New message from Ahmad', 'jnn', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":157}', NULL, 1, '2026-05-06 00:28:08', '2026-05-06 00:34:15'),
(206, 1, 'chat', 'New message from Ahmad', 'sfasfa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":158}', NULL, 1, '2026-05-06 00:35:35', '2026-05-06 00:35:46'),
(207, 3, 'chat', 'New message from Subhan Shahid', 'nofan', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":162}', '2026-05-06 06:29:49', 1, '2026-05-06 01:28:24', '2026-05-06 01:29:49'),
(208, 1, 'chat', 'New message from Ahmad', 'msfnaosfn', '{\"project_id\":\"9\",\"project_name\":\"ZenTeamss\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":163}', NULL, 1, '2026-05-06 01:30:05', '2026-05-06 01:30:11'),
(209, 2, 'alert', 'Leave Request: Ahmad', '2 days leave requested (May 6 - May 7)', '{\"leave_request_id\":1,\"employee_id\":3}', '2026-05-07 04:37:45', 1, '2026-05-06 01:38:49', '2026-05-06 23:37:45'),
(210, 17, 'alert', 'Leave Request: Ahmad', '2 days leave requested (May 6 - May 7)', '{\"leave_request_id\":1,\"employee_id\":3}', NULL, 0, '2026-05-06 01:38:49', '2026-05-06 01:38:49'),
(211, 3, 'project', 'Project Assignment', 'You\'ve been added to \'afas\' as a team member', '{\"project_id\":10}', '2026-05-06 11:56:46', 1, '2026-05-06 05:00:47', '2026-05-06 06:56:46'),
(212, 3, 'project', 'Project Assignment', 'You\'ve been added to \'asnfinasofnaon\' as a team member', '{\"project_id\":11}', '2026-05-06 11:56:46', 1, '2026-05-06 05:06:44', '2026-05-06 06:56:46'),
(213, 3, 'project', 'Project Assignment', 'You\'ve been added to \'ZenTeams\' as a team member', '{\"project_id\":9}', '2026-05-06 11:56:46', 1, '2026-05-06 06:34:50', '2026-05-06 06:56:46'),
(214, 3, 'project', 'Project Updated', '\'ZenTeams\' has been updated by Subhan Shahid', '{\"project_id\":9,\"updated_by\":1}', '2026-05-06 11:56:46', 1, '2026-05-06 06:34:50', '2026-05-06 06:56:46'),
(215, 1, 'chat', 'New message from Ahmad', 'safa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeams\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":171}', NULL, 1, '2026-05-06 07:22:39', '2026-05-06 07:32:32'),
(216, 1, 'chat', 'New message from Ahmad', 'bsjfbsab', '{\"project_id\":\"9\",\"project_name\":\"ZenTeams\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":172}', NULL, 1, '2026-05-06 07:22:42', '2026-05-06 07:32:32'),
(217, 3, 'success', 'Leave Approved', 'Your leave from May 6 to May 7 has been approved', '{\"leave_request_id\":1}', '2026-05-07 06:36:43', 1, '2026-05-06 23:37:57', '2026-05-07 01:36:43'),
(218, 1, 'success', 'Leave Approved', 'Your leave from May 7 to May 9 has been approved', '{\"leave_request_id\":2}', '2026-05-07 07:27:30', 1, '2026-05-07 02:23:04', '2026-05-07 02:27:30'),
(219, 1, 'success', 'Attendance Correction Approved', 'Your attendance correction for May 6, 2026 was Approved', '{\"correction_id\":1}', '2026-05-07 07:28:54', 1, '2026-05-07 02:28:46', '2026-05-07 02:28:54'),
(220, 1, 'chat', 'New message from Ahmad', 'pksnpsa', '{\"project_id\":\"9\",\"project_name\":\"ZenTeams\",\"sender_name\":\"Ahmad\",\"sender_id\":3,\"message_id\":173}', '2026-05-08 05:12:22', 1, '2026-05-07 07:20:37', '2026-05-08 00:12:22'),
(221, 3, 'chat', 'New message from Subhan Shahid', 'fsafas', '{\"project_id\":\"9\",\"project_name\":\"ZenTeams\",\"sender_name\":\"Subhan Shahid\",\"sender_id\":1,\"message_id\":174}', '2026-05-08 07:52:34', 1, '2026-05-08 01:12:13', '2026-05-08 02:52:34'),
(222, 2, 'leave_request', 'New Leave Request', 'Atif has applied for leave from 2026-05-20 to 2026-05-22', NULL, '2026-05-08 11:30:49', 1, '2026-05-08 06:30:05', '2026-05-08 06:30:49'),
(223, 17, 'leave_request', 'New Leave Request', 'Atif has applied for leave from 2026-05-20 to 2026-05-22', NULL, NULL, 0, '2026-05-08 06:30:05', '2026-05-08 06:30:05'),
(224, 5, 'error', 'Leave Request Declined', 'Your leave request was not approved', '{\"leave_request_id\":3}', '2026-05-08 11:57:44', 1, '2026-05-08 06:31:11', '2026-05-08 06:57:44');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_application_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `position` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `salary` decimal(12,2) NOT NULL,
  `join_date` date NOT NULL,
  `valid_until` date NOT NULL,
  `status` enum('draft','sent','accepted','rejected','expired') NOT NULL DEFAULT 'draft',
  `offer_letter_path` varchar(255) DEFAULT NULL,
  `additional_notes` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `job_application_id`, `candidate_id`, `created_by`, `position`, `department`, `salary`, `join_date`, `valid_until`, `status`, `offer_letter_path`, `additional_notes`, `sent_at`, `accepted_at`, `rejected_at`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 'Laravel Web Developer', 'Engineering', 30000.00, '2026-04-26', '2026-04-26', 'accepted', 'offer_letters/offer_letter_1777096390_1.pdf', 'nnpanspfas', '2026-04-25 00:53:13', '2026-04-25 00:54:00', NULL, NULL, '2026-04-25 00:53:10', '2026-04-25 00:54:00'),
(2, 2, 3, 2, 'Laravel Web Developer', 'Engineering', 30000.00, '2026-04-26', '2026-04-26', 'accepted', 'offer_letters/offer_letter_1777099006_3.pdf', 'aasfasfa', '2026-04-25 01:36:57', '2026-04-25 01:37:18', NULL, NULL, '2026-04-25 01:36:46', '2026-04-25 01:37:18');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 17, 'auth_token', '2bbd11388becf29236732cfbc6d04bdd36da53cf998faaa208291a4082c4f6d7', '[\"*\"]', NULL, NULL, '2026-05-04 02:19:22', '2026-05-04 02:19:22'),
(2, 'App\\Models\\User', 17, 'auth_token', 'ae324dd43b7e7fc0d7b8fdb4ca89d20827aec4c4541410d1d698356be0460a5e', '[\"*\"]', NULL, NULL, '2026-05-04 02:19:30', '2026-05-04 02:19:30'),
(3, 'App\\Models\\User', 17, 'auth_token', '7ff987d519a46f92f49f9835dbaf84bc25e105137b0e6dc368cb9f16342369cc', '[\"*\"]', '2026-05-04 02:36:27', NULL, '2026-05-04 02:35:55', '2026-05-04 02:36:27'),
(4, 'App\\Models\\User', 17, 'auth_token', '087c4f5d23576867b6a2c669ffea601c6eae058b9a6ebf6f42068897f87449c8', '[\"*\"]', NULL, NULL, '2026-05-04 02:38:57', '2026-05-04 02:38:57'),
(5, 'App\\Models\\User', 1, 'auth_token', '9890fcf798cd992322f9c129786a25a4848ea5c4e0f1817f10128b7e629556b8', '[\"*\"]', NULL, NULL, '2026-05-04 02:43:02', '2026-05-04 02:43:02'),
(6, 'App\\Models\\User', 1, 'auth_token', '153c707e3c7378a22c1d4e1446e8914ccdbd3a03cd8ec7715a5aab9812b5480a', '[\"*\"]', NULL, NULL, '2026-05-04 04:37:48', '2026-05-04 04:37:48'),
(7, 'App\\Models\\User', 1, 'auth_token', '0fc2e55e3270bb44003fe75eb3c5008dbc4b7cd5eeec1dc6d36866ab1638f6e1', '[\"*\"]', NULL, NULL, '2026-05-04 04:47:29', '2026-05-04 04:47:29'),
(8, 'App\\Models\\User', 5, 'auth_token', '50078f3aeffeca864c9379d32b727114280a37dd804860fda73e8c8563ea3ab8', '[\"*\"]', NULL, NULL, '2026-05-04 04:52:20', '2026-05-04 04:52:20'),
(9, 'App\\Models\\User', 5, 'auth_token', '13be4f6fd593e5b21e3ae029f2ae1e971ba52d1d3563b48b28619c17059410af', '[\"*\"]', NULL, NULL, '2026-05-04 05:00:59', '2026-05-04 05:00:59'),
(10, 'App\\Models\\User', 5, 'auth_token', '14553d0eddf47e2ce5f87dc5d93eed42b40e18b3e825ea2ac2c08b5a249fc1d3', '[\"*\"]', NULL, NULL, '2026-05-04 05:04:41', '2026-05-04 05:04:41'),
(11, 'App\\Models\\User', 5, 'auth_token', '47f071a7400d97ca919a6beb45e5b8d247115ad564d6f681fde6372823d60ea0', '[\"*\"]', NULL, NULL, '2026-05-04 05:22:09', '2026-05-04 05:22:09'),
(12, 'App\\Models\\User', 5, 'auth_token', 'b2f9927f74ba868952b1f626d6d279065d6d099ca9c3b72cd904ff4e23e95958', '[\"*\"]', NULL, NULL, '2026-05-04 05:42:35', '2026-05-04 05:42:35'),
(13, 'App\\Models\\User', 5, 'auth_token', '005613ada90f2b856178b2c3de671a8d64798ae9519491d28eb1325a0e7dcb20', '[\"*\"]', NULL, NULL, '2026-05-04 05:45:52', '2026-05-04 05:45:52'),
(14, 'App\\Models\\User', 5, 'auth_token', '17b283028fcc80b30a83763623e51c2a50204a825f1dd49497f2f83b2cf2155e', '[\"*\"]', NULL, NULL, '2026-05-04 05:51:41', '2026-05-04 05:51:41'),
(15, 'App\\Models\\User', 5, 'auth_token', 'ed3b1b7b2f3966204b9809bc12685aad55e321f74eda608ddec21997aa8eebb0', '[\"*\"]', NULL, NULL, '2026-05-04 06:00:25', '2026-05-04 06:00:25'),
(16, 'App\\Models\\User', 5, 'auth_token', 'a3cb9af8af2fec456f7af19196e9e3a4a1ea70dd55d3dfaa229b49dc9be957b2', '[\"*\"]', NULL, NULL, '2026-05-04 06:18:09', '2026-05-04 06:18:09'),
(17, 'App\\Models\\User', 5, 'auth_token', '87c4828db3719416dd779e7778b051ef49cd016d816db2f11c7e4ce193cd214f', '[\"*\"]', NULL, NULL, '2026-05-04 06:22:54', '2026-05-04 06:22:54'),
(18, 'App\\Models\\User', 5, 'auth_token', '386f91ab7b5323a6a386c5bfd03edd47df3da5de85131baf4978ad870256f6c3', '[\"*\"]', NULL, NULL, '2026-05-04 06:45:45', '2026-05-04 06:45:45'),
(19, 'App\\Models\\User', 5, 'auth_token', '5a35f439bc84576fdc9add99138cbe831b382ec1c64a3c353a4843757f4e0c27', '[\"*\"]', NULL, NULL, '2026-05-05 00:59:00', '2026-05-05 00:59:00'),
(20, 'App\\Models\\User', 3, 'auth_token', 'bd89196b19af3c800865d1618acf3e7eed4ee589ebf609fc3e750e45a6dd0101', '[\"*\"]', '2026-05-08 05:46:42', NULL, '2026-05-08 05:25:12', '2026-05-08 05:46:42'),
(21, 'App\\Models\\User', 5, 'auth_token', 'edc21255a839f48e5ac575dbd5591a894cc178f8871d3cea4a805a36c836ba0d', '[\"*\"]', '2026-05-08 06:32:22', NULL, '2026-05-08 06:10:18', '2026-05-08 06:32:22');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `team_size` int(11) DEFAULT NULL,
  `status` enum('active','on_hold','completed','archived') NOT NULL DEFAULT 'active',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `description`, `start_date`, `end_date`, `team_size`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(9, 'ZenTeams', 'msfmaos jfoasfao njnaosfo ofaosfoahofhahsfhas', '2026-05-05', '2026-05-07', NULL, 'active', 1, '2026-05-05 05:27:09', '2026-05-06 06:27:48'),
(10, 'afassfa', 'foafoano', '2026-05-05', '2026-06-07', NULL, 'active', 1, '2026-05-06 05:00:47', '2026-05-06 06:26:53'),
(11, 'asnfinasofnaon', 'nfonognaognonao foiajifj aj', '2026-05-06', '2026-07-06', NULL, 'active', 1, '2026-05-06 05:06:44', '2026-05-06 05:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `project_attachments`
--

CREATE TABLE `project_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `message_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_attachments`
--

INSERT INTO `project_attachments` (`id`, `project_id`, `message_id`, `user_id`, `uploaded_by`, `filename`, `original_filename`, `file_path`, `file_size`, `mime_type`, `description`, `created_at`, `updated_at`) VALUES
(34, 9, NULL, 1, 1, '1777982177_69f9dae12929e.jpg', 'heiss retractor.jpg', 'project-attachments/9/1777982177_69f9dae12929e.jpg', 47589, 'image/jpeg', NULL, '2026-05-05 06:56:17', '2026-05-05 06:56:17'),
(35, 9, NULL, 1, 1, '1777982201_69f9daf914040.docx', 'Document.docx', 'project-attachments/9/1777982201_69f9daf914040.docx', 12818, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-05 06:56:41', '2026-05-05 06:56:41'),
(36, 9, 119, 1, 1, '1777982807_69f9dd57d291c.jpg', 'heiss retractor.jpg', 'project-attachments/9/1777982807_69f9dd57d291c.jpg', 47589, 'image/jpeg', NULL, '2026-05-05 07:06:47', '2026-05-05 07:06:47'),
(37, 9, 120, 1, 1, '1777982863_69f9dd8fedd2f.docx', 'Document.docx', 'project-attachments/9/1777982863_69f9dd8fedd2f.docx', 12818, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-05 07:07:43', '2026-05-05 07:07:44'),
(38, 9, 121, 1, 1, '1777983145_69f9dea969af1.png', 'cuticle scissors cropped.png', 'project-attachments/9/1777983145_69f9dea969af1.png', 823551, 'image/png', NULL, '2026-05-05 07:12:25', '2026-05-05 07:12:25'),
(39, 9, 159, 1, 1, '1778045767_69fad3474d008.png', 'cuticle scissors cropped.png', 'project-attachments/9/1778045767_69fad3474d008.png', 823551, 'image/png', NULL, '2026-05-06 00:36:07', '2026-05-06 00:36:07'),
(40, 9, 160, 1, 1, '1778045895_69fad3c7ae9da.docx', 'Document.docx', 'project-attachments/9/1778045895_69fad3c7ae9da.docx', 12818, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-06 00:38:15', '2026-05-06 00:38:15'),
(41, 9, 161, 3, 3, '1778045938_69fad3f2c5af3.jpg', 'heiss retractor.jpg', 'project-attachments/9/1778045938_69fad3f2c5af3.jpg', 47589, 'image/jpeg', NULL, '2026-05-06 00:38:58', '2026-05-06 00:38:58'),
(42, 9, 167, 1, 1, '1778067596_69fb288c39c23.docx', 'Document.docx', 'project-attachments/9/1778067596_69fb288c39c23.docx', 12818, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-06 06:39:56', '2026-05-06 06:39:56'),
(43, 9, 168, 1, 1, '1778067643_69fb28bb768eb.docx', 'graphssss.docx', 'project-attachments/9/1778067643_69fb28bb768eb.docx', 213124, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-06 06:40:43', '2026-05-06 06:40:43'),
(44, 9, 169, 1, 1, '1778068458_69fb2beac853b.docx', 'The table and the pie chart depicts the data on the police allowance for the year 2017 and the year 2018 in an area of Britain.docx', 'project-attachments/9/1778068458_69fb2beac853b.docx', 12108, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-06 06:54:18', '2026-05-06 06:54:18'),
(45, 9, 170, 1, 1, '1778068561_69fb2c513c86d.docx', 'Document.docx', 'project-attachments/9/1778068561_69fb2c513c86d.docx', 12818, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', NULL, '2026-05-06 06:56:01', '2026-05-06 06:56:01');

-- --------------------------------------------------------

--
-- Table structure for table `project_team_members`
--

CREATE TABLE `project_team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(50) DEFAULT NULL COMMENT 'Member role in project: developer, designer, etc.',
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_team_members`
--

INSERT INTO `project_team_members` (`id`, `project_id`, `user_id`, `role`, `joined_at`, `added_by`, `created_at`, `updated_at`) VALUES
(23, 11, 1, 'manager', '2026-05-06 05:06:44', 1, '2026-05-06 05:06:44', '2026-05-06 05:06:44'),
(24, 11, 3, 'team_member', '2026-05-06 05:06:44', 1, '2026-05-06 05:06:44', '2026-05-06 05:06:44'),
(25, 9, 1, 'manager', '2026-05-06 06:34:50', 1, '2026-05-06 06:34:50', '2026-05-06 06:34:50'),
(26, 9, 3, 'team_member', '2026-05-06 06:34:50', 1, '2026-05-06 06:34:50', '2026-05-06 06:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `project_updates`
--

CREATE TABLE `project_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_updates`
--

INSERT INTO `project_updates` (`id`, `project_id`, `user_id`, `message`, `created_at`, `updated_at`) VALUES
(77, 9, 1, 'hi', '2026-05-05 06:28:15', '2026-05-05 06:28:15'),
(78, 9, 1, 'absfa', '2026-05-05 06:39:30', '2026-05-05 06:39:30'),
(79, 9, 3, 'hello', '2026-05-05 06:39:54', '2026-05-05 06:39:54'),
(80, 9, 1, 'fas', '2026-05-05 06:42:28', '2026-05-05 06:42:28'),
(81, 9, 3, 'asga', '2026-05-05 06:42:35', '2026-05-05 06:42:35'),
(82, 9, 3, 'asasg', '2026-05-05 06:42:39', '2026-05-05 06:42:39'),
(83, 9, 1, 'sasga', '2026-05-05 06:42:42', '2026-05-05 06:42:42'),
(84, 9, 3, 'fasfa', '2026-05-05 06:42:52', '2026-05-05 06:42:52'),
(85, 9, 1, 'asfa', '2026-05-05 06:42:54', '2026-05-05 06:42:54'),
(86, 9, 3, 'fas', '2026-05-05 06:44:10', '2026-05-05 06:44:10'),
(87, 9, 1, 'faosnfj', '2026-05-05 06:44:14', '2026-05-05 06:44:14'),
(88, 9, 1, 'ionfaos', '2026-05-05 06:44:17', '2026-05-05 06:44:17'),
(89, 9, 3, 'sgaga', '2026-05-05 06:44:22', '2026-05-05 06:44:22'),
(90, 9, 1, 'dgdg', '2026-05-05 06:44:26', '2026-05-05 06:44:26'),
(91, 9, 3, 'hello', '2026-05-05 06:45:49', '2026-05-05 06:45:49'),
(92, 9, 3, 'sfa', '2026-05-05 06:45:53', '2026-05-05 06:45:53'),
(93, 9, 1, 'sfaj', '2026-05-05 06:46:07', '2026-05-05 06:46:07'),
(94, 9, 3, 'fa', '2026-05-05 06:46:11', '2026-05-05 06:46:11'),
(95, 9, 3, 'sfasfa', '2026-05-05 06:46:14', '2026-05-05 06:46:14'),
(96, 9, 1, 'hi', '2026-05-05 06:47:24', '2026-05-05 06:47:24'),
(97, 9, 1, 'ihfoas', '2026-05-05 06:47:34', '2026-05-05 06:47:34'),
(98, 9, 3, 'fja0s', '2026-05-05 06:47:42', '2026-05-05 06:47:42'),
(99, 9, 3, 'safa', '2026-05-05 06:48:45', '2026-05-05 06:48:45'),
(100, 9, 1, 'asfasfa', '2026-05-05 06:48:56', '2026-05-05 06:48:56'),
(101, 9, 1, 'hello', '2026-05-05 06:53:48', '2026-05-05 06:53:48'),
(102, 9, 3, 'how ar eyou', '2026-05-05 06:53:56', '2026-05-05 06:53:56'),
(103, 9, 1, 'sfa', '2026-05-05 06:54:04', '2026-05-05 06:54:04'),
(104, 9, 3, 'sfasfa', '2026-05-05 06:54:07', '2026-05-05 06:54:07'),
(105, 9, 1, 'njsfnas', '2026-05-05 06:54:39', '2026-05-05 06:54:39'),
(106, 9, 1, 'nevermind', '2026-05-05 06:54:44', '2026-05-05 06:54:44'),
(107, 9, 3, 'ahahahha', '2026-05-05 06:54:55', '2026-05-05 06:54:55'),
(108, 9, 1, 'Shared a file: heiss retractor.jpg', '2026-05-05 06:56:21', '2026-05-05 06:56:21'),
(109, 9, 1, 'Shared a file: Document.docx', '2026-05-05 06:56:42', '2026-05-05 06:56:42'),
(110, 9, 1, 'sfasfa', '2026-05-05 06:58:05', '2026-05-05 06:58:05'),
(111, 9, 3, 'sasfasfa', '2026-05-05 06:58:11', '2026-05-05 06:58:11'),
(112, 9, 1, 'nevermind', '2026-05-05 06:58:18', '2026-05-05 06:58:18'),
(113, 9, 3, 'ahkay', '2026-05-05 06:58:27', '2026-05-05 06:58:27'),
(114, 9, 3, 'sfaf', '2026-05-05 06:58:31', '2026-05-05 06:58:31'),
(115, 9, 3, 'sgsaon', '2026-05-05 06:58:33', '2026-05-05 06:58:33'),
(116, 9, 3, 'nasiubibgai', '2026-05-05 06:58:34', '2026-05-05 06:58:34'),
(117, 9, 3, 'isfbai', '2026-05-05 06:58:36', '2026-05-05 06:58:36'),
(118, 9, 1, 'fasfa', '2026-05-05 07:03:48', '2026-05-05 07:03:48'),
(119, 9, 1, 'Shared a file: heiss retractor.jpg', '2026-05-05 07:06:47', '2026-05-05 07:06:47'),
(120, 9, 1, 'Shared a file: Document.docx', '2026-05-05 07:07:43', '2026-05-05 07:07:43'),
(121, 9, 1, 'Shared a file: cuticle scissors cropped.png', '2026-05-05 07:12:25', '2026-05-05 07:12:25'),
(122, 9, 1, 'nah man', '2026-05-05 07:24:57', '2026-05-05 07:24:57'),
(123, 9, 1, 'hsafas', '2026-05-05 07:33:50', '2026-05-05 07:33:50'),
(124, 9, 3, 'sfa', '2026-05-05 07:35:04', '2026-05-05 07:35:04'),
(125, 9, 1, 'ok', '2026-05-05 07:35:24', '2026-05-05 07:35:24'),
(126, 9, 3, 'nah', '2026-05-05 07:35:30', '2026-05-05 07:35:30'),
(127, 9, 1, 'fasfa', '2026-05-05 07:46:39', '2026-05-05 07:46:39'),
(128, 9, 3, 'fsaf', '2026-05-05 07:49:21', '2026-05-05 07:49:21'),
(129, 9, 3, 'a fsa s', '2026-05-05 07:50:17', '2026-05-05 07:50:17'),
(130, 9, 3, 'sfas', '2026-05-05 23:34:40', '2026-05-05 23:34:40'),
(131, 9, 3, 'hv', '2026-05-05 23:36:39', '2026-05-05 23:36:39'),
(132, 9, 3, 'fdf', '2026-05-05 23:37:59', '2026-05-05 23:37:59'),
(133, 9, 3, 'safasfa', '2026-05-05 23:39:12', '2026-05-05 23:39:12'),
(134, 9, 3, 'asfasf', '2026-05-05 23:40:41', '2026-05-05 23:40:41'),
(135, 9, 3, 'safanfai', '2026-05-05 23:41:08', '2026-05-05 23:41:08'),
(136, 9, 3, 'asnofnaofoaisn', '2026-05-05 23:43:51', '2026-05-05 23:43:51'),
(137, 9, 3, 'sfafas', '2026-05-05 23:45:52', '2026-05-05 23:45:52'),
(138, 9, 3, 'asnfnasuf', '2026-05-05 23:55:29', '2026-05-05 23:55:29'),
(139, 9, 3, 'sasf', '2026-05-05 23:57:55', '2026-05-05 23:57:55'),
(140, 9, 3, 'wfioasfo', '2026-05-05 23:59:42', '2026-05-05 23:59:42'),
(141, 9, 1, 'gdga', '2026-05-06 00:00:03', '2026-05-06 00:00:03'),
(142, 9, 1, 'sfsaonf', '2026-05-06 00:00:09', '2026-05-06 00:00:09'),
(143, 9, 1, 'asfas', '2026-05-06 00:00:31', '2026-05-06 00:00:31'),
(144, 9, 3, 'asfasf', '2026-05-06 00:05:21', '2026-05-06 00:05:21'),
(145, 9, 3, 'sfas', '2026-05-06 00:05:34', '2026-05-06 00:05:34'),
(146, 9, 3, 'bbob', '2026-05-06 00:06:02', '2026-05-06 00:06:02'),
(147, 9, 1, 'nsfubasuf', '2026-05-06 00:07:41', '2026-05-06 00:07:41'),
(148, 9, 3, 'asfsa', '2026-05-06 00:10:47', '2026-05-06 00:10:47'),
(149, 9, 1, 'sfvxzv', '2026-05-06 00:14:32', '2026-05-06 00:14:32'),
(150, 9, 1, 'asfafa', '2026-05-06 00:17:03', '2026-05-06 00:17:03'),
(151, 9, 1, 'safaa', '2026-05-06 00:21:40', '2026-05-06 00:21:40'),
(152, 9, 3, 'nkssnfan', '2026-05-06 00:21:47', '2026-05-06 00:21:47'),
(153, 9, 3, 'sfasfa', '2026-05-06 00:23:16', '2026-05-06 00:23:16'),
(154, 9, 3, 'SFASFA', '2026-05-06 00:24:45', '2026-05-06 00:24:45'),
(155, 9, 3, 'SFASFA', '2026-05-06 00:25:25', '2026-05-06 00:25:25'),
(156, 9, 1, 'ASFSAFA', '2026-05-06 00:26:46', '2026-05-06 00:26:46'),
(157, 9, 3, 'jnn', '2026-05-06 00:28:08', '2026-05-06 00:28:08'),
(158, 9, 3, 'sfasfa', '2026-05-06 00:35:35', '2026-05-06 00:35:35'),
(159, 9, 1, 'Shared a file: cuticle scissors cropped.png', '2026-05-06 00:36:07', '2026-05-06 00:36:07'),
(160, 9, 1, 'Shared a file: Document.docx', '2026-05-06 00:38:15', '2026-05-06 00:38:15'),
(161, 9, 3, 'Shared a file: heiss retractor.jpg', '2026-05-06 00:38:58', '2026-05-06 00:38:58'),
(162, 9, 1, 'nofan', '2026-05-06 01:28:24', '2026-05-06 01:28:24'),
(163, 9, 3, 'msfnaosfn', '2026-05-06 01:30:05', '2026-05-06 01:30:05'),
(164, 9, 1, 'fsafa', '2026-05-06 06:24:52', '2026-05-06 06:24:52'),
(165, 9, 1, 'sfas', '2026-05-06 06:24:58', '2026-05-06 06:24:58'),
(166, 9, 1, 'nsoinfsnaof', '2026-05-06 06:25:01', '2026-05-06 06:25:01'),
(167, 9, 1, 'Shared a file: Document.docx', '2026-05-06 06:39:56', '2026-05-06 06:39:56'),
(168, 9, 1, 'Shared a file: graphssss.docx', '2026-05-06 06:40:43', '2026-05-06 06:40:43'),
(169, 9, 1, 'Shared a file: The table and the pie chart depicts the data on the police allowance for the year 2017 and the year 2018 in an area of Britain.docx', '2026-05-06 06:54:18', '2026-05-06 06:54:18'),
(170, 9, 1, 'Shared a file: Document.docx', '2026-05-06 06:56:01', '2026-05-06 06:56:01'),
(171, 9, 3, 'safa', '2026-05-06 07:22:39', '2026-05-06 07:22:39'),
(172, 9, 3, 'bsjfbsab', '2026-05-06 07:22:42', '2026-05-06 07:22:42'),
(173, 9, 3, 'pksnpsa', '2026-05-07 07:20:37', '2026-05-07 07:20:37'),
(174, 9, 1, 'fsafas', '2026-05-08 01:12:12', '2026-05-08 01:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('UpJxhVgxb29Cw5hFctH5L0IfLFQZiTbQ0loo6pea', 17, '192.168.18.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidmJKTmM4ZllQTWxDaUpYd1FhRXhWVTd1UkJJTzBQYmZTTUJjWVFkTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xOTIuMTY4LjE4LjU3OjgwMDAvYWRtaW4vc2V0dGluZyI7czo1OiJyb3V0ZSI7czoxMzoiYWRtaW4uc2V0dGluZyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE3O30=', 1778482927);

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `key`, `value`, `description`, `created_at`, `updated_at`) VALUES
(1, 'org_name', 'ZenTeams', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(2, 'address', 'City Square, R-7 Office Khadim Ali Rd, Sialkot', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(3, 'phone', '+92 300 0000000', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(4, 'email', 'info@zenteams.com', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(5, 'shift_start', '09:15', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(6, 'shift_end', '18:00', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(7, 'working_days', 'Mon,Tue,Wed,Thu,Fri,Sat', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(8, 'office_lat', '32.4945', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(9, 'office_lng', '74.5229', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58'),
(10, 'office_radius', '50', NULL, '2026-05-11 01:58:58', '2026-05-11 01:58:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','hr','manager','employee','candidate') NOT NULL DEFAULT 'candidate',
  `status` enum('active','inactive','pending_verification') NOT NULL DEFAULT 'pending_verification',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `status`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Subhan Shahid', 'subhanshahid839@gmail.com', '03352181666', '$2y$12$D2Mp8Ak.7cc/kbpKik58OOm7OztxyZeaHFvgtHfE2X03fWMfPirBu', 'manager', 'active', '2026-04-25 00:30:09', NULL, '2026-04-25 00:30:09', '2026-04-25 00:54:00'),
(2, 'Amjad', 'subhan.shahid.4567@gmail.com', '03347163786', '$2y$12$/F2UOMl7ZMZZVZyHY8551eljo92xf5uo0KC83PS78CH5ok3dAUK1e', 'hr', 'active', '2026-04-25 00:30:53', NULL, '2026-04-25 00:30:53', '2026-04-25 00:30:53'),
(3, 'Ahmad', 'droxdot@gmail.com', '03352181662', '$2y$12$GdGtnu/j3LTx.ytKsGh2cuJhinlLve2utDetsTjo14tsGR6dp0e5i', 'employee', 'active', '2026-04-25 01:29:05', NULL, '2026-04-25 01:29:05', '2026-04-25 01:37:18'),
(5, 'Atif', 'atifjaanjaan66@gmail.com', '03347163782', '$2y$12$WMUaWZzR8VRiMZunwiXWyemN9xU2HrhI1f9t1NetDpkNOUnnEMxoC', 'manager', 'active', '2026-04-28 02:37:34', NULL, '2026-04-28 02:37:34', '2026-05-08 05:01:53'),
(17, 'Admin', 'zenteams.admin@gmail.com', '03347163239', '$2y$12$4ecgjDAHr.FbKS2.01N1p.OrHW424NN1CKRbKPwkW7kBNLeuXtFXW', 'admin', 'active', '2026-05-02 06:09:17', NULL, '2026-05-02 06:09:17', '2026-05-02 06:09:17'),
(18, 'Abdullah', '21101011-017@uskt.edu.pk', '55475076861', '$2y$12$I/Z94TCpWc2ziHYKk104VO4Beyi3WCKUSRWbx6/Gw2wbpmCs6WBE6', 'employee', 'active', '2026-05-05 00:22:01', NULL, '2026-05-05 00:22:01', '2026-05-08 04:53:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apply_clicks`
--
ALTER TABLE `apply_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `apply_clicks_user_id_foreign` (`user_id`),
  ADD KEY `apply_clicks_job_id_clicked_at_index` (`job_id`,`clicked_at`),
  ADD KEY `apply_clicks_source_clicked_at_index` (`source`,`clicked_at`),
  ADD KEY `apply_clicks_tracking_id_index` (`tracking_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_user_id_date_unique` (`user_id`,`date`),
  ADD KEY `attendance_user_id_index` (`user_id`),
  ADD KEY `attendance_date_index` (`date`),
  ADD KEY `attendance_attendance_type_index` (`attendance_type`),
  ADD KEY `attendance_user_id_date_index` (`user_id`,`date`),
  ADD KEY `attendance_date_attendance_type_index` (`date`,`attendance_type`),
  ADD KEY `attendance_user_id_month_index` (`user_id`,`month`),
  ADD KEY `attendance_verified_by_index` (`verified_by`);

--
-- Indexes for table `attendance_corrections`
--
ALTER TABLE `attendance_corrections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_corrections_user_id_index` (`user_id`),
  ADD KEY `attendance_corrections_status_index` (`status`),
  ADD KEY `attendance_corrections_attendance_id_index` (`attendance_id`),
  ADD KEY `attendance_corrections_user_id_status_index` (`user_id`,`status`),
  ADD KEY `attendance_corrections_request_date_status_index` (`request_date`,`status`),
  ADD KEY `attendance_corrections_approved_by_index` (`approved_by`),
  ADD KEY `attendance_corrections_rejected_by_index` (`rejected_by`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  ADD KEY `audit_logs_action_created_at_index` (`action`,`created_at`),
  ADD KEY `audit_logs_user_id_index` (`user_id`),
  ADD KEY `audit_logs_created_at_index` (`created_at`),
  ADD KEY `audit_logs_user_id_action_index` (`user_id`,`action`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `candidate_profiles`
--
ALTER TABLE `candidate_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `candidate_profiles_user_id_unique` (`user_id`),
  ADD KEY `candidate_profiles_user_id_index` (`user_id`),
  ADD KEY `candidate_profiles_cnic_index` (`cnic`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `departments_department_code_unique` (`department_code`),
  ADD KEY `departments_department_name_index` (`department_name`),
  ADD KEY `departments_department_code_index` (`department_code`);

--
-- Indexes for table `employee_profiles`
--
ALTER TABLE `employee_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_profiles_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `employee_profiles_employee_id_unique` (`employee_id`),
  ADD KEY `employee_profiles_manager_id_index` (`manager_id`),
  ADD KEY `employee_profiles_department_index` (`department`),
  ADD KEY `employee_profiles_hire_date_index` (`hire_date`),
  ADD KEY `employee_profiles_employee_id_index` (`employee_id`),
  ADD KEY `employee_profiles_department_hire_date_index` (`department`,`hire_date`),
  ADD KEY `employee_profiles_cnic_index` (`cnic`);

--
-- Indexes for table `geo_fences`
--
ALTER TABLE `geo_fences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interviews_job_application_id_index` (`job_application_id`),
  ADD KEY `interviews_scheduled_at_index` (`scheduled_at`),
  ADD KEY `interviews_status_scheduled_at_index` (`status`,`scheduled_at`),
  ADD KEY `interviews_outcome_status_index` (`outcome`,`status`),
  ADD KEY `interviews_interview_type_index` (`interview_type`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_applications_candidate_id_job_position_id_unique` (`candidate_id`,`job_position_id`),
  ADD KEY `job_applications_candidate_id_index` (`candidate_id`),
  ADD KEY `job_applications_job_position_id_index` (`job_position_id`),
  ADD KEY `job_applications_status_index` (`status`),
  ADD KEY `job_applications_status_applied_at_index` (`status`,`applied_at`),
  ADD KEY `job_applications_job_position_id_status_index` (`job_position_id`,`status`),
  ADD KEY `job_applications_applied_at_index` (`applied_at`);

--
-- Indexes for table `job_apply_clicks`
--
ALTER TABLE `job_apply_clicks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_positions`
--
ALTER TABLE `job_positions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_positions_status_index` (`status`),
  ADD KEY `job_positions_department_index` (`department`),
  ADD KEY `job_positions_employment_type_index` (`employment_type`),
  ADD KEY `job_positions_posted_by_index` (`posted_by`),
  ADD KEY `job_positions_status_department_index` (`status`,`department`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leave_requests_user_id_index` (`user_id`),
  ADD KEY `leave_requests_status_index` (`status`),
  ADD KEY `leave_requests_leave_type_id_index` (`leave_type_id`),
  ADD KEY `leave_requests_start_date_index` (`start_date`),
  ADD KEY `leave_requests_user_id_status_index` (`user_id`,`status`),
  ADD KEY `leave_requests_user_id_leave_type_id_status_index` (`user_id`,`leave_type_id`,`status`),
  ADD KEY `leave_requests_start_date_end_date_index` (`start_date`,`end_date`),
  ADD KEY `leave_requests_approved_by_index` (`approved_by`),
  ADD KEY `leave_requests_rejected_by_index` (`rejected_by`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leave_types_name_unique` (`name`),
  ADD UNIQUE KEY `leave_types_code_unique` (`code`),
  ADD KEY `leave_types_code_index` (`code`),
  ADD KEY `leave_types_is_active_index` (`is_active`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_index` (`user_id`),
  ADD KEY `notifications_read_at_index` (`read_at`),
  ADD KEY `notifications_is_read_index` (`is_read`),
  ADD KEY `notifications_created_at_index` (`created_at`),
  ADD KEY `notifications_user_id_is_read_index` (`user_id`,`is_read`),
  ADD KEY `notifications_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `notifications_type_index` (`type`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offers_job_application_id_index` (`job_application_id`),
  ADD KEY `offers_candidate_id_index` (`candidate_id`),
  ADD KEY `offers_created_by_index` (`created_by`),
  ADD KEY `offers_status_index` (`status`),
  ADD KEY `offers_status_valid_until_index` (`status`,`valid_until`),
  ADD KEY `offers_join_date_index` (`join_date`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_created_by_index` (`created_by`),
  ADD KEY `projects_status_index` (`status`),
  ADD KEY `projects_status_start_date_index` (`status`,`start_date`),
  ADD KEY `projects_start_date_index` (`start_date`),
  ADD KEY `projects_end_date_index` (`end_date`);

--
-- Indexes for table `project_attachments`
--
ALTER TABLE `project_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_attachments_project_id_foreign` (`project_id`),
  ADD KEY `project_attachments_user_id_foreign` (`user_id`),
  ADD KEY `project_attachments_uploaded_by_foreign` (`uploaded_by`),
  ADD KEY `project_attachments_message_id_index` (`message_id`);

--
-- Indexes for table `project_team_members`
--
ALTER TABLE `project_team_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_team_members_project_id_user_id_unique` (`project_id`,`user_id`),
  ADD KEY `project_team_members_project_id_index` (`project_id`),
  ADD KEY `project_team_members_user_id_index` (`user_id`),
  ADD KEY `project_team_members_added_by_index` (`added_by`);

--
-- Indexes for table `project_updates`
--
ALTER TABLE `project_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_updates_project_id_index` (`project_id`),
  ADD KEY `project_updates_user_id_index` (`user_id`),
  ADD KEY `project_updates_created_at_index` (`created_at`),
  ADD KEY `project_updates_project_id_created_at_index` (`project_id`,`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_foreign` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `system_settings_key_unique` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_status_index` (`status`),
  ADD KEY `users_email_index` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apply_clicks`
--
ALTER TABLE `apply_clicks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `attendance_corrections`
--
ALTER TABLE `attendance_corrections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `candidate_profiles`
--
ALTER TABLE `candidate_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employee_profiles`
--
ALTER TABLE `employee_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `geo_fences`
--
ALTER TABLE `geo_fences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job_apply_clicks`
--
ALTER TABLE `job_apply_clicks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_positions`
--
ALTER TABLE `job_positions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `project_attachments`
--
ALTER TABLE `project_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `project_team_members`
--
ALTER TABLE `project_team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `project_updates`
--
ALTER TABLE `project_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `apply_clicks`
--
ALTER TABLE `apply_clicks`
  ADD CONSTRAINT `apply_clicks_job_id_foreign` FOREIGN KEY (`job_id`) REFERENCES `job_positions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `apply_clicks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance_corrections`
--
ALTER TABLE `attendance_corrections`
  ADD CONSTRAINT `attendance_corrections_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_corrections_attendance_id_foreign` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_corrections_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_corrections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `candidate_profiles`
--
ALTER TABLE `candidate_profiles`
  ADD CONSTRAINT `candidate_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `employee_profiles`
--
ALTER TABLE `employee_profiles`
  ADD CONSTRAINT `employee_profiles_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employee_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interviews`
--
ALTER TABLE `interviews`
  ADD CONSTRAINT `interviews_job_application_id_foreign` FOREIGN KEY (`job_application_id`) REFERENCES `job_applications` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_applications_job_position_id_foreign` FOREIGN KEY (`job_position_id`) REFERENCES `job_positions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_positions`
--
ALTER TABLE `job_positions`
  ADD CONSTRAINT `job_positions_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `leave_requests_leave_type_id_foreign` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`),
  ADD CONSTRAINT `leave_requests_rejected_by_foreign` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `leave_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offers_job_application_id_foreign` FOREIGN KEY (`job_application_id`) REFERENCES `job_applications` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_attachments`
--
ALTER TABLE `project_attachments`
  ADD CONSTRAINT `project_attachments_message_id_foreign` FOREIGN KEY (`message_id`) REFERENCES `project_updates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_attachments_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_attachments_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_attachments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_team_members`
--
ALTER TABLE `project_team_members`
  ADD CONSTRAINT `project_team_members_added_by_foreign` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_team_members_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_team_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_updates`
--
ALTER TABLE `project_updates`
  ADD CONSTRAINT `project_updates_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_updates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
