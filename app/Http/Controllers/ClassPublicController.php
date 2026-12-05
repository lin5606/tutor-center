<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiLopHoc;
use App\Models\LopHoc;
use App\Models\MonHoc;
use Illuminate\Http\Request;

class ClassPublicController extends Controller
{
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
            ->orderByDesc('ngay_tao')
            ->paginate(9)
            ->withQueryString();

        return view('home.classes', compact('lopHocs', 'monHocs'));
    }
}