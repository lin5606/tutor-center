<?php

namespace App\Http\Middleware;

use App\Enums\TrangThaiDuyetHoSo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTutorApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $hoSo = $request->user()?->hoSoGiaSu;

        if (!$hoSo || $hoSo->trang_thai_duyet !== TrangThaiDuyetHoSo::DaDuyet) {
            return redirect()
                ->route('tutor.profile.edit')
                ->with('error', 'Hồ sơ gia sư cần được quản trị viên duyệt trước khi ứng tuyển lớp.');
        }

        return $next($request);
    }
}