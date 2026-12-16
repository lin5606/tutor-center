@extends('layouts.app')

@section('title', $lopHoc->tieu_de)

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('tutor.applications.index') }}" class="text-decoration-none">
            &larr; Quay lại ứng tuyển và lớp dạy
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-primary">{{ $lopHoc->monHoc?->ten_mon_hoc ?? 'Chưa cập nhật' }}</span>
                <span class="badge {{ $lopHoc->hinh_thuc_day->badgeClass() }}">
                    {{ $lopHoc->hinh_thuc_day->label() }}
                </span>
                <span class="badge {{ $lopHoc->trang_thai->badgeClass() }}">{{ $lopHoc->trang_thai->label() }}</span>
            </div>

            <h2 class="fw-bold mb-4">{{ $lopHoc->tieu_de }}</h2>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Khối lớp</div>
                        <div class="fw-semibold">{{ $lopHoc->khoi_lop }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Khu vực</div>
                        <div class="fw-semibold">{{ $lopHoc->quan_huyen ?: 'Học trực tuyến' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Mức học phí</div>
                        <div class="fw-bold text-danger">
                            {{ number_format($lopHoc->muc_gia, 0, ',', '.') }} đ /
                            {{ $lopHoc->don_vi_gia->value === 'theo_thang' ? 'tháng' : 'buổi' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <div class="small text-muted">Phụ huynh</div>
                        <div class="fw-semibold">{{ $lopHoc->phuHuynh?->ho_ten ?? '—' }}</div>
                        @if (! $duocXemLienHe)
                            <div class="small text-muted">Số điện thoại hiển thị sau khi phí nhận lớp được xác nhận.</div>
                        @elseif ($lopHoc->phuHuynh?->so_dien_thoai)
                            <div class="small">{{ $lopHoc->phuHuynh->so_dien_thoai }}</div>
                        @endif
                    </div>
                </div>
            </div>

            @if (! $duocXemLienHe && $lopHoc->hinh_thuc_day !== \App\Enums\HinhThucDay::TrucTuyen)
                <div class="mb-4">
                    <h5 class="fw-bold">Địa chỉ học</h5>
                    <p class="mb-0 text-muted">Địa chỉ cụ thể hiển thị sau khi phí nhận lớp được xác nhận.</p>
                </div>
            @elseif ($duocXemLienHe && $lopHoc->dia_chi_rieng_tu)
                <div class="mb-4">
                    <h5 class="fw-bold">Địa chỉ học</h5>
                    <p class="mb-0">{{ $lopHoc->dia_chi_rieng_tu }}</p>
                </div>
            @endif

            <div class="mb-4">
                <h5 class="fw-bold">Yêu cầu cụ thể</h5>
                <p class="mb-0 text-secondary">{{ $lopHoc->yeu_cau_them ?: 'Phụ huynh không có yêu cầu bổ sung.' }}</p>
            </div>

            <div>
                <h5 class="fw-bold">Lịch học</h5>
                @if ($lopHoc->lichHocs->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Thứ</th>
                                    <th>Giờ bắt đầu</th>
                                    <th>Giờ kết thúc</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lopHoc->lichHocs as $lich)
                                    <tr>
                                        <td>{{ $lich->thu_trong_tuan->label() }}</td>
                                        <td>{{ substr($lich->gio_bat_dau, 0, 5) }}</td>
                                        <td>{{ substr($lich->gio_ket_thuc, 0, 5) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Chưa có lịch học cụ thể.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
