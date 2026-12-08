<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiDuyetHoSo;
use App\Models\HoSoGiaSu;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }

    public function contact()
    {
        return view('home.contact');
    }

    // Danh sách gia sư đã duyệt
    public function tutors()
    {
        $hoSoGiaSus = HoSoGiaSu::with(['taiKhoan', 'monHocs'])
            ->where('trang_thai_duyet', TrangThaiDuyetHoSo::DaDuyet)
            ->paginate(12);

        return view('home.tutors', compact('hoSoGiaSus'));
    }

    // Chi tiết gia sư đã duyệt
    public function tutorDetail($id)
    {
        $hoSo = HoSoGiaSu::with(['taiKhoan', 'monHocs'])
            ->where('trang_thai_duyet', TrangThaiDuyetHoSo::DaDuyet)
            ->findOrFail($id);

        return view('home.tutor_detail', compact('hoSo'));
    }
}
