@use('Illuminate\Support\Facades\Storage')

@php
    $anhBienLai = null;
    if ($thanhToan->anh_bien_lai) {
        $duongDan = ltrim($thanhToan->anh_bien_lai, '/');
        $anhMau = 'images/payment/' . basename($duongDan);

        if (str_starts_with($duongDan, 'https://') || str_starts_with($duongDan, 'http://')) {
            $anhBienLai = $duongDan;
        } elseif (Storage::disk('public')->exists($duongDan)) {
            $anhBienLai = asset('storage/' . $duongDan);
        } elseif (is_file(public_path($anhMau))) {
            $anhBienLai = asset($anhMau);
        }
    }
@endphp

<div class="modal fade text-start"
     id="classPaymentReceipt{{ $thanhToan->ma_thanh_toan }}"
     tabindex="-1"
     aria-labelledby="classPaymentReceiptTitle{{ $thanhToan->ma_thanh_toan }}"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="classPaymentReceiptTitle{{ $thanhToan->ma_thanh_toan }}" class="modal-title fs-5 fw-bold">
                    Biên lai thanh toán phí nhận lớp
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <div class="modal-body">
                <p class="fw-semibold mb-3">
                    #L{{ str_pad($lopHoc->ma_lop_hoc, 3, '0', STR_PAD_LEFT) }} · {{ $lopHoc->tieu_de }}
                </p>

                <dl class="row row-cols-1 row-cols-sm-2 g-2 mb-3">
                    <div class="col">
                        <dt>Gia sư</dt>
                        <dd>{{ $lopHoc->giaSuDuocGiao?->ho_ten ?? '#' . $thanhToan->ma_gia_su }}</dd>
                    </div>
                    <div class="col">
                        <dt>Số tiền</dt>
                        <dd>{{ number_format((float) $thanhToan->so_tien, 0, ',', '.') }} đ</dd>
                    </div>
                    <div class="col">
                        <dt>Mã giao dịch</dt>
                        <dd class="text-break">{{ $thanhToan->ma_giao_dich ?: '#PAY-' . $thanhToan->ma_thanh_toan }}</dd>
                    </div>
                    <div class="col">
                        <dt>Phương thức</dt>
                        <dd>{{ $thanhToan->phuong_thuc?->label() ?? 'Chưa cập nhật' }}</dd>
                    </div>
                    <div class="col">
                        <dt>Trạng thái</dt>
                        <dd>
                            <span class="badge {{ $thanhToan->trang_thai->badgeClass() }}">
                                {{ $thanhToan->trang_thai->label() }}
                            </span>
                        </dd>
                    </div>
                </dl>

                <div class="border rounded-3 bg-body-tertiary p-3 text-center">
                    @if ($anhBienLai)
                        <a href="{{ $anhBienLai }}" target="_blank" rel="noopener" aria-label="Mở ảnh biên lai kích thước đầy đủ">
                            <img src="{{ $anhBienLai }}" alt="Ảnh biên lai thanh toán" class="img-fluid rounded"
                                 style="max-height: 55vh; object-fit: contain;" loading="lazy">
                        </a>
                    @else
                        <p class="text-muted mb-0">Chưa có ảnh biên lai.</p>
                    @endif
                </div>
            </div>

            <div class="modal-footer">
                <div class="collapse w-100" id="classPaymentReject{{ $thanhToan->ma_thanh_toan }}">
                    <form action="{{ route('admin.payments.reject', $thanhToan->ma_thanh_toan) }}"
                          method="POST"
                          class="border rounded-3 p-3">
                        @csrf
                        @method('PATCH')
                        <label for="classPaymentRejectReason{{ $thanhToan->ma_thanh_toan }}" class="form-label fw-semibold">
                            Lý do từ chối
                        </label>
                        <textarea id="classPaymentRejectReason{{ $thanhToan->ma_thanh_toan }}"
                                  name="ly_do_tu_choi" class="form-control" rows="3"
                                  maxlength="1000" required></textarea>
                        <div class="text-end mt-2">
                            <button type="submit" class="btn btn-danger">Gửi lý do và từ chối</button>
                        </div>
                    </form>
                </div>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-outline-danger"
                        data-bs-toggle="collapse"
                        data-bs-target="#classPaymentReject{{ $thanhToan->ma_thanh_toan }}"
                        aria-controls="classPaymentReject{{ $thanhToan->ma_thanh_toan }}"
                        aria-expanded="false">
                    Từ chối
                </button>
                <form action="{{ route('admin.payments.confirm', $thanhToan->ma_thanh_toan) }}"
                      method="POST"
                      onsubmit="return confirm('Xác nhận giao dịch thanh toán này?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">Xác nhận</button>
                </form>
            </div>
        </div>
    </div>
</div>
