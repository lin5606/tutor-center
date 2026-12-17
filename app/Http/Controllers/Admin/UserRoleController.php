<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TrangThaiTaiKhoan;
use App\Http\Controllers\Controller;
use App\Models\QuyenHan;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRoleController extends Controller
{
    // Hiển thị màn hình quản lý người dùng & phân quyền RBAC
    public function index(Request $request)
    {
        $query = TaiKhoan::with('vaiTros.quyenHans')->orderByDesc('mataikhoan');
        $taiKhoanTrongThungRac = TaiKhoan::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'trash_page')
            ->appends(['tab' => 'trash']);

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('ho_ten', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('so_dien_thoai', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        if ($request->filled('ma_vai_tro')) {
            $query->whereHas('vaiTros', function ($q) use ($request) {
                $q->where('vai_tro.ma_vai_tro', $request->ma_vai_tro);
            });
        }

        $taiKhoans = $query->paginate(10)->withQueryString();
        $vaiTros = VaiTro::query()
            ->where('ten_vai_tro', 'not like', 'Nhân viên #%')
            ->orderBy('ma_vai_tro')
            ->get();

        // Hiển thị mọi quyền nghiệp vụ, trừ quyền chỉ dành cho Quản trị viên
        $quyenTheoNhom = QuyenHan::whereNotIn('ten_quyen', QuyenHan::ADMIN_ONLY_PERMISSIONS)
            ->orderBy('nhom_chuc_nang')
            ->orderBy('ma_quyen')
            ->get()
            ->groupBy(function ($item) {
                return $item->nhom_chuc_nang instanceof \BackedEnum
                    ? $item->nhom_chuc_nang->value
                    : (string) $item->nhom_chuc_nang;
            });

        return view('admin.users_roles', compact(
            'taiKhoans',
            'taiKhoanTrongThungRac',
            'vaiTros',
            'quyenTheoNhom',
        ));
    }

    // Giao diện Tạo tài khoản nhân viên quản lý: xử lý khi bấm nút tạo
    public function storeManagerAccount(Request $request)
    {
        $validated = $request->validate([
            // Email và số điện thoại không được trùng, mật khẩu ít nhất 8 ký tự và phải nhập lại đúng
            'ho_ten' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:tai_khoan,email'],
            'so_dien_thoai' => ['required', 'regex:/^0[0-9]{9,10}$/', 'unique:tai_khoan,so_dien_thoai'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'quyen_hans' => ['required', 'array', 'min:1'],
            'quyen_hans.*' => ['required', 'integer', 'distinct', 'exists:quyen_han,ma_quyen'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên nhân viên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.regex' => 'Số điện thoại phải bắt đầu bằng số 0 và gồm 10–11 chữ số.',
            'so_dien_thoai.unique' => 'Số điện thoại này đã được đăng ký.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'quyen_hans.required' => 'Vui lòng chọn ít nhất một quyền chức năng.',
        ]);

        // Lọc ra các quyền được phép cấp, bỏ hai quyền chỉ dành cho Quản trị viên
        $selectedPermissionIds = array_map('intval', $validated['quyen_hans']);
        $allowedPermissionIds = QuyenHan::query()
            ->whereNotIn('ten_quyen', QuyenHan::ADMIN_ONLY_PERMISSIONS)
            ->whereIn('ma_quyen', $selectedPermissionIds)
            ->pluck('ma_quyen')
            ->map(fn ($id) => (int) $id)
            ->all();

        // Số lượng khác nhau nghĩa là có quyền không được phép cấp, báo lỗi và quay lại form
        if (count($allowedPermissionIds) !== count($selectedPermissionIds)) {
            return back()
                ->withErrors(['quyen_hans' => 'Quyền quản lý tài khoản và phân quyền chỉ dành cho Quản trị viên.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        // Tạo tài khoản, vai trò và gán quyền cùng lúc, lỗi một bước thì hủy tất cả
        $taiKhoan = DB::transaction(function () use ($validated, $selectedPermissionIds) {
            $taiKhoan = TaiKhoan::create([
                'ho_ten' => $validated['ho_ten'],
                'email' => $validated['email'],
                'so_dien_thoai' => $validated['so_dien_thoai'],
                // Mật khẩu được mã hóa trước khi lưu
                'mat_khau' => Hash::make($validated['password']),
                'trang_thai' => TrangThaiTaiKhoan::HoatDong,
            ]);

            // Mỗi nhân viên có một vai trò riêng để cấp quyền riêng cho từng người
            $vaiTro = VaiTro::create([
                'ten_vai_tro' => 'Nhân viên #'.$taiKhoan->mataikhoan,
            ]);
            $vaiTro->quyenHans()->sync($selectedPermissionIds);
            $taiKhoan->vaiTros()->sync([$vaiTro->ma_vai_tro]);

            return $taiKhoan;
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Đã tạo tài khoản nhân viên quản lý cho {$taiKhoan->ho_ten}.");
    }

    public function destroy(TaiKhoan $taiKhoan)
    {
        if ($taiKhoan->mataikhoan === Auth::id()) {
            return back()->with('error', 'Bạn không thể xóa tài khoản đang đăng nhập.');
        }

        if ($taiKhoan->hasRole('Quản trị viên')) {
            return back()->with('error', 'Không thể đưa tài khoản Quản trị viên vào thùng rác.');
        }

        $taiKhoan->delete();

        return redirect()->route('admin.users.index', ['tab' => 'trash'])
            ->with('success', "Đã chuyển tài khoản {$taiKhoan->ho_ten} vào thùng rác.");
    }

    public function restore($id)
    {
        $taiKhoan = TaiKhoan::onlyTrashed()->find($id);
        if (! $taiKhoan) {
            return redirect()->route('admin.users.index', ['tab' => 'trash'])
                ->with('error', 'Không tìm thấy tài khoản trong thùng rác.');
        }

        $taiKhoan->restore();

        return redirect()->route('admin.users.index', ['tab' => 'trash'])
            ->with('success', "Đã khôi phục tài khoản {$taiKhoan->ho_ten}.");
    }

    public function forceDelete($id)
    {
        $taiKhoan = TaiKhoan::onlyTrashed()->find($id);
        if (! $taiKhoan) {
            return redirect()->route('admin.users.index', ['tab' => 'trash'])
                ->with('error', 'Không tìm thấy tài khoản trong thùng rác.');
        }

        if ($taiKhoan->mataikhoan === Auth::id()) {
            return redirect()->route('admin.users.index', ['tab' => 'trash'])
                ->with('error', 'Bạn không thể xóa vĩnh viễn tài khoản đang đăng nhập.');
        }

        if ($taiKhoan->hasRole('Quản trị viên')) {
            return redirect()->route('admin.users.index', ['tab' => 'trash'])
                ->with('error', 'Không thể xóa vĩnh viễn tài khoản Quản trị viên.');
        }

        $hasClasses = DB::table('lop_hoc')
            ->where('ma_phu_huynh', $id)
            ->exists();
        $hasPayments = DB::table('thanh_toan')
            ->where('ma_gia_su', $id)
            ->exists();

        if ($hasClasses || $hasPayments) {
            $lyDo = [];
            if ($hasClasses) {
                $lyDo[] = 'đang được tham chiếu bởi lớp học';
            }
            if ($hasPayments) {
                $lyDo[] = 'đang có lịch sử thanh toán';
            }

            return redirect()->route('admin.users.index', ['tab' => 'trash'])
                ->with(
                    'error',
                    "Không thể xóa vĩnh viễn tài khoản {$taiKhoan->ho_ten} vì ".implode(' và ', $lyDo).'.',
                );
        }

        $taiKhoan->forceDelete();

        return redirect()->route('admin.users.index', ['tab' => 'trash'])
            ->with('success', 'Đã xóa vĩnh viễn tài khoản.');
    }

    // Khóa / mở khóa tài khoản
    public function toggleStatus(TaiKhoan $taiKhoan)
    {
        if ($taiKhoan->mataikhoan === Auth::id()) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        }

        if ($taiKhoan->hasRole('Quản trị viên')) {
            return back()->with('error', 'Không thể khóa tài khoản Quản trị viên.');
        }

        $trangThaiMoi = $taiKhoan->trang_thai === TrangThaiTaiKhoan::HoatDong
            ? TrangThaiTaiKhoan::BiKhoa
            : TrangThaiTaiKhoan::HoatDong;

        $hanhDong = $trangThaiMoi === TrangThaiTaiKhoan::BiKhoa
            ? 'khoa_tai_khoan'
            : 'mo_khoa_tai_khoan';
        DB::transaction(function () use ($taiKhoan, $trangThaiMoi, $hanhDong) {
            $taiKhoan->update(['trang_thai' => $trangThaiMoi]);

            AuditLogger::log(
                $hanhDong,
                "TaiKhoan #{$taiKhoan->mataikhoan}",
                ($trangThaiMoi === TrangThaiTaiKhoan::BiKhoa ? 'Khóa' : 'Mở khóa')
                    . " tài khoản \"{$taiKhoan->ho_ten}\".",
            );
        });

        $thongBao = $trangThaiMoi === TrangThaiTaiKhoan::BiKhoa
            ? "Đã khóa tài khoản {$taiKhoan->ho_ten}."
            : "Đã mở khóa tài khoản {$taiKhoan->ho_ten}.";

        return back()->with('success', $thongBao);
    }

    // Gán danh sách vai trò cho một tài khoản
    public function updateUserRoles(Request $request, TaiKhoan $taiKhoan)
    {
        // Quản trị viên luôn giữ nguyên vai trò toàn quyền, không gán thêm/bớt
        if ($taiKhoan->hasRole(VaiTro::QUAN_TRI_VIEN)) {
            return back()->with('error', 'Không thể thay đổi vai trò của tài khoản Quản trị viên.');
        }

        // Gia sư / Phụ huynh có vai trò cố định, không được đổi hay gán thêm quyền quản trị
        if ($taiKhoan->vaiTros()->whereIn('ten_vai_tro', VaiTro::VAI_TRO_NGUOI_DUNG_CUOI)->exists()) {
            return back()->with('error', 'Không thể thay đổi vai trò của tài khoản Gia sư hoặc Phụ huynh.');
        }

        if ($taiKhoan->trang_thai === TrangThaiTaiKhoan::BiKhoa) {
            return back()->with('error', 'Không thể cập nhật vai trò cho tài khoản đang bị khóa.');
        }

        $validated = $request->validate([
            'vai_tros'   => ['nullable', 'array'],
            'vai_tros.*' => ['exists:vai_tro,ma_vai_tro'],
        ]);

        $submittedRoleIds = array_values(array_unique(array_map('intval', $validated['vai_tros'] ?? [])));
        $personalRole = VaiTro::where('ten_vai_tro', 'Nhân viên #'.$taiKhoan->mataikhoan)->first();

        if ($submittedRoleIds === [] && ! $personalRole) {
            return back()->with('error', 'Mỗi tài khoản phải có ít nhất một vai trò.');
        }

        $vaiTroBiCam = VaiTro::whereIn('ma_vai_tro', $submittedRoleIds)
            ->where(function ($query) {
                $query->whereIn('ten_vai_tro', [VaiTro::QUAN_TRI_VIEN, ...VaiTro::VAI_TRO_NGUOI_DUNG_CUOI])
                    ->orWhere('ten_vai_tro', 'like', 'Nhân viên #%');
            })
            ->pluck('ten_vai_tro');

        if ($vaiTroBiCam->contains(VaiTro::QUAN_TRI_VIEN)) {
            return back()->with('error', 'Không thể gán vai trò toàn quyền Quản trị viên cho nhân viên.');
        }

        if ($vaiTroBiCam->isNotEmpty()) {
            return back()->with('error', 'Không thể gán vai trò Gia sư, Phụ huynh hoặc vai trò nhân viên nội bộ.');
        }

        $roleIdsToSync = $personalRole
            ? array_values(array_unique([...$submittedRoleIds, $personalRole->ma_vai_tro]))
            : $submittedRoleIds;

        DB::transaction(function () use ($taiKhoan, $roleIdsToSync) {
            $taiKhoan->vaiTros()->sync($roleIdsToSync);
        });

        return back()->with('success', "Đã cập nhật vai trò cho tài khoản {$taiKhoan->ho_ten}.");
    }

    public function updateUserPermissions(Request $request, TaiKhoan $taiKhoan)
    {
        if ($taiKhoan->hasRole(VaiTro::QUAN_TRI_VIEN)) {
            return back()->with('error', 'Không thể thay đổi quyền của tài khoản Quản trị viên.');
        }

        if ($taiKhoan->vaiTros()->whereIn('ten_vai_tro', VaiTro::VAI_TRO_NGUOI_DUNG_CUOI)->exists()) {
            return back()->with('error', 'Không thể thay đổi quyền của tài khoản Gia sư hoặc Phụ huynh.');
        }

        if ($taiKhoan->trang_thai === TrangThaiTaiKhoan::BiKhoa) {
            return back()->with('error', 'Không thể cập nhật quyền cho tài khoản đang bị khóa.');
        }

        $validated = $request->validate([
            'quyen_hans' => ['required', 'array', 'min:1'],
            'quyen_hans.*' => ['required', 'integer', 'distinct', 'exists:quyen_han,ma_quyen'],
        ], [
            'quyen_hans.required' => 'Vui lòng chọn ít nhất một quyền chức năng.',
        ]);

        $selectedPermissionIds = array_map('intval', $validated['quyen_hans']);
        $allowedPermissionIds = QuyenHan::query()
            ->whereNotIn('ten_quyen', QuyenHan::ADMIN_ONLY_PERMISSIONS)
            ->whereIn('ma_quyen', $selectedPermissionIds)
            ->pluck('ma_quyen')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($allowedPermissionIds) !== count($selectedPermissionIds)) {
            return back()
                ->withErrors(['quyen_hans' => 'Quyền quản lý tài khoản và phân quyền chỉ dành cho Quản trị viên.'])
                ->withInput();
        }

        DB::transaction(function () use ($taiKhoan, $selectedPermissionIds) {
            $personalRole = VaiTro::firstOrCreate([
                'ten_vai_tro' => 'Nhân viên #'.$taiKhoan->mataikhoan,
            ]);
            $personalRole->quyenHans()->sync($selectedPermissionIds);
            $taiKhoan->vaiTros()->sync([$personalRole->ma_vai_tro]);
        });

        return back()->with('success', "Đã cập nhật quyền cho tài khoản {$taiKhoan->ho_ten}.");
    }

    // Thêm vai trò quản trị phụ mới (VD: Kiểm duyệt viên, Kế toán)
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'ten_vai_tro' => ['required', 'string', 'max:50', 'unique:vai_tro,ten_vai_tro'],
        ], [
            'ten_vai_tro.required' => 'Vui lòng nhập tên vai trò.',
            'ten_vai_tro.unique'   => 'Tên vai trò này đã tồn tại.',
        ]);

        VaiTro::create(['ten_vai_tro' => $validated['ten_vai_tro']]);

        return back()->with('success', 'Đã thêm vai trò mới thành công.');
    }

    // Cập nhật danh sách quyền hạn cho một vai trò
    public function updateRolePermissions(Request $request, VaiTro $vaiTro)
    {
        // Quản trị viên luôn nắm 100% quyền hệ thống: không cho sửa/gỡ
        if ($vaiTro->isQuanTriVien()) {
            return back()->with('error', 'Vai trò Quản trị viên luôn có toàn quyền hệ thống và không thể chỉnh sửa.');
        }

        // Phụ huynh / Gia sư chỉ có quyền cố định của người dùng cuối: không được cấp quyền quản trị
        if ($vaiTro->isNguoiDungCuoi()) {
            return back()->with(
                'error',
                "Vai trò \"{$vaiTro->ten_vai_tro}\" là vai trò người dùng cuối với quyền cố định, không thể phân quyền quản trị.",
            );
        }

        $validated = $request->validate([
            'quyen_hans'   => ['nullable', 'array'],
            'quyen_hans.*' => ['exists:quyen_han,ma_quyen'],
        ]);

        $quyenQuanTriHeThong = QuyenHan::whereIn('ten_quyen', QuyenHan::ADMIN_ONLY_PERMISSIONS)
            ->whereIn('ma_quyen', $validated['quyen_hans'] ?? [])
            ->exists();

        if ($quyenQuanTriHeThong) {
            return back()->with(
                'error',
                'Quyền quản lý tài khoản và phân quyền chỉ dành cho Quản trị viên.',
            );
        }

        DB::transaction(function () use ($vaiTro, $validated) {
            $vaiTro->quyenHans()->sync($validated['quyen_hans'] ?? []);
        });

        return back()->with('success', "Đã cập nhật quyền hạn cho vai trò \"{$vaiTro->ten_vai_tro}\".");
    }
}