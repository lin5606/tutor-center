
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>502 - Lỗi máy chủ</title>
    <link rel="stylesheet" href="{{ asset('css/pages/502.css') }}">
</head>
<body>

    <div class="error-page">
        <div class="error-card">

            <div class="error-logo">
                <span class="logo-icon">🎓</span>
                <span>Trung Tâm Gia Sư</span>
            </div>

            <div class="error-illustration">
                <div class="error-number">502</div>
                <div class="error-cloud cloud-one"></div>
                <div class="error-cloud cloud-two"></div>
            </div>

            <div class="error-content">
                <span class="error-label">BAD GATEWAY</span>

                <h1>Oops! Có chút trục trặc rồi</h1>

                <p>
                    Máy chủ hiện chưa thể xử lý yêu cầu của bạn.
                    Đừng lo lắng, chúng tôi đang cố gắng khắc phục
                    sự cố để bạn có thể tiếp tục sử dụng dịch vụ.
                </p>

                <div class="error-actions">
                    <a href="{{ url('/') }}" class="btn-home">
                        <span>⌂</span> Về trang chủ
                    </a>

                    <button onclick="window.location.reload()" class="btn-reload">
                        ↻ Thử lại
                    </button>
                </div>
            </div>

            <div class="error-footer">
                <span>© {{ date('Y') }} Trung Tâm Gia Sư.</span>
                <span>Đồng hành cùng hành trình tri thức</span>
            </div>

        </div>
    </div>

</body>
</html>
