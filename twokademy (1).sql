-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 18, 2026 at 04:15 PM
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
-- Database: `twokademy`
--

-- --------------------------------------------------------

--
-- Table structure for table `binhluan`
--

CREATE TABLE `binhluan` (
  `id` int(11) NOT NULL,
  `id_tinTuc` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `noidung` text NOT NULL,
  `ngay_bl` datetime DEFAULT current_timestamp(),
  `phanhoi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `binhluan`
--

INSERT INTO `binhluan` (`id`, `id_tinTuc`, `user`, `noidung`, `ngay_bl`, `phanhoi`) VALUES
(3, 3, 'khangdo', 'hay quá', '2026-03-18 19:43:20', NULL),
(4, 3, 'khangadmin', 'hay quá', '2026-03-18 20:25:42', NULL),
(5, 3, 'test1', 'hay đó nghe', '2026-03-18 21:00:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cauhinh`
--

CREATE TABLE `cauhinh` (
  `id` int(11) NOT NULL,
  `bank_id` varchar(20) NOT NULL,
  `account_no` varchar(50) NOT NULL,
  `account_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cauhinh`
--

INSERT INTO `cauhinh` (`id`, `bank_id`, `account_no`, `account_name`) VALUES
(1, 'MB', '0941113233', 'DO DUY KHANG');

-- --------------------------------------------------------

--
-- Table structure for table `chitietdonhang`
--

CREATE TABLE `chitietdonhang` (
  `id` int(11) NOT NULL,
  `id_donHang` int(11) NOT NULL,
  `id_sanPham` int(11) NOT NULL,
  `soLuong` int(11) NOT NULL,
  `gia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chitiet_donhang`
--

CREATE TABLE `chitiet_donhang` (
  `id` int(11) NOT NULL,
  `donhang_id` int(11) DEFAULT NULL,
  `sanpham_id` int(11) DEFAULT NULL,
  `soluong` int(11) DEFAULT NULL,
  `gia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chitiet_donhang`
--

INSERT INTO `chitiet_donhang` (`id`, `donhang_id`, `sanpham_id`, `soluong`, `gia`) VALUES
(1, 2, 2, 2, 750000),
(2, 3, 5, 2, 800000),
(3, 3, 3, 1, 600000),
(4, 3, 2, 1, 750000),
(5, 4, 5, 1, 800000),
(6, 4, 3, 2, 600000),
(7, 4, 1, 1, 500000),
(8, 4, 4, 1, 450000),
(9, 5, 4, 2, 450000),
(10, 5, 2, 1, 750000),
(11, 5, 5, 1, 800000),
(12, 6, 5, 1, 800000),
(13, 6, 4, 1, 450000),
(14, 6, 3, 2, 600000),
(15, 6, 1, 1, 500000),
(16, 9, 1, 1, 500000),
(17, 9, 3, 2, 600000),
(18, 9, 5, 2, 800000),
(19, 10, 5, 1, 800000),
(20, 10, 1, 1, 500000),
(21, 11, 5, 1, 800000),
(22, 11, 3, 1, 600000),
(23, 13, 5, 9, 800000),
(24, 17, 4, 2, 450000),
(25, 17, 3, 1, 600000);

-- --------------------------------------------------------

--
-- Table structure for table `donhang`
--

CREATE TABLE `donhang` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `hoTen` varchar(100) NOT NULL,
  `sdt` varchar(20) NOT NULL,
  `diaChi` text NOT NULL,
  `maGiamGia` varchar(50) DEFAULT NULL,
  `tongtien` int(11) NOT NULL,
  `ngay` datetime DEFAULT current_timestamp(),
  `trangThai` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `loai`
--

CREATE TABLE `loai` (
  `id` int(11) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `thuTu` int(11) DEFAULT 0,
  `noiBat` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loai`
--

INSERT INTO `loai` (`id`, `ten`, `thuTu`, `noiBat`) VALUES
(1, 'Lập trình Web', 1, 1),
(2, 'Thiết kế Đồ họa', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `magiamgia`
--

CREATE TABLE `magiamgia` (
  `id` int(11) NOT NULL,
  `maCode` varchar(50) NOT NULL,
  `phanTramGiam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `magiamgia`
--

INSERT INTO `magiamgia` (`id`, `maCode`, `phanTramGiam`) VALUES
(1, 'TWOKADEMY', 10);

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

CREATE TABLE `sanpham` (
  `id` int(11) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `gia` int(11) NOT NULL,
  `hinh` varchar(255) DEFAULT NULL,
  `moTa` text DEFAULT NULL,
  `loai` int(11) NOT NULL,
  `noiBat` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`id`, `ten`, `gia`, `hinh`, `moTa`, `loai`, `noiBat`) VALUES
(1, 'Khóa học HTML CSS từ số 0', 500000, 'uploads/1773820995_photo-1542831371-29b0f74f9713.jpg', 'Học HTML CSS cơ bản đến nâng cao.', 1, 0),
(2, 'Khóa học JavaScript chuyên sâu', 750000, 'uploads/1773820962_photo-1579468118864-1b9ea3c0db4a.jpg', 'Làm chủ JS, thao tác DOM, API.', 1, 0),
(3, 'Thiết kế UI/UX với Figma', 600000, 'uploads/1773820940_photo-1611162616305-c69b3fa7fbe0.jpg', 'Thiết kế giao diện chuẩn quốc tế.', 2, 0),
(4, 'Thực chiến Photoshop CC', 450000, 'uploads/1773820915_photo-1626785774573-4b799315345d.jpg', 'Chỉnh sửa ảnh, thiết kế banner.', 2, 0),
(5, 'Quản trị cơ sở dữ liệu', 800000, 'uploads/1773820863_photo-1555066931-4365d14bab8c.jpg', 'Thiết kế lược đồ, truy vấn SQL.', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `taikhoan`
--

CREATE TABLE `taikhoan` (
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `quyen` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taikhoan`
--

INSERT INTO `taikhoan` (`user`, `pass`, `quyen`) VALUES
('admin', '123456', 1),
('khang', '123456', 0),
('khangadmin', '$2y$10$7.pLfICpJXlS74jOceZ0HO2gr4QqnLbiIMms7sus8oyY/AwfYXr3W', 1),
('khangdo', '$2y$10$SSQUCP0XUUfh5Ze9uA6szusdqyJjes00tzsm5mx15tN6R4/i8xtiy', 0),
('khangne', '123456a', 0),
('khoa', '123456', 0),
('Khoa1', '$2y$10$IURzvaj5mQpzDVoxR.ephuYSd..mi7F6AQ7RXUcEWUCVf9VSasqyK', 1),
('khoa123', '123456', 0),
('khoakhoa', '$2y$10$3labuvDS5KI0eBnw3SIohOORM8fU7f5a8TwaoEOIWak3/PapkNPrq', 0),
('test1', '$2y$10$.MY1P7Cex/TIBSU5Tqgb4.iZA.9WF/q5ht5Lzi97..M0pHA8/lkKS', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tintuc`
--

CREATE TABLE `tintuc` (
  `id` int(11) NOT NULL,
  `tieuDe` varchar(255) NOT NULL,
  `NoiDung` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tintuc`
--

INSERT INTO `tintuc` (`id`, `tieuDe`, `NoiDung`) VALUES
(1, 'Khai giảng lớp Lập trình Web tháng 4/2026', 'Nội dung chi tiết về lịch khai giảng khóa HTML, CSS, JS...'),
(2, 'Cập nhật lộ trình học Figma mới nhất', 'Figma vừa có bản cập nhật, trung tâm đã điều chỉnh giáo trình...'),
(3, 'Ưu đãi 30% cho học sinh - sinh viên', 'Chương trình giảm giá đặc biệt khi đăng ký nhóm 3 người...');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `binhluan`
--
ALTER TABLE `binhluan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cauhinh`
--
ALTER TABLE `cauhinh`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chitiet_donhang`
--
ALTER TABLE `chitiet_donhang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donhang`
--
ALTER TABLE `donhang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loai`
--
ALTER TABLE `loai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `magiamgia`
--
ALTER TABLE `magiamgia`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `maCode` (`maCode`);

--
-- Indexes for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loai` (`loai`);

--
-- Indexes for table `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`user`);

--
-- Indexes for table `tintuc`
--
ALTER TABLE `tintuc`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `binhluan`
--
ALTER TABLE `binhluan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cauhinh`
--
ALTER TABLE `cauhinh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chitietdonhang`
--
ALTER TABLE `chitietdonhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `chitiet_donhang`
--
ALTER TABLE `chitiet_donhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `donhang`
--
ALTER TABLE `donhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `loai`
--
ALTER TABLE `loai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `magiamgia`
--
ALTER TABLE `magiamgia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sanpham`
--
ALTER TABLE `sanpham`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tintuc`
--
ALTER TABLE `tintuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `sanpham_ibfk_1` FOREIGN KEY (`loai`) REFERENCES `loai` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
