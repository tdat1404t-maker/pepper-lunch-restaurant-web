-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 25, 2026 lúc 09:38 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `pepper`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ban_an`
--

CREATE TABLE `ban_an` (
  `id` int(11) NOT NULL,
  `ten_ban` varchar(50) NOT NULL,
  `so_cho` int(11) NOT NULL DEFAULT 4,
  `trang_thai` tinyint(4) DEFAULT 0 COMMENT '0: Trống, 1: Đang có khách, 2: Đã đặt'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ban_an`
--

INSERT INTO `ban_an` (`id`, `ten_ban`, `so_cho`, `trang_thai`) VALUES
(5, 'Bàn 1', 2, 0),
(7, 'Bàn 2', 2, 0),
(10, 'Bàn 3', 2, 0),
(11, 'Bàn 4', 2, 0),
(14, 'Bàn 5', 4, 0),
(15, 'Bàn 6', 4, 0),
(16, 'Bàn 9', 6, 0),
(17, 'Bàn 10', 6, 0),
(18, 'Bàn 11', 8, 0),
(19, 'Bàn 12', 8, 0),
(20, 'Bàn 13', 10, 0),
(21, 'Bàn 14', 10, 0),
(22, 'Bàn 7', 4, 0),
(23, 'Bàn 8', 4, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cai_dat`
--

CREATE TABLE `cai_dat` (
  `id` int(11) NOT NULL,
  `ten_nha_hang` varchar(100) DEFAULT NULL,
  `banner_trang_chu` varchar(255) DEFAULT NULL,
  `sdt_hotline` varchar(20) DEFAULT NULL,
  `dia_chi` text DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `gio_mo_cua` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cai_dat`
--

INSERT INTO `cai_dat` (`id`, `ten_nha_hang`, `banner_trang_chu`, `sdt_hotline`, `dia_chi`, `email`, `gio_mo_cua`) VALUES
(1, 'Pepper Lunch', 'hero_banner_1778204787_don-songkran-thu-vi-tomyum-cuc-chat-tai-pepper-lunch-202603050828.png', '0328 743 692', '67 Lê Lợi, Q1, TP.HCM', 'cskh@pepper.vn', '10:00 - 22:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hang`
--

CREATE TABLE `chi_tiet_don_hang` (
  `id` int(11) NOT NULL,
  `don_hang_id` int(11) NOT NULL,
  `mon_an_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `gia_ban` int(11) NOT NULL,
  `thanh_tien` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_don_hang`
--

INSERT INTO `chi_tiet_don_hang` (`id`, `don_hang_id`, `mon_an_id`, `so_luong`, `gia_ban`, `thanh_tien`) VALUES
(1, 3, 10, 1, 123457, 123457),
(2, 3, 3, 1, 75000, 75000),
(3, 3, 2, 1, 55000, 55000),
(4, 3, 1, 1, 65000, 65000),
(5, 4, 10, 2, 123457, 246914),
(6, 5, 11, 1, 129000, 129000),
(7, 6, 11, 1, 129000, 129000),
(8, 7, 11, 1, 129000, 129000),
(9, 8, 11, 2, 129000, 258000),
(10, 9, 11, 2, 129000, 258000),
(11, 9, 12, 1, 189000, 189000),
(12, 10, 11, 2, 129000, 258000),
(13, 10, 12, 1, 189000, 189000),
(14, 11, 11, 1, 129000, 129000),
(15, 11, 12, 2, 189000, 378000),
(16, 12, 11, 2, 129000, 258000),
(17, 13, 11, 3, 129000, 387000),
(18, 14, 11, 2, 129000, 258000),
(19, 14, 12, 1, 189000, 189000),
(20, 15, 11, 2, 129000, 258000),
(21, 15, 12, 1, 189000, 189000),
(22, 16, 11, 1, 129000, 129000),
(23, 17, 11, 1, 129000, 129000),
(24, 18, 11, 1, 129000, 129000),
(25, 19, 11, 10, 129000, 1290000),
(26, 19, 12, 2, 189000, 378000),
(27, 20, 11, 1, 129000, 129000),
(28, 21, 11, 1, 129000, 129000),
(29, 21, 14, 1, 25000, 25000),
(30, 21, 13, 1, 22000, 22000),
(31, 22, 11, 2, 129000, 258000),
(32, 22, 12, 1, 189000, 189000),
(33, 22, 14, 1, 25000, 25000),
(34, 22, 15, 1, 49000, 49000),
(35, 22, 13, 1, 22000, 22000),
(36, 23, 11, 1, 129000, 129000),
(37, 24, 11, 1, 109000, 109000),
(38, 25, 11, 2, 109000, 218000),
(39, 26, 16, 1, 189000, 189000),
(40, 27, 11, 1, 129000, 129000),
(41, 28, 11, 1, 129000, 129000),
(42, 29, 11, 1, 129000, 129000),
(43, 30, 11, 1, 129000, 129000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc`
--

CREATE TABLE `danh_muc` (
  `id` int(11) NOT NULL,
  `ten_danh_muc` varchar(255) NOT NULL,
  `nhom_chinh` varchar(50) NOT NULL,
  `nhom_menu` tinyint(1) NOT NULL DEFAULT 1,
  `hinh_anh` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc`
--

INSERT INTO `danh_muc` (`id`, `ten_danh_muc`, `nhom_chinh`, `nhom_menu`, `hinh_anh`) VALUES
(1, 'Premium Steak', '1. MÓN CHÍNH', 1, NULL),
(2, 'Pepper Rice', '1. MÓN CHÍNH', 1, NULL),
(3, 'Japanese Classics', '1. MÓN CHÍNH', 1, NULL),
(4, 'Teppan Pasta', '1. MÓN CHÍNH', 1, NULL),
(5, 'Cheesy Omelette', '1. MÓN CHÍNH', 1, NULL),
(6, 'Sizzling Curry Rice', '1. MÓN CHÍNH', 1, NULL),
(7, 'Combo Specials', '1. MÓN CHÍNH', 1, NULL),
(8, 'Các Món Phụ', '2. MÓN PHỤ', 1, NULL),
(9, 'Nước Uống & Tráng Miệng', '3. NƯỚC UỐNG', 1, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

CREATE TABLE `don_hang` (
  `id` int(11) NOT NULL,
  `ma_don_hang` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ten_khach_hang` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `dia_chi` text DEFAULT NULL,
  `tong_tien` int(11) NOT NULL DEFAULT 0,
  `phuong_thuc_thanh_toan` enum('tien_mat','chuyen_khoan','momo') DEFAULT 'tien_mat',
  `trang_thai` enum('cho_xac_nhan','dang_chuan_bi','dang_giao','hoan_thanh','da_huy') DEFAULT 'cho_xac_nhan',
  `ghi_chu` text DEFAULT NULL,
  `ngay_dat` timestamp NOT NULL DEFAULT current_timestamp(),
  `tai_khoan_id` int(11) DEFAULT 0,
  `giam_gia_vip` int(11) DEFAULT 0,
  `giam_gia_voucher` int(11) DEFAULT 0,
  `so_sao` int(1) DEFAULT NULL,
  `binh_luan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang`
--

INSERT INTO `don_hang` (`id`, `ma_don_hang`, `user_id`, `ten_khach_hang`, `so_dien_thoai`, `dia_chi`, `tong_tien`, `phuong_thuc_thanh_toan`, `trang_thai`, `ghi_chu`, `ngay_dat`, `tai_khoan_id`, `giam_gia_vip`, `giam_gia_voucher`, `so_sao`, `binh_luan`) VALUES
(1, 'DH-001', NULL, 'Nguyễn Văn A', '0901234567', NULL, 450000, 'tien_mat', 'hoan_thanh', NULL, '2026-04-16 05:47:02', 0, 0, 0, NULL, NULL),
(2, 'DH-002', NULL, 'Trần Thị B', '0987654321', NULL, 120000, 'tien_mat', 'hoan_thanh', NULL, '2026-04-16 05:47:02', 0, 0, 0, NULL, NULL),
(3, 'DH-177633427411', NULL, 'NguyenTrongDat', '0915735529', NULL, 318457, 'tien_mat', 'hoan_thanh', '[Vị trí: Bàn 1] không hành không tiêu', '2026-04-16 10:11:14', 0, 0, 0, NULL, NULL),
(4, 'DH-177635583751', NULL, 'NguyenTrongDat', '0915735529', NULL, 246914, 'tien_mat', 'hoan_thanh', '[Vị trí: Khách mua mang về] ', '2026-04-16 16:10:37', 0, 0, 0, NULL, NULL),
(5, 'DH-177661953444', NULL, 'NguyenTrongDat', '0915735529', NULL, 129000, 'chuyen_khoan', 'hoan_thanh', '[MUA MANG VỀ] tôi không ăn tiêu', '2026-04-19 17:25:34', 0, 0, 0, NULL, NULL),
(6, 'DH-177662132588', NULL, 'NguyenTrongDat', '0915735529', NULL, 129000, 'chuyen_khoan', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-19 17:55:25', 0, 0, 0, NULL, NULL),
(7, 'DH-177662332519', NULL, 'Anh Đạt', '0912345677', NULL, 129000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 10] ', '2026-04-19 18:28:45', 0, 0, 0, NULL, NULL),
(8, 'DH-177662453185', NULL, 'Anh Đạt', '0912345677', NULL, 258000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 4] Không hành', '2026-04-19 18:48:51', 0, 0, 0, NULL, NULL),
(9, 'DH-177662822569', NULL, 'hehe', '0123456789', NULL, 447000, 'chuyen_khoan', 'da_huy', '[ĂN TẠI QUÁN - Bàn 5] ', '2026-04-19 19:50:25', 0, 0, 0, NULL, NULL),
(10, 'DH-177667233977', NULL, 'Anh Đạt', '0912345677', NULL, 447000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 8] khong cay k hanh', '2026-04-20 08:05:39', 0, 0, 0, NULL, NULL),
(11, 'DH-177667531591', NULL, 'Anh Đạt', '0912345677', NULL, 507000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - ] ', '2026-04-20 08:55:15', 0, 0, 0, NULL, NULL),
(12, 'DH-177667615657', NULL, 'Anh Đạt', '0912345677', NULL, 258000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - ] ', '2026-04-20 09:09:16', 0, 0, 0, NULL, NULL),
(13, 'DH-177667672468', NULL, 'Anh Đạt', '0912345677', NULL, 387000, 'tien_mat', 'hoan_thanh', '[ĂN TẠI QUÁN - ] ', '2026-04-20 09:18:44', 0, 0, 0, NULL, NULL),
(14, 'DH-177667717223', NULL, 'Anh Đạt', '0912345677', NULL, 447000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - ] ', '2026-04-20 09:26:12', 0, 0, 0, NULL, NULL),
(15, 'DH-177678645033', NULL, 'Anh Đạt', '0912345677', NULL, 447000, 'chuyen_khoan', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 5] ', '2026-04-21 15:47:30', 0, 0, 0, NULL, NULL),
(16, 'DH-177699373330', NULL, 'hehe', '012346789', NULL, 129000, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-24 01:22:13', 0, 0, 0, NULL, NULL),
(17, 'DH-177705607547', NULL, 'Nguyễn Trọng Đạt', '0912345677', NULL, 79000, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-24 18:41:15', 0, 0, 0, NULL, NULL),
(18, 'DH-177705814954', NULL, 'Nguyễn Trọng Đạt', '0912345677', NULL, 116100, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-24 19:15:49', 3, 0, 0, NULL, NULL),
(19, 'DH-177706171937', NULL, 'Anh Đạt', '0912345677', NULL, 1501200, 'tien_mat', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 9] ', '2026-04-24 20:15:19', 5, 0, 0, NULL, NULL),
(20, 'DH-177727320577', NULL, 'Nguyễn Trọng Đạt', '0328743692', NULL, 104490, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-27 07:00:05', 3, 0, 0, NULL, NULL),
(21, 'DH-177727374039', NULL, 'Nguyễn Trọng Đạt', '0912345677', NULL, 108400, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-27 07:09:00', 3, 17600, 50000, NULL, NULL),
(22, 'DH-177731987658', NULL, 'Nguyễn Trọng Đạt', '0123456789', NULL, 488700, 'tien_mat', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 7] ', '2026-04-27 19:57:56', 3, 54300, 0, 5, 'Tôi thích kem ở dây\r\n'),
(23, 'DH-177745000279', NULL, 'Boss Đạt', '0123456789', NULL, 129000, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-04-29 08:06:42', 1, 0, 0, NULL, NULL),
(24, 'DH-177779062663', NULL, 'Boss Đạt', '0123456789', NULL, 109000, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-05-03 06:43:46', 1, 0, 0, NULL, NULL),
(25, 'DH-177779523841', NULL, 'Nguyễn Trọng Đạt', '0912345677', NULL, 196200, 'tien_mat', 'hoan_thanh', '[MUA MANG VỀ] ', '2026-05-03 08:00:38', 3, 21800, 0, 5, 'Ngon, rất vừa vị của tôi'),
(26, 'DH-177779614693', NULL, 'Nguyễn Trọng Đạt', '0915735529', NULL, 170100, 'tien_mat', 'cho_xac_nhan', '[MUA MANG VỀ]  | [QUÀ VOUCHER: SALAD TƯƠI]', '2026-05-03 08:15:46', 3, 18900, 0, NULL, NULL),
(27, 'DH-177779667854', NULL, 'Nguyễn Trọng Đạt', '0912345677', NULL, 116100, 'tien_mat', 'cho_xac_nhan', '[MUA MANG VỀ] ', '2026-05-03 08:24:38', 3, 12900, 0, NULL, NULL),
(28, 'DH-177908885949', NULL, 'Nguyễn Trọng Đạt', '0912345677', NULL, 116100, 'tien_mat', 'cho_xac_nhan', '[MUA MANG VỀ] ', '2026-05-18 07:20:59', 3, 12900, 0, NULL, NULL),
(29, 'DH-177908900325', NULL, 'Boss Đạt', '0912345677', NULL, 116100, 'tien_mat', 'cho_xac_nhan', '[MUA MANG VỀ] ', '2026-05-18 07:23:23', 1, 0, 12900, NULL, NULL),
(30, 'DH-177909004694', NULL, 'Boss Đạt', '0912345677', NULL, 122550, 'tien_mat', 'hoan_thanh', '[ĂN TẠI QUÁN - Bàn 7] ', '2026-05-18 07:40:46', 1, 0, 6450, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `flash_sales`
--

CREATE TABLE `flash_sales` (
  `id` int(11) NOT NULL,
  `mon_an_id` int(11) NOT NULL,
  `gia_sale` int(11) NOT NULL,
  `thoi_gian_bat_dau` datetime NOT NULL,
  `thoi_gian_ket_thuc` datetime NOT NULL,
  `trang_thai` int(1) NOT NULL DEFAULT 1,
  `da_ban` int(11) DEFAULT 0,
  `so_luong_gioi_han` int(11) DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `flash_sales`
--

INSERT INTO `flash_sales` (`id`, `mon_an_id`, `gia_sale`, `thoi_gian_bat_dau`, `thoi_gian_ket_thuc`, `trang_thai`, `da_ban`, `so_luong_gioi_han`) VALUES
(2, 16, 159000, '2026-04-29 14:52:00', '2026-04-30 14:52:00', 1, 0, 5),
(3, 11, 109000, '2026-05-01 12:50:00', '2026-05-02 12:50:00', 1, 0, 5),
(4, 11, 109000, '2026-05-03 13:42:00', '2026-05-05 13:42:00', 1, 0, 5),
(5, 15, 29000, '2026-05-18 16:21:00', '2026-05-19 16:21:00', 1, 0, 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ma_khuyen_mai`
--

CREATE TABLE `ma_khuyen_mai` (
  `id` int(11) NOT NULL,
  `tai_khoan_id` int(11) DEFAULT NULL,
  `ma_code` varchar(20) DEFAULT NULL,
  `gia_tri` int(11) DEFAULT NULL,
  `mo_ta` varchar(255) DEFAULT NULL,
  `ngay_het_han` date DEFAULT NULL,
  `trang_thai` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ma_khuyen_mai`
--

INSERT INTO `ma_khuyen_mai` (`id`, `tai_khoan_id`, `ma_code`, `gia_tri`, `mo_ta`, `ngay_het_han`, `trang_thai`) VALUES
(1, 3, 'CHAO50K', 50000, 'Voucher chào mừng đăng ký Email', '2026-05-24', 1),
(2, 1, 'VQ-E3F11', 10, 'Trúng Vòng Quay: GIẢM 10%', '2026-05-01', 0),
(6, 5, 'VQ-D6506', 0, 'Trúng Vòng Quay: SALAD TƯƠI', '2026-05-24', 0),
(7, 5, 'VQ-DBB16', 0, 'Trúng Vòng Quay: SALAD TƯƠI', '2026-05-24', 0),
(8, 5, 'VQ-B194B', 5, 'Trúng Vòng Quay: GIẢM 5%', '2026-05-24', 0),
(9, 5, 'VQ-E07A2', 10, 'Trúng Vòng Quay: GIẢM 10%', '2026-05-24', 1),
(10, 3, 'VQ-33FDE', 10, 'Trúng Vòng Quay: GIẢM 10%', '2026-05-27', 1),
(11, 3, 'VQ-901A2', 50000, 'Trúng Vòng Quay: GIẢM 50K', '2026-05-27', 1),
(12, 2, 'VQ-9671E', 10, 'Trúng Vòng Quay: GIẢM 10%', '2026-05-29', 0),
(13, 3, 'VQ-3429E', 0, 'Trúng Vòng Quay: SALAD TƯƠI', '2026-06-02', 1),
(14, 1, 'VQ-ED160', 5, 'Trúng Vòng Quay: GIẢM 5%', '2026-06-10', 0),
(15, 1, 'VQ-C06D8', 10, 'Trúng Vòng Quay: GIẢM 10%', '2026-06-10', 1),
(16, 1, 'VQ-F7193', 0, 'Trúng Vòng Quay: SALAD TƯƠI', '2026-06-17', 0),
(17, 1, 'VQ-415F8', 0, 'Trúng Vòng Quay: SALAD TƯƠI', '2026-06-17', 0),
(18, 1, 'VQ-C7D15', 5, 'Trúng Vòng Quay: GIẢM 5%', '2026-06-17', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mon_an`
--

CREATE TABLE `mon_an` (
  `id` int(11) NOT NULL,
  `id_danh_muc` int(11) NOT NULL DEFAULT 1,
  `ten_mon` varchar(255) NOT NULL,
  `gia` int(11) NOT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mon_an`
--

INSERT INTO `mon_an` (`id`, `id_danh_muc`, `ten_mon`, `gia`, `hinh_anh`, `trang_thai`) VALUES
(11, 2, 'Cơm bò ', 129000, '1776453653_jumbo-beef-pepper-rice-202208222118_thumb.png', 1),
(13, 9, 'Pessi', 22000, '1777059718_pepsi-202302121612_thumb.png', 1),
(14, 8, 'Salad', 25000, '1777059781_salad-202302130749_thumb.png', 1),
(15, 9, 'Kem', 49000, '1777275003_sua_kem.jpg', 1),
(16, 4, 'Mì Bò', 189000, '1777449096_mi-y-bo-aglio-olio-202302111735_thumb.png', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_dat_ban`
--

CREATE TABLE `phieu_dat_ban` (
  `id` int(11) NOT NULL,
  `tai_khoan_id` int(11) DEFAULT NULL,
  `ten_khach` varchar(100) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `ngay_den` date DEFAULT NULL,
  `gio_den` time DEFAULT NULL,
  `so_nguoi` int(11) DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','tu_choi','hoan_thanh') DEFAULT 'cho_duyet',
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_dat_ban`
--

INSERT INTO `phieu_dat_ban` (`id`, `tai_khoan_id`, `ten_khach`, `sdt`, `ngay_den`, `gio_den`, `so_nguoi`, `ghi_chu`, `trang_thai`, `ngay_tao`) VALUES
(1, 3, 'Nguyễn Trọng Đạt', '0123456789', '2026-05-04', '15:00:00', 4, '\n[Quán đã xếp: Bàn 5]', 'hoan_thanh', '2026-05-04 07:42:24'),
(2, 3, 'Nguyễn Trọng Đạt', '0123456789', '2026-05-08', '08:45:00', 2, 'tôi deco bàn trang trí sinh nhật\n[Quán đã xếp: Bàn 2]', 'hoan_thanh', '2026-05-08 01:22:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `role` enum('admin','manager','leader','staff','user') NOT NULL DEFAULT 'user',
  `tong_diem` int(11) NOT NULL DEFAULT 0,
  `hang_thanh_vien` varchar(50) NOT NULL DEFAULT 'Đồng',
  `status` enum('active','banned') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoan`
--

INSERT INTO `tai_khoan` (`id`, `username`, `password`, `ho_ten`, `role`, `tong_diem`, `hang_thanh_vien`, `status`) VALUES
(1, 'admin', '123456', 'Boss Đạt', 'admin', 3, 'Đồng', 'active'),
(2, 'khachhang', '123456', 'Khách VIP', 'user', 0, 'Đồng', 'active'),
(3, 'dat', '123456', 'Nguyễn Trọng Đạt', 'user', 43, 'Vàng', 'active'),
(4, 'datt2', '123456', 'Trọng Đạt', 'user', 101, 'Kim Cương', 'active'),
(5, 'datt3', '123456', 'Anh Đạt', 'user', 15, 'Bạc', 'active'),
(9, 'cuahangtruong', '123456', 'Nguyễn Trọng Đạt', 'manager', 0, 'Đồng', 'active'),
(10, 'quanli', '123456', 'Nguyễn Trọng Đạt', 'leader', 0, 'Đồng', 'active'),
(11, 'nhanvien', '123456', 'Nguyễn Trọng Đạt', 'staff', 0, 'Đồng', 'active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tin_tuc`
--

CREATE TABLE `tin_tuc` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `hinh_anh` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `loai_tin` varchar(50) NOT NULL DEFAULT 'Khuyến mãi',
  `trang_thai` int(1) NOT NULL DEFAULT 1,
  `ngay_dang` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tin_tuc`
--

INSERT INTO `tin_tuc` (`id`, `tieu_de`, `hinh_anh`, `noi_dung`, `loai_tin`, `trang_thai`, `ngay_dang`) VALUES
(1, 'Mua 4 tính tiền 3', '1777278191_edit_mua4tinh31.jpg', '😍DEAL HỜI - MUA 4 TÍNH TIỀN 3 😍 \r\n--------\r\n😘 Bạn đang băn khoăn không biết cuối tuần nên đi đâu ăn gì cùng với những người bạn, gia đình của mình đúng không?\r\nPepper Lunch tặng bạn DEAL HỜI - MUA 4 TÍNH TIỀN 3 😍 \r\n✨Khách hàng chọn 4 món bất kì trong menu chính của Pepper Lunch và được miễn phí món có giá rẻ nhất.\r\n⏰ Thời gian bắt đầu chương trình: 24/4/2026 - 24/6/2026\r\n*Lưu ý: \r\nChương trình chỉ áp dụng tại chi nhánh Pepper Lunch Parc Mall\r\nChương trình không áp dụng đồng thời với các khuyến mãi, giảm giá, combo khác\r\nChương trình không áp dụng các ngày lễ đặc biệt 30/4, 1/5\r\n😍 Deal hời rồi còn chờ gì nữa đến Pepper Lunch ngay thôi cả nhà ơi\r\n#pepperlunch #pepperlunchvn #sizzlingityourway #comxixeo\r\n----------\r\n🌟 Pepper Lunch – Sizzling It Your Way!\r\n⏰ Thời gian hoạt động: 10:00 A.M - 10:00 P.M\r\n☎️ Hotline: 0328.743.692\r\n📍 Địa chỉ : L3-02, Tầng 3 TTTM Thuộc Khối Nhà Chung Cư B1 - B5, Số 547 - 549 Đường Tạ Quang Bửu, P. 4, Quận 8, TP. HCM.', 'Khuyến mãi', 1, '2026-04-27 15:05:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ung_vien`
--

CREATE TABLE `ung_vien` (
  `id` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `gioi_tinh` varchar(10) NOT NULL,
  `dien_thoai` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nam_sinh` int(4) NOT NULL,
  `cua_hang_ung_tuyen` text NOT NULL,
  `noi_dung` text DEFAULT NULL,
  `file_cv` varchar(255) NOT NULL,
  `ngay_nop` datetime NOT NULL DEFAULT current_timestamp(),
  `trang_thai` varchar(50) NOT NULL DEFAULT 'Mới'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `ung_vien`
--

INSERT INTO `ung_vien` (`id`, `ho_ten`, `gioi_tinh`, `dien_thoai`, `email`, `nam_sinh`, `cua_hang_ung_tuyen`, `noi_dung`, `file_cv`, `ngay_nop`, `trang_thai`) VALUES
(1, 'Nguyễn Trọng Đạt', 'Nam', '0328743692', 'tdat1404t@gmail.com', 2001, 'Express Crescent Mall', '', '', '2026-04-23 23:22:25', 'Hẹn phỏng vấn');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `ban_an`
--
ALTER TABLE `ban_an`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `cai_dat`
--
ALTER TABLE `cai_dat`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `don_hang_id` (`don_hang_id`);

--
-- Chỉ mục cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_don_hang` (`ma_don_hang`);

--
-- Chỉ mục cho bảng `flash_sales`
--
ALTER TABLE `flash_sales`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ma_khuyen_mai`
--
ALTER TABLE `ma_khuyen_mai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_code` (`ma_code`),
  ADD KEY `tai_khoan_id` (`tai_khoan_id`);

--
-- Chỉ mục cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `phieu_dat_ban`
--
ALTER TABLE `phieu_dat_ban`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Chỉ mục cho bảng `tin_tuc`
--
ALTER TABLE `tin_tuc`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `ung_vien`
--
ALTER TABLE `ung_vien`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `ban_an`
--
ALTER TABLE `ban_an`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `flash_sales`
--
ALTER TABLE `flash_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `ma_khuyen_mai`
--
ALTER TABLE `ma_khuyen_mai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `mon_an`
--
ALTER TABLE `mon_an`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `phieu_dat_ban`
--
ALTER TABLE `phieu_dat_ban`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `tin_tuc`
--
ALTER TABLE `tin_tuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `ung_vien`
--
ALTER TABLE `ung_vien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `ma_khuyen_mai`
--
ALTER TABLE `ma_khuyen_mai`
  ADD CONSTRAINT `ma_khuyen_mai_ibfk_1` FOREIGN KEY (`tai_khoan_id`) REFERENCES `tai_khoan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
