<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản trị hệ thống')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex min-vh-100">
        @includeIf('partials.admin_sidebar')

        <div class="flex-grow-1 d-flex flex-column">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0">@yield('page_title', 'Bảng điều khiển')</h1>
                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted">{{ auth()->user()->ho_ten ?? 'Quản trị viên' }}</span>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary">Về trang chủ</a>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>