-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 04:13 PM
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
-- Database: `tokoribj`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `nama` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama`) VALUES
(1, 'admin', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id_chat` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `pesan` text NOT NULL,
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `dibaca` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id_chat`, `user_id`, `admin_id`, `pesan`, `waktu_kirim`, `dibaca`) VALUES
(1, 15, NULL, 'halo admin', '2025-01-25 13:26:38', 0),
(2, 15, NULL, 'lagi ngapain\r\n', '2025-01-25 13:27:14', 0),
(3, 15, 1, 'bobok\r\n', '2025-01-25 13:27:52', 0),
(4, 15, NULL, 'hai admin\r\n', '2025-01-25 13:59:43', 0),
(5, 15, 1, 'halo gara\r\n', '2025-01-25 14:00:16', 0),
(6, 19, NULL, 'hai admin\r\n', '2025-01-26 05:18:21', 0),
(7, 19, 1, 'hai juga ridwan\r\n', '2025-01-26 05:18:51', 0),
(8, 15, 1, 'halo', '2025-01-30 11:24:55', 0),
(9, 15, NULL, 'hai', '2025-01-30 11:25:09', 0),
(10, 10, NULL, 'admin', '2025-06-02 02:39:41', 0),
(11, 10, 1, 'lagi ngapaian', '2025-06-02 02:39:59', 0);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `kategori`) VALUES
(16, 'Kemeja '),
(17, 'seblak');

-- --------------------------------------------------------

--
-- Table structure for table `ongkir`
--

CREATE TABLE `ongkir` (
  `id_ongkir` int(6) NOT NULL,
  `nama_kota` varchar(100) NOT NULL,
  `tarif` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ongkir`
--

INSERT INTO `ongkir` (`id_ongkir`, `nama_kota`, `tarif`) VALUES
(1, 'Lampung- Metro', 22000),
(2, 'Lampung tengah - jakarta', 22000),
(8, 'Metro - jawa tengah', 30000),
(9, 'Metro - pekalongan', 5000);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `nama_pelanggan` varchar(30) NOT NULL,
  `telepon` varchar(25) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `email`, `password`, `nama_pelanggan`, `telepon`, `alamat`) VALUES
