-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 01:34 AM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `stok` int(20) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `gambar` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `id_kategori`, `stok`, `tanggal_input`, `gambar`) VALUES
(1, 'Hari Mahameru', 'Kirana kira', 'Gramediya', '2009', 1, 17, '2025-11-28 17:56:14', 'haru.jpg'),
(2, 'Kehidupan Manusia', 'Prof. Prayitno', 'MediaLife', '2020', 2, 3, '2025-11-28 17:58:51', 'kehidupan.jpg'),
(3, 'Matematika', 'Fara Firoza', 'CerdasMedia', '2025', 3, 15, '2025-11-28 17:58:51', 'pelajaran.jpg'),
(4, 'saat-saat jauh', 'noni', 'TirtaAbadi', '2018', 4, 10, '2025-11-28 18:00:03', 'romantis.jpg'),
(5, 'Filosofi Kopi', 'Henry', 'Kompas', '2018', 1, 5, '2025-11-29 00:18:50', '5_Filosofi Kopi.jpg'),
(7, 'enchanted forest', 'farafi', 'fara', '2007', 6, 5, '2025-11-29 00:13:27', '6_enchanted forest.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `gambar` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`, `gambar`) VALUES
(1, 'horor', '2025-11-28 22:08:10', 'haru.jpg'),
(2, 'kehidupan', '2025-11-28 22:08:27', 'kehidupan.jpg'),
(3, 'pendidikan', '2025-11-28 22:08:56', 'pelajaran.jpg\r\n'),
(4, 'romantis', '2025-11-28 22:09:13', 'romantis.jpg'),
(7, 'petualangan', '2025-11-29 00:20:04', 'kategori_7_petualangan.jpg'),
(8, 'komik', '2025-11-29 00:22:34', 'kategori_8_komik.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(1, 'nana', 'n@gmail.com', '$2y$10$NUlG2HHS.Mtgle7e7f.8.eFY6QV1hOdGYigne6emrI5hNIcMaBwUe'),
(2, 'farafi', 'f@gmail.com', '$2y$10$NxexAdxYiDbU/wuy/YgFvOxAQJdThfXstLOso5L57/SxOp6UxE632'),
(3, 'yakuza', 'y@gmail.com', '$2y$10$DRkYKMuXHGYjlBiD66COrekuLQSLDApgZi4vPzS8r7r/QgzophSO2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
