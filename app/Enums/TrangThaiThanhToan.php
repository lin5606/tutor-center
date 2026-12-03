<?php

namespace App\Enums;

enum TrangThaiThanhToan: string
{
    case ChoThanhToan = 'cho_thanh_toan';
    case ChoXacNhan = 'cho_xac_nhan';
    case DaXacNhan = 'da_xac_nhan';
    case ThatBai = 'that_bai';

    public function label(): string
    {
        return match ($this) {
            self::ChoThanhToan => 'Chờ thanh toán',
            self::ChoXacNhan => 'Chờ xác nhận',
            self::DaXacNhan => 'Đã xác nhận',
            self::ThatBai => 'Thất bại',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ChoThanhToan => 'bg-secondary',
            self::ChoXacNhan => 'bg-warning text-dark',
            self::DaXacNhan => 'bg-success',
            self::ThatBai => 'bg-danger',
        };
    }
}