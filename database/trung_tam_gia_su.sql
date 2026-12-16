-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 08:34 AM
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
-- Database: `trung_tam_gia_su`
--

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia`
--

CREATE TABLE `danh_gia` (
  `ma_danh_gia` bigint(20) UNSIGNED NOT NULL,
  `ma_lop_hoc` bigint(20) UNSIGNED NOT NULL COMMENT 'Mỗi lớp chỉ đánh giá 1 lần',
  `ma_phu_huynh` bigint(20) UNSIGNED NOT NULL,
  `ma_gia_su` bigint(20) UNSIGNED NOT NULL,
  `so_sao` tinyint(3) UNSIGNED NOT NULL CHECK (`so_sao` between 1 and 5),
  `nhan_xet` text DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `danh_gia`
--

INSERT INTO `danh_gia` (`ma_danh_gia`, `ma_lop_hoc`, `ma_phu_huynh`, `ma_gia_su`, `so_sao`, `nhan_xet`, `ngay_tao`) VALUES
(1, 4, 7, 2, 5, 'Thầy Hoàng Văn A giảng bài rất dễ hiểu, đúng giờ và nhiệt tình. Con mình tiến bộ rõ rệt.', '2026-12-15 13:28:02'),
(2, 5, 8, 4, 5, 'Cô Hoàng Thị A phát âm chuẩn, tạo hứng thú cho bé học Tiếng Anh.', '2026-12-15 13:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `don_ung_tuyen`
--

CREATE TABLE `don_ung_tuyen` (
  `ma_don_ung_tuyen` bigint(20) UNSIGNED NOT NULL,
  `ma_lop_hoc` bigint(20) UNSIGNED NOT NULL,
  `ma_gia_su` bigint(20) UNSIGNED NOT NULL,
  `loi_nhan` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','duoc_chon','tu_choi','da_rut') NOT NULL DEFAULT 'cho_duyet',
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `don_ung_tuyen`
--

INSERT INTO `don_ung_tuyen` (`ma_don_ung_tuyen`, `ma_lop_hoc`, `ma_gia_su`, `loi_nhan`, `trang_thai`, `ngay_tao`) VALUES
(1, 2, 4, 'Em có IELTS 7.5, từng ôn thi THPT Quốc gia môn Tiếng Anh.', 'cho_duyet', '2026-12-15 13:28:02'),
(2, 2, 2, 'Em có thể hỗ trợ kèm thêm kỹ năng làm bài trắc nghiệm và từ vựng.', 'cho_duyet', '2026-12-15 13:28:02'),
(3, 3, 3, 'Em đạt giải Nhì HSG Quốc gia Vật lý, nhận kèm lớp 11 khu vực Cầu Giấy.', 'duoc_chon', '2026-12-15 13:28:02'),
(4, 3, 2, 'Em xin ứng tuyển lớp Vật lý 11 tối thứ 4.', 'tu_choi', '2026-12-15 13:28:02'),
(5, 4, 2, 'Em là sinh viên Sư phạm Toán, nhận dạy lớp Toán 10 nâng cao tại Thanh Xuân.', 'duoc_chon', '2026-12-15 13:28:02'),
(6, 5, 4, 'Em nhận dạy giao tiếp Tiếng Anh online cho bé lớp 7.', 'duoc_chon', '2026-12-15 13:28:02'),
(7, 6, 3, 'Em đăng ký nhận dạy lớp Hóa 11 khu vực Hai Bà Trưng.', 'duoc_chon', '2026-12-15 13:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `gia_su_mon_hoc`
--

CREATE TABLE `gia_su_mon_hoc` (
  `ma_ho_so` bigint(20) UNSIGNED NOT NULL,
  `ma_mon_hoc` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gia_su_mon_hoc`
--

INSERT INTO `gia_su_mon_hoc` (`ma_ho_so`, `ma_mon_hoc`) VALUES
(1, 1),
(1, 3),
(2, 1),
(2, 3),
(3, 2),
(3, 5),
(4, 1),
(4, 2),
(5, 4);

-- --------------------------------------------------------

--
-- Table structure for table `hoan_phi`
--

