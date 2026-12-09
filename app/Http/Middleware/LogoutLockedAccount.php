<?php

namespace App\Http\Middleware;

use App\Enums\TrangThaiTaiKhoan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogoutLockedAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->trang_thai === TrangThaiTaiKhoan::BiKhoa) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ trung tâm để được hỗ trợ.');
        }

        return $next($request);
    }
}
