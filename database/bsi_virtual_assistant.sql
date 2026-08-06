-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 06, 2026 at 10:40 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bsi_virtual_assistant`
--

-- --------------------------------------------------------

--
-- Table structure for table `active_sessions`
--

CREATE TABLE `active_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'waiting',
  `last_heartbeat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `active_sessions`
--

INSERT INTO `active_sessions` (`id`, `user_id`, `status`, `last_heartbeat`, `created_at`, `updated_at`) VALUES
(10, 4, 'active', '2026-08-04 01:57:17', '2026-08-04 01:51:10', '2026-08-04 01:57:17');

-- --------------------------------------------------------

--
-- Table structure for table `chat_usages`
--

CREATE TABLE `chat_usages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `usage_date` date NOT NULL,
  `count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_usages`
--

INSERT INTO `chat_usages` (`id`, `user_id`, `usage_date`, `count`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-07-16', 5, '2026-07-15 17:56:48', '2026-07-15 21:18:54'),
(2, 1, '2026-07-17', 0, '2026-07-17 04:26:49', '2026-07-17 04:26:49'),
(3, 1, '2026-07-18', 0, '2026-07-18 06:52:18', '2026-07-18 06:52:18'),
(4, 1, '2026-07-21', 0, '2026-07-21 06:58:22', '2026-07-21 06:58:22'),
(5, 1, '2026-07-22', 0, '2026-07-22 06:01:09', '2026-07-22 06:01:09'),
(6, 1, '2026-07-23', 0, '2026-07-23 02:02:08', '2026-07-23 02:02:08'),
(7, 1, '2026-07-24', 0, '2026-07-23 19:51:22', '2026-07-23 19:51:22'),
(8, 1, '2026-07-27', 0, '2026-07-27 02:44:10', '2026-07-27 02:44:10'),
(9, 2, '2026-07-27', 3, '2026-07-27 06:37:49', '2026-07-27 08:58:27'),
(10, 3, '2026-07-27', 1, '2026-07-27 06:40:21', '2026-07-27 06:40:22'),
(11, 2, '2026-08-04', 1, '2026-08-03 23:09:45', '2026-08-03 23:09:46'),
(12, 3, '2026-08-04', 3, '2026-08-04 01:34:57', '2026-08-04 01:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `user_id`, `title`, `created_at`, `updated_at`) VALUES
(1, 1, 'halo devi', '2026-07-15 17:56:48', '2026-07-15 17:56:48'),
(2, 1, 'halo', '2026-07-15 18:04:31', '2026-07-15 18:04:31'),
(3, 1, 'halo devia selamat pagi', '2026-07-15 18:15:16', '2026-07-15 18:15:16'),
(4, 1, 'halo', '2026-07-15 18:27:26', '2026-07-15 18:27:26'),
(5, 1, 'halo', '2026-07-15 18:42:44', '2026-07-15 18:42:44'),
(6, 1, 'halo', '2026-07-15 18:48:04', '2026-07-15 18:48:04'),
(7, 1, 'halo', '2026-07-15 20:16:12', '2026-07-15 20:16:12'),
(8, 1, 'halo', '2026-07-15 20:31:09', '2026-07-15 20:31:09'),
(9, 1, 'halo', '2026-07-15 20:39:39', '2026-07-15 20:39:39'),
(10, 1, 'hi', '2026-07-15 20:43:45', '2026-07-15 20:43:45'),
(11, 1, 'hi', '2026-07-15 20:57:16', '2026-07-15 20:57:16'),
(12, 1, 'hai', '2026-07-15 21:18:17', '2026-07-15 21:18:17'),
(13, 1, 'halo', '2026-07-15 21:59:04', '2026-07-15 21:59:04'),
(14, 1, 'halo devia', '2026-07-17 04:26:49', '2026-07-17 04:26:49'),
(15, 1, 'halo', '2026-07-18 06:52:18', '2026-07-18 06:52:18'),
(16, 1, 'halo', '2026-07-18 07:03:32', '2026-07-18 07:03:32'),
(17, 1, 'assalamualaikum asvia, jawab dengan singkat.', '2026-07-18 07:09:00', '2026-07-18 07:09:00'),
(18, 1, 'assalamualaikum jawab dengan singkat', '2026-07-18 07:16:16', '2026-07-18 07:16:16'),
(19, 1, 'assalamualaikum, jawab dengan singkat asvia', '2026-07-18 07:37:00', '2026-07-18 07:37:00'),
(20, 1, 'asslamualaikum, cukup balas salam saja', '2026-07-18 07:45:48', '2026-07-18 07:45:48'),
(21, 1, 'assalamualaikum cukup balas salam saja', '2026-07-18 07:47:19', '2026-07-18 07:47:19'),
(22, 1, 'assalamualaikum cukup balas salam saja', '2026-07-18 07:48:52', '2026-07-18 07:48:52'),
(23, 1, 'halo', '2026-07-18 07:50:29', '2026-07-18 07:50:29'),
(24, 1, 'assalamualaikum cukup balas salam saja', '2026-07-18 07:53:40', '2026-07-18 07:53:40'),
(25, 1, 'assalamualaikum, cukup balas salam saja', '2026-07-18 07:57:12', '2026-07-18 07:57:12'),
(26, 1, 'assalamualaikum cukup balas salam saja', '2026-07-18 07:58:28', '2026-07-18 07:58:28'),
(27, 1, 'assalamualaikum asvia, cukup jawab salam', '2026-07-18 08:08:32', '2026-07-18 08:08:32'),
(28, 1, 'assalamualaikum asvia, cukup jawab salam saja', '2026-07-18 08:31:54', '2026-07-18 08:31:54'),
(29, 1, 'halo asvia', '2026-07-18 08:36:47', '2026-07-18 08:36:47'),
(30, 1, 'anda kenal aidan? orang plenger', '2026-07-18 08:47:42', '2026-07-18 08:47:42'),
(31, 1, 'yah', '2026-07-18 08:48:00', '2026-07-18 08:48:00'),
(32, 1, 'halo', '2026-07-18 08:56:51', '2026-07-18 08:56:51'),
(33, 1, 'hi', '2026-07-18 09:15:05', '2026-07-18 09:15:05'),
(34, 1, 'halo', '2026-07-21 06:58:22', '2026-07-21 06:58:22'),
(35, 1, 'selamat malam asvia', '2026-07-21 06:58:45', '2026-07-21 06:58:45'),
(36, 1, 'halo', '2026-07-21 07:03:41', '2026-07-21 07:03:41'),
(37, 1, 'halo', '2026-07-21 07:05:06', '2026-07-21 07:05:06'),
(38, 1, 'assalamualaikum asvia', '2026-07-21 07:13:33', '2026-07-21 07:13:33'),
(39, 1, 'yah', '2026-07-21 07:13:52', '2026-07-21 07:13:52'),
(40, 1, 'gila lu ndro', '2026-07-21 07:14:02', '2026-07-21 07:14:02'),
(41, 1, 'hi asvia', '2026-07-21 07:33:38', '2026-07-21 07:33:38'),
(42, 1, 'hi', '2026-07-21 07:35:08', '2026-07-21 07:35:08'),
(43, 1, 'hi', '2026-07-21 07:35:30', '2026-07-21 07:35:30'),
(44, 1, 'hi', '2026-07-21 07:55:27', '2026-07-21 07:55:27'),
(45, 1, 'halo', '2026-07-22 06:01:09', '2026-07-22 06:01:09'),
(46, 1, 'halo', '2026-07-23 02:02:08', '2026-07-23 02:02:08'),
(47, 1, 'aril itu siapa', '2026-07-23 02:10:21', '2026-07-23 02:10:21'),
(48, 1, 'berapakah fee talangan haji amitra', '2026-07-23 02:14:37', '2026-07-23 02:14:37'),
(49, 1, 'halo', '2026-07-23 19:51:22', '2026-07-23 19:51:22'),
(50, 1, 'halo', '2026-07-23 20:15:26', '2026-07-23 20:15:26'),
(51, 1, 'cara daftar haji', '2026-07-23 20:20:21', '2026-07-23 20:20:21'),
(52, 1, 'halo', '2026-07-23 20:26:59', '2026-07-23 20:26:59'),
(53, 1, 'halo bagaimana cara daftar haji', '2026-07-23 21:12:56', '2026-07-23 21:12:56'),
(54, 1, 'halo', '2026-07-23 21:13:55', '2026-07-23 21:13:55'),
(55, 1, 'halo', '2026-07-23 21:18:48', '2026-07-23 21:18:48'),
(56, 1, 'halo', '2026-07-23 21:20:36', '2026-07-23 21:20:36'),
(57, 1, 'halo', '2026-07-23 21:25:50', '2026-07-23 21:25:50'),
(58, 1, 'halo', '2026-07-27 02:44:10', '2026-07-27 02:44:10'),
(59, 1, 'berapa biaya daftar haji', '2026-07-27 02:46:13', '2026-07-27 02:46:13'),
(60, 1, 'halo', '2026-07-27 02:54:50', '2026-07-27 02:54:50'),
(61, 1, 'hi', '2026-07-27 02:58:59', '2026-07-27 02:58:59'),
(62, 1, 'tai bsi', '2026-07-27 03:00:32', '2026-07-27 03:00:32'),
(63, 1, 'cialo', '2026-07-27 03:23:09', '2026-07-27 03:23:09'),
(64, 1, 'halo', '2026-07-27 03:24:24', '2026-07-27 03:24:24'),
(65, 1, 'halo asvia', '2026-07-27 03:27:56', '2026-07-27 03:27:56'),
(66, 1, 'halo', '2026-07-27 03:44:28', '2026-07-27 03:44:28'),
(67, 1, 'halo', '2026-07-27 03:48:25', '2026-07-27 03:48:25'),
(68, 1, 'halo', '2026-07-27 03:54:32', '2026-07-27 03:54:32'),
(69, 2, 'yamete', '2026-07-27 06:37:49', '2026-07-27 06:37:49'),
(70, 3, 'dimana saya', '2026-07-27 06:40:21', '2026-07-27 06:40:21'),
(71, 2, 'halo', '2026-07-27 08:05:53', '2026-07-27 08:05:53'),
(72, 2, 'hai', '2026-07-27 08:58:26', '2026-07-27 08:58:26'),
(73, 2, 'halo', '2026-08-03 23:09:45', '2026-08-03 23:09:45'),
(74, 3, 'halo', '2026-08-04 01:34:57', '2026-08-04 01:34:57'),
(75, 3, 'mbsnking saya error', '2026-08-04 01:51:44', '2026-08-04 01:51:44');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender` enum('user','assistant') NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender`, `content`, `created_at`, `updated_at`) VALUES
(79, 33, 'user', 'hi', '2026-07-18 09:15:05', '2026-07-18 09:15:05'),
(80, 34, 'user', 'halo', '2026-07-21 06:58:22', '2026-07-21 06:58:22'),
(81, 35, 'user', 'selamat malam asvia', '2026-07-21 06:58:46', '2026-07-21 06:58:46'),
(82, 36, 'user', 'halo', '2026-07-21 07:03:41', '2026-07-21 07:03:41'),
(83, 37, 'user', 'halo', '2026-07-21 07:05:06', '2026-07-21 07:05:06'),
(84, 38, 'user', 'assalamualaikum asvia', '2026-07-21 07:13:34', '2026-07-21 07:13:34'),
(85, 39, 'user', 'yah', '2026-07-21 07:13:52', '2026-07-21 07:13:52'),
(86, 40, 'user', 'gila lu ndro', '2026-07-21 07:14:02', '2026-07-21 07:14:02'),
(87, 41, 'user', 'hi asvia', '2026-07-21 07:33:38', '2026-07-21 07:33:38'),
(88, 42, 'user', 'hi', '2026-07-21 07:35:08', '2026-07-21 07:35:08'),
(89, 43, 'user', 'hi', '2026-07-21 07:35:30', '2026-07-21 07:35:30'),
(90, 44, 'user', 'hi', '2026-07-21 07:55:27', '2026-07-21 07:55:27'),
(91, 45, 'user', 'halo', '2026-07-22 06:01:09', '2026-07-22 06:01:09'),
(92, 45, 'assistant', 'Halo! Saya Asvia, asisten digital Bank Syariah Indonesia yang siap membantu Kamu hari ini. 😊 Ada yang bisa Asvia bantu untuk kebutuhan perbankan syariah Kamu? ✨', '2026-07-22 06:01:13', '2026-07-22 06:01:13'),
(93, 45, 'user', 'halo', '2026-07-22 06:01:41', '2026-07-22 06:01:41'),
(94, 45, 'assistant', 'Halo juga! Senang sekali bisa menyapa Kamu hari ini. 😊 Ada yang ingin Kamu tanyakan seputar layanan perbankan syariah BSI? ✨', '2026-07-22 06:01:45', '2026-07-22 06:01:45'),
(95, 45, 'user', 'bagaiamana cara buka tabungan haji', '2026-07-22 06:02:14', '2026-07-22 06:02:14'),
(96, 45, 'assistant', 'Pembukaan Tabungan Haji BSI sangat mudah dan praktis! Kamu bisa langsung mendaftar secara online melalui aplikasi BYOND by BSI, atau datang ke kantor cabang BSI terdekat membawa KTP dan setoran awal. ✨ Yuk, wujudkan niat suci Kamu menuju Baitullah bersama BSI! 😊', '2026-07-22 06:02:39', '2026-07-22 06:02:39'),
(97, 45, 'user', 'halo', '2026-07-22 06:03:51', '2026-07-22 06:03:51'),
(98, 45, 'assistant', 'Halo lagi! Asvia di sini, masih siap banget buat bantu Kamu hari ini. 😊 Mau tahu informasi seputar produk BSI atau aplikasi BYOND by BSI? ✨', '2026-07-22 06:03:55', '2026-07-22 06:03:55'),
(99, 46, 'user', 'halo', '2026-07-23 02:02:08', '2026-07-23 02:02:08'),
(100, 46, 'assistant', 'Assalamu\'alaikum! Halo Rekan Syariah, kenalkan saya Asvia dari Bank Syariah Indonesia. 😊 Ada yang bisa Asvia bantu untuk kebutuhan perbankan syariah kamu hari ini? ✨', '2026-07-23 02:02:13', '2026-07-23 02:02:13'),
(101, 46, 'user', 'cara buka rekening', '2026-07-23 02:02:34', '2026-07-23 02:02:34'),
(102, 46, 'assistant', 'Mudah banget, Rekan Syariah! Kamu bisa buka rekening BSI secara online lewat aplikasi BYOND by BSI. 😊 Cukup siapkan KTP dan ikuti petunjuk praktis di aplikasinya ya. ✨', '2026-07-23 02:02:38', '2026-07-23 02:02:38'),
(103, 46, 'user', 'woi', '2026-07-23 02:04:49', '2026-07-23 02:04:49'),
(104, 46, 'assistant', 'Halo Rekan Syariah, ada yang bisa Asvia bantu lagi? 😊 Asvia siap membantu segala kebutuhan perbankan syariah kamu nih. ✨', '2026-07-23 02:04:53', '2026-07-23 02:04:53'),
(105, 46, 'user', 'asvia cantik atau jelek?', '2026-07-23 02:05:17', '2026-07-23 02:05:17'),
(106, 46, 'assistant', 'Wah, Asvia kan asisten digital, jadi yang paling penting itu layanan Asvia selalu cantik dan siap membantu Rekan Syariah. 😊 Mau Asvia bantu cek informasi seputar produk atau transaksi BSI hari ini? ✨', '2026-07-23 02:05:21', '2026-07-23 02:05:21'),
(107, 46, 'user', 'cara buka rekening haji', '2026-07-23 02:06:16', '2026-07-23 02:06:16'),
(108, 46, 'assistant', 'Buka rekening haji praktis banget lewat aplikasi BYOND by BSI atau kantor cabang BSI terdekat. 😊 Rekan Syariah cukup siapkan KTP dan setoran awal mulai 100 ribu rupiah saja. 🙏 Yuk, wujudkan niat suci kamu ke Tanah Suci bersama BSI! ✨', '2026-07-23 02:06:22', '2026-07-23 02:06:22'),
(109, 46, 'user', 'untuk persyaratan pendaftaran porsi haji bagaimana?', '2026-07-23 02:07:06', '2026-07-23 02:07:06'),
(110, 46, 'assistant', 'Untuk daftar porsi haji, Rekan Syariah perlu menyiapkan KTP, Kartu Keluarga, dan Tabungan Haji BSI dengan saldo minimal 25,1 juta rupiah. 😊 Setelah itu, pendaftaran bisa langsung dilakukan lewat aplikasi BYOND by BSI atau kantor cabang BSI terdekat. ✨', '2026-07-23 02:07:11', '2026-07-23 02:07:11'),
(111, 46, 'user', 'woi lu kenal gems gak', '2026-07-23 02:08:13', '2026-07-23 02:08:13'),
(112, 46, 'assistant', 'Wah, Asvia belum kenal nih, Rekan Syariah. 😊 Tapi kalau soal layanan perbankan syariah BSI, Asvia siap bantu dengan senang hati! ✨ Ada yang bisa Asvia bantu terkait produk atau transaksi di BSI hari ini? 🙏', '2026-07-23 02:08:18', '2026-07-23 02:08:18'),
(113, 46, 'user', 'kamu tau gak gems coorporation', '2026-07-23 02:09:04', '2026-07-23 02:09:04'),
(114, 46, 'assistant', 'Wah, Asvia kurang familiar dengan perusahaan tersebut karena Asvia khusus fokus pada layanan Bank Syariah Indonesia. 😊 Ada yang bisa Asvia bantu seputar transaksi atau produk perbankan syariah di BSI, Rekan Syariah? ✨', '2026-07-23 02:09:09', '2026-07-23 02:09:09'),
(115, 47, 'user', 'aril itu siapa', '2026-07-23 02:10:21', '2026-07-23 02:10:21'),
(116, 47, 'assistant', 'Waduh, Asvia kurang tahu siapa itu Aril. 😊 Tapi kalau mau tanya tentang transaksi syariah atau aplikasi BYOND by BSI, Asvia siap bantu penuh semangat! ✨ Ada yang bisa Asvia bantu seputar BSI hari ini? 🙏', '2026-07-23 02:10:26', '2026-07-23 02:10:26'),
(117, 48, 'user', 'berapakah fee talangan haji amitra', '2026-07-23 02:14:37', '2026-07-23 02:14:37'),
(118, 48, 'assistant', 'Mohon maaf, Asvia khusus melayani informasi terkait produk dan layanan Bank Syariah Indonesia 😊. Untuk pendaftaran haji, BSI menyediakan BSI Pembiayaan Porsi Haji yang mudah dan efisien ✨. Informasi lengkapnya bisa langsung dicek melalui aplikasi BYOND by BSI atau cabang BSI terdekat 🙏.', '2026-07-23 02:14:43', '2026-07-23 02:14:43'),
(119, 48, 'user', 'berapakah fee bsi oto', '2026-07-23 02:15:18', '2026-07-23 02:15:18'),
(120, 48, 'assistant', 'Biaya administrasi BSI Oto bervariasi mulai dari dua ratus lima puluh ribu rupiah tergantung jenis kendaraan dan tenor pembiayaan 😊. Detail biaya dan promo terbaiknya bisa langsung dicek lewat aplikasi BYOND by BSI ya ✨.', '2026-07-23 02:15:23', '2026-07-23 02:15:23'),
(121, 49, 'user', 'halo', '2026-07-23 19:51:22', '2026-07-23 19:51:22'),
(122, 49, 'assistant', 'Halo! Saya Asvia, asisten digital Bank Syariah Indonesia yang siap bantu kamu hari ini. 😊 Ada yang bisa Asvia bantu terkait transaksi syariah atau aplikasi BYOND by BSI? ✨', '2026-07-23 19:51:26', '2026-07-23 19:51:26'),
(123, 49, 'user', 'halo', '2026-07-23 20:01:08', '2026-07-23 20:01:08'),
(124, 49, 'assistant', 'Halo lagi! Senang sekali bisa menyapa kamu kembali. Ada yang bisa Asvia bantu terkait layanan perbankan syariah atau aplikasi BYOND by BSI hari ini? 😊✨', '2026-07-23 20:01:12', '2026-07-23 20:01:12'),
(125, 50, 'user', 'halo', '2026-07-23 20:15:26', '2026-07-23 20:15:26'),
(126, 50, 'assistant', 'Halo! Selamat datang di Bank Syariah Indonesia, saya Asvia yang siap membantu kamu hari ini ✨ Ada yang bisa Asvia bantu terkait transaksi atau layanan syariah kamu? 😊', '2026-07-23 20:15:30', '2026-07-23 20:15:30'),
(127, 50, 'user', 'bagaimana cara daftar haji', '2026-07-23 20:18:14', '2026-07-23 20:18:14'),
(128, 50, 'assistant', 'Pendaftaran haji bisa kamu lakukan dengan membuka Tabungan Haji BSI dan melunasi setoran awal sebesar 25 juta rupiah melalui aplikasi BYOND by BSI atau cabang terdekat ✨ Setelah mendapatkan nomor validasi dari BSI, kamu bisa langsung mendaftar ke Kemenag untuk mendapatkan porsi haji kamu 🙏', '2026-07-23 20:18:18', '2026-07-23 20:18:18'),
(129, 51, 'user', 'cara daftar haji', '2026-07-23 20:20:21', '2026-07-23 20:20:21'),
(130, 51, 'assistant', 'Assalamu\'alaikum Kak! Untuk daftar haji, Kakak bisa langsung membuka Tabungan Haji BSI melalui aplikasi BYOND by BSI dan menyiapkan setoran awal. 😊\n\nSetelah', '2026-07-23 20:20:28', '2026-07-23 20:20:28'),
(131, 52, 'user', 'halo', '2026-07-23 20:26:59', '2026-07-23 20:26:59'),
(132, 52, 'assistant', 'Halo Kakak Syari, selamat datang di Bank Syariah Indonesia! ✨ Saya Asvia, siap membantu Kakak hari ini. 😊 Ada yang ingin ditanyakan seputar layanan BSI? 🙏', '2026-07-23 20:27:03', '2026-07-23 20:27:03'),
(133, 53, 'user', 'halo bagaimana cara daftar haji', '2026-07-23 21:12:56', '2026-07-23 21:12:56'),
(134, 53, 'assistant', 'Halo Kak! Cara daftar haji mudah banget lewat BSI, cukup buka Tabungan Haji dan setorkan saldo awal minimal 25 juta rupiah untuk mendapatkan nomor porsi. 😊\n\nKakak bisa langsung mendaftar dengan praktis lewat aplikasi BYOND by BSI atau datang ke cabang BSI terdekat. ✨\n\nYuk, wujudkan niat suci Kakak ke Tanah Suci bersama BSI! 🙏', '2026-07-23 21:13:01', '2026-07-23 21:13:01'),
(135, 54, 'user', 'halo', '2026-07-23 21:13:55', '2026-07-23 21:13:55'),
(136, 54, 'assistant', 'Halo! Selamat datang di Bank Syariah Indonesia. Saya Asvia yang siap membantu kebutuhan perbankan syariah kamu. Ada yang bisa Asvia bantu hari ini? 😊✨', '2026-07-23 21:14:00', '2026-07-23 21:14:00'),
(137, 55, 'user', 'halo', '2026-07-23 21:18:48', '2026-07-23 21:18:48'),
(138, 55, 'assistant', 'Halo! Saya Asvia, asisten digital Bank Syariah Indonesia. 😊 Ada yang bisa Asvia bantu untuk transaksi syariah kamu hari ini? ✨', '2026-07-23 21:18:51', '2026-07-23 21:18:51'),
(139, 56, 'user', 'halo', '2026-07-23 21:20:36', '2026-07-23 21:20:36'),
(140, 56, 'assistant', 'Halo! Saya Asvia, asisten digital Bank Syariah Indonesia. ✨\n\nAda yang bisa Asvia bantu untuk kebutuhan transaksi perbankan syariah Anda hari ini? 😊', '2026-07-23 21:20:40', '2026-07-23 21:20:40'),
(141, 57, 'user', 'halo', '2026-07-23 21:25:50', '2026-07-23 21:25:50'),
(142, 58, 'user', 'halo', '2026-07-27 02:44:10', '2026-07-27 02:44:10'),
(143, 58, 'assistant', 'Halo! Saya Asvia, asisten digital Bank Syariah Indonesia yang siap bantu Kamu hari ini. ✨ Ada yang bisa Asvia bantu mengenai transaksi syariah atau aplikasi BYOND by BSI? 😊', '2026-07-27 02:44:14', '2026-07-27 02:44:14'),
(144, 59, 'user', 'berapa biaya daftar haji', '2026-07-27 02:46:13', '2026-07-27 02:46:13'),
(145, 59, 'assistant', 'Untuk mendapatkan nomor porsi haji resmi dari Kemenag, setoran awal yang diperlukan adalah sebesar 25 juta rupiah. ✨ Tapi tenang saja, Anda bisa mulai pembukaan Tabungan Haji BSI', '2026-07-27 02:46:19', '2026-07-27 02:46:19'),
(146, 59, 'user', 'bagaimana cara bukanya', '2026-07-27 02:46:46', '2026-07-27 02:46:46'),
(147, 59, 'assistant', 'Anda bisa buka Tabungan Haji BSI dengan sangat mudah lewat aplikasi BYOND by BSI atau datang langsung ke kantor cabang BSI terdekat. ✨ Cukup siapkan KTP dan setoran awal minimal 100 ribu rupiah saja. 😊', '2026-07-27 02:46:52', '2026-07-27 02:46:52'),
(148, 60, 'user', 'halo', '2026-07-27 02:54:50', '2026-07-27 02:54:50'),
(149, 60, 'assistant', 'Halo juga! Saya Asvia, asisten digital Bank Syariah Indonesia yang siap membantu Sobat Syariah. 😊 Ada yang bisa Asvia bantu untuk kebutuhan perbankan syariahmu hari ini? ✨', '2026-07-27 02:54:54', '2026-07-27 02:54:54'),
(150, 61, 'user', 'hi', '2026-07-27 02:58:59', '2026-07-27 02:58:59'),
(151, 61, 'assistant', 'Halo! Saya Asvia, asisten digital Bank Syariah Indonesia yang siap bantu kamu 😊 Ada yang bisa Asvia bantu tentang layanan perbankan syariah hari ini? ✨', '2026-07-27 02:59:03', '2026-07-27 02:59:03'),
(152, 62, 'user', 'tai bsi', '2026-07-27 03:00:32', '2026-07-27 03:00:32'),
(153, 62, 'assistant', 'Halo! Ada yang bisa Asvia bantu terkait layanan perbankan syariah BSI hari ini? 😊\n\nAsvia siap memberikan informasi seputar produk BSI, tabungan haji, atau aplikasi BYOND by BSI. ✨', '2026-07-27 03:00:37', '2026-07-27 03:00:37'),
(154, 63, 'user', 'cialo', '2026-07-27 03:23:09', '2026-07-27 03:23:09'),
(155, 64, 'user', 'halo', '2026-07-27 03:24:24', '2026-07-27 03:24:24'),
(156, 64, 'assistant', 'Halo syariah, selamat datang di Bank Syariah Indonesia, ada yang bisa saya bantu hari ini? 😊', '2026-07-27 03:24:24', '2026-07-27 03:24:24'),
(157, 65, 'user', 'halo asvia', '2026-07-27 03:27:56', '2026-07-27 03:27:56'),
(158, 65, 'assistant', 'Halo, saya Asvia, asisten digital Bank Syariah Indonesia, apa yang bisa saya bantu hari ini? 🙏', '2026-07-27 03:27:57', '2026-07-27 03:27:57'),
(159, 65, 'user', 'bagaimana cara buka rekening bsi', '2026-07-27 03:28:15', '2026-07-27 03:28:15'),
(160, 65, 'assistant', 'Kamu bisa buka rekening BSI dengan mudah melalui aplikasi BYOND by BSI, atau datang langsung ke kantor cabang BSI terdekat, saya bisa bantu kamu dengan prosesnya, ingin tahu lebih lanjut? 😊', '2026-07-27 03:28:16', '2026-07-27 03:28:16'),
(161, 65, 'user', 'beritahu saya lebih lanjut', '2026-07-27 03:28:39', '2026-07-27 03:28:39'),
(162, 65, 'assistant', 'Untuk buka rekening BSI, kamu bisa unduh aplikasi BYOND by BSI, lalu pilih menu \"Buka Rekening\" dan ikuti prosesnya, atau kamu bisa datang ke kantor cabang BSI terdekat dengan membawa dokumen yang diperlukan seperti KTP dan NPWP, saya bisa bantu kamu dengan syarat dan prosesnya lebih detail, ingin tahu? 🙏', '2026-07-27 03:28:40', '2026-07-27 03:28:40'),
(163, 65, 'user', 'iya', '2026-07-27 03:29:04', '2026-07-27 03:29:04'),
(164, 65, 'assistant', 'Kamu bisa download aplikasi BYOND by BSI, lalu pilih menu \"Buka Rekening\" dan ikuti langkah-langkahnya, atau kamu bisa datang ke kantor cabang BSI dan kami akan bantu kamu secara langsung, mudah banget, kan? 🙏', '2026-07-27 03:29:05', '2026-07-27 03:29:05'),
(165, 66, 'user', 'halo', '2026-07-27 03:44:28', '2026-07-27 03:44:28'),
(166, 66, 'assistant', 'Hai, saya Asvia, asisten digital Bank Syariah Indonesia, saya siap membantu kamu dengan informasi tentang layanan perbankan syariah, apa yang bisa saya bantu hari ini? 😊', '2026-07-27 03:44:28', '2026-07-27 03:44:28'),
(167, 67, 'user', 'halo', '2026-07-27 03:48:25', '2026-07-27 03:48:25'),
(168, 67, 'assistant', 'Hai, saya Asvia, asisten digital Bank Syariah Indonesia, senang bisa membantu kamu, apa yang bisa saya bantu hari ini? 😊', '2026-07-27 03:48:25', '2026-07-27 03:48:25'),
(169, 68, 'user', 'halo', '2026-07-27 03:54:32', '2026-07-27 03:54:32'),
(170, 68, 'assistant', 'Hai, saya Asvia, asisten digital Bank Syariah Indonesia, senang sekali bertemu denganmu, apa yang bisa saya bantu hari ini? 😊', '2026-07-27 03:54:33', '2026-07-27 03:54:33'),
(171, 68, 'user', 'halo', '2026-07-27 03:54:59', '2026-07-27 03:54:59'),
(172, 68, 'assistant', 'Hai lagi, saya Asvia, asisten digital Bank Syariah Indonesia, ada yang bisa saya bantu untukmu hari ini? 🙏', '2026-07-27 03:55:00', '2026-07-27 03:55:00'),
(173, 68, 'user', 'ara ara', '2026-07-27 03:55:34', '2026-07-27 03:55:34'),
(174, 68, 'assistant', 'Wah, saya Asvia, asisten digital Bank Syariah Indonesia, jangan ragu untuk bertanya atau butuh bantuan apa, saya siap membantu kamu, apa yang kamu butuhkan? 😊', '2026-07-27 03:55:35', '2026-07-27 03:55:35'),
(175, 68, 'user', 'aneh jir', '2026-07-27 03:55:58', '2026-07-27 03:55:58'),
(176, 68, 'assistant', 'Maaf, sepertinya ada yang tidak jelas, saya Asvia, asisten digital Bank Syariah Indonesia, mari kita mulai lagi dari awal, apa yang bisa saya bantu untukmu hari ini? 😊', '2026-07-27 03:55:58', '2026-07-27 03:55:58'),
(177, 68, 'user', 'hai', '2026-07-27 03:57:39', '2026-07-27 03:57:39'),
(178, 68, 'assistant', 'Hai, saya Asvia, asisten digital Bank Syariah Indonesia, apa kabar? Butuh bantuan tentang layanan perbankan syariah atau mungkin tentang tabungan haji? 😊', '2026-07-27 03:57:40', '2026-07-27 03:57:40'),
(179, 69, 'user', 'yamete', '2026-07-27 06:37:49', '2026-07-27 06:37:49'),
(180, 69, 'assistant', 'Baik Bapak, saya Asvia, asisten digital Bank Syariah Indonesia, ada yang bisa saya bantu hari ini? 😊', '2026-07-27 06:37:50', '2026-07-27 06:37:50'),
(181, 70, 'user', 'dimana saya', '2026-07-27 06:40:21', '2026-07-27 06:40:21'),
(182, 70, 'assistant', 'Kamu bisa menggunakan fitur lokasi di BYOND by BSI untuk mengetahui cabang atau ATM BSI terdekat dari lokasimu, Kak 😊. Apa yang bisa saya bantu hari ini? 🙏', '2026-07-27 06:40:22', '2026-07-27 06:40:22'),
(183, 71, 'user', 'halo', '2026-07-27 08:05:54', '2026-07-27 08:05:54'),
(184, 71, 'assistant', 'Hai, saya Asvia, asisten digital Bank Syariah Indonesia, senang membantu kamu, apa yang bisa saya bantu hari ini? 😊', '2026-07-27 08:05:54', '2026-07-27 08:05:54'),
(185, 72, 'user', 'hai', '2026-07-27 08:58:26', '2026-07-27 08:58:26'),
(186, 72, 'assistant', 'Hai, aku Asvia, asisten digital Bank Syariah Indonesia, senang bertemu denganmu, apa yang bisa aku bantu hari ini? 😊', '2026-07-27 08:58:27', '2026-07-27 08:58:27'),
(187, 73, 'user', 'halo', '2026-08-03 23:09:45', '2026-08-03 23:09:45'),
(188, 73, 'assistant', 'Halo, saya Asvia, asisten digital Bank Syariah Indonesia, senang sekali bisa membantu kamu, apa yang bisa saya bantu hari ini? 😊', '2026-08-03 23:09:46', '2026-08-03 23:09:46'),
(189, 74, 'user', 'halo', '2026-08-04 01:34:57', '2026-08-04 01:34:57'),
(190, 74, 'assistant', 'Hai, aku Asvia, asisten digital Bank Syariah Indonesia, senang banget bisa membantumu, apa yang bisa aku bantu hari ini? 😊', '2026-08-04 01:34:58', '2026-08-04 01:34:58'),
(191, 75, 'user', 'mbsnking saya error', '2026-08-04 01:51:44', '2026-08-04 01:51:44'),
(192, 75, 'assistant', 'Maaf Kak, sepertinya ada kendala dengan layanan kita. Coba cek koneksi internet dan pastikan kamu sudah menggunakan BYOND by BSI yang terbaru, ya 😊.', '2026-08-04 01:51:45', '2026-08-04 01:51:45'),
(193, 75, 'user', 'error terjadi di mbanking saya', '2026-08-04 01:52:29', '2026-08-04 01:52:29'),
(194, 75, 'assistant', 'Maaf Kak, saya di sini untuk membantu. Coba kamu cek apakah ada pembaruan aplikasi BYOND by BSI, atau cobalah untuk logout dan login kembali, siapa tahu bisa membantu mengatasi errornya 🙏.', '2026-08-04 01:52:30', '2026-08-04 01:52:30');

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
(1, '2026_06_20_032000_create_users_table', 1),
(2, '2026_06_20_032624_create_personal_access_tokens_table', 1),
(3, '2026_06_20_040441_add_profile_fields_to_users_table', 1),
(4, '2026_06_20_040608_create_chat_usages_table', 1),
(5, '2026_06_20_040608_create_conversations_table', 1),
(6, '2026_06_20_040609_create_faqs_table', 1),
(7, '2026_06_20_040609_create_messages_table', 1),
(8, '2026_07_27_212500_create_active_sessions_table', 2);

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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `is_nasabah` tinyint(1) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `google_id` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `no_hp`, `is_nasabah`, `role`, `google_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'ghidev@bsi-assistant.test', NULL, NULL, 'admin', NULL, NULL, '$2y$12$/xCL5tr0wH3GaQ.AK9OK7ePR0qRQi9.9bDmPIK3rSw.mhBsER.jXS', NULL, '2026-07-01 21:34:48', '2026-07-01 21:34:48'),
(2, 'Gexiuer asvia', 'gexiuerasvia@gmail.com', NULL, NULL, 'user', '106895854170637200063', NULL, NULL, NULL, '2026-07-27 06:37:33', '2026-07-27 06:37:33'),
(3, 'Irgi', 'irgiapbas04@gmail.com', NULL, NULL, 'user', '110763300688880964591', NULL, NULL, NULL, '2026-07-27 06:40:00', '2026-07-27 06:40:00'),
(4, 'Asvia Sheykilla', 'sheykillaasvia@gmail.com', NULL, NULL, 'user', '100263532492597406257', NULL, NULL, NULL, '2026-07-27 08:01:18', '2026-07-27 08:01:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `active_sessions`
--
ALTER TABLE `active_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `active_sessions_user_id_unique` (`user_id`);

--
-- Indexes for table `chat_usages`
--
ALTER TABLE `chat_usages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `chat_usages_user_id_usage_date_unique` (`user_id`,`usage_date`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversations_user_id_foreign` (`user_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_conversation_id_foreign` (`conversation_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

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
-- AUTO_INCREMENT for table `active_sessions`
--
ALTER TABLE `active_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `chat_usages`
--
ALTER TABLE `chat_usages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=195;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `active_sessions`
--
ALTER TABLE `active_sessions`
  ADD CONSTRAINT `active_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_usages`
--
ALTER TABLE `chat_usages`
  ADD CONSTRAINT `chat_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
