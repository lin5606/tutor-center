
@extends('layouts.admin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/admin/paymentRefund.css') }}">
@endpush
@section('title', 'Thanh toán/Hoàn phí')
@section('content')
<div class="payment-refund-page">

    <div class="page-heading">
        <div>
            <h4>Quản lý Thanh toán và Hoàn phí</h4>
        </div>
        @if (auth()->user()->hasPermission('thanh_toan.xac_nhan') || auth()->user()->hasPermission('hoan_phi.xu_ly'))
            <form action="{{ route('admin.payments.export') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
                <div>
                    <label for="report-month" class="form-label mb-1">Tháng</label>
                    <input type="month" id="report-month" name="month" class="form-control"
                           value="{{ now()->format('Y-m') }}">
                </div>
                <div>
                    <label for="report-from" class="form-label mb-1">Từ ngày</label>
                    <input type="date" id="report-from" name="from" class="form-control">
                </div>
                <div>
                    <label for="report-to" class="form-label mb-1">Đến ngày</label>
                    <input type="date" id="report-to" name="to" class="form-control">
                </div>
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Xuất CSV
                </button>
                <small class="w-100 text-muted">Nhập đủ khoảng ngày để lọc theo ngày; nếu để trống, báo cáo theo tháng.</small>
            </form>
        @endif
    </div>
    @php
        $showRefunds = $canManageRefunds &&
            (!$canManagePayments || request('tab') === 'refund');
    @endphp
    {{-- TABS --}}
    <ul class="nav nav-tabs payment-tabs" role="tablist">
        @if ($canManagePayments)
            <li class="nav-item">
                <button class="nav-link {{ $showRefunds ? '' : 'active' }}"
                        data-bs-toggle="tab"
                        data-bs-target="#payment-tab"
                        type="button">
                    <i class="bi bi-wallet2 me-1"></i>
                    Thu phí nhận lớp
                </button>
            </li>
        @endif

        @if ($canManageRefunds)
            <li class="nav-item">
                <button class="nav-link {{ $showRefunds ? 'active' : '' }}"
                        data-bs-toggle="tab"
                        data-bs-target="#refund-tab"
                        type="button">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Hoàn phí
                </button>
            </li>
        @endif
    </ul>

    <div class="tab-content">

        {{-- ================================================= --}}
        {{-- TAB 1: THANH TOÁN --}}
        {{-- ================================================= --}}
        @if ($canManagePayments)
        <div class="tab-pane fade {{ $showRefunds ? '' : 'show active' }}" id="payment-tab" role="tabpanel">

            <div class="payment-panel">
                <div class="panel-heading">
                    <div>
                        <h5>Danh sách giao dịch thanh toán</h5>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table payment-table align-middle">
                        <thead>
                            <tr>
                                <th>Mã giao dịch</th>
                                <th>Lớp học</th>
                                <th>Phụ huynh</th>
                                <th>Gia sư</th>
                                <th>Số tiền</th>
                                <th>Biên lai</th>
                                <th>Trạng thái</th>
                                <th>Cập nhật</th>
                                <th>Hoàn phí</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($danhSachThanhToan as $thanhToan)
                                <tr>
                                    <td>
                                        <strong>
                                            {{ $thanhToan->ma_giao_dich ?: '#PAY-' . $thanhToan->ma_thanh_toan }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="payment-class-name">
                                            {{ $thanhToan->tieu_de }}
                                        </span>
                                    </td>

                                    <td>{{ $thanhToan->ten_phu_huynh }}</td>

                                    <td>{{ $thanhToan->ten_gia_su }}</td>

                                    <td class="payment-amount">
                                        {{ number_format($thanhToan->so_tien, 0, ',', '.') }} đ
                                    </td>
                                    
                                    <td>
                                    @if ($thanhToan->anh_bien_lai)
                                        @php
                                            $path = $thanhToan->anh_bien_lai;

                                            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                                                $anhBienLai = $path;
                                            } elseif (str_starts_with($path, 'bien_lai/')) {
                                                $anhBienLai = asset('storage/' . $path);
                                            } else {
                                                $anhBienLai = asset('images/payment/' . basename($path));
                                            }
                                        @endphp

                                            <button type="button"
                                                class="receipt-link"
                                                data-bs-toggle="modal"
                                                data-bs-target="#receiptModal"
                                                data-image="{{ $anhBienLai }}">
                                            <i class="bi bi-image"></i> Xem biên lai
                                            </button>
                                    @else
                                        <span class="text-muted">Chưa có biên lai</span>
                                    @endif
                                </td>

                                    <td>
                                        @if ($thanhToan->trang_thai === 'cho_thanh_toan')
                                            <span class="status-badge status-gray">Chờ thanh toán</span>
                                        @elseif ($thanhToan->trang_thai === 'cho_xac_nhan')
                                            <span class="status-badge status-warning">Chờ xác nhận</span>
                                        @elseif ($thanhToan->trang_thai === 'da_xac_nhan')
                                            <span class="status-badge status-success">Đã xác nhận</span>
                                        @else
                                            <span class="status-badge status-danger">Thất bại</span>
                                        @endif
                                    </td>
                                    
                                    <td>
                                        @if ($thanhToan->trang_thai === 'cho_xac_nhan')
                                            <div class="d-flex flex-wrap gap-2">
                                                @if (auth()->user()->hasPermission('thanh_toan.xac_nhan'))
                                                    <form action="{{ route('admin.payments.confirm', $thanhToan->ma_thanh_toan) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Xác nhận giao dịch thanh toán này?');">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn-confirm-payment">
                                                            <i class="bi bi-check-circle"></i>
                                                            Xác nhận
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.payments.reject', $thanhToan->ma_thanh_toan) }}"
                                                          method="POST"
                                                          class="d-flex flex-column gap-2"
                                                          onsubmit="return confirm('Từ chối biên lai thanh toán này?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <textarea name="ly_do_tu_choi" class="form-control form-control-sm"
                                                                  rows="2" maxlength="1000"
                                                                  placeholder="Lý do từ chối" required></textarea>
                                                        <button type="submit" class="btn-reject-payment">
                                                            <i class="bi bi-x-circle"></i>
                                                            Từ chối
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @elseif ($thanhToan->trang_thai === 'da_xac_nhan')
                                            <div>
                                                <span class="text-success">Đã xử lý</span>
                                                @if (auth()->user()->hasPermission('thanh_toan.xac_nhan'))
                                                    <a class="d-block small" href="{{ route('admin.payments.print', $thanhToan->ma_thanh_toan) }}" target="_blank" rel="noopener">
                                                        <i class="bi bi-printer"></i> In biên nhận
                                                    </a>
                                                @endif
                                            </div>

                                        @elseif ($thanhToan->trang_thai === 'that_bai')
                                        <span class="text-danger">Đã từ chối</span>
                                        @else
                                            <span class="text-not-processed">Chưa xử lý</span>
                                        @endif
                                    </td>
                                    <td>
                                        @forelse ($phieuHoanTheoGiaoDich->get($thanhToan->ma_thanh_toan, []) as $phieuHoan)
                                            @php
                                                $trangThaiHoan = \App\Enums\TrangThaiHoanPhi::from($phieuHoan->trang_thai);
                                            @endphp
                                            <div class="mb-1">
                                                <span class="text-nowrap">{{ number_format($phieuHoan->so_tien_hoan, 0, ',', '.') }} đ</span>
                                                <span class="badge {{ $trangThaiHoan->badgeClass() }}">
                                                    {{ $trangThaiHoan->label() }}
                                                </span>
                                            </div>
                                        @empty
                                            <span class="text-muted">—</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="empty-table">
                                        <p>Chưa có giao dịch thanh toán nào.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $danhSachThanhToan->links() }}
                    </div>
                <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Biên lai thanh toán</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img id="receiptImage"
                                    src=""
                                    alt="Biên lai thanh toán"
                                    style="max-width: 100%; max-height: 70vh; object-fit: contain;">
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>

        </div>
        @endif


        {{-- ================================================= --}}
        {{-- TAB 2: HOÀN PHÍ --}}
        {{-- ================================================= --}}
        @if ($canManageRefunds)
        <div class="tab-pane fade {{ $showRefunds ? 'show active' : '' }}" id="refund-tab" role="tabpanel">

            <div class="refund-layout">

                {{-- FORM TẠO PHIẾU --}}
                <div class="refund-create-card">
                    <div class="panel-heading">
                        <div>
                            <h5>Tạo phiếu hoàn phí mới</h5>
                            <p>Nhập thông tin giao dịch cần hoàn tiền</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.refunds.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="ma_thanh_toan" class="form-label">
                                Chọn giao dịch gốc
                            </label>

                            <select name="ma_thanh_toan"
                                    id="ma_thanh_toan"
                                    class="form-select"
                                    required>
                                <option value="">-- Chọn giao dịch --</option>

                                @foreach ($giaoDichCoTheHoan as $giaoDich)
                                    <option value="{{ $giaoDich->ma_thanh_toan }}"
                                            data-amount="{{ $giaoDich->so_tien_con_lai }}"
                                            {{ old('ma_thanh_toan') == $giaoDich->ma_thanh_toan ? 'selected' : '' }}>
                                        {{ $giaoDich->ma_giao_dich ?: '#PAY-' . $giaoDich->ma_thanh_toan }}
                                        — {{ $giaoDich->ten_gia_su }}
                                        (Còn {{ number_format($giaoDich->so_tien_con_lai, 0, ',', '.') }} đ)
                                    </option>
                                @endforeach
                            </select>

                            @if ($giaoDichCoTheHoan->isEmpty())
                                <small class="text-muted d-block mt-2">
                                    Hiện không có giao dịch đã xác nhận còn số tiền có thể hoàn.
                                </small>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="so_tien_hoan" class="form-label">
                                Số tiền hoàn (VNĐ)
                            </label>

                            <input type="number"
                                   name="so_tien_hoan"
                                   id="so_tien_hoan"
                                   class="form-control"
                                   min="1000"
                                   step="1000"
                                   value="{{ old('so_tien_hoan') }}"
                                   placeholder="Nhập số tiền cần hoàn"
                                   required>

                            <small class="text-muted" id="refund-limit">
                                Chọn giao dịch để xem số tiền tối đa có thể hoàn.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="ly_do_hoan" class="form-label">
                                Lý do hoàn phí
                            </label>

                            <textarea name="ly_do_hoan"
                                      id="ly_do_hoan"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Nhập lý do hoàn phí..."
                                      required>{{ old('ly_do_hoan') }}</textarea>
                        </div>

                        <button type="submit"
                                class="btn-create-refund"
                                {{ $giaoDichCoTheHoan->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-plus-circle me-1"></i>
                            Tạo phiếu hoàn phí
                        </button>
                    </form>
                </div>


                {{-- YÊU CẦU HOÀN PHÍ CHỜ DUYỆT --}}
                <div class="refund-list-card">
                    <div class="panel-heading">
                        <div>
                            <h5>Yêu cầu hoàn phí chờ duyệt</h5>
                            <p>Kiểm tra gia sư, giao dịch gốc, lý do và số tiền đề xuất trước khi xử lý</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table refund-table align-middle">
                            <thead>
                                <tr>
                                    <th>Mã</th>
                                    <th>Gia sư / Lớp học</th>
                                    <th>Giao dịch gốc</th>
                                    <th>Số tiền đề xuất</th>
                                    <th>Lý do</th>
                                    <th>Ngày gửi</th>
                                    <th>Xử lý</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($danhSachYeuCauHoanPhi as $phieu)
                                    <tr>
                                        <td>
                                            <strong>#RF-{{ str_pad($phieu->ma_hoan_phi, 2, '0', STR_PAD_LEFT) }}</strong>
                                        </td>

                                        <td>
                                            <strong>{{ $phieu->ten_gia_su }}</strong>
                                            <small class="d-block text-muted">{{ $phieu->tieu_de }}</small>
                                        </td>

                                        <td>{{ $phieu->ma_giao_dich ?: '#PAY-' . $phieu->ma_thanh_toan }}</td>

                                        <td class="refund-amount">
                                            {{ number_format($phieu->so_tien_hoan, 0, ',', '.') }} đ
                                        </td>

                                        <td class="text-break">{{ $phieu->ly_do_hoan }}</td>
                                        <td class="text-nowrap">
                                            {{ $phieu->ngay_tao ? date('d/m/Y H:i', strtotime($phieu->ngay_tao)) : '—' }}
                                        </td>

                                        <td>
                                            <div class="refund-actions">
                                                @if (auth()->user()->hasPermission('hoan_phi.xu_ly'))
                                                    <form action="{{ route('admin.refunds.approve', $phieu->ma_hoan_phi) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Xác nhận duyệt yêu cầu hoàn phí này?');">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn-approve-refund">Duyệt</button>
                                                    </form>

                                                    <form action="{{ route('admin.refunds.reject', $phieu->ma_hoan_phi) }}"
                                                          method="POST"
                                                          class="d-flex flex-column gap-2"
                                                          onsubmit="return confirm('Bạn có chắc muốn từ chối yêu cầu này?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <textarea name="ly_do_tu_choi" class="form-control form-control-sm"
                                                                  rows="2" maxlength="1000"
                                                                  placeholder="Lý do từ chối" required></textarea>
                                                        <button type="submit" class="btn-reject-refund">Từ chối</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="empty-table">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            <p>Hiện không có yêu cầu hoàn phí đang chờ duyệt.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $danhSachYeuCauHoanPhi->links() }}
                    </div>
                </div>

                {{-- LỊCH SỬ XỬ LÝ --}}
                <div class="refund-list-card mt-4" id="lich-su-hoan-phi">
                        <div class="panel-heading">
                            <div>
                                <h5>Lịch sử xử lý hoàn phí</h5>
                                <p>Các yêu cầu đã được duyệt hoặc từ chối</p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table refund-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Mã</th>
                                        <th>Gia sư / Lớp học</th>
                                        <th>Giao dịch gốc</th>
                                        <th>Số tiền</th>
                                        <th>Lý do</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày xử lý</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($danhSachHoanPhi as $phieu)
                                        <tr>
                                            <td><strong>#RF-{{ str_pad($phieu->ma_hoan_phi, 2, '0', STR_PAD_LEFT) }}</strong></td>
                                            <td>
                                                <strong>{{ $phieu->ten_gia_su }}</strong>
                                                <small class="d-block text-muted">{{ $phieu->tieu_de }}</small>
                                            </td>
                                            <td>{{ $phieu->ma_giao_dich ?: '#PAY-' . $phieu->ma_thanh_toan }}</td>
                                            <td class="refund-amount">{{ number_format($phieu->so_tien_hoan, 0, ',', '.') }} đ</td>
                                            <td class="text-break">{{ $phieu->ly_do_hoan }}</td>
                                            <td>
                                                @if ($phieu->trang_thai === 'da_hoan_tien')
                                                    <span class="status-badge status-success">Đã hoàn tiền</span>
                                                @else
                                                    <span class="status-badge status-danger">Đã từ chối</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $phieu->ngay_tao ? date('d/m/Y H:i', strtotime($phieu->ngay_tao)) : '—' }}
                                                @if ($phieu->trang_thai === 'da_hoan_tien')
                                                    <a class="d-block small" href="{{ route('admin.refunds.print', $phieu->ma_hoan_phi) }}" target="_blank" rel="noopener">
                                                        <i class="bi bi-printer"></i> In biên nhận
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="empty-table">
                                                <p>Chưa có yêu cầu hoàn phí nào được xử lý.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    
                    <div class="mt-3">
                        {{ $danhSachHoanPhi->links() }}
                    </div>
                </div>
            </div>
            
            </div>
        </div>
        @endif
    </div>
