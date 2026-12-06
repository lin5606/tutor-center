<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function history()
    {
        return view('home.history');
    }

    public function policy()
    {
        return view('home.policy');
    }
}
