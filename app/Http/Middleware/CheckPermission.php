<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();
        $hasPermission = $user !== null
            && DB::table('tai_khoan_vai_tro')
                ->join('vai_tro_quyen_han', 'vai_tro_quyen_han.ma_vai_tro', '=', 'tai_khoan_vai_tro.ma_vai_tro')
                ->join('quyen_han', 'quyen_han.ma_quyen', '=', 'vai_tro_quyen_han.ma_quyen')
                ->where('tai_khoan_vai_tro.mataikhoan', $user->getAuthIdentifier())
                ->where('quyen_han.ten_quyen', $permission)
                ->exists();

        abort_unless($hasPermission, 403);

        return $next($request);
    }
}
