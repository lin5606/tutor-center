@extends('layouts.auth')

@section('title', 'Quên mật khẩu')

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
                    <h2 class="fw-bold mb-3" style="line-height: 1.3;">Khôi phục mật khẩu</h2>
                    <p class="small mb-0" style="opacity: 0.9; line-height: 1.6;">
                        Nhập email đã đăng ký để nhận liên kết đặt lại mật khẩu.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">
            <h3 class="fw-bold mb-1" style="color: #0f172a;">Quên mật khẩu?</h3>
            <p class="text-muted small mb-4">Chúng tôi sẽ gửi hướng dẫn đặt lại mật khẩu qua email.</p>

            <x-alert />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control auth-input @error('email') is-invalid @enderror"
                           placeholder="name@example.com" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2">
                    Gửi liên kết đặt lại mật khẩu
                </button>
            </form>

            <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 mt-3">
                Quay lại đăng nhập
            </a>
        </div>
    </div>
</div>
@endsection
