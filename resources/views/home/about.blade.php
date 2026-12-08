@extends('layouts.app')

@section('title', 'Giới thiệu trung tâm')

@section('content')
<div class="container py-4">
    <div class="p-4 p-md-5 mb-4 text-white rounded-4 shadow-sm" style="background-color: var(--brand-primary, #1d4ed8);">
        <h1 class="fw-bold mb-3">Giới thiệu về Trung tâm Gia sư Kết Nối</h1>
        <p class="mb-0 opacity-90">Nền tảng kết nối gia sư và phụ huynh minh bạch, an toàn và hiệu quả.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 p-4 h-100">
                <h2 class="h4 fw-bold mb-3">Chúng tôi là ai?</h2>
                <p class="text-secondary lh-lg">
                    Trung tâm Gia sư Kết Nối ra đời với mục tiêu chuẩn hóa quy trình kết nối giữa phụ huynh
                    và gia sư, đảm bảo mọi hồ sơ gia sư đều được kiểm duyệt trước khi nhận lớp. Chúng tôi
                    cam kết bảo mật thông tin cá nhân của phụ huynh, đồng thời mang đến chính sách thu phí
                    và hoàn phí rõ ràng, minh bạch.
                </p>
                <p class="text-secondary lh-lg mb-0">
                    Với đội ngũ gia sư được xác minh bằng cấp, thẻ sinh viên và kinh nghiệm giảng dạy,
                    trung tâm tự hào là cầu nối tin cậy giúp học viên tiến bộ và gia sư phát triển sự nghiệp.
                </p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Thông tin liên hệ</h2>
                <ul class="list-unstyled small text-muted mb-0">
                    <li class="mb-2"><strong>Địa chỉ:</strong> Hà Nội, Việt Nam</li>
                    <li class="mb-2"><strong>Email:</strong> contact@giasu.vn</li>
                    <li class="mb-2"><strong>Hotline:</strong> 0901 000 000</li>
                    <li><strong>Giờ làm việc:</strong> 8:00 – 20:00 (T2 – T7)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection