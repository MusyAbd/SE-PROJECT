-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2025 at 06:39 AM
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
-- Database: `db_petro`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id_akun` int(11) NOT NULL,
  `kode_akun` varchar(20) NOT NULL,
  `nama_akun` varchar(100) NOT NULL,
  `kategori_akun` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun`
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
(57, '777777', 'Coba', 'Beban');

-- --------------------------------------------------------

--
-- Table structure for table `buku_besar`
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
-- Dumping data for table `buku_besar`
--

INSERT INTO `buku_besar` (`id_buku_besar`, `id_akun`, `tanggal`, `keterangan`, `debit`, `kredit`, `saldo`) VALUES
(1, 1, '2025-07-08', 'Penjualan ke Toko Tani Makmur', 3000000.00, 0.00, 3000000.00),
(2, 5, '2025-07-08', 'Pendapatan dari Toko Tani Makmur', 0.00, 3000000.00, 3000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `cost_report`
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
-- Dumping data for table `cost_report`
--

INSERT INTO `cost_report` (`id_cost_report`, `division`, `email_administrator`, `id_akun_beban`, `nominal`, `tanggal_laporan`, `bukti_path`, `created_at`) VALUES
(1, 'Production', 'hehe@gmail.com', 40, 150000.00, '2025-07-10', NULL, '2025-07-09 23:16:24'),
(2, 'Finance', 'hehe@gmail.com', 40, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:30'),
(3, 'Production', 'hehe@gmail.com', 49, 255000.00, '2025-07-10', NULL, '2025-07-09 23:17:55'),
(4, 'Sales Marketing', 'hehe@gmail.com', 49, 505000.00, '2025-07-07', NULL, '2025-07-09 23:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `data_invoice`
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
-- Dumping data for table `data_invoice`
--

INSERT INTO `data_invoice` (`invoice_id`, `tipe_invoice`, `id_pesanan`, `id_partner`, `tanggal_invoice`, `total_tagihan`, `status_pembayaran`, `bukti_invoice_path`, `nomor_pembayaran`) VALUES
('010101070725', 'PEMBELIAN', 4, 1, '2025-07-07', 34000000.00, 'Belum Lunas', NULL, NULL),
('010101080725', 'PEMBELIAN', 1, 1, '2025-07-08', 2500000.00, 'Lunas', NULL, 1),
('010202080725', 'PENJUALAN', 1, 1, '2025-07-08', 3000000.00, 'Lunas', NULL, 2),
('020101090725', 'PEMBELIAN', 2, 2, '2025-07-09', 150000.00, 'Belum Lunas', NULL, NULL),
('020202090725', 'PENJUALAN', 2, 2, '2025-07-09', 1050000.00, 'Belum Lunas', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan_pembelian`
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
-- Dumping data for table `detail_pesanan_pembelian`
--

INSERT INTO `detail_pesanan_pembelian` (`id_detail_pembelian`, `id_pesanan_pembelian`, `id_produk`, `kuantitas`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 10, 250000.00, 2500000.00),
(2, 2, 3, 2, 75000.00, 150000.00),
(3, 4, 4, 2, 12000000.00, 24000000.00),
(4, 4, 5, 1, 10000000.00, 10000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan_penjualan`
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
-- Dumping data for table `detail_pesanan_penjualan`
--

INSERT INTO `detail_pesanan_penjualan` (`id_detail_penjualan`, `id_pesanan_penjualan`, `id_produk`, `kuantitas`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 10, 300000.00, 3000000.00),
(2, 2, 2, 2, 525000.00, 1050000.00);

-- --------------------------------------------------------

--
-- Table structure for table `jurnal_penyesuaian`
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
-- Dumping data for table `jurnal_penyesuaian`
--

INSERT INTO `jurnal_penyesuaian` (`id_jurnal_penyesuaian`, `tanggal_penyesuaian`, `keterangan`, `id_akun`, `debit`, `kredit`) VALUES
(1, '2025-07-31', 'Beban penyusutan peralatan kantor', 6, 50000.00, 0.00),
(2, '2025-07-31', 'Akumulasi penyusutan peralatan kantor', 1, 0.00, 50000.00),
(3, '2025-07-10', 'Beli mobil baru', 21, 120000000.00, 0.00),
(4, '2025-07-10', 'Beli mobil baru', 25, 0.00, 120000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `jurnal_umum`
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
-- Dumping data for table `jurnal_umum`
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
(14, '2025-10-10', 'Beli mobil baru', 25, 0.00, 120000000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `laporan_keuangan`
--

CREATE TABLE `laporan_keuangan` (
  `id_laporan` int(11) NOT NULL,
  `jenis_laporan` varchar(100) DEFAULT NULL,
  `periode_awal` date DEFAULT NULL,
  `periode_akhir` date DEFAULT NULL,
  `tanggal_pembuatan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_keuangan`
--

INSERT INTO `laporan_keuangan` (`id_laporan`, `jenis_laporan`, `periode_awal`, `periode_akhir`, `tanggal_pembuatan`) VALUES
(1, 'Laporan Laba Rugi', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59'),
(2, 'Laporan Perubahan Modal', '2025-07-01', '2025-07-31', '2025-07-09 12:13:59');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_labarugi`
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
-- Dumping data for table `laporan_labarugi`
--

INSERT INTO `laporan_labarugi` (`id_laba_rugi`, `id_laporan`, `pendapatan`, `beban_pokok_penjualan`, `beban_operasional`, `laba_kotor`, `laba_bersih`) VALUES
(1, 1, 4050000.00, 2650000.00, NULL, NULL, 1400000.00);

-- --------------------------------------------------------

--
-- Table structure for table `laporan_perubahanmodal`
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
-- Dumping data for table `laporan_perubahanmodal`
--

INSERT INTO `laporan_perubahanmodal` (`id_perubahan_modal`, `id_laporan`, `modal_awal`, `laba_bersih`, `prive`, `modal_akhir`) VALUES
(1, 2, 10000000.00, 1400000.00, NULL, 11400000.00);

-- --------------------------------------------------------

--
-- Table structure for table `neraca_saldo`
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
-- Dumping data for table `neraca_saldo`
--

INSERT INTO `neraca_saldo` (`id_neraca_saldo`, `id_akun`, `nama_akun`, `saldo_debit`, `saldo_kredit`, `periode`) VALUES
(4, 7, NULL, 200000.00, 0.00, '2025-07-10'),
(5, 31, NULL, 0.00, 20000000.00, '2025-07-10');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `email_pelanggan` varchar(100) DEFAULT NULL,
  `telepon_pelanggan` varchar(20) DEFAULT NULL,
  `alamat_pelanggan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `email_pelanggan`, `telepon_pelanggan`, `alamat_pelanggan`) VALUES
(1, 'Toko Tani Makmur', 'kontak@tanimakmur.com', '021-555-1234', 'Jl. Raya Tani No. 1, Bogor'),
(2, 'Koperasi Subur Jaya', 'info@suburjaya.coop', '022-444-5678', 'Jl. Koperasi No. 15, Lembang');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_pembelian`
--

CREATE TABLE `pesanan_pembelian` (
  `id_pesanan_pembelian` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `tanggal_pesanan` date NOT NULL,
  `total_biaya` decimal(15,2) DEFAULT NULL,
  `status_pesanan` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_pembelian`
--

INSERT INTO `pesanan_pembelian` (`id_pesanan_pembelian`, `id_supplier`, `tanggal_pesanan`, `total_biaya`, `status_pesanan`) VALUES
(1, 1, '2025-07-08', 2500000.00, 'Selesai'),
(2, 2, '2025-07-09', 150000.00, 'Selesai'),
(4, 1, '2025-07-07', 34000000.00, 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_penjualan`
--

CREATE TABLE `pesanan_penjualan` (
  `id_pesanan_penjualan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal_pesanan` date NOT NULL,
  `total_harga` decimal(15,2) DEFAULT NULL,
  `status_pesanan` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_penjualan`
--

INSERT INTO `pesanan_penjualan` (`id_pesanan_penjualan`, `id_pelanggan`, `tanggal_pesanan`, `total_harga`, `status_pesanan`) VALUES
(1, 1, '2025-07-08', 3000000.00, 'Selesai'),
(2, 2, '2025-07-09', 1050000.00, 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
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
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `deskripsi_produk`, `harga_beli`, `harga_jual`, `kuantitas_stok`) VALUES
(1, 'Pupuk Urea', 'Pupuk Urea Non-Subsidi', 250000.00, 300000.00, 100),
(2, 'Pupuk NPK', 'Pupuk NPK Phonska Plus', 450000.00, 525000.00, 50),
(3, 'Bibit Jagung Hibrida', 'Bibit Jagung varietas Bisi-18', 75000.00, 90000.00, 200),
(4, 'Uranium', NULL, 12000000.00, 12000000.00, 2),
(5, 'Plutonium', NULL, 10000000.00, 10000000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `email_supplier` varchar(100) DEFAULT NULL,
  `telepon_supplier` varchar(20) DEFAULT NULL,
  `alamat_supplier` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `email_supplier`, `telepon_supplier`, `alamat_supplier`) VALUES
(1, 'PT Pupuk Abadi', 'sales@pupukabadi.com', '031-888-9999', 'Jl. Industri Gresik No. 101, Gresik'),
(2, 'CV Bibit Unggul', 'order@bibitunggul.net', '0274-777-8888', 'Jl. Kaliurang KM 10, Yogyakarta');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `kode_akun` (`kode_akun`);

--
-- Indexes for table `buku_besar`
--
ALTER TABLE `buku_besar`
  ADD PRIMARY KEY (`id_buku_besar`),
  ADD KEY `fk_bukubesar_akun` (`id_akun`);

--
-- Indexes for table `cost_report`
--
ALTER TABLE `cost_report`
  ADD PRIMARY KEY (`id_cost_report`),
  ADD KEY `id_akun_beban` (`id_akun_beban`);

--
-- Indexes for table `data_invoice`
--
ALTER TABLE `data_invoice`
  ADD PRIMARY KEY (`invoice_id`);

--
-- Indexes for table `detail_pesanan_pembelian`
--
ALTER TABLE `detail_pesanan_pembelian`
  ADD PRIMARY KEY (`id_detail_pembelian`),
  ADD KEY `fk_detail_pembelian_pesanan` (`id_pesanan_pembelian`),
  ADD KEY `fk_detail_pembelian_produk` (`id_produk`);

--
-- Indexes for table `detail_pesanan_penjualan`
--
ALTER TABLE `detail_pesanan_penjualan`
  ADD PRIMARY KEY (`id_detail_penjualan`),
  ADD KEY `fk_detail_penjualan_pesanan` (`id_pesanan_penjualan`),
  ADD KEY `fk_detail_penjualan_produk` (`id_produk`);

--
-- Indexes for table `jurnal_penyesuaian`
--
ALTER TABLE `jurnal_penyesuaian`
  ADD PRIMARY KEY (`id_jurnal_penyesuaian`),
  ADD KEY `fk_penyesuaian_akun` (`id_akun`);

--
-- Indexes for table `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  ADD PRIMARY KEY (`id_jurnal`),
  ADD KEY `fk_jurnal_akun` (`id_akun`),
  ADD KEY `fk_jurnal_invoice` (`invoice_id`);

--
-- Indexes for table `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `laporan_labarugi`
--
ALTER TABLE `laporan_labarugi`
  ADD PRIMARY KEY (`id_laba_rugi`),
  ADD KEY `fk_labarugi_laporan` (`id_laporan`);

--
-- Indexes for table `laporan_perubahanmodal`
--
ALTER TABLE `laporan_perubahanmodal`
  ADD PRIMARY KEY (`id_perubahan_modal`),
  ADD KEY `fk_modal_laporan` (`id_laporan`);

--
-- Indexes for table `neraca_saldo`
--
ALTER TABLE `neraca_saldo`
  ADD PRIMARY KEY (`id_neraca_saldo`),
  ADD KEY `fk_neraca_akun` (`id_akun`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `email_pelanggan` (`email_pelanggan`);

--
-- Indexes for table `pesanan_pembelian`
--
ALTER TABLE `pesanan_pembelian`
  ADD PRIMARY KEY (`id_pesanan_pembelian`),
  ADD KEY `fk_pembelian_supplier` (`id_supplier`);

--
-- Indexes for table `pesanan_penjualan`
--
ALTER TABLE `pesanan_penjualan`
  ADD PRIMARY KEY (`id_pesanan_penjualan`),
  ADD KEY `fk_penjualan_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`),
  ADD UNIQUE KEY `email_supplier` (`email_supplier`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id_akun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `buku_besar`
--
ALTER TABLE `buku_besar`
  MODIFY `id_buku_besar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cost_report`
--
ALTER TABLE `cost_report`
  MODIFY `id_cost_report` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `detail_pesanan_pembelian`
--
ALTER TABLE `detail_pesanan_pembelian`
  MODIFY `id_detail_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `detail_pesanan_penjualan`
--
ALTER TABLE `detail_pesanan_penjualan`
  MODIFY `id_detail_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jurnal_penyesuaian`
--
ALTER TABLE `jurnal_penyesuaian`
  MODIFY `id_jurnal_penyesuaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  MODIFY `id_jurnal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `laporan_labarugi`
--
ALTER TABLE `laporan_labarugi`
  MODIFY `id_laba_rugi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `laporan_perubahanmodal`
--
ALTER TABLE `laporan_perubahanmodal`
  MODIFY `id_perubahan_modal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `neraca_saldo`
--
ALTER TABLE `neraca_saldo`
  MODIFY `id_neraca_saldo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan_pembelian`
--
ALTER TABLE `pesanan_pembelian`
  MODIFY `id_pesanan_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesanan_penjualan`
--
ALTER TABLE `pesanan_penjualan`
  MODIFY `id_pesanan_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku_besar`
--
ALTER TABLE `buku_besar`
  ADD CONSTRAINT `fk_bukubesar_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`);

--
-- Constraints for table `cost_report`
--
ALTER TABLE `cost_report`
  ADD CONSTRAINT `cost_report_ibfk_1` FOREIGN KEY (`id_akun_beban`) REFERENCES `akun` (`id_akun`);

--
-- Constraints for table `detail_pesanan_pembelian`
--
ALTER TABLE `detail_pesanan_pembelian`
  ADD CONSTRAINT `fk_detail_pembelian_pesanan` FOREIGN KEY (`id_pesanan_pembelian`) REFERENCES `pesanan_pembelian` (`id_pesanan_pembelian`),
  ADD CONSTRAINT `fk_detail_pembelian_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `detail_pesanan_penjualan`
--
ALTER TABLE `detail_pesanan_penjualan`
  ADD CONSTRAINT `fk_detail_penjualan_pesanan` FOREIGN KEY (`id_pesanan_penjualan`) REFERENCES `pesanan_penjualan` (`id_pesanan_penjualan`),
  ADD CONSTRAINT `fk_detail_penjualan_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `jurnal_penyesuaian`
--
ALTER TABLE `jurnal_penyesuaian`
  ADD CONSTRAINT `fk_penyesuaian_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`);

--
-- Constraints for table `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  ADD CONSTRAINT `fk_jurnal_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`),
  ADD CONSTRAINT `fk_jurnal_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `data_invoice` (`invoice_id`);

--
-- Constraints for table `laporan_labarugi`
--
ALTER TABLE `laporan_labarugi`
  ADD CONSTRAINT `fk_labarugi_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan_keuangan` (`id_laporan`);

--
-- Constraints for table `laporan_perubahanmodal`
--
ALTER TABLE `laporan_perubahanmodal`
  ADD CONSTRAINT `fk_modal_laporan` FOREIGN KEY (`id_laporan`) REFERENCES `laporan_keuangan` (`id_laporan`);

--
-- Constraints for table `neraca_saldo`
--
ALTER TABLE `neraca_saldo`
  ADD CONSTRAINT `fk_neraca_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`);

--
-- Constraints for table `pesanan_pembelian`
--
ALTER TABLE `pesanan_pembelian`
  ADD CONSTRAINT `fk_pembelian_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`);

--
-- Constraints for table `pesanan_penjualan`
--
ALTER TABLE `pesanan_penjualan`
  ADD CONSTRAINT `fk_penjualan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
