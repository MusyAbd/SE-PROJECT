-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jul 2025 pada 09.34
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_petro`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akun`
--

CREATE TABLE `akun` (
  `id_akun` int(11) NOT NULL,
  `kode_akun` varchar(20) NOT NULL,
  `nama_akun` varchar(100) NOT NULL,
  `kategori_akun` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `akun`
--

INSERT INTO `akun` (`id_akun`, `kode_akun`, `nama_akun`, `kategori_akun`) VALUES
(1, '101', 'Kas', 'Aset'),
(2, '102', 'Piutang Usaha', 'Aset'),
(3, '103', 'Persediaan Barang', 'Aset'),
(4, '201', 'Utang Usaha', 'Liabilitas'),
(5, '401', 'Pendapatan Penjualan', 'Pendapatan'),
(6, '501', 'Beban Pokok Penjualan', 'Beban'),
(7, '1101', 'Kas dan Setara Kas', 'Aset'),
(8, '1102', 'Piutang Usaha', 'Aset'),
(9, '1103', 'Persediaan Bahan Baku', 'Aset'),
(10, '1104', 'Persediaan Barang Dalam Proses', 'Aset'),
(11, '1105', 'Persediaan Barang Jadi', 'Aset'),
(12, '1106', 'Persediaan Bahan Penolong', 'Aset'),
(13, '1107', 'Sewa Dibayar di Muka', 'Aset'),
(14, '1108', 'Asuransi Dibayar di Muka', 'Aset'),
(15, '1109', 'Perlengkapan Kantor', 'Aset'),
(16, '1201', 'Tanah', 'Aset'),
(17, '1202', 'Bangunan Pabrik', 'Aset'),
(18, '1203', 'Akumulasi Penyusutan Bangunan Pabrik', 'Aset'),
(19, '1204', 'Mesin dan Peralatan', 'Aset'),
(20, '1205', 'Akumulasi Penyusutan Mesin dan Peralatan', 'Aset'),
(21, '1206', 'Kendaraan', 'Aset'),
(22, '1207', 'Akumulasi Penyusutan Kendaraan', 'Aset'),
(23, '1208', 'Peralatan Kantor', 'Aset'),
(24, '1209', 'Akumulasi Penyusutan Peralatan Kantor', 'Aset'),
(25, '2101', 'Utang Usaha', 'Liabilitas'),
(26, '2102', 'Utang Gaji', 'Liabilitas'),
(27, '2103', 'Utang Pajak', 'Liabilitas'),
(28, '2104', 'Beban yang Masih Harus Dibayar', 'Liabilitas'),
(29, '2105', 'Pendapatan Diterima di Muka', 'Liabilitas'),
(30, '2201', 'Utang Bank Jangka Panjang', 'Liabilitas'),
(31, '3101', 'Modal Disetor', 'Ekuitas'),
(32, '3102', 'Laba Ditahan', 'Ekuitas'),
(33, '3103', 'Prive / Dividen', 'Ekuitas'),
(34, '4101', 'Pendapatan Penjualan', 'Pendapatan'),
(35, '4102', 'Retur Penjualan dan Potongan Harga', 'Pendapatan'),
(36, '4201', 'Pendapatan Lain-lain', 'Pendapatan'),
(37, '5101', 'Harga Pokok Penjualan', 'Beban'),
(38, '6101', 'Beban Tenaga Kerja Tidak Langsung', 'Beban'),
(39, '6102', 'Beban Bahan Penolong', 'Beban'),
(40, '6103', 'Beban Listrik, Air, dan Telepon Pabrik', 'Beban'),
(41, '6104', 'Beban Perawatan Mesin', 'Beban'),
(42, '6105', 'Beban Penyusutan Bangunan Pabrik', 'Beban'),
(43, '6106', 'Beban Penyusutan Mesin', 'Beban'),
(44, '6107', 'Beban Asuransi Pabrik', 'Beban'),
(45, '6201', 'Beban Gaji dan Komisi Penjualan', 'Beban'),
(46, '6202', 'Beban Pemasaran dan Iklan', 'Beban'),
(47, '6203', 'Beban Gaji Administrasi dan Umum', 'Beban'),
(48, '6204', 'Beban Sewa Kantor', 'Beban'),
(49, '6205', 'Beban Listrik, Air, dan Telepon Kantor', 'Beban'),
(50, '6206', 'Beban Perlengkapan Kantor', 'Beban'),
(51, '6207', 'Beban Penyusutan Peralatan Kantor', 'Beban'),
(52, '6208', 'Beban Penyusutan Kendaraan', 'Beban'),
(53, '6209', 'Beban Asuransi Kantor', 'Beban'),
(54, '6210', 'Beban Pajak', 'Beban'),
(55, '6211', 'Beban Bunga', 'Beban'),
(56, '6299', 'Beban Lain-lain', 'Beban'),
(57, '777777', 'Coba', 'Beban'),
(1, '101', 'Kas', 'Aset'),
(2, '102', 'Piutang Usaha', 'Aset'),
(3, '103', 'Persediaan Barang', 'Aset'),
(4, '201', 'Utang Usaha', 'Liabilitas'),
(5, '401', 'Pendapatan Penjualan', 'Pendapatan'),
(6, '501', 'Beban Pokok Penjualan', 'Beban'),
(7, '1101', 'Kas dan Setara Kas', 'Aset'),
(8, '1102', 'Piutang Usaha', 'Aset'),
(9, '1103', 'Persediaan Bahan Baku', 'Aset'),
(10, '1104', 'Persediaan Barang Dalam Proses', 'Aset'),
(11, '1105', 'Persediaan Barang Jadi', 'Aset'),
(12, '1106', 'Persediaan Bahan Penolong', 'Aset'),
(13, '1107', 'Sewa Dibayar di Muka', 'Aset'),
(14, '1108', 'Asuransi Dibayar di Muka', 'Aset'),
(15, '1109', 'Perlengkapan Kantor', 'Aset'),
(16, '1201', 'Tanah', 'Aset'),
(17, '1202', 'Bangunan Pabrik', 'Aset'),
(18, '1203', 'Akumulasi Penyusutan Bangunan Pabrik', 'Aset'),
(19, '1204', 'Mesin dan Peralatan', 'Aset'),
(20, '1205', 'Akumulasi Penyusutan Mesin dan Peralatan', 'Aset'),
(21, '1206', 'Kendaraan', 'Aset'),
(22, '1207', 'Akumulasi Penyusutan Kendaraan', 'Aset'),
(23, '1208', 'Peralatan Kantor', 'Aset'),
(24, '1209', 'Akumulasi Penyusutan Peralatan Kantor', 'Aset'),
(25, '2101', 'Utang Usaha', 'Liabilitas'),
(26, '2102', 'Utang Gaji', 'Liabilitas'),
(27, '2103', 'Utang Pajak', 'Liabilitas'),
(28, '2104', 'Beban yang Masih Harus Dibayar', 'Liabilitas'),
(29, '2105', 'Pendapatan Diterima di Muka', 'Liabilitas'),
(30, '2201', 'Utang Bank Jangka Panjang', 'Liabilitas'),
(31, '3101', 'Modal Disetor', 'Ekuitas'),
(32, '3102', 'Laba Ditahan', 'Ekuitas'),
(33, '3103', 'Prive / Dividen', 'Ekuitas'),
(34, '4101', 'Pendapatan Penjualan', 'Pendapatan'),
(35, '4102', 'Retur Penjualan dan Potongan Harga', 'Pendapatan'),
(36, '4201', 'Pendapatan Lain-lain', 'Pendapatan'),
(37, '5101', 'Harga Pokok Penjualan', 'Beban'),
(38, '6101', 'Beban Tenaga Kerja Tidak Langsung', 'Beban'),
(39, '6102', 'Beban Bahan Penolong', 'Beban'),
(40, '6103', 'Beban Listrik, Air, dan Telepon Pabrik', 'Beban'),
(41, '6104', 'Beban Perawatan Mesin', 'Beban'),
(42, '6105', 'Beban Penyusutan Bangunan Pabrik', 'Beban'),
(43, '6106', 'Beban Penyusutan Mesin', 'Beban'),
(44, '6107', 'Beban Asuransi Pabrik', 'Beban'),
(45, '6201', 'Beban Gaji dan Komisi Penjualan', 'Beban'),
(46, '6202', 'Beban Pemasaran dan Iklan', 'Beban'),
(47, '6203', 'Beban Gaji Administrasi dan Umum', 'Beban'),
(48, '6204', 'Beban Sewa Kantor', 'Beban'),
(49, '6205', 'Beban Listrik, Air, dan Telepon Kantor', 'Beban'),
(50, '6206', 'Beban Perlengkapan Kantor', 'Beban'),
(51, '6207', 'Beban Penyusutan Peralatan Kantor', 'Beban'),
(52, '6208', 'Beban Penyusutan Kendaraan', 'Beban'),
(53, '6209', 'Beban Asuransi Kantor', 'Beban'),
(54, '6210', 'Beban Pajak', 'Beban'),
(55, '6211', 'Beban Bunga', 'Beban'),
(56, '6299', 'Beban Lain-lain', 'Beban'),
(57, '777777', 'Coba', 'Beban'),
(1, '101', 'Kas', 'Aset'),
(2, '102', 'Piutang Usaha', 'Aset'),
(3, '103', 'Persediaan Barang', 'Aset'),
(4, '201', 'Utang Usaha', 'Liabilitas'),
(5, '401', 'Pendapatan Penjualan', 'Pendapatan'),
(6, '501', 'Beban Pokok Penjualan', 'Beban'),
(7, '1101', 'Kas dan Setara Kas', 'Aset'),
(8, '1102', 'Piutang Usaha', 'Aset'),
(9, '1103', 'Persediaan Bahan Baku', 'Aset'),
(10, '1104', 'Persediaan Barang Dalam Proses', 'Aset'),
(11, '1105', 'Persediaan Barang Jadi', 'Aset'),
(12, '1106', 'Persediaan Bahan Penolong', 'Aset'),
(13, '1107', 'Sewa Dibayar di Muka', 'Aset'),
(14, '1108', 'Asuransi Dibayar di Muka', 'Aset'),
(15, '1109', 'Perlengkapan Kantor', 'Aset'),
(16, '1201', 'Tanah', 'Aset'),
(17, '1202', 'Bangunan Pabrik', 'Aset'),
(18, '1203', 'Akumulasi Penyusutan Bangunan Pabrik', 'Aset'),
(19, '1204', 'Mesin dan Peralatan', 'Aset'),
(20, '1205', 'Akumulasi Penyusutan Mesin dan Peralatan', 'Aset'),
(21, '1206', 'Kendaraan', 'Aset'),
(22, '1207', 'Akumulasi Penyusutan Kendaraan', 'Aset'),
(23, '1208', 'Peralatan Kantor', 'Aset'),
(24, '1209', 'Akumulasi Penyusutan Peralatan Kantor', 'Aset'),
(25, '2101', 'Utang Usaha', 'Liabilitas'),
(26, '2102', 'Utang Gaji', 'Liabilitas'),
(27, '2103', 'Utang Pajak', 'Liabilitas'),
(28, '2104', 'Beban yang Masih Harus Dibayar', 'Liabilitas'),
(29, '2105', 'Pendapatan Diterima di Muka', 'Liabilitas'),
(30, '2201', 'Utang Bank Jangka Panjang', 'Liabilitas'),
(31, '3101', 'Modal Disetor', 'Ekuitas'),
(32, '3102', 'Laba Ditahan', 'Ekuitas'),
(33, '3103', 'Prive / Dividen', 'Ekuitas'),
(34, '4101', 'Pendapatan Penjualan', 'Pendapatan'),
(35, '4102', 'Retur Penjualan dan Potongan Harga', 'Pendapatan'),
(36, '4201', 'Pendapatan Lain-lain', 'Pendapatan'),
(37, '5101', 'Harga Pokok Penjualan', 'Beban'),
(38, '6101', 'Beban Tenaga Kerja Tidak Langsung', 'Beban'),
(39, '6102', 'Beban Bahan Penolong', 'Beban'),
(40, '6103', 'Beban Listrik, Air, dan Telepon Pabrik', 'Beban'),
(41, '6104', 'Beban Perawatan Mesin', 'Beban'),
(42, '6105', 'Beban Penyusutan Bangunan Pabrik', 'Beban'),
(43, '6106', 'Beban Penyusutan Mesin', 'Beban'),
(44, '6107', 'Beban Asuransi Pabrik', 'Beban'),
(45, '6201', 'Beban Gaji dan Komisi Penjualan', 'Beban'),
(46, '6202', 'Beban Pemasaran dan Iklan', 'Beban'),
(47, '6203', 'Beban Gaji Administrasi dan Umum', 'Beban'),
(48, '6204', 'Beban Sewa Kantor', 'Beban'),
(49, '6205', 'Beban Listrik, Air, dan Telepon Kantor', 'Beban'),
(50, '6206', 'Beban Perlengkapan Kantor', 'Beban'),
(51, '6207', 'Beban Penyusutan Peralatan Kantor', 'Beban'),
(52, '6208', 'Beban Penyusutan Kendaraan', 'Beban'),
(53, '6209', 'Beban Asuransi Kantor', 'Beban'),
(54, '6210', 'Beban Pajak', 'Beban'),
(55, '6211', 'Beban Bunga', 'Beban'),
(56, '6299', 'Beban Lain-lain', 'Beban'),
(57, '777777', 'Coba', 'Beban'),
(1, '101', 'Kas', 'Aset'),
(2, '102', 'Piutang Usaha', 'Aset'),
(3, '103', 'Persediaan Barang', 'Aset'),
(4, '201', 'Utang Usaha', 'Liabilitas'),
(5, '401', 'Pendapatan Penjualan', 'Pendapatan'),
(6, '501', 'Beban Pokok Penjualan', 'Beban'),
(7, '1101', 'Kas dan Setara Kas', 'Aset'),
(8, '1102', 'Piutang Usaha', 'Aset'),
(9, '1103', 'Persediaan Bahan Baku', 'Aset'),
(10, '1104', 'Persediaan Barang Dalam Proses', 'Aset'),
(11, '1105', 'Persediaan Barang Jadi', 'Aset'),
(12, '1106', 'Persediaan Bahan Penolong', 'Aset'),
(13, '1107', 'Sewa Dibayar di Muka', 'Aset'),
(14, '1108', 'Asuransi Dibayar di Muka', 'Aset'),
(15, '1109', 'Perlengkapan Kantor', 'Aset'),
(16, '1201', 'Tanah', 'Aset'),
(17, '1202', 'Bangunan Pabrik', 'Aset'),
(18, '1203', 'Akumulasi Penyusutan Bangunan Pabrik', 'Aset'),
(19, '1204', 'Mesin dan Peralatan', 'Aset'),
(20, '1205', 'Akumulasi Penyusutan Mesin dan Peralatan', 'Aset'),
(21, '1206', 'Kendaraan', 'Aset'),
(22, '1207', 'Akumulasi Penyusutan Kendaraan', 'Aset'),
(23, '1208', 'Peralatan Kantor', 'Aset'),
(24, '1209', 'Akumulasi Penyusutan Peralatan Kantor', 'Aset'),
(25, '2101', 'Utang Usaha', 'Liabilitas'),
(26, '2102', 'Utang Gaji', 'Liabilitas'),
(27, '2103', 'Utang Pajak', 'Liabilitas'),
(28, '2104', 'Beban yang Masih Harus Dibayar', 'Liabilitas'),
(29, '2105', 'Pendapatan Diterima di Muka', 'Liabilitas'),
(30, '2201', 'Utang Bank Jangka Panjang', 'Liabilitas'),
(31, '3101', 'Modal Disetor', 'Ekuitas'),
(32, '3102', 'Laba Ditahan', 'Ekuitas'),
(33, '3103', 'Prive / Dividen', 'Ekuitas'),
(34, '4101', 'Pendapatan Penjualan', 'Pendapatan'),
(35, '4102', 'Retur Penjualan dan Potongan Harga', 'Pendapatan'),
(36, '4201', 'Pendapatan Lain-lain', 'Pendapatan'),
(37, '5101', 'Harga Pokok Penjualan', 'Beban'),
(38, '6101', 'Beban Tenaga Kerja Tidak Langsung', 'Beban'),
(39, '6102', 'Beban Bahan Penolong', 'Beban'),
(40, '6103', 'Beban Listrik, Air, dan Telepon Pabrik', 'Beban'),
(41, '6104', 'Beban Perawatan Mesin', 'Beban'),
(42, '6105', 'Beban Penyusutan Bangunan Pabrik', 'Beban'),
(43, '6106', 'Beban Penyusutan Mesin', 'Beban'),
(44, '6107', 'Beban Asuransi Pabrik', 'Beban'),
(45, '6201', 'Beban Gaji dan Komisi Penjualan', 'Beban'),
(46, '6202', 'Beban Pemasaran dan Iklan', 'Beban'),
(47, '6203', 'Beban Gaji Administrasi dan Umum', 'Beban'),
(48, '6204', 'Beban Sewa Kantor', 'Beban'),
(49, '6205', 'Beban Listrik, Air, dan Telepon Kantor', 'Beban'),
(50, '6206', 'Beban Perlengkapan Kantor', 'Beban'),
(51, '6207', 'Beban Penyusutan Peralatan Kantor', 'Beban'),
(52, '6208', 'Beban Penyusutan Kendaraan', 'Beban'),
(53, '6209', 'Beban Asuransi Kantor', 'Beban'),
(54, '6210', 'Beban Pajak', 'Beban'),
(55, '6211', 'Beban Bunga', 'Beban'),
(56, '6299', 'Beban Lain-lain', 'Beban'),
(57, '777777', 'Coba', 'Beban');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_besar`
--

CREATE TABLE `buku_besar` (
  `id_buku_besar` int(11) NOT NULL,
  `id_akun` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `debit` decimal(15,2) DEFAULT 0.00,
  `kredit` decimal(15,2) DEFAULT 0.00,
  `saldo` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku_besar`
--

INSERT INTO `buku_besar` (`id_buku_besar`, `id_akun`, `tanggal`, `keterangan`, `debit`, `kredit`, `saldo`) VALUES
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00),
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00),
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00),
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00),
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00),
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cost_report`
--

CREATE TABLE `cost_report` (
  `id_cost_report` int(11) NOT NULL,
  `division` varchar(100) NOT NULL,
  `email_administrator` varchar(100) NOT NULL,
  `id_akun_beban` int(11) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `bukti_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cost_report`
--

INSERT INTO `cost_report` (`id_cost_report`, `division`, `email_administrator`, `id_akun_beban`, `nominal`, `tanggal_laporan`, `bukti_path`, `created_at`) VALUES
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32'),
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32'),
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32'),
(0, 'Production', 'hehehe@gmail.com', 44, 100000.00, '2025-07-11', 'uploads/cost_reports/COST_68707e0510b34_Discrete mathematics and its applications 6th Edition.pdf', '2025-07-11 02:59:17'),
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32'),
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32'),
(5, 'Inventory Management', 'hehe@gmail.com', 51, 505000.00, '2025-07-10', NULL, '2025-07-10 06:43:18'),
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32'),
(5, 'Inventory Management', 'hehe@gmail.com', 51, 505000.00, '2025-07-10', NULL, '2025-07-10 06:43:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_invoice`
--

