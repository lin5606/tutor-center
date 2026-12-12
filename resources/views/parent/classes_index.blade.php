 @extends('layouts.app')
 @push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/parentclasses_index.css') }}">
@endpush
@section('content')

<div class="container py-4 parent-classes-page">

    {{-- TIÊU ĐỀ --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Lớp học của tôi</h2>
            <p class="text-muted mb-0">
                Theo dõi tiến độ duyệt tin, ghép gia sư và đánh giá chất lượng
            </p>
        </div>

    <a href="{{ route('parent.classes.create') }}"
   class="btn btn-warning text-white fw-semibold">
    <i class="bi bi-plus-circle"></i>
    Đăng tìm gia sư mới
</a>
    </div>

    {{-- THÔNG BÁO THÀNH CÔNG --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- THÔNG BÁO LỖI --}}
    @if (session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- CÁC TAB LỌC TRẠNG THÁI --}}
    @php
        $trangThaiHienTai = $trangThai ?? '';

        $tabs = [
            '' => 'Tất cả',
            'cho-duyet' => 'Chờ duyệt',
            'da-dang' => 'Đang mở',
            'cho-dong-phi' => 'Chờ gia sư đóng phí',
            'dang-day' => 'Đang hoạt động',
            'hoan-thanh' => 'Hoàn thành',
        ];
    @endphp
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach($tabs as $value => $label)
            <a href="{{ $value
                ? route('parent.classes.filter', $value)
                : route('parent.classes.index') }}"
               class="btn {{ $trangThaiHienTai == $value
                    ? 'btn-primary'
                    : 'btn-light text-primary' }}">
                {{ $label }}
            </a>

        @endforeach
        <a href="{{ route('parent.classes.trash') }}" class="btn btn-outline-secondary">
    <i class="bi bi-trash"></i> Thùng rác
</a>

    </div>

    {{-- DANH SÁCH LỚP HỌC --}}
    @forelse($lopHocs as $lop)
        @php
            $status = $lop->trang_thai->value;
            $statusLabels = [
                'cho_duyet' => 'Chờ duyệt',
                'da_dang' => 'Đang mở',
                'cho_dong_phi' => 'Chờ gia sư đóng phí',
                'dang_day' => 'Đang hoạt động',
                'hoan_thanh' => 'Hoàn thành',
                'tu_choi' => 'Từ chối',
                'da_huy' => 'Đã hủy',
            ];
            $statusColors = [
                'cho_duyet' => 'bg-warning text-dark',
                'da_dang' => 'bg-primary',
                'cho_dong_phi' => 'bg-info text-dark',
                'dang_day' => 'bg-success',
                'hoan_thanh' => 'bg-secondary',
                'tu_choi' => 'bg-danger',
                'da_huy' => 'bg-dark',
            ];
            $chuaGhepGiaSu = is_null($lop->ma_gia_su_duoc_giao);
        @endphp
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between
                            align-items-start flex-wrap gap-3">
                    {{-- THÔNG TIN LỚP --}}
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">

                            <span class="badge bg-light text-dark border">
                                #{{ $lop->ma_lop_hoc }}
                            </span>
                            <span class="badge {{ $statusColors[$status] ?? 'bg-secondary' }}">
                                {{ $statusLabels[$status] ?? 'Không xác định' }}
                            </span>
                        </div>

                        {{-- TIÊU ĐỀ LỚP --}}
                        <h5 class="fw-bold mb-1">
                            {{ $lop->tieu_de }}
                        </h5>
                        {{-- THÔNG TIN CƠ BẢN --}}
                        <div class="text-secondary mb-2">

                            {{ $lop->monHoc->ten_mon_hoc ?? 'Chưa có môn học' }}

                            <span class="mx-1">•</span>

                            {{ $lop->khoi_lop }}

                            <span class="mx-1">•</span>

                            {{ $lop->quan_huyen ?? 'Chưa cập nhật địa điểm' }}

                            <span class="mx-1">•</span>

                            <span class="text-danger fw-bold">
                                {{ number_format($lop->muc_gia, 0, ',', '.') }} đ/{{ $lop->don_vi_gia->value == 'theo_buoi' ? 'Mỗi buổi' : 'Tháng' }}
                            </span>

                        </div>

                        {{-- HÌNH THỨC DẠY --}}
                        <div class="small text-muted">
                            Hình thức:
                            {{ $lop->hinh_thuc_day->value == 'truc_tiep' ? 'Trực tiếp' : 'Trực tuyến' }}
                        </div>

                        {{-- LÝ DO TỪ CHỐI --}}
                        @if($status == 'tu_choi' && $lop->ly_do_tu_choi)

                            <div class="alert alert-danger mt-3 mb-0 py-2">
                                <strong>Lý do từ chối:</strong>
                                {{ $lop->ly_do_tu_choi }}
                            </div>

                        @endif

                        {{-- THÔNG TIN GIA SƯ --}}
                        @if(!$chuaGhepGiaSu && $lop->giaSuDuocGiao)

                            <div class="alert alert-primary mt-3 mb-0 py-2">
                                <i class="bi bi-person-check-fill"></i>

                                Gia sư được Admin ghép:

                                <strong>
                                    {{ $lop->giaSuDuocGiao->ho_ten }}
                                </strong>
                            </div>

                        @endif

                    </div>

                    {{-- CÁC NÚT THAO TÁC --}}
                    <div class="d-flex gap-2">

                        {{-- NÚT SỬA VÀ HỦY --}}
                        @if($chuaGhepGiaSu && in_array($status, ['cho_duyet', 'da_dang']))

                            <a href="{{ route('parent.classes.edit', $lop->ma_lop_hoc) }}"
                               class="btn btn-outline-primary btn-sm">

                                <i class="bi bi-pencil"></i>
                                Sửa

                            </a>

                            <form action="{{ route('parent.classes.cancel', $lop->ma_lop_hoc) }}"
                                  method="POST"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy lớp học này không?')">

                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm">

                                    <i class="bi bi-x-circle"></i>
                                    Hủy

                                </button>

                            </form>
                            @if ($status === 'cho_duyet')
    <form action="{{ route('parent.classes.destroy', $lop->ma_lop_hoc) }}"
          method="POST"
          onsubmit="return confirm('Chuyển lớp học này vào thùng rác?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-trash"></i> Xóa
        </button>
    </form>

@endif
                        @endif
                        @if (
    !$chuaGhepGiaSu
    && in_array($status, ['dang_day', 'hoan_thanh'], true)
)
    <a href="{{ route('parent.reviews.create', ['maLopHoc' => $lop->ma_lop_hoc]) }}"
       class="btn btn-outline-warning btn-sm">
        <i class="bi bi-star"></i>
                                {{ $lop->da_danh_gia ? 'Sửa đánh giá' : 'Đánh giá gia sư' }}
    </a>
@endif
                        {{-- TRẠNG THÁI ĐANG DẠY --}}
                        @if($status == 'dang_day')

                            <span class="badge bg-success p-2">
                                <i class="bi bi-check-circle"></i>
                                Đang học
                            </span>

                        @endif

                    </div>

                </div>

            </div>
        </div>

    @empty

        {{-- CHƯA CÓ LỚP HỌC --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center py-5">

                <i class="bi bi-journal-x text-secondary"
                   style="font-size: 45px;">
                </i>

                <h5 class="mt-3 fw-bold">
                    Chưa có lớp học nào
                </h5>

                <p class="text-muted">
                    Bạn chưa có lớp học thuộc trạng thái này.
                </p>

            </div>

        </div>

    @endforelse

    {{-- PHÂN TRANG --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $lopHocs->links() }}
    </div>

</div>

@endsection