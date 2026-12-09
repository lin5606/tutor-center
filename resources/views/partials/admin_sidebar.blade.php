<div class="admin-layout">
    @php($adminUser = auth()->user())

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
            @if ($adminUser->hasPermission('tong_quan.xem'))
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard Tổng quan</span>
                </a>
            @endif

            @if ($adminUser->hasRole('Quản trị viên'))
                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Người dùng và Phân quyền</span>
                </a>
            @endif

            @if ($adminUser->hasPermission('gia_su.duyet'))
                <a href="{{ route('admin.tutors.index') }}"
                   class="{{ request()->routeIs('admin.tutors.*') ? 'active' : '' }}">
                    <i class="bi bi-person-vcard-fill"></i>
                    <span>Duyệt hồ sơ gia sư</span>
                </a>
            @endif

            @if ($adminUser->hasPermission('mon_hoc.quan_ly'))
                <a href="{{ route('admin.subjects.index') }}"
                   class="{{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                    <i class="bi bi-book-half"></i>
                    <span>Quản lý Môn học</span>
                </a>
            @endif

            @if ($adminUser->hasAnyPermission(['lop_hoc.duyet', 'lop_hoc.ghep_lop']))
                <a href="{{ route('admin.classes.index') }}"
                   class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    <span>Duyệt tin và Ghép lớp</span>
                </a>
            @endif

            @if ($adminUser->hasAnyPermission(['thanh_toan.xac_nhan', 'hoan_phi.xu_ly']))
                <a href="{{ route('admin.payments.index') }}"
                   class="{{ request()->routeIs('admin.payments.*', 'admin.refunds.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i>
                    <span>Thanh toán và Hoàn phí</span>
                </a>
            @endif
        </nav>
    </aside>

    {{-- KHU VỰC BÊN PHẢI --}}
    <div class="admin-main">
        {{-- HEADER ADMIN --}}
        <header class="admin-header">
            <h1 class="admin-page-title">
                <i class="@yield('page_icon', 'bi bi-speedometer2') me-2"></i>
                <span id="adminPageTitle">@yield('page_title', 'Dashboard Tổng quan')</span>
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
<script>
    const activeMenuLabel = document.querySelector('.admin-menu a.active span');
    const adminPageTitle = document.getElementById('adminPageTitle');

    if (activeMenuLabel && adminPageTitle) {
        adminPageTitle.textContent = activeMenuLabel.textContent.trim();
    }
</script>