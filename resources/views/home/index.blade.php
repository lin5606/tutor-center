@extends('layouts.app')

@section('title', 'Trang chủ - EduConnect Gia Sư')

@section('content')
<div class="container py-4">
    {{-- Banner giới thiệu --}}
    <div class="p-4 p-md-5 mb-5 text-white rounded-4 shadow-sm" style="background-color: var(--brand-primary, #1d4ed8);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-mortarboard-fill me-1"></i> Nền tảng kết nối Gia sư &amp; Phụ huynh
                </span>
                <h1 class="fw-bold mb-3">Tìm gia sư uy tín, ghép lớp nhanh chóng &amp; minh bạch</h1>
                <p class="mb-4 opacity-90">
                    Hồ sơ gia sư được kiểm duyệt 100%, bảo mật tuyệt đối địa chỉ phụ huynh và chính sách hoàn phí rõ ràng.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ Route::has('classes.index') ? route('classes.index') : '#' }}" class="btn btn-warning fw-semibold px-4 py-2">
                        <i class="bi bi-journal-bookmark me-1"></i>Xem danh sách lớp
                    </a>
                    <a href="{{ Route::has('tutors.index') ? route('tutors.index') : '#' }}" class="btn btn-outline-light fw-semibold px-4 py-2">
                        <i class="bi bi-people me-1"></i>Đội ngũ gia sư
                    </a>
                    @auth
                        @if (method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('Phụ huynh'))
                            <a href="{{ Route::has('parent.classes.create') ? route('parent.classes.create') : '#' }}" class="btn btn-light text-primary fw-semibold px-4 py-2">
                                <i class="bi bi-plus-circle me-1"></i>Đăng tìm gia sư
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- 3 điểm nổi bật --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="text-primary fs-2 mb-2"><i class="bi bi-house-heart-fill"></i></div>
                <h5 class="fw-bold">Dành cho Phụ huynh</h5>
                <p class="text-muted small mb-0">
                    Đăng tin tìm gia sư hoàn toàn miễn phí, chọn khung giờ linh hoạt và ẩn địa chỉ riêng tư cho đến khi chốt lớp.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="text-success fs-2 mb-2"><i class="bi bi-person-vcard-fill"></i></div>
                <h5 class="fw-bold">Dành cho Gia sư</h5>
                <p class="text-muted small mb-0">
                    Tạo hồ sơ năng lực một lần, lọc lớp theo môn học – quận/huyện – hình thức dạy và ứng tuyển trực tuyến.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="brand-card shadow-sm p-4 h-100">
                <div class="text-warning fs-2 mb-2"><i class="bi bi-shield-check"></i></div>
                <h5 class="fw-bold">An toàn &amp; Minh bạch</h5>
                <p class="text-muted small mb-0">
                    Trung tâm xác minh giấy tờ gia sư, điều phối nhận lớp và áp dụng chính sách hoàn phí công khai.
                </p>
            </div>
        </div>
    </div>

    {{-- Khối kêu gọi đăng ký / xem chính sách --}}
    <div class="brand-card shadow-sm p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h5 class="fw-bold mb-1">Sẵn sàng bắt đầu cùng EduConnect Gia Sư?</h5>
            <p class="text-muted small mb-0">Tạo tài khoản miễn phí hoặc xem trước quy định nhận lớp và bảo mật của trung tâm.</p>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            @guest
                <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn btn-brand px-4">
                    Đăng ký ngay
                </a>
            @endguest
            <a href="{{ Route::has('policy') ? route('policy') : '#' }}" class="btn btn-outline-secondary px-4">
                Xem chính sách
            </a>
        </div>
    </div>
</div>
@endsection