CREATE TABLE `hoan_phi` (
  `ma_hoan_phi` bigint(20) UNSIGNED NOT NULL,
  `ma_thanh_toan` bigint(20) UNSIGNED NOT NULL,
  `so_tien_hoan` decimal(12,2) NOT NULL,
  `ly_do_hoan` text NOT NULL,
  `trang_thai` enum('cho_duyet','da_hoan_tien','tu_choi') NOT NULL DEFAULT 'cho_duyet',
  `ly_do_tu_choi` text DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hoan_phi`
--

INSERT INTO `hoan_phi` (`ma_hoan_phi`, `ma_thanh_toan`, `so_tien_hoan`, `ly_do_hoan`, `trang_thai`, `ly_do_tu_choi`, `ngay_tao`) VALUES
(1, 4, 550000.00, 'Phụ huynh báo hủy lớp trước buổi học đầu tiên do thay đổi lịch học trên trường.', 'cho_duyet', NULL, '2026-12-15 13:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `ho_so_gia_su`
--

CREATE TABLE `ho_so_gia_su` (
  `ma_ho_so` bigint(20) UNSIGNED NOT NULL,
  `mataikhoan` bigint(20) UNSIGNED NOT NULL,
  `truong_hoc` varchar(150) DEFAULT NULL,
  `chuyen_nganh` varchar(100) DEFAULT NULL,
  `nam_tot_nghiep` smallint(5) UNSIGNED DEFAULT NULL,
  `anh_minh_chung` varchar(255) DEFAULT NULL COMMENT 'Ảnh thẻ sinh viên hoặc bằng cấp',
  `gioi_thieu` text DEFAULT NULL,
  `hinh_thuc_day` enum('truc_tiep','truc_tuyen','ca_hai') NOT NULL DEFAULT 'ca_hai' COMMENT 'Hình thức gia sư có thể dạy',
  `trang_thai_duyet` enum('cho_duyet','da_duyet','tu_choi') NOT NULL DEFAULT 'cho_duyet',
  `ly_do_tu_choi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ho_so_gia_su`
--

INSERT INTO `ho_so_gia_su` (`ma_ho_so`, `mataikhoan`, `truong_hoc`, `chuyen_nganh`, `nam_tot_nghiep`, `anh_minh_chung`, `gioi_thieu`, `hinh_thuc_day`, `trang_thai_duyet`, `ly_do_tu_choi`) VALUES
(1, 2, 'Đại học Sư phạm Hà Nội', 'Sư phạm Toán học', 2025, 'documents/bangcap_gs1.jpg', 'Có 3 năm kinh nghiệm ôn thi vào lớp 10 và luyện thi THPT Quốc gia môn Toán, Lý.', 'ca_hai', 'da_duyet', NULL),
(2, 3, 'Đại học Bách khoa Hà Nội', 'Khoa học Máy tính', 2025, 'documents/bangcap_gs2.jpg', 'Giải Nhì HSG Quốc gia Vật lý, chuyên luyện thi Đại học môn Toán và Vật lý.', 'truc_tiep', 'da_duyet', NULL),
(3, 4, 'Đại học Ngoại ngữ - ĐHQGHN', 'Ngôn ngữ Anh', 2026, 'documents/bangcap_gs3.jpg', 'IELTS 7.5, chuyên kèm Tiếng Anh giao tiếp và luyện thi học sinh giỏi.', 'truc_tuyen', 'da_duyet', NULL),
(4, 5, 'Đại học Kinh tế Quốc dân', 'Kinh tế Quốc tế', 2026, 'documents/bangcap_gs4.jpg', 'Chuyên kèm Toán và Tiếng Anh cấp 2, cấp 3, phương pháp giảng dễ hiểu.', 'ca_hai', 'cho_duyet', NULL),
(5, 6, 'Đại học Khoa học Tự nhiên - ĐHQGHN', 'Hóa học', 2026, 'documents/bangcap_gs5.jpg', 'Có kinh nghiệm kèm Hóa học mất gốc và ôn thi THPT Quốc gia.', 'truc_tuyen', 'cho_duyet', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lich_hoc`
--

CREATE TABLE `lich_hoc` (
  `ma_lich_hoc` bigint(20) UNSIGNED NOT NULL,
  `ma_lop_hoc` bigint(20) UNSIGNED NOT NULL,
  `thu_trong_tuan` enum('thu_2','thu_3','thu_4','thu_5','thu_6','thu_7','chu_nhat') NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL
) ;

--
-- Dumping data for table `lich_hoc`
--

INSERT INTO `lich_hoc` (`ma_lich_hoc`, `ma_lop_hoc`, `thu_trong_tuan`, `gio_bat_dau`, `gio_ket_thuc`) VALUES
(1, 1, 'thu_2', '19:00:00', '21:00:00'),
(2, 1, 'thu_5', '19:00:00', '21:00:00'),
(3, 2, 'thu_3', '20:00:00', '21:30:00'),
(4, 2, 'thu_6', '20:00:00', '21:30:00'),
(5, 3, 'thu_4', '18:30:00', '20:30:00'),
(6, 4, 'thu_2', '18:00:00', '19:30:00'),
(7, 4, 'thu_4', '18:00:00', '19:30:00'),
(8, 4, 'thu_6', '18:00:00', '19:30:00'),
(9, 5, 'thu_7', '09:00:00', '10:30:00'),
(10, 6, 'chu_nhat', '14:00:00', '16:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `lop_hoc`
--

CREATE TABLE `lop_hoc` (
  `ma_lop_hoc` bigint(20) UNSIGNED NOT NULL,
  `ma_phu_huynh` bigint(20) UNSIGNED NOT NULL,
  `ma_mon_hoc` bigint(20) UNSIGNED NOT NULL,
  `ma_gia_su_duoc_giao` bigint(20) UNSIGNED DEFAULT NULL,
  `tieu_de` varchar(200) NOT NULL,
  `khoi_lop` varchar(50) NOT NULL,
  `hinh_thuc_day` enum('truc_tiep','truc_tuyen','ca_hai') NOT NULL DEFAULT 'truc_tiep' COMMENT 'Học tại nhà, trực tuyến hoặc cả hai',
  `quan_huyen` varchar(100) DEFAULT NULL COMMENT 'Hiển thị công khai, có thể để trống nếu học trực tuyến',
  `dia_chi_rieng_tu` varchar(255) DEFAULT NULL COMMENT 'Chỉ mở khi lớp ở trạng thái dang_day, để trống nếu học trực tuyến',
  `muc_gia` decimal(12,2) NOT NULL,
  `don_vi_gia` enum('theo_buoi','theo_thang') NOT NULL DEFAULT 'theo_buoi',
  `yeu_cau_them` text DEFAULT NULL,
  `trang_thai` enum('cho_duyet','da_dang','cho_dong_phi','dang_day','hoan_thanh','tu_choi','da_huy') NOT NULL DEFAULT 'cho_duyet',
  `ly_do_tu_choi` text DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lop_hoc`
--

INSERT INTO `lop_hoc` (`ma_lop_hoc`, `ma_phu_huynh`, `ma_mon_hoc`, `ma_gia_su_duoc_giao`, `tieu_de`, `khoi_lop`, `hinh_thuc_day`, `quan_huyen`, `dia_chi_rieng_tu`, `muc_gia`, `don_vi_gia`, `yeu_cau_them`, `trang_thai`, `ly_do_tu_choi`, `ngay_tao`, `deleted_at`) VALUES
(1, 7, 1, NULL, 'Tìm gia sư Toán lớp 9 ôn thi vào 10', 'Lớp 9', 'truc_tiep', 'Đống Đa', 'Số 12 Chùa Bộc, Đống Đa, Hà Nội', 200000.00, 'theo_buoi', 'Ưu tiên sinh viên Sư phạm, dạy chắc hình học.', 'cho_duyet', NULL, '2026-12-15 13:28:02', NULL),
(2, 7, 2, NULL, 'Gia sư Tiếng Anh lớp 12 luyện thi Đại học', 'Lớp 12', 'truc_tuyen', NULL, NULL, 250000.00, 'theo_buoi', 'Học qua Zoom, có giáo trình luyện đề.', 'da_dang', NULL, '2026-12-15 13:28:02', NULL),
(3, 8, 3, 3, 'Kèm Vật lý lớp 11 mất gốc tại nhà', 'Lớp 11', 'truc_tiep', 'Cầu Giấy', 'Ngõ 68 Xuân Thủy, Cầu Giấy, Hà Nội', 220000.00, 'theo_buoi', 'Kiên nhẫn, giảng chậm dễ hiểu.', 'cho_dong_phi', NULL, '2026-12-15 13:28:02', NULL),
(4, 7, 1, 2, 'Gia sư Toán lớp 10 nâng cao', 'Lớp 10', 'truc_tiep', 'Thanh Xuân', 'Số 25 Nguyễn Trãi, Thanh Xuân, Hà Nội', 2400000.00, 'theo_thang', 'Dạy 3 buổi/tuần, kèm sát bài tập trên lớp.', 'dang_day', NULL, '2026-12-15 13:28:02', NULL),
(5, 8, 2, 4, 'Luyện giao tiếp Tiếng Anh cơ bản cho học sinh lớp 7', 'Lớp 7', 'truc_tuyen', NULL, NULL, 180000.00, 'theo_buoi', 'Luyện phát âm và phản xạ giao tiếp.', 'hoan_thanh', NULL, '2026-12-15 13:28:02', NULL),
(6, 8, 4, 3, 'Tìm gia sư Hóa học lớp 11 (Hủy do đổi lịch học)', 'Lớp 11', 'truc_tiep', 'Hai Bà Trưng', 'Số 40 Bạch Mai, Hai Bà Trưng, Hà Nội', 200000.00, 'theo_buoi', 'Học sinh trùng lịch học đội tuyển nên hủy lớp.', 'da_huy', NULL, '2026-12-15 13:28:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_12_09_042042_create_notifications_table', 1),
(2, '2026_12_09_225000_create_password_reset_tokens_table', 2),
(3, '2026_12_09_120000_add_deleted_at_to_mon_hoc_table', 3),
(4, '2026_12_09_120001_add_deleted_at_to_lop_hoc_table', 3),
(5, '2026_12_09_120002_move_cancelled_classes_to_trash', 3),
(6, '2026_12_09_220000_add_remember_token_to_tai_khoan_table', 3),
(7, '2026_12_09_224500_add_deleted_at_to_tai_khoan_table', 3),
(8, '2026_12_13_011200_add_rejection_reasons_to_payments_and_refunds', 3);

-- --------------------------------------------------------

--
-- Table structure for table `mon_hoc`
--

CREATE TABLE `mon_hoc` (
  `ma_mon_hoc` bigint(20) UNSIGNED NOT NULL,
  `ten_mon_hoc` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mon_hoc`
--

INSERT INTO `mon_hoc` (`ma_mon_hoc`, `ten_mon_hoc`, `mo_ta`, `deleted_at`) VALUES
(1, 'Toán học', 'Toán tiểu học, THCS, THPT và ôn thi đại học', NULL),
(2, 'Tiếng Anh', 'Tiếng Anh giao tiếp, ngữ pháp và luyện thi IELTS', NULL),
(3, 'Vật lý', 'Vật lý THCS và THPT', NULL),
(4, 'Hóa học', 'Hóa học THCS và THPT', NULL),
(5, 'Ngữ văn', 'Ngữ văn THCS, THPT và luyện viết', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `nhat_ky_hoat_dong`
--

CREATE TABLE `nhat_ky_hoat_dong` (
  `ma_nhat_ky` bigint(20) UNSIGNED NOT NULL,
  `mataikhoan` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'Mã Admin thực hiện thao tác (NULL nếu tài khoản bị xóa)',
  `hanh_dong` varchar(100) NOT NULL COMMENT 'VD: duyet_ho_so, ghep_lop, xac_nhan_thanh_toan, khoa_tai_khoan',
  `doi_tuong` varchar(100) NOT NULL COMMENT 'VD: HoSoGiaSu #1, LopHoc #3, ThanhToan #2',
  `mo_ta` text DEFAULT NULL COMMENT 'Chi tiết hành động thực hiện',
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quyen_han`
--

CREATE TABLE `quyen_han` (
  `ma_quyen` bigint(20) UNSIGNED NOT NULL,
  `ten_quyen` varchar(100) NOT NULL,
  `nhom_chuc_nang` enum('tong_quan','nguoi_dung','vai_tro','mon_hoc','gia_su','lop_hoc','thanh_toan','hoan_phi') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quyen_han`
--

INSERT INTO `quyen_han` (`ma_quyen`, `ten_quyen`, `nhom_chuc_nang`) VALUES
(1, 'tong_quan.xem', 'tong_quan'),
(2, 'nguoi_dung.quan_ly', 'nguoi_dung'),
(3, 'vai_tro.phan_quyen', 'vai_tro'),
(4, 'mon_hoc.quan_ly', 'mon_hoc'),
(5, 'gia_su.duyet', 'gia_su'),
(6, 'lop_hoc.duyet', 'lop_hoc'),
(7, 'lop_hoc.ghep_lop', 'lop_hoc'),
(8, 'thanh_toan.xac_nhan', 'thanh_toan'),
(9, 'hoan_phi.xu_ly', 'hoan_phi');

-- --------------------------------------------------------

--
-- Table structure for table `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `mataikhoan` bigint(20) UNSIGNED NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `trang_thai` enum('hoat_dong','bi_khoa') NOT NULL DEFAULT 'hoat_dong',
  `ngay_tao` timestamp NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tai_khoan`
--

INSERT INTO `tai_khoan` (`mataikhoan`, `ho_ten`, `email`, `mat_khau`, `so_dien_thoai`, `anh_dai_dien`, `trang_thai`, `ngay_tao`, `deleted_at`, `remember_token`) VALUES
(1, 'Triệu Thu Hương (Admin)', 'trungtameduconnect@gmail.com', '$2y$12$FBwkailHP/vOIG4dOdBMsOmhxPoH3Wk9RjG2/nICGrpjySAFhAqL.', '0901000001', NULL, 'hoat_dong', '2026-12-04 12:12:29', NULL, NULL),
(2, 'Hoàng Văn A', 'hoangvana@gmail.com', '$2y$12$iR8Wj0XgOCz0V.b6eiMS/uDrL2MZSR3Lzqth0ZLIj27qYMr.JmflO', '0901000011', 'avatar/avt_gs1.jpg', 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL),
(3, 'Hoàng Văn B', 'hoangvanb@gmail.com', '$2y$12$SfPUGGLtRq8wFZIZtpHdWewfWdnL9dAiSgwBzcgAJPD8yiNRZhlhq', '0901000012', 'avatar/avt_gs2.jpg', 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL),
(4, 'Hoàng Thị A', 'hoangthia@gmail.com', '$2y$12$FGHjjTeeNmzd4W56uUGGsOf8ASf3O4DXmCTLYvcxMBQws4xmUzfVq', '0901000013', 'avatar/avt_gs3.jpg', 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL),
(5, 'Hoàng Thị B', 'hoangthib@gmail.com', '$2y$12$7SQjcFSbluoQV7VUvB0JSOD/UmLG4P1BQ1PCuNzpvAZOJMdrpbqT2', '0901000014', 'avatar/avt_gs4.jpg', 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL),
(6, 'Hoàng Thị C', 'hoangthic@gmail.com', '$2y$12$5VKLdw3E7QtpxWevvZfX9OKN6UfMMejRxSzwcqs2iOMxNtS8xSmj2', '0901000015', 'avatar/avt_gs5.jpg', 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL),
(7, 'Nguyễn Thị Lan', 'nguyenthilan@gmail.com', '$2y$12$l6yplsGoReGQrlnIYZviN.TQ5o6SwNse7QHdpe9LuQxxOWLOeVIhy', '0902000001', NULL, 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL),
(8, 'Trần Văn Minh', 'tranvanminh@gmail.com', '$2y$12$KBotcDZSxiGTGg4RIH36JelDO4odfdnjDZ6tXzxHR.fz/2muNjrHi', '0902000002', NULL, 'hoat_dong', '2026-12-15 13:28:02', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tai_khoan_vai_tro`
--

CREATE TABLE `tai_khoan_vai_tro` (
  `mataikhoan` bigint(20) UNSIGNED NOT NULL,
  `ma_vai_tro` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tai_khoan_vai_tro`
--

INSERT INTO `tai_khoan_vai_tro` (`mataikhoan`, `ma_vai_tro`) VALUES
(1, 1),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 3),
(8, 3);

-- --------------------------------------------------------

--
-- Table structure for table `thanh_toan`
--

CREATE TABLE `thanh_toan` (
  `ma_thanh_toan` bigint(20) UNSIGNED NOT NULL,
  `ma_lop_hoc` bigint(20) UNSIGNED NOT NULL,
  `ma_gia_su` bigint(20) UNSIGNED NOT NULL,
  `so_tien` decimal(12,2) NOT NULL,
  `phuong_thuc` enum('chuyen_khoan','tien_mat','vi_dien_tu') NOT NULL DEFAULT 'chuyen_khoan',
  `ma_giao_dich` varchar(100) DEFAULT NULL,
  `anh_bien_lai` varchar(255) DEFAULT NULL,
  `trang_thai` enum('cho_thanh_toan','cho_xac_nhan','da_xac_nhan','that_bai') NOT NULL DEFAULT 'cho_thanh_toan',
  `ly_do_tu_choi` text DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `thanh_toan`
--

INSERT INTO `thanh_toan` (`ma_thanh_toan`, `ma_lop_hoc`, `ma_gia_su`, `so_tien`, `phuong_thuc`, `ma_giao_dich`, `anh_bien_lai`, `trang_thai`, `ly_do_tu_choi`, `ngay_tao`) VALUES
(1, 3, 3, 600000.00, 'chuyen_khoan', 'VCB2026121501', NULL, 'cho_xac_nhan', NULL, '2026-12-15 13:28:02'),
(2, 4, 2, 800000.00, 'chuyen_khoan', 'VCB2026121002', NULL, 'da_xac_nhan', NULL, '2026-12-15 13:28:02'),
(3, 5, 4, 500000.00, 'vi_dien_tu', 'MOMO2026120103', NULL, 'da_xac_nhan', NULL, '2026-12-15 13:28:02'),
(4, 6, 3, 550000.00, 'chuyen_khoan', 'VCB2026120504', NULL, 'da_xac_nhan', NULL, '2026-12-15 13:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `vai_tro`
--

CREATE TABLE `vai_tro` (
  `ma_vai_tro` bigint(20) UNSIGNED NOT NULL,
  `ten_vai_tro` varchar(50) NOT NULL COMMENT 'Quản trị viên, Gia sư, Phụ huynh...'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vai_tro`
--

INSERT INTO `vai_tro` (`ma_vai_tro`, `ten_vai_tro`) VALUES
(4, 'Duyệt hồ sơ gia sư'),
(2, 'Gia sư'),
(6, 'Nhân viên #16'),
(3, 'Phụ huynh'),
(5, 'Quản lý môn học và lớp học'),
(1, 'Quản trị viên');

-- --------------------------------------------------------

--
-- Table structure for table `vai_tro_quyen_han`
--

CREATE TABLE `vai_tro_quyen_han` (
  `ma_vai_tro` bigint(20) UNSIGNED NOT NULL,
  `ma_quyen` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vai_tro_quyen_han`
--

INSERT INTO `vai_tro_quyen_han` (`ma_vai_tro`, `ma_quyen`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(4, 5),
(5, 4),
(5, 6),
(5, 7),
(6, 4),
(6, 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD PRIMARY KEY (`ma_danh_gia`),
  ADD UNIQUE KEY `ma_lop_hoc` (`ma_lop_hoc`),
  ADD KEY `fk_dg_ph` (`ma_phu_huynh`),
  ADD KEY `fk_dg_gs` (`ma_gia_su`);

--
-- Indexes for table `don_ung_tuyen`
--
ALTER TABLE `don_ung_tuyen`
  ADD PRIMARY KEY (`ma_don_ung_tuyen`),
  ADD UNIQUE KEY `uq_lop_gia_su` (`ma_lop_hoc`,`ma_gia_su`),
  ADD KEY `fk_dut_gs` (`ma_gia_su`);

--
-- Indexes for table `gia_su_mon_hoc`
--
ALTER TABLE `gia_su_mon_hoc`
  ADD PRIMARY KEY (`ma_ho_so`,`ma_mon_hoc`),
  ADD KEY `fk_gsmh_mh` (`ma_mon_hoc`);

--
-- Indexes for table `hoan_phi`
--
ALTER TABLE `hoan_phi`
  ADD PRIMARY KEY (`ma_hoan_phi`),
  ADD KEY `fk_hp_tt` (`ma_thanh_toan`);

--
-- Indexes for table `ho_so_gia_su`
--
ALTER TABLE `ho_so_gia_su`
  ADD PRIMARY KEY (`ma_ho_so`),
  ADD UNIQUE KEY `mataikhoan` (`mataikhoan`);

--
-- Indexes for table `lich_hoc`
--
ALTER TABLE `lich_hoc`
  ADD PRIMARY KEY (`ma_lich_hoc`),
  ADD KEY `fk_lich_lh` (`ma_lop_hoc`);

--
-- Indexes for table `lop_hoc`
--
ALTER TABLE `lop_hoc`
  ADD PRIMARY KEY (`ma_lop_hoc`),
  ADD KEY `fk_lh_ph` (`ma_phu_huynh`),
  ADD KEY `fk_lh_mh` (`ma_mon_hoc`),
  ADD KEY `fk_lh_gs` (`ma_gia_su_duoc_giao`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mon_hoc`
--
ALTER TABLE `mon_hoc`
  ADD PRIMARY KEY (`ma_mon_hoc`),
  ADD UNIQUE KEY `ten_mon_hoc` (`ten_mon_hoc`);

--
-- Indexes for table `nhat_ky_hoat_dong`
--
ALTER TABLE `nhat_ky_hoat_dong`
  ADD PRIMARY KEY (`ma_nhat_ky`),
  ADD KEY `fk_nkhd_tk` (`mataikhoan`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `quyen_han`
--
ALTER TABLE `quyen_han`
  ADD PRIMARY KEY (`ma_quyen`),
  ADD UNIQUE KEY `ten_quyen` (`ten_quyen`);

--
-- Indexes for table `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`mataikhoan`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `so_dien_thoai` (`so_dien_thoai`);

--
-- Indexes for table `tai_khoan_vai_tro`
--
ALTER TABLE `tai_khoan_vai_tro`
  ADD PRIMARY KEY (`mataikhoan`,`ma_vai_tro`),
  ADD KEY `fk_tkvt_vt` (`ma_vai_tro`);

--
-- Indexes for table `thanh_toan`
--
ALTER TABLE `thanh_toan`
  ADD PRIMARY KEY (`ma_thanh_toan`),
  ADD KEY `fk_tt_lh` (`ma_lop_hoc`),
  ADD KEY `fk_tt_gs` (`ma_gia_su`);

--
-- Indexes for table `vai_tro`
--
ALTER TABLE `vai_tro`
  ADD PRIMARY KEY (`ma_vai_tro`),
  ADD UNIQUE KEY `ten_vai_tro` (`ten_vai_tro`);

--
-- Indexes for table `vai_tro_quyen_han`
--
ALTER TABLE `vai_tro_quyen_han`
  ADD PRIMARY KEY (`ma_vai_tro`,`ma_quyen`),
  ADD KEY `fk_vtqh_qh` (`ma_quyen`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `danh_gia`
--
ALTER TABLE `danh_gia`
  MODIFY `ma_danh_gia` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `don_ung_tuyen`
--
ALTER TABLE `don_ung_tuyen`
  MODIFY `ma_don_ung_tuyen` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `hoan_phi`
--
ALTER TABLE `hoan_phi`
  MODIFY `ma_hoan_phi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ho_so_gia_su`
--
ALTER TABLE `ho_so_gia_su`
  MODIFY `ma_ho_so` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lich_hoc`
--
ALTER TABLE `lich_hoc`
  MODIFY `ma_lich_hoc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lop_hoc`
--
ALTER TABLE `lop_hoc`
  MODIFY `ma_lop_hoc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mon_hoc`
--
ALTER TABLE `mon_hoc`
  MODIFY `ma_mon_hoc` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `nhat_ky_hoat_dong`
--
ALTER TABLE `nhat_ky_hoat_dong`
  MODIFY `ma_nhat_ky` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `quyen_han`
--
ALTER TABLE `quyen_han`
  MODIFY `ma_quyen` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tai_khoan`
--
ALTER TABLE `tai_khoan`
  MODIFY `mataikhoan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `thanh_toan`
--
ALTER TABLE `thanh_toan`
  MODIFY `ma_thanh_toan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vai_tro`
--
ALTER TABLE `vai_tro`
  MODIFY `ma_vai_tro` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `danh_gia`
--
ALTER TABLE `danh_gia`
  ADD CONSTRAINT `fk_dg_gs` FOREIGN KEY (`ma_gia_su`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dg_lh` FOREIGN KEY (`ma_lop_hoc`) REFERENCES `lop_hoc` (`ma_lop_hoc`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dg_ph` FOREIGN KEY (`ma_phu_huynh`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE CASCADE;

--
-- Constraints for table `don_ung_tuyen`
--
ALTER TABLE `don_ung_tuyen`
  ADD CONSTRAINT `fk_dut_gs` FOREIGN KEY (`ma_gia_su`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dut_lh` FOREIGN KEY (`ma_lop_hoc`) REFERENCES `lop_hoc` (`ma_lop_hoc`) ON DELETE CASCADE;

--
-- Constraints for table `gia_su_mon_hoc`
--
ALTER TABLE `gia_su_mon_hoc`
  ADD CONSTRAINT `fk_gsmh_hs` FOREIGN KEY (`ma_ho_so`) REFERENCES `ho_so_gia_su` (`ma_ho_so`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_gsmh_mh` FOREIGN KEY (`ma_mon_hoc`) REFERENCES `mon_hoc` (`ma_mon_hoc`) ON DELETE CASCADE;

--
-- Constraints for table `hoan_phi`
--
ALTER TABLE `hoan_phi`
  ADD CONSTRAINT `fk_hp_tt` FOREIGN KEY (`ma_thanh_toan`) REFERENCES `thanh_toan` (`ma_thanh_toan`);

--
-- Constraints for table `ho_so_gia_su`
--
ALTER TABLE `ho_so_gia_su`
  ADD CONSTRAINT `fk_hsgs_tk` FOREIGN KEY (`mataikhoan`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE CASCADE;

--
-- Constraints for table `lich_hoc`
--
ALTER TABLE `lich_hoc`
  ADD CONSTRAINT `fk_lich_lh` FOREIGN KEY (`ma_lop_hoc`) REFERENCES `lop_hoc` (`ma_lop_hoc`) ON DELETE CASCADE;

--
-- Constraints for table `lop_hoc`
--
ALTER TABLE `lop_hoc`
  ADD CONSTRAINT `fk_lh_gs` FOREIGN KEY (`ma_gia_su_duoc_giao`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_lh_mh` FOREIGN KEY (`ma_mon_hoc`) REFERENCES `mon_hoc` (`ma_mon_hoc`),
  ADD CONSTRAINT `fk_lh_ph` FOREIGN KEY (`ma_phu_huynh`) REFERENCES `tai_khoan` (`mataikhoan`);

--
-- Constraints for table `nhat_ky_hoat_dong`
--
ALTER TABLE `nhat_ky_hoat_dong`
  ADD CONSTRAINT `fk_nkhd_tk` FOREIGN KEY (`mataikhoan`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE SET NULL;

--
-- Constraints for table `tai_khoan_vai_tro`
--
ALTER TABLE `tai_khoan_vai_tro`
  ADD CONSTRAINT `fk_tkvt_tk` FOREIGN KEY (`mataikhoan`) REFERENCES `tai_khoan` (`mataikhoan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tkvt_vt` FOREIGN KEY (`ma_vai_tro`) REFERENCES `vai_tro` (`ma_vai_tro`) ON DELETE CASCADE;

--
-- Constraints for table `thanh_toan`
--
ALTER TABLE `thanh_toan`
  ADD CONSTRAINT `fk_tt_gs` FOREIGN KEY (`ma_gia_su`) REFERENCES `tai_khoan` (`mataikhoan`),
  ADD CONSTRAINT `fk_tt_lh` FOREIGN KEY (`ma_lop_hoc`) REFERENCES `lop_hoc` (`ma_lop_hoc`);

--
-- Constraints for table `vai_tro_quyen_han`
--
ALTER TABLE `vai_tro_quyen_han`
  ADD CONSTRAINT `fk_vtqh_qh` FOREIGN KEY (`ma_quyen`) REFERENCES `quyen_han` (`ma_quyen`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_vtqh_vt` FOREIGN KEY (`ma_vai_tro`) REFERENCES `vai_tro` (`ma_vai_tro`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
