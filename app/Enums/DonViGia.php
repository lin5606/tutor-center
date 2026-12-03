<?php

namespace App\Enums;

enum DonViGia: string
{
    case TheoBuoi = 'theo_buoi';
    case TheoThang = 'theo_thang';

    public function label(): string
    {
        return match ($this) {
            self::TheoBuoi => 'đ/buổi',
            self::TheoThang => 'đ/tháng',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::TheoBuoi => 'bg-primary',
            self::TheoThang => 'bg-info text-dark',
        };
    }
}