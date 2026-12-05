@extends('layouts.auth')

@section('title', 'Đăng ký tài khoản')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
    /* Mở rộng khung mặc định của layouts.auth để hiển thị chuẩn 2 cột */
    div:has(> .auth-split-wrapper),
    .card:has(.auth-split-wrapper),
    .card-body:has(.auth-split-wrapper) {
        max-width: 960px !important;
        width: 100% !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }
    [class*="col-"]:has(.auth-split-wrapper) {
        width: 100% !important;
        max-width: 960px !important;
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
    .role-option-card {
        background-color: #ffffff;
        border: 2px solid var(--brand-border, #e2e8f0);
        border-radius: 12px;
        padding: 14px 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }
    .role-option-card:hover {
        border-color: var(--brand-primary, #1d4ed8);
    }
    .role-option-card.selected {
        border-color: var(--brand-primary, #1d4ed8);
        background-color: var(--brand-bg, #f8fafc);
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
                    <h2 class="fw-bold mb-3" style="line-height: 1.3;">Tạo tài khoản miễn phí</h2>
                    <p class="small mb-0" style="opacity: 0.9; line-height: 1.6;">
                        Chọn đúng vai trò của bạn để hệ thống mở khóa các chức năng phù hợp ngay sau khi đăng ký.
                    </p>
                </div>

                <div class="mt-5 pt-3">
                    <div class="d-flex align-items-center gap-2 small mb-2">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span>Phụ huynh: Đăng tin tìm gia sư miễn phí</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 small mb-2">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span>Gia sư: Tạo hồ sơ &amp; ứng tuyển nhanh chóng</span>
                    </div>
                    
                </div>
            </div>
        </div>

        {{-- Cột phải: Form đăng ký --}}
        <div class="col-md-7 p-4 p-md-5">
            <h3 class="fw-bold mb-1" style="color: #0f172a;">Đăng ký thành viên</h3>
            <p class="text-muted small mb-3">Chọn vai trò bạn muốn tham gia hệ thống</p>

            <x-alert />

            <form method="POST" action="{{ route('register.post') }}" novalidate>
                @csrf

                @php $selectedRole = old('vai_tro', 'phu_huynh'); @endphp
                <input type="hidden" name="vai_tro" id="registerRoleInput" value="{{ $selectedRole }}">

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="role-option-card text-center {{ $selectedRole === 'phu_huynh' ? 'selected' : '' }}"
                             id="regRoleParent" onclick="selectRegisterRole('phu_huynh')">
                            <i class="bi bi-house-heart-fill fs-3 text-primary"></i>
                            <div class="fw-bold small mt-1" style="color: #0f172a;">Tôi là Phụ huynh</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Đăng bài tìm gia sư</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="role-option-card text-center {{ $selectedRole === 'gia_su' ? 'selected' : '' }}"
                             id="regRoleTutor" onclick="selectRegisterRole('gia_su')">
                            <i class="bi bi-person-workspace fs-3 text-success"></i>
                            <div class="fw-bold small mt-1" style="color: #0f172a;">Tôi là Gia sư</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Tạo hồ sơ &amp; nhận lớp</div>
                        </div>
                    </div>
                </div>
                @error('vai_tro')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="ho_ten" class="form-label small fw-semibold" style="color: #0f172a;">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" id="ho_ten" name="ho_ten" value="{{ old('ho_ten') }}"
                               class="form-control auth-input @error('ho_ten') is-invalid @enderror"
                               placeholder="Nguyễn Văn A" required>
                        @error('ho_ten') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="so_dien_thoai" class="form-label small fw-semibold" style="color: #0f172a;">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}"
                               class="form-control auth-input @error('so_dien_thoai') is-invalid @enderror"
                               placeholder="0912345678" required>
                        @error('so_dien_thoai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label small fw-semibold" style="color: #0f172a;">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control auth-input @error('email') is-invalid @enderror"
                               placeholder="email@example.com" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="mat_khau" class="form-label small fw-semibold" style="color: #0f172a;">Mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" id="mat_khau" name="mat_khau"
                               class="form-control auth-input @error('mat_khau') is-invalid @enderror"
                               placeholder="Tối thiểu 6 ký tự" required>
                        @error('mat_khau') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="mat_khau_confirmation" class="form-label small fw-semibold" style="color: #0f172a;">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                        <input type="password" id="mat_khau_confirmation" name="mat_khau_confirmation"
                               class="form-control auth-input" placeholder="Nhập lại mật khẩu" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 mt-4">
                    <i class="bi bi-person-plus-fill me-2"></i>Hoàn tất đăng ký
                </button>
            </form>

            <hr class="my-4" style="border-color: var(--brand-border, #e2e8f0);">

            <p class="text-center small text-muted mb-0">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--brand-primary, #1d4ed8);">
                    Đăng nhập ngay
                </a>
            </p>
        </div>
    </div>
</div>

<script>
    function selectRegisterRole(role) {
        document.getElementById('registerRoleInput').value = role;
        document.getElementById('regRoleParent').classList.toggle('selected', role === 'phu_huynh');
        document.getElementById('regRoleTutor').classList.toggle('selected', role === 'gia_su');
    }
</script>
@endsection