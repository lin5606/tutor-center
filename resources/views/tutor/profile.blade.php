@extends('layouts.app')

@section('title', 'Hồ sơ năng lực gia sư')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Hồ sơ năng lực của bạn</h2>
        @if($hoSo->exists && $hoSo->trang_thai_duyet)
            <span class="badge {{ $hoSo->trang_thai_duyet->badgeClass() }} fs-6">
                {{ $hoSo->trang_thai_duyet->label() }}
            </span>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($hoSo->exists && $hoSo->trang_thai_duyet === \App\Enums\TrangThaiDuyetHoSo::TuChoi && $hoSo->ly_do_tu_choi)
        <div class="alert alert-danger">
            <strong>Lý do từ chối:</strong> {{ $hoSo->ly_do_tu_choi }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('tutor.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Trường học</label>
                        <input type="text" name="truong_hoc"
                               class="form-control @error('truong_hoc') is-invalid @enderror"
                               value="{{ old('truong_hoc', $hoSo->truong_hoc) }}">
                        @error('truong_hoc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Chuyên ngành</label>
                        <input type="text" name="chuyen_nganh"
                               class="form-control @error('chuyen_nganh') is-invalid @enderror"
                               value="{{ old('chuyen_nganh', $hoSo->chuyen_nganh) }}">
                        @error('chuyen_nganh') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Năm tốt nghiệp</label>
                        <input type="number" name="nam_tot_nghiep"
                               class="form-control @error('nam_tot_nghiep') is-invalid @enderror"
                               value="{{ old('nam_tot_nghiep', $hoSo->nam_tot_nghiep) }}">
                        @error('nam_tot_nghiep') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hình thức dạy</label>
                        <select name="hinh_thuc_day"
                                class="form-select @error('hinh_thuc_day') is-invalid @enderror">
                            @foreach(\App\Enums\HinhThucDay::cases() as $hinhThuc)
                                <option value="{{ $hinhThuc->value }}"
                                    @selected(old('hinh_thuc_day', $hoSo->hinh_thuc_day?->value) === $hinhThuc->value)>
                                    {{ $hinhThuc->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('hinh_thuc_day') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Giới thiệu bản thân</label>
                        <textarea name="gioi_thieu" rows="4"
                                  class="form-control @error('gioi_thieu') is-invalid @enderror">{{ old('gioi_thieu', $hoSo->gioi_thieu) }}</textarea>
                        @error('gioi_thieu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label d-block">Môn học có thể dạy</label>
                        @forelse($monHocs as $mon)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="mon_hocs[]"
                                       value="{{ $mon->ma_mon_hoc }}" id="mon_{{ $mon->ma_mon_hoc }}"
                                    @checked(in_array($mon->ma_mon_hoc, old('mon_hocs', $selectedMonHocs)))>
                                <label class="form-check-label" for="mon_{{ $mon->ma_mon_hoc }}">
                                    {{ $mon->ten_mon_hoc }}
                                </label>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Chưa có môn học nào trong hệ thống.</p>
                        @endforelse
                        @error('mon_hocs') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Ảnh minh chứng (Thẻ SV / Bằng cấp)</label>
                        <input type="file" name="anh_minh_chung"
                               class="form-control @error('anh_minh_chung') is-invalid @enderror"
                               accept="image/*">
                        @error('anh_minh_chung') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if($hoSo->anh_minh_chung)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $hoSo->anh_minh_chung) }}"
                                     alt="Minh chứng" class="img-thumbnail" style="max-height: 160px;">
                            </div>
                        @endif
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4">Lưu hồ sơ</button>
                        <span class="text-muted small ms-2">
                            @if($hoSo->exists && $hoSo->trang_thai_duyet === \App\Enums\TrangThaiDuyetHoSo::DaDuyet)
                                Hồ sơ chỉ chuyển về <strong>Chờ duyệt</strong> khi bạn đổi trường, chuyên ngành, năm tốt nghiệp, giới thiệu, môn học hoặc ảnh minh chứng.
                            @else
                                Sau khi lưu, hồ sơ sẽ ở trạng thái <strong>Chờ duyệt</strong>.
                            @endif
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection