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
                        <a href="{{ url('/') }}">
                            <i class="bi bi-house-door"></i>
                            Trang chủ
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('classes.index') ? route('classes.index') : '#' }}">
                            <i class="bi bi-journal-bookmark"></i>
                            Danh sách lớp học
                        </a>
                    </li>
                    <li>
                        <a href="{{ Route::has('tutors.index') ? route('tutors.index') : '#' }}">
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
                        <a href="{{ Route::has('about') ? route('about') : '#' }}">Giới thiệu chung</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('history') ? route('history') : '#' }}">Lịch sử hình thành</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('core_values') ? route('core_values') : '#' }}">Giá trị cốt lõi</a>
                    </li>
                </ul>
            </div>

            {{-- Cột 4: Liên hệ --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Liên hệ</h6>

                <ul class="footer-links">
                    <li>
                        <a href="{{ Route::has('contact') ? route('contact') : '#' }}">Liên hệ với chúng tôi</a>
                    </li>
                    <li>
                        <a href="{{ Route::has('policy') ? route('policy') : '#' }}">Chính sách</a>
                    </li>
                </ul>
            </div>
            {{-- Cột 5: Địa chỉ --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Địa chỉ</h6>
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

