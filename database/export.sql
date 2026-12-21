-- MariaDB dump 10.19  Distrib 10.11.18-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: university_event_booking
-- ------------------------------------------------------
-- Server version	10.11.18-MariaDB-0+deb12u1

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
-- Current Database: `university_event_booking`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `university_event_booking` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `university_event_booking`;

--
-- Table structure for table `approval_history`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `approval_history` (
  `history_id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `actor_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `note` text NOT NULL,
  `action_time` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`history_id`),
  KEY `booking_id` (`booking_id`),
  KEY `actor_id` (`actor_id`),
  CONSTRAINT `approval_history_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`),
  CONSTRAINT `approval_history_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approval_history`
--

LOCK TABLES `approval_history` WRITE;
/*!40000 ALTER TABLE `approval_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `approval_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `coordinator_status` enum('Pending','Under Review','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `facility_status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `final_status` enum('Pending','Approved','Rejected','Cancelled') NOT NULL DEFAULT 'Pending',
  `revision` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`booking_id`),
  UNIQUE KEY `event_id` (`event_id`),
  KEY `facility_id` (`facility_id`,`final_status`),
  KEY `requester_id` (`requester_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`),
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`requester_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`facility_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `event_id` int(11) NOT NULL AUTO_INCREMENT,
  `request_code` varchar(32) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(150) NOT NULL,
  `department` varchar(150) NOT NULL,
  `organizer_id` int(11) NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `expected_attendance` int(11) NOT NULL CHECK (`expected_attendance` > 0),
  `contact_name` varchar(150) NOT NULL,
  `contact_phone` varchar(30) NOT NULL,
  `contact_email` varchar(180) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`event_id`),
  UNIQUE KEY `request_code` (`request_code`),
  KEY `event_date` (`event_date`,`start_time`),
  KEY `organizer_id` (`organizer_id`),
  CONSTRAINT `events_ibfk_1` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `CONSTRAINT_1` CHECK (`start_time` < `end_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facilities`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `facilities` (
  `facility_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `location` varchar(150) NOT NULL,
  `capacity` int(11) NOT NULL CHECK (`capacity` > 0),
  `category` varchar(100) NOT NULL DEFAULT 'General',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`facility_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES
(1,'Main Auditorium','Central Building',500,'Auditorium',1),
(2,'Seminar Hall A','Academic Block A',150,'Seminar hall',1),
(3,'Seminar Hall B','Academic Block B',100,'Seminar hall',1),
(4,'Computer Lab 1','Technology Centre • Level 1',40,'Laboratory',1),
(5,'Computer Lab 2','Technology Centre • Level 2',35,'Laboratory',1),
(6,'Conference Room','Administration Building',30,'Meeting room',1),
(7,'Sports Hall','Sports Centre',200,'Sports',1);
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Student','Faculty','Coordinator','Facility Manager','Admin') NOT NULL,
  `department` varchar(150) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `session_version` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Demo Student','student@campus.test','$2y$12$gGNHfD3eUYd3iFKrejESL.RrUKqFwh6pnLz/fYpn6oCrJqiX.cyEK','Student','Engineering',1,1),
(2,'Demo Faculty','faculty@campus.test','$2y$12$eaotkqlq4YwuPZ.p87vgSuhCZ2IL/Eo4Xi4DYAy5OZYcF4J1CW8Xe','Faculty','Engineering',1,1),
(3,'Demo Coordinator','coordinator@campus.test','$2y$12$pb7szLz90NKphd4pV5qW9.xqKjBpnAmJxfa5HXcnkpwGH8BJ7IqYK','Coordinator','Engineering',1,1),
(4,'Demo Facility Manager','manager@campus.test','$2y$12$6Opoq8/WCSESc4LKWy9zOuUQbbai1wk0Nk6pWtYj88XusFk0sy9Pa','Facility Manager','Engineering',1,1),
(5,'Demo Admin','admin@campus.test','$2y$12$Cj6ihqP.f8Kj9vMeP83HN.5OiI9GsQ1uisoRv1hks1S.Ig6TYwd5q','Admin','Engineering',1,1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `vw_booking_details`
--

SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `vw_booking_details` AS SELECT
 NULL AS `booking_id`,
 NULL AS `event_id`,
 NULL AS `requester_id`,
 NULL AS `facility_id`,
 NULL AS `coordinator_status`,
 NULL AS `facility_status`,
 NULL AS `final_status`,
 NULL AS `revision`,
 NULL AS `request_code`,
 NULL AS `title`,
 NULL AS `description`,
 NULL AS `category`,
 NULL AS `department`,
 NULL AS `event_date`,
 NULL AS `start_time`,
 NULL AS `end_time`,
 NULL AS `expected_attendance`,
 NULL AS `contact_name`,
 NULL AS `contact_phone`,
 NULL AS `contact_email`,
 NULL AS `created_at`,
 NULL AS `facility_name`,
 NULL AS `location`,
 NULL AS `capacity`,
 NULL AS `active`,
 NULL AS `requester_name` */;
SET character_set_client = @saved_cs_client;

--
-- Current Database: `university_event_booking`
--

USE `university_event_booking`;

--
-- Final view structure for view `vw_booking_details`
--

/*!50001 DROP VIEW IF EXISTS `vw_booking_details`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50001 VIEW `vw_booking_details` AS select `b`.`booking_id` AS `booking_id`,`b`.`event_id` AS `event_id`,`b`.`requester_id` AS `requester_id`,`b`.`facility_id` AS `facility_id`,`b`.`coordinator_status` AS `coordinator_status`,`b`.`facility_status` AS `facility_status`,`b`.`final_status` AS `final_status`,`b`.`revision` AS `revision`,`e`.`request_code` AS `request_code`,`e`.`title` AS `title`,`e`.`description` AS `description`,`e`.`category` AS `category`,`e`.`department` AS `department`,`e`.`event_date` AS `event_date`,`e`.`start_time` AS `start_time`,`e`.`end_time` AS `end_time`,`e`.`expected_attendance` AS `expected_attendance`,`e`.`contact_name` AS `contact_name`,`e`.`contact_phone` AS `contact_phone`,`e`.`contact_email` AS `contact_email`,`e`.`created_at` AS `created_at`,`f`.`name` AS `facility_name`,`f`.`location` AS `location`,`f`.`capacity` AS `capacity`,`f`.`active` AS `active`,`u`.`full_name` AS `requester_name` from (((`bookings` `b` join `events` `e` on(`b`.`event_id` = `e`.`event_id`)) join `facilities` `f` on(`b`.`facility_id` = `f`.`facility_id`)) join `users` `u` on(`b`.`requester_id` = `u`.`user_id`)) */;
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
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
