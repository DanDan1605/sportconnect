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
INSERT INTO `cache` VALUES ('laravel-cache-nearby_medical:court:3:r5','a:27:{i:0;a:10:{s:4:\"name\";s:15:\"Qualitas Health\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:0.78;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1056573;s:3:\"lng\";d:101.5999166;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1056573,101.5999166\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1056573,101.5999166&navigate=yes\";}i:1;a:10:{s:4:\"name\";s:11:\"Klinik Uzma\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:4:\"24/7\";s:7:\"address\";N;s:11:\"distance_km\";d:0.89;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1031187;s:3:\"lng\";d:101.5998554;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1031187,101.5998554\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1031187,101.5998554&navigate=yes\";}i:2;a:10:{s:4:\"name\";s:23:\"MB Star Dialysis Centre\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:0.94;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1026825;s:3:\"lng\";d:101.5995926;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1026825,101.5995926\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1026825,101.5995926&navigate=yes\";}i:3;a:10:{s:4:\"name\";s:13:\"Klinik Rakyat\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:1.22;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0973392;s:3:\"lng\";d:101.6112042;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0973392,101.6112042\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0973392,101.6112042&navigate=yes\";}i:4;a:10:{s:4:\"name\";s:30:\"KMI Kelana Jaya Medical Centre\";s:4:\"type\";s:8:\"hospital\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:1.27;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1084355;s:3:\"lng\";d:101.5953209;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1084355,101.5953209\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1084355,101.5953209&navigate=yes\";}i:5;a:10:{s:4:\"name\";s:14:\"Clinik Central\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.04;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.116009;s:3:\"lng\";d:101.5905078;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.116009,101.5905078\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.116009,101.5905078&navigate=yes\";}i:6;a:10:{s:4:\"name\";s:16:\"Kelinik Nasional\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:14:\"Jalan SS 9A/12\";s:11:\"distance_km\";d:2.3;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0885705;s:3:\"lng\";d:101.615454;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0885705,101.615454\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.0885705,101.615454&navigate=yes\";}i:7;a:10:{s:4:\"name\";s:16:\"Klinik Mediviron\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.33;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1114316;s:3:\"lng\";d:101.5861374;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1114316,101.5861374\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1114316,101.5861374&navigate=yes\";}i:8;a:10:{s:4:\"name\";s:14:\"Klinik Ganesan\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:13:\"Jalan SS 9A/2\";s:11:\"distance_km\";d:2.41;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0885138;s:3:\"lng\";d:101.6175194;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0885138,101.6175194\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0885138,101.6175194&navigate=yes\";}i:9;a:10:{s:4:\"name\";s:16:\"Poliklinik Mohan\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.79;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0863181;s:3:\"lng\";d:101.6205375;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0863181,101.6205375\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0863181,101.6205375&navigate=yes\";}i:10;a:10:{s:4:\"name\";s:14:\"Poliklinik Lim\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.8;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0866639;s:3:\"lng\";d:101.6212062;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0866639,101.6212062\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0866639,101.6212062&navigate=yes\";}i:11;a:10:{s:4:\"name\";s:17:\"Klinik Seri Setia\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.82;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.086633;s:3:\"lng\";d:101.6213954;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.086633,101.6213954\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.086633,101.6213954&navigate=yes\";}i:12;a:10:{s:4:\"name\";s:19:\"Klinik Dr Fernandez\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.83;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0860955;s:3:\"lng\";d:101.6207695;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0860955,101.6207695\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0860955,101.6207695&navigate=yes\";}i:13;a:10:{s:4:\"name\";s:17:\"Poliklinik Ludher\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:3.24;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1103061;s:3:\"lng\";d:101.6356824;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1103061,101.6356824\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1103061,101.6356824&navigate=yes\";}i:14;a:10:{s:4:\"name\";s:17:\"Klinik Sri Subang\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:14:\"Jalan PJS 7/22\";s:11:\"distance_km\";d:3.79;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.074268;s:3:\"lng\";d:101.6151835;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.074268,101.6151835\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.074268,101.6151835&navigate=yes\";}i:15;a:10:{s:4:\"name\";s:18:\"Poliklinik Lourdes\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:4:\"24/7\";s:7:\"address\";s:11:\"Jalan Barat\";s:11:\"distance_km\";d:3.87;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1010727;s:3:\"lng\";d:101.6410061;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1010727,101.6410061\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1010727,101.6410061&navigate=yes\";}i:16;a:10:{s:4:\"name\";s:16:\"Poliklinik Vista\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:4:\"24/7\";s:7:\"address\";s:11:\"Lorong 8/1E\";s:11:\"distance_km\";d:3.93;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1004049;s:3:\"lng\";d:101.6413744;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.1004049,101.6413744\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1004049,101.6413744&navigate=yes\";}i:17;a:10:{s:4:\"name\";s:12:\"Klinik Salim\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.35;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0828596;s:3:\"lng\";d:101.6373142;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0828596,101.6373142\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0828596,101.6373142&navigate=yes\";}i:18;a:10:{s:4:\"name\";s:25:\"A.H Lee Specialist Clinic\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.46;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0999442;s:3:\"lng\";d:101.6461884;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0999442,101.6461884\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0999442,101.6461884&navigate=yes\";}i:19;a:10:{s:4:\"name\";s:21:\"Klinik Koh Dispensary\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.47;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0999003;s:3:\"lng\";d:101.6462301;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0999003,101.6462301\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0999003,101.6462301&navigate=yes\";}i:20;a:10:{s:4:\"name\";s:27:\"Klinik Pakar Jiwa Deva Dass\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.49;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0986965;s:3:\"lng\";d:101.6461983;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0986965,101.6461983\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0986965,101.6461983&navigate=yes\";}i:21;a:10:{s:4:\"name\";s:16:\"Drs Young Newton\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.49;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0997058;s:3:\"lng\";d:101.6464128;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0997058,101.6464128\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0997058,101.6464128&navigate=yes\";}i:22;a:10:{s:4:\"name\";s:16:\"Poliklinik Dinar\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.51;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0803184;s:3:\"lng\";d:101.637045;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0803184,101.637045\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.0803184,101.637045&navigate=yes\";}i:23;a:10:{s:4:\"name\";s:11:\"Klinik Anda\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.53;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0800054;s:3:\"lng\";d:101.6370113;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0800054,101.6370113\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0800054,101.6370113&navigate=yes\";}i:24;a:10:{s:4:\"name\";s:22:\"Klinik Dr Ashraf Hamid\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:41:\"Mo-Fr 09:00-22:00; Sa 09:00-17:00; Su off\";s:7:\"address\";N;s:11:\"distance_km\";d:4.72;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0821828;s:3:\"lng\";d:101.6410233;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0821828,101.6410233\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0821828,101.6410233&navigate=yes\";}i:25;a:10:{s:4:\"name\";s:14:\"Klinik Fatimah\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.83;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.0748249;s:3:\"lng\";d:101.6355485;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.0748249,101.6355485\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.0748249,101.6355485&navigate=yes\";}i:26;a:10:{s:4:\"name\";s:13:\"Klinik Widuri\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:14:\"Jalan Medan 10\";s:11:\"distance_km\";d:4.88;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.074243;s:3:\"lng\";d:101.6355601;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1073,101.6067&destination=3.074243,101.6355601\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.074243,101.6355601&navigate=yes\";}}',1798508453),('laravel-cache-nearby_medical:court:5:r5','a:28:{i:0;a:10:{s:4:\"name\";s:40:\"Primer Cherang Clinic Kota Damansara 24H\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:16:\"Persiaran Surian\";s:11:\"distance_km\";d:0.98;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1571081;s:3:\"lng\";d:101.5713975;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1571081,101.5713975\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1571081,101.5713975&navigate=yes\";}i:1;a:10:{s:4:\"name\";s:9:\"UniKlinik\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:1.03;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1584973;s:3:\"lng\";d:101.5738741;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1584973,101.5738741\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1584973,101.5738741&navigate=yes\";}i:2;a:10:{s:4:\"name\";s:10:\"Klinik Raj\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:1.04;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1585937;s:3:\"lng\";d:101.5736809;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1585937,101.5736809\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1585937,101.5736809&navigate=yes\";}i:3;a:10:{s:4:\"name\";s:18:\"Klinik Medichealth\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:1.57;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1620763;s:3:\"lng\";d:101.5818363;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1620763,101.5818363\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1620763,101.5818363&navigate=yes\";}i:4;a:10:{s:4:\"name\";s:23:\"Signature Dental Clinic\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:43:\"Ground Floor, Jalan PJU 5/10 Dataran Sunway\";s:11:\"distance_km\";d:1.89;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1513945;s:3:\"lng\";d:101.5925402;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1513945,101.5925402\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1513945,101.5925402&navigate=yes\";}i:5;a:10:{s:4:\"name\";s:8:\"Klinik Q\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:1.94;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1544633;s:3:\"lng\";d:101.5922865;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1544633,101.5922865\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1544633,101.5922865&navigate=yes\";}i:6;a:10:{s:4:\"name\";s:20:\"Klinik San & Surgeri\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.02;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1504941;s:3:\"lng\";d:101.593717;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1504941,101.593717\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.1504941,101.593717&navigate=yes\";}i:7;a:10:{s:4:\"name\";s:10:\"TRUEclinic\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.04;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1540786;s:3:\"lng\";d:101.5933671;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1540786,101.5933671\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1540786,101.5933671&navigate=yes\";}i:8;a:10:{s:4:\"name\";s:20:\"Poliklinik Amalmedic\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.3;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1556106;s:3:\"lng\";d:101.5953216;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1556106,101.5953216\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1556106,101.5953216&navigate=yes\";}i:9;a:10:{s:4:\"name\";s:13:\"Klinik Idzham\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.3;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1556658;s:3:\"lng\";d:101.5953228;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1556658,101.5953228\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1556658,101.5953228&navigate=yes\";}i:10;a:10:{s:4:\"name\";s:11:\"Klinik Anda\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.3;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.155556;s:3:\"lng\";d:101.5953342;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.155556,101.5953342\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.155556,101.5953342&navigate=yes\";}i:11;a:10:{s:4:\"name\";s:25:\"Poliklinik Kota Damansara\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:2.45;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1592145;s:3:\"lng\";d:101.5953734;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1592145,101.5953734\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1592145,101.5953734&navigate=yes\";}i:12;a:10:{s:4:\"name\";s:31:\"Klinik Kesihatan Kota Damansara\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:3.02;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1765199;s:3:\"lng\";d:101.5755311;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1765199,101.5755311\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1765199,101.5755311&navigate=yes\";}i:13;a:10:{s:4:\"name\";s:24:\"Selcare Clinic (Skypark)\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:3.04;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1334355;s:3:\"lng\";d:101.5533197;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1334355,101.5533197\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1334355,101.5533197&navigate=yes\";}i:14;a:10:{s:4:\"name\";s:31:\"Klinik Pakar Kanak-Kanak Junina\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:3.36;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1580957;s:3:\"lng\";d:101.6045656;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1580957,101.6045656\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1580957,101.6045656&navigate=yes\";}i:15;a:10:{s:4:\"name\";s:17:\"Poliklinik Leeson\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:17:\"Mo-Fr 08:30-19:00\";s:7:\"address\";s:46:\"Jalan Bulan BN U5/BN, Bandar Pinggiran Subang,\";s:11:\"distance_km\";d:3.49;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1648086;s:3:\"lng\";d:101.5482535;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1648086,101.5482535\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1648086,101.5482535&navigate=yes\";}i:16;a:10:{s:4:\"name\";s:32:\"Klinik Alam Medic Subang Perdana\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:4:\"24/7\";s:7:\"address\";s:16:\"Jalan Dinar U3/G\";s:11:\"distance_km\";d:3.61;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1503963;s:3:\"lng\";d:101.5431101;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1503963,101.5431101\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1503963,101.5431101&navigate=yes\";}i:17;a:10:{s:4:\"name\";s:12:\"Perdana Care\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";s:13:\"Jalan PJU 8/3\";s:11:\"distance_km\";d:4;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1651501;s:3:\"lng\";d:101.6080043;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1651501,101.6080043\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1651501,101.6080043&navigate=yes\";}i:18;a:10:{s:4:\"name\";s:14:\"Clinik Central\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.07;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.116009;s:3:\"lng\";d:101.5905078;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.116009,101.5905078\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.116009,101.5905078&navigate=yes\";}i:19;a:10:{s:4:\"name\";s:26:\"Klinik Pergigian Dr. Smile\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.22;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1760035;s:3:\"lng\";d:101.5484771;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1760035,101.5484771\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1760035,101.5484771&navigate=yes\";}i:20;a:10:{s:4:\"name\";s:12:\"Klinik Utama\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.26;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1760791;s:3:\"lng\";d:101.5480562;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1760791,101.5480562\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1760791,101.5480562&navigate=yes\";}i:21;a:10:{s:4:\"name\";s:20:\"Poliklinik Rafflesia\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.31;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.176924;s:3:\"lng\";d:101.5482858;}s:15:\"google_maps_url\";s:94:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.176924,101.5482858\";s:8:\"waze_url\";s:56:\"https://waze.com/ul?ll=3.176924,101.5482858&navigate=yes\";}i:22;a:10:{s:4:\"name\";s:16:\"Klinik Mediviron\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.38;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1114316;s:3:\"lng\";d:101.5861374;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1114316,101.5861374\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1114316,101.5861374&navigate=yes\";}i:23;a:10:{s:4:\"name\";s:13:\"Klinik Syifa\'\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.4;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1760453;s:3:\"lng\";d:101.5463357;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1760453,101.5463357\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1760453,101.5463357&navigate=yes\";}i:24;a:10:{s:4:\"name\";s:16:\"Klinik Dr Arisah\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.47;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1784843;s:3:\"lng\";d:101.5478436;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1784843,101.5478436\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1784843,101.5478436&navigate=yes\";}i:25;a:10:{s:4:\"name\";s:37:\"Pusat Kesihatan Kampong Melayu Subang\";s:4:\"type\";s:8:\"hospital\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";N;s:7:\"address\";N;s:11:\"distance_km\";d:4.73;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1516563;s:3:\"lng\";d:101.5330745;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1516563,101.5330745\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1516563,101.5330745&navigate=yes\";}i:26;a:10:{s:4:\"name\";s:18:\"Klinik Damai Medik\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:34:\"Mo-Sa 08:00-22:00, Su 14:00-22:00;\";s:7:\"address\";N;s:11:\"distance_km\";d:4.74;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1862448;s:3:\"lng\";d:101.5971011;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1862448,101.5971011\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1862448,101.5971011&navigate=yes\";}i:27;a:10:{s:4:\"name\";s:28:\"Mini Child Specialist Clinic\";s:4:\"type\";s:6:\"clinic\";s:9:\"emergency\";b:0;s:5:\"phone\";N;s:13:\"opening_hours\";s:48:\"Mo-Fr 09:00-13:30,18:00-21:00; Sa,Su 09:00-13:30\";s:7:\"address\";s:13:\"Jalan SS 25/2\";s:11:\"distance_km\";d:4.98;s:11:\"coordinates\";a:2:{s:3:\"lat\";d:3.1136531;s:3:\"lng\";d:101.6026831;}s:15:\"google_maps_url\";s:95:\"https://www.google.com/maps/dir/?api=1&origin=3.1494,101.5756&destination=3.1136531,101.6026831\";s:8:\"waze_url\";s:57:\"https://waze.com/ul?ll=3.1136531,101.6026831&navigate=yes\";}}',1798508433);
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
  `certification_note` text COLLATE utf8mb4_unicode_ci,
  `certificate_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coaches_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coaches`
