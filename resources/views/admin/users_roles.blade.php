@extends('layouts.admin')

@section('title', 'Người dùng & Phân quyền RBAC')
@section('page_title', 'Người dùng và Phân quyền')
@section('page_icon', 'bi bi-people-fill')

@section('content')
<style>
    .brand-card {
        background-color: #ffffff;
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 14px;
        color: #0f172a;
    }
    .btn-brand {
        background-color: var(--brand-primary, #1d4ed8);
        border-color: var(--brand-primary, #1d4ed8);
        color: #ffffff;
    }
    .btn-brand:hover {
        background-color: #1e40af;
        border-color: #1e40af;
        color: #ffffff;
    }
    .permission-group-box {
        background-color: #ffffff;
        border: 1px solid var(--brand-border, #e2e8f0);
        border-radius: 10px;
    }
</style>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #0f172a;">Người dùng &amp; Phân quyền RBAC</h4>
            <p class="text-muted small mb-0">Quản lý tài khoản, khóa/mở khóa và cấp quyền động theo nhóm chức năng</p>
        </div>
    </div>

    <x-alert />

    @php($showTrash = request('tab') === 'trash')

    {{-- 3 Tab quản trị --}}
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <button class="nav-link {{ $showTrash ? '' : 'active' }} fw-semibold" data-bs-toggle="tab" data-bs-target="#tabAdminUsers" type="button">
                <i class="bi bi-people-fill me-1 text-primary"></i>Danh sách tài khoản
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $showTrash ? 'active' : '' }} fw-semibold" data-bs-toggle="tab" data-bs-target="#tabAdminTrash" type="button">
                <i class="bi bi-trash me-1 text-primary"></i>Thùng rác
                <span class="badge text-bg-secondary">{{ $taiKhoanTrongThungRac->total() }}</span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabAdminRbac" type="button">
                <i class="bi bi-shield-lock-fill me-1 text-primary"></i>Vai trò &amp; Ma trận phân quyền (RBAC)
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- TAB 1: DANH SÁCH TÀI KHOẢN --}}
        <div class="tab-pane fade {{ $showTrash ? '' : 'show active' }}" id="tabAdminUsers">
            <div class="brand-card shadow-sm p-4">
                <div class="border rounded-3 p-3 p-md-4 mb-4 bg-light">
                    <h5 class="fw-bold mb-1">Tạo tài khoản nhân viên quản lý</h5>
                    <p class="text-muted small mb-3">
                        Tạo vai trò và cấp quyền chức năng ở tab “Vai trò &amp; Ma trận phân quyền” trước,
                        sau đó chọn vai trò phù hợp cho nhân viên. Vai trò Quản trị viên toàn quyền không thể gán tại đây.
                    </p>

                    <form method="POST" action="{{ route('admin.users.store_manager') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="manager-name" class="form-label">Họ tên</label>
                                <input id="manager-name" name="ho_ten" value="{{ old('ho_ten') }}"
                                       class="form-control @error('ho_ten') is-invalid @enderror" required maxlength="100">
                                @error('ho_ten') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="manager-email" class="form-label">Email đăng nhập</label>
                                <input id="manager-email" type="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required maxlength="100">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="manager-phone" class="form-label">Số điện thoại</label>
                                <input id="manager-phone" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}"
                                       class="form-control @error('so_dien_thoai') is-invalid @enderror"
                                       required inputmode="numeric" maxlength="11">
                                @error('so_dien_thoai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="manager-role" class="form-label">Vai trò / quyền được giao</label>
                                @if ($vaiTroNhanVien->isNotEmpty())
                                    @php($selectedManagerRoles = array_map('strval', (array) old('vai_tros', [])))
                                    <select id="manager-role" name="vai_tros[]" multiple size="3"
                                            class="form-select @error('vai_tros') is-invalid @enderror" required>
                                        @foreach ($vaiTroNhanVien as $vaiTroNhanVienItem)
                                            <option value="{{ $vaiTroNhanVienItem->ma_vai_tro }}"
                                                @selected(in_array((string) $vaiTroNhanVienItem->ma_vai_tro, $selectedManagerRoles, true))>
                                                {{ $vaiTroNhanVienItem->ten_vai_tro }}
                                                ({{ $vaiTroNhanVienItem->quyenHans->count() }} quyền)
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Giữ Ctrl để chọn nhiều vai trò.</small>
                                @else
                                    <div class="form-control bg-white text-muted">
                                        Chưa có vai trò quản lý nào được cấp quyền chức năng.
                                    </div>
                                @endif
                                @error('vai_tros') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="manager-password" class="form-label">Mật khẩu khởi tạo</label>
                                <input id="manager-password" type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required minlength="8"
                                       autocomplete="new-password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="manager-password-confirmation" class="form-label">Xác nhận mật khẩu</label>
                                <input id="manager-password-confirmation" type="password" name="password_confirmation"
                                       class="form-control" required minlength="8" autocomplete="new-password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-brand mt-3" {{ $vaiTroNhanVien->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-person-plus-fill me-1"></i>Tạo tài khoản quản lý
                        </button>
                    </form>
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}"
                      class="row g-2 align-items-center mb-4 pb-3" style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <div class="col-md-4">
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                               class="form-control form-control-sm"
                               style="border-color: var(--brand-border, #e2e8f0);"
                               placeholder="Tìm họ tên, email, số điện thoại...">
                    </div>
                    <div class="col-md-3">
                        <select name="ma_vai_tro" class="form-select form-select-sm" style="border-color: var(--brand-border, #e2e8f0);">
                            <option value="">-- Tất cả vai trò --</option>
                            @foreach ($vaiTros as $vt)
                                <option value="{{ $vt->ma_vai_tro }}" {{ request('ma_vai_tro') == $vt->ma_vai_tro ? 'selected' : '' }}>
                                    {{ $vt->ten_vai_tro }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="trang_thai" class="form-select form-select-sm" style="border-color: var(--brand-border, #e2e8f0);">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="hoat_dong" {{ request('trang_thai') === 'hoat_dong' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="bi_khoa" {{ request('trang_thai') === 'bi_khoa' ? 'selected' : '' }}>Bị khóa</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-brand btn-sm flex-grow-1">
                            <i class="bi bi-funnel me-1"></i>Lọc
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm" title="Đặt lại">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Họ tên &amp; Liên hệ</th>
                                <th class="text-nowrap">Trạng thái</th>
                                <th>Gán vai trò</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($taiKhoans as $tk)
                                <tr>
                                    <td class="text-muted fw-semibold">#{{ $tk->mataikhoan }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $tk->ho_ten }}</div>
                                        <div class="small text-muted">
                                            <i class="bi bi-envelope me-1"></i>{{ $tk->email }}
                                            &nbsp;|&nbsp;
                                            <i class="bi bi-telephone me-1"></i>{{ $tk->so_dien_thoai }}
                                        </div>
                                    </td>
                                    <td>
                                        <x-status-badge :status="$tk->trang_thai" />
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.users.roles', $tk->mataikhoan) }}"
                                              class="d-flex flex-wrap align-items-center gap-2">
                                            @csrf
                                            @foreach ($vaiTros as $vt)
                                                @if ($vt->ten_vai_tro === 'Quản trị viên')
                                                    @if ($tk->vaiTros->contains('ten_vai_tro', 'Quản trị viên'))
                                                        <input type="hidden" name="vai_tros[]" value="{{ $vt->ma_vai_tro }}">
                                                        {{-- Badge chiếm trọn 1 dòng để các checkbox bên dưới thẳng cột với các dòng khác --}}
                                                        <div class="w-100">
                                                            <span class="badge text-bg-danger">Quản trị viên toàn quyền</span>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="form-check form-check-inline mb-0">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="vai_tros[]"
                                                               value="{{ $vt->ma_vai_tro }}"
                                                               id="u{{ $tk->mataikhoan }}_r{{ $vt->ma_vai_tro }}"
                                                               {{ $tk->vaiTros->contains('ma_vai_tro', $vt->ma_vai_tro) ? 'checked' : '' }}>
                                                        <label class="form-check-label small" for="u{{ $tk->mataikhoan }}_r{{ $vt->ma_vai_tro }}">
                                                            {{ $vt->ten_vai_tro }}
                                                        </label>
                                                    </div>
                                                @endif
                                            @endforeach
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-save me-1"></i>Lưu
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.users.toggle_status', $tk->mataikhoan) }}" class="d-inline">
                                            @csrf
                                            @if ($tk->trang_thai->value === 'hoat_dong')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Xác nhận khóa tài khoản {{ $tk->ho_ten }}?')">
                                                    <i class="bi bi-lock-fill me-1"></i>Khóa
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-unlock-fill me-1"></i>Mở khóa
                                                </button>
                                            @endif
                                        </form>
                                        @if ((int) $tk->mataikhoan !== (int) auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $tk->mataikhoan) }}" class="d-inline"
                                                  onsubmit="return confirm('Chuyển tài khoản này vào thùng rác?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-trash me-1"></i>Xóa
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Không tìm thấy tài khoản nào phù hợp.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($taiKhoans->hasPages())
                    <div class="mt-3">
                        {{ $taiKhoans->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div class="tab-pane fade {{ $showTrash ? 'show active' : '' }}" id="tabAdminTrash">
            <div class="brand-card shadow-sm p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Họ tên &amp; Liên hệ</th>
                                <th class="text-nowrap">Trạng thái</th>
                                <th>Ngày xóa</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($taiKhoanTrongThungRac as $tk)
                                <tr>
                                    <td class="text-muted fw-semibold">#{{ $tk->mataikhoan }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $tk->ho_ten }}</div>
                                        <div class="small text-muted">
                                            <i class="bi bi-envelope me-1"></i>{{ $tk->email }}
                                            &nbsp;|&nbsp;
                                            <i class="bi bi-telephone me-1"></i>{{ $tk->so_dien_thoai }}
                                        </div>
                                    </td>
                                    <td><x-status-badge :status="$tk->trang_thai" /></td>
                                    <td>{{ $tk->deleted_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('admin.users.restore', $tk->mataikhoan) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>Khôi phục
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.force-delete', $tk->mataikhoan) }}" class="d-inline"
                                              onsubmit="return confirm('Xóa vĩnh viễn tài khoản này? Thao tác không thể hoàn tác.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash3 me-1"></i>Xóa vĩnh viễn
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Thùng rác đang trống.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($taiKhoanTrongThungRac->hasPages())
                    <div class="mt-3">{{ $taiKhoanTrongThungRac->links() }}</div>
                @endif
            </div>
        </div>

        {{-- TAB 3: VAI TRÒ & QUYỀN HẠN THEO NHÓM CHỨC NĂNG --}}
        <div class="tab-pane fade" id="tabAdminRbac">
            <div class="brand-card shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 pb-3"
                     style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                    <div>
                        <h6 class="fw-bold mb-0">Cấu hình Quyền hạn theo Vai trò</h6>
                        <small class="text-muted">Thêm vai trò quản trị phụ và tích chọn nhóm quyền tương ứng</small>
                    </div>
                    <form method="POST" action="{{ route('admin.roles.store') }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="ten_vai_tro" value="{{ old('ten_vai_tro') }}"
                               class="form-control form-control-sm @error('ten_vai_tro') is-invalid @enderror"
                               style="border-color: var(--brand-border, #e2e8f0);"
                               placeholder="Tên vai trò mới (VD: Kế toán)" required>
                        <button type="submit" class="btn btn-success btn-sm text-nowrap">
                            <i class="bi bi-plus-lg me-1"></i>Thêm vai trò
                        </button>
                    </form>
                </div>

                <div class="accordion" id="rolesAccordion">
                    @foreach ($vaiTros as $idx => $vt)
                        <div class="accordion-item rounded-3 mb-2 overflow-hidden" style="border: 1px solid var(--brand-border, #e2e8f0);">
                            <h2 class="accordion-header" id="headingRole{{ $vt->ma_vai_tro }}">
                                <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }} fw-semibold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseRole{{ $vt->ma_vai_tro }}">
                                    <i class="bi bi-person-badge me-2 text-primary"></i>
                                    {{ $vt->ten_vai_tro }}
                                    @if ($vt->isQuanTriVien())
                                        <span class="badge text-bg-danger rounded-pill ms-2">
                                            <i class="bi bi-shield-fill-check me-1"></i>Toàn quyền hệ thống
                                        </span>
                                    @elseif ($vt->isNguoiDungCuoi())
                                        <span class="badge text-bg-secondary rounded-pill ms-2">
                                            <i class="bi bi-lock-fill me-1"></i>Quyền cố định
                                        </span>
                                    @else
                                        <span class="badge bg-primary rounded-pill ms-2">
                                            {{ $vt->quyenHans->count() }} quyền
                                        </span>
                                    @endif
                                </button>
                            </h2>
                            <div id="collapseRole{{ $vt->ma_vai_tro }}"
                                 class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                                 data-bs-parent="#rolesAccordion">
                                <div class="accordion-body" style="background-color: var(--brand-bg, #f8fafc);">
                                    @if ($vt->isQuanTriVien())
                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-white"
                                         style="border: 1px solid var(--brand-border, #e2e8f0);">
                                        <i class="bi bi-shield-lock-fill fs-4 text-danger"></i>
                                        <div>
                                            <span class="badge text-bg-danger mb-2">Toàn quyền hệ thống — không thể chỉnh sửa</span>
                                            <div class="small text-muted">
                                                Quản trị viên mặc định nắm giữ 100% quyền hạn của hệ thống.
                                                Quyền của vai trò này không thể bị thêm, bớt hay giới hạn.
                                            </div>
                                        </div>
                                    </div>
                                    @elseif ($vt->isNguoiDungCuoi())
                                    <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-white"
                                         style="border: 1px solid var(--brand-border, #e2e8f0);">
                                        <i class="bi bi-person-lock fs-4 text-secondary"></i>
                                        <div>
                                            <span class="badge text-bg-secondary mb-2">Vai trò người dùng cuối — quyền cố định</span>
                                            <div class="small text-muted">
                                                Vai trò "{{ $vt->ten_vai_tro }}" chỉ sử dụng các chức năng dành cho người dùng cuối
                                                và không thể được cấp thêm bất kỳ quyền quản trị nào.
                                                Hãy tạo vai trò quản trị phụ (VD: Kiểm duyệt viên, Kế toán) để phân quyền.
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <form method="POST" action="{{ route('admin.roles.permissions', $vt->ma_vai_tro) }}">
                                        @csrf
                                        <div class="row g-3">
                                            @foreach ($quyenTheoNhom as $nhom => $danhSachQuyen)
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="permission-group-box p-3 h-100">
                                                        <div class="fw-bold text-uppercase small text-primary mb-2 pb-1"
                                                             style="border-bottom: 1px solid var(--brand-border, #e2e8f0);">
                                                            <i class="bi bi-folder2-open me-1"></i>Nhóm: {{ str_replace('_', ' ', $nhom) }}
                                                        </div>
                                                        @foreach ($danhSachQuyen as $qh)
                                                            @if (in_array($qh->ten_quyen, ['nguoi_dung.quan_ly', 'vai_tro.phan_quyen'], true))
                                                                <div class="small text-muted mb-1">
                                                                    <i class="bi bi-lock-fill me-1"></i>{{ $qh->ten_quyen }} — chỉ Quản trị viên
                                                                </div>
                                                            @else
                                                                <div class="form-check mb-1">
                                                                    <input class="form-check-input" type="checkbox"
                                                                           name="quyen_hans[]"
                                                                           value="{{ $qh->ma_quyen }}"
                                                                           id="r{{ $vt->ma_vai_tro }}_p{{ $qh->ma_quyen }}"
                                                                           {{ $vt->quyenHans->contains('ma_quyen', $qh->ma_quyen) ? 'checked' : '' }}>
                                                                    <label class="form-check-label small" for="r{{ $vt->ma_vai_tro }}_p{{ $qh->ma_quyen }}">
                                                                        {{ $qh->ten_quyen }}
                                                                    </label>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mt-3 text-end">
                                            <button type="submit" class="btn btn-brand btn-sm px-4">
                                                <i class="bi bi-save me-1"></i>Lưu phân quyền cho "{{ $vt->ten_vai_tro }}"
                                            </button>
                                        </div>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection