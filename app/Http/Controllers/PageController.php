<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //ha lon 
    public function policy()
    {
        return view('home.policy');
    }
}
