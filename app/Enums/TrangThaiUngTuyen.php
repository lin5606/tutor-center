<?php

namespace App\Enums;

enum TrangThaiUngTuyen: string
{
    case ChoDuyet = 'cho_duyet';
    case DuocChon = 'duoc_chon';
    case TuChoi = 'tu_choi';
    case DaRut = 'da_rut';

    public function label(): string
    {
        return match ($this) {
            self::ChoDuyet => 'Chờ duyệt',
            self::DuocChon => 'Được chọn',
            self::TuChoi => 'Từ chối',
            self::DaRut => 'Đã rút đơn',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::ChoDuyet => 'bg-warning text-dark',
            self::DuocChon => 'bg-success',
            self::TuChoi => 'bg-danger',
            self::DaRut => 'bg-secondary',
        };
    }
}