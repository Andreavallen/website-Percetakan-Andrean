-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Sep 2026 pada 21.21
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `percetakan_andrean_v2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `user_name` varchar(150) NOT NULL,
  `action_text` varchar(255) NOT NULL,
  `category` enum('Pesanan','Produksi','Pembayaran','Pelanggan','Akun','Sistem') NOT NULL DEFAULT 'Sistem',
  `status` enum('Berhasil','Gagal') NOT NULL DEFAULT 'Berhasil',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `user_name`, `action_text`, `category`, `status`, `created_at`) VALUES
(1, 1, 'Admin Andrean', 'Mengubah status pembayaran #133 menjadi gagal', 'Pembayaran', 'Berhasil', '2026-09-07 19:10:23'),
(2, 1, 'Admin Andrean', 'Mengubah status pembayaran #134 menjadi konfirmasi', 'Pembayaran', 'Berhasil', '2026-09-07 19:10:33'),
(3, 1, 'Admin Andrean', 'Mengubah status pembayaran #135 menjadi selesai', 'Pembayaran', 'Berhasil', '2026-09-07 19:11:00'),
(4, 1, 'Admin Andrean', 'Mengubah status pembayaran #135 menjadi konfirmasi', 'Pembayaran', 'Berhasil', '2026-09-07 19:19:41'),
(5, 1, 'Admin Andrean', 'Mengubah statdus pembayaran #135 menjadi selesai', 'Pembayaran', 'Berhasil', '2026-09-07 19:19:42'),
(6, 1, 'Admin Andrean', 'Mengubah status pesanan #202 menjadi selesai', 'Pesanan', 'Berhasil', '2026-09-07 19:20:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `pesanan_id` int(10) UNSIGNED NOT NULL,
  `produk_id` int(10) UNSIGNED DEFAULT NULL,
  `ukuran` varchar(100) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `rating_bintang` tinyint(3) UNSIGNED DEFAULT NULL,
  `ulasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `produk_id`, `ukuran`, `jumlah`, `harga_satuan`, `subtotal`, `catatan`) VALUES
