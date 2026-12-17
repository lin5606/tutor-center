@extends('layouts.app')

{{-- GIAO DIỆN ĐÁNH GIÁ GIA SƯ | Đường dẫn: /phu-huynh/lop-hoc/{maLopHoc}/danh-gia | Controller: ReviewController, hàm create và store --}}
@section('title', 'Đánh giá chất lượng gia sư')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/parent.css') }}">
@endpush

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Đánh giá chất lượng gia sư</h5>
                </div>
                <div class="card-body">
                    {{-- Tóm tắt lớp học & gia sư --}}
                    <div class="bg-light rounded p-3 mb-4">
                        <p class="mb-1"><strong>Lớp học:</strong> {{ $lopHoc->tieu_de }}</p>
                        <p class="mb-1"><strong>Môn học:</strong> {{ $lopHoc->monHoc?->ten_mon_hoc ?? '—' }}</p>
                        <p class="mb-0">
                            <strong>Gia sư phụ trách:</strong>
                            {{ $lopHoc->giaSuDuocGiao?->ho_ten ?? ('Gia sư #' . $lopHoc->ma_gia_su_duoc_giao) }}
                        </p>
                    </div>

                    {{-- Form gửi đánh giá --}}
                    <form method="POST" action="{{ route('parent.reviews.store', $lopHoc->ma_lop_hoc) }}">
                        @csrf

                        {{-- Chọn số sao --}}
                        <div class="mb-4 text-center">
                            <label class="form-label fw-semibold d-block">Mức độ hài lòng của bạn</label>
                            @php $ratingValue = (int) old('so_sao', $danhGiaHienTai->so_sao ?? 5); @endphp
                            {{-- Ô ẩn giữ số sao đã chọn để gửi lên máy chủ --}}
                            <input type="hidden" name="so_sao" id="rating-value" value="{{ $ratingValue }}">

                            <div class="star-rating fs-2" style="cursor: pointer; user-select: none;">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="star {{ $i <= $ratingValue ? 'active' : '' }}" data-value="{{ $i }}">★</span>
                                @endfor
                            </div>
                            <small id="rating-text" class="text-muted">
                                {{ ['','Rất không hài lòng','Không hài lòng','Bình thường','Hài lòng','Rất hài lòng'][$ratingValue] }} ({{ $ratingValue }}/5)
                            </small>

                            @error('so_sao')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nhận xét --}}
                        <div class="mb-4">
                            <label for="nhan_xet" class="form-label fw-semibold">Nhận xét chi tiết (không bắt buộc)</label>
                            <textarea name="nhan_xet" id="nhan_xet" rows="4"
                                      class="form-control @error('nhan_xet') is-invalid @enderror"
                                      placeholder="Chia sẻ về phương pháp giảng dạy, sự tận tâm, đúng giờ của gia sư...">{{ old('nhan_xet', $danhGiaHienTai->nhan_xet ?? '') }}</textarea>
                            @error('nhan_xet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nút quay lại và nút gửi, đã đánh giá rồi thì nút đổi thành Cập nhật --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('parent.classes.index') }}" class="btn btn-outline-secondary">
                                Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                {{ $danhGiaHienTai ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const valueInput = document.getElementById('rating-value');
    const text = document.getElementById('rating-text');
    const stars = Array.from(document.querySelectorAll('.star-rating .star'));
    const labels = ['', 'Rất không hài lòng', 'Không hài lòng', 'Bình thường', 'Hài lòng', 'Rất hài lòng'];

    // Tô màu các ngôi sao, lưu số sao vào ô ẩn và đổi dòng chữ mô tả
    function paint(value) {
        stars.forEach(function (star) {
            star.classList.toggle('active', Number(star.dataset.value) <= value);
        });
        valueInput.value = value;
        text.textContent = labels[value] + ' (' + value + '/5)';
    }

    stars.forEach(function (star) {
        // Bấm vào ngôi sao nào thì chọn số sao đó
        star.addEventListener('click', function () {
            paint(Number(star.dataset.value));
        });
    });
});
</script>
@endpush

