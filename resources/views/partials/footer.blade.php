<style>
    .site-footer {
        background: #212529;
        color: #ffffff;
        padding: 38px 0 0;
        margin-top: 40px;
        border-radius: 0 0 12px 12px;
        font-family: 'Nunito', sans-serif;
    }

    .footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #ffffff;
        text-decoration: none;
        font-size: 20px;
        font-weight: 900;
        margin-bottom: 12px;
    }

    .footer-brand > i {
        color: #f5ad24;
        font-size: 22px;
    }

    .brand-highlight {
        color: #f5ad24;
    }

    .footer-description {
        color: #89939e;
        font-size: 14px;
        line-height: 1.7;
        max-width: 340px;
        margin: 0;
    }

    .footer-title {
        color: #ffffff;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 14px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 8px;
    }

    .footer-links a {
        color: #89939e;
        text-decoration: none;
        font-size: 14px;
        transition: 0.2s ease;
    }

    .footer-links a:hover {
        color: #f5ad24;
        padding-left: 3px;
    }

    .footer-links i {
        margin-right: 5px;
    }

    .footer-contact {
        margin-top: 16px;
    }

    .footer-contact p {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        color: #89939e;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .footer-contact i {
        color: #89939e;
        margin-top: 2px;
    }

    .footer-time {
        padding-left: 0px;
        font-size: 13px !important;
    }

    .footer-bottom {
        border-top: 1px solid #343a40;
        margin-top: 28px;
        padding: 16px 0;
        text-align: center;
        color: #89939e;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .site-footer {
            padding-top: 30px;
        }

        .footer-description {
            max-width: 100%;
        }
    }
</style>

<footer class="site-footer">
    <div class="container">
        <div class="row g-5">

            {{-- Cột 1: Thương hiệu --}}
            <div class="col-lg-3 col-md-6">
                <a href="/" class="footer-brand">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>EduConnect <span class="brand-highlight">Gia Sư</span></span>
                </a>

                <p class="footer-description">
                    Nền tảng trung gian kết nối Phụ huynh và Gia sư uy tín,
                    kiểm duyệt chặt chẽ và minh bạch tài chính.
                </p>
            </div>

            {{-- Cột 2: Điều hướng nhanh --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Điều hướng nhanh</h6>

                <ul class="footer-links">
                    <li>
                        <a href="/">
                            <i class="bi bi-house-door"></i>
                            Trang chủ
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="bi bi-journal-bookmark"></i>
                            Danh sách lớp học
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="bi bi-people"></i>
                            Danh sách gia sư
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Cột 3: Về chúng tôi --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Về chúng tôi</h6>

                <ul class="footer-links">
                    <li>
                        <a href="#">Giới thiệu chung</a>
                    </li>
                    <li>
                        <a href="#">Lịch sử hình thành</a>
                    </li>
                    <li>
                        <a href="#">Giá trị cốt lõi</a>
                    </li>
                </ul>
            </div>

            {{-- Cột 4: Liên hệ --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Liên hệ</h6>

                <ul class="footer-links">
                    <li>
                        <a href="#">Liên hệ với chúng tôi</a>
                    </li>
                    <li>
                        <a href="#">Chính sách</a>
                    </li>
                </ul>
            </div>
            {{-- Cột 5: Địa chỉ --}}
            <div class="col-lg-3 col-md-6">
                <div class="footer-contact">
                    <p>
                        <i class="bi bi-geo-alt"></i>
                        Học viện Ngân hàng, Hà Nội
                    </p>
                    <p>
                        <i class="bi bi-telephone"></i>
                        Hotline: 1900 6868
                    </p>
                    <p class="footer-time">
                        <i class="bi bi-clock"></i>
                        8:00 - 21:00
                    </p>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} EduConnect Gia Sư - Nhóm 2. All rights reserved.
        </div>
    </div>
</footer>

