<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiLopHoc;
use App\Models\DonUngTuyen;
use App\Models\LopHoc;
use App\Models\MonHoc;
use Illuminate\Http\Request;

class ClassPublicController extends Controller
{
    // Giao diện Lớp học: danh sách lớp đang tìm gia sư kèm bộ lọc
    public function index(Request $request)
    {
        // Lấy danh sách môn học để đổ vào ô lọc
        $monHocs = MonHoc::orderBy('ten_mon_hoc')->get();

        // Chỉ lấy các lớp đã duyệt đăng công khai (da_dang)
        // Chủ động chỉ select các cột công khai, KHÔNG lấy dia_chi_rieng_tu và KHÔNG load phuHuynh
        $lopHocs = LopHoc::query()
            ->select([
                'ma_lop_hoc',
                'ma_mon_hoc',
                'tieu_de',
                'khoi_lop',
                'hinh_thuc_day',
                'quan_huyen',
                'muc_gia',
                'don_vi_gia',
                'trang_thai',
                'ngay_tao',
            ])
            ->with(['monHoc', 'lichHocs'])
            ->where('trang_thai', TrangThaiLopHoc::DaDang->value)
            // Các điều kiện lọc: ô nào có nhập thì mới lọc theo ô đó
            ->when($request->filled('ma_mon_hoc'), function ($query) use ($request) {
                $query->where('ma_mon_hoc', $request->ma_mon_hoc);
            })
            ->when($request->filled('khoi_lop'), function ($query) use ($request) {
                $query->where('khoi_lop', 'like', '%' . $request->khoi_lop . '%');
            })
            ->when($request->filled('quan_huyen'), function ($query) use ($request) {
                $query->where('quan_huyen', 'like', '%' . $request->quan_huyen . '%');
            })
            ->when($request->filled('hinh_thuc_day'), function ($query) use ($request) {
                $query->where('hinh_thuc_day', $request->hinh_thuc_day);
            })
            // Lớp mới nhất lên đầu, mỗi trang 9 lớp, chuyển trang vẫn giữ bộ lọc
            ->orderByDesc('ngay_tao')
            ->paginate(9)
            ->withQueryString();

        return view('home.classes', compact('lopHocs', 'monHocs'));
    }

    // Giao diện Chi tiết lớp học: xem thông tin công khai của một lớp
    public function show(int $id)
{
    // Chỉ lấy các cột công khai, TUYỆT ĐỐI KHÔNG select dia_chi_rieng_tu và KHÔNG load phuHuynh
    $lopHoc = LopHoc::query()
        ->select([
            'ma_lop_hoc',
            'ma_mon_hoc',
            'tieu_de',
            'khoi_lop',
            'hinh_thuc_day',
            'quan_huyen',
            'muc_gia',
            'don_vi_gia',
            'yeu_cau_them',
            'trang_thai',
            'ngay_tao',
        ])
        ->with(['monHoc', 'lichHocs'])
        ->whereKey($id)
        ->where('trang_thai', TrangThaiLopHoc::DaDang->value)
        // Không tìm thấy lớp đang mở thì báo lỗi 404
        ->firstOrFail();

    // Kiểm tra gia sư đang đăng nhập đã từng ứng tuyển lớp này chưa (nếu đã đăng nhập)
    $daUngTuyen = false;
    if (auth()->check()) {
        $daUngTuyen = DonUngTuyen::where('ma_lop_hoc', $lopHoc->ma_lop_hoc)
            ->where('ma_gia_su', auth()->id())
            ->where('trang_thai', \App\Enums\TrangThaiUngTuyen::ChoDuyet)
            ->exists();
    }

    return view('home.class_detail', compact('lopHoc', 'daUngTuyen'));
}
}