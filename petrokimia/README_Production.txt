-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jul 2025 pada 15.06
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
-- Database: `db_petro`
--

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
(7, 112, 11, '1231231', 'Jaki', '2025-07-09 13:06:04');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `entry_data_produksi`
--
ALTER TABLE `entry_data_produksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `entry_data_produksi`
--
ALTER TABLE `entry_data_produksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
