-- phpMyAdmin SQL Dump
-- version 4.5.2
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Sep 23, 2018 at 03:30 
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.6.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cat`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan_baku` varchar(8) NOT NULL,
  `nm_bahan_baku` varchar(50) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `unit` enum('Kg','Ltr') NOT NULL,
  `id_user` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan_baku`, `nm_bahan_baku`, `jenis`, `unit`, `id_user`) VALUES
('BB000001', 'Pastabiru', 'Aaaa', 'Ltr', 'U0000002'),
('BB000002', 'Resin', 'Resin', 'Kg', 'U0000002'),
('BB000003', 'Solven', 'Solven', 'Kg', 'U0000002');

-- --------------------------------------------------------

--
-- Table structure for table `detil_formula`
--

CREATE TABLE `detil_formula` (
  `id_bahan_baku` varchar(8) NOT NULL,
  `kd_formula` varchar(8) NOT NULL,
  `jumlah` int(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `detil_formula`
--

INSERT INTO `detil_formula` (`id_bahan_baku`, `kd_formula`, `jumlah`) VALUES
('BB000001', 'F0000001', 100),
('BB000001', 'F0000002', 10),
('BB000001', 'F0000003', 80),
('BB000001', 'F0000004', 10),
('BB000001', 'F0000006', 10),
('BB000002', 'F0000002', 999),
('BB000002', 'F0000003', 10),
('BB000002', 'F0000004', 80),
('BB000002', 'F0000005', 50),
('BB000003', 'F0000002', 80),
('BB000003', 'F0000003', 10),
('BB000003', 'F0000005', 1);

-- --------------------------------------------------------

--
-- Table structure for table `formula_produk`
--

CREATE TABLE `formula_produk` (
  `kd_formula` varchar(8) NOT NULL,
  `nm_formula` varchar(50) NOT NULL,
  `jum` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `formula_produk`
--

INSERT INTO `formula_produk` (`kd_formula`, `nm_formula`, `jum`) VALUES
('F0000001', 'Cat Pastabiru', 200),
('F0000002', 'cat biru lagi', 100),
('F0000003', 'cat merah', 100),
('F0000004', 'aaaa', 200),
('F0000005', 'aaazz', 50);

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` varchar(5) NOT NULL,
  `tgl` date NOT NULL,
  `keterangan` text NOT NULL,
  `id_spk` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `tgl`, `keterangan`, `id_spk`) VALUES
('L0002', '2018-07-21', 'asd', 'SPK00003'),
('L0003', '2018-09-06', 's', 'SPK00001');

-- --------------------------------------------------------

--
-- Table structure for table `spk`
--

CREATE TABLE `spk` (
  `id_spk` varchar(8) NOT NULL,
  `nm_spk` varchar(50) NOT NULL,
  `no_batch` varchar(15) NOT NULL,
  `jml_produksi` int(5) NOT NULL,
  `kd_formula` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `spk`
--

INSERT INTO `spk` (`id_spk`, `nm_spk`, `no_batch`, `jml_produksi`, `kd_formula`) VALUES
('SPK00001', 'SPK Cat Pastabiru', 'No Batch 1', 13, 'F0000003'),
('SPK00002', 'cat biru nih', '111111', 100, 'F0000001'),
('SPK00003', 'cat merah nih', '123456', 100, 'F0000003');

-- --------------------------------------------------------

--
-- Table structure for table `temp_formula`
--

CREATE TABLE `temp_formula` (
  `kd_formula` varchar(8) NOT NULL,
  `id_bahan_baku` varchar(8) NOT NULL,
  `nama_bahan` varchar(50) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `unit` enum('Ltr','Kg') NOT NULL,
  `jumlah` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` varchar(8) NOT NULL,
  `nm_user` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(13) NOT NULL,
  `password` varchar(30) NOT NULL,
  `bagian` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nm_user`, `alamat`, `no_telp`, `password`, `bagian`) VALUES
('1', 'Rio', 'Jl. Jendral Sudirman', '081380897385', '1', 'admin'),
('U0000001', 'Egi', 'Kp. Salembaran', '089678400486', 'egi123', 'admin'),
('U0000002', 'Heru', 'Jl. Sintanala', '089688822112', '123456', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan_baku`);

--
-- Indexes for table `detil_formula`
--
ALTER TABLE `detil_formula`
  ADD PRIMARY KEY (`id_bahan_baku`,`kd_formula`),
  ADD KEY `kd_formula` (`kd_formula`);

--
-- Indexes for table `formula_produk`
--
ALTER TABLE `formula_produk`
  ADD PRIMARY KEY (`kd_formula`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD UNIQUE KEY `UNIQUE` (`id_spk`);

--
-- Indexes for table `spk`
--
ALTER TABLE `spk`
  ADD PRIMARY KEY (`id_spk`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
