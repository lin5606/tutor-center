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

        return view('tutor.applications', compact('donUngTuyens'));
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

        $daUngTuyen = DonUngTuyen::where('ma_lop_hoc', $id)
            ->where('ma_gia_su', $user->mataikhoan)
            ->exists();

        if ($daUngTuyen) {
            return redirect()->back()->with('error', 'Bạn đã ứng tuyển lớp học này rồi.');
        }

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
}
