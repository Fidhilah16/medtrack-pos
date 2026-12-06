-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 03:06 AM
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
-- Database: `medtrack_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `barcode` varchar(50) DEFAULT NULL COMMENT 'Kode barcode kemasan untuk fitur Scan Kasir',
  `name` varchar(150) NOT NULL,
  `unit` enum('strip','botol','box','tube','sachet','pcs') NOT NULL DEFAULT 'strip',
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock_threshold` int(11) NOT NULL DEFAULT 10 COMMENT 'Batas stok menipis untuk rekomendasi restock',
  `buy_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sell_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `rack_location` varchar(50) DEFAULT NULL COMMENT 'Contoh: Rak A1, Rak B2',
  `expired_date` date NOT NULL COMMENT 'Tanggal kedaluwarsa batch obat',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `store_id`, `barcode`, `name`, `unit`, `stock`, `min_stock_threshold`, `buy_price`, `sell_price`, `rack_location`, `expired_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '8991001001', 'Paracetamol 500mg', 'strip', 18, 10, 3500.00, 5000.00, 'Rak A1', '2027-10-22', 1, '2026-12-06 01:07:29', '2026-12-06 01:49:42'),
(2, 1, '8991001002', 'OBH Combi Batuk 100ml', 'botol', 5, 10, 14000.00, 18000.00, 'Rak B2', '2026-12-18', 1, '2026-12-06 01:07:29', '2026-12-06 01:07:29'),
(3, 1, '8991001003', 'Amoxicillin 500mg', 'strip', 12, 10, 7500.00, 10000.00, 'Rak A2', '2026-12-30', 1, '2026-12-06 01:07:29', '2026-12-06 01:07:29'),
(4, 1, '8991001004', 'Vitamin C IPI 50mg', 'botol', 2, 10, 5500.00, 8000.00, 'Rak C1', '2026-12-31', 1, '2026-12-06 01:07:29', '2026-12-06 01:49:42'),
(5, 1, '8991001005', 'Promag Tablet Maag', 'strip', 30, 10, 6500.00, 9000.00, 'Rak A1', '2028-04-29', 1, '2026-12-06 01:07:29', '2026-12-06 01:07:29'),
(6, 1, '8991001006', 'Woods Peppermint Antitussive 60ml', 'botol', 8, 10, 16500.00, 21000.00, 'Rak B2', '2026-12-19', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(7, 1, '8991001007', 'Daktarin Krim Antijamur 5g', 'tube', 4, 10, 23000.00, 29000.00, 'Rak C2', '2026-12-20', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(8, 1, '8991001008', 'Rohto Cool Tetes Mata 7ml', 'botol', 6, 10, 13000.00, 16500.00, 'Rak C1', '2026-12-16', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(9, 1, '8991001009', 'Actifed Plus Cough Suppressant 60ml', 'botol', 3, 10, 48000.00, 58000.00, 'Rak B1', '2026-12-14', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(10, 1, '8991001010', 'Termorex Sirup Penurun Panas 60ml', 'botol', 5, 10, 12500.00, 16000.00, 'Rak B1', '2026-12-12', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(11, 1, '8991001011', 'Amoxicillin 500mg Strip 10 Tablet', 'strip', 10, 10, 7500.00, 10000.00, 'Rak A2', '2026-12-22', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(12, 1, '8991001012', 'Vitamin C IPI 50mg Botol 45 Tablet', 'botol', 2, 10, 5500.00, 8000.00, 'Rak D1', '2026-12-24', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(13, 1, '8991001013', 'Sanmol Sirup Paracetamol 60ml', 'botol', 9, 10, 15000.00, 19000.00, 'Rak B1', '2026-12-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(14, 1, '8991001014', 'Mylanta Cair Maag 50ml', 'botol', 7, 10, 14000.00, 18000.00, 'Rak B3', '2026-12-27', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(15, 1, '8991001015', 'Tempra Sirup Rasa Anggur 60ml', 'botol', 8, 10, 39000.00, 46000.00, 'Rak B1', '2026-12-28', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(16, 1, '8991001016', 'Hufagrip Flu & Batuk Sirup 60ml', 'botol', 11, 10, 18000.00, 23000.00, 'Rak B1', '2026-12-30', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(17, 1, '8991001017', 'Comtusi Sirup Batuk 60ml', 'botol', 5, 10, 34000.00, 42000.00, 'Rak B2', '2026-12-31', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(18, 1, '8991001018', 'Polysilane Suspensi Maag 100ml', 'botol', 6, 10, 22000.00, 27500.00, 'Rak B3', '2027-01-02', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(19, 1, '8991001019', 'Bisolvon Extra Sirup 60ml', 'botol', 6, 10, 41000.00, 49000.00, 'Rak B2', '2027-01-03', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(20, 1, '8991001020', 'Erlamycetin Salep Mata 3.5g', 'tube', 4, 10, 9500.00, 13000.00, 'Rak C1', '2027-01-04', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(21, 1, '8991001021', 'Paracetamol 500mg Strip 10 Tablet', 'strip', 38, 10, 3500.00, 5000.00, 'Rak A1', '2027-10-22', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(22, 1, '8991001022', 'Sanmol 500mg Strip 4 Tablet', 'strip', 65, 15, 1800.00, 3000.00, 'Rak A1', '2028-01-20', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(23, 1, '8991001023', 'Panadol Regular Biru Strip 10 Kaplet', 'strip', 38, 10, 10500.00, 13000.00, 'Rak A1', '2027-12-21', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(24, 1, '8991001024', 'Panadol Extra Merah Strip 10 Kaplet', 'strip', 36, 10, 11500.00, 14500.00, 'Rak A1', '2028-01-05', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(25, 1, '8991001025', 'Bodrex Sakit Kepala Strip 10 Tablet', 'strip', 53, 15, 4200.00, 6000.00, 'Rak A1', '2028-02-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(26, 1, '8991001026', 'Bodrex Flu & Batuk PE Strip 4 Kaplet', 'strip', 40, 10, 2200.00, 3500.00, 'Rak A1', '2027-12-01', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(27, 1, '8991001027', 'Paramex Sakit Kepala Strip 4 Tablet', 'strip', 50, 15, 2000.00, 3000.00, 'Rak A1', '2028-03-30', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(28, 1, '8991001028', 'Oskadon SP Nyeri Otot Strip 4 Tablet', 'strip', 35, 10, 2100.00, 3000.00, 'Rak A1', '2027-11-11', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(29, 1, '8991001029', 'Mixagrip Flu Strip 4 Kaplet', 'strip', 60, 15, 2200.00, 3500.00, 'Rak A1', '2028-01-30', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(30, 1, '8991001030', 'Neozep Forte Strip 4 Tablet', 'strip', 45, 10, 2500.00, 3500.00, 'Rak A1', '2027-12-16', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(31, 1, '8991001031', 'Decolgen Flu Strip 4 Tablet', 'strip', 44, 10, 2300.00, 3500.00, 'Rak A1', '2027-12-31', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(32, 1, '8991001032', 'Procold Flu & Batuk Strip 6 Kaplet', 'strip', 36, 10, 3500.00, 5000.00, 'Rak A1', '2027-10-12', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(33, 1, '8991001033', 'Ultraflu Strip 4 Kaplet', 'strip', 40, 10, 2800.00, 4000.00, 'Rak A1', '2027-11-01', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(34, 1, '8991001034', 'Sanaflu Strip 4 Kaplet', 'strip', 30, 10, 2200.00, 3500.00, 'Rak A1', '2027-09-22', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(35, 1, '8991001035', 'Asam Mefenamat 500mg Strip 10 Kaplet', 'strip', 32, 10, 4500.00, 7000.00, 'Rak A2', '2028-05-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(36, 1, '8991001036', 'Ponstan 500mg Strip 10 Kaplet', 'strip', 18, 10, 29000.00, 35000.00, 'Rak A2', '2028-04-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(37, 1, '8991001037', 'Ibuprofen 400mg Strip 10 Tablet', 'strip', 28, 10, 5000.00, 7500.00, 'Rak A2', '2028-02-19', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(38, 1, '8991001038', 'Proris Ibuprofen 200mg Strip 10 Kaplet', 'strip', 22, 10, 9500.00, 12500.00, 'Rak A2', '2028-01-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(39, 1, '8991001039', 'Sumagesic 600mg Strip 4 Tablet', 'strip', 32, 10, 2400.00, 3500.00, 'Rak A1', '2027-12-06', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(40, 1, '8991001040', 'Biogesic 500mg Strip 4 Tablet', 'strip', 29, 10, 2200.00, 3500.00, 'Rak A1', '2027-12-26', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(41, 1, '8991001041', 'Promag Tablet Maag Strip 12 Tablet', 'strip', 50, 15, 6500.00, 9000.00, 'Rak A3', '2028-04-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(42, 1, '8991001042', 'Mylanta Tablet Kunyah Strip 10 Tablet', 'strip', 35, 10, 7200.00, 9500.00, 'Rak A3', '2028-03-20', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(43, 1, '8991001043', 'Polysilane Tablet Strip 8 Tablet', 'strip', 26, 10, 9000.00, 12000.00, 'Rak A3', '2028-02-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(44, 1, '8991001044', 'Antasida Doen Strip 10 Tablet', 'strip', 45, 10, 2500.00, 4500.00, 'Rak A3', '2028-05-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(45, 1, '8991001045', 'Omeprazole 20mg Strip 10 Kapsul', 'strip', 24, 10, 6000.00, 9000.00, 'Rak A3', '2028-03-30', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(46, 1, '8991001046', 'Lansoprazole 30mg Strip 10 Kapsul', 'strip', 19, 10, 11000.00, 15000.00, 'Rak A3', '2028-03-10', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(47, 1, '8991001047', 'Ranitidine 150mg Strip 10 Tablet', 'strip', 27, 10, 4500.00, 7000.00, 'Rak A3', '2028-04-19', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(48, 1, '8991001048', 'Entrostop Diare Strip 12 Tablet', 'strip', 36, 10, 7500.00, 10000.00, 'Rak A3', '2028-05-19', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(49, 1, '8991001049', 'Diatabs Attapulgite Strip 4 Tablet', 'strip', 48, 15, 2500.00, 4000.00, 'Rak A3', '2028-04-14', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(50, 1, '8991001050', 'Oralit Phapros Sachet 200ml', 'sachet', 72, 20, 1000.00, 2000.00, 'Rak A3', '2028-08-17', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(51, 1, '8991001051', 'Norit Karbon Aktif Tube 40 Tablet', 'botol', 15, 10, 15500.00, 20000.00, 'Rak A3', '2028-07-08', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(52, 1, '8991001052', 'Dulcolax Tablet Pencahar Strip 4 Tablet', 'strip', 20, 10, 8500.00, 11500.00, 'Rak A3', '2028-02-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(53, 1, '8991001053', 'Vegeta Herbal Sachet Pencernaan', 'sachet', 36, 10, 2500.00, 3500.00, 'Rak A3', '2028-01-20', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(54, 1, '8991001054', 'Antimo Mabuk Perjalanan Strip 10 Tablet', 'strip', 42, 10, 4500.00, 6500.00, 'Rak A3', '2028-06-18', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(55, 1, '8991001055', 'Tolak Angin Cair Sidomuncul Sachet', 'sachet', 71, 20, 3400.00, 4500.00, 'Rak D2', '2028-04-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(56, 1, '8991001056', 'Antangin JRG Cair Sachet', 'sachet', 60, 15, 3200.00, 4500.00, 'Rak D2', '2028-03-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(57, 1, '8991001057', 'Diapet Kapsul Diare Strip 4 Kapsul', 'strip', 33, 10, 2600.00, 4000.00, 'Rak A3', '2028-02-19', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(58, 1, '8991001058', 'Loperamide 2mg Strip 10 Tablet', 'strip', 21, 10, 3500.00, 6000.00, 'Rak A3', '2028-05-04', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(59, 1, '8991001059', 'Promag Cair Sachet 7ml', 'sachet', 45, 15, 2200.00, 3500.00, 'Rak A3', '2027-12-31', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(60, 1, '8991001060', 'Microlax Gel Pencahar Tube 5ml', 'tube', 14, 10, 21000.00, 26000.00, 'Rak C2', '2028-03-15', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(61, 1, '8991001061', 'Enervon-C Multivitamin Strip 4 Tablet', 'strip', 46, 10, 4800.00, 6500.00, 'Rak D1', '2028-02-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(62, 1, '8991001062', 'Imboost Force Strip 10 Kaplet', 'strip', 16, 10, 68000.00, 79000.00, 'Rak D1', '2027-12-31', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(63, 1, '8991001063', 'Stimuno Forte Strip 10 Kapsul', 'strip', 22, 10, 27000.00, 33000.00, 'Rak D1', '2028-01-20', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(64, 1, '8991001064', 'Redoxon Vitamin C + Zinc Tube 10 Tab', 'botol', 14, 10, 38000.00, 46000.00, 'Rak D1', '2027-12-16', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(65, 1, '8991001065', 'CDR Calcium-D-Redoxon Tube 10 Tab', 'botol', 14, 10, 41000.00, 49000.00, 'Rak D1', '2027-12-26', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(66, 1, '8991001066', 'Neurobion Forte Pink Strip 10 Tablet', 'strip', 23, 10, 39000.00, 46500.00, 'Rak D1', '2028-05-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(67, 1, '8991001067', 'Sangobion Kapsul Tambah Darah Strip 10', 'strip', 26, 10, 17500.00, 22000.00, 'Rak D1', '2028-04-14', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(68, 1, '8991001068', 'Vitamin B Complex IPI Botol 45 Tablet', 'botol', 20, 10, 5500.00, 8000.00, 'Rak D1', '2028-02-19', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(69, 1, '8991001069', 'Vitamin D3 1000 IU Strip 10 Tablet', 'strip', 28, 10, 14000.00, 18500.00, 'Rak D1', '2028-04-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(70, 1, '8991001070', 'Blackmores Vitamin C 500mg Botol 60', 'botol', 7, 10, 115000.00, 138000.00, 'Rak D1', '2028-03-10', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(71, 1, '8991001071', 'Holisticare Ester C Strip 4 Tablet', 'strip', 32, 10, 6200.00, 8500.00, 'Rak D1', '2028-01-10', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(72, 1, '8991001072', 'Becom-Zet Multivitamin Strip 10 Kaplet', 'strip', 24, 10, 23000.00, 28500.00, 'Rak D1', '2028-03-20', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(73, 1, '8991001073', 'Caviplex Multivitamin Strip 10 Kaplet', 'strip', 38, 10, 7500.00, 10500.00, 'Rak D1', '2028-04-04', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(74, 1, '8991001074', 'Natur-E 100 IU Strip 4 Kapsul', 'strip', 29, 10, 5500.00, 7500.00, 'Rak D1', '2028-01-30', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(75, 1, '8991001075', 'Curcuma Plus Sharpy Sirup 60ml', 'botol', 15, 10, 16000.00, 20500.00, 'Rak B1', '2027-11-26', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(76, 1, '8991001076', 'Scott Emulsion Original 200ml', 'botol', 11, 10, 44000.00, 53000.00, 'Rak B1', '2028-01-05', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(77, 1, '8991001077', 'Sakatonik ABC Strawberry Botol 30 Tab', 'botol', 17, 10, 15500.00, 20000.00, 'Rak D1', '2028-01-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(78, 1, '8991001078', 'Adem Sari Ching Ku Kaleng 320ml', 'pcs', 24, 10, 6000.00, 8500.00, 'Rak D2', '2027-09-12', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(79, 1, '8991001079', 'Larutan Penyegar Cap Kaki Tiga 320ml', 'pcs', 30, 10, 5500.00, 8000.00, 'Rak D2', '2027-10-12', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(80, 1, '8991001080', 'You C1000 Lemon Botol 140ml', 'botol', 28, 10, 6500.00, 9000.00, 'Rak D2', '2027-08-23', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(81, 1, '8991001081', 'Cetirizine 10mg Alergi Strip 10 Tablet', 'strip', 36, 10, 4500.00, 7500.00, 'Rak A2', '2028-05-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(82, 1, '8991001082', 'CTM Chlorpheniramine Strip 12 Tablet', 'strip', 50, 15, 1800.00, 3500.00, 'Rak A2', '2028-07-08', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(83, 1, '8991001083', 'Loratadine 10mg Strip 10 Tablet', 'strip', 24, 10, 5500.00, 8500.00, 'Rak A2', '2028-04-24', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(84, 1, '8991001084', 'Incidal-OD 10mg Strip 4 Kapsul', 'strip', 20, 10, 16500.00, 21000.00, 'Rak A2', '2028-03-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(85, 1, '8991001085', 'Counterpain Krim Nyeri Otot 15g', 'tube', 16, 10, 26000.00, 32500.00, 'Rak C2', '2028-04-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(86, 1, '8991001086', 'Voltaren Emulgel 10g', 'tube', 12, 10, 49000.00, 59000.00, 'Rak C2', '2028-02-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(87, 1, '8991001087', 'Hot In Cream Botol 60g', 'botol', 16, 10, 16000.00, 20500.00, 'Rak C2', '2028-05-04', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(88, 1, '8991001088', 'Minyak Kayu Putih Cap Lang 60ml', 'botol', 23, 10, 21000.00, 26000.00, 'Rak C3', '2028-10-16', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(89, 1, '8991001089', 'Minyak Telon My Baby Plus 60ml', 'botol', 22, 10, 16500.00, 21000.00, 'Rak C3', '2028-09-06', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(90, 1, '8991001090', 'FreshCare Roll On Citrus 10ml', 'botol', 32, 10, 11500.00, 15000.00, 'Rak C3', '2028-07-18', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(91, 1, '8991001091', 'Safe Care Aromatherapy Roll On 10ml', 'botol', 28, 10, 15000.00, 19000.00, 'Rak C3', '2028-06-28', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(92, 1, '8991001092', 'Balsem Lang 20g', 'pcs', 24, 10, 9500.00, 12500.00, 'Rak C3', '2028-09-16', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(93, 1, '8991001093', 'Salonpas Koyo Merah Bungkus 10 Lembar', 'pcs', 40, 10, 6500.00, 9000.00, 'Rak C3', '2028-08-07', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(94, 1, '8991001094', 'Hansaplast Plester Luka Box 10 Lembar', 'box', 33, 10, 4500.00, 7000.00, 'Rak C1', '2028-11-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(95, 1, '8991001095', 'Alkohol 70% Onemed Botol 100ml', 'botol', 26, 10, 5000.00, 8000.00, 'Rak C1', '2028-10-26', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(96, 1, '8991001096', 'Kasa Steril Onemed Box 16x16cm', 'box', 20, 10, 7500.00, 11000.00, 'Rak C1', '2028-11-15', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(97, 1, '8991001097', 'Bioplacenton Gel Luka Bakar 15g', 'tube', 14, 10, 26500.00, 33000.00, 'Rak C2', '2028-02-09', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(98, 1, '8991001098', 'Thrombophob Gel Memar 20g', 'tube', 11, 10, 56000.00, 67000.00, 'Rak C2', '2028-02-24', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19'),
(99, 1, '8991001099', 'Masker Medis Sensi Earloop Box 50 pcs', 'box', 13, 10, 24000.00, 32000.00, 'Rak C1', '2028-12-25', 1, '2026-12-06 01:47:19', '2026-12-06 01:49:42'),
(100, 1, '8991001100', 'ByeBye-Fever Kompres Demam Anak 1 Lembar', 'pcs', 30, 10, 7000.00, 10000.00, 'Rak C1', '2028-05-29', 1, '2026-12-06 01:47:19', '2026-12-06 01:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_name` varchar(100) NOT NULL,
  `owner_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pin_code` varchar(6) DEFAULT NULL COMMENT 'PIN opsional untuk akses cepat kasir',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `store_name`, `owner_name`, `phone`, `address`, `pin_code`, `created_at`, `updated_at`) VALUES
(1, 'Toko Obat Syifa\r\n', 'Ibu Wulan', '081234567890', 'Jl. Kesehatan No. 12, Bekasi', '1234', '2026-12-06 01:07:28', '2026-12-06 01:56:20');

-- --------------------------------------------------------

--
-- Table structure for table `store_users`
--

CREATE TABLE `store_users` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role_label` varchar(50) NOT NULL DEFAULT 'Apoteker / Kasir',
  `pin_code` varchar(6) NOT NULL DEFAULT '1234',
  `avatar_icon` varchar(50) NOT NULL DEFAULT 'fa-user-nurse',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_users`
--

INSERT INTO `store_users` (`id`, `store_id`, `full_name`, `role_label`, `pin_code`, `avatar_icon`, `is_active`, `created_at`) VALUES
(1, 1, 'Ibu Wulan', 'Pemilik Toko', '1234', 'fa-user-nurse', 1, '2026-12-06 01:38:05'),
(2, 1, 'Pak Dawawi', 'Co-Owner', '2222', 'fa-user-tie', 1, '2026-12-06 01:38:05'),
(3, 1, 'Rafi Akmal Fadhilah', 'System Admin & Manajemen', '3333', 'fa-user-shield', 1, '2026-12-06 01:38:05');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_id` int(10) UNSIGNED NOT NULL,
  `invoice_number` varchar(30) NOT NULL COMMENT 'Format: INV-YYYYMMDD-XXX',
  `total_items` int(11) NOT NULL DEFAULT 0,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('TUNAI','QRIS') NOT NULL DEFAULT 'TUNAI',
  `cash_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cash_change` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `store_id`, `invoice_number`, `total_items`, `total_amount`, `payment_method`, `cash_received`, `cash_change`, `created_at`) VALUES
(101, 1, 'INV-20261206-0001', 3, 19000.00, 'TUNAI', 20000.00, 1000.00, '2026-12-06 01:12:15'),
(102, 1, 'INV-20261206-0002', 2, 36000.00, 'QRIS', 36000.00, 0.00, '2026-12-06 01:35:40'),
(103, 1, 'INV-20261206-0003', 2, 26000.00, 'TUNAI', 50000.00, 24000.00, '2026-12-06 02:04:10'),
(104, 1, 'INV-20261206-0004', 2, 97500.00, 'QRIS', 97500.00, 0.00, '2026-12-06 02:28:55'),
(105, 1, 'INV-20261206-0005', 3, 15000.00, 'TUNAI', 20000.00, 5000.00, '2026-12-06 03:02:19'),
(106, 1, 'INV-20261206-0006', 1, 46000.00, 'QRIS', 46000.00, 0.00, '2026-12-06 03:41:03'),
(107, 1, 'INV-20261206-0007', 3, 28000.00, 'TUNAI', 30000.00, 2000.00, '2026-12-06 04:15:22'),
(108, 1, 'INV-20261206-0008', 2, 68500.00, 'QRIS', 68500.00, 0.00, '2026-12-06 04:50:47'),
(109, 1, 'INV-20261206-0009', 1, 32500.00, 'TUNAI', 50000.00, 17500.00, '2026-12-06 05:30:11'),
(110, 1, 'INV-20261206-0010', 3, 22000.00, 'TUNAI', 25000.00, 3000.00, '2026-12-06 06:18:05'),
(111, 1, 'INV-20261206-0011', 2, 58000.00, 'QRIS', 58000.00, 0.00, '2026-12-06 07:05:33'),
(112, 1, 'INV-20261206-0012', 2, 16500.00, 'TUNAI', 20000.00, 3500.00, '2026-12-06 08:12:49'),
(113, 1, 'INV-20261206-0013', 1, 138000.00, 'QRIS', 138000.00, 0.00, '2026-12-06 09:20:14'),
(114, 1, 'INV-20261206-0014', 3, 34000.00, 'TUNAI', 50000.00, 16000.00, '2026-12-06 10:45:29'),
(115, 1, 'INV-20261206-0015', 1, 49000.00, 'QRIS', 49000.00, 0.00, '2026-12-06 11:55:08'),
(116, 1, 'INV-20261206-0016', 3, 24500.00, 'TUNAI', 25000.00, 500.00, '2026-12-06 12:30:41');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `medicine_id` int(10) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `medicine_id`, `qty`, `unit_price`, `subtotal`) VALUES
(30, 101, 21, 2, 5000.00, 10000.00),
(31, 101, 41, 1, 9000.00, 9000.00),
(32, 102, 1, 2, 18000.00, 36000.00),
(33, 103, 23, 2, 13000.00, 26000.00),
(34, 104, 62, 1, 79000.00, 79000.00),
(35, 104, 69, 1, 18500.00, 18500.00),
(36, 105, 25, 1, 6000.00, 6000.00),
(37, 105, 55, 2, 4500.00, 9000.00),
(38, 106, 64, 1, 46000.00, 46000.00),
(39, 107, 48, 2, 10000.00, 20000.00),
(40, 107, 50, 4, 2000.00, 8000.00),
(41, 108, 66, 1, 46500.00, 46500.00),
(42, 108, 67, 1, 22000.00, 22000.00),
(43, 109, 85, 1, 32500.00, 32500.00),
(44, 110, 11, 1, 10000.00, 10000.00),
(45, 110, 35, 1, 7000.00, 7000.00),
(46, 110, 21, 1, 5000.00, 5000.00),
(47, 111, 88, 1, 26000.00, 26000.00),
(48, 111, 99, 1, 32000.00, 32000.00),
(49, 112, 12, 1, 8000.00, 8000.00),
(50, 112, 71, 1, 8500.00, 8500.00),
(51, 113, 70, 1, 138000.00, 138000.00),
(52, 114, 4, 1, 26000.00, 26000.00),
(53, 114, 94, 1, 7000.00, 7000.00),
(54, 115, 19, 1, 49000.00, 49000.00),
(55, 116, 24, 1, 14500.00, 14500.00),
(56, 116, 21, 2, 5000.00, 10000.00);

--
-- Triggers `transaction_items`
--
DELIMITER $$
CREATE TRIGGER `trg_after_insert_tx_item` AFTER INSERT ON `transaction_items` FOR EACH ROW BEGIN
  UPDATE `medicines`
  SET `stock` = GREATEST(0, `stock` - NEW.qty)
  WHERE `id` = NEW.medicine_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daily_sales_summary`
-- (See below for the actual view)
--
CREATE TABLE `v_daily_sales_summary` (
`store_id` int(10) unsigned
,`sales_date` date
,`total_transactions` bigint(21)
,`total_omzet` decimal(34,2)
,`total_tunai` decimal(34,2)
,`total_qris` decimal(34,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_medicine_inventory`
-- (See below for the actual view)
--
CREATE TABLE `v_medicine_inventory` (
`id` int(10) unsigned
,`store_id` int(10) unsigned
,`barcode` varchar(50)
,`name` varchar(150)
,`unit` enum('strip','botol','box','tube','sachet','pcs')
,`stock` int(11)
,`min_stock_threshold` int(11)
,`sell_price` decimal(12,2)
,`rack_location` varchar(50)
,`expired_date` date
,`days_until_expired` int(7)
,`expiry_status` varchar(6)
,`is_low_stock` int(1)
);

-- --------------------------------------------------------

--
-- Structure for view `v_daily_sales_summary`
--
DROP TABLE IF EXISTS `v_daily_sales_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daily_sales_summary`  AS SELECT `transactions`.`store_id` AS `store_id`, cast(`transactions`.`created_at` as date) AS `sales_date`, count(`transactions`.`id`) AS `total_transactions`, sum(`transactions`.`total_amount`) AS `total_omzet`, sum(case when `transactions`.`payment_method` = 'TUNAI' then `transactions`.`total_amount` else 0 end) AS `total_tunai`, sum(case when `transactions`.`payment_method` = 'QRIS' then `transactions`.`total_amount` else 0 end) AS `total_qris` FROM `transactions` GROUP BY `transactions`.`store_id`, cast(`transactions`.`created_at` as date) ;

-- --------------------------------------------------------

--
-- Structure for view `v_medicine_inventory`
--
DROP TABLE IF EXISTS `v_medicine_inventory`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_medicine_inventory`  AS SELECT `m`.`id` AS `id`, `m`.`store_id` AS `store_id`, `m`.`barcode` AS `barcode`, `m`.`name` AS `name`, `m`.`unit` AS `unit`, `m`.`stock` AS `stock`, `m`.`min_stock_threshold` AS `min_stock_threshold`, `m`.`sell_price` AS `sell_price`, `m`.`rack_location` AS `rack_location`, `m`.`expired_date` AS `expired_date`, to_days(`m`.`expired_date`) - to_days(curdate()) AS `days_until_expired`, CASE WHEN to_days(`m`.`expired_date`) - to_days(curdate()) <= 14 THEN 'KRITIS' WHEN to_days(`m`.`expired_date`) - to_days(curdate()) <= 30 THEN 'SEGERA' ELSE 'AMAN' END AS `expiry_status`, CASE WHEN `m`.`stock` <= `m`.`min_stock_threshold` THEN 1 ELSE 0 END AS `is_low_stock` FROM `medicines` AS `m` WHERE `m`.`is_active` = 1 ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_store_barcode` (`store_id`,`barcode`),
  ADD KEY `idx_med_name` (`name`),
  ADD KEY `idx_med_expired` (`expired_date`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_users`
--
ALTER TABLE `store_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_store_users_store` (`store_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_invoice_number` (`invoice_number`),
  ADD KEY `idx_tx_created_at` (`created_at`),
  ADD KEY `fk_transactions_store` (`store_id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tx_items_transaction` (`transaction_id`),
  ADD KEY `fk_tx_items_medicine` (`medicine_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `store_users`
--
ALTER TABLE `store_users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `fk_medicines_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `store_users`
--
ALTER TABLE `store_users`
  ADD CONSTRAINT `fk_store_users_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_store` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `fk_tx_items_medicine` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tx_items_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
