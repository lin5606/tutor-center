<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about()
    {
        return view('home.about');
    }

    // Hiển thị trang giá trị cốt lõi
    public function coreValues()
    {
        return view('home.core_values');
    }

    // Giao diện Lịch sử hình thành: trang tĩnh, không lấy dữ liệu từ database
    public function history()
    {
        return view('home.history');
    }

    public function policy()
    {
        return view('home.policy');
    }
}
