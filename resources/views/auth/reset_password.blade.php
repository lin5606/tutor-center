@extends('layouts.auth')

@section('title', 'Đặt lại mật khẩu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/auth.css') }}">
@endpush

@section('content')
<div class="auth-split-wrapper">
    <div class="row g-0 align-items-stretch">
        <div class="col-md-5">
            <div class="auth-left-panel">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-mortarboard-fill fs-3 text-warning"></i>
                        <span class="fs-5 fw-bold">Trung tâm Gia sư</span>
                    </div>
                    <h2 class="fw-bold mb-3" style="line-height: 1.3;">Tạo mật khẩu mới</h2>
                    <p class="small mb-0" style="opacity: 0.9; line-height: 1.6;">
                        Hãy chọn mật khẩu mới để tiếp tục sử dụng tài khoản.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">
            <h3 class="fw-bold mb-1" style="color: #0f172a;">Đặt lại mật khẩu</h3>
            <p class="text-muted small mb-4">Nhập mật khẩu mới cho tài khoản của bạn.</p>

            <x-alert />

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                           class="form-control auth-input @error('email') is-invalid @enderror"
                           required autocomplete="email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mat_khau" class="form-label fw-semibold small">Mật khẩu mới</label>
                    <div class="password-field">
                        <input type="password" id="mat_khau" name="mat_khau"
                               class="form-control auth-input @error('mat_khau') is-invalid @enderror"
                               required autocomplete="new-password">
                        <button type="button" class="password-toggle" data-target="mat_khau"
                                aria-label="Hiện mật khẩu" aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('mat_khau')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="mat_khau_confirmation" class="form-label fw-semibold small">
                        Xác nhận mật khẩu mới
                    </label>
                    <div class="password-field">
                        <input type="password" id="mat_khau_confirmation" name="mat_khau_confirmation"
                               class="form-control auth-input" required autocomplete="new-password">
                        <button type="button" class="password-toggle" data-target="mat_khau_confirmation"
                                aria-label="Hiện mật khẩu" aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2">Đặt lại mật khẩu</button>
            </form>
        </div>
    </div>
</div>
@endsection
