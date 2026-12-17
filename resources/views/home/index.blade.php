
@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/index.css') }}">
@endpush
@section('title', 'Trang chủ')
@section('content')
@php
    $user = auth()->user();
    $roles = $user
        ? $user->vaiTros->pluck('ten_vai_tro')
        : collect();
    $isParent = $roles->contains('Phụ huynh');
    $isTutor = $roles->contains('Gia sư');
    $findTutorUrl = !$user
        ? route('register')
        : ($isParent ? route('parent.classes.create') : route('policy'));

    $becomeTutorUrl = !$user
        ? route('register')
        : ($isTutor ? route('tutor.profile.edit') : route('policy'));
@endphp
<div class="home-page">

    {{-- BANNER --}}
    <section class="home-banner">
    <div class="container">
        <div class="row align-items-center">

            {{-- Nội dung bên trái --}}
            <div class="col-lg-6">
                <div class="banner-content">
                    <h1 class="banner-brand-name">EDUCONNECT</h1>

                    <h2 class="banner-slogan">
                        Kết nối tri thức – Kiến tạo tương lai
                    </h2>

                    <p class="banner-description">
                        Đồng hành cùng phụ huynh trên hành trình tìm kiếm gia sư phù hợp, 
                        mang đến cho gia sư những cơ hội việc làm phù hợp với 
                        chuyên môn, và năng lực của bản thân.
                    </p>

                    <div class="banner-divider"></div>

                    <p class="banner-callout">
                        Hãy bắt đầu hành trình học tập cùng
                        EduConnect ngay hôm nay!
                    </p>

                    <div class="banner-actions">
                        <a href="{{ $findTutorUrl }}"
                           class="btn-banner btn-banner-primary">
                            Tìm gia sư ngay
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ $becomeTutorUrl }}"
                           class="btn-banner btn-banner-outline">
                            Trở thành gia sư
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Hình minh họa bên phải --}}
            <div class="col-lg-6">
                <div class="banner-illustration">
                    <div class="banner-image-frame">
                        <img
                            src="{{ asset('images/banner-educonnect.jpg') }}"
                            alt="Gia sư hướng dẫn học sinh học tập"
                        >
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    
    
{{-- GIỚI THIỆU EDUCONNECT --}}
<section class="home-section about-section">
    <div class="container">

        <div class="about-content-wrapper">

            {{-- Tiêu đề --}}
            <div class="about-heading">
                <span>VỀ EDUCONNECT</span>
            </div>

            {{-- Nội dung chia hai phần --}}
            <div class="about-layout">

                {{-- Bên trái: Giới thiệu --}}
                <div class="about-intro">
                    <span class="about-label">NỀN TẢNG KẾT NỐI GIA SƯ</span>

                    <h3>
                        Kết nối tri thức,
                        <span>mở lối tương lai</span>
                    </h3>

                    <p>
                        EduConnect là nền tảng kết nối phụ huynh,
                        học viên với đội ngũ gia sư phù hợp, hướng đến
                        việc mang lại giải pháp học tập thuận tiện và
                        đáp ứng nhu cầu giáo dục ngày càng đa dạng.
                    </p>

                    <p>
                        Thấu hiểu rằng mỗi học viên đều có năng lực,
                        mục tiêu và phương pháp tiếp thu riêng,
                        EduConnect hỗ trợ phụ huynh tìm kiếm gia sư
                        theo môn học, trình độ và nhu cầu học tập.
                    </p>

                    <p>
                        Đồng thời, nền tảng cũng mở ra cơ hội giảng dạy
                        cho những gia sư mong muốn phát huy chuyên môn
                        và tìm kiếm công việc phù hợp.
                    </p>
                </div>

                {{-- Đường phân cách --}}
                <div class="about-divider"></div>

                {{-- Bên phải: Đối tượng phục vụ --}}
                <div class="about-audience">

                    <div class="audience-item">
                        <div class="audience-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>
                            <span class="audience-label">DÀNH CHO PHỤ HUYNH</span>
                            <h4>Tìm gia sư phù hợp cho con</h4>
                            <p>
                                Dễ dàng tìm kiếm và lựa chọn gia sư
                                theo môn học, trình độ và mục tiêu
                                học tập của con.
                            </p>
                        </div>
                    </div>

                    <div class="audience-item">
                        <div class="audience-icon purple">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                        <div>
                            <span class="audience-label purple-text">
                                DÀNH CHO GIA SƯ
                            </span>
                            <h4>Mở rộng cơ hội giảng dạy</h4>
                            <p>
                                Tiếp cận các lớp học phù hợp với
                                chuyên môn, năng lực và định hướng
                                phát triển nghề nghiệp.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

