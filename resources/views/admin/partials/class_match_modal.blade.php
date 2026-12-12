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
                        <p class="small text-body-secondary mb-1">Thông tin bài đăng</p>
                        <p class="fw-semibold text-break mb-0">
                            #L{{ str_pad($lopHoc->ma_lop_hoc, 3, '0', STR_PAD_LEFT) }} · {{ $lopHoc->tieu_de }}
                        </p>
                    </div>

                    <form id="matchAssignForm{{ $lopHoc->ma_lop_hoc }}"
                          action="{{ route('admin.classes.assign', $lopHoc->ma_lop_hoc) }}"
                          method="POST"
                          class="col-md-4 mt-md-0">
                        @csrf
                        <label for="fee{{ $lopHoc->ma_lop_hoc }}" class="form-label small fw-semibold mb-1">
                            Phí nhận lớp (VNĐ) <span class="text-danger">*</span>
                        </label>
                        <input type="number"
                               id="fee{{ $lopHoc->ma_lop_hoc }}"
                               name="so_tien"
                               class="form-control"
                               min="1"
                               step="1"
                               value="750000"
                               required>
                    </form>

                    <div class="col-12">
                        <div class="border-top pt-3">
                            <dl class="row row-cols-2 row-cols-md-3 g-3 mb-0">
                                <div class="col">
                                    <dt class="small fw-semibold text-body-secondary">Môn học</dt>
                                    <dd class="mb-0 text-break">{{ $lopHoc->monHoc?->ten_mon_hoc ?: 'Chưa cập nhật' }}</dd>
                                </div>
                                <div class="col">
                                    <dt class="small fw-semibold text-body-secondary">Khối lớp</dt>
                                    <dd class="mb-0 text-break">{{ $lopHoc->khoi_lop ?: 'Chưa cập nhật' }}</dd>
                                </div>
                                <div class="col">
                                    <dt class="small fw-semibold text-body-secondary">Hình thức học</dt>
                                    <dd class="mb-0">{{ $lopHoc->hinh_thuc_day?->label() ?? 'Chưa cập nhật' }}</dd>
                                </div>
                                @if ($lopHoc->quan_huyen)
                                    <div class="col">
                                        <dt class="small fw-semibold text-body-secondary">Khu vực</dt>
                                        <dd class="mb-0 text-break">{{ $lopHoc->quan_huyen }}</dd>
                                    </div>
                                @endif
                                <div class="col">
                                    <dt class="small fw-semibold text-body-secondary">Học phí đề xuất</dt>
                                    <dd class="mb-0 fw-semibold">
                                        {{ number_format((float) $lopHoc->muc_gia, 0, ',', '.') }} {{ $lopHoc->don_vi_gia?->label() ?? 'đ' }}
                                    </dd>
                                </div>
                            </dl>

                            <div class="mt-3">
                                <p class="small fw-semibold text-body-secondary mb-1">Lịch học</p>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($lopHoc->lichHocs as $lich)
                                        <span class="badge text-bg-light border text-wrap">
                                            {{ $lich->thu_trong_tuan->label() }} ·
                                            {{ substr($lich->gio_bat_dau, 0, 5) }}–{{ substr($lich->gio_ket_thuc, 0, 5) }}
                                        </span>
                                    @empty
                                        <span>Chưa cập nhật lịch học</span>
                                    @endforelse
                                </div>
                            </div>

                            <div class="bg-body-tertiary rounded-2 p-3 mt-3">
                                <p class="small fw-semibold text-body-secondary mb-1">Yêu cầu của phụ huynh</p>
                                <p class="mb-0 text-break" style="white-space: pre-line;">{{ $lopHoc->yeu_cau_them ?: 'Không có yêu cầu thêm.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="h6 fw-bold mb-2">Ứng viên</h5>
                <div class="d-grid gap-3">
                    @forelse ($ungViens as $ungVien)
                        @php
                            $don = $ungVien['don'];
                            $giaSu = $don->giaSu;
                            $trangThaiDon = $don->trang_thai;
                            $hoSo = $giaSu->hoSoGiaSu;
                            $diemTrungBinh = $ungVien['diem_trung_binh'];
                            [$nhanUuTien, $mauNhan] = match ($ungVien['muc_uu_tien']) {
                                3 => ['Ưu tiên', 'text-bg-success'],
                                2 => ['Cần xác nhận', 'text-bg-warning'],
                                1 => ['Chưa phù hợp', 'text-bg-secondary'],
                                0 => ['Trùng lịch', 'text-bg-danger'],
                            };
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
                                                <span>({{ $ungVien['so_danh_gia'] }} đánh giá)</span>
                                            @else
                                                Chưa có đánh giá
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            <span class="badge {{ $mauNhan }}">{{ $nhanUuTien }}</span>
                                            <div class="small text-body-secondary mt-1">
                                                {{ implode(' · ', $ungVien['ly_do']) }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        @if ($trangThaiDon)
                                            <span class="badge {{ $trangThaiDon->badgeClass() }}">
                                                {{ $trangThaiDon->label() }}
                                            </span>
                                        @endif
                                        @if ($ungVien['co_the_chot'])
                                            <button type="submit"
                                                    form="matchAssignForm{{ $lopHoc->ma_lop_hoc }}"
                                                    name="ma_gia_su"
                                                    value="{{ $giaSu->mataikhoan }}"
                                                    class="btn btn-success btn-sm">
                                                Chốt giao lớp
                                            </button>
                                        @endif
                                    </div>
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
                            <p class="mb-0">Hiện không có ứng viên nào cho lớp này.</p>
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
