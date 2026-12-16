-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 15, 2026 at 08:50 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_haji_umroh`
--

-- --------------------------------------------------------

--
-- Table structure for table `cabang`
--

CREATE TABLE `cabang` (
  `id_cabang` int(11) NOT NULL,
  `kode_cabang` varchar(10) NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cabang`
--

INSERT INTO `cabang` (`id_cabang`, `kode_cabang`, `nama_cabang`, `kota`, `alamat`) VALUES
(1, 'CBG-JKT', 'Kantor Pusat Jakarta', 'Jakarta Selatan', 'Jl. TB Simatupang No. 45, Jakarta Selatan'),
(2, 'CBG-SBY', 'Cabang Surabaya', 'Surabaya', 'Jl. Ahmad Yani No. 112, Surabaya'),
(3, 'CBG-YGY', 'Cabang Yogyakarta', 'Yogyakarta', 'Jl. Ring Road Utara No. 88, Sleman, Yogyakarta');

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_jamaah`
--

CREATE TABLE `dokumen_jamaah` (
  `id_dokumen` int(11) NOT NULL,
  `id_jamaah` varchar(10) NOT NULL,
  `jenis_dokumen` enum('KTP','KK','Paspor','Vaksin','Visa') NOT NULL,
  `status_verifikasi` enum('Belum Ada','Menunggu Cek','Valid','Ditolak') NOT NULL DEFAULT 'Menunggu Cek'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokumen_jamaah`
--

