<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<div class="modal fade"
     id="matchModal{{ $lopHoc->ma_lop_hoc }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content match-modal-content">

            {{-- HEADER --}}
            <div class="modal-header">
                <h4 class="modal-title fw-bold">
                    Danh sách ứng viên & Ghép lớp
                </h4>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body">

                <div class="match-class-info">
                    Đang ghép gia sư cho lớp

                    <strong>
                        #L{{ str_pad($lopHoc->ma_lop_hoc, 3, '0', STR_PAD_LEFT) }}:
                        {{ $lopHoc->tieu_de }}
                    </strong>
                </div>

                {{-- PHÍ NHẬN LỚP --}}
                <div class="mb-4">
    <label for="fee{{ $lopHoc->ma_lop_hoc }}"
           class="form-label fw-bold">
        Nhập số tiền Phí nhận lớp (VNĐ) *
    </label>

    <input type="number"
           id="fee{{ $lopHoc->ma_lop_hoc }}"
           class="form-control match-fee-input"
           min="1"
           step="1000"
           value="750000"
           required>

    <small class="text-danger d-none fee-error">
        Vui lòng nhập phí nhận lớp hợp lệ.
    </small>
</div>
                {{-- DANH SÁCH ỨNG VIÊN --}}
                <div class="match-applicant-list">

                    @forelse($lopHoc->donUngTuyens as $don)

                        @php
                            $giaSu = $don->giaSu;
                            $hoSo = $giaSu ? $giaSu->hoSoGiaSu : null;
                            $diemTrungBinh = $giaSu
                                ? $giaSu->danhGiasNhanDuoc->avg('so_sao')
                                : null;
                        @endphp

                        @if($giaSu)

                            <div class="match-applicant">

                                <div class="applicant-information">

                                    <h5>
                                        {{ $giaSu->ho_ten }}

                                        <span class="applicant-rating">
                                            <i class="bi bi-star-fill"></i>

                                            {{ $diemTrungBinh
                                                ? number_format($diemTrungBinh, 1)
                                                : 'Chưa có đánh giá' }}
                                        </span>
                                    </h5>

                                    <p>
                                        {{ $hoSo->truong_hoc ?? 'Chưa cập nhật trường học' }}
                                        —

                                        @if($hoSo && $hoSo->monHocs->count())
                                            {{ $hoSo->monHocs->pluck('ten_mon_hoc')->implode(', ') }}
                                        @else
                                            Chưa cập nhật môn dạy
                                        @endif
                                    </p>

                                    @if($don->loi_nhan)
                                        <small class="text-muted">
                                            Lời nhắn: {{ $don->loi_nhan }}
                                        </small>
                                    @endif

                                </div>

                                {{-- FORM CHỐT GIAO LỚP --}}
                                <form action="{{ route('admin.classes.assign', $lopHoc->ma_lop_hoc) }}"
                                      method="POST"
                                      class="match-assign-form">

                                    @csrf

                                    <input type="hidden"
                                           name="ma_gia_su"
                                           value="{{ $giaSu->mataikhoan }}">

                                    <input type="hidden"
                                           name="so_tien"
                                           class="match-hidden-fee"
                                           value="750000">

                                    <button type="submit"
                                            class="btn btn-success btn-assign">
                                        Chốt giao lớp
                                    </button>

                                </form>

                            </div>

                        @endif

                    @empty

                        <div class="no-applicant">
                            <i class="bi bi-people"></i>
                            <p class="mb-0">
                                Hiện chưa có gia sư ứng tuyển lớp học này.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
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