--

LOCK TABLES `coaches` WRITE;
/*!40000 ALTER TABLE `coaches` DISABLE KEYS */;
INSERT INTO `coaches` VALUES (1,'Coach Hafiz','coach@sportconnect.test','$2y$12$Oen42dSQcu9Kx7/Y9RqCjO8LiaOsf.qo9GDWy5DRtdJLpapFLFZO6','013-9876543','Volleyball','National',60.00,1,'This is testing bruhhh',NULL,NULL,'2026-12-12 10:13:18','2026-12-26 21:02:48'),(2,'Coach Viktor','vikkyhuh123@mava.com','$2y$12$ry393FHzHIFUdWiHRsbD0eYkh/yTn.UDp7W.NMcukKJeia0MyShDC','01987654321','Volleyball','Advanced',50.00,1,NULL,NULL,NULL,'2026-12-12 10:45:18','2026-12-12 10:55:19'),(3,'Coach Ami','amicoach@gmail.com','$2y$12$r2r4iB0C8QEbwbR.SvwvQeX6kr4kQiX9y03w.0ATdjYC0pf.Om1U.','017-6448295','Futsal','Advanced',50.00,0,'this is dummy with pictures','certificates/xJuD2ahfiiCVOOu1La5WY5gYY0Ae0C0oANYjloqi.png',NULL,'2026-12-26 21:03:33','2026-12-26 21:06:42');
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_11_100150_add_role_to_users_table',1),(5,'2026_12_11_100159_create_courts_table',1),(6,'2026_12_11_105331_create_coaches_table',1),(7,'2026_12_11_105335_create_players_table',1),(8,'2026_12_11_105341_create_sports_sessions_table',1),(9,'2026_12_12_171958_create_session_bookings_table',1),(10,'2026_12_12_181157_add_skill_tier_to_coaches_table',1),(11,'2026_12_13_114340_add_geolocation_to_courts_table',2),(12,'2026_12_13_114341_add_attended_to_session_bookings_table',2),(13,'2026_12_13_114342_create_court_bookings_table',2),(14,'2026_12_27_032407_add_certification_to_coaches_table',3),(15,'2026_12_27_032408_create_tournaments_table',3),(16,'2026_12_27_032409_create_tournament_entries_table',3);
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `session_bookings`
--

LOCK TABLES `session_bookings` WRITE;
/*!40000 ALTER TABLE `session_bookings` DISABLE KEYS */;
INSERT INTO `session_bookings` VALUES (1,1,2,NULL,'player','SC-HHHN69',25.00,'DuitNow QR','confirmed',0,'2026-12-12 10:47:57','2026-12-12 10:47:57'),(2,1,3,NULL,'player','SC-4TJOHV',25.00,'Touch \'n Go eWallet','confirmed',0,'2026-12-12 10:49:53','2026-12-12 10:49:53'),(3,2,NULL,2,'player','SC-CYYKOU',15.00,'Touch \'n Go eWallet','confirmed',0,'2026-12-12 10:51:12','2026-12-12 10:51:12'),(4,1,NULL,2,'coach','SC-EWNZQ7',25.00,'FPX Online Banking','confirmed',0,'2026-12-12 10:54:23','2026-12-12 10:54:23'),(5,1,NULL,1,'player','SC-TESJ7T',25.00,'Touch \'n Go eWallet','confirmed',0,'2026-12-12 11:11:50','2026-12-12 11:11:50'),(6,3,NULL,1,'coach','SC-7H5S7U',30.00,'FPX Online Banking','confirmed',0,'2026-12-13 03:56:54','2026-12-13 03:56:54'),(7,1,1,NULL,'player','SC-BACTJF',25.00,'FPX Online Banking','confirmed',0,'2026-12-13 03:57:23','2026-12-13 03:57:23'),(8,4,NULL,2,'coach','SC-VPDDZZ',20.00,'FPX Online Banking','confirmed',0,'2026-12-15 16:20:34','2026-12-15 16:20:34'),(9,4,NULL,1,'coach','SC-JVSYTX',20.00,'FPX Online Banking','confirmed',0,'2026-12-15 17:30:06','2026-12-15 17:30:06');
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
INSERT INTO `sessions` VALUES ('wiYX3wyA41Raf7EyUmjKSuoWJnpcaTXB401PgBO2',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQzl1czVDekIxcGxwbThCd2pLWG5XdDZ4RThnalNyMHJJQlNCeExUZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly9zcG9ydGNvbm5lY3QudGVzdC9teS1wcm9maWxlIjtzOjU6InJvdXRlIjtzOjE5OiJjbGllbnQucHJvZmlsZS5lZGl0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MzoibG9naW5fcGxheWVyXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjIwOiJwYXNzd29yZF9oYXNoX3BsYXllciI7czo2NDoiYzRlMDJlMmE5YThiOWRhYTE2MjhiYTdiOTA2YWU1ZTYxOGIxZWQxYThhMjAzN2I4YmI5ZTA5MWQxYmViMGUwYyI7fQ==',1798525945);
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sports_sessions`
--

LOCK TABLES `sports_sessions` WRITE;
/*!40000 ALTER TABLE `sports_sessions` DISABLE KEYS */;
INSERT INTO `sports_sessions` VALUES (1,1,1,'KL Intermediate Doubles Coaching & Sparring','No. 12, Jalan Maarof, Bangsar, 59000 Kuala Lumpur','Skill-Leveled','Intermediate',25.00,6,'2026-12-14 20:00:00','completed','2026-12-12 10:13:18','2026-12-15 16:10:33'),(2,3,NULL,'Weekend PJ Casual Volleyball Funplay','Lot 88, Jalan Utara, Seksyen 52, 46200 Petaling Jaya, Selangor','Funplay','Beginner',15.00,12,'2026-12-15 18:00:00','completed','2026-12-12 10:13:18','2026-12-15 16:10:33'),(3,3,1,'Friendly 3P','Lorong PJIV','Skill-Leveled','Advanced',30.00,6,'2026-12-31 19:56:00','open','2026-12-13 03:56:22','2026-12-13 03:56:22'),(4,5,2,'Open advanced men u21','3, 5, 7, Jalan Teknologi 2/1, Taman Sains Selangor, Kota Damansara, 47810 Petaling Jaya, Selangor','Skill-Leveled','Advanced',20.00,12,'2026-12-31 08:18:00','open','2026-12-15 16:19:18','2026-12-15 16:19:18');
/*!40000 ALTER TABLE `sports_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tournament_entries`
--

DROP TABLE IF EXISTS `tournament_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tournament_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tournament_id` bigint unsigned NOT NULL,
  `player_id` bigint unsigned DEFAULT NULL,
  `coach_id` bigint unsigned DEFAULT NULL,
  `booking_ref` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entry_mode` enum('solo','team') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'solo',
  `team_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_members` text COLLATE utf8mb4_unicode_ci,
  `amount_paid` decimal(8,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FPX Online Banking',
  `status` enum('confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tournament_entries_booking_ref_unique` (`booking_ref`),
  KEY `tournament_entries_tournament_id_foreign` (`tournament_id`),
  KEY `tournament_entries_player_id_foreign` (`player_id`),
  KEY `tournament_entries_coach_id_foreign` (`coach_id`),
  CONSTRAINT `tournament_entries_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tournament_entries_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tournament_entries_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tournament_entries`
--

LOCK TABLES `tournament_entries` WRITE;
/*!40000 ALTER TABLE `tournament_entries` DISABLE KEYS */;
INSERT INTO `tournament_entries` VALUES (1,1,1,NULL,'TRN-098OPY','solo',NULL,NULL,10.00,'FPX Online Banking','confirmed','2026-12-27 17:51:33','2026-12-27 17:51:33');
/*!40000 ALTER TABLE `tournament_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tournaments`
--

DROP TABLE IF EXISTS `tournaments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tournaments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `court_id` bigint unsigned NOT NULL,
  `coach_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `format` enum('Knockout','Round Robin','League') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Knockout',
  `entry_type` enum('solo','team','both') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'both',
  `skill_tier` enum('Open','Beginner','Intermediate','Advanced','National') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `entry_fee` decimal(8,2) NOT NULL,
  `prize_pool` decimal(10,2) NOT NULL DEFAULT '0.00',
  `max_entries` int unsigned NOT NULL DEFAULT '8',
  `team_size` int unsigned DEFAULT NULL,
  `tournament_date` datetime NOT NULL,
  `rules` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected','full','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_feedback` text COLLATE utf8mb4_unicode_ci,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tournaments_court_id_foreign` (`court_id`),
  KEY `tournaments_coach_id_foreign` (`coach_id`),
  KEY `tournaments_verified_by_foreign` (`verified_by`),
  CONSTRAINT `tournaments_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tournaments_court_id_foreign` FOREIGN KEY (`court_id`) REFERENCES `courts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tournaments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tournaments`
--

LOCK TABLES `tournaments` WRITE;
/*!40000 ALTER TABLE `tournaments` DISABLE KEYS */;
INSERT INTO `tournaments` VALUES (1,5,1,'tryout U21 Open','Knockout','both','Open',10.00,200.00,16,6,'2026-12-29 16:30:00','rules tryout','approved',NULL,1,'2026-12-27 17:47:02','2026-12-27 17:46:24','2026-12-27 17:47:02');
/*!40000 ALTER TABLE `tournaments` ENABLE KEYS */;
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

-- Dump completed on 2026-12-29 14:35:24
