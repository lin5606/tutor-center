<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<div class="modal fade text-start"
     id="matchModal{{ $lopHoc->ma_lop_hoc }}"
     tabindex="-1"
     aria-labelledby="matchModalTitle{{ $lopHoc->ma_lop_hoc }}"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fs-5 fw-bold" id="matchModalTitle{{ $lopHoc->ma_lop_hoc }}">
                    Danh sách ứng viên &amp; Ghép lớp
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <div class="modal-body bg-body-tertiary p-3 p-sm-4">
                <div class="row g-3 align-items-start border rounded-3 bg-body p-3 mx-0 mt-0 mb-4">
                    <div class="col-md-8 mt-0">
                        <p class="small text-body-secondary mb-1">Lớp đang ghép</p>
                        <p class="fw-semibold text-break mb-0">
                            #L{{ str_pad($lopHoc->ma_lop_hoc, 3, '0', STR_PAD_LEFT) }} · {{ $lopHoc->tieu_de }}
                        </p>
                    </div>

                    <div class="col-md-4 mt-md-0">
                        <label for="fee{{ $lopHoc->ma_lop_hoc }}" class="form-label small fw-semibold mb-1">
                            Phí nhận lớp (VNĐ) <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               id="fee{{ $lopHoc->ma_lop_hoc }}"
                               class="form-control match-fee-input"
                               aria-describedby="feeError{{ $lopHoc->ma_lop_hoc }}"
                               min="1"
                               step="1000"
                               value="750000"
                               required>
                        <small id="feeError{{ $lopHoc->ma_lop_hoc }}" class="text-danger d-none fee-error">
                            Vui lòng nhập phí nhận lớp hợp lệ.
                        </small>
                    </div>
                </div>

                <div class="d-grid gap-3">
                    @forelse ($lopHoc->donUngTuyens->whereNotNull('giaSu') as $don)
                        @php
                            $giaSu = $don->giaSu;
                            $hoSo = $giaSu->hoSoGiaSu;
                            $danhGias = $giaSu->danhGiasNhanDuoc;
                            $diemTrungBinh = $danhGias->avg('so_sao');
                            $thongTinGiaSu = [
                                'Trường học' => $hoSo?->truong_hoc,
                                'Chuyên ngành' => $hoSo?->chuyen_nganh,
                                'Năm tốt nghiệp' => $hoSo?->nam_tot_nghiep,
                                'Hình thức dạy' => $hoSo?->hinh_thuc_day?->label(),
                                'Điện thoại' => $giaSu->so_dien_thoai,
                                'Email' => $giaSu->email,
                            ];
                        @endphp

                        <article class="card rounded-3">
                            <div class="card-body p-3">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-3 mb-3">
                                    <div>
                                        <h5 class="h6 fw-bold text-break mb-1">{{ $giaSu->ho_ten }}</h5>
                                        <div class="small text-body-secondary">
                                            @if ($diemTrungBinh !== null)
                                                <i class="bi bi-star-fill text-warning me-1" aria-hidden="true"></i>
                                                <span class="fw-semibold">{{ number_format($diemTrungBinh, 1, ',', '.') }}/5</span>
                                                <span>({{ $danhGias->count() }} đánh giá)</span>
                                            @else
                                                Chưa có đánh giá
                                            @endif
                                        </div>
                                    </div>

                                    <form action="{{ route('admin.classes.assign', $lopHoc->ma_lop_hoc) }}"
                                          method="POST"
                                          class="match-assign-form flex-shrink-0">
                                        @csrf
                                        <input type="hidden" name="ma_gia_su" value="{{ $giaSu->mataikhoan }}">
                                        <input type="hidden" name="so_tien" class="match-hidden-fee" value="750000">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Chốt giao lớp
                                        </button>
                                    </form>
                                </div>

                                <dl class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 border-top pt-3 mt-0 mb-0">
                                    @foreach ($thongTinGiaSu as $nhan => $giaTri)
                                        <div class="col mt-0 mb-3">
                                            <dt class="small fw-semibold text-body-secondary">{{ $nhan }}</dt>
                                            <dd class="text-break mb-0">{{ $giaTri ?: 'Chưa cập nhật' }}</dd>
                                        </div>
                                    @endforeach
                                </dl>

                                <div>
                                    <p class="small fw-semibold text-body-secondary mb-1">Môn dạy</p>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse ($hoSo?->monHocs ?? [] as $monHoc)
                                            <span class="badge text-bg-light border text-wrap text-break">
                                                {{ $monHoc->ten_mon_hoc }}
                                            </span>
                                        @empty
                                            <span>Chưa cập nhật</span>
                                        @endforelse
                                    </div>
                                </div>

                                @if ($hoSo?->gioi_thieu)
                                    <div class="mt-3">
                                        <p class="small fw-semibold text-body-secondary mb-1">Giới thiệu</p>
                                        <p class="text-break mb-0">{{ $hoSo->gioi_thieu }}</p>
                                    </div>
                                @endif

                                @if ($don->loi_nhan)
                                    <div class="bg-body-tertiary rounded-2 p-3 mt-3">
                                        <p class="small fw-semibold text-body-secondary mb-1">Lời nhắn ứng tuyển</p>
                                        <p class="text-break mb-0">{{ $don->loi_nhan }}</p>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="border rounded-3 bg-body text-center text-body-secondary p-4">
                            <i class="bi bi-people fs-4" aria-hidden="true"></i>
                            <p class="mb-0">Hiện chưa có gia sư ứng tuyển lớp học này.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ĐỒNG BỘ PHÍ VÀO FORM CỦA TỪNG ỨNG VIÊN --}}
<script>
(function () {

    const modal = document.getElementById('matchModal{{ $lopHoc->ma_lop_hoc }}');

    if (!modal) {
        return;
    }

    const feeInput = modal.querySelector('.match-fee-input');
    const forms = modal.querySelectorAll('.match-assign-form');
    const feeError = modal.querySelector('.fee-error');

    if (!feeInput) {
        return;
    }

    // Đồng bộ phí nhận lớp vào form
    function updateFee() {

        const fee = feeInput.value;

        forms.forEach(function (form) {

            const hiddenFee = form.querySelector('.match-hidden-fee');

            if (hiddenFee) {
                hiddenFee.value = fee;
            }

        });

    }

    // Ẩn thông báo lỗi khi nhập lại
    feeInput.addEventListener('input', function () {

        updateFee();

        feeError.classList.add('d-none');
        feeInput.classList.remove('is-invalid');

    });

    // Kiểm tra trước khi gửi form
    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            updateFee();

            if (
                feeInput.value.trim() === '' ||
                Number(feeInput.value) <= 0
            ) {

                event.preventDefault();

                feeError.classList.remove('d-none');
                feeInput.classList.add('is-invalid');

                feeInput.focus();

            }

        });

    });

    // Đồng bộ ngay khi khởi tạo
    updateFee();

})();
</script>