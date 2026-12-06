<link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}">

<div class="admin-layout">
    {{-- SIDEBAR BÊN TRÁI --}}
    <aside class="admin-sidebar">

        <div class="admin-brand">
            <div class="d-flex align-items-center gap-2">
                <div class="admin-brand-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <div>
                    <h6>ADMIN PANEL</h6>
                </div>
            </div>

            <button type="button"
                class="admin-menu-toggle"
                id="adminMenuToggle"
                onclick="toggleAdminMenu()"
                aria-label="Mở menu">
            <i class="bi bi-list"></i>
        </button>
        </div>

        <nav class="admin-menu">

            <a href="#" class="active">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard Tổng quan</span>
            </a>

            <a href="#">
                <i class="bi bi-people-fill"></i>
                <span>Người dùng và Phân quyền</span>
            </a>

            <a href="#">
                <i class="bi bi-person-vcard-fill"></i>
                <span>Duyệt hồ sơ gia sư</span>
            </a>

            <a href="#">
                <i class="bi bi-book-half"></i>
                <span>Quản lý Môn học</span>
            </a>

            <a href="#">
                <i class="bi bi-journal-check"></i>
                <span>Duyệt tin và Ghép lớp</span>
            </a>

            <a href="#">
                <i class="bi bi-cash-coin"></i>
                <span>Thanh toán và Hoàn phí</span>
            </a>

        </nav>
    </aside>

    {{-- KHU VỰC BÊN PHẢI --}}
    <div class="admin-main">

        {{-- HEADER ADMIN --}}
        <header class="admin-header">

            <h1 class="admin-page-title" id="adminPageTitle">
            <i class="bi bi-speedometer2 me-2" id="adminPageIcon"></i>
            Dashboard Tổng quan
        </h1>

            <div class="admin-header-actions">

                <span class="admin-role">
                    <i class="bi bi-person-circle"></i>
                    Quản trị viên
                </span>

                <a href="#" class="admin-header-btn admin-btn-home">
                    <i class="bi bi-house-door"></i>
                    Về trang chủ
                </a>

                <a href="#" class="admin-header-btn admin-btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Đăng xuất
                </a>

            </div>
        </header>

        {{-- NỘI DUNG TỪNG TRANG ADMIN --}}
        <main class="admin-content">
            @yield('content')
        </main>

    </div>
</div>
<script>
    function toggleAdminMenu() {
        const sidebar = document.querySelector('.admin-sidebar');
        const toggle = document.getElementById('adminMenuToggle');

        if (!sidebar || !toggle) return;

        const isOpen = sidebar.classList.toggle('is-open');

        toggle.setAttribute('aria-expanded', isOpen);

        toggle.innerHTML = isOpen
            ? '<i class="bi bi-x-lg"></i>'
            : '<i class="bi bi-list"></i>';
    }
    document.querySelectorAll('.admin-menu a').forEach(link => {
        link.addEventListener('click', function (event) {
            event.preventDefault();

            // Đổi trạng thái mục đang được chọn
            document.querySelectorAll('.admin-menu a').forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');

            // Đóng dropdown sau khi chọn
            const sidebar = document.querySelector('.admin-sidebar');
            const toggle = document.getElementById('adminMenuToggle');

            sidebar.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.innerHTML = '<i class="bi bi-list"></i>';
        });
    });
    document.querySelectorAll('.admin-menu a').forEach(link => {
        link.addEventListener('click', function (event) {
            event.preventDefault();

            // Bỏ trạng thái active cũ
            document.querySelectorAll('.admin-menu a').forEach(item => {
                item.classList.remove('active');
            });

            // Active mục vừa chọn
            this.classList.add('active');

            // Lấy tên và icon từ Sidebar
            const name = this.querySelector('span').textContent;
            const icon = this.querySelector('i').className;

            // Cập nhật Header
            document.getElementById('adminPageTitle').innerHTML =
                `<i class="${icon} me-2" id="adminPageIcon"></i>`;

            document.getElementById('adminPageTitle').append(
                document.createTextNode(name.replace(/^\d+\.\s*/, ''))
            );

            // Đóng dropdown
            const sidebar = document.querySelector('.admin-sidebar');
            const toggle = document.getElementById('adminMenuToggle');

            sidebar.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.innerHTML = '<i class="bi bi-list"></i>';
        });
    });
</script>