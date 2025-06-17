-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 10:24 AM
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
-- Database: `rapiin`
--

-- --------------------------------------------------------

--
-- Table structure for table `cabang_kota`
--

CREATE TABLE `cabang_kota` (
  `id_kota` int(11) NOT NULL,
  `nama_kota` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cabang_kota`
--

INSERT INTO `cabang_kota` (`id_kota`, `nama_kota`) VALUES
(1, 'Bandung'),
(2, 'Bogor'),
(3, 'Bekasi'),
(4, 'Tangerang'),
(5, 'Jakarta'),
(6, 'Jogja'),
(7, 'Solo'),
(8, 'Klaten'),
(9, 'Semarang'),
(10, 'Sidoarjo'),
(11, 'Surabaya'),
(12, 'Gresik'),
(13, 'Malang'),
(14, 'Bojonegoro'),
(15, 'Kediri'),
(16, 'Balikpapan'),
(17, 'Denpasar'),
(18, 'Tabanan'),
(19, 'Makassar');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `deskripsi`, `harga`, `satuan`, `gambar`) VALUES
(1, 'General Cleaning', '<em>General Cleaning</em> adalah layanan bersih-bersih rumah atau <em>home basic cleaning service</em> yang bisa Anda pesan dengan harga mulai dari', 65000, 'jam', 'general_cleaning.jpg'),
(2, 'Hydro Cleaning', '<em>Hydro Cleaning</em> adalah layanan jasa <em>dry vacuum</em> untuk membersihkan debu, hingga tungau untuk furnitur rumah. Anda bisa pesan layanan jasa vakum debu dan tungau dengan harga dari', 35000, 'item', 'hydro_cleaning.jpg'),
(3, 'AC', 'Jasa cuci AC dan isi Freon AC mulai dari', 75000, 'unit', 'ac.jpg'),
(4, 'Deep Cleaning', 'Deep Cleaning mulai dari', 25000, 'm2', 'deep_cleaning.jpg'),
(5, 'Wet Vacuum', 'Jasa Wet Vacuum adalah layanan membersihkan debu dan cuci karpet, kasur hingga sofa di rumah. Layanan jasa ini juga akan membantu mengeringkan perabotan rumah Anda hingga 70%. Pesan sekarang dengan harga mulai dari', 57000, 'item', 'wet_vacuum.jpg'),
(6, 'Kristalisasi Marmer', 'Bikin lantai mengkilap dengan layanan poles marmer & granit. Harga mulai dari', 60000, 'm2', 'kristalisasi_marmer.jpg'),
(7, 'Fogging Disinfektan', 'Fogging disinfektan mulai dari', 150000, '50m2', 'fogging_disinfektan.jpg'),
(8, 'Cuci Mobil', 'Tak perlu lagi cari tempat cuci mobil terdekat. Anda kini bisa memesan jasa cuci dan fogging mobil panggilan ke rumah mulai dari', 55000, 'mobil', 'cuci_mobil.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `peran` enum('Admin','Karyawan','Pelanggan') DEFAULT 'Pelanggan',
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_diubah` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `email`, `password`, `jenis_kelamin`, `peran`, `tanggal_dibuat`, `tanggal_diubah`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin123', 'Laki-laki', 'Admin', '2025-06-01 14:11:23', '2025-06-09 09:10:09'),
(2, 'Raffi Setiawan Putra', 'raffiputra1910@gmail.com', 'raffi1910', 'Laki-laki', 'Karyawan', '2025-06-01 14:53:42', NULL),
(3, 'Zalfa Zaheera Fahma', 'zzh@gmail.com', '123', 'Perempuan', 'Pelanggan', '2025-06-01 15:00:52', '2025-06-09 13:55:09'),
(4, 'Tsukasa', 'zzh11@gmail.com', 'q112', 'Perempuan', 'Admin', '2025-06-01 15:27:36', NULL),
(10, 'Habibi Zaidan', 'hamud@gmail.com', '123', 'Laki-laki', 'Pelanggan', '2025-06-11 01:11:32', NULL),
(11, 'Habibi Zaidan', 'hamud1@gmail.com', 'hamud123', 'Laki-laki', 'Pelanggan', '2025-06-13 01:49:26', NULL),
(12, 'cika', 'cik@gmail.com', '23', 'Perempuan', 'Pelanggan', '2025-06-13 02:20:53', '2025-06-13 02:32:02'),
(13, 'dapin', 'dapin@gmail.com', 'dapin', 'Laki-laki', 'Admin', '2025-06-13 02:31:47', NULL),
(20, 'Zalfa Zaheera Fahma', 'zzhlover123@gmail.com', 'zzh123', 'Perempuan', 'Pelanggan', '2025-06-14 11:11:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `nomor_telepon` varchar(30) NOT NULL,
  `jalan` varchar(100) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `kode_pos` varchar(10) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `tanggal_dipesan` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_pesanan` enum('Menunggu','Diterima','Dibatalkan') DEFAULT 'Menunggu',
  `bukti_pembayaran` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_pengguna`, `nomor_telepon`, `jalan`, `kecamatan`, `id_kota`, `kode_pos`, `total_harga`, `tanggal_dipesan`, `status_pesanan`, `bukti_pembayaran`) VALUES
(1, 3, '081230220688', 'Perak', 'Kijang', 5, '6415', 130000, '2025-06-10 00:46:08', 'Dibatalkan', '68478050628e3_Retro Musical Metal Signs _ Tally Hall (Admittedly Incomplete Demos) Album Cover Poster _ Vintage.jpeg'),
(2, 3, '081230220688', 'Raya', 'Kijang', 10, '6415', 185000, '2025-06-11 01:36:45', 'Diterima', '6848ddad4b184_download.jpg'),
(3, 3, '081230220688', 'Raya', 'Mana', 10, '6415', 262000, '2025-06-13 01:51:06', 'Diterima', '684b840a16fc4_⊹ ︶ㅤ︶  ୨🎻୧ ︶ㅤ︶  ⊹.jpeg'),
(4, 1, '081230220688', 'sakarepmu', 'Kijang', 2, '6415', 140000, '2025-06-13 02:39:27', 'Diterima', '684b8f5fce00d_qr_code.png');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_layanan`
--

CREATE TABLE `pesanan_layanan` (
  `id` int(11) NOT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_layanan`
--

INSERT INTO `pesanan_layanan` (`id`, `id_pesanan`, `id_layanan`, `jumlah`) VALUES
(1, 1, 1, 2),
(2, 2, 3, 1),
(3, 2, 8, 2),
(4, 3, 1, 2),
(5, 3, 3, 1),
(6, 3, 5, 1),
(7, 4, 1, 1),
(8, 4, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `syarat_ketentuan`
--

CREATE TABLE `syarat_ketentuan` (
  `id_syarat` int(11) NOT NULL,
  `isi` text NOT NULL,
  `terakhir_diperbarui` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `syarat_ketentuan`
--

INSERT INTO `syarat_ketentuan` (`id_syarat`, `isi`, `terakhir_diperbarui`) VALUES
(1, '        <p>Rapiin adalah perusahan penyedia layanan kebersihan cleaning service panggilan yang menyediakan solusi\r\n            masalah kebersihan secara tepat, cepat, mudah dan terpercaya. Segala bentuk pesanan bisa dipesan. Namun jika\r\n            ada permintaan khusus, bisa langsung menghubungi Customers Service di nomer <span\r\n                class=\"bold\">0812-3022-0688.</span> Jika pesanan dibatalkan setelah cleaner kami telah pergi ke rumah\r\n            pelanggan, konsumen akan dikenakan biaya pembatalan sebesar <span class=\"bold\">Rp. 20.000,-</span> (dua\r\n            puluh ribu Rupiah).</p>\r\n\r\n        <p>Untuk klaim barang yang hilang, konsumen <span class=\"bold\">diwajibkan</span> untuk menyajikan dokumen\r\n            kerugian, seperti:</p>\r\n\r\n        <ul>\r\n            <li>Surat klaim kerugian yang dikeluarkan oleh polisi setempat sebagai bukti.</li>\r\n            <li>Faktur barang yang dibeli dan/atau harga pasar yang dikutip sesuai dengan tanggal kerusakan/kerugian\r\n                yang dilaporkan dari pemimpin pasar e-commerce yang relevan di Indonesia.</li>\r\n        </ul>\r\n\r\n        <p>Rapiin tidak dapat mengganti klaim konsumen, jika konsumen tidak dapat memenuhi persyaratan dokumentasi\r\n            lengkap. Konsumen harus melaporkan kasus kerusakan/kehilangan properti ke <span class=\"bold\">Call Center\r\n                Rapiin</span> di <span class=\"bold\">0812-3022-0688</span> dalam waktu 24 jam setelah layanan selesai.\r\n            Konsumen akan dikenakan biaya administrasi sebesar <span class=\"bold\">Rp. 100.000.-</span> (seratus ilma\r\n            puluh ribu Rupiah) untuk setiap klaim yang diajukan.</p>\r\n\r\n        <p>Syarat dan ketentuan dapat berubah sewaktu-waktu tanga pembertiahuan terlebih dahulu.</p>', '2025-06-11 00:33:24');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_pengguna` int(11) DEFAULT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `komentar` text DEFAULT NULL,
  `tanggal_ulasan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_pengguna`, `id_layanan`, `rating`, `komentar`, `tanggal_ulasan`) VALUES
(1, 1, NULL, 5, 'Tes', '2025-06-14'),
(2, 1, 2, 5, 'tes', '2025-06-14'),
(3, 1, 8, 5, 'teS', '2025-06-14'),
(8, 20, 5, 5, 'Gokil', '2025-06-14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cabang_kota`
--
ALTER TABLE `cabang_kota`
  ADD PRIMARY KEY (`id_kota`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_kota` (`id_kota`);

--
-- Indexes for table `pesanan_layanan`
--
ALTER TABLE `pesanan_layanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indexes for table `syarat_ketentuan`
--
ALTER TABLE `syarat_ketentuan`
  ADD PRIMARY KEY (`id_syarat`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesanan_layanan`
--
ALTER TABLE `pesanan_layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `syarat_ketentuan`
--
ALTER TABLE `syarat_ketentuan`
  MODIFY `id_syarat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`id_kota`) REFERENCES `cabang_kota` (`id_kota`);

--
-- Constraints for table `pesanan_layanan`
--
ALTER TABLE `pesanan_layanan`
  ADD CONSTRAINT `pesanan_layanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  ADD CONSTRAINT `pesanan_layanan_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`);

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
