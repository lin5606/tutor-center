<?php

namespace App\Http\Controllers;

use App\Models\ThanhToan;
use Illuminate\Http\Request;

// TODO: hoàn thiện logic nộp minh chứng thanh toán
class TutorPaymentController extends Controller
{
    public function index(Request $request)
    {
        $thanhToans = ThanhToan::where('ma_gia_su', $request->user()->mataikhoan)
            ->orderByDesc('ma_thanh_toan')
            ->get();

        return view('tutor.payments', compact('thanhToans'));
    }

    public function submitProof(Request $request, $id)
    {
        return back()->with('error', 'Chức năng đang được phát triển.');
    }
}
