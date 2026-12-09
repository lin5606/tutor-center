<?php

namespace App\Support;

use App\Models\NhatKyHoatDong;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(string $action, string $subject, ?string $description = null): NhatKyHoatDong
    {
        return NhatKyHoatDong::create([
            'mataikhoan' => Auth::id(),
            'hanh_dong' => $action,
            'doi_tuong' => $subject,
            'mo_ta' => $description,
        ]);
    }
}
