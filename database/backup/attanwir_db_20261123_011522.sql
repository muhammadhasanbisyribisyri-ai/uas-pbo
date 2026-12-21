-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: attanwir_db
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anggota`
--

DROP TABLE IF EXISTS `anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggota` (
  `id_anggota` int unsigned NOT NULL AUTO_INCREMENT,
  `kode_anggota` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_anggota` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_bergabung` date NOT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_anggota`),
  UNIQUE KEY `uk_anggota_kode` (`kode_anggota`),
  KEY `idx_anggota_nama` (`nama_anggota`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggota`
--

LOCK TABLES `anggota` WRITE;
/*!40000 ALTER TABLE `anggota` DISABLE KEYS */;
INSERT INTO `anggota` VALUES (1,'AGT-0001','Ahmad Fauzi (dummy)','L','Jl. Mawar No. 1, Contoh Kota','081200000001','2025-01-10','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(2,'AGT-0002','Siti Aisyah (dummy)','P','Jl. Melati No. 2, Contoh Kota','081200000002','2025-01-15','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(3,'AGT-0003','Muhammad Rizki (dummy)','L','Jl. Kenanga No. 3, Contoh Kota','081200000003','2025-02-01','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(4,'AGT-0004','Fatimah Zahra (dummy)','P','Jl. Anggrek No. 4, Contoh Kota','081200000004','2025-02-20','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(5,'AGT-0005','Abdullah Hakim (dummy)','L','Jl. Dahlia No. 5, Contoh Kota','081200000005','2025-03-05','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(6,'AGT-0006','Khadijah Nur (dummy)','P','Jl. Flamboyan No. 6, Contoh Kota','081200000006','2025-03-18','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(7,'AGT-0007','Yusuf Maulana (dummy)','L','Jl. Cempaka No. 7, Contoh Kota','081200000007','2025-04-02','nonaktif','2026-11-21 06:08:27','2026-11-21 06:08:27'),(8,'AGT-0008','Maryam Salsabila (dummy)','P','Jl. Teratai No. 8, Contoh Kota','081200000008','2025-04-22','aktif','2026-11-21 06:08:27','2026-11-21 06:08:27');
/*!40000 ALTER TABLE `anggota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `angsuran`
--

DROP TABLE IF EXISTS `angsuran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `angsuran` (
  `id_angsuran` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pembiayaan` int unsigned NOT NULL,
  `id_user` int unsigned DEFAULT NULL,
  `angsuran_ke` smallint unsigned NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `nominal_bayar` decimal(15,2) NOT NULL,
  `sisa_kewajiban` decimal(15,2) NOT NULL,
  `status` enum('belum_lunas','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_lunas',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_angsuran`),
  UNIQUE KEY `uk_angsuran_ke` (`id_pembiayaan`,`angsuran_ke`),
  KEY `fk_angsuran_user` (`id_user`),
  CONSTRAINT `fk_angsuran_pembiayaan` FOREIGN KEY (`id_pembiayaan`) REFERENCES `pembiayaan` (`id_pembiayaan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_angsuran_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `angsuran_chk_1` CHECK ((`nominal_bayar` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `angsuran`
--

LOCK TABLES `angsuran` WRITE;
/*!40000 ALTER TABLE `angsuran` DISABLE KEYS */;
INSERT INTO `angsuran` VALUES (1,1,2,1,'2025-04-03',700000.00,4900000.00,'belum_lunas','2026-11-21 06:08:27'),(2,1,2,2,'2025-05-03',700000.00,4200000.00,'belum_lunas','2026-11-21 06:08:27'),(3,1,2,3,'2025-06-03',700000.00,3500000.00,'belum_lunas','2026-11-21 06:08:27'),(4,2,2,1,'2025-03-03',560000.00,2800000.00,'belum_lunas','2026-11-21 06:08:27'),(5,2,2,2,'2025-04-03',560000.00,2240000.00,'belum_lunas','2026-11-21 06:08:27'),(6,2,2,3,'2025-05-03',560000.00,1680000.00,'belum_lunas','2026-11-21 06:08:27'),(7,2,2,4,'2025-06-03',560000.00,1120000.00,'belum_lunas','2026-11-21 06:08:27'),(8,2,2,5,'2025-07-03',560000.00,560000.00,'belum_lunas','2026-11-21 06:08:27'),(9,2,2,6,'2025-08-03',560000.00,0.00,'lunas','2026-11-21 06:08:27');
/*!40000 ALTER TABLE `angsuran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id_log` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned DEFAULT NULL,
  `aksi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tabel` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_record` int unsigned DEFAULT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `idx_audit_waktu` (`created_at`),
  KEY `fk_audit_user` (`id_user`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,'LOGIN','users',1,'Login berhasil','::1','2026-11-21 06:17:19'),(2,1,'LOGOUT','users',1,'Logout','::1','2026-11-21 07:18:54'),(3,1,'LOGIN','users',1,'Login berhasil','::1','2026-11-21 10:04:40'),(4,1,'LOGIN','users',1,'Login berhasil','::1','2026-11-22 09:41:32'),(5,1,'LOGIN','users',1,'Login berhasil','::1','2026-11-22 18:08:14');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembiayaan`
--

DROP TABLE IF EXISTS `pembiayaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembiayaan` (
  `id_pembiayaan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_anggota` int unsigned NOT NULL,
  `id_user` int unsigned DEFAULT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `jumlah_pembiayaan` decimal(15,2) NOT NULL,
  `tenor` smallint unsigned NOT NULL,
  `jenis_akad` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `margin_nominal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_kewajiban` decimal(15,2) NOT NULL,
  `nominal_angsuran` decimal(15,2) NOT NULL,
  `status` enum('menunggu','disetujui','ditolak','berjalan','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `tanggal_keputusan` date DEFAULT NULL,
  `id_user_keputusan` int unsigned DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pembiayaan`),
  KEY `idx_pembiayaan_status` (`status`),
  KEY `fk_pembiayaan_anggota` (`id_anggota`),
  KEY `fk_pembiayaan_user` (`id_user`),
  KEY `fk_pembiayaan_putus` (`id_user_keputusan`),
  CONSTRAINT `fk_pembiayaan_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pembiayaan_putus` FOREIGN KEY (`id_user_keputusan`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pembiayaan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `pembiayaan_chk_1` CHECK ((`jumlah_pembiayaan` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembiayaan`
--

LOCK TABLES `pembiayaan` WRITE;
/*!40000 ALTER TABLE `pembiayaan` DISABLE KEYS */;
INSERT INTO `pembiayaan` VALUES (1,1,2,'2025-03-01',5000000.00,8,'Murabahah',600000.00,5600000.00,700000.00,'berjalan','2025-03-03',1,NULL,'2026-11-21 06:08:27','2026-11-21 06:08:27'),(2,2,2,'2025-02-01',3000000.00,6,'Murabahah',360000.00,3360000.00,560000.00,'lunas','2025-02-03',1,NULL,'2026-11-21 06:08:27','2026-11-21 06:08:27'),(3,3,2,'2025-04-10',10000000.00,10,'Murabahah',1500000.00,11500000.00,1150000.00,'menunggu',NULL,NULL,NULL,'2026-11-21 06:08:27','2026-11-21 06:08:27'),(4,4,2,'2025-04-12',20000000.00,12,'Murabahah',3000000.00,23000000.00,1916666.67,'ditolak','2025-04-14',1,NULL,'2026-11-21 06:08:27','2026-11-21 06:08:27');
/*!40000 ALTER TABLE `pembiayaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `simpanan`
--

DROP TABLE IF EXISTS `simpanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `simpanan` (
  `id_simpanan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_anggota` int unsigned NOT NULL,
  `id_user` int unsigned DEFAULT NULL,
  `jenis_simpanan` enum('pokok','wajib','sukarela') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_simpanan`),
  KEY `idx_simpanan_tgl` (`tanggal_transaksi`),
  KEY `fk_simpanan_anggota` (`id_anggota`),
  KEY `fk_simpanan_user` (`id_user`),
  CONSTRAINT `fk_simpanan_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_simpanan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `simpanan_chk_1` CHECK ((`nominal` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `simpanan`
--

LOCK TABLES `simpanan` WRITE;
/*!40000 ALTER TABLE `simpanan` DISABLE KEYS */;
INSERT INTO `simpanan` VALUES (1,1,2,'pokok',500000.00,'2025-01-10','Simpanan pokok awal','2026-11-21 06:08:27'),(2,2,2,'pokok',500000.00,'2025-01-15','Simpanan pokok awal','2026-11-21 06:08:27'),(3,3,2,'pokok',500000.00,'2025-02-01','Simpanan pokok awal','2026-11-21 06:08:27'),(4,4,2,'pokok',500000.00,'2025-02-20','Simpanan pokok awal','2026-11-21 06:08:27'),(5,1,2,'wajib',100000.00,'2025-02-10','Simpanan wajib Februari','2026-11-21 06:08:27'),(6,1,2,'wajib',100000.00,'2025-03-10','Simpanan wajib Maret','2026-11-21 06:08:27'),(7,2,2,'wajib',100000.00,'2025-02-15','Simpanan wajib Februari','2026-11-21 06:08:27'),(8,3,2,'wajib',100000.00,'2025-03-01','Simpanan wajib Maret','2026-11-21 06:08:27'),(9,2,2,'sukarela',250000.00,'2025-03-20','Setoran sukarela','2026-11-21 06:08:27'),(10,5,2,'pokok',500000.00,'2025-03-05','Simpanan pokok awal','2026-11-21 06:08:27'),(11,6,2,'pokok',500000.00,'2025-03-18','Simpanan pokok awal','2026-11-21 06:08:27'),(12,8,1,'pokok',500000.00,'2025-04-22','Simpanan pokok awal','2026-11-21 06:08:27');
/*!40000 ALTER TABLE `simpanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petugas',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_users_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator Demo','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','aktif','2026-11-23 01:08:14','2026-11-21 06:08:27','2026-11-22 18:08:14'),(2,'Petugas Demo','petugas','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','petugas','aktif',NULL,'2026-11-21 06:08:27','2026-11-21 06:08:27');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'attanwir_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-23  1:15:22
