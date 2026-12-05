<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClassPublicController;

Route::get('/lop-hoc', [ClassPublicController::class, 'index'])->name('classes.index');

// ==========================================================
// 1. PHÂN HỆ CÔNG KHAI (An, Hà lớn, Thanh, Linh, Hà bé)
// - Trang chủ, Giới thiệu, Lịch sử hình thành, Giá trị cốt lõi, Chính sách, Liên hệ
// - Danh sách lớp, Chi tiết lớp, Danh sách gia sư, Chi tiết gia sư
// ==========================================================


// ==========================================================
// 2. PHÂN HỆ XÁC THỰC (Hà lớn, An)
// - Đăng ký: bắt buộc băm mật khẩu bằng Hash::make($request->mat_khau) trước khi lưu vào cột mat_khau
// - Đăng nhập: bắt buộc đối chiếu bằng Hash::check($request->mat_khau, $taiKhoan->mat_khau) hoặc Auth::attempt()
// - Đăng xuất: phương thức POST /logout
// ==========================================================


// ==========================================================
// 3. PHÂN HỆ PHỤ HUYNH (Hà lớn, Hà bé) - middleware(['auth', 'role:Phụ huynh'])
// - Đăng tìm gia sư, Lớp học của tôi, Đánh giá chất lượng gia sư
// ==========================================================


// ==========================================================
// 4. PHÂN HỆ GIA SƯ (Thanh) - middleware(['auth', 'role:Gia sư'])
// - Hồ sơ năng lực, Ứng tuyển và lớp dạy (gắn thêm 'tutor.approved'), Thanh toán và hoàn phí
// ==========================================================


// ==========================================================
// 5. PHÂN HỆ QUẢN TRỊ VIÊN (Linh, Hà lớn, Hà bé, An) - prefix('admin')->middleware(['auth', 'role:Quản trị viên'])
// - Dashboard tổng quan, Người dùng và phân quyền, Duyệt hồ sơ gia sư, Quản lý môn học, Duyệt tin và ghép lớp, Thanh toán và hoàn phí
// ==========================================================