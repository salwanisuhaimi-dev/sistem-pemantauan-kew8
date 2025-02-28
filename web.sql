-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2025 at 10:48 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web`
--

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `short` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `short`) VALUES
(3, 'bahagian digital dan teknologi', 'BDTM'),
(5, 'bahagian gaji dan elaun', 'BGE'),
(1, 'bahagian khidmat pengurusan', 'BKP'),
(6, 'bahagian pembangunan modal insan', 'BMI'),
(2, 'bahagian pencen', 'BP'),
(4, 'bahagian perkhidmatan', 'BK'),
(0, 'Lain-lain', 'Lain-lain'),
(10, 'pejabat ketua pengarah perkhidmatan awam', 'PKPPA'),
(7, 'Unit Integriti', 'UI'),
(8, 'Unit Komunikasi Korporat', 'UKK'),
(9, 'unit penasihat undang-undang', 'PUU');

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` int(11) NOT NULL,
  `file_id` varchar(60) NOT NULL,
  `transaction_id` varchar(60) NOT NULL,
  `penyedia_id` varchar(60) NOT NULL,
  `tarikh_disediakan` date NOT NULL,
  `penyemak_id` varchar(60) NOT NULL,
  `tarikh_disemak` date NOT NULL,
  `pengesah_id` varchar(60) NOT NULL,
  `tarikh_disahkan` date NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `tarikh_hantar_dari_s` date NOT NULL,
  `tarikh_terima_kewangan` date NOT NULL,
  `tarikh_agihan_fail` date NOT NULL,
  `pic_sektor_w_id` varchar(60) NOT NULL,
  `tarikh_selesai_proses` date NOT NULL,
  `bulan_larian_gaji` varchar(30) NOT NULL,
  `tarikh_kembali_fail` date NOT NULL,
  `catatan` varchar(100) NOT NULL,
  `kuiri` int(11) NOT NULL,
  `tarikh_kuiri` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `file_id`, `transaction_id`, `penyedia_id`, `tarikh_disediakan`, `penyemak_id`, `tarikh_disemak`, `pengesah_id`, `tarikh_disahkan`, `kategori`, `tarikh_hantar_dari_s`, `tarikh_terima_kewangan`, `tarikh_agihan_fail`, `pic_sektor_w_id`, `tarikh_selesai_proses`, `bulan_larian_gaji`, `tarikh_kembali_fail`, `catatan`, `kuiri`, `tarikh_kuiri`) VALUES
(7, 'KEW1109849801', 'TR836803831', 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-19', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2024-12-20', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2024-12-23', 'Tindakan Sektor W', '2024-12-26', '2024-12-27', '2024-12-27', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', '0000-00-00', '', '0000-00-00', 'salah kira ', 1, '2024-12-26'),
(9, 'KEW1370323056', 'TR447145802', 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-26', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2024-12-27', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2025-01-02', 'Tindakan Sektor W', '2024-12-26', '0000-00-00', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', 0, '0000-00-00'),
(12, 'KEW1546257741', 'TR1322728449', 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-23', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2025-01-24', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2025-01-28', 'Tindakan Sektor W', '2025-01-23', '0000-00-00', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', 0, '0000-00-00'),
(10, 'KEW1857289417', 'TR1053423520', 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-08', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2025-01-09', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2025-01-10', 'Tindakan Sektor W', '2025-01-22', '2025-01-22', '2025-01-23', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', '2025-01-22', '2025-02', '2025-01-22', '', 0, '0000-00-00'),
(13, 'KEW1982351760', 'TR56142632', '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-15', 'e900de3dc2be5e17c6d8bf0d1a44be1419fb7067', '2025-01-16', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', '2025-01-17', 'Tindakan Sektor W', '2025-01-28', '0000-00-00', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', 0, '0000-00-00'),
(6, 'KEW2068572934', 'TR203467024', 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-19', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2024-12-20', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2024-12-24', 'Tindakan Sektor W', '2024-12-26', '2024-12-26', '2024-12-27', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', '2024-12-26', '2024-12', '2024-12-27', '', 0, '0000-00-00'),
(11, 'KEW2091602722', 'TR1755572172', 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-03', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2025-01-07', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2025-01-08', 'Tindakan Sektor W', '2025-01-23', '2025-01-23', '2025-01-23', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', '2025-01-23', '2025-02', '2025-01-24', '', 0, '0000-00-00'),
(8, 'KEW239528174', 'TR836803831', 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-30', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2024-12-31', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2024-12-31', 'Tindakan Sektor W', '2024-12-26', '2024-12-27', '2024-12-27', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', '2024-12-31', '2024-12', '2024-12-31', '', 0, '0000-00-00'),
(5, 'KEW387757584', 'TR305340335', 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-18', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2024-12-19', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2024-12-31', 'Tindakan Sektor W', '0000-00-00', '0000-00-00', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', 0, '0000-00-00'),
(4, 'KEW413378556', 'TR897848456', 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-07-31', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '2024-08-05', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', '2024-08-08', 'Tindakan Sektor W', '2024-08-09', '2024-08-11', '2024-08-12', '24ed69599bba3a523f889075c7fd6ebd60992d8e', '0000-00-00', '', '0000-00-00', '', 0, '0000-00-00'),
(14, 'KEW783526514', 'TR1338862646', '260993e3953abab33e88e3e5ca80575fb0307701', '2025-02-07', '3e7046aac7c7c1b92f1a0484a47f74181bb5e98b', '0000-00-00', '', '0000-00-00', 'Tindakan Sektor W', '0000-00-00', '0000-00-00', '0000-00-00', '', '0000-00-00', '', '0000-00-00', '', 0, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `name`) VALUES
(88, '10'),
(89, '12'),
(90, '13'),
(91, '14'),
(92, '32'),
(93, '9'),
(14, 'b1'),
(76, 'b10'),
(79, 'b2'),
(78, 'b5'),
(77, 'b6'),
(75, 'b9'),
(67, 'c5'),
(7, 'dg10'),
(9, 'dg12'),
(5, 'dg13'),
(6, 'dg14'),
(8, 'dg9'),
(50, 'dv10'),
(49, 'dv9'),
(53, 'e1'),
(74, 'e10'),
(73, 'e9'),
(34, 'f10'),
(33, 'f12'),
(32, 'f13'),
(31, 'f14'),
(35, 'f9'),
(71, 'fa5'),
(70, 'fa6'),
(69, 'fa7'),
(15, 'ft1'),
(22, 'g13'),
(21, 'g14'),
(46, 'h1'),
(47, 'h2'),
(60, 'j1'),
(16, 'j10'),
(42, 'ja5'),
(41, 'ja6'),
(52, 'KAT'),
(87, 'khas c'),
(48, 'kp2'),
(65, 'kp7'),
(40, 'l10'),
(37, 'l12'),
(38, 'l13'),
(36, 'l14'),
(39, 'l9'),
(29, 'm10'),
(28, 'm12'),
(26, 'm13'),
(25, 'm14'),
(30, 'm9'),
(19, 'n1'),
(58, 'n2'),
(57, 'n5'),
(55, 'n6'),
(56, 'n7'),
(54, 's1'),
(18, 's10'),
(17, 's12'),
(24, 's13'),
(23, 's14'),
(64, 's5'),
(66, 's6'),
(59, 's7'),
(68, 's8'),
(20, 's9'),
(86, 'turus I'),
(85, 'turus II'),
(84, 'turus III'),
(83, 'utama a'),
(82, 'utama b'),
(81, 'utama c'),
(45, 'w1'),
(12, 'w10'),
(11, 'w12'),
(10, 'w14'),
(44, 'w2'),
(43, 'w3'),
(63, 'w5'),
(62, 'w6'),
(61, 'w7'),
(13, 'w9'),
(3, 'wa10'),
(2, 'wa12'),
(1, 'wa13'),
(4, 'wa9');

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `date`) VALUES
(3, '2024-01-01'),
(4, '2024-01-25'),
(5, '2024-02-01'),
(6, '2024-03-28'),
(7, '2024-04-10'),
(8, '2024-04-11'),
(9, '2024-05-01'),
(10, '2024-06-03'),
(11, '2024-06-17'),
(12, '2024-09-16'),
(13, '2024-10-31'),
(14, '2024-12-25'),
(15, '2025-01-01'),
(16, '2025-01-29'),
(17, '2025-01-30'),
(18, '2025-03-31');

