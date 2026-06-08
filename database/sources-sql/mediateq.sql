USE mediateq;
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: mediateq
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
-- Table structure for table `abonnement`
--

DROP TABLE IF EXISTS `abonnement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `abonnement` (
  `idAbonnement` int(255) NOT NULL AUTO_INCREMENT,
  `IdUser` bigint(20) unsigned NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `dateNaissance` date NOT NULL,
  `typeAbonnement` varchar(100) NOT NULL,
  `dateDebut` datetime NOT NULL,
  `dateFin` datetime NOT NULL,
  PRIMARY KEY (`idAbonnement`),
  KEY `IdUser` (`IdUser`),
  CONSTRAINT `abonnement_ibfk_1` FOREIGN KEY (`IdUser`) REFERENCES `users` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `abonnement`
--

LOCK TABLES `abonnement` WRITE;
/*!40000 ALTER TABLE `abonnement` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `abonnement` VALUES
(1,1,'tester','test','Ici est l\'adresse ;D','2026-02-23','Jeune','2026-02-23 16:13:35','2027-02-23 17:13:35');
/*!40000 ALTER TABLE `abonnement` ENABLE KEYS */;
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
INSERT INTO `cache` VALUES
('laravel-mediateq-cache-test5@test.test|127.0.0.1','i:1;',1771593769),
('laravel-mediateq-cache-test5@test.test|127.0.0.1:timer','i:1771593769;',1771593769);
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
-- Table structure for table `commande`
--

DROP TABLE IF EXISTS `commande`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `commande` (
  `id` int(11) NOT NULL,
  `nbExemplaire` int(11) DEFAULT NULL,
  `dateCommande` date DEFAULT NULL,
  `montant` double DEFAULT NULL,
  `idDocument` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_1` (`idDocument`),
  CONSTRAINT `commande_ibfk_1` FOREIGN KEY (`idDocument`) REFERENCES `document` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commande`
--

LOCK TABLES `commande` WRITE;
/*!40000 ALTER TABLE `commande` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `commande` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `descripteur`
--

DROP TABLE IF EXISTS `descripteur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `descripteur` (
  `id` int(11) NOT NULL,
  `libelle` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `descripteur`
--

LOCK TABLES `descripteur` WRITE;
/*!40000 ALTER TABLE `descripteur` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `descripteur` VALUES
(1,'Presse économique'),
(2,'Presse culturelle'),
(3,'Presse sportive'),
(4,'Presse loisir'),
(5,'Presse Actualités'),
(10000,'Humour'),
(10001,'Bande dessinée'),
(10002,'Science Fiction'),
(10003,'Biographie'),
(10004,'Historique'),
(10006,'Roman'),
(10007,'Aventures'),
(10008,'Essai'),
(10009,'Documentaire'),
(10010,'Technique'),
(10011,'Voyages'),
(10012,'Drame'),
(10013,'Comédie'),
(10014,'Policier');
/*!40000 ALTER TABLE `descripteur` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `document`
--

DROP TABLE IF EXISTS `document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `document` (
  `id` int(11) NOT NULL,
  `titre` varchar(50) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `commandeEnCours` int(11) DEFAULT NULL,
  `idPublic` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_1` (`idPublic`),
  CONSTRAINT `document_ibfk_1` FOREIGN KEY (`idPublic`) REFERENCES `public` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document`
--

LOCK TABLES `document` WRITE;
/*!40000 ALTER TABLE `document` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `document` VALUES
(1,'Quand sort la recluse','https://static.fnac-static.com/multimedia/Images/FR/NR/31/b0/84/8695857/1507-1/tsp20230105062957/Quand-sort-la-recluse.jpg',NULL,2),
(2,'Un pays à l\'aube','https://focus.telerama.fr/274x369/100/2021/08/19/-multimedia-images_produits-ZoomPE-7-6-3-9782743619367-tsp20130903072409-Un-pays-a-l-aube.jpg',NULL,2),
(3,'Et je danse aussi','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/61WW6LGkopL.jpg',NULL,3),
(4,'L\'armée furieuse','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/414cv83qQUL._SX307_BO1,204,203,200_.jpg',NULL,2),
(5,'Les anonymes','https://www.livredepoche.com/sites/default/files/styles/manual_crop_269_435/public/images/livres/couv/9782253157113-001-T.jpeg?itok=YjJE2a5e',NULL,2),
(6,'La marque jaune','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/91xG9uGkBBL.jpg',NULL,3),
(7,'Dans les coulisses du musée','https://www.livredepoche.com/sites/default/files/styles/manual_crop_269_435/public/images/livres/couv/9782253144908-001-T.jpeg?itok=mVyZ5mV6',NULL,3),
(8,'Histoire du juif errant','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/91mNV9BiLrL.jpg',NULL,2),
(9,'Pars vite et reviens tard','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/71FfPsoF65L.jpg',0,2),
(10,'Le vestibule des causes perdues','https://www.babelio.com/couv/CVT_Le-vestibule-des-causes-perdues_4311.jpeg',0,2),
(11,'L\'ile des oublies','https://www.livredepoche.com/sites/default/files/images/livres/couv/9782253161677-001-T.jpeg',0,2),
(12,'La souris bleue','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/41QCZD0X+HS._SX307_BO1,204,203,200_.jpg',0,2),
(13,'Sacré Pêre Noël','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/817UlBu9XML.jpg',0,2),
(14,'Mauvaise étoile','https://www.livredepoche.com/sites/default/files/styles/manual_crop_269_435/public/images/livres/couv/9782253176077-001-T.jpeg?itok=qP8a2k-X',0,2),
(15,'La confrérie des téméraires','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/715vQyw5GFL.jpg',0,2),
(16,'Le butin du requin','https://www.actes-sud.fr/sites/default/files/couvertures/9782330121877.jpg',0,2),
(17,'Catastrophes au Brésil','https://static.fnac-static.com/multimedia/Images/FR/NR/dd/ea/6d/7203549/1507-1/tsp20230221075906/Les-39-cles-Cahill-contre-Vesper.jpg',0,2),
(18,'Le Routard - Maroc','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/91j1+5tonlL.jpg',0,2),
(19,'Guide Vert - Iles Canaries','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/81vH6kVUOML.jpg',0,2),
(20,'Guide Vert - Irlande','https://static.fnac-static.com/multimedia/Images/FR/NR/c2/f7/ad/11401154/1507-1/tsp20220418082938/Guide-Vert-Irlande.jpg',0,2),
(21,'Les déferlantes','https://m.media-amazon.com/images/W/IMAGERENDERING_521856-T1/images/I/41XbNQNHHEL._SX307_BO1,204,203,200_.jpg',0,2),
(22,'Une part de Ciel','https://static.fnac-static.com/multimedia/Images/FR/NR/b8/0e/7c/8130232/1507-1/tsp20210114102306/Une-part-de-ciel.jpg',0,2),
(23,'Le secret du janissaire','https://www.bedetheque.com/media/Couvertures/Couv_270396.jpg',0,2),
(24,'Pavillon noir','https://images.epagine.fr/430/9782840551430_1_75.jpg',0,2),
(25,'L\'archipel du danger','https://cdn.cultura.com/cdn-cgi/image/width=768/media/pim/TITELIVE/35_9782840552369_1_75.jpg',0,2),
(26,'Agence tout risques','https://fr.web.img5.acsta.net/medias/nmedia/18/73/05/71/19447495.jpg',NULL,3);
/*!40000 ALTER TABLE `document` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `dvd`
--

DROP TABLE IF EXISTS `dvd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dvd` (
  `idDocument` int(11) NOT NULL,
  `synopsis` text DEFAULT NULL,
  `réalisateur` varchar(50) DEFAULT NULL,
  `duree` smallint(6) DEFAULT NULL,
  PRIMARY KEY (`idDocument`),
  CONSTRAINT `dvd_ibfk_1` FOREIGN KEY (`idDocument`) REFERENCES `document` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dvd`
--

LOCK TABLES `dvd` WRITE;
/*!40000 ALTER TABLE `dvd` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `dvd` VALUES
(26,'Aucune équipe ne ressemble à celle de L\'Agence Tous Risques. Quatre hommes, hyper qualifiés et autrefois membres respectés d\'une unité d\'élite de l\'armée, sont chargés d\'une mission classée top-secret destinée à les piéger, et qui les conduit en prison pour un crime qu\'ils n\'ont pas commis. Mais la somme de leurs talents leur permet une évasion sans accroc.','Joe Carnahan',117);
/*!40000 ALTER TABLE `dvd` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `est_decrit_par_2`
--

DROP TABLE IF EXISTS `est_decrit_par_2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `est_decrit_par_2` (
  `idDocument` int(11) NOT NULL,
  `idDescripteur` int(11) NOT NULL,
  PRIMARY KEY (`idDocument`,`idDescripteur`),
  KEY `id_1` (`idDescripteur`),
  CONSTRAINT `est_decrit_par_2_ibfk_1` FOREIGN KEY (`idDocument`) REFERENCES `document` (`id`),
  CONSTRAINT `est_decrit_par_2_ibfk_2` FOREIGN KEY (`idDescripteur`) REFERENCES `descripteur` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `est_decrit_par_2`
--

LOCK TABLES `est_decrit_par_2` WRITE;
/*!40000 ALTER TABLE `est_decrit_par_2` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `est_decrit_par_2` VALUES
(3,10006),
(1,10008),
(3,10011),
(1,10014);
/*!40000 ALTER TABLE `est_decrit_par_2` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `etat`
--

DROP TABLE IF EXISTS `etat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `etat` (
  `id` int(11) NOT NULL,
  `libelle` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `etat`
--

LOCK TABLES `etat` WRITE;
/*!40000 ALTER TABLE `etat` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `etat` VALUES
(1,'neuf'),
(2,'usagé'),
(3,'détérioré'),
(4,'inutilisable');
/*!40000 ALTER TABLE `etat` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `exemplaire`
--

DROP TABLE IF EXISTS `exemplaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exemplaire` (
  `idDocument` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `dateAchat` date DEFAULT NULL,
  `idRayon` int(11) NOT NULL,
  `idEtat` int(11) NOT NULL,
  PRIMARY KEY (`idDocument`,`numero`),
  KEY `id` (`idRayon`),
  KEY `id_1` (`idEtat`),
  CONSTRAINT `exemplaire_ibfk_1` FOREIGN KEY (`idDocument`) REFERENCES `document` (`id`),
  CONSTRAINT `exemplaire_ibfk_2` FOREIGN KEY (`idRayon`) REFERENCES `rayon` (`id`),
  CONSTRAINT `exemplaire_ibfk_3` FOREIGN KEY (`idEtat`) REFERENCES `etat` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exemplaire`
--

LOCK TABLES `exemplaire` WRITE;
/*!40000 ALTER TABLE `exemplaire` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `exemplaire` VALUES
(1,1,'2023-01-15',1,1),
(1,2,'2023-02-20',2,2),
(1,3,'2025-12-10',3,3),
(2,1,'2023-07-02',1,1),
(3,1,'2023-04-05',2,1),
(3,2,'2023-05-12',3,2),
(3,3,'2023-06-08',1,3),
(3,4,'2023-11-10',2,2),
(4,1,'2023-07-15',2,2),
(6,1,'2023-07-20',3,3),
(8,1,'2023-08-05',1,1),
(10,1,'2023-08-10',2,2),
(12,1,'2023-08-15',3,3),
(14,1,'2023-09-02',1,1),
(16,1,'2023-09-10',2,2),
(18,1,'2023-09-15',3,3),
(20,1,'2023-10-05',1,1),
(22,1,'2023-10-10',2,2),
(24,1,'2023-10-15',3,3),
(26,1,'2026-01-02',1,1);
/*!40000 ALTER TABLE `exemplaire` ENABLE KEYS */;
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
-- Table structure for table `livre`
--

DROP TABLE IF EXISTS `livre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `livre` (
  `idDocument` int(11) NOT NULL,
  `ISBN` char(13) DEFAULT NULL,
  `auteur` varchar(50) DEFAULT NULL,
  `collection` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`idDocument`),
  CONSTRAINT `livre_ibfk_1` FOREIGN KEY (`idDocument`) REFERENCES `document` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `livre`
--

LOCK TABLES `livre` WRITE;
/*!40000 ALTER TABLE `livre` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `livre` VALUES
(1,'1234569877896','Fred Vargas','Commissaire Adamsberg'),
(2,'1236547896541','Dennis Lehanne',''),
(3,'6541236987410','Anne-Laure Bondoux',''),
(4,'3214569874123','Fred Vargas','Commissaire Adamsberg'),
(5,'3214563214563','RJ Ellory',''),
(6,'3213213211232','Edgar P. Jacobs','Blake et Mortimer'),
(7,'6541236987541','Kate Atkinson',''),
(8,'1236987456321','Jean d\'Ormesson',''),
(9,'3,21E+12','Fred Vargas','Commissaire Adamsberg'),
(10,'3,21E+12','Manon Moreau',''),
(11,'3,21E+12','Victoria Hislop',''),
(12,'3,21E+12','Kate Atkinson',''),
(13,'3,21E+12','Raymond Briggs',''),
(14,'3,21E+12','RJ Ellory',''),
(15,'3,21E+12','Floriane Turmeau',''),
(16,'3,21E+12','Julian Press',''),
(17,'3,21E+12','Philippe Masson',''),
(18,'3,21E+12','','Guide du Routard'),
(19,'3,21E+12','','Guide Vert'),
(20,'3,21E+12','','Guide Vert'),
(21,'3,21E+12','Claudie Gallay',''),
(22,'3,21E+12','Claudie Gallay',''),
(23,'3,21E+12','Ayrolles - Masbou','De cape et de crocs'),
(24,'3,21E+12','Ayrolles - Masbou','De cape et de crocs'),
(25,'3,21E+12','Ayrolles - Masbou','De cape et de crocs');
/*!40000 ALTER TABLE `livre` ENABLE KEYS */;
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
-- Table structure for table `parution`
--

DROP TABLE IF EXISTS `parution`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `parution` (
  `idRevue` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `dateParution` date DEFAULT NULL,
  `photo` varchar(500) DEFAULT NULL,
  `idEtat` int(11) NOT NULL,
  PRIMARY KEY (`idRevue`,`numero`),
  KEY `id` (`idEtat`),
  CONSTRAINT `parution_ibfk_1` FOREIGN KEY (`idRevue`) REFERENCES `revue` (`id`),
  CONSTRAINT `parution_ibfk_2` FOREIGN KEY (`idEtat`) REFERENCES `etat` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parution`
--

LOCK TABLES `parution` WRITE;
/*!40000 ALTER TABLE `parution` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `parution` VALUES
(10001,154,'2021-07-01','https://picsum.photos/200/300',1),
(10001,155,'2021-08-01','https://picsum.photos/200/300',1),
(10001,156,'2021-09-01','https://picsum.photos/200/300',1),
(10001,157,'2021-10-01','https://picsum.photos/200/300',1),
(10001,158,'2021-11-01','https://picsum.photos/200/300',1),
(10001,159,'2021-12-01','https://picsum.photos/200/300',1),
(10001,160,'2023-01-01','https://picsum.photos/200/300',1),
(10001,161,'2023-02-01','https://picsum.photos/200/300',1),
(10002,2154,'2021-07-01','https://picsum.photos/200/300',1),
(10002,2155,'2021-08-01','https://picsum.photos/200/300',1),
(10002,2156,'2021-09-01','https://picsum.photos/200/300',1),
(10002,2157,'2021-10-01','https://picsum.photos/200/300',1),
(10002,2158,'2021-11-01','https://picsum.photos/200/300',1),
(10002,2159,'2021-12-01','https://picsum.photos/200/300',1),
(10002,2160,'2023-01-01','https://picsum.photos/200/300',1),
(10002,2161,'2023-02-01','https://picsum.photos/200/300',1),
(10003,215,'2021-02-01','https://picsum.photos/200/300',1),
(10003,216,'2021-03-01','https://picsum.photos/200/300',1),
(10003,217,'2021-04-01','https://picsum.photos/200/300',1),
(10003,218,'2021-05-01','https://picsum.photos/200/300',1),
(10003,219,'2021-06-01','https://picsum.photos/200/300',1),
(10003,220,'2021-07-01','https://picsum.photos/200/300',1),
(10003,221,'2023-01-15','https://picsum.photos/200/300',1),
(10003,222,'2023-02-15','https://picsum.photos/200/300',1),
(10004,163,'2023-01-10','https://picsum.photos/200/300',1),
(10004,164,'2023-02-10','https://picsum.photos/200/300',1),
(10005,323,'2023-01-20','https://picsum.photos/200/300',1),
(10005,324,'2023-02-20','https://picsum.photos/200/300',1),
(10005,3215,'2021-11-20','https://picsum.photos/200/300',1),
(10005,3216,'2021-11-21','https://picsum.photos/200/300',1),
(10005,3217,'2021-11-22','https://picsum.photos/200/300',1),
(10005,3218,'2021-11-23','https://picsum.photos/200/300',1),
(10005,3219,'2021-11-24','https://picsum.photos/200/300',1),
(10005,3220,'2021-11-25','https://picsum.photos/200/300',1),
(10006,223,'2023-01-05','https://picsum.photos/200/300',1),
(10006,224,'2023-02-05','https://picsum.photos/200/300',1),
(10007,163,'2023-01-08','https://picsum.photos/200/300',1),
(10007,164,'2023-02-08','https://picsum.photos/200/300',1),
(10008,223,'2023-01-02','https://picsum.photos/200/300',1),
(10008,224,'2023-02-02','https://picsum.photos/200/300',1),
(10009,163,'2023-01-02','https://picsum.photos/200/300',1),
(10009,164,'2023-02-02','https://picsum.photos/200/300',1),
(10010,323,'2023-01-03','https://picsum.photos/200/300',1),
(10010,324,'2023-02-03','https://picsum.photos/200/300',1),
(10011,223,'2023-01-01','https://picsum.photos/200/300',1),
(10011,224,'2023-02-01','https://picsum.photos/200/300',1);
/*!40000 ALTER TABLE `parution` ENABLE KEYS */;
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
-- Table structure for table `public`
--

DROP TABLE IF EXISTS `public`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `public` (
  `id` int(11) NOT NULL,
  `libelle` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `public`
--

LOCK TABLES `public` WRITE;
/*!40000 ALTER TABLE `public` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `public` VALUES
(1,'Jeunesse'),
(2,'Adultes'),
(3,'Tous publics'),
(4,'Ados');
/*!40000 ALTER TABLE `public` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `rayon`
--

DROP TABLE IF EXISTS `rayon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rayon` (
  `id` int(11) NOT NULL,
  `libelle` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rayon`
--

LOCK TABLES `rayon` WRITE;
/*!40000 ALTER TABLE `rayon` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `rayon` VALUES
(1,'Romans'),
(2,'Science-fiction'),
(3,'Policier'),
(4,'Jeunesse'),
(5,'Biographie');
/*!40000 ALTER TABLE `rayon` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `revue`
--

DROP TABLE IF EXISTS `revue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `revue` (
  `id` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `empruntable` char(1) DEFAULT NULL,
  `periodicite` varchar(2) DEFAULT NULL,
  `delai_miseadispo` int(11) DEFAULT NULL,
  `dateFinAbonnement` date DEFAULT NULL,
  `idDescripteur` int(11) NOT NULL,
  `idPublic` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_1` (`idDescripteur`),
  KEY `revue_ibfk_1` (`idPublic`),
  CONSTRAINT `revue_ibfk_1` FOREIGN KEY (`idPublic`) REFERENCES `public` (`id`),
  CONSTRAINT `revue_ibfk_2` FOREIGN KEY (`idDescripteur`) REFERENCES `descripteur` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `revue`
--

LOCK TABLES `revue` WRITE;
/*!40000 ALTER TABLE `revue` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `revue` VALUES
(10001,'Arts Magazine','O','MS',52,'2022-03-31',2,3),
(10002,'Alternatives Economiques','O','HB',52,'2022-04-30',1,3),
(10003,'Challenges','O','HB',26,'2022-02-28',1,3),
(10004,'Rock and Folk','O','MS',52,'2022-10-31',2,3),
(10005,'Les Echos','N','QT',5,'2022-12-31',1,3),
(10006,'L\'Equipe','N','QT',5,'2022-01-31',3,3),
(10007,'Telerama','O','HB',26,'2022-01-31',2,3),
(10008,'L\'Obs','O','HB',26,'2022-01-31',5,3),
(10009,'Le Monde','N','QT',5,'2022-01-31',5,3),
(10010,'L\'Equipe Magazine','O','HB',12,'2022-01-31',3,3),
(10011,'Geo','O','MS',52,'2022-01-31',2,3);
/*!40000 ALTER TABLE `revue` ENABLE KEYS */;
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
('x22KXYWcuuzHERBp6ezDry8qQBRlnTlDavXOYgn1',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoicW9XWW1WZU0ycVpvcU5QMHFHbzhQRHdyb0VwS1ZVY2ZrVkRQV0hkcyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9maWxlIjtzOjU6InJvdXRlIjtzOjEyOiJwcm9maWxlLmVkaXQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=',1771865756);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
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
  `idAbonnement` int(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `idAbonnement` (`idAbonnement`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`idAbonnement`) REFERENCES `abonnement` (`idAbonnement`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(1,'test','test@test.test',NULL,'$2y$12$VTJ8OwwOMZrcY9twG3d/9ugWp3qJUKN9KHqli./d6XqabrVXdxrtq','0jWHxEr5GZJeLMmKZ1UAC5PS5xi4FsMOQy9wOsxfRC4Z5RibbObeKDU4YoX7','2026-02-20 11:43:00','2026-02-20 11:43:00',1),
(4,'azerty','azerty@bts.sio',NULL,'$2y$12$l/.R8YWMI.wzqo1nlP9EgON49ORiRuPLTyKzwmN1zDoM2Q8KnSVAW',NULL,'2026-02-23 16:41:51','2026-02-23 16:41:51',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-02-23 17:08:13
