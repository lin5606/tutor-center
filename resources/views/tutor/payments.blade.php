@extends('layouts.app')

@section('title', 'Thanh toán & Hoàn phí')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Thanh toán & Hoàn phí</h2>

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
                            <div class="mb-3">
                                <label class="form-label">Số tiền (VNĐ)</label>
                                <input type="number" name="so_tien"
                                       class="form-control @error('so_tien') is-invalid @enderror"
                                       value="{{ old('so_tien') }}" min="0" step="1000" required>
                                @error('so_tien') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phương thức thanh toán</label>
                                <select name="phuong_thuc"
                                        class="form-select @error('phuong_thuc') is-invalid @enderror" required>
                                    @foreach(\App\Enums\PhuongThucThanhToan::cases() as $pt)
                                        <option value="{{ $pt->value }}" @selected(old('phuong_thuc') === $pt->value)>
                                            {{ $pt->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('phuong_thuc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mã giao dịch</label>
                                <input type="text" name="ma_giao_dich"
                                       class="form-control @error('ma_giao_dich') is-invalid @enderror"
                                       value="{{ old('ma_giao_dich') }}" required>
                                @error('ma_giao_dich') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ảnh biên lai</label>
                                <input type="file" name="anh_bien_lai"
                                       class="form-control @error('anh_bien_lai') is-invalid @enderror"
                                       accept="image/*" required>
                                @error('anh_bien_lai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Gửi xác nhận</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- LỊCH SỬ THANH TOÁN --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold">Lịch sử thanh toán</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã TT</th>
                                    <th>Lớp học</th>
                                    <th>Số tiền</th>
                                    <th>Phương thức</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lichSuThanhToan as $tt)
                                    <tr>
                                        <td>#{{ $tt->ma_thanh_toan }}</td>
                                        <td>{{ $tt->lopHoc->tieu_de ?? 'N/A' }}</td>
                                        <td>{{ number_format($tt->so_tien, 0, ',', '.') }} đ</td>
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
                                        <td>{{ $tt->ngay_tao?->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3 text-muted">Chưa có giao dịch.</td>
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

@if($lopChoDongPhi->count() > 1)
@push('scripts')
<script>
    document.getElementById('chon-lop')?.addEventListener('change', function () {
        const form = document.getElementById('form-thanh-toan');
        const maLop = this.value;
        form.action = "{{ route('tutor.payments.submit', ':id') }}".replace(':id', maLop);
    });
</script>
@endpush
@endif
@endsection