INSERT INTO `dokumen_jamaah` (`id_dokumen`, `id_jamaah`, `jenis_dokumen`, `status_verifikasi`) VALUES
(1, 'JMH0001', 'KTP', 'Valid'),
(2, 'JMH0001', 'KK', 'Valid'),
(3, 'JMH0001', 'Paspor', 'Valid'),
(4, 'JMH0002', 'KTP', 'Valid'),
(5, 'JMH0002', 'Paspor', 'Menunggu Cek'),
(6, 'JMH0003', 'KTP', 'Valid'),
(7, 'JMH0003', 'Vaksin', 'Valid'),
(8, 'JMH0004', 'Visa', 'Valid'),
(9, 'JMH0005', 'KTP', 'Ditolak'),
(10, 'JMH0006', 'Paspor', 'Belum Ada');

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `id_hotel` int(11) NOT NULL,
  `nama_hotel` varchar(100) NOT NULL,
  `kota` enum('Makkah','Madinah') NOT NULL,
  `bintang` tinyint(4) NOT NULL,
  `jarak_masjid` int(11) NOT NULL
) ;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`id_hotel`, `nama_hotel`, `kota`, `bintang`, `jarak_masjid`) VALUES
(1, 'Swissotel Al Maqam Makkah', 'Makkah', 5, 50),
(2, 'Makkah Towers', 'Makkah', 4, 150),
(3, 'Anwar Al Madinah Movenpick', 'Madinah', 5, 100),
(4, 'Dallah Taibah Hotel', 'Madinah', 4, 200);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_keberangkatan`
--

CREATE TABLE `jadwal_keberangkatan` (
  `id_jadwal` int(11) NOT NULL,
  `kode_kloter` varchar(20) NOT NULL,
  `id_paket` int(11) NOT NULL,
  `id_maskapai` int(11) NOT NULL,
  `id_muthawwif` int(11) NOT NULL,
  `id_hotel_makkah` int(11) NOT NULL,
  `id_hotel_madinah` int(11) NOT NULL,
  `tgl_berangkat` date NOT NULL,
  `kuota_total` int(11) NOT NULL,
  `kuota_tersedia` int(11) NOT NULL
) ;

--
-- Dumping data for table `jadwal_keberangkatan`
--

INSERT INTO `jadwal_keberangkatan` (`id_jadwal`, `kode_kloter`, `id_paket`, `id_maskapai`, `id_muthawwif`, `id_hotel_makkah`, `id_hotel_madinah`, `tgl_berangkat`, `kuota_total`, `kuota_tersedia`) VALUES
(1, 'KLT-2026-01', 1, 1, 1, 2, 4, '2026-10-15', 45, 41),
(2, 'KLT-2026-02', 2, 2, 2, 1, 3, '2026-11-10', 30, 28),
(3, 'KLT-2026-03', 3, 2, 3, 1, 3, '2026-12-05', 25, 23),
(4, 'KLT-2027-01', 4, 1, 1, 1, 3, '2027-05-20', 20, 19),
(5, 'KLT-2027-02', 5, 3, 2, 2, 4, '2027-06-01', 40, 40);

-- --------------------------------------------------------

--
-- Table structure for table `jamaah`
--

CREATE TABLE `jamaah` (
  `id_jamaah` varchar(10) NOT NULL,
  `nik` char(16) NOT NULL,
  `no_paspor` varchar(20) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `status_pernikahan` enum('Belum Menikah','Menikah','Cerai') NOT NULL DEFAULT 'Belum Menikah',
  `status_keluarga` varchar(50) DEFAULT NULL,
  `no_hp` varchar(20) NOT NULL,
  `poin_loyalitas` int(11) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `jamaah`
--

INSERT INTO `jamaah` (`id_jamaah`, `nik`, `no_paspor`, `nama_lengkap`, `jenis_kelamin`, `tgl_lahir`, `status_pernikahan`, `status_keluarga`, `no_hp`, `poin_loyalitas`) VALUES
('JMH0001', '3174011205850001', 'C1122334', 'Ahmad Hidayat', 'L', '1985-05-12', 'Menikah', 'Kepala Keluarga', '081311112222', 10),
('JMH0002', '3174015508880002', 'C2233445', 'Siti Aminah', 'P', '1988-08-15', 'Menikah', 'Istri', '081311113333', 0),
('JMH0003', '3578012003790003', 'C3344556', 'Muhammad Rizky', 'L', '1979-03-20', 'Menikah', 'Kepala Keluarga', '081311114444', 5),
('JMH0004', '3578016107820004', 'C4455667', 'Nurul Aini', 'P', '1982-07-21', 'Menikah', 'Istri', '081311115555', 25),
('JMH0005', '3273011011900005', 'C5566778', 'Bambang Sutrisno', 'L', '1990-11-10', 'Belum Menikah', 'Mandiri', '081311116666', 0),
('JMH0006', '3471014402750006', 'C6677889', 'Ratna Kusuma', 'P', '1975-02-04', 'Cerai', 'Mandiri', '081311117777', 15),
('JMH0007', '3174010509920007', 'C7788990', 'Andi Saputra', 'L', '1992-09-05', 'Belum Menikah', 'Mandiri', '081311118888', 0),
('JMH0008', '3578025812860008', 'C8899001', 'Fitri Handayani', 'P', '1986-12-18', 'Menikah', 'Istri', '081311119999', 0),
('JMH0009', '3175011401700009', 'C9900112', 'H. Sulaiman Hakim', 'L', '1970-01-14', 'Menikah', 'Kepala Keluarga', '081322220001', 30),
('JMH0010', '3175015904740010', 'C0011223', 'Hj. Aminah Zahra', 'P', '1974-04-19', 'Menikah', 'Istri', '081322220002', 20),
('JMH0011', '3273022206950011', 'C1122004', 'Dimas Prasetyo', 'L', '1995-06-22', 'Belum Menikah', 'Anak', '081322220003', 0),
('JMH0012', '3471026508830012', 'C2233005', 'Lina Marlina', 'P', '1983-08-25', 'Menikah', 'Istri', '081322220004', 5),
('JMH0013', '3578030303980013', NULL, 'Raka Mahendra', 'L', '1998-03-03', 'Belum Menikah', 'Anak', '081322220005', 0),
('JMH0014', '3174024810960014', NULL, 'Nadia Puspita', 'P', '1996-10-08', 'Belum Menikah', 'Mandiri', '081322220006', 0);

-- --------------------------------------------------------

--
-- Table structure for table `log_perubahan_paket`
--

CREATE TABLE `log_perubahan_paket` (
  `id_log` int(11) NOT NULL,
  `kode_paket` varchar(15) NOT NULL,
  `harga_lama` decimal(12,2) NOT NULL,
  `harga_baru` decimal(12,2) NOT NULL,
  `waktu_ubah` datetime NOT NULL DEFAULT current_timestamp(),
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maskapai`
--

