<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard Tổng quan') - Quản trị</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/admin.css') }}">
    @stack('styles')
</head>
<body>
<div class="admin-layout">
    {{-- SIDEBAR BÊN TRÁI --}}
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <div class="d-flex align-items-center gap-2">
                <div class="admin-brand-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div>
                    <h6 class="mb-0">ADMIN PANEL</h6>
                </div>
            </div>

            <button type="button"
                    class="admin-menu-toggle"
                    id="adminMenuToggle"
                    onclick="toggleAdminMenu()"
                    aria-expanded="false"
                    aria-label="Mở menu">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <nav class="admin-menu">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard Tổng quan</span>
            </a>

            <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
               class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Người dùng và Phân quyền</span>
            </a>

            <a href="{{ Route::has('admin.tutors.index') ? route('admin.tutors.index') : '#' }}"
               class="{{ request()->routeIs('admin.tutors.*') ? 'active' : '' }}">
                <i class="bi bi-person-vcard-fill"></i>
                <span>Duyệt hồ sơ gia sư</span>
            </a>

            <a href="{{ Route::has('admin.subjects.index') ? route('admin.subjects.index') : '#' }}"
               class="{{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                <i class="bi bi-book-half"></i>
                <span>Quản lý Môn học</span>
            </a>

            <a href="{{ Route::has('admin.classes.index') ? route('admin.classes.index') : '#' }}"
               class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i>
                <span>Duyệt tin và Ghép lớp</span>
            </a>

            <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}"
               class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i>
                <span>Thanh toán và Hoàn phí</span>
            </a>
        </nav>
    </aside>

    {{-- KHU VỰC BÊN PHẢI --}}
    <div class="admin-main">
        {{-- HEADER ADMIN --}}
        <header class="admin-header">
            <h1 class="admin-page-title">
                <i class="@yield('page_icon', 'bi bi-speedometer2') me-2"></i>
                @yield('page_title', 'Dashboard Tổng quan')
            </h1>

            <div class="admin-header-actions">
                <span class="admin-role">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->ho_ten ?? 'Quản trị viên' }}
                </span>

                <a href="{{ url('/') }}" class="admin-header-btn admin-btn-home">
                    <i class="bi bi-house-door"></i>
                    Về trang chủ
                </a>

                <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="admin-header-btn admin-btn-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        Đăng xuất
                    </button>
                </form>
            </div>
        </header>

        {{-- NỘI DUNG TỪNG TRANG ADMIN --}}
        <main class="admin-content">
            <x-alert />
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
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
</script>
@stack('scripts')
</body>
</html>