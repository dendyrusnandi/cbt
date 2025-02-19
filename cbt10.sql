-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2025 at 05:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cbt10`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_admin` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama_admin`, `email`, `password`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Gibran', 'admin@gmail.com', '$2y$12$BRGZoLRBlo1.inrN6T4fOuWHbmp5kHXZimCNIcJ/Zc7FbjOX1mXsy', 'default.png', 1, 1, '2024-04-05 04:11:58', '2024-04-05 04:11:58');

-- --------------------------------------------------------

--
-- Table structure for table `bank_soal`
--

CREATE TABLE `bank_soal` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jenis` int(11) NOT NULL,
  `total_soal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_soal`
--

INSERT INTO `bank_soal` (`id`, `kode`, `guru_id`, `nama`, `jenis`, `total_soal`, `created_at`, `updated_at`) VALUES
(7, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 6, 'Matematika IPS1 Subjektif', 1, 5, '2025-02-19 06:18:04', '2025-02-19 06:19:17'),
(8, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 6, 'Matematika IPS1 Objektif', 14, 8, '2025-02-19 06:19:42', '2025-02-19 06:19:42');

-- --------------------------------------------------------

--
-- Table structure for table `detail_bank_essay`
--

CREATE TABLE `detail_bank_essay` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `soal` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_bank_essay`
--

INSERT INTO `detail_bank_essay` (`id`, `kode`, `soal`) VALUES
(15, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?'),
(16, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.'),
(17, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.'),
(18, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?'),
(19, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.');

-- --------------------------------------------------------

--
-- Table structure for table `detail_bank_pg`
--

CREATE TABLE `detail_bank_pg` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `soal` longtext NOT NULL,
  `pg_1` longtext NOT NULL,
  `pg_2` longtext NOT NULL,
  `pg_3` longtext NOT NULL,
  `pg_4` longtext NOT NULL,
  `pg_5` longtext NOT NULL,
  `jawaban` longtext NOT NULL,
  `tipe_soal` int(11) DEFAULT NULL,
  `bobot` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_bank_pg`
--

