-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2026 at 05:03 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `publish_year` int(11) DEFAULT NULL,
  `page_count` int(11) DEFAULT NULL,
  `language` varchar(50) DEFAULT 'Srpski',
  `cover_image` varchar(500) DEFAULT NULL,
  `total_copies` int(11) NOT NULL DEFAULT 1,
  `available_copies` int(11) NOT NULL DEFAULT 1,
  `google_books_id` varchar(50) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `description`, `category_id`, `publisher`, `publish_year`, `page_count`, `language`, `cover_image`, `total_copies`, `available_copies`, `google_books_id`, `location_id`, `qr_code`, `created_at`, `updated_at`) VALUES
(1, 'Updated via Postman', 'Updated Author', '9788610006513', 'Jedan od najpoznatijih romana svetske književnosti. Priča o ljubavi, strasti i tragediji u ruskom visokom društvu 19. veka.', 1, 'Vulkan izdavaštvo', 1877, 864, 'Srpski', 'https://books.google.com/books/content?id=1LNzDwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 0, 2, NULL, 1, 'BOOK-00001', '2026-02-20 17:30:24', '2026-02-24 04:07:09'),
(2, 'Zločin i kazna', 'Fjodor Dostojevski', '9788610006520', 'Psihološki roman o mladom studentu Raskolnikovu koji počini ubistvo i suočava se sa moralnim posledicama svog čina.', 1, 'Vulkan izdavaštvo', 1866, 672, 'Srpski', 'https://books.google.com/books/content?id=kLReDwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 3, NULL, 1, 'BOOK-00002', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(4, 'Starac i more', 'Ernest Hemingvej', '9788610002546', 'Priča o starom ribaru Santijagu i njegovoj borbi sa ogromnom ribom na otvorenom moru. Nobelova nagrada za književnost.', 1, 'Laguna', 1952, 128, 'Srpski', 'https://books.google.com/books/content?id=bDDIAgAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 1, NULL, 1, 'BOOK-00004', '2026-02-20 17:30:24', '2026-02-23 21:54:48'),
(6, 'Majstor i Margarita', 'Mihail Bulgakov', '9788610005328', 'Fantastični roman koji se odvija u Moskvi 1930-ih, sa pojavom đavola koji donosi haos u živote stanovnika.', 1, 'Laguna', 1967, 480, 'Srpski', 'https://books.google.com/books/content?id=7pXxAAAAMAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3, NULL, 1, 'BOOK-00006', '2026-02-20 17:30:24', '2026-02-21 17:26:04'),
(7, 'Sapijens: Kratka istorija čovečanstva', 'Juval Noa Harari', '9788610013856', 'Fascinantno putovanje kroz istoriju ljudske vrste od kamenog doba do danas.', 3, 'Laguna', 2011, 480, 'Srpski', 'https://books.google.com/books/content?id=FmyBAwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 3, NULL, 4, 'BOOK-00007', '2026-02-20 17:30:24', '2026-02-24 01:05:04'),
(8, 'Kratka istorija vremena', 'Stiven Hoking', '9788610009231', 'Popularnoznaučna knjiga o kosmologiji, crnim rupama, velikom prasku i prirodi vremena.', 4, 'Alnari', 1988, 256, 'Srpski', 'https://books.google.com/books/content?id=oZhagX6UWOMC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 2, NULL, 4, 'BOOK-00008', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(9, 'Ilijada', 'Homer', '9788610003512', 'Ep o poslednjih pedeset dana Trojanskog rata, jedan od najstarijih sačuvanih književnih dela zapadne civilizacije.', 7, 'Dereta', -800, 512, 'Srpski', 'https://books.google.com/books/content?id=LwVaPwAACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 2, NULL, 8, 'BOOK-00009', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(10, 'Proces', 'Franc Kafka', '9788610005731', 'Roman o čoveku koji je optužen i procesuiran od strane nedostupnog autoriteta, bez saznanja o prirodi svog zločina.', 1, 'LOM', 1925, 272, 'Srpski', 'https://books.google.com/books/content?id=pSIWAAAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 2, 2, NULL, 2, 'BOOK-00010', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(11, 'Hari Poter i Kamen mudrosti', 'Dž.K. Rouling', '9788610007824', 'Prvi deo čuvene serije o mladom čarobnjaku Hariju Poteru i njegovim avanturama u školi magije Hogvorts.', 8, 'Evro Book', 1997, 336, 'Srpski', 'https://books.google.com/books/content?id=wrOQLV6xB-wC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 5, 5, NULL, 7, 'BOOK-00011', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(12, 'Derviš i smrt', 'Meša Selimović', '9788650517659', 'Jedno od najznačajnijih dela južnoslovenske književnosti. Priča o dervišu Ahmed Nurudinu i njegovoj borbi za pravdu.', 1, 'Laguna', 1966, 432, 'Srpski', 'https://books.google.com/books/content?id=wM_iswEACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 3, NULL, 2, 'BOOK-00012', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(13, 'Na Drini ćuprija', 'Ivo Andrić', '9788610016154', 'Roman-hronika o mostu na Drini u Višegradu kroz četiri veka. Nobelova nagrada za književnost 1961.', 1, 'Laguna', 1945, 368, 'Srpski', 'https://books.google.com/books/content?id=PMUSAAAAYAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 6, 5, NULL, 2, 'BOOK-00013', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(14, 'Mobi Dik', 'Herman Melvil', '9788610003048', 'Avanturistički roman o kapetanu Ahabu i njegovoj opsesivnoj poteri za belim kitom.', 1, 'Vulkan izdavaštvo', 1851, 640, 'Srpski', 'https://books.google.com/books/content?id=QPVhDQAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 2, NULL, 2, 'BOOK-00014', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(15, 'Uvod u programiranje sa Python-om', 'John Zelle', '9781590282410', 'Odličan uvod u programiranje koristeći Python programski jezik.', 10, 'Franklin Beedle', 2010, 552, 'Engleski', 'https://books.google.com/books/content?id=dAIhAQAAIAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3, NULL, 9, 'BOOK-00015', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(16, 'Čovek u potrazi za smislom', 'Viktor Frankl', '9788610013283', 'Autobiografsko delo o preživljavanju holokausta i logoterapiji - pronalaženju smisla i u najgorim okolnostima.', 9, 'Laguna', 1946, 176, 'Srpski', 'https://books.google.com/books/content?id=K2AvVMCFhHkC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 3, NULL, 5, 'BOOK-00016', '2026-02-20 17:30:24', '2026-02-21 17:22:17'),
(17, 'Gospođica', 'Ivo Andrić', '9788610011883', 'Roman o škrtoj i usamljenoj ženi Rajki Radaković, prikazan kroz duboku psihološku analizu.', 1, 'Laguna', 1945, 256, 'Srpski', NULL, 3, 3, NULL, 2, 'BOOK-00017', '2026-02-20 17:30:24', '2026-02-24 03:13:17'),
(18, 'Seobe', 'Miloš Crnjanski', '9788610005113', 'Ep o seobama srpskog naroda u 18. veku, jedno od najvažnijih dela srpske književnosti.', 1, 'Laguna', 1929, 400, 'Srpski', NULL, 4, 3, NULL, 2, 'BOOK-00018', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(19, 'Prokleta avlija', 'Ivo Andrić', '9788610011890', 'Priča u priči o zatvoru u Carigradu gde se susreću različite sudbine i kulture.', 1, 'Laguna', 1954, 128, 'Srpski', NULL, 3, 3, NULL, 2, 'BOOK-00019', '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(20, 'Alisa u Zemlji čuda', 'Luis Kerol', '9788610002102', 'Fantastična priča o devojčici Alisi koja upada u čudesan svet pun neobičnih bića i apsurdnih situacija.', 8, 'Vulkan izdavaštvo', 1865, 176, 'Srpski', 'https://books.google.com/books/content?id=Y7sOAAAAIAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 3, NULL, 7, 'BOOK-00020', '2026-02-20 17:30:24', '2026-02-23 22:36:58'),
(22, 'Harry Potter', 'J.K. Rowling', NULL, NULL, NULL, NULL, NULL, NULL, 'Srpski', NULL, 1, 1, NULL, NULL, NULL, '2026-02-23 15:36:17', '2026-02-23 15:36:17'),
(23, 'Postman Test', 'API Tester', NULL, NULL, NULL, NULL, NULL, NULL, 'Srpski', NULL, 5, 5, NULL, NULL, NULL, '2026-02-23 21:49:01', '2026-02-23 21:49:01');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Romani', 'Beletristika i romaneskna književnost', '2026-02-20 17:30:24'),
(2, 'Naučna fantastika', 'Naučno-fantastična književnost', '2026-02-20 17:30:24'),
(3, 'Istorija', 'Istorijske knjige i monografije', '2026-02-20 17:30:24'),
(4, 'Nauka', 'Naučne i popularnoznaučne knjige', '2026-02-20 17:30:24'),
(5, 'Filozofija', 'Filozofska dela', '2026-02-20 17:30:24'),
(6, 'Biografija', 'Biografije i autobiografije', '2026-02-20 17:30:24'),
(7, 'Poezija', 'Poetska dela', '2026-02-20 17:30:24'),
(8, 'Dečija literatura', 'Knjige za decu i mlade', '2026-02-20 17:30:24'),
(9, 'Psihologija', 'Knjige iz oblasti psihologije', '2026-02-20 17:30:24'),
(10, 'Informatika', 'Knjige o računarima i programiranju', '2026-02-20 17:30:24'),
(11, 'Umetnost', 'Knjige o umetnosti i dizajnu', '2026-02-20 17:30:24'),
(12, 'Pravo', 'Pravna literatura', '2026-02-20 17:30:24'),
(13, 'Ekonomija', 'Ekonomija i poslovanje', '2026-02-20 17:30:24'),
(14, 'Medicina', 'Medicinska literatura', '2026-02-20 17:30:24'),
(15, 'Sport', 'Sportska literatura', '2026-02-20 17:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `thread_id` int(11) NOT NULL,
  `sender_role` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `thread_id`, `sender_role`, `message`, `created_at`) VALUES
(1, 1, 'user', 'dobar dan!', '2026-02-22 11:43:21'),
(2, 1, 'admin', 'dobar dan kako vam mozemo pomoci?', '2026-02-22 11:45:42'),
(3, 1, 'user', 'Hello from API', '2026-02-22 22:36:18'),
(4, 1, 'user', 'hello', '2026-02-23 21:15:11'),
(5, 1, 'user', 'pozdrav', '2026-02-23 23:09:31'),
(6, 1, 'user', 'test test', '2026-02-24 02:13:58'),
(7, 1, 'user', 'ponovo test', '2026-02-24 02:41:10'),
(8, 1, 'user', 'admin deo chata radi', '2026-02-24 02:52:02'),
(9, 1, 'user', 'opet test', '2026-02-24 03:22:20');

-- --------------------------------------------------------

--
-- Table structure for table `chat_threads`
--

CREATE TABLE `chat_threads` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_threads`
--

INSERT INTO `chat_threads` (`id`, `user_id`, `created_at`) VALUES
(1, 15, '2026-02-22 11:43:12');

-- --------------------------------------------------------

--
-- Table structure for table `device_logs`
--

CREATE TABLE `device_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `isp` varchar(150) DEFAULT NULL,
  `device_type` varchar(50) DEFAULT NULL,
  `os` varchar(100) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `accessed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `device_logs`
--

INSERT INTO `device_logs` (`id`, `user_id`, `ip_address`, `country`, `city`, `isp`, `device_type`, `os`, `browser`, `user_agent`, `accessed_at`) VALUES
(1, 15, '::1', 'Unknown', 'Unknown', 'Unknown', 'Desktop', 'Windows NT', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Sa', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-23 12:18:12');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issued_by` int(11) DEFAULT NULL,
  `loan_date` datetime NOT NULL DEFAULT current_timestamp(),
  `due_date` datetime NOT NULL,
  `return_date` datetime DEFAULT NULL,
  `status` enum('active','returned','overdue','lost') NOT NULL DEFAULT 'active',
  `penalty_amount` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `issued_by`, `loan_date`, `due_date`, `return_date`, `status`, `penalty_amount`, `notes`, `created_at`) VALUES
(1, 5, 1, 2, '2025-10-01 10:00:00', '2025-10-15 10:00:00', '2025-10-14 09:30:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(2, 5, 13, 3, '2025-10-20 11:00:00', '2025-11-03 11:00:00', '2025-11-01 14:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(3, 5, 7, 2, '2025-11-15 09:00:00', '2025-11-29 09:00:00', '2025-12-02 10:00:00', 'returned', 150.00, NULL, '2026-02-20 17:30:24'),
(6, 6, 12, 3, '2025-12-01 09:00:00', '2025-12-15 09:00:00', '2025-12-13 15:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(7, 7, 2, 2, '2025-10-10 10:00:00', '2025-10-24 10:00:00', '2025-10-23 11:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(8, 7, 6, 4, '2025-11-05 14:30:00', '2025-11-19 14:30:00', '2025-11-25 10:00:00', 'returned', 300.00, NULL, '2026-02-20 17:30:24'),
(9, 7, 10, 2, '2025-12-10 09:00:00', '2025-12-24 09:00:00', '2025-12-22 16:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(10, 8, 11, 3, '2025-10-15 11:00:00', '2025-10-29 11:00:00', '2025-10-28 09:30:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(11, 8, 1, 2, '2025-11-10 10:00:00', '2025-11-24 10:00:00', '2025-11-23 14:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(12, 8, 16, 4, '2025-12-05 09:30:00', '2025-12-19 09:30:00', '2025-12-18 10:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(14, 9, 15, 3, '2025-11-20 14:00:00', '2025-12-04 14:00:00', '2025-12-03 09:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(16, 10, 20, 2, '2025-11-25 10:30:00', '2025-12-09 10:30:00', '2025-12-08 14:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(17, 10, 8, 3, '2025-12-15 09:00:00', '2025-12-29 09:00:00', '2025-12-28 11:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(18, 11, 13, 2, '2025-12-01 10:00:00', '2025-12-15 10:00:00', '2025-12-14 16:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(19, 11, 4, 4, '2025-12-20 09:30:00', '2026-01-03 09:30:00', '2026-01-02 10:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(20, 12, 9, 2, '2025-11-15 11:00:00', '2025-11-29 11:00:00', '2025-11-28 14:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(21, 12, 14, 3, '2025-12-10 10:00:00', '2025-12-24 10:00:00', '2025-12-23 09:30:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(22, 13, 7, 4, '2025-12-20 14:00:00', '2026-01-03 14:00:00', '2026-01-02 11:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(23, 13, 2, 2, '2026-01-10 10:00:00', '2026-01-24 10:00:00', '2026-01-22 15:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(24, 14, 1, 3, '2026-01-08 09:00:00', '2026-01-22 09:00:00', '2026-01-20 10:30:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(25, 14, 11, 4, '2026-01-15 11:00:00', '2026-01-29 11:00:00', '2026-01-28 14:00:00', 'returned', 0.00, NULL, '2026-02-20 17:30:24'),
(26, 5, 12, 2, '2026-02-05 10:00:00', '2026-02-19 10:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(28, 6, 1, 4, '2026-02-08 11:00:00', '2026-02-22 11:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(29, 6, 6, 2, '2026-02-12 14:00:00', '2026-02-26 14:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(30, 7, 13, 3, '2026-02-03 10:00:00', '2026-02-17 10:00:00', NULL, 'overdue', 0.00, NULL, '2026-02-20 17:30:24'),
(32, 9, 7, 4, '2026-02-06 11:30:00', '2026-02-20 11:30:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(33, 9, 2, 2, '2026-02-11 10:00:00', '2026-02-25 10:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(34, 10, 16, 3, '2026-02-07 14:00:00', '2026-02-21 14:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(35, 11, 8, 4, '2026-02-09 10:30:00', '2026-02-23 10:30:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(36, 11, 18, 2, '2026-02-13 09:00:00', '2026-02-27 09:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(38, 13, 14, 4, '2026-02-11 14:30:00', '2026-02-25 14:30:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(39, 13, 9, 2, '2026-02-15 10:00:00', '2026-03-01 10:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(40, 14, 4, 3, '2026-02-12 09:30:00', '2026-02-26 09:30:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(41, 14, 20, 4, '2026-02-14 11:00:00', '2026-02-28 11:00:00', NULL, 'active', 0.00, NULL, '2026-02-20 17:30:24'),
(42, 15, 1, 1, '2026-02-21 12:31:11', '2026-03-07 12:31:11', '2026-02-21 17:26:04', 'returned', 0.00, NULL, '2026-02-21 12:31:11'),
(43, 15, 6, 1, '2026-02-21 12:31:54', '2026-03-07 12:31:54', '2026-02-21 17:26:04', 'returned', 0.00, NULL, '2026-02-21 12:31:54'),
(44, 15, 16, 1, '2026-02-21 17:19:58', '2026-03-07 17:19:58', '2026-02-21 17:22:17', 'returned', 0.00, NULL, '2026-02-21 17:19:58'),
(46, 15, 1, 1, '2026-02-21 17:25:47', '2026-03-07 17:25:47', '2026-02-21 17:26:03', 'returned', 0.00, NULL, '2026-02-21 17:25:47'),
(47, 15, 1, 1, '2026-02-21 17:32:42', '2026-03-07 17:32:42', '2026-02-21 17:32:48', 'returned', 0.00, NULL, '2026-02-21 17:32:42'),
(48, 15, 1, NULL, '2026-02-23 19:36:03', '2026-03-02 19:36:03', '2026-02-24 00:54:08', 'returned', 0.00, NULL, '2026-02-23 19:36:03'),
(49, 15, 1, NULL, '2026-02-23 21:40:22', '2026-03-02 21:40:22', '2026-02-24 00:54:11', 'returned', 0.00, NULL, '2026-02-23 21:40:22'),
(50, 15, 4, NULL, '2026-02-23 21:54:48', '2026-03-02 21:54:48', NULL, 'active', 0.00, NULL, '2026-02-23 21:54:48'),
(51, 15, 20, NULL, '2026-02-23 22:36:49', '2026-03-02 22:36:49', '2026-02-23 22:36:58', 'returned', 0.00, NULL, '2026-02-23 22:36:49'),
(52, 15, 7, NULL, '2026-02-24 01:04:54', '2026-03-03 01:04:54', '2026-02-24 01:05:04', 'returned', 0.00, NULL, '2026-02-24 01:04:54'),
(53, 15, 17, NULL, '2026-02-24 03:13:10', '2026-03-03 03:13:10', '2026-02-24 03:13:17', 'returned', 0.00, NULL, '2026-02-24 03:13:10'),
(54, 15, 1, NULL, '2026-02-24 04:07:02', '2026-03-03 04:07:02', '2026-02-24 04:07:09', 'returned', 0.00, NULL, '2026-02-24 04:07:02');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 0,
  `sector` varchar(10) NOT NULL,
  `shelf` varchar(20) NOT NULL,
  `svg_x` decimal(6,2) DEFAULT NULL,
  `svg_y` decimal(6,2) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `floor`, `sector`, `shelf`, `svg_x`, `svg_y`, `description`, `created_at`) VALUES
(1, 'Romani - Sektor A', 0, 'A', 'A1', 120.00, 80.00, 'Prizemlje, levo krilo - romani i beletristika', '2026-02-20 17:30:24'),
(2, 'Romani - Sektor A', 0, 'A', 'A2', 120.00, 150.00, 'Prizemlje, levo krilo - romani i beletristika', '2026-02-20 17:30:24'),
(3, 'Naučna fantastika', 0, 'A', 'A3', 120.00, 220.00, 'Prizemlje, levo krilo - naučna fantastika', '2026-02-20 17:30:24'),
(4, 'Istorija i nauka', 0, 'B', 'B1', 300.00, 80.00, 'Prizemlje, desno krilo - istorija i nauka', '2026-02-20 17:30:24'),
(5, 'Filozofija i psihologija', 0, 'B', 'B2', 300.00, 150.00, 'Prizemlje, desno krilo - filozofija i psihologija', '2026-02-20 17:30:24'),
(6, 'Biografije', 0, 'B', 'B3', 300.00, 220.00, 'Prizemlje, desno krilo - biografije', '2026-02-20 17:30:24'),
(7, 'Dečija literatura', 1, 'C', 'C1', 120.00, 80.00, 'Sprat 1, levo - dečija literatura', '2026-02-20 17:30:24'),
(8, 'Poezija i umetnost', 1, 'C', 'C2', 120.00, 150.00, 'Sprat 1, levo - poezija i umetnost', '2026-02-20 17:30:24'),
(9, 'Informatika i tehnika', 1, 'D', 'D1', 300.00, 80.00, 'Sprat 1, desno - informatika i tehnika', '2026-02-20 17:30:24'),
(10, 'Pravo, ekonomija, medicina', 1, 'D', 'D2', 300.00, 150.00, 'Sprat 1, desno - stručna literatura', '2026-02-20 17:30:24'),
(11, 'Sport', 1, 'D', 'D3', 300.00, 220.00, 'Sprat 1, desno - sport', '2026-02-20 17:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `membership_requests`
--

CREATE TABLE `membership_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `membership_requests`
--

INSERT INTO `membership_requests` (`id`, `user_id`, `status`, `created_at`) VALUES
(1, 15, 'pending', '2026-02-21 17:31:14');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `subject`, `message`, `is_read`, `parent_id`, `created_at`) VALUES
(1, 5, NULL, 'Dostupnost knjige', 'Poštovani, da li imate u planu nabavku knjige \"Braća Karamazovi\" od Dostojevskog? Vidim da imate Zločin i kaznu ali ne i ovo remek-delo.', 1, NULL, '2026-01-15 10:00:00'),
(2, 2, 5, NULL, 'Poštovani Petre, hvala na interesovanju! Planiramo nabavku novih knjiga u martu i Braća Karamazovi su na listi. Obavestićemo vas čim knjiga bude dostupna.', 1, 1, '2026-01-15 14:30:00'),
(3, 5, NULL, NULL, 'Odlično, hvala puno! Jedva čekam.', 1, 1, '2026-01-15 15:00:00'),
(4, 6, NULL, 'Produženje roka', 'Zdravo, da li je moguće produžiti rok za vraćanje knjige \"Ana Karenjina\"? Imam dosta obaveza na fakultetu pa ne stižem da završim.', 0, NULL, '2026-02-16 11:00:00'),
(5, 8, NULL, 'Preporuka za decu', 'Poštovani, tražim preporuku za knjige za decu od 8 godina. Moja ćerka je upravo počela da čita Mali princ i oduševljena je. Šta biste preporučili posle toga?', 1, NULL, '2026-02-10 09:30:00'),
(6, 4, 8, NULL, 'Poštovana Milice, odlična pitanja! Posle Malog princa preporučujemo \"Alisu u Zemlji čuda\" i \"Harija Potera\". Oboje su savršeni za tu uzrasnu grupu. Javite se ako vam treba još preporuka!', 1, 5, '2026-02-10 14:00:00'),
(7, 8, NULL, NULL, 'Hvala vam puno! Uzećemo Alisu sledeći put kad dođemo.', 1, 5, '2026-02-10 15:30:00'),
(8, 13, NULL, 'Radno vreme za vikend', 'Zdravo, da li je biblioteka otvorena subotom posle podne? Radim tokom nedelje pa mi je subota jedini dan kad mogu doći.', 0, NULL, '2026-02-17 16:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('reminder','reservation','general','penalty','new_book') NOT NULL DEFAULT 'general',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 5, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu \"Derviš i smrt\". Rok za vraćanje: 19.02.2026.', 'general', 1, '2026-02-05 10:00:00'),
(2, 5, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu \"1984\". Rok za vraćanje: 24.02.2026.', 'general', 0, '2026-02-10 09:30:00'),
(3, 6, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu \"Ana Karenjina\". Rok za vraćanje: 22.02.2026.', 'general', 1, '2026-02-08 11:00:00'),
(4, 7, 'Kašnjenje sa vraćanjem', 'Knjiga \"Na Drini ćuprija\" je trebalo da bude vraćena 17.02.2026. Molimo vas da je vratite što pre.', 'reminder', 0, '2026-02-18 08:00:00'),
(5, 8, 'Rezervacija potvrđena', 'Vaša rezervacija za knjigu \"Proces\" je primljena. Čeka na potvrdu bibliotekara.', 'reservation', 0, '2026-02-17 09:00:00'),
(6, 9, 'Podsetnik', 'Knjiga \"Sapijens\" ističe za 2 dana (20.02.2026). Molimo vas da je vratite na vreme.', 'reminder', 0, '2026-02-18 08:00:00'),
(7, 12, 'Kašnjenje sa vraćanjem', 'Knjiga \"1984\" je trebalo da bude vraćena 18.02.2026. Molimo vas da je vratite što pre da izbegnete kaznu.', 'penalty', 0, '2026-02-19 08:00:00'),
(8, 14, 'Nova knjiga', 'U biblioteku je stigla nova knjiga \"Braća Karamazovi\" od Dostojevskog. Posetite nas!', 'new_book', 0, '2026-02-15 10:00:00'),
(9, 13, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu \"Mobi Dik\". Rok za vraćanje: 25.02.2026.', 'general', 1, '2026-02-11 14:30:00'),
(10, 10, 'Podsetnik', 'Knjiga \"Gospođica\" ističe za 3 dana (21.02.2026). Molimo vas da je vratite na vreme.', 'reminder', 0, '2026-02-18 08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `reading_progress`
--

CREATE TABLE `reading_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `current_page` int(11) NOT NULL DEFAULT 0,
  `total_pages` int(11) NOT NULL DEFAULT 0,
  `status` enum('reading','completed','paused','want_to_read') NOT NULL DEFAULT 'reading',
  `started_at` datetime DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `last_read_at` datetime DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reading_progress`
--

INSERT INTO `reading_progress` (`id`, `user_id`, `book_id`, `current_page`, `total_pages`, `status`, `started_at`, `completed_at`, `notes`, `last_read_at`, `updated_at`) VALUES
(1, 5, 12, 280, 432, 'reading', '2026-02-05 10:00:00', NULL, 'Odličan ritam, završavam ovu nedelju', '2026-02-20 09:00:00', '2026-02-20 17:30:24'),
(3, 5, 1, 864, 864, 'completed', '2025-10-01 10:00:00', '2025-10-14 09:00:00', 'Fantastično! Obavezno ponovo pročitati', '2025-10-14 09:00:00', '2026-02-20 17:30:24'),
(4, 5, 7, 480, 480, 'completed', '2025-11-15 09:00:00', '2025-12-02 10:00:00', 'Harari je genije', '2025-12-02 10:00:00', '2026-02-20 17:30:24'),
(5, 5, 6, 0, 480, 'want_to_read', NULL, NULL, NULL, NULL, '2026-02-20 17:30:24'),
(6, 6, 1, 350, 864, 'reading', '2026-02-08 11:00:00', NULL, 'Polako ali sigurno', '2026-02-20 08:30:00', '2026-02-20 17:30:24'),
(7, 6, 6, 100, 480, 'reading', '2026-02-12 14:00:00', NULL, 'Bulgakov je fascinantan', '2026-02-18 22:00:00', '2026-02-20 17:30:24'),
(10, 6, 12, 432, 432, 'completed', '2025-12-01 09:00:00', '2025-12-12 21:00:00', 'Selimović je majstor', '2025-12-12 21:00:00', '2026-02-20 17:30:24'),
(11, 7, 13, 200, 368, 'reading', '2026-02-03 10:00:00', NULL, 'Andrić piše prelepo', '2026-02-20 11:00:00', '2026-02-20 17:30:24'),
(12, 7, 2, 672, 672, 'completed', '2025-10-10 10:00:00', '2025-10-22 23:00:00', 'Psihološki remek-delo', '2025-10-22 23:00:00', '2026-02-20 17:30:24'),
(13, 7, 6, 480, 480, 'completed', '2025-11-05 14:30:00', '2025-11-24 20:00:00', 'Fantazija i realnost u savršenom skladu', '2025-11-24 20:00:00', '2026-02-20 17:30:24'),
(14, 7, 10, 150, 272, 'paused', '2025-12-10 09:00:00', NULL, 'Pauziran - previse apstraktno, vratiću se', '2025-12-22 16:00:00', '2026-02-20 17:30:24'),
(16, 8, 11, 336, 336, 'completed', '2025-10-15 11:00:00', '2025-10-25 19:00:00', 'Magija!', '2025-10-25 19:00:00', '2026-02-20 17:30:24'),
(17, 8, 16, 176, 176, 'completed', '2025-12-05 09:30:00', '2025-12-16 22:00:00', 'Knjiga koja menja perspektivu', '2025-12-16 22:00:00', '2026-02-20 17:30:24'),
(18, 8, 2, 0, 672, 'want_to_read', NULL, NULL, 'Ana mi preporučila', NULL, '2026-02-20 17:30:24'),
(19, 8, 7, 0, 480, 'want_to_read', NULL, NULL, NULL, NULL, '2026-02-20 17:30:24'),
(20, 9, 7, 250, 480, 'reading', '2026-02-06 11:30:00', NULL, 'Najbolja naučna knjiga ikad', '2026-02-20 14:00:00', '2026-02-20 17:30:24'),
(21, 9, 2, 90, 672, 'reading', '2026-02-11 10:00:00', NULL, NULL, '2026-02-19 10:00:00', '2026-02-20 17:30:24'),
(23, 10, 16, 100, 256, 'reading', '2026-02-07 14:00:00', NULL, 'Andrićeva proza', '2026-02-17 14:00:00', '2026-02-20 17:30:24'),
(25, 10, 20, 176, 176, 'completed', '2025-11-25 10:30:00', '2025-12-05 20:00:00', 'Kerol je genijalan', '2025-12-05 20:00:00', '2026-02-20 17:30:24'),
(26, 10, 8, 256, 256, 'completed', '2025-12-15 09:00:00', '2025-12-27 22:00:00', 'Hoking objašnjava svemir jednostavno', '2025-12-27 22:00:00', '2026-02-20 17:30:24'),
(27, 11, 8, 120, 256, 'reading', '2026-02-09 10:30:00', NULL, 'Odlična nauka', '2026-02-20 10:30:00', '2026-02-20 17:30:24'),
(28, 11, 18, 200, 400, 'reading', '2026-02-13 09:00:00', NULL, 'Crnjanski piše sa emocijom', '2026-02-19 09:00:00', '2026-02-20 17:30:24'),
(29, 11, 4, 80, 128, 'paused', '2026-01-15 10:00:00', NULL, 'Vratiću se uskoro', '2026-01-20 10:00:00', '2026-02-20 17:30:24'),
(31, 12, 9, 512, 512, 'completed', '2025-11-15 11:00:00', '2025-11-27 20:00:00', 'Ep za sve generacije', '2025-11-27 20:00:00', '2026-02-20 17:30:24'),
(32, 12, 14, 640, 640, 'completed', '2025-12-10 10:00:00', '2025-12-22 21:00:00', 'Melvil je vizionar', '2025-12-22 21:00:00', '2026-02-20 17:30:24'),
(34, 13, 14, 150, 640, 'reading', '2026-02-11 14:30:00', NULL, NULL, '2026-02-20 14:30:00', '2026-02-20 17:30:24'),
(35, 13, 9, 100, 512, 'reading', '2026-02-15 10:00:00', NULL, 'Homer je temelj', '2026-02-20 10:00:00', '2026-02-20 17:30:24'),
(36, 13, 7, 480, 480, 'completed', '2025-12-20 14:00:00', '2026-01-01 20:00:00', 'Odlična knjiga, preporučujem', '2026-01-01 20:00:00', '2026-02-20 17:30:24'),
(37, 13, 2, 672, 672, 'completed', '2026-01-10 10:00:00', '2026-01-21 23:00:00', 'Dostojevski ne razočarava', '2026-01-21 23:00:00', '2026-02-20 17:30:24'),
(38, 14, 4, 60, 128, 'reading', '2026-02-12 09:30:00', NULL, 'Hemingvej piše kratko ali snažno', '2026-02-20 09:30:00', '2026-02-20 17:30:24'),
(39, 14, 20, 90, 176, 'reading', '2026-02-14 11:00:00', NULL, NULL, '2026-02-19 11:00:00', '2026-02-20 17:30:24'),
(40, 14, 1, 864, 864, 'completed', '2026-01-08 09:00:00', '2026-01-19 22:00:00', 'Tolstoj je zauvek u mom srcu', '2026-01-19 22:00:00', '2026-02-20 17:30:24'),
(41, 14, 13, 0, 368, 'want_to_read', NULL, NULL, 'Sledeća na listi', NULL, '2026-02-20 17:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `status` enum('pending','confirmed','cancelled','expired','completed') NOT NULL DEFAULT 'pending',
  `reserved_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL,
  `confirmed_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `book_id`, `status`, `reserved_at`, `expires_at`, `confirmed_by`, `notes`) VALUES
(1, 8, 10, 'pending', '2026-02-17 09:00:00', '2026-02-20 09:00:00', NULL, NULL),
(2, 14, 6, 'pending', '2026-02-18 10:00:00', '2026-02-21 10:00:00', NULL, NULL),
(3, 9, 12, 'confirmed', '2026-02-15 11:00:00', '2026-02-18 11:00:00', 2, NULL),
(4, 5, 10, 'completed', '2026-01-20 10:00:00', '2026-01-23 10:00:00', 3, NULL),
(5, 6, 7, 'cancelled', '2026-01-25 14:00:00', '2026-01-28 14:00:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `book_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 5, 'Remek-delo svetske književnosti. Tolstoj majstorski opisuje rusko društvo, a lik Ane je nezaboravan. Obavezno čitanje!', '2025-10-16 09:00:00', '2026-02-20 17:30:24'),
(2, 5, 13, 4, 'Andrić je genije. Most na Drini je više od knjige - to je istorija jednog naroda ispričana kroz generacije.', '2025-11-03 10:00:00', '2026-02-20 17:30:24'),
(3, 5, 7, 5, 'Harari je uspeo da 70.000 godina ljudske istorije pretvori u stranicu-prevrtač. Čita se u dahu!', '2025-12-04 14:00:00', '2026-02-20 17:30:24'),
(6, 6, 12, 5, 'Derviš i smrt je knjiga koja se ne čita - proživljava se. Selimović je napisao delo za večnost.', '2025-12-15 15:00:00', '2026-02-20 17:30:24'),
(7, 7, 2, 5, 'Dostojevski na vrhuncu. Raskolnikov je jedan od najkompleksnijih likova u svetskoj književnosti.', '2025-10-25 10:00:00', '2026-02-20 17:30:24'),
(8, 7, 6, 4, 'Fantastičan roman koji meša realnost i fantaziju. Bulgakov piše sa humorom i dubinom.', '2025-11-27 11:00:00', '2026-02-20 17:30:24'),
(9, 7, 10, 3, 'Kafka je jedinstven, ali Proces je ponekad previše apstraktan. Ipak, važno delo za razumevanje moderne književnosti.', '2025-12-24 14:00:00', '2026-02-20 17:30:24'),
(10, 8, 11, 5, 'Hari Poter je zauvek promenio moj odnos prema čitanju. Magičan svet koji osvaja svako srce!', '2025-10-30 09:00:00', '2026-02-20 17:30:24'),
(11, 8, 1, 4, 'Duga ali vredna svake stranice. Ana Karenjina je slojevit roman sa mnogo životnih lekcija.', '2025-11-25 10:00:00', '2026-02-20 17:30:24'),
(12, 8, 16, 5, 'Viktor Frankl pruža perspektivu koja menja život. Ova knjiga bi trebalo da bude obavezna lektira.', '2025-12-20 11:00:00', '2026-02-20 17:30:24'),
(14, 9, 15, 4, 'Odličan uvod u programiranje. Jasno objašnjeno, sa dobrim primerima. Preporučujem za početnike.', '2025-12-05 09:00:00', '2026-02-20 17:30:24'),
(16, 10, 20, 4, 'Alisa u Zemlji čuda je čista radost. Luis Kerol je stvorio svet koji nikada ne dosadi.', '2025-12-10 15:00:00', '2026-02-20 17:30:24'),
(17, 10, 8, 5, 'Hoking uspeva da kompleksnu fiziku objasni tako da je svako može razumeti. Briljantna knjiga!', '2025-12-30 10:00:00', '2026-02-20 17:30:24'),
(18, 11, 13, 4, 'Na Drini ćuprija je klasik sa razlogom. Andrić priča priču mosta koji je svedok vekova.', '2025-12-16 11:00:00', '2026-02-20 17:30:24'),
(19, 11, 4, 5, 'Hemingvej u svom najčistijem obliku. Starac i more je priča o upornosti i dostojanstvu.', '2026-01-04 09:00:00', '2026-02-20 17:30:24'),
(20, 12, 9, 4, 'Homerova Ilijada je temelj evropske književnosti. Ep koji se još uvek čita sa uživanjem.', '2025-11-30 14:00:00', '2026-02-20 17:30:24'),
(21, 12, 14, 3, 'Mobi Dik ima sjajne delove, ali je ponekad predugačak. Ipak, Ahab je nezaboravan lik.', '2025-12-25 10:00:00', '2026-02-20 17:30:24'),
(22, 13, 7, 5, 'Sapijens mi je otvorio oči. Harari piše sa strašću i znanjem. Apsolutno obavezno čitanje!', '2026-01-05 11:00:00', '2026-02-20 17:30:24'),
(23, 13, 2, 4, 'Zločin i kazna je psihološki triler pre nego što je taj žanr postojao. Dostojevski je veličanstven.', '2026-01-24 14:00:00', '2026-02-20 17:30:24'),
(24, 14, 1, 5, 'Tolstojevo remek-delo! Ana Karenjina je roman koji definiše rusku književnost. Svaka reč je na mestu.', '2026-01-22 10:00:00', '2026-02-20 17:30:24'),
(25, 14, 11, 4, 'Hari Poter i Kamen mudrosti - savršen uvod u čarobni svet. Nostalgija u svakom poglavlju.', '2026-01-30 11:00:00', '2026-02-20 17:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `description`) VALUES
(1, 'library_name', 'Gradska biblioteka', 'Naziv biblioteke'),
(2, 'working_hours', 'Pon-Pet: 08:00-20:00, Sub: 09:00-14:00', 'Radno vreme'),
(3, 'address', 'Trg slobode 1, 11000 Beograd', 'Adresa biblioteke'),
(4, 'phone', '+381 11 123 4567', 'Kontakt telefon'),
(5, 'email', 'info@biblioteka.rs', 'Kontakt email'),
(6, 'max_loans_per_user', '5', 'Maksimalan broj istovremenih zaduženja po korisniku'),
(7, 'loan_period_days', '14', 'Period zaduživanja knjiga u danima'),
(8, 'reservation_expiry_days', '3', 'Rok za preuzimanje rezervisane knjige u danima'),
(9, 'penalty_per_day', '50', 'Kazna za kašnjenje po danu (RSD)'),
(10, 'membership_rules', 'Za učlanjenje je potrebna lična karta ili pasoš. Članarina je besplatna. Članovi mogu zadužiti do 5 knjiga istovremeno na period od 14 dana.', 'Pravila za učlanjenje');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('user','librarian','admin') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `block_reason` varchar(255) DEFAULT NULL,
  `activation_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expires` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `phone`, `address`, `role`, `is_active`, `is_blocked`, `block_reason`, `activation_token`, `reset_token`, `reset_token_expires`, `created_at`, `updated_at`) VALUES
(1, 'admin@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Sistem', NULL, NULL, 'admin', 1, 0, NULL, NULL, NULL, NULL, '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(2, 'marija.petrovic@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marija', 'Petrović', '+381 63 111 2233', NULL, 'librarian', 1, 0, NULL, NULL, NULL, NULL, '2026-02-20 17:30:24', '2026-02-24 04:37:59'),
(3, 'nikola.jovanovic@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nikola', 'Jovanović', '+381 64 222 3344', NULL, 'librarian', 1, 0, NULL, NULL, NULL, NULL, '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(4, 'jelena.popovic@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jelena', 'Popović', '+381 65 333 4455', NULL, 'librarian', 1, 0, NULL, NULL, NULL, NULL, '2026-02-20 17:30:24', '2026-02-20 17:30:24'),
(5, 'petar.markovic@gmail.com', '$2y$10$MsD5XILooiHwNV0OsgzaEOmmnQ45JxJL5yi9hmvSUdi5MvV2qUnHm', 'Petar', 'Marković', '+381 60 123 4567', 'Knez Mihailova 15, Beograd', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-09-15 10:30:00', '2026-02-21 14:13:28'),
(6, 'ana.nikolic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana', 'Nikolić', '+381 61 234 5678', 'Bulevar Oslobođenja 42, Novi Sad', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-10-01 14:20:00', '2026-02-20 17:30:24'),
(7, 'stefan.djordjevic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Stefan', 'Đorđević', '+381 62 345 6789', 'Cara Dušana 8, Niš', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-10-10 09:15:00', '2026-02-20 17:30:24'),
(8, 'milica.stojanovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Milica', 'Stojanović', '+381 63 456 7890', 'Kralja Petra 23, Kragujevac', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-10-20 11:00:00', '2026-02-20 17:30:24'),
(9, 'luka.ilic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Luka', 'Ilić', '+381 64 567 8901', 'Jovana Cvijića 5, Beograd', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-11-01 16:45:00', '2026-02-20 17:30:24'),
(10, 'maja.pavlovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maja', 'Pavlović', '+381 65 678 9012', 'Vojvode Stepe 77, Beograd', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-11-10 08:30:00', '2026-02-20 17:30:24'),
(11, 'dusan.milosevic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dušan', 'Milošević', '+381 66 789 0123', 'Maksima Gorkog 12, Novi Sad', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-11-20 13:10:00', '2026-02-20 17:30:24'),
(12, 'ivana.savic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ivana', 'Savić', '+381 60 890 1234', 'Nemanjina 3, Čačak', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-12-01 10:00:00', '2026-02-20 17:30:24'),
(13, 'marko.tanaskovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marko', 'Tanasković', '+381 63 112 3456', 'Studentski trg 3, Beograd', 'user', 1, 0, NULL, NULL, NULL, NULL, '2025-12-15 15:20:00', '2026-02-20 17:30:24'),
(14, 'jovana.ristic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jovana', 'Ristić', '+381 64 223 4567', 'Svetozara Markovića 10, Beograd', 'user', 1, 0, NULL, NULL, NULL, NULL, '2026-01-05 09:00:00', '2026-02-20 17:30:24'),
(15, 'test@mail.com', '$2y$10$gtB3VlPVFe.1qy9lhG1T8OF25en768K7txSmMO028rPwk3NdmyTcW', 'Mateja', 'Test', NULL, NULL, 'user', 1, 0, NULL, NULL, NULL, NULL, '2026-02-21 12:11:07', '2026-02-24 04:15:22'),
(16, 'admin@library.com', '$2y$10$I9rWytjjzUoj6qpXyaJc..I.vngABdOoH.GfONmph3WPvRonrRcx.', 'System', 'Administrator', '000000000', 'Library Office', 'admin', 1, 0, NULL, NULL, NULL, NULL, '2026-02-21 23:00:32', '2026-02-22 23:39:19'),
(17, 'apiuser@test.com', '$2y$10$O.k9v62K3JKbcRbaL..eNuiV6TX/E5TwDgnlAYuKQyWIVKH4Y4Z4S', '', '', NULL, NULL, 'user', 1, 0, NULL, NULL, NULL, NULL, '2026-02-22 13:26:39', '2026-02-22 13:26:39'),
(22, 'apiuser2@test.com', '$2y$10$CnrOZ5Uk11gBCKDAo43vSu7QfsbyQhULiCwmnKxn4XMtRtH2AXf8a', '', '', NULL, NULL, 'user', 1, 0, NULL, NULL, NULL, NULL, '2026-02-22 23:33:39', '2026-02-22 23:33:39'),
(29, 'testmobile@mail.com', '$2y$10$wHqJxZV1p8y3d7eC9zR1HOFxG6rR4e8x7yT6uI0pW8kJ9nM5xBqK2', 'Mobile', 'User', NULL, NULL, 'user', 1, 0, NULL, NULL, NULL, NULL, '2026-02-23 19:03:15', '2026-02-23 19:03:15');

-- --------------------------------------------------------

--
-- Table structure for table `user_qr_cards`
--

CREATE TABLE `user_qr_cards` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `qr_token` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_book_statistics`
-- (See below for the actual view)
--
CREATE TABLE `v_book_statistics` (
`id` int(11)
,`title` varchar(255)
,`author` varchar(255)
,`total_copies` int(11)
,`available_copies` int(11)
,`total_loans` bigint(21)
,`active_loans` bigint(21)
,`total_reservations` bigint(21)
,`avg_rating` decimal(7,4)
,`review_count` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_user_statistics`
-- (See below for the actual view)
--
CREATE TABLE `v_user_statistics` (
`id` int(11)
,`first_name` varchar(100)
,`last_name` varchar(100)
,`email` varchar(255)
,`role` enum('user','librarian','admin')
,`is_active` tinyint(1)
,`is_blocked` tinyint(1)
,`total_loans` bigint(21)
,`active_loans` bigint(21)
,`overdue_loans` bigint(21)
,`total_penalties` decimal(32,2)
,`total_reviews` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure for view `v_book_statistics`
--
DROP TABLE IF EXISTS `v_book_statistics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_book_statistics`  AS SELECT `b`.`id` AS `id`, `b`.`title` AS `title`, `b`.`author` AS `author`, `b`.`total_copies` AS `total_copies`, `b`.`available_copies` AS `available_copies`, count(distinct `l`.`id`) AS `total_loans`, count(distinct case when `l`.`status` in ('active','overdue') then `l`.`id` end) AS `active_loans`, count(distinct `r`.`id`) AS `total_reservations`, coalesce(avg(`rv`.`rating`),0) AS `avg_rating`, count(distinct `rv`.`id`) AS `review_count` FROM (((`books` `b` left join `loans` `l` on(`b`.`id` = `l`.`book_id`)) left join `reservations` `r` on(`b`.`id` = `r`.`book_id` and `r`.`status` in ('pending','confirmed'))) left join `reviews` `rv` on(`b`.`id` = `rv`.`book_id`)) GROUP BY `b`.`id` ;

-- --------------------------------------------------------

--
-- Structure for view `v_user_statistics`
--
DROP TABLE IF EXISTS `v_user_statistics`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_user_statistics`  AS SELECT `u`.`id` AS `id`, `u`.`first_name` AS `first_name`, `u`.`last_name` AS `last_name`, `u`.`email` AS `email`, `u`.`role` AS `role`, `u`.`is_active` AS `is_active`, `u`.`is_blocked` AS `is_blocked`, count(distinct `l`.`id`) AS `total_loans`, count(distinct case when `l`.`status` in ('active','overdue') then `l`.`id` end) AS `active_loans`, count(distinct case when `l`.`status` = 'overdue' then `l`.`id` end) AS `overdue_loans`, coalesce(sum(`l`.`penalty_amount`),0) AS `total_penalties`, count(distinct `rv`.`id`) AS `total_reviews` FROM ((`users` `u` left join `loans` `l` on(`u`.`id` = `l`.`user_id`)) left join `reviews` `rv` on(`u`.`id` = `rv`.`user_id`)) WHERE `u`.`role` = 'user' GROUP BY `u`.`id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_title` (`title`),
  ADD KEY `idx_author` (`author`),
  ADD KEY `idx_isbn` (`isbn`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `location_id` (`location_id`);
ALTER TABLE `books` ADD FULLTEXT KEY `idx_fulltext` (`title`,`author`,`description`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `thread_id` (`thread_id`);

--
-- Indexes for table `chat_threads`
--
ALTER TABLE `chat_threads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `device_logs`
--
ALTER TABLE `device_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_ip` (`ip_address`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `issued_by` (`issued_by`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_book` (`book_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_due_date` (`due_date`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `membership_requests`
--
ALTER TABLE `membership_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `idx_sender` (`sender_id`),
  ADD KEY `idx_receiver` (`receiver_id`),
  ADD KEY `idx_read` (`is_read`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_read` (`is_read`);

--
-- Indexes for table `reading_progress`
--
ALTER TABLE `reading_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_progress` (`user_id`,`book_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `confirmed_by` (`confirmed_by`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_book` (`book_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`user_id`,`book_id`),
  ADD KEY `idx_book` (`book_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `user_qr_cards`
--
ALTER TABLE `user_qr_cards`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `chat_threads`
--
ALTER TABLE `chat_threads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `device_logs`
--
ALTER TABLE `device_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `membership_requests`
--
ALTER TABLE `membership_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reading_progress`
--
ALTER TABLE `reading_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_qr_cards`
--
ALTER TABLE `user_qr_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`thread_id`) REFERENCES `chat_threads` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `device_logs`
--
ALTER TABLE `device_logs`
  ADD CONSTRAINT `device_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `loans_ibfk_3` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `membership_requests`
--
ALTER TABLE `membership_requests`
  ADD CONSTRAINT `membership_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `messages` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reading_progress`
--
ALTER TABLE `reading_progress`
  ADD CONSTRAINT `reading_progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reading_progress_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
