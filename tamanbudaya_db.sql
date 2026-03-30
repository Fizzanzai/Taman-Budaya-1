-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Mar 2026 pada 20.06
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tamanbudaya_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_identitas`
--

CREATE TABLE `about_identitas` (
  `id` int(11) NOT NULL,
  `judul_identitas` varchar(100) DEFAULT NULL,
  `nilai_identitas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about_identitas`
--

INSERT INTO `about_identitas` (`id`, `judul_identitas`, `nilai_identitas`) VALUES
(1, 'nama kantor123', 'uptd kantor taman budaya123'),
(2, '123', '123'),
(3, '123', '123'),
(4, '123123123123123', '123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123'),
(5, '123123', '123123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_kepala_staff`
--

CREATE TABLE `about_kepala_staff` (
  `id` int(11) NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_sampai` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about_kepala_staff`
--

INSERT INTO `about_kepala_staff` (`id`, `foto_profil`, `nama`, `jabatan`, `tahun_mulai`, `tahun_sampai`) VALUES
(1, 'uploads/staff/FOTO seoul.jpg', 'dwi herlian1123123', NULL, '2005', NULL),
(2, 'uploads/staff/jimin.jpg', 'adit', NULL, '2001', '2020'),
(3, 'uploads/staff/FOTO seoul.jpg', 'adit', NULL, '2001', NULL),
(4, 'uploads/staff/FOTO seoul.jpg', '123', NULL, '2006', NULL),
(5, '', '123', NULL, '0000', NULL),
(6, '', '123', 'asdf', '2006', NULL),
(8, '', '213123', '', '2025', '2025'),
(9, '', 'asdasd', '', '2025', '2025'),
(10, '', '123', '123', '2025', '2025'),
(11, '', '2025', '2025', '2025', '2025');

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_pengantar`
--

CREATE TABLE `about_pengantar` (
  `id` int(11) NOT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about_pengantar`
--

INSERT INTO `about_pengantar` (`id`, `foto_profil`, `nama_lengkap`, `deskripsi`) VALUES
(3, 'uploads/pengantar/Arashi and Miwako!! ˚ʚ♡ɞ˚.jpeg', '123', '123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_sejarah`
--

CREATE TABLE `about_sejarah` (
  `id` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `judul_foto` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about_sejarah`
--

INSERT INTO `about_sejarah` (`id`, `foto`, `judul_foto`, `deskripsi`) VALUES
(1, 'uploads/sejarah/FOTO seoul.jpg', 'haha honey ', 'apalagi d orang di ketemu tewas'),
(2, 'uploads/sejarah/FOTO seoul.jpg', 'asdfasdf', '123123'),
(3, '', '123', '123'),
(4, '', '123', '1231231233123123123123123123123123312312312312312312312312331231231231231231231231233123123123123123123123123312312312312312312312312331231231231231231231231233123123123123123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_struktur_organisasi`
--

CREATE TABLE `about_struktur_organisasi` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_tujuan`
--

CREATE TABLE `about_tujuan` (
  `id` int(11) NOT NULL,
  `judul_tujuan` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about_tujuan`
--

INSERT INTO `about_tujuan` (`id`, `judul_tujuan`, `deskripsi`) VALUES
(8, '123', '123'),
(9, '123', '123'),
(10, '123', '123'),
(11, '123', '123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123123'),
(12, '123123', '123123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `about_visi_misi`
--

CREATE TABLE `about_visi_misi` (
  `id` int(11) NOT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about_visi_misi`
--

INSERT INTO `about_visi_misi` (`id`, `visi`, `misi`) VALUES
(3, '123123123123123123123123123123123123123123123123123123123123', '123123123123123123123123123123123123123123123123123123123123123123123123123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `acara`
--

CREATE TABLE `acara` (
  `id` int(11) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` datetime DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `acara`
--

INSERT INTO `acara` (`id`, `cover_image`, `title`, `description`, `event_date`, `location`, `start_time`, `end_time`, `created_at`) VALUES
(3, 'uploads/acara_1752037767.jpg', 'acara nadin', 'lorem ipsiumasdfasdfadsfasdf;ljkasdfjkl;afsdkjlfakjfdasj;klfasdjlk;fadsjklfadjklfa;sdjfasldfasdfjkasdfklasdfsadfasfalsdflaksdfalkjsdf', '2025-02-25 09:00:00', 'taman seni budaya aceh', '09:00:00', '11:00:00', '2025-07-09 05:09:27'),
(6, 'uploads/acara_1752049927.jpg', 'laut bercerita', 'jika kita ditanyai orang apa itu jawa makan kita harus jawab dnenga jawa jawa jawa jawaj a jawa jawa', '2025-07-11 01:11:00', 'taman seni budaya aceh', '01:11:00', '05:00:00', '2025-07-09 08:32:07'),
(7, 'uploads/acara_1752119012.jpg', '123123', '123123', '0001-01-01 01:01:00', '123', '01:01:00', '01:01:00', '2025-07-10 03:43:32'),
(9, '', '123', '123', '0001-01-01 01:01:00', '123123', '01:01:00', '01:01:00', '2025-07-11 03:48:20'),
(10, '', 'hitam adlah black hahahahh', 'heheheh anjay senang sekali hehe rafi altaf rivara adalah siswa smk 5 telkom banda aceh provinsi aceh\'', '2025-07-11 14:13:00', 'BANDA ACEH', '17:08:00', '17:08:00', '2025-07-11 04:10:51'),
(11, 'uploads/acara_1752556422.png', 'aaaaaaaaa', 'aaaaaaaaa', '2025-07-31 17:18:00', 'banda', '12:14:00', '15:16:00', '2025-07-15 05:13:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `upload_date` date DEFAULT NULL,
  `cover_title` varchar(255) DEFAULT NULL,
  `article_title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id`, `cover_image`, `upload_date`, `cover_title`, `article_title`, `description`, `created_at`) VALUES
(3, 'uploads/artikel_1752119034.jpg', '0001-01-01', '123123', '123123', '123123', '2025-07-10 03:43:54'),
(4, 'uploads/artikel_1752544132.jpeg', '0002-02-02', 'asddddddddddddddddddddd', 'asd', 'Yeah-yeah, uh-uh, uh-uh\r\nUh-uh, yeah-yeah, yeah-yeah\r\nUh-uh, yeah-yeah\r\nShe don\'t wanna strip no more, don\'t wanna hit that pole (oh)\r\nHit my old plug, I get it in and go (ooh, ooh)\r\nShawty owe me something, better pay your toll (pay up, pay up)\r\nI lick the spoon and I scrape the bowl (skrrt, skrrt)\r\nScrape the bowl (skrrt, skrrt), scrape the bowl (skrrt, skrrt)\r\nLike did you get the memo?\r\nShe eat out of the relay\r\nI\'m poppin\' hella Skittles\r\nThen I can solve your riddle\r\nWe\'ll smoke you like it\'s menthol\r\nThis dude is crazy mental\r\nA suave, hood hero\r\nGot Johnny Dang dental\r\nShe\'s a nympho\r\nShe slobbin\' on her pillow\r\nGot chicken, Rob\' De Niro\r\nShe\'s too gone and she can\'t hear, yeah (ooh, ooh, I know)\r\nShe don\'t wanna strip no more, don\'t wanna hit that pole\r\nHit my old plug, I get it in and go\r\nShe don\'t wanna strip no more, don\'t wanna hit that pole (oh)\r\nHit my old plug, I get it in and go (ooh, ooh)\r\nShawty owe me something, better pay your toll (pay up, pay up)\r\nI lick the spoon and I scrape the bowl (skrrt, skrrt)\r\nScrape the bowl (skrrt, skrrt), scrape the bowl (skrrt, skrrt)\r\nSeen way too many ones\r\nI\'m \'bout to throw some hunnids (I\'m \'bout to throw some hunnids)\r\nIn that old life that you run from\r\nBaby girl, keep running (ooh, keep running)\r\nIt\'s pressure with me, sexually (sexually)\r\nCheck my bank account (ooh, ooh), it\'s precious to me\r\nGot my anchor out (ooh, ooh), I\'m locked in your sea\r\nYou know you my baby now, you\'re special to me\r\nI bought you time, I bought you diamonds, you can keep the receipt\r\nI got you down, I got you loose, I guess you owe it to me\r\nIs you down or nah? Fuck around, find your spot\r\nI get you lit, lit, drunk, trip\r\nWatch me slip inside\r\nShe don\'t wanna strip no more, don\'t wanna hit that pole (oh)\r\nHit my old plug, I get it in and go (ooh, ooh)\r\nShawty owe me something, better pay your toll (pay up, pay up)\r\nI lick the spoon and I scrape the bowl (skrrt, skrrt)\r\nScrape the bowl (skrrt, skrrt), scrape the bowl (skrrt, skrrt)\r\nI know she don\'t wanna\r\nPull out, sent her on her way\r\nShe don\'t wanna hit the strip club, no, no\r\nShe don\'t wanna go strip, no, no\r\nShe don\'t wanna go strip, no way', '2025-07-10 04:37:30'),
(5, 'uploads/artikel_1752544187.jpg', '0001-01-01', '123', '123', '123', '2025-07-11 03:42:23'),
(8, '', '0001-01-01', '123', '123', '123', '2025-07-15 01:53:07'),
(9, '', '0001-01-01', '123123123123213123123123123213123123123123213', '123', '123123123123123213123123123123213123123123123213123123123123213', '2025-07-15 01:55:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `card_foto`
--

CREATE TABLE `card_foto` (
  `id` int(11) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `card_foto`
--

INSERT INTO `card_foto` (`id`, `cover_image`, `title`, `description`, `created_at`) VALUES
(1, 'uploads/cardfoto_1751963267.jpg', '123123123', '1123123123', '2025-07-08 08:27:47'),
(2, 'uploads/cardfoto_1752119050.jpg', '123', '123', '2025-07-10 03:44:10'),
(3, '', '123', '123', '2025-07-10 10:02:42'),
(4, '', '123', '123', '2025-07-11 03:39:37'),
(5, '', '123', '123', '2025-07-11 03:39:43'),
(6, '', '123', '123', '2025-07-11 03:49:54'),
(8, '', '123', '321312321312321312321312', '2025-07-15 04:04:32'),
(9, '', '3r3r', 'fwfw', '2025-07-15 05:03:51'),
(10, '', 'aaaaaaaaa', 'aaaaaaaaaaaaaa', '2025-07-15 05:08:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_acara`
--

CREATE TABLE `daftar_acara` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `day` varchar(50) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time_start` time DEFAULT NULL,
  `time_end` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `identitas`
--

CREATE TABLE `identitas` (
  `id` int(11) NOT NULL,
  `identity_title` varchar(255) DEFAULT NULL,
  `identity_value` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kepala_staff`
--

CREATE TABLE `kepala_staff` (
  `id` int(11) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `start_year` year(4) DEFAULT NULL,
  `end_year` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `map_image` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` text DEFAULT NULL,
  `email` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id`, `map_image`, `address`, `phone`, `email`) VALUES
(1, 'uploads/maps_1751964896.png', 'smk5n banda aceh123123123', '08212313123123123123', 'rafi.altaf166@smk.beljar.id123123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `activity` varchar(255) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `logs`
--

INSERT INTO `logs` (`id`, `activity`, `time`) VALUES
(0, 'tamanbudayaadmin1 logged in', '2025-07-15 12:03:23'),
(1, 'tamanbudayaadmin1 updated profile: full name', '2025-07-10 15:22:37'),
(2, 'tamanbudayaadmin1 added event \"123\"', '2025-07-10 15:23:07'),
(3, 'tamanbudayaadmin1 updated profile: full name, profile image, password', '2025-07-10 15:23:59'),
(4, 'tamanbudayaadmin1 logged out', '2025-07-10 17:04:14'),
(5, 'tamanbudayaadmin1 logged in', '2025-07-10 17:04:20'),
(6, 'tamanbudayaadmin1 logged in', '2025-07-11 10:17:59'),
(7, 'tamanbudayaadmin1 deleted event \"123\"', '2025-07-11 10:18:06'),
(8, 'tamanbudayaadmin1 logged in', '2025-07-11 10:25:01'),
(9, 'tamanbudayaadmin1 added article \"123\"', '2025-07-11 10:42:23'),
(10, 'tamanbudayaadmin1 logged out', '2025-07-11 10:43:42'),
(11, 'tamanbudayaadmin1 logged in', '2025-07-11 10:43:49'),
(12, 'tamanbudayaadmin1 added event \"123\"', '2025-07-11 10:48:20'),
(13, 'tamanbudayaadmin1 added article \"123\"', '2025-07-11 10:48:31'),
(14, 'tamanbudayaadmin1 added article \"123\"', '2025-07-11 10:49:49'),
(15, 'tamanbudayaadmin1 added event \"hitam adlah black hahahahh\"', '2025-07-11 11:10:51'),
(16, 'tamanbudayaadmin1 logged in', '2025-07-11 15:24:25'),
(17, 'tamanbudayaadmin1 added tujuan \"123\" in About', '2025-07-11 15:26:05'),
(18, 'tamanbudayaadmin1 logged in', '2025-07-11 16:19:32'),
(19, 'tamanbudayaadmin1 added tujuan \"123\" in About', '2025-07-11 16:26:23'),
(20, 'tamanbudayaadmin1 deleted tujuan \"123\" in About', '2025-07-11 16:26:31'),
(21, 'tamanbudayaadmin1 deleted tujuan \"123123123\" in About', '2025-07-11 16:26:37'),
(22, 'tamanbudayaadmin1 deleted tujuan \"123123123123\" in About', '2025-07-11 16:26:38'),
(23, 'tamanbudayaadmin1 deleted tujuan \"45435345123123\" in About', '2025-07-11 16:26:39'),
(24, 'tamanbudayaadmin1 deleted tujuan \"123123123\" in About', '2025-07-11 16:26:40'),
(25, 'tamanbudayaadmin1 deleted tujuan \"tujaun kita di sini un123tuk cari uang yang banyak\r\n\" in About', '2025-07-11 16:26:41'),
(26, 'tamanbudayaadmin1 added tujuan \"123\" in About', '2025-07-11 16:26:45'),
(27, 'tamanbudayaadmin1 logged in', '2025-07-14 09:55:36'),
(28, 'tamanbudayaadmin1 logged in', '2025-07-14 18:30:25'),
(29, 'tamanbudayaadmin1 logged in', '2025-07-15 08:25:29'),
(30, 'tamanbudayaadmin1 added tujuan \"123\" in About', '2025-07-15 08:26:24'),
(31, 'tamanbudayaadmin1 deleted article \"123\"', '2025-07-15 08:50:32'),
(32, 'tamanbudayaadmin1 deleted article \"123\"', '2025-07-15 08:50:35'),
(33, 'tamanbudayaadmin1 added article \"123\"', '2025-07-15 08:53:07'),
(34, 'tamanbudayaadmin1 added article \"123\"', '2025-07-15 08:55:53'),
(35, 'tamanbudayaadmin1 logged in', '2025-07-15 09:14:18'),
(36, 'tamanbudayaadmin1 added tujuan \"123\" in About', '2025-07-15 09:42:41'),
(37, 'tamanbudayaadmin1 added tujuan \"123123\" in About', '2025-07-15 11:09:54'),
(38, 'tamanbudayaadmin1 added popup \"123123\"', '2025-07-15 11:38:59'),
(39, 'tamanbudayaadmin1 added popup \"123\"', '2025-07-15 11:39:19'),
(40, 'tamanbudayaadmin1 deleted popup \"123123\"', '2025-07-15 11:40:27'),
(41, 'tamanbudayaadmin1 deleted popup \"123\"', '2025-07-15 11:40:30'),
(42, 'tamanbudayaadmin1 added popup \"123\"', '2025-07-15 11:40:44'),
(43, 'tamanbudayaadmin1 edited popup \"123123\"', '2025-07-15 11:41:55'),
(44, 'tamanbudayaadmin1 added event \"aaaaaaaaa\"', '2025-07-15 12:13:42'),
(45, 'tamanbudayaadmin1 logged in', '2025-07-17 13:53:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengantar`
--

CREATE TABLE `pengantar` (
  `id` int(11) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `popup`
--

CREATE TABLE `popup` (
  `id` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `popup`
--

INSERT INTO `popup` (`id`, `foto`, `judul`, `deskripsi`, `link`, `created_at`, `updated_at`) VALUES
(3, 'uploads/popup_1752554515.jpeg', '123123', '123123', '123123', '2025-07-15 11:40:44', '2025-07-15 11:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sejarah`
--

CREATE TABLE `sejarah` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tujuan`
--

CREATE TABLE `tujuan` (
  `id` int(11) NOT NULL,
  `goal` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `full_name`, `profile_image`, `created_at`) VALUES
(1, 'tamanbudayaadmin1', '$2y$10$xms3ISa/z23towUqedrk4uEpb8QtRN56I6LIDMk6MA/CjXg2HFGYe', 'admin', 'uploads/profile_1_1752135839.jpg', '2025-07-08 06:36:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visi_misi`
--

CREATE TABLE `visi_misi` (
  `id` int(11) NOT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `about_identitas`
--
ALTER TABLE `about_identitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `about_kepala_staff`
--
ALTER TABLE `about_kepala_staff`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `about_pengantar`
--
ALTER TABLE `about_pengantar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `about_sejarah`
--
ALTER TABLE `about_sejarah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `about_struktur_organisasi`
--
ALTER TABLE `about_struktur_organisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `about_tujuan`
--
ALTER TABLE `about_tujuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `about_visi_misi`
--
ALTER TABLE `about_visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `acara`
--
ALTER TABLE `acara`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `card_foto`
--
ALTER TABLE `card_foto`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `daftar_acara`
--
ALTER TABLE `daftar_acara`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `identitas`
--
ALTER TABLE `identitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kepala_staff`
--
ALTER TABLE `kepala_staff`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengantar`
--
ALTER TABLE `pengantar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `popup`
--
ALTER TABLE `popup`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sejarah`
--
ALTER TABLE `sejarah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tujuan`
--
ALTER TABLE `tujuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `visi_misi`
--
ALTER TABLE `visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `about_identitas`
--
ALTER TABLE `about_identitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `about_kepala_staff`
--
ALTER TABLE `about_kepala_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `about_pengantar`
--
ALTER TABLE `about_pengantar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `about_sejarah`
--
ALTER TABLE `about_sejarah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `about_struktur_organisasi`
--
ALTER TABLE `about_struktur_organisasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `about_tujuan`
--
ALTER TABLE `about_tujuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `about_visi_misi`
--
ALTER TABLE `about_visi_misi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `acara`
--
ALTER TABLE `acara`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `card_foto`
--
ALTER TABLE `card_foto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `daftar_acara`
--
ALTER TABLE `daftar_acara`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `identitas`
--
ALTER TABLE `identitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kepala_staff`
--
ALTER TABLE `kepala_staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `pengantar`
--
ALTER TABLE `pengantar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `popup`
--
ALTER TABLE `popup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `sejarah`
--
ALTER TABLE `sejarah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tujuan`
--
ALTER TABLE `tujuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `visi_misi`
--
ALTER TABLE `visi_misi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