INSERT INTO `detail_bank_pg` (`id`, `kode`, `soal`, `pg_1`, `pg_2`, `pg_3`, `pg_4`, `pg_5`, `jawaban`, `tipe_soal`, `bobot`) VALUES
(41, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Berapakah hasil dari 5 x 5', 'A. 50', 'B. 60', 'C. 70', 'D. 75', 'E. 25', 'E', 1, NULL),
(42, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Berapakah hasil dari 7 x 7', 'A. 48', 'B. 49', 'C. 47', 'D. 21', 'E. 24', 'B', 1, NULL),
(43, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Bilangan berikut yang merupakan bilangan genap adalah ....', 'A. 20', 'B. 26', 'C. 32', 'D. 13', 'E. 11', 'ABC', 11, NULL),
(44, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Bilangan berikut yang merupakan bilangan ganjil adalah ....', 'A. 11', 'B. 12', 'C. 13', 'D. 44', 'E. 46', 'AC', 11, NULL),
(45, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', '125 + 25 = 150', 'B. Benar', 'S. Salah', '', '', '', 'B', 12, NULL),
(46, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Bentuk bangun datar segitiga memiliki 4 sisi.', 'B. Benar', 'S. Salah', '', '', '', 'S', 12, NULL),
(47, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Cocokanlah pernyataan perkalian dibawah ini :', 'A. 1 x 1 = ?A. 1\nB. 2 x 2 = ?B. 4\nC. 3 x 3 = ?C. 9\nD. 4 x 4 = ?D. 16\nE. 5 x 5 = ?E. 25\nF. 6 x 6 = ?F. 36\nG. 7 x 7 = ?G. 49\nH. 8 x 8 = ?H. 64\nI. 9 x 9 = ?I. 81\n', '0. 11\n1. 24\n2. 33', '', '', '', '', 13, 9),
(48, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', 13, 6);

-- --------------------------------------------------------

--
-- Table structure for table `detail_essay`
--

CREATE TABLE `detail_essay` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `soal` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_essay`
--

INSERT INTO `detail_essay` (`id`, `kode`, `soal`, `created_at`, `updated_at`) VALUES
(1, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 'Rumus Kalkulus ?', NULL, NULL),
(2, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', '<p>Rumus Geometry ?</p>', NULL, NULL),
(3, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', '<p>Penemu aljabar ?</p>', NULL, NULL),
(4, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 'Jarak antara bumi dan matahari ?', NULL, NULL),
(5, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', '<p>Rumus kecepatan cahaya ?</p>', NULL, NULL),
(6, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(7, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(8, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(9, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(10, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(11, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(12, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(13, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(14, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(15, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(16, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(17, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(18, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(19, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(20, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(21, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(22, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(23, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(24, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(25, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_ujian`
--

CREATE TABLE `detail_ujian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `soal` longtext NOT NULL,
  `pg_1` varchar(1000) NOT NULL,
  `pg_2` varchar(1000) NOT NULL,
  `pg_3` varchar(1000) NOT NULL,
  `pg_4` varchar(255) NOT NULL,
  `pg_5` varchar(255) NOT NULL,
  `jawaban` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tipe_soal` int(11) DEFAULT NULL,
  `bobot` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_ujian`
--

INSERT INTO `detail_ujian` (`id`, `kode`, `soal`, `pg_1`, `pg_2`, `pg_3`, `pg_4`, `pg_5`, `jawaban`, `created_at`, `updated_at`, `tipe_soal`, `bobot`) VALUES
(45, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Berapakah hasil dari 5 x 5', 'A. 50', 'B. 60', 'C. 70', 'D. 75', 'E. 25', 'E', NULL, NULL, 1, NULL),
(46, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Berapakah hasil dari 7 x 7', 'A. 48', 'B. 49', 'C. 47', 'D. 21', 'E. 24', 'B', NULL, NULL, 1, NULL),
(47, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Bilangan berikut yang merupakan bilangan genap adalah ....', 'A. 20', 'B. 26', 'C. 32', 'D. 13', 'E. 11', 'ABC', NULL, NULL, 11, NULL),
(48, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Bilangan berikut yang merupakan bilangan ganjil adalah ....', 'A. 11', 'B. 12', 'C. 13', 'D. 44', 'E. 46', 'AC', NULL, NULL, 11, NULL),
(49, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', '125 + 25 = 150', 'B. Benar', 'S. Salah', '', '', '', 'B', NULL, NULL, 12, NULL),
(50, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Bentuk bangun datar segitiga memiliki 4 sisi.', 'B. Benar', 'S. Salah', '', '', '', 'S', NULL, NULL, 12, NULL),
(51, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Cocokanlah pernyataan perkalian dibawah ini :', 'A. 1 x 1 = ?A. 1\nB. 2 x 2 = ?B. 4\nC. 3 x 3 = ?C. 9\nD. 4 x 4 = ?D. 16\nE. 5 x 5 = ?E. 25\nF. 6 x 6 = ?F. 36\nG. 7 x 7 = ?G. 49\nH. 8 x 8 = ?H. 64\nI. 9 x 9 = ?I. 81\n', '0. 11\n1. 24\n2. 33', '', '', '', '', NULL, NULL, 13, 9),
(52, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', NULL, NULL, 13, 6);

-- --------------------------------------------------------

--
-- Table structure for table `email_settings`
--

CREATE TABLE `email_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notif_akun` int(11) NOT NULL DEFAULT 1,
  `notif_materi` int(11) NOT NULL DEFAULT 1,
  `notif_tugas` int(11) NOT NULL DEFAULT 1,
  `notif_ujian` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_settings`
--

INSERT INTO `email_settings` (`id`, `notif_akun`, `notif_materi`, `notif_tugas`, `notif_ujian`, `created_at`, `updated_at`) VALUES
(1, 0, 0, 0, 0, '2022-11-14 17:00:00', '2022-11-15 09:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `essay_siswa`
--

CREATE TABLE `essay_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `detail_ujian_id` int(11) NOT NULL,
  `kode` varchar(255) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `jawaban` longtext DEFAULT NULL,
  `ragu` tinyint(1) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `essay_siswa`
--

INSERT INTO `essay_siswa` (`id`, `detail_ujian_id`, `kode`, `siswa_id`, `jawaban`, `ragu`, `nilai`) VALUES
(1, 1, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 1, NULL, NULL, NULL),
(2, 2, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 1, NULL, NULL, NULL),
(3, 3, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 1, NULL, NULL, NULL),
(4, 4, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 1, NULL, NULL, NULL),
(5, 5, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 1, NULL, NULL, NULL),
(6, 11, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 1, '50000', NULL, NULL),
(7, 12, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 1, '80', NULL, NULL),
(8, 13, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 1, '8', NULL, NULL),
(9, 14, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 1, NULL, 1, NULL),
(10, 15, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 1, NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_guru` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `nama_guru`, `gender`, `email`, `password`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ayu rahayu', 'Perempuan', 'ayu@gmail.com', '$2y$10$HZTuHk6eu/a41QEs6lnKx.ntS5t37ZX29Ge8zSOLLk20DV/Fk5T5O', 'default.png', 2, 1, '2024-04-04 19:08:02', '2024-04-04 19:08:02'),
(2, 'Boby yunus', 'Laki - Laki', 'boby@gmail.com', '$2y$10$sJprQ2fHnPgtUJGtc48oIutDzcXYI0Ps4DVDHpZXj/tGBKiMmKsoS', 'default.png', 2, 1, '2024-04-04 19:08:02', '2024-04-04 19:08:02'),
(3, 'Dwi', 'Laki - Laki', 'dc@gmail.com', '$2y$10$fteTQh7i.0gohr3Pq4.4NeVFE3RZ7N7bpK0tPITxx4/XPrI24cd2q', 'default.png', 2, 1, '2024-04-04 19:08:02', '2024-04-04 19:08:02'),
(4, 'Raya Caturita Metsy', 'Perempuan', 'raya@gmail.com', '$2y$10$Dz3mxJMd4dneJmRXReF0F.Za535hur.N7INN89I.Z9qLkV3YDi78a', 'default.png', 2, 1, '2024-04-04 19:08:02', '2024-04-04 19:08:02'),
(5, 'Nabila', 'Perempuan', 'nabila@gmail.com', '$2y$10$UsTsvZ0dV5uFqitQK/dPhubzH1MHwr6T7xg9RrDvdBbEQ/NCyIJNS', 'default.png', 2, 1, '2024-04-04 19:08:02', '2024-04-04 19:08:02'),
(6, 'dendy', 'Laki - Laki', 'dendy.rusnandi@gmail.com', '$2y$12$BRGZoLRBlo1.inrN6T4fOuWHbmp5kHXZimCNIcJ/Zc7FbjOX1mXsy', 'default.png', 2, 1, '2025-02-19 03:02:15', '2025-02-19 03:02:41');

-- --------------------------------------------------------

--
-- Table structure for table `gurukelas`
--

CREATE TABLE `gurukelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gurukelas`
--

INSERT INTO `gurukelas` (`id`, `guru_id`, `kelas_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 4, 1, NULL, NULL),
(3, 4, 2, NULL, NULL),
(4, 6, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gurumapel`
--

CREATE TABLE `gurumapel` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gurumapel`
--

INSERT INTO `gurumapel` (`id`, `guru_id`, `mapel_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 4, 2, NULL, NULL),
(3, 4, 3, NULL, NULL),
(4, 6, 1, NULL, NULL);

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
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `created_at`, `updated_at`) VALUES
(1, 'IPS1', NULL, NULL),
(2, 'IPS2', NULL, NULL),
(3, 'IPS3', NULL, NULL),
(4, 'KELAS VII A', NULL, NULL),
(5, 'KELAS VII B', NULL, NULL),
(6, 'KELAS VII C', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_mapel` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id`, `nama_mapel`, `created_at`, `updated_at`) VALUES
(1, 'Matematika', NULL, NULL),
(2, 'Fisika', NULL, NULL),
(3, 'Algoritma Pemrograman', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `nama_materi` varchar(255) NOT NULL,
  `teks` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `key` varchar(255) NOT NULL,
  `kode` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pg_siswa`
--

CREATE TABLE `pg_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `detail_ujian_id` int(11) NOT NULL,
  `kode` varchar(255) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `jawaban` varchar(255) DEFAULT NULL,
  `benar` tinyint(1) DEFAULT NULL,
  `ragu` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nis` varchar(255) NOT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama_siswa`, `gender`, `kelas_id`, `email`, `password`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '00001', 'system', 'Laki - Laki', 1, 'systemparanoid003@gmail.com', '$2y$12$wlJCo6GJt2A9sFC5FLQM9eJ5vt42r9ZeFLEfIqskCiPdya5xUWcgK', 'default.png', 3, 1, '2025-02-19 03:37:47', '2025-02-19 03:39:31'),
(2, '00002', 'syska', 'Laki - Laki', 1, 'siskababbysmile@gmail.com', '$2y$12$w21QDT/NiXNaVeEQJWgmW.Hhz8A1THERJuWJ0E1ZhHwZb2ij8Eyk6', 'default.png', 3, 1, '2025-02-19 07:27:08', '2025-02-19 07:27:08'),
(3, '134', 'rizalqf', 'Laki - Laki', 1, 'rizalqf@gmail.com', '$2y$12$3mlnP7Bp19Qq77NBFYgtj.OuVzlhEmjuzxvhofsfqdI5ByjOUQzN2', 'default.png', 3, 1, '2025-02-19 16:06:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tokens`
--

INSERT INTO `tokens` (`id`, `token`, `email`, `key`, `role`, `created_at`, `updated_at`) VALUES
(3, 'KbxMdBliMtn6Nu9lSzJjmfoIPPCgs42M5vzMt6Yd', 'siskababbysmile@gmail.com', 'aktivasi', 3, '2025-02-19 07:27:08', '2025-02-19 07:27:08'),
(4, 'z0eH2V8IvJeXxelCHKNvCsfocakSFH9NmqBogFk4', 'siskababbysmile@gmail.com', 'password', 3, '2025-02-19 07:33:06', '2025-02-19 07:33:06');

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `nama_tugas` varchar(255) NOT NULL,
  `teks` longtext NOT NULL,
  `due_date` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tugas_siswa`
--

CREATE TABLE `tugas_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `teks` longtext DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `date_send` varchar(255) DEFAULT NULL,
  `is_telat` tinyint(1) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL,
  `catatan_guru` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ujian`
--

CREATE TABLE `ujian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jenis` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `jam` int(11) NOT NULL,
  `menit` int(11) NOT NULL,
  `acak` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ujian`
--

INSERT INTO `ujian` (`id`, `kode`, `nama`, `jenis`, `guru_id`, `kelas_id`, `mapel_id`, `jam`, `menit`, `acak`, `created_at`, `updated_at`) VALUES
(11, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 'Ujian Matematika IPS1', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(12, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Ujian Matematika IPS1 Essai', 1, 6, 1, 1, 1, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `userchat`
--

CREATE TABLE `userchat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `chat` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `waktu_ujian`
--

CREATE TABLE `waktu_ujian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `waktu_berakhir` varchar(255) DEFAULT NULL,
  `selesai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `waktu_ujian`
--

INSERT INTO `waktu_ujian` (`id`, `kode`, `siswa_id`, `waktu_berakhir`, `selesai`) VALUES
(13, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 1, NULL, NULL),
(14, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 2, NULL, NULL),
(15, 'AWaxDqjmV4UAXNB5qa2aDZRNlPql3T', 3, NULL, NULL),
(16, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 1, NULL, NULL),
(17, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 2, NULL, NULL),
(18, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 3, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `bank_soal`
--
ALTER TABLE `bank_soal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bank_soal_kode_unique` (`kode`);

--
-- Indexes for table `detail_bank_essay`
--
ALTER TABLE `detail_bank_essay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_bank_pg`
--
ALTER TABLE `detail_bank_pg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_essay`
--
ALTER TABLE `detail_essay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_settings`
--
ALTER TABLE `email_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `essay_siswa`
--
ALTER TABLE `essay_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_email_unique` (`email`);

--
-- Indexes for table `gurukelas`
--
ALTER TABLE `gurukelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gurumapel`
--
ALTER TABLE `gurumapel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pg_siswa`
--
ALTER TABLE `pg_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD UNIQUE KEY `siswa_email_unique` (`email`);

--
-- Indexes for table `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tugas_siswa`
--
ALTER TABLE `tugas_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `userchat`
--
ALTER TABLE `userchat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `waktu_ujian`
--
ALTER TABLE `waktu_ujian`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bank_soal`
--
ALTER TABLE `bank_soal`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `detail_bank_essay`
--
ALTER TABLE `detail_bank_essay`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `detail_bank_pg`
--
ALTER TABLE `detail_bank_pg`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `detail_essay`
--
ALTER TABLE `detail_essay`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `email_settings`
--
ALTER TABLE `email_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `essay_siswa`
--
ALTER TABLE `essay_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gurukelas`
--
ALTER TABLE `gurukelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gurumapel`
--
ALTER TABLE `gurumapel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pg_siswa`
--
ALTER TABLE `pg_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tugas_siswa`
--
ALTER TABLE `tugas_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `userchat`
--
ALTER TABLE `userchat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `waktu_ujian`
--
ALTER TABLE `waktu_ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
