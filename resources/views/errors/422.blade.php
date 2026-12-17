<!DOCTYPE html>
{{-- GIAO DIỆN TRANG LỖI 422 | Laravel tự mở file này khi gặp lỗi 422 (ví dụ abort(422)), không cần route --}}
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>422 - Dữ liệu không hợp lệ | {{ config('tutor_center.site_name', 'Trung tâm Gia sư Kết Nối') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    {{-- CSS riêng của trang lỗi --}}
    <style>
        body {
            background-color: var(--brand-bg, #f8fafc);
            color: #0f172a;
        }
        .error-code {
            font-size: clamp(4.5rem, 12vw, 7rem);
            font-weight: 800;
            line-height: 1;
            color: var(--brand-primary, #1d4ed8);
            letter-spacing: -2px;
        }
        .error-card {
            max-width: 560px;
            border: 1px solid var(--brand-border, #e2e8f0);
            border-radius: 14px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card error-card shadow-sm bg-white w-100 text-center p-4 p-md-5">
        <div class="mb-2">
            <span class="badge bg-warning text-dark px-3 py-2">Lỗi xác thực dữ liệu</span>
        </div>

        {{-- Mã lỗi --}}
        <div class="error-code mb-3">422</div>

        <h1 class="h3 fw-bold mb-2">Không thể xử lý yêu cầu</h1>

        {{-- Hiện nội dung lỗi được gửi kèm, nếu không có thì hiện câu mặc định --}}
        <p class="text-muted mb-4">
            {{ $exception?->getMessage() ?: 'Dữ liệu bạn gửi lên không hợp lệ hoặc thiếu thông tin bắt buộc. Vui lòng kiểm tra lại biểu mẫu và thử lại.' }}
        </p>

        {{-- Nút quay lại trang trước và nút về trang chủ --}}
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
            <button type="button" onclick="window.history.back()" class="btn btn-primary px-4">
                Quay lại trang trước
            </button>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4">
                Về trang chủ
            </a>
        </div>

        <div class="mt-4 pt-3 border-top small text-muted">
            {{ config('tutor_center.site_name', 'Trung tâm Gia sư Kết Nối') }} &bull; HTTP 422 Unprocessable Entity
        </div>
    </div>
</body>
</html>