-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 16, 2025 lúc 09:06 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `tangvanhai_sachonline`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdathang`
--

CREATE TABLE `chitietdathang` (
  `MaDonHang` int(11) NOT NULL,
  `MaSach` int(11) NOT NULL,
  `SoLuong` int(11) NOT NULL,
  `DonGia` decimal(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chude`
--

CREATE TABLE `chude` (
  `MaCD` int(20) NOT NULL,
  `TenChuDe` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chude`
--

INSERT INTO `chude` (`MaCD`, `TenChuDe`) VALUES
(1, 'Khoa học máy tính'),
(2, 'Thuật toán & Lý thuyết'),
(3, 'Trí tuệ nhân tạo'),
(4, 'Lê Văn Sơn');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dondathang`
--

CREATE TABLE `dondathang` (
  `MaDonHang` int(11) NOT NULL,
  `DaThanhToan` tinyint(4) NOT NULL DEFAULT 0,
  `TinhTrangGiaoHang` tinyint(4) NOT NULL DEFAULT 1,
  `NgayDat` datetime NOT NULL,
  `NgayGiao` datetime NOT NULL,
  `MaKH` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dondathang`
--

INSERT INTO `dondathang` (`MaDonHang`, `DaThanhToan`, `TinhTrangGiaoHang`, `NgayDat`, `NgayGiao`, `MaKH`) VALUES
(1, 1, 1, '2025-12-01 10:00:00', '2025-12-03 15:00:00', 1),
(2, 0, 0, '2025-12-02 11:30:00', '2025-12-05 14:00:00', 2),
(3, 1, 1, '2025-12-01 10:00:00', '2025-12-03 15:00:00', 1),
(4, 0, 0, '2025-12-02 11:30:00', '2025-12-05 14:00:00', 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKH` int(11) NOT NULL,
  `HoTen` varchar(50) NOT NULL,
  `TaiKhoan` varchar(15) NOT NULL,
  `MatKhau` varchar(15) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `DiaChi` varchar(50) DEFAULT NULL,
  `DienThoai` varchar(10) DEFAULT NULL,
  `NgaySinh` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`MaKH`, `HoTen`, `TaiKhoan`, `MatKhau`, `Email`, `DiaChi`, `DienThoai`, `NgaySinh`) VALUES
(1, 'LeVanSon', 'levanson', '123456', 'a@gmail.com', 'Hà Nội', '0981122334', '1990-05-10 00:00:00'),
(2, 'Trần Thị B', 'ttb', 'abcdef', 'b@gmail.com', 'TP.HCM', '0977654321', '1992-08-20 00:00:00'),
(3, '', 'levanson0504', '$2y$10$tbtzcd.y', 'vanson@gmail.com', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhaxuatban`
--

CREATE TABLE `nhaxuatban` (
  `MaNXB` int(11) NOT NULL,
  `TenNXB` varchar(100) NOT NULL,
  `DiaChi` varchar(150) DEFAULT NULL,
  `DienThoai` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhaxuatban`
--

INSERT INTO `nhaxuatban` (`MaNXB`, `TenNXB`, `DiaChi`, `DienThoai`) VALUES
(1, 'Nhà Xuất Bản CNTT', 'TP.HCM', '0123456789'),
(2, 'Springer', 'USA', '0000000000'),
(3, 'Tech Books', 'USA', '1111111111');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sach`
--

CREATE TABLE `sach` (
  `MaSach` int(11) NOT NULL,
  `TenSach` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `AnhBia` varchar(50) DEFAULT NULL,
  `NgayCapNhat` datetime DEFAULT NULL,
  `SoLuongBan` int(11) DEFAULT NULL CHECK (`SoLuongBan` > 0),
  `GiaBan` decimal(9,2) DEFAULT NULL CHECK (`GiaBan` >= 0),
  `MaCD` int(11) DEFAULT NULL,
  `MaNXB` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sach`
--

INSERT INTO `sach` (`MaSach`, `TenSach`, `MoTa`, `AnhBia`, `NgayCapNhat`, `SoLuongBan`, `GiaBan`, `MaCD`, `MaNXB`) VALUES
(1, 'Lê Văn Sơn', '...\n', 'pika.jpg', '2025-12-02 15:09:00', 50, 45000.00, 2, 1),
(2, 'Computer Science with Python ', 'Cuốn sách này được thiết kế dành cho học sinh trung học hoặc người mới bắt đầu học tin học. Nội dung tập trung vào các khái niệm cơ bản của khoa học máy tính cùng với lập trình Python. Sách hướng dẫn từng bước từ kiến thức nhập môn đến các chủ đề như biến, điều kiện, vòng lặp, hàm, cấu trúc dữ liệu cơ bản và lập trình hướng đối tượng. Thường được dùng làm giáo trình học chính thức trong trường. ', '2.jpg', '2025-12-02 15:09:00', 30, 55000.00, 1, 1),
(3, 'Essential Computer Science ', 'Cuốn sách giới thiệu những nền tảng cốt lõi của khoa học máy tính như thuật toán, cấu trúc dữ liệu, hệ thống, xử lý song song và tư duy lập trình. Phù hợp cho sinh viên IT hoặc lập trình viên muốn nắm vững kiến thức cơ bản.\r\n', '3.jpg', '2025-12-02 15:09:00', 35, 180000.00, 1, 2),
(4, 'Texts in Computer Science', 'Series sách học thuật nổi tiếng của Springer bao gồm nhiều chủ đề chuyên sâu như lý thuyết tính toán, thuật toán, cơ sở dữ liệu, bảo mật và tối ưu hóa. Mức độ nâng cao, dành cho sinh viên đại học – cao học.', '4.jpg', '2025-12-03 00:00:00', 20, 250000.00, 2, 3),
(5, 'What Are ChatGPT and Its Friends?', 'Cuốn sách giải thích cách hoạt động của mô hình ngôn ngữ lớn (LLM), lịch sử phát triển, ứng dụng, rủi ro và tác động của AI đến đời sống và công việc. Phù hợp cho người muốn hiểu rõ về ChatGPT và công nghệ AI hiện đại.', '5.jpg', '2025-12-03 00:00:00', 40, 150000.00, 3, 2),
(6, 'Python Mastery', 'Sách dành cho người học Python nâng cao, hướng dẫn viết code sạch, tối ưu hiệu năng, sử dụng design patterns, xử lý lỗi và áp dụng Python trong các ứng dụng thực tế.', '6.jpg', '2025-12-03 00:00:00', 60, 160000.00, 1, 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `slider`
--

CREATE TABLE `slider` (
  `MaSlider` int(11) NOT NULL,
  `TieuDe` varchar(200) DEFAULT NULL,
  `MoTa` text DEFAULT NULL,
  `HinhAnh` varchar(100) NOT NULL,
  `ThuTu` int(11) DEFAULT 0,
  `TrangThai` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `slider`
--

INSERT INTO `slider` (`MaSlider`, `TieuDe`, `MoTa`, `HinhAnh`, `ThuTu`, `TrangThai`) VALUES
(1, 'Sách Công Nghệ Thông Tin', 'Khám phá thế giới công nghệ với những cuốn sách hay nhất', 'Images/Slider/pika.jpg', 1, 1),
(2, 'Sách Lập Trình', 'Nâng cao kỹ năng lập trình của bạn', 'Images/Slider/1.jpg', 2, 1),
(3, 'Sách Trí Tuệ Nhân Tạo', 'Tìm hiểu về AI và Machine Learning', 'Images/Slider/Hoccachhoclai.jpg', 3, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tacgia`
--

CREATE TABLE `tacgia` (
  `MaTG` int(11) NOT NULL,
  `TenTG` varchar(50) NOT NULL,
  `DiaChi` varchar(100) DEFAULT NULL,
  `TieuSu` text DEFAULT NULL,
  `DienThoai` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tacgia`
--

INSERT INTO `tacgia` (`MaTG`, `TenTG`, `DiaChi`, `TieuSu`, `DienThoai`) VALUES
(1, 'Tô Hoài', 'Hà Nội', 'Nhà văn Việt Nam nổi tiếng', '0912345678'),
(2, 'Lev Tolstoy', 'Nga', 'Nhà văn Nga kinh điển', '0987654321');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vietsach`
--

CREATE TABLE `vietsach` (
  `MaTG` int(11) DEFAULT NULL,
  `MaSach` int(11) DEFAULT NULL,
  `VaiTro` varchar(30) DEFAULT NULL,
  `ViTri` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vietsach`
--

INSERT INTO `vietsach` (`MaTG`, `MaSach`, `VaiTro`, `ViTri`) VALUES
(1, 1, 'Tác giả chính', 'Chính'),
(2, 2, 'Tác giả chính', 'Chính');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chitietdathang`
--
ALTER TABLE `chitietdathang`
  ADD PRIMARY KEY (`MaDonHang`,`MaSach`),
  ADD KEY `fk_ctdh_sach` (`MaSach`);

--
-- Chỉ mục cho bảng `chude`
--
ALTER TABLE `chude`
  ADD PRIMARY KEY (`MaCD`);

--
-- Chỉ mục cho bảng `dondathang`
--
ALTER TABLE `dondathang`
  ADD PRIMARY KEY (`MaDonHang`),
  ADD KEY `fk_ddh_kh` (`MaKH`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKH`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `TaiKhoan` (`TaiKhoan`);

--
-- Chỉ mục cho bảng `nhaxuatban`
--
ALTER TABLE `nhaxuatban`
  ADD PRIMARY KEY (`MaNXB`);

--
-- Chỉ mục cho bảng `sach`
--
ALTER TABLE `sach`
  ADD PRIMARY KEY (`MaSach`),
  ADD KEY `fk_s_mnxb` (`MaNXB`),
  ADD KEY `fk_s_mcd` (`MaCD`);

--
-- Chỉ mục cho bảng `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`MaSlider`);

--
-- Chỉ mục cho bảng `tacgia`
--
ALTER TABLE `tacgia`
  ADD PRIMARY KEY (`MaTG`);

--
-- Chỉ mục cho bảng `vietsach`
--
ALTER TABLE `vietsach`
  ADD KEY `fk_vs_mtg` (`MaTG`),
  ADD KEY `fk_vs_ms` (`MaSach`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chude`
--
ALTER TABLE `chude`
  MODIFY `MaCD` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `dondathang`
--
ALTER TABLE `dondathang`
  MODIFY `MaDonHang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKH` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `nhaxuatban`
--
ALTER TABLE `nhaxuatban`
  MODIFY `MaNXB` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `sach`
--
ALTER TABLE `sach`
  MODIFY `MaSach` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `slider`
--
ALTER TABLE `slider`
  MODIFY `MaSlider` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `tacgia`
--
ALTER TABLE `tacgia`
  MODIFY `MaTG` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chitietdathang`
--
ALTER TABLE `chitietdathang`
  ADD CONSTRAINT `fk_ctdh_dh` FOREIGN KEY (`MaDonHang`) REFERENCES `dondathang` (`MaDonHang`),
  ADD CONSTRAINT `fk_ctdh_sach` FOREIGN KEY (`MaSach`) REFERENCES `sach` (`MaSach`);

--
-- Các ràng buộc cho bảng `dondathang`
--
ALTER TABLE `dondathang`
  ADD CONSTRAINT `fk_ddh_kh` FOREIGN KEY (`MaKH`) REFERENCES `khachhang` (`MaKH`);

--
-- Các ràng buộc cho bảng `sach`
--
ALTER TABLE `sach`
  ADD CONSTRAINT `fk_s_mcd` FOREIGN KEY (`MaCD`) REFERENCES `chude` (`MaCD`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_s_mnxb` FOREIGN KEY (`MaNXB`) REFERENCES `nhaxuatban` (`MaNXB`),
  ADD CONSTRAINT `sach_ibfk_1` FOREIGN KEY (`MaCD`) REFERENCES `chude` (`MaCD`),
  ADD CONSTRAINT `sach_ibfk_2` FOREIGN KEY (`MaNXB`) REFERENCES `nhaxuatban` (`MaNXB`);

--
-- Các ràng buộc cho bảng `vietsach`
--
ALTER TABLE `vietsach`
  ADD CONSTRAINT `fk_vs_ms` FOREIGN KEY (`MaSach`) REFERENCES `sach` (`MaSach`),
  ADD CONSTRAINT `fk_vs_mtg` FOREIGN KEY (`MaTG`) REFERENCES `tacgia` (`MaTG`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
