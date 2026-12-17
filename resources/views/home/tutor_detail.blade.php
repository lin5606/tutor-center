
@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/tutor-detail.css') }}">
@endpush
@section('title', 'Chi tiết gia sư')

@section('content')
@php
    $hoTen = data_get($giaSu, 'taiKhoan.ho_ten', 'Gia sư');
    $truongHoc = data_get($giaSu, 'truong_hoc', 'Chưa cập nhật');
    $chuyenNganh = data_get($giaSu, 'chuyen_nganh', 'Chưa cập nhật');
    $namTotNghiep = data_get($giaSu, 'nam_tot_nghiep');
    $gioiThieu = data_get($giaSu, 'gioi_thieu', 'Gia sư chưa cập nhật thông tin giới thiệu.');
    $kinhNghiem = data_get($giaSu, 'kinh_nghiem',
        'Có phương pháp giảng dạy phù hợp với năng lực của từng học viên, chú trọng giúp học viên hiểu bài và vận dụng kiến thức.'
    );
    $diemDanhGia = data_get($giaSu, 'diem_danh_gia');
    $soDanhGia = data_get($giaSu, 'so_danh_gia', 0);
    $anhDaiDien = $giaSu->taiKhoan?->anh_dai_dien;
@endphp

<div class="tutor-detail-page">
    <div class="container">

        <a href="{{ url('/gia-su') }}" class="tutor-back-link">
            <i class="bi bi-arrow-left"></i>
            Quay lại danh sách gia sư
        </a>

        <div class="tutor-detail-card">

            {{-- THÔNG TIN CƠ BẢN --}}
            <div class="tutor-detail-header">

                <div class="tutor-detail-main">
                    <div class="tutor-detail-avatar">
                        @if ($anhDaiDien)
                            <img src="{{ asset('storage/' . $anhDaiDien) }}" alt="Ảnh gia sư {{ $hoTen }}">
                        @else
                            <i class="bi bi-person-fill"></i>
                        @endif
                    </div>

                    <div class="tutor-detail-info">
                        <div class="tutor-detail-name-row">
                            <h1>{{ $hoTen }}</h1>

                            @if (data_get($giaSu, 'trang_thai_duyet') ===  \App\Enums\TrangThaiDuyetHoSo::DaDuyet)
                                <span class="tutor-verified">
                                    <i class="bi bi-patch-check-fill"></i>
                                    Đã xác minh hồ sơ
                                </span>
                            @endif
                        </div>

                        <p class="tutor-detail-school">
                            <i class="bi bi-mortarboard-fill"></i>
                            {{ $truongHoc }}
                        </p>

                        <p class="tutor-detail-major">
                            Chuyên ngành: {{ $chuyenNganh }}
                            @if ($namTotNghiep)
                                (Tốt nghiệp {{ $namTotNghiep }})
                            @endif
                        </p>

                        <div class="tutor-detail-tags">
                            @forelse ($giaSu->monHocs as $monHoc)
                                <span>
                                    <i class="bi bi-book"></i>
                                    {{ $monHoc->ten_mon_hoc }}
                                </span>
                            @empty
                                <span>Chưa cập nhật môn học</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="tutor-detail-rating">
                @if ($soDanhGia > 0)
                    <div class="rating-number">
                        <i class="bi bi-star-fill"></i>
                        {{ number_format((float) $diemDanhGia, 1) }}
                    </div>
                    <p>{{ $soDanhGia }} đánh giá từ phụ huynh</p>
                @else
                    <div class="rating-number">
                        <i class="bi bi-star"></i>
                        Chưa có đánh giá
                    </div>
                    <p>Chưa có phụ huynh đánh giá gia sư này</p>
                @endif
            </div>

            </div>

            <div class="tutor-detail-divider"></div>

            {{-- GIỚI THIỆU --}}
            <section class="tutor-detail-section">
                <h2>Giới thiệu về gia sư</h2>
                <p>{{ $gioiThieu }}</p>
            </section>

            {{-- KINH NGHIỆM --}}
            <section class="tutor-detail-section">
                <h2>Kinh nghiệm giảng dạy</h2>
                <p>{{ $kinhNghiem }}</p>
            </section>

            {{-- ĐÁNH GIÁ --}}
            <section class="tutor-detail-section tutor-reviews-section">
                <div class="tutor-review-heading">
                    <h2>Đánh giá từ phụ huynh</h2>
                    <span>{{ $soDanhGia }} nhận xét</span>
                </div>

                @forelse ($danhSachDanhGia ?? [] as $danhGia)
                    <div class="tutor-review-item">
                        <div class="tutor-review-top">
                            <strong>{{ data_get($danhGia, 'phuHuynh.ho_ten', 'Phụ huynh') }}</strong>

                            <div class="tutor-review-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= (int) data_get($danhGia, 'so_sao', 5) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                        </div>

                        <p>{{ data_get($danhGia, 'nhan_xet', 'Chưa có nội dung nhận xét.') }}</p>
                    </div>
                @empty
                    <div class="tutor-review-empty">
                        <i class="bi bi-chat-square-text"></i>
                        <p>Gia sư chưa có đánh giá từ phụ huynh.</p>
                    </div>
                @endforelse
            </section>

        </div>
    </div>
</div>
@endsection
