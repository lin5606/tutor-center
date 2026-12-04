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
    so_dien_thoai VARCHAR(15) NOT NULL UNIQUE,
    anh_dai_dien VARCHAR(255) NULL,
    trang_thai ENUM('hoat_dong', 'bi_khoa') NOT NULL DEFAULT 'hoat_dong',
    ngay_tao TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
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
    mo_ta TEXT NULL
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
    hinh_thuc_day ENUM('truc_tiep', 'truc_tuyen') NOT NULL DEFAULT 'truc_tiep' COMMENT 'Học tại nhà hoặc học trực tuyến',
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
(1, 'Hoàng Thị Ngọc Linh (Admin)', 'admin@giasu.vn', '2y12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901000001', 'hoat_dong'),
(2, 'Nguyễn Minh Tuấn (Gia sư)', 'giasu@giasu.vn', '2y12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901000002', 'hoat_dong'),
(3, 'Trần Thu Hương (Phụ huynh)', 'phuhuynh@giasu.vn', '2y12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0901000003', 'hoat_dong');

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


