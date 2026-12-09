@php
    $user = auth()->user();
    $testRole = app()->isLocal() ? request('role') : null;

    if ($testRole !== null) {
        $role = strtolower((string) $testRole);
        $isLoggedIn = $role !== 'guest';
        $isAdmin = in_array($role, ['admin', 'quản trị viên']);
        $isTutor = in_array($role, ['gia_su', 'gia sư']);
        $isParent = in_array($role, ['phu_huynh', 'phụ huynh']);
    } else {
        $isLoggedIn = auth()->check();
        $isAdmin = $user && method_exists($user, 'hasRole') && $user->hasRole('Quản trị viên');
        $isTutor = $user && method_exists($user, 'hasRole') && $user->hasRole('Gia sư');
        $isParent = $user && method_exists($user, 'hasRole') && $user->hasRole('Phụ huynh');
    }

    $fullName = $user?->ho_ten ?? 'Tài khoản mẫu';
    $email = $user?->email ?? 'demo@educonnect.vn';

    $roleName = match (true) {
        $isAdmin => 'Quản trị viên',
        $isTutor => 'Gia sư',
        $isParent => 'Phụ huynh',
        default => 'Khách',
    };

    $notifications = collect();
    $unreadNotificationCount = 0;
    if ($user) {
        $notifications = $user->notifications()->latest()->take(5)->get();
        $unreadNotificationCount = $user->unreadNotifications()->count();
    }
@endphp

<nav class="navbar navbar-expand-xl navbar-light main-header">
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
                        Lớp học
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ Route::has('tutors.index') ? route('tutors.index') : '#' }}">
                        <i class="bi bi-people"></i>
                        Gia sư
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
                                Trang Quản trị (Admin Dashboard)
                            </a>
                        </li>
                    @endif
                @endif

                @unless ($isAdmin)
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
                                <a class="dropdown-item" href="{{ Route::has('about') ? route('about') : '#' }}">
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
                                <a class="dropdown-item" href="{{ Route::has('contact') ? route('contact') : '#' }}">
                                    Liên hệ
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ Route::has('policy') ? route('policy') : '#' }}">
                                    Chính sách
                                </a>
                            </li>
                        </ul>
                    </li>
                @endunless
            </ul>

            {{-- Khu vực tài khoản --}}
            <div class="header-account">
                <div class="d-flex align-items-center gap-2">
                    @if (!$isLoggedIn)
                        <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn header-btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Đăng nhập
                        </a>

                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn header-btn btn-register">
                            <i class="bi bi-person-plus me-1"></i>
                            Đăng ký
                        </a>
                    @else
                        <div class="dropdown">
                            <button class="btn header-btn position-relative"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="Thông báo">
                                <i class="bi bi-bell"></i>
                                @if ($unreadNotificationCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                                    </span>
                                @endif
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow p-0 mt-2"
                                style="width: 22rem; max-width: 90vw;">
                                <li class="px-3 py-2 fw-semibold border-bottom">Thông báo</li>
                                @forelse ($notifications as $notification)
                                    <li>
                                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="dropdown-item text-wrap py-2 {{ $notification->read_at ? '' : 'bg-light' }}">
                                                <span class="d-block">{{ $notification->data['message'] ?? 'Bạn có thông báo mới.' }}</span>
                                                <small class="text-muted">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                    @unless ($notification->read_at)
                                                        · Chưa đọc
                                                    @endunless
                                                </small>
                                            </button>
                                        </form>
                                    </li>
                                @empty
                                    <li class="px-3 py-3 text-muted small">Bạn chưa có thông báo nào.</li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="dropdown">
                            <button class="btn header-btn account-toggle dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ $fullName }}</span>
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
                                    <a class="dropdown-item" href="{{ route('account.detail') }}">
                                        <i class="bi bi-person"></i>
                                        Chi tiết tài khoản
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('account.switch') }}">
                                        <i class="bi bi-arrow-repeat"></i>
                                        Chuyển đổi tài khoản
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ route('account.password') }}">
                                        <i class="bi bi-key"></i>
                                        Đổi mật khẩu
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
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