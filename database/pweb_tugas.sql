-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Jan 2027 pada 03.58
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
-- Database: `pweb_tugas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `kategori_id` int(11) NOT NULL,
  `kategori_name` varchar(50) NOT NULL,
  `kategori_keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`kategori_id`, `kategori_name`, `kategori_keterangan`, `created_at`) VALUES
(1, 'Kaos', 'Kaos pria dan wanita dari berbagai bahan dan model.', '2026-12-30 08:46:29'),
(2, 'Celana', 'Celana panjang, celana pendek, dan jeans untuk sehari-hari.', '2026-12-30 08:46:29'),
(3, 'Jaket', 'Jaket, hoodie, dan outer untuk cuaca dingin maupun gaya santai.', '2026-12-30 08:46:29'),
(4, 'Aksesori', 'Topi, ikat pinggang, tas kecil, dan pelengkap penampilan lainnya.', '2026-12-30 08:46:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `produk_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `produk_kode` varchar(10) NOT NULL,
  `produk_name` varchar(100) NOT NULL,
  `produk_harga` int(10) UNSIGNED NOT NULL,
  `produk_stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `produk_kondisi` enum('baru','bekas') NOT NULL DEFAULT 'baru',
  `produk_deskripsi` text DEFAULT NULL,
  `produk_gambar` varchar(100) DEFAULT NULL,
  `produk_status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`produk_id`, `kategori_id`, `produk_kode`, `produk_name`, `produk_harga`, `produk_stok`, `produk_kondisi`, `produk_deskripsi`, `produk_gambar`, `produk_status`, `created_at`) VALUES
(1, 1, 'KS001', 'Kaos Polos Hitam', 85000, 10, 'baru', NULL, 'bea973c85cf70d56e236fb6098e21323.jpg', 1, '2027-01-01 02:32:47'),
(2, 1, 'KS002', 'Kaos Oversize Putih', 99000, 15, 'baru', NULL, 'c0b3212179e9d4efa5470d93a5c1daa1.jpg', 1, '2027-01-01 02:35:02'),
(3, 1, 'KS003', 'Kaos Vintage Band', 60000, 1, 'bekas', NULL, '4cfcf4c5f47b0be0929736609457822f.jpg', 1, '2027-01-01 02:36:59'),
(4, 2, 'CL001', 'Celana Jeans Slim', 225000, 12, 'baru', NULL, '05f43f27142ba865daaa9627f660108c.jpg', 1, '2027-01-01 02:42:38'),
(5, 2, 'CL002', 'Celana Shino Krem', 175000, 10, 'baru', NULL, '743c0af62bac04d1868903074f1cc903.jpg', 1, '2027-01-01 02:44:30'),
(6, 3, 'JK001', 'Hoodie Abu-Abu', 199000, 8, 'baru', NULL, '2678d303616b0e5cd8a027e50d228839.jpg', 1, '2027-01-01 02:45:48'),
(7, 3, 'JK002', 'Jaket Denim', 150000, 1, 'bekas', NULL, '2c85e22a5c074884853ed97a501249b4.jpg', 1, '2027-01-01 02:47:06'),
(8, 4, 'AK001', 'Topi Baseball', 550000, 25, 'baru', NULL, 'bf9a26cd758f39cc09ad9495517ef4b9.jpg', 1, '2027-01-01 02:48:08'),
(9, 4, 'AK002', 'Ikat Pinggang Kulit', 80000, 14, 'baru', NULL, 'c2ffb36ca13e36a9e8a26af2b1f09b72.jpg', 1, '2027-01-01 02:49:14'),
(10, 4, 'AK003', 'Tas Slempang Mini', 120000, 0, 'baru', NULL, NULL, 0, '2027-01-01 02:49:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `created_at`) VALUES
(1, 'LALU MAXIMILIAN FIQRI', 'admin@pweb.test', '$2y$10$SbIN.RlFyZhLVRLiX9Ql6.VVZb4npzcUPfyVt6FgXub6PMSfYyD2.', '2026-12-30 08:46:29');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_id`),
  ADD UNIQUE KEY `kategori_name` (`kategori_name`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`produk_id`),
  ADD UNIQUE KEY `produk_kode` (`produk_kode`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `produk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`kategori_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
