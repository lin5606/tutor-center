@extends('layouts.admin')

@use('App\Enums\TrangThaiLopHoc')
@use('App\Enums\TrangThaiThanhToan')

@section('title', 'Duyệt tin và Ghép lớp')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}">

    <div class="container-fluid py-4">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Duyệt tin và Ghép lớp</h3>
            <p class="text-muted mb-0">Xét duyệt tin lớp học và chốt gia sư ứng tuyển</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.classes.index') }}" class="row g-2 mb-4">
                    <div class="col-md-4">
                        <select name="trang_thai" class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            @foreach (\App\Enums\TrangThaiLopHoc::cases() as $trangThai)
                                <option value="{{ $trangThai->value }}" @selected(request('trang_thai') === $trangThai->value)>
                                    {{ $trangThai->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-filter"></i> Lọc
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary w-100">
                            Làm mới
                        </a>
                    </div>
                    @if (auth()->user()->hasPermission('lop_hoc.duyet'))
                        <div class="col-md-3">
                            <a href="{{ route('admin.classes.export', request()->only('trang_thai')) }}"
                               class="btn btn-outline-success w-100">
                                <i class="bi bi-file-earmark-spreadsheet"></i> Xuất CSV
                            </a>
                        </div>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Mã</th>
                                <th>Thông tin lớp</th>
                                <th>Phụ huynh</th>
                                <th>Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $coQuyenXacNhanPhi = auth()->user()->hasPermission('thanh_toan.xac_nhan');
                            @endphp

                            @forelse ($lopHocs as $lopHoc)
                                @php
                                    $thanhToan = $lopHoc->thanhToans->firstWhere('ma_gia_su', $lopHoc->ma_gia_su_duoc_giao);
                                    $choXacNhanPhi = $lopHoc->trang_thai === TrangThaiLopHoc::ChoDongPhi
                                        && $thanhToan?->trang_thai === TrangThaiThanhToan::ChoXacNhan;
                                    $trangThaiHienThi = $choXacNhanPhi ? $thanhToan->trang_thai : $lopHoc->trang_thai;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">#L{{ str_pad($lopHoc->ma_lop_hoc, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $lopHoc->tieu_de }}</div>
                                        <small class="text-muted">
                                            {{ $lopHoc->monHoc?->ten_mon_hoc ?? 'Chưa có môn' }}
                                            · {{ $lopHoc->khoi_lop }}
                                        </small>
                                        <div class="text-danger fw-semibold mt-1">
                                            {{ number_format((float) $lopHoc->muc_gia, 0, ',', '.') }} đ
                                            / {{ $lopHoc->don_vi_gia->label() }}
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $lopHoc->phuHuynh?->ho_ten ?? 'Chưa cập nhật' }}</div>
                                        <small class="text-muted">{{ $lopHoc->phuHuynh?->so_dien_thoai ?? '' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $trangThaiHienThi->badgeClass() }}">
                                            {{ $trangThaiHienThi->label() }}
                                        </span>
                                        @if ($lopHoc->ly_do_tu_choi)
                                            <div class="small text-danger mt-1">{{ $lopHoc->ly_do_tu_choi }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($lopHoc->ma_gia_su_duoc_giao && auth()->user()->hasPermission('lop_hoc.duyet'))
                                            <a href="{{ route('admin.classes.print', $lopHoc->ma_lop_hoc) }}"
                                               class="btn btn-outline-dark btn-sm mb-1"
                                               target="_blank"
                                               rel="noopener">
                                                <i class="bi bi-printer"></i> In phiếu giao lớp
                                            </a>
                                        @endif

                                        @if ($choXacNhanPhi && $coQuyenXacNhanPhi)
                                            <div class="d-flex flex-wrap justify-content-end align-items-center gap-1 mt-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#classPaymentReceipt{{ $thanhToan->ma_thanh_toan }}">
                                                    <i class="bi bi-image" aria-hidden="true"></i> Xem biên lai
                                                </button>
                                            </div>

                                            @push('class-payment-modals')
                                                @include('admin.partials.class_payment_receipt_modal', [
                                                    'lopHoc' => $lopHoc,
                                                    'thanhToan' => $thanhToan,
                                                ])
                                            @endpush
                                        @endif

                                        @if ($lopHoc->trang_thai === \App\Enums\TrangThaiLopHoc::ChoDuyet)
                                            @if (auth()->user()->hasPermission('lop_hoc.duyet'))
                                                <form method="POST"
                                                      action="{{ route('admin.classes.approve', $lopHoc->ma_lop_hoc) }}"
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="bi bi-check-lg"></i> Duyệt
                                                    </button>
                                                </form>
                                                <button type="button"
                                                        class="btn btn-outline-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#rejectClassModal{{ $lopHoc->ma_lop_hoc }}">
                                                    <i class="bi bi-x-lg"></i> Từ chối
                                                </button>

                                                <div class="modal fade"
                                                     id="rejectClassModal{{ $lopHoc->ma_lop_hoc }}"
                                                     tabindex="-1"
                                                     aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content text-start">
                                                            <form method="POST"
                                                                  action="{{ route('admin.classes.reject', $lopHoc->ma_lop_hoc) }}">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Từ chối tin lớp học</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <label for="rejectReason{{ $lopHoc->ma_lop_hoc }}" class="form-label fw-semibold">
                                                                        Lý do từ chối
                                                                    </label>
                                                                    <textarea id="rejectReason{{ $lopHoc->ma_lop_hoc }}"
                                                                              name="ly_do_tu_choi"
                                                                              class="form-control"
                                                                              rows="4"
                                                                              required
                                                                              maxlength="1000"></textarea>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                                                                    <button type="submit" class="btn btn-danger">Từ chối tin</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">Không có quyền duyệt</span>
                                            @endif
                                        @elseif ($lopHoc->trang_thai === \App\Enums\TrangThaiLopHoc::DaDang)
                                            @if (auth()->user()->hasPermission('lop_hoc.ghep_lop'))
                                                <button type="button"
                                                        class="btn btn-primary btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#matchModal{{ $lopHoc->ma_lop_hoc }}">
                                                    <i class="bi bi-person-check"></i> Ghép gia sư
                                                </button>
                                                @include('admin.partials.class_match_modal', [
                                                    'lopHoc' => $lopHoc,
                                                    'ungViens' => $ungVienTheoLop->get($lopHoc->ma_lop_hoc, []),
                                                ])
                                            @else
                                                <span class="text-muted">Không có quyền ghép lớp</span>
                                            @endif
                                            @elseif ($lopHoc->trang_thai === \App\Enums\TrangThaiLopHoc::DangDay)
                                            @if (auth()->user()->hasPermission('lop_hoc.ghep_lop'))
                                                <form method="POST"
                                                      action="{{ route('admin.classes.complete', ['id' => $lopHoc->ma_lop_hoc]) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Xác nhận lớp học này đã hoàn thành?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="bi bi-check-circle"></i> Hoàn thành lớp
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted">Không có quyền ghép lớp</span>
                                            @endif
                                        @elseif (! $lopHoc->ma_gia_su_duoc_giao)
                                            <span class="text-muted">Không có thao tác</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-folder2-open fs-1"></i>
                                        <p class="mt-2 mb-0">Không có lớp học nào phù hợp.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @stack('class-payment-modals')

                {{ $lopHocs->links() }}
            </div>
        </div>
    </div>
@endsection
