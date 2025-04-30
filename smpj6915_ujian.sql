-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 30, 2025 at 01:51 PM
-- Server version: 10.11.11-MariaDB-cll-lve
-- PHP Version: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smpj6915_ujian`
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
(1, 'Admin SMP IT INSAN SEJAHTERA', 'it@smpitinsansejahtera.sch.id', '$2y$12$BRGZoLRBlo1.inrN6T4fOuWHbmp5kHXZimCNIcJ/Zc7FbjOX1mXsy', 'default.png', 1, 1, '2024-04-05 04:11:58', '2025-03-01 03:11:24');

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
(8, 'I2iUPvaLdi7LTr1SgSRTNbSHZ3ATUs', 6, 'Matematika IPS1 Objektif', 14, 8, '2025-02-19 06:19:42', '2025-02-19 06:19:42'),
(9, 'PwyTOjULyDiVU6SKTHvOoNSo5KLP5V', 6, 'soal esai', 1, 1, '2025-02-27 17:08:07', '2025-02-27 17:08:07'),
(10, 'HREGMdksZWxabyatgllPlbJ9JTl0XG', 6, 'excel', 14, 8, '2025-02-27 17:08:21', '2025-02-27 17:08:21');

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
(19, 'jo5v6P71wth7dgkEEDeuJkjbLGA3ry', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.'),
(20, 'PwyTOjULyDiVU6SKTHvOoNSo5KLP5V', '<p>tes</p>');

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
(25, 'GJivXVDdm2xWcCqSRCMpKk8DPGqnxq', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(26, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(27, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(28, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(29, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(30, '3V8Fs8PWjlRDzRuhPzhn0pYXepN6dc', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(31, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(32, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(33, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(34, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(35, 'l2cFYaZHDNTw6xC0DidWbfTv4NRl8F', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(36, 'inz0lBKOc8xKI5MdxGyaEuOtHY9zCN', '<p><img style=\"width: 1280px;\" src=\"http://ujian.smpitinsansejahtera.sch.id/assets/files/67c0997555bfa.jpg\"><br></p>', NULL, NULL),
(37, 'Sh8p9FpZMlrAd6r3CUBbSr2ms0QL0e', '<p>sdfdf</p>', NULL, NULL),
(38, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(39, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(40, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(41, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(42, '8m01a2aEwA4V5GF8N4DfSilSGgQ5ts', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL),
(43, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Sebuah toko menjual dua jenis barang, A dan B. Harga barang A adalah Rp 10.000 dan harga barang B adalah Rp 15.000. Jika seseorang membeli 3 barang A dan 2 barang B, berapa total yang harus dibayarkan?', NULL, NULL),
(44, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Sebuah segitiga memiliki alas 10 cm dan tinggi 8 cm. Hitunglah luas segitiga tersebut.', NULL, NULL),
(45, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Berikut adalah data nilai ulangan matematika siswa: 70, 80, 90, 60, 75. Hitunglah rata-rata nilai ulangan matematika siswa.', NULL, NULL),
(46, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Sebuah tangga bersandar pada dinding dengan sudut 60 derajat. Jika panjang tangga adalah 5 meter, berapa tinggi dinding yang dicapai tangga?', NULL, NULL),
(47, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Tentukan turunan dari fungsi f(x) = 2x^2 + 3x - 1.', NULL, NULL);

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
(76, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'Cocokanlah pernyataan rumus dibawah ini :', 'A. Keliling persegiA. 4 x sisi\nB. Luas persegiB. sisi x sisi\nC. Keliling segitigaC. 3 x sisi\nD. Luas segitigaD. 1/2 x alas x tinggi\nE. Keliling persegi panjangE. 2 x (panjang + lebar)\nF. Luas persegi panjangF. panjang x lebar\n', '0. 5 x sisi\n1. 1/4 x alas x tinggi\n2. panjang + lebar', '', '', '', '', NULL, NULL, 13, 6);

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
(25, 47, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, 'dd', NULL, NULL);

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
(6, 'Guru', 'Laki - Laki', 'guru@smpitinsansejahtera.sch.id', '$2y$12$.BR.3Us4wLvm3cY6jqKKuu8aHXhcqGnyDPBfw1ThO4AkpOKCbl76i', 'default.png', 2, 1, '2025-02-19 03:02:15', '2025-03-01 03:51:06'),
(7, 'Galih Mohammad Ramdhan, S.Pd', 'Laki - Laki', 'kkgalih05@gmail.com', '$2y$12$SaHJb4QTjwBIjtv/7MHup.eTg.iK0wT045eXXId1xbRRn2kZQl9iC', 'default.png', 2, 1, '2025-03-01 03:13:50', '2025-03-01 03:46:44'),
(8, 'Azmi Abdul Latif', 'Laki - Laki', 'gramdhan68@yahoo.com', '$2y$12$p.MMO9jpBdUG2CbF4eR6YOoQDkQH2ZseCgvrBOEwoT.M37YJ.Lj9e', 'default.png', 2, 1, '2025-03-01 03:13:50', '2025-03-01 03:13:50'),
(9, 'Nurlaela Cahyani Gumilang', 'Perempuan', 'nurlaelacahyanig@gmail.com', '$2y$12$OY3il/AS9ur.Xuy5/I2FcuilAVeKgBwHlS.XcllB1TRVpisO9JQAu', 'default.png', 2, 1, '2025-04-17 07:39:02', '2025-04-17 07:41:15'),
(10, 'Mazidatur Rohmah', 'Perempuan', 'mazidatur.rohmah49@guru.smp.belajar.id', '$2y$12$Y4.Fja3JtBDjRY5nOWEkSe4nu87H.dNp5QnOuISfXMZuTAnXKhNf2', 'KsK6ZFEHNm55bt4f9fRpUUmK2FhvF2PQg2hrapP9.jpg', 2, 1, '2025-04-17 07:39:02', '2025-04-17 07:56:23'),
(11, 'Tryana Permanasari', 'Perempuan', 'tryanapermanasari03@gmail.com', '$2y$12$k0uL.5DSMa8csyeDvUHk1uzcbUhlkHGKiLcTnudL/efMVoejmEj0.', 'default.png', 2, 1, '2025-04-17 07:41:16', '2025-04-17 07:43:32'),
(12, 'Agnia Widi Gustiar', 'Perempuan', 'widigustiaragnia@gmail.com', '$2y$12$IsEKeOkEo6hybM4XEWddu.8vWohYA8fMx0QL/s7SyWeD653rIWnIe', 'default.png', 2, 1, '2025-04-17 07:41:38', '2025-04-17 07:43:46'),
(13, 'Nova Ratnasari', 'Perempuan', 'ratnanova15@gmail.com', '$2y$12$I3PkHoEaTWjbDx4rs.t/PeSFm1HDRjhz8jF1WRRby/5DmVVD9OCCG', 'default.png', 2, 1, '2025-04-17 07:41:41', '2025-04-17 07:43:58');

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
(4, 6, 1, NULL, NULL),
(5, 7, 8, NULL, NULL),
(6, 7, 12, NULL, NULL),
(7, 7, 13, NULL, NULL);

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
(4, 6, 1, NULL, NULL),
(5, 7, 3, NULL, NULL);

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
(2, 'BAHASA INDONESIA', NULL, '2025-03-01 03:12:21'),
(3, 'Pendidikan Kewarganegaraan', NULL, '2025-03-01 03:12:30');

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
(60, 76, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, NULL, NULL, NULL);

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
(3, '123', 'rizalqf', 'Laki - Laki', 1, 'rizalqf@gmail.com', '$2y$12$A47LxqHOvLrw0MMDvl3e0u9m1IV49zdh5gtBSFb3zrjTN/LTFw/La', 'default.png', 3, 1, '2025-02-19 16:06:57', '2025-04-17 01:06:22'),
(5, '125', 'system', 'Laki - Laki', 1, 'systemparanoid003@gmail.com', '$2y$12$uY0hhqXTFMBJp6dz.ZH.O.o3HrYd4rvAs8aIQBkAKVqiGKYXs9Osu', 'default.png', 3, 0, '2025-02-27 17:31:51', '2025-02-27 17:31:51'),
(7, '001', 'siswa', 'Perempuan', 1, 'siswa@smpitinsansejahtera.sch.id', '$2y$12$EJOIaTvdtq/d/CCfgjmtB.8avvU.38YR1oTTrsqUEwqQsrPfkU5mq', 'default.png', 3, 1, '2025-02-28 03:22:20', '2025-02-28 03:22:55');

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
(4, 'z0eH2V8IvJeXxelCHKNvCsfocakSFH9NmqBogFk4', 'siskababbysmile@gmail.com', 'password', 3, '2025-02-19 07:33:06', '2025-02-19 07:33:06'),
(6, 'Xcb2yRdksuhGCBVpN5cW1heHPGymvz6lLnoRt7ly', 'systemparanoid003@gmail.com', 'aktivasi', 3, '2025-02-27 17:31:51', '2025-02-27 17:31:51'),
(7, 'DkfivOduESODaQnLHdxuat04LcPxZn8lRcKePNJn', 'siswa@smpitinsansejahtera.sch.id', 'aktivasi', 3, '2025-02-28 03:01:24', '2025-02-28 03:01:24');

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
(20, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 'Matematika Test', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(21, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 'Matematika Esai Tes', 1, 6, 1, 1, 1, 0, NULL, NULL, NULL),
(22, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 'MTK', 14, 6, 1, 1, 1, 0, NULL, NULL, NULL);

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
(36, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 3, '2025-04-24 16:43', 1),
(37, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 5, NULL, NULL),
(38, 'OKLxI2FKB9MYOnkc5vehU1yYzEbPX7', 7, '2025-03-02 00:39', 1),
(39, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 3, '2025-04-17 15:26', NULL),
(40, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 5, NULL, NULL),
(41, 'YrRX0ic5G8a477Re8pMrWX4VLB73JD', 7, '2025-03-01 11:16', 1),
(42, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 3, '2025-04-25 13:11', 1),
(43, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 5, NULL, NULL),
(44, 'YX4kSc1DYtaQ941kXZx9fAbfkIIomk', 7, NULL, NULL);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `detail_bank_essay`
--
ALTER TABLE `detail_bank_essay`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `detail_bank_pg`
--
ALTER TABLE `detail_bank_pg`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `detail_essay`
--
ALTER TABLE `detail_essay`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `detail_ujian`
--
ALTER TABLE `detail_ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `email_settings`
--
ALTER TABLE `email_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `essay_siswa`
--
ALTER TABLE `essay_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `gurukelas`
--
ALTER TABLE `gurukelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gurumapel`
--
ALTER TABLE `gurumapel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pg_siswa`
--
ALTER TABLE `pg_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tugas_siswa`
--
ALTER TABLE `tugas_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `userchat`
--
ALTER TABLE `userchat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `waktu_ujian`
--
ALTER TABLE `waktu_ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
