<?php

namespace App\Enums;

enum TrangThaiTaiKhoan: string
{
    case HoatDong = 'hoat_dong';
    case BiKhoa = 'bi_khoa';

    public function label(): string
    {
        return match ($this) {
            self::HoatDong => 'Hoạt động',
            self::BiKhoa => 'Bị khóa',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::HoatDong => 'bg-success',
            self::BiKhoa => 'bg-danger',
        };
    }
}