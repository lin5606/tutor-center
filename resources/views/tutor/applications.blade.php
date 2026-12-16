@extends('layouts.app')

@section('title', 'Đơn ứng tuyển của tôi')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Đơn ứng tuyển của tôi</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-bold">Lớp dạy đã được duyệt</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã lớp</th>
                            <th>Lớp học</th>
                            <th>Môn học</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lopDangDay as $lop)
                            <tr>
                                <td>#{{ $lop->ma_lop_hoc }}</td>
                                <td>{{ $lop->tieu_de }}</td>
                                <td>{{ $lop->monHoc?->ten_mon_hoc ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $lop->trang_thai->badgeClass() }}">
                                        {{ $lop->trang_thai->label() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if($lop->choPhepXemThongTin(auth()->user()))
                                        <a href="{{ route('tutor.classes.show', $lop->ma_lop_hoc) }}"
                                           class="btn btn-sm btn-outline-primary">Xem thông tin</a>
                                    @else
                                        <span class="text-muted small">Xem được sau khi xác nhận phí</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">
                                    Chưa có lớp dạy nào được duyệt.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Lớp học</th>
                            <th>Môn học</th>
                            <th>Ngày gửi</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donUngTuyens as $don)
                            <tr>
                                <td>#{{ $don->ma_don_ung_tuyen }}</td>
                                <td>
                                    @if($don->lopHoc)
                                        {{ $don->lopHoc->tieu_de }}
                                    @else
                                        <span class="text-muted">Lớp không tồn tại</span>
                                    @endif
                                </td>
                                <td>{{ $don->lopHoc->monHoc->ten_mon_hoc ?? '—' }}</td>
                                <td>{{ $don->ngay_tao?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge {{ $don->trang_thai->badgeClass() }}">
                                        {{ $don->trang_thai->label() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if($don->trang_thai === \App\Enums\TrangThaiUngTuyen::ChoDuyet)
                                        <form action="{{ route('tutor.applications.withdraw', $don->ma_don_ung_tuyen) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Bạn chắc chắn muốn rút đơn ứng tuyển này?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Rút đơn
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Bạn chưa có đơn ứng tuyển nào.
                                    <a href="{{ route('classes.index') }}">Xem danh sách lớp học</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection