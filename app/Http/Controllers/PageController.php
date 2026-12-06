<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Hiển thị trang giá trị cốt lõi
    public function coreValues()
    {
        return view('home.core_values');
    }
}
