<?php

namespace App\Http\Middleware;

use App\Enums\TrangThaiDuyetHoSo;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureTutorApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $isApproved = $user !== null
            && DB::table('ho_so_gia_su')
                ->where('mataikhoan', $user->getAuthIdentifier())
                ->where('trang_thai_duyet', TrangThaiDuyetHoSo::DaDuyet->value)
                ->exists();

        abort_unless($isApproved, 403);

        return $next($request);
    }
}
