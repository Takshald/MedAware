-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2026 at 07:35 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medaware`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Admin', 'admin@medaware.com', '$2y$10$test', 'Super Admin');

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `alert_type` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Sent') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `user_id`, `alert_type`, `message`, `status`, `created_at`) VALUES
(1, 2, 'Emergency', 'Possible heart attack detected.', 'Sent', '2026-07-03 15:16:08'),
(2, 1, 'Health Warning', 'High fever detected.', 'Pending', '2026-07-03 15:16:08');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `doctor_id` bigint(20) DEFAULT NULL,
  `hospital_id` bigint(20) UNSIGNED DEFAULT NULL,
  `disease_id` bigint(20) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `reason` varchar(500) NOT NULL,
  `status` enum('Pending','Approved','Completed','Cancelled') DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `doctor_id`, `hospital_id`, `disease_id`, `appointment_date`, `appointment_time`, `reason`, `status`, `updated_at`, `created_at`) VALUES
(1, 1, 1, NULL, NULL, '2026-07-10', '10:00:00', '', 'Pending', '2026-07-03 15:36:06', '2026-07-03 15:34:27'),
(2, 2, 2, NULL, NULL, '2026-07-11', '11:30:00', '', 'Approved', '2026-07-03 15:36:06', '2026-07-03 15:34:27'),
(3, 3, 3, NULL, NULL, '2026-07-12', '02:00:00', '', 'Completed', '2026-07-03 15:36:06', '2026-07-03 15:34:27'),
(4, 4, 3, 3, NULL, '2026-07-23', '01:09:00', 'Sever pain in my head', 'Pending', '2026-07-03 10:12:19', '2026-07-03 10:12:19'),
(5, 7, 58, 16, 9, '2026-07-24', '23:27:00', 'sdfsggsdfgedgsfwsffdsfcsfsfs', 'Pending', '2026-07-22 08:24:39', '2026-07-22 08:24:39'),
(6, 7, 58, 16, 14, '2026-07-22', '23:00:00', 'dhdjgkgirhjvghkgjdyjhjhfuytoivgdytfih', 'Pending', '2026-07-22 08:45:58', '2026-07-22 08:45:58'),
(7, 9, 79, 5, 14, '2026-07-23', '11:30:00', 'VJSGFH,NFSYSHSBFIYFSFSJGFSHSLNSVHSOHVSKCS', 'Pending', '2026-07-22 11:55:23', '2026-07-22 11:55:23');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `response` text NOT NULL,
  `message_type` enum('user','bot') DEFAULT 'user',
  `disease` varchar(150) DEFAULT NULL,
  `risk_level` enum('Low','Medium','High','Critical') DEFAULT NULL,
  `confidence` int(11) DEFAULT NULL,
  `emergency` tinyint(1) DEFAULT 0,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `user_id`, `session_id`, `message`, `response`, `message_type`, `disease`, `risk_level`, `confidence`, `emergency`, `metadata`, `created_at`, `updated_at`) VALUES
(113, 8, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have chest pain', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:16:45', '2026-07-22 11:16:45'),
(114, 8, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '# Urgent Warning\n\n⚠️ **URGENT MEDICAL ATTENTION NEEDED**  \n⚠️ **Detected Disease:** Pneumonia  \n⚠️ **Recommended Actions:**  \n1. 🏥 **Visit the nearest hospital emergency room**  \n2. 📞 **Call your doctor immediately**  \n3. 📋 **Monitor your condition closely**  \n4. 🚑 **Call 108 if symptoms worsen**  \n\n⚠️ **Emergency Contact:**  \n• 📱 **108** - Ambulance Service  \n• 📱 **112** - All Emergencies  \n• 🏥 **Visit nearest hospital**  \n\n⚠️ **Your health matters - please take action!**', '{\"disease\":\"Pneumonia\",\"risk\":\"Medium\",\"confidence\":12,\"emergency\":false,\"recommendations\":[\"URGENT: Seek immediate medical care\",\"Take antibiotics as prescribed - complete full course\",\"Get plenty of rest\",\"Stay hydrated\",\"Use a cool mist humidifier\",\"Monitor breathing difficulty\",\"Deep breathing exercises\",\"Consult a healthcare professional within 24-48 hours\",\"Rest and stay hydrated\",\"Track your symptoms\",\"Avoid strenuous activities\",\"URGENT: Seek immediate medical care\",\"Take antibiotics as prescribed - complete full course\",\"Get plenty of rest\",\"Stay hydrated\",\"Use a cool mist humidifier\",\"Monitor breathing difficulty\",\"Deep breathing exercises\"],\"symptoms\":[\"chest pain\"]}', 'bot', 'Pneumonia', 'Medium', 12, 0, '\"{\\\"symptoms\\\":[\\\"chest pain\\\"],\\\"recommendations\\\":[\\\"URGENT: Seek immediate medical care\\\",\\\"Take antibiotics as prescribed - complete full course\\\",\\\"Get plenty of rest\\\",\\\"Stay hydrated\\\",\\\"Use a cool mist humidifier\\\",\\\"Monitor breathing difficulty\\\",\\\"Deep breathing exercises\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"URGENT: Seek immediate medical care\\\",\\\"Take antibiotics as prescribed - complete full course\\\",\\\"Get plenty of rest\\\",\\\"Stay hydrated\\\",\\\"Use a cool mist humidifier\\\",\\\"Monitor breathing difficulty\\\",\\\"Deep breathing exercises\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:16:45', '2026-07-22 11:16:45'),
(115, 8, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have fever and cough', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:17:53', '2026-07-22 11:17:53'),
(116, 8, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🩺 **Health Analysis**\n\nBased on your symptoms, you may have **Influenza**.\n\n💡 **Recommended Actions:**\n1. 😴 **Rest and take care of yourself**\n2. 📋 **Monitor your symptoms for 24-48 hours**\n3. 💧 **Stay hydrated**\n4. 👨‍⚕️ **See a doctor if things don\'t improve**\n\nFeel better soon! 😊', '{\"disease\":\"Influenza\",\"risk\":\"Low\",\"confidence\":25,\"emergency\":false,\"recommendations\":[\"Drink more fluids than usual\",\"Rest at home - stay home from work\\/school\",\"Take over-the-counter flu medication\",\"Use a humidifier for breathing comfort\",\"Monitor for complications\",\"Consult a doctor if fever persists beyond 3 days\",\"Continue monitoring your symptoms\",\"Stay hydrated and get rest\",\"Consult a doctor if symptoms persist\",\"Maintain a healthy lifestyle\",\"Drink more fluids than usual\",\"Rest at home - stay home from work\\/school\",\"Take over-the-counter flu medication\",\"Use a humidifier for breathing comfort\",\"Monitor for complications\",\"Consult a doctor if fever persists beyond 3 days\"],\"symptoms\":[\"fever\",\"cough\"]}', 'bot', 'Influenza', 'Low', 25, 0, '\"{\\\"symptoms\\\":[\\\"fever\\\",\\\"cough\\\"],\\\"recommendations\\\":[\\\"Drink more fluids than usual\\\",\\\"Rest at home - stay home from work\\\\\\/school\\\",\\\"Take over-the-counter flu medication\\\",\\\"Use a humidifier for breathing comfort\\\",\\\"Monitor for complications\\\",\\\"Consult a doctor if fever persists beyond 3 days\\\",\\\"Continue monitoring your symptoms\\\",\\\"Stay hydrated and get rest\\\",\\\"Consult a doctor if symptoms persist\\\",\\\"Maintain a healthy lifestyle\\\",\\\"Drink more fluids than usual\\\",\\\"Rest at home - stay home from work\\\\\\/school\\\",\\\"Take over-the-counter flu medication\\\",\\\"Use a humidifier for breathing comfort\\\",\\\"Monitor for complications\\\",\\\"Consult a doctor if fever persists beyond 3 days\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:17:53', '2026-07-22 11:17:53'),
(117, 8, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have fever and loss of taste', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:18:09', '2026-07-22 11:18:09'),
(118, 8, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '# Urgent Warning\n\n⚠️ **URGENT MEDICAL ATTENTION NEEDED**  \n⚠️ **Detected Disease:** COVID-19  \n⚠️ **Recommended Actions:**  \n1. 🏥 **Visit the nearest hospital emergency room**  \n2. 📞 **Call your doctor immediately**  \n3. 📋 **Monitor your condition closely**  \n4. 🚑 **Call 108 if symptoms worsen**  \n\n⚠️ **Emergency Contact:**  \n• 📱 **108** - Ambulance Service  \n• 📱 **112** - All Emergencies  \n• 🏥 **Visit nearest hospital**  \n\n⚠️ **Your health matters - please take action!**', '{\"disease\":\"COVID-19\",\"risk\":\"Medium\",\"confidence\":20,\"emergency\":false,\"recommendations\":[\"Isolate yourself immediately\",\"Wear a face mask around others\",\"Seek medical advice immediately\",\"Monitor oxygen levels\",\"Stay hydrated and rest\",\"Inform your contacts about possible exposure\",\"Follow local health guidelines\",\"Consult a healthcare professional within 24-48 hours\",\"Rest and stay hydrated\",\"Track your symptoms\",\"Avoid strenuous activities\",\"Isolate yourself immediately\",\"Wear a face mask around others\",\"Seek medical advice immediately\",\"Monitor oxygen levels\",\"Stay hydrated and rest\",\"Inform your contacts about possible exposure\",\"Follow local health guidelines\"],\"symptoms\":[\"fever\",\"loss of taste\"]}', 'bot', 'COVID-19', 'Medium', 20, 0, '\"{\\\"symptoms\\\":[\\\"fever\\\",\\\"loss of taste\\\"],\\\"recommendations\\\":[\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:18:09', '2026-07-22 11:18:09'),
(119, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have headache', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:54:26', '2026-07-22 11:54:26'),
(120, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🩺 **Health Analysis**\n\nBased on your symptoms, you may have **Viral Fever**.\n\n💡 **Recommended Actions:**\n1. 😴 **Rest and take care of yourself**\n2. 📋 **Monitor your symptoms for 24-48 hours**\n3. 💧 **Stay hydrated**\n4. 👨‍⚕️ **See a doctor if things don\'t improve**\n\nFeel better soon! 😊', '{\"disease\":\"Viral Fever\",\"risk\":\"Low\",\"confidence\":14,\"emergency\":false,\"recommendations\":[\"Drink plenty of water and ORS solution\",\"Take adequate rest and avoid exertion\",\"Monitor your temperature every 4 hours\",\"Use a cold compress for fever management\",\"Take prescribed fever medication\",\"Eat light, easily digestible foods\",\"Continue monitoring your symptoms\",\"Stay hydrated and get rest\",\"Consult a doctor if symptoms persist\",\"Maintain a healthy lifestyle\",\"Drink plenty of water and ORS solution\",\"Take adequate rest and avoid exertion\",\"Monitor your temperature every 4 hours\",\"Use a cold compress for fever management\",\"Take prescribed fever medication\",\"Eat light, easily digestible foods\"],\"symptoms\":[\"headache\"]}', 'bot', 'Viral Fever', 'Low', 14, 0, '\"{\\\"symptoms\\\":[\\\"headache\\\"],\\\"recommendations\\\":[\\\"Drink plenty of water and ORS solution\\\",\\\"Take adequate rest and avoid exertion\\\",\\\"Monitor your temperature every 4 hours\\\",\\\"Use a cold compress for fever management\\\",\\\"Take prescribed fever medication\\\",\\\"Eat light, easily digestible foods\\\",\\\"Continue monitoring your symptoms\\\",\\\"Stay hydrated and get rest\\\",\\\"Consult a doctor if symptoms persist\\\",\\\"Maintain a healthy lifestyle\\\",\\\"Drink plenty of water and ORS solution\\\",\\\"Take adequate rest and avoid exertion\\\",\\\"Monitor your temperature every 4 hours\\\",\\\"Use a cold compress for fever management\\\",\\\"Take prescribed fever medication\\\",\\\"Eat light, easily digestible foods\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:54:26', '2026-07-22 11:54:26'),
(121, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have fever and loss of taste', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:54:28', '2026-07-22 11:54:28'),
(122, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '# Urgent Warning\n\n⚠️ **URGENT MEDICAL ATTENTION NEEDED**  \n⚠️ **Detected Disease:** COVID-19  \n⚠️ **Recommended Actions:**  \n1. 🏥 **Visit the nearest hospital emergency room**  \n2. 📞 **Call your doctor immediately**  \n3. 📋 **Monitor your condition closely**  \n4. 🚑 **Call 108 if symptoms worsen**  \n\n⚠️ **Emergency Contact:**  \n• 📱 **108** - Ambulance Service  \n• 📱 **112** - All Emergencies  \n• 🏥 **Visit nearest hospital**  \n\n⚠️ **Your health matters - please take action!**', '{\"disease\":\"COVID-19\",\"risk\":\"Medium\",\"confidence\":20,\"emergency\":false,\"recommendations\":[\"Isolate yourself immediately\",\"Wear a face mask around others\",\"Seek medical advice immediately\",\"Monitor oxygen levels\",\"Stay hydrated and rest\",\"Inform your contacts about possible exposure\",\"Follow local health guidelines\",\"Consult a healthcare professional within 24-48 hours\",\"Rest and stay hydrated\",\"Track your symptoms\",\"Avoid strenuous activities\",\"Isolate yourself immediately\",\"Wear a face mask around others\",\"Seek medical advice immediately\",\"Monitor oxygen levels\",\"Stay hydrated and rest\",\"Inform your contacts about possible exposure\",\"Follow local health guidelines\"],\"symptoms\":[\"fever\",\"loss of taste\"]}', 'bot', 'COVID-19', 'Medium', 20, 0, '\"{\\\"symptoms\\\":[\\\"fever\\\",\\\"loss of taste\\\"],\\\"recommendations\\\":[\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:54:28', '2026-07-22 11:54:28'),
(123, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'hI', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:55:42', '2026-07-22 11:55:42'),
(124, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'Hi! 👋 Great to see you! I\'m MedAware, your friendly health AI.\n\nI can analyze symptoms, predict diseases, detect emergencies, and give health advice. Just describe how you\'re feeling!\n\nReady when you are! 😊', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:55:42', '2026-07-22 11:55:42'),
(125, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'HOW ARE YOU', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:55:49', '2026-07-22 11:55:49'),
(126, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'Aww, thanks for asking! 😊 I\'m fantastic - I get to help people like you every day! How are YOU doing?', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:55:49', '2026-07-22 11:55:49'),
(127, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'HEART ATTACK', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:56:03', '2026-07-22 11:56:03'),
(128, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🤔 I couldn\'t identify any medical symptoms.\n\nPlease describe your symptoms clearly.\n\n**Example formats:**\n• I have fever and cough\n• My ear hurts\n• I have chest pain\n• I feel dizzy and vomiting', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:56:03', '2026-07-22 11:56:03'),
(129, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I HAVE COLD', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:56:24', '2026-07-22 11:56:24'),
(130, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I\'ve analyzed your symptoms, but I need more information.\n\nTo help you better, please tell me:\n• How long have you had these symptoms?\n• Are there any additional symptoms?\n• How severe are they?\n\nAlso, consider seeing a doctor for a proper diagnosis.', '{\"disease\":\"Unknown\",\"risk\":\"Low\",\"confidence\":0,\"emergency\":false,\"recommendations\":[\"Consult a healthcare professional for proper diagnosis\",\"Monitor your symptoms and note any changes\",\"Stay hydrated and get adequate rest\",\"Keep track of your symptoms for the doctor\",\"Continue monitoring your symptoms\",\"Stay hydrated and get rest\",\"Consult a doctor if symptoms persist\",\"Maintain a healthy lifestyle\",\"Consult a healthcare professional for proper diagnosis\",\"Monitor your symptoms and note any changes\",\"Stay hydrated and get adequate rest\",\"Keep track of your symptoms for the doctor\"],\"symptoms\":[]}', 'bot', 'Unknown', 'Low', 0, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[\\\"Consult a healthcare professional for proper diagnosis\\\",\\\"Monitor your symptoms and note any changes\\\",\\\"Stay hydrated and get adequate rest\\\",\\\"Keep track of your symptoms for the doctor\\\",\\\"Continue monitoring your symptoms\\\",\\\"Stay hydrated and get rest\\\",\\\"Consult a doctor if symptoms persist\\\",\\\"Maintain a healthy lifestyle\\\",\\\"Consult a healthcare professional for proper diagnosis\\\",\\\"Monitor your symptoms and note any changes\\\",\\\"Stay hydrated and get adequate rest\\\",\\\"Keep track of your symptoms for the doctor\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:56:24', '2026-07-22 11:56:24'),
(131, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I HAVE PAIN IN STOMACH', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:56:52', '2026-07-22 11:56:52'),
(132, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🤔 I couldn\'t identify any medical symptoms.\n\nPlease describe your symptoms clearly.\n\n**Example formats:**\n• I have fever and cough\n• My ear hurts\n• I have chest pain\n• I feel dizzy and vomiting', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:56:52', '2026-07-22 11:56:52'),
(133, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'DIET', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:56:59', '2026-07-22 11:56:59'),
(134, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🥗 A healthy diet includes:\n\n• Fruits and vegetables (5 servings/day)\n• Whole grains\n• Lean protein\n• Low-fat dairy\n• Nuts and seeds\n\nAvoid excessive sugar, salt, and processed foods.\n\nEat the rainbow! 🌈', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:56:59', '2026-07-22 11:56:59'),
(135, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I CANT SLEEP', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:57:13', '2026-07-22 11:57:13'),
(136, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'Sleep hygiene is crucial! 💤 Here are my top tips:\n\n• Go to bed at the same time every night\n• No phone in bed (it\'s tempting, I know!)\n• Make your bedroom a sanctuary\n• Read or meditate before sleep\n\nSweet dreams! ✨', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:57:13', '2026-07-22 11:57:13'),
(137, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have chest pain', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:57:20', '2026-07-22 11:57:20'),
(138, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '# Urgent Warning\n\n⚠️ **URGENT MEDICAL ATTENTION NEEDED**  \n⚠️ **Detected Disease:** Pneumonia  \n⚠️ **Recommended Actions:**  \n1. 🏥 **Visit the nearest hospital emergency room**  \n2. 📞 **Call your doctor immediately**  \n3. 📋 **Monitor your condition closely**  \n4. 🚑 **Call 108 if symptoms worsen**  \n\n⚠️ **Emergency Contact:**  \n• 📱 **108** - Ambulance Service  \n• 📱 **112** - All Emergencies  \n• 🏥 **Visit nearest hospital**  \n\n⚠️ **Your health matters - please take action!**', '{\"disease\":\"Pneumonia\",\"risk\":\"Medium\",\"confidence\":12,\"emergency\":false,\"recommendations\":[\"URGENT: Seek immediate medical care\",\"Take antibiotics as prescribed - complete full course\",\"Get plenty of rest\",\"Stay hydrated\",\"Use a cool mist humidifier\",\"Monitor breathing difficulty\",\"Deep breathing exercises\",\"Consult a healthcare professional within 24-48 hours\",\"Rest and stay hydrated\",\"Track your symptoms\",\"Avoid strenuous activities\",\"URGENT: Seek immediate medical care\",\"Take antibiotics as prescribed - complete full course\",\"Get plenty of rest\",\"Stay hydrated\",\"Use a cool mist humidifier\",\"Monitor breathing difficulty\",\"Deep breathing exercises\"],\"symptoms\":[\"chest pain\"]}', 'bot', 'Pneumonia', 'Medium', 12, 0, '\"{\\\"symptoms\\\":[\\\"chest pain\\\"],\\\"recommendations\\\":[\\\"URGENT: Seek immediate medical care\\\",\\\"Take antibiotics as prescribed - complete full course\\\",\\\"Get plenty of rest\\\",\\\"Stay hydrated\\\",\\\"Use a cool mist humidifier\\\",\\\"Monitor breathing difficulty\\\",\\\"Deep breathing exercises\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"URGENT: Seek immediate medical care\\\",\\\"Take antibiotics as prescribed - complete full course\\\",\\\"Get plenty of rest\\\",\\\"Stay hydrated\\\",\\\"Use a cool mist humidifier\\\",\\\"Monitor breathing difficulty\\\",\\\"Deep breathing exercises\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:57:20', '2026-07-22 11:57:20'),
(139, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'STROKE', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:57:34', '2026-07-22 11:57:34'),
(140, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I\'ve analyzed your symptoms, but I need more information.\n\nTo help you better, please tell me:\n• How long have you had these symptoms?\n• Are there any additional symptoms?\n• How severe are they?\n\nAlso, consider seeing a doctor for a proper diagnosis.', '{\"disease\":\"Unknown\",\"risk\":\"High\",\"confidence\":0,\"emergency\":true,\"recommendations\":[\"Consult a healthcare professional for proper diagnosis\",\"Monitor your symptoms and note any changes\",\"Stay hydrated and get adequate rest\",\"Keep track of your symptoms for the doctor\"],\"symptoms\":[]}', 'bot', 'Unknown', 'High', 0, 1, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[\\\"Consult a healthcare professional for proper diagnosis\\\",\\\"Monitor your symptoms and note any changes\\\",\\\"Stay hydrated and get adequate rest\\\",\\\"Keep track of your symptoms for the doctor\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:57:34', '2026-07-22 11:57:34'),
(141, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '⚠️ Unable to connect to the AI server. Please check your connection and try again.', '{\"error\":\"SQLSTATE[42S22]: Column not found: 1054 Unknown column \'severity\' in \'field list\' (Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: medaware, SQL: insert into `alerts` (`user_id`, `severity`, `message`, `status`, `updated_at`, `created_at`) values (9, Critical, \\ud83d\\udea8 CRITICAL ALERT: Possible Unknown detected.\\nSymptoms: \\n\\nI\'ve analyzed your symptoms, but I need more information.\\n\\nTo help you better, please tell me:\\n\\u2022 How long have you had these symptoms?\\n\\u2022 Are there any additional symptoms?\\n\\u2022 How severe are they?\\n\\nAlso, consider seeing a doctor for a proper diagnosis., active, 2026-07-22 17:27:34, 2026-07-22 17:27:34))\"}', 'bot', NULL, NULL, NULL, 0, '\"{\\\"error\\\":\\\"SQLSTATE[42S22]: Column not found: 1054 Unknown column \'severity\' in \'field list\' (Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: medaware, SQL: insert into `alerts` (`user_id`, `severity`, `message`, `status`, `updated_at`, `created_at`) values (9, Critical, \\\\ud83d\\\\udea8 CRITICAL ALERT: Possible Unknown detected.\\\\nSymptoms: \\\\n\\\\nI\'ve analyzed your symptoms, but I need more information.\\\\n\\\\nTo help you better, please tell me:\\\\n\\\\u2022 How long have you had these symptoms?\\\\n\\\\u2022 Are there any additional symptoms?\\\\n\\\\u2022 How severe are they?\\\\n\\\\nAlso, consider seeing a doctor for a proper diagnosis., active, 2026-07-22 17:27:34, 2026-07-22 17:27:34))\\\"}\"', '2026-07-22 11:57:35', '2026-07-22 11:57:35'),
(142, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'CANT BREATH', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:57:39', '2026-07-22 11:57:39'),
(143, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🤔 I couldn\'t identify any medical symptoms.\n\nPlease describe your symptoms clearly.\n\n**Example formats:**\n• I have fever and cough\n• My ear hurts\n• I have chest pain\n• I feel dizzy and vomiting', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:57:39', '2026-07-22 11:57:39'),
(144, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'LOSS OF BREATH', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:57:52', '2026-07-22 11:57:52'),
(145, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🤔 I couldn\'t identify any medical symptoms.\n\nPlease describe your symptoms clearly.\n\n**Example formats:**\n• I have fever and cough\n• My ear hurts\n• I have chest pain\n• I feel dizzy and vomiting', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:57:52', '2026-07-22 11:57:52'),
(146, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'BLEEDING', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:58:17', '2026-07-22 11:58:17'),
(147, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '# Urgent Warning\n\n⚠️ **URGENT MEDICAL ATTENTION NEEDED**  \n⚠️ **Detected Disease:** Dengue  \n⚠️ **Recommended Actions:**  \n1. 🏥 **Visit the nearest hospital emergency room**  \n2. 📞 **Call your doctor immediately**  \n3. 📋 **Monitor your condition closely**  \n4. 🚑 **Call 108 if symptoms worsen**  \n\n⚠️ **Emergency Contact:**  \n• 📱 **108** - Ambulance Service  \n• 📱 **112** - All Emergencies  \n• 🏥 **Visit nearest hospital**  \n\n⚠️ **Your health matters - please take action!**', '{\"disease\":\"Dengue\",\"risk\":\"Medium\",\"confidence\":9,\"emergency\":false,\"recommendations\":[\"Seek immediate medical attention\",\"Monitor platelet count regularly\",\"Stay hydrated - drink plenty of fluids\",\"Get adequate rest\",\"Take prescribed medication\",\"Keep mosquito nets to prevent further spread\",\"Consult a healthcare professional within 24-48 hours\",\"Rest and stay hydrated\",\"Track your symptoms\",\"Avoid strenuous activities\",\"Seek immediate medical attention\",\"Monitor platelet count regularly\",\"Stay hydrated - drink plenty of fluids\",\"Get adequate rest\",\"Take prescribed medication\",\"Keep mosquito nets to prevent further spread\"],\"symptoms\":[\"bleeding (similar to bleeding gums)\"]}', 'bot', 'Dengue', 'Medium', 9, 0, '\"{\\\"symptoms\\\":[\\\"bleeding (similar to bleeding gums)\\\"],\\\"recommendations\\\":[\\\"Seek immediate medical attention\\\",\\\"Monitor platelet count regularly\\\",\\\"Stay hydrated - drink plenty of fluids\\\",\\\"Get adequate rest\\\",\\\"Take prescribed medication\\\",\\\"Keep mosquito nets to prevent further spread\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Seek immediate medical attention\\\",\\\"Monitor platelet count regularly\\\",\\\"Stay hydrated - drink plenty of fluids\\\",\\\"Get adequate rest\\\",\\\"Take prescribed medication\\\",\\\"Keep mosquito nets to prevent further spread\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:58:17', '2026-07-22 11:58:17'),
(148, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'typhoid', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 11:59:22', '2026-07-22 11:59:22'),
(149, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '🤔 I couldn\'t identify any medical symptoms.\n\nPlease describe your symptoms clearly.\n\n**Example formats:**\n• I have fever and cough\n• My ear hurts\n• I have chest pain\n• I feel dizzy and vomiting', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 11:59:22', '2026-07-22 11:59:22'),
(150, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'I have fever and loss of taste', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 12:01:08', '2026-07-22 12:01:08'),
(151, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', '# Urgent Warning\n\n⚠️ **URGENT MEDICAL ATTENTION NEEDED**  \n⚠️ **Detected Disease:** COVID-19  \n⚠️ **Recommended Actions:**  \n1. 🏥 **Visit the nearest hospital emergency room**  \n2. 📞 **Call your doctor immediately**  \n3. 📋 **Monitor your condition closely**  \n4. 🚑 **Call 108 if symptoms worsen**  \n\n⚠️ **Emergency Contact:**  \n• 📱 **108** - Ambulance Service  \n• 📱 **112** - All Emergencies  \n• 🏥 **Visit nearest hospital**  \n\n⚠️ **Your health matters - please take action!**', '{\"disease\":\"COVID-19\",\"risk\":\"Medium\",\"confidence\":20,\"emergency\":false,\"recommendations\":[\"Isolate yourself immediately\",\"Wear a face mask around others\",\"Seek medical advice immediately\",\"Monitor oxygen levels\",\"Stay hydrated and rest\",\"Inform your contacts about possible exposure\",\"Follow local health guidelines\",\"Consult a healthcare professional within 24-48 hours\",\"Rest and stay hydrated\",\"Track your symptoms\",\"Avoid strenuous activities\",\"Isolate yourself immediately\",\"Wear a face mask around others\",\"Seek medical advice immediately\",\"Monitor oxygen levels\",\"Stay hydrated and rest\",\"Inform your contacts about possible exposure\",\"Follow local health guidelines\"],\"symptoms\":[\"fever\",\"loss of taste\"]}', 'bot', 'COVID-19', 'Medium', 20, 0, '\"{\\\"symptoms\\\":[\\\"fever\\\",\\\"loss of taste\\\"],\\\"recommendations\\\":[\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\"],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 12:01:08', '2026-07-22 12:01:08'),
(152, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'diet', '', 'user', NULL, NULL, NULL, 0, '\"{\\\"source\\\":\\\"web\\\"}\"', '2026-07-22 12:02:56', '2026-07-22 12:02:56'),
(153, 9, '83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c', 'Healthy eating doesn\'t have to be boring! 🍎 Try incorporating:\n• Colorful veggies\n• Lean proteins\n• Healthy fats like avocado\n• Whole grains\n• Plenty of herbs and spices\n\nYour body will thank you! 💚', '{\"disease\":null,\"risk\":\"Low\",\"confidence\":null,\"emergency\":false,\"recommendations\":[],\"symptoms\":[]}', 'bot', NULL, 'Low', NULL, 0, '\"{\\\"symptoms\\\":[],\\\"recommendations\\\":[],\\\"session_id\\\":\\\"83e46861-4eb2-4c1d-a535-2d0e5f3e0c4c\\\"}\"', '2026-07-22 12:02:57', '2026-07-22 12:02:57');

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `season` enum('winter','summer','monsoon','general') DEFAULT 'general',
  `severity` enum('mild','moderate','critical') DEFAULT 'moderate',
  `description` text DEFAULT NULL,
  `symptoms` text DEFAULT NULL,
  `precautions` text DEFAULT NULL,
  `medicines` text DEFAULT NULL,
  `doctor_advice` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diseases`
--

INSERT INTO `diseases` (`id`, `name`, `specialization`, `category`, `season`, `severity`, `description`, `symptoms`, `precautions`, `medicines`, `doctor_advice`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Common Cold', 'General Medicine', 'respiratory', 'winter', 'mild', 'Viral infection of upper respiratory tract', 'Runny nose, Sneezing, Sore throat, Cough, Mild headache', 'Wash hands frequently, Avoid close contact, Cover mouth when coughing', 'Paracetamol, Antihistamines, Decongestants, Cough syrups', 'If symptoms persist beyond 10 days, consult a doctor', '🤧', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(2, 'Influenza', 'General Medicine', 'respiratory', 'winter', 'moderate', 'Highly contagious viral infection affecting respiratory system', 'High fever, Body aches, Fatigue, Dry cough, Sore throat, Headache', 'Get flu vaccine, Wash hands regularly, Avoid crowded places', 'Antiviral drugs, Paracetamol, Ibuprofen, Cough suppressants', 'Seek immediate medical attention if you experience difficulty breathing', '🤒', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(3, 'Pneumonia', 'Pulmonology', 'respiratory', 'winter', 'critical', 'Infection that inflames air sacs in one or both lungs', 'Chest pain when breathing, Cough with phlegm, High fever, Chills, Shortness of breath', 'Get pneumococcal vaccine, Avoid smoking, Practice good hygiene', 'Antibiotics, Antiviral drugs, Fever reducers, Cough medicine', 'Pneumonia can be life-threatening. Seek immediate medical care', '🫁', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(4, 'Bronchitis', 'Pulmonology', 'respiratory', 'winter', 'moderate', 'Inflammation of the bronchial tubes', 'Cough with mucus, Fatigue, Shortness of breath, Slight fever, Chest discomfort', 'Avoid smoking, Get flu vaccine, Wash hands regularly, Wear mask in cold weather', 'Cough suppressants, Bronchodilators, Anti-inflammatory drugs, Antibiotics', 'See a doctor if cough lasts more than 3 weeks', '🫁', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(5, 'Asthma', 'Pulmonology', 'respiratory', 'general', 'moderate', 'Chronic lung condition causing breathing difficulties', 'Wheezing, Shortness of breath, Chest tightness, Coughing attacks, Difficulty sleeping', 'Avoid triggers, Take prescribed medication, Use inhaler correctly, Avoid smoke', 'Inhalers, Bronchodilators, Anti-inflammatory drugs, Allergy medications', 'If your symptoms worsen, see your doctor immediately', '🌬️', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(6, 'Summer Allergies', 'Allergy & Immunology', 'respiratory', 'summer', 'mild', 'Allergic reactions triggered by summer allergens', 'Sneezing, Runny nose, Itchy eyes, Coughing, Wheezing, Skin rash', 'Stay indoors on high pollen days, Use air purifiers, Wash after outdoor activities', 'Antihistamines, Nasal sprays, Eye drops, Allergy shots', 'If over-the-counter medications don\'t help, consult an allergist', '🤧', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(7, 'Heart Disease', 'Cardiology', 'heart', 'general', 'critical', 'Conditions affecting the heart and blood vessels', 'Chest pain, Shortness of breath, Palpitations, Fatigue, Dizziness, Swelling in legs', 'Healthy diet, Regular exercise, Quit smoking, Limit alcohol, Manage stress', 'Blood pressure medications, Cholesterol medications, Blood thinners, Nitroglycerin', 'Seek emergency care for chest pain or symptoms of a heart attack', '❤️', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(8, 'High Blood Pressure', 'Cardiology', 'heart', 'general', 'moderate', 'Elevated blood pressure leading to health complications', 'Usually asymptomatic, Severe headaches, Shortness of breath, Nosebleeds, Dizziness', 'Reduce salt intake, Regular exercise, Healthy diet, Limit alcohol, Manage stress', 'ACE inhibitors, Beta blockers, Diuretics, Calcium channel blockers', 'Regular monitoring and medication compliance are essential', '🫀', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(9, 'Stroke', 'Neurology', 'neurological', 'general', 'critical', 'Medical emergency caused by interrupted blood supply to the brain', 'Face drooping, Arm weakness, Speech difficulty, Confusion, Trouble walking', 'Control blood pressure, Exercise regularly, Healthy diet, Quit smoking', 'Blood thinners, Thrombolytics, Antiplatelet drugs, Antihypertensives', 'Stroke is a medical emergency. Call emergency services immediately', '🧠', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(10, 'Migraine', 'Neurology', 'neurological', 'general', 'moderate', 'Severe headache with other neurological symptoms', 'Severe headache, Nausea, Vomiting, Sensitivity to light, Visual disturbances', 'Avoid triggers, Regular sleep schedule, Stress management, Stay hydrated', 'Pain relievers, Triptans, Anti-nausea drugs, Preventive medications', 'If you experience severe migraines, consult a neurologist', '🤕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(11, 'Epilepsy', 'Neurology', 'neurological', 'general', 'moderate', 'Neurological disorder causing seizures', 'Seizures, Confusion, Staring spells, Jerking movements, Loss of consciousness', 'Take medication regularly, Avoid triggers, Get enough sleep, Avoid alcohol', 'Anticonvulsants, Anti-seizure medications', 'If you have seizures, consult a neurologist for proper diagnosis', '🧠', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(12, 'Alzheimer\'s Disease', 'Neurology', 'neurological', 'general', 'critical', 'Progressive brain disorder affecting memory and thinking', 'Memory loss, Confusion, Difficulty thinking, Behavior changes, Personality changes', 'Healthy diet, Regular exercise, Cognitive activities, Social engagement', 'Cholinesterase inhibitors, Memantine, Antidepressants', 'If you or a family member shows signs of memory loss, consult a neurologist', '🧠', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(13, 'Parkinson\'s Disease', 'Neurology', 'neurological', 'general', 'moderate', 'Progressive nervous system disorder affecting movement', 'Tremors, Slowed movement, Rigid muscles, Impaired posture, Speech changes', 'Exercise regularly, Physical therapy, Speech therapy, Healthy diet', 'Levodopa, Dopamine agonists, MAO-B inhibitors, Physical therapy', 'Consult a neurologist if you notice symptoms', '🧠', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(14, 'Depression', 'Psychiatry', 'neurological', 'general', 'moderate', 'Mental health disorder affecting mood and daily life', 'Low mood, Loss of interest, Fatigue, Sleep problems, Weight changes', 'Seek professional help, Exercise regularly, Healthy diet, Social connections', 'Antidepressants, Therapy, Counseling, Support groups', 'Depression is treatable. Seek help from a mental health professional', '😔', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(15, 'Anxiety Disorder', 'Psychiatry', 'neurological', 'general', 'mild', 'Mental health condition causing excessive worry', 'Excessive worry, Restlessness, Fatigue, Difficulty concentrating, Irritability', 'Therapy, Stress management, Regular exercise, Adequate sleep, Avoid caffeine', 'Anti-anxiety medications, SSRIs, Therapy, Counseling', 'If anxiety interferes with your daily life, consult a mental health professional', '😰', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(16, 'Seasonal Affective Disorder', 'Psychiatry', 'neurological', 'winter', 'mild', 'Depression related to seasonal changes', 'Low mood, Loss of interest, Fatigue, Sleep problems, Weight gain, Social withdrawal', 'Light therapy, Regular exercise, Vitamin D supplements, Social activities', 'Antidepressants, Vitamin D supplements, Melatonin', 'If you experience seasonal depression, consult a mental health professional', '😔', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(17, 'Osteoarthritis', 'Orthopedics', 'joints', 'general', 'moderate', 'Degenerative joint disease causing pain and stiffness', 'Joint pain, Stiffness, Reduced flexibility, Swelling, Joint deformity', 'Maintain healthy weight, Exercise regularly, Physical therapy, Joint protection', 'Pain relievers, Anti-inflammatory drugs, Topical creams, Joint injections', 'If joint pain interferes with daily activities, consult an orthopedic specialist', '🦴', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(18, 'Rheumatoid Arthritis', 'Rheumatology', 'joints', 'general', 'moderate', 'Autoimmune disease causing joint inflammation', 'Joint pain and swelling, Stiffness especially mornings, Fatigue, Fever', 'Physical therapy, Regular exercise, Medication compliance, Stress management', 'Anti-inflammatory drugs, DMARDs, Biologics, Pain relievers', 'Early diagnosis and treatment can prevent joint damage', '🦴', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(19, 'Gout', 'Rheumatology', 'joints', 'general', 'moderate', 'Arthritis caused by uric acid crystals', 'Joint pain usually big toe, Swelling, Redness, Heat in joint, Limited range of motion', 'Diet changes, Limit alcohol, Stay hydrated, Maintain healthy weight', 'Anti-inflammatory drugs, Uric acid-lowering medications, Pain relievers', 'If you have symptoms of gout, consult a doctor for proper diagnosis', '🦶', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(20, 'Osteoporosis', 'Orthopedics', 'joints', 'general', 'moderate', 'Brittle bone condition causing fractures', 'No symptoms early, Bone fractures easily, Back pain, Loss of height, Stooped posture', 'Calcium-rich diet, Vitamin D, Weight-bearing exercises, Fall prevention', 'Bisphosphonates, Calcium supplements, Vitamin D, Hormone therapy', 'Get bone density tests regularly, especially if you\'re over 50', '🦴', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(21, 'Arthritis (Winter)', 'Rheumatology', 'joints', 'winter', 'moderate', 'Joint pain and stiffness worsens in cold weather', 'Joint pain, Stiffness, Swelling in joints, Reduced range of motion', 'Keep warm, Exercise regularly, Maintain healthy weight, Warm baths', 'Pain relievers, Anti-inflammatory drugs, Topical creams, Hot packs', 'If joint pain is severe or affects daily activities, consult a rheumatologist', '🦴', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(22, 'Hepatitis A', 'Gastroenterology', 'digestive', 'monsoon', 'moderate', 'Viral liver infection from contaminated food and water', 'Jaundice, Dark urine, Abdominal pain, Nausea, Fatigue, Loss of appetite', 'Hepatitis A vaccine, Boil water, Wash hands, Avoid raw food', 'Rest, Hydration, Pain relievers, Nutritional support', 'If you have jaundice or persistent symptoms, consult a gastroenterologist', '🫘', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(23, 'Hepatitis B', 'Gastroenterology', 'sexual', 'general', 'critical', 'Viral infection affecting the liver, spread through bodily fluids', 'Jaundice, Dark urine, Abdominal pain, Nausea, Fatigue, Joint pain', 'Hepatitis B vaccine, Use condoms, Avoid sharing needles, Regular testing', 'Antiviral drugs, Interferon, Liver transplant (severe cases)', 'Get vaccinated against Hepatitis B. If exposed, seek immediate medical care', '🫘', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(24, 'Food Poisoning', 'Gastroenterology', 'digestive', 'summer', 'moderate', 'Illness caused by contaminated food', 'Nausea, Vomiting, Diarrhea, Stomach pain, Fever, Abdominal cramps', 'Cook food thoroughly, Refrigerate promptly, Wash hands, Avoid raw meats', 'Oral rehydration salts, Anti-diarrheal medication, Probiotics', 'Seek medical help if symptoms are severe or last more than 3 days', '💩', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(25, 'Norovirus', 'Gastroenterology', 'digestive', 'winter', 'moderate', 'Highly contagious virus causing vomiting and diarrhea', 'Nausea, Vomiting, Diarrhea, Stomach cramps, Low-grade fever, Body aches', 'Wash hands thoroughly, Clean contaminated surfaces, Stay home when sick', 'Oral rehydration salts, Anti-nausea medication, Pain relievers', 'Seek medical help if you can\'t keep fluids down or show signs of dehydration', '🤢', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(26, 'Cholera', 'General Medicine', 'digestive', 'monsoon', 'critical', 'Bacterial infection causing severe diarrhea and dehydration', 'Watery diarrhea, Rapid heart rate, Loss of skin elasticity, Dry mouth, Thirst', 'Drink boiled water, Eat fresh hot food, Wash hands frequently', 'Oral rehydration salts, IV fluids, Antibiotics, Zinc supplements', 'Cholera can be fatal within hours. Seek immediate medical help', '💧', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(27, 'Typhoid', 'General Medicine', 'digestive', 'monsoon', 'critical', 'Bacterial infection spread through contaminated food and water', 'Prolonged fever, Headache, Abdominal pain, Constipation, Loss of appetite', 'Drink purified water, Wash hands thoroughly, Eat properly cooked food', 'Antibiotics, Paracetamol, IV fluids, Nutritional supplements', 'If fever persists for more than 2 days, seek medical attention', '🤢', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(28, 'Liver Cirrhosis', 'Gastroenterology', 'general', 'general', 'critical', 'Scarring of the liver from long-term damage', 'Fatigue, Bruising easily, Jaundice, Swelling, Confusion, Weight loss', 'Limit alcohol, Hepatitis vaccination, Healthy diet, Regular checkups', 'Treat underlying cause, Medications for complications, Liver transplant', 'If you have risk factors, get regular liver function tests', '🫘', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(29, 'Chronic Kidney Disease', 'Nephrology', 'general', 'general', 'critical', 'Progressive loss of kidney function', 'Fatigue, Swelling in legs, Shortness of breath, Nausea, Confusion', 'Control blood pressure, Manage diabetes, Healthy diet, Stay hydrated', 'Blood pressure medications, Diabetes medications, Iron supplements', 'Regular kidney function tests are important', '🫘', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(30, 'Dengue', 'General Medicine', 'seasonal', 'monsoon', 'critical', 'Mosquito-borne viral infection causing high fever', 'High fever 104°F, Severe headache, Joint pain, Nausea, Vomiting, Skin rash', 'Use mosquito nets, Apply mosquito repellent, Remove standing water', 'Paracetamol, Oral rehydration, Pain relievers avoid aspirin, IV fluids', 'Seek immediate medical care if you develop severe abdominal pain', '🦟', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(31, 'Malaria', 'General Medicine', 'seasonal', 'monsoon', 'critical', 'Life-threatening disease from mosquito bites', 'High fever, Chills, Sweating, Headache, Nausea, Vomiting, Muscle pain', 'Sleep under mosquito nets, Use insect repellent, Wear protective clothing', 'Antimalarial drugs, Paracetamol, IV fluids, Blood transfusions', 'Malaria can be fatal if not treated promptly', '🦟', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(32, 'Leptospirosis', 'General Medicine', 'seasonal', 'monsoon', 'critical', 'Bacterial infection from floodwater', 'High fever, Severe headache, Muscle aches, Red eyes, Jaundice, Vomiting', 'Avoid floodwater, Wear protective clothing, Use waterproof footwear', 'Antibiotics, Pain relievers, IV fluids, Kidney support', 'Seek immediate medical care if you\'ve been exposed to floodwater', '💧', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(33, 'Viral Fever', 'General Medicine', 'seasonal', 'monsoon', 'moderate', 'Common viral infection during monsoon season', 'Fever, Body aches, Fatigue, Headache, Loss of appetite, Mild cough', 'Rest, Hydration, Balanced diet, Avoid crowded places, Wash hands', 'Paracetamol, Antipyretics, Antihistamines, Vitamin C supplements', 'If fever lasts more than 3 days, consult a doctor', '🤒', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(34, 'Heat Stroke', 'Emergency Medicine', 'seasonal', 'summer', 'critical', 'Most severe heat-related illness requiring emergency treatment', 'Very high body temperature 104°F+, Hot dry skin, Rapid pulse, Confusion', 'Limit outdoor activity, Stay hydrated, Wear light clothing, Never leave anyone in parked car', 'Emergency cooling treatments, IV fluids, Emergency medical care', 'Heat stroke is a medical emergency. Call emergency services immediately', '🔥', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(35, 'Heat Exhaustion', 'Emergency Medicine', 'seasonal', 'summer', 'moderate', 'Heat-related illness caused by excessive heat exposure', 'Heavy sweating, Pale skin, Muscle cramps, Nausea, Headache, Dizziness', 'Stay hydrated, Avoid direct sun, Wear light clothing, Take cool showers', 'Oral rehydration salts, Electrolyte drinks, Pain relievers', 'If symptoms don\'t improve within an hour, seek immediate medical help', '🌡️', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(36, 'Dehydration', 'General Medicine', 'seasonal', 'summer', 'moderate', 'Body loses more fluid than it takes in', 'Excessive thirst, Dry mouth, Dark urine, Fatigue, Dizziness, Decreased urination', 'Drink water regularly, Avoid caffeine, Eat water-rich fruits', 'Oral rehydration solutions, Electrolyte drinks, IV fluids', 'Seek medical help if you can\'t keep fluids down', '💧', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(37, 'Sunburn', 'Dermatology', 'seasonal', 'summer', 'mild', 'Skin damage from excessive UV exposure', 'Red skin, Pain, Swelling, Blistering, Skin peeling, Headache, Fever', 'Use sunscreen, Avoid peak sun hours, Wear protective clothing, Seek shade', 'Aloe vera, Pain relievers, Cool compresses, Hydrocortisone cream', 'Seek medical care if you develop severe sunburn with fever', '☀️', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(38, 'Skin Infections', 'Dermatology', 'seasonal', 'summer', 'moderate', 'Bacterial or fungal infections of the skin', 'Redness, Itching, Rash, Blistering, Swelling, Pain, Discharge', 'Keep skin dry, Wear breathable clothing, Avoid sharing personal items', 'Antifungal creams, Antibiotic ointments, Antihistamines, Corticosteroids', 'If infection doesn\'t improve or worsens, consult a dermatologist', '🦠', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(39, 'Athlete\'s Foot', 'Dermatology', 'seasonal', 'summer', 'mild', 'Fungal infection of the feet', 'Itching, Burning, Peeling skin, Cracked skin, Blisters', 'Keep feet dry, Wear breathable shoes, Avoid walking barefoot in public', 'Antifungal creams, Powders, Sprays, Medicated foot powder', 'If infection doesn\'t improve with over-the-counter treatments, see a doctor', '🦶', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(40, 'Hypothermia', 'Emergency Medicine', 'seasonal', 'winter', 'critical', 'Dangerous drop in body temperature', 'Shivering, Slurred speech, Clumsiness, Confusion, Lack of coordination', 'Dress warmly, Layer clothing, Stay dry, Avoid prolonged cold exposure', 'Emergency medical care, Warm fluids, Warming blankets', 'Hypothermia is a medical emergency. Call emergency services immediately', '🥶', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(41, 'Fungal Infections', 'Dermatology', 'seasonal', 'monsoon', 'mild', 'Fungal growth due to humidity', 'Itching, Redness, Flaking skin, Cracked skin, Discoloration, Blisters', 'Keep skin dry, Wear loose clothing, Avoid sharing towels', 'Antifungal creams, Antifungal powder, Antifungal shampoos', 'If infection doesn\'t improve with over-the-counter treatment, consult a doctor', '🍄', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(42, 'HIV/AIDS', 'Infectious Disease', 'sexual', 'general', 'critical', 'Virus that attacks the immune system', 'Fever, Fatigue, Swollen lymph nodes, Weight loss, Night sweats, Rash', 'Use condoms, Get tested regularly, Avoid sharing needles', 'Antiretroviral therapy (ART), PrEP, PEP, HIV medications', 'HIV is manageable with proper treatment. Regular testing is crucial', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(43, 'STDs/STIs', 'Infectious Disease', 'sexual', 'general', 'moderate', 'Infections transmitted through sexual contact', 'Unusual discharge, Pain during sex, Genital sores, Itching, Painful urination', 'Use condoms, Get tested regularly, Communicate with partners, Vaccinations', 'Antibiotics, Antiviral drugs, Antifungal medications, Topical treatments', 'If you have any symptoms, get tested and treated immediately', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(44, 'Genital Herpes', 'Infectious Disease', 'sexual', 'general', 'moderate', 'Viral infection causing genital sores', 'Painful blisters, Genital sores, Itching, Burning sensation, Flu-like symptoms', 'Use condoms, Avoid sexual contact during outbreaks, Communicate with partners', 'Antiviral drugs (Acyclovir, Valacyclovir), Pain relievers, Topical creams', 'Consult a doctor for proper diagnosis and treatment', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(45, 'Syphilis', 'Infectious Disease', 'sexual', 'general', 'moderate', 'Bacterial infection spread through sexual contact', 'Painless sore, Rash, Hair loss, Fever, Swollen lymph nodes, Fatigue', 'Use condoms, Get tested regularly, Safe sex practices, Regular screening', 'Antibiotics (Penicillin), Pain relievers', 'Syphilis is curable with early treatment. Get tested if you suspect exposure', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(46, 'Gonorrhea', 'Infectious Disease', 'sexual', 'general', 'moderate', 'Bacterial infection spread through sexual contact', 'Painful urination, Abnormal discharge, Testicular pain, Rectal pain', 'Use condoms, Get tested regularly, Safe sex practices, Regular screening', 'Antibiotics, Pain relievers', 'Gonorrhea is treatable with antibiotics. Get tested if you have symptoms', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(47, 'Chlamydia', 'Infectious Disease', 'sexual', 'general', 'moderate', 'Common sexually transmitted bacterial infection', 'Painful urination, Abnormal discharge, Pelvic pain, Pain during sex', 'Use condoms, Get tested regularly, Safe sex practices, Regular screening', 'Antibiotics, Pain relievers', 'Chlamydia is treatable with antibiotics. Regular testing is important', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(48, 'HPV', 'Infectious Disease', 'sexual', 'general', 'mild', 'Viral infection causing genital warts', 'Genital warts, Itching, Discomfort, Bleeding during sex', 'HPV vaccine, Use condoms, Regular screening, Safe sex practices', 'Topical treatments, Cryotherapy, Laser treatment, Surgical removal', 'Get the HPV vaccine for prevention. If you have symptoms, consult a doctor', '💕', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(49, 'Diabetes', 'Endocrinology', 'general', 'general', 'moderate', 'Chronic condition affecting blood sugar levels', 'Frequent urination, Excessive thirst, Unexplained weight loss, Fatigue', 'Balanced diet, Regular exercise, Monitor blood sugar, Medication compliance', 'Insulin, Metformin, Sulfonylureas, GLP-1 agonists', 'Regular monitoring and doctor visits are essential for diabetes management', '🩸', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(50, 'Obesity', 'Endocrinology', 'general', 'general', 'moderate', 'Excessive body fat with health risks', 'Excess body fat, BMI > 30, Breathing problems, Joint pain, Fatigue', 'Healthy eating, Regular exercise, Portion control, Limit sugar', 'Weight loss medications, Lifestyle changes, Surgery (severe cases)', 'Maintaining a healthy weight is crucial for overall health', '⚖️', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(51, 'Thyroid Disorders', 'Endocrinology', 'general', 'general', 'moderate', 'Conditions affecting the thyroid gland', 'Weight changes, Temperature sensitivity, Fatigue, Mood changes, Hair loss', 'Regular checkups, Healthy diet, Medication compliance, Stress management', 'Thyroid hormone replacement, Antithyroid medications, Beta blockers', 'If you have symptoms, get your thyroid levels checked', '🦋', '2026-07-22 13:53:32', '2026-07-22 13:53:32'),
(52, 'Cancer', 'Oncology', 'general', 'general', 'critical', 'Abnormal cell growth that can spread to other parts of the body', 'Unexplained weight loss, Persistent fatigue, Pain, Skin changes, Bowel changes', 'Avoid tobacco, Limit alcohol, Healthy diet, Regular exercise, Sun protection', 'Chemotherapy, Radiation therapy, Immunotherapy, Targeted therapy', 'Early detection significantly improves treatment outcomes', '🎗️', '2026-07-22 13:53:32', '2026-07-22 13:53:32');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) NOT NULL,
  `hospital_id` bigint(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `experience` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `hospital_id`, `name`, `specialization`, `phone`, `experience`, `created_at`, `email`) VALUES
(1, 1, 'Dr. Raj Mehta', 'General Physician', '9999991111', NULL, '2026-07-13 16:24:17', 'raj@hospital.com'),
(2, 2, 'Dr. Neha Shah', 'Cardiologist', '9999992222', NULL, '2026-07-13 16:24:17', 'neha@hospital.com'),
(3, 3, 'Dr. Amit Patel', 'Neurologist', '9999993333', NULL, '2026-07-13 16:24:17', 'amit@hospital.com'),
(4, 1, 'Dr. Rajesh Shah', 'Cardiology', '079-6630-0101', 18, '2026-07-22 13:39:52', 'dr.rajesh.shah@apollo.com'),
(5, 1, 'Dr. Meera Patel', 'Neurology', '079-6630-0102', 15, '2026-07-22 13:39:52', 'dr.meera.patel@apollo.com'),
(6, 1, 'Dr. Sanjay Gupta', 'Orthopedics', '079-6630-0103', 20, '2026-07-22 13:39:52', 'dr.sanjay.gupta@apollo.com'),
(7, 1, 'Dr. Anita Sharma', 'Pediatrics', '079-6630-0104', 12, '2026-07-22 13:39:52', 'dr.anita.sharma@apollo.com'),
(8, 1, 'Dr. Vikram Singh', 'Oncology', '079-6630-0105', 16, '2026-07-22 13:39:52', 'dr.vikram.singh@apollo.com'),
(9, 2, 'Dr. Nilesh Patel', 'Cardiology', '079-4804-0201', 14, '2026-07-22 13:39:52', 'dr.nilesh.patel@sterling.com'),
(10, 2, 'Dr. Priya Mehta', 'Gynecology', '079-4804-0202', 11, '2026-07-22 13:39:52', 'dr.priya.mehta@sterling.com'),
(11, 2, 'Dr. Arvind Kumar', 'General Surgery', '079-4804-0203', 22, '2026-07-22 13:39:52', 'dr.arvind.kumar@sterling.com'),
(12, 2, 'Dr. Swati Desai', 'Dermatology', '079-4804-0204', 9, '2026-07-22 13:39:52', 'dr.swati.desai@sterling.com'),
(13, 2, 'Dr. Rakesh Joshi', 'Urology', '079-4804-0205', 13, '2026-07-22 13:39:52', 'dr.rakesh.joshi@sterling.com'),
(14, 3, 'Dr. Ketan Shah', 'Cardiology', '079-7180-0301', 17, '2026-07-22 13:39:52', 'dr.ketan.shah@zydus.com'),
(15, 3, 'Dr. Reena Patel', 'Neurology', '079-7180-0302', 10, '2026-07-22 13:39:52', 'dr.reena.patel@zydus.com'),
(16, 3, 'Dr. Mahesh Trivedi', 'Orthopedics', '079-7180-0303', 19, '2026-07-22 13:39:52', 'dr.mahesh.trivedi@zydus.com'),
(17, 3, 'Dr. Jyoti Modi', 'Pediatrics', '079-7180-0304', 8, '2026-07-22 13:39:52', 'dr.jyoti.modi@zydus.com'),
(18, 3, 'Dr. Hemant Shah', 'Oncology', '079-7180-0305', 21, '2026-07-22 13:39:52', 'dr.hemant.shah@zydus.com'),
(19, 4, 'Dr. Bhavesh Patel', 'Orthopedics', '079-4001-0401', 15, '2026-07-22 13:39:52', 'dr.bhavesh.patel@shalby.com'),
(20, 4, 'Dr. Neha Shah', 'Gynecology', '079-4001-0402', 7, '2026-07-22 13:39:52', 'dr.neha.shah@shalby.com'),
(21, 4, 'Dr. Pankaj Dave', 'Cardiology', '079-4001-0403', 12, '2026-07-22 13:39:52', 'dr.pankaj.dave@shalby.com'),
(22, 4, 'Dr. Dimple Mehta', 'Dermatology', '079-4001-0404', 6, '2026-07-22 13:39:52', 'dr.dimple.mehta@shalby.com'),
(23, 5, 'Dr. Rajiv Gandhi', 'Cardiology', '079-4020-0501', 25, '2026-07-22 13:39:52', 'dr.rajiv.gandhi@shalby.com'),
(24, 5, 'Dr. Sunita Patel', 'Neurology', '079-4020-0502', 14, '2026-07-22 13:39:52', 'dr.sunita.patel@shalby.com'),
(25, 5, 'Dr. Deepak Shah', 'Orthopedics', '079-4020-0503', 18, '2026-07-22 13:39:52', 'dr.deepak.shah@shalby.com'),
(26, 5, 'Dr. Kavita Sharma', 'Pediatrics', '079-4020-0504', 10, '2026-07-22 13:39:52', 'dr.kavita.sharma@shalby.com'),
(27, 6, 'Dr. Ashok Patel', 'General Medicine', '079-2268-0601', 30, '2026-07-22 13:39:52', 'dr.ashok.patel@civil.gov.in'),
(28, 6, 'Dr. Bina Shah', 'Gynecology', '079-2268-0602', 25, '2026-07-22 13:39:52', 'dr.bina.shah@civil.gov.in'),
(29, 6, 'Dr. Chandrakant Mehta', 'Surgery', '079-2268-0603', 28, '2026-07-22 13:39:52', 'dr.chandrakant.mehta@civil.gov.in'),
(30, 6, 'Dr. Disha Trivedi', 'Pediatrics', '079-2268-0604', 20, '2026-07-22 13:39:52', 'dr.disha.trivedi@civil.gov.in'),
(31, 6, 'Dr. Eknath Patel', 'Orthopedics', '079-2268-0605', 22, '2026-07-22 13:39:52', 'dr.eknath.patel@civil.gov.in'),
(32, 7, 'Dr. Falguni Shah', 'Cardiology', '079-4200-0701', 16, '2026-07-22 13:39:52', 'dr.falguni.shah@cims.com'),
(33, 7, 'Dr. Gaurang Patel', 'Neurology', '079-4200-0702', 13, '2026-07-22 13:39:52', 'dr.gaurang.patel@cims.com'),
(34, 7, 'Dr. Hetal Mehta', 'Oncology', '079-4200-0703', 11, '2026-07-22 13:39:52', 'dr.hetal.mehta@cims.com'),
(35, 7, 'Dr. Ishwar Desai', 'Urology', '079-4200-0704', 19, '2026-07-22 13:39:52', 'dr.ishwar.desai@cims.com'),
(36, 7, 'Dr. Jigna Shah', 'Dermatology', '079-4200-0705', 8, '2026-07-22 13:39:52', 'dr.jigna.shah@cims.com'),
(37, 8, 'Dr. Kamlesh Patel', 'Cardiology', '079-2658-0801', 23, '2026-07-22 13:39:52', 'dr.kamlesh.patel@apexheart.com'),
(38, 8, 'Dr. Lalita Shah', 'Cardiology', '079-2658-0802', 17, '2026-07-22 13:39:52', 'dr.lalita.shah@apexheart.com'),
(39, 8, 'Dr. Mukesh Dave', 'Cardiac Surgery', '079-2658-0803', 20, '2026-07-22 13:39:52', 'dr.mukesh.dave@apexheart.com'),
(40, 9, 'Dr. Nirav Patel', 'Oncology', '079-4000-0901', 14, '2026-07-22 13:39:52', 'dr.nirav.patel@hcg.com'),
(41, 9, 'Dr. Ojas Shah', 'Radiation Oncology', '079-4000-0902', 10, '2026-07-22 13:39:52', 'dr.ojas.shah@hcg.com'),
(42, 9, 'Dr. Pallavi Mehta', 'Surgical Oncology', '079-4000-0903', 12, '2026-07-22 13:39:52', 'dr.pallavi.mehta@hcg.com'),
(43, 10, 'Dr. Rajan Patel', 'Cardiology', '079-4200-1001', 21, '2026-07-22 13:39:52', 'dr.rajan.patel@marengocims.com'),
(44, 10, 'Dr. Sonal Shah', 'Neurology', '079-4200-1002', 15, '2026-07-22 13:39:52', 'dr.sonal.shah@marengocims.com'),
(45, 10, 'Dr. Tapan Mehta', 'Orthopedics', '079-4200-1003', 18, '2026-07-22 13:39:52', 'dr.tapan.mehta@marengocims.com'),
(46, 11, 'Dr. Urvashi Patel', 'Pediatrics', '079-2900-1101', 9, '2026-07-22 13:39:52', 'dr.urvashi.patel@sunshine.com'),
(47, 11, 'Dr. Vimal Shah', 'General Surgery', '079-2900-1102', 16, '2026-07-22 13:39:52', 'dr.vimal.shah@sunshine.com'),
(48, 11, 'Dr. Yogita Desai', 'Gynecology', '079-2900-1103', 11, '2026-07-22 13:39:52', 'dr.yogita.desai@sunshine.com'),
(49, 12, 'Dr. Alok Patel', 'Cardiology', '079-2324-1201', 19, '2026-07-22 13:39:52', 'dr.alok.patel@adani.com'),
(50, 12, 'Dr. Bhavna Shah', 'Neurology', '079-2324-1202', 13, '2026-07-22 13:39:52', 'dr.bhavna.shah@adani.com'),
(51, 12, 'Dr. Chetan Mehta', 'Orthopedics', '079-2324-1203', 22, '2026-07-22 13:39:52', 'dr.chetan.mehta@adani.com'),
(52, 13, 'Dr. Anup Patel', 'Ophthalmology', '079-2692-1301', 25, '2026-07-22 13:39:52', 'dr.anup.patel@sankara.com'),
(53, 13, 'Dr. Bindi Shah', 'Ophthalmology', '079-2692-1302', 18, '2026-07-22 13:39:52', 'dr.bindi.shah@sankara.com'),
(54, 13, 'Dr. Chirag Dave', 'Ophthalmology', '079-2692-1303', 12, '2026-07-22 13:39:52', 'dr.chirag.dave@sankara.com'),
(55, 14, 'Dr. Dharmesh Patel', 'Orthopedics', '079-4810-1401', 16, '2026-07-22 13:39:52', 'dr.dharmesh.patel@paras.com'),
(56, 14, 'Dr. Ekta Shah', 'Gynecology', '079-4810-1402', 10, '2026-07-22 13:39:52', 'dr.ekta.shah@paras.com'),
(57, 14, 'Dr. Farhan Mehta', 'General Surgery', '079-4810-1403', 14, '2026-07-22 13:39:52', 'dr.farhan.mehta@paras.com'),
(58, 16, 'Dr. Gaurang Patel', 'General Medicine', '079-2324-1601', 27, '2026-07-22 13:39:52', 'dr.gaurang.patel@gandhinagar.gov.in'),
(59, 16, 'Dr. Hina Shah', 'Gynecology', '079-2324-1602', 22, '2026-07-22 13:39:52', 'dr.hina.shah@gandhinagar.gov.in'),
(60, 16, 'Dr. Iqbal Memon', 'Pediatrics', '079-2324-1603', 20, '2026-07-22 13:39:52', 'dr.iqbal.memon@gandhinagar.gov.in'),
(61, 16, 'Dr. Jaya Mehta', 'Dermatology', '079-2324-1604', 15, '2026-07-22 13:39:52', 'dr.jaya.mehta@gandhinagar.gov.in'),
(62, 16, 'Dr. Kaushik Patel', 'Orthopedics', '079-2324-1605', 24, '2026-07-22 13:39:52', 'dr.kaushik.patel@gandhinagar.gov.in'),
(63, 17, 'Dr. Leena Shah', 'Oncology', '079-4000-1701', 13, '2026-07-22 13:39:52', 'dr.leena.shah@hcg-gandhi.com'),
(64, 17, 'Dr. Maulik Patel', 'Radiation Oncology', '079-4000-1702', 9, '2026-07-22 13:39:52', 'dr.maulik.patel@hcg-gandhi.com'),
(65, 17, 'Dr. Nandini Mehta', 'Surgical Oncology', '079-4000-1703', 11, '2026-07-22 13:39:52', 'dr.nandini.mehta@hcg-gandhi.com'),
(66, 18, 'Dr. Omkar Shah', 'Cardiology', '079-2324-1801', 18, '2026-07-22 13:39:52', 'dr.omkar.shah@shrikrishna.com'),
(67, 18, 'Dr. Pooja Patel', 'Neurology', '079-2324-1802', 12, '2026-07-22 13:39:52', 'dr.pooja.patel@shrikrishna.com'),
(68, 18, 'Dr. Ritesh Dave', 'Orthopedics', '079-2324-1803', 16, '2026-07-22 13:39:52', 'dr.ritesh.dave@shrikrishna.com'),
(69, 18, 'Dr. Smita Mehta', 'Pediatrics', '079-2324-1804', 10, '2026-07-22 13:39:52', 'dr.smita.mehta@shrikrishna.com'),
(70, 19, 'Dr. Tanuj Shah', 'General Surgery', '079-2324-1901', 21, '2026-07-22 13:39:52', 'dr.tanuj.shah@sarvodaya.com'),
(71, 19, 'Dr. Uma Patel', 'Gynecology', '079-2324-1902', 17, '2026-07-22 13:39:52', 'dr.uma.patel@sarvodaya.com'),
(72, 19, 'Dr. Varun Mehta', 'Urology', '079-2324-1903', 14, '2026-07-22 13:39:52', 'dr.varun.mehta@sarvodaya.com'),
(73, 21, 'Dr. Yash Shah', 'Cardiology', '079-4804-2101', 15, '2026-07-22 13:39:52', 'dr.yash.shah@sterling-gandhi.com'),
(74, 21, 'Dr. Zeel Patel', 'Dermatology', '079-4804-2102', 8, '2026-07-22 13:39:52', 'dr.zeel.patel@sterling-gandhi.com'),
(75, 21, 'Dr. Amit Desai', 'Orthopedics', '079-4804-2103', 19, '2026-07-22 13:39:52', 'dr.amit.desai@sterling-gandhi.com'),
(76, 21, 'Dr. Bhavika Shah', 'Pediatrics', '079-4804-2104', 11, '2026-07-22 13:39:52', 'dr.bhavika.shah@sterling-gandhi.com'),
(77, 22, 'Dr. Chirag Patel', 'Neurology', '079-2324-2201', 13, '2026-07-22 13:39:52', 'dr.chirag.patel@radiant.com'),
(78, 22, 'Dr. Dinal Shah', 'Gynecology', '079-2324-2202', 9, '2026-07-22 13:39:52', 'dr.dinal.shah@radiant.com'),
(79, 22, 'Dr. Eshan Mehta', 'General Medicine', '079-2324-2203', 16, '2026-07-22 13:39:52', 'dr.eshan.mehta@radiant.com'),
(80, 15, 'Dr. Falak Patel', 'Cardiology', '079-2277-1501', 12, '2026-07-22 13:39:52', 'dr.falak.patel@sushrut.com'),
(81, 15, 'Dr. Gita Shah', 'Pediatrics', '079-2277-1502', 8, '2026-07-22 13:39:52', 'dr.gita.shah@sushrut.com'),
(82, 20, 'Dr. Harish Patel', 'Orthopedics', '079-2288-2001', 14, '2026-07-22 13:39:52', 'dr.harish.patel@ashok.com'),
(83, 20, 'Dr. Isha Mehta', 'Gynecology', '079-2288-2002', 10, '2026-07-22 13:39:52', 'dr.isha.mehta@ashok.com'),
(84, 23, 'Dr. Jagdish Shah', 'Ophthalmology', '079-2656-2301', 22, '2026-07-22 13:39:52', 'dr.jagdish.shah@eyeq.com'),
(85, 23, 'Dr. Komal Patel', 'Ophthalmology', '079-2656-2302', 15, '2026-07-22 13:39:52', 'dr.komal.patel@eyeq.com'),
(86, 24, 'Dr. Lokesh Dave', 'Orthopedics', '079-2680-2401', 18, '2026-07-22 13:39:52', 'dr.lokesh.dave@aarogya.com'),
(87, 24, 'Dr. Mona Shah', 'General Surgery', '079-2680-2402', 12, '2026-07-22 13:39:52', 'dr.mona.shah@aarogya.com'),
(88, 25, 'Dr. Nimesh Patel', 'Neurology', '079-2289-2501', 11, '2026-07-22 13:39:52', 'dr.nimesh.patel@medisurge.com'),
(89, 25, 'Dr. Oshin Mehta', 'Pediatrics', '079-2289-2502', 7, '2026-07-22 13:39:52', 'dr.oshin.mehta@medisurge.com'),
(90, 26, 'Dr. Parth Shah', 'Cardiology', '079-2324-2601', 17, '2026-07-22 13:39:52', 'dr.parth.shah@eye-foundation.com'),
(91, 26, 'Dr. Queen Patel', 'Ophthalmology', '079-2324-2602', 20, '2026-07-22 13:39:52', 'dr.queen.patel@eye-foundation.com'),
(92, 27, 'Dr. Rajesh Mehta', 'Orthopedics', '079-2324-2701', 16, '2026-07-22 13:39:52', 'dr.rajesh.mehta@ortho-centre.com'),
(93, 27, 'Dr. Sheetal Shah', 'Rheumatology', '079-2324-2702', 10, '2026-07-22 13:39:52', 'dr.sheetal.shah@ortho-centre.com'),
(94, 28, 'Dr. Tejas Patel', 'Neurology', '079-2324-2801', 13, '2026-07-22 13:39:52', 'dr.tejas.patel@aarogya-specialty.com'),
(95, 28, 'Dr. Uma Shah', 'Gynecology', '079-2324-2802', 9, '2026-07-22 13:39:52', 'dr.uma.shah@aarogya-specialty.com'),
(96, 29, 'Dr. Viral Mehta', 'General Medicine', '079-2324-2901', 15, '2026-07-22 13:39:52', 'dr.viral.mehta@kudasan.com'),
(97, 29, 'Dr. Wamika Patel', 'Pediatrics', '079-2324-2902', 8, '2026-07-22 13:39:52', 'dr.wamika.patel@kudasan.com'),
(98, 30, 'Dr. Xavier Shah', 'Orthopedics', '079-2324-3001', 12, '2026-07-22 13:39:52', 'dr.xavier.shah@pethapur.com'),
(99, 30, 'Dr. Yashvi Patel', 'Gynecology', '079-2324-3002', 6, '2026-07-22 13:39:52', 'dr.yashvi.patel@pethapur.com'),
(100, 31, 'Dr. Zara Mehta', 'Dermatology', '079-2324-3101', 10, '2026-07-22 13:39:52', 'dr.zara.mehta@sargasan.com'),
(101, 31, 'Dr. Arun Patel', 'General Surgery', '079-2324-3102', 18, '2026-07-22 13:39:52', 'dr.arun.patel@sargasan.com'),
(102, 31, 'Dr. Binita Shah', 'Pediatrics', '079-2324-3103', 14, '2026-07-22 13:39:52', 'dr.binita.shah@sargasan.com'),
(103, 1, 'Dr. Bhavik Patel', 'Cardiac Surgery', '079-6630-0106', 15, '2026-07-22 13:39:52', 'dr.bhavik.patel@apollo.com'),
(104, 1, 'Dr. Chhaya Shah', 'Endocrinology', '079-6630-0107', 10, '2026-07-22 13:39:52', 'dr.chhaya.shah@apollo.com'),
(105, 2, 'Dr. Darshan Mehta', 'Cardiology', '079-4804-0206', 20, '2026-07-22 13:39:52', 'dr.darshan.mehta@sterling.com'),
(106, 2, 'Dr. Esha Patel', 'Neurology', '079-4804-0207', 12, '2026-07-22 13:39:52', 'dr.esha.patel@sterling.com'),
(107, 3, 'Dr. Fenil Shah', 'Orthopedics', '079-7180-0306', 16, '2026-07-22 13:39:52', 'dr.fenil.shah@zydus.com'),
(108, 3, 'Dr. Gopi Patel', 'Oncology', '079-7180-0307', 9, '2026-07-22 13:39:52', 'dr.gopi.patel@zydus.com'),
(109, 6, 'Dr. Hardik Mehta', 'Cardiology', '079-2268-0606', 26, '2026-07-22 13:39:52', 'dr.hardik.mehta@civil.gov.in'),
(110, 6, 'Dr. Isha Shah', 'Neurology', '079-2268-0607', 21, '2026-07-22 13:39:52', 'dr.isha.shah@civil.gov.in'),
(111, 7, 'Dr. Jatin Patel', 'Orthopedics', '079-4200-0706', 17, '2026-07-22 13:39:52', 'dr.jatin.patel@cims.com'),
(112, 7, 'Dr. Kavya Shah', 'Pediatrics', '079-4200-0707', 11, '2026-07-22 13:39:52', 'dr.kavya.shah@cims.com'),
(113, 16, 'Dr. Laxman Mehta', 'Cardiology', '079-2324-1606', 23, '2026-07-22 13:39:52', 'dr.laxman.mehta@gandhinagar.gov.in'),
(114, 16, 'Dr. Mitali Shah', 'Neurology', '079-2324-1607', 18, '2026-07-22 13:39:52', 'dr.mitali.shah@gandhinagar.gov.in'),
(115, 16, 'Dr. Nayan Patel', 'Orthopedics', '079-2324-1608', 20, '2026-07-22 13:39:52', 'dr.nayan.patel@gandhinagar.gov.in');

-- --------------------------------------------------------

--
-- Table structure for table `health_logs`
--

CREATE TABLE `health_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `chat_id` bigint(20) UNSIGNED DEFAULT NULL,
  `disease` varchar(150) NOT NULL,
  `symptoms` text DEFAULT NULL,
  `risk_level` enum('Low','Medium','High','Critical') NOT NULL,
  `risk_score` int(11) DEFAULT NULL,
  `recommendation` text DEFAULT NULL,
  `emergency` tinyint(1) DEFAULT 0,
  `status` enum('pending','reviewed','resolved') DEFAULT 'pending',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_logs`
--

INSERT INTO `health_logs` (`id`, `user_id`, `chat_id`, `disease`, `symptoms`, `risk_level`, `risk_score`, `recommendation`, `emergency`, `status`, `metadata`, `created_at`, `updated_at`) VALUES
(26, 8, 118, 'COVID-19', 'fever, loss of taste', 'Medium', 20, 'Isolate yourself immediately. Wear a face mask around others. Seek medical advice immediately. Monitor oxygen levels. Stay hydrated and rest. Inform your contacts about possible exposure. Follow local health guidelines. Consult a healthcare professional within 24-48 hours. Rest and stay hydrated. Track your symptoms. Avoid strenuous activities. Isolate yourself immediately. Wear a face mask around others. Seek medical advice immediately. Monitor oxygen levels. Stay hydrated and rest. Inform your contacts about possible exposure. Follow local health guidelines', 0, 'reviewed', '\"{\\\"confidence\\\":20,\\\"recommendations\\\":[\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\"],\\\"symptoms\\\":[\\\"fever\\\",\\\"loss of taste\\\"]}\"', '2026-07-22 11:18:09', '2026-07-22 11:18:09'),
(27, 9, 122, 'COVID-19', 'fever, loss of taste', 'Medium', 20, 'Isolate yourself immediately. Wear a face mask around others. Seek medical advice immediately. Monitor oxygen levels. Stay hydrated and rest. Inform your contacts about possible exposure. Follow local health guidelines. Consult a healthcare professional within 24-48 hours. Rest and stay hydrated. Track your symptoms. Avoid strenuous activities. Isolate yourself immediately. Wear a face mask around others. Seek medical advice immediately. Monitor oxygen levels. Stay hydrated and rest. Inform your contacts about possible exposure. Follow local health guidelines', 0, 'reviewed', '\"{\\\"confidence\\\":20,\\\"recommendations\\\":[\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\"],\\\"symptoms\\\":[\\\"fever\\\",\\\"loss of taste\\\"]}\"', '2026-07-22 11:54:28', '2026-07-22 11:54:28'),
(28, 9, 138, 'Pneumonia', 'chest pain', 'Medium', 12, 'URGENT: Seek immediate medical care. Take antibiotics as prescribed - complete full course. Get plenty of rest. Stay hydrated. Use a cool mist humidifier. Monitor breathing difficulty. Deep breathing exercises. Consult a healthcare professional within 24-48 hours. Rest and stay hydrated. Track your symptoms. Avoid strenuous activities. URGENT: Seek immediate medical care. Take antibiotics as prescribed - complete full course. Get plenty of rest. Stay hydrated. Use a cool mist humidifier. Monitor breathing difficulty. Deep breathing exercises', 0, 'reviewed', '\"{\\\"confidence\\\":12,\\\"recommendations\\\":[\\\"URGENT: Seek immediate medical care\\\",\\\"Take antibiotics as prescribed - complete full course\\\",\\\"Get plenty of rest\\\",\\\"Stay hydrated\\\",\\\"Use a cool mist humidifier\\\",\\\"Monitor breathing difficulty\\\",\\\"Deep breathing exercises\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"URGENT: Seek immediate medical care\\\",\\\"Take antibiotics as prescribed - complete full course\\\",\\\"Get plenty of rest\\\",\\\"Stay hydrated\\\",\\\"Use a cool mist humidifier\\\",\\\"Monitor breathing difficulty\\\",\\\"Deep breathing exercises\\\"],\\\"symptoms\\\":[\\\"chest pain\\\"]}\"', '2026-07-22 11:57:20', '2026-07-22 11:57:20'),
(29, 9, 140, 'Unknown', '', 'High', 0, 'Consult a healthcare professional for proper diagnosis. Monitor your symptoms and note any changes. Stay hydrated and get adequate rest. Keep track of your symptoms for the doctor', 1, 'pending', '\"{\\\"confidence\\\":0,\\\"recommendations\\\":[\\\"Consult a healthcare professional for proper diagnosis\\\",\\\"Monitor your symptoms and note any changes\\\",\\\"Stay hydrated and get adequate rest\\\",\\\"Keep track of your symptoms for the doctor\\\"],\\\"symptoms\\\":[]}\"', '2026-07-22 11:57:34', '2026-07-22 11:57:34'),
(30, 9, 147, 'Dengue', 'bleeding (similar to bleeding gums)', 'Medium', 9, 'Seek immediate medical attention. Monitor platelet count regularly. Stay hydrated - drink plenty of fluids. Get adequate rest. Take prescribed medication. Keep mosquito nets to prevent further spread. Consult a healthcare professional within 24-48 hours. Rest and stay hydrated. Track your symptoms. Avoid strenuous activities. Seek immediate medical attention. Monitor platelet count regularly. Stay hydrated - drink plenty of fluids. Get adequate rest. Take prescribed medication. Keep mosquito nets to prevent further spread', 0, 'reviewed', '\"{\\\"confidence\\\":9,\\\"recommendations\\\":[\\\"Seek immediate medical attention\\\",\\\"Monitor platelet count regularly\\\",\\\"Stay hydrated - drink plenty of fluids\\\",\\\"Get adequate rest\\\",\\\"Take prescribed medication\\\",\\\"Keep mosquito nets to prevent further spread\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Seek immediate medical attention\\\",\\\"Monitor platelet count regularly\\\",\\\"Stay hydrated - drink plenty of fluids\\\",\\\"Get adequate rest\\\",\\\"Take prescribed medication\\\",\\\"Keep mosquito nets to prevent further spread\\\"],\\\"symptoms\\\":[\\\"bleeding (similar to bleeding gums)\\\"]}\"', '2026-07-22 11:58:17', '2026-07-22 11:58:17'),
(31, 9, 151, 'COVID-19', 'fever, loss of taste', 'Medium', 20, 'Isolate yourself immediately. Wear a face mask around others. Seek medical advice immediately. Monitor oxygen levels. Stay hydrated and rest. Inform your contacts about possible exposure. Follow local health guidelines. Consult a healthcare professional within 24-48 hours. Rest and stay hydrated. Track your symptoms. Avoid strenuous activities. Isolate yourself immediately. Wear a face mask around others. Seek medical advice immediately. Monitor oxygen levels. Stay hydrated and rest. Inform your contacts about possible exposure. Follow local health guidelines', 0, 'reviewed', '\"{\\\"confidence\\\":20,\\\"recommendations\\\":[\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\",\\\"Consult a healthcare professional within 24-48 hours\\\",\\\"Rest and stay hydrated\\\",\\\"Track your symptoms\\\",\\\"Avoid strenuous activities\\\",\\\"Isolate yourself immediately\\\",\\\"Wear a face mask around others\\\",\\\"Seek medical advice immediately\\\",\\\"Monitor oxygen levels\\\",\\\"Stay hydrated and rest\\\",\\\"Inform your contacts about possible exposure\\\",\\\"Follow local health guidelines\\\"],\\\"symptoms\\\":[\\\"fever\\\",\\\"loss of taste\\\"]}\"', '2026-07-22 12:01:08', '2026-07-22 12:01:08');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` bigint(20) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `icu_beds` int(11) DEFAULT NULL,
  `general_beds` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `name`, `address`, `city`, `phone`, `icu_beds`, `general_beds`, `created_at`, `latitude`, `longitude`) VALUES
(1, 'Civil Hospital', 'Asarwa', 'Ahmedabad', '07922680074', NULL, NULL, '2026-07-13 16:25:38', 23.0503000, 72.6026000),
(2, 'Apollo Hospital', 'Bhat', 'Ahmedabad', '07966701800', NULL, NULL, '2026-07-13 16:25:38', 23.1166000, 72.6288000),
(3, 'Sterling Hospital', 'Memnagar', 'Ahmedabad', '07940011111', NULL, NULL, '2026-07-13 16:25:38', 23.0527000, 72.5294000),
(4, 'Apollo Hospitals Ahmedabad', 'Near Nehru Nagar Circle, Shahibaug', 'Ahmedabad', '079-6630-0000', 45, 120, '2026-07-22 13:37:21', 23.0425000, 72.5789000),
(5, 'Sterling Hospitals', 'Near Rajpath Club, Bodakdev', 'Ahmedabad', '079-4804-4804', 30, 85, '2026-07-22 13:37:21', 23.0561000, 72.5188000),
(6, 'Zydus Hospitals', 'Sarkhej - Gandhinagar Highway, Thaltej', 'Ahmedabad', '079-7180-0000', 50, 150, '2026-07-22 13:37:21', 23.0634000, 72.5142000),
(7, 'Krishna Shalby Hospital', 'Near Pakwan Restaurant, Bodakdev', 'Ahmedabad', '079-4001-0000', 25, 70, '2026-07-22 13:37:21', 23.0498000, 72.5234000),
(8, 'Shalby Hospitals', 'S.G. Highway, Bodakdev', 'Ahmedabad', '079-4020-0000', 35, 100, '2026-07-22 13:37:21', 23.0521000, 72.5201000),
(9, 'Civil Hospital Ahmedabad', 'Asarwa', 'Ahmedabad', '079-2268-0000', 80, 200, '2026-07-22 13:37:21', 23.0248000, 72.6001000),
(10, 'VS General Hospital', 'Ellisbridge', 'Ahmedabad', '079-2658-0000', 40, 120, '2026-07-22 13:37:21', 23.0209000, 72.5712000),
(11, 'Sola Civil Hospital', 'Sola, Ahmedabad', 'Ahmedabad', '079-2745-0000', 30, 80, '2026-07-22 13:37:21', 23.0705000, 72.5186000),
(12, 'Shardaben Hospital', 'Sarangpur, Ahmedabad', 'Ahmedabad', '079-2218-0000', 25, 60, '2026-07-22 13:37:21', 23.0174000, 72.5856000),
(13, 'LG Hospital', 'Maninagar', 'Ahmedabad', '079-2546-0000', 20, 50, '2026-07-22 13:37:21', 22.9995000, 72.6018000),
(14, 'CIMS Hospital', 'S.G. Highway, Bodakdev', 'Ahmedabad', '079-4200-0000', 55, 140, '2026-07-22 13:37:21', 23.0532000, 72.5225000),
(15, 'Apex Heart Institute', 'Near Navrangpura, Ahmedabad', 'Ahmedabad', '079-2658-0000', 20, 40, '2026-07-22 13:37:21', 23.0358000, 72.5455000),
(16, 'HCG Cancer Centre', 'Memnagar, Ahmedabad', 'Ahmedabad', '079-4000-0000', 15, 50, '2026-07-22 13:37:21', 23.0412000, 72.5333000),
(17, 'Marengo CIMS Hospital', 'S.G. Highway, Bodakdev', 'Ahmedabad', '079-4200-0000', 40, 120, '2026-07-22 13:37:21', 23.0548000, 72.5218000),
(18, 'Sunshine Hospital', 'Gota, Ahmedabad', 'Ahmedabad', '079-2900-0000', 20, 60, '2026-07-22 13:37:21', 23.0752000, 72.5055000),
(19, 'Adani Institute of Medical Sciences', 'Shahibaug, Ahmedabad', 'Ahmedabad', '079-2324-0000', 30, 80, '2026-07-22 13:37:21', 23.0448000, 72.5752000),
(20, 'Sushrut Hospital', 'Bapunagar, Ahmedabad', 'Ahmedabad', '079-2277-0000', 15, 45, '2026-07-22 13:37:21', 23.0184000, 72.6102000),
(21, 'Karnavati Hospital', 'Naranpura, Ahmedabad', 'Ahmedabad', '079-2740-0000', 18, 50, '2026-07-22 13:37:21', 23.0589000, 72.5483000),
(22, 'Sanjivani Hospital', 'New Ranip, Ahmedabad', 'Ahmedabad', '079-2750-0000', 12, 40, '2026-07-22 13:37:21', 23.0638000, 72.5621000),
(23, 'Epione Hospital', 'Sabarmati, Ahmedabad', 'Ahmedabad', '079-2753-0000', 10, 35, '2026-07-22 13:37:21', 23.0835000, 72.5806000),
(24, 'Sankara Eye Hospital', 'Near Shyamal Cross Road, Satellite', 'Ahmedabad', '079-2692-0000', 5, 30, '2026-07-22 13:37:21', 23.0289000, 72.5096000),
(25, 'Jagjivan Ram Hospital', 'Jamalpur, Ahmedabad', 'Ahmedabad', '079-2535-0000', 8, 25, '2026-07-22 13:37:21', 23.0218000, 72.5784000),
(26, 'Eye-Q Hospital', 'Navrangpura, Ahmedabad', 'Ahmedabad', '079-2656-0000', 3, 20, '2026-07-22 13:37:21', 23.0335000, 72.5467000),
(27, 'Paras Hospital', 'Bopal, Ahmedabad', 'Ahmedabad', '079-4810-0000', 15, 50, '2026-07-22 13:37:21', 23.0902000, 72.4729000),
(28, 'Ashok Hospital', 'Bhuyangdev, Ahmedabad', 'Ahmedabad', '079-2288-0000', 10, 35, '2026-07-22 13:37:21', 23.0672000, 72.5583000),
(29, 'Orthopedic Hospital', 'Vastrapur, Ahmedabad', 'Ahmedabad', '079-2692-0000', 8, 30, '2026-07-22 13:37:21', 23.0465000, 72.5311000),
(30, 'Swasthya Hospital', 'Ahmedabad', 'Ahmedabad', '079-2279-0000', 12, 40, '2026-07-22 13:37:21', 23.0256000, 72.5902000),
(31, 'Matrushree Hospital', 'Naroda, Ahmedabad', 'Ahmedabad', '079-2280-0000', 10, 35, '2026-07-22 13:37:21', 23.0224000, 72.6377000),
(32, 'Janani Hospital', 'Rakhiyal, Ahmedabad', 'Ahmedabad', '079-2540-0000', 8, 30, '2026-07-22 13:37:21', 22.9985000, 72.6155000),
(33, 'Aarogya Hospital', 'Vejalpur, Ahmedabad', 'Ahmedabad', '079-2680-0000', 15, 45, '2026-07-22 13:37:21', 23.0385000, 72.5064000),
(34, 'Medisurge Hospital', 'Vastral, Ahmedabad', 'Ahmedabad', '079-2289-0000', 12, 40, '2026-07-22 13:37:21', 23.0002000, 72.6288000),
(35, 'LifeCare Hospital', 'Odhav, Ahmedabad', 'Ahmedabad', '079-2288-0000', 10, 35, '2026-07-22 13:37:21', 23.0018000, 72.6395000),
(36, 'Apex Hospital', 'Kankaria, Ahmedabad', 'Ahmedabad', '079-2540-0000', 18, 55, '2026-07-22 13:37:21', 23.0045000, 72.6003000),
(37, 'Genesis Hospital', 'Memnagar, Ahmedabad', 'Ahmedabad', '079-2750-0000', 12, 40, '2026-07-22 13:37:21', 23.0445000, 72.5367000),
(38, 'Vatsalya Hospital', 'Jodhpur, Ahmedabad', 'Ahmedabad', '079-2740-0000', 10, 35, '2026-07-22 13:37:21', 23.0556000, 72.5408000),
(39, 'Gandhinagar Civil Hospital', 'Sector 10, Gandhinagar', 'Gandhinagar', '079-2324-0000', 50, 150, '2026-07-22 13:37:21', 23.2167000, 72.6550000),
(40, 'HCG Cancer Centre Gandhinagar', 'Sector 11, Gandhinagar', 'Gandhinagar', '079-4000-0000', 10, 40, '2026-07-22 13:37:21', 23.2180000, 72.6520000),
(41, 'Shri Krishna Hospital', 'Sector 15, Gandhinagar', 'Gandhinagar', '079-2324-0000', 20, 60, '2026-07-22 13:37:21', 23.2138000, 72.6677000),
(42, 'Sarvodaya Hospital', 'Sector 8, Gandhinagar', 'Gandhinagar', '079-2324-0000', 15, 50, '2026-07-22 13:37:21', 23.2214000, 72.6432000),
(43, 'Gandhinagar Multi-Specialty Hospital', 'Sector 16, Gandhinagar', 'Gandhinagar', '079-2324-0000', 25, 80, '2026-07-22 13:37:21', 23.2106000, 72.6701000),
(44, 'Sterling Hospital Gandhinagar', 'Sector 21, Gandhinagar', 'Gandhinagar', '079-4804-0000', 20, 60, '2026-07-22 13:37:21', 23.2085000, 72.6841000),
(45, 'Radiant Hospital', 'Sector 24, Gandhinagar', 'Gandhinagar', '079-2324-0000', 15, 45, '2026-07-22 13:37:21', 23.2067000, 72.6946000),
(46, 'Eye Foundation Hospital', 'Sector 9, Gandhinagar', 'Gandhinagar', '079-2324-0000', 4, 20, '2026-07-22 13:37:21', 23.2243000, 72.6487000),
(47, 'Orthopedic Centre', 'Sector 11, Gandhinagar', 'Gandhinagar', '079-2324-0000', 8, 30, '2026-07-22 13:37:21', 23.2209000, 72.6538000),
(48, 'Aarogya Specialty Hospital', 'Sector 14, Gandhinagar', 'Gandhinagar', '079-2324-0000', 10, 35, '2026-07-22 13:37:21', 23.2154000, 72.6641000),
(49, 'Kudasan Hospital', 'Kudasan, Gandhinagar', 'Gandhinagar', '079-2324-0000', 8, 25, '2026-07-22 13:37:21', 23.2398000, 72.6341000),
(50, 'Pethapur Hospital', 'Pethapur, Gandhinagar', 'Gandhinagar', '079-2324-0000', 6, 20, '2026-07-22 13:37:21', 23.2432000, 72.6408000),
(51, 'Sargasan Hospital', 'Sargasan, Gandhinagar', 'Gandhinagar', '079-2324-0000', 5, 18, '2026-07-22 13:37:21', 23.2471000, 72.6477000),
(52, 'Gandhinagar Dental Hospital', 'Sector 12, Gandhinagar', 'Gandhinagar', '079-2324-0000', 2, 10, '2026-07-22 13:37:21', 23.2195000, 72.6607000),
(53, 'Swasthya Hospital Gandhinagar', 'Sector 5, Gandhinagar', 'Gandhinagar', '079-2324-0000', 10, 30, '2026-07-22 13:37:21', 23.2268000, 72.6362000);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 1, 'Appointment', 'Your appointment has been booked.', 0, '2026-07-03 15:16:22'),
(2, 2, 'Emergency Alert', 'Nearest hospital has been notified.', 0, '2026-07-03 15:16:22'),
(3, 3, 'Health Tip', 'Drink enough water daily.', 0, '2026-07-03 15:16:22');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `emergency_contact` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mohit Raval', 'mohitraval2905@gmail.com', '1234567890', NULL, '2026-07-03 15:43:23', '2026-07-13 16:16:26'),
(2, 'Priya Patel', 'priya@gmail.com', '$2y$10$test', NULL, '2026-07-03 15:43:23', '2026-07-13 16:16:26'),
(3, 'Rahul Shah', 'rahul@gmail.com', '$2y$10$test', NULL, '2026-07-03 15:43:23', '2026-07-13 16:16:26'),
(4, 'Mohit Raval', 'mohitraval3382@gmail.com', '$2y$12$hTb9kXOWp2YTfrQqCRSx8ejpxBPbDTHSBf922DMilUJ4sE7z/KoW.', 'NFtGRLtQwkUzq7ZdRZ9x97TWgRNaAK0ShFFQLliX5El5EQSW9x5wfig8Icu1', '2026-07-22 16:03:33', '2026-07-22 16:03:33'),
(5, 'Mohit Raval', 'mohitraval804@gmail.com', '$2y$12$HGAynYOKIiYSjHogwz6k9.5ik1EYODjqolC8oGO1C6iINiy72B1Ba', 'gzBArUlTbwsyee5nbO3fCkXHCdUnvYhRTx6brvbPmbNkpl0Lfb6oYlAdE2S7', '2026-07-13 17:59:31', '2026-07-13 17:59:31'),
(6, 'Mohit Raval', 'mohitraval007@gmail.com', '$2y$12$YG6qT9jhlD3/XPPrTKUBxOE1MzAnhlf/VL/RWEH6eP9MIQqS1VWi.', NULL, '2026-07-14 10:27:18', '2026-07-14 10:27:18'),
(7, 'MUKESH', 'mukeshraval411981@gmail.com', '$2y$12$lvjAAlkb9olkcfdtyQhUpefH2brk4at2PqJ.pvs6FCW535dnmSTrG', 'gzSDe4Jxmeaq5UH31FPLJIuyLwytn7IK2qrtMl5I6DUsWAhyVXWzGbVFv5Iz', '2026-07-22 15:53:04', '2026-07-22 15:53:04'),
(8, 'Takshal Darajiii', 'takshaldaraji1571@gmail.com', '$2y$12$Ri.Uu1.7Lvqo7mCgAFt/RuaI1N5HcdgbpUOGz3i1j5PK.fnV9cyeK', 'RUm6Cf04CMhD5kfoR92F5027m6dKgmRI7CZlQsu7BUMFPlzEw1FJ1rsVMjYV', '2026-07-22 17:14:13', '2026-07-22 17:14:13'),
(9, 'Hansha Raval', 'hansharaval12@gmail.com', '$2y$12$ollgdL55HvscmRL4MoZTLOc6KAfIBX6rL5P9shKsY84Sqni3477ji', 'g0ykgJEfGcVRahW9xJoNS6JIZlm5XkMkPeZ0dcPjT4JzlchZJjQkpMoxYw8h', '2026-07-22 17:32:45', '2026-07-22 17:32:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_appointments_disease` (`disease_id`),
  ADD KEY `idx_appointments_user` (`user_id`),
  ADD KEY `idx_appointments_user_status` (`user_id`,`status`),
  ADD KEY `idx_appointments_date` (`appointment_date`),
  ADD KEY `idx_appointments_doctor` (`doctor_id`),
  ADD KEY `idx_appointments_hospital` (`hospital_id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chats_user_id` (`user_id`),
  ADD KEY `idx_chats_session_id` (`session_id`),
  ADD KEY `idx_chats_risk_level` (`risk_level`),
  ADD KEY `idx_chats_emergency` (`emergency`),
  ADD KEY `idx_chats_created_at` (`created_at`),
  ADD KEY `idx_chats_user_risk` (`user_id`,`risk_level`),
  ADD KEY `idx_chats_emergency_created` (`emergency`,`created_at`);

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_diseases_specialization` (`specialization`),
  ADD KEY `idx_diseases_season` (`season`),
  ADD KEY `idx_diseases_category` (`category`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- Indexes for table `health_logs`
--
ALTER TABLE `health_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_health_logs_user_id` (`user_id`),
  ADD KEY `idx_health_logs_chat_id` (`chat_id`),
  ADD KEY `idx_health_logs_risk_level` (`risk_level`),
  ADD KEY `idx_health_logs_emergency` (`emergency`),
  ADD KEY `idx_health_logs_created_at` (`created_at`),
  ADD KEY `idx_health_logs_user_risk` (`user_id`,`risk_level`),
  ADD KEY `idx_health_logs_status_created` (`status`,`created_at`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profiles_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `health_logs`
--
ALTER TABLE `health_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alerts`
--
ALTER TABLE `alerts`
  ADD CONSTRAINT `alerts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);

--
-- Constraints for table `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `fk_chats_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`);

--
-- Constraints for table `health_logs`
--
ALTER TABLE `health_logs`
  ADD CONSTRAINT `fk_health_logs_chat_id` FOREIGN KEY (`chat_id`) REFERENCES `chats` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_health_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `fk_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
