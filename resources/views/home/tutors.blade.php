
@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/tutor.css') }}">
@endpush
@section('title', 'Danh sách gia sư')
@section('content')
<div class="tutors-page">
    <div class="container">

        {{-- TIÊU ĐỀ --}}
        <div class="tutors-heading">
            <div>
                <span class="section-label">ĐỘI NGŨ GIA SƯ</span>
                <h1>Danh sách gia sư tại EduConnect</h1>
            </div>
        </div>

        {{-- BỘ LỌC TÌM KIẾM --}}
        <div class="tutor-filter" id="bo-loc-gia-su">

            <form action="{{ route('tutors.index') }}#bo-loc-gia-su" method="GET">
                <div class="row g-3 align-items-end">

                    {{-- MÔN HỌC --}}
                    <div class="col-md-4">
                        <label for="ma_mon_hoc">Môn học</label>

                        <select name="ma_mon_hoc" id="ma_mon_hoc"
                                class="form-select">
                            <option value="">Tất cả môn học</option>

                            @foreach ($danhSachMonHoc as $monHoc)
                                <option value="{{ $monHoc->getKey() }}"
                                    {{ request('ma_mon_hoc') == $monHoc->getKey() ? 'selected' : '' }}>
                                    {{ $monHoc->ten_mon_hoc }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- TRƯỜNG HỌC --}}
                    <div class="col-md-4">
                        <label for="truong_hoc">Trường học</label>

                        <input type="text"
                               name="truong_hoc"
                               id="truong_hoc"
                               class="form-control"
                               placeholder="Nhập tên trường học..."
                               value="{{ request('truong_hoc') }}">
                    </div>

                    {{-- ĐÁNH GIÁ --}}
                    <div class="col-md-2">
                        <label for="diem_danh_gia">Đánh giá</label>

                        <select name="diem_danh_gia"
                                id="diem_danh_gia"
                                class="form-select">
                            <option value="">Tất cả</option>
                            <option value="3"
                                {{ request('diem_danh_gia') == '3' ? 'selected' : '' }}>
                                Từ 3 sao
                            </option>
                            <option value="4"
                                {{ request('diem_danh_gia') == '4' ? 'selected' : '' }}>
                                Từ 4 sao
                            </option>
                            <option value="4.5"
                                {{ request('diem_danh_gia') == '4.5' ? 'selected' : '' }}>
                                Từ 4.5 sao
                            </option>
                            <option value="5"
                                {{ request('diem_danh_gia') == '5' ? 'selected' : '' }}>
                                5 sao
                            </option>
                        </select>
                    </div>

                    {{-- NÚT TÌM KIẾM --}}
                        <div class="col-md-2">
                            <button type="submit" class="tutor-filter-btn">
                                <i class="bi bi-search"></i>
                                Tìm kiếm
                            </button>
                        </div>

                </form>
                </div>

                <div class="tutor-filter-bottom">
                    <span>
                        <i class="bi bi-funnel"></i>
                        Lọc gia sư theo tiêu chí
                    </span>

                    <a href="{{ route('tutors.index') }}#bo-loc-gia-su">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Xóa bộ lọc
                    </a>
                </div>
            </form>
        </div>
        {{-- KẾT QUẢ --}}
        <div class="tutor-result-heading">
            <h2>Gia sư phù hợp</h2>

            <span>
                Tìm thấy {{ $danhSachGiaSu->total() }} gia sư
            </span>
        </div>

        {{-- DANH SÁCH GIA SƯ --}}
        <div class="row g-4">

            @forelse ($danhSachGiaSu as $giaSu)
                <div class="col-md-6 col-lg-4">
                    <div class="tutor-list-card">

                        <div class="tutor-card-top">
                            <div class="tutor-list-avatar">
                                    @if ($giaSu->taiKhoan?->anh_dai_dien)
                                        <img src="{{ asset('storage/' . $giaSu->taiKhoan->anh_dai_dien) }}"
                                            alt="Ảnh gia sư {{ $giaSu->taiKhoan->ho_ten }}">
                                    @else
                                        <i class="bi bi-person-fill"></i>
                                    @endif
                            </div>

                            <div class="tutor-card-basic">
                                <h3 class="tutor-list-name">
                                    {{ $giaSu->taiKhoan->ho_ten ?? 'Gia sư' }}
                                </h3>

                                <p class="tutor-list-school">
                                    <i class="bi bi-mortarboard"></i>
                                    {{ $giaSu->truong_hoc ?? 'Chưa cập nhật trường học' }}
                                </p>

                                <p class="tutor-card-rating">
                                    <i class="bi bi-star-fill"></i>

                                    @if ($giaSu->danh_gias_count > 0)
                                        {{ number_format($giaSu->diem_danh_gia, 1) }}
                                        ({{ $giaSu->danh_gias_count }} đánh giá)
                                    @else
                                        Chưa có đánh giá
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- MÔN HỌC --}}
                        <div class="tutor-list-tags">
                            @forelse ($giaSu->monHocs as $monHoc)
                                <span>{{ $monHoc->ten_mon_hoc }}</span>
                            @empty
                                <span>Chưa cập nhật môn học</span>
                            @endforelse
                        </div>

                        {{-- GIỚI THIỆU --}}
                        <p class="tutor-list-description">
                            {{ $giaSu->gioi_thieu ?? 'Chưa có thông tin giới thiệu.' }}
                        </p>

                        {{-- XEM HỒ SƠ --}}
                        <a href="{{ url('/gia-su/' . $giaSu->mataikhoan) }}"
                           class="tutor-list-link">
                            Xem hồ sơ đầy đủ
                            <i class="bi bi-chevron-right"></i>
                        </a>

                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="tutor-empty">
                        <i class="bi bi-search"></i>
                        <h3>Không tìm thấy gia sư phù hợp</h3>
                        <p>
                            Thử thay đổi môn học, trường học hoặc mức đánh giá.
                        </p>

                        <a href="{{ route('tutors.index') }}">
                            Xem tất cả gia sư
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

        {{-- PHÂN TRANG --}}
        @if ($danhSachGiaSu->hasPages())
            <div class="tutor-pagination">
                {{ $danhSachGiaSu->appends(request()->query())->fragment('bo-loc-gia-su')->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
