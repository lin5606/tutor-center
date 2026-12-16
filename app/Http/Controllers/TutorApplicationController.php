<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiDuyetHoSo;
use App\Enums\TrangThaiLopHoc;
use App\Enums\TrangThaiUngTuyen;
use App\Models\DonUngTuyen;
use App\Models\LopHoc;
use Illuminate\Http\Request;

class TutorApplicationController extends Controller
{
    public function index(Request $request)
    {
        $donUngTuyens = DonUngTuyen::with(['lopHoc.monHoc'])
            ->where('ma_gia_su', $request->user()->mataikhoan)
            ->orderByDesc('ma_don_ung_tuyen')
            ->get();

        $lopDangDay = LopHoc::with(['monHoc', 'lichHocs', 'phuHuynh'])
            ->where('ma_gia_su_duoc_giao', $request->user()->mataikhoan)
            ->whereIn('trang_thai', [
                TrangThaiLopHoc::ChoDongPhi,
                TrangThaiLopHoc::DangDay,
                TrangThaiLopHoc::HoanThanh,
            ])
            ->orderByDesc('ngay_tao')
            ->get();

        return view('tutor.applications', compact('donUngTuyens', 'lopDangDay'));
    }

    public function showClass(Request $request, int $id)
    {
        $lopHoc = LopHoc::with(['monHoc', 'lichHocs', 'phuHuynh'])
            ->where('ma_lop_hoc', $id)
            ->firstOrFail();

        $userId = $request->user()->mataikhoan;
        $duocGiao = $lopHoc->ma_gia_su_duoc_giao === $userId;
        $coDonDuocChon = DonUngTuyen::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
            ->where('ma_gia_su', $userId)
            ->where('trang_thai', TrangThaiUngTuyen::DuocChon)
            ->exists();

        abort_unless($duocGiao || $coDonDuocChon, 403, 'Bạn không có quyền xem thông tin lớp học này.');

        $duocXemLienHe = $lopHoc->choPhepXemLienHe($request->user());

        return view('tutor.class_detail', compact('lopHoc', 'duocXemLienHe'));
    }

    public function store(Request $request, $id)
    {
        $user = $request->user();
        $hoSo = $user->hoSoGiaSu;

        if (!$hoSo || $hoSo->trang_thai_duyet !== TrangThaiDuyetHoSo::DaDuyet) {
            return redirect()->back()->with('error', 'Hồ sơ của bạn chưa được duyệt. Vui lòng cập nhật và chờ duyệt trước khi ứng tuyển.');
        }

        $lopHoc = LopHoc::findOrFail($id);

        if ($lopHoc->trang_thai !== TrangThaiLopHoc::DaDang) {
            return redirect()->back()->with('error', 'Lớp học này hiện không còn nhận ứng tuyển.');
        }

        // === KIỂM TRA TRÙNG LỊCH DẠY ===
        $cacLopHienTai = LopHoc::with('lichHocs')
            ->where('ma_gia_su_duoc_giao', $user->mataikhoan)
            ->whereIn('trang_thai', [TrangThaiLopHoc::DangDay, TrangThaiLopHoc::ChoDongPhi])
            ->get();

        $lichMoi = $lopHoc->lichHocs;

        foreach ($cacLopHienTai as $lopCu) {
            foreach ($lopCu->lichHocs as $lichCu) {
                foreach ($lichMoi as $lichNew) {
                    if ($lichCu->thu_trong_tuan === $lichNew->thu_trong_tuan) {
                        $startCu = strtotime($lichCu->gio_bat_dau);
                        $endCu = strtotime($lichCu->gio_ket_thuc);
                        $startNew = strtotime($lichNew->gio_bat_dau);
                        $endNew = strtotime($lichNew->gio_ket_thuc);

                        if ($startNew < $endCu && $startCu < $endNew) {
                            return redirect()->back()->with('error',
                                'Lịch dạy của lớp này bị trùng với lớp "' . $lopCu->tieu_de . '". Vui lòng kiểm tra lại.'
                            );
                        }
                    }
                }
            }
        }

        // Tìm đơn ứng tuyển cũ (nếu có)
        $donCu = DonUngTuyen::where('ma_lop_hoc', $id)
            ->where('ma_gia_su', $user->mataikhoan)
            ->first();

        if ($donCu) {
            if ($donCu->trang_thai === TrangThaiUngTuyen::ChoDuyet) {
                return redirect()->back()->with('error', 'Bạn đã ứng tuyển lớp học này rồi.');
            }
            if ($donCu->trang_thai === TrangThaiUngTuyen::DaRut) {
                $donCu->update([
                    'loi_nhan' => $request->input('loi_nhan'),
                    'trang_thai' => TrangThaiUngTuyen::ChoDuyet,
                    'ngay_tao' => now(),
                ]);
                return redirect()->route('tutor.applications.index')
                    ->with('success', 'Đã gửi lại đơn ứng tuyển thành công! Vui lòng chờ quản trị viên xét duyệt.');
            }
            return redirect()->back()->with('error', 'Không thể ứng tuyển lại lớp học này.');
        }

        // Nếu chưa từng có đơn -> tạo mới
        DonUngTuyen::create([
            'ma_lop_hoc' => $id,
            'ma_gia_su'  => $user->mataikhoan,
            'loi_nhan'   => $request->input('loi_nhan'),
            'trang_thai' => TrangThaiUngTuyen::ChoDuyet,
            'ngay_tao'   => now(),
        ]);

        return redirect()->route('tutor.applications.index')
            ->with('success', 'Gửi đơn ứng tuyển thành công! Vui lòng chờ quản trị viên xét duyệt.');
    }

    public function withdraw(Request $request, $id)
    {
        $user = $request->user();

        $don = DonUngTuyen::where('ma_don_ung_tuyen', $id)
            ->where('ma_gia_su', $user->mataikhoan)
            ->firstOrFail();

        if ($don->trang_thai !== TrangThaiUngTuyen::ChoDuyet) {
            return redirect()->back()->with('error', 'Chỉ có thể rút đơn khi đơn đang ở trạng thái Chờ duyệt.');
        }

        $don->update(['trang_thai' => TrangThaiUngTuyen::DaRut]);

        return redirect()->back()->with('success', 'Đã rút đơn ứng tuyển.');
    }

    public function activeClasses(Request $request)
    {
        $user = $request->user();

        $lopDangDay = LopHoc::with(['monHoc', 'lichHocs', 'phuHuynh'])
            ->where('ma_gia_su_duoc_giao', $user->mataikhoan)
            ->where('trang_thai', TrangThaiLopHoc::DangDay)
            ->get();

        return view('tutor.active_classes', compact('lopDangDay'));
    }
}
