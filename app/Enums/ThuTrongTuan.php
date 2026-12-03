<?php

namespace App\Enums;

enum ThuTrongTuan: string
{
    case Thu2 = 'thu_2';
    case Thu3 = 'thu_3';
    case Thu4 = 'thu_4';
    case Thu5 = 'thu_5';
    case Thu6 = 'thu_6';
    case Thu7 = 'thu_7';
    case ChuNhat = 'chu_nhat';

    public function label(): string
    {
        return match ($this) {
            self::Thu2 => 'Thứ 2',
            self::Thu3 => 'Thứ 3',
            self::Thu4 => 'Thứ 4',
            self::Thu5 => 'Thứ 5',
            self::Thu6 => 'Thứ 6',
            self::Thu7 => 'Thứ 7',
            self::ChuNhat => 'Chủ nhật',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Thu2, self::Thu3, self::Thu4, self::Thu5, self::Thu6 => 'bg-primary',
            self::Thu7 => 'bg-info text-dark',
            self::ChuNhat => 'bg-secondary',
        };
    }
}