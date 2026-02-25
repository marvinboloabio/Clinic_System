-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: clinic_system_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `activity` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_items`
--

DROP TABLE IF EXISTS `inventory_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_name` varchar(150) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `unit` varchar(50) DEFAULT NULL,
  `reorder_level` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_items`
--

LOCK TABLES `inventory_items` WRITE;
/*!40000 ALTER TABLE `inventory_items` DISABLE KEYS */;
INSERT INTO `inventory_items` VALUES (1,'brand x','supply',23,'box',10,'2026-02-15 04:49:45'),(2,'brand y','supply',27,'box',10,'2026-02-15 04:50:11');
/*!40000 ALTER TABLE `inventory_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_logs`
--

DROP TABLE IF EXISTS `inventory_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `type` enum('IN','OUT') DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `inventory_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_logs`
--

LOCK TABLES `inventory_logs` WRITE;
/*!40000 ALTER TABLE `inventory_logs` DISABLE KEYS */;
INSERT INTO `inventory_logs` VALUES (1,1,1,'IN','Restocked','2026-02-15 04:49:52'),(2,2,4,'IN','Restocked','2026-02-15 04:50:16'),(3,1,5,'IN','Restocked','2026-02-15 04:50:23'),(4,1,15,'IN','Restocked','2026-02-15 04:50:33'),(5,2,21,'IN','Restocked','2026-02-15 04:50:38'),(6,1,2,'IN','Restocked','2026-02-15 06:49:32');
/*!40000 ALTER TABLE `inventory_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `patients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_code` varchar(50) DEFAULT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `region` varchar(50) DEFAULT NULL,
  `province` varchar(50) DEFAULT NULL,
  `municipality` varchar(50) DEFAULT NULL,
  `barangay` varchar(50) DEFAULT NULL,
  `purok_sitio` varchar(100) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patients`
--

LOCK TABLES `patients` WRITE;
/*!40000 ALTER TABLE `patients` DISABLE KEYS */;
INSERT INTO `patients` VALUES (4,'P-35969','Kerrby Dizon',24,'2001-11-05','Male',NULL,NULL,NULL,NULL,NULL,NULL,'09214755466','2026-02-13 07:21:19'),(3,'P-32518','sam ple',34,'1999-12-24','Male',NULL,NULL,NULL,NULL,NULL,NULL,'09128371241','2026-02-13 07:09:45'),(5,'P-33232','kye',25,'2000-11-23','Female',NULL,NULL,NULL,NULL,NULL,NULL,'09128371241','2026-02-13 07:43:07'),(6,'P-32879','fer gramon',28,'1998-01-23','Male','Region XII','South Cotabato','Surallah','Barangay East','zone 4',NULL,'09128371241','2026-02-13 08:28:00'),(15,'P-05539','Dyna frea Dipob',25,NULL,'Female','Region XII','South Cotabato','Polomolok','Kablon','Maligaya','2000-12-10','09245687445','2026-02-15 07:45:49'),(8,'P-64003','joy albero',11,NULL,'Female','Region XII','South Cotabato','Surallah','Barangay North','zone 1','0000-00-00','09128371241','2026-02-13 13:17:04'),(9,'P-28025','ana feng',58,NULL,'Female','Region XII','South Cotabato','Santo Niño','Barangay 1','zone 1','0000-00-00','09214755466','2026-02-13 13:17:56'),(10,'P-39555','James Albert',27,NULL,'Male','Region XII','South Cotabato','Koronadal City','Zone 5','zone 1','0000-00-00','09128371241','2026-02-13 13:18:44'),(11,'P-04402','Antonio Margareto',25,NULL,'Male','Region XII','South Cotabato','Polomolok','Bulok','zone 4','0000-00-00','09128371241','2026-02-13 13:19:40'),(13,'P-76621','Mary Grace Banda',26,NULL,'Female','Region XII','South Cotabato','Tantangan','Barangay B','zone 1','0000-00-00','09128371241','2026-02-13 13:21:28'),(14,'P-47288','gga as',25,NULL,'Female','Region XII','South Cotabato','Polomolok','Kablon','freea','2001-02-01','09245687445','2026-02-15 03:44:00'),(16,'P-37313','Arnold Antonio',36,NULL,'Male','Region XII','South Cotabato','Surallah','Barangay South','Maligaya','1989-03-26','09245687445','2026-02-16 05:06:24'),(17,'P-83773','Thrissha Wow',23,NULL,'Female','Region XII','South Cotabato','Koronadal City','Zone 5','Marbel 7','2002-04-05','09457896321','2026-02-16 07:24:04');
/*!40000 ALTER TABLE `patients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `test_categories`
--

DROP TABLE IF EXISTS `test_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `test_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `test_categories`
--

LOCK TABLES `test_categories` WRITE;
/*!40000 ALTER TABLE `test_categories` DISABLE KEYS */;
INSERT INTO `test_categories` VALUES (1,'Laboratory'),(2,'X-Ray'),(3,'Drug Test');
/*!40000 ALTER TABLE `test_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tests`
--

DROP TABLE IF EXISTS `tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `test_name` varchar(150) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tests`
--

LOCK TABLES `tests` WRITE;
/*!40000 ALTER TABLE `tests` DISABLE KEYS */;
INSERT INTO `tests` VALUES (8,'CBC','Hematology',200.00,'2026-02-15 07:24:13'),(9,'CBC + PLT','Hematology',200.00,'2026-02-15 07:24:31'),(10,'HEMOGLOBIN','Hematology',50.00,'2026-02-15 07:24:46'),(11,'HEMATOCRIT','Hematology',50.00,'2026-02-15 07:25:10'),(12,'ESR','Hematology',280.00,'2026-02-15 07:25:19'),(13,'BLOOD TYPING','Hematology',100.00,'2026-02-15 07:25:36'),(14,'BHsAg/HEPATITIS B','Serology',180.00,'2026-02-15 07:26:31'),(15,'HAV/HEPATITIS A','Serology',300.00,'2026-02-15 07:31:31'),(16,'VDRL/SYPHILIS','Serology',180.00,'2026-02-15 07:31:55'),(17,'PREGNANCY TEST','Serology',200.00,'2026-02-15 07:32:14'),(18,'FASTING BLOOD SUGAR','Chemistry',120.00,'2026-02-15 07:32:51'),(19,'TOTAL CHOLESTEROL','Chemistry',160.00,'2026-02-15 07:33:11'),(20,'TRIGLYCERIDES','Chemistry',160.00,'2026-02-15 07:33:44'),(21,'CREATININE','Chemistry',160.00,'2026-02-15 07:33:59'),(22,'URIC ACID','Chemistry',160.00,'2026-02-15 07:34:13'),(23,'SGPT/ALT','Chemistry',180.00,'2026-02-15 07:34:29'),(24,'SGOT/AST','Chemistry',180.00,'2026-02-15 07:34:42'),(25,'BUN','Chemistry',200.00,'2026-02-15 07:34:55'),(26,'HBA1c','Chemistry',800.00,'2026-02-15 07:35:08'),(27,'LIPID PROFILE','Chemistry',500.00,'2026-02-15 07:35:20'),(28,'URINALYSIS','Clinical Microscopy',50.00,'2026-02-15 07:35:40'),(29,'FECALYSIS','Clinical Microscopy',50.00,'2026-02-15 07:35:55'),(30,'NEURO ONLY','Others',600.00,'2026-02-15 07:36:30'),(31,'NEURO/PSYCHO','Others',600.00,'2026-02-15 07:36:52'),(32,'CHEST X-RAY','Others',200.00,'2026-02-15 07:37:09'),(33,'DRUG TEST','Others',200.00,'2026-02-15 07:37:20');
/*!40000 ALTER TABLE `tests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaction_tests`
--

DROP TABLE IF EXISTS `transaction_tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transaction_tests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`),
  KEY `test_id` (`test_id`)
) ENGINE=MyISAM AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaction_tests`
--

LOCK TABLES `transaction_tests` WRITE;
/*!40000 ALTER TABLE `transaction_tests` DISABLE KEYS */;
INSERT INTO `transaction_tests` VALUES (1,1,1,300.00),(2,1,2,350.00),(3,2,1,300.00),(4,2,2,350.00),(5,2,6,530.00),(6,3,6,530.00),(7,4,1,300.00),(8,5,1,300.00),(9,5,2,350.00),(10,6,1,300.00),(11,6,2,350.00),(12,7,1,300.00),(13,7,2,350.00),(14,8,6,530.00),(15,9,1,300.00),(16,9,6,530.00),(17,10,1,300.00),(18,10,2,350.00),(19,10,6,530.00),(20,11,1,300.00),(21,11,2,350.00),(22,12,1,300.00),(23,12,2,350.00),(24,12,6,530.00),(25,13,25,200.00),(26,13,21,160.00),(27,13,18,120.00),(28,13,26,800.00),(29,13,27,500.00),(30,13,24,180.00),(31,13,23,180.00),(32,13,19,160.00),(33,13,20,160.00),(34,13,22,160.00),(35,13,29,50.00),(36,13,28,50.00),(37,13,13,100.00),(38,13,8,200.00),(39,13,9,200.00),(40,13,12,280.00),(41,13,11,50.00),(42,13,10,50.00),(43,13,32,200.00),(44,13,33,200.00),(45,13,30,600.00),(46,13,31,600.00),(47,13,14,180.00),(48,13,15,300.00),(49,13,17,200.00),(50,13,16,180.00),(51,14,29,50.00),(52,14,28,50.00),(53,14,33,200.00),(54,15,29,50.00),(55,15,28,50.00),(56,15,14,180.00),(57,15,15,300.00);
/*!40000 ALTER TABLE `transaction_tests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `created_by` (`created_by`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,3,650.00,3,'2026-02-13 07:09:45'),(2,4,1180.00,3,'2026-02-13 07:21:19'),(3,5,530.00,3,'2026-02-13 07:43:07'),(4,6,300.00,3,'2026-02-13 08:28:01'),(5,7,650.00,3,'2026-02-13 08:35:38'),(6,8,650.00,3,'2026-02-13 13:17:04'),(7,9,650.00,3,'2026-02-13 13:17:56'),(8,10,530.00,3,'2026-02-13 13:18:44'),(9,11,830.00,3,'2026-02-13 13:19:41'),(10,12,1180.00,3,'2026-02-13 13:20:35'),(11,13,650.00,3,'2026-02-13 13:21:28'),(12,14,1180.00,3,'2026-02-15 03:44:00'),(13,15,6060.00,3,'2026-02-15 07:45:49'),(14,16,300.00,3,'2026-02-16 05:06:24'),(15,17,580.00,4,'2026-02-16 07:24:04');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff') DEFAULT 'Staff',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (3,'kerrby','ker','$2y$10$Mni.9.4x3wcCQaukbD7eNuvGJ4.b1ob36eqwRqciwLrgSPW3lBeTq','Admin','2026-02-13 05:20:47'),(4,'danah','dan','$2y$10$vwEM8EE712VRxMStQgkr4.whA38n1O5bRDljoJJE6.9nEsKY86E8m','Staff','2026-02-13 05:21:06'),(5,'Administrator ','admin','$2y$10$uSZR66Sea/erz3r8blsu.OCpMDPP/OGq3nx/g.Kd.aWSOwkG76PkS','Admin','2026-02-16 08:52:15');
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

-- Dump completed on 2026-02-16 16:52:44