(9, 'muh@gmail.com', '12345678', 'muhammad', '085768003904', 'metro'),
(10, 'bintang@gmail.com', '12345678', 'bintang', '085768003904', 'Pekalongan'),
(11, 'bambang@gmial.com', '12345678', 'bambang', '085768003904', 'metro'),
(12, 'ridwan@gmail.com', 'ridwan', 'ridwan', '085768003904', 'metro'),
(13, 'bakwan@gmail.com', 'bakwan123', 'bakwan', '085768003904', 'metro21a'),
(14, 'chendi@gmail.com', 'chendi123', 'chendi', '085768003904', 'tubaba'),
(15, 'gara@gmail.com', '12345678', 'gara', '085768003904', 'bandar lampung'),
(16, 'rid@gmail.com', '12345678', 'bambang', '085768003904', 'hahah'),
(17, 'zahra@gmail.com', '12345678', 'zahra', '085768003904', 'pekalongan'),
(18, 'irawan@gmail.com', '12345678', 'irawansidq', '0857', 'ba'),
(19, 'ridwin@gmail.com', '12345678', 'ridwin', '085768', 'ba'),
(20, 'ayang@gmail.com', '12345678', 'ayang', '0857', 'gunung agung');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `bank` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `bukti` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pembelian`, `nama`, `bank`, `jumlah`, `tanggal`, `bukti`) VALUES
(1, 1, 'Lancelot', 'bri', 247000, '2021-07-17', '20210717062455FB_IMG_1437282787040.jpg'),
(2, 2, 'anggi', 'bri', 386000, '2021-07-24', '20210724051557afaf890e0e3c51e2c81cb212f6e9243b.jpg'),
(3, 3, 'anggi', 'bni', 167000, '2021-07-24', '20210724061501afaf890e0e3c51e2c81cb212f6e9243b.jpg'),
(4, 4, 'khan', 'bri', 145000, '2021-07-24', '20210724080257afaf890e0e3c51e2c81cb212f6e9243b.jpg'),
(5, 6, 'lancelot', 'bri', 222000, '2021-07-25', '20210725155423afaf890e0e3c51e2c81cb212f6e9243b.jpg'),
(6, 16, 'rangga febriawan', 'Dana', 102000, '2024-10-24', '20241024081142WhatsApp Image 2024-10-24 at 13.09.54_229c21e0.jpg'),
(7, 17, 'muhammad', 'Dana', 37000, '2024-10-24', '20241024084226WhatsApp Image 2024-10-24 at 13.09.54_229c21e0.jpg'),
(8, 19, 'bintang', 'bri', 70000, '2024-10-24', '20241024153101WhatsApp Image 2024-10-24 at 13.09.54_229c21e0.jpg'),
(9, 20, 'bakwan', 'Dana', 100000, '2024-10-25', '20241025031847WhatsApp Image 2024-10-24 at 13.09.54_229c21e0.jpg'),
(10, 22, 'gara', 'Dana', 92000, '2024-10-28', '20241028014135WhatsApp Image 2024-10-24 at 13.09.54_229c21e0.jpg'),
(11, 23, '', 'bri', 6000, '2024-11-02', '20241102132816003fa1792713f0ed8385008eb845eadf.jpg_720x720q80.jpg'),
(12, 30, 'sidiq', 'Dana', 92, '2025-01-24', '202501240931031732151662513.png'),
(13, 18, 'bintang', 'bri', 75000, '2025-06-02', '20250602043744aa.jpg'),
(14, 38, 'bintang', 'bri', 142000, '2025-06-02', '20250602043825aa.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_ongkir` int(6) NOT NULL,
  `tgl_pembelian` date NOT NULL,
  `total_pembelian` int(11) NOT NULL,
  `nama_kota` varchar(100) NOT NULL,
  `tarif` int(11) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `status_pembelian` varchar(100) NOT NULL DEFAULT 'pending',
  `resi_pengiriman` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_pelanggan`, `id_ongkir`, `tgl_pembelian`, `total_pembelian`, `nama_kota`, `tarif`, `alamat_pengiriman`, `status_pembelian`, `resi_pengiriman`) VALUES
(16, 8, 1, '2024-10-24', 102000, 'Lampung- Metro', 22000, 'bandar lampung', 'sudah kirim pembayaran', ''),
(17, 9, 8, '2024-10-24', 37000, 'Metro - jawa tengah', 30000, 'jawa', 'lunas', '2324442424'),
(18, 10, 9, '2024-10-24', 75000, 'Metro - pekalongan', 5000, 'bandar agung', 'sudah kirim pembayaran', ''),
(19, 10, 8, '2024-10-24', 70000, 'Metro - jawa tengah', 30000, 'hau', 'lunas', '88888888'),
(20, 13, 8, '2024-10-25', 100000, 'Metro - jawa tengah', 30000, 'pekalongan ', 'barang dikirim', '28899393'),
(21, 14, 1, '2024-10-27', 92000, 'Lampung- Metro', 22000, 'Tubaba', 'pending', ''),
(22, 15, 1, '2024-10-28', 92000, 'Lampung- Metro', 22000, 'halodek', 'lunas', ''),
(23, 16, 2, '2024-11-02', 92000, 'Lampung tengah - jakarta', 22000, 'h', 'sudah kirim pembayaran', ''),
(24, 10, 1, '2024-11-18', 222000, 'Lampung- Metro', 22000, 'hahha', 'pending', ''),
(25, 9, 1, '2024-11-23', 82000, 'Lampung- Metro', 22000, 'hah', 'pending', ''),
(26, 17, 1, '2024-12-06', 82000, 'Lampung- Metro', 22000, 'hhh', 'pending', ''),
(27, 10, 8, '2024-12-09', 42000, 'Metro - jawa tengah', 30000, 'hh', 'pending', ''),
(28, 18, 2, '2025-01-06', 34000, 'Lampung tengah - jakarta', 22000, 'bandar agung', 'pending', ''),
(29, 10, 1, '2025-01-24', 34000, 'Lampung- Metro', 22000, 'helo', 'pending', ''),
(30, 18, 2, '2025-01-24', 92000, 'Lampung tengah - jakarta', 22000, 'jalan laut', 'sudah kirim pembayaran', ''),
(31, 15, 2, '2025-01-25', 94000, 'Lampung tengah - jakarta', 22000, 'hahahha', 'pending', ''),
(32, 15, 1, '2025-01-25', 34000, 'Lampung- Metro', 22000, 'heloword', 'pending', ''),
(33, 15, 1, '2025-01-26', 142000, 'Lampung- Metro', 22000, 'hhh', 'pending', ''),
(34, 19, 1, '2025-01-26', 82000, 'Lampung- Metro', 22000, 'hheh', 'pending', ''),
(35, 19, 1, '2025-01-26', 92000, 'Lampung- Metro', 22000, 'ba', 'pending', ''),
(36, 20, 1, '2025-01-30', 142000, 'Lampung- Metro', 22000, 'hahha', 'pending', ''),
(37, 20, 1, '2025-01-30', 34000, 'Lampung- Metro', 22000, 'hah', 'pending', ''),
(38, 10, 1, '2025-06-02', 142000, 'Lampung- Metro', 22000, 'AHUHAUHAGGAUA', 'lunas', '123456789');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian_produk` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `berat` int(11) NOT NULL,
  `subberat` int(11) NOT NULL,
  `subharga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian_produk`, `id_pembelian`, `id_produk`, `jumlah`, `nama`, `harga`, `berat`, `subberat`, `subharga`) VALUES
(1, 1, 97, 1, 'Celana Levis', 225000, 600, 600, 225000),
(2, 2, 96, 1, 'Baju Wanita', 145000, 500, 500, 145000),
(3, 2, 97, 1, 'Celana Levis', 225000, 600, 600, 225000),
(4, 3, 96, 1, 'Baju Wanita', 145000, 500, 500, 145000),
(5, 4, 96, 1, 'Baju Wanita', 145000, 500, 500, 145000),
(6, 5, 97, 1, 'Celana Levis', 225000, 600, 600, 225000),
(7, 6, 94, 2, 'jaket maroon', 100000, 500, 1000, 200000),
(8, 7, 104, 1, 'Celana Karet', 105000, 700, 700, 105000),
(9, 8, 106, 1, 'Sajadah Travel hijau', 30000, 200, 200, 30000),
(10, 9, 95, 1, 'Kaos timnas indonesia Terbaru 2023', 125000, 100, 100, 125000),
(11, 10, 106, 1, 'Sajadah Travel hijau', 30000, 200, 200, 30000),
(12, 11, 105, 1, 'Celana Kulot ALL SIZE Fit XL', 110000, 700, 700, 110000),
(13, 12, 103, 1, 'Switter rawis Fit to XL', 65000, 500, 500, 65000),
(14, 13, 105, 1, 'Celana Kulot ALL SIZE Fit XL', 110000, 700, 700, 110000),
(15, 14, 103, 1, 'Switter rawis Fit to XL', 65000, 500, 500, 65000),
(16, 15, 104, 1, 'Celana Karet', 105000, 700, 700, 105000),
(17, 16, 108, 2, 'basreng', 40000, 1, 2, 80000),
(18, 17, 112, 1, 'Basreng daun jeruk', 7000, 1, 1, 7000),
(19, 18, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(20, 19, 108, 1, 'basreng', 40000, 1, 1, 40000),
(21, 20, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(22, 21, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(23, 22, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(24, 23, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(25, 24, 113, 2, 'Basreng pedas', 70000, 1, 2, 140000),
(26, 24, 114, 1, 'Basreng  original', 60000, 1, 1, 60000),
(27, 25, 114, 1, 'Basreng  original', 60000, 1, 1, 60000),
(28, 26, 114, 1, 'Basreng  original', 60000, 1, 1, 60000),
(29, 27, 115, 1, 'sebalk', 12000, 1, 1, 12000),
(30, 28, 115, 1, 'sebalk', 12000, 1, 1, 12000),
(31, 29, 115, 1, 'sebalk', 12000, 1, 1, 12000),
(32, 30, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(33, 31, 114, 1, 'Basreng  original', 60000, 1, 1, 60000),
(34, 31, 115, 1, 'sebalk', 12000, 1, 1, 12000),
(35, 32, 115, 1, 'sebalk', 12000, 1, 1, 12000),
(36, 33, 116, 1, 'kemeja fhannel', 120000, 1, 1, 120000),
(37, 34, 114, 1, 'Basreng  original', 60000, 1, 1, 60000),
(38, 35, 113, 1, 'Basreng pedas', 70000, 1, 1, 70000),
(39, 36, 116, 1, 'kemeja fhannel', 120000, 1, 1, 120000),
(40, 37, 115, 1, 'seblak', 12000, 1, 1, 12000),
(41, 38, 116, 1, 'kemeja fhannel', 120000, 1, 1, 120000);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(50) NOT NULL,
  `id_kategori` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok_produk` int(10) NOT NULL,
  `berat` int(11) NOT NULL,
  `foto_produk` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `id_kategori`, `harga`, `stok_produk`, `berat`, `foto_produk`, `deskripsi`) VALUES
(113, 'Basreng pedas', 'Basreng original', 70000, 191, 1, 'basreng2.jpg', 'gurih'),
(114, 'Basreng  original', 'basreng original', 60000, 395, 1, 'ori.jpg', 'Gurih dan renyah '),
(115, 'seblak', '341', 12000, 117, 1, 'seblak.jpeg', ' hahhaha			\r\n		'),
(116, 'kemeja fhannel', '2', 120000, 497, 1, 'helow.jpeg', 'Kemeja Flanel Pria Lengan Panjang \r\nKemeja Flanel Cowok\r\n\r\n?Keluaran Terbaik langsung dari konveksi Mempunyai Spesialis Dalam Produksi Pakaian Pria Yang Mana Saat ini Memproduksi Kemeja flanels Berbahan Semi Woll Premium, Dalam industri tekstil dan konveksi, bahan ini sering di sebut kain Flanel yang merupakan salah satu jenis kain dengan bahan dasar Woll Terbaik. inilah jenis bahan yang di sukai oleh orang2 di seluruh dunia, karna tekstur dan permukaannya yang halus, sehingga sanggat lembut dikulit saat digunakan. \r\nCocok Bagi Keseharian Anda yang Ingin Tampil Trendi.\r\n\r\n ESTIMASI SIZE : MUNGKIN ADA SEDIKIT PERBEDAAN UKURAN SEKITAR 1-2 CM \r\n\r\nM ( 50cm x 70cm ) \r\n\r\nL ( 52cm x 72cm ) \r\n\r\nXL ( 54cm x 74cm ) ');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `komentar` text NOT NULL,
  `tanggal_ulasan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_produk`, `id_pelanggan`, `rating`, `komentar`, `tanggal_ulasan`) VALUES
(1, 116, 15, 3, 'ha', '2025-01-26 04:58:38'),
(2, 114, 15, 5, 'enak banget gurih', '2025-01-26 05:05:16'),
(3, 115, 15, 4, 'sebalaknya enak', '2025-01-26 05:05:43'),
(4, 113, 15, 1, 'gurih', '2025-01-26 05:06:07'),
(5, 114, 19, 5, 'gurih', '2025-01-26 05:15:20'),
(6, 113, 19, 4, 'gurih pedas', '2025-01-26 05:16:06'),
(7, 116, 20, 5, 'Bhanya halus dan enak dipakai harga murah ', '2025-01-30 12:07:46'),
(8, 115, 20, 5, 'mantap rasanya seger', '2025-01-30 12:10:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id_chat`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `ongkir`
--
ALTER TABLE `ongkir`
  ADD PRIMARY KEY (`id_ongkir`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indexes for table `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian_produk`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `ongkir`
--
ALTER TABLE `ongkir`
  MODIFY `id_ongkir` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  MODIFY `id_pembelian_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `chat_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
