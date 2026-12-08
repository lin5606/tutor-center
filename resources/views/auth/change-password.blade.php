@extends('layouts.app')

@section('title', 'Đổi mật khẩu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 fw-bold">Đổi mật khẩu</h4>
            </div>

            <div class="card-body p-4">
                <form method="POST" action="{{ route('account.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="mat_khau_hien_tai" class="form-label fw-semibold">Mật khẩu hiện tại</label>
                        <input type="password"
                               id="mat_khau_hien_tai"
                               name="mat_khau_hien_tai"
                               class="form-control @error('mat_khau_hien_tai') is-invalid @enderror"
                               required
                               autocomplete="current-password">
                        @error('mat_khau_hien_tai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mat_khau_moi" class="form-label fw-semibold">Mật khẩu mới</label>
                        <input type="password"
                               id="mat_khau_moi"
                               name="mat_khau_moi"
                               class="form-control @error('mat_khau_moi') is-invalid @enderror"
                               required
                               minlength="6"
                               autocomplete="new-password">
                        @error('mat_khau_moi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="mat_khau_moi_confirmation" class="form-label fw-semibold">Xác nhận mật khẩu mới</label>
                        <input type="password"
                               id="mat_khau_moi_confirmation"
                               name="mat_khau_moi_confirmation"
                               class="form-control"
                               required
                               minlength="6"
                               autocomplete="new-password">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('account.detail') }}" class="btn btn-outline-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key me-1"></i> Đổi mật khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
