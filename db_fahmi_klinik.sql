/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: db_fahmi_klinik
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `arsip_harian`
--

DROP TABLE IF EXISTS `arsip_harian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `arsip_harian` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `total_pendaftaran` int(11) NOT NULL DEFAULT 0,
  `selesai` int(11) NOT NULL DEFAULT 0,
  `dibatalkan` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `arsip_harian`
--

LOCK TABLES `arsip_harian` WRITE;
/*!40000 ALTER TABLE `arsip_harian` DISABLE KEYS */;
/*!40000 ALTER TABLE `arsip_harian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(30) NOT NULL,
  `nama_pasien` varchar(255) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `no_rm` varchar(50) DEFAULT NULL,
  `tanggal_booking` date NOT NULL,
  `kode_poliklinik` varchar(50) NOT NULL,
  `nama_poliklinik` varchar(100) NOT NULL,
  `jam` time DEFAULT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `jenis_kelamin` varchar(1) NOT NULL DEFAULT 'L',
  `keluhan` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('terjadwal','check-in','batal') NOT NULL DEFAULT 'terjadwal',
  `pendaftaran_id` int(11) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_booking` (`kode_booking`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES
(1,'BKG-20261208-001','Siti Rahma','3171010202920002','RM-00002','2026-12-08','POL-002','Poli Gigi','10:00:00','1992-02-02','Jl. Contoh No. 2, Jakarta Timur','P','Sakit gigi sejak kemarin','0812-3456-7891','terjadwal',NULL,'2026-12-08 04:18:45','2026-12-08 04:18:45');
/*!40000 ALTER TABLE `booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokter`
--

DROP TABLE IF EXISTS `dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokter` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_dokter` varchar(20) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialisasi` varchar(100) NOT NULL,
  `kode_poliklinik` varchar(20) DEFAULT NULL,
  `ruangan` varchar(50) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_dokter` (`kode_dokter`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokter`
--

LOCK TABLES `dokter` WRITE;
/*!40000 ALTER TABLE `dokter` DISABLE KEYS */;
INSERT INTO `dokter` VALUES
(1,'DOK-001','dr. Ahmad Hidayat','Dokter Umum','POL-001','Ruang Melati','0812-3456-7890','Jl. Contoh No. 1, Jakarta Timur',1,'2026-12-01 09:00:00','2026-12-01 09:00:00'),
(2,'DOK-002','drg. Maya Kusuma','Dokter Gigi','POL-002','Ruang Mawar','0812-3456-7891','Jl. Contoh No. 2, Jakarta Timur',1,'2026-12-01 09:00:00','2026-12-01 09:00:00'),
(3,'DOK-003','dr. Sari Wijaya','Dokter Anak','POL-003','Ruang Anggrek','0812-3456-7892','Jl. Contoh No. 3, Jakarta Timur',1,'2026-12-01 09:00:00','2026-12-01 09:00:00'),
(4,'DOK-004','dr. Budi Santoso','Dokter Umum','POL-001','Ruang Dahlia','0812-3456-7893','Jl. Contoh No. 4, Jakarta Timur',1,'2026-12-01 09:00:00','2026-12-01 09:00:00'),
(5,'DOK-005','dr. Rina Marlina','Dokter Umum','POL-001','Ruang Kenanga','0812-3456-7894','Jl. Contoh No. 5, Jakarta Timur',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(6,'DOK-006','drg. Andi Firmansyah','Dokter Gigi','POL-002','Ruang Asoka','0812-3456-7895','Jl. Contoh No. 6, Jakarta Timur',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(7,'DOK-007','dr. Dewi Anggraini','Dokter Anak','POL-003','Ruang Flamboyan','0812-3456-7896','Jl. Contoh No. 7, Jakarta Timur',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(8,'DOK-008','dr. Eko Prasetyo','Dokter Umum','POL-001','Ruang Teratai','0812-3456-7897','Jl. Contoh No. 8, Jakarta Timur',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(9,'DOK-009','drg. Sinta Puspita','Dokter Gigi','POL-002','Ruang Kamboja','0812-3456-7898','Jl. Contoh No. 9, Jakarta Timur',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(10,'DOK-010','dr. Fajar Nugroho','Dokter Anak','POL-003','Ruang Alamanda','0812-3456-7899','Jl. Contoh No. 10, Jakarta Timur',1,'2026-12-08 06:25:42','2026-12-08 06:25:42');
/*!40000 ALTER TABLE `dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokter_akun`
--

DROP TABLE IF EXISTS `dokter_akun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokter_akun` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `dokter_id` int(11) unsigned NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dokter_id` (`dokter_id`),
  UNIQUE KEY `username` (`username`),
  CONSTRAINT `dokter_akun_dokter_id_foreign` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokter_akun`
--

LOCK TABLES `dokter_akun` WRITE;
/*!40000 ALTER TABLE `dokter_akun` DISABLE KEYS */;
INSERT INTO `dokter_akun` VALUES
(1,1,'ahmad','$2y$10$j0UiLgb0b3z9y7BcKlxs3uruQu69RLGq4uxB9vcxlcP77N4fVtssO',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(2,2,'maya','$2y$10$sX4YE0Ecaes56asOdC1ONOahQwa53sGJrdOF3KcsRM/5ubBRywZAq',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(3,3,'sari','$2y$10$I50ayjgd3jkRB5iSnrKlKuQFHjJZzNHMrz9/PFg4juAzbb8yIGCfa',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(4,4,'budi','$2y$10$1ltUuALk45bjyrMOV1yaMOkzke3mHZU9n2w2zOEMxK2TZ2kUOdqKy',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(5,5,'rina','$2y$10$HpEWRQS5RFMT50s8ZYkJquq7k3DITIqxbrVaT2Tgl/bFOBAq9Tt6S',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(6,6,'andi','$2y$10$V2rSrkCiZ5aqJPzt75ksYeA62g1u7RyjmlKdJsPjK4hbfRLaf0dDG',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(7,7,'dewi','$2y$10$conW1cstMSv0m8kiTDCc1uRimzpMBm3dROqeyiskGvsm1xxLfmLlG',1,'2026-12-08 07:42:51','2026-12-08 07:42:51'),
(8,8,'eko','$2y$10$oYc40q4CHj/qxqCIFtrgSOU1YgXYA3UecQBRfaCW7pHjcVmT6BV/C',1,'2026-12-08 07:42:52','2026-12-08 07:42:52'),
(9,9,'sinta','$2y$10$XmaPXzDAPT/W2KyOrSxOC.mDo4WRyWyhDSZKaR4N61MQHPZ/j2gOe',1,'2026-12-08 07:42:52','2026-12-08 07:42:52'),
(10,10,'fajar','$2y$10$9vftfHARyReacEnYebmBD.1d.esLSy0311/KqvJRelOL8LK74eYGq',1,'2026-12-08 07:42:52','2026-12-08 07:42:52');
/*!40000 ALTER TABLE `dokter_akun` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_dokter`
--

DROP TABLE IF EXISTS `jadwal_dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_dokter` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `dokter_id` int(11) unsigned NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dokter_id_hari` (`dokter_id`,`hari`),
  CONSTRAINT `jadwal_dokter_dokter_id_foreign` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_dokter`
--

LOCK TABLES `jadwal_dokter` WRITE;
/*!40000 ALTER TABLE `jadwal_dokter` DISABLE KEYS */;
INSERT INTO `jadwal_dokter` VALUES
(1,1,'Senin','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(2,1,'Selasa','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(3,1,'Rabu','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(4,1,'Kamis','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(5,1,'Jumat','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(6,2,'Senin','09:00:00','15:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(7,2,'Rabu','09:00:00','15:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(8,2,'Jumat','09:00:00','15:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(9,3,'Selasa','08:00:00','12:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(10,3,'Kamis','08:00:00','12:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(11,3,'Sabtu','08:00:00','12:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(12,4,'Senin','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(13,4,'Selasa','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(14,4,'Rabu','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(15,4,'Kamis','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(16,4,'Jumat','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(17,4,'Sabtu','08:00:00','16:00:00',1,'2026-12-08 04:46:31','2026-12-08 04:46:31'),
(18,5,'Senin','08:00:00','14:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(19,5,'Rabu','08:00:00','14:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(20,5,'Jumat','08:00:00','14:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(21,6,'Selasa','09:00:00','15:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(22,6,'Kamis','09:00:00','15:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(23,6,'Sabtu','09:00:00','15:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(24,7,'Senin','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(25,7,'Selasa','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(26,7,'Rabu','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(27,7,'Kamis','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(28,7,'Jumat','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(29,7,'Sabtu','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(30,8,'Senin','13:00:00','17:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(31,8,'Selasa','13:00:00','17:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(32,8,'Rabu','13:00:00','17:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(33,8,'Kamis','13:00:00','17:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(34,8,'Jumat','13:00:00','17:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(35,9,'Senin','08:00:00','16:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(36,9,'Kamis','08:00:00','16:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(37,10,'Selasa','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(38,10,'Kamis','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42'),
(39,10,'Sabtu','08:00:00','12:00:00',1,'2026-12-08 06:25:42','2026-12-08 06:25:42');
/*!40000 ALTER TABLE `jadwal_dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-05-26-000001','App\\Database\\Migrations\\CreatePasienTable','default','App',1779776013,1),
(3,'2026-07-22-035754','App\\Database\\Migrations\\CreatePendaftaranTable','default','App',1784692715,3),
(4,'2026-12-01-000001','App\\Database\\Migrations\\CreateAdminsTable','default','App',1764595200,4),
(5,'2026-12-01-000002','App\\Database\\Migrations\\AddAntrianToPendaftaran','default','App',1764595200,5),
(6,'2026-12-02-000001','App\\Database\\Migrations\\HubungkanAlurPendaftaran','default','App',1764681600,6),
(7,'2026-12-02-000002','App\\Database\\Migrations\\AddDokterPemeriksaToPendaftaran','default','App',1764700800,7),
(8,'2026-12-08-000001','App\\Database\\Migrations\\DropPasienAkunTable','default','App',1796703522,8),
(9,'2026-12-08-000002','App\\Database\\Migrations\\CreateDokterTable','default','App',1796703522,8),
(10,'2026-12-08-000003','App\\Database\\Migrations\\AddPrioritasTerlewatDurasi','default','App',1796703522,8),
(12,'2026-12-08-000004','App\\Database\\Migrations\\RuangDokterBookingTutupHari','default','App',1796703656,9),
(13,'2026-12-08-000005','App\\Database\\Migrations\\HurufJadwalKios','default','App',1796705190,10),
(14,'2026-12-08-000006','App\\Database\\Migrations\\CreateDokterAkunTable','default','App',1796715770,11);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pasien`
--

DROP TABLE IF EXISTS `pasien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pasien` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_pasien` varchar(255) NOT NULL,
  `no_rm` varchar(50) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `tgl_kunjungan` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pasien`
--

LOCK TABLES `pasien` WRITE;
/*!40000 ALTER TABLE `pasien` DISABLE KEYS */;
INSERT INTO `pasien` VALUES
(1,'Andi Pratama','RM-00001','3171010101900001','2026-11-20'),
(2,'Andi Pratama','RM-00001','3171010101900001','2026-12-01'),
(3,'Siti Rahma','RM-00002','3171010202920002','2026-11-25'),
(4,'Budi Hartono','RM-00003','3171010303930003','2026-11-28'),
(5,'Dewi Lestari','RM-00004','3171010404940004','2026-12-01'),
(6,'Agus Wijaya','RM-00005','3171010505950005','2026-12-01'),
(7,'Siti Rahma','RM-00002','3171010202920002','2026-12-01'),
(8,'Budi Hartono','RM-00003','3171010303930003','2026-12-01');
/*!40000 ALTER TABLE `pasien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemeriksaan`
--

DROP TABLE IF EXISTS `pemeriksaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemeriksaan` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `pendaftaran_id` int(11) unsigned NOT NULL,
  `no_pendaftaran` varchar(50) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `soap_s` text DEFAULT NULL,
  `soap_o` text DEFAULT NULL,
  `soap_a` varchar(255) NOT NULL,
  `soap_p` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pendaftaran_id` (`pendaftaran_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan`
--

LOCK TABLES `pemeriksaan` WRITE;
/*!40000 ALTER TABLE `pemeriksaan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemeriksaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pendaftaran`
--

DROP TABLE IF EXISTS `pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendaftaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(50) NOT NULL,
  `nomor_antrian` int(10) unsigned DEFAULT NULL,
  `status` enum('menunggu','dipanggil','diperiksa','terlewat','selesai','batal') NOT NULL DEFAULT 'menunggu',
  `prioritas` tinyint(1) NOT NULL DEFAULT 0,
  `no_rm` varchar(50) NOT NULL,
  `nik` varchar(50) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alergi` varchar(255) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `kunjungan_id` int(10) unsigned DEFAULT NULL,
  `nama_pasien` varchar(255) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'L',
  `kode_poliklinik` varchar(50) NOT NULL,
  `nama_poliklinik` varchar(100) NOT NULL,
  `catatan_pemeriksaan` text DEFAULT NULL,
  `dokter_pemeriksa` varchar(100) DEFAULT NULL,
  `tanggal_pendaftaran` datetime NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`),
  KEY `idx_pendaftaran_antrian` (`kode_poliklinik`,`tanggal_pendaftaran`),
  KEY `idx_pendaftaran_nik` (`nik`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendaftaran`
--

LOCK TABLES `pendaftaran` WRITE;
/*!40000 ALTER TABLE `pendaftaran` DISABLE KEYS */;
INSERT INTO `pendaftaran` VALUES
(1,'REG-20261201090001',1,'dipanggil',0,'RM-00001','3171010101900001',NULL,NULL,NULL,2,'Andi Pratama','1990-01-01','Jl. Contoh No. 1, Jakarta Timur','L','POL-001','Poli Umum',NULL,NULL,'2026-12-01 09:00:00','2026-12-01 09:00:00','2026-12-01 09:00:00'),
(2,'REG-20261201090002',1,'menunggu',1,'RM-00002','3171010202920002',NULL,NULL,NULL,7,'Siti Rahma','1992-02-02','Jl. Contoh No. 2, Jakarta Timur','P','POL-002','Poli Gigi',NULL,NULL,'2026-12-01 09:05:00','2026-12-01 09:05:00','2026-12-01 09:05:00'),
(3,'REG-20261201090003',1,'selesai',0,'RM-00003','3171010303930003',NULL,NULL,NULL,8,'Budi Hartono','1993-03-03','Jl. Contoh No. 3, Jakarta Timur','L','POL-003','Poli Anak','Diagnosa: ISPA ringan. Tindakan: pemeriksaan umum, resep obat batuk.','dr. Sari Wijaya','2026-12-01 09:10:00','2026-12-01 09:10:00','2026-12-01 09:10:00'),
(4,'REG-20261120090001',1,'selesai',0,'RM-00001','3171010101900001',NULL,NULL,NULL,1,'Andi Pratama','1990-01-01','Jl. Contoh No. 1, Jakarta Timur','L','POL-001','Poli Umum','Diagnosa: batuk ringan. Tindakan: pemeriksaan umum, resep obat batuk.','dr. Ahmad Hidayat','2026-11-20 09:00:00','2026-11-20 09:00:00','2026-11-20 09:00:00');
/*!40000 ALTER TABLE `pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `poliklinik`
--

DROP TABLE IF EXISTS `poliklinik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `poliklinik` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `huruf` char(1) DEFAULT NULL,
  `durasi_rata_rata` int(11) NOT NULL DEFAULT 15,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`),
  UNIQUE KEY `huruf` (`huruf`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `poliklinik`
--

LOCK TABLES `poliklinik` WRITE;
/*!40000 ALTER TABLE `poliklinik` DISABLE KEYS */;
INSERT INTO `poliklinik` VALUES
(1,'POL-001','Poli Umum','A',15,1,'2026-12-02 00:00:00','2026-12-02 00:00:00'),
(2,'POL-002','Poli Gigi','B',20,1,'2026-12-02 00:00:00','2026-12-02 00:00:00'),
(3,'POL-003','Poli Anak','C',15,1,'2026-12-02 00:00:00','2026-12-02 00:00:00');
/*!40000 ALTER TABLE `poliklinik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_fahmi_klinik'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08  7:42:55
