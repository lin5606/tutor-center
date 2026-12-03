<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $hasRole = $user !== null
            && $roles !== []
            && DB::table('tai_khoan_vai_tro')
                ->join('vai_tro', 'vai_tro.ma_vai_tro', '=', 'tai_khoan_vai_tro.ma_vai_tro')
                ->where('tai_khoan_vai_tro.mataikhoan', $user->getAuthIdentifier())
                ->whereIn('vai_tro.ten_vai_tro', $roles)
                ->exists();

        abort_unless($hasRole, 403);

        return $next($request);
    }
}