</div>


{{-- HIỂN THỊ SỐ TIỀN CÒN CÓ THỂ HOÀN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectGiaoDich = document.getElementById('ma_thanh_toan');
    const inputSoTien = document.getElementById('so_tien_hoan');
    const refundLimit = document.getElementById('refund-limit');

    function capNhatSoTienToiDa() {
        const option = selectGiaoDich.options[selectGiaoDich.selectedIndex];

        if (!option || !option.dataset.amount) {
            refundLimit.textContent = 'Chọn giao dịch để xem số tiền tối đa có thể hoàn.';
            inputSoTien.removeAttribute('max');
            return;
        }

        const soTienConLai = Number(option.dataset.amount);

        inputSoTien.max = soTienConLai;

        refundLimit.textContent =
            'Số tiền tối đa có thể hoàn: ' +
            soTienConLai.toLocaleString('vi-VN') + ' VNĐ';
    }

    if (selectGiaoDich && inputSoTien && refundLimit) {
    selectGiaoDich.addEventListener('change', capNhatSoTienToiDa);
    capNhatSoTienToiDa();
}
});
    const receiptModal = document.getElementById('receiptModal');

    if (receiptModal) {
        receiptModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const image = button.getAttribute('data-image');

            document.getElementById('receiptImage').src = image;
        });

        receiptModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('receiptImage').src = '';
        });
    }
</script>
@endsection
