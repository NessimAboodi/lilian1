USE app_database;
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: app_database
-- ------------------------------------------------------
-- Server version	11.8.3-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `avis_clients`
--

DROP TABLE IF EXISTS `avis_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `avis_clients` (
  `ID_Avis` int(11) NOT NULL AUTO_INCREMENT,
  `ID_Client` int(11) NOT NULL,
  `ID_Produit` int(11) NOT NULL,
  `Note` int(11) NOT NULL,
  `Commentaire` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID_Avis`),
  KEY `ID_Client` (`ID_Client`),
  KEY `ID_Produit` (`ID_Produit`),
  CONSTRAINT `avis_clients_ibfk_1` FOREIGN KEY (`ID_Client`) REFERENCES `clients` (`ID_Client`),
  CONSTRAINT `avis_clients_ibfk_2` FOREIGN KEY (`ID_Produit`) REFERENCES `produits` (`ID_Produit`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `avis_clients`
--

LOCK TABLES `avis_clients` WRITE;
/*!40000 ALTER TABLE `avis_clients` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `avis_clients` VALUES
(1,1,1,5,'Excellent produit, je le recommande vivement.'),
(2,2,1,4,'Bon rapport qualité-prix.'),
(3,3,2,3,'Fonctionne bien, mais un peu cher.'),
(4,1,2,4,'Très satisfait de mon achat.'),
(5,2,3,4,'Bonne qualité, je recommande.'),
(6,4,5,5,'Excellent service client !'),
(7,3,1,3,'Le produit a quelques problèmes.');
/*!40000 ALTER TABLE `avis_clients` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `ID_Categorie` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`ID_Categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `categories` VALUES
(1,'Téléphones'),
(2,'Informatique'),
(3,'Audio'),
(4,'Photographie'),
(5,'Objets connectés');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Temporary table structure for view `categories_marques`
--

DROP TABLE IF EXISTS `categories_marques`;
/*!50001 DROP VIEW IF EXISTS `categories_marques`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `categories_marques` AS SELECT
 1 AS `ID_Categorie`,
  1 AS `ID_Marque` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `ID_Client` int(11) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(50) NOT NULL,
  `Prenom` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `MotDePasse` varchar(100) NOT NULL,
  `ID_Type_Client` int(11) DEFAULT NULL,
  `DateInscription` date DEFAULT NULL,
  PRIMARY KEY (`ID_Client`),
  UNIQUE KEY `Email` (`Email`),
  KEY `ID_Type_Client` (`ID_Type_Client`),
  CONSTRAINT `clients_ibfk_1` FOREIGN KEY (`ID_Type_Client`) REFERENCES `types_clients` (`ID_Type_Client`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `clients` VALUES
(1,'Dupont','Jean','jean.dupont@email.com','motdepasse123',1,'2023-10-15'),
(2,'Martin','Marie','marie.martin@email.com','mdp456',2,'2023-10-16'),
(3,'Leroy','Sophie','sophie.leroy@email.com','motdepasse789',1,'2023-10-17'),
(4,'Dubois','Pierre','pierre.dubois@email.com','mdp1234',2,'2023-10-18');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `commandes` (
  `ID_Commande` int(11) NOT NULL AUTO_INCREMENT,
  `ID_Client` int(11) DEFAULT NULL,
  `Date_Commande` date DEFAULT NULL,
  `Commentaire_Commande` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ID_Commande`),
  KEY `ID_Client` (`ID_Client`),
  CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`ID_Client`) REFERENCES `clients` (`ID_Client`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commandes`
--

LOCK TABLES `commandes` WRITE;
/*!40000 ALTER TABLE `commandes` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `commandes` VALUES
(1,1,'2023-10-01',NULL),
(2,2,'2023-10-02','commande urgente'),
(3,1,'2023-10-03',NULL),
(4,2,'2023-10-04','commande non reçue, à vérifier'),
(5,1,'2023-10-01',NULL),
(6,2,'2023-10-02',NULL),
(7,1,'2023-10-03',NULL),
(8,2,'2023-10-04',NULL);
/*!40000 ALTER TABLE `commandes` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `details_commande`
--

DROP TABLE IF EXISTS `details_commande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `details_commande` (
  `ID_Commande` int(11) NOT NULL,
  `ID_Produit` int(11) NOT NULL,
  `Quantite` int(11) DEFAULT NULL,
  `Montant` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`ID_Commande`,`ID_Produit`),
  KEY `ID_Produit` (`ID_Produit`),
  CONSTRAINT `details_commande_ibfk_1` FOREIGN KEY (`ID_Commande`) REFERENCES `commandes` (`ID_Commande`),
  CONSTRAINT `details_commande_ibfk_2` FOREIGN KEY (`ID_Produit`) REFERENCES `produits` (`ID_Produit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `details_commande`
--

LOCK TABLES `details_commande` WRITE;
/*!40000 ALTER TABLE `details_commande` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `details_commande` VALUES
(1,1,2,999.98),
(2,2,1,899.99),
(2,3,1,149.99),
(3,5,3,239.97);
/*!40000 ALTER TABLE `details_commande` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `marques_produits`
--

DROP TABLE IF EXISTS `marques_produits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `marques_produits` (
  `ID_Marque` int(11) NOT NULL AUTO_INCREMENT,
  `Nom_Marque` varchar(50) NOT NULL,
  `image` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID_Marque`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marques_produits`
--

LOCK TABLES `marques_produits` WRITE;
/*!40000 ALTER TABLE `marques_produits` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `marques_produits` VALUES
(1,'Samsung','Samsung.png'),
(2,'Apple','Apple.png'),
(3,'Sony','Sony.png'),
(4,'LG','LG.png'),
(5,'Dell','Dell.png'),
(6,'Canon','Canon.png');
/*!40000 ALTER TABLE `marques_produits` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `produits`
--

DROP TABLE IF EXISTS `produits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produits` (
  `ID_Produit` int(11) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(255) NOT NULL,
  `Prix` decimal(10,2) NOT NULL,
  `Stock` int(11) NOT NULL,
  `ID_Categorie` int(11) DEFAULT NULL,
  `ID_Marque` int(11) DEFAULT NULL,
  `Description` mediumtext DEFAULT NULL,
  `image` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID_Produit`),
  KEY `ID_Catégorie` (`ID_Categorie`),
  KEY `produits_ibfk_2` (`ID_Marque`),
  CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`ID_Categorie`) REFERENCES `categories` (`ID_Categorie`),
  CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`ID_Marque`) REFERENCES `marques_produits` (`ID_Marque`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produits`
--

LOCK TABLES `produits` WRITE;
/*!40000 ALTER TABLE `produits` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `produits` VALUES
(1,'Smartphone XYZ',499.99,100,1,1,'Le Smartphone XYZ est un appareil de pointe avec un écran haute résolution et une puissante caméra.','1.jpeg'),
(2,'Ordinateur Portable ABC',899.99,50,2,2,'L\'Ordinateur Portable ABC est idéal pour les professionnels avec des performances exceptionnelles et un design élégant.','2.jpeg'),
(3,'Casque sans fil',149.99,200,3,3,'Le casque sans fil offre un son de qualité supérieure et un confort exceptionnel pour une expérience audio immersive.','3.jpeg'),
(4,'Tablette T120',150.00,30,2,2,'La Tablette T120 est parfaite pour le divertissement et la productivité en déplacement.','4.jpeg'),
(5,'Enceinte Bluetooth',79.99,150,3,3,'Cette Enceinte Bluetooth est compacte et offre un son exceptionnel pour vos besoins d\'écoute sans fil.','5.jpeg'),
(6,'Appareil Photo DSLR',599.99,20,4,1,'L\'Appareil Photo DSLR est un choix idéal pour les photographes professionnels avec des fonctionnalités avancées.','6.jpeg'),
(13,'Smartphone ABC',449.99,80,1,2,'Le Smartphone ABC est un appareil de pointe avec un écran haute résolution et une puissante caméra.','13.jpeg'),
(14,'Smartphone XYZ+',549.99,60,1,1,'Le Smartphone XYZ+ est un appareil de pointe avec un écran haute résolution et une puissante caméra.','14.jpeg'),
(15,'Ordinateur Portable Pro',1299.99,30,2,5,'Un ordinateur portable professionnel conçu pour la performance et la mobilité. Écran haute résolution, puissance ultime, design fin.','15.jpeg'),
(16,'Ordinateur Portable SuperPro',1699.99,20,2,2,'L\'ordinateur portable ultime pour les professionnels et les passionnés. Écran haute résolution, puissance de pointe, polyvalence.','16.png'),
(17,'Casque Hi-Fi',199.99,100,3,3,'Un casque audio de qualité supérieure pour les audiophiles. Son exceptionnel, confortable, réduction de bruit active.','17.jpeg'),
(18,'Enceinte Portable',99.99,120,3,4,'Enceinte compacte et puissante pour une écoute où vous voulez. Son clair, légère, sans fil, parfaite pour l\'extérieur.','18.jpeg'),
(19,'Appareil Photo Compact',399.99,15,4,6,'Appareil photo simple et portable pour des photos de qualité. Facilité d\'utilisation, stabilisation d\'image, vidéo Full HD.','19.jpeg'),
(20,'Appareil Photo Reflex',599.99,10,4,3,'L\'outil ultime pour les photographes. Capteur haute résolution, objectifs interchangeables, commandes avancées. Capturez des images exceptionnelles.','20.jpeg');
/*!40000 ALTER TABLE `produits` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `ID_Promotion` int(11) NOT NULL AUTO_INCREMENT,
  `Code_Promotion` varchar(20) NOT NULL,
  `ID_Produit` int(11) NOT NULL,
  `Pourcentage_Reduction` decimal(5,2) NOT NULL,
  `Date_Debut` date NOT NULL,
  `Date_Fin` date NOT NULL,
  PRIMARY KEY (`ID_Promotion`),
  KEY `ID_Produit` (`ID_Produit`),
  CONSTRAINT `promotions_ibfk_1` FOREIGN KEY (`ID_Produit`) REFERENCES `produits` (`ID_Produit`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `promotions` VALUES
(1,'PROMO123',1,10.00,'2023-11-01','2023-11-15'),
(2,'PROMO456',3,15.00,'2023-11-05','2023-11-20'),
(3,'PROMO789',4,20.00,'2023-11-10','2023-11-25'),
(4,'PROMO101',6,15.00,'2023-11-15','2023-11-30');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
set autocommit=0;
INSERT INTO `sessions` VALUES
('4ZbfnPXZAQ6wXM5hOyVm3hxSLegX1FM0lDEpIP6m',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMFV3aUl0MVBhYnY1V01LMFpzRld4U1p1OVlTNXJIbExBV3djd1ZhRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWl0cyI7czo1OiJyb3V0ZSI7czoxNDoicHJvZHVpdHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=',1762202102),
('7wI8akidG56p8vLzW66pWBgxo3v3LAeOxAJQgrO2',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGdQdnFQcENRQVcwc2JubHZBS0l3V1RGZEY3dkxFcXFMSTlva0tGdSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9fQ==',1762122671),
('G4sfOOFOLDWhUMZgnH7GJIhmlukbVzW8sQJvCsYp',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiazQ4dHV6TTRUY25RdjB5Znc4ZlFFZG15Zk1UR1BEcjEybmFOazh1ZCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9fQ==',1762202111);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `types_clients`
--

DROP TABLE IF EXISTS `types_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `types_clients` (
  `ID_Type_Client` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle` varchar(50) NOT NULL,
  PRIMARY KEY (`ID_Type_Client`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `types_clients`
--

LOCK TABLES `types_clients` WRITE;
/*!40000 ALTER TABLE `types_clients` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `types_clients` VALUES
(1,'Client Régulier'),
(2,'Client Premium');
/*!40000 ALTER TABLE `types_clients` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(1,'test','test@test.test',NULL,'$2y$12$CTNVrCYjIrrnuXA6eiHXHO73jJ70LlXM7RSk8oYQ2WH1Qb6iUYvMW',NULL,'2025-11-02 18:33:48','2025-11-02 20:39:21',1),
(2,'azerty','azerty@azerty',NULL,'$2y$12$isPj7tVouwH8kyJDcxVviukLq5rAnWOfEBUiMIR4kcjwXRoT20Yv.',NULL,'2025-11-03 20:09:10','2025-11-03 20:09:10',1),
(3,'test2','test2@test.test',NULL,'$2y$12$HA9mvWmWs0KNC/j2bVaBx.y.ER3Z0VR5/8FqofN33eQPXcW9L5mWC',NULL,'2025-11-03 20:26:24','2025-11-03 20:26:24',0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Final view structure for view `categories_marques`
--

/*!50001 DROP VIEW IF EXISTS `categories_marques`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_uca1400_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `categories_marques` AS select distinct `produits`.`ID_Categorie` AS `ID_Categorie`,`produits`.`ID_Marque` AS `ID_Marque` from `produits` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2025-11-03 20:36:09
