CREATE DATABASE IF NOT EXISTS trung_tam_gia_su
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE trung_tam_gia_su;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS danh_gia;
DROP TABLE IF EXISTS hoan_phi;
DROP TABLE IF EXISTS thanh_toan;
DROP TABLE IF EXISTS don_ung_tuyen;
DROP TABLE IF EXISTS lich_hoc;
DROP TABLE IF EXISTS lop_hoc;
DROP TABLE IF EXISTS gia_su_mon_hoc;
DROP TABLE IF EXISTS mon_hoc;
DROP TABLE IF EXISTS ho_so_gia_su;
DROP TABLE IF EXISTS tai_khoan_vai_tro;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS nguoi_dung_vai_tro;
DROP TABLE IF EXISTS tai_khoan;
DROP TABLE IF EXISTS nguoi_dung;
DROP TABLE IF EXISTS vai_tro_quyen_han;
DROP TABLE IF EXISTS quyen_han;
DROP TABLE IF EXISTS vai_tro;

SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================================
-- NHÓM 1: TÀI KHOẢN & PHÂN QUYỀN (5 BẢNG)
-- ==========================================================

-- 1. Bảng vai_tro
CREATE TABLE vai_tro (
    ma_vai_tro BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_vai_tro VARCHAR(50) NOT NULL UNIQUE COMMENT 'Quản trị viên, Gia sư, Phụ huynh...'
) ENGINE=InnoDB;

-- 2. Bảng quyen_han
CREATE TABLE quyen_han (
    ma_quyen BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_quyen VARCHAR(100) NOT NULL UNIQUE,
    nhom_chuc_nang ENUM(
        'tong_quan', 'nguoi_dung', 'vai_tro', 'mon_hoc',
        'gia_su', 'lop_hoc', 'thanh_toan', 'hoan_phi'
    ) NOT NULL
) ENGINE=InnoDB;

