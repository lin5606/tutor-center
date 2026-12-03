<aside class="admin-sidebar bg-dark text-white p-3">
    <div class="fw-bold fs-5 mb-4 pb-2 border-bottom border-secondary">
        Quản trị hệ thống
    </div>

    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" class="nav-link text-white">
                Dashboard tổng quan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}" class="nav-link text-white">
                Người dùng và phân quyền
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ Route::has('admin.tutors.index') ? route('admin.tutors.index') : '#' }}" class="nav-link text-white">
                Duyệt hồ sơ gia sư
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ Route::has('admin.subjects.index') ? route('admin.subjects.index') : '#' }}" class="nav-link text-white">
                Quản lý môn học
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ Route::has('admin.classes.index') ? route('admin.classes.index') : '#' }}" class="nav-link text-white">
                Duyệt tin và ghép lớp
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}" class="nav-link text-white">
                Thanh toán và hoàn phí
            </a>
        </li>
    </ul>
</aside>