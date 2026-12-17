@extends('layouts.app')

{{-- GIAO DIỆN LỚP HỌC | Đường dẫn: /lop-hoc | Controller: ClassPublicController, hàm index --}}
@section('title', 'Danh sách lớp học tìm gia sư')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Danh sách lớp học đang tìm gia sư</h2>
        {{-- Tổng số lớp tìm được --}}
        <span class="text-muted">Tìm thấy {{ $lopHocs->total() }} lớp</span>
    </div>

    <div class="row g-4">
        {{-- CỘT TRÁI: BỘ LỌC --}}
        <div class="col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Bộ lọc tìm kiếm</h5>

                    {{-- Dùng GET để điều kiện lọc nằm trên đường dẫn --}}
                    <form method="GET" action="{{ route('classes.index') }}">
                        {{-- Lọc theo môn học --}}
                        <div class="mb-3">
                            <label for="ma_mon_hoc" class="form-label">Môn học</label>
                            <select name="ma_mon_hoc" id="ma_mon_hoc" class="form-select">
                                <option value="">-- Tất cả môn học --</option>
                                @foreach ($monHocs as $mon)
                                    <option value="{{ $mon->ma_mon_hoc }}"
                                        @selected(request('ma_mon_hoc') == $mon->ma_mon_hoc)>
                                        {{ $mon->ten_mon_hoc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Lọc theo khối lớp --}}
                        <div class="mb-3">
                            <label for="khoi_lop" class="form-label">Khối lớp</label>
                            <input type="text" name="khoi_lop" id="khoi_lop" class="form-control"
                                   placeholder="VD: Lớp 9, Lớp 12..."
                                   value="{{ request('khoi_lop') }}">
                        </div>

                        {{-- Lọc theo quận/huyện --}}
                        <div class="mb-3">
                            <label for="quan_huyen" class="form-label">Quận / Huyện</label>
                            <input type="text" name="quan_huyen" id="quan_huyen" class="form-control"
                                   placeholder="VD: Đống Đa, Cầu Giấy..."
                                   value="{{ request('quan_huyen') }}">
                        </div>

                        {{-- Lọc theo hình thức dạy --}}
                        <div class="mb-3">
                            <label for="hinh_thuc_day" class="form-label">Hình thức dạy</label>
                            <select name="hinh_thuc_day" id="hinh_thuc_day" class="form-select">
                                <option value="">-- Tất cả --</option>
                                <option value="truc_tiep" @selected(request('hinh_thuc_day') === 'truc_tiep')>
                                    Dạy trực tiếp tại nhà
                                </option>
                                <option value="truc_tuyen" @selected(request('hinh_thuc_day') === 'truc_tuyen')>
                                    Dạy trực tuyến (Online)
                                </option>
                                <option value="ca_hai" @selected(request('hinh_thuc_day') === 'ca_hai')>
                                    Cả hai (Trực tiếp &amp; Trực tuyến)
                                </option>
                            </select>
                        </div>

                        {{-- Nút lọc và nút xóa bộ lọc --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Lọc lớp học</button>
                            <a href="{{ route('classes.index') }}" class="btn btn-outline-secondary">Xóa bộ lọc</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: DANH SÁCH THẺ LỚP --}}
        <div class="col-lg-9">
            <div class="row g-3">
                {{-- Mỗi lớp là một thẻ, không có lớp nào thì hiện thông báo ở phần empty --}}
                @forelse ($lopHocs as $lop)
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm border-0 class-card">
                            <div class="card-body d-flex flex-column">
                                {{-- Nhãn môn học & hình thức dạy --}}
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">
                                        {{ $lop->monHoc?->ten_mon_hoc ?? 'Chưa cập nhật' }}
                                    </span>
                                    @php $hinhThucLop = \App\Enums\HinhThucDay::tryFrom($lop->hinh_thuc_day?->value ?? (string) $lop->hinh_thuc_day); @endphp
                                    <span class="badge {{ $hinhThucLop?->badgeClass() ?? 'bg-secondary' }}">
                                        @if ($hinhThucLop === \App\Enums\HinhThucDay::TrucTuyen)
                                            Trực tuyến
                                        @elseif ($hinhThucLop === \App\Enums\HinhThucDay::CaHai)
                                            Tại nhà &amp; Trực tuyến
                                        @else
                                            Tại nhà
                                        @endif
                                    </span>
                                </div>

                                {{-- Tiêu đề lớp --}}
                                <h5 class="card-title fw-bold">{{ $lop->tieu_de }}</h5>

                                {{-- Thông tin công khai (TUYỆT ĐỐI KHÔNG HIỆN dia_chi_rieng_tu và SĐT) --}}
                                <ul class="list-unstyled small text-muted mb-3">
                                    <li><strong>Khối lớp:</strong> {{ $lop->khoi_lop }}</li>
                                    <li>
                                        <strong>Khu vực:</strong>
                                        {{ $lop->quan_huyen ?: 'Học trực tuyến' }}
                                    </li>
                                    <li>
                                        <strong>Mức học phí:</strong>
                                        <span class="text-danger fw-bold">
                                            {{ number_format($lop->muc_gia, 0, ',', '.') }} đ
                                            / {{ ($lop->don_vi_gia?->value ?? $lop->don_vi_gia) === 'theo_thang' ? 'tháng' : 'buổi' }}
                                        </span>
                                    </li>
                                </ul>

                                {{-- Khung giờ học --}}
                                @if ($lop->lichHocs->isNotEmpty())
                                    <div class="mb-3">
                                        <div class="small fw-semibold mb-1">Lịch học dự kiến:</div>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($lop->lichHocs as $lich)
                                                <span class="badge bg-light text-dark border">
                                                    {{ method_exists($lich->thu_trong_tuan, 'label') ? $lich->thu_trong_tuan->label() : $lich->thu_trong_tuan }}
                                                    ({{ substr($lich->gio_bat_dau, 0, 5) }} - {{ substr($lich->gio_ket_thuc, 0, 5) }})
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Nút xem chi tiết --}}
                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Mã lớp: #{{ $lop->ma_lop_hoc }}</small>
                                    <a href="{{ route('classes.show', $lop->ma_lop_hoc) }}" class="btn btn-sm btn-outline-primary">
                                        Xem chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            Hiện chưa có lớp học nào phù hợp với tiêu chí tìm kiếm của bạn.
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Phân trang --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $lopHocs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection