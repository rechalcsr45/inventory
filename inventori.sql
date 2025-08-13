-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Jun 2025 pada 06.46
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventori`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(8) NOT NULL,
  `id_brg` varchar(8) NOT NULL,
  `name` varchar(25) NOT NULL,
  `name_sup` varchar(8) NOT NULL,
  `stok` int(6) NOT NULL,
  `stok_min` int(6) NOT NULL,
  `satuan` varchar(8) NOT NULL,
  `jenis` varchar(8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `id_brg`, `name`, `name_sup`, `stok`, `stok_min`, `satuan`, `jenis`, `created_at`, `updated_at`) VALUES
(1, 'BRG-002', 'Buku Tulis', '3', 200, 5, '1', '5', '2025-04-28 03:47:48', '2025-05-14 01:03:32'),
(2, 'BRG-003', 'Snack Chitato', '2', 3, 5, '2', '1', '2025-04-28 04:03:02', '2025-05-14 01:13:16'),
(3, 'BRG-004', 'Sabun Lifeboy', '2', 50, 5, '1', '6', '2025-04-28 04:17:20', '2025-05-14 01:16:19'),
(4, 'BRG-006', 'AQUA', '3', 100, 5, '2', '3', '2025-04-28 21:04:13', '2025-05-14 01:14:11'),
(5, 'BRG-007', 'Beras Premium', '3', 150, 10, '4', '1', '2025-05-05 21:52:52', '2025-05-14 01:14:33'),
(6, 'BRG-008', 'Snack Taro Jagung', '3', 100, 10, '2', '1', '2025-05-08 21:00:18', '2025-05-14 01:14:51'),
(8, 'BRG-010', 'Lampu 25W', '2', 50, 5, '2', '4', '2025-05-13 23:54:17', '2025-05-14 01:15:15'),
(9, 'BRG-011', 'Pulpen', '2', 0, 5, '3', '5', '2025-05-14 01:05:55', '2025-05-14 01:05:55'),
(10, 'BRG-012', 'Susu Bearbrand', '3', 50, 5, '2', '3', '2025-06-26 21:38:59', '2025-06-26 21:41:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barkel`
--

CREATE TABLE `barkel` (
  `id` int(8) NOT NULL,
  `id_transaksi` varchar(8) NOT NULL,
  `id_brg` varchar(8) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah_keluar` int(8) NOT NULL,
  `sisa_stok` int(8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barkel`
--

INSERT INTO `barkel` (`id`, `id_transaksi`, `id_brg`, `tanggal`, `jumlah_keluar`, `sisa_stok`, `created_at`, `updated_at`) VALUES
(1, 'TRK-001', 'BRG-002', '2025-05-01', 400, 100, '2025-04-30 22:38:31', '2025-04-30 22:38:31'),
(6, 'TRK-003', 'BRG-004', '2025-05-08', 50, 50, '2025-05-07 20:45:36', '2025-05-07 20:45:36'),
(10, 'TRK-004', 'BRG-003', '2025-05-14', 15, 5, '2025-05-13 21:11:49', '2025-05-13 21:11:49'),
(11, 'TRK-005', 'BRG-003', '2025-05-14', 2, 3, '2025-05-13 21:12:34', '2025-05-13 21:12:34'),
(12, 'TRK-006', 'BRG-012', '2025-06-27', 50, 50, '2025-06-26 21:40:25', '2025-06-26 21:40:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barmas`
--

CREATE TABLE `barmas` (
  `id` int(8) UNSIGNED NOT NULL,
  `id_transaksi` varchar(8) NOT NULL,
  `id_brg` varchar(8) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah_masuk` int(8) NOT NULL,
  `total_stok` int(8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barmas`
--

INSERT INTO `barmas` (`id`, `id_transaksi`, `id_brg`, `tanggal`, `jumlah_masuk`, `total_stok`, `created_at`, `updated_at`) VALUES
(1, 'TRX-001', 'BRG-002', '2025-05-06', 100, 100, '2025-04-28 04:46:03', '2025-05-05 23:25:45'),
(3, 'TRX-003', 'BRG-004', '2025-05-08', 100, 100, '2025-04-28 20:13:53', '2025-05-07 20:43:15'),
(4, 'TRX-004', 'BRG-006', '2025-05-01', 100, 100, '2025-04-30 20:56:26', '2025-04-30 20:56:26'),
(5, 'TRX-005', 'BRG-007', '2025-05-06', 150, 150, '2025-05-05 21:55:27', '2025-05-05 23:19:45'),
(6, 'TRX-006', 'BRG-008', '2025-05-09', 100, 100, '2025-05-08 21:01:09', '2025-05-08 21:01:09'),
(10, 'TRX-007', 'BRG-003', '2025-05-12', 89, 100, '2025-05-11 18:50:08', '2025-05-11 18:50:08'),
(12, 'TRX-008', 'BRG-003', '2025-05-14', 11, 15, '2025-05-13 21:03:40', '2025-05-13 21:03:40'),
(13, 'TRX-009', 'BRG-003', '2025-05-14', 15, 20, '2025-05-13 21:07:44', '2025-05-13 21:07:44'),
(15, 'TRX-011', 'BRG-010', '2025-05-14', 50, 50, '2025-05-13 23:55:42', '2025-05-13 23:55:42'),
(16, 'TRX-012', 'BRG-012', '2025-06-27', 100, 100, '2025-06-26 21:39:41', '2025-06-26 21:39:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `inventori`
--

CREATE TABLE `inventori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(8) NOT NULL,
  `jenis` varchar(12) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `jenis`, `created_at`, `updated_at`) VALUES
(1, 'Makanan', '2025-05-14 00:33:47', '2025-05-14 00:48:17'),
(3, 'Minuman', '2025-05-14 00:48:48', '2025-05-14 00:48:48'),
(4, 'Elektronik', '2025-05-14 00:49:11', '2025-05-14 00:49:11'),
(5, 'ATK', '2025-05-14 01:02:20', '2025-05-14 01:02:20'),
(6, 'Kosmetik', '2025-05-14 01:15:52', '2025-05-14 01:15:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_04_18_102103_create_inventori_table', 1),
(6, '2025_04_22_044053_create_barang_table', 2),
(7, '2025_04_28_065008_create_satuans_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `satuans`
--

CREATE TABLE `satuans` (
  `id` int(8) UNSIGNED NOT NULL,
  `satuan` varchar(8) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `satuans`
--

INSERT INTO `satuans` (`id`, `satuan`, `created_at`, `updated_at`) VALUES
(1, 'PCS', '2025-04-28 00:00:11', '2025-04-28 00:00:11'),
(2, 'DUS', '2025-04-28 20:59:43', '2025-04-28 20:59:43'),
(3, 'PACK', '2025-04-28 21:00:01', '2025-04-28 22:40:05'),
(4, 'Liter', '2025-05-05 21:53:46', '2025-05-05 21:54:16'),
(5, 'KG', '2025-05-12 21:38:38', '2025-05-12 21:38:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suplier`
--

CREATE TABLE `suplier` (
  `id` int(8) NOT NULL,
  `name_sup` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `telp` varchar(13) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `suplier`
--

INSERT INTO `suplier` (`id`, `name_sup`, `email`, `alamat`, `telp`, `created_at`, `updated_at`) VALUES
(2, 'PT. Untat', 'untat@gmail.com', 'Jakarta Utara', '08123123213', '2025-04-26 06:22:43', '2025-05-14 01:24:08'),
(3, 'PT. Asoy', 'asoy@gmail.com', 'Jakarta Timur', '081343223434', '2025-04-27 20:24:06', '2025-05-14 01:24:27'),
(4, 'PT. Anjay', 'anjay@gmail.com', 'Jakarta pusat', '08132642622', '2025-05-14 01:25:09', '2025-05-14 01:25:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(8) UNSIGNED NOT NULL,
  `name` varchar(10) NOT NULL,
  `last_name` varchar(10) NOT NULL,
  `email` varchar(25) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(80) NOT NULL,
  `role` varchar(8) NOT NULL,
  `remember_token` varchar(80) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `photo` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `photo`) VALUES
(1, 'Salma', 'Coy', 'admin@gmail.com', NULL, '$2y$10$YBM3WvL8GZbhH2bJns/DRObTbmFi26.QcxvcFOGD5yMmTrcyJLakG', 'admin', NULL, '2025-04-18 04:28:20', '2025-05-13 21:24:02', '1747196642.jpeg'),
(2, 'Salma', 'Hidayat', 'owner@gmail.com', NULL, '$2y$10$Ok5bwYE4wqHfQS3EbtCfoeXrb1.rWh9EaiQI1/K0oGKLpQ933pHKW', 'owner', NULL, '2025-05-16 22:12:03', '2025-05-17 00:14:45', '1747466085.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_brg` (`id_brg`);

--
-- Indeks untuk tabel `barkel`
--
ALTER TABLE `barkel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `barmas`
--
ALTER TABLE `barmas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `inventori`
--
ALTER TABLE `inventori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis` (`jenis`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `satuans`
--
ALTER TABLE `satuans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `satuan` (`satuan`);

--
-- Indeks untuk tabel `suplier`
--
ALTER TABLE `suplier`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `barkel`
--
ALTER TABLE `barkel`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `barmas`
--
ALTER TABLE `barmas`
  MODIFY `id` int(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `inventori`
--
ALTER TABLE `inventori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `satuans`
--
ALTER TABLE `satuans`
  MODIFY `id` int(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `suplier`
--
ALTER TABLE `suplier`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
