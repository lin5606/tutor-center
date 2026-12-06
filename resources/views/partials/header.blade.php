@php
    $user = auth()->user();

    $testRole = request('role');

    $role = strtolower((string) (
        $testRole
        ?? $user?->vai_tro
        ?? $user?->role
        ?? ''
    ));

    $isAdmin = in_array($role, ['admin', 'quản trị viên']);
    $isTutor = in_array($role, ['gia_su', 'gia sư']);
    $isParent = in_array($role, ['phu_huynh', 'phụ huynh']);

    $isLoggedIn = $testRole !== null
        ? $testRole !== 'guest'
        : auth()->check();

    $username = $user?->ten_dang_nhap
        ?? $user?->username
        ?? 'nguyenhung01';

    $fullName = $user?->ho_ten
        ?? $user?->name
        ?? 'Nguyễn Văn Hùng';

    $roleName = match (true) {
        $isAdmin => 'Quản trị viên',
        $isTutor => 'Gia sư',
        $isParent => 'Phụ huynh',
        default => 'Khách',
    };
@endphp

{{-- Font chữ --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">


<style>
    .main-header {
        font-family: 'Nunito', sans-serif;
        background: #ffffff;
        border-bottom: 1px solid var(--brand-border, #e2e8f0);
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        position: relative;
        z-index: 1000;
    }

    .main-header .container-fluid {
        min-height: 80px;
        gap: 12px;
    }

    /* Logo */
    .brand-logo {
        display: flex;
        align-items: center;
        gap: 11px;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .brand-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--brand-primary, #1d4ed8);
        color: #ffffff;
        border-radius: 13px;
        font-size: 27px;
        flex-shrink: 0;
    }

    .brand-name {
        font-size: 25px;
        font-weight: 900;
        letter-spacing: -0.7px;
        color: var(--brand-primary, #1d4ed8);
    }

    .brand-name span {
        color: #f5ad24;
    }

    /* Khu vực menu */
    .main-header .navbar-collapse {
        display: flex;
        flex: 1 1 auto;
        min-width: 0;
    }

    .main-header .navbar-nav {
        display: flex;
        flex: 1 1 auto;
        flex-direction: row;
        flex-wrap: nowrap;
        justify-content: flex-start;
        align-items: center;
        gap: 4px;
        min-width: 0;
    }

    .main-header .navbar-nav .nav-item {
        flex: 0 1 auto;
        min-width: 0;
    }

    .main-header .navbar-nav .nav-link {
        display: block;
        width: auto;
        max-width: none;
        padding: 11px 12px !important;
        border-radius: 8px;
        color: #475569;
        font-size: 18px;
        font-weight: 800;
        text-align: left;
        white-space: normal;
        overflow-wrap: normal;
        line-height: 1.4;
        transition: 0.2s ease;
    }

    .main-header .nav-link i {
        margin-right: 5px;
        font-size: 18px;
    }

    .main-header .header-account {
        flex: 0 0 auto;
        margin-left: 16px;
    }

    /* Nút đăng nhập, đăng ký */
    .header-account {
        flex: 0 0 auto;
    }

    .header-account > .d-flex {
        align-items: center;
        gap: 8px;
    }

    .header-btn {
        font-family: 'Nunito', sans-serif;
        font-size: 16px;
        font-weight: 700;
        padding: 10px 16px;
        border-radius: 9px;
        white-space: nowrap;
    }

    .btn-login {
        color: var(--brand-primary, #1d4ed8);
        background: #ffffff;
        border: 1px solid var(--brand-primary, #1d4ed8);
    }

    .btn-login:hover {
        color: var(--brand-primary, #1d4ed8);
        background: var(--brand-bg, #f8fafc);
    }

    .btn-register {
        color: #ffffff;
        background: var(--brand-primary, #1d4ed8);
        border: 1px solid var(--brand-primary, #1d4ed8);
    }

    .btn-register:hover {
        color: #ffffff;
        background: #1e40af;
    }
    /* admin */
    .main-header .nav-link.admin-link {
        color: #A83245;
        font-weight: 800;
    }

    .main-header .nav-link.admin-link i {
        color: #A83245;
    }

    .main-header .nav-link.admin-link:hover {
        color: #842638;
        background: #FDF1F3;
    }
    /* Tài khoản */
    .account-toggle {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--brand-primary, #1d4ed8);
        background: var(--brand-bg, #f8fafc);
        border: 1px solid var(--brand-border, #e2e8f0);
    }

    .account-toggle:hover,
    .account-toggle:focus {
        color: var(--brand-primary, #1d4ed8);
        background: #eff6ff;
        border-color: var(--brand-primary, #1d4ed8);
    }

    .account-toggle i {
        font-size: 20px;
    }

    /* Dropdown */
    .main-header .dropdown-menu {
        min-width: 270px;
        padding: 9px;
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.09);
        font-family: 'Nunito', sans-serif;
    }

    .account-info {
        padding: 11px 13px;
    }

    .account-name {
        color: var(--brand-text, #0f172a);
        font-size: 17px;
        font-weight: 800;
    }

    .account-info small {
        color: #6c757d;
        font-size: 14px;
    }

    .role-badge {
        display: inline-block;
        margin-top: 7px;
        padding: 5px 12px;
        color: #0d6efd;
        background: #eaf2ff;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 800;
    }

    .main-header .dropdown-item {
        padding: 12px 13px;
        border-radius: 8px;
        color: var(--brand-text, #0f172a);
        font-size: 15px;
        font-weight: 600;
    }

    .main-header .dropdown-item i {
        width: 23px;
        font-size: 17px;
        color: #6c757d;
    }

    .main-header .dropdown-item:hover {
        color: var(--brand-primary, #1d4ed8);
        background: var(--brand-bg, #f8fafc);
    }

    .main-header .dropdown-item.logout-item {
        color: #dc3545;
    }

    .main-header .dropdown-item.logout-item i {
        color: #dc3545;
    }

    .main-header .dropdown-item.logout-item:hover {
        background: #fff1f2;
    }

    /* Màn hình nhỏ */
    @media (max-width: 991.98px) {
        .main-header .navbar-collapse {
            flex-basis: 100%;
            padding: 14px 0;
        }

        .main-header .navbar-nav {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .main-header .navbar-nav .nav-item {
            width: 100%;
        }

        .main-header .nav-link {
            width: 100%;
            max-width: none;
            text-align: left;
        }

        .header-account {
            padding-top: 12px;
            border-top: 1px solid var(--brand-border, #e2e8f0);
        }

        .header-account > .d-flex {
            flex-wrap: wrap;
        }
    }
</style>


<nav class="navbar navbar-expand-lg navbar-light main-header">
    <div class="container-fluid px-4">

        {{-- Logo --}}
        <a class="brand-logo" href="{{ url('/') }}">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="brand-name">
                EduConnect <span>Gia Sư</span>
            </div>
        </a>

        {{-- Nút thu gọn trên điện thoại --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            {{-- Menu chính --}}
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-2">
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('classes.index') ? route('classes.index') : '#' }}">
                        <i class="bi bi-journal-bookmark"></i>
                        Danh sách lớp
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('tutors.index') ? route('tutors.index') : '#' }}">
                        <i class="bi bi-people"></i>
                        Danh sách gia sư
                    </a>
                </li>

                @if ($isLoggedIn)
                    {{-- Menu Phụ huynh --}}
                    @if ($isParent)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route::has('parent.classes.index') ? route('parent.classes.index') : '#' }}">
                                <i class="bi bi-book"></i>
                                Lớp học của tôi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route::has('parent.classes.create') ? route('parent.classes.create') : '#' }}">
                                <i class="bi bi-person-plus"></i>
                                Đăng tìm gia sư
                            </a>
                        </li>
                    @endif

                    {{-- Menu Gia sư --}}
                    @if ($isTutor)
                        <li class="nav-item">
                            <a class="nav-link tutor-link" href="{{ Route::has('tutor.profile.edit') ? route('tutor.profile.edit') : '#' }}">
                                <i class="bi bi-person-vcard"></i>
                                Hồ sơ năng lực
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link tutor-link" href="{{ Route::has('tutor.applications.index') ? route('tutor.applications.index') : '#' }}">
                                <i class="bi bi-briefcase"></i>
                                Ứng tuyển và Lớp dạy
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link tutor-link" href="{{ Route::has('tutor.payments.index') ? route('tutor.payments.index') : '#' }}">
                                <i class="bi bi-wallet2"></i>
                                Thanh toán và Hoàn phí
                            </a>
                        </li>
                    @endif

                    {{-- Menu Admin --}}
                    @if ($isAdmin)
                        <li class="nav-item">
                            <a class="nav-link admin-link" href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}">
                                <i class="bi bi-shield-lock-fill"></i>
                                Dashboard
                            </a>
                        </li>
                    @endif
                @endif
                {{-- Giới thiệu --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                            Giới thiệu
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ Route::has('about') ? route('about') : '#'}}">
                                    Giới thiệu chung
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ Route::has('history') ? route('history') : '#' }}">
                                    Lịch sử hình thành
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ Route::has('core_values') ? route('core_values') : '#' }}">
                                    Giá trị cốt lõi
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Hỗ trợ --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                            Hỗ trợ
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="#">
                                    Liên hệ
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    Chính sách
                                </a>
                            </li>
                        </ul>
                    </li>
            </ul>

            {{-- Khu vực tài khoản --}}
            <div class="header-account">
                <div class="d-flex align-items-center gap-2">

                    @if(!$isLoggedIn)

                        <a href="#" class="btn header-btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Đăng nhập
                        </a>

                        <a href="#" class="btn header-btn btn-register">
                            <i class="bi bi-person-plus me-1"></i>
                            Đăng ký
                        </a>
                    @else
                        <div class="dropdown">
                            <button class="btn header-btn account-toggle dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                {{ $fullName }}
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="account-info">
                                    <div class="account-name">{{ $fullName }}</div>
                                    <small>{{ $email }}</small>
                                    <div>
                                        <span class="role-badge">{{ $roleName }}</span>
                                    </div>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-person"></i>
                                        Chi tiết tài khoản
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-arrow-repeat"></i>
                                        Chuyển đổi tài khoản
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-key"></i>
                                        Đổi mật khẩu
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form method="POST" action="#">
                                        @csrf
                                        <button type="submit" class="dropdown-item logout-item">
                                            <i class="bi bi-box-arrow-right"></i>
                                            Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</nav>