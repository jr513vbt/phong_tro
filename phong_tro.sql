-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 06, 2025 lúc 12:10 PM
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
-- Cơ sở dữ liệu: `phong_tro`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `binhluan`
--

CREATE TABLE `binhluan` (
  `BL_ID` int(11) NOT NULL,
  `BL_NT` int(11) NOT NULL,
  `BL_TK` int(11) NOT NULL,
  `BL_NOIDUNG` varchar(255) DEFAULT NULL,
  `BL_DANHGIA` int(11) NOT NULL,
  `BL_NGAY` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `binhluan`
--

INSERT INTO `binhluan` (`BL_ID`, `BL_NT`, `BL_TK`, `BL_NOIDUNG`, `BL_DANHGIA`, `BL_NGAY`) VALUES
(2, 1, 1, NULL, 4, '2024-11-04'),
(3, 1, 1, '3rwef', 5, '2024-11-04'),
(13, 1, 1, 'test thu', 4, '2024-11-19');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chutro`
--

CREATE TABLE `chutro` (
  `CT_ID` int(11) NOT NULL,
  `TK_USER` varchar(15) NOT NULL,
  `CT_HO` varchar(150) NOT NULL,
  `CT_TEN` varchar(150) NOT NULL,
  `CT_NGAYSINH` date NOT NULL,
  `CT_DIACHI` varchar(255) NOT NULL,
  `CT_SDT` int(11) NOT NULL,
  `CT_EMAIL` varchar(150) NOT NULL,
  `CT_GIOITINH` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `chutro`
--

INSERT INTO `chutro` (`CT_ID`, `TK_USER`, `CT_HO`, `CT_TEN`, `CT_NGAYSINH`, `CT_DIACHI`, `CT_SDT`, `CT_EMAIL`, `CT_GIOITINH`) VALUES
(4, 't12', 'ct', 't', '2024-11-06', '2rtyascf', 12342, 'scxfsdfggwet2213', 'nu'),
(343, 't1', 'Nguyễn Thanh', 'Huy', '2002-01-02', 'cdfdf', 1234232, 'qsfbh@djs.asc', 'nam'),
(344, 'ct1', 'Capricorn', 'Nguyễn', '2002-02-02', 'omon, ct', 123456789, '1234@5678', 'nam');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `datphong`
--

CREATE TABLE `datphong` (
  `DP_ID` int(11) NOT NULL,
  `KH_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `DP_GIA` int(11) NOT NULL,
  `DP_THOIDIEM` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `datphong`
--

INSERT INTO `datphong` (`DP_ID`, `KH_ID`, `P_ID`, `DP_GIA`, `DP_THOIDIEM`) VALUES
(11, 1, 1, 1500000, '2024-12-04'),
(13, 2135, 1, 1500000, '2024-12-06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `diadiem`
--

CREATE TABLE `diadiem` (
  `DD_ID` int(11) NOT NULL,
  `DD_TEN` varchar(100) NOT NULL,
  `DD_LOAI` varchar(100) NOT NULL,
  `DD_VIDO` text NOT NULL,
  `DD_KINHDO` text NOT NULL,
  `DD_ANH` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `diadiem`
--

INSERT INTO `diadiem` (`DD_ID`, `DD_TEN`, `DD_LOAI`, `DD_VIDO`, `DD_KINHDO`, `DD_ANH`) VALUES
(1, 'CT University', 'school', '10.030113292757349', '105.77065821115903', 'location/dhct.jpg'),
(4, 'BV Đa khoa TW CT', 'hospital', '10.029381387834912', '105.75564943999551', 'location/bvdktw-ct.jpg'),
(5, 'BHX - Mậu Thân', 'market', '10.034673125499031', '105.77349876146333', 'location/bhx-mt.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giaphong`
--

CREATE TABLE `giaphong` (
  `GP_ID` int(11) NOT NULL,
  `GP_P` int(11) NOT NULL,
  `GP_GIA` int(11) NOT NULL,
  `GP_GHICHU` varchar(255) DEFAULT NULL,
  `GP_THOIDIEM` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `giaphong`
--

INSERT INTO `giaphong` (`GP_ID`, `GP_P`, `GP_GIA`, `GP_GHICHU`, `GP_THOIDIEM`) VALUES
(1, 1, 1500000, NULL, '0000-00-00'),
(2, 2, 2000000, NULL, '0000-00-00'),
(3, 3, 1500000, NULL, '0000-00-00'),
(4, 4, 2500000, NULL, '0000-00-00'),
(6, 5, 1500000, NULL, '0000-00-00'),
(7, 6, 2500000, 'new', '2024-12-09'),
(8, 12, 1500000, NULL, '0000-00-00'),
(9, 14, 1500000, NULL, '0000-00-00'),
(11, 15, 1000000, 'NULL', '2024-12-09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hinh`
--

CREATE TABLE `hinh` (
  `HINH_ID` int(11) NOT NULL,
  `HINH_NT` int(11) DEFAULT 0,
  `HINH_PHONG` int(11) DEFAULT 0,
  `HINH_TEN` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `hinh`
--

INSERT INTO `hinh` (`HINH_ID`, `HINH_NT`, `HINH_PHONG`, `HINH_TEN`) VALUES
(1, 1, 1, 'uploads/Tro1-h1.png'),
(2, 1, 2, 'uploads/Tro1-h2.png'),
(3, 1, 3, 'uploads/Tro1-h3.png'),
(4, 1, 4, 'uploads/Tro1-h1.png'),
(5, 2, 5, 'uploads/Tro2-h2.png'),
(6, 2, 6, 'uploads/Tro2-h3.png'),
(7, 3, 12, 'uploads/Tro3-h1.png'),
(8, 3, 18, 'uploads/Tro3-h2.png'),
(11, 3, 15, 'img/phong.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `KH_ID` int(11) NOT NULL,
  `TK_USER` varchar(15) NOT NULL,
  `KH_HO` varchar(150) NOT NULL,
  `KH_TEN` varchar(150) NOT NULL,
  `KH_NGAYSINH` date NOT NULL,
  `KH_DIACHI` varchar(255) NOT NULL,
  `KH_SDT` int(11) NOT NULL,
  `KH_EMAIL` varchar(150) NOT NULL,
  `KH_GIOITINH` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`KH_ID`, `TK_USER`, `KH_HO`, `KH_TEN`, `KH_NGAYSINH`, `KH_DIACHI`, `KH_SDT`, `KH_EMAIL`, `KH_GIOITINH`) VALUES
(1, 'thanhhuy', 'nt', 'huy', '2024-11-16', '12312ewd', 12312312, 'weadfz', 'nam'),
(2135, 't123', 'nt', 'h', '2024-12-04', 'vc dừ23xx', 123343, 'rtdf2@RF.VVD', 'nam'),
(2136, 'kh1', 'kh', 'h1', '2021-02-11', 'xc dã zx', 756432, 'sdef@iied', 'nu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khoangcach`
--

CREATE TABLE `khoangcach` (
  `KC_ID` int(11) NOT NULL,
  `KC_NT` int(11) NOT NULL,
  `KC_DD` int(11) NOT NULL,
  `KC_KC` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `khoangcach`
--

INSERT INTO `khoangcach` (`KC_ID`, `KC_NT`, `KC_DD`, `KC_KC`) VALUES
(1, 1, 1, 1),
(3, 1, 4, 0.5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `kieuphong`
--

CREATE TABLE `kieuphong` (
  `KP_ID` int(11) NOT NULL,
  `KP_LOAI` varchar(150) NOT NULL,
  `KP_MOTA` varchar(255) NOT NULL,
  `KP_SONGUOI` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `kieuphong`
--

INSERT INTO `kieuphong` (`KP_ID`, `KP_LOAI`, `KP_MOTA`, `KP_SONGUOI`) VALUES
(1, '1', 'small', 1),
(2, '2', 'medium', 2),
(3, '3', 'large', 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichdatphong`
--

CREATE TABLE `lichdatphong` (
  `LDP_ID` int(11) NOT NULL,
  `KH_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `LDP_GIA` int(11) NOT NULL,
  `LDP_BATDAU` date NOT NULL,
  `LDP_KETTHUC` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `lichdatphong`
--

INSERT INTO `lichdatphong` (`LDP_ID`, `KH_ID`, `P_ID`, `LDP_GIA`, `LDP_BATDAU`, `LDP_KETTHUC`) VALUES
(2, 2135, 4, 2500000, '2024-12-04', '0000-00-00'),
(5, 2136, 14, 1500000, '2024-12-08', '0000-00-00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaiphong`
--

CREATE TABLE `loaiphong` (
  `LP_ID` int(11) NOT NULL,
  `LP_LOAI` varchar(150) NOT NULL,
  `LP_MOTA` varchar(255) NOT NULL,
  `LP_DIENTICH` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `loaiphong`
--

INSERT INTO `loaiphong` (`LP_ID`, `LP_LOAI`, `LP_MOTA`, `LP_DIENTICH`) VALUES
(1, '1', 'small', 40),
(2, '2', 'medium', 60),
(3, '3', 'large', 80);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaitro`
--

CREATE TABLE `loaitro` (
  `LT_ID` int(11) NOT NULL,
  `LT_TEN` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `loaitro`
--

INSERT INTO `loaitro` (`LT_ID`, `LT_TEN`) VALUES
(1, 'Nhà trọ cao cấp'),
(2, 'Nhà thuê nguyên căn'),
(3, 'Căn hộ mini'),
(4, 'Căn hộ dịch vụ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `logs`
--

CREATE TABLE `logs` (
  `LOGS_ID` int(11) NOT NULL,
  `TK_ID` int(11) NOT NULL,
  `LOGS_ACTION` varchar(255) NOT NULL,
  `LOGS_NOTE` varchar(255) NOT NULL,
  `LOGS_TIME` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `logs`
--

INSERT INTO `logs` (`LOGS_ID`, `TK_ID`, `LOGS_ACTION`, `LOGS_NOTE`, `LOGS_TIME`) VALUES
(1, 4, 'addBooking', 'NT:1, P_ID:1', '2024-12-04'),
(2, 2, 'rentRoom', 'KH:2135, P_ID:4', '2024-12-04'),
(3, 3, 'addBooking', 'NT:2, P_ID:1', '2024-12-06'),
(4, 4, 'addFavorite', 'NT:1', '2024-12-08'),
(6, 4, 'addFavorite', 'NT:2', '2024-12-08'),
(18, 3, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(19, 0, 'searching', 'TP:2, QH:228, PX:0', '2024-12-08'),
(30, 5, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(31, 5, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(32, 5, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(33, 5, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(34, 5, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(35, 5, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(36, 5, 'addFavorite', 'NT:18', '2024-12-08'),
(37, 6, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(38, 6, 'addFavorite', 'NT:18', '2024-12-08'),
(39, 6, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(40, 6, 'searching', 'TP:1, QH:201, PX:0', '2024-12-08'),
(41, 6, 'addFavorite', 'NT:18', '2024-12-08'),
(42, 6, 'addBooking', 'NT:18, P_ID:14', '2024-12-08'),
(43, 5, 'rentRoom', 'KH:2136, P_ID:14', '2024-12-08'),
(44, 0, 'searching', 'TP:0, QH:0, PX:0', '2024-12-10'),
(45, 0, 'searching', 'TP:0, QH:0, PX:0', '2024-12-10'),
(46, 0, 'searching', 'TP:0, QH:0, PX:0', '2024-12-10'),
(47, 0, 'searching', 'TP:0, QH:0, PX:0', '2024-12-10'),
(48, 0, 'searching', 'TP:0, QH:0, PX:0', '2024-12-10'),
(49, 0, 'searching', 'TP:1, QH:0, PX:0', '2024-12-10'),
(50, 0, 'searching', 'TP:2, QH:0, PX:0', '2024-12-10'),
(51, 0, 'searching', 'TP:3, QH:0, PX:0', '2024-12-10'),
(52, 3, 'addFavorite', 'NT:1', '2024-12-10'),
(53, 7, 'addFavorite', 'NT:1', '2024-12-10'),
(54, 0, 'searching', 'TP:1, QH:201, PX:109', '2025-10-06'),
(55, 0, 'searching', 'TP:0, QH:0, PX:0', '2025-10-06'),
(56, 0, 'searching', 'TP:0, QH:0, PX:0', '2025-10-06'),
(57, 0, 'searching', 'TP:0, QH:0, PX:0', '2025-10-06'),
(58, 0, 'searching', 'TP:0, QH:0, PX:0', '2025-10-06'),
(59, 0, 'searching', 'TP:2, QH:228, PX:0', '2025-10-06'),
(60, 2, 'addFavorite', 'NT:2', '2025-10-06'),
(61, 2, 'addFavorite', 'NT:18', '2025-10-06'),
(62, 2, 'searching', 'TP:2, QH:211, PX:257', '2025-10-06'),
(63, 2, 'searching', 'TP:2, QH:228, PX:0', '2025-10-06'),
(64, 2, 'searching', 'TP:2, QH:228, PX:0', '2025-10-06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhatro`
--

CREATE TABLE `nhatro` (
  `NT_ID` int(11) NOT NULL,
  `NT_TEN` varchar(255) NOT NULL,
  `NT_TP` int(11) NOT NULL,
  `NT_QH` int(11) NOT NULL,
  `NT_PX` int(11) NOT NULL,
  `NT_DIACHI` varchar(255) NOT NULL,
  `NT_VIDO` text DEFAULT NULL,
  `NT_KINHDO` text DEFAULT NULL,
  `NT_CHU` int(11) NOT NULL,
  `NT_MOTA` varchar(255) DEFAULT NULL,
  `NT_NGAYDANG` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `nhatro`
--

INSERT INTO `nhatro` (`NT_ID`, `NT_TEN`, `NT_TP`, `NT_QH`, `NT_PX`, `NT_DIACHI`, `NT_VIDO`, `NT_KINHDO`, `NT_CHU`, `NT_MOTA`, `NT_NGAYDANG`) VALUES
(1, 'Căn Hộ A', 1, 201, 110, '127 Đ. Số 3', '10.02784633425942', '105.75906580930254', 4, 'Đầy đủ tiện nghi', '2024-10-06'),
(2, 'Căn Hộ B', 2, 228, 410, 'Hẻm 157 Nguyễn Gia Trí', '10.805432728616752', '106.71563068548897', 4, 'Đầy đủ tiện nghi', '2024-10-06'),
(3, 'Căn Hộ C', 2, 228, 410, ' Đ. Nguyễn Gia Trí', '10.802934523941794', '106.71569757847146', 4, 'xcvz', '2024-10-06'),
(6, 'Căn Hộ D', 2, 228, 411, ' Đ. D5', '10.806107249630989', '106.71461811272525', 4, 'tỵh', '2024-10-06'),
(18, 'Nhà trọ E', 1, 201, 101, 'Đ. 3/2', '10.026202001796308', '105.76925887748186', 343, 'cxcxc', '2024-12-08'),
(20, 'Nhà trọ F', 3, 223, 364, 'Đ. Quảng Thắng', '11.92563222849825', '108.5215295776259', 344, '', '2024-12-10'),
(21, 'Nhà trọ G', 2, 227, 392, 'Hẻm 141, Đ. Số 11', '10.800546578270385', '106.60325098298017', 344, '', '2024-12-10'),
(22, 'Nhà trọ H', 1, 204, 131, 'Đ. Trần Quang Diệu', '10.055955528152932', '105.75467063217539', 344, '', '2024-12-10'),
(23, 'Nhà trọ I', 2, 228, 403, 'Đ. Nguyễn Trung Trực', '10.811832414492422', '106.68592856182612', 344, '', '2024-12-10'),
(24, 'Nhà trọ J', 1, 201, 101, 'Khu dân cư số 5', '10.023915928655732', '105.77204193339045', 344, '', '2024-12-10'),
(25, 'Nhà trọ K', 1, 201, 102, 'Đ. Võ Văn Kiệt', '10.044198103174695', '105.76385393700046', 344, '', '2024-12-10'),
(26, 'Nhà trọ L', 2, 208, 177, 'Hẻm 40 Trần Quang Diệu', '10.7885378440844', '106.67866773780649', 344, '', '2024-12-10'),
(27, 'Nhà trọ M', 1, 202, 114, 'Đ. Huyện 46', '10.27721587922689', '105.4876444971179', 344, '', '2024-12-10'),
(28, 'Nhà trọ N', 1, 205, 138, 'Đ. Lê Đức Thọ', '10.088014314671568', '105.45986807474496', 344, '', '2024-12-10'),
(29, 'Nhà trọ O', 1, 201, 108, 'Hẻm 72B Nguyễn Thị Minh Khai', '10.028575069511126', '105.78360276374563', 344, '', '2024-12-10'),
(30, 'Nhà trọ P', 4, 212, 211, 'Kênh 23', '9.264158373729742', '105.01345626838786', 344, '', '2024-12-10');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phong`
--

CREATE TABLE `phong` (
  `P_ID` int(11) NOT NULL,
  `P_NT` int(11) NOT NULL,
  `P_TEN` varchar(255) NOT NULL,
  `P_MOTA` varchar(255) DEFAULT NULL,
  `P_KIEUPHONG` int(11) NOT NULL,
  `P_LOAIPHONG` int(11) NOT NULL,
  `P_TT` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `phong`
--

INSERT INTO `phong` (`P_ID`, `P_NT`, `P_TEN`, `P_MOTA`, `P_KIEUPHONG`, `P_LOAIPHONG`, `P_TT`) VALUES
(1, 1, 'P-1', '', 3, 3, 3),
(2, 1, 'P-2', '', 1, 1, 2),
(3, 1, 'P-3', '', 2, 2, 2),
(4, 1, 'P-4', '', 3, 3, 3),
(5, 2, 'P-1', '', 3, 3, 2),
(6, 2, 'P-2', '', 1, 1, 2),
(12, 3, 'P-1', '', 3, 3, 2),
(14, 18, 'P-1', '', 1, 1, 3),
(15, 3, 'P-2', '', 1, 1, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phuong_xa`
--

CREATE TABLE `phuong_xa` (
  `PX_ID` int(11) NOT NULL,
  `QH_ID` int(11) NOT NULL,
  `PX_TEN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `phuong_xa`
--

INSERT INTO `phuong_xa` (`PX_ID`, `QH_ID`, `PX_TEN`) VALUES
(101, 201, 'Cai Khe'),
(102, 201, 'An Hoa'),
(103, 201, 'Thoi Binh'),
(104, 201, 'An Nghiep'),
(105, 201, 'An Cu'),
(106, 201, 'An Hoi'),
(107, 201, 'Tan An'),
(108, 201, 'An Lac'),
(109, 201, 'An Phu'),
(110, 201, 'Xuan Khanh'),
(111, 201, 'Hung Loi'),
(112, 201, 'An Binh'),
(113, 202, 'Thot Not'),
(114, 202, 'Thoi Thuan'),
(115, 202, 'Thuan An'),
(116, 202, 'Trung Nhut'),
(117, 202, 'Thanh Hoa'),
(118, 202, 'Trung Kien'),
(119, 202, 'Thuan Hung'),
(120, 202, 'Tan Hung'),
(121, 202, 'Tan Loc'),
(122, 203, 'Ba Lang'),
(123, 203, 'Hung Phu'),
(124, 203, 'Hung Thanh'),
(125, 203, 'Le Binh'),
(126, 203, 'Phu Thu'),
(127, 203, 'Tan Phu'),
(128, 203, 'Thuong Thanh'),
(129, 204, 'Tra Noc'),
(130, 204, 'Tra An'),
(131, 204, 'An Thoi'),
(132, 204, 'Bui Huu NGhia'),
(133, 204, 'Thoi An Dong'),
(134, 204, 'Binh Thuy'),
(135, 204, 'Long Tuyen'),
(136, 204, 'Long Hoa'),
(137, 205, 'Dong Hiep'),
(138, 205, 'Dong Thang'),
(139, 205, 'Thanh Phu'),
(140, 205, 'Thoi Dong'),
(141, 205, 'Thoi Hung'),
(142, 205, 'Thoi Xuan'),
(143, 205, 'Trung An'),
(144, 205, 'Trung Hung'),
(145, 205, 'Trung Thanh'),
(146, 206, 'Ben Nghe'),
(147, 206, 'Co Giang'),
(148, 206, 'Ben Thanh'),
(149, 206, 'Cau Kho'),
(150, 206, 'Da Kao'),
(151, 206, 'Cau Ong Lanh'),
(152, 206, 'Nguyen Thai Binh'),
(153, 206, 'Nguyen Cu Trinh'),
(154, 206, 'Pham Ngu Lao'),
(155, 206, 'Tan Dinh'),
(156, 207, 'An Khanh'),
(157, 207, 'An Loi Dong'),
(158, 207, 'An Phu'),
(159, 207, 'Binh An'),
(160, 207, 'Binh Khanh'),
(161, 207, 'Binh Trung Dong'),
(162, 207, 'Binh Trung Tay'),
(163, 207, 'Cat Lai'),
(164, 207, 'Thanh My Loi'),
(165, 207, 'Thao Dien'),
(166, 207, 'Thu Thiem'),
(167, 208, 'Phuong 1'),
(168, 208, 'Phuong 2'),
(169, 208, 'Phuong 3'),
(170, 208, 'Phuong 4'),
(171, 208, 'Phuong 5'),
(172, 208, 'Phuong 9'),
(173, 208, 'Phuong 10'),
(174, 208, 'Phuong 11'),
(175, 208, 'Phuong 12'),
(176, 208, 'Phuong 13'),
(177, 208, 'Phuong 14'),
(178, 208, 'Vo Thi Sau'),
(179, 209, 'Phuong 1'),
(180, 209, 'Phuong 2'),
(181, 209, 'Phuong 3'),
(182, 209, 'Phuong 4'),
(183, 209, 'Phuong 5'),
(184, 209, 'Phuong 6'),
(185, 209, 'Phuong 7'),
(186, 209, 'Phuong 8'),
(187, 209, 'Phuong 9'),
(188, 209, 'Phuong 10'),
(189, 209, 'Phuong 11'),
(190, 209, 'Phuong 12'),
(191, 209, 'Phuong 13'),
(192, 209, 'Phuong 14'),
(193, 210, 'Phuong 1'),
(194, 210, 'Phuong 2'),
(195, 210, 'Phuong 3'),
(196, 210, 'Phuong 4'),
(197, 210, 'Phuong 5'),
(198, 210, 'Phuong 6'),
(199, 210, 'Phuong 7'),
(200, 210, 'Phuong 8'),
(201, 210, 'Phuong 9'),
(202, 210, 'Phuong 10'),
(203, 210, 'Phuong 11'),
(204, 210, 'Phuong 12'),
(205, 210, 'Phuong 13'),
(206, 210, 'Phuong 14'),
(207, 210, 'Phuong 15'),
(208, 210, 'Phuong 16'),
(210, 212, 'U Minh'),
(211, 212, 'Khanh An'),
(212, 212, 'Khanh Lam'),
(213, 212, 'Nguyen Phich'),
(214, 212, 'Khanh Hoi'),
(215, 212, 'Khanh Tien'),
(216, 212, 'Khanh Hoa'),
(217, 212, 'Khanh Thuan'),
(218, 213, 'Thi Tran Nam Can'),
(219, 213, 'Ham Rong'),
(220, 213, 'Hiep Tung'),
(221, 213, 'Dat Moi'),
(222, 213, 'Lam Hai'),
(223, 213, 'Hang Vinh'),
(224, 213, 'Tam Giang'),
(225, 213, 'Tam Giang Dong'),
(226, 214, 'Phuong 1'),
(227, 214, 'Phuong 2'),
(228, 214, 'Phuong 4'),
(229, 214, 'Phuong 5'),
(230, 214, 'Phuong 6'),
(231, 214, 'Phuong 7'),
(232, 214, 'Phuong 8'),
(233, 214, 'Phuong 9'),
(234, 214, 'Tan Thanh'),
(235, 214, 'Tan Xuyen'),
(236, 214, 'An Xuyen'),
(237, 214, 'Tan Thanh'),
(238, 214, 'Tac Van'),
(239, 214, 'Dinh Binh'),
(240, 214, 'Hoa Thanh'),
(241, 214, 'Ly Van Lam'),
(242, 214, 'Hoa Tan'),
(243, 211, 'Phuong 1'),
(244, 211, 'Phuong 2'),
(245, 211, 'Phuong 3'),
(246, 211, 'Phuong 4'),
(247, 211, 'Phuong 5'),
(248, 211, 'Phuong 6'),
(249, 211, 'Phuong 7'),
(250, 211, 'Phuong 8'),
(251, 211, 'Phuong 9'),
(252, 211, 'Phuong 10'),
(253, 211, 'Phuong 11'),
(254, 211, 'Phuong 12'),
(255, 211, 'Phuong 13'),
(256, 211, 'Quan 14'),
(257, 211, 'Quan 15'),
(258, 211, 'Quan 16'),
(259, 215, 'Ngoc Chanh'),
(260, 215, 'Nguyen Huan'),
(261, 215, 'Quach Pham'),
(262, 215, 'Quach Pham Bac'),
(263, 215, 'Ta An Khuong'),
(264, 215, 'Ta An Khuong Dong'),
(265, 215, 'Ta An Khuong Nam'),
(266, 215, 'Tan Dan'),
(267, 215, 'Tan Duyet'),
(268, 215, 'Tan Duc'),
(269, 215, 'Tan Thuan'),
(270, 215, 'Tan Tien'),
(271, 215, 'Tan Trung'),
(272, 215, 'Thanh Tung'),
(273, 215, 'Tran Phan'),
(274, 216, 'Luong The Tran'),
(275, 216, 'Thanh Phu'),
(276, 216, 'Phu Hung'),
(277, 216, 'Hung My'),
(278, 216, 'Tan Hung'),
(279, 216, 'Hoa My'),
(280, 216, 'Tan Hung Dong'),
(281, 216, 'Dong Thoi'),
(282, 216, 'Dong Hung'),
(283, 216, 'Tran Thoi'),
(284, 217, 'Hieu Nghia'),
(285, 217, 'Hieu Nhon'),
(286, 217, 'Hieu Phung'),
(287, 217, 'Hieu Thanh'),
(288, 217, 'Hieu Thuan'),
(289, 217, 'Quoi An'),
(290, 217, 'Quoi Thien'),
(291, 217, 'Tan An Luong'),
(292, 217, 'Tan Quoi Trung'),
(293, 217, 'Thanh Binh'),
(294, 217, 'Trung An'),
(295, 217, 'Trung Chanh'),
(296, 217, 'Trung Hiep'),
(297, 217, 'Trung Hieu'),
(298, 217, 'Trung Ngai'),
(299, 217, 'Trung Nghia'),
(300, 217, 'Trung Thanh'),
(301, 217, 'Trung Thanh Dong'),
(302, 217, 'Trung Thanh Tay'),
(303, 218, 'An Binh'),
(304, 218, 'Binh Hoa Phuoc'),
(305, 218, 'Dong Phu'),
(306, 218, 'Hoa Ninh'),
(307, 218, 'Hoa Phu'),
(308, 218, 'Loc Hoa'),
(309, 218, 'Long An'),
(310, 218, 'Long Phuoc'),
(311, 218, 'Phu Duc'),
(312, 218, 'Phuoc Hau'),
(313, 218, 'Tan Hanh'),
(314, 218, 'Thanh Duc'),
(315, 218, 'Thanh Quoi'),
(316, 218, 'Phu Quoi'),
(317, 219, 'Luc Si Thanh'),
(318, 219, 'Phu Thanh'),
(319, 219, 'Thien My'),
(320, 219, 'Tan My'),
(321, 219, 'Tra Con'),
(322, 219, 'Xuan Hiep'),
(323, 219, 'Hoa Binh'),
(324, 219, 'Nhon Binh'),
(325, 219, 'Thoi Hoa'),
(326, 219, 'Huu Thanh'),
(327, 219, 'Thuan Thoi'),
(328, 219, 'Vinh Xuan'),
(329, 219, 'Tich Thien'),
(330, 219, 'Thi Tran Tra On'),
(331, 220, 'Phuong 1'),
(332, 220, 'Phuong 2'),
(333, 220, 'Phuong 3'),
(334, 220, 'Phuong 4'),
(335, 220, 'Phuong 5'),
(336, 220, 'Phuong 8'),
(337, 220, 'Phuong 9'),
(338, 220, 'Tan Hoa'),
(339, 220, 'Tan Hoi'),
(340, 220, 'Tan Ngai'),
(341, 220, 'Truong An'),
(342, 221, 'Cai Von'),
(343, 221, 'Thanh Phuoc'),
(344, 221, 'Dong Thuan'),
(345, 221, 'Thuan An'),
(346, 221, 'Dong Thanh'),
(347, 221, 'Dong Binh'),
(348, 221, 'My Hoa'),
(349, 221, 'Dong Thanh'),
(350, 222, 'Phuong 1'),
(351, 222, 'Phuong 2'),
(352, 222, 'BLao'),
(353, 222, 'Loc Phat'),
(354, 222, 'Loc Son'),
(355, 222, 'Loc Tien'),
(356, 222, 'Dai Lao'),
(357, 222, 'DamBri'),
(358, 222, 'Loc Chau'),
(359, 222, 'Loc Nga'),
(360, 222, 'Loc Thanh'),
(361, 223, 'Da Ploa'),
(362, 223, 'Tà Nung'),
(363, 223, 'Trạm Hành'),
(364, 223, 'Xuân Thọ'),
(365, 223, 'Xuân Trường'),
(366, 223, 'Phường 1'),
(367, 223, 'Phường 2'),
(368, 224, 'BLa'),
(369, 224, 'Loc An'),
(370, 224, 'Loc Bac'),
(371, 224, 'Loc Bao'),
(372, 224, 'Loc Duc'),
(373, 224, 'Loc Lam'),
(374, 224, 'Loc Nam'),
(375, 224, 'Loc Ngai'),
(376, 224, 'Loc Phu'),
(377, 224, 'Loc Quang'),
(378, 224, 'Loc Tan'),
(379, 224, 'Loc Thanh'),
(380, 224, 'Tan Lac'),
(381, 225, 'Cat Tien'),
(382, 225, 'Phuoc Cat'),
(383, 225, 'Dong Nai Thuong'),
(384, 225, 'Duc Pho'),
(385, 225, 'Gia Vien'),
(386, 225, 'Nam Ninh'),
(387, 225, 'Phuoc Cat 2'),
(388, 225, 'Quang Ngai'),
(389, 225, 'Tien Hoang'),
(390, 227, 'An Lac'),
(391, 227, 'An Lac A'),
(392, 227, 'Binh Hung Hoa'),
(393, 227, 'Binh Hung HoaA'),
(394, 227, 'Binh Hung HoaB'),
(395, 227, 'Binh Tri Dong'),
(396, 227, 'Binh Tri DongA'),
(397, 227, 'Binh Tri DongB'),
(398, 227, 'Tan Tao'),
(399, 227, 'Tan Tao A'),
(400, 228, 'Phuong 1'),
(401, 228, 'Phuong 2'),
(402, 228, 'Phuong 3'),
(403, 228, 'Phuong 5'),
(404, 228, 'Phuong 6'),
(405, 228, 'Phuong 7'),
(406, 228, 'Phuong 11'),
(407, 228, 'Phuong 12'),
(408, 228, 'Phuong 13'),
(409, 228, 'Phuong 14'),
(410, 228, 'Phuong 25'),
(411, 229, 'Phuong 1'),
(412, 229, 'Phuong 2'),
(413, 229, 'Phuong 3'),
(414, 229, 'Phuong 4'),
(415, 229, 'Phuong 5'),
(416, 229, 'Phuong 6'),
(417, 229, 'Phuong 7'),
(418, 229, 'Phuong 8'),
(419, 229, 'Phuong 9'),
(420, 229, 'Phuong 10'),
(421, 229, 'Phuong 11'),
(422, 229, 'Phuong 12'),
(423, 229, 'Phuong 13'),
(424, 229, 'Phuong 15'),
(425, 229, 'Phuong 17'),
(426, 230, 'Tan Son Nhat'),
(427, 230, 'Tay Thanh'),
(428, 230, 'Son Ky'),
(429, 230, 'Tan Quy'),
(430, 230, 'Tan Thanh'),
(431, 230, 'Phu Tho Hoa'),
(432, 230, 'Phu Thanh'),
(433, 230, 'Phu Trung'),
(434, 230, 'Hoa Thanh'),
(435, 230, 'Hiep Tan'),
(436, 230, 'Tan Thoi Hoa');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quanhuyen`
--

CREATE TABLE `quanhuyen` (
  `QH_ID` int(11) NOT NULL,
  `TP_ID` int(11) NOT NULL,
  `QH_TEN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `quanhuyen`
--

INSERT INTO `quanhuyen` (`QH_ID`, `TP_ID`, `QH_TEN`) VALUES
(201, 1, 'Ninh Kieu'),
(202, 1, 'Thot Not'),
(203, 1, 'Cai Rang'),
(204, 1, 'Binh Thuy'),
(205, 1, 'Co Do'),
(206, 2, 'Quan 1'),
(207, 2, 'Quan 2'),
(208, 2, 'Quan 3'),
(209, 2, 'Quan 5'),
(210, 2, 'Quan 11'),
(211, 2, 'Quan 10'),
(212, 4, 'U Minh'),
(213, 4, 'Nam Can'),
(214, 4, 'Thanh Pho Ca Mau'),
(215, 4, 'Dam Doi'),
(216, 4, 'Cai Nuoc'),
(217, 5, 'Vung Liem'),
(218, 5, 'Long Ho'),
(219, 5, 'Tra On'),
(220, 5, 'Thanh Pho Vinh Long'),
(221, 5, 'Binh Minh'),
(222, 3, 'Bao Loc'),
(223, 3, 'Da Lat'),
(224, 3, 'Bao Lam'),
(225, 3, 'Cat Tien'),
(226, 3, 'Di Linh'),
(227, 2, 'Binh Tan'),
(228, 2, 'Binh Thanh'),
(229, 2, 'Phu Nhuan'),
(230, 2, 'Tan Phu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quyen`
--

CREATE TABLE `quyen` (
  `QUYEN_ID` int(11) NOT NULL,
  `QUYEN_TEN` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `quyen`
--

INSERT INTO `quyen` (`QUYEN_ID`, `QUYEN_TEN`) VALUES
(1, 'Quản trị'),
(2, 'Chủ trọ'),
(3, 'Khách hàng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `TK_ID` int(11) NOT NULL,
  `TK_USER` varchar(15) NOT NULL,
  `TK_PASS` varchar(20) NOT NULL,
  `QUYEN_ID` int(11) NOT NULL,
  `TK_NGAYTAO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`TK_ID`, `TK_USER`, `TK_PASS`, `QUYEN_ID`, `TK_NGAYTAO`) VALUES
(1, 'huy', '123', 1, '2024-09-09'),
(2, 't12', '123', 2, '2024-09-10'),
(3, 'thanhhuy', '123', 3, '2024-10-07'),
(4, 't123', '123', 3, '2024-10-07'),
(5, 't1', '123', 2, '2024-11-11'),
(6, 'kh1', '123', 3, NULL),
(7, 'ct1', '123', 2, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thoidiem`
--

CREATE TABLE `thoidiem` (
  `TD_NGAYGIO` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tinh_tp`
--

CREATE TABLE `tinh_tp` (
  `TP_ID` int(11) NOT NULL,
  `TP_TEN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `tinh_tp`
--

INSERT INTO `tinh_tp` (`TP_ID`, `TP_TEN`) VALUES
(1, 'Can Tho'),
(2, 'HCM'),
(3, 'Lam Dong'),
(4, 'Ca Mau'),
(5, 'Vinh Long');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trangthai`
--

CREATE TABLE `trangthai` (
  `TT_ID` int(11) NOT NULL,
  `TT_TEN` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `trangthai`
--

INSERT INTO `trangthai` (`TT_ID`, `TT_TEN`) VALUES
(1, 'Đã có người đặt'),
(2, 'Chưa có người đặt'),
(3, 'Đã có người ở');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yeuthich`
--

CREATE TABLE `yeuthich` (
  `IS_FAV` int(11) NOT NULL,
  `NT_ID` int(11) NOT NULL,
  `TK_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `yeuthich`
--

INSERT INTO `yeuthich` (`IS_FAV`, `NT_ID`, `TK_ID`) VALUES
(1, 1, 0),
(0, 8, 0),
(0, 7, 0),
(0, 6, 0),
(0, 5, 0),
(0, 4, 0),
(0, 3, 0),
(0, 2, 0),
(0, 11, 0),
(0, 10, 0),
(0, 9, 0),
(0, 1, 1),
(0, 2, 1),
(0, 3, 1),
(0, 4, 1),
(1, 5, 1),
(0, 6, 1),
(0, 7, 1),
(0, 8, 1),
(0, 9, 1),
(0, 10, 1),
(0, 11, 1),
(0, 12, 1),
(0, 15, 1),
(0, 16, 1),
(0, 1, 2),
(1, 2, 2),
(0, 3, 2),
(1, 1, 3),
(0, 2, 3),
(0, 3, 3),
(1, 1, 4),
(1, 2, 4),
(0, 3, 4),
(0, 17, 1),
(0, 17, 4),
(0, 17, 2),
(0, 17, 3),
(0, 1, 5),
(0, 2, 5),
(0, 3, 5),
(0, 17, 5),
(0, 6, 5),
(1, 18, 5),
(0, 1, 6),
(0, 2, 6),
(0, 3, 6),
(0, 6, 6),
(1, 18, 6),
(0, 18, 1),
(0, 6, 2),
(1, 18, 2),
(0, 6, 3),
(0, 18, 3),
(1, 1, 7),
(0, 2, 7),
(0, 3, 7),
(0, 6, 7),
(0, 18, 7),
(0, 19, 7),
(0, 20, 7),
(0, 21, 7),
(0, 22, 7),
(0, 23, 7),
(0, 24, 7),
(0, 25, 7),
(0, 26, 7),
(0, 27, 7),
(0, 28, 7),
(0, 29, 7),
(0, 30, 7),
(0, 20, 2),
(0, 21, 2),
(0, 22, 2),
(0, 23, 2),
(0, 30, 2),
(0, 29, 2),
(0, 28, 2),
(0, 27, 2),
(0, 26, 2),
(0, 25, 2),
(0, 24, 2);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `binhluan`
--
ALTER TABLE `binhluan`
  ADD PRIMARY KEY (`BL_ID`);

--
-- Chỉ mục cho bảng `chutro`
--
ALTER TABLE `chutro`
  ADD PRIMARY KEY (`CT_ID`);

--
-- Chỉ mục cho bảng `datphong`
--
ALTER TABLE `datphong`
  ADD PRIMARY KEY (`DP_ID`);

--
-- Chỉ mục cho bảng `diadiem`
--
ALTER TABLE `diadiem`
  ADD PRIMARY KEY (`DD_ID`);

--
-- Chỉ mục cho bảng `giaphong`
--
ALTER TABLE `giaphong`
  ADD PRIMARY KEY (`GP_ID`);

--
-- Chỉ mục cho bảng `hinh`
--
ALTER TABLE `hinh`
  ADD PRIMARY KEY (`HINH_ID`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`KH_ID`);

--
-- Chỉ mục cho bảng `khoangcach`
--
ALTER TABLE `khoangcach`
  ADD PRIMARY KEY (`KC_ID`);

--
-- Chỉ mục cho bảng `kieuphong`
--
ALTER TABLE `kieuphong`
  ADD PRIMARY KEY (`KP_ID`);

--
-- Chỉ mục cho bảng `lichdatphong`
--
ALTER TABLE `lichdatphong`
  ADD PRIMARY KEY (`LDP_ID`);

--
-- Chỉ mục cho bảng `loaiphong`
--
ALTER TABLE `loaiphong`
  ADD PRIMARY KEY (`LP_ID`);

--
-- Chỉ mục cho bảng `loaitro`
--
ALTER TABLE `loaitro`
  ADD PRIMARY KEY (`LT_ID`);

--
-- Chỉ mục cho bảng `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`LOGS_ID`);

--
-- Chỉ mục cho bảng `nhatro`
--
ALTER TABLE `nhatro`
  ADD PRIMARY KEY (`NT_ID`);

--
-- Chỉ mục cho bảng `phong`
--
ALTER TABLE `phong`
  ADD PRIMARY KEY (`P_ID`),
  ADD KEY `fk_tt` (`P_TT`);

--
-- Chỉ mục cho bảng `phuong_xa`
--
ALTER TABLE `phuong_xa`
  ADD PRIMARY KEY (`PX_ID`),
  ADD KEY `fk_qh` (`QH_ID`) USING BTREE;

--
-- Chỉ mục cho bảng `quanhuyen`
--
ALTER TABLE `quanhuyen`
  ADD PRIMARY KEY (`QH_ID`),
  ADD KEY `fk_tp` (`TP_ID`);

--
-- Chỉ mục cho bảng `quyen`
--
ALTER TABLE `quyen`
  ADD PRIMARY KEY (`QUYEN_ID`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`TK_ID`),
  ADD KEY `fk_quyen` (`QUYEN_ID`);

--
-- Chỉ mục cho bảng `thoidiem`
--
ALTER TABLE `thoidiem`
  ADD PRIMARY KEY (`TD_NGAYGIO`);

--
-- Chỉ mục cho bảng `tinh_tp`
--
ALTER TABLE `tinh_tp`
  ADD PRIMARY KEY (`TP_ID`);

--
-- Chỉ mục cho bảng `trangthai`
--
ALTER TABLE `trangthai`
  ADD PRIMARY KEY (`TT_ID`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `binhluan`
--
ALTER TABLE `binhluan`
  MODIFY `BL_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `chutro`
--
ALTER TABLE `chutro`
  MODIFY `CT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=345;

--
-- AUTO_INCREMENT cho bảng `datphong`
--
ALTER TABLE `datphong`
  MODIFY `DP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `diadiem`
--
ALTER TABLE `diadiem`
  MODIFY `DD_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `giaphong`
--
ALTER TABLE `giaphong`
  MODIFY `GP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `hinh`
--
ALTER TABLE `hinh`
  MODIFY `HINH_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `KH_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2137;

--
-- AUTO_INCREMENT cho bảng `khoangcach`
--
ALTER TABLE `khoangcach`
  MODIFY `KC_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `kieuphong`
--
ALTER TABLE `kieuphong`
  MODIFY `KP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `lichdatphong`
--
ALTER TABLE `lichdatphong`
  MODIFY `LDP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `loaiphong`
--
ALTER TABLE `loaiphong`
  MODIFY `LP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `loaitro`
--
ALTER TABLE `loaitro`
  MODIFY `LT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `logs`
--
ALTER TABLE `logs`
  MODIFY `LOGS_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT cho bảng `nhatro`
--
ALTER TABLE `nhatro`
  MODIFY `NT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `phong`
--
ALTER TABLE `phong`
  MODIFY `P_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `phuong_xa`
--
ALTER TABLE `phuong_xa`
  MODIFY `PX_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=437;

--
-- AUTO_INCREMENT cho bảng `quanhuyen`
--
ALTER TABLE `quanhuyen`
  MODIFY `QH_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=231;

--
-- AUTO_INCREMENT cho bảng `quyen`
--
ALTER TABLE `quyen`
  MODIFY `QUYEN_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `TK_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `thoidiem`
--
ALTER TABLE `thoidiem`
  MODIFY `TD_NGAYGIO` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `tinh_tp`
--
ALTER TABLE `tinh_tp`
  MODIFY `TP_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `trangthai`
--
ALTER TABLE `trangthai`
  MODIFY `TT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `phuong_xa`
--
ALTER TABLE `phuong_xa`
  ADD CONSTRAINT `fk_qh` FOREIGN KEY (`QH_ID`) REFERENCES `quanhuyen` (`QH_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `quanhuyen`
--
ALTER TABLE `quanhuyen`
  ADD CONSTRAINT `fk_tp` FOREIGN KEY (`TP_ID`) REFERENCES `tinh_tp` (`TP_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD CONSTRAINT `fk_quyen` FOREIGN KEY (`QUYEN_ID`) REFERENCES `quyen` (`QUYEN_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
