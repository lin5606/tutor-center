<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// TODO: hoàn thiện logic cập nhật hồ sơ năng lực
class TutorProfileController extends Controller
{
    public function edit(Request $request)
    {
        $hoSo = $request->user()->hoSoGiaSu;

        return view('tutor.profile', compact('hoSo'));
    }

    public function update(Request $request)
    {
        return redirect()->route('tutor.profile.edit')->with('error', 'Chức năng đang được phát triển.');
    }
}