CREATE TABLE `data_invoice` (
  `invoice_id` varchar(12) NOT NULL,
  `tipe_invoice` enum('PEMBELIAN','PENJUALAN') NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_partner` int(11) NOT NULL,
  `tanggal_invoice` date NOT NULL,
  `total_tagihan` decimal(15,2) NOT NULL,
  `status_pembayaran` varchar(50) DEFAULT 'Belum Lunas',
  `bukti_invoice_path` varchar(255) DEFAULT NULL,
  `nomor_pembayaran` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_invoice`
--

INSERT INTO `data_invoice` (`invoice_id`, `tipe_invoice`, `id_pesanan`, `id_partner`, `tanggal_invoice`, `total_tagihan`, `status_pembayaran`, `bukti_invoice_path`, `nomor_pembayaran`) VALUES
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL),
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL),
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL),
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL),
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010101090825', 'PEMBELIAN', 5, 1, '2025-08-09', 45000.00, 'Lunas', NULL, 10000),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL),
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010101090825', 'PEMBELIAN', 5, 1, '2025-08-09', 45000.00, 'Lunas', NULL, 10000),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan_pembelian`
--

CREATE TABLE `detail_pesanan_pembelian` (
  `id_detail_pembelian` int(11) NOT NULL,
  `id_pesanan_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `kuantitas` int(11) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pesanan_pembelian`
--

INSERT INTO `detail_pesanan_pembelian` (`id_detail_pembelian`, `id_pesanan_pembelian`, `id_produk`, `kuantitas`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00),
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00),
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00),
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00),
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00),
(5, 5, 6, 1, 25000.00, 25000.00),
(6, 5, 7, 10, 2000.00, 20000.00),
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00),
(5, 5, 6, 1, 25000.00, 25000.00),
(6, 5, 7, 10, 2000.00, 20000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan_penjualan`
--

CREATE TABLE `detail_pesanan_penjualan` (
  `id_detail_penjualan` int(11) NOT NULL,
  `id_pesanan_penjualan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `kuantitas` int(11) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pesanan_penjualan`
--

INSERT INTO `detail_pesanan_penjualan` (`id_detail_penjualan`, `id_pesanan_penjualan`, `id_produk`, `kuantitas`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00),
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00),
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00),
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00),
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00),
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `discrepancy_reports`
--

CREATE TABLE `discrepancy_reports` (
  `id` int(11) NOT NULL,
  `purchase_order_id` int(11) NOT NULL,
  `reporter_name` varchar(255) NOT NULL,
  `inspection_date` date NOT NULL,
  `description` text NOT NULL,
  `evidence_file` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Terkirim ke Supplier',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `discrepancy_reports`
--

INSERT INTO `discrepancy_reports` (`id`, `purchase_order_id`, `reporter_name`, `inspection_date`, `description`, `evidence_file`, `status`, `created_at`) VALUES
(2, 2, 'ananta', '2025-07-10', 'blabla', '1752130416_Rectangle 1077.png', 'Terkirim ke Supplier', '2025-07-10 06:53:36'),
(3, 3, 'ananta', '2025-07-11', 'jumlah diterima kurang', '1752132748_UAS_RPL_Ananta dan Qalby_Implementasi Sistem Pendaftaran Pasien Rawat Jalan Berbasis Web (2).docx', 'Terkirim ke Supplier', '2025-07-10 07:32:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `entry_data_produksi`
--

CREATE TABLE `entry_data_produksi` (
  `id` int(11) NOT NULL,
  `jumlah_mesin` int(11) NOT NULL,
  `jumlah_pekerja` int(11) NOT NULL,
  `target_produksi` varchar(255) NOT NULL,
  `penanggung_jawab` varchar(255) NOT NULL,
  `waktu_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `entry_data_produksi`
--

INSERT INTO `entry_data_produksi` (`id`, `jumlah_mesin`, `jumlah_pekerja`, `target_produksi`, `penanggung_jawab`, `waktu_input`) VALUES
(4, 2, 2, '22', 'Rajif', '2025-07-09 09:45:52'),
(5, 2, 2, '22', 'Rajif', '2025-07-09 09:59:54'),
(6, 12, 12, '12', 'akang', '2025-07-09 10:00:03'),
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04'),
(4, 2, 2, '22', 'Rajif', '2025-07-09 09:45:52'),
(5, 2, 2, '22', 'Rajif', '2025-07-09 09:59:54'),
(6, 12, 12, '12', 'akang', '2025-07-09 10:00:03'),
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04'),
(4, 2, 2, '22', 'Rajif', '2025-07-09 09:45:52'),
(5, 2, 2, '22', 'Rajif', '2025-07-09 09:59:54'),
(6, 12, 12, '12', 'akang', '2025-07-09 10:00:03'),
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04'),
(0, 1, 20, '1 Ton', 'suci anugrah', '2025-07-11 06:58:50'),
(4, 2, 2, '22', 'Rajif', '2025-07-09 09:45:52'),
(5, 2, 2, '22', 'Rajif', '2025-07-09 09:59:54'),
(6, 12, 12, '12', 'akang', '2025-07-09 10:00:03'),
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04'),
(4, 2, 2, '22', 'Rajif', '2025-07-09 09:45:52'),
(5, 2, 2, '22', 'Rajif', '2025-07-09 09:59:54'),
(6, 12, 12, '12', 'akang', '2025-07-09 10:00:03'),
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04'),
(4, 2, 2, '22', 'Rajif', '2025-07-09 09:45:52'),
(5, 2, 2, '22', 'Rajif', '2025-07-09 09:59:54'),
(6, 12, 12, '12', 'akang', '2025-07-09 10:00:03'),
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `division` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `period` varchar(50) NOT NULL,
  `expense_type` varchar(255) DEFAULT NULL,
  `expense_amount` decimal(15,2) DEFAULT 0.00,
  `file_name` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `invoices`
--

INSERT INTO `invoices` (`id`, `division`, `email`, `period`, `expense_type`, `expense_amount`, `file_name`, `submitted_at`) VALUES
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'sadsrdsafas', 9999999999999.99, '../uploads/1752057526-CashflowWUHH.xlsx', '2025-07-09 10:38:46'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'asdasd', 12312313123.00, '../uploads/1752057739-CashflowWUHH.xlsx', '2025-07-09 10:42:19'),
(0, 'aaaaa', 'rayhanhilmiasasg@gmail.com', '12-2024', 'asdasd', 123123.00, '../uploads/1752058499-CashflowWUHH.xlsx', '2025-07-09 10:54:59'),
(0, 'aaaaasdasdaaaasdasd', 'rayhanhaailsssssssmig@gmail.com', '12-2022', 'sadsrs', 123123122.00, '../uploads/1752058569-HollywoodsMostProfitableStories.csv', '2025-07-09 10:56:09'),
(0, 'asdasd', 'ramadhanrajif27@gmail.com', '21-2023', 'aaas', 1123123.00, '../uploads/1752058629-Bigfoot_cleaned.csv', '2025-07-09 10:57:09'),
(0, 'asdasdas', 'asda@gmail.com', '12-2000', 'sdssa', 1112311111.00, '../uploads/1752058749-CashflowWUHH.xlsx', '2025-07-09 10:59:09'),
(0, 'aaaaaaaaax', 'aaaaaaaaax@gmail.com', '23-2022', 'sdssax', 132154251.00, '../uploads/1752060716-games_purchased.xlsx', '2025-07-09 11:31:56'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'sadsrdsafas', 9999999999999.99, '../uploads/1752057526-CashflowWUHH.xlsx', '2025-07-09 10:38:46'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'asdasd', 12312313123.00, '../uploads/1752057739-CashflowWUHH.xlsx', '2025-07-09 10:42:19'),
(0, 'aaaaa', 'rayhanhilmiasasg@gmail.com', '12-2024', 'asdasd', 123123.00, '../uploads/1752058499-CashflowWUHH.xlsx', '2025-07-09 10:54:59'),
(0, 'aaaaasdasdaaaasdasd', 'rayhanhaailsssssssmig@gmail.com', '12-2022', 'sadsrs', 123123122.00, '../uploads/1752058569-HollywoodsMostProfitableStories.csv', '2025-07-09 10:56:09'),
(0, 'asdasd', 'ramadhanrajif27@gmail.com', '21-2023', 'aaas', 1123123.00, '../uploads/1752058629-Bigfoot_cleaned.csv', '2025-07-09 10:57:09'),
(0, 'asdasdas', 'asda@gmail.com', '12-2000', 'sdssa', 1112311111.00, '../uploads/1752058749-CashflowWUHH.xlsx', '2025-07-09 10:59:09'),
(0, 'aaaaaaaaax', 'aaaaaaaaax@gmail.com', '23-2022', 'sdssax', 132154251.00, '../uploads/1752060716-games_purchased.xlsx', '2025-07-09 11:31:56'),
(0, 'fsdfdsfdsdsf', 'bebek@wekwek', '07/25', 'pembelian bahan baku', 100000000.00, '1752130050-games_purchased.xlsx', '2025-07-10 06:47:30'),
(0, 'Purchasing', 'ananta.0072@gmail.com', '07/25', 'pembelian bahan baku', 15750000.00, '1752132817-games_purchased.xlsx', '2025-07-10 07:33:37'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'sadsrdsafas', 9999999999999.99, '../uploads/1752057526-CashflowWUHH.xlsx', '2025-07-09 10:38:46'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'asdasd', 12312313123.00, '../uploads/1752057739-CashflowWUHH.xlsx', '2025-07-09 10:42:19'),
(0, 'aaaaa', 'rayhanhilmiasasg@gmail.com', '12-2024', 'asdasd', 123123.00, '../uploads/1752058499-CashflowWUHH.xlsx', '2025-07-09 10:54:59'),
(0, 'aaaaasdasdaaaasdasd', 'rayhanhaailsssssssmig@gmail.com', '12-2022', 'sadsrs', 123123122.00, '../uploads/1752058569-HollywoodsMostProfitableStories.csv', '2025-07-09 10:56:09'),
(0, 'asdasd', 'ramadhanrajif27@gmail.com', '21-2023', 'aaas', 1123123.00, '../uploads/1752058629-Bigfoot_cleaned.csv', '2025-07-09 10:57:09'),
(0, 'asdasdas', 'asda@gmail.com', '12-2000', 'sdssa', 1112311111.00, '../uploads/1752058749-CashflowWUHH.xlsx', '2025-07-09 10:59:09'),
(0, 'aaaaaaaaax', 'aaaaaaaaax@gmail.com', '23-2022', 'sdssax', 132154251.00, '../uploads/1752060716-games_purchased.xlsx', '2025-07-09 11:31:56'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'sadsrdsafas', 9999999999999.99, '../uploads/1752057526-CashflowWUHH.xlsx', '2025-07-09 10:38:46'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'asdasd', 12312313123.00, '../uploads/1752057739-CashflowWUHH.xlsx', '2025-07-09 10:42:19'),
(0, 'aaaaa', 'rayhanhilmiasasg@gmail.com', '12-2024', 'asdasd', 123123.00, '../uploads/1752058499-CashflowWUHH.xlsx', '2025-07-09 10:54:59'),
(0, 'aaaaasdasdaaaasdasd', 'rayhanhaailsssssssmig@gmail.com', '12-2022', 'sadsrs', 123123122.00, '../uploads/1752058569-HollywoodsMostProfitableStories.csv', '2025-07-09 10:56:09'),
(0, 'asdasd', 'ramadhanrajif27@gmail.com', '21-2023', 'aaas', 1123123.00, '../uploads/1752058629-Bigfoot_cleaned.csv', '2025-07-09 10:57:09'),
(0, 'asdasdas', 'asda@gmail.com', '12-2000', 'sdssa', 1112311111.00, '../uploads/1752058749-CashflowWUHH.xlsx', '2025-07-09 10:59:09'),
(0, 'aaaaaaaaax', 'aaaaaaaaax@gmail.com', '23-2022', 'sdssax', 132154251.00, '../uploads/1752060716-games_purchased.xlsx', '2025-07-09 11:31:56'),
(0, 'Inventory Management', 'hehe@gmail.com', '05-2024', 'Haha', 30000.00, '../uploads/1752133214-Percobaan1.xlsx', '2025-07-10 07:40:14'),
(0, 'Inventory Management', 'hehe@gmail.com', '12-2025', 'Beli kebab', 50000.00, '../uploads/1752133264-Percobaan1.xlsx', '2025-07-10 07:41:04'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'sadsrdsafas', 9999999999999.99, '../uploads/1752057526-CashflowWUHH.xlsx', '2025-07-09 10:38:46'),
(0, 'aaaaa', 'rayhanhilmig@gmail.com', '12-2024', 'asdasd', 12312313123.00, '../uploads/1752057739-CashflowWUHH.xlsx', '2025-07-09 10:42:19'),
(0, 'aaaaa', 'rayhanhilmiasasg@gmail.com', '12-2024', 'asdasd', 123123.00, '../uploads/1752058499-CashflowWUHH.xlsx', '2025-07-09 10:54:59'),
(0, 'aaaaasdasdaaaasdasd', 'rayhanhaailsssssssmig@gmail.com', '12-2022', 'sadsrs', 123123122.00, '../uploads/1752058569-HollywoodsMostProfitableStories.csv', '2025-07-09 10:56:09'),
(0, 'asdasd', 'ramadhanrajif27@gmail.com', '21-2023', 'aaas', 1123123.00, '../uploads/1752058629-Bigfoot_cleaned.csv', '2025-07-09 10:57:09'),
(0, 'asdasdas', 'asda@gmail.com', '12-2000', 'sdssa', 1112311111.00, '../uploads/1752058749-CashflowWUHH.xlsx', '2025-07-09 10:59:09'),
(0, 'aaaaaaaaax', 'aaaaaaaaax@gmail.com', '23-2022', 'sdssax', 132154251.00, '../uploads/1752060716-games_purchased.xlsx', '2025-07-09 11:31:56'),
(0, 'Inventory Management', 'hehe@gmail.com', '05-2024', 'Haha', 30000.00, '../uploads/1752133214-Percobaan1.xlsx', '2025-07-10 07:40:14'),
(0, 'Inventory Management', 'hehe@gmail.com', '12-2025', 'Beli kebab', 50000.00, '../uploads/1752133264-Percobaan1.xlsx', '2025-07-10 07:41:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_produksi`
--

CREATE TABLE `jadwal_produksi` (
  `id` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `durasi_produksi` varchar(100) NOT NULL,
  `data_pekerja` varchar(100) NOT NULL,
  `shift_pekerja` varchar(100) NOT NULL,
  `penanggung_jawab` varchar(255) NOT NULL,
  `target_produksi` varchar(255) NOT NULL,
  `waktu_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_produksi`
--

INSERT INTO `jadwal_produksi` (`id`, `tanggal_mulai`, `tanggal_selesai`, `durasi_produksi`, `data_pekerja`, `shift_pekerja`, `penanggung_jawab`, `target_produksi`, `waktu_dibuat`) VALUES
(2, '2025-07-11', '2025-07-19', '21 hari', '20 orang', 'Shift 1 & 2', 'Rajif', '1231231', '2025-07-09 10:00:28'),
(2, '2025-07-11', '2025-07-19', '21 hari', '20 orang', 'Shift 1 & 2', 'Rajif', '1231231', '2025-07-09 10:00:28'),
(2, '2025-07-11', '2025-07-19', '21 hari', '20 orang', 'Shift 1 & 2', 'Rajif', '1231231', '2025-07-09 10:00:28'),
(2, '2025-07-11', '2025-07-19', '21 hari', '20 orang', 'Shift 1 & 2', 'Rajif', '1231231', '2025-07-09 10:00:28'),
(2, '2025-07-11', '2025-07-19', '21 hari', '20 orang', 'Shift 1 & 2', 'Rajif', '1231231', '2025-07-09 10:00:28'),
(2, '2025-07-11', '2025-07-19', '21 hari', '20 orang', 'Shift 1 & 2', 'Rajif', '1231231', '2025-07-09 10:00:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_penyesuaian`
--

CREATE TABLE `jurnal_penyesuaian` (
  `id_jurnal_penyesuaian` int(11) NOT NULL,
  `tanggal_penyesuaian` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `id_akun` int(11) NOT NULL,
  `debit` decimal(15,2) DEFAULT 0.00,
  `kredit` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurnal_penyesuaian`
--

INSERT INTO `jurnal_penyesuaian` (`id_jurnal_penyesuaian`, `tanggal_penyesuaian`, `keterangan`, `id_akun`, `debit`, `kredit`) VALUES
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00),
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00),
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00),
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00),
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00),
(5, '2025-07-10', 'Salah beli', 3, 50000.00, 0.00),
(6, '2025-07-10', 'Salah beli', 23, 0.00, 50000.00),
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00),
(5, '2025-07-10', 'Salah beli', 3, 50000.00, 0.00),
(6, '2025-07-10', 'Salah beli', 23, 0.00, 50000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal_umum`
--

CREATE TABLE `jurnal_umum` (
  `id_jurnal` int(11) NOT NULL,
  `tanggal_jurnal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `id_akun` int(11) NOT NULL,
  `debit` decimal(15,2) DEFAULT 0.00,
  `kredit` decimal(15,2) DEFAULT 0.00,
  `invoice_id` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jurnal_umum`
--

INSERT INTO `jurnal_umum` (`id_jurnal`, `tanggal_jurnal`, `keterangan`, `id_akun`, `debit`, `kredit`, `invoice_id`) VALUES
(1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 1, 3000000.00, 0.00, '010202080725'),
(2, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 5, 0.00, 3000000.00, '010202080725'),
(3, '2025-07-08', 'Pembelian persediaan dari PT Pupuk Abadi', 3, 2500000.00, 0.00, '010101080725'),
(4, '2025-07-08', 'Utang usaha ke PT Pupuk Abadi', 4, 0.00, 2500000.00, '010101080725'),
(5, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 40, 150000.00, 0.00, NULL),
(6, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 7, 0.00, 150000.00, NULL),
(7, '2025-07-10', 'Beban dari Laporan Biaya #2: Beban Listrik, Air, dan Telepon Pabrik (Finance)', 40, 255000.00, 0.00, NULL),
(9, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 49, 255000.00, 0.00, NULL),
(10, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 7, 0.00, 255000.00, NULL),
(11, '2025-07-07', 'Beban dari Laporan Biaya #4: Beban Listrik, Air, dan Telepon Kantor (Sales Marketing)', 49, 505000.00, 0.00, NULL),
(12, '2025-07-07', 'Keluar Kas untuk Laporan Biaya #4', 7, 0.00, 505000.00, NULL),
(13, '2025-10-10', 'Beli mobil baru', 23, 120000000.00, 0.00, NULL),
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL),
(1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 1, 3000000.00, 0.00, '010202080725'),
(2, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 5, 0.00, 3000000.00, '010202080725'),
(3, '2025-07-08', 'Pembelian persediaan dari PT Pupuk Abadi', 3, 2500000.00, 0.00, '010101080725'),
(4, '2025-07-08', 'Utang usaha ke PT Pupuk Abadi', 4, 0.00, 2500000.00, '010101080725'),
(5, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 40, 150000.00, 0.00, NULL),
(6, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 7, 0.00, 150000.00, NULL),
(7, '2025-07-10', 'Beban dari Laporan Biaya #2: Beban Listrik, Air, dan Telepon Pabrik (Finance)', 40, 255000.00, 0.00, NULL),
(9, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 49, 255000.00, 0.00, NULL),
(10, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 7, 0.00, 255000.00, NULL),
(11, '2025-07-07', 'Beban dari Laporan Biaya #4: Beban Listrik, Air, dan Telepon Kantor (Sales Marketing)', 49, 505000.00, 0.00, NULL),
(12, '2025-07-07', 'Keluar Kas untuk Laporan Biaya #4', 7, 0.00, 505000.00, NULL),
(13, '2025-10-10', 'Beli mobil baru', 23, 120000000.00, 0.00, NULL),
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL),
(1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 1, 3000000.00, 0.00, '010202080725'),
(2, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 5, 0.00, 3000000.00, '010202080725'),
(3, '2025-07-08', 'Pembelian persediaan dari PT Pupuk Abadi', 3, 2500000.00, 0.00, '010101080725'),
(4, '2025-07-08', 'Utang usaha ke PT Pupuk Abadi', 4, 0.00, 2500000.00, '010101080725'),
(5, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 40, 150000.00, 0.00, NULL),
(6, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 7, 0.00, 150000.00, NULL),
(7, '2025-07-10', 'Beban dari Laporan Biaya #2: Beban Listrik, Air, dan Telepon Pabrik (Finance)', 40, 255000.00, 0.00, NULL),
(9, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 49, 255000.00, 0.00, NULL),
(10, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 7, 0.00, 255000.00, NULL),
(11, '2025-07-07', 'Beban dari Laporan Biaya #4: Beban Listrik, Air, dan Telepon Kantor (Sales Marketing)', 49, 505000.00, 0.00, NULL),
(12, '2025-07-07', 'Keluar Kas untuk Laporan Biaya #4', 7, 0.00, 505000.00, NULL),
(13, '2025-10-10', 'Beli mobil baru', 23, 120000000.00, 0.00, NULL),
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL),
(0, '2025-07-11', 'Beban dari Laporan Biaya #0: Beban Asuransi Pabrik (Production)', 44, 100000.00, 0.00, NULL),
(0, '2025-07-11', 'Keluar Kas untuk Laporan Biaya #0', 7, 0.00, 100000.00, NULL),
(1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 1, 3000000.00, 0.00, '010202080725'),
(2, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 5, 0.00, 3000000.00, '010202080725'),
(3, '2025-07-08', 'Pembelian persediaan dari PT Pupuk Abadi', 3, 2500000.00, 0.00, '010101080725'),
(4, '2025-07-08', 'Utang usaha ke PT Pupuk Abadi', 4, 0.00, 2500000.00, '010101080725'),
(5, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 40, 150000.00, 0.00, NULL),
(6, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 7, 0.00, 150000.00, NULL),
(7, '2025-07-10', 'Beban dari Laporan Biaya #2: Beban Listrik, Air, dan Telepon Pabrik (Finance)', 40, 255000.00, 0.00, NULL),
(9, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 49, 255000.00, 0.00, NULL),
(10, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 7, 0.00, 255000.00, NULL),
(11, '2025-07-07', 'Beban dari Laporan Biaya #4: Beban Listrik, Air, dan Telepon Kantor (Sales Marketing)', 49, 505000.00, 0.00, NULL),
(12, '2025-07-07', 'Keluar Kas untuk Laporan Biaya #4', 7, 0.00, 505000.00, NULL),
(13, '2025-10-10', 'Beli mobil baru', 23, 120000000.00, 0.00, NULL),
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL),
(1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 1, 3000000.00, 0.00, '010202080725'),
(2, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 5, 0.00, 3000000.00, '010202080725'),
(3, '2025-07-08', 'Pembelian persediaan dari PT Pupuk Abadi', 3, 2500000.00, 0.00, '010101080725'),
(4, '2025-07-08', 'Utang usaha ke PT Pupuk Abadi', 4, 0.00, 2500000.00, '010101080725'),
(5, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 40, 150000.00, 0.00, NULL),
(6, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 7, 0.00, 150000.00, NULL),
(7, '2025-07-10', 'Beban dari Laporan Biaya #2: Beban Listrik, Air, dan Telepon Pabrik (Finance)', 40, 255000.00, 0.00, NULL),
(9, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 49, 255000.00, 0.00, NULL),
(10, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 7, 0.00, 255000.00, NULL),
(11, '2025-07-07', 'Beban dari Laporan Biaya #4: Beban Listrik, Air, dan Telepon Kantor (Sales Marketing)', 49, 505000.00, 0.00, NULL),
(12, '2025-07-07', 'Keluar Kas untuk Laporan Biaya #4', 7, 0.00, 505000.00, NULL),
(13, '2025-10-10', 'Beli mobil baru', 23, 120000000.00, 0.00, NULL),
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL),
(15, '2025-07-10', 'Beban dari Laporan Biaya #5: Beban Penyusutan Peralatan Kantor (Inventory Management)', 51, 505000.00, 0.00, NULL),
(16, '2025-07-10', 'Keluar Kas untuk Laporan Biaya #5', 7, 0.00, 505000.00, NULL),
(1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 1, 3000000.00, 0.00, '010202080725'),
(2, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 5, 0.00, 3000000.00, '010202080725'),
(3, '2025-07-08', 'Pembelian persediaan dari PT Pupuk Abadi', 3, 2500000.00, 0.00, '010101080725'),
(4, '2025-07-08', 'Utang usaha ke PT Pupuk Abadi', 4, 0.00, 2500000.00, '010101080725'),
(5, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 40, 150000.00, 0.00, NULL),
(6, '2025-07-10', 'Beban dari Laporan Biaya #1: Beban Listrik, Air, dan Telepon Pabrik (Production)', 7, 0.00, 150000.00, NULL),
(7, '2025-07-10', 'Beban dari Laporan Biaya #2: Beban Listrik, Air, dan Telepon Pabrik (Finance)', 40, 255000.00, 0.00, NULL),
(9, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 49, 255000.00, 0.00, NULL),
(10, '2025-07-10', 'Beban dari Laporan Biaya #3: Beban Listrik, Air, dan Telepon Kantor (Production)', 7, 0.00, 255000.00, NULL),
(11, '2025-07-07', 'Beban dari Laporan Biaya #4: Beban Listrik, Air, dan Telepon Kantor (Sales Marketing)', 49, 505000.00, 0.00, NULL),
(12, '2025-07-07', 'Keluar Kas untuk Laporan Biaya #4', 7, 0.00, 505000.00, NULL),
(13, '2025-10-10', 'Beli mobil baru', 23, 120000000.00, 0.00, NULL),
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL),
(15, '2025-07-10', 'Beban dari Laporan Biaya #5: Beban Penyusutan Peralatan Kantor (Inventory Management)', 51, 505000.00, 0.00, NULL),
(16, '2025-07-10', 'Keluar Kas untuk Laporan Biaya #5', 7, 0.00, 505000.00, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_keuangan`
--

CREATE TABLE `laporan_keuangan` (
  `id_laporan` int(11) NOT NULL,
  `jenis_laporan` varchar(100) DEFAULT NULL,
  `periode_awal` date DEFAULT NULL,
  `periode_akhir` date DEFAULT NULL,
  `tanggal_pembuatan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_keuangan`
--

INSERT INTO `laporan_keuangan` (`id_laporan`, `jenis_laporan`, `periode_awal`, `periode_akhir`, `tanggal_pembuatan`) VALUES
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_labarugi`
--

CREATE TABLE `laporan_labarugi` (
  `id_laba_rugi` int(11) NOT NULL,
  `id_laporan` int(11) NOT NULL,
  `pendapatan` decimal(15,2) DEFAULT NULL,
  `beban_pokok_penjualan` decimal(15,2) DEFAULT NULL,
  `beban_operasional` decimal(15,2) DEFAULT NULL,
  `laba_kotor` decimal(15,2) DEFAULT NULL,
  `laba_bersih` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_labarugi`
--

INSERT INTO `laporan_labarugi` (`id_laba_rugi`, `id_laporan`, `pendapatan`, `beban_pokok_penjualan`, `beban_operasional`, `laba_kotor`, `laba_bersih`) VALUES
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00),
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00),
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00),
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00),
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00),
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_perubahanmodal`
--

CREATE TABLE `laporan_perubahanmodal` (
  `id_perubahan_modal` int(11) NOT NULL,
  `id_laporan` int(11) NOT NULL,
  `modal_awal` decimal(15,2) DEFAULT NULL,
  `laba_bersih` decimal(15,2) DEFAULT NULL,
  `prive` decimal(15,2) DEFAULT NULL,
  `modal_akhir` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_perubahanmodal`
--

INSERT INTO `laporan_perubahanmodal` (`id_perubahan_modal`, `id_laporan`, `modal_awal`, `laba_bersih`, `prive`, `modal_akhir`) VALUES
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00),
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00),
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00),
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00),
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00),
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `neraca_saldo`
--

CREATE TABLE `neraca_saldo` (
  `id_neraca_saldo` int(11) NOT NULL,
  `id_akun` int(11) NOT NULL,
  `nama_akun` varchar(100) DEFAULT NULL,
  `saldo_debit` decimal(15,2) DEFAULT 0.00,
  `saldo_kredit` decimal(15,2) DEFAULT 0.00,
  `periode` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `neraca_saldo`
--

INSERT INTO `neraca_saldo` (`id_neraca_saldo`, `id_akun`, `nama_akun`, `saldo_debit`, `saldo_kredit`, `periode`) VALUES
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10'),
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10'),
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10'),
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10'),
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10'),
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `email_pelanggan` varchar(100) DEFAULT NULL,
  `telepon_pelanggan` varchar(20) DEFAULT NULL,
  `alamat_pelanggan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `email_pelanggan`, `telepon_pelanggan`, `alamat_pelanggan`) VALUES
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang'),
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang'),
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang'),
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang'),
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang'),
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan_pembelian`
--

CREATE TABLE `pesanan_pembelian` (
  `id_pesanan_pembelian` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `tanggal_pesanan` date NOT NULL,
  `total_biaya` decimal(15,2) DEFAULT NULL,
  `status_pesanan` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan_pembelian`
--

INSERT INTO `pesanan_pembelian` (`id_pesanan_pembelian`, `id_supplier`, `tanggal_pesanan`, `total_biaya`, `status_pesanan`) VALUES
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai'),
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai'),
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai'),
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai'),
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai'),
(5, 1, '2025-08-09', 45000.00, 'Selesai'),
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai'),
(5, 1, '2025-08-09', 45000.00, 'Selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan_penjualan`
--

CREATE TABLE `pesanan_penjualan` (
  `id_pesanan_penjualan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal_pesanan` date NOT NULL,
  `total_harga` decimal(15,2) DEFAULT NULL,
  `status_pesanan` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan_penjualan`
--

INSERT INTO `pesanan_penjualan` (`id_pesanan_penjualan`, `id_pelanggan`, `tanggal_pesanan`, `total_harga`, `status_pesanan`) VALUES
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai'),
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai'),
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai'),
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai'),
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai'),
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `stock` int(11) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `price` varchar(50) NOT NULL,
  `img` varchar(255) NOT NULL,
  `date_added` varchar(20) DEFAULT NULL,
  `category` enum('non-fertilizer','fertilizer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `stock`, `unit`, `price`, `img`, `date_added`, `category`) VALUES
('f1', 'Urea', 50, 'Kg', 'Rp. 73.000', 'https://storage.googleapis.com/pkg-portal-bucket/_800x800_crop_center-center_82_none/pg_subnonsub_urea.png?mtime=1574740229', '15-01-2024', 'fertilizer'),
('f10', 'Petro Nitrat', 0, 'Kg', 'Rp. 36.000', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnaflgGJvFwT--deW3dCARs_Q2YiYCmMotOQ&s', '24-01-2024', 'fertilizer'),
('f11', 'Petro Ningrat', 50, 'Kg', 'Rp. 73.000', 'https://storage.googleapis.com/pkg-portal-bucket/_productThumb/pg_petro-ningrat.png', '24-01-2024', 'fertilizer'),
('f12', 'Phonska alam', 70, 'liter', 'Rp. 36.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_800x800_crop_center-center_82_none/PG_Phonska-Alam_22.png?mtime=1663314664', '24-01-2024', 'fertilizer'),
('f13', 'SP-26', 270, 'Kg', 'Rp. 17.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PG_SP-26.png', '24-01-2024', 'fertilizer'),
('f14', 'Petro Bio Fertil', 600, 'Pcs', 'Rp. 33.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/Biofertille-new-transparant.png', '24-01-2024', 'fertilizer'),
('f15', 'Phosgreen', 30, 'Kg', 'Rp. 50.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PG_Phosgreen_50_22.png', '24-01-2024', 'fertilizer'),
('f2', 'ZA', 20, 'Kg', 'Rp. 36.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_800x800_crop_center-center_82_none/3D-ZA.png?mtime=1663552043', '16-01-2024', 'fertilizer'),
('f3', 'ZA Plus', 270, 'Kg', 'Rp. 17.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_800x800_crop_center-center_82_none/3D-ZA-PLUS-50kg.png?mtime=1663559652', '17-01-2024', 'fertilizer'),
('f4', 'SP-36', 30, 'Kg', 'Rp. 33.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PG_SP-36_22.png', '18-01-2024', 'fertilizer'),
('f5', 'Phonska', 30, 'Kg', 'Rp. 50.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PG_Phonska-151012_2021.png', '19-01-2024', 'fertilizer'),
('f6', 'Phonska Plus', 50, 'Kg', 'Rp. 73.000', 'https://storage.googleapis.com/pkg-portal-bucket/_productThumb/pg_phonska-plus.png', '20-01-2024', 'fertilizer'),
('f7', 'Pupuk Spesifikasi Komoditi', 30, 'Liter', 'Rp. 70.000', 'https://storage.googleapis.com/pkg-portal-bucket/_800x800_crop_center-center_82_none/pg_npk-kebomas.png?mtime=1574740747', '21-01-2024', 'fertilizer'),
('f8', 'ZK', 30, 'Kg', 'Rp. 36.000', 'https://storage.googleapis.com/pkg-portal-bucket/_800x800_crop_center-center_82_none/pg_zk_191126_040038.png?mtime=1574740838', '22-01-2024', 'fertilizer'),
('f9', 'Petro Niphos', 20, 'Kg', 'Rp. 73.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PG_Petro-Niphos.png', '23-01-2024', 'fertilizer'),
('p1', 'Petro Ponic', 60000, 'ml', 'Rp. 40.000', 'https://storage.googleapis.com/pkg-portal-bucket/_800x800_crop_center-center_82_none/pg_petroponic.png?mtime=1567064571', '01-01-2024', 'non-fertilizer'),
('p2', 'PETRO-CAS', 70, 'Liter', 'Rp. 36.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_800x800_crop_center-center_82_none/PG_Petro-Cas-_2023.png?mtime=1675407116', '02-01-2024', 'non-fertilizer'),
('p3', 'Kapur Pertanian Kebomas', 0, 'Kg', 'Rp. 17.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PG_Kaptan2023.png', '03-01-2024', 'non-fertilizer'),
('p4', 'Petro Gladiator', 600, 'Pcs', 'Rp. 33.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/Gladiator-transparant.png', '04-01-2024', 'non-fertilizer'),
('p5', 'Petro Biofeed', 3000, 'Kg', 'Rp. 50.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/Biofeed-transparant.png', '05-01-2024', 'non-fertilizer'),
('p6', 'Petro Chick', 760, 'Liter', 'Rp. 30.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_800x800_crop_center-center_82_none/petroChICK-transparant.PNG?mtime=1556082787', '06-01-2024', 'non-fertilizer'),
('p7', 'Petrofish', 70, 'Liter', 'Rp. 36.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_productThumb/PetroFish-transparant.png', '07-01-2024', 'non-fertilizer'),
('p8', 'Bahan Kimia', 355, 'ml', 'Rp. 55.000', 'https://storage.googleapis.com/pkg-portal-bucket/images/product/_800x800_crop_center-center_82_none/bahan-kimia.jpg?mtime=1556082740', '08-01-2024', 'non-fertilizer');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi_produk` text DEFAULT NULL,
  `harga_beli` decimal(15,2) NOT NULL,
  `harga_jual` decimal(15,2) NOT NULL,
  `kuantitas_stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `deskripsi_produk`, `harga_beli`, `harga_jual`, `kuantitas_stok`) VALUES
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1),
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1),
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1),
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1),
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1),
(6, 'Minyak goreng', NULL, 25000.00, 25000.00, 1),
(7, 'ikan', NULL, 2000.00, 2000.00, 10),
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1),
(6, 'Minyak goreng', NULL, 25000.00, 25000.00, 1),
(7, 'ikan', NULL, 2000.00, 2000.00, 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `raw_material_id` int(11) NOT NULL,
  `supplier_id` varchar(50) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `price_per_unit` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Dipesan',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `plan_id`, `raw_material_id`, `supplier_id`, `quantity`, `unit`, `price_per_unit`, `total_price`, `user_id`, `status`, `order_date`) VALUES
(2, 10, 1, '1', 5.00, 'Ton', 15000000.00, 75000000.00, 1, 'Dipesan', '2025-07-10 06:52:15'),
(3, 11, 1, '2', 10.00, 'Ton', 15000000.00, 150000000.00, 1, 'Dipesan', '2025-07-10 07:31:29'),
(4, 12, 2, '3', 10.00, 'Liter', 8000000.00, 80000000.00, 1, 'Dipesan', '2025-07-11 02:45:01'),
(5, 14, 1, '1', 3.00, 'Ton', 15000000.00, 45000000.00, 1, 'Dipesan', '2025-07-11 02:49:31'),
(6, 15, 2, '3', 5000.00, 'Liter', 8000000.00, 40000000000.00, 1, 'Dipesan', '2025-07-11 04:46:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `purchase_plans`
--

CREATE TABLE `purchase_plans` (
  `id` int(11) NOT NULL,
  `raw_material_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `price_per_unit` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `status` varchar(100) DEFAULT 'Menunggu Persetujuan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `purchase_plans`
--

INSERT INTO `purchase_plans` (`id`, `raw_material_id`, `quantity`, `unit`, `price_per_unit`, `total_price`, `status`, `created_at`) VALUES
(10, 1, 5.00, 'Ton', 15000000.00, 75000000.00, 'Telah Dipesan', '2025-07-10 06:52:00'),
(11, 1, 10.00, 'Ton', 15000000.00, 150000000.00, 'Telah Dipesan', '2025-07-10 07:30:59'),
(12, 2, 10.00, 'Liter', 8000000.00, 80000000.00, 'Telah Dipesan', '2025-07-11 02:44:18'),
(13, 7, 1.00, 'Ton', 500000.00, 500000.00, 'Menunggu Pemesanan', '2025-07-11 02:45:18'),
(14, 1, 3.00, 'Ton', 15000000.00, 45000000.00, 'Telah Dipesan', '2025-07-11 02:46:05'),
(15, 2, 5000.00, 'Liter', 8000000.00, 40000000000.00, 'Telah Dipesan', '2025-07-11 04:39:16'),
(16, 8, 3.00, 'Ton', 7100000.00, 21300000.00, 'Menunggu Pemesanan', '2025-07-11 05:00:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `raw_materials`
--

CREATE TABLE `raw_materials` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `stock` int(11) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `price` varchar(100) NOT NULL,
  `img` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `raw_materials`
--

INSERT INTO `raw_materials` (`id`, `name`, `code`, `stock`, `unit`, `price`, `img`) VALUES
(1, 'Batu Fosfat', '#0123.45678', 0, 'Ton', 'Rp. 15.000.000', 'https://www.jxscmachine.com/wp-content/uploads/2019/08/phosphate-rock.jpg'),
(2, 'Asam Sulfat', '#0123.45679', 0, 'Liter', 'Rp. 8.000.000', 'https://e-katalog.lkpp.go.id/katalog/produk/download/gambar/960748575?file_name=3938532694723438.png&v=3&file_sub_location=produk_gambar%2F2023%2F06%2F23'),
(3, 'Rock Phosphate', '#0123.45680', 15, 'Ton', 'Rp. 12.000.000', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkj54Oi9zHtJgPl15uWXIE5x_JI0Hy7wmnGw&s'),
(4, 'Urea', '#0123.45681', 100, 'Ton', 'Rp. 5.000.000', 'https://static.wixstatic.com/media/6bbeb7_bf2f57c86cf542e08af74686ad8f7516~mv2.jpg/v1/fill/w_568,h_316,al_c,q_80,usm_0.66_1.00_0.01,enc_avif,quality_auto/6bbeb7_bf2f57c86cf542e08af74686ad8f7516~mv2.jpg'),
(5, 'Amonia', '#0123.45682', 2000, 'Liter', 'Rp. 9.500.000', 'https://image.indonetwork.co.id/f-webp/products/thumbs/343x343/2025/04/23/e27cdf68-3e7c-444a-9fb6-b19d1b7d2982.jpg'),
(6, 'Kalium Klorida', '#0123.45683', 60, 'Ton', 'Rp. 6.200.000', 'https://m.indonesian.sodium-cryolite.com/photo/pt23751971-white_crystal_potassium_chloride_powder_kcl_potassium_based_powder.jpg'),
(7, 'Kotoran Ternak', '#0123.45684', 5, 'Ton', 'Rp. 500.000', 'https://cdn.linkumkm.id/uploads/library/1/0/5/8/7/6/105876_840x576.jpg'),
(8, 'Kalium Sulfat', '#0123.45685', 40, 'Ton', 'Rp. 7.100.000', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmNKzNTu7gcqaTvW8HsIE6uOqJY-8NS4BtOw&s');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sales_inquiries`
--

CREATE TABLE `sales_inquiries` (
  `id` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL,
  `stock` varchar(100) NOT NULL,
  `unit` varchar(50) NOT NULL COMMENT 'Corresponds to inquiry date in original file',
  `price` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `status` enum('active','accepted') NOT NULL DEFAULT 'active',
  `createdAt` varchar(50) DEFAULT NULL,
  `expectedAt` varchar(50) DEFAULT NULL,
  `updatedAt` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sales_inquiries`
--

INSERT INTO `sales_inquiries` (`id`, `name`, `code`, `stock`, `unit`, `price`, `mail`, `status`, `createdAt`, `expectedAt`, `updatedAt`, `notes`) VALUES
('rm1', 'PT Hayabusa', '#140525', '1 TON UREA', '14 May 2025', 'Rp. 15.000.000', 'hayabusakeren@gmail.com', 'active', '14 May 2025', '21 May 2025', '14 May 2025 4:49 PM', 'Kadar air maksimal 0,05%'),
('rm2', 'PT Kharisma Indah', '#140526', '4 TON PHONSKA', '15 May 2025', 'Rp. 8.000.000', 'kharismaindah@gmail.com', 'active', '15 May 2025', '22 May 2025', '15 May 2025 10:00 AM', 'Pengiriman pagi hari'),
('rm3', 'PT Hee Doop Jock Uwi', '#140527', '2 TON Petro Bio Fertil', '16 May 2025', 'Rp. 12.000.000', 'hdju@gmail.com', 'accepted', '16 May 2025', '23 May 2025', '08 Jul 2025 10:15 AM', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `email_supplier` varchar(100) DEFAULT NULL,
  `telepon_supplier` varchar(20) DEFAULT NULL,
  `alamat_supplier` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `email_supplier`, `telepon_supplier`, `alamat_supplier`) VALUES
(1, 'PT Pupuk Abadi', 'sales@pupukabadi.com', '031-888-9999', 'Jl. Industri Gresik No. 101, Gresik'),
(2, 'CV Bibit Unggul', 'order@bibitunggul.net', '0274-777-8888', 'Jl. Kaliurang KM 10, Yogyakarta');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suppliers`
--

CREATE TABLE `suppliers` (
  `IDsupplier` int(11) NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `jenis_bahan_baku` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nomor_telpon` varchar(20) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `biaya_kirim` decimal(15,2) NOT NULL,
  `histori_terakhir` date DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `suppliers`
--

INSERT INTO `suppliers` (`IDsupplier`, `nama_supplier`, `jenis_bahan_baku`, `email`, `nomor_telpon`, `alamat`, `biaya_kirim`, `histori_terakhir`, `rating`) VALUES
(1, 'CV. Sumber Alam', 'Batu Fosfat', 'sumberalam@email.com', '081234567890', 'Gresik, Jawa Timur', 500000.00, '2025-06-15', 8.5),
(2, 'PT. Tani Makmur', 'Batu Fosfat', 'tanimakmur@email.com', '081298765432', 'Depok, Jawa Barat', 750000.00, '2025-07-01', 9.2),
(3, 'PT. Kimia Jaya', 'Asam Sulfat', 'kimiajaya@email.com', '081211223344', 'Cilegon, Banten', 450000.00, '2025-05-20', 9.5),
(4, 'UD. Agro Kimia', 'Urea', 'agrokimia@email.com', '081255667788', 'Medan, Sumatera Utara', 1200000.00, '2025-06-25', 8.8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`) VALUES
(1, 'Ananta', '$2y$10$LmHbqJTzNUuUIaTFPSmQa.4ERLC1RAzv32v/7bX2g6EbFCa04IUSG', 'Ananta');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `discrepancy_reports`
--
ALTER TABLE `discrepancy_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_order_id` (`purchase_order_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `raw_material_id` (`raw_material_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `purchase_plans`
--
ALTER TABLE `purchase_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `raw_material_id` (`raw_material_id`);

--
-- Indeks untuk tabel `raw_materials`
--
ALTER TABLE `raw_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sales_inquiries`
--
ALTER TABLE `sales_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`),
  ADD UNIQUE KEY `email_supplier` (`email_supplier`);

--
-- Indeks untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`IDsupplier`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `discrepancy_reports`
--
ALTER TABLE `discrepancy_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `purchase_plans`
--
ALTER TABLE `purchase_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `IDsupplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `purchase_plans`
--
ALTER TABLE `purchase_plans`
  ADD CONSTRAINT `purchase_plans_ibfk_1` FOREIGN KEY (`raw_material_id`) REFERENCES `raw_materials` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