-- 3. Bảng vai_tro_quyen_han (N-N)
CREATE TABLE vai_tro_quyen_han (
    ma_vai_tro BIGINT UNSIGNED NOT NULL,
    ma_quyen BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (ma_vai_tro, ma_quyen),
    CONSTRAINT fk_vtqh_vt FOREIGN KEY (ma_vai_tro) REFERENCES vai_tro(ma_vai_tro) ON DELETE CASCADE,
    CONSTRAINT fk_vtqh_qh FOREIGN KEY (ma_quyen) REFERENCES quyen_han(ma_quyen) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Bảng tai_khoan
CREATE TABLE tai_khoan (
    mataikhoan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    deleted_at TIMESTAMP NULL,
    so_dien_thoai VARCHAR(15) NOT NULL UNIQUE,
    anh_dai_dien VARCHAR(255) NULL,
    trang_thai ENUM('hoat_dong', 'bi_khoa') NOT NULL DEFAULT 'hoat_dong',
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- 5. Bảng tai_khoan_vai_tro (N-N)
CREATE TABLE tai_khoan_vai_tro (
    mataikhoan BIGINT UNSIGNED NOT NULL,
    ma_vai_tro BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (mataikhoan, ma_vai_tro),
    CONSTRAINT fk_tkvt_tk FOREIGN KEY (mataikhoan) REFERENCES tai_khoan(mataikhoan) ON DELETE CASCADE,
    CONSTRAINT fk_tkvt_vt FOREIGN KEY (ma_vai_tro) REFERENCES vai_tro(ma_vai_tro) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- NHÓM 2: HỒ SƠ GIA SƯ & MÔN HỌC (3 BẢNG)
-- ==========================================================

-- 6. Bảng ho_so_gia_su (1-1 với tai_khoan)
CREATE TABLE ho_so_gia_su (
    ma_ho_so BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mataikhoan BIGINT UNSIGNED NOT NULL UNIQUE,
    truong_hoc VARCHAR(150) NULL,
    chuyen_nganh VARCHAR(100) NULL,
    nam_tot_nghiep SMALLINT UNSIGNED NULL,
    anh_minh_chung VARCHAR(255) NULL COMMENT 'Ảnh thẻ sinh viên hoặc bằng cấp',
    gioi_thieu TEXT NULL,
    hinh_thuc_day ENUM('truc_tiep', 'truc_tuyen', 'ca_hai') NOT NULL DEFAULT 'ca_hai' COMMENT 'Hình thức gia sư có thể dạy',
    trang_thai_duyet ENUM('cho_duyet', 'da_duyet', 'tu_choi') NOT NULL DEFAULT 'cho_duyet',
    ly_do_tu_choi TEXT NULL,
    CONSTRAINT fk_hsgs_tk FOREIGN KEY (mataikhoan) REFERENCES tai_khoan(mataikhoan) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Bảng mon_hoc
CREATE TABLE mon_hoc (
    ma_mon_hoc BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten_mon_hoc VARCHAR(100) NOT NULL UNIQUE,
    mo_ta TEXT NULL,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- 8. Bảng gia_su_mon_hoc (N-N)
CREATE TABLE gia_su_mon_hoc (
    ma_ho_so BIGINT UNSIGNED NOT NULL,
    ma_mon_hoc BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (ma_ho_so, ma_mon_hoc),
    CONSTRAINT fk_gsmh_hs FOREIGN KEY (ma_ho_so) REFERENCES ho_so_gia_su(ma_ho_so) ON DELETE CASCADE,
    CONSTRAINT fk_gsmh_mh FOREIGN KEY (ma_mon_hoc) REFERENCES mon_hoc(ma_mon_hoc) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- NHÓM 3: LỚP HỌC, LỊCH HỌC & ỨNG TUYỂN (3 BẢNG)
-- ==========================================================

-- 9. Bảng lop_hoc
CREATE TABLE lop_hoc (
    ma_lop_hoc BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_phu_huynh BIGINT UNSIGNED NOT NULL,
    ma_mon_hoc BIGINT UNSIGNED NOT NULL,
    ma_gia_su_duoc_giao BIGINT UNSIGNED NULL,
    tieu_de VARCHAR(200) NOT NULL,
    khoi_lop VARCHAR(50) NOT NULL,
    hinh_thuc_day ENUM('truc_tiep', 'truc_tuyen', 'ca_hai') NOT NULL DEFAULT 'truc_tiep' COMMENT 'Học tại nhà, trực tuyến hoặc cả hai',
    quan_huyen VARCHAR(100) NULL COMMENT 'Hiển thị công khai, có thể để trống nếu học trực tuyến',
    dia_chi_rieng_tu VARCHAR(255) NULL COMMENT 'Chỉ mở khi lớp ở trạng thái dang_day, để trống nếu học trực tuyến',
    muc_gia DECIMAL(12, 2) NOT NULL,
    don_vi_gia ENUM('theo_buoi', 'theo_thang') NOT NULL DEFAULT 'theo_buoi',
    yeu_cau_them TEXT NULL,
    trang_thai ENUM(
        'cho_duyet', 'da_dang', 'cho_dong_phi',
        'dang_day', 'hoan_thanh', 'tu_choi', 'da_huy'
    ) NOT NULL DEFAULT 'cho_duyet',
    ly_do_tu_choi TEXT NULL,
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    CONSTRAINT fk_lh_ph FOREIGN KEY (ma_phu_huynh) REFERENCES tai_khoan(mataikhoan) ON DELETE RESTRICT,
    CONSTRAINT fk_lh_mh FOREIGN KEY (ma_mon_hoc) REFERENCES mon_hoc(ma_mon_hoc) ON DELETE RESTRICT,
    CONSTRAINT fk_lh_gs FOREIGN KEY (ma_gia_su_duoc_giao) REFERENCES tai_khoan(mataikhoan) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 10. Bảng lich_hoc
CREATE TABLE lich_hoc (
    ma_lich_hoc BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_lop_hoc BIGINT UNSIGNED NOT NULL,
    thu_trong_tuan ENUM('thu_2', 'thu_3', 'thu_4', 'thu_5', 'thu_6', 'thu_7', 'chu_nhat') NOT NULL,
    gio_bat_dau TIME NOT NULL,
    gio_ket_thuc TIME NOT NULL,
    CONSTRAINT fk_lich_lh FOREIGN KEY (ma_lop_hoc) REFERENCES lop_hoc(ma_lop_hoc) ON DELETE CASCADE,
    CONSTRAINT chk_lich_gio CHECK (gio_ket_thuc > gio_bat_dau)
) ENGINE=InnoDB;

-- 11. Bảng don_ung_tuyen
CREATE TABLE don_ung_tuyen (
    ma_don_ung_tuyen BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_lop_hoc BIGINT UNSIGNED NOT NULL,
    ma_gia_su BIGINT UNSIGNED NOT NULL,
    loi_nhan TEXT NULL,
    trang_thai ENUM('cho_duyet', 'duoc_chon', 'tu_choi', 'da_rut') NOT NULL DEFAULT 'cho_duyet',
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_lop_gia_su (ma_lop_hoc, ma_gia_su),
    CONSTRAINT fk_dut_lh FOREIGN KEY (ma_lop_hoc) REFERENCES lop_hoc(ma_lop_hoc) ON DELETE CASCADE,
    CONSTRAINT fk_dut_gs FOREIGN KEY (ma_gia_su) REFERENCES tai_khoan(mataikhoan) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- NHÓM 4: THANH TOÁN, HOÀN PHÍ & ĐÁNH GIÁ (3 BẢNG)
-- ==========================================================

-- 12. Bảng thanh_toan
CREATE TABLE thanh_toan (
    ma_thanh_toan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_lop_hoc BIGINT UNSIGNED NOT NULL,
    ma_gia_su BIGINT UNSIGNED NOT NULL,
    so_tien DECIMAL(12, 2) NOT NULL,
    phuong_thuc ENUM('chuyen_khoan', 'tien_mat', 'vi_dien_tu') NOT NULL DEFAULT 'chuyen_khoan',
    ma_giao_dich VARCHAR(100) NULL,
    anh_bien_lai VARCHAR(255) NULL,
    trang_thai ENUM('cho_thanh_toan', 'cho_xac_nhan', 'da_xac_nhan', 'that_bai') NOT NULL DEFAULT 'cho_thanh_toan',
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tt_lh FOREIGN KEY (ma_lop_hoc) REFERENCES lop_hoc(ma_lop_hoc) ON DELETE RESTRICT,
    CONSTRAINT fk_tt_gs FOREIGN KEY (ma_gia_su) REFERENCES tai_khoan(mataikhoan) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 13. Bảng hoan_phi
CREATE TABLE hoan_phi (
    ma_hoan_phi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_thanh_toan BIGINT UNSIGNED NOT NULL,
    so_tien_hoan DECIMAL(12, 2) NOT NULL,
    ly_do_hoan TEXT NOT NULL,
    trang_thai ENUM('cho_duyet', 'da_hoan_tien', 'tu_choi') NOT NULL DEFAULT 'cho_duyet',
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_hp_tt FOREIGN KEY (ma_thanh_toan) REFERENCES thanh_toan(ma_thanh_toan) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 14. Bảng danh_gia
CREATE TABLE danh_gia (
    ma_danh_gia BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_lop_hoc BIGINT UNSIGNED NOT NULL UNIQUE COMMENT 'Mỗi lớp chỉ đánh giá 1 lần',
    ma_phu_huynh BIGINT UNSIGNED NOT NULL,
    ma_gia_su BIGINT UNSIGNED NOT NULL,
    so_sao TINYINT UNSIGNED NOT NULL CHECK (so_sao BETWEEN 1 AND 5),
    nhan_xet TEXT NULL,
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_dg_lh FOREIGN KEY (ma_lop_hoc) REFERENCES lop_hoc(ma_lop_hoc) ON DELETE CASCADE,
    CONSTRAINT fk_dg_ph FOREIGN KEY (ma_phu_huynh) REFERENCES tai_khoan(mataikhoan) ON DELETE CASCADE,
    CONSTRAINT fk_dg_gs FOREIGN KEY (ma_gia_su) REFERENCES tai_khoan(mataikhoan) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 15. Bảng nhật ký hoạt động
CREATE TABLE nhat_ky_hoat_dong (
    ma_nhat_ky BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mataikhoan BIGINT UNSIGNED NULL COMMENT 'Mã Admin thực hiện thao tác (NULL nếu tài khoản bị xóa)',
    hanh_dong VARCHAR(100) NOT NULL COMMENT 'VD: duyet_ho_so, ghep_lop, xac_nhan_thanh_toan, khoa_tai_khoan',
    doi_tuong VARCHAR(100) NOT NULL COMMENT 'VD: HoSoGiaSu #1, LopHoc #3, ThanhToan #2',
    mo_ta TEXT NULL COMMENT 'Chi tiết hành động thực hiện',
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_nkhd_tk FOREIGN KEY (mataikhoan)
        REFERENCES tai_khoan(mataikhoan) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 1. Thêm 3 vai trò mặc định
INSERT INTO vai_tro (ma_vai_tro, ten_vai_tro) VALUES
(1, 'Quản trị viên'),
(2, 'Gia sư'),
(3, 'Phụ huynh');

-- 2. Thêm danh sách mã quyền theo 8 nhóm chức năng
INSERT INTO quyen_han (ma_quyen, ten_quyen, nhom_chuc_nang) VALUES
(1, 'tong_quan.xem', 'tong_quan'),
(2, 'nguoi_dung.quan_ly', 'nguoi_dung'),
(3, 'vai_tro.phan_quyen', 'vai_tro'),
(4, 'mon_hoc.quan_ly', 'mon_hoc'),
(5, 'gia_su.duyet', 'gia_su'),
(6, 'lop_hoc.duyet', 'lop_hoc'),
(7, 'lop_hoc.ghep_lop', 'lop_hoc'),
(8, 'thanh_toan.xac_nhan', 'thanh_toan'),
(9, 'hoan_phi.xu_ly', 'hoan_phi');

-- 3. Gán toàn bộ quyền cho Quản trị viên (ma_vai_tro = 1)
INSERT INTO vai_tro_quyen_han (ma_vai_tro, ma_quyen) VALUES
(1,1), (1,2), (1,3), (1,4), (1,5), (1,6), (1,7), (1,8), (1,9);

-- 4. Thêm 3 tài khoản mẫu (Mật khẩu đều là: 12345678 đã băm Bcrypt)
INSERT INTO tai_khoan (mataikhoan, ho_ten, email, mat_khau, so_dien_thoai, trang_thai) VALUES
(1, 'Hoàng Thị Ngọc Linh (Admin)', 'admin@giasu.vn', '$2y$12$RJ8ssKZCaFNrdsH6TEwPGeGe1/p34IqFsMh6xjUqiITiXqtjRmWuq', '0901000001', 'hoat_dong'),
(2, 'Nguyễn Minh Tuấn (Gia sư)', 'giasu@giasu.vn', '$2y$12$RJ8ssKZCaFNrdsH6TEwPGeGe1/p34IqFsMh6xjUqiITiXqtjRmWuq', '0901000002', 'hoat_dong'),
(3, 'Trần Thu Hương (Phụ huynh)', 'phuhuynh@giasu.vn', '$2y$12$RJ8ssKZCaFNrdsH6TEwPGeGe1/p34IqFsMh6xjUqiITiXqtjRmWuq', '0901000003', 'hoat_dong');

-- 5. Gán vai trò tương ứng cho 3 tài khoản
INSERT INTO tai_khoan_vai_tro (mataikhoan, ma_vai_tro) VALUES
(1, 1),
(2, 2),
(3, 3);

-- 6. Thêm danh mục môn học mẫu
INSERT INTO mon_hoc (ma_mon_hoc, ten_mon_hoc, mo_ta) VALUES
(1, 'Toán học', 'Toán tiểu học, THCS, THPT và ôn thi đại học'),
(2, 'Tiếng Anh', 'Tiếng Anh giao tiếp, ngữ pháp và luyện thi IELTS'),
(3, 'Vật lý', 'Vật lý THCS và THPT'),
(4, 'Hóa học', 'Hóa học THCS và THPT'),
(5, 'Ngữ văn', 'Ngữ văn THCS, THPT và luyện viết');

-- 0. Thêm 1 tài khoản gia sư thứ hai (để có cả gia sư Đã duyệt và Chờ duyệt)
INSERT IGNORE INTO tai_khoan (mataikhoan, ho_ten, email, mat_khau, so_dien_thoai, trang_thai) VALUES
(4, 'Lê Thu Trang (Gia sư)', 'giasu2@giasu.vn', '$2y$12$RJ8ssKZCaFNrdsH6TEwPGeGe1/p34IqFsMh6xjUqiITiXqtjRmWuq', '0901000004', 'hoat_dong');

INSERT IGNORE INTO tai_khoan_vai_tro (mataikhoan, ma_vai_tro) VALUES
(4, 2);

-- 1. Bảng ho_so_gia_su (1 hồ sơ đã duyệt, 1 hồ sơ chờ duyệt)
INSERT IGNORE INTO ho_so_gia_su (
    ma_ho_so, mataikhoan, truong_hoc, chuyen_nganh, nam_tot_nghiep,
    anh_minh_chung, gioi_thieu, hinh_thuc_day, trang_thai_duyet, ly_do_tu_choi
) VALUES
(1, 2, 'Đại học Sư phạm Hà Nội', 'Sư phạm Toán học', 2025, 'documents/the_sv_tuan.jpg', 'Có 3 năm kinh nghiệm ôn thi vào lớp 10 và luyện thi THPT Quốc gia môn Toán, Lý.', 'ca_hai', 'da_duyet', NULL),
(2, 4, 'Đại học Ngoại ngữ - ĐHQGHN', 'Ngôn ngữ Anh', 2026, 'documents/the_sv_trang.jpg', 'IELTS 7.5, chuyên kèm Tiếng Anh giao tiếp và luyện thi học sinh giỏi.', 'truc_tuyen', 'cho_duyet', NULL);

-- 2. Bảng gia_su_mon_hoc (Gắn môn dạy cho 2 gia sư)
INSERT IGNORE INTO gia_su_mon_hoc (ma_ho_so, ma_mon_hoc) VALUES
(1, 1), -- Tuấn dạy Toán
(1, 3), -- Tuấn dạy Vật lý
(2, 2), -- Trang dạy Tiếng Anh
(2, 5); -- Trang dạy Ngữ văn

-- 3. Bảng lop_hoc (Đủ các trạng thái: da_dang, cho_duyet, cho_dong_phi, dang_day, da_huy)
INSERT IGNORE INTO lop_hoc (
    ma_lop_hoc, ma_phu_huynh, ma_mon_hoc, ma_gia_su_duoc_giao,
    tieu_de, khoi_lop, hinh_thuc_day, quan_huyen, dia_chi_rieng_tu,
    muc_gia, don_vi_gia, yeu_cau_them, trang_thai, ly_do_tu_choi
) VALUES
(1, 3, 1, NULL, 'Tìm gia sư Toán lớp 9 ôn thi vào 10', 'Lớp 9', 'truc_tiep', 'Đống Đa', 'Số 12 Chùa Bộc, Đống Đa, Hà Nội', 200000, 'theo_buoi', 'Ưu tiên sinh viên sư phạm, dạy chắc kiến thức hình học.', 'da_dang', NULL),
(2, 3, 2, NULL, 'Gia sư Tiếng Anh lớp 12 luyện thi Đại học', 'Lớp 12', 'truc_tuyen', NULL, NULL, 250000, 'theo_buoi', 'Học qua Zoom, có giáo trình luyện đề.', 'da_dang', NULL),
(3, 3, 3, 2, 'Kèm Vật lý lớp 11 mất gốc tại nhà', 'Lớp 11', 'truc_tiep', 'Cầu Giấy', 'Ngõ 68 Xuân Thủy, Cầu Giấy, Hà Nội', 220000, 'theo_buoi', 'Kiên nhẫn, giảng chậm dễ hiểu.', 'cho_dong_phi', NULL),
(4, 3, 1, 2, 'Gia sư Toán lớp 10 nâng cao', 'Lớp 10', 'truc_tiep', 'Thanh Xuân', 'Số 25 Nguyễn Trãi, Thanh Xuân, Hà Nội', 2400000, 'theo_thang', 'Dạy 3 buổi/tuần, kèm sát bài tập trên lớp.', 'dang_day', NULL),
(5, 3, 4, 2, 'Tìm gia sư Hóa học lớp 11 (Lớp hủy do đổi lịch)', 'Lớp 11', 'truc_tiep', 'Hai Bà Trưng', 'Số 40 Bạch Mai, Hai Bà Trưng, Hà Nội', 200000, 'theo_buoi', 'Học sinh chuyển lịch học thêm nên hủy lớp.', 'da_huy', NULL),
(6, 3, 5, NULL, 'Tìm gia sư Ngữ văn lớp 8 rèn kỹ năng viết', 'Lớp 8', 'truc_tiep', 'Ba Đình', 'Số 18 Đội Cấn, Ba Đình, Hà Nội', 180000, 'theo_buoi', 'Cần gia sư nữ, nhiệt tình.', 'cho_duyet', NULL);

-- 4. Bảng lich_hoc (Lịch học cho các lớp)
INSERT IGNORE INTO lich_hoc (ma_lich_hoc, ma_lop_hoc, thu_trong_tuan, gio_bat_dau, gio_ket_thuc) VALUES
(1, 1, 'thu_2', '19:00:00', '21:00:00'),
(2, 1, 'thu_5', '19:00:00', '21:00:00'),
(3, 2, 'thu_3', '20:00:00', '21:30:00'),
(4, 2, 'thu_6', '20:00:00', '21:30:00'),
(5, 3, 'thu_4', '18:30:00', '20:30:00'),
(6, 4, 'thu_2', '18:00:00', '19:30:00'),
(7, 4, 'thu_4', '18:00:00', '19:30:00'),
(8, 4, 'thu_6', '18:00:00', '19:30:00'),
(9, 6, 'chu_nhat', '09:00:00', '11:00:00');

-- 5. Bảng don_ung_tuyen (Đơn chờ duyệt & đơn đã được chọn)
INSERT IGNORE INTO don_ung_tuyen (ma_don_ung_tuyen, ma_lop_hoc, ma_gia_su, loi_nhan, trang_thai) VALUES
(1, 1, 2, 'Em là sinh viên năm cuối Sư phạm Toán, có kinh nghiệm luyện thi vào 10.', 'cho_duyet'),
(2, 3, 2, 'Em có thể dạy kèm từ cơ bản cho học sinh lớp 11 vào tối thứ 4.', 'duoc_chon'),
(3, 4, 2, 'Em nhận dạy lớp Toán 10 nâng cao khu vực Thanh Xuân.', 'duoc_chon'),
(4, 5, 2, 'Em đăng ký nhận dạy lớp Hóa 11 khu vực Hai Bà Trưng.', 'duoc_chon');

-- 6. Bảng thanh_toan (1 giao dịch chờ xác nhận, 2 giao dịch đã xác nhận)
INSERT IGNORE INTO thanh_toan (
    ma_thanh_toan, ma_lop_hoc, ma_gia_su, so_tien,
    phuong_thuc, ma_giao_dich, anh_bien_lai, trang_thai
) VALUES
(1, 3, 2, 600000, 'chuyen_khoan', 'VCB20261205001', 'receipts/bien_lai_1.jpg', 'cho_xac_nhan'),
(2, 4, 2, 800000, 'chuyen_khoan', 'VCB20261201002', 'receipts/bien_lai_2.jpg', 'da_xac_nhan'),
(3, 5, 2, 500000, 'vi_dien_tu', 'MOMO20261128003', 'receipts/bien_lai_3.jpg', 'da_xac_nhan');

-- 7. Bảng hoan_phi (1 khoản hoàn phí đã hoàn tiền cho lớp bị hủy)
INSERT IGNORE INTO hoan_phi (ma_hoan_phi, ma_thanh_toan, so_tien_hoan, ly_do_hoan, trang_thai) VALUES
(1, 3, 500000, 'Phụ huynh hủy lớp trước buổi học đầu tiên do thay đổi lịch học trên trường.', 'da_hoan_tien');

-- 8. Bảng danh_gia (Phụ huynh đánh giá gia sư ở lớp đang dạy)
INSERT IGNORE INTO danh_gia (ma_danh_gia, ma_lop_hoc, ma_phu_huynh, ma_gia_su, so_sao, nhan_xet) VALUES
(1, 4, 3, 2, 5, 'Gia sư giảng bài rất dễ hiểu, đúng giờ và nhiệt tình. Con mình tiến bộ rõ rệt sau 1 tháng học.');