(1, 1, 1, 'F4', 10, 115000.00, 1150000.00, NULL),
(2, 2, 1, '24 x 35 (Folio)', 10, 115000.00, 1150000.00, NULL),
(3, 3, 1, 'F4', 10, 115000.00, 1150000.00, NULL),
(4, 4, 2, 'Std', 1, 85000.00, 85000.00, 'Kartu Nama a/n Hafiz'),
(5, 5, 2, 'Std', 1, 85000.00, 85000.00, 'Kartu Nama a/n Dita M'),
(6, 6, 2, 'Std', 1, 85000.00, 85000.00, 'Kartu Nama a/n Satia N'),
(7, 7, 2, 'Std', 1, 85000.00, 85000.00, 'Kartu Nama a/n Yolanda F'),
(8, 8, 2, 'Std', 1, 85000.00, 85000.00, 'Kartu Nama a/n Dipta R'),
(9, 9, 2, 'Std', 1, 85000.00, 85000.00, 'Kartu Nama a/n Jafar N'),
(10, 10, 3, 'F4', 2, 140000.00, 280000.00, NULL),
(11, 11, 4, '14 x 27', 2, 130000.00, 260000.00, NULL),
(12, 12, 5, '40 x 100 cm', 2, 450000.00, 900000.00, NULL),
(13, 13, 6, '1.7 x 5.5 cm', 1, 65000.00, 65000.00, 'PT. BARA TABANG'),
(14, 14, 6, '1.7 x 8 cm', 1, 65000.00, 65000.00, 'DERMAGA PERKASAPRATAMA'),
(15, 15, 6, '1.7 x 7 cm', 1, 65000.00, 65000.00, 'PT. FAJAR SAKTI PRIMA'),
(16, 16, 6, '1.7 x 8 cm', 1, 65000.00, 65000.00, 'FIRMAN KETAUN PERKASA'),
(17, 17, 6, '1.7 x 8 cm', 1, 65000.00, 65000.00, 'PT. GUNUNGBAYAN PRATAMACOAL'),
(18, 18, 6, '1.7 x 7 cm', 1, 65000.00, 65000.00, 'PT. INDONESIA PRATAMA'),
(19, 19, 6, '1.7 x 7.5 cm', 1, 65000.00, 65000.00, 'PERKASA INAKAKERTA'),
(20, 20, 6, '1.7 x 5.5 cm', 1, 65000.00, 65000.00, 'PT. TANUR JAYA'),
(21, 21, 6, '1.7 x 7 cm', 1, 65000.00, 65000.00, 'PT. TEGUH SINARABADI'),
(22, 22, 6, '1.7 x 5.5 cm', 1, 65000.00, 65000.00, 'PT. TIWA ABADI'),
(23, 23, 6, '1.7 x 8 cm', 1, 65000.00, 65000.00, 'PT. WAHANA BARATAMA MINING'),
(24, 24, 6, '1.7 x 8 cm', 1, 65000.00, 65000.00, 'PT. KALIMANTAN CITRA BARA'),
(25, 25, 6, '1.7 x 7.8 cm', 1, 65000.00, 65000.00, 'PT. BAYAN RESOURCES TBK.'),
(26, 26, 6, '1.7 x 7 cm', 1, 65000.00, 65000.00, 'PT. KARIANGAU POWER'),
(27, 27, 6, '1.7 x 4.5 cm', 1, 65000.00, 65000.00, 'PT. MUJI LINES'),
(28, 28, 6, '2.3 x 3 cm', 1, 65000.00, 65000.00, 'PT. NIRMALA MATRANUSA'),
(29, 29, 7, '1.5 x 1.5 m', 4, 70000.00, 280000.00, 'Properti milik PT. BUMITAMA GUNAJAYA AGRO'),
(30, 30, 8, '14 x 14 cm', 1, 320000.00, 320000.00, 'DRIMIX - Visi Talk#2'),
(31, 31, 9, '28 x 93 mm', 2, 150000.00, 300000.00, NULL),
(32, 32, 10, '2 x 5 cm', 1, 80000.00, 80000.00, 'AB'),
(33, 33, 11, '0.9 x 2.7 m', 1, 210000.00, 210000.00, 'K-MBSS Training Workshop'),
(34, 34, 12, 'A4', 20, 11500.00, 230000.00, NULL),
(35, 35, 13, '8 x 12 cm', 32, 8000.00, 256000.00, NULL),
(36, 36, 14, 'A4', 43, 12000.00, 516000.00, NULL),
(37, 37, 15, '1/2 F4', 120, 4166.67, 500000.40, NULL),
(38, 38, 16, '2 x 6.5 cm', 1, 70000.00, 70000.00, 'dr. Valerian'),
(39, 39, 16, '2 x 6.5 cm', 1, 70000.00, 70000.00, 'dr. Indra'),
(40, 40, 17, '3x5 & 2x5 cm', 1, 220000.00, 220000.00, NULL),
(41, 41, 16, '1.5 x 3 cm', 5, 70000.00, 350000.00, 'GAIKINDO INDONESIA INTERNATIONAL AUTO SHOW'),
(42, 42, 18, '5 x 9 cm', 2, 100000.00, 200000.00, 'Wiwin K.R'),
(43, 43, 16, '3 x 4 cm', 1, 70000.00, 70000.00, 'Logo Waterindo Warna Biru'),
(44, 44, 19, '14 x 25 cm', 100, 22500.00, 2250000.00, NULL),
(45, 45, 20, '9x18 & 10x18', 100, 22500.00, 2250000.00, NULL),
(46, 46, 21, '3 cm', 5, 45000.00, 225000.00, 'Cablenet'),
(47, 47, 1, '11 x 23', 10, 95000.00, 950000.00, NULL),
(48, 48, 1, 'F4', 10, 115000.00, 1150000.00, NULL),
(49, 49, 22, '60 x 160 cm', 4, 190000.00, 760000.00, 'Fillyou WithBeauty & RapidResult'),
(50, 50, 16, '43 x 70', 1, 145000.00, 145000.00, NULL),
(51, 51, 10, '2 x 5 cm', 1, 80000.00, 80000.00, 'AB'),
(52, 52, 23, '4 x 5 cm', 1, 90000.00, 90000.00, NULL),
(53, 53, 24, 'A4', 2, 950000.00, 1900000.00, NULL),
(54, 54, 10, '27 x 43 cm', 1, 80000.00, 80000.00, 'SIP'),
(55, 55, 10, '32 x 43 cm', 1, 80000.00, 80000.00, 'Nama'),
(56, 56, 10, '2 x 3 cm', 1, 80000.00, 80000.00, 'TTD'),
(57, 57, 10, '2 x 3 cm', 1, 80000.00, 80000.00, 'TTD'),
(58, 58, 10, '3 x 3 cm', 2, 80000.00, 160000.00, 'TTD'),
(59, 59, 10, '1.5 x 5 cm', 1, 80000.00, 80000.00, 'TTD'),
(60, 60, 16, '3 x 3 cm', 1, 85000.00, 85000.00, NULL),
(61, 61, 10, '4 x 4 cm', 1, 80000.00, 80000.00, 'TTD'),
(62, 62, 23, '4 x 3 cm', 1, 90000.00, 90000.00, 'Nama'),
(63, 63, 10, '2 x 4 cm', 1, 80000.00, 80000.00, 'TTD'),
(64, 64, 25, '2 cm', 1, 110000.00, 110000.00, NULL),
(65, 65, 10, '2 x 3 cm', 1, 80000.00, 80000.00, 'Mara Nusa'),
(66, 66, 10, '2 x 9 cm', 1, 80000.00, 80000.00, 'Citra Bara'),
(67, 67, 10, '2 x 3 cm', 1, 80000.00, 80000.00, 'Mara Nusa'),
(68, 68, 10, '3 x 9 cm', 1, 80000.00, 80000.00, 'Citra Bara'),
(69, 69, 10, '2 x 3 cm', 1, 80000.00, 80000.00, 'Mara Nusa'),
(70, 70, 26, '2 x 5 cm', 1, 90000.00, 90000.00, NULL),
(71, 71, 10, '1 x 6 cm', 1, 70000.00, 70000.00, 'Checkout'),
(72, 72, 10, '3 x 5 cm', 1, 80000.00, 80000.00, NULL),
(73, 73, 10, '2 x 4 cm', 1, 70000.00, 70000.00, NULL),
(74, 74, 3, 'F4', 2, 140000.00, 280000.00, NULL),
(75, 75, 4, '14/27', 2, 130000.00, 260000.00, NULL),
(76, 76, 28, '-', 1, 90000.00, 90000.00, 'Eka Firmansyah'),
(77, 77, 16, '4 cm', 1, 80000.00, 80000.00, 'Sinar Medika Prima'),
(78, 78, 16, '4 cm', 4, 80000.00, 320000.00, 'Provinsi dan Kabupaten'),
(79, 79, 10, '1 x 4 cm', 1, 70000.00, 70000.00, 'Checkout'),
(80, 80, 10, '2 x 5 cm', 1, 90000.00, 90000.00, 'Non Respon'),
(81, 81, 10, '1 x 5 cm', 1, 70000.00, 70000.00, NULL),
(82, 82, 10, '2 x 4 cm', 1, 70000.00, 70000.00, NULL),
(83, 83, 29, '5 x 20 cm', 1, 150000.00, 150000.00, 'Sri'),
(84, 84, 29, '2 x 5 cm', 1, 100000.00, 100000.00, 'Sri'),
(85, 85, 30, '5 x 20 cm', 1, 150000.00, 150000.00, 'Elisa'),
(86, 86, 30, '2 x 5 cm', 1, 100000.00, 100000.00, 'Elisa'),
(87, 87, 30, '5 x 20 cm', 2, 150000.00, 300000.00, 'Elisa'),
(88, 88, 29, '2 x 5 cm', 2, 150000.00, 300000.00, 'Buca'),
(89, 89, 10, '2 x 4 cm', 4, 75000.00, 300000.00, 'KSO PP'),
(90, 90, 31, '-', 2, 100000.00, 200000.00, NULL),
(91, 91, 16, '3 x 3 cm', 2, 70000.00, 140000.00, 'GNT'),
(92, 92, 16, 'Std', 1, 70000.00, 70000.00, 'Aprilindo'),
(93, 93, 32, 'Std', 1, 50000.00, 50000.00, NULL),
(94, 94, 16, '1.5 x 5 cm', 1, 70000.00, 70000.00, 'Sauvana'),
(95, 95, 16, '1.5 x 5 cm', 1, 70000.00, 70000.00, 'Konfigurasi'),
(96, 96, 28, '-', 1, 90000.00, 90000.00, 'Cipto'),
(97, 97, 28, '-', 1, 90000.00, 90000.00, 'Erni Yustina'),
(98, 98, 10, '3 x 4 cm', 1, 80000.00, 80000.00, NULL),
(99, 99, 16, 'Std', 3, 100000.00, 300000.00, 'Pemprov DKI'),
(100, 100, 33, '1/4 F', 20, 400000.00, 400000.00, NULL),
(101, 101, 16, '1.5 x 5 cm', 1, 70000.00, 70000.00, 'Savyavasa Residense'),
(102, 102, 16, '1.5 x 5 cm', 1, 70000.00, 70000.00, 'Confidential'),
(103, 103, 16, '1.5 x 5 cm', 1, 70000.00, 70000.00, 'Savyavasa Residense'),
(104, 104, 16, '1.5 x 5 cm', 1, 70000.00, 70000.00, 'Confidential'),
(105, 105, 16, 'Stdr', 3, 100000.00, 300000.00, 'Pemprov DKI'),
(106, 106, 34, 'Std', 1, 50000.00, 50000.00, NULL),
(107, 107, 10, '3 x 5 cm', 4, 80000.00, 320000.00, 'Courmout'),
(108, 108, 10, '4 x 5 cm', 2, 80000.00, 160000.00, 'MTS & SMA'),
(109, 109, 10, '2 x 4 cm', 3, 75000.00, 225000.00, 'Bambang, Vonita, Donny'),
(110, 110, 10, '2 x 5 cm', 1, 70000.00, 70000.00, NULL),
(111, 111, 28, 'std', 2, 90000.00, 180000.00, 'Gita & Kurniwati'),
(112, 112, 28, 'std', 2, 90000.00, 180000.00, 'Gita & Kurniwati'),
(113, 113, 16, '4 cm', 1, 80000.00, 80000.00, 'KSO'),
(114, 114, 10, 'std', 2, 80000.00, 160000.00, 'KSO'),
(115, 115, 10, 'std', 1, 80000.00, 80000.00, 'DB'),
(116, 116, 35, '2 x 5 cm', 1, 95000.00, 95000.00, NULL),
(117, 117, 36, '2 x 5 cm', 1, 110000.00, 110000.00, NULL),
(118, 118, 35, '2 x 5 cm', 1, 95000.00, 95000.00, NULL),
(119, 119, 36, '2 x 5 cm', 1, 110000.00, 110000.00, NULL),
(120, 120, 10, '4 x 4 cm', 1, 80000.00, 80000.00, 'TTD'),
(121, 121, 10, 'std', 1, 80000.00, 80000.00, 'Buku ini'),
(122, 122, 10, 'std', 1, 80000.00, 80000.00, 'Corra'),
(123, 123, 37, '-', 5, 200000.00, 200000.00, NULL),
(124, 124, 38, '-', 5, 200000.00, 200000.00, NULL),
(125, 125, 37, '-', 5, 200000.00, 200000.00, NULL),
(126, 126, 38, '-', 5, 200000.00, 200000.00, NULL),
(127, 127, 16, '1.5 x 6 cm', 1, 70000.00, 70000.00, 'Biru'),
(128, 128, 16, '1.5 x 6 cm', 1, 70000.00, 70000.00, 'Biru'),
(129, 129, 16, '3 x 4 cm', 1, 70000.00, 70000.00, 'Biru dan Gold'),
(130, 130, 16, '3 x 4 cm', 1, 80000.00, 80000.00, 'Biru dan Gold'),
(131, 202, 1, '', 1, 115000.00, 115000.00, '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `nama_pemilik` varchar(150) NOT NULL,
  `nama_perusahaan` varchar(150) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `tipe_pelanggan` enum('individu','perusahaan','reseller') NOT NULL DEFAULT 'individu',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `user_id`, `nama_pemilik`, `nama_perusahaan`, `email`, `no_telepon`, `alamat`, `kota`, `provinsi`, `kode_pos`, `tipe_pelanggan`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'ISH / PT. INFOMEDIA SOLUSI HUMANIKA', 'ISH / PT. INFOMEDIA SOLUSI HUMANIKA', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:13', '2026-09-07 06:21:53'),
(2, 3, 'ISH Infomedia Jakarta', 'ISH Infomedia Jakarta', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:13', '2026-09-07 06:21:53'),
(3, 4, 'ISH Jakarta', 'ISH Jakarta', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:13', '2026-09-07 06:21:53'),
(4, 5, 'NOTARIS SRI AMELIA HARIMUKTI, S.H., M.Kn.', '', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:13', '2026-09-07 06:21:53'),
(5, 6, 'Bayan Group', 'Bayan Group', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(6, 7, 'PT. BUMITAMA GUNAJAYA AGRO', 'PT. BUMITAMA GUNAJAYA AGRO', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(7, 8, 'DRIMIX - Visi Talk#2', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(8, 9, 'Cash', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(9, 10, 'Korea-MBSS', 'Korea-MBSS', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(10, 11, 'Surga Tinta', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(11, 12, 'OPAL DENTAL', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(12, 13, 'GAIKINDO', 'GAIKINDO', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(13, 14, 'Waterindo', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(14, 15, 'Cablenet', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(15, 16, 'DDS', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(16, 17, 'SDI Darul Ulum', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(17, 18, 'PT. FIRMAN KETUA PERKASA', 'PT. FIRMAN KETUA PERKASA', NULL, '', NULL, NULL, NULL, NULL, 'perusahaan', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(18, 19, 'Noel', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(19, 20, 'Bank Sumsel', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(20, 21, 'Bank Taspen', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(21, 22, 'cash', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:14', '2026-09-07 06:21:53'),
(22, 23, 'Savyavasa Residense', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:15', '2026-09-07 06:21:53'),
(23, 24, 'Javanegra', '', NULL, '', NULL, NULL, NULL, NULL, 'individu', 'aktif', '2026-09-07 06:14:15', '2026-09-07 06:21:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(10) UNSIGNED NOT NULL,
  `pesanan_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL DEFAULT 0.00,
  `metode_pembayaran` enum('transfer','cash','cek','kartu_kredit','ewallet') NOT NULL DEFAULT 'transfer',
  `status` enum('pending','konfirmasi','selesai','gagal') NOT NULL DEFAULT 'pending',
  `bank` varchar(50) DEFAULT NULL,
  `nomor_referensi` varchar(100) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_pembayaran` date NOT NULL DEFAULT curdate(),
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pesanan_id`, `user_id`, `jumlah_bayar`, `metode_pembayaran`, `status`, `bank`, `nomor_referensi`, `bukti_pembayaran`, `tanggal_pembayaran`, `catatan`, `created_at`) VALUES
(2, 1, NULL, 1150000.00, 'transfer', 'selesai', 'bni', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(3, 2, NULL, 500000.00, 'transfer', 'selesai', 'bni', '', '', '0000-00-00', 'DP', '0000-00-00 00:00:00'),
(4, 2, NULL, 650000.00, 'transfer', 'selesai', 'bni', '', '', '0000-00-00', 'Pelunasan', '0000-00-00 00:00:00'),
(5, 3, NULL, 1150000.00, 'transfer', 'selesai', 'bni', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(6, 4, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(7, 5, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(8, 6, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(9, 7, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(10, 8, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(11, 9, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(12, 10, NULL, 280000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(13, 11, NULL, 260000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(14, 12, NULL, 900000.00, 'transfer', 'selesai', '', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(15, 13, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(16, 14, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(17, 15, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(18, 16, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(19, 17, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(20, 18, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(21, 19, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(22, 20, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(23, 21, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(24, 22, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(25, 23, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(26, 24, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(27, 25, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(28, 26, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(29, 27, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(30, 28, NULL, 65000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(31, 29, NULL, 280000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(32, 30, NULL, 320000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(33, 31, NULL, 300000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(34, 32, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(35, 33, NULL, 210000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(36, 34, NULL, 230000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(37, 35, NULL, 256000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(38, 36, NULL, 516000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(39, 37, NULL, 500000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(40, 38, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(41, 39, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(42, 40, NULL, 220000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(43, 41, NULL, 350000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(44, 42, NULL, 200000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(45, 43, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(46, 44, NULL, 2250000.00, 'transfer', 'selesai', '', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(47, 45, NULL, 2250000.00, 'transfer', 'selesai', '', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(48, 46, NULL, 225000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(49, 47, NULL, 950000.00, 'transfer', 'selesai', 'bni', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(50, 48, NULL, 1150000.00, 'transfer', 'selesai', 'bni', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(51, 49, NULL, 760000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(52, 50, NULL, 145000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(53, 51, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(54, 52, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(55, 53, NULL, 1900000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(56, 54, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(57, 55, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(58, 56, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(59, 57, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(60, 58, NULL, 160000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(61, 59, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(62, 60, NULL, 85000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(63, 61, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(64, 62, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(65, 63, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(66, 64, NULL, 110000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(67, 65, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(68, 66, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(69, 67, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(70, 68, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(71, 69, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(72, 70, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(73, 71, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(74, 72, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(75, 73, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(76, 74, NULL, 280000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(77, 75, NULL, 260000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(78, 76, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(79, 77, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(80, 78, NULL, 320000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(81, 79, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(82, 80, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(83, 81, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(84, 82, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(85, 83, NULL, 150000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(86, 84, NULL, 100000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(87, 85, NULL, 150000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(88, 86, NULL, 100000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(89, 87, NULL, 300000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(90, 88, NULL, 300000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(91, 89, NULL, 300000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(92, 90, NULL, 200000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(93, 91, NULL, 140000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(94, 92, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(95, 93, NULL, 50000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(96, 94, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(97, 95, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(98, 96, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(99, 97, NULL, 90000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(100, 98, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(101, 99, NULL, 300000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(102, 100, NULL, 400000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(103, 101, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(104, 102, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(105, 103, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(106, 104, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(107, 105, NULL, 300000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(108, 106, NULL, 50000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(109, 107, NULL, 320000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(110, 108, NULL, 160000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(111, 109, NULL, 225000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(112, 110, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(113, 111, NULL, 180000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(114, 112, NULL, 180000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(115, 113, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(116, 114, NULL, 160000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(117, 115, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(118, 116, NULL, 95000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(119, 117, NULL, 110000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(120, 118, NULL, 95000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(121, 119, NULL, 110000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(122, 120, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(123, 121, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(124, 122, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(125, 123, NULL, 200000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(126, 124, NULL, 200000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(127, 125, NULL, 200000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(128, 126, NULL, 200000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(129, 127, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(130, 128, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(131, 129, NULL, 70000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(132, 130, NULL, 80000.00, 'transfer', 'selesai', 'bca', '', '', '0000-00-00', 'Pembayaran penuh', '0000-00-00 00:00:00'),
(133, 202, 14, 115000.00, 'transfer', 'gagal', '', '', NULL, '2026-09-08', NULL, '2026-09-07 19:05:48'),
(134, 202, 14, 100000.00, 'transfer', 'konfirmasi', '', '', NULL, '2026-09-08', NULL, '2026-09-07 19:09:59'),
(135, 202, 14, 15000.00, 'ewallet', 'selesai', '', '', NULL, '2026-09-08', NULL, '2026-09-07 19:10:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `no_pesanan` varchar(50) NOT NULL,
  `pelanggan_id` int(10) UNSIGNED NOT NULL,
  `status` enum('antrian','printing','finishing','ready','dikirim','selesai','batal') NOT NULL DEFAULT 'antrian',
  `tanggal_pesan` date NOT NULL DEFAULT curdate(),
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `total_harga` decimal(15,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `payment_deadline` datetime DEFAULT NULL,
  `payment_method` enum('transfer','cash','ewallet') DEFAULT NULL,
  `payment_bank` varchar(50) DEFAULT NULL,
  `payment_ewallet` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_ewallet`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `no_pesanan`, `pelanggan_id`, `status`, `tanggal_pesan`, `tanggal_jatuh_tempo`, `total_harga`, `catatan`, `payment_deadline`, `payment_method`, `payment_bank`, `payment_ewallet`, `created_at`, `updated_at`) VALUES
(1, 'NOTA-0001', 1, 'selesai', '2026-01-10', NULL, 1150000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(2, 'NOTA-0002', 2, 'selesai', '2026-01-17', NULL, 1150000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(3, 'NOTA-0003', 1, 'selesai', '2026-01-30', NULL, 1150000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(4, 'NOTA-0004', 3, 'selesai', '2026-02-02', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(5, 'NOTA-0005', 3, 'selesai', '2026-02-11', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(6, 'NOTA-0006', 3, 'selesai', '2026-02-11', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(7, 'NOTA-0007', 3, 'selesai', '2026-02-11', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(8, 'NOTA-0008', 3, 'selesai', '2026-02-11', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(9, 'NOTA-0009', 3, 'selesai', '2026-02-11', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(10, 'NOTA-0010', 3, 'selesai', '2026-02-11', NULL, 280000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(11, 'NOTA-0011', 3, 'selesai', '2026-02-11', NULL, 260000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(12, 'NOTA-0012', 4, 'selesai', '2026-02-12', NULL, 900000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(13, 'NOTA-0013', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(14, 'NOTA-0014', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(15, 'NOTA-0015', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(16, 'NOTA-0016', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(17, 'NOTA-0017', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(18, 'NOTA-0018', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(19, 'NOTA-0019', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(20, 'NOTA-0020', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(21, 'NOTA-0021', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(22, 'NOTA-0022', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(23, 'NOTA-0023', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(24, 'NOTA-0024', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(25, 'NOTA-0025', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(26, 'NOTA-0026', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(27, 'NOTA-0027', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(28, 'NOTA-0028', 5, 'selesai', '2026-05-02', NULL, 65000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(29, 'NOTA-0029', 6, 'selesai', '2026-05-04', NULL, 280000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(30, 'NOTA-0030', 7, 'selesai', '2026-05-10', NULL, 320000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(31, 'NOTA-0031', 8, 'selesai', '2026-06-25', NULL, 300000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(32, 'NOTA-0032', 8, 'selesai', '2026-06-25', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(33, 'NOTA-0033', 9, 'selesai', '2026-07-11', NULL, 210000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:40', '2026-09-07 06:24:40'),
(34, 'NOTA-0034', 9, 'selesai', '2026-07-11', NULL, 230000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(35, 'NOTA-0035', 9, 'selesai', '2026-07-11', NULL, 256000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(36, 'NOTA-0036', 9, 'selesai', '2026-07-11', NULL, 516000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(37, 'NOTA-0037', 10, 'selesai', '2026-07-15', NULL, 500000.40, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(38, 'NOTA-0038', 11, 'selesai', '2026-07-15', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(39, 'NOTA-0039', 11, 'selesai', '2026-07-15', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(40, 'NOTA-0040', 8, 'selesai', '2026-07-23', NULL, 220000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(41, 'NOTA-0041', 12, 'selesai', '2026-07-23', NULL, 350000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(42, 'NOTA-0042', 13, 'selesai', '2026-07-24', NULL, 200000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(43, 'NOTA-0043', 13, 'selesai', '2026-07-24', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(44, 'NOTA-0044', 8, 'selesai', '2026-08-05', NULL, 2250000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(45, 'NOTA-0045', 8, 'selesai', '2026-08-05', NULL, 2250000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(46, 'NOTA-0046', 14, 'selesai', '2026-09-03', NULL, 225000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(47, 'NOTA-0047', 1, 'selesai', '2026-10-13', NULL, 950000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(48, 'NOTA-0048', 1, 'selesai', '2026-10-13', NULL, 1150000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(49, 'NOTA-0049', 9, 'selesai', '2026-10-14', NULL, 760000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(50, 'NOTA-0050', 8, 'selesai', '2026-10-14', NULL, 145000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(51, 'NOTA-0051', 8, 'selesai', '2026-05-20', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(52, 'NOTA-0052', 8, 'selesai', '2026-05-20', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(53, 'NOTA-0053', 8, 'selesai', '2026-05-21', NULL, 1900000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(54, 'NOTA-0054', 15, 'selesai', '2026-05-21', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(55, 'NOTA-0055', 15, 'selesai', '2026-05-21', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(56, 'NOTA-0056', 16, 'selesai', '2026-05-21', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(57, 'NOTA-0057', 8, 'selesai', '2026-05-21', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(58, 'NOTA-0058', 8, 'selesai', '2026-05-21', NULL, 160000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(59, 'NOTA-0059', 8, 'selesai', '2026-05-22', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(60, 'NOTA-0060', 8, 'selesai', '2026-05-22', NULL, 85000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(61, 'NOTA-0061', 8, 'selesai', '2026-05-22', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(62, 'NOTA-0062', 8, 'selesai', '2026-05-26', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(63, 'NOTA-0063', 8, 'selesai', '2026-05-26', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(64, 'NOTA-0064', 8, 'selesai', '2026-05-26', NULL, 110000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(65, 'NOTA-0065', 17, 'selesai', '2026-05-28', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(66, 'NOTA-0066', 17, 'selesai', '2026-05-28', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(67, 'NOTA-0067', 17, 'selesai', '2026-05-28', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(68, 'NOTA-0068', 17, 'selesai', '2026-05-28', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(69, 'NOTA-0069', 8, 'selesai', '2026-05-29', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(70, 'NOTA-0070', 8, 'selesai', '2026-05-29', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(71, 'NOTA-0071', 8, 'selesai', '2026-06-03', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(72, 'NOTA-0072', 8, 'selesai', '2026-06-04', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(73, 'NOTA-0073', 8, 'selesai', '2026-06-04', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(74, 'NOTA-0074', 18, 'selesai', '2026-06-05', NULL, 280000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(75, 'NOTA-0075', 18, 'selesai', '2026-06-05', NULL, 260000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(76, 'NOTA-0076', 19, 'selesai', '2026-06-05', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(77, 'NOTA-0077', 8, 'selesai', '2026-06-05', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(78, 'NOTA-0078', 8, 'selesai', '2026-06-05', NULL, 320000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(79, 'NOTA-0079', 8, 'selesai', '2026-06-06', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(80, 'NOTA-0080', 8, 'selesai', '2026-06-08', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(81, 'NOTA-0081', 8, 'selesai', '2026-06-08', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(82, 'NOTA-0082', 8, 'selesai', '2026-06-10', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(83, 'NOTA-0083', 8, 'selesai', '2026-06-11', NULL, 150000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(84, 'NOTA-0084', 8, 'selesai', '2026-06-11', NULL, 100000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(85, 'NOTA-0085', 8, 'selesai', '2026-06-11', NULL, 150000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(86, 'NOTA-0086', 8, 'selesai', '2026-06-11', NULL, 100000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(87, 'NOTA-0087', 8, 'selesai', '2026-06-11', NULL, 300000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(88, 'NOTA-0088', 8, 'selesai', '2026-06-11', NULL, 300000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(89, 'NOTA-0089', 8, 'selesai', '2026-06-11', NULL, 300000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(90, 'NOTA-0090', 18, 'selesai', '2026-06-11', NULL, 200000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(91, 'NOTA-0091', 8, 'selesai', '2026-06-11', NULL, 140000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(92, 'NOTA-0092', 8, 'selesai', '2026-06-12', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(93, 'NOTA-0093', 8, 'selesai', '2026-06-12', NULL, 50000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(94, 'NOTA-0094', 8, 'selesai', '2026-06-12', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(95, 'NOTA-0095', 8, 'selesai', '2026-06-12', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(96, 'NOTA-0096', 19, 'selesai', '2026-06-12', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(97, 'NOTA-0097', 20, 'selesai', '2026-06-12', NULL, 90000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(98, 'NOTA-0098', 21, 'selesai', '2026-06-15', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(99, 'NOTA-0099', 8, 'selesai', '2026-06-15', NULL, 300000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(100, 'NOTA-0100', 8, 'selesai', '2026-06-16', NULL, 400000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(101, 'NOTA-0101', 22, 'selesai', '2026-06-16', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(102, 'NOTA-0102', 22, 'selesai', '2026-06-17', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(103, 'NOTA-0103', 22, 'selesai', '2026-06-17', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(104, 'NOTA-0104', 22, 'selesai', '2026-06-17', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(105, 'NOTA-0105', 8, 'selesai', '2026-06-17', NULL, 300000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(106, 'NOTA-0106', 8, 'selesai', '2026-06-18', NULL, 50000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(107, 'NOTA-0107', 23, 'selesai', '2026-06-19', NULL, 320000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(108, 'NOTA-0108', 8, 'selesai', '2026-06-19', NULL, 160000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(109, 'NOTA-0109', 19, 'selesai', '2026-06-22', NULL, 225000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(110, 'NOTA-0110', 8, 'selesai', '2026-06-22', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(111, 'NOTA-0111', 19, 'selesai', '2026-06-24', NULL, 180000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(112, 'NOTA-0112', 19, 'selesai', '2026-06-24', NULL, 180000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(113, 'NOTA-0113', 8, 'selesai', '2026-06-24', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(114, 'NOTA-0114', 8, 'selesai', '2026-06-24', NULL, 160000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(115, 'NOTA-0115', 8, 'selesai', '2026-06-24', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(116, 'NOTA-0116', 18, 'selesai', '2026-06-24', NULL, 95000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(117, 'NOTA-0117', 18, 'selesai', '2026-06-24', NULL, 110000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(118, 'NOTA-0118', 18, 'selesai', '2026-06-24', NULL, 95000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(119, 'NOTA-0119', 18, 'selesai', '2026-06-25', NULL, 110000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(120, 'NOTA-0120', 8, 'selesai', '2026-06-25', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(121, 'NOTA-0121', 8, 'selesai', '2026-06-26', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:41', '2026-09-07 06:24:41'),
(122, 'NOTA-0122', 8, 'selesai', '2026-06-26', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(123, 'NOTA-0123', 8, 'selesai', '2026-06-26', NULL, 200000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(124, 'NOTA-0124', 8, 'selesai', '2026-06-26', NULL, 200000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(125, 'NOTA-0125', 8, 'selesai', '2026-06-26', NULL, 200000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(126, 'NOTA-0126', 8, 'selesai', '2026-06-26', NULL, 200000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(127, 'NOTA-0127', 8, 'selesai', '2026-06-26', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(128, 'NOTA-0128', 8, 'selesai', '2026-06-26', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(129, 'NOTA-0129', 8, 'selesai', '2026-06-27', NULL, 70000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(130, 'NOTA-0130', 8, 'selesai', '2026-06-27', NULL, 80000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 06:24:42', '2026-09-07 06:24:42'),
(202, 'ORD-202', 13, 'selesai', '2026-09-08', NULL, 115000.00, '', NULL, NULL, NULL, NULL, '2026-09-07 19:05:32', '2026-09-07 19:20:34');

START TRANSACTION;
UPDATE `pesanan` SET `no_pesanan` = CONCAT('TMP-', UUID());
UPDATE `pesanan` SET `no_pesanan` = CONCAT('ORD-', `id`);
COMMIT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode_produk` varchar(50) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `durasi` varchar(100) DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `status_stok` enum('masih','habis') NOT NULL DEFAULT 'masih',
  `satuan` varchar(20) NOT NULL DEFAULT 'pcs',
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `kode_produk`, `nama_produk`, `kategori`, `deskripsi`, `durasi`, `harga`, `stok`, `status_stok`, `satuan`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'PRD-HIST-001', 'Amplop Kertas Samson Coklat Cetak 1 Warna Hitam', 'Amplop', NULL, NULL, 115000.00, 0, 'masih', 'pack', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(2, 'PRD-HIST-002', 'Kartu Nama ISH Bolak-balik Art Carton', 'Kartu Nama', NULL, NULL, 85000.00, 0, 'masih', 'Box', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(3, 'PRD-HIST-003', 'Amplop Coklat Hitam Gold', 'Amplop', NULL, NULL, 140000.00, 0, 'masih', 'pack', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(4, 'PRD-HIST-004', 'Amplop Coklat Kecil Sablon 2 Warna Hitam Gold', 'Amplop', NULL, NULL, 130000.00, 0, 'masih', 'pack', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(5, 'PRD-HIST-005', 'Sablon Papan Akrilik Tulisan Hitam Dasar Putih Tebal 3 mm', 'Akrilik', NULL, NULL, 450000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(6, 'PRD-HIST-006', 'Stempel Otomatis', 'Stempel', NULL, NULL, 65000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(7, 'PRD-HIST-007', 'Spanduk Flexy China 260gr + Finishing Mata Ayam', 'Spanduk', NULL, NULL, 70000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(8, 'PRD-HIST-008', 'Plakat Diamond Akrilik 2 cm', 'Akrilik', NULL, NULL, 320000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(9, 'PRD-HIST-009', 'Stempel Otomatis Warna Hitam', 'Stempel', NULL, NULL, 150000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(10, 'PRD-HIST-010', 'Stempel Otomatis', 'Stempel', NULL, NULL, 80000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(11, 'PRD-HIST-011', 'Spanduk Korcin Hires', 'Spanduk', NULL, NULL, 210000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(12, 'PRD-HIST-012', 'Stiker Cromor + Cutting', 'Stiker', NULL, NULL, 11500.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(13, 'PRD-HIST-013', 'Name Tag Art Carton', 'Name Tag', NULL, NULL, 8000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(14, 'PRD-HIST-014', 'Sertifikat Kertas Concorde', 'Lainnya', NULL, NULL, 12000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(15, 'PRD-HIST-015', 'NCR Surat Jalan Putih/Merah/Biru + Cacah', 'Lainnya', NULL, NULL, 4166.67, 0, 'masih', 'buku', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(16, 'PRD-HIST-016', 'Stempel Otomatis', 'Stempel', NULL, NULL, 70000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(17, 'PRD-HIST-017', 'Stempel Otomatis Set 3x5 cm & 2x5 cm', 'Stempel', NULL, NULL, 220000.00, 0, 'masih', 'set', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(18, 'PRD-HIST-018', 'Kartu Nama 2 Sisi ArtCarton 260 + Laminating Glossy', 'Kartu Nama', NULL, NULL, 100000.00, 0, 'masih', 'box', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(19, 'PRD-HIST-019', 'Map ArtCarton 260 Blok Hitam + Laminating + Kantong + Polly Embos', 'Lainnya', NULL, NULL, 22500.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(20, 'PRD-HIST-020', 'Amplop ArtCarton 260 Blok Hitam + Laminating + Kantong + Polly Embos', 'Amplop', NULL, NULL, 22500.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(21, 'PRD-HIST-021', 'Name Tag PIN Stainless + Coating + Peniti', 'Name Tag', NULL, NULL, 45000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(22, 'PRD-HIST-022', 'Y-Banner Albatros + Laminating Doff', 'Spanduk', NULL, NULL, 190000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(23, 'PRD-HIST-023', 'Stempel Otomatis - POLRES KOTA SAMARINDA', 'Stempel', NULL, NULL, 90000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(24, 'PRD-HIST-024', 'Cetak Kop Surat', 'Lainnya', NULL, NULL, 950000.00, 0, 'masih', 'Pack', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(25, 'PRD-HIST-025', 'Stempel Trodat', 'Stempel', NULL, NULL, 110000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:16', '2026-09-07 06:23:16'),
(26, 'PRD-HIST-026', 'Stempel Embos', 'Stempel', NULL, NULL, 90000.00, 0, 'masih', 'pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(27, 'PRD-HIST-027', 'Amplop Coklat', 'Amplop', NULL, NULL, 130000.00, 0, 'masih', 'Pack', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(28, 'PRD-HIST-028', 'Kartu Nama', 'Kartu Nama', NULL, NULL, 90000.00, 0, 'masih', 'Box', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(29, 'PRD-HIST-029', 'Name Tag Dada', 'Name Tag', NULL, NULL, 100000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(30, 'PRD-HIST-030', 'Name Tag Dada', 'Name Tag', NULL, NULL, 150000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(31, 'PRD-HIST-031', 'Kartu Nama - Mo Kang Woril', 'Kartu Nama', NULL, NULL, 100000.00, 0, 'masih', 'Box', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(32, 'PRD-HIST-032', 'Stempel Kayu - PAID', 'Stempel', NULL, NULL, 50000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(33, 'PRD-HIST-033', 'Cetak Nota - Durga Radal', 'Nota', NULL, NULL, 400000.00, 0, 'masih', 'Buku', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(34, 'PRD-HIST-034', 'Stempel Kayu', 'Stempel', NULL, NULL, 50000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(35, 'PRD-HIST-035', 'Stempel Otomatis - 2 Warna', 'Stempel', NULL, NULL, 95000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(36, 'PRD-HIST-036', 'Stempel Otomatis - 3 Warna', 'Stempel', NULL, NULL, 110000.00, 0, 'masih', 'Pcs', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(37, 'PRD-HIST-037', 'Cetak Nota - Tanda Koma', 'Nota', NULL, NULL, 200000.00, 0, 'masih', 'Buku', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17'),
(38, 'PRD-HIST-038', 'Cetak Nota - Kwitansi', 'Nota', NULL, NULL, 200000.00, 0, 'masih', 'Buku', NULL, '2026-09-07 06:23:17', '2026-09-07 06:23:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `nama_lengkap`, `no_telepon`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@percetakan.local', '$2y$10$ta21uu9MIwUSiUq/J4vWK.rjNYBqKowalwStnJ6BrAY9LiKMuC0LC', 'Admin Andrean', NULL, 'admin', 'aktif', '2026-09-07 17:48:13', '2026-09-07 17:48:13'),
(2, 'pelanggan_1', 'pelanggan.1@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'ISH / PT. INFOMEDIA SOLUSI HUMANIKA', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(3, 'pelanggan_2', 'pelanggan.2@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'ISH Infomedia Jakarta', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(4, 'pelanggan_3', 'pelanggan.3@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'ISH Jakarta', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(5, 'pelanggan_4', 'pelanggan.4@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'NOTARIS SRI AMELIA HARIMUKTI, S.H., M.Kn.', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(6, 'pelanggan_5', 'pelanggan.5@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Bayan Group', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(7, 'pelanggan_6', 'pelanggan.6@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'PT. BUMITAMA GUNAJAYA AGRO', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(8, 'pelanggan_7', 'pelanggan.7@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'DRIMIX - Visi Talk#2', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(9, 'pelanggan_8', 'pelanggan.8@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Cash', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(10, 'pelanggan_9', 'pelanggan.9@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Korea-MBSS', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(11, 'pelanggan_10', 'pelanggan.10@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Surga Tinta', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(12, 'pelanggan_11', 'pelanggan.11@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'OPAL DENTAL', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(13, 'pelanggan_12', 'pelanggan.12@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'GAIKINDO', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(14, 'pelanggan_13', 'pelanggan.13@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Waterindo', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(15, 'pelanggan_14', 'pelanggan.14@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Cablenet', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(16, 'pelanggan_15', 'pelanggan.15@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'DDS', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(17, 'pelanggan_16', 'pelanggan.16@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'SDI Darul Ulum', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(18, 'pelanggan_17', 'pelanggan.17@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'PT. FIRMAN KETUA PERKASA', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(19, 'pelanggan_18', 'pelanggan.18@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Noel', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(20, 'pelanggan_19', 'pelanggan.19@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Bank Sumsel', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(21, 'pelanggan_20', 'pelanggan.20@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Bank Taspen', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(22, 'pelanggan_21', 'pelanggan.21@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'cash', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(23, 'pelanggan_22', 'pelanggan.22@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Savyavasa Residense', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59'),
(24, 'pelanggan_23', 'pelanggan.23@percetakan.local', '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C', 'Javanegra', NULL, 'user', 'aktif', '2026-09-07 18:00:59', '2026-09-07 18:00:59');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_activity_user` (`user_id`),
  ADD KEY `idx_activity_created` (`created_at`),
  ADD KEY `idx_activity_category` (`category`);

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_produk` (`produk_id`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_pelanggan_nama` (`nama_pemilik`),
  ADD KEY `idx_pelanggan_status` (`status`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pembayaran_pesanan` (`pesanan_id`),
  ADD KEY `fk_pembayaran_user` (`user_id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_pesanan` (`no_pesanan`),
  ADD KEY `idx_pesanan_pelanggan_status` (`pelanggan_id`,`status`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role_status` (`role`,`status`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=203;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
