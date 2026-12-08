<?php

namespace App\Http\Controllers;

use App\Models\DonUngTuyen;
use Illuminate\Http\Request;

// TODO: hoàn thiện logic ứng tuyển / rút đơn
class TutorApplicationController extends Controller
{
    public function index(Request $request)
    {
        $donUngTuyens = DonUngTuyen::with('lopHoc.monHoc')
            ->where('ma_gia_su', $request->user()->mataikhoan)
            ->orderByDesc('ma_don_ung_tuyen')
            ->get();

        return view('tutor.applications', compact('donUngTuyens'));
    }

    public function store(Request $request, $id)
    {
        return back()->with('error', 'Chức năng đang được phát triển.');
    }

    public function withdraw(Request $request, $id)
    {
        return back()->with('error', 'Chức năng đang được phát triển.');
    }
}