{{-- DANH SÁCH LỚP HỌC --}}
<section class="home-section">
    <div class="container">
        <div class="section-title-row">
            <div>
                <span class="section-label">CƠ HỘI GIẢNG DẠY</span>
                <h2>Danh sách lớp học mới nhất</h2>
                <p>Các lớp học hiện đang tìm kiếm gia sư</p>
            </div>

            <a href="{{ route('classes.index') }}" class="section-view-all">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4" id="danh-sach-lop">
            @forelse ($danhSachLop as $lop)
                <div class="col-md-6 col-lg-4">
                    <div class="data-card">

                        <div class="class-card-top">
                            <span class="class-badge">
                                {{ $lop->monHoc?->ten_mon_hoc ?? 'Môn học' }}
                                · {{ $lop->khoi_lop ?? 'Chưa rõ khối' }}
                            </span>

                            <span class="class-status">
                                Đang mở
                            </span>
                        </div>

                        <h5 class="class-card-title">
                            {{ $lop->tieu_de }}
                        </h5>

                        <div class="class-card-price">
                            {{ number_format($lop->muc_gia, 0, ',', '.') }} đ
                            <span>
                                / {{ $lop->don_vi_gia?->value === 'theo_buoi' ? 'Mỗi buổi' : 'Mỗi tháng' }}
                            </span>
                        </div>

                        <div class="class-card-info">
                            <p>
                                <i class="bi bi-geo-alt-fill"></i>
                                @if ($lop->hinh_thuc_day?->value === 'truc_tuyen')
                                    Học trực tuyến
                                @else
                                    {{ $lop->quan_huyen ?? 'Chưa cập nhật địa điểm' }}
                                @endif
                            </p>

                        </div>

                        <div class="class-card-footer">
                            <span>
                                Mã lớp:
                                <strong>
                                    {{ $lop->ma_lop_hoc }}
                                </strong>
                            </span>

                            <a href="{{ route('classes.show', $lop->ma_lop_hoc) }}" class="card-detail-link">
                                Xem chi tiết <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-journal-text"></i>
                        <p>Hiện chưa có lớp học để hiển thị.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- DANH SÁCH GIA SƯ --}}
