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
-- Database: `db_fahmi_klinik`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-05-26-000001', 'App\\Database\\Migrations\\CreatePasienTable', 'default', 'App', 1779776013, 1),
(3, '2026-07-22-035754', 'App\\Database\\Migrations\\CreatePendaftaranTable', 'default', 'App', 1784692715, 3),
(4, '2026-12-01-000001', 'App\\Database\\Migrations\\CreateAdminsTable', 'default', 'App', 1764595200, 4),
(5, '2026-12-01-000002', 'App\\Database\\Migrations\\AddAntrianToPendaftaran', 'default', 'App', 1764595200, 5),
(6, '2026-12-02-000001', 'App\\Database\\Migrations\\HubungkanAlurPendaftaran', 'default', 'App', 1764681600, 6),
(7, '2026-12-02-000002', 'App\\Database\\Migrations\\AddDokterPemeriksaToPendaftaran', 'default', 'App', 1764700800, 7);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasien`
--

-- Data demo fiktif: satu pasien = satu No. RM dan satu NIK.
-- Andi Pratama tercatat 2x kunjungan (baris 1 dan 2, NIK/RM sama).
-- Baris 7 dan 8 adalah kunjungan yang dibuat oleh pendaftaran demo
-- (Siti dan Budi mendaftar 2026-12-01), sesuai alur "pendaftaran = kunjungan".
INSERT INTO `pasien` (`id`, `nama_pasien`, `no_rm`, `nik`, `tgl_kunjungan`) VALUES
(1, 'Andi Pratama', 'RM-00001', '3171010101900001', '2026-11-20'),
(2, 'Andi Pratama', 'RM-00001', '3171010101900001', '2026-12-01'),
(3, 'Siti Rahma', 'RM-00002', '3171010202920002', '2026-11-25'),
(4, 'Budi Hartono', 'RM-00003', '3171010303930003', '2026-11-28'),
(5, 'Dewi Lestari', 'RM-00004', '3171010404940004', '2026-12-01'),
(6, 'Agus Wijaya', 'RM-00005', '3171010505950005', '2026-12-01'),
(7, 'Siti Rahma', 'RM-00002', '3171010202920002', '2026-12-01'),
(8, 'Budi Hartono', 'RM-00003', '3171010303930003', '2026-12-01');

-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` int UNSIGNED NOT NULL,
  `no_pendaftaran` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nomor_antrian` int UNSIGNED DEFAULT NULL,
  `status` enum('menunggu','dipanggil','terlewat','selesai','batal') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'menunggu',
  `prioritas` tinyint(1) NOT NULL DEFAULT '0',
  `no_rm` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nik` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kunjungan_id` int UNSIGNED DEFAULT NULL,
  `nama_pasien` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'L',
  `kode_poliklinik` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_poliklinik` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `catatan_pemeriksaan` text COLLATE utf8mb4_general_ci,
  `dokter_pemeriksa` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_pendaftaran` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `no_pendaftaran`, `nomor_antrian`, `status`, `prioritas`, `no_rm`, `nik`, `kunjungan_id`, `nama_pasien`, `tanggal_lahir`, `alamat`, `jenis_kelamin`, `kode_poliklinik`, `nama_poliklinik`, `catatan_pemeriksaan`, `dokter_pemeriksa`, `tanggal_pendaftaran`, `created_at`, `updated_at`) VALUES
(1, 'REG-20261201090001', 1, 'dipanggil', 0, 'RM-00001', '3171010101900001', 2, 'Andi Pratama', '1990-01-01', 'Jl. Contoh No. 1, Jakarta Timur', 'L', 'POL-001', 'Poli Umum', NULL, NULL, '2026-12-01 09:00:00', '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(2, 'REG-20261201090002', 1, 'menunggu', 1, 'RM-00002', '3171010202920002', 7, 'Siti Rahma', '1992-02-02', 'Jl. Contoh No. 2, Jakarta Timur', 'P', 'POL-002', 'Poli Gigi', NULL, NULL, '2026-12-01 09:05:00', '2026-12-01 09:05:00', '2026-12-01 09:05:00'),
(3, 'REG-20261201090003', 1, 'selesai', 0, 'RM-00003', '3171010303930003', 8, 'Budi Hartono', '1993-03-03', 'Jl. Contoh No. 3, Jakarta Timur', 'L', 'POL-003', 'Poli Anak', 'Diagnosa: ISPA ringan. Tindakan: pemeriksaan umum, resep obat batuk.', 'dr. Sari Wijaya', '2026-12-01 09:10:00', '2026-12-01 09:10:00', '2026-12-01 09:10:00'),
(4, 'REG-20261120090001', 1, 'selesai', 0, 'RM-00001', '3171010101900001', 1, 'Andi Pratama', '1990-01-01', 'Jl. Contoh No. 1, Jakarta Timur', 'L', 'POL-001', 'Poli Umum', 'Diagnosa: batuk ringan. Tindakan: pemeriksaan umum, resep obat batuk.', 'dr. Ahmad Hidayat', '2026-11-20 09:00:00', '2026-11-20 09:00:00', '2026-11-20 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `poliklinik`
--

CREATE TABLE `poliklinik` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `durasi_rata_rata` int NOT NULL DEFAULT '15',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poliklinik`
--

INSERT INTO `poliklinik` (`id`, `kode`, `nama`, `durasi_rata_rata`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'POL-001', 'Poli Umum', 15, 1, '2026-12-02 00:00:00', '2026-12-02 00:00:00'),
(2, 'POL-002', 'Poli Gigi', 20, 1, '2026-12-02 00:00:00', '2026-12-02 00:00:00'),
(3, 'POL-003', 'Poli Anak', 15, 1, '2026-12-02 00:00:00', '2026-12-02 00:00:00');

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id` int UNSIGNED NOT NULL,
  `kode_dokter` varchar(20) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialisasi` varchar(100) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id`, `kode_dokter`, `nama_dokter`, `spesialisasi`, `no_telepon`, `alamat`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'DOK-001', 'dr. Ahmad Hidayat', 'Dokter Umum', '0812-3456-7890', 'Jl. Contoh No. 1, Jakarta Timur', 1, '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(2, 'DOK-002', 'drg. Maya Kusuma', 'Dokter Gigi', '0812-3456-7891', 'Jl. Contoh No. 2, Jakarta Timur', 1, '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(3, 'DOK-003', 'dr. Sari Wijaya', 'Dokter Anak', '0812-3456-7892', 'Jl. Contoh No. 3, Jakarta Timur', 1, '2026-12-01 09:00:00', '2026-12-01 09:00:00'),
(4, 'DOK-004', 'dr. Budi Santoso', 'Dokter Umum', '0812-3456-7893', 'Jl. Contoh No. 4, Jakarta Timur', 1, '2026-12-01 09:00:00', '2026-12-01 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--
-- Akun admin TIDAK disertakan di dump ini; dibuat oleh AdminSeeder
-- (php spark db:seed AdminSeeder) agar password tersimpan sebagai hash.

CREATE TABLE `admins` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  ADD KEY `idx_pendaftaran_antrian` (`kode_poliklinik`, `tanggal_pendaftaran`),
  ADD KEY `idx_pendaftaran_nik` (`nik`);

--
-- Indexes for table `poliklinik`
--
ALTER TABLE `poliklinik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `poliklinik`
--
ALTER TABLE `poliklinik`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Constraints for dumped tables
--

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
