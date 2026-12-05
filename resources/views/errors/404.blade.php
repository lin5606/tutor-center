@extends('layouts.app')

@section('title', '404 - Không tìm thấy trang')

@section('content')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .brand-card {
        background-color: #ffffff;
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 16px;
        color: #0f172a;
    }
    .btn-brand {
        background-color: var(--brand-primary, #1d4ed8);
        border-color: var(--brand-primary, #1d4ed8);
        color: #ffffff;
    }
    .btn-brand:hover {
        background-color: #1e40af;
        border-color: #1e40af;
        color: #ffffff;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="brand-card shadow-sm p-5">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width: 72px; height: 72px; background-color: var(--brand-bg, #f8fafc); border: 1px solid var(--brand-border, #e2e8f0);">
                    <i class="bi bi-compass fs-1" style="color: var(--brand-primary, #1d4ed8);"></i>
                </div>
                <h1 class="display-2 fw-bold mb-1" style="color: var(--brand-primary, #1d4ed8);">404</h1>
                <h4 class="fw-bold mb-2">Không tìm thấy trang hoặc dữ liệu cần xem</h4>
                <p class="text-muted small mb-4">
                    Đường dẫn bạn truy cập không tồn tại, dữ liệu đã bị xóa hoặc địa chỉ URL bị nhập sai định dạng.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ url('/') }}" class="btn btn-brand px-4">
                        <i class="bi bi-house-door me-1"></i>Về trang chủ
                    </a>
                    <button type="button" onclick="history.back()" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại trang trước
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection