@extends('layouts.app')

{{-- GIAO DIỆN THANH TOÁN & HOÀN PHÍ | Đường dẫn: /gia-su/thanh-toan | Controller: TutorPaymentController --}}
@section('title', 'Thanh toán & Hoàn phí')

@push('styles')
<style>
    .tutor-payment-history-table {
        min-width: 980px;
    }

    .tutor-payment-history-table th:last-child,
    .tutor-payment-history-table td:last-child {
        min-width: 220px;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Thanh toán & Hoàn phí</h2>

    {{-- Thông báo thành công hoặc lỗi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        {{-- FORM NỘP MINH CHỨNG --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Gửi thông tin thanh toán</div>
                <div class="card-body">
                    @if($lopChoDongPhi->isEmpty())
                        <p class="text-muted mb-0">Hiện không có lớp nào cần đóng phí.</p>
                    @else
                        {{-- Chọn lớp trước (nếu nhiều lớp) --}}
                        @if($lopChoDongPhi->count() > 1)
                            <div class="mb-3">
                                <label class="form-label">Chọn lớp cần thanh toán</label>
                                <select id="chon-lop" class="form-select">
                                    @foreach($lopChoDongPhi as $lop)
                                        <option value="{{ $lop->ma_lop_hoc }}">
                                            {{ $lop->tieu_de }} (Mã: #{{ $lop->ma_lop_hoc }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @php $firstLop = $lopChoDongPhi->first(); @endphp
                        <form action="{{ route('tutor.payments.submit', $firstLop->ma_lop_hoc) }}"
                              method="POST" enctype="multipart/form-data" id="form-thanh-toan">
                            @csrf
                            <p class="text-muted">
                                Phí nhận lớp đã được quản trị viên xác định khi giao lớp.
                            </p>
                            <div class="mb-3">
                                {{-- Chọn phương thức thanh toán --}}
                                <label class="form-label">Phương thức thanh toán</label>
                                <select name="phuong_thuc" id="phuong_thuc"
                                        class="form-select @error('phuong_thuc') is-invalid @enderror" required>
                                    @foreach(\App\Enums\PhuongThucThanhToan::cases() as $pt)
                                        <option value="{{ $pt->value }}" @selected(old('phuong_thuc') === $pt->value)>
                                            {{ $pt->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('phuong_thuc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            {{-- Mã giao dịch và ảnh biên lai, tự ẩn khi chọn tiền mặt --}}
                            <div id="payment-proof-fields">
                                <div class="mb-3" id="ma-giao-dich-group">
                                    <label class="form-label">Mã giao dịch</label>
                                    <input type="text" name="ma_giao_dich" id="ma-giao-dich"
                                           class="form-control @error('ma_giao_dich') is-invalid @enderror"
                                           value="{{ old('ma_giao_dich') }}">
                                    @error('ma_giao_dich') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ảnh biên lai</label>
                                    <input type="file" name="anh_bien_lai" id="anh_bien_lai"
                                           class="form-control @error('anh_bien_lai') is-invalid @enderror"
                                           accept="image/*">
                                    @error('anh_bien_lai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Gửi xác nhận</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- LỊCH SỬ THANH TOÁN --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Lịch sử thanh toán</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 tutor-payment-history-table">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-nowrap">Mã TT</th>
                                    <th>Lớp học</th>
                                    <th class="text-nowrap">Số tiền</th>
                                    <th class="text-nowrap">Phương thức</th>
                                    <th class="text-nowrap">Trạng thái</th>
                                    <th class="text-nowrap">Ngày tạo</th>
                                    <th class="text-nowrap">Hoàn phí</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lichSuThanhToan as $tt)
                                    <tr>
                                        <td class="text-nowrap">#{{ $tt->ma_thanh_toan }}</td>
                                        <td>{{ $tt->lopHoc->tieu_de ?? 'N/A' }}</td>
                                        <td class="text-nowrap">{{ number_format($tt->so_tien, 0, ',', '.') }} đ</td>
                                        <td>
                                            <span class="badge {{ $tt->phuong_thuc->badgeClass() }}">
                                                {{ $tt->phuong_thuc->label() }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $tt->trang_thai->badgeClass() }}">
                                                {{ $tt->trang_thai->label() }}
                                            </span>
                                        </td>
                                        <td class="text-nowrap">{{ $tt->ngay_tao?->format('d/m/Y') }}</td>
                                        <td>
                                            {{-- Các yêu cầu hoàn phí đã gửi của giao dịch này --}}
                                            @forelse($tt->hoanPhi as $hoanPhi)
                                                <div class="small mb-1 text-nowrap">
                                                    {{ number_format($hoanPhi->so_tien_hoan, 0, ',', '.') }} đ
                                                    <span class="badge {{ $hoanPhi->trang_thai->badgeClass() }}">
                                                        {{ $hoanPhi->trang_thai->label() }}
                                                    </span>
                                                    @if ($hoanPhi->trang_thai === \App\Enums\TrangThaiHoanPhi::TuChoi
                                                        && $hoanPhi->ly_do_tu_choi)
                                                        <div class="text-danger text-wrap mt-1">
                                                            Lý do: {{ $hoanPhi->ly_do_tu_choi }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @empty
                                                <span class="text-muted">—</span>
                                            @endforelse

                                            {{-- Nút yêu cầu hoàn phí chỉ hiện khi giao dịch đã xác nhận và còn tiền để hoàn --}}
                                            @if ($tt->trang_thai === \App\Enums\TrangThaiThanhToan::DaXacNhan
                                                && $tt->so_tien_con_lai_hoan_phi > 0)
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary mt-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#requestRefundModal"
                                                        data-payment-id="{{ $tt->ma_thanh_toan }}"
                                                        data-remaining="{{ number_format($tt->so_tien_con_lai_hoan_phi, 2, '.', '') }}"
                                                        data-payment-code="{{ $tt->ma_giao_dich ?: '#PAY-' . $tt->ma_thanh_toan }}">
                                                    Yêu cầu hoàn phí
                                                </button>
                                                <div class="small text-muted mt-1">
                                                    Còn tối đa {{ number_format($tt->so_tien_con_lai_hoan_phi, 0, ',', '.') }} đ
                                                </div>
                                            @elseif ($tt->trang_thai === \App\Enums\TrangThaiThanhToan::DaXacNhan)
                                                <span class="small text-muted">Đã yêu cầu hết số tiền có thể hoàn</span>
                                            @elseif ($tt->trang_thai === \App\Enums\TrangThaiThanhToan::ThatBai)
                                                @if ($tt->ly_do_tu_choi)
                                                    <div class="text-danger small mt-1">
                                                        Lý do từ chối: {{ $tt->ly_do_tu_choi }}
                                                    </div>
                                                    <div class="text-muted small mt-1">
                                                        Có thể gửi lại thông tin thanh toán ở form phía trên.
                                                    </div>
                                                @endif
                                            @else
                                                <span class="small text-muted">Chỉ áp dụng với giao dịch đã xác nhận</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-3 text-muted">Chưa có giao dịch.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- HỘP YÊU CẦU HOÀN PHÍ: nhập số tiền và lý do, gửi cho quản trị viên duyệt --}}
<div class="modal fade" id="requestRefundModal" tabindex="-1" aria-labelledby="requestRefundModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="requestRefundForm"
                  action="{{ route('tutor.payments.refunds.store', ['id' => '__PAYMENT_ID__']) }}"
                  method="POST">
                @csrf
                <input type="hidden" name="refund_payment_id" id="refund_payment_id" value="{{ old('refund_payment_id') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="requestRefundModalLabel">Yêu cầu hoàn phí</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">
                        Giao dịch <strong id="refundPaymentCode"></strong>.
                        Yêu cầu sẽ được gửi Admin duyệt.
                    </p>

                    <div class="mb-3">
                        <label for="refundAmount" class="form-label">Số tiền đề xuất (VNĐ)</label>
                        <input type="number"
                               class="form-control @error('so_tien_hoan') is-invalid @enderror"
                               id="refundAmount"
                               name="so_tien_hoan"
                               min="0.01"
                               step="0.01"
                               value="{{ old('so_tien_hoan') }}"
                               required>
                        <small class="form-text text-muted" id="refundRemaining"></small>
                        @error('so_tien_hoan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="refundReason" class="form-label">Lý do hoàn phí</label>
                        <textarea class="form-control @error('ly_do_hoan') is-invalid @enderror"
                                  id="refundReason"
                                  name="ly_do_hoan"
                                  rows="4"
                                  maxlength="2000"
                                  required>{{ old('ly_do_hoan') }}</textarea>
                        @error('ly_do_hoan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentMethod = document.querySelector('[name="phuong_thuc"]');
    const transactionCode = document.getElementById('ma-giao-dich');
    const transactionGroup = document.getElementById('ma-giao-dich-group');
    const proofFields = document.getElementById('payment-proof-fields');
    const receipt = document.getElementById('anh_bien_lai');

    // Chọn tiền mặt thì ẩn và không bắt buộc nhập mã giao dịch, ảnh biên lai
    function toggleProofFields() {
        if (!paymentMethod || !transactionCode || !transactionGroup || !proofFields || !receipt) return;
        const isCash = paymentMethod.value === 'tien_mat';
        proofFields.style.display = isCash ? 'none' : '';
        transactionCode.required = !isCash;
        receipt.required = !isCash;
    }

    paymentMethod?.addEventListener('change', toggleProofFields);
    toggleProofFields();

    const modal = document.getElementById('requestRefundModal');
    const form = document.getElementById('requestRefundForm');
    const amount = document.getElementById('refundAmount');
    const paymentId = document.getElementById('refund_payment_id');
    const paymentCode = document.getElementById('refundPaymentCode');
    const remaining = document.getElementById('refundRemaining');
    const actionTemplate = @json(route('tutor.payments.refunds.store', ['id' => '__PAYMENT_ID__']));

    // Đưa thông tin giao dịch được chọn vào hộp hoàn phí và giới hạn số tiền tối đa
    function selectPayment(button, preserveValues) {
        const id = button.dataset.paymentId;
        const maxAmount = button.dataset.remaining;

        form.action = actionTemplate.replace('__PAYMENT_ID__', id);
        paymentId.value = id;
        amount.max = maxAmount;
        paymentCode.textContent = button.dataset.paymentCode;
        remaining.textContent = 'Số tiền còn có thể yêu cầu: ' + Number(maxAmount).toLocaleString('vi-VN') + ' đ.';

        if (!preserveValues) {
            amount.value = '';
            document.getElementById('refundReason').value = '';
        }
    }

    document.querySelectorAll('[data-bs-toggle="modal"][data-payment-id]').forEach(function (button) {
        button.addEventListener('click', function () {
            selectPayment(button, false);
        });
    });

    // Nhập sai thì sau khi tải lại trang sẽ tự mở lại hộp hoàn phí
    const oldPaymentId = @json(old('refund_payment_id'));
    if (oldPaymentId) {
        const button = Array.from(document.querySelectorAll('[data-bs-toggle="modal"][data-payment-id]'))
            .find(function (candidate) {
                return candidate.dataset.paymentId === String(oldPaymentId);
            });
        if (button) {
            selectPayment(button, true);
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    }
});
</script>
@endpush

@if($lopChoDongPhi->count() > 1)
@push('scripts')
<script>
    // Đổi lớp thì đổi địa chỉ gửi của form theo mã lớp đó
    document.getElementById('chon-lop')?.addEventListener('change', function () {
        const form = document.getElementById('form-thanh-toan');
        const maLop = this.value;
        form.action = "{{ route('tutor.payments.submit', ':id') }}".replace(':id', maLop);
    });
</script>
@endpush
@endif
@endsection
