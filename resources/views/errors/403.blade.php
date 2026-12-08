
@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/errors.css') }}">
@endpush
@section('title', '403')

@section('content')
<div class="error-page">
    <div class="container">
        <div class="error-card">

            <div class="error-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <div class="error-code">403</div>

            <h1>Không có quyền truy cập</h1>

            <p>
                Rất tiếc! Bạn không có quyền truy cập vào trang này.
                Vui lòng kiểm tra lại quyền tài khoản hoặc quay về trang chủ.
            </p>

            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn-error-home">
                    <i class="bi bi-house-door"></i>
                    Về trang chủ
                </a>

                <button type="button" onclick="history.back()"
                        class="btn-error-back">
                    <i class="bi bi-arrow-left"></i>
                    Quay lại
                </button>
            </div>


        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/errors.css') }}">
@endpush
