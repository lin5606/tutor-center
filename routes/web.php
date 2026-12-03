<?php

// Route công khai: trang chủ, tìm lớp học và danh sách gia sư.

// Route đăng ký, đăng nhập và đăng xuất:
// Khi lưu mật khẩu mới, bắt buộc dùng Hash::make() hoặc cast hashed trên cột mat_khau.
// Khi đăng nhập, đối chiếu mật khẩu đã băm bằng Hash::check() hoặc Auth::attempt().
// Tuyệt đối không lưu hoặc so sánh mật khẩu dạng văn bản thuần.

// Route phụ huynh: quản lý lớp học và đánh giá.

// Route gia sư: hồ sơ, ứng tuyển và thanh toán.

// Route quản trị: tài khoản, phân quyền, hồ sơ gia sư, lớp học và tài chính.