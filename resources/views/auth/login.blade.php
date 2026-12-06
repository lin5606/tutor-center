@extends('layouts.auth')

@section('title', 'Đăng nhập tài khoản')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
    /* Mở rộng khung mặc định của layouts.auth để hiển thị chuẩn 2 cột */
    div:has(> .auth-split-wrapper),
    .card:has(.auth-split-wrapper),
    .card-body:has(.auth-split-wrapper) {
        max-width: 940px !important;
        width: 100% !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }
    [class*="col-"]:has(.auth-split-wrapper) {
        width: 100% !important;
        max-width: 940px !important;
        flex: 0 0 100% !important;
    }

    .auth-split-wrapper {
        background-color: #ffffff;
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 18px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
        color: #0f172a;
        padding: 16px;
    }
    .auth-left-panel {
        background-color: var(--brand-primary, #1d4ed8);
        color: #ffffff;
        border-radius: 14px;
        padding: 36px 28px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .btn-brand {
        background-color: var(--brand-primary, #1d4ed8);
        border-color: var(--brand-primary, #1d4ed8);
        color: #ffffff;
        border-radius: 10px;
        font-weight: 600;
    }
    .btn-brand:hover {
        background-color: #1e40af;
        border-color: #1e40af;
        color: #ffffff;
    }
    .auth-input {
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 10px;
        padding: 10px 14px;
        color: #0f172a;
    }
    .auth-input:focus {
        border-color: var(--brand-primary, #1d4ed8);
        box-shadow: 0 0 0 0.2rem rgba(29, 78, 216, 0.15);
    }
</style>

<div class="auth-split-wrapper">
    <div class="row g-0 align-items-stretch">
        {{-- Cột trái: Nền màu thương hiệu --brand-primary (#1d4ed8) --}}
        <div class="col-md-5">
            <div class="auth-left-panel">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-mortarboard-fill fs-3 text-warning"></i>
                        <span class="fs-5 fw-bold">Trung tâm Gia sư</span>
                    </div>
                    <h2 class="fw-bold mb-3" style="line-height: 1.3;">Chào mừng bạn quay trở lại!</h2>
                    <p class="small mb-0" style="opacity: 0.9; line-height: 1.6;">
                        Đăng nhập để quản lý lớp học, theo dõi tiến độ ghép lớp, nộp phí nhận lớp và đánh giá chất lượng gia sư.
                    </p>
                </div>

                <div class="mt-5 pt-3">
                    <div class="d-flex align-items-center gap-2 small mb-2">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span>Bảo mật thông tin địa chỉ phụ huynh</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 small mb-2">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span>Kiểm duyệt 100% hồ sơ gia sư</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 small">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span>Chính sách hoàn phí minh bạch</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cột phải: Form đăng nhập --}}
        <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">
            <h3 class="fw-bold mb-1" style="color: #0f172a;">Đăng nhập tài khoản</h3>
            <p class="text-muted small mb-4">Nhập email và mật khẩu đã đăng ký để truy cập hệ thống</p>

            <x-alert />

            <form method="POST" action="{{ route('login.post') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small" style="color: #0f172a;">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control auth-input @error('email') is-invalid @enderror"
                           placeholder="name@example.com" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mat_khau" class="form-label fw-semibold small" style="color: #0f172a;">Mật khẩu</label>
                    <input type="password" id="mat_khau" name="mat_khau"
                           class="form-control auth-input @error('mat_khau') is-invalid @enderror"
                           placeholder="••••••••" required>
                    @error('mat_khau')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-muted" for="remember">
                        Ghi nhớ đăng nhập
                    </label>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                </button>
            </form>

            <hr class="my-4" style="border-color: var(--brand-border, #e2e8f0);">

            <p class="text-center small text-muted mb-0">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--brand-primary, #1d4ed8);">
                    Đăng ký ngay
                </a>
            </p>
        </div>
    </div>
</div>
@endsection