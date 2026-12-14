
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/parentclasses_edit.css') }}">
@endpush

@section('content')
<link rel="stylesheet" href="{{ asset('css/parentclass_edit.css') }}">

<div class="container py-4 parent-classes-page">

    {{-- TIÊU ĐỀ --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Chỉnh sửa lớp học</h2>
            <p class="text-muted mb-0">
                Cập nhật thông tin lớp học của bạn
            </p>
        </div>

        <a href="{{ route('parent.classes.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    {{-- THÔNG BÁO LỖI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('parent.classes.update', $lopDangSua->ma_lop_hoc) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- TIÊU ĐỀ LỚP --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tên lớp học</label>
                        <input type="text"
                               name="tieu_de"
                               class="form-control"
                               value="{{ old('tieu_de', $lopDangSua->tieu_de) }}"
                               required>
                    </div>

                    {{-- MÔN HỌC --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Môn học</label>
                        <select name="ma_mon_hoc" class="form-select" required>
                            <option value="">-- Chọn môn học --</option>

                            @foreach ($monHocs as $mon)
                                <option value="{{ $mon->ma_mon_hoc }}"
                                    {{ old('ma_mon_hoc', $lopDangSua->ma_mon_hoc) == $mon->ma_mon_hoc ? 'selected' : '' }}>
                                    {{ $mon->ten_mon_hoc }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- KHỐI LỚP --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Khối lớp</label>
                        <input type="text"
                               name="khoi_lop"
                               class="form-control"
                               value="{{ old('khoi_lop', $lopDangSua->khoi_lop) }}"
                               required>
                    </div>

                    {{-- HÌNH THỨC DẠY --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Hình thức dạy</label>
                        <select name="hinh_thuc_day"
                                id="hinh_thuc_day"
                                class="form-select"
                                required>
                            @php
                                $hinhThucHienTai = old('hinh_thuc_day', $lopDangSua->hinh_thuc_day?->value ?? $lopDangSua->hinh_thuc_day);
                                $nhanHinhThuc = [
                                    'truc_tiep' => 'Trực tiếp',
                                    'truc_tuyen' => 'Trực tuyến',
                                    'ca_hai' => 'Cả hai (Trực tiếp & Trực tuyến)',
                                ];
                            @endphp
                            @foreach (\App\Enums\HinhThucDay::cases() as $hinhThuc)
                                <option value="{{ $hinhThuc->value }}" @selected($hinhThucHienTai === $hinhThuc->value)>
                                    {{ $nhanHinhThuc[$hinhThuc->value] ?? $hinhThuc->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- KHU VỰC --}}
                    <div class="col-md-6 mb-3" id="khu_vuc_group">
                        <label class="form-label fw-semibold">Quận / huyện</label>
                        <input type="text"
                               name="quan_huyen"
                               id="quan_huyen"
                               class="form-control"
                               value="{{ old('quan_huyen', $lopDangSua->quan_huyen) }}">
                    </div>

                    {{-- ĐỊA CHỈ --}}
                    <div class="col-md-6 mb-3" id="dia_chi_group">
                        <label class="form-label fw-semibold">Địa chỉ học</label>
                        <input type="text"
                               name="dia_chi_rieng_tu"
                               id="dia_chi_rieng_tu"
                               class="form-control"
                               value="{{ old('dia_chi_rieng_tu', $lopDangSua->dia_chi_rieng_tu) }}">
                    </div>

                    {{-- MỨC GIÁ --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Mức giá dự kiến (VNĐ)</label>
                        <input type="number"
                               name="muc_gia"
                               class="form-control"
                               min="50000"
                               value="{{ old('muc_gia', $lopDangSua->muc_gia) }}"
                               required>
                    </div>

                    {{-- ĐƠN VỊ GIÁ --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Đơn vị tính giá</label>
                        <select name="don_vi_gia" class="form-select" required>
                            <option value="theo_buoi"
                                {{ old('don_vi_gia', $lopDangSua->don_vi_gia) == 'theo_buoi' ? 'selected' : '' }}>
                                Theo buổi
                            </option>

                            <option value="theo_thang"
                                {{ old('don_vi_gia', $lopDangSua->don_vi_gia) == 'theo_thang' ? 'selected' : '' }}>
                                Theo tháng
                            </option>
                        </select>
                    </div>

                    {{-- YÊU CẦU THÊM --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Mô tả yêu cầu</label>
                        <textarea name="yeu_cau_them"
                                  class="form-control"
                                  rows="4">{{ old('yeu_cau_them', $lopDangSua->yeu_cau_them) }}</textarea>
                    </div>

                </div>

                {{-- LỊCH HỌC --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Lịch học</label>

                    @php
                        $lichDaLuu = $lichHocs->map(fn ($lich) => [
                            'thu_trong_tuan' => $lich->thu_trong_tuan?->value,
                            'gio_bat_dau' => substr($lich->gio_bat_dau, 0, 5),
                            'gio_ket_thuc' => substr($lich->gio_ket_thuc, 0, 5),
                        ])->all();

                        $lichHienThi = array_values((array) old('lich_hoc', $lichDaLuu)) ?: [[]];
                    @endphp

                    <div id="lich-hoc-container">
                        @foreach ($lichHienThi as $i => $lich)
                            <div class="row g-2 align-items-center mb-2 lich-hoc-row">
                                <div class="col-md-4">
                                    <select name="lich_hoc[{{ $i }}][thu_trong_tuan]" class="form-select" aria-label="Thứ trong tuần" required>
                                        <option value="">Chọn thứ</option>
                                        @foreach ($thuTrongTuans as $thu)
                                            <option value="{{ $thu->value }}" @selected(($lich['thu_trong_tuan'] ?? '') === $thu->value)>
                                                {{ $thu->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <input type="time" name="lich_hoc[{{ $i }}][gio_bat_dau]"
                                           class="form-control" aria-label="Giờ bắt đầu" value="{{ $lich['gio_bat_dau'] ?? '' }}" required>
                                </div>

                                <div class="col-md-3">
                                    <input type="time" name="lich_hoc[{{ $i }}][gio_ket_thuc]"
                                           class="form-control" aria-label="Giờ kết thúc" value="{{ $lich['gio_ket_thuc'] ?? '' }}" required>
                                </div>

                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-danger w-100 btn-remove-schedule">
                                        <i class="bi bi-trash" aria-hidden="true"></i> Xóa lịch
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- NÚT THÊM LỊCH --}}
                    <button type="button" id="btn-them-lich" class="btn-add-schedule">
                        <i class="bi bi-plus-circle"></i>
                        Thêm lịch học
                    </button>
                </div>

                {{-- NÚT --}}
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('parent.classes.index') }}"
                       class="btn btn-outline-secondary">
                        Hủy
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Lưu thay đổi
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hinhThuc = document.getElementById('hinh_thuc_day');
    const khuVucGroup = document.getElementById('khu_vuc_group');
    const diaChiGroup = document.getElementById('dia_chi_group');
    const quanHuyen = document.getElementById('quan_huyen');
    const diaChi = document.getElementById('dia_chi_rieng_tu');

    function capNhatDiaChi() {
        const trucTuyen = hinhThuc.value === 'truc_tuyen';

        khuVucGroup.style.display = trucTuyen ? 'none' : 'block';
        diaChiGroup.style.display = trucTuyen ? 'none' : 'block';

        quanHuyen.required = !trucTuyen;
        diaChi.required = !trucTuyen;
    }

    hinhThuc.addEventListener('change', capNhatDiaChi);
    capNhatDiaChi();
});

// Thêm lịch học mới
const containerLich = document.getElementById('lich-hoc-container');
const btnThemLich = document.getElementById('btn-them-lich');

let indexLich = {{ count($lichHienThi) }};

btnThemLich.addEventListener('click', function () {
    const row = containerLich.querySelector('.lich-hoc-row').cloneNode(true);

    row.querySelectorAll('input, select').forEach(function (field) {
        field.name = field.name.replace(/^lich_hoc\[\d+\]/, `lich_hoc[${indexLich}]`);
        field.value = '';
    });

    containerLich.append(row);
    indexLich++;
});

containerLich.addEventListener('click', function (event) {
    const button = event.target.closest('.btn-remove-schedule');
    if (!button) {
        return;
    }

    if (containerLich.querySelectorAll('.lich-hoc-row').length === 1) {
        alert('Lớp học cần có ít nhất một khung giờ.');
        return;
    }

    button.closest('.lich-hoc-row').remove();
});

</script>
@endsection
