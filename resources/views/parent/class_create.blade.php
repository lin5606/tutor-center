@extends('layouts.app')

@section('title', 'Đăng yêu cầu tìm gia sư')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous" rel="stylesheet">
@endpush

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous" rel="stylesheet">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <a href="{{ url('/') }}" class="btn btn-link text-decoration-none ps-0 mb-3 fw-semibold" style="color: var(--brand-primary, #1d4ed8);">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>

            <div class="brand-card shadow-sm p-4 p-md-5">
                <div class="pb-3 mb-4" style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <h3 class="fw-bold mb-1" style="color: var(--brand-primary, #1d4ed8);">Đăng yêu cầu tìm gia sư</h3>
                    <p class="text-muted small mb-0">
                        Tin đăng sẽ được Admin kiểm duyệt trước khi hiển thị công khai (địa chỉ nhà riêng luôn được ẩn).
                    </p>
                </div>

                <form method="POST" action="{{ route('parent.classes.store') }}" novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="tieu_de" class="form-label fw-semibold small">Tiêu đề lớp học <span class="text-danger">*</span></label>
                            <input type="text" id="tieu_de" name="tieu_de" value="{{ old('tieu_de') }}"
                                   class="form-control @error('tieu_de') is-invalid @enderror"
                                   style="border-color: var(--brand-border, #e2e8f0);"
                                   placeholder="VD: Tìm gia sư Toán lớp 9 ôn thi vào 10 khu vực Cầu Giấy" required>
                            @error('tieu_de') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="ma_mon_hoc" class="form-label fw-semibold small">Môn học <span class="text-danger">*</span></label>
                            <select id="ma_mon_hoc" name="ma_mon_hoc"
                                    class="form-select @error('ma_mon_hoc') is-invalid @enderror"
                                    style="border-color: var(--brand-border, #e2e8f0);" required>
                                <option value="">-- Chọn môn học --</option>
                                @foreach ($monHocs as $mon)
                                    <option value="{{ $mon->ma_mon_hoc }}" {{ old('ma_mon_hoc') == $mon->ma_mon_hoc ? 'selected' : '' }}>
                                        {{ $mon->ten_mon_hoc }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ma_mon_hoc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="khoi_lop" class="form-label fw-semibold small">Khối lớp / Trình độ <span class="text-danger">*</span></label>
                            <input type="text" id="khoi_lop" name="khoi_lop" value="{{ old('khoi_lop') }}"
                                   class="form-control @error('khoi_lop') is-invalid @enderror"
                                   style="border-color: var(--brand-border, #e2e8f0);"
                                   placeholder="VD: Lớp 9, Lớp 12..." required>
                            @error('khoi_lop') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="hinh_thuc_day" class="form-label fw-semibold small">Hình thức học <span class="text-danger">*</span></label>
                            <select id="hinh_thuc_day" name="hinh_thuc_day"
                                    class="form-select @error('hinh_thuc_day') is-invalid @enderror"
                                    style="border-color: var(--brand-border, #e2e8f0);" required>
                                @php
                                    $nhanHinhThuc = [
                                        'truc_tiep' => 'Học trực tiếp tại nhà',
                                        'truc_tuyen' => 'Học trực tuyến (Online)',
                                        'ca_hai' => 'Cả hai (Trực tiếp & Trực tuyến)',
                                    ];
                                @endphp
                                @foreach (\App\Enums\HinhThucDay::cases() as $hinhThuc)
                                    <option value="{{ $hinhThuc->value }}" @selected(old('hinh_thuc_day', \App\Enums\HinhThucDay::TrucTiep->value) === $hinhThuc->value)>
                                        {{ $nhanHinhThuc[$hinhThuc->value] ?? $hinhThuc->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hinh_thuc_day') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Địa chỉ (ẩn khi chọn học trực tuyến) --}}
                        <div class="col-12" id="address-fields">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="quan_huyen" class="form-label fw-semibold small">Quận / Huyện (Công khai) <span class="text-danger">*</span></label>
                                    <input type="text" id="quan_huyen" name="quan_huyen" value="{{ old('quan_huyen') }}"
                                           class="form-control @error('quan_huyen') is-invalid @enderror"
                                           style="border-color: var(--brand-border, #e2e8f0);"
                                           placeholder="VD: Quận Cầu Giấy, Hà Nội">
                                    @error('quan_huyen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-7">
                                    <label for="dia_chi_rieng_tu" class="form-label fw-semibold small">Địa chỉ nhà riêng (Bảo mật tuyệt đối) <span class="text-danger">*</span></label>
                                    <input type="text" id="dia_chi_rieng_tu" name="dia_chi_rieng_tu" value="{{ old('dia_chi_rieng_tu') }}"
                                           class="form-control @error('dia_chi_rieng_tu') is-invalid @enderror"
                                           style="border-color: var(--brand-border, #e2e8f0);"
                                           placeholder="Số nhà, ngõ, tên đường...">
                                    @error('dia_chi_rieng_tu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text text-warning-emphasis mt-1">
                                        <i class="bi bi-lock-fill text-warning me-1"></i>Chỉ mở khóa cho gia sư sau khi Admin xác nhận phí nhận lớp.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="muc_gia" class="form-label fw-semibold small">Mức học phí đề xuất (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" id="muc_gia" name="muc_gia" value="{{ old('muc_gia') }}" min="50000" step="10000"
                                   class="form-control text-danger fw-semibold @error('muc_gia') is-invalid @enderror"
                                   style="border-color: var(--brand-border, #e2e8f0);"
                                   placeholder="VD: 250000" required>
                            @error('muc_gia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="don_vi_gia" class="form-label fw-semibold small">Đơn vị tính <span class="text-danger">*</span></label>
                            <select id="don_vi_gia" name="don_vi_gia"
                                    class="form-select @error('don_vi_gia') is-invalid @enderror"
                                    style="border-color: var(--brand-border, #e2e8f0);" required>
                                <option value="theo_buoi" {{ old('don_vi_gia', 'theo_buoi') === 'theo_buoi' ? 'selected' : '' }}>Mỗi buổi</option>
                                <option value="theo_thang" {{ old('don_vi_gia') === 'theo_thang' ? 'selected' : '' }}>Mỗi tháng</option>
                            </select>
                            @error('don_vi_gia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Lịch học động (bố cục thoáng giống mẫu) --}}
                        <div class="col-12 mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-bold mb-0">
                                    <i class="bi bi-calendar-week text-primary me-1"></i>Lịch học có thể học trong tuần <span class="text-danger">*</span>
                                </label>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-schedule">
                                    <i class="bi bi-plus-lg me-1"></i>Thêm khung giờ
                                </button>
                            </div>

                            @error('lich_hoc')
                                <div class="alert alert-danger py-2 small">{{ $message }}</div>
                            @enderror

                            @php
                                $oldSchedules = old('lich_hoc', [
                                    ['thu_trong_tuan' => 'thu_2', 'gio_bat_dau' => '19:00', 'gio_ket_thuc' => '21:00'],
                                    ['thu_trong_tuan' => 'thu_4', 'gio_bat_dau' => '19:00', 'gio_ket_thuc' => '21:00'],
                                ]);
                            @endphp

                            <div id="schedule-container" class="d-flex flex-column gap-2">
                                @foreach ($oldSchedules as $index => $lich)
                                    <div class="row g-2 align-items-start schedule-row">
                                        <div class="col-md-4">
                                            <select name="lich_hoc[{{ $index }}][thu_trong_tuan]"
                                                    class="form-select form-select-sm @error("lich_hoc.$index.thu_trong_tuan") is-invalid @enderror" required>
                                                @foreach ($thuTrongTuans as $thu)
                                                    <option value="{{ $thu->value }}"
                                                        {{ ($lich['thu_trong_tuan'] ?? '') === $thu->value ? 'selected' : '' }}>
                                                        {{ method_exists($thu, 'label') ? $thu->label() : $thu->value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="time" name="lich_hoc[{{ $index }}][gio_bat_dau]"
                                                   value="{{ $lich['gio_bat_dau'] ?? '' }}"
                                                   class="form-control form-control-sm @error("lich_hoc.$index.gio_bat_dau") is-invalid @enderror" required>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="time" name="lich_hoc[{{ $index }}][gio_ket_thuc]"
                                                   value="{{ $lich['gio_ket_thuc'] ?? '' }}"
                                                   class="form-control form-control-sm @error("lich_hoc.$index.gio_ket_thuc") is-invalid @enderror" required>
                                            @error("lich_hoc.$index.gio_ket_thuc")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-remove-schedule" title="Xóa buổi học">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <label for="yeu_cau_them" class="form-label fw-semibold small">Yêu cầu thêm về gia sư</label>
                            <textarea id="yeu_cau_them" name="yeu_cau_them" rows="3"
                                      class="form-control @error('yeu_cau_them') is-invalid @enderror"
                                      style="border-color: var(--brand-border, #e2e8f0);"
                                      placeholder="VD: Ưu tiên sinh viên nữ ĐH Sư Phạm, nhiệt tình, có kinh nghiệm dạy kèm...">{{ old('yeu_cau_them') }}</textarea>
                            @error('yeu_cau_them') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-brand px-4">
                            <i class="bi bi-send-check me-1"></i>Gửi yêu cầu chờ duyệt
                        </button>
                        <a href="{{ url('/') }}" class="btn btn-light border px-4">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<template id="schedule-row-template">
    <div class="row g-2 align-items-start schedule-row">
        <div class="col-md-4">
            <select name="lich_hoc[__INDEX__][thu_trong_tuan]" class="form-select form-select-sm" required>
                @foreach ($thuTrongTuans as $thu)
                    <option value="{{ $thu->value }}">{{ method_exists($thu, 'label') ? $thu->label() : $thu->value }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="time" name="lich_hoc[__INDEX__][gio_bat_dau]" value="19:00" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <input type="time" name="lich_hoc[__INDEX__][gio_ket_thuc]" value="21:00" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-remove-schedule" title="Xóa buổi học">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hinhThucSelect = document.getElementById('hinh_thuc_day');
    const addressFields  = document.getElementById('address-fields');

    const quanHuyenInput = document.getElementById('quan_huyen');
    const diaChiInput    = document.getElementById('dia_chi_rieng_tu');

    // Chỉ ẩn địa chỉ khi học trực tuyến; Trực tiếp và Cả hai đều bắt buộc nhập
    function toggleAddressFields() {
        const isOnline = hinhThucSelect.value === 'truc_tuyen';
        addressFields.style.display = isOnline ? 'none' : '';
        quanHuyenInput.required = !isOnline;
        diaChiInput.required = !isOnline;
    }
    hinhThucSelect.addEventListener('change', toggleAddressFields);
    toggleAddressFields();

    const container = document.getElementById('schedule-container');
    const template  = document.getElementById('schedule-row-template').innerHTML;
    let rowIndex    = container.querySelectorAll('.schedule-row').length;

    document.getElementById('btn-add-schedule').addEventListener('click', function () {
        container.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', rowIndex++));
    });

    container.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-remove-schedule');
        if (!btn) return;
        const rows = container.querySelectorAll('.schedule-row');
        if (rows.length > 1) {
            btn.closest('.schedule-row').remove();
        } else {
            alert('Lớp học cần có ít nhất 1 khung lịch học.');
        }
    });
});
</script>
@endpush