@extends('layouts.app')

{{-- GIAO DIỆN CHI TIẾT LỚP HỌC | Đường dẫn: /lop-hoc/{id} | Controller: ClassPublicController, hàm show --}}
@section('title', $lopHoc->tieu_de)

@section('content')
<div class="container py-4">
    {{-- Nút quay lại --}}
    <div class="mb-3">
        <a href="{{ route('classes.index') }}" class="text-decoration-none">
            &larr; Quay lại danh sách lớp học
        </a>
    </div>

    <div class="row g-4">
        {{-- CỘT TRÁI: THÔNG TIN CHI TIẾT LỚP --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    {{-- Nhãn trạng thái, môn học, hình thức dạy --}}
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-primary">
                            {{ $lopHoc->monHoc?->ten_mon_hoc ?? 'Chưa cập nhật' }}
                        </span>
                        @php $hinhThucLop = \App\Enums\HinhThucDay::tryFrom($lopHoc->hinh_thuc_day?->value ?? (string) $lopHoc->hinh_thuc_day); @endphp
                        <span class="badge {{ $hinhThucLop?->badgeClass() ?? 'bg-secondary' }}">
                            @if ($hinhThucLop === \App\Enums\HinhThucDay::TrucTuyen)
                                Dạy trực tuyến (Online)
                            @elseif ($hinhThucLop === \App\Enums\HinhThucDay::CaHai)
                                Dạy trực tiếp tại nhà &amp; trực tuyến
                            @else
                                Dạy trực tiếp tại nhà
                            @endif
                        </span>
                        <span class="badge bg-secondary">Mã lớp #{{ $lopHoc->ma_lop_hoc }}</span>
                    </div>

                    <h2 class="fw-bold mb-3">{{ $lopHoc->tieu_de }}</h2>

                    {{-- Thông tin tổng quan --}}
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded">
                                <div class="small text-muted">Khối lớp / Trình độ</div>
                                <div class="fw-semibold">{{ $lopHoc->khoi_lop }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded">
                                <div class="small text-muted">Khu vực</div>
                                <div class="fw-semibold">
                                    {{ $lopHoc->quan_huyen ?: 'Học trực tuyến' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded">
                                <div class="small text-muted">Mức học phí đề xuất</div>
                                <div class="fw-bold text-danger fs-5">
                                    {{ number_format($lopHoc->muc_gia, 0, ',', '.') }} đ
                                    <span class="fs-6 fw-normal text-muted">
                                        / {{ ($lopHoc->don_vi_gia?->value ?? $lopHoc->don_vi_gia) === 'theo_thang' ? 'tháng' : 'buổi' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded">
                                <div class="small text-muted">Ngày đăng tin</div>
                                <div class="fw-semibold">
                                    {{ $lopHoc->ngay_tao ? \Carbon\Carbon::parse($lopHoc->ngay_tao)->format('d/m/Y') : 'Đang cập nhật' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Yêu cầu cụ thể từ phụ huynh --}}
                    <div class="mb-4">
                        <h5 class="fw-bold mb-2">Yêu cầu cụ thể</h5>
                        <p class="mb-0 text-secondary">
                            {{ $lopHoc->yeu_cau_them ?: 'Phụ huynh không có yêu cầu bổ sung nào khác.' }}
                        </p>
                    </div>

                    {{-- Lịch học dự kiến --}}
                    <div class="mb-4">
                        <h5 class="fw-bold mb-2">Lịch học dự kiến</h5>
                        @if ($lopHoc->lichHocs->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Thứ trong tuần</th>
                                            <th>Giờ bắt đầu</th>
                                            <th>Giờ kết thúc</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($lopHoc->lichHocs as $lich)
                                            <tr>
                                                <td>
                                                    {{ method_exists($lich->thu_trong_tuan, 'label') ? $lich->thu_trong_tuan->label() : $lich->thu_trong_tuan }}
                                                </td>
                                                <td>{{ substr($lich->gio_bat_dau, 0, 5) }}</td>
                                                <td>{{ substr($lich->gio_ket_thuc, 0, 5) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">Lịch học sẽ trao đổi linh hoạt sau khi nhận lớp.</p>
                        @endif
                    </div>

                    {{-- Thông báo về quyền xem thông tin liên hệ --}}
                    <div class="alert alert-warning mb-0">
                        <strong>Lưu ý:</strong> Địa chỉ nhà đầy đủ và số điện thoại phụ huynh không hiển thị công khai. Sau khi được giao lớp và phí nhận lớp được xác nhận, gia sư có thể xem các thông tin này tại trang quản lý lớp dành cho gia sư.
                    </div>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: KHUNG ỨNG TUYỂN NHẬN LỚP --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ứng tuyển nhận lớp</h5>

                    {{-- Chưa đăng nhập: hiện nút đăng nhập --}}
                    @guest
                        <p class="text-muted small">
                            Bạn cần đăng nhập bằng tài khoản <strong>Gia sư</strong> (có hồ sơ đã duyệt) để ứng tuyển lớp học này.
                        </p>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                Đăng nhập để ứng tuyển
                            </a>
                        @else
                            <button type="button" class="btn btn-secondary w-100" disabled>
                                Đăng nhập để ứng tuyển
                            </button>
                        @endif
                    @else
                        {{-- Đã đăng nhập: chỉ gia sư mới thấy phần ứng tuyển --}}
                        @if (method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('Gia sư'))
                            {{-- Đã gửi đơn thì hiện thông báo, chưa gửi thì hiện form --}}
                            @if ($daUngTuyen)
                                <div class="alert alert-success small mb-0">
                                    Bạn đã gửi đơn ứng tuyển cho lớp học này. Vui lòng chờ quản trị viên xét duyệt.
                                </div>
                            @elseif (Route::has('tutor.applications.store'))
                                <form method="POST" action="{{ route('tutor.applications.store', $lopHoc->ma_lop_hoc) }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="loi_nhan" class="form-label small fw-semibold">
                                            Lời nhắn gửi trung tâm
                                        </label>
                                        <textarea name="loi_nhan" id="loi_nhan" rows="4" class="form-control"
                                                  placeholder="Giới thiệu ngắn kinh nghiệm, thời gian rảnh của bạn...">{{ old('loi_nhan') }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        Ứng tuyển ngay
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-info small mb-0">
                                    Chức năng gửi đơn ứng tuyển sẽ tự động kích hoạt khi hoàn thiện phân hệ Gia sư.
                                </div>
                            @endif
                        @else
                            <p class="text-muted small mb-0">
                                Tài khoản hiện tại không thuộc vai trò <strong>Gia sư</strong> nên không thể ứng tuyển lớp này.
                            </p>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection