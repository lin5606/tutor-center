@extends('layouts.app')

@section('title', 'Giới thiệu trung tâm')

@section('content')
<div class="container py-4">
    {{-- Banner --}}
    <div class="p-4 p-md-5 mb-4 text-white rounded-4 shadow-sm" style="background-color: var(--brand-primary, #1d4ed8);">
        <h1 class="fw-bold mb-3">Giới thiệu về EduConnect Gia Sư</h1>
        <p class="mb-0 opacity-90">
            Nền tảng kết nối gia sư và phụ huynh uy tín, minh bạch và hiệu quả hàng đầu tại Hà Nội.
        </p>
    </div>

    <div class="row g-4">
        {{-- Cột trái: Nội dung chính --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 p-4 mb-4">
                <h2 class="h4 fw-bold mb-3">Chúng tôi là ai?</h2>
                <p class="text-secondary lh-lg">
                    EduConnect Gia Sư được thành lập với sứ mệnh kết nối những gia sư tài năng, tâm huyết với các em học sinh
                    đang cần sự hỗ trợ trong học tập. Chúng tôi hiểu rằng mỗi học sinh có một năng lực và phong cách học tập
                    riêng, vì vậy trung tâm luôn nỗ lực tìm ra người thầy phù hợp nhất, không chỉ giỏi về chuyên môn mà còn
                    biết cách truyền cảm hứng và đồng hành cùng các em trên con đường tri thức.
                </p>
                <p class="text-secondary lh-lg mb-0">
                    Trải qua nhiều năm hoạt động, EduConnect đã xây dựng được một mạng lưới gia sư rộng khắp, bao gồm các
                    sinh viên ưu tú đến từ các trường đại học danh tiếng như Đại học Sư phạm Hà Nội, Đại học Quốc gia Hà Nội,
                    Đại học Bách Khoa, cùng các giáo viên giàu kinh nghiệm tại các trường THCS, THPT trên địa bàn thành phố.
                </p>
            </div>

            <div class="card shadow-sm border-0 p-4 mb-4">
                <h2 class="h4 fw-bold mb-3">Tầm nhìn & Sứ mệnh</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded h-100">
                            <h5 class="fw-bold text-primary">Tầm nhìn</h5>
                            <p class="text-secondary small mb-0">
                                Trở thành hệ sinh thái giáo dục số hàng đầu Việt Nam, nơi mọi học sinh đều có thể tiếp cận
                                được những người thầy giỏi nhất, phù hợp nhất với bản thân mình.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded h-100">
                            <h5 class="fw-bold text-success">Sứ mệnh</h5>
                            <p class="text-secondary small mb-0">
                                Mang đến giải pháp học tập cá nhân hóa, giúp học sinh tiến bộ vượt bậc, phụ huynh an tâm
                                và gia sư có môi trường làm việc chuyên nghiệp, minh bạch.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 p-4">
                <h2 class="h4 fw-bold mb-3">Giá trị cốt lõi</h2>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3 d-flex">
                        <span class="badge bg-primary me-3 fs-6">1</span>
                        <div>
                            <h6 class="fw-bold mb-1">Chất lượng hàng đầu</h6>
                            <p class="text-secondary small mb-0">
                                Mọi gia sư đều trải qua quy trình kiểm duyệt khắt khe về bằng cấp, kinh nghiệm và kỹ năng sư phạm.
                            </p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex">
                        <span class="badge bg-success me-3 fs-6">2</span>
                        <div>
                            <h6 class="fw-bold mb-1">Minh bạch & Uy tín</h6>
                            <p class="text-secondary small mb-0">
                                Học phí, phí nhận lớp và chính sách hoàn phí được công khai rõ ràng. Không phát sinh chi phí ẩn.
                            </p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex">
                        <span class="badge bg-info text-dark me-3 fs-6">3</span>
                        <div>
                            <h6 class="fw-bold mb-1">Bảo mật thông tin</h6>
                            <p class="text-secondary small mb-0">
                                Địa chỉ và số điện thoại phụ huynh chỉ được mở khóa khi gia sư chính thức nhận lớp, đảm bảo quyền riêng tư.
                            </p>
                        </div>
                    </li>
                    <li class="d-flex">
                        <span class="badge bg-warning text-dark me-3 fs-6">4</span>
                        <div>
                            <h6 class="fw-bold mb-1">Đồng hành tận tâm</h6>
                            <p class="text-secondary small mb-0">
                                Đội ngũ tư vấn hỗ trợ 24/7, giải đáp mọi thắc mắc và xử lý sự cố kịp thời trong suốt quá trình học.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Cột phải: Thông tin liên hệ & Số liệu --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Thông tin liên hệ</h2>
                <ul class="list-unstyled small text-muted mb-0">
                    <li class="mb-3 d-flex">
                        <i class="bi bi-geo-alt-fill text-primary me-2 fs-5"></i>
                        <span><strong>Trụ sở chính:</strong><br>Học viện Ngân hàng, 12 Chùa Bộc, Đống Đa, Hà Nội</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="bi bi-telephone-fill text-primary me-2 fs-5"></i>
                        <span><strong>Hotline:</strong> 1900 6868 (8:00 - 21:00)</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="bi bi-envelope-fill text-primary me-2 fs-5"></i>
                        <span><strong>Email:</strong> contact@educonnect.vn</span>
                    </li>
                    <li class="d-flex">
                        <i class="bi bi-facebook text-primary me-2 fs-5"></i>
                        <span><strong>Fanpage:</strong> fb.com/educonnectgiasu</span>
                    </li>
                </ul>
            </div>

            <div class="card shadow-sm border-0 p-4">
                <h2 class="h5 fw-bold mb-3">Thành tựu nổi bật</h2>
                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                            <div class="fs-3 fw-bold text-primary">5000+</div>
                            <div class="small text-muted">Lớp đã kết nối</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <div class="fs-3 fw-bold text-success">1200+</div>
                            <div class="small text-muted">Gia sư chất lượng</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-warning bg-opacity-10 rounded">
                            <div class="fs-3 fw-bold text-warning">98%</div>
                            <div class="small text-muted">Phụ huynh hài lòng</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <div class="fs-3 fw-bold text-info">5+</div>
                            <div class="small text-muted">Năm hoạt động</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
