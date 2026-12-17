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
    </ul>

    <div class="tab-content">
        {{-- TAB 1: DANH SÁCH TÀI KHOẢN --}}
        <div class="tab-pane fade {{ $showTrash ? '' : 'show active' }}" id="tabAdminUsers">
            <div class="brand-card shadow-sm p-4">
                {{-- GIAO DIỆN TẠO TÀI KHOẢN NHÂN VIÊN QUẢN LÝ | Đường dẫn: /admin/nguoi-dung | Controller: Admin/UserRoleController, hàm storeManagerAccount --}}
                <div class="border rounded-3 p-3 p-md-4 mb-4 bg-light">
                    <h5 class="fw-bold mb-1">Tạo tài khoản nhân viên quản lý</h5>
                    <p class="text-muted small mb-3">
                        Toàn bộ quyền nghiệp vụ được hiển thị theo nhóm để bạn lựa chọn.
                        Quyền quản lý tài khoản và phân quyền chỉ dành cho Quản trị viên.
                    </p>

                    <form method="POST" action="{{ route('admin.users.store_manager') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                {{-- Họ tên --}}
                                <label for="manager-name" class="form-label">Họ tên</label>
                                <input id="manager-name" name="ho_ten" value="{{ old('ho_ten') }}"
                                       class="form-control @error('ho_ten') is-invalid @enderror" required maxlength="100">
                                @error('ho_ten') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                {{-- Email dùng để đăng nhập --}}
                                <label for="manager-email" class="form-label">Email đăng nhập</label>
                                <input id="manager-email" type="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required maxlength="100">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                {{-- Số điện thoại --}}
                                <label for="manager-phone" class="form-label">Số điện thoại</label>
                                <input id="manager-phone" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}"
                                       class="form-control @error('so_dien_thoai') is-invalid @enderror"
                                       required inputmode="numeric" maxlength="11">
                                @error('so_dien_thoai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                {{-- Các ô chọn quyền, chia theo nhóm chức năng --}}
                                <label class="form-label">Quyền được giao</label>
                                <div class="row g-2">
                                    @php($selectedPermissions = array_map('strval', (array) old('quyen_hans', [])))
                                    @foreach ($quyenTheoNhom as $nhom => $danhSachQuyen)
                                        <div class="col-sm-6 col-lg-3">
                                            <div class="permission-group-box p-2 h-100">
                                                <div class="fw-semibold small text-primary mb-2">
                                                    {{ \App\Enums\NhomChucNang::from($nhom)->label() }}
                                                </div>
                                                @foreach ($danhSachQuyen as $qh)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="quyen_hans[]"
                                                               value="{{ $qh->ma_quyen }}"
                                                               id="manager-permission-{{ $qh->ma_quyen }}"
                                                               @checked(in_array((string) $qh->ma_quyen, $selectedPermissions, true))>
                                                        <label class="form-check-label small"
                                                               for="manager-permission-{{ $qh->ma_quyen }}">
                                                            {{ $qh->label() }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('quyen_hans') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                {{-- Mật khẩu ban đầu --}}
                                <label for="manager-password" class="form-label">Mật khẩu khởi tạo</label>
                                <input id="manager-password" type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required minlength="8"
                                       autocomplete="new-password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                {{-- Nhập lại mật khẩu --}}
                                <label for="manager-password-confirmation" class="form-label">Xác nhận mật khẩu</label>
                                <input id="manager-password-confirmation" type="password" name="password_confirmation"
                                       class="form-control" required minlength="8" autocomplete="new-password">
                            </div>
                        </div>
                        {{-- Nút tạo tài khoản --}}
                        <button type="submit" class="btn btn-brand mt-3">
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
                                <th>Quyền được giao</th>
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
                                    @php($vaiTroCoDinh = $tk->vaiTros->whereIn('ten_vai_tro', \App\Models\VaiTro::VAI_TRO_NGUOI_DUNG_CUOI))
                                    @php($laQuanTriVien = $tk->vaiTros->contains('ten_vai_tro', \App\Models\VaiTro::QUAN_TRI_VIEN))
                                    @php($quyenDangCo = $tk->vaiTros->flatMap(fn ($vaiTro) => $vaiTro->quyenHans)
                                        ->whereNotIn('ten_quyen', \App\Models\QuyenHan::ADMIN_ONLY_PERMISSIONS)
                                        ->unique('ma_quyen')
                                        ->values())
                                    <td>
                                        @if ($laQuanTriVien)
                                            <span class="badge text-bg-danger">Quản trị viên toàn quyền</span>
                                        @elseif ($vaiTroCoDinh->isNotEmpty())
                                            @foreach ($vaiTroCoDinh as $vt)
                                                <span class="badge {{ $vt->ten_vai_tro === \App\Models\VaiTro::GIA_SU ? 'text-bg-info' : 'text-bg-success' }}">
                                                    {{ $vt->ten_vai_tro }}
                                                </span>
                                            @endforeach
                                        @elseif ($quyenDangCo->isNotEmpty())
                                            @foreach ($quyenDangCo as $qh)
                                                <span class="badge text-bg-light border text-dark fw-normal me-1 mb-1">
                                                    {{ $qh->label() }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="small text-muted">Chưa được cấp quyền</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if (! $laQuanTriVien && $vaiTroCoDinh->isEmpty())
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal" data-bs-target="#staffPermissionsModal"
                                                    data-update-url="{{ route('admin.users.permissions', $tk->mataikhoan) }}"
                                                    data-account-name="{{ $tk->ho_ten }}"
                                                    data-permissions="{{ $quyenDangCo->pluck('ma_quyen')->implode(',') }}"
                                                    @disabled($tk->trang_thai !== \App\Enums\TrangThaiTaiKhoan::HoatDong)>
                                                <i class="bi bi-shield-lock me-1"></i>Quyền
                                            </button>
                                        @endif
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

    </div>

    <div class="modal fade" id="staffPermissionsModal" tabindex="-1" aria-labelledby="staffPermissionsTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form id="staffPermissionsForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title fw-bold" id="staffPermissionsTitle">Phân quyền nhân viên</h5>
                            <div class="small text-muted" id="staffPermissionsAccount"></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-3">Chọn các quyền chức năng cần cấp cho nhân viên.</p>
                        <div class="row g-2">
                            @foreach ($quyenTheoNhom as $nhom => $danhSachQuyen)
                                <div class="col-sm-6">
                                    <div class="border rounded-2 p-2 h-100">
                                        <div class="small fw-semibold text-primary mb-1">
                                            {{ \App\Enums\NhomChucNang::from($nhom)->label() }}
                                        </div>
                                        @foreach ($danhSachQuyen as $qh)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="quyen_hans[]"
                                                       value="{{ $qh->ma_quyen }}"
                                                       id="staff-permission-{{ $qh->ma_quyen }}">
                                                <label class="form-check-label small" for="staff-permission-{{ $qh->ma_quyen }}">
                                                    {{ $qh->label() }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-save me-1"></i>Lưu quyền
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('staffPermissionsModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const selectedIds = new Set((trigger.dataset.permissions || '').split(',').filter(Boolean));
        const form = document.getElementById('staffPermissionsForm');

        form.action = trigger.dataset.updateUrl;
        document.getElementById('staffPermissionsAccount').textContent = trigger.dataset.accountName;
        form.querySelectorAll('input[name="quyen_hans[]"]').forEach((checkbox) => {
            checkbox.checked = selectedIds.has(checkbox.value);
        });
    });
</script>
@endsection