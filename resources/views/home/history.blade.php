@extends('layouts.app')

{{-- GIAO DIỆN LỊCH SỬ HÌNH THÀNH | Đường dẫn: /lich-su-hinh-thanh | Controller: PageController, hàm history --}}
@section('title', 'Lịch sử hình thành - ' . config('tutor_center.site_name', 'Trung tâm Gia sư Kết Nối'))

@push('styles')
<style>
    /* Nền chuyển màu xanh của banner */
    .history-hero {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
        border-radius: 14px;
    }
    /* Dòng thời gian: đường kẻ dọc và các chấm tròn */
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    .timeline::before {
        content: "";
        position: absolute;
        top: 0.5rem;
        bottom: 0.5rem;
        left: 0.55rem;
        width: 3px;
        background-color: var(--brand-border, #e2e8f0);
    }
    .timeline-item {
        position: relative;
    }
    .timeline-dot {
        position: absolute;
        left: -2rem;
        top: 0.35rem;
        width: 1.25rem;
        height: 1.25rem;
        border-radius: 50%;
        background-color: var(--brand-primary, #1d4ed8);
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 2px var(--brand-primary, #1d4ed8);
    }
</style>
@endpush

@section('content')
<div class="container py-2">
    {{-- Banner mở đầu --}}
    <section class="history-hero text-white p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2">Hành trình phát triển</span>
                <h1 class="h2 fw-bold mb-3">
                    Lịch sử hình thành {{ config('tutor_center.site_name', 'Trung tâm Gia sư Kết Nối') }}
                </h1>
                <p class="mb-0 opacity-75 lh-lg">
                    Từ những lớp học kèm đầu tiên đến nền tảng kết nối gia sư minh bạch, chúng tôi không ngừng
                    cải tiến quy trình kiểm duyệt hồ sơ và ghép lớp nhằm mang lại sự an tâm tuyệt đối cho phụ huynh,
                    học sinh và đội ngũ gia sư.
                </p>
            </div>
            {{-- 4 ô số liệu nổi bật --}}
            <div class="col-lg-4">
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="fs-3 fw-bold">2019</div>
                            <div class="small opacity-75">Năm thành lập</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="fs-3 fw-bold">5.000+</div>
                            <div class="small opacity-75">Lớp kết nối</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="fs-3 fw-bold">1.200+</div>
                            <div class="small opacity-75">Gia sư kiểm duyệt</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="fs-3 fw-bold">98%</div>
                            <div class="small opacity-75">Phụ huynh hài lòng</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Khởi nguồn --}}
    <section class="mb-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h2 class="h4 fw-bold mb-3">Khởi nguồn từ nhu cầu kết nối minh bạch</h2>
                <p class="text-secondary lh-lg mb-3">
                    Trước năm 2019, việc tìm kiếm gia sư phù hợp tại Hà Nội chủ yếu diễn ra qua giới thiệu truyền miệng
                    hoặc các nhóm mạng xã hội thiếu kiểm chứng. Phụ huynh gặp khó khăn khi xác minh năng lực người dạy,
                    trong khi sinh viên và giáo viên đi dạy thêm thường đối mặt với tình trạng thông tin lớp thiếu rõ ràng.
                </p>
                <p class="text-secondary lh-lg mb-0">
                    Xuất phát từ thực tế đó, {{ config('tutor_center.site_name', 'Trung tâm Gia sư Kết Nối') }} ra đời
                    với mục tiêu chuẩn hóa toàn bộ quy trình từ xác thực hồ sơ gia sư, kiểm duyệt tin đăng tìm lớp,
                    bảo mật thông tin cá nhân cho đến chính sách thu phí và hoàn phí rõ ràng.
                </p>
            </div>
        </div>
    </section>

    {{-- Dòng thời gian các cột mốc --}}
    <section class="mb-5">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-1">Các cột mốc phát triển</h2>
            <p class="text-muted mb-0">Những dấu ấn quan trọng định hình hệ thống hôm nay</p>
        </div>

        <div class="timeline">
            <div class="timeline-item mb-4">
                <span class="timeline-dot"></span>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        {{-- Mốc 1: năm 2019 --}}
                        <span class="badge bg-primary mb-2">2019 – Khởi đầu</span>
                        <h3 class="h5 fw-bold mb-2">Thành lập nhóm kết nối gia sư tại Hà Nội</h3>
                        <p class="text-secondary lh-lg mb-0">
                            Bắt đầu với hơn 30 gia sư là sinh viên ưu tú đến từ Đại học Sư phạm Hà Nội và
                            Đại học Quốc gia Hà Nội, tập trung vào các môn Toán, Tiếng Anh và ôn thi vào lớp 10.
                        </p>
                    </div>
                </div>
            </div>

            <div class="timeline-item mb-4">
                <span class="timeline-dot"></span>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        {{-- Mốc 2: năm 2021 --}}
                        <span class="badge bg-info text-dark mb-2">2021 – Mở rộng</span>
                        <h3 class="h5 fw-bold mb-2">Triển khai hình thức dạy trực tuyến song song tại nhà</h3>
                        <p class="text-secondary lh-lg mb-0">
                            Mở rộng danh mục môn học lên toàn bộ các môn phổ thông từ Tiểu học đến THPT và
                            luyện thi chứng chỉ ngoại ngữ; bổ sung mô hình học trực tuyến linh hoạt cho học sinh ở xa.
                        </p>
                    </div>
                </div>
            </div>

            <div class="timeline-item mb-4">
                <span class="timeline-dot"></span>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        {{-- Mốc 3: năm 2023 --}}
                        <span class="badge bg-success mb-2">2023 – Chuẩn hóa</span>
                        <h3 class="h5 fw-bold mb-2">Áp dụng quy trình kiểm duyệt hồ sơ &amp; bảo mật địa chỉ</h3>
                        <p class="text-secondary lh-lg mb-0">
                            100% hồ sơ gia sư được đối chiếu thẻ sinh viên/bằng cấp trước khi ứng tuyển.
                            Địa chỉ riêng tư và số điện thoại phụ huynh chỉ được mở khóa khi gia sư được chốt ghép lớp
                            và hoàn tất xác nhận phí nhận lớp.
                        </p>
                    </div>
                </div>
            </div>

            <div class="timeline-item">
                <span class="timeline-dot"></span>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        {{-- Mốc 4: năm 2025 đến nay --}}
                        <span class="badge bg-warning text-dark mb-2">2025 – Nay</span>
                        <h3 class="h5 fw-bold mb-2">Số hóa toàn diện nền tảng quản lý &amp; ghép lớp trực tuyến</h3>
                        <p class="text-secondary lh-lg mb-0">
                            Vận hành hệ thống quản lý tập trung cho phép phụ huynh đăng tin kèm lịch học chi tiết,
                            gia sư tra cứu và ứng tuyển trực tiếp, theo dõi thanh toán – hoàn phí minh bạch và
                            đánh giá chất lượng sau mỗi lớp học.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kêu gọi hành động cuối trang --}}
    <section class="card border-0 shadow-sm bg-white p-4 p-md-5 text-center">
        <h2 class="h4 fw-bold mb-2">Đồng hành cùng {{ config('tutor_center.site_name', 'Trung tâm Gia sư Kết Nối') }}</h2>
        <p class="text-muted mb-4">
            Khám phá ngay danh sách lớp học đang mở hoặc đăng ký tài khoản để bắt đầu kết nối.
        </p>
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
            @if (Route::has('classes.index'))
                <a href="{{ route('classes.index') }}" class="btn btn-primary px-4">
                    Xem danh sách lớp học
                </a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">
                    Đăng ký tài khoản
                </a>
            @else
                <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4">
                    Về trang chủ
                </a>
            @endif
        </div>
    </section>
</div>
@endsection