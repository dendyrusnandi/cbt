-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 12:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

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
  `id` bigint UNSIGNED NOT NULL,
  `nama_admin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` int NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama_admin`, `email`, `password`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin SMP IT INSAN SEJAHTERA', 'it@smpitinsansejahtera.sch.id', '$2y$12$BRGZoLRBlo1.inrN6T4fOuWHbmp5kHXZimCNIcJ/Zc7FbjOX1mXsy', 'default.png', 1, 1, '2024-04-05 04:11:58', '2025-03-01 03:11:24'),
(2, 'Admin', 'admin@admin.com', '$2y$12$Uw8FXY3eoYD/osJFJ49U6OLpSApjteZqokbtfOI9lMQhwGZdtJqX.', 'default.png', 1, 1, '2026-05-24 02:59:59', '2026-05-24 02:59:59');

-- --------------------------------------------------------

--
-- Table structure for table `bank_soal`
--

CREATE TABLE `bank_soal` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` int NOT NULL,
  `total_soal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bank_soal`
--

INSERT INTO `bank_soal` (`id`, `kode`, `guru_id`, `nama`, `jenis`, `total_soal`, `created_at`, `updated_at`) VALUES
(7, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 6, 'Matematika IPS1 Subjektif', 1, 5, '2025-02-19 06:18:04', '2025-02-19 06:19:17'),
(8, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 6, 'Matematika IPS1 Objektif', 14, 8, '2025-02-19 06:19:42', '2025-02-19 06:19:42'),
(9, 'PwyTOjULyDiVU6SKTHvOoNSo5KLP5V', 6, 'soal esai', 1, 1, '2025-02-27 17:08:07', '2025-02-27 17:08:07'),
(10, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 6, 'excel', 14, 8, '2025-02-27 17:08:21', '2025-02-27 17:08:21');

-- --------------------------------------------------------

--
-- Table structure for table `detail_bank_essay`
--

CREATE TABLE `detail_bank_essay` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `soal` longtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_bank_essay`
--

INSERT INTO `detail_bank_essay` (`id`, `kode`, `soal`) VALUES
(15, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?'),
(16, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.'),
(17, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.'),
(18, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?'),
(19, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.'),
(20, 'PwyTOjULyDiVU6SKTHvOoNSo5KLP5V', '<p>tes</p>');

-- --------------------------------------------------------

--
-- Table structure for table `detail_bank_pg`
--

CREATE TABLE `detail_bank_pg` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `soal` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_1` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_2` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_3` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_4` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_5` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_soal` int DEFAULT NULL,
  `bobot` int DEFAULT NULL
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
(48, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', 13, 6),
(49, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Berapakah hasil dari 5 x 5', 'A. 50', 'B. 60', 'C. 70', 'D. 75', 'E. 25', 'E', 1, NULL),
(50, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Berapakah hasil dari 7 x 7', 'A. 48', 'B. 49', 'C. 47', 'D. 21', 'E. 24', 'B', 1, NULL),
(51, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Bilangan berikut yang merupakan bilangan genap adalah ....', 'A. 20', 'B. 26', 'C. 32', 'D. 13', 'E. 11', 'ABC', 11, NULL),
(52, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Bilangan berikut yang merupakan bilangan ganjil adalah ....', 'A. 11', 'B. 12', 'C. 13', 'D. 44', 'E. 46', 'AC', 11, NULL),
(53, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', '125 + 25 = 150', 'B. Benar', 'S. Salah', '', '', '', 'B', 12, NULL),
(54, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Bentuk bangun datar segitiga memiliki 4 sisi.', 'B. Benar', 'S. Salah', '', '', '', 'S', 12, NULL),
(55, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Cocokanlah pernyataan perkalian dibawah ini :', 'A. 1 x 1 = ?A. 1\nB. 2 x 2 = ?B. 4\nC. 3 x 3 = ?C. 9\nD. 4 x 4 = ?D. 16\nE. 5 x 5 = ?E. 25\nF. 6 x 6 = ?F. 36\nG. 7 x 7 = ?G. 49\nH. 8 x 8 = ?H. 64\nI. 9 x 9 = ?I. 81\n', '0. 11\n1. 24\n2. 33', '', '', '', '', 13, 9),
(56, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', 13, 6);

-- --------------------------------------------------------

--
-- Table structure for table `detail_essay`
--

CREATE TABLE `detail_essay` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `soal` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `kunci_jawaban` text COLLATE utf8mb4_unicode_ci,
  `bobot` tinyint UNSIGNED NOT NULL DEFAULT '10',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_essay`
--

INSERT INTO `detail_essay` (`id`, `kode`, `soal`, `kunci_jawaban`, `bobot`, `created_at`, `updated_at`) VALUES
(1, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 'Rumus Kalkulus ?', NULL, 10, NULL, NULL),
(2, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', '<p>Rumus Geometry ?</p>', NULL, 10, NULL, NULL),
(3, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', '<p>Penemu aljabar ?</p>', NULL, 10, NULL, NULL),
(4, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', 'Jarak antara bumi dan matahari ?', NULL, 10, NULL, NULL),
(5, '5fqMxSd32ARoZ2PyJiUpWvygpgFCGJ', '<p>Rumus kecepatan cahaya ?</p>', NULL, 10, NULL, NULL),
(6, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(7, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(8, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(9, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(10, '9ptzLYvwq9qyqhJv11xmYCRQS9VfSj', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(11, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(12, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(13, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(14, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(15, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(16, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(17, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(18, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(19, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(20, 'lyhxD4niVFauI3HsMhaRXZTTuAW9Je', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(21, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(22, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(23, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(24, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(25, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(26, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(27, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(28, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(29, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(30, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(31, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(32, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(33, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(34, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(35, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(36, 'inz0lBKOc8xKI5MdxGyaEuOtHY9zCN', '<p><img style=\"width: 1280px;\" src=\"http://ujian.smpitinsansejahtera.sch.id/assets/files/67c0997555bfa.jpg\"><br></p>', NULL, 10, NULL, NULL),
(37, 'Sh8p9FpZMlrAd6r3CUBbSr2ms0QL0e', '<p>sdfdf</p>', NULL, 10, NULL, NULL),
(38, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(39, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(40, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(41, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(42, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(43, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, 10, NULL, NULL),
(44, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, 10, NULL, NULL),
(45, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, 10, NULL, NULL),
(46, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, 10, NULL, NULL),
(47, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, 10, NULL, NULL),
(48, 'RdkBkewAqU6Jnpf9j8mr', 'Jelaskan apa yang dimaksud dengan bilangan prima dan berikan 3 contohnya!', 'Bilangan prima adalah bilangan asli yang hanya memiliki dua faktor yaitu 1 dan bilangan itu sendiri. Contoh bilangan prima adalah 2, 3, dan 5.', 10, '2026-05-23 12:15:16', '2026-05-23 12:15:16'),
(49, 'RdkBkewAqU6Jnpf9j8mr', 'Sebuah persegi panjang memiliki panjang 12 cm dan lebar 8 cm. Hitunglah luas dan kelilingnya!', 'Luas persegi panjang = panjang × lebar = 12 × 8 = 96 cm persegi. Keliling persegi panjang = 2 × (panjang + lebar) = 2 × (12 + 8) = 2 × 20 = 40 cm.', 10, '2026-05-23 12:15:16', '2026-05-23 12:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `detail_ujian`
--

CREATE TABLE `detail_ujian` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `soal` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_1` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_2` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_3` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_4` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pg_5` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tipe_soal` int DEFAULT NULL,
  `bobot` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_ujian`
--

INSERT INTO `detail_ujian` (`id`, `kode`, `soal`, `pg_1`, `pg_2`, `pg_3`, `pg_4`, `pg_5`, `jawaban`, `created_at`, `updated_at`, `tipe_soal`, `bobot`) VALUES
(61, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Berapakah hasil dari 5 x 5', 'A. 50', 'B. 60', 'C. 70', 'D. 75', 'E. 25', 'E', NULL, NULL, 1, NULL),
(62, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Berapakah hasil dari 7 x 7', 'A. 48', 'B. 49', 'C. 47', 'D. 21', 'E. 24', 'B', NULL, NULL, 1, NULL),
(63, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Bilangan berikut yang merupakan bilangan genap adalah ....', 'A. 20', 'B. 26', 'C. 32', 'D. 13', 'E. 11', 'ABC', NULL, NULL, 11, NULL),
(64, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Bilangan berikut yang merupakan bilangan ganjil adalah ....', 'A. 11', 'B. 12', 'C. 13', 'D. 44', 'E. 46', 'AC', NULL, NULL, 11, NULL),
(65, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', '125 + 25 = 150', 'B. Benar', 'S. Salah', '', '', '', 'B', NULL, NULL, 12, NULL),
(66, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Bentuk bangun datar segitiga memiliki 4 sisi.', 'B. Benar', 'S. Salah', '', '', '', 'S', NULL, NULL, 12, NULL),
(67, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Cocokanlah pernyataan perkalian dibawah ini :', 'A. 1 x 1 = ?A. 1\nB. 2 x 2 = ?B. 4\nC. 3 x 3 = ?C. 9\nD. 4 x 4 = ?D. 16\nE. 5 x 5 = ?E. 25\nF. 6 x 6 = ?F. 36\nG. 7 x 7 = ?G. 49\nH. 8 x 8 = ?H. 64\nI. 9 x 9 = ?I. 81\n', '0. 11\n1. 24\n2. 33', '', '', '', '', NULL, NULL, 13, 9),
(68, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', NULL, NULL, 13, 6),
(69, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Berapakah hasil dari 5 x 5', 'A. 50', 'B. 60', 'C. 70', 'D. 75', 'E. 25', 'E', NULL, NULL, 1, NULL),
(70, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Berapakah hasil dari 7 x 7', 'A. 48', 'B. 49', 'C. 47', 'D. 21', 'E. 24', 'B', NULL, NULL, 1, NULL),
(71, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Bilangan berikut yang merupakan bilangan genap adalah ....', 'A. 20', 'B. 26', 'C. 32', 'D. 13', 'E. 11', 'ABC', NULL, NULL, 11, NULL),
(72, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Bilangan berikut yang merupakan bilangan ganjil adalah ....', 'A. 11', 'B. 12', 'C. 13', 'D. 44', 'E. 46', 'AC', NULL, NULL, 11, NULL),
(73, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', '125 + 25 = 150', 'B. Benar', 'S. Salah', '', '', '', 'B', NULL, NULL, 12, NULL),
(74, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Bentuk bangun datar segitiga memiliki 4 sisi.', 'B. Benar', 'S. Salah', '', '', '', 'S', NULL, NULL, 12, NULL),
(75, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Cocokanlah pernyataan perkalian dibawah ini :', 'A. 1 x 1 = ?A. 1\nB. 2 x 2 = ?B. 4\nC. 3 x 3 = ?C. 9\nD. 4 x 4 = ?D. 16\nE. 5 x 5 = ?E. 25\nF. 6 x 6 = ?F. 36\nG. 7 x 7 = ?G. 49\nH. 8 x 8 = ?H. 64\nI. 9 x 9 = ?I. 81\n', '0. 11\n1. 24\n2. 33', '', '', '', '', NULL, NULL, 13, 9),
(76, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', NULL, NULL, 13, 6),
(80, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', '<p>SIAPA ANIME FAVORITE</p><p><br></p>', 'A. https://ujian.smpitinsansejahtera.sch.id/uploads/images/konan.jpg', 'B. https://ujian.smpitinsansejahtera.sch.id/uploads/images/killua.jpg', 'C. https://ujian.smpitinsansejahtera.sch.id/uploads/images/gojo%20satoru.jpg', 'D. https://ujian.smpitinsansejahtera.sch.id/uploads/images/croro.jpg', 'E. https://ujian.smpitinsansejahtera.sch.id/uploads/images/hyosoka%20morrow.jpg', 'E', NULL, NULL, 1, NULL),
(81, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', '<p>loremipsim</p>', 'A. loremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimA. loremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsim\nB. loremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimloremipsimB. loremipsimloremipsimloremipsimloremipsimloremipsimloremipsim\nC. loremipsimloremipsimloremipsimloremipsimC. loremipsim\nD. loremipsimloremipsimD. loremipsimloremipsim\n', '0. loremipsim\n1. loremipsimloremipsimloremipsim\n2. loremipsim', '', '', '', '', NULL, NULL, 13, 4),
(82, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; letter-spacing: normal; text-align: justify; background-color: rgb(255, 255, 255);\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; letter-spacing: normal; text-align: justify; background-color: rgb(255, 255, 255);\">&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</span></p>', 'A. Lorem Ipsum is simply dummy text of the printing and typesetting industry.A. Lorem Ipsum is simply dummy text of the printing and typesetting industry.\nB. Lorem Ipsum is simply dummy text of the printing and typesetting industry.B. Lorem Ipsum is simply dummy text of the printing and typesetting industry.\nC. Lorem Ipsum is simply dummy text of the printing and typesetting industry.C. Lorem Ipsum is simply dummy text of the printing and typesetting industry.\nD. Lorem Ipsum is simply dummy text of the printing and typesetting industry.D. Lorem Ipsum is simply dummy text of the printing and typesetting industry.\n', '0. Lorem Ipsum is simply dummy text of the printing and typesetting industry.\n1. Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '', '', '', '', NULL, NULL, 13, 4),
(83, 'iRbnbwWtJ2dYahDPQCno', 'Berapakah hasil dari 7 × 8?', 'A. 54', 'B. 56', 'C. 58', 'D. 60', 'E. 64', 'B', '2026-05-23 12:15:15', '2026-05-23 12:15:15', 10, NULL),
(84, 'iRbnbwWtJ2dYahDPQCno', 'Jika x + 5 = 12, maka nilai x adalah?', 'A. 5', 'B. 6', 'C. 7', 'D. 8', 'E. 9', 'C', '2026-05-23 12:15:15', '2026-05-23 12:15:15', 10, NULL),
(85, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', '<p>jkj</p>', 'A. jk', 'B. jk', 'C. jkj', 'D. jk', 'E. null', 'B', NULL, NULL, 1, NULL),
(86, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', '<p>hjh</p>', 'A. hjh', 'B. hj', 'C. hjh', 'D. hj', 'E. null', 'AB', NULL, NULL, 11, NULL),
(87, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', '<p>gughghg</p>', 'B. Benar', 'S. Salah', '', '', '', 'S', NULL, NULL, 12, NULL),
(88, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', '<p>hgj</p>', 'A. ghA. gh\nB. ghjB. gh\n', '0. gyu\n1. gu', '', '', '', '', NULL, NULL, 13, 2);

-- --------------------------------------------------------

--
-- Table structure for table `email_settings`
--

CREATE TABLE `email_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `notif_akun` int NOT NULL DEFAULT '1',
  `notif_materi` int NOT NULL DEFAULT '1',
  `notif_tugas` int NOT NULL DEFAULT '1',
  `notif_ujian` int NOT NULL DEFAULT '1',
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
  `id` bigint UNSIGNED NOT NULL,
  `detail_ujian_id` int NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_id` int NOT NULL,
  `jawaban` longtext COLLATE utf8mb4_unicode_ci,
  `ragu` tinyint(1) DEFAULT NULL,
  `nilai` int DEFAULT NULL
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
(10, 15, '1d2LTuDshVBaTwq2K7iDjXt6eusQ0x', 1, NULL, 1, NULL),
(11, 21, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 2, 'tes', NULL, NULL),
(12, 22, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 2, 'tes', NULL, NULL),
(13, 23, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 2, 'tes', NULL, NULL),
(14, 24, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 2, 'tes', NULL, NULL),
(15, 25, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 2, 'tes', NULL, NULL),
(16, 43, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, '23', NULL, NULL),
(17, 44, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, NULL, NULL, NULL),
(18, 45, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, NULL, NULL, NULL),
(19, 46, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, NULL, NULL, NULL),
(20, 47, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, NULL, NULL, NULL),
(21, 43, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, 'dda', NULL, NULL),
(22, 44, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, 'dd', NULL, NULL),
(23, 45, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, 'dd', NULL, NULL),
(24, 46, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, 'ddd', NULL, NULL),
(25, 47, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, 'dd', NULL, NULL),
(26, 43, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 8, 'jh', NULL, NULL),
(27, 44, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 8, 'hj', NULL, NULL),
(28, 45, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 8, 'hjh', NULL, NULL),
(29, 46, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 8, 'hj', NULL, NULL),
(30, 47, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 8, 'hjh', NULL, NULL);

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
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_guru` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` int NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `nama_guru`, `gender`, `email`, `password`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'Guru', 'Laki - Laki', 'guru@smpitinsansejahtera.sch.id', '$2y$12$.BR.3Us4wLvm3cY6jqKKuu8aHXhcqGnyDPBfw1ThO4AkpOKCbl76i', 'default.png', 2, 1, '2025-02-19 03:02:15', '2025-03-01 03:51:06'),
(7, 'Galih Mohammad Ramdhan, S.Pd', 'Laki - Laki', 'kkgalih05@gmail.com', '$2y$12$SaHJb4QTjwBIjtv/7MHup.eTg.iK0wT045eXXId1xbRRn2kZQl9iC', 'default.png', 2, 1, '2025-03-01 03:13:50', '2025-03-01 03:46:44'),
(8, 'Azmi Abdul Latif', 'Laki - Laki', 'gramdhan68@yahoo.com', '$2y$12$p.MMO9jpBdUG2CbF4eR6YOoQDkQH2ZseCgvrBOEwoT.M37YJ.Lj9e', 'default.png', 2, 1, '2025-03-01 03:13:50', '2025-03-01 03:13:50'),
(9, 'Nurlaela Cahyani Gumilang', 'Perempuan', 'nurlaelacahyanig@gmail.com', '$2y$12$OY3il/AS9ur.Xuy5/I2FcuilAVeKgBwHlS.XcllB1TRVpisO9JQAu', 'default.png', 2, 1, '2025-04-17 07:39:02', '2025-04-17 07:41:15'),
(10, 'Mazidatur Rohmah', 'Perempuan', 'mazidatur.rohmah49@guru.smp.belajar.id', '$2y$12$Y4.Fja3JtBDjRY5nOWEkSe4nu87H.dNp5QnOuISfXMZuTAnXKhNf2', 'KsK6ZFEHNm55bt4f9fRpUUmK2FhvF2PQg2hrapP9.jpg', 2, 1, '2025-04-17 07:39:02', '2025-04-17 07:56:23'),
(11, 'Tryana Permanasari', 'Perempuan', 'tryanapermanasari03@gmail.com', '$2y$12$k0uL.5DSMa8csyeDvUHk1uzcbUhlkHGKiLcTnudL/efMVoejmEj0.', 'default.png', 2, 1, '2025-04-17 07:41:16', '2025-04-17 07:43:32'),
(12, 'Agnia Widi Gustiar', 'Perempuan', 'widigustiaragnia@gmail.com', '$2y$12$IsEKeOkEo6hybM4XEWddu.8vWohYA8fMx0QL/s7SyWeD653rIWnIe', 'default.png', 2, 1, '2025-04-17 07:41:38', '2025-04-17 07:43:46'),
(13, 'Nova Ratnasari', 'Perempuan', 'ratnanova15@gmail.com', '$2y$12$I3PkHoEaTWjbDx4rs.t/PeSFm1HDRjhz8jF1WRRby/5DmVVD9OCCG', 'default.png', 2, 1, '2025-04-17 07:41:41', '2025-04-17 07:43:58'),
(14, 'Guru Demo', 'L', 'guru@demo.com', '$2y$12$PjaH/qqpqwmOMutDnp6NTO.iL2lFwUc/av/9iZln6otrR8HlKxJCG', 'default.png', 2, 1, '2026-05-23 12:15:15', '2026-05-23 12:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `gurukelas`
--

CREATE TABLE `gurukelas` (
  `id` bigint UNSIGNED NOT NULL,
  `guru_id` int NOT NULL,
  `kelas_id` int NOT NULL,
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
(4, 6, 1, NULL, NULL),
(5, 7, 8, NULL, NULL),
(6, 7, 12, NULL, NULL),
(7, 7, 13, NULL, NULL),
(8, 14, 1, '2026-05-23 12:15:15', '2026-05-23 12:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `gurumapel`
--

CREATE TABLE `gurumapel` (
  `id` bigint UNSIGNED NOT NULL,
  `guru_id` int NOT NULL,
  `mapel_id` int NOT NULL,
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
(4, 6, 1, NULL, NULL),
(5, 7, 3, NULL, NULL),
(6, 14, 1, '2026-05-23 12:15:15', '2026-05-23 12:15:15');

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
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `created_at`, `updated_at`) VALUES
(1, 'KELAS VIII B', NULL, '2025-03-01 03:09:04'),
(2, 'KELAS VIII A', NULL, '2025-03-01 03:08:51'),
(3, 'KELAS VII C', NULL, '2025-03-01 03:08:31'),
(4, 'KELAS VII A', NULL, NULL),
(5, 'KELAS VII B', NULL, NULL),
(6, 'KELAS VII C', NULL, NULL),
(7, 'KELAS VIII C', NULL, NULL),
(8, 'KELAS IX A', NULL, NULL),
(12, 'KELAS IX B', NULL, NULL),
(13, 'KELAS IX C', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_mapel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id`, `nama_mapel`, `created_at`, `updated_at`) VALUES
(1, 'Matematika', NULL, NULL),
(2, 'BAHASA INDONESIA', NULL, '2025-03-01 03:12:21'),
(3, 'Pendidikan Kewarganegaraan', NULL, '2025-03-01 03:12:30');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `nama_materi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teks` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 2),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 2),
(5, '2026_05_23_000000_add_performance_indexes', 3),
(6, '2026_05_23_020527_create_sessions_table', 4),
(7, '2026_05_23_190935_add_kunci_jawaban_to_detail_essay', 5);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_id` int NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `pg_siswa`
--

CREATE TABLE `pg_siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `detail_ujian_id` int NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_id` int NOT NULL,
  `jawaban` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `benar` tinyint(1) DEFAULT NULL,
  `ragu` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pg_siswa`
--

INSERT INTO `pg_siswa` (`id`, `detail_ujian_id`, `kode`, `siswa_id`, `jawaban`, `benar`, `ragu`) VALUES
(37, 61, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'B', 0, NULL),
(38, 62, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'A', 0, NULL),
(39, 63, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'C', 0, NULL),
(40, 64, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, NULL, NULL, NULL),
(41, 65, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'S', 0, NULL),
(42, 66, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'S', 1, NULL),
(43, 67, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'GIHHEBDECCBAA0IDFF', 3, NULL),
(44, 68, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, 'BCA0CFD1EAF2', 0, NULL),
(45, 61, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, 'E', 1, NULL),
(46, 62, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, 'E', 0, NULL),
(47, 63, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, 'E', 0, NULL),
(48, 64, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, NULL, NULL, NULL),
(49, 65, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, 'S', 0, NULL),
(50, 66, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, 'S', 1, NULL),
(51, 67, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, 'AHBG', 0, NULL),
(52, 68, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, NULL, NULL, NULL),
(53, 69, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(54, 70, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(55, 71, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(56, 72, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(57, 73, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(58, 74, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(59, 75, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(60, 76, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL),
(61, 69, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(62, 70, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(63, 71, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(64, 72, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(65, 73, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(66, 74, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(67, 75, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(68, 76, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL, NULL),
(71, 80, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 7, NULL, NULL, NULL),
(72, 81, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', 7, NULL, NULL, NULL),
(73, 82, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 7, 'A0', 0, NULL),
(82, 61, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'A', 0, NULL),
(83, 62, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'B', 1, NULL),
(84, 63, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'A', 0, NULL),
(85, 64, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'A', 0, NULL),
(86, 65, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'S', 0, NULL),
(87, 66, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'B', 0, NULL),
(88, 67, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'ACBGC1D0EHGDFBHEII', 1, NULL),
(89, 68, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, 'FBE2DCCEBFAD', 0, NULL),
(90, 69, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(91, 70, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(92, 71, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(93, 72, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(94, 73, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(95, 74, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(96, 75, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(97, 76, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, NULL, NULL, NULL),
(98, 80, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 8, 'A', 0, NULL),
(99, 82, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 8, NULL, NULL, NULL);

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
('5ocdMCYPknzuBoKc9lRRWy0ectxVeXNwjIQ113K9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidGlxdGYzR2RyZGlOQmpqd3V0dTFkcXpqQWw4QkdKN29Mc3MzZktCMyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTc6Imh0dHA6Ly9jYnQxMC50ZXN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1779590345),
('gh3GoaIwMFFG0OOlvP73nmY0DJ5q9gXj0VaSpTIP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiVXllVWpKUXZCUThhQm5seDgxc1lDdDZGeEphU3hBTDhobWEzeWt4diI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ndXJ1L21hdGVyaSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MjoiaWQiO2k6MTQ7czo1OiJlbWFpbCI7czoxMzoiZ3VydUBkZW1vLmNvbSI7czo5OiJuYW1hX2d1cnUiO3M6OToiR3VydSBEZW1vIjtzOjQ6InJvbGUiO2k6Mjt9', 1779540507),
('gSaOFHLgvCZharzFRxuGZkb6au3C7ThzY1myPS6F', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoibkRSSXo5UmR6dnJOSnRnWDlHZHgyTk16NDlwTnpJc3dUQWJ5c0NrNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXN3YSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MjoiaWQiO2k6ODtzOjU6ImVtYWlsIjtzOjE0OiJ0ZXN0QHNpc3dhLmNvbSI7czo0OiJyb2xlIjtpOjM7fQ==', 1779536463),
('kCw3DwhChp4UN6ZmaVvuGzaRh7fKNmM6mU3UnGGw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.121.0 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiWEJaVUd6M1dZU01zbG1jTWtYOGlIRTZSQlpWSTA2OUdMR212WEZZbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9iYW5rX3NvYWwvSTJpVVB2YUxkaTdMVHIxU2dTUlROYlNIWjNBVFVzL2VkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjI6ImlkIjtpOjI7czo1OiJlbWFpbCI7czoxNToiYWRtaW5AYWRtaW4uY29tIjtzOjQ6InJvbGUiO2k6MTt9', 1779606476),
('n8IVh6RxJOf82FSgiFyJr3De98P2N1q1woqiiHgC', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiejJHODZoblFTVVVYb0lFbFphRlhYaU1sTWtUbDJkSkdXOHZMcUxOMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1779537678);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_siswa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas_id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` int NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama_siswa`, `gender`, `kelas_id`, `email`, `password`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(3, '123', 'rizalqf', 'Laki - Laki', 1, 'rizalqf@gmail.com', '$2y$12$A47LxqHOvLrw0MMDvl3e0u9m1IV49zdh5gtBSFb3zrjTN/LTFw/La', 'default.png', 3, 1, '2025-02-19 16:06:57', '2025-04-17 01:06:22'),
(5, '125', 'system', 'Laki - Laki', 1, 'systemparanoid003@gmail.com', '$2y$12$uY0hhqXTFMBJp6dz.ZH.O.o3HrYd4rvAs8aIQBkAKVqiGKYXs9Osu', 'default.png', 3, 0, '2025-02-27 17:31:51', '2025-02-27 17:31:51'),
(7, '001', 'siswa', 'Perempuan', 1, 'siswa@smpitinsansejahtera.sch.id', '$2y$12$EJOIaTvdtq/d/CCfgjmtB.8avvU.38YR1oTTrsqUEwqQsrPfkU5mq', 'default.png', 3, 1, '2025-02-28 03:22:20', '2025-02-28 03:22:55'),
(8, '0001TEST', 'Siswa Test', 'L', 1, 'test@siswa.com', '$2y$10$ODeiMS0rREX2xXc4qQi74.6cCaHjOs.attLOtn1TRgHvKvw.PUTxG', 'default.png', 3, 1, '2026-05-22 18:20:41', '2026-05-22 18:20:41');

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tokens`
--

INSERT INTO `tokens` (`id`, `token`, `email`, `key`, `role`, `created_at`, `updated_at`) VALUES
(3, 'KbxMdBliMtn6Nu9lSzJjmfoIPPCgs42M5vzMt6Yd', 'siskababbysmile@gmail.com', 'aktivasi', 3, '2025-02-19 07:27:08', '2025-02-19 07:27:08'),
(4, 'z0eH2V8IvJeXxelCHKNvCsfocakSFH9NmqBogFk4', 'siskababbysmile@gmail.com', 'password', 3, '2025-02-19 07:33:06', '2025-02-19 07:33:06'),
(6, 'Xcb2yRdksuhGCBVpN5cW1heHPGymvz6lLnoRt7ly', 'systemparanoid003@gmail.com', 'aktivasi', 3, '2025-02-27 17:31:51', '2025-02-27 17:31:51'),
(7, 'DkfivOduESODaQnLHdxuat04LcPxZn8lRcKePNJn', 'siswa@smpitinsansejahtera.sch.id', 'aktivasi', 3, '2025-02-28 03:01:24', '2025-02-28 03:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `nama_tugas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teks` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `due_date` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tugas_siswa`
--

CREATE TABLE `tugas_siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_id` int NOT NULL,
  `teks` longtext COLLATE utf8mb4_unicode_ci,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_send` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_telat` tinyint(1) DEFAULT NULL,
  `nilai` int DEFAULT NULL,
  `catatan_guru` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ujian`
--

CREATE TABLE `ujian` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` int NOT NULL,
  `guru_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `jam` int NOT NULL,
  `menit` int NOT NULL,
  `acak` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ujian`
--

INSERT INTO `ujian` (`id`, `kode`, `nama`, `jenis`, `guru_id`, `kelas_id`, `mapel_id`, `jam`, `menit`, `acak`, `created_at`, `updated_at`) VALUES
(20, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Matematika Test', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(21, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Matematika Esai Tes', 1, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(22, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'MTK', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(26, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 'TES GAMBAR', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(27, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', 'pg', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(28, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 'tes', 14, 6, 1, 1, 15, 0, 1, NULL, NULL),
(29, 'iRbnbwWtJ2dYahDPQCno', 'Ujian PG - Matematika', 0, 14, 1, 1, 0, 30, 0, '2026-05-23 12:15:15', '2026-05-23 12:15:15'),
(30, 'RdkBkewAqU6Jnpf9j8mr', 'Ujian Essay - Matematika', 1, 14, 1, 1, 0, 30, 0, '2026-05-23 12:15:15', '2026-05-23 12:15:15'),
(31, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', 'tet', 14, 14, 1, 1, 1, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `userchat`
--

CREATE TABLE `userchat` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `waktu_ujian`
--

CREATE TABLE `waktu_ujian` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siswa_id` int NOT NULL,
  `waktu_berakhir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `selesai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `waktu_ujian`
--

INSERT INTO `waktu_ujian` (`id`, `kode`, `siswa_id`, `waktu_berakhir`, `selesai`) VALUES
(36, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, '2025-04-24 16:43', 1),
(37, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 5, NULL, NULL),
(38, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, '2025-03-02 00:39', 1),
(39, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, '2025-04-17 15:26', NULL),
(40, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 5, NULL, NULL),
(41, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, '2025-03-01 11:16', 1),
(42, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, '2025-04-25 13:11', 1),
(43, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 5, NULL, NULL),
(44, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, '2025-04-30 15:40', 1),
(54, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 3, NULL, NULL),
(55, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 5, NULL, NULL),
(56, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 7, '2025-05-04 15:24', NULL),
(57, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', 3, NULL, NULL),
(58, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', 5, NULL, NULL),
(59, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', 7, '2025-05-08 13:59', NULL),
(60, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 3, NULL, NULL),
(61, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 5, NULL, NULL),
(62, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 7, '2025-05-09 04:01', 1),
(63, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 8, '2026-05-23T02:29', 1),
(64, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 8, '2026-05-23T19:53', 1),
(65, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 8, '2026-05-23T03:07', NULL),
(66, 'Jd5u0WAJ1KUGJ3JwhFhVcif0cKlM7X', 8, '2026-05-23T19:38', 1),
(67, 'ZbqJn2gdLpM4cpiirOpAz0y0Xup8rb', 8, NULL, NULL),
(68, 'zXStGhoWWTicotfb2QoHc4sbD3sECT', 8, '2026-05-24T10:04', NULL),
(69, 'iRbnbwWtJ2dYahDPQCno', 8, NULL, NULL),
(70, 'RdkBkewAqU6Jnpf9j8mr', 8, NULL, NULL),
(71, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', 3, NULL, NULL),
(72, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', 5, NULL, NULL),
(73, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', 7, NULL, NULL),
(74, 'I1MIk9EeDS7AOLq83FkiRdLALrTrtc', 8, NULL, NULL);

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
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detail_ujian_kode` (`kode`);

--
-- Indexes for table `email_settings`
--
ALTER TABLE `email_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `essay_siswa`
--
ALTER TABLE `essay_siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_essay_siswa_kode_siswa` (`kode`,`siswa_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_siswa_id` (`siswa_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pg_siswa`
--
ALTER TABLE `pg_siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pg_siswa_kode_siswa` (`kode`,`siswa_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `waktu_ujian`
--
ALTER TABLE `waktu_ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_waktu_ujian_kode_siswa` (`kode`,`siswa_id`),
  ADD KEY `idx_waktu_ujian_siswa_selesai` (`siswa_id`,`selesai`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bank_soal`
--
ALTER TABLE `bank_soal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `detail_bank_essay`
--
ALTER TABLE `detail_bank_essay`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `detail_bank_pg`
--
ALTER TABLE `detail_bank_pg`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `detail_essay`
--
ALTER TABLE `detail_essay`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `email_settings`
--
ALTER TABLE `email_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `essay_siswa`
--
ALTER TABLE `essay_siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `gurukelas`
--
ALTER TABLE `gurukelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `gurumapel`
--
ALTER TABLE `gurumapel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pg_siswa`
--
ALTER TABLE `pg_siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tugas_siswa`
--
ALTER TABLE `tugas_siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `userchat`
--
ALTER TABLE `userchat`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `waktu_ujian`
--
ALTER TABLE `waktu_ujian`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