CREATE TABLE `maskapai` (
  `id_maskapai` int(11) NOT NULL,
  `kode_iata` char(2) NOT NULL,
  `nama_maskapai` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `maskapai`
--

INSERT INTO `maskapai` (`id_maskapai`, `kode_iata`, `nama_maskapai`) VALUES
(1, 'GA', 'Garuda Indonesia'),
(2, 'SV', 'Saudia Airlines'),
(3, 'JT', 'Lion Air');

-- --------------------------------------------------------

--
-- Table structure for table `muthawwif`
--

CREATE TABLE `muthawwif` (
  `id_muthawwif` int(11) NOT NULL,
  `nama_muthawwif` varchar(100) NOT NULL,
  `bahasa` varchar(50) NOT NULL,
  `no_hp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `muthawwif`
--

INSERT INTO `muthawwif` (`id_muthawwif`, `nama_muthawwif`, `bahasa`, `no_hp`) VALUES
(1, 'Ustadz Ahmad Fauzi, Lc.', 'Indonesia, Arab', '081234560001'),
(2, 'Ustadz H. Ridwan Kamiluddin', 'Indonesia, Arab, Inggris', '081234560002'),
(3, 'Ustadz Muhammad Hasan, Lc.', 'Indonesia, Arab, Turki', '081234560003');

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id_paket` int(11) NOT NULL,
  `kode_paket` varchar(15) NOT NULL,
  `nama_paket` varchar(120) NOT NULL,
  `jenis_paket` enum('Umrah Reguler','Umrah Plus','Haji Khusus','Haji Reguler') NOT NULL,
  `harga_paket` decimal(12,2) NOT NULL,
  `estimasi_biaya` decimal(12,2) DEFAULT NULL,
  `durasi_hari` int(11) NOT NULL,
  `fasilitas` text DEFAULT NULL
) ;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id_paket`, `kode_paket`, `nama_paket`, `jenis_paket`, `harga_paket`, `estimasi_biaya`, `durasi_hari`, `fasilitas`) VALUES
(1, 'UMR-REG-09', 'Umrah Reguler Barokah 9 Hari', 'Umrah Reguler', 29500000.00, 24500000.00, 9, 'Tiket PP Ekonomi, Hotel Bintang 4, Makan 3x, Manasik, Perlengkapan'),
(2, 'UMR-VIP-12', 'Umrah Eksekutif Ramadhan 12 Hari', 'Umrah Plus', 38500000.00, 32000000.00, 12, 'Tiket Direct PP, Hotel Bintang 5 Pelataran, Kereta Cepat Haramain'),
(3, 'UMR-TRK-14', 'Umrah Plus Turki Istanbul 14 Hari', 'Umrah Plus', 42000000.00, 35500000.00, 14, 'Tiket PP, City Tour Istanbul & Bursa, Hotel Bintang 5, Visa Turki'),
(4, 'HJI-KHS-25', 'Haji Khusus Kuota Kemenag 25 Hari', 'Haji Khusus', 165000000.00, 142000000.00, 25, 'Maktab VIP Arafah Mina, Hotel Bintang 5 Ring 1, Dokter Pendamping'),
(5, 'HJI-REG-40', 'Haji Reguler Bimbingan Intensif 40 Hari', 'Haji Reguler', 62000000.00, 54000000.00, 40, 'Manasik Intensif, Akomodasi Maktab Resmi, Perlengkapan Lengkap');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `no_pendaftaran` varchar(20) NOT NULL,
  `id_staff` int(11) NOT NULL,
  `no_kuitansi` varchar(25) NOT NULL,
  `tgl_bayar` datetime NOT NULL,
  `nominal_bayar` decimal(12,2) NOT NULL,
  `metode` enum('Transfer Bank','Virtual Account','Tunai','Kartu Debit') NOT NULL,
  `status_pembayaran` enum('Sah','Batal') NOT NULL DEFAULT 'Sah'
) ;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `no_pendaftaran`, `id_staff`, `no_kuitansi`, `tgl_bayar`, `nominal_bayar`, `metode`, `status_pembayaran`) VALUES
(1, 'REG-2026-001', 1, 'KWT-2026-001', '2026-08-01 10:15:00', 10000000.00, 'Transfer Bank', 'Sah'),
(2, 'REG-2026-001', 1, 'KWT-2026-002', '2026-08-20 14:30:00', 19500000.00, 'Virtual Account', 'Sah'),
(3, 'REG-2026-002', 2, 'KWT-2026-003', '2026-08-03 09:00:00', 10000000.00, 'Tunai', 'Sah'),
(4, 'REG-2026-003', 3, 'KWT-2026-004', '2026-08-05 11:20:00', 15000000.00, 'Transfer Bank', 'Sah'),
(5, 'REG-2026-003', 3, 'KWT-2026-005', '2026-08-21 15:45:00', 16500000.00, 'Virtual Account', 'Sah'),
(6, 'REG-2026-004', 4, 'KWT-2026-006', '2026-08-10 13:10:00', 42500000.00, 'Transfer Bank', 'Sah'),
(7, 'REG-2026-005', 1, 'KWT-2026-007', '2026-08-12 16:00:00', 15000000.00, 'Kartu Debit', 'Sah'),
(8, 'REG-2026-006', 5, 'KWT-2026-008', '2026-08-15 10:00:00', 20000000.00, 'Transfer Bank', 'Sah'),
(9, 'REG-2026-006', 5, 'KWT-2026-009', '2026-08-29 14:00:00', 24000000.00, 'Virtual Account', 'Sah'),
(10, 'REG-2026-007', 2, 'KWT-2026-010', '2026-08-18 09:30:00', 5000000.00, 'Tunai', 'Batal'),
(11, 'REG-2026-008', 2, 'KWT-2026-011', '2026-08-22 11:00:00', 31500000.00, 'Transfer Bank', 'Sah'),
(12, 'REG-2026-010', 4, 'KWT-2026-012', '2026-08-28 15:20:00', 50000000.00, 'Transfer Bank', 'Sah');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `no_pendaftaran` varchar(20) NOT NULL,
  `id_jamaah` varchar(10) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_staff` int(11) NOT NULL,
  `tgl_daftar` date NOT NULL,
  `sumber_lead` enum('Marketing','Walk-in/CS','Agen','Cabang') NOT NULL DEFAULT 'Walk-in/CS',
  `tipe_kamar` enum('Quad','Triple','Double') NOT NULL DEFAULT 'Quad',
  `total_biaya` decimal(12,2) NOT NULL,
  `status_pendaftaran` enum('Menunggu DP','Cicilan','Lunas','Batal') NOT NULL DEFAULT 'Menunggu DP',
  `poin_diklaim` tinyint(1) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`no_pendaftaran`, `id_jamaah`, `id_jadwal`, `id_staff`, `tgl_daftar`, `sumber_lead`, `tipe_kamar`, `total_biaya`, `status_pendaftaran`, `poin_diklaim`) VALUES
('REG-2026-001', 'JMH0001', 1, 1, '2026-08-01', 'Marketing', 'Quad', 29500000.00, 'Lunas', 0),
('REG-2026-002', 'JMH0002', 1, 2, '2026-08-03', 'Walk-in/CS', 'Double', 33500000.00, 'Cicilan', 0),
('REG-2026-003', 'JMH0003', 1, 3, '2026-08-05', 'Agen', 'Triple', 31500000.00, 'Lunas', 0),
('REG-2026-004', 'JMH0004', 2, 4, '2026-08-10', 'Cabang', 'Double', 42500000.00, 'Lunas', 1),
('REG-2026-005', 'JMH0005', 2, 1, '2026-08-12', 'Marketing', 'Quad', 38500000.00, 'Cicilan', 0),
('REG-2026-006', 'JMH0006', 3, 5, '2026-08-15', 'Cabang', 'Triple', 44000000.00, 'Lunas', 0),
('REG-2026-007', 'JMH0007', 1, 2, '2026-08-18', 'Walk-in/CS', 'Quad', 29500000.00, 'Batal', 0),
('REG-2026-008', 'JMH0007', 1, 2, '2026-08-22', 'Walk-in/CS', 'Triple', 31500000.00, 'Lunas', 0),
('REG-2026-009', 'JMH0008', 3, 3, '2026-08-25', 'Agen', 'Quad', 42000000.00, 'Menunggu DP', 0),
('REG-2026-010', 'JMH0009', 4, 4, '2026-08-28', 'Cabang', 'Double', 169000000.00, 'Cicilan', 0);

-- --------------------------------------------------------

--
-- Table structure for table `perlengkapan_jamaah`
--

