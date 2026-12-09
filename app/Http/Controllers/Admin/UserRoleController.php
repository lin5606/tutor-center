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

class UserRoleController extends Controller
{
    // Hiển thị màn hình quản lý người dùng & phân quyền RBAC
    public function index(Request $request)
    {
        $query = TaiKhoan::with('vaiTros')->orderByDesc('mataikhoan');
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
        $vaiTros   = VaiTro::with('quyenHans')->orderBy('ma_vai_tro')->get();

        // Nhóm quyền hạn theo nhom_chuc_nang để hiển thị checkbox theo nhóm
        $quyenTheoNhom = QuyenHan::orderBy('nhom_chuc_nang')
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

    public function destroy(TaiKhoan $taiKhoan)
    {
        if ($taiKhoan->mataikhoan === Auth::id()) {
            return back()->with('error', 'Bạn không thể xóa tài khoản đang đăng nhập.');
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
        $validated = $request->validate([
            'vai_tros'   => ['required', 'array', 'min:1'],
            'vai_tros.*' => ['exists:vai_tro,ma_vai_tro'],
        ], [
            'vai_tros.required' => 'Mỗi tài khoản phải có ít nhất một vai trò.',
        ]);

        if ($taiKhoan->trang_thai === TrangThaiTaiKhoan::BiKhoa) {
            return back()->with('error', 'Không thể cập nhật vai trò cho tài khoản đang bị khóa.');
        }

        if (
            (int) $taiKhoan->getKey() === (int) Auth::id()
            && $taiKhoan->hasRole('Quản trị viên')
        ) {
            $adminRoleId = VaiTro::where('ten_vai_tro', 'Quản trị viên')->value('ma_vai_tro');
            $submittedRoleIds = array_map('intval', $validated['vai_tros']);

            if (! in_array((int) $adminRoleId, $submittedRoleIds, true)) {
                return back()->with('error', 'Bạn không thể tự gỡ vai trò Quản trị viên của tài khoản đang đăng nhập.');
            }
        }

        DB::transaction(function () use ($taiKhoan, $validated) {
            $taiKhoan->vaiTros()->sync($validated['vai_tros']);
        });

        return back()->with('success', "Đã cập nhật vai trò cho tài khoản {$taiKhoan->ho_ten}.");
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
        $validated = $request->validate([
            'quyen_hans'   => ['nullable', 'array'],
            'quyen_hans.*' => ['exists:quyen_han,ma_quyen'],
        ]);

        DB::transaction(function () use ($vaiTro, $validated) {
            $vaiTro->quyenHans()->sync($validated['quyen_hans'] ?? []);
        });

        return back()->with('success', "Đã cập nhật quyền hạn cho vai trò \"{$vaiTro->ten_vai_tro}\".");
    }
}