-- --------------------------------------------------------

--
-- Table structure for table `mails`
--

CREATE TABLE `mails` (
  `id` int(11) NOT NULL,
  `mail_id` varchar(60) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `recipient_id` varchar(60) NOT NULL,
  `transaction_id` varchar(60) NOT NULL,
  `post` varchar(100) NOT NULL,
  `is_read` int(11) NOT NULL,
  `datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mails`
--

INSERT INTO `mails` (`id`, `mail_id`, `user_id`, `recipient_id`, `transaction_id`, `post`, `is_read`, `datetime`) VALUES
(97, 'MA1002336092', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(93, 'MA1002453830', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(41, 'MA1007040667', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(103, 'MA1016784560', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(11, 'MA1019620861', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 1, '2025-02-25 03:50:58'),
(55, 'MA1020372809', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(90, 'MA1028357011', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 1, '2025-02-25 03:50:58'),
(46, 'MA1031690489', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(107, 'MA1041255653', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(15, 'MA1052681321', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(54, 'MA106533467', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(116, 'MA1070970953', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(106, 'MA1090628007', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(58, 'MA110500243', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(126, 'MA1105258074', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(50, 'MA11081126', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(115, 'MA1123667977', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(76, 'MA1135817845', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(109, 'MA1136608598', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(42, 'MA1137290881', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(44, 'MA1152385369', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(134, 'MA1168141903', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(88, 'MA1180431700', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(108, 'MA1182910860', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(83, 'MA1192432047', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(78, 'MA1200725436', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(79, 'MA1211167489', 'd483ea0ce454483145215b5f2fe133583e200d6c', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah diagihkan', 0, '2025-02-25 03:50:58'),
(17, 'MA126998449', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(32, 'MA1279362503', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(96, 'MA1326594830', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(12, 'MA1329363764', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(33, 'MA1330683037', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(35, 'MA1393793644', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(13, 'MA1432850168', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(104, 'MA1481765144', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(37, 'MA1517810624', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(94, 'MA1550105611', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(63, 'MA1576424468', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(80, 'MA1581367105', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(85, 'MA1602412509', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(68, 'MA1623378117', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(128, 'MA1639326048', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(121, 'MA1652932983', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(72, 'MA1683244975', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(69, 'MA1685555713', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(31, 'MA1717633175', 'e50de13337073cd007f5a2a317555b844c555ccc', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah disediakan', 0, '2025-02-25 03:50:58'),
(59, 'MA1742752914', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(130, 'MA1828203863', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(127, 'MA1828821551', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(125, 'MA1829334456', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(71, 'MA1852414405', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(74, 'MA1871040549', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(47, 'MA1876948014', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(65, 'MA1879331052', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(120, 'MA1900204956', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(137, 'MA1917832561', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 1, '2025-02-25 07:55:37'),
(18, 'MA1918388731', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(91, 'MA1919630757', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(64, 'MA1934052789', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(19, 'MA1935601638', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(75, 'MA1951952317', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(67, 'MA1969670867', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(100, 'MA198139481', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(99, 'MA1998901153', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(87, 'MA2020944024', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(105, 'MA2023479709', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(39, 'MA203196062', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(132, 'MA2032236216', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(70, 'MA2037371152', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(92, 'MA2042871602', 'e50de13337073cd007f5a2a317555b844c555ccc', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disediakan', 0, '2025-02-25 03:50:58'),
(131, 'MA2050601345', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(114, 'MA2057465309', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(21, 'MA2069075561', 'd483ea0ce454483145215b5f2fe133583e200d6c', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah diagihkan', 0, '2025-02-25 03:50:58'),
(98, 'MA2135057246', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(122, 'MA2139112441', 'e50de13337073cd007f5a2a317555b844c555ccc', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah disediakan', 1, '2025-02-25 03:50:58'),
(36, 'MA217776796', 'e50de13337073cd007f5a2a317555b844c555ccc', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disediakan', 0, '2025-02-25 03:50:58'),
(86, 'MA248854002', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(129, 'MA304538116', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(57, 'MA341794796', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(45, 'MA345873836', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(110, 'MA34604634', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(73, 'MA358033599', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(62, 'MA361537986', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(118, 'MA392978268', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(84, 'MA430246826', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(38, 'MA464199883', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(53, 'MA468376968', 'd483ea0ce454483145215b5f2fe133583e200d6c', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah diagihkan', 1, '2025-02-25 03:50:58'),
(40, 'MA479553550', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(60, 'MA480654061', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(101, 'MA485313721', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(43, 'MA500332384', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(119, 'MA514281994', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(89, 'MA524022685', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(66, 'MA581158543', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 1, '2025-02-25 03:50:58'),
(124, 'MA585468865', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah disemak', 0, '2025-02-25 03:50:58'),
(102, 'MA585695195', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(56, 'MA616202305', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(16, 'MA635489081', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(81, 'MA647165593', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(51, 'MA661979970', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(49, 'MA662796909', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(61, 'MA685535686', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(34, 'MA718590445', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(123, 'MA779957532', 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah disemak', 1, '2025-02-25 03:50:58'),
(135, 'MA786209756', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(136, 'MA817992190', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(112, 'MA821663670', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(48, 'MA850178106', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR203467024', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(133, 'MA862606560', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR447145802', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(113, 'MA896026576', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(14, 'MA897111118', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR897848456', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58'),
(111, 'MA900711821', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(95, 'MA928894397', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah disahkan', 0, '2025-02-25 03:50:58'),
(117, 'MA952806212', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah selesai', 0, '2025-02-25 03:50:58'),
(82, 'MA955532905', '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dikuiri', 0, '2025-02-25 03:50:58'),
(77, 'MA993677482', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'TR836803831', 'Kew. 8 telah dihantar', 0, '2025-02-25 03:50:58');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `name` varchar(60) NOT NULL,
  `link` varchar(60) NOT NULL,
  `icon_link` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `name`, `link`, `icon_link`) VALUES
(0, '', '', ''),
(1, 'Pertukaran', 'pertukaran', 'bx bx-grid-alt nav_icon'),
(2, 'Prestasi', 'prestasi', 'bx bx-grid-alt nav_icon'),
(3, 'Elaun & Kemudahan Lain', 'elaun_kemudahan_lain', 'bx bx-grid-alt nav_icon'),
(4, 'Cuti', 'cuti', 'bx bx-grid-alt nav_icon'),
(5, 'Tatatertib', 'tatatertib', 'bx bx-grid-alt nav_icon'),
(6, 'Penamatan Perkhidmatan', 'penamatan_perkhidmatan', 'bx bx-grid-alt nav_icon'),
(7, 'Pelantikan', 'pelantikan', 'bx bx-grid-alt nav_icon'),
(8, 'Urusan-urusan Lain', 'urusan_urusan_lain', 'bx bx-grid-alt nav_icon');

-- --------------------------------------------------------

--
-- Table structure for table `personnels`
--

CREATE TABLE `personnels` (
  `id` int(11) NOT NULL,
  `personnel_id` varchar(60) NOT NULL,
  `file_no` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mykad` varchar(12) NOT NULL,
  `grade_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `penempatan` varchar(30) NOT NULL,
  `user_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personnels`
--

INSERT INTO `personnels` (`id`, `personnel_id`, `file_no`, `name`, `mykad`, `grade_id`, `department_id`, `penempatan`, `user_id`) VALUES
(2, '0a814f237061d8bb6b7f61663ac2db360dba9722', 'JPA(T)P.160864', 'liyana jalwati binti alias', '870408105666', 48, 6, 'Hakiki', 'e50de13337073cd007f5a2a317555b844c555ccc'),
(3, '5bcbbbbab48c852e0b968a3355f8421362ad5569', 'JPA(T)P.173606', 'nur kamarul syaabah ng binti mohammad hafiz', '950117015492', 19, 6, 'Hakiki', 'e50de13337073cd007f5a2a317555b844c555ccc'),
(4, 'c0a2c280e6f29b30947decb31b725f1f87cb9247', 'JPA(T)P.146404', 'Mohd Noor Fazli Bin Mamat', '850303065162', 48, 6, 'Hakiki', 'e50de13337073cd007f5a2a317555b844c555ccc'),
(5, '9a7c39fd757cd688bf2a2f9f2bbf9092782c3d17', 'JPA(T)P.114478', 'nurmahizan binti mokhtar @ mohamed ', '800901016014', 3, 6, 'Hakiki', 'e50de13337073cd007f5a2a317555b844c555ccc'),
(11, '62a42149a04539587a09ab3d87f17de8f6871f9f', 'JPA(T)P.889526', 'lee kuan yew', '800512142536', 29, 1, 'Kumpulan', '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574'),
(12, 'b1f792063112094cae10002584bf9ebcafb6b561', 'JPA(T)P.889236', 'rozairi bin ruzman', '761115125263', 25, 1, 'Kumpulan', '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574'),
(13, 'a02148d65b6e3218c9f795594faacd7b9c004332', 'JPA(T)P.152639', 'siti khadijah binti halimi', '900115146393', 29, 1, 'Kumpulan', '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574'),
(14, '41ebe11eafdeb4f1037135d7cc15c18e0fdb391b', 'JPA(T)P.880826', 'aminah binti abu', '800501142596', 28, 1, 'Kumpulan', '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574'),
(16, 'e1ff8a57f98e7423be54061a10f751dd31b8fb63', 'JPA(T)P.126593', 'Siti Rohana Binti Razak', '800112102396', 58, 5, 'Hakiki', '260993e3953abab33e88e3e5ca80575fb0307701');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `sector_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `short` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`id`, `name`, `sector_id`, `role_id`, `short`) VALUES
(1, 'Pembantu Tadbir', 1, 1, 'PT(U)S'),
(2, 'Penolong Akauntan Kanan', 2, 2, 'PAK(U)W'),
(3, 'Penolong Akauntan', 2, 2, 'PA(U)W'),
(4, 'Pembantu Tadbir (Kewangan)', 2, 1, 'PW(U)W'),
(5, 'Ketua Penolong Pengarah', 1, 3, 'KPP(U)S'),
(6, 'Ketua Penolong Pengarah', 2, 3, 'KPP(U)W'),
(7, 'Ketua Penolong Pengarah', 3, 3, 'KPP(U)X'),
(8, 'Penolong Pengarah', 1, 3, 'PP(U)S'),
(9, 'Penolong Pengarah', 2, 3, 'PP(U)W'),
(10, 'Penolong Pengarah', 3, 3, 'PP(U)X'),
(11, 'Ketua Pembantu Tadbir', 1, 2, 'KPT(U)S'),
(12, 'Ketua Pembantu Tadbir', 2, 2, 'KPW(U)W'),
(13, 'Ketua Pembantu Tadbir', 3, 2, 'KPT(U)X'),
(14, 'Pembantu Tadbir', 3, 1, 'PT(U)X');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(3, 'Pengesah'),
(1, 'Penyedia'),
(2, 'Penyemak');

-- --------------------------------------------------------

--
-- Table structure for table `sectors`
--

CREATE TABLE `sectors` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `short` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sectors`
--

INSERT INTO `sectors` (`id`, `name`, `short`) VALUES
(0, 'Lain-lain', ''),
(1, 'Sektor Pengurusan Personel', 'S'),
(2, 'Sektor Gaji Dan Bayaran', 'W'),
(3, 'Sektor Pengurusan Jawatan Kumpulan', 'X');

-- --------------------------------------------------------

--
-- Table structure for table `submodules`
--

CREATE TABLE `submodules` (
  `id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submodules`
--

INSERT INTO `submodules` (`id`, `module_id`, `name`) VALUES
(1, 2, 'PGT'),
(2, 2, 'Pemangkuan'),
(3, 2, 'Kenaikan Pangkat'),
(4, 2, 'Anugerah Perkhidmatan Cemerlang'),
(5, 2, 'BKK/Bonus'),
(6, 4, 'Cuti Sakit Tambahan'),
(7, 4, 'Cuti Sakit Lanjutan Separuh Gaji'),
(8, 4, 'Cuti Sakit Lanjutan Tanpa Gaji'),
(9, 4, 'Cuti Haji'),
(10, 4, 'Cuti Belajar'),
(11, 4, 'Cuti Separuh Gaji (14 Hari)'),
(12, 4, 'Cuti Separuh Gaji (Lebih 14 Hari)'),
(13, 4, 'Cuti Menjaga Anak'),
(14, 4, 'Cuti Mengikut Pasangan'),
(15, 4, 'Cuti Sakit Tibi/Kusta/Barah'),
(16, 5, 'Tahan Kerja'),
(17, 5, 'Gantung Kerja'),
(18, 5, 'Amaran'),
(19, 5, 'Denda'),
(20, 5, 'Lucut Hak Emolumen'),
(21, 5, 'Tangguh Pergerakan Gaji'),
(22, 5, 'Tahan Gaji'),
(23, 5, 'Turun Pangkat'),
(24, 5, 'Buang Kerja'),
(25, 6, 'Persaraan Paksa'),
(26, 6, 'Persaraan Pilihan'),
(27, 6, 'Persaraan ASK'),
(28, 6, 'Persaraan Terbitan'),
(29, 6, 'PDKA'),
(32, 4, 'Cuti Sakit Tibi/Kusta/Barah Separuh Gaji/ Tanpa Gaji'),
(33, 4, 'Cuti Kursus Sambilan'),
(34, 5, 'Surcaj'),
(35, 7, 'Pelantikan'),
(36, 7, 'Pengesahan Pelantikan'),
(37, 7, 'Pengesahan Dalam Perkhidmatan'),
(38, 7, 'Pelanjutan Tempoh Percubaan'),
(39, 7, 'Pemberian Taraf Berpencen'),
(40, 1, 'Pertukaran Masuk'),
(41, 1, 'Pertukaran Keluar'),
(42, 1, 'Pertukaran Dalaman'),
(43, 8, 'SPECK'),
(44, 4, 'Cuti Umrah/Keagamaan'),
(45, 4, 'Cuti Tanpa Gaji Bab C');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(60) NOT NULL,
  `personnel_id` varchar(60) NOT NULL,
  `col_1` date NOT NULL,
  `col_2` date NOT NULL,
  `col_3` date NOT NULL,
  `col_4` date NOT NULL,
  `col_5` date NOT NULL,
  `col_6` date NOT NULL,
  `col_7` date NOT NULL,
  `col_8` date NOT NULL,
  `col_9` int(11) NOT NULL,
  `tarikh_dokumen_lengkap` date NOT NULL,
  `tarikh_hrmis` date NOT NULL,
  `tarikh_bpk` date NOT NULL,
  `module_id` int(11) NOT NULL,
  `submodule` varchar(100) NOT NULL,
  `status` varchar(60) NOT NULL,
  `kpi_1` int(11) NOT NULL,
  `kpi_2` int(11) NOT NULL,
  `kpi_3` int(11) NOT NULL,
  `kpi_4` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_id`, `personnel_id`, `col_1`, `col_2`, `col_3`, `col_4`, `col_5`, `col_6`, `col_7`, `col_8`, `col_9`, `tarikh_dokumen_lengkap`, `tarikh_hrmis`, `tarikh_bpk`, `module_id`, `submodule`, `status`, `kpi_1`, `kpi_2`, `kpi_3`, `kpi_4`, `user_id`, `datetime`) VALUES
(4, 'TR203467024', '9a7c39fd757cd688bf2a2f9f2bbf9092782c3d17', '2024-12-04', '2024-12-18', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2024-12-04', '0000-00-00', '0000-00-00', 4, 'Cuti Sakit Tambahan', 'Selesai', 5, 11, 0, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-26 01:21:44'),
(5, 'TR836803831', '0a814f237061d8bb6b7f61663ac2db360dba9722', '2024-12-18', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2024-12-18', '2025-01-08', '2025-01-10', 4, 'Cuti Belajar', 'Selesai', 9, 0, 8, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-26 04:18:43'),
(6, 'TR1460297234', 'c0a2c280e6f29b30947decb31b725f1f87cb9247', '2024-12-17', '2024-12-18', '2024-12-18', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2024-12-18', '0000-00-00', '0000-00-00', 7, 'Pelanjutan Tempoh Percubaan', 'Belum Sediakan', 0, 0, 0, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-23 07:28:11'),
(9, 'TR758689620', '0a814f237061d8bb6b7f61663ac2db360dba9722', '0000-00-00', '2024-12-23', '2024-12-24', '2024-12-25', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2024-12-24', '0000-00-00', '0000-00-00', 1, 'Pertukaran Dalaman', 'Belum Sediakan', 0, 0, 0, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-26 04:21:22'),
(10, 'TR447145802', 'c0a2c280e6f29b30947decb31b725f1f87cb9247', '2024-12-17', '2024-12-19', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2024-12-17', '0000-00-00', '0000-00-00', 4, 'Cuti Sakit Lanjutan Tanpa Gaji', 'Dihantar', 9, 3, 0, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2024-12-26 07:12:58'),
(12, 'TR1053423520', '5bcbbbbab48c852e0b968a3355f8421362ad5569', '2025-01-08', '2025-01-16', '2025-01-17', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-08', '0000-00-00', '0000-00-00', 4, 'Cuti Sakit Lanjutan Tanpa Gaji', 'Selesai', 5, 8, 5, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-22 03:27:48'),
(13, 'TR1244829755', 'c0a2c280e6f29b30947decb31b725f1f87cb9247', '2025-01-08', '2025-01-09', '2025-01-01', '2025-01-14', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '0000-00-00', '0000-00-00', '0000-00-00', 2, 'Pemangkuan', 'Belum Sediakan', 0, 0, 0, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-22 03:37:39'),
(14, 'TR1755572172', '9a7c39fd757cd688bf2a2f9f2bbf9092782c3d17', '2025-01-01', '2025-01-09', '2025-01-03', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-02', '2025-01-22', '2025-01-30', 6, 'Persaraan Pilihan', 'Selesai', 6, 0, 4, 4, 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-23 03:26:26'),
(15, 'TR1322728449', 'c0a2c280e6f29b30947decb31b725f1f87cb9247', '2025-01-09', '2025-03-07', '2025-01-15', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-01', '0000-00-00', '0000-00-00', 6, 'Persaraan ASK', 'Dihantar', 45, 0, 10, 0, 'e50de13337073cd007f5a2a317555b844c555ccc', '2025-01-23 03:34:04'),
(16, 'TR56142632', '62a42149a04539587a09ab3d87f17de8f6871f9f', '2025-01-01', '2025-01-23', '2025-01-16', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-15', '0000-00-00', '0000-00-00', 6, 'Persaraan ASK', 'Dihantar', 7, 0, 2, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-28 02:26:44'),
(17, 'TR1478814656', '62a42149a04539587a09ab3d87f17de8f6871f9f', '2025-01-02', '2025-01-09', '2025-01-21', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-02', '0000-00-00', '0000-00-00', 4, 'Cuti Sakit Tambahan', 'Belum Sediakan', 6, 14, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 06:38:08'),
(18, 'TR873334613', 'b1f792063112094cae10002584bf9ebcafb6b561', '2025-01-01', '2025-01-10', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-01', '0000-00-00', '0000-00-00', 4, 'Cuti Kursus Sambilan', 'Belum Sediakan', 7, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 06:45:14'),
(19, 'TR749207425', 'a02148d65b6e3218c9f795594faacd7b9c004332', '2025-01-02', '2025-01-23', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-02', '0000-00-00', '0000-00-00', 4, 'Cuti Haji', 'Belum Sediakan', 16, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 07:18:30'),
(20, 'TR1816481676', 'a02148d65b6e3218c9f795594faacd7b9c004332', '2025-01-09', '2025-01-24', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-09', '0000-00-00', '0000-00-00', 3, 'elaun perjalanan', 'Belum Sediakan', 12, 12, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 08:00:50'),
(21, 'TR189410274', 'a02148d65b6e3218c9f795594faacd7b9c004332', '2025-01-15', '2025-01-16', '2025-01-09', '2025-01-29', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 2, '2025-01-16', '0000-00-00', '0000-00-00', 8, 'pembentungan', 'Belum Sediakan', 9, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 09:18:04'),
(22, 'TR385348451', '41ebe11eafdeb4f1037135d7cc15c18e0fdb391b', '0000-00-00', '2025-01-22', '2025-01-23', '2025-01-27', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-23', '0000-00-00', '0000-00-00', 1, 'Pertukaran Dalaman', 'Belum Sediakan', 0, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 09:33:25'),
(23, 'TR1330527613', '62a42149a04539587a09ab3d87f17de8f6871f9f', '2025-01-01', '2025-01-03', '2025-01-07', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-03', '0000-00-00', '0000-00-00', 2, 'PGT', 'Belum Sediakan', 0, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 09:41:55'),
(24, 'TR2010423177', '62a42149a04539587a09ab3d87f17de8f6871f9f', '2025-01-02', '2025-01-03', '2024-12-30', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-03', '0000-00-00', '0000-00-00', 5, 'Tahan Kerja', 'Belum Sediakan', 0, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 09:47:05'),
(25, 'TR1221155663', 'a02148d65b6e3218c9f795594faacd7b9c004332', '2025-01-01', '2025-01-02', '2025-01-07', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-01-02', '0000-00-00', '0000-00-00', 7, 'Pengesahan Pelantikan', 'Belum Sediakan', 0, 0, 0, 0, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', '2025-01-23 09:50:38'),
(27, 'TR1338862646', 'e1ff8a57f98e7423be54061a10f751dd31b8fb63', '0000-00-00', '2025-02-04', '2025-02-07', '2025-02-10', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 0, '2025-02-07', '0000-00-00', '0000-00-00', 1, 'Pertukaran Dalaman', 'Belum Semak', 0, 0, 0, 0, '260993e3953abab33e88e3e5ca80575fb0307701', '2025-02-17 04:29:27');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) NOT NULL,
  `name` varchar(60) NOT NULL,
  `sector_id` int(11) NOT NULL,
  `penyelia_id` varchar(60) NOT NULL,
  `penyelia2_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `sector_id`, `penyelia_id`, `penyelia2_id`) VALUES
(1, 'Unit Perkhidmatan Kumpulan 1', 3, 'e900de3dc2be5e17c6d8bf0d1a44be1419fb7067', 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c'),
(2, 'Unit Perkhidmatan Kumpulan 2', 3, 'e900de3dc2be5e17c6d8bf0d1a44be1419fb7067', 'b61e8e6c6c2e11fb840b69cde58af17d41562a25'),
(3, 'Unit Pekhidmatan Hakiki 1', 1, '3e7046aac7c7c1b92f1a0484a47f74181bb5e98b', 'a7b2ed3418edd04f9ffb3552a3e51b766b2e011d'),
(4, 'Unit Perkhidmatan Hakiki 2', 1, 'be88f624e0090f04b2bc00e2e3006467ecf169a1', '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e'),
(5, 'Unit Gaji', 2, '', ''),
(6, 'Unit Bayaran Pengurusan', 2, '', ''),
(7, 'Keseluruhan Unit', 0, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mykad` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(60) NOT NULL,
  `sector_id` varchar(60) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `not_unit_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_admin` int(11) NOT NULL,
  `is_superadmin` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `is_verified` int(11) NOT NULL COMMENT '(1=verified,0=none)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `name`, `mykad`, `email`, `password`, `sector_id`, `unit_id`, `not_unit_id`, `role_id`, `is_admin`, `is_superadmin`, `position_id`, `is_verified`) VALUES
(2, 'e86b5dd3d0f88af1fd848ecdea6d32637df2980c', 'mohd azizi bin jaafar', '761116105047', 'azizi.jaafar@jpa.gov.my', '$2y$10$7mSW.Fw3nYqKoq5W2ytxzu69KMryy2H3W5agSAyNJRCrujAAU/Gxq', '3', 1, 2, 3, 1, 0, 10, 1),
(3, '3e7046aac7c7c1b92f1a0484a47f74181bb5e98b', 'nolia binti ramli', '810302085770', 'nolia.ramli@jpa.gov.my', '$2y$10$yxF5xkVp0WwW0fUUlOaXSOFJo51iJt2NTSb93EP7aSk3sj9jyRw8G', '1', 3, 0, 2, 0, 0, 11, 1),
(4, 'e900de3dc2be5e17c6d8bf0d1a44be1419fb7067', 'abdul muthalib bin abu bakar', '701010106055', 'muthalib.bakar@jpa.gov.my', '$2y$10$cHvpT0m/lbyCVPoD5eFazOq31FN5METNeVCMVS8Rup6WG2.AGIi6u', '3', 7, 0, 2, 0, 0, 13, 1),
(5, 'b61e8e6c6c2e11fb840b69cde58af17d41562a25', 'anis rasyiqah binti abd rashid', '960408115724', 'rasyiqah.rashid@jpa.gov.my', '$2y$10$Iw50WwFthEVcWYW4ikVOPegKjvKGGdDgyKk2Y2zpJ0dwdmERz83Wa', '3', 2, 1, 3, 0, 0, 10, 1),
(7, '22cd5e6bdcd76a3e06fd3ba9f48e0f2dbb459574', 'siti ruzana binti mohd ariff', '911112146766', 'ruzana.ariff@jpa.gov.my', '$2y$10$38NC9WFvOAIHIiQzmGcq4.7Cx3nlrhP2E75y52xj3p3lqJ0puS02i', '3', 1, 0, 1, 0, 0, 14, 1),
(8, 'd483ea0ce454483145215b5f2fe133583e200d6c', 'hasimah binti nusi', '820211146098', 'hasimah.nusi@jpa.gov.my', '$2y$10$r84oWuv1fhvwvfCua4LHVurBDIehlfk2T85jvoBZW0hyQ/6Uau4FO', '2', 5, 0, 2, 0, 0, 2, 1),
(9, '9cb954d8a938fedd0ce96954d2880b2f67d7a1a4', 'noor azizah binti mansor', '870329025676', 'azizah.mansor@jpa.gov.my', '$2y$10$B5DJrH9xdk4Njzbrr8sLb.w6S40tRDixBRE4gAZAifGg6ZT2disUK', '2', 5, 0, 1, 0, 0, 4, 1),
(10, '26c2fdb142d770a4c58ad61f3c805e323ac2c583', 'nazrul izwan ismail', '770415145377', 'izwan.ismail@jpa.gov.my', '$2y$10$mYd4MnKQHHMbjpsD74H2n.IjS3/OMSREWbytONPGs70AoVA4.oPWi', '1', 7, 0, 3, 0, 0, 5, 1),
(11, '7f46c076469c3615ec41304c8220d45df654c4ea', 'muhammad nazrul bin sulaiman', '890312146293', 'nazrul.sulaiman@jpa.gov.my', '$2y$10$WYZ1fDTd4T7S22QUSOELo./WavhbPQOnU1eguNMJpIr76jJ4T9YCa', '2', 7, 0, 3, 0, 0, 9, 1),
(12, 'da1758753dd6d872f708ec033b3db75154c82bb1', 'mohammad norsairi bin mustopa', '890805035233', '', '$2y$10$WhNRFzNPMS0im0WQglWOae4BP8OMbnY/gSHhtiRE0C2p4NmCgNypK', '2', 5, 0, 2, 0, 0, 3, 1),
(13, 'e4d5f1d4d5e1c78316c049e4426b00eb9571299f', 'norhidayu binti khasnan', '871014065600', 'hidayu.khasnan@jpa.gov.my', '$2y$10$oB6NzC5QAvf13BT1eybRiuy7zvaQaqqrMHmsYdiwxzChhIQdUel7O', '2', 5, 0, 2, 0, 0, 3, 1),
(14, '650ce4fdc0773747cb946aabf312ed68022ef44b', 'nazirah binti mohamad zuber', '861112355450', 'nazirah.zuber@jpa.gov.my', '$2y$10$cbTroGgdNx4VRPr335amC.bbAwQbshTS5fSKnhNOQKyhcBeSdp5Yi', '2', 5, 0, 2, 0, 0, 3, 1),
(15, '81a7ccc16c6fb3f64128fe9e7866062c6eb15cb8', 'norsahrizah binti saat', '861125236100', 'sahrizah.saat@jpa.gov.my', '$2y$10$4M9xDTkzBnzjyZxzvj93weZPgmz6Z8KvdxLhrHo93FkkkWzGyd1Hq', '2', 5, 0, 2, 0, 0, 3, 1),
(16, '57b03898b138d1a6e955fb960f4203bf65e397f3', 'aslinda binti noran', '831123015358', 'aslinda.noran@jpa.gov.my', '$2y$10$MhTXIVok.of2Q7NT29YaUeO9oo72qdPwFn/PuJOOhaZnpVRW8mM9W', '2', 5, 0, 2, 0, 0, 3, 1),
(17, '9595f745d497eebd2ed8812e6e0e7d45ba303d5a', 'rozlinda binti ghazali', '800522035186', 'rozlinda.ghazali@jpa.gov.my', '$2y$10$.i2VdXaz2HVIIfzbZ/JPxe71wzCeeWERUF1g09vD9rIkJPAI8mz4i', '2', 5, 0, 2, 0, 0, 12, 1),
(18, 'a1579197b2b1d5b6f9042b3742e9ab279ef20924', 'nurhidawati binti abdul rahim', '820429035454', 'nurhidawati.rahim@jpa.gov.my', '$2y$10$k0F.LLPoaLro1tEvRXxm0uVbW6M05rUcP6zeBhAFEmend8faXlEv6', '2', 5, 0, 2, 0, 0, 12, 1),
(19, '14af58a8a96d533fda316a5c1da07d5b97f9e4b3', 'mohd faizulnizam bin abu bakar', '850401016291', 'faizulnizam.bakar@jpa.gov.my', '$2y$10$.RTw.9v/zG/xb6hFdxFrveplxslAwKamQ.vo/iDq6uDOSSXz8eLUO', '2', 5, 0, 1, 0, 0, 4, 1),
(20, '330af8f9e9046e6ec2a0bcd3ec295a7759c5ab8b', 'nurul satina binti abd nain', '860604386638', 'satina.nain@jpa.gov.my', '$2y$10$Rox3tEsLof/AlwnJu9X3PuqhmIKUlZmtxOYuMcBiAbY06B5z43Mv6', '2', 5, 0, 1, 0, 0, 4, 1),
(21, '24ed69599bba3a523f889075c7fd6ebd60992d8e', 'nytasha izura binti ismail', '801111025754', 'nytasha.ismail@jpa.gov.my', '$2y$10$BsUsfOL/YNK1GuPePaVOVeh8moju8SueZ5x3o82mp6pnYm/5ZsVFq', '2', 5, 0, 1, 0, 0, 4, 1),
(22, '1e78f5baf9f9774ab46cd05c050a08610eb9d81d', 'mastura binti mohd ali', '820207045032', 'mastura.ali@jpa.gov.my', '$2y$10$PqS5Us4gXZ6Df4EE5SnTvuCODO44FWMFyBpw6T.bf0QPgwxvc6SLa', '2', 5, 0, 1, 0, 0, 4, 1),
(23, '928733548ed17476e4f5691e128426b654a7ce97', 'marina binti kamis', '880706675068', 'marina.kamis@jpa.gov.my', '$2y$10$lHZGFEYnYAP.ipCawwvD5uf2UZgOGdC1PzGG32XmLiU8FYyrpOrJG', '3', 2, 0, 1, 0, 0, 14, 1),
(24, 'f2c2694a885e82078d1ad5ce6cf86fb762274133', 'muazam bin mokhtar', '780529145171', 'muazam.mokhtar@jpa.gov.my', '$2y$10$4.hwMVwqhlcHeONc1Un94ud3XRiP9HSn1Wk2br9r55mJr2qSwGA6e', '3', 7, 0, 3, 0, 0, 7, 1),
(25, 'a7b2ed3418edd04f9ffb3552a3e51b766b2e011d', 'nor shafinaz binti mohd tohah', '851210015426', 'shafinaz.tohah@jpa.gov.my', '$2y$10$zAGiX4qb27yf0JhPbtUdluD2xHXSMZ4lr/.qLoFzrf5/JDV2skK7a', '1', 3, 0, 3, 1, 0, 8, 1),
(26, '260993e3953abab33e88e3e5ca80575fb0307701', 'hazlina binti hambali', '730501145318', 'hazlina.hambali@jpa.gov.my', '$2y$10$NMN9dqGxHcjniTgsactZF.JJnWIdEDY/cdeQ5FGgeNn9iQdVY1AZ.', '1', 3, 0, 1, 0, 0, 1, 1),
(27, 'e50de13337073cd007f5a2a317555b844c555ccc', 'noor aziah binti ismail', '880920066052', 'aziah.ismail@jpa.gov.my', '$2y$10$R96KJRpXntQ58BsfJYvhqeT0xJgL97uls1bnsmphlG1IrTwQxgiUW', '1', 4, 0, 1, 0, 0, 1, 1),
(28, 'be88f624e0090f04b2bc00e2e3006467ecf169a1', 'mohd azlan bin mohd yusof', '830604055057', 'azlan.yusof@jpa.gov.my', '$2y$10$5dsHE1n7BA6kfRnWsUJizeYKfvd5uF5Y2dnxcAV3ZGUS50HEHIGgO', '1', 4, 0, 2, 0, 0, 11, 1),
(29, '05fa5b00b9a9c2da3b5824ab548f8aed93b6de9e', 'siti rasheeda binti patul din', '831220085032', 'rasheeda.din@jpa.gov.my', '$2y$10$jJ2MC617G861GHn75G/inOyYAk6e2ISBCiU8JE9S9UZPaX1591hjW', '1', 4, 0, 3, 0, 0, 8, 1),
(30, '4bcde3332d1bea9a2c9e451dafc83181e42a106f', 'nor azila binti manap', '830602015692', 'azila.manap@jpa.gov.my', '$2y$10$sdj480Dzvl1W51Tgx.5p8uzJpuBLxr94HH1SCS2yzIrhzrK4utohu', '0', 0, 0, 0, 0, 1, 0, 1),
(31, '5fe526e20fa459bcc295356882af57f745281351', 'nur salwani binti suhaimi', '990921146078', 'salwani.suhaimi@jpa.gov.my', '$2y$10$mRpUjK1cMq7VKWWuLDJqBu9jAa6ltFsMUNlO7YvolEL8tdgWrvHGO', '3', 1, 0, 1, 0, 0, 14, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD KEY `name` (`name`,`short`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `file_id` (`file_id`,`transaction_id`,`penyedia_id`,`tarikh_disediakan`,`penyemak_id`,`tarikh_disemak`,`pengesah_id`,`tarikh_disahkan`,`kategori`,`tarikh_hantar_dari_s`,`tarikh_terima_kewangan`,`tarikh_agihan_fail`,`pic_sektor_w_id`,`tarikh_selesai_proses`,`bulan_larian_gaji`,`tarikh_kembali_fail`,`catatan`,`kuiri`,`tarikh_kuiri`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grade` (`name`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`),
  ADD KEY `date` (`date`);

--
-- Indexes for table `mails`
--
ALTER TABLE `mails`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mail_id` (`mail_id`,`user_id`,`recipient_id`,`transaction_id`,`post`,`is_read`,`datetime`),
  ADD KEY `idx_recipient` (`recipient_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module` (`name`,`link`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `personnels`
--
ALTER TABLE `personnels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personnel_id` (`personnel_id`),
  ADD KEY `name` (`name`),
  ADD KEY `mykad` (`mykad`),
  ADD KEY `grade` (`grade_id`),
  ADD KEY `department` (`department_id`),
  ADD KEY `penempatan` (`penempatan`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `file_no` (`file_no`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `position` (`name`,`short`),
  ADD KEY `sector_id` (`sector_id`),
  ADD KEY `name` (`name`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `sectors`
--
ALTER TABLE `sectors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sector` (`name`),
  ADD KEY `name` (`name`),
  ADD KEY `short` (`short`);

--
-- Indexes for table `submodules`
--
ALTER TABLE `submodules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module` (`module_id`),
  ADD KEY `submodule` (`name`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `personnel_id` (`personnel_id`),
  ADD KEY `col_1` (`col_1`),
  ADD KEY `col_2` (`col_2`),
  ADD KEY `col_3` (`col_3`),
  ADD KEY `col_4` (`col_4`),
  ADD KEY `col_5` (`col_5`),
  ADD KEY `col_6` (`col_6`),
  ADD KEY `col_7` (`col_7`),
  ADD KEY `col_8` (`col_8`),
  ADD KEY `col_9` (`col_9`),
  ADD KEY `tarikh_dokumen_lengkap` (`tarikh_dokumen_lengkap`),
  ADD KEY `module_id` (`module_id`),
  ADD KEY `submodule_id` (`submodule`),
  ADD KEY `status` (`status`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `tempoh_hari_selesai` (`kpi_1`),
  ADD KEY `kpi_2` (`kpi_2`),
  ADD KEY `tarikh_hrmis` (`tarikh_hrmis`,`tarikh_bpk`),
  ADD KEY `kpi_3` (`kpi_3`),
  ADD KEY `kpi_4` (`kpi_4`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unit` (`name`),
  ADD KEY `penyelia_id` (`penyelia_id`),
  ADD KEY `penyelia_id2` (`penyelia2_id`),
  ADD KEY `sector_id` (`sector_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `name` (`name`),
  ADD KEY `mykad` (`mykad`),
  ADD KEY `email` (`email`),
  ADD KEY `password` (`password`),
  ADD KEY `sector` (`sector_id`),
  ADD KEY `role` (`role_id`),
  ADD KEY `position` (`position_id`),
  ADD KEY `admin` (`is_admin`),
  ADD KEY `is_verified` (`is_verified`),
  ADD KEY `sector_id` (`sector_id`,`role_id`,`position_id`),
  ADD KEY `unit_id` (`unit_id`),
  ADD KEY `is_superadmin` (`is_superadmin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `mails`
--
ALTER TABLE `mails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personnels`
--
ALTER TABLE `personnels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sectors`
--
ALTER TABLE `sectors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `submodules`
--
ALTER TABLE `submodules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
