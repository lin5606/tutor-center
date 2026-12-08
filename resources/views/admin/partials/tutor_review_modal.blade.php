<div class="modal fade"
     id="tutorModal{{ $hoSo->ma_ho_so }}"
     tabindex="-1"
     aria-labelledby="tutorModalLabel{{ $hoSo->ma_ho_so }}"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tutorModalLabel{{ $hoSo->ma_ho_so }}">
                    Hồ sơ gia sư
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="border rounded-3 p-3 h-100 text-center">
                            <h6 class="fw-bold mb-3">Giấy tờ minh chứng</h6>
                            @if ($hoSo->anh_minh_chung)
                                <a href="{{ asset('storage/' . ltrim($hoSo->anh_minh_chung, '/')) }}"
                                   target="_blank"
                                   rel="noopener">
                                    <img src="{{ asset('storage/' . ltrim($hoSo->anh_minh_chung, '/')) }}"
                                         alt="Giấy tờ minh chứng"
                                         class="img-fluid rounded border"
                                         style="max-height: 320px; object-fit: contain;">
                                </a>
                                <div class="small text-muted mt-2">Nhấn vào ảnh để mở kích thước đầy đủ</div>
                            @else
                                <div class="py-5 text-muted">
                                    <i class="bi bi-file-earmark-image fs-1"></i>
                                    <p class="mt-2 mb-0">Chưa có giấy tờ minh chứng</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-7">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Họ tên</dt>
                            <dd class="col-sm-8">{{ $hoSo->taiKhoan?->ho_ten ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Email</dt>
                            <dd class="col-sm-8">{{ $hoSo->taiKhoan?->email ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Điện thoại</dt>
                            <dd class="col-sm-8">{{ $hoSo->taiKhoan?->so_dien_thoai ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Trường học</dt>
                            <dd class="col-sm-8">{{ $hoSo->truong_hoc ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Chuyên ngành</dt>
                            <dd class="col-sm-8">{{ $hoSo->chuyen_nganh ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Năm tốt nghiệp</dt>
                            <dd class="col-sm-8">{{ $hoSo->nam_tot_nghiep ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Hình thức dạy</dt>
                            <dd class="col-sm-8">{{ $hoSo->hinh_thuc_day?->label() ?? 'Chưa cập nhật' }}</dd>

                            <dt class="col-sm-4">Môn đăng ký</dt>
                            <dd class="col-sm-8">
                                @forelse ($hoSo->monHocs as $monHoc)
                                    <span class="badge bg-light text-dark border mb-1">{{ $monHoc->ten_mon_hoc }}</span>
                                @empty
                                    Chưa đăng ký môn học
                                @endforelse
                            </dd>
                        </dl>

                        <div class="mt-3">
                            <strong>Giới thiệu:</strong>
                            <p class="border rounded bg-light p-3 mb-0">
                                {{ $hoSo->gioi_thieu ?: 'Chưa cập nhật lời giới thiệu.' }}
                            </p>
                        </div>

                        @if ($hoSo->trang_thai_duyet->value === 'tu_choi' && $hoSo->ly_do_tu_choi)
                            <div class="alert alert-danger mt-3 mb-0">
                                <strong>Lý do từ chối:</strong> {{ $hoSo->ly_do_tu_choi }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if ($hoSo->trang_thai_duyet->value === 'cho_duyet')
                <div class="modal-footer justify-content-between">
                    <form method="POST"
                          action="{{ route('admin.tutors.reject', $hoSo->ma_ho_so) }}"
                          class="d-flex align-items-center gap-2 flex-grow-1">
                        @csrf
                        <input type="text"
                               name="ly_do_tu_choi"
                               class="form-control"
                               placeholder="Lý do từ chối"
                               maxlength="1000"
                               required>
                        <button type="submit" class="btn btn-danger text-nowrap">
                            Từ chối
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.tutors.approve', $hoSo->ma_ho_so) }}">
                        @csrf
                        <button type="submit" class="btn btn-success text-nowrap">
                            <i class="bi bi-check-lg"></i> Duyệt hồ sơ
                        </button>
                    </form>
                </div>
            @else
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
