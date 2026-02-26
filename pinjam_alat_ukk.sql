-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 09:13 AM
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
-- Database: `pinjam_alat_ukk`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(3, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:26:34', '2026-02-24 20:26:34'),
(4, 2, 'create', 'user', 'Created user: llll', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:36:42', '2026-02-24 20:36:42'),
(5, 2, 'update', 'user', 'Updated user: lllllll', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:37:08', '2026-02-24 20:37:08'),
(6, 2, 'update', 'user', 'Updated user: lllllllAAAA', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:37:16', '2026-02-24 20:37:16'),
(7, 2, 'delete', 'user', 'Deleted user: lllllllAAAA', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:37:26', '2026-02-24 20:37:26'),
(8, 2, 'create', 'kategori', 'Created category: Motor Tipe 1', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:37:54', '2026-02-24 20:37:54'),
(9, 2, 'update', 'kategori', 'Updated category: Motor Tipe 12', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:38:03', '2026-02-24 20:38:03'),
(10, 2, 'delete', 'kategori', 'Deleted category: Motor Tipe 12', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:38:06', '2026-02-24 20:38:06'),
(11, 2, 'create', 'alat_motor', 'Created tool: toolkit 78', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:42:23', '2026-02-24 20:42:23'),
(12, 2, 'delete', 'alat_motor', 'Deleted tool: Toolkit Set', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:44:02', '2026-02-24 20:44:02'),
(13, 2, 'create', 'peminjaman', 'Created borrowing: PJ202602257XQW', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:49:20', '2026-02-24 20:49:20'),
(14, 2, 'create', 'peminjaman', 'Created borrowing: PJ20260225DRSG', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:53:37', '2026-02-24 20:53:37'),
(15, 2, 'create', 'peminjaman', 'Created borrowing: PJ20260225E3S8', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:55:45', '2026-02-24 20:55:45'),
(16, 2, 'create', 'peminjaman', 'Created borrowing: PJ202602251WQZ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 20:56:53', '2026-02-24 20:56:53'),
(17, 2, 'approve', 'peminjaman', 'Approved borrowing: PJ202602251WQZ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:07:20', '2026-02-24 21:07:20'),
(18, 2, 'reject', 'peminjaman', 'Rejected borrowing: PJ20260225E3S8', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:07:30', '2026-02-24 21:07:30'),
(19, 2, 'approve', 'peminjaman', 'Approved borrowing: PJ20260225DRSG', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:07:51', '2026-02-24 21:07:51'),
(20, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:23:37', '2026-02-24 21:23:37'),
(21, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:24:07', '2026-02-24 21:24:07'),
(22, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:24:14', '2026-02-24 21:24:14'),
(23, 4, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:32:04', '2026-02-24 21:32:04'),
(24, 4, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:47:09', '2026-02-24 21:47:09'),
(25, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:47:24', '2026-02-24 21:47:24'),
(26, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:56:25', '2026-02-24 21:56:25'),
(27, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:04:02', '2026-02-24 23:04:02'),
(28, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:08:38', '2026-02-25 00:08:38'),
(29, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:20:19', '2026-02-25 00:20:19'),
(30, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:26:08', '2026-02-25 00:26:08'),
(31, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:32:10', '2026-02-25 00:32:10'),
(32, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:40:24', '2026-02-25 00:40:24'),
(33, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:04:38', '2026-02-25 18:04:38'),
(34, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:30:29', '2026-02-25 18:30:29'),
(35, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:30:38', '2026-02-25 18:30:38'),
(36, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:34:38', '2026-02-25 18:34:38'),
(37, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:34:54', '2026-02-25 18:34:54'),
(38, 2, 'approve', 'peminjaman', 'Approved borrowing: PJ202602257XQW', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:59:41', '2026-02-25 18:59:41'),
(39, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:23:03', '2026-02-25 19:23:03'),
(40, 4, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:23:22', '2026-02-25 19:23:22'),
(41, 4, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:24:03', '2026-02-25 19:24:03'),
(42, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:24:12', '2026-02-25 19:24:12'),
(43, 2, 'mark_borrowed', 'peminjaman', 'Marked as borrowed: PJ202602251WQZ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:43:13', '2026-02-25 19:43:13'),
(44, 2, 'return', 'pengembalian', 'Processed return for PJ202602251WQZ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:43:43', '2026-02-25 19:43:43'),
(45, 2, 'update', 'pengembalian', 'Updated return for PJ202602251WQZ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:45:53', '2026-02-25 19:45:53'),
(46, 2, 'update', 'pengembalian', 'Updated return for PJ202602251WQZ', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:45:58', '2026-02-25 19:45:58'),
(47, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:49:44', '2026-02-25 19:49:44'),
(48, 3, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 19:49:54', '2026-02-25 19:49:54'),
(49, 3, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:02:59', '2026-02-25 20:02:59'),
(50, 4, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:03:12', '2026-02-25 20:03:12'),
(51, 4, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:03:32', '2026-02-25 20:03:32'),
(52, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:03:44', '2026-02-25 20:03:44'),
(53, 2, 'mark_borrowed', 'peminjaman', 'Marked as borrowed: PJ20260225DRSG', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:03:53', '2026-02-25 20:03:53'),
(54, 2, 'mark_borrowed', 'peminjaman', 'Marked as borrowed: PJ202602257XQW', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:04:16', '2026-02-25 20:04:16'),
(55, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:04:17', '2026-02-25 20:04:17'),
(56, 4, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:04:26', '2026-02-25 20:04:26'),
(57, 4, 'request_return', 'pengembalian', 'Requested return for PJ20260225DRSG', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:05:11', '2026-02-25 20:05:11'),
(58, 4, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:05:22', '2026-02-25 20:05:22'),
(59, 3, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:05:37', '2026-02-25 20:05:37'),
(60, 3, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:06:21', '2026-02-25 20:06:21'),
(61, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:06:32', '2026-02-25 20:06:32'),
(62, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:10:12', '2026-02-25 20:10:12'),
(63, 3, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 20:11:04', '2026-02-25 20:11:04'),
(64, 3, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 21:24:20', '2026-02-25 21:24:20'),
(65, 2, 'login', 'auth', 'User logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 21:25:25', '2026-02-25 21:25:25'),
(66, 2, 'logout', 'auth', 'User logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 21:38:04', '2026-02-25 21:38:04'),
(67, 4, 'create', 'peminjaman', 'Created borrowing request: PJ20260226CBZ7', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 22:29:11', '2026-02-25 22:29:11'),
(68, 6, 'create', 'peminjaman', 'Created borrowing request: PJ20260226MCOB', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 23:51:29', '2026-02-25 23:51:29'),
(69, 2, 'create', 'alat_motor', 'Created tool: hondabeat', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 00:26:56', '2026-02-26 00:26:56'),
(70, 4, 'create', 'peminjaman', 'Created borrowing request: PJ20260226S9KP', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 00:44:30', '2026-02-26 00:44:30');

-- --------------------------------------------------------

--
-- Table structure for table `alat_motors`
--

CREATE TABLE `alat_motors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 1,
  `available` int(11) NOT NULL DEFAULT 1,
  `daily_rate` decimal(10,2) NOT NULL,
  `late_fee_per_day` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','maintenance','unavailable') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alat_motors`
--

INSERT INTO `alat_motors` (`id`, `name`, `code`, `kategori_id`, `description`, `stock`, `available`, `daily_rate`, `late_fee_per_day`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Mesin Honda Beat', 'MB001', 1, 'Mesin Honda Beat original', 3, 3, 50000.00, 10000.00, NULL, 'maintenance', '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(2, 'Mesin Yamaha Mio', 'MY001', 1, 'Mesin Yamaha Mio original', 2, 2, 45000.00, 10000.00, NULL, 'available', '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(3, 'Set Body Beat', 'SBD001', 2, 'Full body set Honda Beat', 5, 0, 25000.00, 5000.00, NULL, 'available', '2026-02-24 20:07:35', '2026-02-25 20:04:16'),
(5, 'toolkit 78', 'T7182', 3, 'toolkit', 10, 10, 24000.00, 10000.00, 'alat-motors/WA1drEzP1YF8hTEnvfBsi4Wtw7OZ7xTsEWmUbxje.jpg', 'available', '2026-02-24 20:42:23', '2026-02-24 20:42:23'),
(6, 'hondabeat', 'H001a1', 1, 'tool', 20, 20, 13000.00, 1000.00, NULL, 'available', '2026-02-26 00:26:56', '2026-02-26 00:26:56');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `name`, `description`, `code`, `created_at`, `updated_at`) VALUES
(1, 'Mesin', 'Berbagai macam mesin motor', 'MES', '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(2, 'Body Parts', 'Sparepart body motor', 'BDY', '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(3, 'Tools', 'Alat-alat perkakas', 'TLS', '2026-02-24 20:07:35', '2026-02-24 20:07:35');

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
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '2024_02_25_000001_create_kategoris_table', 1),
(4, '2024_02_25_000002_create_alat_motors_table', 1),
(5, '2024_02_25_000003_create_peminjamen_table', 1),
(6, '2024_02_25_000004_create_activity_logs_table', 1),
(7, '2024_02_25_000005_create_pengembalians_table', 2),
(8, '2026_02_26_021506_remove_condition_and_damage_fee_from_pengembalians_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjamen`
--

CREATE TABLE `peminjamen` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `alat_motor_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `status` enum('pending','approved','borrowed','returned','rejected') NOT NULL DEFAULT 'pending',
  `total_cost` decimal(10,2) NOT NULL,
  `late_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_payment` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjamen`
--

INSERT INTO `peminjamen` (`id`, `code`, `user_id`, `alat_motor_id`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_pengembalian`, `status`, `total_cost`, `late_fee`, `total_payment`, `notes`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 'PJ202602257XQW', 4, 3, '2026-02-26', '2026-02-27', NULL, 'borrowed', 75000.00, 0.00, 0.00, 'ok', 2, '2026-02-25 18:59:41', '2026-02-24 20:49:20', '2026-02-25 20:04:16'),
(2, 'PJ20260225DRSG', 4, 3, '2026-02-26', '2026-02-28', NULL, 'borrowed', 100000.00, 0.00, 0.00, 'AAAAA', 2, '2026-02-24 21:07:51', '2026-02-24 20:53:37', '2026-02-25 20:03:53'),
(3, 'PJ20260225E3S8', 4, 2, '2026-02-25', '2026-02-26', NULL, 'rejected', 90000.00, 0.00, 0.00, 'a', NULL, NULL, '2026-02-24 20:55:45', '2026-02-24 21:07:30'),
(4, 'PJ202602251WQZ', 4, 3, '2026-02-26', '2026-02-27', '2026-03-06', 'returned', 50000.00, 35000.00, 85000.00, 'a', 2, '2026-02-24 21:07:20', '2026-02-24 20:56:53', '2026-02-25 19:43:43'),
(5, 'PJ20260226CBZ7', 4, 5, '2026-02-26', '2026-02-27', NULL, 'pending', 48000.00, 0.00, 0.00, 'ccc', NULL, NULL, '2026-02-25 22:29:11', '2026-02-25 22:29:11'),
(6, 'PJ20260226MCOB', 6, 5, '2026-02-26', '2026-02-28', NULL, 'pending', 72000.00, 0.00, 0.00, 'qqqqq', NULL, NULL, '2026-02-25 23:51:29', '2026-02-25 23:51:29'),
(7, 'PJ20260226S9KP', 4, 6, '2026-02-26', '2026-02-28', NULL, 'pending', 39000.00, 0.00, 0.00, 'a', NULL, NULL, '2026-02-26 00:44:30', '2026-02-26 00:44:30');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalians`
--

CREATE TABLE `pengembalians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pengembalian` date NOT NULL,
  `late_days` int(11) NOT NULL DEFAULT 0,
  `late_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_payment` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `processed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengembalians`
--

INSERT INTO `pengembalians` (`id`, `peminjaman_id`, `tanggal_pengembalian`, `late_days`, `late_fee`, `total_payment`, `notes`, `processed_by`, `created_at`, `updated_at`) VALUES
(1, 4, '2026-03-06', 7, 35000.00, 85000.00, 'aa', 2, '2026-02-25 19:43:43', '2026-02-25 19:45:58'),
(2, 2, '2026-02-26', 0, 0.00, 100000.00, 'a', NULL, '2026-02-25 20:05:11', '2026-02-25 20:05:11');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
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
('f6HNzObb8dNrZV3iA8UlyppsiL6yUPcCbKzn0Bw2', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS243RG5ud2hFdjdPRUNNdDE4aENEajZIVWk1TW9aSTBUT1ppSkRsZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9', 1772083030),
('iCwXuJayXCzQV40p8talbrDHn3KgV0LcXytiK9X8', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMnhadGZYS1dQMHd0T0NWN2o4OFg3dGR3cDNCYUcwSDdBYkI3OWZrZCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZW1pbmphbS9hbGF0LW1vdG9ycy8yIjtzOjU6InJvdXRlIjtzOjI1OiJwZW1pbmphbS5hbGF0LW1vdG9ycy5zaG93Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9', 1772092929),
('z8oktfd2FDx0zQvAad7ooLJVeggfjiJjdejOalS7', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTTR3NWtvM2tMeW5RbUpQQWdya1Z6QzJHbzdKNzhwWHY2UEZFbUxSWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7fQ==', 1772081459);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') NOT NULL DEFAULT 'peminjam',
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin User', 'admin@example.com', '$2y$12$ucQxheoUxgX9R5n8hWABk.eQEJKN3BTMeT8xAyNhos4lSVcNItlSS', 'admin', '081234567890', 'Jakarta, Indonesia', NULL, '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(3, 'Petugas User', 'petugas@example.com', '$2y$12$aQhRy1eI81UJPHOZarcE3.hd6JNhGfHs4l0K9jyH7yDT9ana7IS1y', 'petugas', '081234567891', 'Bandung, Indonesia', NULL, '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(4, 'Peminjam User', 'peminjam@example.com', '$2y$12$3WFw1ArZsfCoK6Yh/akRt.33FiEEj.Uf6.m5RvqxeVhqfAF/3d3QG', 'peminjam', '081234567892', 'Surabaya, Indonesia', NULL, '2026-02-24 20:07:35', '2026-02-24 20:07:35'),
(6, 'chelsica', 'chelsica@gmail.com', '$2y$12$6u0yji7CRl0T4xBSmdvUg.5z/uNUn.9YYBM5xYNjMy0GZvWSM/PE6', 'peminjam', '0199192', 'batam', NULL, '2026-02-25 23:45:44', '2026-02-25 23:45:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `alat_motors`
--
ALTER TABLE `alat_motors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alat_motors_code_unique` (`code`),
  ADD KEY `alat_motors_kategori_id_foreign` (`kategori_id`);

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
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategoris_code_unique` (`code`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `peminjamen`
--
ALTER TABLE `peminjamen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjamen_code_unique` (`code`),
  ADD KEY `peminjamen_user_id_foreign` (`user_id`),
  ADD KEY `peminjamen_alat_motor_id_foreign` (`alat_motor_id`),
  ADD KEY `peminjamen_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `pengembalians`
--
ALTER TABLE `pengembalians`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengembalians_peminjaman_id_foreign` (`peminjaman_id`),
  ADD KEY `pengembalians_processed_by_foreign` (`processed_by`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `alat_motors`
--
ALTER TABLE `alat_motors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjamen`
--
ALTER TABLE `peminjamen`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengembalians`
--
ALTER TABLE `pengembalians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `alat_motors`
--
ALTER TABLE `alat_motors`
  ADD CONSTRAINT `alat_motors_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`);

--
-- Constraints for table `peminjamen`
--
ALTER TABLE `peminjamen`
  ADD CONSTRAINT `peminjamen_alat_motor_id_foreign` FOREIGN KEY (`alat_motor_id`) REFERENCES `alat_motors` (`id`),
  ADD CONSTRAINT `peminjamen_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `peminjamen_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `pengembalians`
--
ALTER TABLE `pengembalians`
  ADD CONSTRAINT `pengembalians_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjamen` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengembalians_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
