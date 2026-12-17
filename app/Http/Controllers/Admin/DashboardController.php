<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TrangThaiDuyetHoSo;
use App\Enums\TrangThaiHoanPhi;
use App\Enums\TrangThaiLopHoc;
use App\Enums\TrangThaiThanhToan;
use App\Http\Controllers\Controller;
use App\Models\HoanPhi;
use App\Models\HoSoGiaSu;
use App\Models\LopHoc;
use App\Models\TaiKhoan;
use App\Models\ThanhToan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Vào /admin: chuyển đến trang đầu tiên mà tài khoản có quyền xem
    public function home(Request $request): RedirectResponse
    {
        $user = $request->user();
        $pages = [
            'tong_quan.xem' => 'admin.dashboard',
            'gia_su.duyet' => 'admin.tutors.index',
            'mon_hoc.quan_ly' => 'admin.subjects.index',
            'lop_hoc.duyet' => 'admin.classes.index',
            'lop_hoc.ghep_lop' => 'admin.classes.index',
            'thanh_toan.xac_nhan' => 'admin.payments.index',
            'hoan_phi.xu_ly' => 'admin.payments.index',
        ];

        foreach ($pages as $permission => $route) {
            if ($user->hasPermission($permission)) {
                return redirect()->route($route);
            }
        }

        abort(403);
    }

    // Giao diện Dashboard tổng quan: lấy toàn bộ số liệu thống kê
    public function index(): View
    {
        $thoiDiemBaoCao = now();
        $nam = $thoiDiemBaoCao->year;

        // 1. KPI
        $tongNguoiDung = TaiKhoan::count();
        $giaSuChoDuyet = HoSoGiaSu::where('trang_thai_duyet', TrangThaiDuyetHoSo::ChoDuyet)->count();
        $lopDangMo     = LopHoc::where('trang_thai', TrangThaiLopHoc::DaDang)->count();

        // Doanh thu thực nhận = tổng phí đã xác nhận - tổng tiền đã hoàn
        $tongDaThu = ThanhToan::where('trang_thai', TrangThaiThanhToan::DaXacNhan)->sum('so_tien');
        $tongDaHoan = HoanPhi::where('trang_thai', TrangThaiHoanPhi::DaHoanTien)->sum('so_tien_hoan');
        $doanhThuThucNhan = (float) $tongDaThu - (float) $tongDaHoan;

        // 2. Doanh thu đã xác nhận theo 12 tháng của năm hiện tại
        // Biểu đồ này chỉ tính phí đã thu, chưa trừ hoàn phí
        $theoThang = ThanhToan::where('trang_thai', TrangThaiThanhToan::DaXacNhan)
            ->whereYear('ngay_tao', $nam)
            ->selectRaw('MONTH(ngay_tao) AS thang, SUM(so_tien) AS tong')
            ->groupBy('thang')
            ->pluck('tong', 'thang');

        $doanhThuTheoThang = ['labels' => [], 'values' => []];
        // Tháng không có doanh thu thì gán bằng 0 để biểu đồ đủ 12 tháng
        for ($t = 1; $t <= 12; $t++) {
            $doanhThuTheoThang['labels'][] = 'Tháng ' . $t;
            $doanhThuTheoThang['values'][] = (float) ($theoThang[$t] ?? 0);
        }

        // 3. Tỷ lệ trạng thái lớp học (thứ tự khớp màu trong view)
        $demTheoTrangThai = LopHoc::selectRaw('trang_thai, COUNT(*) AS so_luong')
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        $cacTrangThai = [
            TrangThaiLopHoc::ChoDuyet,
            TrangThaiLopHoc::DaDang,
            TrangThaiLopHoc::ChoDongPhi,
            TrangThaiLopHoc::DangDay,
            TrangThaiLopHoc::HoanThanh,
        ];

        $tyLeTrangThaiLop = ['labels' => [], 'values' => []];
        foreach ($cacTrangThai as $tt) {
            $tyLeTrangThaiLop['labels'][] = $tt->label();
            $tyLeTrangThaiLop['values'][] = (int) ($demTheoTrangThai[$tt->value] ?? 0);
        }

        // 4. Việc cần xử lý
        // 5 lớp mới nhất đang chờ duyệt
        $lopChoDuyets = LopHoc::with('monHoc')
            ->where('trang_thai', TrangThaiLopHoc::ChoDuyet)
            ->orderByDesc('ma_lop_hoc')
            ->limit(5)
            ->get();

        // 5 giao dịch mới nhất đang chờ xác nhận
        $thanhToanChoXacNhans = ThanhToan::with('giaSu')
            ->where('trang_thai', TrangThaiThanhToan::ChoXacNhan)
            ->orderByDesc('ma_thanh_toan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'tongNguoiDung',
            'giaSuChoDuyet',
            'lopDangMo',
            'doanhThuThucNhan',
            'doanhThuTheoThang',
            'tyLeTrangThaiLop',
            'lopChoDuyets',
            'thanhToanChoXacNhans',
            'thoiDiemBaoCao',
        ));
    }
}
