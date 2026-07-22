-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 22, 2026 at 06:00 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_fahmi_rs`
--

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-05-26-000001', 'App\\Database\\Migrations\\CreatePasienTable', 'default', 'App', 1779776013, 1),
(2, '2026-06-04-000001', 'App\\Database\\Migrations\\CreatePasienAkunTable', 'default', 'App', 1780548817, 2),
(3, '2026-07-22-035754', 'App\\Database\\Migrations\\CreatePendaftaranTable', 'default', 'App', 1784692715, 3);

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id` int UNSIGNED NOT NULL,
  `nama_pasien` varchar(255) NOT NULL,
  `no_rm` varchar(50) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `tgl_kunjungan` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id`, `nama_pasien`, `no_rm`, `nik`, `tgl_kunjungan`) VALUES
(1, 'Agung Wibowo', 'RM-2811', '3175493839392921', '2026-05-29'),
(2, 'Budi Santoso', 'RM-2811', '3175492839392922', '2026-05-26'),
(4, 'Cantika Ayu', 'RM-2828', '3175493839392922', '2026-05-26'),
(5, 'Winda Agustin', 'RM-2811', '3175493839392921', '2026-05-26'),
(7, 'Aldiansyah Dani', 'RM-2811', '3175493839592922', '2026-06-04'),
(8, 'Aldiansyah Dani', 'RM-36019', '3175493239592922', '2026-06-04'),
(9, 'Fahmi Perdana', 'rm-292', '1234567890102340', '2026-07-21');

-- --------------------------------------------------------

--
-- Table structure for table `pasien_akun`
--

CREATE TABLE `pasien_akun` (
  `id` int UNSIGNED NOT NULL,
  `pasien_id` int UNSIGNED DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien_akun`
--

INSERT INTO `pasien_akun` (`id`, `pasien_id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 9, 'fahmipw', 'fahmi@gmail.com', '$2y$10$hhcsYeM7dTk8Vt.tptzSgON1dpRiJDePME3pe68EbNpWUlWI8iHtu', '2026-07-21 17:21:15', '2026-07-21 17:21:15');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int UNSIGNED NOT NULL,
  `no_pendaftaran` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `no_rm` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_pasien` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'L',
  `kode_poliklinik` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_poliklinik` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_pendaftaran` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `no_pendaftaran`, `no_rm`, `nama_pasien`, `tanggal_lahir`, `alamat`, `jenis_kelamin`, `kode_poliklinik`, `nama_poliklinik`, `tanggal_pendaftaran`, `created_at`, `updated_at`) VALUES
(1, 'REG-20260722040728', '2010', 'Fahmi', '2000-04-03', 'Jl. Manggis, Cipayung, Jakarta Timur', 'L', 'POL-001', 'Poli Umum', '2026-07-22 04:07:28', '2026-07-22 04:07:28', '2026-07-22 04:07:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pasien_akun`
--
ALTER TABLE `pasien_akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `pasien_id` (`pasien_id`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pasien_akun`
--
ALTER TABLE `pasien_akun`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pasien_akun`
--
ALTER TABLE `pasien_akun`
  ADD CONSTRAINT `pasien_akun_pasien_id_foreign` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