<section class="home-section tutor-section">
    <div class="container">
        <div class="section-title-row">
            <div>
                <span class="section-label">ĐỘI NGŨ GIA SƯ</span>
                <h2>Gia sư tiêu biểu</h2>
                <p>Đội ngũ gia sư đồng hành cùng học viên tại EduConnect</p>
            </div>

            <a href="{{ route('tutors.index') }}" class="section-view-all">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4" id="danh-sach-gia-su">
            @forelse ($danhSachGiaSu as $giaSu)
                <div class="col-md-6 col-lg-4">
                    <div class="tutor-card">

                        <div class="tutor-profile">
                            <div class="tutor-avatar">
                                @if ($giaSu->taiKhoan?->anh_dai_dien)
                                    <img src="{{ asset('storage/' . $giaSu->taiKhoan->anh_dai_dien) }}"
                                    alt="Ảnh gia sư {{ $giaSu->taiKhoan->ho_ten }}"
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                @else
                                    <i class="bi bi-person-fill"></i>
                                @endif
                            </div>

                            <div class="tutor-basic-info">
                                <h5>
                                    {{ $giaSu->taiKhoan?->ho_ten ?? 'Gia sư' }}
                                    <i class="bi bi-patch-check-fill tutor-verified"></i>
                                </h5>

                                <p class="tutor-school">
                                    {{ $giaSu->truong_hoc ?? 'Chưa cập nhật trường học' }}
                                </p>

                                @if ($giaSu->so_sao !== null)
                                    <div class="tutor-rating">
                                        <i class="bi bi-star-fill"></i>
                                        {{ number_format($giaSu->so_sao, 1) }}

                                        @if ($giaSu->so_luot_danh_gia)
                                            ({{ $giaSu->so_luot_danh_gia }} đánh giá)
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="tutor-subjects">
                            <span>{{ $giaSu->chuyen_nganh ?? 'Gia sư' }}</span>
                        </div>

                        <p class="tutor-description">
                            {{ $giaSu->gioi_thieu ?? 'Gia sư luôn tận tâm, trách nhiệm và đồng hành cùng học viên trong quá trình học tập.' }}
                        </p>

                        <a href="{{ url('/gia-su/' . $giaSu->mataikhoan) }}" class="card-detail-link">
                            Xem hồ sơ gia sư <i class="bi bi-chevron-right"></i>
                        </a>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>Hiện chưa có gia sư để hiển thị.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ĐÁNH GIÁ --}}
<section class="home-section review-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">TRẢI NGHIỆM NGƯỜI DÙNG</span>
            <h2>Đánh giá từ phụ huynh</h2>
            <p>
                Những đánh giá từ phụ huynh về phương pháp giảng dạy,
                tinh thần trách nhiệm và sự nhiệt huyết của gia sư
                trong quá trình đồng hành cùng học viên.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($danhSachDanhGia as $danhGia)
                <div class="col-md-6 col-lg-4">
                    <div class="review-card">
                        <div class="review-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $danhGia->so_sao ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </div>

                        <p>
                            {{ $danhGia->nhan_xet ?? 'Chưa có nội dung đánh giá.' }}
                        </p>

                        <strong>
                            {{ $danhGia->phuHuynh?->ho_ten ?? 'Phụ huynh EduConnect' }}
                        </strong>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-chat-square-text"></i>
                        <p>Đánh giá của người dùng sẽ được cập nhật tại đây.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>


    {{-- TƯ VẤN VÀ HỖ TRỢ --}}
    <section class="home-section">
        <div class="container">
            <div class="consultation-box">
                <div class="consultation-icon">
                    <i class="bi bi-headset"></i>
                </div>

                <div class="consultation-content">
                    <span class="section-label">CHÚNG TÔI LUÔN SẴN SÀNG</span>
                    <h2>Bạn cần tư vấn và hỗ trợ?</h2>
                    <p>
                        Nếu bạn cần hỗ trợ tìm gia sư, đăng ký làm gia sư
                        hoặc giải đáp thắc mắc, hãy liên hệ với EduConnect.
                    </p>
                </div>

                <a href="{{ route('contact') }}" class="btn btn-consultation">
                    Liên hệ tư vấn
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>


    {{-- KÊU GỌI ĐĂNG KÝ --}}
    <section class="home-cta">
        <div class="container text-center">
            <span class="section-label">BẮT ĐẦU CÙNG EDUCONNECT</span>
            <h2>Kết nối hôm nay, phát triển ngày mai!</h2>
        

            <div class="cta-actions">
                <a href="{{ $findTutorUrl }}" class="btn btn-cta-primary">
                    <i class="bi bi-search me-2"></i>
                    Phụ huynh – Tìm gia sư
                </a>

                <a href="{{ $becomeTutorUrl }}" class="btn btn-cta-outline">
                    <i class="bi bi-person-workspace me-2"></i>
                    Gia sư – Đăng ký giảng dạy
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
