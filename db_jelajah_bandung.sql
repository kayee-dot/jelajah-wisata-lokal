-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 07:26 PM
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
-- Database: `db_jelajah_bandung`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kotak_beranda`
--

CREATE TABLE `kotak_beranda` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tombol_teks` varchar(100) NOT NULL,
  `tombol_link` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kotak_beranda`
--

INSERT INTO `kotak_beranda` (`id`, `judul`, `tombol_teks`, `tombol_link`) VALUES
(1, 'Sejarah Kota Bandung', 'Sejarah', 'sejarah.php');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `alamat` text NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id`, `nama`, `alamat`, `latitude`, `longitude`, `deskripsi`, `urutan`) VALUES
(1, 'Museum Sri Baduga', 'Jl. BKR No.185, Bandung', -6.9377500, 107.6035600, 'Museum sejarah dan kebudayaan Jawa Barat.', 1),
(2, 'Alun-Alun Bandung', 'Jl. Asia Afrika, Bandung', -6.9217000, 107.6071000, 'Ruang terbuka publik dan ikon Kota Bandung.', 2),
(3, 'Museum Geologi', 'Jl. Diponegoro No.57, Bandung', -6.9004500, 107.6214700, 'Museum edukasi dengan koleksi fosil dan batuan.', 3),
(4, 'Museum Konferensi Asia Afrika', 'Jl. Asia Afrika No.65, Bandung', -6.9212000, 107.6095000, 'Museum sejarah Konferensi Asia Afrika tahun 1955.', 4),
(5, 'Taman Tegalega', 'Jl. Otto Iskandardinata, Bandung', -6.9345350, 107.6048450, 'Taman kota untuk rekreasi dan olahraga.', 5),
(6, 'Saung Angklung Udjo', 'Jl. Padasuka No.118, Bandung', -6.8978799, 107.6552808, 'Tempat wisata budaya dan pertunjukan angklung.', 6);

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi`
--

CREATE TABLE `rekomendasi` (
  `id` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `nama_wisata` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `jam_operasional` varchar(100) DEFAULT NULL,
  `htm` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekomendasi`
--

INSERT INTO `rekomendasi` (`id`, `catatan`, `urutan`, `nama_wisata`, `kategori`, `lokasi`, `jam_operasional`, `htm`, `foto`) VALUES
(4, 'Museum yang menyimpan sejarah pelaksanaan Konferensi Asia Afrika tahun 1955.', 1, 'Museum Konferensi Asia Afrika', 'Sejarah', 'Jl. Asia Afrika No.65, Bandung', 'Sesuai jadwal museum', 'Perlu konfirmasi', 'a3907e0e5eea5b9c8b0b4fedf4a65c34.jpg'),
(5, 'Taman kota yang cocok untuk rekreasi dan olahraga.', 2, 'Taman Tegalega', 'Taman', 'Jl. Otto Iskandardinata, Bandung', 'Setiap hari', 'Perlu konfirmasi', 'e1c928d69fc0aaefdc757f7319a9ea9f.jpg'),
(6, 'Museum edukasi dengan koleksi fosil, batuan, dan informasi geologi.', 3, 'Museum Geologi', 'Edukasi', 'Jl. Diponegoro No.57, Bandung', 'Sesuai jadwal museum', 'Perlu konfirmasi', '8abf6cd392b054677ab302d0164ee744.jpg'),
(7, 'Tempat wisata budaya untuk mengenal dan menyaksikan pertunjukan angklung.', 4, 'Saung Angklung Udjo', 'Budaya', 'Jl. Padasuka No.118, Bandung', 'Sesuai jadwal pertunjukan', 'Perlu konfirmasi', '995322c903baa623612d323f60d964b9.jpg'),
(8, 'Ruang terbuka publik yang menjadi salah satu ikon Kota Bandung.', 5, 'Alun-Alun Bandung', 'Taman', 'Jl. Asia Afrika, Bandung', 'Setiap hari', 'Gratis', 'd2b0c6b3dd4abda5ea00e87ced9151e4.webp'),
(9, 'Museum yang menyimpan koleksi sejarah dan kebudayaan Jawa Barat.', 6, 'Museum Sri Baduga', 'Sejarah', 'Jl. BKR No.185, Bandung', 'Sesuai jadwal museum', 'Perlu konfirmasi', '8c2d394eb9447cece1312d4578d57180.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `wisata_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('ditampilkan','disembunyikan') DEFAULT 'ditampilkan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sejarah`
--

CREATE TABLE `sejarah` (
  `id` int(11) NOT NULL,
  `tahun` varchar(30) NOT NULL,
  `ikon` varchar(20) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sejarah`
--

INSERT INTO `sejarah` (`id`, `tahun`, `ikon`, `judul`, `deskripsi`, `urutan`) VALUES
(1, '1810', '📍', 'Awal Perkembangan Kota Bandung', 'Pada 25 September 1810, pusat pemerintahan Kabupaten Bandung dipindahkan ke wilayah yang sekarang menjadi pusat Kota Bandung. Tanggal tersebut kemudian diperingati sebagai hari jadi Kota Bandung.', 1),
(2, '1906', '🏛️', 'Bandung Menjadi Gemeente', 'Pada tahun 1906, Bandung mendapatkan status gemeente atau kotamadya pada masa pemerintahan kolonial Belanda. Status ini membuat pengelolaan kota semakin berkembang.', 2),
(3, '1920-an', '🏙️', 'Perkembangan Bangunan Kota', 'Bandung mengalami perkembangan pembangunan gedung pemerintahan, perkantoran, sekolah, dan fasilitas umum. Banyak bangunan bergaya arsitektur kolonial berkembang di berbagai wilayah kota.', 3),
(4, '1945', '🇮🇩', 'Perjuangan Kemerdekaan', 'Setelah Indonesia memproklamasikan kemerdekaan pada 17 Agustus 1945, masyarakat Bandung ikut mempertahankan kemerdekaan dan menjaga wilayahnya.', 4),
(5, '1946', '🔥', 'Bandung Lautan Api', 'Pada 24 Maret 1946 terjadi peristiwa Bandung Lautan Api. Masyarakat dan pejuang membakar sejumlah wilayah Bandung bagian selatan sebelum meninggalkan kota.', 5),
(6, '1955', '🌏', 'Konferensi Asia Afrika', 'Pada 18-24 April 1955, Bandung menjadi tuan rumah Konferensi Asia Afrika. Pertemuan ini membahas kerja sama serta perdamaian dunia.', 6),
(7, '1960-an', '🎓', 'Perkembangan Pendidikan', 'Bandung semakin dikenal sebagai salah satu pusat pendidikan di Indonesia. Berbagai perguruan tinggi dan lembaga pendidikan berkembang.', 7),
(8, '1980-an', '🏗️', 'Perkembangan Infrastruktur', 'Pembangunan fasilitas umum, jalan, kawasan permukiman, dan pusat kegiatan ekonomi semakin berkembang.', 8),
(9, '2000-an', '🛍️', 'Bandung sebagai Kota Wisata', 'Bandung semakin populer sebagai tujuan wisata. Berbagai tempat kuliner, pusat perbelanjaan, wisata alam, dan tempat rekreasi menarik banyak pengunjung.', 9),
(10, '2020-an', '🌆', 'Bandung di Era Modern', 'Saat ini Bandung berkembang sebagai kota pendidikan, ekonomi kreatif, teknologi, budaya, dan pariwisata.', 10);

-- --------------------------------------------------------

--
-- Table structure for table `wisata`
--

CREATE TABLE `wisata` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `tahun_didirikan` int(11) DEFAULT NULL,
  `harga_tiket` varchar(100) DEFAULT NULL,
  `lokasi` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wisata`
--

INSERT INTO `wisata` (`id`, `nama`, `kategori`, `tahun_didirikan`, `harga_tiket`, `lokasi`) VALUES
(14, 'Taman Tegalega', 'Taman', 1933, 'Gratis', 'Jl. Otto Iskandardinata'),
(15, 'Museum Konferensi Asia Afrika', 'Sejarah', 1980, 'Gratis', 'Jl. Asia Afrika'),
(16, 'Alun-Alun Bandung', 'Taman', 1980, 'Gratis', 'Jl. Asia Afrika'),
(17, 'Saung Angklung Udjo', 'Budaya', 1966, 'Rp60.000 - Rp85.000', 'Jl. Padasuka'),
(18, 'Museum Sri Baduga', 'Sejarah', 1974, 'Rp2.000 - Rp3.000', 'Jl. BKR'),
(19, 'Museum Geologi', 'Edukasi', 1928, 'Rp3.000 - Rp5.000', 'Jl. Diponegoro');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `kotak_beranda`
--
ALTER TABLE `kotak_beranda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_wisata` (`wisata_id`);

--
-- Indexes for table `sejarah`
--
ALTER TABLE `sejarah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wisata`
--
ALTER TABLE `wisata`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kotak_beranda`
--
ALTER TABLE `kotak_beranda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sejarah`
--
ALTER TABLE `sejarah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `wisata`
--
ALTER TABLE `wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `fk_review_wisata` FOREIGN KEY (`wisata_id`) REFERENCES `wisata` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