CREATE TABLE `perlengkapan_jamaah` (
  `id_perlengkapan` int(11) NOT NULL,
  `no_pendaftaran` varchar(20) NOT NULL,
  `status_koper` enum('Belum Diambil','Sudah Diambil') NOT NULL DEFAULT 'Belum Diambil',
  `status_ihram` enum('Belum Diambil','Sudah Diambil') NOT NULL DEFAULT 'Belum Diambil',
  `status_buku` enum('Belum Diambil','Sudah Diambil') NOT NULL DEFAULT 'Belum Diambil',
  `tgl_ambil` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perlengkapan_jamaah`
--

INSERT INTO `perlengkapan_jamaah` (`id_perlengkapan`, `no_pendaftaran`, `status_koper`, `status_ihram`, `status_buku`, `tgl_ambil`) VALUES
(1, 'REG-2026-001', 'Sudah Diambil', 'Sudah Diambil', 'Sudah Diambil', '2026-09-25'),
(2, 'REG-2026-002', 'Sudah Diambil', 'Belum Diambil', 'Sudah Diambil', NULL),
(3, 'REG-2026-003', 'Sudah Diambil', 'Sudah Diambil', 'Sudah Diambil', '2026-09-26'),
(4, 'REG-2026-004', 'Sudah Diambil', 'Sudah Diambil', 'Belum Diambil', '2026-09-27'),
(5, 'REG-2026-005', 'Belum Diambil', 'Belum Diambil', 'Sudah Diambil', NULL),
(6, 'REG-2026-006', 'Sudah Diambil', 'Sudah Diambil', 'Sudah Diambil', '2026-09-28'),
(7, 'REG-2026-008', 'Belum Diambil', 'Belum Diambil', 'Belum Diambil', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_agen`
--

CREATE TABLE `staff_agen` (
  `id_staff` int(11) NOT NULL,
  `id_cabang` int(11) NOT NULL,
  `nama_staff` varchar(100) NOT NULL,
  `jabatan` enum('CS','Admin','Marketing','Agen') NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_agen`
--

INSERT INTO `staff_agen` (`id_staff`, `id_cabang`, `nama_staff`, `jabatan`, `email`, `no_hp`) VALUES
(1, 1, 'Rina Sari', 'Marketing', 'rina@travel.id', '081110001'),
(2, 1, 'Budi Santoso', 'CS', 'budi@travel.id', '081110002'),
(3, 1, 'Dewi Lestari', 'Agen', 'dewi@travel.id', '081110003'),
(4, 2, 'Hendra Wijaya', 'Admin', 'hendra@travel.id', '081110004'),
(5, 2, 'Fajar Pratama', 'Marketing', 'fajar@travel.id', '081110005');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`id_cabang`),
  ADD UNIQUE KEY `uk_cabang_kode` (`kode_cabang`);

--
-- Indexes for table `dokumen_jamaah`
--
ALTER TABLE `dokumen_jamaah`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD UNIQUE KEY `uk_dokumen_jamaah_jenis` (`id_jamaah`,`jenis_dokumen`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`id_hotel`);

--
-- Indexes for table `jadwal_keberangkatan`
--
ALTER TABLE `jadwal_keberangkatan`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD UNIQUE KEY `uk_jadwal_kloter` (`kode_kloter`),
  ADD KEY `fk_jadwal_paket` (`id_paket`),
  ADD KEY `fk_jadwal_maskapai` (`id_maskapai`),
  ADD KEY `fk_jadwal_muthawwif` (`id_muthawwif`),
  ADD KEY `fk_jadwal_hotel_makkah` (`id_hotel_makkah`),
  ADD KEY `fk_jadwal_hotel_madinah` (`id_hotel_madinah`),
  ADD KEY `idx_jadwal_tgl` (`tgl_berangkat`);

--
-- Indexes for table `jamaah`
--
ALTER TABLE `jamaah`
  ADD PRIMARY KEY (`id_jamaah`),
  ADD UNIQUE KEY `uk_jamaah_nik` (`nik`),
  ADD UNIQUE KEY `uk_jamaah_paspor` (`no_paspor`),
  ADD KEY `idx_jamaah_nama` (`nama_lengkap`);

--
-- Indexes for table `log_perubahan_paket`
--
ALTER TABLE `log_perubahan_paket`
  ADD PRIMARY KEY (`id_log`);

--
-- Indexes for table `maskapai`
--
ALTER TABLE `maskapai`
  ADD PRIMARY KEY (`id_maskapai`),
  ADD UNIQUE KEY `uk_maskapai_iata` (`kode_iata`);

--
-- Indexes for table `muthawwif`
--
ALTER TABLE `muthawwif`
  ADD PRIMARY KEY (`id_muthawwif`),
  ADD UNIQUE KEY `uk_muthawwif_no_hp` (`no_hp`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id_paket`),
  ADD UNIQUE KEY `uk_paket_kode` (`kode_paket`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uk_pembayaran_kuitansi` (`no_kuitansi`),
  ADD KEY `fk_pembayaran_pendaftaran` (`no_pendaftaran`),
  ADD KEY `fk_pembayaran_staff` (`id_staff`),
  ADD KEY `idx_pembayaran_tgl` (`tgl_bayar`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`no_pendaftaran`),
  ADD KEY `fk_pendaftaran_jamaah` (`id_jamaah`),
  ADD KEY `fk_pendaftaran_jadwal` (`id_jadwal`),
  ADD KEY `fk_pendaftaran_staff` (`id_staff`),
  ADD KEY `idx_pendaftaran_status` (`status_pendaftaran`);

--
-- Indexes for table `perlengkapan_jamaah`
--
ALTER TABLE `perlengkapan_jamaah`
  ADD PRIMARY KEY (`id_perlengkapan`),
  ADD UNIQUE KEY `uk_perlengkapan_pendaftaran` (`no_pendaftaran`);

--
-- Indexes for table `staff_agen`
--
ALTER TABLE `staff_agen`
  ADD PRIMARY KEY (`id_staff`),
  ADD UNIQUE KEY `uk_staff_email` (`email`),
  ADD UNIQUE KEY `uk_staff_no_hp` (`no_hp`),
  ADD KEY `fk_staff_cabang` (`id_cabang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cabang`
--
ALTER TABLE `cabang`
  MODIFY `id_cabang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dokumen_jamaah`
--
ALTER TABLE `dokumen_jamaah`
  MODIFY `id_dokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `id_hotel` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_keberangkatan`
--
ALTER TABLE `jadwal_keberangkatan`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `log_perubahan_paket`
--
ALTER TABLE `log_perubahan_paket`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maskapai`
--
ALTER TABLE `maskapai`
  MODIFY `id_maskapai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `muthawwif`
--
ALTER TABLE `muthawwif`
  MODIFY `id_muthawwif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `paket`
--
ALTER TABLE `paket`
  MODIFY `id_paket` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `perlengkapan_jamaah`
--
ALTER TABLE `perlengkapan_jamaah`
  MODIFY `id_perlengkapan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `staff_agen`
--
ALTER TABLE `staff_agen`
  MODIFY `id_staff` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokumen_jamaah`
--
ALTER TABLE `dokumen_jamaah`
  ADD CONSTRAINT `fk_dokumen_jamaah` FOREIGN KEY (`id_jamaah`) REFERENCES `jamaah` (`id_jamaah`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jadwal_keberangkatan`
--
ALTER TABLE `jadwal_keberangkatan`
  ADD CONSTRAINT `fk_jadwal_hotel_madinah` FOREIGN KEY (`id_hotel_madinah`) REFERENCES `hotel` (`id_hotel`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jadwal_hotel_makkah` FOREIGN KEY (`id_hotel_makkah`) REFERENCES `hotel` (`id_hotel`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jadwal_maskapai` FOREIGN KEY (`id_maskapai`) REFERENCES `maskapai` (`id_maskapai`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jadwal_muthawwif` FOREIGN KEY (`id_muthawwif`) REFERENCES `muthawwif` (`id_muthawwif`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jadwal_paket` FOREIGN KEY (`id_paket`) REFERENCES `paket` (`id_paket`) ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pendaftaran` FOREIGN KEY (`no_pendaftaran`) REFERENCES `pendaftaran` (`no_pendaftaran`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff_agen` (`id_staff`) ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `fk_pendaftaran_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_keberangkatan` (`id_jadwal`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pendaftaran_jamaah` FOREIGN KEY (`id_jamaah`) REFERENCES `jamaah` (`id_jamaah`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pendaftaran_staff` FOREIGN KEY (`id_staff`) REFERENCES `staff_agen` (`id_staff`) ON UPDATE CASCADE;

--
-- Constraints for table `perlengkapan_jamaah`
--
ALTER TABLE `perlengkapan_jamaah`
  ADD CONSTRAINT `fk_perlengkapan_pendaftaran` FOREIGN KEY (`no_pendaftaran`) REFERENCES `pendaftaran` (`no_pendaftaran`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `staff_agen`
--
ALTER TABLE `staff_agen`
  ADD CONSTRAINT `fk_staff_cabang` FOREIGN KEY (`id_cabang`) REFERENCES `cabang` (`id_cabang`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
