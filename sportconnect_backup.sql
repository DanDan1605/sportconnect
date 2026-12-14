-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: sportconnect
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coaches`
--

DROP TABLE IF EXISTS `coaches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coaches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sport_specialty` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `skill_tier` enum('Beginner','Intermediate','Advanced','National') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Advanced',
  `coaching_rate` decimal(8,2) NOT NULL DEFAULT '50.00',
  `is_verified` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coaches_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coaches`
--

LOCK TABLES `coaches` WRITE;
/*!40000 ALTER TABLE `coaches` DISABLE KEYS */;
INSERT INTO `coaches` VALUES (1,'Coach Hafiz','coach@sportconnect.test','$2y$12$Oen42dSQcu9Kx7/Y9RqCjO8LiaOsf.qo9GDWy5DRtdJLpapFLFZO6','013-9876543','Badminton','National',60.00,0,NULL,'2026-12-12 10:13:18','2026-12-13 04:07:12'),(2,'Coach Viktor','vikkyhuh123@mava.com','$2y$12$ry393FHzHIFUdWiHRsbD0eYkh/yTn.UDp7W.NMcukKJeia0MyShDC','01987654321','Volleyball','Advanced',50.00,1,NULL,'2026-12-12 10:45:18','2026-12-12 10:55:19');
/*!40000 ALTER TABLE `coaches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `court_bookings`
--

DROP TABLE IF EXISTS `court_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `court_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `court_id` bigint unsigned NOT NULL,
  `player_id` bigint unsigned DEFAULT NULL,
  `coach_id` bigint unsigned DEFAULT NULL,
  `booking_ref` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_hours` int unsigned NOT NULL DEFAULT '1',
  `total_price` decimal(8,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FPX Online Banking',
  `status` enum('confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `court_bookings_booking_ref_unique` (`booking_ref`),
  KEY `court_bookings_court_id_foreign` (`court_id`),
  KEY `court_bookings_player_id_foreign` (`player_id`),
  KEY `court_bookings_coach_id_foreign` (`coach_id`),
  CONSTRAINT `court_bookings_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `court_bookings_court_id_foreign` FOREIGN KEY (`court_id`) REFERENCES `courts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `court_bookings_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `court_bookings`
--

LOCK TABLES `court_bookings` WRITE;
/*!40000 ALTER TABLE `court_bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `court_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courts`
--

DROP TABLE IF EXISTS `courts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `courts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sport_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` enum('Kuala Lumpur','Selangor') COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `hourly_rate` decimal(8,2) NOT NULL,
  `status` enum('available','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courts`
--

LOCK TABLES `courts` WRITE;
/*!40000 ALTER TABLE `courts` DISABLE KEYS */;
INSERT INTO `courts` VALUES (1,'Arena Badminton Bangsar (Court A)','Badminton','Kuala Lumpur','Bangsar',NULL,NULL,NULL,35.00,'available','2026-12-12 10:13:18','2026-12-12 10:13:18'),(2,'Cheras Smash Hub (Court 2)','Badminton','Kuala Lumpur','Cheras',NULL,NULL,NULL,28.00,'available','2026-12-12 10:13:18','2026-12-12 10:13:18'),(3,'PJ Indoor Volleyball Arena','Volleyball','Selangor','Petaling Jaya',NULL,NULL,NULL,55.00,'available','2026-12-12 10:13:18','2026-12-12 10:13:18'),(4,'Shah Alam Futsal Complex (Pitch 1)','Futsal','Selangor','Shah Alam',NULL,NULL,NULL,80.00,'available','2026-12-12 10:13:18','2026-12-12 10:13:18'),(5,'Sri KDU International School Kota Damanasara','Volleyball','Selangor','Kota Damansara','3, 5, 7, Jalan Teknologi 2/1, Taman Sains Selangor, Kota Damansara, 47810 Petaling Jaya, Selangor',3.1494000,101.5756000,120.00,'available','2026-12-13 04:03:19','2026-12-13 04:03:19');
/*!40000 ALTER TABLE `courts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_11_100150_add_role_to_users_table',1),(5,'2026_12_11_100159_create_courts_table',1),(6,'2026_12_11_105331_create_coaches_table',1),(7,'2026_12_11_105335_create_players_table',1),(8,'2026_12_11_105341_create_sports_sessions_table',1),(9,'2026_12_12_171958_create_session_bookings_table',1),(10,'2026_12_12_181157_add_skill_tier_to_coaches_table',1),(11,'2026_12_13_114340_add_geolocation_to_courts_table',2),(12,'2026_12_13_114341_add_attended_to_session_bookings_table',2),(13,'2026_12_13_114342_create_court_bookings_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `players`
--

DROP TABLE IF EXISTS `players`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `players` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skill_tier` enum('Beginner','Intermediate','Advanced','National') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Beginner',
  `preferred_sport` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `players_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `players`
--

LOCK TABLES `players` WRITE;
/*!40000 ALTER TABLE `players` DISABLE KEYS */;
INSERT INTO `players` VALUES (1,'Aiman Player','player@sportconnect.test','$2y$12$XLM9jQMd/aPkoRInr/75XulUbtH32EOGHjwyVenGuEOGJ.PWu0dC2','017-5551234','Intermediate','Badminton',NULL,'2026-12-12 10:13:18','2026-12-12 10:13:18'),(2,'Moni Nikolov','monimoni123@gmail.com','$2y$12$mkJ1D5XgsDj5nTMIpbx4oenI13DpSMw38M2qShLZr.7Y6DLcXFrA2','0122931130','National','Volleyball',NULL,'2026-12-12 10:47:26','2026-12-12 10:57:15'),(3,'Adam Danial','danialdanialadam0@gmail.com','$2y$12$ds5gXT1VDPsoOpptmV5/GuC9aRW5G27JfH/OmJj5wd2QyYjBRxGBK','0195675485','Intermediate','Volleyball',NULL,'2026-12-12 10:49:34','2026-12-12 10:49:34');
/*!40000 ALTER TABLE `players` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `session_bookings`
--

DROP TABLE IF EXISTS `session_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `session_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sports_session_id` bigint unsigned NOT NULL,
  `player_id` bigint unsigned DEFAULT NULL,
  `coach_id` bigint unsigned DEFAULT NULL,
  `joined_as` enum('player','coach') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'player',
  `booking_ref` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount_paid` decimal(8,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FPX Online Banking',
  `status` enum('confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `attended` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_bookings_booking_ref_unique` (`booking_ref`),
  KEY `session_bookings_sports_session_id_foreign` (`sports_session_id`),
  KEY `session_bookings_player_id_foreign` (`player_id`),
  KEY `session_bookings_coach_id_foreign` (`coach_id`),
  CONSTRAINT `session_bookings_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `session_bookings_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE,
  CONSTRAINT `session_bookings_sports_session_id_foreign` FOREIGN KEY (`sports_session_id`) REFERENCES `sports_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `session_bookings`
--

LOCK TABLES `session_bookings` WRITE;
/*!40000 ALTER TABLE `session_bookings` DISABLE KEYS */;
INSERT INTO `session_bookings` VALUES (1,1,2,NULL,'player','SC-HHHN69',25.00,'DuitNow QR','confirmed',0,'2026-12-12 10:47:57','2026-12-12 10:47:57'),(2,1,3,NULL,'player','SC-4TJOHV',25.00,'Touch \'n Go eWallet','confirmed',0,'2026-12-12 10:49:53','2026-12-12 10:49:53'),(3,2,NULL,2,'player','SC-CYYKOU',15.00,'Touch \'n Go eWallet','confirmed',0,'2026-12-12 10:51:12','2026-12-12 10:51:12'),(4,1,NULL,2,'coach','SC-EWNZQ7',25.00,'FPX Online Banking','confirmed',0,'2026-12-12 10:54:23','2026-12-12 10:54:23'),(5,1,NULL,1,'player','SC-TESJ7T',25.00,'Touch \'n Go eWallet','confirmed',0,'2026-12-12 11:11:50','2026-12-12 11:11:50'),(6,3,NULL,1,'coach','SC-7H5S7U',30.00,'FPX Online Banking','confirmed',0,'2026-12-13 03:56:54','2026-12-13 03:56:54'),(7,1,1,NULL,'player','SC-BACTJF',25.00,'FPX Online Banking','confirmed',0,'2026-12-13 03:57:23','2026-12-13 03:57:23');
/*!40000 ALTER TABLE `session_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('TaaDKN6DuFzaMo1SkM5V9njOLyAkqVgTFNP9YMNm',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo4OntzOjY6Il90b2tlbiI7czo0MDoibDh3Z05WN3NDTzBOTFI3RTl4TGE4cmFqV25iTkZDY2RWV3F6bkJDWSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly9zcG9ydGNvbm5lY3QudGVzdC9hZG1pbi91c2VycyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4udXNlcnMuaW5kZXgiO31zOjE5OiJwYXNzd29yZF9oYXNoX2NvYWNoIjtzOjY0OiI2MzdjNTA0MGQ4YWIwNDg0MTUwMzAwMGU4ZTY2MjNhYjU2MzgyZTYzYjQwODcwMGEyN2U5YWQ3NjJkN2RiNmFiIjtzOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjMyOiJodHRwOi8vc3BvcnRjb25uZWN0LnRlc3QvZXhwbG9yZSI7fXM6MjA6InBhc3N3b3JkX2hhc2hfcGxheWVyIjtzOjY0OiJjNGUwMmUyYTlhOGI5ZGFhMTYyOGJhN2I5MDZhZTVlNjE4YjFlZDFhOGEyMDM3YjhiYjllMDkxZDFiZWIwZTBjIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI5MjVjZWRjM2UxNjk1NThlZWRlYjJkZTc0OTAxMzc0ZWQ0MzUzMWY3NDRmYjRhNTQ3ZjZmOGI0NTcyNzg2ZDBhIjt9',1797163633),('U0mn7XpzvzCszyFqN0TYcxHg0LcIHtDxPsDRIcXo',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiajZGTTNRUW11dzRreWFKdjBsdmtjTnFJMk1TclRIb3FxTEdXVmFpWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9zcG9ydGNvbm5lY3QudGVzdC9hZG1pbi9jb3VydHMiO3M6NToicm91dGUiO3M6MTg6ImFkbWluLmNvdXJ0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjkyNWNlZGMzZTE2OTU1OGVlZGViMmRlNzQ5MDEzNzRlZDQzNTMxZjc0NGZiNGE1NDdmNmY4YjQ1NzI3ODZkMGEiO30=',1797207268);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sports_sessions`
--

DROP TABLE IF EXISTS `sports_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sports_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `court_id` bigint unsigned NOT NULL,
  `coach_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mode` enum('Funplay','Skill-Leveled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Funplay',
  `skill_tier` enum('Beginner','Intermediate','Advanced','National') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Beginner',
  `price_per_slot` decimal(8,2) NOT NULL,
  `max_players` int unsigned NOT NULL DEFAULT '8',
  `session_date` datetime NOT NULL,
  `status` enum('open','full','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sports_sessions_court_id_foreign` (`court_id`),
  KEY `sports_sessions_coach_id_foreign` (`coach_id`),
  CONSTRAINT `sports_sessions_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sports_sessions_court_id_foreign` FOREIGN KEY (`court_id`) REFERENCES `courts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sports_sessions`
--

LOCK TABLES `sports_sessions` WRITE;
/*!40000 ALTER TABLE `sports_sessions` DISABLE KEYS */;
INSERT INTO `sports_sessions` VALUES (1,1,1,'KL Intermediate Doubles Coaching & Sparring','No. 12, Jalan Maarof, Bangsar, 59000 Kuala Lumpur','Skill-Leveled','Intermediate',25.00,6,'2026-12-14 20:00:00','open','2026-12-12 10:13:18','2026-12-12 10:13:18'),(2,3,NULL,'Weekend PJ Casual Volleyball Funplay','Lot 88, Jalan Utara, Seksyen 52, 46200 Petaling Jaya, Selangor','Funplay','Beginner',15.00,12,'2026-12-15 18:00:00','open','2026-12-12 10:13:18','2026-12-12 10:13:18'),(3,3,1,'Friendly 3P','Lorong PJIV','Skill-Leveled','Advanced',30.00,6,'2026-12-31 19:56:00','open','2026-12-13 03:56:22','2026-12-13 03:56:22');
/*!40000 ALTER TABLE `sports_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','coach','player') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'player',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'System Admin','admin@sportconnect.test','player',NULL,NULL,'$2y$12$9l.bcQhMMzM4lCfWLWJC..C/MCLBR.jYdyM.ZEso1.9N2zScFO102',NULL,'2026-12-12 10:13:18','2026-12-12 10:13:18');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-14 12:59:54
