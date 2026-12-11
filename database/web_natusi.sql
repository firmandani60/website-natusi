-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 02:42 AM
-- Server version: 8.4.3
-- PHP Version: 8.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_natusi`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_name`, `action`, `badge`, `created_at`, `updated_at`) VALUES
(5, 'Arif Rahkman Hadi', 'Menerbitkan lowongan baru \"Desain UI UX\"', 'Karier', '2026-12-02 06:07:32', '2026-12-02 06:07:32'),
(6, 'Arif Rahkman Hadi', 'Memperbarui konten Beranda & Tentang Kami (ID)', 'Beranda', '2026-12-02 09:04:07', '2026-12-02 09:04:07'),
(7, 'Arif Rahkman Hadi', 'Menonaktifkan layanan \"Pengembangan Software\"', 'Layanan IT', '2026-12-02 09:05:16', '2026-12-02 09:05:16'),
(8, 'Arif Rahkman Hadi', 'Mengaktifkan layanan \"Pengembangan Software\"', 'Layanan IT', '2026-12-02 09:05:19', '2026-12-02 09:05:19'),
(9, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Arif Rahkman Hadi\"', 'Tim', '2026-12-02 09:07:44', '2026-12-02 09:07:44'),
(10, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Silvia Anggraini\"', 'Tim', '2026-12-02 09:08:02', '2026-12-02 09:08:02'),
(11, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Adi Kusma\"', 'Hapus', '2026-12-02 09:08:54', '2026-12-02 09:08:54'),
(12, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Kurnia Pratama\"', 'Hapus', '2026-12-02 09:08:58', '2026-12-02 09:08:58'),
(13, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Budi Santoso\"', 'Hapus', '2026-12-02 09:09:01', '2026-12-02 09:09:01'),
(14, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Rina Marlina\"', 'Hapus', '2026-12-02 09:09:04', '2026-12-02 09:09:04'),
(15, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Fajar Nugroho\"', 'Hapus', '2026-12-02 09:09:16', '2026-12-02 09:09:16'),
(16, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Umar Cahyono\"', 'Hapus', '2026-12-02 09:09:20', '2026-12-02 09:09:20'),
(17, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Hendra Budi\"', 'Hapus', '2026-12-02 09:09:27', '2026-12-02 09:09:27'),
(18, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Maulana Luthfi\"', 'Hapus', '2026-12-02 09:09:31', '2026-12-02 09:09:31'),
(19, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Kurnia Darmawan\"', 'Hapus', '2026-12-02 09:09:34', '2026-12-02 09:09:34'),
(20, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Taufik Mahendra\"', 'Hapus', '2026-12-02 09:09:38', '2026-12-02 09:09:38'),
(21, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Pratama Gunawan\"', 'Hapus', '2026-12-02 09:09:41', '2026-12-02 09:09:41'),
(22, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Putri Salsabila\"', 'Hapus', '2026-12-02 09:09:45', '2026-12-02 09:09:45'),
(23, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Agung Kurniawan\"', 'Hapus', '2026-12-02 09:09:48', '2026-12-02 09:09:48'),
(24, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Teguh Budiman\"', 'Hapus', '2026-12-02 09:09:55', '2026-12-02 09:09:55'),
(25, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Eko Prasetyo\"', 'Hapus', '2026-12-02 09:09:59', '2026-12-02 09:09:59'),
(26, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Dian Saputra\"', 'Hapus', '2026-12-02 09:10:02', '2026-12-02 09:10:02'),
(27, 'Arif Rahkman Hadi', 'Menghapus anggota tim \"Yoga Pratama\"', 'Hapus', '2026-12-02 09:10:05', '2026-12-02 09:10:05'),
(28, 'Arif Rahkman Hadi', 'Menambahkan anggota tim baru \"Bagus Fery Ananta\" (Programmer)', 'Tim', '2026-12-02 09:10:46', '2026-12-02 09:10:46'),
(29, 'Arif Rahkman Hadi', 'Menambahkan anggota tim baru \"Dessy Istuning Tyas\" (HRF)', 'Tim', '2026-12-02 09:11:19', '2026-12-02 09:11:19'),
(30, 'Arif Rahkman Hadi', 'Menambahkan anggota tim baru \"Ayu Listiyo Wati\" (Progamer)', 'Tim', '2026-12-02 09:13:24', '2026-12-02 09:13:24'),
(31, 'Arif Rahkman Hadi', 'Menambahkan anggota tim baru \"Muchammad Avif Firdaus\" (Programmer)', 'Tim', '2026-12-02 09:14:14', '2026-12-02 09:14:14'),
(32, 'Arif Rahkman Hadi', 'Menambahkan anggota tim baru \"Fimandani\" (ALL ROLE)', 'Tim', '2026-12-02 09:14:49', '2026-12-02 09:14:49'),
(33, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"Distribusi Sinar Jaya\"', 'Portofolio', '2026-12-02 09:23:02', '2026-12-02 09:23:02'),
(34, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"Yayasan Pelita Ilmu\"', 'Portofolio', '2026-12-02 09:23:17', '2026-12-02 09:23:17'),
(35, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"Agro Gemilang\"', 'Portofolio', '2026-12-02 09:23:31', '2026-12-02 09:23:31'),
(36, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"PT Cakra Logistik Nusantara\"', 'Portofolio', '2026-12-02 09:24:04', '2026-12-02 09:24:04'),
(37, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"RS Harapan Medika\"', 'Portofolio', '2026-12-02 09:24:26', '2026-12-02 09:24:26'),
(38, 'Arif Rahkman Hadi', 'Memperbarui dokumen legalitas \"Akta Pendirian\"', 'Legalitas', '2026-12-02 09:25:23', '2026-12-02 09:25:23'),
(39, 'Arif Rahkman Hadi', 'Memperbarui dokumen legalitas \"SK Kemenkumham\"', 'Legalitas', '2026-12-02 09:26:24', '2026-12-02 09:26:24'),
(40, 'Arif Rahkman Hadi', 'Memperbarui dokumen legalitas \"Nomor Induk Berusaha (NIB)\"', 'Legalitas', '2026-12-02 09:26:41', '2026-12-02 09:26:41'),
(41, 'Arif Rahkman Hadi', 'Menerbitkan lowongan baru \"Programer Frontend\"', 'Karier', '2026-12-02 09:27:22', '2026-12-02 09:27:22'),
(42, 'Arif Rahkman Hadi', 'Menerbitkan lowongan baru \"Head  Marketing\"', 'Karier', '2026-12-02 09:27:54', '2026-12-02 09:27:54'),
(43, 'Arif Rahkman Hadi', 'Mengubah status portofolio \"RS Harapan Medika\" menjadi Tayang', 'Portofolio', '2026-12-03 01:45:44', '2026-12-03 01:45:44'),
(44, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Fimandani\"', 'Tim', '2026-12-03 01:52:59', '2026-12-03 01:52:59'),
(45, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Fimandani\"', 'Tim', '2026-12-03 01:52:59', '2026-12-03 01:52:59'),
(46, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"Yayasan Pelita Ilmu\"', 'Portofolio', '2026-12-03 02:02:25', '2026-12-03 02:02:25'),
(47, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"Yayasan Pelita Ilmu\"', 'Portofolio', '2026-12-03 03:40:56', '2026-12-03 03:40:56'),
(48, 'Arif Rahkman Hadi', 'Memperbarui portofolio klien \"Yayasan Pelita Ilmu\"', 'Portofolio', '2026-12-03 03:51:26', '2026-12-03 03:51:26'),
(49, 'Arif Rahkman Hadi', 'Memperbarui dokumen legalitas \"Nomor Induk Berusaha (NIB)\"', 'Legalitas', '2026-12-03 04:00:21', '2026-12-03 04:00:21'),
(50, 'Arif Rahkman Hadi', 'Menambahkan logo partner', 'Partner', '2026-12-03 04:12:06', '2026-12-03 04:12:06'),
(51, 'Arif Rahkman Hadi', 'Menambahkan logo partner', 'Partner', '2026-12-03 04:12:16', '2026-12-03 04:12:16'),
(52, 'Arif Rahkman Hadi', 'Menambahkan logo partner', 'Partner', '2026-12-03 04:12:46', '2026-12-03 04:12:46'),
(53, 'Arif Rahkman Hadi', 'Menambahkan logo partner', 'Partner', '2026-12-03 04:12:54', '2026-12-03 04:12:54'),
(54, 'Arif Rahkman Hadi', 'Menambahkan logo partner', 'Partner', '2026-12-03 04:13:04', '2026-12-03 04:13:04'),
(55, 'Arif Rahkman Hadi', 'Menambahkan 20 logo partner', 'Partner', '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(56, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Fimandani\"', 'Tim', '2026-12-03 07:14:34', '2026-12-03 07:14:34'),
(57, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Tegar\"', 'Tim', '2026-12-03 07:15:29', '2026-12-03 07:15:29'),
(58, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Aif Rakhman Hadi\"', 'Tim', '2026-12-03 07:17:38', '2026-12-03 07:17:38'),
(59, 'Arif Rahkman Hadi', 'Memperbarui pengaturan global website & media sosial', 'Pengaturan', '2026-12-03 07:32:30', '2026-12-03 07:32:30'),
(60, 'Arif Rahkman Hadi', 'Memperbarui profil tim \"Dessy Istuning Tyas\"', 'Tim', '2026-12-04 03:07:44', '2026-12-04 03:07:44'),
(61, 'Arif Rahkman Hadi', 'Menonaktifkan layanan \"Pengembangan Software\"', 'Layanan IT', '2026-12-04 08:40:51', '2026-12-04 08:40:51'),
(62, 'Arif Rahkman Hadi', 'Memperbarui kartu program edukasi', 'Edukasi', '2026-12-06 13:25:41', '2026-12-06 13:25:41'),
(63, 'Arif Rahkman Hadi', 'Memperbarui kartu program edukasi', 'Edukasi', '2026-12-06 13:26:26', '2026-12-06 13:26:26'),
(64, 'Arif Rahkman Hadi', 'Memperbarui kartu program edukasi', 'Edukasi', '2026-12-06 13:27:05', '2026-12-06 13:27:05');

-- --------------------------------------------------------

--
-- Table structure for table `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'message',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_route` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin.messages.index',
  `is_unread` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_notifications`
--

INSERT INTO `admin_notifications` (`id`, `type`, `title`, `description`, `target_route`, `is_unread`, `created_at`, `updated_at`) VALUES
(5, 'education', 'Pendaftar Edukasi Baru: Firmandani', 'UTM mendaftar program Seleksi & Orientasi Dasar', 'admin.education.index', 1, '2026-12-02 05:10:36', '2026-12-02 05:10:36'),
(6, 'message', 'Pesan Baru dari dani', 'catatan', 'admin.messages.index', 0, '2026-12-04 08:41:48', '2026-12-04 08:41:59'),
(7, 'education', 'Pendaftar Edukasi Baru: firmandani', 'UB mendaftar program Magang Programmer', 'admin.education.index', 0, '2026-12-04 08:45:12', '2026-12-04 08:45:29');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `consultation_messages`
--

CREATE TABLE `consultation_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `sender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Halaman Hubungi Kami',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Belum Dibaca','Diproses','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Dibaca',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `consultation_messages`
--

INSERT INTO `consultation_messages` (`id`, `sender`, `company`, `email`, `phone`, `service`, `source`, `subject`, `body`, `status`, `created_at`, `updated_at`) VALUES
(5, 'dani', 'ft', 'ft@gmail.com', '+62 819-3884-5765', 'Konsultasi & Dukungan', 'Halaman Hubungi Kami', 'Pesan Website dari dani', 'catatan', 'Belum Dibaca', '2026-12-04 08:41:48', '2026-12-04 08:41:48');

-- --------------------------------------------------------

--
-- Table structure for table `edu_applicants`
--

CREATE TABLE `edu_applicants` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `origin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Batch 14',
  `portfolio_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Baru','Wawancara','Diterima','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
  `applied_date_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `edu_applicants`
--

INSERT INTO `edu_applicants` (`id`, `name`, `origin`, `program`, `batch`, `portfolio_url`, `status`, `applied_date_label`, `created_at`, `updated_at`) VALUES
(7, 'Firmandani', 'UTM', 'Seleksi & Orientasi Dasar', 'Batch Terbaru', NULL, 'Baru', '02 Des 2026', '2026-12-02 05:10:36', '2026-12-02 05:10:36'),
(8, 'firmandani', 'UB', 'Magang Programmer', 'Belum ditentukan', NULL, 'Baru', '04 Des 2026', '2026-12-04 08:45:12', '2026-12-04 08:45:12');

-- --------------------------------------------------------

--
-- Table structure for table `edu_steps`
--

CREATE TABLE `edu_steps` (
  `id` bigint UNSIGNED NOT NULL,
  `step` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `edu_steps`
--

INSERT INTO `edu_steps` (`id`, `step`, `title`, `duration`, `description`, `created_at`, `updated_at`) VALUES
(1, '01', 'Seleksi & Orientasi Dasar', 'Minggu 1 - 2', 'Pemetaan kemampuan dasar peserta, pengenalan standar industri software house Natusi, Git workflow, dan budaya kerja tim IT.', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(2, '02', 'Pelatihan Intensif & Mentoring', 'Minggu 3 - 8', 'Pembelajaran terstruktur bersama senior engineer & UI/UX designer Natusi meliputi arsitektur web modern, API, database, hingga keamanan aplikasi.', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(3, '03', 'Proyek Riil Klien Natusi', 'Minggu 9 - 14', 'Terlibat langsung membangun studi kasus & proyek nyata dengan metode Agile Sprint, code review, serta presentasi demo profesional.', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(4, '04', 'Sertifikasi & Penyaluran Dijamin Kerja', 'Minggu 15 - 16', 'Evaluasi akhir, penerbitan sertifikat kompetensi, bedah portofolio, serta penyaluran kerja ke jaringan klien korporasi Natusi atau rekrutmen internal.', '2026-12-02 02:40:21', '2026-12-02 02:40:21');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home_about_contents`
--

CREATE TABLE `home_about_contents` (
  `id` bigint UNSIGNED NOT NULL,
  `lang` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_eyebrow` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_subtitle` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_cta_primary` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_cta_secondary` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_badge` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TENTANG KAMI',
  `about_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_desc` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_years` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_projects` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_clients` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_banner_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_banner_subtitle` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_background_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_about_contents`
--

INSERT INTO `home_about_contents` (`id`, `lang`, `hero_eyebrow`, `hero_title`, `hero_subtitle`, `hero_cta_primary`, `hero_cta_secondary`, `about_badge`, `about_title`, `about_desc`, `about_years`, `about_projects`, `about_clients`, `cta_banner_title`, `cta_banner_subtitle`, `created_at`, `updated_at`, `logo_path`, `hero_background_path`) VALUES
(1, 'ID', 'CV NATUSI SOLUSINDO', 'Mengenal Solusi Bisnis Natusi', 'Optimalkan operasional bisnis Anda dengan layanan IT yang terukur dan terintegrasi. Dari pengembangan software, infrastruktur, hingga dukungan teknis, kami hadir di setiap tahap perjalanan digital Anda.', 'Hubungi Kami', 'Chat WhatsApp', 'TENTANG KAMI', 'YANG KAMI TAWARKAN', 'Solusi teknologi yang dirancang untuk membantu bisnis Anda tumbuh, dari pengembangan aplikasi hingga pengadaan perangkat.', '6+ Tahun Pengalaman', '85+ Proyek Tuntas', '48+ Klien Aktif', 'Siap Digitalkan Bisnis Anda?', 'Diskusikan kebutuhan IT Anda bersama tim Natusi melalui formulir kontak.', '2026-12-02 02:40:21', '2026-12-02 09:04:07', 'home-about/G9QOraRYIvpRVPbaSHlTmdqg5ukhX19zgXH2dehe.webp', 'home-about/skvykdFDAbJr7H0K4bZP4SwiON8kKAtOucDdrxDt.webp'),
(2, 'EN', 'CV NATUSI SOLUSINDO', 'Discover Natusi Business Solutions', 'Optimize your business operations with measurable and integrated IT services. From software development and network infrastructure to dedicated technical support, we accompany every stage of your digital journey.', 'Contact Us', 'Chat WhatsApp', 'ABOUT US', 'WHAT WE OFFER', 'Technology solutions designed to help your business grow, from application development to hardware procurement.', '6+ Years Experience', '85+ Completed Projects', '48+ Active Clients', 'Ready to Digitize Your Business?', 'Discuss your IT roadmap with the Natusi team. First consultation is free with fast response within 15 minutes.', '2026-12-02 02:40:21', '2026-12-02 02:40:21', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `home_about_offerings`
--

CREATE TABLE `home_about_offerings` (
  `id` bigint UNSIGNED NOT NULL,
  `lang` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_about_offerings`
--

INSERT INTO `home_about_offerings` (`id`, `lang`, `icon`, `title`, `description`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'ID', 'web', 'Web Development', 'Kembangkan bisnis Anda secara tepat dengan konten yang sesuai dengan profil perusahaan Anda.', NULL, 0, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(2, 'ID', 'mobile', 'Mobile Apps', 'Jangkau pelanggan dengan layanan bisnis Anda langsung dari smartphone mereka.', NULL, 1, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(3, 'ID', 'optimization', 'Optimization', 'Optimalkan pemasaran produk Anda dengan teknologi dan pengalaman kami hingga jangkauan yang tidak terbayangkan oleh Anda.', NULL, 2, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(4, 'ID', 'hardware', 'Hardware', 'Kami menyediakan layanan pengadaan hardware untuk kebutuhan bisnis Anda dengan harga yang kompetitif dengan dukungan rekanan kami.', NULL, 3, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(5, 'EN', 'web', 'Web Development', 'Grow your business effectively with web content tailored to your company profile.', NULL, 0, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(6, 'EN', 'mobile', 'Mobile Apps', 'Reach customers directly with your business services right from their smartphones.', NULL, 1, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(7, 'EN', 'optimization', 'Optimization', 'Optimize your product marketing with our technology and expertise to reach wider audiences.', NULL, 2, '2026-12-02 03:36:28', '2026-12-02 03:36:28'),
(8, 'EN', 'hardware', 'Hardware', 'We provide hardware procurement for your business needs at competitive prices backed by our trusted partners.', NULL, 3, '2026-12-02 03:36:28', '2026-12-02 03:36:28');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint UNSIGNED NOT NULL,
  `job_vacancy_id` bigint UNSIGNED NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_letter` text COLLATE utf8mb4_unicode_ci,
  `resume_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_vacancies`
--

CREATE TABLE `job_vacancies` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deadline` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deadline_date` date DEFAULT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_vacancies`
--

INSERT INTO `job_vacancies` (`id`, `title`, `department`, `type`, `location`, `deadline`, `deadline_date`, `is_open`, `created_at`, `updated_at`) VALUES
(5, 'Desain UI UX', 'Pemograman', 'Full-time', 'CV. Natusi', '30 Desember 2026', '2026-12-30', 1, '2026-12-02 06:07:32', '2026-12-02 06:07:32'),
(6, 'Programer Frontend', 'Pemograman', 'Full-time', 'CV. Natusi', '2026-12-25', '2026-12-25', 1, '2026-12-02 09:27:22', '2026-12-02 09:27:22'),
(7, 'Head  Marketing', 'Marketing', 'Full-time', 'CV. Natusi', '2026-12-16', '2026-12-16', 1, '2026-12-02 09:27:54', '2026-12-02 09:27:54');

-- --------------------------------------------------------

--
-- Table structure for table `legal_documents`
--

CREATE TABLE `legal_documents` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `authority` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `issued_date` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1.8 MB • PDF',
  `is_verified` tinyint(1) NOT NULL DEFAULT '1',
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `stamp_color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blue',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legal_documents`
--

INSERT INTO `legal_documents` (`id`, `title`, `authority`, `number`, `detail`, `issued_date`, `file_path`, `file_size`, `is_verified`, `is_public`, `stamp_color`, `created_at`, `updated_at`) VALUES
(1, 'Akta Pendirian', 'Notaris RI', 'No. 18 Tanggal 12 Maret 2021', 'No. 18 Tanggal 12 Maret 2021 Notaris Rekso, S.H., M.Kn.', '12 Maret 2021', 'legal-documents/nglCqfLcT6GdEUfo8cX3gkB9W0HBbeE2nwgaIGAI.jpg', '0.06 MB • JPG', 1, 1, 'blue', '2026-12-02 02:40:21', '2026-12-02 09:25:23'),
(2, 'SK Kemenkumham', 'Kemenkumham', 'AHU-0021948.AH.01.14.Tahun 2021', 'Surat Keterangan Terdaftar Sistem Administrasi Badan Usaha Kemenkumham RI.', '19 Maret 2021', 'legal-documents/UOZaRurr2UodQCWPD08rV48f50me5pdGNkDa4d8e.jpg', '0.03 MB • JPG', 1, 1, 'indigo', '2026-12-02 02:40:21', '2026-12-02 09:26:24'),
(3, 'Nomor Induk Berusaha (NIB)', 'BKPM / OSS', 'NIB: 0220108920193', 'NIB: 0220108920193 (OSS Berbasis Risiko) — KBLI Aktivitas Pemrograman & Perdagangan Komputer.', '24 Maret 2021', 'legal-documents/93MgqwOWo6eMob38MUpJdcqz4QQvu3XBnfU9yp13.pdf', '0.49 MB • PDF', 1, 1, 'emerald', '2026-12-02 02:40:21', '2026-12-03 04:00:21');

-- --------------------------------------------------------

--
-- Table structure for table `message_replies`
--

CREATE TABLE `message_replies` (
  `id` bigint UNSIGNED NOT NULL,
  `consultation_message_id` bigint UNSIGNED NOT NULL,
  `replied_by` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` enum('Email','WhatsApp') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Email',
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_add_admin_fields_to_users_table', 1),
(5, '2026_01_01_000002_create_home_about_contents_table', 1),
(6, '2026_01_01_000003_create_services_table', 1),
(7, '2026_01_01_000004_create_portfolios_table', 1),
(8, '2026_01_01_000005_create_team_members_table', 1),
(9, '2026_01_01_000006_create_legal_documents_table', 1),
(10, '2026_01_01_000007_create_education_tables', 1),
(11, '2026_01_01_000008_create_job_vacancies_table', 1),
(12, '2026_01_01_000009_create_messages_and_replies_tables', 1),
(13, '2026_01_01_000010_create_settings_logs_notifications_tables', 1),
(14, '2026_12_02_000001_create_website_visits_table', 2),
(15, '2026_12_02_000002_add_home_about_media_and_offerings', 3),
(16, '2026_12_02_000003_add_image_path_to_team_members', 4),
(17, '2026_12_02_000004_remove_seeded_job_vacancies', 5),
(18, '2026_12_02_000005_remove_unverified_contact_response_sla', 6),
(19, '2026_12_02_000006_add_job_deadlines_and_applications', 7),
(20, '2026_12_02_000007_remove_legacy_applicants_count', 8),
(21, '2026_12_02_000008_backfill_job_deadline_dates', 9),
(22, '2026_12_02_000009_add_portfolio_case_study_fields', 10),
(23, '2026_12_02_000010_create_partners_table', 11),
(24, '2026_12_02_000011_add_portfolio_sample_images', 11),
(25, '2026_12_02_000012_add_english_service_content', 11);

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` bigint UNSIGNED NOT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `logo_path`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'partners/SgKmNN8AER37ALW7mby2GhoL1i9Vra9lKpsHTtew.webp', 0, '2026-12-03 04:12:06', '2026-12-03 04:12:06'),
(2, 'partners/Pp3ypf4CP5Ke2iVg8kt4njsac0uKsBPNL902jW0E.webp', 1, '2026-12-03 04:12:16', '2026-12-03 04:12:16'),
(3, 'partners/Qy9INPGBQBOg81PgdFtXnqgGY6WrFyKa7gi1kxBj.webp', 2, '2026-12-03 04:12:46', '2026-12-03 04:12:46'),
(4, 'partners/ttGzH6YfkSGMsRzZmbHL5dUzuPNB8TCSGaUtTsVy.webp', 3, '2026-12-03 04:12:54', '2026-12-03 04:12:54'),
(5, 'partners/LdBbejjxgthAvB8BfGJLlpiVLXw7bUmwBVgpp3Cm.webp', 4, '2026-12-03 04:13:04', '2026-12-03 04:13:04'),
(6, 'partners/rX0920ZNgtxHWYypJ5oGRPvLNe38nP9hGbSuEKsC.jpg', 5, '2026-12-03 04:28:39', '2026-12-03 04:28:39'),
(7, 'partners/DIfe7OLmsxsbYCt2mbQukk1CLhtSQ2KJeMTiCwgv.jpg', 6, '2026-12-03 04:28:39', '2026-12-03 04:28:39'),
(8, 'partners/0oR1z7SzjHayFU4rTmXz95N2SdBeK9BTRdSMcNsM.png', 7, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(9, 'partners/gBOYDi6oDzCbbzQJCM4RfBWDNw2gCpS1RyKFZ5Fu.jpg', 8, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(10, 'partners/Rhrwcn3n1nWfHQVfL9uZ8ulfecUI2PkgRX9BP4Ks.jpg', 9, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(11, 'partners/P65ULUE5Xkuk91KqArZKojTm1eaI6KhgikHHN0m3.jpg', 10, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(12, 'partners/ApDFfSOrHOpBnSLVCevFqlrGfsoHKqv9jAeT5F3H.jpg', 11, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(13, 'partners/rFFjzlhGOAL1NzGzsak9GOfUmIFKSEh40iDlpJ6i.jpg', 12, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(14, 'partners/EB2UshtBpyWojVD43BfaXFNh4pHdktCpoC3LF0aY.png', 13, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(15, 'partners/GEZu7JE0ff7y5CYunpr2rH1jLe6UvOgv8XrmvND4.jpg', 14, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(16, 'partners/jPFpFxdKtOCUL7xKTYFTnh859aOPzXMYa4D5VfR9.png', 15, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(17, 'partners/7kp6SrUTFJUMKZHgNCJ0UJGqx5U04zKm60yOrqjL.png', 16, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(18, 'partners/OeZJuOunZN1paeveneaMjYSO3CWCzHehuZHNQX9K.png', 17, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(19, 'partners/ugNDZxc64WXGyr4cUaWvigG4TXSZy6ect6yeoRBN.png', 18, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(20, 'partners/xctnPsrQebXWCdrMlHn3kZRZKn7KqfSog4Nzf9DU.png', 19, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(21, 'partners/elabmsJKZ93PugnRuq5DCRU5xK4wm2qOGiuVHk5K.png', 20, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(22, 'partners/gxlOYP3AwGdAFldQVmedzrlKAQWBxWUoxf6yd2s5.png', 21, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(23, 'partners/yI8EfYOoKyfc7QgdkBpD7Vu4q7nMsT9erKtVGGIV.png', 22, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(24, 'partners/clF72CMamxTeDNBk3hdE3RvA97qi4Bnn6F1di7fr.png', 23, '2026-12-03 04:28:40', '2026-12-03 04:28:40'),
(25, 'partners/LhEOiFQuJ7DmaX8bDzX8zvan7564QRzf8FYgexpn.png', 24, '2026-12-03 04:28:40', '2026-12-03 04:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portfolios`
--

CREATE TABLE `portfolios` (
  `id` bigint UNSIGNED NOT NULL,
  `client` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2026',
  `tech` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `accent` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'from-blue-600 to-indigo-700',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cover_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_details` longtext COLLATE utf8mb4_unicode_ci,
  `challenge` text COLLATE utf8mb4_unicode_ci,
  `solution` longtext COLLATE utf8mb4_unicode_ci,
  `complexity` text COLLATE utf8mb4_unicode_ci,
  `outcome` longtext COLLATE utf8mb4_unicode_ci,
  `sample_image_paths` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolios`
--

INSERT INTO `portfolios` (`id`, `client`, `project_title`, `category`, `year`, `tech`, `summary`, `accent`, `is_published`, `created_at`, `updated_at`, `cover_image_path`, `project_details`, `challenge`, `solution`, `complexity`, `outcome`, `sample_image_paths`) VALUES
(1, 'Distribusi Sinar Jaya', 'Sistem ERP & Manajemen Gudang Terpadu', 'Software', '2026', 'Laravel, Vue.js, PostgreSQL', 'Digitalisasi pencatatan stok multi-gudang, faktur otomatis, dan tracking armada pengiriman real-time.', 'from-blue-600 to-indigo-700', 1, '2026-12-02 02:40:21', '2026-12-02 09:23:02', 'portfolios/MCzOEQiLUYG1FI7dSaSRT5n6Z2IVYzsKYrmsOnqh.jpg', 'pembuatan website', NULL, NULL, NULL, NULL, NULL),
(2, 'Yayasan Pelita Ilmu', 'Portal Akademik, PPDB & Pembayaran SPP Digital', 'Software', '2025', 'Next.js, Node.js, Virtual Account API', 'Platform manajemen sekolah terintegrasi untuk 3.400 siswa beserta aplikasi mobile pemantauan orang tua.', 'from-natusi-navy to-blue-600', 1, '2026-12-02 02:40:21', '2026-12-03 03:51:26', 'portfolios/3x3r6jT9lYvFmS8OwhTfZQYfZWCbwNxP20UkMbDW.jpg', 'pembuatan website', 'asdasda d', 'dasasd as', 'a das dsd add', 'a dsd asdas', '[\"portfolios/samples/Q5Vusk7kmw5aPeu3n4pX1t5oRTBsgeYpQag0RLWt.jpg\", \"portfolios/samples/DtYVwOIRg12WB7mTFbWHkOwrglNEjW6zlyCU0ffN.jpg\"]'),
(3, 'Agro Gemilang', 'Aplikasi Rantai Pasok & Monitoring Hasil Panen', 'Software', '2026', 'Flutter, Go, Cloud Sync', 'Aplikasi mobile & dashboard analitik untuk memantau kualitas panen mitra petani dan distribusi ke pabrik.', 'from-emerald-600 to-teal-700', 1, '2026-12-02 02:40:21', '2026-12-02 09:23:31', 'portfolios/XbBtzj9i0DE9kCndFuiLE1fCGAdEEgbCvK1L5jnp.jpg', 'pembuatan website', NULL, NULL, NULL, NULL, NULL),
(4, 'PT Cakra Logistik Nusantara', 'Migrasi Server Cloud & Instalasi CCTV 64 Titik', 'Infrastruktur', '2025', 'MikroTik, Proxmox HA, Hikvision Enterprise', 'Pembangunan ruang server redundancy dengan konektivitas fiber optik dan monitoring keamanan terpusat.', 'from-slate-800 to-blue-900', 1, '2026-12-02 02:40:21', '2026-12-02 09:24:04', 'portfolios/BkvolyPOyax0kgozRPSpodLPDo4qnXrngGGZsGhC.jpg', 'pembuatan website', NULL, NULL, NULL, NULL, NULL),
(5, 'RS Harapan Medika', 'Audit Keamanan Siber & Pengadaan 40 Unit Workstation', 'Hardware', '2026', 'Firewall FortiGate, Dell OptiPlex Pro', 'Penguatan keamanan jaringan rekam medis elektronik sekaligus peremajaan komputer unit layanan pasien.', 'from-sky-600 to-blue-800', 1, '2026-12-02 02:40:21', '2026-12-03 01:45:44', 'portfolios/yqT80VAosRmFMEVmLJkABT7jgpfsG0XyubSaOfL6.jpg', 'pembuatan website', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'code-2',
  `items` json NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `items_en` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category`, `title`, `description`, `icon`, `items`, `is_active`, `is_featured`, `sort_order`, `created_at`, `updated_at`, `title_en`, `description_en`, `items_en`) VALUES
(1, 'SOFTWARE', 'Pengembangan Software', 'Solusi perangkat lunak kustom yang skalabel dan terintegrasi untuk mempercepat proses bisnis perusahaan.', 'code-2', '[\"Website\", \"Aplikasi Mobile\", \"Sistem ERP\", \"Aplikasi Custom\"]', 0, 1, 1, '2026-12-02 02:40:21', '2026-12-04 08:40:51', NULL, NULL, NULL),
(2, 'INFRASTRUKTUR', 'Infrastruktur & Jaringan', 'Perancangan, instalasi, serta pengamanan infrastruktur IT handal dengan jaminan uptime tinggi.', 'server', '[\"Instalasi Jaringan\", \"Server & Cloud\", \"CCTV\", \"Keamanan Siber\"]', 1, 1, 2, '2026-12-02 02:40:21', '2026-12-02 02:40:21', NULL, NULL, NULL),
(3, 'KONSULTASI', 'Konsultasi & Dukungan', 'Pendampingan strategis transformasi digital, pemeliharaan sistem berkala, dan pelatihan tim internal.', 'headphones', '[\"Konsultasi IT\", \"Maintenance\", \"Helpdesk\", \"Pelatihan\"]', 1, 0, 3, '2026-12-02 02:40:21', '2026-12-02 02:40:21', NULL, NULL, NULL),
(4, 'HARDWARE', 'Pengadaan Hardware', 'Penyediaan perangkat keras perusahaan bergaransi resmi dengan spesifikasi sesuai kebutuhan operasional.', 'cpu', '[\"PC & Workstation\", \"Server Enterprise\", \"Perangkat Jaringan\", \"Garansi Resmi\"]', 1, 0, 4, '2026-12-02 02:40:21', '2026-12-02 02:40:21', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('kBzdPLPra2vzS3hAK82XcqSDjuBp6tpG8tNiXByO', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiQUp5em04eGRkSEJnZmZhb2xVSXg2R2xwd3JSZnA5ZVpBTTJ3UklUSSI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0MToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3N5c3RlbS1zdGF0dXMiO3M6NToicm91dGUiO3M6MTk6ImFkbWluLnN5c3RlbS1zdGF0dXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjMyOiJuYXR1c2lfdmlzaXRfcmVjb3JkZWRfMjAyNi0xMi0xMCI7YjoxO3M6ODoiY21zX2xhbmciO3M6MjoiSUQiO30=', 1796895394);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'company_name', 'CV Natusi Solusindo', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(2, 'brand_short', 'Natusi', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(3, 'tagline', 'Software House & Hardware Supplier Terpercaya', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(4, 'email', 'contact@natusi.co.id', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(5, 'phone', '+62 819-3884-5765', '2026-12-02 02:40:21', '2026-12-03 07:32:30'),
(6, 'whatsapp', '6281256601234', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(7, 'address', 'Perum Griya Permata Meri Baypass Blok B1 No 4, Mergelo, Meri, Kec. Magersari, Kota Mojokerto, Jawa Timur 61328', '2026-12-02 02:40:21', '2026-12-03 07:32:30'),
(8, 'work_hours', 'Senin - Jumat, 08:30 - 17:30 WIB', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(9, 'social_instagram', 'https://instagram.com/natusi.solusindo', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(10, 'social_linkedin', 'https://linkedin.com/company/cv-natusi-solusindo', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(11, 'social_youtube', 'https://youtube.com/@natusitech', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(12, 'social_tiktok', 'https://tiktok.com/@natusi.id', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(13, 'default_lang', 'ID', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(14, 'enable_en', '1', '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(15, 'google_maps_url', 'https://maps.app.goo.gl/ZjiyVDwZZZLqgZf78', '2026-12-03 07:32:30', '2026-12-03 07:32:30'),
(16, 'education_programs', '[{\"title\":\"SEMUA BISA MAGANG\",\"description\":\"CV Natusi membuka kesempatan magang bagi pelajar, mahasiswa, dan peserta umum yang ingin memperoleh pengalaman kerja serta mengembangkan keterampilan di bidang teknologi informasi. Calon peserta dapat melakukan pendaftaran melalui website Absensi Magang Natusi. Setiap pengajuan akan ditinjau oleh admin dan informasi hasil seleksi akan disampaikan sesuai ketentuan yang berlaku.\",\"image_path\":\"education\\/programs\\/KzTYw9N0EbljpIJK1Jn5Jki08EaIslhsDks37Uyd.jpg\",\"button_label\":\"LINK PENDAFTARAN\",\"button_url\":\"https:\\/\\/natusi.co.id\\/\"},{\"title\":\"BOOTCAMP BRONZE\",\"description\":\"Ikuti pelatihan pemrograman privat di BootCamp by Natusi: 2 sesi per minggu, pukul 08.00–14.00, sesuai jadwal Anda. Dipandu pengajar berpengalaman dengan materi berkualitas. Raih keahlian coding Anda sekarang!\",\"image_path\":null,\"button_label\":\"LINK PENDAFTARAN\",\"button_url\":\"https:\\/\\/natusi.co.id\\/\"},{\"title\":\"BOOTCAMP PLUS\",\"description\":\"Ikuti kelas khusus BootCamp by Natusi selama 5 bulan untuk belajar Website Programming dan Mobile Development (Android & iOS). Dapatkan arahan praktis dari pengajar profesional dan berpengalaman. Mulai dari analisis hingga produksi, dengan sesi intensif setiap minggu.\",\"image_path\":null,\"button_label\":null,\"button_url\":null},{\"title\":\"BOOTCAMP ENTERPRIZE\",\"description\":\"Ikuti kelas 10 bulan untuk belajar Website & Mobile (Android & iOS) Development, dari analisis hingga produksi. Dapatkan sesi dengan Owner startup, magang 2 bulan di Natusi, buku materi, pengajar profesional, sertifikat keahlian, dan jaminan kerja.\",\"image_path\":null,\"button_label\":null,\"button_url\":null}]', '2026-12-06 13:25:41', '2026-12-06 13:27:05');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `division` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `initials` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `name`, `role`, `division`, `initials`, `email`, `is_active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES
(1, 'Aif Rakhman Hadi', 'Direktur Utama', 'Manajemen', 'NR', 'arif@natusi.co.id', 1, 1, '2026-12-02 02:40:21', '2026-12-03 07:17:38', 'team-members/v9AWEMgY6mm16TrsmRHf8wYPIaPa4mDC03xzRosa.webp'),
(7, 'Silvia Anggraini', 'Programmer', 'Engineering', 'SA', 'silvia@natusi.co.id', 1, 7, '2026-12-02 02:40:21', '2026-12-02 09:08:02', 'team-members/QuNGouCH32T53VGmHEHg6dIM6J0oWaJC1GvLzt2c.webp'),
(20, 'Bagus Fery Ananta', 'Programmer', 'Engineering', '', '', 1, 8, '2026-12-02 09:10:46', '2026-12-02 09:10:46', 'team-members/YUZoTTs31Xb80KBnWKAB70mg3q21TaKkSXMimHZI.webp'),
(21, 'Dessy Istuning Tyas', 'HRD', 'Manajemen', '', '', 1, 9, '2026-12-02 09:11:19', '2026-12-04 03:07:44', 'team-members/EJIa1YsRK917kp40GDwNxZXeeotDRbrrZkRqpA6o.webp'),
(22, 'Ayu Listiyo Wati', 'Progamer', 'Engineering', '', '', 1, 10, '2026-12-02 09:13:24', '2026-12-02 09:13:24', 'team-members/7hpeCOOIGKoaTTKOlnoB3qg3B0ZVlZ7z7ZnDIrYZ.webp'),
(23, 'Muchammad Avif Firdaus', 'Programmer', 'Engineering', '', '', 1, 11, '2026-12-02 09:14:14', '2026-12-02 09:14:14', 'team-members/LCUbdYOdMWRKJ0eoFjhdLKrU6MmpfgxuDAd1oPbn.webp'),
(24, 'Fimandani', 'Om e arek arek', 'Manajemen', '', '', 1, 12, '2026-12-02 09:14:49', '2026-12-03 07:14:34', 'team-members/aCAYa72XWBv11pBClJyaInBu0yJWgLTtm3eXRn92.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Editor Konten & Portofolio',
  `initials` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `initials`, `is_active`, `last_login_at`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Arif Rahkman Hadi', 'arif@natusi.co.id', 'Super Admin', 'AR', 1, '2026-12-08 04:26:28', NULL, '$2y$12$yYCgTiu9gMBbII7qhJAYIujwTc5a0mhte0fyOX0kJlSq2CE5oEhLm', 'nv55ApbW9txVXwAqrTHsFnbN31u0ZWe8BvmI0ltIPiTDrR0md23cskyaYq9G', '2026-12-02 02:40:21', '2026-12-08 04:26:28'),
(2, 'Adi Kusma', 'adi.kusma@natusi.co.id', 'Editor Konten & Portofolio', 'AK', 1, '2026-12-02 00:40:21', NULL, '$2y$12$OVs/Q9/IdKpEn08NXpefXeYBlEeajTVDS2MLHVCZtXYOC.Pa3NODC', NULL, '2026-12-02 02:40:21', '2026-12-02 02:40:21'),
(3, 'Rina Marlina', 'rina@natusi.co.id', 'Admin Edukasi & HR', 'RM', 1, '2026-12-01 02:40:21', NULL, '$2y$12$ebD0vWm5mX7ZqrI/nyqMTeMHqYAlLgLVbBj.WDitbMDS2/pT1PEfG', NULL, '2026-12-02 02:40:21', '2026-12-02 02:40:21');

-- --------------------------------------------------------

--
-- Table structure for table `website_visits`
--

CREATE TABLE `website_visits` (
  `id` bigint UNSIGNED NOT NULL,
  `session_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_path` varchar(2048) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_visits`
--

INSERT INTO `website_visits` (`id`, `session_id`, `ip_hash`, `page_path`, `created_at`, `updated_at`) VALUES
(1, '69dd975b704d119f555b1aaf89229814fad95588c11b7944ffc2f95b14605edc', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 03:02:44', '2026-12-02 03:02:44'),
(2, 'db14f7f138aaa87438c4f7254e51a4d8de780596b81eb2583741350c9c6e3b5d', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 03:41:36', '2026-12-02 03:41:36'),
(3, '1e6e78ead925289f12214341376208761ebe9f39fd8d84893cc5880b4af718e7', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 03:45:24', '2026-12-02 03:45:24'),
(4, 'a784a8f34118aef18204e8c4f8db096cd9fc452bb613fbcc43f24e13d3e9776b', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 03:49:49', '2026-12-02 03:49:49'),
(5, '6426071fa6aafe559e33af0fc851f3071fde5fc6ef55f72763c964cf2324aefb', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 04:23:42', '2026-12-02 04:23:42'),
(6, 'e3cb7ada80bb3729ddedfd72e40a3a312489c7c21ec6fc8a81fe75aeee792adf', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 04:58:27', '2026-12-02 04:58:27'),
(7, '5129fae933c912aa39098819a920db4c809501d5cc9d70f10331382f6647ddae', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 04:59:29', '2026-12-02 04:59:29'),
(8, '4548123f9bc5d7e72a25ae6451299a898ea178c82eaeec39228a9346d6ccf754', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 05:00:08', '2026-12-02 05:00:08'),
(9, '465417c0ab236d02899244070c5f782516444639a94c682b28365f84cd82bcde', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 05:00:48', '2026-12-02 05:00:48'),
(10, '131d15d461454639f8a756f38c23b9012be981b136eea30a4a1854ed18c76815', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 05:23:15', '2026-12-02 05:23:15'),
(11, '29b128ca052e186b42be5fc539a40197c18c9c3d0856f5642b7902395e10e8e3', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 05:25:05', '2026-12-02 05:25:05'),
(12, 'cbaa698f792b3104a0d3944b04384c04b19b4253c98a3d8d6de62bea62d6c47e', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:03:32', '2026-12-02 06:03:32'),
(13, 'cf6a13d0e853a1c1033d114769cc7160ab56c02ff3953d2a0161bba2c734918f', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:04:03', '2026-12-02 06:04:03'),
(14, '9eb13c768d195f1d5cf95986534cfb144698d2bed36d5b2ea19b5e4638dff3d9', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:04:35', '2026-12-02 06:04:35'),
(15, 'bbe6ddea56ed37034827e38c4d7e562dbfa679538b069fd1098388a7e47f88a8', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:05:32', '2026-12-02 06:05:32'),
(16, '768355ea464afa899e5b3b6f7dda7c5b6920234930095e6ea284209f0ba2198b', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:17:41', '2026-12-02 06:17:41'),
(17, 'd37a941636ea3febc259dc0622c306e7a7ef478c603157a7f1db656809ce340d', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:20:05', '2026-12-02 06:20:05'),
(18, '7b71617a87b5ac1086e0d008fa10ec8e8cab3b37daf5ad0ae4ff349ac32148cd', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:22:18', '2026-12-02 06:22:18'),
(19, '01a0d52151431215a0a35f8a9f85e52fa1a82c31fee27d5f45d2bae06378629e', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-02 06:24:55', '2026-12-02 06:24:55'),
(20, '9ac1471ed050a57a4b30c52953d016971c655eb5b2937752ea069721889a886a', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-03 01:42:31', '2026-12-03 01:42:31'),
(21, 'f366ad5143d848f4c03c44ace75727a4f4b8dd80d8eea5aa89b8e55df2850db9', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-03 01:53:06', '2026-12-03 01:53:06'),
(22, '9cbdca221a79a51feab5f5ab84bce578731966d31e4265773ee678b4a1b92ee7', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-03 02:48:09', '2026-12-03 02:48:09'),
(23, 'ed8a921e0162845ce91b1931ee47acf9f223371a84f32d5b0c807c6098532e3e', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-03 02:49:47', '2026-12-03 02:49:47'),
(24, '10f4fb82646b897b17ece6eb319029ed8c3de4703a631dde7dd9d89592a39c08', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-03 02:50:05', '2026-12-03 02:50:05'),
(25, 'dd0c76fe6ea5746aad363e46f0a8cedcfeb444e6a38f57246474a0c42241fd86', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-03 07:09:22', '2026-12-03 07:09:22'),
(26, '232f4d1d42d85aa7c907e469c1721e3f23627be607cc4fc48e05d3d41f3d785a', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-04 02:47:43', '2026-12-04 02:47:43'),
(27, '3810268af72af56386ddb169eda7b792d8e15030b20202f8078ff9d2272b726b', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-04 08:40:56', '2026-12-04 08:40:56'),
(28, '71f286cf73f0c3eb1888d0e16caac53d1bdaf460b17026f88f1230a5f6c5ac5e', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-06 12:54:40', '2026-12-06 12:54:40'),
(29, '6c5c792dbc7cc8ef6cfcf5f88390a669aaeb12ed2e7855b8a77bdacd30a9cb17', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-06 14:05:14', '2026-12-06 14:05:14'),
(30, '81bac6e0d9d557870e0a70091d8f2b993008c94f44fa20e1d655bbe228e360e6', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-08 03:45:27', '2026-12-08 03:45:27'),
(31, 'd90ff3b05175621ad8b26895cd145301e2f97981c9a74b2c65c5d657b09e68f3', '12ca17b49af2289436f303e0166030a21e525d266e209267433801a8fd4071a0', '/', '2026-12-10 09:17:47', '2026-12-10 09:17:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `consultation_messages`
--
ALTER TABLE `consultation_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `edu_applicants`
--
ALTER TABLE `edu_applicants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `edu_steps`
--
ALTER TABLE `edu_steps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `home_about_contents`
--
ALTER TABLE `home_about_contents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `home_about_contents_lang_unique` (`lang`);

--
-- Indexes for table `home_about_offerings`
--
ALTER TABLE `home_about_offerings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_about_offerings_lang_index` (`lang`);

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
  ADD KEY `job_applications_job_vacancy_id_status_index` (`job_vacancy_id`,`status`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_vacancies`
--
ALTER TABLE `job_vacancies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `legal_documents`
--
ALTER TABLE `legal_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_replies_consultation_message_id_foreign` (`consultation_message_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `website_visits`
--
ALTER TABLE `website_visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `website_visits_session_id_created_at_index` (`session_id`,`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `consultation_messages`
--
ALTER TABLE `consultation_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `edu_applicants`
--
ALTER TABLE `edu_applicants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `edu_steps`
--
ALTER TABLE `edu_steps`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_about_contents`
--
ALTER TABLE `home_about_contents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `home_about_offerings`
--
ALTER TABLE `home_about_offerings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_vacancies`
--
ALTER TABLE `job_vacancies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `legal_documents`
--
ALTER TABLE `legal_documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `message_replies`
--
ALTER TABLE `message_replies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `portfolios`
--
ALTER TABLE `portfolios`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `website_visits`
--
ALTER TABLE `website_visits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_job_vacancy_id_foreign` FOREIGN KEY (`job_vacancy_id`) REFERENCES `job_vacancies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_replies`
--
ALTER TABLE `message_replies`
  ADD CONSTRAINT `message_replies_consultation_message_id_foreign` FOREIGN KEY (`consultation_message_id`) REFERENCES `consultation_messages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
