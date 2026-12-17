@extends('layouts.app')

{{-- GIAO DIỆN CHI TIẾT TÀI KHOẢN | Đường dẫn: /tai-khoan/chi-tiet | Controller: AuthController, hàm showAccount và updateAccount --}}
@section('title', 'Chi tiết tài khoản')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h4 class="mb-0 fw-bold">Chi tiết tài khoản</h4>
                <a href="{{ route('account.password') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-key me-1"></i> Đổi mật khẩu
                </a>
            </div>

            <div class="card-body p-4">
                {{-- Form sửa thông tin, enctype cần có để gửi được ảnh, PUT nghĩa là cập nhật --}}
                <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center gap-3 mb-4">
                        {{-- Có ảnh thì hiện ảnh, chưa có thì hiện chữ cái đầu của tên --}}
                        @if ($taiKhoan->anh_dai_dien)
                            <img src="{{ asset('storage/' . $taiKhoan->anh_dai_dien) }}"
                                 alt="Ảnh đại diện"
                                 class="rounded-circle border"
                                 style="width: 96px; height: 96px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                 style="width: 96px; height: 96px; font-size: 40px;">
                                {{ strtoupper(substr($taiKhoan->ho_ten, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            {{-- Chọn ảnh đại diện mới --}}
                            <label for="anh_dai_dien" class="form-label fw-semibold">Ảnh đại diện</label>
                            <input type="file"
                                   id="anh_dai_dien"
                                   name="anh_dai_dien"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('anh_dai_dien') is-invalid @enderror">
                            @error('anh_dai_dien')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            {{-- Họ và tên --}}
                            <label for="ho_ten" class="form-label fw-semibold">Họ và tên</label>
                            <input type="text"
                                   id="ho_ten"
                                   name="ho_ten"
                                   value="{{ old('ho_ten', $taiKhoan->ho_ten) }}"
                                   class="form-control @error('ho_ten') is-invalid @enderror"
                                   required>
                            @error('ho_ten')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            {{-- Email --}}
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $taiKhoan->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            {{-- Số điện thoại --}}
                            <label for="so_dien_thoai" class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text"
                                   id="so_dien_thoai"
                                   name="so_dien_thoai"
                                   value="{{ old('so_dien_thoai', $taiKhoan->so_dien_thoai) }}"
                                   class="form-control @error('so_dien_thoai') is-invalid @enderror"
                                   required>
                            @error('so_dien_thoai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            {{-- Vai trò chỉ được xem, không được sửa --}}
                            <label class="form-label fw-semibold">Vai trò</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $taiKhoan->vaiTros->pluck('ten_vai_tro')->implode(', ') ?: 'Chưa phân vai trò' }}"
                                   readonly>
                        </div>
                    </div>

                    {{-- Nút quay lại và nút lưu --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
